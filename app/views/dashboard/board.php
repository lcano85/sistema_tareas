<?php require __DIR__ . '/../layout/header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Tablero de actividades</h2>
    <div>
        <a class="btn btn-success" href="index.php?route=task_create">Crear tarea</a>
    </div>
</div>

<?php if ($_SESSION['user']['role'] === 'admin'): ?>
    <div class="mb-4">
        <h5>Notificaciones</h5>
        <?php if (empty($notifications)): ?>
            <div class="alert alert-secondary">No hay notificaciones nuevas.</div>
        <?php else: ?>
            <div class="list-group">
                <?php foreach ($notifications as $note): ?>
                    <div class="list-group-item">
                        <strong><?= htmlspecialchars($note['task_title']) ?></strong>
                        <div><?= htmlspecialchars($note['message']) ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
<?php endif; ?>

<?php
$childCounts = [];
foreach ($tasks as $task) {
    if (!empty($task['parent_task_id'])) {
        $childCounts[$task['parent_task_id']] = ($childCounts[$task['parent_task_id']] ?? 0) + 1;
    }
}
?>
<div class="board-columns-wrapper">
    <?php foreach ($columns as $column): ?>
        <div class="card board-column">
            <div class="card-header bg-light">
                <h5 class="card-title mb-0"><?= htmlspecialchars($column['name']) ?></h5>
            </div>
            <div class="card-body">
                <?php foreach ($tasks as $task): ?>
                    <?php if ($task['column_id'] !== $column['id']) continue; ?>
                    <div class="card task-card <?= 'task-priority-' . strtolower($task['priority']) ?>">
                        <div class="card-body p-3">
                            <h6><a href="index.php?route=task_view&id=<?= $task['id'] ?>"><?= htmlspecialchars($task['title']) ?></a></h6>
                            <small class="text-muted">Prioridad: <?= htmlspecialchars($task['priority']) ?></small>
                            <p class="mb-1"><small>Asignada a: <?= htmlspecialchars($task['assigned_user'] ?? $task['assigned_team'] ?? 'Sin asignar') ?></small></p>
                            <?php if (!empty($task['parent_task_title'])): ?>
                                <p class="mb-1"><small class="text-muted">Relacionado a: <?= htmlspecialchars($task['parent_task_title']) ?></small></p>
                            <?php elseif (!empty($childCounts[$task['id']])): ?>
                                <p class="mb-1"><small class="text-muted">Tarea padre de <?= $childCounts[$task['id']] ?> tarea(s)</small></p>
                            <?php endif; ?>
                            <p><small>
                                    <?= $task['start_date'] ? formatDate($task['start_date']) . ($task['start_time'] ? ' ' . formatTime($task['start_time']) : '') : 'Sin iniciar' ?>
                                    →
                                    <?= $task['end_date'] ? formatDate($task['end_date']) . ($task['end_time'] ? ' ' . formatTime($task['end_time']) : '') : 'Sin fecha fin' ?>
                                </small></p>
                            <div class="d-flex gap-2 flex-wrap">
                                <?php if ($_SESSION['user']['role'] === 'admin' || $task['created_by'] === $_SESSION['user']['id'] || $task['assigned_user_id'] === $_SESSION['user']['id']): ?>
                                    <form method="post" action="index.php?route=task_move" class="d-inline">
                                        <input type="hidden" name="task_id" value="<?= $task['id'] ?>">
                                        <select name="column_id" class="form-select form-select-sm" onchange="this.form.submit();">
                                            <?php foreach ($columns as $targetColumn): ?>
                                                <option value="<?= $targetColumn['id'] ?>" <?= $targetColumn['id'] === $task['column_id'] ? 'selected' : '' ?>><?= htmlspecialchars($targetColumn['name']) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </form>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Solo lectura</span>
                                <?php endif; ?>
                                <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                                    <a class="btn btn-sm btn-danger" href="index.php?route=task_delete&id=<?= $task['id'] ?>" onclick="return confirm('¿Eliminar tarea?');">Eliminar</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>