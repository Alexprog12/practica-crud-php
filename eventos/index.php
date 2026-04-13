<?php 
include '../config/db.php';
include '../includes/header.php'; 
?>

<div class="container mt-3">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-calendar-event"></i> Agenda de Eventos Académicos</h2>
        <a href="crear.php" class="btn btn-success">
            <i class="bi bi-calendar-plus"></i> Crear Nuevo Evento
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-bordered shadow-sm">
            <thead class="table-dark text-center">
                <tr>
                    <th>ID</th>
                    <th>Título del Evento</th>
                    <th>Fecha y Hora</th>
                    <th>Modalidad</th>
                    <th>Cupo</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody class="align-middle">
                <?php
                $sql = "SELECT * FROM eventos_academicos ORDER BY fecha_evento ASC";
                $resultado = $conn->query($sql);
                
                if ($resultado->num_rows > 0) {
                    while ($fila = $resultado->fetch_assoc()) { ?>
                        <tr>
                            <td class="text-center"><?php echo $fila['id']; ?></td>
                            <td class="fw-bold"><?php echo $fila['titulo_evento']; ?></td>
                            <td class="text-center"><?php echo date('d/m/Y H:i', strtotime($fila['fecha_evento'])); ?></td>
                            <td class="text-center">
                                <span class="badge rounded-pill <?php 
                                    echo ($fila['modalidad'] == 'Presencial') ? 'bg-primary' : (($fila['modalidad'] == 'Virtual') ? 'bg-info' : 'bg-warning text-dark'); 
                                ?>">
                                    <?php echo $fila['modalidad']; ?>
                                </span>
                            </td>
                            <td class="text-center"><?php echo $fila['cupo_maximo']; ?></td>
                            <td class="text-center">
                                <a href="leer.php?idLeer=<?php echo $fila['id']; ?>" class="btn btn-info btn-sm text-white">Ver Detalles</a>
                                <a href="editar.php?idEditar=<?php echo $fila['id']; ?>" class="btn btn-warning btn-sm">Editar</a>
                                <a href="eliminar.php?idEliminar=<?php echo $fila['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar definitivamente este evento?')">Eliminar</a>
                            </td>
                        </tr>
                    <?php } 
                } else {
                    echo "<tr><td colspan='6' class='text-center text-muted'>No hay eventos programados.</td></tr>";
                } ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>