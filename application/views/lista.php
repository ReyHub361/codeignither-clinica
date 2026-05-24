<div class="card">
    <div class="card-header bg-primary text-white">
        <h3>Listado de Pacientes</h3>
    </div>
    <div class="card-body">
        <a href="<?= site_url('index.php/paciente/crear') ?>" class="btn btn-success mb-3">
            + Nuevo Paciente
        </a>
        
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nombre Completo</th>
                    <th>Diagnóstico</th>
                    <th>Fecha de Ingreso</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($pacientes)): ?>
                <tr><td colspan="5" class="text-center">No hay pacientes registrados</td></tr>
                <?php else: ?>
                    <?php foreach($pacientes as $p): ?>
                    <tr>
                        <td><?= $p->id ?></td>
                        <td><?= htmlspecialchars($p->nombre_completo) ?></td>
                        <td><?= htmlspecialchars(substr($p->diagnostico, 0, 50)) . (strlen($p->diagnostico) > 50 ? '...' : '') ?></td>
                        <td><?= date('d/m/Y', strtotime($p->fecha_ingreso)) ?></td>
                        <td>
                            <a href="<?= site_url('index.php/paciente/editar/'.$p->id) ?>" class="btn btn-warning btn-sm">✏️ Editar</a>
                            <a href="<?= site_url('index.php/paciente/eliminar/'.$p->id) ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este paciente?')">🗑️ Eliminar</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>