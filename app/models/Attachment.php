<?php

class Attachment extends Model
{
    public function create($data)
    {
        $stmt = $this->db->prepare('INSERT INTO attachments (task_id, file_name, original_name, created_at) VALUES (?, ?, ?, NOW())');
        $stmt->execute([$data['task_id'], $data['file_name'], $data['original_name']]);
        return $this->db->lastInsertId();
    }

    public function forTask($taskId)
    {
        $stmt = $this->db->prepare('SELECT * FROM attachments WHERE task_id = ? ORDER BY created_at DESC');
        $stmt->execute([$taskId]);
        return $stmt->fetchAll();
    }
}
