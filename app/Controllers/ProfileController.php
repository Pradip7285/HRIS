<?php

namespace App\Controllers;

use CodeIgniter\HTTP\ResponseInterface;

class ProfileController extends BaseController
{
    public function index(): string
    {
        $user = $this->db->table('users')->where('id', session()->get('user_id'))->get()->getRowArray();
        $employee = null;
        if ($user['employee_id']) {
            $employee = $this->db->table('employees')->where('id', $user['employee_id'])->get()->getRowArray();
        }
        return view('profile/index', $this->viewData([
            'pageTitle' => 'My Profile',
            'user'      => $user,
            'employee'  => $employee,
        ]));
    }

    public function update(): ResponseInterface
    {
        $data = ['full_name' => $this->request->getPost('full_name')];
        $this->db->table('users')->where('id', session()->get('user_id'))->update($data);
        $sess = session()->get('user');
        $sess['full_name'] = $data['full_name'];
        session()->set('user', $sess);
        return redirect()->to('profile')->with('success', 'Profile updated.');
    }

    public function changePassword(): ResponseInterface
    {
        $current = $this->request->getPost('current_password');
        $new     = $this->request->getPost('new_password');
        $confirm = $this->request->getPost('confirm_password');

        $user = $this->db->table('users')->where('id', session()->get('user_id'))->get()->getRowArray();

        if (! password_verify($current, $user['password'])) {
            return redirect()->back()->with('error', 'Current password is incorrect.');
        }
        if ($new !== $confirm || strlen($new) < 8) {
            return redirect()->back()->with('error', 'New passwords do not match or too short (min 8 chars).');
        }

        $this->db->table('users')->where('id', $user['id'])->update([
            'password'            => password_hash($new, PASSWORD_DEFAULT),
            'password_changed_at' => date('Y-m-d H:i:s'),
        ]);
        return redirect()->to('profile')->with('success', 'Password changed successfully.');
    }

    public function uploadAvatar(): ResponseInterface
    {
        $file = $this->request->getFile('avatar');
        if ($file && $file->isValid()) {
            $name = $file->getRandomName();
            $file->move(ROOTPATH . 'public/uploads/employees', $name);
            $path = 'uploads/employees/' . $name;
            $this->db->table('users')->where('id', session()->get('user_id'))->update(['avatar' => $path]);
            $sess = session()->get('user');
            $sess['avatar'] = $path;
            session()->set('user', $sess);
        }
        return redirect()->to('profile')->with('success', 'Avatar updated.');
    }
}
