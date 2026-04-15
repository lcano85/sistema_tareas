<?php

class History extends Model
{
    public function log($taskId, $userId, $message)
    {
        $stmt = $this->db->prepare('INSERT INTO task_history (task_id, user_id, message, created_at) VALUES (?, ?, ?, NOW())');
        $stmt->execute([$taskId, $userId, $message]);
    }

    public function forTask($taskId)
    {
        $stmt = $this->db->prepare('SELECT h.*, u.name as user_name FROM task_history h INNER JOIN users u ON h.user_id = u.id WHERE h.task_id = ? ORDER BY h.created_at DESC');
        $stmt->execute([$taskId]);
        return $stmt->fetchAll();
    }
}
