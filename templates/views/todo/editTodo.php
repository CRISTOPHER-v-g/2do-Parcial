<?php require_once INCLUDES . 'inc_header.php'; ?>

<?= Toast::flash() ?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">
                    <?= $data['page_title'] ?? 'Editar Tarea' ?>
                </h4>
            </div>
            <div class="card-body">
                <form method="POST" action="<?= URL ?>todo/update">
                    <input type="hidden" name="id" value="<?= $data['todo']['id'] ?>">
                    
                    <div class="mb-3">
                        <label for="task" class="form-label">Tarea *</label>
                        <input type="text" class="form-control" id="task" name="task" 
                               placeholder="¿Qué necesitas hacer?" value="<?= htmlspecialchars($data['todo']['task']) ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Descripción</label>
                        <textarea class="form-control" id="description" name="description" 
                                     rows="3" placeholder="Detalles adicionales (opcional)"><?= htmlspecialchars($data['todo']['description']) ?></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="priority" class="form-label">Prioridad</label>
                        <select class="form-select" id="priority" name="priority">
                            <option value="low" <?= $data['todo']['priority'] == 'low' ? 'selected' : '' ?>>🟢 Baja</option>
                            <option value="medium" <?= $data['todo']['priority'] == 'medium' ? 'selected' : '' ?>>🟡 Media</option>
                            <option value="high" <?= $data['todo']['priority'] == 'high' ? 'selected' : '' ?>>🔴 Alta</option>
                        </select>
                    </div>

                    <div class="form-check mb-4">
                        <?php 
                            $is_favorite = isset($data['todo']['favorito']) && $data['todo']['favorito'] == 1;
                        ?>
                        <input class="form-check-input" type="checkbox" value="1" id="favorito" name="favorito"
                                 <?= $is_favorite ? 'checked' : '' ?>>
                        <label class="form-check-label" for="favorite">
                             <--- Modificar Favorito 
                        </label>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="<?= URL ?>todo" class="btn btn-outline-secondary me-md-2">
                            Cancelar
                        </a>
                        <button type="submit" class="btn btn-primary">
                            Actualizar Tarea
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<div class="card mt-4">
    <div class="card-header d-flex justify-content-between align-items-center bg-light">
        <h5 class="mb-0">
            <i class="fas fa-history me-2"></i> Historial de Seguimientos
        </h5>
        <a href="<?= URL ?>seguimiento/addSeguimiento?todo_id=<?= $data['todo']['id'] ?>" class="btn btn-sm btn-success">
            <i class="fas fa-plus"></i> Agregar Seguimiento
        </a>
    </div>
    
    <div class="card-body p-0">
        <?php if (!empty($data['seguimientos'])): ?>
            <ul class="list-group list-group-flush">
                <?php foreach ($data['seguimientos'] as $seg): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div class="me-auto py-1">
                            <div class="fw-bold small mb-1 text-muted">
                                Registrado: <?= $seg['formatted_date'] ?? date('d/m/Y H:i', strtotime($seg['Seguimiento_date'])) ?>
                            </div>
                            <p class="mb-0"><?= nl2br(htmlspecialchars($seg['description'])) ?></p>
                        </div>
                        <div class="d-flex gap-2 flex-shrink-0">
                            <a href="<?= URL ?>seguimiento/edit?id=<?= $seg['id'] ?>" 
                                class="btn btn-sm btn-outline-primary" 
                                title="Editar Seguimiento">
                                <i class="fas fa-edit"></i> Editar
                            </a>
                            <a href="<?= URL ?>seguimiento/delete?id=<?= $seg['id'] ?>" 
                                class="btn btn-sm btn-outline-danger" 
                                onclick="return confirm('¿Seguro que desea eliminar este seguimiento?');"
                                title="Eliminar Seguimiento">
                                <i class="fas fa-trash"></i>
                            </a>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p class="text-center text-muted p-4 mb-0">
                Aún no hay seguimientos registrados. ¡Agrega el primero!
            </p>
        <?php endif; ?>
    </div>
</div>

<?php require_once INCLUDES . 'inc_footer.php'; ?>