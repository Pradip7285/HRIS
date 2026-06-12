<?php
namespace App\Controllers\HR;
use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class GrievanceController extends BaseController
{
    public function index(): string
    {
        $grievances = $this->db->query("
            SELECT g.*, CONCAT(e.first_name,' ',e.last_name) AS employee_name,
                   e.employee_code, d.name AS department_name,
                   COALESCE(u.full_name,'') AS assigned_to_name
            FROM grievances g
            JOIN employees e ON e.id = g.employee_id
            LEFT JOIN departments d ON d.id = e.department_id
            LEFT JOIN users u ON u.id = g.assigned_to
            WHERE g.company_id = ?
            ORDER BY
                FIELD(g.priority,'Critical','High','Medium','Low'),
                FIELD(g.status,'Open','In Review','Resolved','Closed'),
                g.created_at DESC
        ", [$this->companyId])->getResultArray();

        $summary = ['open' => 0, 'in_review' => 0, 'resolved' => 0];
        foreach ($grievances as $g) {
            if ($g['status'] === 'Open')       $summary['open']++;
            if ($g['status'] === 'In Review')  $summary['in_review']++;
            if ($g['status'] === 'Resolved')   $summary['resolved']++;
        }

        $employees = $this->db->table('employees')
            ->select('id, CONCAT(employee_code," - ",first_name," ",last_name) AS name')
            ->where('company_id', $this->companyId)->where('is_active', 1)
            ->orderBy('first_name')->get()->getResultArray();

        $hrUsers = $this->db->table('users')
            ->where('company_id', $this->companyId)->where('is_active', 1)
            ->orderBy('full_name')->get()->getResultArray();

        return view('hr/grievances', $this->viewData([
            'pageTitle'  => 'Grievance Management',
            'grievances' => $grievances,
            'summary'    => $summary,
            'employees'  => $employees,
            'hrUsers'    => $hrUsers,
        ]));
    }

    public function store(): ResponseInterface
    {
        $num = 'GRV-' . date('Ym') . '-' . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT);
        $this->db->table('grievances')->insert([
            'employee_id'       => $this->request->getPost('employee_id'),
            'company_id'        => $this->companyId,
            'grievance_number'  => $num,
            'category'          => $this->request->getPost('category'),
            'subject'           => $this->request->getPost('subject'),
            'description'       => $this->request->getPost('description'),
            'priority'          => $this->request->getPost('priority') ?: 'Medium',
            'status'            => 'Open',
        ]);
        return $this->jsonSuccess('Grievance recorded.');
    }

    public function view(int $id): ResponseInterface
    {
        $grievance = $this->db->query("
            SELECT g.*, CONCAT(e.first_name,' ',e.last_name) AS employee_name
            FROM grievances g JOIN employees e ON e.id = g.employee_id
            WHERE g.id = ?
        ", [$id])->getRowArray();

        $comments = $this->db->query("
            SELECT gc.*, u.full_name
            FROM grievance_comments gc
            JOIN users u ON u.id = gc.user_id
            WHERE gc.grievance_id = ? ORDER BY gc.created_at
        ", [$id])->getResultArray();

        return $this->response->setJSON(['grievance' => $grievance, 'comments' => $comments]);
    }

    public function addComment(int $id): ResponseInterface
    {
        $this->db->table('grievance_comments')->insert([
            'grievance_id' => $id,
            'user_id'      => session()->get('user_id'),
            'comment'      => $this->request->getPost('comment'),
            'is_internal'  => $this->request->getPost('is_internal') ? 1 : 0,
        ]);
        return $this->jsonSuccess('Comment added.');
    }

    public function updateStatus(int $id): ResponseInterface
    {
        $status = $this->request->getPost('status');
        $data = [
            'status'      => $status,
            'assigned_to' => $this->request->getPost('assigned_to') ?: null,
        ];
        if ($status === 'Resolved') {
            $data['resolved_at'] = date('Y-m-d H:i:s');
            $data['resolution']  = $this->request->getPost('resolution');
        }
        $this->db->table('grievances')->where('id', $id)->update($data);
        return $this->jsonSuccess('Grievance status updated.');
    }
}
