<?php

class CommentRepository extends Repository
{
    protected $table = 'comments';

    public function getByTask($taskId)
    {
        $stmt = $this->db->prepare(
            'SELECT c.*, u.name as user_name FROM comments c
            LEFT JOIN users u ON c.user_id = u.id
            WHERE c.task_id = ? ORDER BY c.created_at DESC'
        );
        $stmt->execute([$taskId]);
        return $stmt->fetchAll();
    }

    public function createWithUser($taskId, $userId, $comment)
    {
        return $this->create([
            'task_id' => $taskId,
            'user_id' => $userId,
            'comment' => $comment,
            'created_at' => date('Y-m-d H:i:s')
        ]);
    }
}
