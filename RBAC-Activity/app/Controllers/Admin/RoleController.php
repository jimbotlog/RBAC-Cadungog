<?php 
namespace App\Controllers\Admin;
use App\Controllers\BaseController;
use App\Models\RoleModel;

class RoleController extends BaseController 
{
    public function index() 
    {
        $roleModel = new RoleModel();
        $data['roles'] = $roleModel->findAll();
        return view('admin/roles/index', $data);
    }
}