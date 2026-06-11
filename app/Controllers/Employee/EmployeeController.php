<?php

namespace App\Controllers\Employee;

use App\Controllers\BaseController;
use App\Models\EmployeeModel;
use CodeIgniter\HTTP\ResponseInterface;

class EmployeeController extends BaseController
{
    private EmployeeModel $model;

    public function __construct()
    {
        $this->model = new EmployeeModel();
    }

    // -------------------------------------------------------
    // List
    // -------------------------------------------------------

    public function index(): string
    {
        $filters = [
            'department_id' => $this->request->getGet('dept'),
            'branch_id'     => $this->request->getGet('branch'),
            'status'        => $this->request->getGet('status'),
            'search'        => $this->request->getGet('q'),
        ];

        $employees = $this->model->getEmployeeList($this->companyId, $filters);
        $db        = \Config\Database::connect();

        return view('employees/index', $this->viewData([
            'pageTitle'   => 'Employees',
            'employees'   => $employees,
            'departments' => $db->table('departments')->where('company_id', $this->companyId)->where('is_active', 1)->orderBy('name')->get()->getResultArray(),
            'branches'    => $db->table('branches')->where('company_id', $this->companyId)->where('is_active', 1)->orderBy('name')->get()->getResultArray(),
            'filters'     => $filters,
        ]));
    }

    // -------------------------------------------------------
    // Create form
    // -------------------------------------------------------

    public function create(): string
    {
        return view('employees/create', $this->viewData([
            'pageTitle'         => 'Add Employee',
            ...$this->getFormDropdowns(),
        ]));
    }

    // -------------------------------------------------------
    // Store
    // -------------------------------------------------------

