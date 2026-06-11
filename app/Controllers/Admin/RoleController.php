<?php
namespace App\Controllers\Admin;
use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class RoleController extends BaseController
{
    public function index(): string
    {
        $roles = $this->db->query("
            SELECT r.*, COUNT(ur.user_id) AS user_count
            FROM roles r
            LEFT JOIN user_roles ur ON ur.role_id = r.id
            WHERE r.is_active = 1
            GROUP BY r.id
            ORDER BY r.name
        ")->getResultArray();

        $permissions = $this->db->table('permissions')
            ->orderBy('module')
            ->orderBy('name')
            ->get()->getResultArray();

        return view('admin/roles', $this->viewData([
            'pageTitle'   => 'Roles & Permissions',
            'roles'       => $roles,
            'permissions' => $permissions,
        ]));
    }

    public function store(): ResponseInterface
    {
        $name = trim($this->request->getPost('name'));
        if (!$name) return $this->jsonError('Role name is required.');

        $slug = strtolower(preg_replace('/[^a-z0-9]+/i', '-', $name));

        // Make slug unique if necessary
        $base = $slug;
        $i = 1;
        while ($this->db->table('roles')->where('slug', $slug)->countAllResults()) {
            $slug = $base . '-' . $i++;
        }

        $this->db->table('roles')->insert([
            'name'        => $name,
            'slug'        => $slug,
            'description' => $this->request->getPost('description') ?: null,
            'is_system'   => 0,
            'is_active'   => 1,
        ]);
        return $this->jsonSuccess('Role created.');
    }

    public function permissions(int $id): ResponseInterface
    {
        $perms = $this->db->table('role_permissions')
            ->where('role_id', $id)
            ->get()->getResultArray();
        return $this->response->setJSON([
            'permissions' => array_column($perms, 'permission_id'),
        ]);
    }

    public function updatePermissions(int $id): ResponseInterface
    {
        $this->db->table('role_permissions')->where('role_id', $id)->delete();
        $permIds = $this->request->getPost('permission_ids') ?: [];
        foreach ($permIds as $pid) {
            $this->db->table('role_permissions')->insert([
                'role_id'       => $id,
                'permission_id' => $pid,
            ]);
        }
        return $this->jsonSuccess('Permissions updated.');
    }

    public function delete(int $id): ResponseInterface
    {
        $role = $this->db->table('roles')->where('id', $id)->get()->getRowArray();
        if ($role && $role['is_system']) {
            return $this->jsonError('System roles cannot be deleted.');
        }
        $this->db->table('roles')->where('id', $id)->update(['is_active' => 0]);
        return $this->jsonSuccess('Role deactivated.');
    }
}
