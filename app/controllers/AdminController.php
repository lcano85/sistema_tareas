<?php

class AdminController extends Controller
{
    private $userService;
    private $teamService;
    private $columnService;
    private $authService;

    public function __construct()
    {
        $this->userService = $this->service('UserService');
        $this->teamService = $this->service('TeamService');
        $this->columnService = $this->service('ColumnService');
        $this->authService = $this->service('AuthService');
    }

    public function manage()
    {
        if (!$this->authService->isAdmin()) {
            $this->redirect('board');
        }

        $route = $_GET['route'] ?? 'admin_users';
        $users = $this->userService->getAllActiveUsers();
        $teams = $this->teamService->getAllTeams();
        $columns = $this->columnService->getAllColumns();

        if ($route === 'admin_users') {
            $this->view('admin/users', compact('users', 'teams', 'columns'));
        } elseif ($route === 'admin_edit_user') {
            $userId = (int)($_GET['id'] ?? 0);
            $user = $this->userService->getUserWithTeam($userId);
            $this->view('admin/users', compact('users', 'teams', 'columns', 'user'));
        } elseif ($route === 'admin_teams') {
            $this->view('admin/teams', compact('teams'));
        } else {
            $this->view('admin/columns', compact('columns'));
        }
    }

    public function save()
    {
        if (!$this->authService->isAdmin()) {
            $this->redirect('board');
        }

        $route = $_GET['route'] ?? '';

        if ($route === 'admin_save_user') {
            $id = $_POST['id'] ?? null;
            $userData = [
                'name' => trim($_POST['name'] ?? ''),
                'email' => trim($_POST['email'] ?? ''),
                'team_id' => $_POST['team_id'] ? (int)$_POST['team_id'] : null,
                'role' => $_POST['role'] ?? 'user',
            ];

            if ($id) {
                if (!empty($_POST['password'])) {
                    $userData['password'] = $_POST['password'];
                }
                $this->userService->updateUser((int)$id, $userData);
            } else {
                $userData['password'] = $_POST['password'] ?? '';
                $this->userService->createUser($userData);
            }

            $this->redirect('admin_users');
        }

        if ($route === 'admin_save_team') {
            $this->teamService->createTeam(trim($_POST['name'] ?? ''));
            $this->redirect('admin_teams');
        }

        if ($route === 'admin_save_column') {
            $sortOrder = $this->columnService->getAllColumns();
            $nextOrder = count($sortOrder) + 1;
            $this->columnService->createColumn(trim($_POST['name'] ?? ''), $nextOrder);
            $this->redirect('admin_columns');
        }

        if ($route === 'admin_update_column_order') {
            $order = $_POST['order'] ?? null;
            if ($order) {
                $orderedIds = json_decode($order, true);
                if (is_array($orderedIds)) {
                    $this->columnService->updateColumnOrder($orderedIds);
                }
            }
            header('Content-Type: application/json');
            echo json_encode(['success' => true]);
            exit;
        }

        $this->redirect('board');
    }
}
