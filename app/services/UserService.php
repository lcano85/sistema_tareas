<?php

class UserService
{
    private $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    /**
     * Obtener todos los usuarios activos
     */
    public function getAllActiveUsers()
    {
        return $this->userRepository->getAllActive();
    }

    /**
     * Obtener usuario con su equipo
     */
    public function getUserWithTeam($id)
    {
        return $this->userRepository->getWithTeam($id);
    }

    /**
     * Crear usuario
     */
    public function createUser($data)
    {
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['role'] = $data['role'] ?? 'user';

        return $this->userRepository->create($data);
    }

    /**
     * Actualizar usuario
     */
    public function updateUser($id, $data)
    {
        if (isset($data['password']) && !empty($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }

        return $this->userRepository->update($id, $data);
    }

    /**
     * Eliminar usuario (soft delete)
     */
    public function deleteUser($id)
    {
        return $this->userRepository->delete($id);
    }

    /**
     * Obtener usuario por ID
     */
    public function getUserById($id)
    {
        return $this->userRepository->getById($id);
    }
}
