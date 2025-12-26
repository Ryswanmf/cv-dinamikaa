<?php

namespace App\Controllers;

use App\Models\UserModel;

class Login extends BaseController
{
    public function index()
    {
        if (session()->get('admin_logged_in')) {
            return redirect()->to('/admin');
        }

        if ($this->request->getMethod() == 'post') {
            $username = $this->request->getPost('username');
            $password = $this->request->getPost('password');

            $userModel = new UserModel();
            $user = $userModel->where('username', $username)->first();

            if ($user) {
                if (password_verify($password, $user['password'])) {
                    session()->set([
                        'admin_logged_in' => true,
                        'user_id' => $user['id'],
                        'user_name' => $user['name']
                    ]);
                    return redirect()->to('/admin');
                }
            }
            
            session()->setFlashdata('error', 'Invalid username or password');
            return redirect()->to('/login');
        }

        return view('admin/login');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}