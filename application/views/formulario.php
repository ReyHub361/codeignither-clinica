<div class="card">
    <div class="card-header bg-success text-white">
        <h3>Nuevo Paciente</h3>
    </div>
    <div class="card-body">
        <form action="<?= base_url('index.php/paciente/guardar') ?>" method="post">
            <div class="mb-3">
                <label class="form-label">Nombre Completo *</label>
                <input type="text" name="nombre_completo" class="form-control" placeholder="Ej: Juan Carlos Pérez González" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Diagnóstico *</label>
                <textarea name="diagnostico" class="form-control" rows="4" placeholder="Describir el diagnóstico o motivo de consulta..." required></textarea>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Fecha de Ingreso *</label>
                <input type="date" name="fecha_ingreso" class="form-control" value="<?= date('Y-m-d') ?>" required>
            </div>
            
            <button type="submit" class="btn btn-primary">Guardar</button>
            <a href="<?= base_url('index.php/paciente') ?>" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>