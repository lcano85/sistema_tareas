<?php

class Notification extends Model
{
    public function forAdmin($user)
    {
        if ($user['role'] !== 'admin') {
            return [];
        }

        $stmt = $this->db->query('SELECT n.*, t.title as task_title FROM notifications n LEFT JOIN tasks t ON n.task_id = t.id WHERE n.is_read = 0 ORDER BY n.created_at DESC');
        return $stmt->fetchAll();
    }

    public function create($data)
    {
        $stmt = $this->db->prepare('INSERT INTO notifications (task_id, message, created_at) VALUES (?, ?, NOW())');
        $stmt->execute([$data['task_id'], $data['message']]);
    }

    public function existsForTask($taskId, $message)
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM notifications WHERE task_id = ? AND message = ?');
        $stmt->execute([$taskId, $message]);
        return $stmt->fetchColumn() > 0;
    }

    public function markRead($id)
    {
        $stmt = $this->db->prepare('UPDATE notifications SET is_read = 1 WHERE id = ?');
        $stmt->execute([$id]);
    }
}
