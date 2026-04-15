<?php

class Team extends Model
{
    public function all()
    {
        $stmt = $this->db->query('SELECT * FROM teams ORDER BY name');
        return $stmt->fetchAll();
    }

    public function getById($id)
    {
        $stmt = $this->db->prepare('SELECT * FROM teams WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($data)
    {
        $stmt = $this->db->prepare('INSERT INTO teams (name, created_at) VALUES (?, NOW())');
        $stmt->execute([$data['name']]);
        return $this->db->lastInsertId();
    }
}
