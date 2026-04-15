<?php

class NotificationService
{
    private $notificationRepository;

    public function __construct(NotificationRepository $notificationRepository)
    {
        $this->notificationRepository = $notificationRepository;
    }

    /**
     * Obtener notificaciones no leídas
     */
    public function getUnreadNotifications()
    {
        return $this->notificationRepository->getUnread();
    }

    /**
     * Crear notificación
     */
    public function createNotification($taskId, $message)
    {
        return $this->notificationRepository->createNotification($taskId, $message);
    }

    /**
     * Marcar una notificación como leída
     */
    public function markAsRead($id)
    {
        return $this->notificationRepository->markAsRead($id);
    }

    /**
     * Marcar todas las notificaciones como leídas
     */
    public function markAllAsRead()
    {
        return $this->notificationRepository->markAllAsRead();
    }

    /**
     * Contar notificaciones no leídas
     */
    public function countUnread()
    {
        return count($this->getUnreadNotifications());
    }
}
