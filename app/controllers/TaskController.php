<?php

class TaskController extends Controller
{
    private $taskService;
    private $columnService;
    private $teamService;
    private $userService;
    private $attachmentService;
    private $authService;

    public function __construct()
    {
        $this->taskService = $this->service('TaskService');
        $this->columnService = $this->service('ColumnService');
        $this->teamService = $this->service('TeamService');
        $this->userService = $this->service('UserService');
        $this->attachmentService = $this->service('AttachmentService');
        $this->authService = $this->service('AuthService');
    }

    public function form()
    {
        $task = null;
        $columnId = null;
        $currentUser = $_SESSION['user'];
        $users = [];

        if (isset($_GET['id'])) {
            $task = $this->taskService->getTaskWithRelations((int)$_GET['id']);
            $columnId = $task['column_id'] ?? null;

            if (!$task || !$this->taskService->canModifyTask($task, $currentUser)) {
                $this->redirect('board');
            }
        }

        $columns = $this->columnService->getAllColumns();
        $teams = $this->teamService->getAllTeams();
        if ($this->authService->isAdmin()) {
            $users = $this->userService->getAllActiveUsers();
        } else {
            $users = [
                ['id' => $currentUser['id'], 'name' => $currentUser['name']]
            ];
        }

        $relatedTasks = $this->taskService->getAllTasksWithRelations();

        $this->view('task/form', compact('task', 'columns', 'teams', 'users', 'columnId', 'currentUser', 'relatedTasks'));
    }

    public function save()
    {
        $id = $_POST['id'] ?? null;
        $currentUser = $_SESSION['user'];
        $data = [
            'title' => trim($_POST['title'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'column_id' => (int)($_POST['column_id'] ?? 0),
            'assigned_user_id' => $_POST['assigned_user_id'] ? (int)$_POST['assigned_user_id'] : null,
            'assigned_team_id' => $_POST['assigned_team_id'] ? (int)$_POST['assigned_team_id'] : null,
            'priority' => $_POST['priority'] ?? 'Medium',
            'pr_link' => trim($_POST['pr_link'] ?? ''),
            'start_date' => $_POST['start_date'] ?? null,
            'start_time' => trim($_POST['start_time'] ?? '') ?: null,
            'end_date' => $_POST['end_date'] ?? null,
            'end_time' => trim($_POST['end_time'] ?? '') ?: null,
            'parent_task_id' => !empty($_POST['parent_task_id']) ? (int)$_POST['parent_task_id'] : null,
        ];

        if (!$this->authService->isAdmin()) {
            $data['assigned_user_id'] = $currentUser['id'];
        }

        if ($id) {
            $task = $this->taskService->getTaskWithRelations((int)$id);
            if (!$task || !$this->taskService->canModifyTask($task, $currentUser)) {
                $this->redirect('board');
            }
            if (!$this->authService->isAdmin()) {
                $data['assigned_user_id'] = $task['assigned_user_id'];
            }
            if ($data['parent_task_id'] === (int)$id) {
                $data['parent_task_id'] = null;
            }
            $this->taskService->updateTask($id, $data);
        } else {
            $data['created_by'] = $currentUser['id'];
            $id = $this->taskService->createTask($data);
        }

        $this->handleAttachments($id);
        $this->redirect('board');
    }

    public function detail()
    {
        $taskId = (int)($_GET['id'] ?? 0);
        $task = $this->taskService->getTaskWithRelations($taskId);

        if (!$task) {
            $this->redirect('board');
        }

        $currentUser = $_SESSION['user'];
        $canEdit = $this->taskService->canModifyTask($task, $currentUser);
        $canComment = $this->taskService->canCommentTask($task, $currentUser);

        $commentService = $this->service('CommentService');
        $comments = $commentService->getTaskComments($taskId);
        $attachments = $this->attachmentService->getTaskAttachments($taskId);

        $historyRepository = $this->repository('HistoryRepository');
        $history = $historyRepository->getByTask($taskId);

        $childTasks = $this->taskService->getChildTasks($taskId);

        $this->view('task/detail', compact('task', 'comments', 'attachments', 'history', 'childTasks', 'canEdit', 'canComment'));
    }

    public function move()
    {
        $taskId = (int)($_POST['task_id'] ?? 0);
        $columnId = (int)($_POST['column_id'] ?? 0);

        if ($taskId && $columnId) {
            $task = $this->taskService->getTaskWithRelations($taskId);
            if ($task && $this->taskService->canModifyTask($task, $_SESSION['user'])) {
                $column = $this->columnService->getColumnById($columnId);
                $message = $column
                    ? sprintf('Tarea movida a la columna "%s"', $column['name'])
                    : 'Tarea movida a otra columna';

                $this->taskService->moveTaskToColumn($taskId, $columnId, $_SESSION['user']['id'], $message);
            }
        }

        $this->redirect('board');
    }

    public function delete()
    {
        if (!$this->authService->isAdmin()) {
            $this->redirect('board');
        }

        $taskId = (int)($_GET['id'] ?? 0);
        if ($taskId) {
            $this->taskService->deleteTask($taskId);
        }

        $this->redirect('board');
    }

    private function handleAttachments($taskId)
    {
        if (empty($_FILES['attachment']['name'][0])) {
            return;
        }

        foreach ($_FILES['attachment']['name'] as $index => $name) {
            if ($_FILES['attachment']['error'][$index] !== UPLOAD_ERR_OK) {
                continue;
            }

            $file = [
                'name' => $name,
                'tmp_name' => $_FILES['attachment']['tmp_name'][$index],
                'error' => $_FILES['attachment']['error'][$index]
            ];

            $this->attachmentService->saveAttachment($taskId, $file);
        }
    }
}
