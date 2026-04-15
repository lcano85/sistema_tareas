<?php require __DIR__ . '/../layout/header.php'; ?>
<div class="row">
    <div class="col-md-8">
        <div class="card shadow-sm mb-3">
            <div class="card-header">
                <h4><?= htmlspecialchars($task['title']) ?></h4>
                <small class="text-muted">Columna: <?= htmlspecialchars($task['column_name']) ?> | Prioridad: <?= htmlspecialchars($task['priority']) ?></small>
            </div>
            <div class="card-body">
                <p><?= nl2br(htmlspecialchars($task['description'])) ?></p>
                <ul class="list-group list-group-flush mb-3">
                    <li class="list-group-item"><strong>Responsable:</strong> <?= htmlspecialchars($task['assigned_user'] ?? $task['assigned_team'] ?? 'Sin asignar') ?></li>
                    <?php if (!empty($task['parent_task_title'])): ?>
                        <li class="list-group-item"><strong>Relacionado a:</strong> <a href="index.php?route=task_view&id=<?= $task['parent_task_id'] ?>"><?= htmlspecialchars($task['parent_task_title']) ?></a></li>
                    <?php endif; ?>
                    <li class="list-group-item"><strong>Inicio:</strong> <?= formatDate($task['start_date']) ?> <?= formatTime($task['start_time']) ?></li>
                    <li class="list-group-item"><strong>Fin:</strong> <?= formatDate($task['end_date']) ?> <?= formatTime($task['end_time']) ?></li>
                    <li class="list-group-item"><strong>PR:</strong> <?= htmlspecialchars($task['pr_link']) ?></li>
                </ul>
                <?php if (!empty($childTasks)): ?>
                    <div class="alert alert-info">
                        <strong>Tareas relacionadas:</strong>
                        <ul class="mb-0">
                            <?php foreach ($childTasks as $child): ?>
                                <li><a href="index.php?route=task_view&id=<?= $child['id'] ?>"><?= htmlspecialchars($child['title']) ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
                <?php if (!empty($canEdit)): ?>
                    <a href="index.php?route=task_edit&id=<?= $task['id'] ?>" class="btn btn-outline-primary">Editar tarea</a>
                <?php endif; ?>
                <a href="index.php?route=board" class="btn btn-secondary">Volver</a>
            </div>
        </div>
        <div class="card shadow-sm mb-3">
            <div class="card-header">
                <h5>Comentarios</h5>
            </div>
            <div class="card-body">
                <?php if (!empty($canComment)): ?>
                    <form method="post" action="index.php?route=comment_save">
                        <input type="hidden" name="task_id" value="<?= $task['id'] ?>">
                        <div class="mb-3">
                            <textarea name="comment" class="form-control" rows="3" required></textarea>
                        </div>
                        <button class="btn btn-primary">Agregar comentario</button>
                    </form>
                <?php else: ?>
                    <div class="alert alert-secondary">Solo puedes leer comentarios y no agregar nuevos.</div>
                <?php endif; ?>
            </div>
            <ul class="list-group list-group-flush">
                <?php foreach ($comments as $comment): ?>
                    <li class="list-group-item">
                        <strong><?= htmlspecialchars($comment['user_name']) ?></strong>
                        <span class="text-muted"> - <?= formatDateTime($comment['created_at']) ?></span>
                        <div><?= nl2br(htmlspecialchars($comment['comment'])) ?></div>
                    </li>
                <?php endforeach; ?>
                <?php if (empty($comments)): ?>
                    <li class="list-group-item text-muted">No hay comentarios aun.</li>
                <?php endif; ?>
            </ul>
        </div>
        <div class="card shadow-sm mb-3">
            <div class="card-header">
                <h5>Historial</h5>
            </div>
            <ul class="list-group list-group-flush">
                <?php foreach ($history as $item): ?>
                    <li class="list-group-item">
                        <strong><?= htmlspecialchars($item['user_name']) ?></strong>
                        <span class="text-muted"> - <?= formatDateTime($item['created_at']) ?></span>
                        <div><?= htmlspecialchars($item['message']) ?></div>
                    </li>
                <?php endforeach; ?>
                <?php if (empty($history)): ?>
                    <li class="list-group-item text-muted">No hay historial para esta tarea.</li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm mb-3">
            <div class="card-header">
                <h5>Adjuntos</h5>
            </div>
            <ul class="list-group list-group-flush">
                <?php foreach ($attachments as $file): ?>
                    <li class="list-group-item">
                        <a href="uploads/<?= urlencode($file['file_name']) ?>" target="_blank"><?= htmlspecialchars($file['original_name']) ?></a>
                    </li>
                <?php endforeach; ?>
                <?php if (empty($attachments)): ?>
                    <li class="list-group-item text-muted">No hay archivos adjuntos.</li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>