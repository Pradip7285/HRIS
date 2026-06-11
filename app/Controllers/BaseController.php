<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

abstract class BaseController extends Controller
{
    protected ?array $currentUser = null;
    protected int    $companyId   = 0;
    protected \CodeIgniter\Database\ConnectionInterface $db;

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger): void
    {
        $this->helpers = ['url', 'form', 'text', 'date', 'number'];
        parent::initController($request, $response, $logger);

        $this->db = \Config\Database::connect();

        if (session()->get('user_id')) {
            $this->currentUser = session()->get('user');
            $this->companyId   = (int) session()->get('company_id');
        }
    }

    protected function jsonSuccess(string $message, array $data = []): ResponseInterface
    {
        return $this->response->setJSON(['status' => 'success', 'message' => $message, 'data' => $data]);
    }

    protected function jsonError(string $message, array $errors = [], int $code = 400): ResponseInterface
    {
        return $this->response->setStatusCode($code)->setJSON(['status' => 'error', 'message' => $message, 'errors' => $errors]);
    }

    protected function viewData(array $extra = []): array
    {
        return array_merge([
            'currentUser' => $this->currentUser,
            'companyId'   => $this->companyId,
        ], $extra);
    }

    protected function can(string $permission): bool
    {
        if (! $this->currentUser) return false;
        if ($this->currentUser['is_super_admin'] ?? false) return true;
        $permissions = session()->get('permissions') ?? [];
        return in_array($permission, $permissions);
    }

    protected function authorize(string $permission): void
    {
        if (! $this->can($permission)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Access denied.');
        }
    }

    protected function audit(string $module, string $action, int $recordId = 0, array $old = [], array $new = []): void
    {
        $db = \Config\Database::connect();
        $db->table('audit_logs')->insert([
            'user_id'    => session()->get('user_id'),
            'module'     => $module,
            'action'     => $action,
            'record_id'  => $recordId,
            'old_values' => $old ? json_encode($old) : null,
            'new_values' => $new ? json_encode($new) : null,
            'ip_address' => $this->request->getIPAddress(),
            'user_agent' => substr((string) $this->request->getUserAgent(), 0, 500),
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }
}
