<?php require_once INCLUDES . 'inc_header.php'; ?>

<?= Toast::flash() ?>

<div class="row justify-content-center">
    <div class="col-md-8">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="mb-0">
                <i class="fas fa-history me-2 text-primary"></i> <?= $data['page_title'] ?>
            </h1>

            <?php if (!empty($data['seguimientos'])): ?>
                <a href="<?= URL ?>seguimiento/addSeguimiento?todo_id=<?= $data['todo']['id'] ?>" class="btn btn-success">
                    <i class="fas fa-plus me-1"></i> Agregar Nuevo Seguimiento
                </a>
            <?php endif; ?>
        </div>

        <div class="alert alert-info py-2 mb-4">
            Tarea Asociada:
            <span class="fw-bold"><?= htmlspecialchars($data['todo']['task']) ?></span>

            <a href="<?= URL ?>todo/edit?id=<?= $data['todo']['id'] ?>" class="btn btn-sm btn-info text-white ms-3" title="Volver a la edición de tarea">
                <i class="fas fa-edit me-1"></i> Editar Tarea
            </a>
        </div>

        <?php if (!empty($data['seguimientos'])): ?>

            <div class="card">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Historial de Registros (<?= count($data['seguimientos']) ?>)</h5>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        <?php foreach ($data['seguimientos'] as $seg): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-start">
                                <div class="me-auto py-1 pe-3">
                                    <div class="fw-bold small mb-1 text-primary">
                                        Fecha: <?= $seg['formatted_date'] ?? date('d/m/Y H:i', strtotime($seg['Seguimiento_date'])) ?>
                                    </div>
                                    <p class="mb-0"><?= nl2br(htmlspecialchars($seg['description'])) ?></p>
                                </div>
                                <div class="d-flex gap-2 flex-shrink-0 mt-1">
                                    <a href="<?= URL ?>seguimiento/edit?id=<?= $seg['id'] ?>"
                                        class="btn btn-sm btn-outline-primary"
                                        title="Editar este seguimiento">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="<?= URL ?>seguimiento/delete?id=<?= $seg['id'] ?>"
                                        class="btn btn-sm btn-outline-danger"
                                        onclick="return confirm('¿Seguro que desea eliminar este seguimiento?');"
                                        title="Eliminar este seguimiento">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>

        <?php else: ?>

            <div class="card text-center py-5 border-dashed">
                <div class="card-body">
                    <i class="fas fa-file-invoice fa-4x mb-3 text-warning"></i>
                    <h4 class="card-title text-muted">Aún no hay seguimientos registrados</h4>
                    <p class="card-text text-muted mb-4">
                        Comienza a registrar el progreso o las notas importantes de esta tarea.
                    </p>
                    <a href="<?= URL ?>seguimiento/addSeguimiento?todo_id=<?= $data['todo']['id'] ?>" class="btn btn-primary btn-lg">
                        <i class="fas fa-plus me-2"></i> Crear Primer Seguimiento
                    </a>
                </div>
            </div>

        <?php endif; ?>

        <div class="mt-4 text-end">
            <a href="<?= URL ?>todo" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i> Volver a la Lista de Tareas
            </a>
        </div>
    </div>
</div>

<style>
    .border-dashed {
        border: 2px dashed #ddd;
    }
</style>

<?php require_once INCLUDES . 'inc_footer.php'; ?>