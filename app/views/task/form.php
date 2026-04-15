<?php require __DIR__ . '/../layout/header.php'; ?>
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm mb-3">
            <div class="card-header">
                <h4><?= empty($task) ? 'Crear tarea' : 'Editar tarea' ?></h4>
            </div>
            <div class="card-body">
                <form method="post" action="index.php?route=task_save" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?= $task['id'] ?? '' ?>">
                    <div class="mb-3">
                        <label class="form-label">Título</label>
                        <input type="text" name="title" value="<?= htmlspecialchars($task['title'] ?? '') ?>" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Descripción</label>
                        <textarea name="description" class="form-control" rows="4"><?= htmlspecialchars($task['description'] ?? '') ?></textarea>
                    </div>
                    <div class="mb-3 row">
                        <div class="col-md-6">
                            <label class="form-label">Columna</label>
                            <select name="column_id" class="form-select" required>
                                <?php foreach ($columns as $column): ?>
                                    <option value="<?= $column['id'] ?>" <?= (isset($task['column_id']) && $task['column_id'] == $column['id']) ? 'selected' : '' ?>><?= htmlspecialchars($column['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Prioridad</label>
                            <select name="priority" class="form-select">
                                <?php foreach (['High', 'Medium', 'Low'] as $priority): ?>
                                    <option value="<?= $priority ?>" <?= ($task['priority'] ?? 'Medium') === $priority ? 'selected' : '' ?>><?= $priority ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                        <div class="mb-3 row">
                            <div class="col-md-6">
                                <label class="form-label">Responsable</label>
                                <select name="assigned_user_id" class="form-select">
                                    <option value="">Sin asignar</option>
                                    <?php foreach ($users as $user): ?>
                                        <option value="<?= $user['id'] ?>" <?= (isset($task['assigned_user_id']) && $task['assigned_user_id'] == $user['id']) ? 'selected' : '' ?>><?= htmlspecialchars($user['name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Equipo</label>
                                <select name="assigned_team_id" class="form-select">
                                    <option value="">Sin equipo</option>
                                    <?php foreach ($teams as $team): ?>
                                        <option value="<?= $team['id'] ?>" <?= (isset($task['assigned_team_id']) && $task['assigned_team_id'] == $team['id']) ? 'selected' : '' ?>><?= htmlspecialchars($team['name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    <?php else: ?>
                        <input type="hidden" name="assigned_user_id" value="<?= (int)$currentUser['id'] ?>">
                        <input type="hidden" name="assigned_team_id" value="<?= htmlspecialchars($task['assigned_team_id'] ?? '') ?>">
                        <div class="mb-3">
                            <label class="form-label">Responsable</label>
                            <input type="text" class="form-control" value="<?= htmlspecialchars($currentUser['name']) ?>" readonly>
                        </div>
                    <?php endif; ?>
                    <div class="mb-3">
                        <label class="form-label">Tarea relacionada</label>
                        <select name="parent_task_id" class="form-select">
                            <option value="">Ninguna</option>
                            <?php foreach ($relatedTasks as $related): ?>
                                <?php if (isset($task['id']) && $related['id'] == $task['id']) continue; ?>
                                <option value="<?= $related['id'] ?>" <?= (isset($task['parent_task_id']) && $task['parent_task_id'] == $related['id']) ? 'selected' : '' ?>><?= htmlspecialchars($related['title']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3 row">
                        <div class="col-md-3">
                            <label class="form-label">Fecha inicio</label>
                            <input type="date" name="start_date" value="<?= htmlspecialchars($task['start_date'] ?? '') ?>" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Hora inicio</label>
                            <input type="time" name="start_time" value="<?= htmlspecialchars($task['start_time'] ?? '') ?>" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Fecha fin</label>
                            <input type="date" name="end_date" value="<?= htmlspecialchars($task['end_date'] ?? '') ?>" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Hora fin</label>
                            <input type="time" name="end_time" value="<?= htmlspecialchars($task['end_time'] ?? '') ?>" class="form-control">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Link/PR</label>
                        <input type="text" name="pr_link" value="<?= htmlspecialchars($task['pr_link'] ?? '') ?>" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Adjuntar archivos</label>
                        <input type="file" name="attachment[]" class="form-control" multiple>
                    </div>
                    <button class="btn btn-primary"><?= empty($task) ? 'Crear' : 'Guardar' ?></button>
                    <a href="index.php?route=board" class="btn btn-secondary">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>