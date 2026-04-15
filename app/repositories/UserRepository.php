<?php

class UserRepository extends Repository
{
    protected $table = 'users';

    public function findByEmail($email)
    {
        return $this->findBy('email', $email);
    }

    public function getAllActive()
    {
        $stmt = $this->db->query(
            'SELECT u.*, t.name as team_name FROM users u
            LEFT JOIN teams t ON u.team_id = t.id
            WHERE u.deleted_at IS NULL
            ORDER BY u.name ASC'
        );
        return $stmt->fetchAll();
    }

    public function getWithTeam($id)
    {
        $stmt = $this->db->prepare(
            'SELECT u.*, t.name as team_name FROM users u
            LEFT JOIN teams t ON u.team_id = t.id
            WHERE u.id = ? AND u.deleted_at IS NULL'
        );
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
}
