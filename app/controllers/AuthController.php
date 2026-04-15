<?php

class AuthController extends Controller
{
    private $authService;

    public function __construct()
    {
        $this->authService = $this->service('AuthService');
    }

    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $password = trim($_POST['password'] ?? '');

            $user = $this->authService->authenticate($email, $password);

            if ($user) {
                $this->authService->login($user);
                $this->redirect('board');
            }

            $error = 'Correo o contraseña inválidos';
            $this->view('auth/login', compact('error'));
            return;
        }

        $this->view('auth/login');
    }

    public function logout()
    {
        $this->authService->logout();
        header('Location: index.php?route=login');
        exit;
    }
}
