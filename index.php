<?php 
include 'config/db.php';
include 'includes/header.php'; 

// Consultas para el resumen del Dashboard
$resEquipos = $conn->query("SELECT count(*) as total FROM equipos_laboratorio");
$totalEquipos = $resEquipos->fetch_assoc()['total'];

$resEventos = $conn->query("SELECT count(*) as total FROM eventos_academicos");
$totalEventos = $resEventos->fetch_assoc()['total'];
?>

<div class="row">
    <div class="col-12 text-center mb-5">
        <h1 class="display-4 fw-bold text-dark">Panel de Gestión Académica</h1>
        <p class="lead text-muted">Bienvenido al sistema centralizado de inventario y agenda.</p>
        <hr class="my-4">
    </div>

    <div class="col-md-6 mb-4">
        <div class="card h-100 border-primary shadow">
            <div class="card-body text-center">
                <h1 class="display-1 text-primary"><i class="bi bi-laptop"></i></h1>
                <h3 class="card-title">Inventario de Equipos</h3>
                <p class="card-text fs-5">Tienes <strong><?php echo $totalEquipos; ?></strong> dispositivos registrados.</p>
                <div class="d-grid gap-2 p-3">
                    <a href="equipos/index.php" class="btn btn-primary btn-lg">Administrar Lista</a>
                    <a href="equipos/crear.php" class="btn btn-outline-primary">Añadir Nuevo Equipo</a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-4">
        <div class="card h-100 border-dark shadow">
            <div class="card-body text-center">
                <h1 class="display-1 text-dark"><i class="bi bi-calendar-check"></i></h1>
                <h3 class="card-title">Agenda de Eventos</h3>
                <p class="card-text fs-5">Hay <strong><?php echo $totalEventos; ?></strong> eventos programados.</p>
                <div class="d-grid gap-2 p-3">
                    <a href="eventos/index.php" class="btn btn-dark btn-lg">Administrar Agenda</a>
                    <a href="eventos/crear.php" class="btn btn-outline-dark">Crear Nuevo Evento</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>