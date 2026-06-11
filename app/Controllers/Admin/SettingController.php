<?php
namespace App\Controllers\Admin;
use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
class SettingController extends BaseController {
    public function index(): string {
        $settings = $this->db->table('system_settings')->where('company_id',$this->companyId)->orderBy('setting_key')->get()->getResultArray();
        $settingsMap = array_column($settings, 'setting_value', 'setting_key');
        return view('admin/settings', $this->viewData(['pageTitle'=>'System Settings','settings'=>$settings,'settingsMap'=>$settingsMap]));
    }
    public function update(): ResponseInterface {
        $keys = $this->request->getPost('keys') ?: [];
        $vals = $this->request->getPost('values') ?: [];
        foreach ($keys as $i => $key) {
            $val = $vals[$i] ?? '';
            $existing = $this->db->table('system_settings')->where('company_id',$this->companyId)->where('setting_key',$key)->get()->getRowArray();
            if ($existing) $this->db->table('system_settings')->where('id',$existing['id'])->update(['setting_value'=>$val]);
            else $this->db->table('system_settings')->insert(['company_id'=>$this->companyId,'setting_key'=>$key,'setting_value'=>$val]);
        }
        return $this->jsonSuccess('Settings saved successfully.');
    }
}
