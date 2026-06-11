<?php
namespace App\Controllers\Training;
use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class ProgramController extends BaseController
{
    public function index(): string
    {
        $programs = $this->db->table('training_programs')
            ->where('company_id', $this->companyId)
            ->orderBy('name')
            ->get()->getResultArray();

        foreach ($programs as &$p) {
            $p['schedule_count'] = $this->db->table('training_schedules')
                ->where('training_program_id', $p['id'])->countAllResults();
        }

        return view('training/programs', $this->viewData([
            'pageTitle' => 'Training Programs',
            'programs'  => $programs,
        ]));
    }

    public function store(): ResponseInterface
    {
        $id = $this->request->getPost('id');
        $data = [
            'company_id'     => $this->companyId,
            'name'           => $this->request->getPost('name'),
            'code'           => $this->request->getPost('code'),
            'category'       => $this->request->getPost('category'),
            'description'    => $this->request->getPost('description'),
            'duration_hours' => $this->request->getPost('duration_hours') ?: 0,
            'training_type'  => $this->request->getPost('training_type') ?: 'Internal',
            'is_mandatory'   => $this->request->getPost('is_mandatory') ? 1 : 0,
            'is_active'      => 1,
        ];
        if ($id) {
            $this->db->table('training_programs')->where('id', $id)->update($data);
            return $this->jsonSuccess('Program updated.');
        }
        $this->db->table('training_programs')->insert($data);
        return $this->jsonSuccess('Program created.');
    }

    public function update(int $id): ResponseInterface
    {
        $this->db->table('training_programs')->where('id', $id)->update([
            'is_active' => $this->request->getPost('is_active'),
        ]);
        return $this->jsonSuccess('Updated.');
    }
}
