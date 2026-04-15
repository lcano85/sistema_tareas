<?php

class NotificationRepository extends Repository
{
    protected $table = 'notifications';

    public function getUnread()
    {
        $stmt = $this->db->prepare(
            'SELECT n.*, t.title as task_title FROM notifications n
            LEFT JOIN tasks t ON n.task_id = t.id
            WHERE n.is_read = 0 ORDER BY n.created_at DESC'
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function createNotification($taskId, $message)
    {
        return $this->create([
            'task_id' => $taskId,
            'message' => $message,
            'is_read' => 0,
            'created_at' => date('Y-m-d H:i:s')
        ]);
    }

    public function markAsRead($id)
    {
        $stmt = $this->db->prepare("UPDATE {$this->table} SET is_read = 1 WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function markAllAsRead()
    {
        $stmt = $this->db->prepare("UPDATE {$this->table} SET is_read = 1 WHERE is_read = 0");
        return $stmt->execute();
    }
}
