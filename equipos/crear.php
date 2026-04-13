<?php 
include '../config/db.php';
if(isset($_POST['guardar'])){
    $serie = $_POST['numero_serie'];
    $nombre = $_POST['nombre_equipo'];
    $tipo = $_POST['tipo'];
    $fecha = $_POST['fecha_adquisicion'];
    $estado = $_POST['estado_operativo'];

    $sql = "INSERT INTO equipos_laboratorio (numero_serie, nombre_equipo, tipo, fecha_adquisicion, estado_operativo) 
            VALUES ('$serie', '$nombre', '$tipo', '$fecha', '$estado')";
    $conn->query($sql);
    header("Location: index.php");
}
include '../includes/header.php';
?>
<h2>Registrar Nuevo Equipo</h2>
<form method="POST" class="border p-4">
    <label>N° Serie:</label><input type="text" name="numero_serie" class="form-control mb-2" required>
    <label>Nombre:</label><input type="text" name="nombre_equipo" class="form-control mb-2" required>
    <label>Tipo:</label>
    <select name="tipo" class="form-select mb-2">
        <option value="Computadora">Computadora</option>
        <option value="Proyector">Proyector</option>
        <option value="Servidor">Servidor</option>
        <option value="Redes">Redes</option>
    </select>
    <label>Fecha Adquisición:</label><input type="date" name="fecha_adquisicion" class="form-control mb-2" required>
    <label>Estado:</label>
    <select name="estado_operativo" class="form-select mb-3">
        <option value="1">Activo</option>
        <option value="0">En Reparación</option>
    </select>
    <button type="submit" name="guardar" class="btn btn-success">GUARDAR</button>
</form>
<?php include '../includes/footer.php'; ?>