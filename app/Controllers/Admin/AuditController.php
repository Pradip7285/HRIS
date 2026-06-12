<?php
namespace App\Controllers\Admin;
use App\Controllers\BaseController;

class AuditController extends BaseController
{
    public function index(): string
    {
        $module  = $this->request->getGet('module') ?: '';
        $action  = $this->request->getGet('action') ?: '';
        $userId  = $this->request->getGet('user_id') ?: '';
        $from    = $this->request->getGet('from') ?: date('Y-m-d', strtotime('-30 days'));
        $to      = $this->request->getGet('to') ?: date('Y-m-d');

        $q = $this->db->table('audit_logs al')
            ->select('al.*, u.full_name AS user_name, u.email AS user_email')
            ->join('users u', 'u.id = al.user_id', 'left')
            ->where('al.created_at >=', $from . ' 00:00:00')
            ->where('al.created_at <=', $to . ' 23:59:59')
            ->orderBy('al.created_at', 'DESC');

        if ($module)  $q->where('al.module', $module);
        if ($action)  $q->where('al.action', $action);
        if ($userId)  $q->where('al.user_id', $userId);

        $logs = $q->get()->getResultArray();

        $modules = $this->db->query("SELECT DISTINCT module FROM audit_logs ORDER BY module")->getResultArray();
        $users   = $this->db->table('users')
            ->where('company_id', $this->companyId)
            ->orderBy('full_name')->get()->getResultArray();

        return view('admin/audit', $this->viewData([
            'pageTitle' => 'Audit Trail',
            'logs'      => $logs,
            'modules'   => array_column($modules, 'module'),
            'users'     => $users,
            'filters'   => compact('module', 'action', 'userId', 'from', 'to'),
        ]));
    }
}
