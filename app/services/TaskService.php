<?php

class TaskService
{
    private $taskRepository;
    private $historyRepository;
    private $attachmentRepository;
    private $notificationRepository;

    public function __construct(
        TaskRepository $taskRepository,
        HistoryRepository $historyRepository,
        AttachmentRepository $attachmentRepository,
        NotificationRepository $notificationRepository
    ) {
        $this->taskRepository = $taskRepository;
        $this->historyRepository = $historyRepository;
        $this->attachmentRepository = $attachmentRepository;
        $this->notificationRepository = $notificationRepository;
    }

    /**
     * Crear una nueva tarea
     */
    public function createTask($data)
    {
        $data['created_at'] = date('Y-m-d H:i:s');
        $taskId = $this->taskRepository->create($data);

        // Registrar en el historial
        $this->historyRepository->logTaskChange(
            $taskId,
            $data['created_by'],
            'Tarea creada'
        );

        return $taskId;
    }

    /**
     * Actualizar una tarea
     */
    public function updateTask($id, $data)
    {
        unset($data['id']);
        $data['updated_at'] = date('Y-m-d H:i:s');

        $this->taskRepository->update($id, $data);

        // Registrar en el historial
        global $currentUserId;
        $this->historyRepository->logTaskChange(
            $id,
            $_SESSION['user']['id'] ?? 1,
            'Tarea actualizada'
        );

        return true;
    }

    /**
     * Obtener una tarea con relaciones
     */
    public function getTaskWithRelations($id)
    {
        return $this->taskRepository->getWithRelations($id);
    }

    /**
     * Obtener todas las tareas con relaciones
     */
    public function getAllTasksWithRelations()
    {
        return $this->taskRepository->getAllWithRelations();
    }

    /**
     * Obtener tareas por columna
     */
    public function getTasksByColumn($columnId)
    {
        return $this->taskRepository->getByColumn($columnId);
    }

    /**
     * Obtener tareas hijas de una tarea padre
     */
    public function getChildTasks($parentId)
    {
        return $this->taskRepository->getChildTasks($parentId);
    }

    /**
     * Obtener tareas próximas a vencer
     */
    public function getDueTasksForAdmin($daysThreshold = 2)
    {
        $tasks = $this->taskRepository->getDueTasksForAdmin($daysThreshold);

        // Crear notificaciones para el administrador
        foreach ($tasks as $task) {
            $this->createNotificationIfNotExists($task['id']);
        }

        return $tasks;
    }

    /**
     * Crear notificación si no existe
     */
    private function createNotificationIfNotExists($taskId)
    {
        $existing = $this->notificationRepository->findBy('task_id', $taskId);
        if (!$existing) {
            $task = $this->taskRepository->getById($taskId);
            $this->notificationRepository->createNotification(
                $taskId,
                "La tarea '{$task['title']}' vence en breve"
            );
        }
    }

    /**
     * Eliminar una tarea (solo admin)
     */
    public function deleteTask($id)
    {
        return $this->taskRepository->delete($id);
    }

    /**
     * Determina si el usuario puede modificar o comentar la tarea
     */
    public function canModifyTask(array $task, array $user)
    {
        return $user['role'] === 'admin'
            || $task['created_by'] === $user['id']
            || $task['assigned_user_id'] === $user['id'];
    }

    public function canCommentTask(array $task, array $user)
    {
        return $this->canModifyTask($task, $user);
    }

    /**
     * Mover tarea a otra columna
     */
    public function moveTaskToColumn($taskId, $targetColumnId, $userId, $message = null)
    {
        $this->taskRepository->update($taskId, [
            'column_id' => $targetColumnId,
            'updated_at' => date('Y-m-d H:i:s')
        ]);

        $this->historyRepository->logTaskChange(
            $taskId,
            $userId,
            $message ?? "Tarea movida a otra columna"
        );

        return true;
    }
}
