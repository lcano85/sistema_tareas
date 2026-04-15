<?php require __DIR__ . '/../layout/header.php'; ?>
<div class="row">
    <div class="col-md-6">
        <div class="card shadow-sm mb-3">
            <div class="card-header">
                <h4>Crear columna</h4>
            </div>
            <div class="card-body">
                <form method="post" action="index.php?route=admin_save_column">
                    <div class="mb-3">
                        <label class="form-label">Nombre de la columna</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <button class="btn btn-primary">Guardar columna</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header">
                <h4>Columnas</h4>
            </div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Orden</th>
                        </tr>
                    </thead>
                    <tbody id="columns-list">
                        <?php foreach ($columns as $column): ?>
                            <tr draggable="true" data-column-id="<?= (int)$column['id'] ?>">
                                <td class="drag-handle" style="cursor: grab;">☰ <?= htmlspecialchars($column['name']) ?></td>
                                <td class="column-order"><?= htmlspecialchars($column['sort_order']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <div class="p-3">
                    <button id="save-order" type="button" class="btn btn-primary">Guardar orden</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const list = document.getElementById('columns-list');
    let draggedRow = null;

    list.addEventListener('dragstart', event => {
        draggedRow = event.target.closest('tr');
        event.dataTransfer.effectAllowed = 'move';
    });

    list.addEventListener('dragover', event => {
        event.preventDefault();
        const row = event.target.closest('tr');
        if (!row || row === draggedRow) return;
        const rect = row.getBoundingClientRect();
        const next = (event.clientY - rect.top) / rect.height > 0.5;
        list.insertBefore(draggedRow, next ? row.nextSibling : row);
    });

    list.addEventListener('drop', event => {
        event.preventDefault();
        updateOrderDisplay();
    });

    list.addEventListener('dragend', () => {
        updateOrderDisplay();
    });

    function updateOrderDisplay() {
        const rows = Array.from(list.querySelectorAll('tr'));
        rows.forEach((row, index) => {
            const orderCell = row.querySelector('.column-order');
            if (orderCell) {
                orderCell.textContent = index + 1;
            }
        });
    }

    document.getElementById('save-order').addEventListener('click', async () => {
        const rows = Array.from(list.querySelectorAll('tr'));
        const orderedIds = rows.map(row => row.dataset.columnId);

        const response = await fetch('index.php?route=admin_update_column_order', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: 'order=' + encodeURIComponent(JSON.stringify(orderedIds))
        });

        if (response.ok) {
            window.location.href = 'index.php?route=admin_columns';
        } else {
            alert('Error al guardar el orden de columnas');
        }
    });
</script>

<?php require __DIR__ . '/../layout/footer.php'; ?>