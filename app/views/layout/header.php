<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actividades - Tablero</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .board-columns-wrapper {
            display: flex;
            gap: 1rem;
            overflow-x: auto;
            padding-bottom: 0.5rem;
            margin-bottom: 1rem;
        }

        .board-columns-wrapper::-webkit-scrollbar {
            height: 10px;
        }

        .board-columns-wrapper::-webkit-scrollbar-thumb {
            background: rgba(0, 0, 0, 0.2);
            border-radius: 999px;
        }

        .board-column {
            min-width: 320px;
            min-height: 320px;
            flex: 0 0 320px;
        }

        .task-card {
            margin-bottom: 1rem;
        }

        .task-priority-low {
            border-left: 4px solid #0d6efd;
        }

        .task-priority-medium {
            border-left: 4px solid #ffc107;
        }

        .task-priority-high {
            border-left: 4px solid #dc3545;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php?route=board">Panel de Actividades</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <?php if (!empty($_SESSION['user'])): ?>
                        <li class="nav-item"><span class="nav-link"><?= htmlspecialchars($_SESSION['user']['name']) ?> (<?= htmlspecialchars($_SESSION['user']['role']) ?>)</span></li>
                        <li class="nav-item"><a class="nav-link" href="index.php?route=board">Tablero</a></li>
                        <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Admin</a>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li><a class="dropdown-item" href="index.php?route=admin_users">Usuarios</a></li>
                                    <li><a class="dropdown-item" href="index.php?route=admin_teams">Equipos</a></li>
                                    <li><a class="dropdown-item" href="index.php?route=admin_columns">Columnas</a></li>
                                </ul>
                            </li>
                        <?php endif; ?>
                        <li class="nav-item"><a class="nav-link" href="index.php?route=logout">Cerrar sesión</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container py-4">
        <?php if (!function_exists('formatDate')): ?>
            <?php function formatDate($value)
            {
                if (empty($value)) {
                    return '';
                }
                $date = DateTime::createFromFormat('Y-m-d', $value);
                if ($date) {
                    return $date->format('d/m/Y');
                }
                $date = DateTime::createFromFormat('Y-m-d H:i:s', $value);
                return $date ? $date->format('d/m/Y') : htmlspecialchars($value);
            }
            ?>
        <?php endif; ?>

        <?php if (!function_exists('formatDateTime')): ?>
            <?php function formatDateTime($value)
            {
                if (empty($value)) {
                    return '';
                }
                $date = DateTime::createFromFormat('Y-m-d H:i:s', $value);
                if ($date) {
                    return $date->format('d/m/Y H:i');
                }
                $date = DateTime::createFromFormat('Y-m-d', $value);
                return $date ? $date->format('d/m/Y') : htmlspecialchars($value);
            }
            ?>
        <?php endif; ?>

        <?php if (!function_exists('formatTime')): ?>
            <?php function formatTime($value)
            {
                if (empty($value)) {
                    return '';
                }
                $date = DateTime::createFromFormat('H:i:s', $value);
                if ($date) {
                    return $date->format('H:i');
                }
                $date = DateTime::createFromFormat('H:i', $value);
                return $date ? $date->format('H:i') : htmlspecialchars($value);
            }
            ?>
        <?php endif; ?>