<?php
namespace App\Controllers\Performance;
use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class KpiController extends BaseController
{
    public function index(): string
    {
        $depts = $this->db->table('departments')
            ->where('company_id', $this->companyId)
            ->where('is_active', 1)
            ->orderBy('name')
            ->get()->getResultArray();

        $designations = $this->db->table('designations')
            ->where('company_id', $this->companyId)
            ->orderBy('name')
            ->get()->getResultArray();

        $deptFilter = $this->request->getGet('dept_id') ?: '';
        $q = $this->db->table('kpis k')
            ->select('k.*, d.name AS dept_name, dg.name AS designation_name')
            ->join('departments d', 'd.id=k.department_id', 'left')
            ->join('designations dg', 'dg.id=k.designation_id', 'left')
            ->where('k.company_id', $this->companyId)
            ->orderBy('d.name, k.name');
        if ($deptFilter) $q->where('k.department_id', $deptFilter);
        $kpis = $q->get()->getResultArray();

        return view('performance/kpis', $this->viewData([
            'pageTitle'    => 'KPI Management',
            'kpis'         => $kpis,
            'depts'        => $depts,
            'designations' => $designations,
            'dept_filter'  => $deptFilter,
        ]));
    }

    public function store(): ResponseInterface
    {
        $this->db->table('kpis')->insert([
            'company_id'       => $this->companyId,
            'name'             => $this->request->getPost('name'),
            'description'      => $this->request->getPost('description'),
            'department_id'    => $this->request->getPost('department_id') ?: null,
            'designation_id'   => $this->request->getPost('designation_id') ?: null,
            'weightage'        => $this->request->getPost('weightage') ?: 0,
            'measurement_unit' => $this->request->getPost('measurement_unit'),
            'target_value'     => $this->request->getPost('target_value'),
            'is_active'        => 1,
        ]);
        return $this->jsonSuccess('KPI created.');
    }

    public function update(int $id): ResponseInterface
    {
        $this->db->table('kpis')->where('id', $id)->update([
            'name'             => $this->request->getPost('name'),
            'description'      => $this->request->getPost('description'),
            'department_id'    => $this->request->getPost('department_id') ?: null,
            'designation_id'   => $this->request->getPost('designation_id') ?: null,
            'weightage'        => $this->request->getPost('weightage') ?: 0,
            'measurement_unit' => $this->request->getPost('measurement_unit'),
            'target_value'     => $this->request->getPost('target_value'),
            'is_active'        => $this->request->getPost('is_active') ?? 1,
        ]);
        return $this->jsonSuccess('KPI updated.');
    }

    public function delete(int $id): ResponseInterface
    {
        $this->db->table('kpis')->where('id', $id)->where('company_id', $this->companyId)->delete();
        return $this->jsonSuccess('KPI deleted.');
    }
}
