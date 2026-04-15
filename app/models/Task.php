<?php

class Task extends Model
{
    public function create($data)
    {
        $stmt = $this->db->prepare(
            'INSERT INTO tasks (title, description, column_id, assigned_user_id, assigned_team_id, priority, pr_link, start_date, end_date, created_by, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())'
        );
        $stmt->execute([
            $data['title'],
            $data['description'],
            $data['column_id'],
            $data['assigned_user_id'],
            $data['assigned_team_id'],
            $data['priority'],
            $data['pr_link'],
            $data['start_date'],
            $data['end_date'],
            $data['created_by'],
        ]);
        return $this->db->lastInsertId();
    }

    public function update($id, $data)
    {
        $stmt = $this->db->prepare(
            'UPDATE tasks SET title = ?, description = ?, column_id = ?, assigned_user_id = ?, assigned_team_id = ?, priority = ?, pr_link = ?, start_date = ?, end_date = ?, updated_at = NOW() WHERE id = ?'
        );
        $stmt->execute([
            $data['title'],
            $data['description'],
            $data['column_id'],
            $data['assigned_user_id'],
            $data['assigned_team_id'],
            $data['priority'],
            $data['pr_link'],
            $data['start_date'],
            $data['end_date'],
            $id,
        ]);
    }

    public function getById($id)
    {
        $stmt = $this->db->prepare(
            'SELECT t.*, c.name as column_name, u.name as assigned_user, team.name as assigned_team, creator.name as creator_name
            FROM tasks t
            LEFT JOIN columns c ON t.column_id = c.id
            LEFT JOIN users u ON t.assigned_user_id = u.id
            LEFT JOIN teams team ON t.assigned_team_id = team.id
            LEFT JOIN users creator ON t.created_by = creator.id
            WHERE t.id = ? AND t.deleted_at IS NULL'
        );
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function all()
    {
        $stmt = $this->db->query(
            'SELECT t.*, c.name as column_name, u.name as assigned_user, team.name as assigned_team FROM tasks t
             LEFT JOIN columns c ON t.column_id = c.id
             LEFT JOIN users u ON t.assigned_user_id = u.id
             LEFT JOIN teams team ON t.assigned_team_id = team.id
             WHERE t.deleted_at IS NULL ORDER BY t.end_date ASC'
        );
        return $stmt->fetchAll();
    }

    public function getBoardTasks($user)
    {
        if ($user['role'] === 'admin') {
            return $this->all();
        }

        $stmt = $this->db->prepare(
            'SELECT t.*, c.name as column_name, u.name as assigned_user, team.name as assigned_team FROM tasks t
             LEFT JOIN columns c ON t.column_id = c.id
             LEFT JOIN users u ON t.assigned_user_id = u.id
             LEFT JOIN teams team ON t.assigned_team_id = team.id
             WHERE t.deleted_at IS NULL AND (t.assigned_user_id = ? OR t.assigned_team_id = ? OR t.created_by = ?) ORDER BY t.end_date ASC'
        );
        $stmt->execute([$user['id'], $user['team_id'], $user['id']]);
        return $stmt->fetchAll();
    }

    public function moveToColumn($id, $columnId)
    {
        $stmt = $this->db->prepare('UPDATE tasks SET column_id = ?, updated_at = NOW() WHERE id = ?');
        $stmt->execute([$columnId, $id]);
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare('UPDATE tasks SET deleted_at = NOW() WHERE id = ?');
        $stmt->execute([$id]);
    }

    public function dueSoon($days = 2)
    {
        $stmt = $this->db->prepare('SELECT t.*, u.name as assigned_user FROM tasks t LEFT JOIN users u ON t.assigned_user_id = u.id WHERE t.deleted_at IS NULL AND t.end_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL ? DAY)');
        $stmt->execute([$days]);
        return $stmt->fetchAll();
    }
}
