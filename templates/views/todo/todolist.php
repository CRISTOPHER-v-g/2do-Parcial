<?php require_once INCLUDES . 'inc_header.php'; ?>

<?= Toast::flash() ?>

<div class="row">
    <div class="col-md-8">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="mb-0">
                <?= $data['page_title'] ?? 'Mi Lista de Tareas' ?>
            </h1>
            <a href="<?= URL ?>todo/add" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i> Nueva Tarea
            </a>
        </div>

        <div class="mb-4">
            <form method="GET" action="<?= URL ?>todo/search" class="d-flex">
                <input type="text" class="form-control me-2" name="q"
                    placeholder="Buscar tareas..." value="<?= $data['search_term'] ?? '' ?>">
                <button type="submit" class="btn btn-outline-secondary">Buscar</button>
            </form>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Tareas</h5>
            </div>
            <div class="card-body p-0">
                <?php if (!empty($data['todos'])): ?>
                    <?php foreach ($data['todos'] as $todo): ?>
                        <div class="todo-item p-3 border-bottom <?= $todo['completed'] ? 'completed-task' : '' ?> 
                                <?= $todo['favorito'] ? 'bg-light-yellow' : '' ?>">
                            <div class="d-flex align-items-start">
                                <div class="flex-grow-1">
                                    <div class="d-flex align-items-center mb-2">
                                        <a href="<?= URL ?>todo/ActivarFavorito?id=<?= $todo['id'] ?>"
                                            class="me-2 text-decoration-none" title="Marcar como Importante">
                                            <i class="fas fa-star fa-sm <?= $todo['favorito'] ? 'text-warning' : 'text-secondary opacity-50' ?>"></i>
                                        </a>

                                        <h6 class="mb-0 me-2 <?= $todo['completed'] ? 'text-decoration-line-through text-muted' : '' ?>">
                                            <?= htmlspecialchars($todo['task']) ?>
                                        </h6>
                                        <span class="badge priority-badge bg-<?= $todo['priority_color'] ?>">
                                            <?= $todo['priority_text'] ?>
                                        </span>
                                    </div>

                                    <?php if ($todo['description']): ?>
                                        <p class="text-muted mb-2 small">
                                            <?= htmlspecialchars($todo['description']) ?>
                                        </p>
                                    <?php endif; ?>
                                    <?php if (!empty($todo['latest_seguimiento'])): ?>
                                        <div class="mt-2 pt-2 border-top border-dashed">
                                            <p class="mb-1 small fw-bold text-dark">Último Seguimiento:</p>
                                            <div class="alert alert-info alert-light p-2 mb-1" role="alert">
                                                <p class="mb-0 small text-dark">
                                                    <span class="fw-bold">Fecha:</span> <?= date('d/m/Y H:i', strtotime($todo['latest_seguimiento']['Seguimiento_date'])) ?>
                                                </p>
                                                <p class="mb-0 small text-dark text-truncate">
                                                    <span class="fw-bold">Nota:</span> <?= htmlspecialchars($todo['latest_seguimiento']['description']) ?>
                                                </p>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                    <small class="text-muted">
                                        Creado: <?= $todo['formatted_date'] ?>
                                    </small>
                                </div>

                                <div class="d-flex gap-2 ms-3 flex-shrink-0">

                                    <a href="<?= URL ?>seguimiento/list?id=<?= $todo['id'] ?>"
                                        class="btn btn-sm btn-outline-info"
                                        title="Ver Seguimiento">
                                        Ver Seguimiento
                                    </a>

                                    <a href="<?= URL ?>todo/toggle?id=<?= $todo['id'] ?>"
                                        class="btn btn-sm <?= $todo['completed'] ? 'btn-outline-secondary' : 'btn-success' ?>"
                                        title="<?= $todo['completed'] ? 'Marcar como Pendiente' : 'Marcar como Completada' ?>">
                                        <i class="fas <?= $todo['completed'] ? 'fa-undo' : 'fa-check' ?>"></i>
                                        <?= $todo['completed'] ? 'Pendiente' : 'Completar' ?>
                                    </a>

                                    <a href="<?= URL ?>todo/edit?id=<?= $todo['id'] ?>"
                                        class="btn btn-sm btn-outline-primary" title="Editar Tarea">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <button type="button" class="btn btn-sm btn-outline-danger" title="Eliminar Tarea"
                                        data-bs-toggle="modal" data-bs-target="#deleteModal"
                                        data-todo-id="<?= $todo['id'] ?>"
                                        data-todo-task="<?= htmlspecialchars($todo['task']) ?>">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center text-muted py-5">
                        <i class="fas fa-clipboard-list fa-3x mb-3"></i>
                        <h5>No hay tareas</h5>
                        <p>
                            <?php if (isset($data['search_term'])): ?>
                                No se encontraron tareas para "<?= htmlspecialchars($data['search_term']) ?>"
                            <?php else: ?>
                                ¡Agrega tu primera tarea!
                            <?php endif; ?>
                        </p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h5 class="mb-3">Panel de Información</h5>
                <p class="text-muted mb-4">
                    Organiza tus actividades diarias de forma simple.
                </p>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deleteModalLabel">Confirmar Eliminación</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                ¿Estás seguro de que quieres eliminar la tarea: <span id="modalTaskName"></span> ?
                Esta acción no se puede deshacer.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <a href="#" id="confirmDeleteButton" class="btn btn-danger">Confirmar</a>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const deleteModal = document.getElementById('deleteModal');
        deleteModal.addEventListener('show.bs.modal', function(event) {

            const button = event.relatedTarget;
            const todoId = button.getAttribute('data-todo-id');
            const todoTask = button.getAttribute('data-todo-task');
            const modalTaskName = deleteModal.querySelector('#modalTaskName');
            const confirmDeleteButton = deleteModal.querySelector('#confirmDeleteButton');

            modalTaskName.textContent = todoTask;
            confirmDeleteButton.href = `<?= URL ?>todo/delete?id=${todoId}`;
        });
    });
</script>

<style>
    .completed-task {
        background-color: #f8f9fa;
    }

    .completed-task h6 {
        color: #6c757d !important;
    }

    .bg-light-yellow {
        background-color: #fffde7;
        border-left: 5px solid #ffc107;
    }
</style>

<?php require_once INCLUDES . 'inc_footer.php'; ?>