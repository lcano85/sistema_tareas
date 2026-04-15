<?php

class AuthService
{
    private $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    /**
     * Autenticar usuario
     */
    public function authenticate($email, $password)
    {
        $user = $this->userRepository->findByEmail($email);

        if (!$user || !password_verify($password, $user['password'])) {
            return null;
        }

        return $user;
    }

    /**
     * Registrar usuario en sesión
     */
    public function login($user)
    {
        $_SESSION['user'] = $user;
    }

    /**
     * Cerrar sesión
     */
    public function logout()
    {
        session_destroy();
    }

    /**
     * Verificar si el usuario está autenticado
     */
    public function isAuthenticated()
    {
        return isset($_SESSION['user']);
    }

    /**
     * Obtener usuario actual
     */
    public function getCurrentUser()
    {
        return $_SESSION['user'] ?? null;
    }

    /**
     * Verificar si el usuario es administrador
     */
    public function isAdmin()
    {
        return $this->getCurrentUser() && $this->getCurrentUser()['role'] === 'admin';
    }
}
