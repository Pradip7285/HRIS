<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table      = 'users';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = [
        'employee_id', 'company_id', 'username', 'email', 'password',
        'full_name', 'avatar', 'is_super_admin', 'is_active',
        'last_login', 'password_changed_at', 'reset_token', 'reset_token_expires',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'username' => 'required|min_length[3]|max_length[100]',
        'email'    => 'required|valid_email|max_length[150]',
        'password' => 'required|min_length[8]',
    ];

    // -------------------------------------------------------

    public function findByEmail(string $email): ?array
    {
        return $this->where('email', $email)->where('is_active', 1)->first();
    }

    public function findByUsername(string $username): ?array
    {
        return $this->where('username', $username)->where('is_active', 1)->first();
    }

    public function getUserWithRoles(int $id): ?array
    {
        $user = $this->find($id);
        if (! $user) return null;

        $db = $this->db;
        $roles = $db->table('roles r')
            ->select('r.id, r.name, r.slug')
            ->join('user_roles ur', 'ur.role_id = r.id')
            ->where('ur.user_id', $id)
            ->get()->getResultArray();

        $permissions = [];
        if ($roles) {
            $roleIds = array_column($roles, 'id');
            $perms = $db->table('permissions p')
                ->select('p.slug')
                ->join('role_permissions rp', 'rp.permission_id = p.id')
                ->whereIn('rp.role_id', $roleIds)
                ->get()->getResultArray();
            $permissions = array_column($perms, 'slug');
        }

        $user['roles']       = $roles;
        $user['permissions'] = array_unique($permissions);
        return $user;
    }

    public function updateLastLogin(int $id): void
    {
        $this->update($id, ['last_login' => date('Y-m-d H:i:s')]);
    }
}
