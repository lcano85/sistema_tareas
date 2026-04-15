<?php

class DashboardController extends Controller
{
    private $columnService;
    private $taskService;
    private $notificationService;
    private $authService;

    public function __construct()
    {
        $this->columnService = $this->service('ColumnService');
        $this->taskService = $this->service('TaskService');
        $this->notificationService = $this->service('NotificationService');
        $this->authService = $this->service('AuthService');
    }

    public function index()
    {
        $user = $_SESSION['user'];
        $columns = $this->columnService->getAllColumns();
        $tasks = $this->taskService->getAllTasksWithRelations();

        if ($this->authService->isAdmin()) {
            $dueTasks = $this->taskService->getDueTasksForAdmin(2);
        }

        $notifications = $this->notificationService->getUnreadNotifications();

        $this->view('dashboard/board', compact('columns', 'tasks', 'notifications', 'user'));
    }
}