    public function store(): ResponseInterface
    {
        $rules = [
            'first_name'      => 'required|min_length[2]|max_length[100]',
            'last_name'       => 'required|min_length[2]|max_length[100]',
            'date_of_joining' => 'required|valid_date[Y-m-d]',
            'department_id'   => 'required|integer',
            'designation_id'  => 'required|integer',
            'mobile'          => 'required|min_length[10]|max_length[15]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data                  = $this->request->getPost();
        $data['company_id']    = $this->companyId;
        $data['employee_code'] = $this->model->generateEmployeeCode($this->companyId);
        $data['created_by']    = session()->get('user_id');

        // Handle photo upload
        $photo = $this->request->getFile('photo');
        if ($photo && $photo->isValid() && ! $photo->hasMoved()) {
            $photoName = $photo->getRandomName();
            $photo->move(ROOTPATH . 'public/uploads/employees', $photoName);
            $data['photo'] = 'uploads/employees/' . $photoName;
        }

        // Remove non-model fields
        unset($data['csrf_token_name'], $data['photo_file']);

        $id = $this->model->insert($data);

        // Create user account if work_email provided
        if (! empty($data['work_email'])) {
            $userModel = new \App\Models\UserModel();
            $userExists = $userModel->findByEmail($data['work_email']);
            if (! $userExists) {
                $username = strtolower(str_replace(' ', '.', trim($data['first_name'] . '.' . $data['last_name'])));
                $uId = $userModel->insert([
                    'employee_id' => $id,
                    'company_id'  => $this->companyId,
                    'username'    => $username,
                    'email'       => $data['work_email'],
                    'password'    => password_hash('Welcome@123', PASSWORD_DEFAULT),
                    'full_name'   => $data['first_name'] . ' ' . $data['last_name'],
                    'is_active'   => 1,
                ]);
                // Assign default Employee role
                $this->db->table('user_roles')->insert(['user_id' => $uId, 'role_id' => 6]);
            }
        }

        $this->audit('employee', 'create', $id, [], $data);

        return redirect()->to("employees/view/{$id}")->with('success', 'Employee created successfully. Code: ' . $data['employee_code']);
    }

    // -------------------------------------------------------
    // View profile
    // -------------------------------------------------------

    public function view(int $id): string
    {
        $employee = $this->model->getEmployeeDetail($id);
        if (! $employee) {
            return redirect()->to('employees')->with('error', 'Employee not found.');
        }

        $db = \Config\Database::connect();

        return view('employees/view', $this->viewData([
            'pageTitle'       => $employee['first_name'] . ' ' . $employee['last_name'],
            'employee'        => $employee,
            'education'       => $db->table('employee_education')->where('employee_id', $id)->get()->getResultArray(),
            'experience'      => $db->table('employee_experience')->where('employee_id', $id)->get()->getResultArray(),
            'documents'       => $db->table('employee_documents ed')
                                    ->join('document_types dt', 'dt.id = ed.document_type_id', 'left')
                                    ->where('ed.employee_id', $id)
                                    ->get()->getResultArray(),
            'bank_details'    => $db->table('employee_bank_details')->where('employee_id', $id)->get()->getResultArray(),
            'emergency'       => $db->table('employee_emergency_contacts')->where('employee_id', $id)->get()->getResultArray(),
            'document_types'  => $db->table('document_types')->where('is_active', 1)->get()->getResultArray(),
            'current_salary'  => $db->table('employee_salaries')->where('employee_id', $id)->where('is_current', 1)->get()->getRowArray(),
        ]));
    }

    // -------------------------------------------------------
    // Edit
    // -------------------------------------------------------

    public function edit(int $id): string
    {
        $employee = $this->model->find($id);
        if (! $employee) return redirect()->to('employees')->with('error', 'Not found.');

        return view('employees/edit', $this->viewData([
            'pageTitle' => 'Edit Employee',
            'employee'  => $employee,
            ...$this->getFormDropdowns(),
        ]));
    }

    // -------------------------------------------------------
    // Update
    // -------------------------------------------------------

    public function update(int $id): ResponseInterface
    {
        $old  = $this->model->find($id);
        $data = $this->request->getPost();

        $photo = $this->request->getFile('photo');
        if ($photo && $photo->isValid() && ! $photo->hasMoved()) {
            $photoName = $photo->getRandomName();
            $photo->move(ROOTPATH . 'public/uploads/employees', $photoName);
            $data['photo'] = 'uploads/employees/' . $photoName;
        }

        // Keep only model fields
        $allowed = $this->model->allowedFields;
        $data    = array_intersect_key($data, array_flip($allowed));

        $this->model->update($id, $data);
        $this->audit('employee', 'update', $id, $old, $data);

        return redirect()->to("employees/view/{$id}")->with('success', 'Employee updated successfully.');
    }

    // -------------------------------------------------------
    // Delete
    // -------------------------------------------------------

    public function delete(int $id): ResponseInterface
    {
        $this->model->update($id, ['is_active' => 0]);
        $this->audit('employee', 'delete', $id);
        return $this->jsonSuccess('Employee deactivated successfully.');
    }

    // -------------------------------------------------------
    // Sub-sections
    // -------------------------------------------------------

    public function storeEducation(int $id): ResponseInterface
    {
        $data = $this->request->getPost();
        $data['employee_id'] = $id;
        $this->db->table('employee_education')->insert($data);
        return redirect()->to("employees/view/{$id}#education")->with('success', 'Education record added.');
    }

    public function storeExperience(int $id): ResponseInterface
    {
        $data = $this->request->getPost();
        $data['employee_id'] = $id;
        $this->db->table('employee_experience')->insert($data);
        return redirect()->to("employees/view/{$id}#experience")->with('success', 'Experience record added.');
    }

    public function storeDocument(int $id): ResponseInterface
    {
        $data = $this->request->getPost();
        $data['employee_id'] = $id;

        $file = $this->request->getFile('document_file');
        if ($file && $file->isValid()) {
            $name = $file->getRandomName();
            $file->move(ROOTPATH . 'public/uploads/documents', $name);
            $data['file_path'] = 'uploads/documents/' . $name;
        }
        unset($data['document_file'], $data['csrf_token_name']);
        $this->db->table('employee_documents')->insert($data);
        return redirect()->to("employees/view/{$id}#documents")->with('success', 'Document uploaded.');
    }

    public function storeBankDetail(int $id): ResponseInterface
    {
        $data = $this->request->getPost();
        $data['employee_id'] = $id;
        if (! empty($data['is_primary'])) {
            $this->db->table('employee_bank_details')->where('employee_id', $id)->update(['is_primary' => 0]);
        }
        unset($data['csrf_token_name']);
        $this->db->table('employee_bank_details')->insert($data);
        return redirect()->to("employees/view/{$id}#bank")->with('success', 'Bank detail added.');
    }

    public function storeEmergencyContact(int $id): ResponseInterface
    {
        $data = $this->request->getPost();
        $data['employee_id'] = $id;
        unset($data['csrf_token_name']);
        $this->db->table('employee_emergency_contacts')->insert($data);
        return redirect()->to("employees/view/{$id}#emergency")->with('success', 'Emergency contact added.');
    }

    // -------------------------------------------------------
    // AJAX
    // -------------------------------------------------------

    public function ajaxList(): ResponseInterface
    {
        $employees = $this->model->getEmployeeList($this->companyId, ['search' => $this->request->getGet('q')]);
        return $this->response->setJSON($employees);
    }

    public function ajaxSearch(): ResponseInterface
    {
        $q    = $this->request->getGet('q');
        $data = $this->model->getForSelect($this->companyId);
        if ($q) {
            $data = array_filter($data, fn($e) => stripos($e['name'], $q) !== false);
        }
        return $this->response->setJSON(array_values($data));
    }

    // -------------------------------------------------------
    // Helpers
    // -------------------------------------------------------

    private function getFormDropdowns(): array
    {
        $db = \Config\Database::connect();
        return [
            'departments'     => $db->table('departments')->where('company_id', $this->companyId)->where('is_active', 1)->orderBy('name')->get()->getResultArray(),
            'designations'    => $db->table('designations')->where('company_id', $this->companyId)->where('is_active', 1)->orderBy('name')->get()->getResultArray(),
            'branches'        => $db->table('branches')->where('company_id', $this->companyId)->where('is_active', 1)->orderBy('name')->get()->getResultArray(),
            'grades'          => $db->table('grades')->where('company_id', $this->companyId)->where('is_active', 1)->orderBy('name')->get()->getResultArray(),
            'employment_types'=> $db->table('employment_types')->where('is_active', 1)->orderBy('name')->get()->getResultArray(),
            'employees_list'  => $this->model->getForSelect($this->companyId),
        ];
    }
}
