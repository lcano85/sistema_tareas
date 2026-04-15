<?php

class ColumnModel extends Model
{
    public function all()
    {
        $stmt = $this->db->query('SELECT * FROM columns ORDER BY sort_order, id');
        return $stmt->fetchAll();
    }

    public function create($data)
    {
        $stmt = $this->db->prepare('INSERT INTO columns (name, sort_order, created_at) VALUES (?, ?, NOW())');
        $sortOrder = (int)($data['sort_order'] ?? 0);
        $stmt->execute([$data['name'], $sortOrder]);
        return $this->db->lastInsertId();
    }
}
