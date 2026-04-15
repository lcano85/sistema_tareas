<?php

class User extends Model
{
    public function findByEmail($email)
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE email = ? AND deleted_at IS NULL');
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    public function getById($id)
    {
        $stmt = $this->db->prepare('SELECT u.*, t.name as team_name FROM users u LEFT JOIN teams t ON u.team_id = t.id WHERE u.id = ? AND u.deleted_at IS NULL');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function all()
    {
        $stmt = $this->db->query('SELECT u.*, t.name as team_name FROM users u LEFT JOIN teams t ON u.team_id = t.id WHERE u.deleted_at IS NULL ORDER BY u.name');
        return $stmt->fetchAll();
    }

    public function create($data)
    {
        $stmt = $this->db->prepare('INSERT INTO users (name, email, password, team_id, role, created_at) VALUES (?, ?, ?, ?, ?, NOW())');
        $password = password_hash($data['password'], PASSWORD_DEFAULT);
        $stmt->execute([$data['name'], $data['email'], $password, $data['team_id'], $data['role']]);
        return $this->db->lastInsertId();
    }
}
