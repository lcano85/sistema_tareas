<?php

class ColumnService
{
    private $columnRepository;

    public function __construct(ColumnRepository $columnRepository)
    {
        $this->columnRepository = $columnRepository;
    }

    /**
     * Obtener todas las columnas ordenadas
     */
    public function getAllColumns()
    {
        return $this->columnRepository->getAllOrdered();
    }

    /**
     * Actualizar el orden de las columnas
     */
    public function updateColumnOrder(array $orderedIds)
    {
        $orderMap = [];
        foreach ($orderedIds as $index => $id) {
            $orderMap[$index + 1] = (int) $id;
        }

        return $this->columnRepository->updateOrder($orderMap);
    }

    /**
     * Crear columna
     */
    public function createColumn($name, $sortOrder)
    {
        return $this->columnRepository->create([
            'name' => $name,
            'sort_order' => $sortOrder,
            'created_at' => date('Y-m-d H:i:s')
        ]);
    }

    /**
     * Actualizar columna
     */
    public function updateColumn($id, $name, $sortOrder)
    {
        return $this->columnRepository->update($id, [
            'name' => $name,
            'sort_order' => $sortOrder
        ]);
    }

    /**
     * Eliminar columna
     */
    public function deleteColumn($id)
    {
        return $this->columnRepository->delete($id);
    }

    /**
     * Obtener columna por ID
     */
    public function getColumnById($id)
    {
        return $this->columnRepository->getById($id);
    }
}
