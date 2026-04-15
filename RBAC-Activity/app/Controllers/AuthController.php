<?php
namespace App\Controllers;
use App\Controllers\BaseController;
use App\Models\UserModel;

class AuthController extends BaseController 
{
    public function index() 
    {
        return view('login');
    }

    public function auth() 
    {
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        $userModel = new UserModel();

        // Fixed join syntax and role name alias
        $found = $userModel->select('users.*, roles.name as role_name') 
                  ->join('roles', 'roles.id = users.role_id') 
                  ->where('email', $email)
                  ->first(); 

        if ($found && password_verify($password, $found['password'])) {
            // Inside AuthController.php -> auth() method
        session()->set('user', [
            'id'    => $found['id'],
            'name'  => $found['name'],
            'email' => $found['email'],
            'role'  => $found['role_name'], // Make sure this key is exactly 'role'
        ]);

            switch($found['role_name']) {
                case 'admin':
                case 'teacher':
                    return redirect()->to('/dashboard');
                case 'student':
                    return redirect()->to('/student/dashboard');
                default:
                    return redirect()->to('/login');
            }
        }

        return redirect()->back()->with('error', 'Invalid login credentials');
    }

    public function logout() 
    {
        session()->destroy();
        return redirect()->to('/login')->with('message', 'You have been logged out.');
    }

    public function unauthorized() 
    {
        return view('errors/unauthorized');
    }
}