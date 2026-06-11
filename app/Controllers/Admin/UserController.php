<?php
namespace App\Controllers\Admin;
use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class UserController extends BaseController
{
    public function index(): string
    {
        $users = $this->db->query("
            SELECT u.id, u.full_name, u.username, u.email, u.is_active, u.employee_id,
                   GROUP_CONCAT(r.name ORDER BY r.name SEPARATOR ', ') AS role_names,
                   MIN(ur.role_id) AS role_id,
                   CONCAT(e.first_name,' ',e.last_name) AS employee_name
            FROM users u
            LEFT JOIN user_roles ur ON ur.user_id = u.id
            LEFT JOIN roles r ON r.id = ur.role_id
            LEFT JOIN employees e ON e.id = u.employee_id
            WHERE u.company_id = ?
            GROUP BY u.id, u.full_name, u.username, u.email, u.is_active, u.employee_id, e.first_name, e.last_name
            ORDER BY u.full_name
        ", [$this->companyId])->getResultArray();

        $roles = $this->db->table('roles')
            ->where('is_active', 1)
            ->orderBy('name')
            ->get()->getResultArray();

        return view('admin/users', $this->viewData([
            'pageTitle' => 'User Management',
            'users'     => $users,
            'roles'     => $roles,
        ]));
    }

    public function store(): ResponseInterface
    {
        $name  = $this->request->getPost('name');
        $email = $this->request->getPost('email');

        if ($this->db->table('users')->where('email', $email)->countAllResults()) {
            return $this->jsonError('Email already registered.');
        }

        $username = $this->request->getPost('username') ?: strtolower(str_replace(' ', '.', $name));

        if ($this->db->table('users')->where('username', $username)->countAllResults()) {
            return $this->jsonError('Username already taken.');
        }

        $this->db->table('users')->insert([
            'company_id'     => $this->companyId,
            'full_name'      => $name,
            'email'          => $email,
            'username'       => $username,
            'password'       => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'is_active'      => 1,
            'is_super_admin' => 0,
        ]);
        $uid = $this->db->insertID();

        if ($roleId = $this->request->getPost('role_id')) {
            $this->db->table('user_roles')->insert(['user_id' => $uid, 'role_id' => $roleId]);
        }
        return $this->jsonSuccess('User created successfully.');
    }

    public function update(int $id): ResponseInterface
    {
        $data = [];

        if ($v = $this->request->getPost('name'))     $data['full_name'] = $v;
        if ($v = $this->request->getPost('email'))    $data['email']     = $v;
        if ($v = $this->request->getPost('username')) $data['username']  = $v;

        $isActive = $this->request->getPost('is_active');
        if ($isActive !== null && $isActive !== '') {
            $data['is_active'] = (int) $isActive;
        }

        if ($pw = $this->request->getPost('password')) {
            $data['password'] = password_hash($pw, PASSWORD_DEFAULT);
        }

        if (!empty($data)) {
            $this->db->table('users')->where('id', $id)->update($data);
        }

        if (($roleId = $this->request->getPost('role_id')) !== null && $roleId !== '') {
            $this->db->table('user_roles')->where('user_id', $id)->delete();
            if ($roleId) {
                $this->db->table('user_roles')->insert(['user_id' => $id, 'role_id' => $roleId]);
            }
        }

        return $this->jsonSuccess('User updated successfully.');
    }

    public function toggleStatus(int $id): ResponseInterface
    {
        if ($id === (int) session()->get('user_id')) {
            return $this->jsonError('Cannot modify your own account status.');
        }
        $user = $this->db->table('users')->where('id', $id)->get()->getRowArray();
        if (!$user) return $this->jsonError('User not found.');

        $newStatus = $user['is_active'] ? 0 : 1;
        $this->db->table('users')->where('id', $id)->update(['is_active' => $newStatus]);
        return $this->jsonSuccess($newStatus ? 'User enabled.' : 'User disabled.');
    }

    public function delete(int $id): ResponseInterface
    {
        return $this->toggleStatus($id);
    }
}
