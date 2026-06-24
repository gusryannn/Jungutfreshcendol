<?php

namespace App\Controllers;

use App\Models\CustomerModel;

class CustomerAuth extends BaseController
{
    /**
     * Tampilkan halaman login/register customer
     */
    public function showLoginRegister()
    {
        // Jika sudah login, redirect ke menu
        if (session()->get('customer_logged_in')) {
            return redirect()->to('/menu');
        }

        $data = [
            'title'    => 'Masuk / Daftar',
            'redirect' => $this->request->getGet('redirect') ?? 'menu',
            'tab'      => $this->request->getGet('tab') ?? 'login',
        ];

        return view('customer/auth', $data);
    }

    /**
     * Proses register customer baru — langsung aktif, tanpa email verifikasi
     */
    public function register()
    {
        $customerModel = new CustomerModel();
        $session       = session();

        $name     = trim($this->request->getPost('name'));
        $email    = strtolower(trim($this->request->getPost('email')));
        $password = $this->request->getPost('password');
        $confirm  = $this->request->getPost('confirm_password');
        $redirect = $this->request->getPost('redirect') ?? 'menu';

        // Validasi dasar
        if (!$name || !$email || !$password || !$confirm) {
            $session->setFlashdata('reg_error', 'Semua field wajib diisi.');
            return redirect()->to('/customer/auth?tab=register&redirect=' . $redirect);
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $session->setFlashdata('reg_error', 'Format email tidak valid.');
            return redirect()->to('/customer/auth?tab=register&redirect=' . $redirect);
        }

        if (strlen($password) < 6) {
            $session->setFlashdata('reg_error', 'Password minimal 6 karakter.');
            return redirect()->to('/customer/auth?tab=register&redirect=' . $redirect);
        }

        if ($password !== $confirm) {
            $session->setFlashdata('reg_error', 'Konfirmasi password tidak cocok.');
            return redirect()->to('/customer/auth?tab=register&redirect=' . $redirect);
        }

        // Cek duplikasi email
        if ($customerModel->findByEmail($email)) {
            $session->setFlashdata('reg_error', 'Email sudah terdaftar. Silakan login.');
            return redirect()->to('/customer/auth?tab=login&redirect=' . $redirect);
        }

        // Simpan customer — langsung verified, tanpa token
        $customerId = $customerModel->insert([
            'name'           => $name,
            'email'          => $email,
            'password'       => password_hash($password, PASSWORD_DEFAULT),
            'email_verified' => 1,
        ]);

        if (!$customerId) {
            $session->setFlashdata('reg_error', 'Terjadi kesalahan, coba lagi.');
            return redirect()->to('/customer/auth?tab=register&redirect=' . $redirect);
        }

        // Langsung set session (auto-login setelah register)
        $session->set([
            'customer_logged_in' => true,
            'customer_id'        => $customerId,
            'customer_name'      => $name,
            'customer_email'     => $email,
        ]);

        $session->setFlashdata('login_success', 'Selamat datang, ' . $name . '! Akun berhasil dibuat. 🎉');

        $safeRedirect = in_array($redirect, ['menu', 'cart', '']) ? $redirect : 'menu';
        return redirect()->to('/' . $safeRedirect);
    }

    /**
     * Proses login customer
     */
    public function login()
    {
        $customerModel = new CustomerModel();
        $session       = session();

        $email    = strtolower(trim($this->request->getPost('email')));
        $password = $this->request->getPost('password');
        $redirect = $this->request->getPost('redirect') ?? 'menu';

        if (!$email || !$password) {
            $session->setFlashdata('login_error', 'Email dan password wajib diisi.');
            return redirect()->to('/customer/auth?tab=login&redirect=' . $redirect);
        }

        $customer = $customerModel->findByEmail($email);

        if (!$customer) {
            $session->setFlashdata('login_error', 'Email tidak terdaftar.');
            return redirect()->to('/customer/auth?tab=login&redirect=' . $redirect);
        }

        if (!password_verify($password, $customer['password'])) {
            $session->setFlashdata('login_error', 'Password salah.');
            return redirect()->to('/customer/auth?tab=login&redirect=' . $redirect);
        }

        // Set session customer
        $session->set([
            'customer_logged_in' => true,
            'customer_id'        => $customer['id'],
            'customer_name'      => $customer['name'],
            'customer_email'     => $customer['email'],
        ]);

        $safeRedirect = in_array($redirect, ['menu', 'cart', '']) ? $redirect : 'menu';
        return redirect()->to('/' . $safeRedirect);
    }

    /**
     * Logout customer
     */
    public function logout()
    {
        $session = session();
        $session->remove('customer_logged_in');
        $session->remove('customer_id');
        $session->remove('customer_name');
        $session->remove('customer_email');

        return redirect()->to('/');
    }

    /**
     * AJAX endpoint: cek apakah customer sudah login
     */
    public function checkLogin()
    {
        if (session()->get('customer_logged_in')) {
            return $this->response->setJSON([
                'logged_in' => true,
                'name'      => session()->get('customer_name'),
            ]);
        }
        return $this->response->setJSON(['logged_in' => false]);
    }
}
