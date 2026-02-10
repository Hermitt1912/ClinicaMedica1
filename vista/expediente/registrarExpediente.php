<?php
include __DIR__ . '/../layout/header.php';
?>

<div class="container mt-4">
    <h2>Registrar Expediente Médico</h2>

    <form method="post" action="index.php?accion=guardarExpediente">

        <div class="mb-3">
            <label class="form-label">Paciente</label>
            <select name="idPaciente" class="form-select" required>
                <option value="">Seleccione</option>
                <?php foreach ($pacientes as $p): ?>
                    <option value="<?= $p['idPaciente'] ?>">
                        <?= $p['nombre'] . ' ' . $p['apellido'] ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Diagnóstico</label>
            <textarea name="diagnostico" class="form-control" rows="3" required></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Tratamiento</label>
            <textarea name="tratamiento" class="form-control" rows="3" required></textarea>
        </div>
        <button type="submit" class="btn btn-success">
            Guardar Expediente Médico
        </button>
    </form>
</div>

<?php
include __DIR__ . '/../layout/footer.php';
?>