<?php
namespace App\Controllers\Assets;
use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class AssetController extends BaseController
{
    public function index(): string
    {
        $assets = $this->db->query("
            SELECT a.*,
                   CONCAT(e.first_name,' ',e.last_name) AS assigned_to_name,
                   e.employee_code,
                   aa.assigned_date
            FROM company_assets a
            LEFT JOIN asset_assignments aa ON aa.asset_id = a.id AND aa.status = 'Active'
            LEFT JOIN employees e ON e.id = aa.employee_id
            WHERE a.company_id = ?
            ORDER BY a.asset_code
        ", [$this->companyId])->getResultArray();

        $summary = [
            'total'        => count($assets),
            'available'    => count(array_filter($assets, fn($a) => $a['status'] === 'Available')),
            'assigned'     => count(array_filter($assets, fn($a) => $a['status'] === 'Assigned')),
            'under_repair' => count(array_filter($assets, fn($a) => $a['status'] === 'Under Repair')),
        ];

        $employees = $this->db->table('employees')
            ->select('id, CONCAT(employee_code," - ",first_name," ",last_name) AS name')
            ->where('company_id', $this->companyId)
            ->where('is_active', 1)
            ->orderBy('first_name')
            ->get()->getResultArray();

        return view('assets/index', $this->viewData([
            'pageTitle' => 'Asset Management',
            'assets'    => $assets,
            'summary'   => $summary,
            'employees' => $employees,
        ]));
    }

    public function store(): ResponseInterface
    {
        $code = 'AST-' . strtoupper(substr(str_replace(' ', '', $this->request->getPost('name')), 0, 3)) . '-' . date('ymd') . rand(10, 99);
        $this->db->table('company_assets')->insert([
            'company_id'    => $this->companyId,
            'asset_code'    => $code,
            'name'          => $this->request->getPost('name'),
            'category'      => $this->request->getPost('category'),
            'brand'         => $this->request->getPost('brand'),
            'model_number'  => $this->request->getPost('model_number'),
            'serial_number' => $this->request->getPost('serial_number'),
            'purchase_date' => $this->request->getPost('purchase_date') ?: null,
            'purchase_cost' => $this->request->getPost('purchase_cost') ?: 0,
            'current_value' => $this->request->getPost('current_value') ?: 0,
            'location'      => $this->request->getPost('location'),
            'status'        => 'Available',
            'notes'         => $this->request->getPost('notes'),
        ]);
        return $this->jsonSuccess('Asset added successfully.');
    }

    public function update(int $id): ResponseInterface
    {
        $this->db->table('company_assets')->where('id', $id)->update([
            'name'          => $this->request->getPost('name'),
            'category'      => $this->request->getPost('category'),
            'brand'         => $this->request->getPost('brand'),
            'model_number'  => $this->request->getPost('model_number'),
            'serial_number' => $this->request->getPost('serial_number'),
            'purchase_date' => $this->request->getPost('purchase_date') ?: null,
            'purchase_cost' => $this->request->getPost('purchase_cost') ?: 0,
            'current_value' => $this->request->getPost('current_value') ?: 0,
            'location'      => $this->request->getPost('location'),
            'notes'         => $this->request->getPost('notes'),
        ]);
        return $this->jsonSuccess('Asset updated.');
    }

    public function assign(int $id): ResponseInterface
    {
        $empId = $this->request->getPost('employee_id');
        $asset = $this->db->table('company_assets')->where('id', $id)->get()->getRowArray();
        if (!$asset || $asset['status'] !== 'Available') {
            return $this->jsonError('Asset is not available for assignment.');
        }
        $this->db->table('asset_assignments')->insert([
            'asset_id'      => $id,
            'employee_id'   => $empId,
            'assigned_date' => $this->request->getPost('assigned_date') ?: date('Y-m-d'),
            'assigned_by'   => session()->get('user_id'),
            'condition_out' => $this->request->getPost('condition_out') ?: 'Good',
            'notes'         => $this->request->getPost('notes'),
            'status'        => 'Active',
        ]);
        $this->db->table('company_assets')->where('id', $id)->update(['status' => 'Assigned']);
        return $this->jsonSuccess('Asset assigned successfully.');
    }

    public function returnAsset(int $id): ResponseInterface
    {
        $assignment = $this->db->table('asset_assignments')
            ->where('asset_id', $id)->where('status', 'Active')
            ->get()->getRowArray();
        if (!$assignment) return $this->jsonError('No active assignment found.');

        $this->db->table('asset_assignments')->where('id', $assignment['id'])->update([
            'return_date'   => date('Y-m-d'),
            'condition_in'  => $this->request->getPost('condition_in') ?: 'Good',
            'notes'         => $this->request->getPost('notes'),
            'status'        => 'Returned',
        ]);
        $this->db->table('company_assets')->where('id', $id)->update(['status' => 'Available']);
        return $this->jsonSuccess('Asset returned successfully.');
    }

    public function history(int $id): ResponseInterface
    {
        $history = $this->db->query("
            SELECT aa.*, CONCAT(e.first_name,' ',e.last_name) AS employee_name, e.employee_code
            FROM asset_assignments aa
            JOIN employees e ON e.id = aa.employee_id
            WHERE aa.asset_id = ?
            ORDER BY aa.created_at DESC
        ", [$id])->getResultArray();
        return $this->response->setJSON(['history' => $history]);
    }

    public function delete(int $id): ResponseInterface
    {
        $asset = $this->db->table('company_assets')->where('id', $id)->get()->getRowArray();
        if ($asset && $asset['status'] === 'Assigned') {
            return $this->jsonError('Cannot delete an assigned asset. Return it first.');
        }
        $this->db->table('company_assets')->where('id', $id)->update(['status' => 'Disposed']);
        return $this->jsonSuccess('Asset marked as disposed.');
    }
}
