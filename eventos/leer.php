<?php 
include '../config/db.php';
include '../includes/header.php';

if (isset($_GET['idLeer'])) {
    $id = $_GET['idLeer'];
    $sql = "SELECT * FROM eventos_academicos WHERE id = $id";
    $resultado = $conn->query($sql);
    $ev = $resultado->fetch_assoc();

    if (!$ev) {
        echo "<div class='alert alert-danger'>Evento no encontrado.</div>";
        exit;
    }
} else {
    header("Location: index.php");
    exit;
}
?>

<div class="row justify-content-center mt-4">
    <div class="col-md-8">
        <div class="card border-success shadow-lg">
            <div class="card-header bg-success text-white">
                <h3 class="mb-0">Detalles del Evento</h3>
            </div>
            <div class="card-body">
                <h2 class="text-success mb-3"><?php echo $ev['titulo_evento']; ?></h2>
                
                <div class="p-3 bg-light rounded mb-4">
                    <h5 class="text-muted">Descripción:</h5>
                    <p class="lead"><?php echo nl2br($ev['descripcion']); ?></p>
                </div>

                <div class="row text-center">
                    <div class="col-md-4 border-end">
                        <p class="text-muted mb-1">Fecha y Hora:</p>
                        <h6><?php echo date('d/m/Y - H:i', strtotime($ev['fecha_evento'])); ?></h6>
                    </div>
                    <div class="col-md-4 border-end">
                        <p class="text-muted mb-1">Modalidad:</p>
                        <h6 class="text-uppercase"><?php echo $ev['modalidad']; ?></h6>
                    </div>
                    <div class="col-md-4">
                        <p class="text-muted mb-1">Cupo Máximo:</p>
                        <h6><?php echo $ev['cupo_maximo']; ?> Participantes</h6>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-white d-flex justify-content-between py-3">
                <a href="index.php" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Volver a la Agenda
                </a>
                <a href="editar.php?idEditar=<?php echo $ev['id']; ?>" class="btn btn-success">
                    <i class="bi bi-pencil-square"></i> Editar Información
                </a>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>