<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;

class Auth extends Controller
{
    protected UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        helper(['form', 'url']);
    }

    public function login()
    {
        if (session()->get('user_id')) {
            return redirect()->to(base_url('dashboard'));
        }
        return view('auth/login');
    }

    public function doLogin()
    {
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required|min_length[6]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $email    = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        $remember = $this->request->getPost('remember');

        $user = $this->userModel->findByEmail($email);

        if (!$user || !$this->userModel->verifyPassword($password, $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'E-mail ou senha incorretos.');
        }

        if (!$user['status']) {
            return redirect()->back()->with('error', 'Sua conta está desativada. Contate o administrador.');
        }

        $this->userModel->updateLastLogin($user['id']);

        $sessionData = [
            'user_id'     => $user['id'],
            'user_name'   => $user['name'],
            'user_email'  => $user['email'],
            'user_avatar' => $user['avatar'],
            'user_role'   => $user['role'],
            'logged_in'   => true,
        ];

        session()->set($sessionData);

        if ($remember) {
            set_cookie('taskflow_remember', $user['id'], 60 * 60 * 24 * 30);
        }

        return redirect()->to(base_url('dashboard'))->with('success', 'Bem-vindo(a), ' . $user['name'] . '!');
    }

    public function register()
    {
        if (session()->get('user_id')) {
            return redirect()->to(base_url('dashboard'));
        }
        return view('auth/register');
    }

    public function doRegister()
    {
        $rules = [
            'name'             => 'required|min_length[2]|max_length[100]',
            'email'            => 'required|valid_email|is_unique[users.email]',
            'password'         => 'required|min_length[6]',
            'confirm_password' => 'required|matches[password]',
        ];

        $messages = [
            'email'            => ['is_unique' => 'Este e-mail já está cadastrado.'],
            'confirm_password' => ['matches'   => 'As senhas não conferem.'],
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'name'     => $this->request->getPost('name'),
            'email'    => $this->request->getPost('email'),
            'password' => $this->request->getPost('password'),
            'role'     => 'member',
            'status'   => 1,
        ];

        $this->userModel->insert($data);

        return redirect()->to(base_url('login'))->with('success', 'Conta criada! Faça login para continuar.');
    }

    public function logout()
    {
        session()->destroy();
        delete_cookie('taskflow_remember');
        return redirect()->to(base_url('login'))->with('success', 'Você saiu da sua conta.');
    }

    public function forgotPassword()
    {
        return view('auth/forgot_password');
    }

    public function doForgotPassword()
    {
        $email = $this->request->getPost('email');
        $user  = $this->userModel->where('email', $email)->first();

        // Always show success to prevent enumeration
        $msg = 'Se este e-mail estiver cadastrado, você receberá as instruções em breve.';

        if ($user) {
            $token   = bin2hex(random_bytes(32));
            $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));

            $this->userModel->update($user['id'], [
                'reset_token'   => $token,
                'reset_expires' => $expires,
            ]);

            // TODO: send email with reset link
            // base_url("reset-password/{$token}")
        }

        return redirect()->to(base_url('login'))->with('success', $msg);
    }

    public function resetPassword(string $token)
    {
        $user = $this->userModel
            ->where('reset_token', $token)
            ->where('reset_expires >', date('Y-m-d H:i:s'))
            ->first();

        if (!$user) {
            return redirect()->to(base_url('forgot-password'))->with('error', 'Token inválido ou expirado.');
        }

        return view('auth/reset_password', ['token' => $token]);
    }

    public function doResetPassword()
    {
        $token    = $this->request->getPost('token');
        $password = $this->request->getPost('password');
        $confirm  = $this->request->getPost('confirm_password');

        if ($password !== $confirm) {
            return redirect()->back()->with('error', 'As senhas não conferem.');
        }

        $user = $this->userModel
            ->where('reset_token', $token)
            ->where('reset_expires >', date('Y-m-d H:i:s'))
            ->first();

        if (!$user) {
            return redirect()->to(base_url('forgot-password'))->with('error', 'Token inválido ou expirado.');
        }

        $this->userModel->update($user['id'], [
            'password'      => $password,
            'reset_token'   => null,
            'reset_expires' => null,
        ]);

        return redirect()->to(base_url('login'))->with('success', 'Senha alterada com sucesso!');
    }
}
