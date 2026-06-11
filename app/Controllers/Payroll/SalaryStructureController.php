<?php
namespace App\Controllers\Payroll;
use App\Controllers\BaseController;
class SalaryStructureController extends BaseController {
    public function index(): string { return view("partials/coming_soon", $this->viewData(["pageTitle" => "Salary Structures"])); }
    public function create(): string { return $this->index(); }
    public function store() { return redirect()->back(); }
    public function edit(int $id): string { return $this->index(); }
    public function update(int $id) { return redirect()->back(); }
    public function delete(int $id) { return $this->jsonSuccess("Deleted."); }
    public function view(int $id): string { return $this->index(); }
    public function approve(int $id) { return redirect()->back(); }
    public function reject(int $id) { return redirect()->back(); }
    public function cancel(int $id) { return redirect()->back(); }
}
