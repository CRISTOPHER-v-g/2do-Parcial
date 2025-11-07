<?php require_once INCLUDES . 'inc_header.php'; ?>
<?= Toast::flash() ?>

<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><?= $d->page_title ?? 'Agregar Nuevo Seguimiento' ?></h5>
            </div>

            <div class="card-body">
                <p class="mb-3">
                    Tarea: <span class="fw-bold"><?= htmlspecialchars($d->todo->task) ?></span>
                </p>

                <form method="POST" action="<?= URL ?>seguimiento/store">
                    
                    <input type="hidden" name="todo_id" value="<?= $d->todo->id ?>">

                    <div class="mb-3">
                        <label for="description" class="form-label">Descripción del Seguimiento</label>
                        <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="Seguimiento_date" class="form-label">Fecha y Hora</label>
                        <input type="datetime-local" class="form-control" id="Seguimiento_date" name="Seguimiento_date" required value="<?= date('Y-m-d\TH:i') ?>">
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="<?= URL ?>seguimiento/list?id=<?= $d->todo->id ?>" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i> Volver
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> Guardar Seguimiento
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once INCLUDES . 'inc_footer.php'; ?>