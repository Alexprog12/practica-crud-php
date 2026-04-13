<?php 
include '../config/db.php';
include '../includes/header.php'; 
?>

<div class="container mt-3">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-cpu"></i> Inventario de Equipos de Laboratorio</h2>
        <a href="crear.php" class="btn btn-success">
            <i class="bi bi-plus-circle"></i> Registrar Nuevo Equipo
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover shadow-sm">
            <thead class="table-dark text-center">
                <tr>
                    <th>ID</th>
                    <th>Nro. Serie</th>
                    <th>Nombre del Equipo</th>
                    <th>Tipo</th>
                    <th>Fecha Adquisición</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody class="align-middle">
                <?php
                $sql = "SELECT * FROM equipos_laboratorio";
                $resultado = $conn->query($sql);
                
                if ($resultado->num_rows > 0) {
                    while ($fila = $resultado->fetch_assoc()) { ?>
                        <tr>
                            <td class="text-center"><?php echo $fila['id']; ?></td>
                            <td class="fw-bold"><?php echo $fila['numero_serie']; ?></td>
                            <td><?php echo $fila['nombre_equipo']; ?></td>
                            <td><span class="badge bg-secondary"><?php echo $fila['tipo']; ?></span></td>
                            <td class="text-center"><?php echo $fila['fecha_adquisicion']; ?></td>
                            <td class="text-center">
                                <?php if ($fila['estado_operativo'] == 1): ?>
                                    <span class="badge bg-success">Activo</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">En Reparación</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <a href="leer.php?idLeer=<?php echo $fila['id']; ?>" class="btn btn-info btn-sm text-white">Ver</a>
                                    <a href="editar.php?idEditar=<?php echo $fila['id']; ?>" class="btn btn-primary btn-sm">Editar</a>
                                    <a href="eliminar.php?idEliminar=<?php echo $fila['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Está seguro de eliminar este equipo?')">Eliminar</a>
                                </div>
                            </td>
                        </tr>
                    <?php } 
                } else {
                    echo "<tr><td colspan='7' class='text-center'>No hay equipos registrados.</td></tr>";
                } ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>