<?php 
namespace App\Controllers\Admin;
use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\RoleModel;

class UserAdminController extends BaseController 
{
    public function index() 
    {
        $userModel = new UserModel();
        $roleModel = new RoleModel();

        // Fixed method chaining
        $data['users'] = $userModel->select('users.*, roles.label as role_label')
            ->join('roles', 'roles.id = users.role_id')
            ->findAll();

        $data['roles'] = $roleModel->findAll();
        return view('admin/users/index', $data);
    }

    public function updateRole() 
    {
        $model = new UserModel();
        $userId = $this->request->getPost('user_id');
        $roleId = $this->request->getPost('role_id');
        
        $model->update($userId, ['role_id' => $roleId]);
        return redirect()->back();
    }
}