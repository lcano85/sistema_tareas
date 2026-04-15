<?php

class Comment extends Model
{
    public function create($data)
    {
        $stmt = $this->db->prepare('INSERT INTO comments (task_id, user_id, comment, created_at) VALUES (?, ?, ?, NOW())');
        $stmt->execute([$data['task_id'], $data['user_id'], $data['comment']]);
        return $this->db->lastInsertId();
    }

    public function forTask($taskId)
    {
        $stmt = $this->db->prepare('SELECT c.*, u.name as user_name FROM comments c INNER JOIN users u ON c.user_id = u.id WHERE c.task_id = ? ORDER BY c.created_at DESC');
        $stmt->execute([$taskId]);
        return $stmt->fetchAll();
    }
}
