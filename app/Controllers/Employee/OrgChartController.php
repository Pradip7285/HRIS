<?php
namespace App\Controllers\Employee;
use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class OrgChartController extends BaseController
{
    public function index(): string
    {
        $departments = $this->db->table('departments')
            ->where('company_id', $this->companyId)
            ->where('is_active', 1)
            ->orderBy('name')
            ->get()->getResultArray();

        return view('employees/orgchart', $this->viewData([
            'pageTitle'   => 'Organisation Chart',
            'departments' => $departments,
        ]));
    }

    public function data(): ResponseInterface
    {
        $deptId = $this->request->getGet('dept_id') ?: null;

        $q = $this->db->query("
            SELECT e.id, e.employee_code,
                   CONCAT(e.first_name,' ',e.last_name) AS name,
                   e.photo, e.reports_to,
                   d.name AS department, dg.name AS designation,
                   g.name AS grade
            FROM employees e
            LEFT JOIN departments d ON d.id = e.department_id
            LEFT JOIN designations dg ON dg.id = e.designation_id
            LEFT JOIN grades g ON g.id = e.grade_id
            WHERE e.company_id = ? AND e.is_active = 1
            " . ($deptId ? "AND e.department_id = $deptId" : '') . "
            ORDER BY e.reports_to, e.first_name
        ", [$this->companyId])->getResultArray();

        // Build tree
        $nodes = [];
        foreach ($q as $emp) {
            $nodes[$emp['id']] = [
                'id'          => $emp['id'],
                'name'        => $emp['name'],
                'code'        => $emp['employee_code'],
                'title'       => $emp['designation'] ?? '',
                'department'  => $emp['department'] ?? '',
                'grade'       => $emp['grade'] ?? '',
                'photo'       => $emp['photo'],
                'parent'      => $emp['reports_to'],
                'children'    => [],
            ];
        }

        $roots = [];
        foreach ($nodes as $id => &$node) {
            $parentId = $node['parent'];
            if ($parentId && isset($nodes[$parentId])) {
                $nodes[$parentId]['children'][] = &$node;
            } else {
                $roots[] = &$node;
            }
        }

        return $this->response->setJSON(['nodes' => $roots, 'total' => count($q)]);
    }
}
