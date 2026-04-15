<?php

class AttachmentRepository extends Repository
{
    protected $table = 'attachments';

    public function getByTask($taskId)
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM attachments WHERE task_id = ? ORDER BY created_at DESC'
        );
        $stmt->execute([$taskId]);
        return $stmt->fetchAll();
    }

    public function createAttachment($taskId, $fileName, $originalName)
    {
        return $this->create([
            'task_id' => $taskId,
            'file_name' => $fileName,
            'original_name' => $originalName,
            'created_at' => date('Y-m-d H:i:s')
        ]);
    }
}
