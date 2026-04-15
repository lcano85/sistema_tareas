<?php

interface IRepository
{
    /**
     * Obtener todos los registros
     */
    public function all();

    /**
     * Obtener un registro por ID
     */
    public function getById($id);

    /**
     * Crear un nuevo registro
     */
    public function create($data);

    /**
     * Actualizar un registro
     */
    public function update($id, $data);

    /**
     * Eliminar un registro (soft delete)
     */
    public function delete($id);

    /**
     * Encontrar por columna
     */
    public function findBy($column, $value);
}
