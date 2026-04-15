<?php

class AttachmentService
{
    private $attachmentRepository;

    public function __construct(AttachmentRepository $attachmentRepository)
    {
        $this->attachmentRepository = $attachmentRepository;
    }

    /**
     * Obtener adjuntos de una tarea
     */
    public function getTaskAttachments($taskId)
    {
        return $this->attachmentRepository->getByTask($taskId);
    }

    /**
     * Guardar adjunto
     */
    public function saveAttachment($taskId, $file)
    {
        if (!isset($file['tmp_name']) || !$file['tmp_name']) {
            return null;
        }

        $uploadDir = UPLOAD_DIR;
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $originalName = $file['name'];
        $fileName = uniqid() . '_' . basename($originalName);
        $filePath = $uploadDir . $fileName;

        if (move_uploaded_file($file['tmp_name'], $filePath)) {
            return $this->attachmentRepository->createAttachment($taskId, $fileName, $originalName);
        }

        return null;
    }

    /**
     * Obtener ruta de adjunto
     */
    public function getAttachmentPath($fileName)
    {
        return UPLOAD_DIR . $fileName;
    }

    /**
     * Eliminar adjunto
     */
    public function deleteAttachment($id)
    {
        $attachment = $this->attachmentRepository->getById($id);
        if ($attachment) {
            $filePath = $this->getAttachmentPath($attachment['file_name']);
            if (file_exists($filePath)) {
                unlink($filePath);
            }
            return $this->attachmentRepository->delete($id);
        }
        return false;
    }
}
