<div class="card">
    <div class="card-header bg-warning">
        <h3>Editar Paciente</h3>
    </div>
    <div class="card-body">
        <form action="<?= base_url('index.php/paciente/actualizar/'.$paciente->id) ?>" method="post">
            <div class="mb-3">
                <label class="form-label">Nombre Completo *</label>
                <input type="text" name="nombre_completo" class="form-control" value="<?= htmlspecialchars($paciente->nombre_completo) ?>" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Diagnóstico *</label>
                <textarea name="diagnostico" class="form-control" rows="4" required><?= htmlspecialchars($paciente->diagnostico) ?></textarea>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Fecha de Ingreso *</label>
                <input type="date" name="fecha_ingreso" class="form-control" value="<?= $paciente->fecha_ingreso ?>" required>
            </div>
            
            <button type="submit" class="btn btn-primary">Actualizar</button>
            <a href="<?= base_url('index.php/paciente') ?>" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>