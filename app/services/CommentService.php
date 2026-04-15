<?php

class CommentService
{
    private $commentRepository;
    private $historyRepository;

    public function __construct(
        CommentRepository $commentRepository,
        HistoryRepository $historyRepository
    ) {
        $this->commentRepository = $commentRepository;
        $this->historyRepository = $historyRepository;
    }

    /**
     * Crear un comentario
     */
    public function createComment($taskId, $userId, $comment)
    {
        $commentId = $this->commentRepository->createWithUser($taskId, $userId, $comment);

        $this->historyRepository->logTaskChange(
            $taskId,
            $userId,
            'Se agregó un comentario'
        );

        return $commentId;
    }

    /**
     * Obtener comentarios de una tarea
     */
    public function getTaskComments($taskId)
    {
        return $this->commentRepository->getByTask($taskId);
    }

    /**
     * Obtener un comentario por ID
     */
    public function getComment($id)
    {
        return $this->commentRepository->getById($id);
    }
}
