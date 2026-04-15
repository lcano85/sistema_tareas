<?php

class TeamRepository extends Repository
{
    protected $table = 'teams';

    public function getAllActive()
    {
        $stmt = $this->db->query("SELECT * FROM {$this->table} WHERE deleted_at IS NULL ORDER BY name ASC");
        return $stmt->fetchAll();
    }
}
