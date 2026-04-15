<?php

abstract class Repository implements IRepository
{
    protected $db;
    protected $table;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    private static $deletedAtCache = [];

    protected function hasDeletedAt()
    {
        if (isset(self::$deletedAtCache[$this->table])) {
            return self::$deletedAtCache[$this->table];
        }

        $stmt = $this->db->prepare("SHOW COLUMNS FROM {$this->table} LIKE 'deleted_at'");
        $stmt->execute();
        $exists = (bool) $stmt->fetch();

        return self::$deletedAtCache[$this->table] = $exists;
    }

    public function all()
    {
        if ($this->hasDeletedAt()) {
            $stmt = $this->db->query("SELECT * FROM {$this->table} WHERE deleted_at IS NULL");
        } else {
            $stmt = $this->db->query("SELECT * FROM {$this->table}");
        }
        return $stmt->fetchAll();
    }

    public function getById($id)
    {
        if ($this->hasDeletedAt()) {
            $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = ? AND deleted_at IS NULL");
        } else {
            $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        }
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($data)
    {
        $columns = array_keys($data);
        $placeholders = array_fill(0, count($columns), '?');

        $sql = "INSERT INTO {$this->table} (" . implode(',', $columns) . ") VALUES (" . implode(',', $placeholders) . ")";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(array_values($data));

        return $this->db->lastInsertId();
    }

    public function update($id, $data)
    {
        $columns = array_keys($data);
        $setParts = array_map(fn($col) => "$col = ?", $columns);

        $sql = "UPDATE {$this->table} SET " . implode(',', $setParts) . " WHERE id = ?";
        $values = array_merge(array_values($data), [$id]);

        $stmt = $this->db->prepare($sql);
        return $stmt->execute($values);
    }

    public function delete($id)
    {
        if ($this->hasDeletedAt()) {
            $stmt = $this->db->prepare("UPDATE {$this->table} SET deleted_at = NOW() WHERE id = ?");
            return $stmt->execute([$id]);
        }

        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function findBy($column, $value)
    {
        if ($this->hasDeletedAt()) {
            $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE {$column} = ? AND deleted_at IS NULL");
        } else {
            $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE {$column} = ?");
        }
        $stmt->execute([$value]);
        return $stmt->fetch();
    }

    /**
     * Obtener registros sin considerar soft delete
     */
    public function allWithDeleted()
    {
        $stmt = $this->db->query("SELECT * FROM {$this->table}");
        return $stmt->fetchAll();
    }

    /**
     * Restaurar un registro eliminado
     */
    public function restore($id)
    {
        if (!$this->hasDeletedAt()) {
            return false;
        }

        $stmt = $this->db->prepare("UPDATE {$this->table} SET deleted_at = NULL WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
