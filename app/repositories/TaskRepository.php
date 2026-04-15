<?php

class TaskRepository extends Repository
{
    protected $table = 'tasks';

    public function getWithRelations($id)
    {
        $stmt = $this->db->prepare(
            'SELECT t.*, c.name as column_name, u.name as assigned_user, team.name as assigned_team, creator.name as creator_name, parent.title as parent_task_title
            FROM tasks t
            LEFT JOIN columns c ON t.column_id = c.id
            LEFT JOIN users u ON t.assigned_user_id = u.id
            LEFT JOIN teams team ON t.assigned_team_id = team.id
            LEFT JOIN users creator ON t.created_by = creator.id
            LEFT JOIN tasks parent ON t.parent_task_id = parent.id
            WHERE t.id = ? AND t.deleted_at IS NULL'
        );
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function getAllWithRelations()
    {
        $stmt = $this->db->prepare(
            'SELECT t.*, c.name as column_name, u.name as assigned_user, team.name as assigned_team, creator.name as creator_name, parent.title as parent_task_title
            FROM tasks t
            LEFT JOIN columns c ON t.column_id = c.id
            LEFT JOIN users u ON t.assigned_user_id = u.id
            LEFT JOIN teams team ON t.assigned_team_id = team.id
            LEFT JOIN users creator ON t.created_by = creator.id
            LEFT JOIN tasks parent ON t.parent_task_id = parent.id
            WHERE t.deleted_at IS NULL ORDER BY t.created_at DESC'
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getChildTasks($parentId)
    {
        $stmt = $this->db->prepare(
            'SELECT id, title FROM tasks WHERE parent_task_id = ? AND deleted_at IS NULL'
        );
        $stmt->execute([$parentId]);
        return $stmt->fetchAll();
    }

    public function getByColumn($columnId)
    {
        $stmt = $this->db->prepare(
            'SELECT t.*, u.name as assigned_user, team.name as assigned_team, parent.title as parent_task_title
            FROM tasks t
            LEFT JOIN users u ON t.assigned_user_id = u.id
            LEFT JOIN teams team ON t.assigned_team_id = team.id
            LEFT JOIN tasks parent ON t.parent_task_id = parent.id
            WHERE t.column_id = ? AND t.deleted_at IS NULL ORDER BY t.created_at DESC'
        );
        $stmt->execute([$columnId]);
        return $stmt->fetchAll();
    }

    public function getDueTasksForAdmin($daysThreshold = 2)
    {
        $stmt = $this->db->prepare(
            'SELECT t.* FROM tasks t
            WHERE t.deleted_at IS NULL 
            AND t.end_date IS NOT NULL
            AND DATE(t.end_date) <= DATE_ADD(CURDATE(), INTERVAL ? DAY)
            AND DATE(t.end_date) >= CURDATE()
            ORDER BY t.end_date ASC'
        );
        $stmt->execute([$daysThreshold]);
        return $stmt->fetchAll();
    }
}
