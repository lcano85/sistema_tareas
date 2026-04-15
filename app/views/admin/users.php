<?php require __DIR__ . '/../layout/header.php'; ?>
<div class="row">
    <div class="col-md-6">
        <div class="card shadow-sm mb-3">
            <div class="card-header">
                <h4>Usuarios</h4>
            </div>
            <div class="card-body">
                <form method="post" action="index.php?route=admin_save_user">
                    <?php if (!empty($user)): ?>
                        <input type="hidden" name="id" value="<?= (int)$user['id'] ?>">
                    <?php endif; ?>
                    <div class="mb-3">
                        <label class="form-label">Nombre</label>
                        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($user['name'] ?? '') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Correo</label>
                        <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email'] ?? '') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contraseña</label>
                        <input type="password" name="password" class="form-control" <?= empty($user) ? 'required' : '' ?> placeholder="<?= empty($user) ? '' : 'Dejar en blanco para mantener la contraseña' ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Equipo</label>
                        <select name="team_id" class="form-select">
                            <option value="">Sin equipo</option>
                            <?php foreach ($teams as $team): ?>
                                <option value="<?= $team['id'] ?>" <?= isset($user['team_id']) && $user['team_id'] == $team['id'] ? 'selected' : '' ?>><?= htmlspecialchars($team['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Rol</label>
                        <select name="role" class="form-select">
                            <option value="user" <?= empty($user) || $user['role'] === 'user' ? 'selected' : '' ?>>Usuario</option>
                            <option value="admin" <?= !empty($user) && $user['role'] === 'admin' ? 'selected' : '' ?>>Administrador</option>
                        </select>
                    </div>
                    <button class="btn btn-primary"><?= empty($user) ? 'Guardar usuario' : 'Actualizar usuario' ?></button>
                    <?php if (!empty($user)): ?>
                        <a class="btn btn-secondary ms-2" href="index.php?route=admin_users">Cancelar</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header">
                <h4>Lista de usuarios</h4>
            </div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Email</th>
                            <th>Equipo</th>
                            <th>Rol</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td>
                                    <?= htmlspecialchars($user['name']) ?>
                                    <br>
                                    <a href="index.php?route=admin_edit_user&id=<?= (int)$user['id'] ?>">Editar</a>
                                </td>
                                <td><?= htmlspecialchars($user['email']) ?></td>
                                <td><?= htmlspecialchars($user['team_name'] ?? '') ?></td>
                                <td><?= htmlspecialchars($user['role']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>