<?php
namespace App\Controllers\Admin;
use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class CompanyController extends BaseController
{
    public function index(): string
    {
        $company = $this->db->table('companies')->where('id', $this->companyId)->get()->getRowArray();
        return view('admin/company', $this->viewData(['pageTitle' => 'Company Profile', 'company' => $company]));
    }

    public function update(int $id): ResponseInterface
    {
        $post = $this->request->getPost();
        $this->db->table('companies')->where('id', $id)->update([
            'name'                 => $post['name'],
            'short_name'           => $post['short_name'],
            'address'              => $post['address'],
            'city'                 => $post['city'],
            'state'                => $post['state'],
            'country'              => $post['country'] ?: 'India',
            'pincode'              => $post['pincode'],
            'phone'                => $post['phone'],
            'email'                => $post['email'],
            'website'              => $post['website'],
            'pan_no'               => $post['pan_no'],
            'tan_no'               => $post['tan_no'],
            'gstin'                => $post['gstin'],
            'pf_no'                => $post['pf_no'],
            'esic_no'              => $post['esic_no'],
            'incorporation_date'   => $post['incorporation_date'] ?: null,
            'financial_year_start' => $post['financial_year_start'] ?: 4,
        ]);
        return $this->jsonSuccess('Company profile updated.');
    }

    public function edit(int $id): ResponseInterface
    {
        return $this->response->setJSON($this->db->table('companies')->where('id', $id)->get()->getRowArray());
    }
}
