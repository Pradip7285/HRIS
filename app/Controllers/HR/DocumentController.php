<?php
namespace App\Controllers\HR;
use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class DocumentController extends BaseController
{
    public function types(): string
    {
        $types = $this->db->table('document_types')
            ->select('dt.*, COUNT(ed.id) AS doc_count')
            ->from('document_types dt')
            ->join('employee_documents ed', 'ed.document_type_id = dt.id', 'left')
            ->groupBy('dt.id')
            ->orderBy('dt.name')
            ->get()->getResultArray();

        return view('hr/document_types', $this->viewData([
            'pageTitle' => 'Document Types',
            'types'     => $types,
        ]));
    }

    public function storeType(): ResponseInterface
    {
        $this->db->table('document_types')->insert([
            'name'         => $this->request->getPost('name'),
            'is_mandatory' => $this->request->getPost('is_mandatory') ? 1 : 0,
            'is_active'    => 1,
        ]);
        return $this->jsonSuccess('Document type created.');
    }

    public function updateType(int $id): ResponseInterface
    {
        $this->db->table('document_types')->where('id', $id)->update([
            'name'         => $this->request->getPost('name'),
            'is_mandatory' => $this->request->getPost('is_mandatory') ? 1 : 0,
        ]);
        return $this->jsonSuccess('Document type updated.');
    }

    public function deleteType(int $id): ResponseInterface
    {
        $this->db->table('document_types')->where('id', $id)->update(['is_active' => 0]);
        return $this->jsonSuccess('Document type deactivated.');
    }

    public function index(): string
    {
        $expiring = $this->db->query("
            SELECT ed.*, CONCAT(e.first_name,' ',e.last_name) AS employee_name,
                   e.employee_code, dt.name AS doc_type_name,
                   DATEDIFF(ed.expiry_date, CURDATE()) AS days_to_expiry
            FROM employee_documents ed
            JOIN employees e ON e.id = ed.employee_id
            LEFT JOIN document_types dt ON dt.id = ed.document_type_id
            WHERE e.company_id = ? AND ed.expiry_date IS NOT NULL
              AND ed.expiry_date <= DATE_ADD(CURDATE(), INTERVAL 60 DAY)
              AND ed.expiry_date >= CURDATE()
            ORDER BY ed.expiry_date
        ", [$this->companyId])->getResultArray();

        $expired = $this->db->query("
            SELECT ed.*, CONCAT(e.first_name,' ',e.last_name) AS employee_name,
                   e.employee_code, dt.name AS doc_type_name
            FROM employee_documents ed
            JOIN employees e ON e.id = ed.employee_id
            LEFT JOIN document_types dt ON dt.id = ed.document_type_id
            WHERE e.company_id = ? AND ed.expiry_date < CURDATE()
            ORDER BY ed.expiry_date DESC
        ", [$this->companyId])->getResultArray();

        $all = $this->db->query("
            SELECT ed.*, CONCAT(e.first_name,' ',e.last_name) AS employee_name,
                   e.employee_code, dt.name AS doc_type_name,
                   COALESCE(u.full_name,'') AS verified_by_name
            FROM employee_documents ed
            JOIN employees e ON e.id = ed.employee_id
            LEFT JOIN document_types dt ON dt.id = ed.document_type_id
            LEFT JOIN users u ON u.id = ed.verified_by
            WHERE e.company_id = ?
            ORDER BY ed.created_at DESC
        ", [$this->companyId])->getResultArray();

        return view('hr/documents', $this->viewData([
            'pageTitle' => 'Document Management',
            'expiring'  => $expiring,
            'expired'   => $expired,
            'documents' => $all,
        ]));
    }

    public function verify(int $id): ResponseInterface
    {
        $this->db->table('employee_documents')->where('id', $id)->update([
            'is_verified' => 1,
            'verified_by' => session()->get('user_id'),
            'verified_at' => date('Y-m-d H:i:s'),
        ]);
        return $this->jsonSuccess('Document verified.');
    }
}
