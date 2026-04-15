<?php

class ColumnRepository extends Repository
{
    protected $table = 'columns';

    public function getAllOrdered()
    {
        $stmt = $this->db->query("SELECT * FROM {$this->table} WHERE deleted_at IS NULL ORDER BY sort_order ASC");
        return $stmt->fetchAll();
    }

    public function updateOrder(array $orderMap)
    {
        $stmt = $this->db->prepare("UPDATE {$this->table} SET sort_order = ? WHERE id = ?");

        foreach ($orderMap as $sortOrder => $id) {
            $stmt->execute([$sortOrder, $id]);
        }

        return true;
    }
}
