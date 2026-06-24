<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\StaffModel;

class Auth extends BaseController
{
    public function login()
    {
        // Redirect if already logged in
        if (session()->get('isLoggedIn')) {
            $role = strtolower(trim(session()->get('role') ?? ''));
            return redirect()->to($role === 'admin' ? '/admin' : '/kurir');
        }

        return view('auth/login');
    }

    public function loginProcess()
    {
        $session = session();
        $staffModel = new StaffModel();

        $username = $this->request->getVar('username');
        $password = $this->request->getVar('password');

        $user = $staffModel->where('username', $username)->first();

        if ($user) {
            $pass = $user['password'];
            if (password_verify($password, $pass)) {
                $ses_data = [
                    'id'         => $user['id'],
                    'username'   => $user['username'],
                    'role'       => $user['role'],
                    'isLoggedIn' => true
                ];
                $session->set($ses_data);
                
                // Redirect based on role
                $role = strtolower(trim($user['role'] ?? ''));
                if ($role === 'admin') {
                    return redirect()->to('/admin');
                } else {
                    return redirect()->to('/kurir');
                }
            } else {
                $session->setFlashdata('error', 'Wrong Password');
                return redirect()->to('/auth/login');
            }
        } else {
            $session->setFlashdata('error', 'Username not found');
            return redirect()->to('/auth/login');
        }
    }


    public function logout()
    {
        $session = session();
        $session->destroy();
        return redirect()->to('/auth/login');
    }
}
