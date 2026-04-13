<?php 
include '../config/db.php';
include '../includes/header.php';

if (isset($_GET['idLeer'])) {
    $id = $_GET['idLeer'];
    // Consulta para obtener solo el equipo específico
    $sql = "SELECT * FROM equipos_laboratorio WHERE id = $id";
    $resultado = $conn->query($sql);
    $eq = $resultado->fetch_assoc();

    if (!$eq) {
        echo "<div class='alert alert-danger'>Equipo no encontrado.</div>";
        exit;
    }
} else {
    header("Location: index.php");
    exit;
}
?>

<div class="row justify-content-center mt-4">
    <div class="col-md-7">
        <div class="card border-info shadow">
            <div class="card-header bg-info text-white">
                <h4 class="mb-0">Ficha Técnica: <?php echo $eq['nombre_equipo']; ?></h4>
            </div>
            <div class="card-body">
                <table class="table table-striped">
                    <tr>
                        <th width="30%">ID de Registro:</th>
                        <td><?php echo $eq['id']; ?></td>
                    </tr>
                    <tr>
                        <th>Número de Serie:</th>
                        <td class="text-primary fw-bold"><?php echo $eq['numero_serie']; ?></td>
                    </tr>
                    <tr>
                        <th>Categoría/Tipo:</th>
                        <td><?php echo $eq['tipo']; ?></td>
                    </tr>
                    <tr>
                        <th>Fecha de Ingreso:</th>
                        <td><?php echo date('d/m/Y', strtotime($eq['fecha_adquisicion'])); ?></td>
                    </tr>
                    <tr>
                        <th>Estado Actual:</th>
                        <td>
                            <?php if ($eq['estado_operativo'] == 1): ?>
                                <span class="badge bg-success">OPERATIVO / DISPONIBLE</span>
                            <?php else: ?>
                                <span class="badge bg-danger">BAJA TEMPORAL / REPARACIÓN</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                </table>
            </div>
            <div class="card-footer d-flex justify-content-between">
                <a href="index.php" class="btn btn-secondary">Regresar al Listado</a>
                <div>
                    <a href="editar.php?idEditar=<?php echo $eq['id']; ?>" class="btn btn-primary">Modificar Datos</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>