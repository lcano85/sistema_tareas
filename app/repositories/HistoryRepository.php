<?php

class HistoryRepository extends Repository
{
    protected $table = 'task_history';

    public function getByTask($taskId)
    {
        $stmt = $this->db->prepare(
            'SELECT h.*, u.name as user_name FROM task_history h
            LEFT JOIN users u ON h.user_id = u.id
            WHERE h.task_id = ? ORDER BY h.created_at DESC'
        );
        $stmt->execute([$taskId]);
        return $stmt->fetchAll();
    }

    public function logTaskChange($taskId, $userId, $message)
    {
        return $this->create([
            'task_id' => $taskId,
            'user_id' => $userId,
            'message' => $message,
            'created_at' => date('Y-m-d H:i:s')
        ]);
    }
}
