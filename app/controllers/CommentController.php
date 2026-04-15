<?php

class CommentController extends Controller
{
    private $commentService;
    private $authService;

    public function __construct()
    {
        $this->commentService = $this->service('CommentService');
        $this->authService = $this->service('AuthService');
    }

    public function save()
    {
        $taskId = (int)($_POST['task_id'] ?? 0);
        $text = trim($_POST['comment'] ?? '');

        if ($taskId && $text) {
            $taskService = $this->service('TaskService');
            $task = $taskService->getTaskWithRelations($taskId);

            if ($task && $this->authService->isAuthenticated() && $taskService->canCommentTask($task, $_SESSION['user'])) {
                $this->commentService->createComment(
                    $taskId,
                    $_SESSION['user']['id'],
                    $text
                );
            }
        }

        header('Location: index.php?route=task_view&id=' . $taskId);
        exit;
    }
}
