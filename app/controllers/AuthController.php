<?php
class AuthController extends Controller
{
    public function showLogin(): void
    {
        if (Auth::check()) $this->redirect('dashboard');
        $this->view('auth/login', ['title' => 'Masuk'], 'auth');
    }

    public function login(): void
    {
        $username = $this->input('username');
        $password = (string)($_POST['password'] ?? '');

        if ($username === '' || $password === '') {
            $this->flash('danger', 'Username dan password wajib diisi.');
            $this->redirect('login');
        }

        $error = Auth::attempt($username, $password);
        if ($error !== null) {
            $this->flash('danger', $error);
            $this->redirect('login');
        }
        $this->redirect('dashboard');
    }

    public function logout(): void
    {
        Auth::logout();
        Auth::startSession();
        $this->flash('success', 'Anda telah keluar dari sistem.');
        $this->redirect('login');
    }
}
