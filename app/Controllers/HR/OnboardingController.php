<?php
namespace App\Controllers\HR;
use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class OnboardingController extends BaseController
{
    public function index(): string
    {
        $active = $this->db->query("
            SELECT ec.*, CONCAT(e.first_name,' ',e.last_name) AS employee_name,
                   e.employee_code, cl.name AS checklist_name,
                   COUNT(ect.id) AS total_tasks,
                   SUM(CASE WHEN ect.status='Completed' THEN 1 ELSE 0 END) AS done_tasks
            FROM employee_checklists ec
            JOIN employees e ON e.id = ec.employee_id
            LEFT JOIN onboarding_checklists cl ON cl.id = ec.checklist_id
            LEFT JOIN employee_checklist_tasks ect ON ect.employee_checklist_id = ec.id
            WHERE e.company_id = ? AND ec.status = 'In Progress'
            GROUP BY ec.id
            ORDER BY ec.started_at DESC
        ", [$this->companyId])->getResultArray();

        $checklists = $this->db->table('onboarding_checklists')
            ->where('company_id', $this->companyId)
            ->where('is_active', 1)
            ->orderBy('name')
            ->get()->getResultArray();

        $employees = $this->db->table('employees')
            ->select('id, CONCAT(employee_code," - ",first_name," ",last_name) AS name, joining_date')
            ->where('company_id', $this->companyId)->where('is_active', 1)
            ->orderBy('first_name')->get()->getResultArray();

        return view('hr/onboarding', $this->viewData([
            'pageTitle'  => 'Onboarding & Offboarding',
            'active'     => $active,
            'checklists' => $checklists,
            'employees'  => $employees,
        ]));
    }

    public function checklists(): string
    {
        $checklists = $this->db->query("
            SELECT cl.*, COUNT(ci.id) AS item_count
            FROM onboarding_checklists cl
            LEFT JOIN onboarding_checklist_items ci ON ci.checklist_id = cl.id
            WHERE cl.company_id = ?
            GROUP BY cl.id ORDER BY cl.name
        ", [$this->companyId])->getResultArray();

        return view('hr/onboarding_checklists', $this->viewData([
            'pageTitle'  => 'Checklist Templates',
            'checklists' => $checklists,
        ]));
    }

    public function storeChecklist(): ResponseInterface
    {
        $this->db->table('onboarding_checklists')->insert([
            'company_id' => $this->companyId,
            'name'       => $this->request->getPost('name'),
            'type'       => $this->request->getPost('type') ?: 'Onboarding',
            'is_active'  => 1,
        ]);
        $clId = $this->db->insertID();

        $tasks = $this->request->getPost('tasks') ?: [];
        foreach ($tasks as $i => $task) {
            if (!$task) continue;
            $this->db->table('onboarding_checklist_items')->insert([
                'checklist_id' => $clId,
                'task_name'    => $task,
                'responsible'  => $this->request->getPost('responsible')[$i] ?? '',
                'due_days'     => $this->request->getPost('due_days')[$i] ?? 1,
                'sort_order'   => $i,
            ]);
        }
        return $this->jsonSuccess('Checklist template created.');
    }

    public function getChecklist(int $id): ResponseInterface
    {
        $items = $this->db->table('onboarding_checklist_items')
            ->where('checklist_id', $id)->orderBy('sort_order')->get()->getResultArray();
        return $this->response->setJSON(['items' => $items]);
    }

    public function assign(): ResponseInterface
    {
        $checklistId = $this->request->getPost('checklist_id');
        $empId       = $this->request->getPost('employee_id');
        $type        = $this->request->getPost('type') ?: 'Onboarding';
        $startDate   = $this->request->getPost('started_at') ?: date('Y-m-d');

        $this->db->table('employee_checklists')->insert([
            'employee_id'  => $empId,
            'checklist_id' => $checklistId,
            'type'         => $type,
            'started_at'   => $startDate,
            'target_date'  => $this->request->getPost('target_date') ?: null,
            'status'       => 'In Progress',
        ]);
        $ecId = $this->db->insertID();

        $items = $this->db->table('onboarding_checklist_items')
            ->where('checklist_id', $checklistId)->orderBy('sort_order')->get()->getResultArray();
        foreach ($items as $item) {
            $dueDate = date('Y-m-d', strtotime($startDate . ' +' . $item['due_days'] . ' days'));
            $this->db->table('employee_checklist_tasks')->insert([
                'employee_checklist_id' => $ecId,
                'task_name'             => $item['task_name'],
                'responsible'           => $item['responsible'],
                'due_date'              => $dueDate,
                'status'                => 'Pending',
            ]);
        }
        return $this->jsonSuccess('Checklist assigned to employee.');
    }

    public function viewEmployee(int $id): ResponseInterface
    {
        $tasks = $this->db->table('employee_checklist_tasks')
            ->where('employee_checklist_id', $id)
            ->orderBy('due_date')->get()->getResultArray();
        return $this->response->setJSON(['tasks' => $tasks]);
    }

    public function updateTask(int $taskId): ResponseInterface
    {
        $status = $this->request->getPost('status');
        $this->db->table('employee_checklist_tasks')->where('id', $taskId)->update([
            'status'       => $status,
            'completed_at' => $status === 'Completed' ? date('Y-m-d H:i:s') : null,
            'notes'        => $this->request->getPost('notes'),
        ]);
        return $this->jsonSuccess('Task updated.');
    }
}
