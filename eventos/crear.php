<?php 
include '../config/db.php';
if(isset($_POST['crear'])){
    $titulo = $_POST['titulo_evento'];
    $desc = $_POST['descripcion'];
    $fecha = $_POST['fecha_evento'];
    $modalidad = $_POST['modalidad'];
    $cupo = $_POST['cupo_maximo'];

    $sql = "INSERT INTO eventos_academicos (titulo_evento, descripcion, fecha_evento, modalidad, cupo_maximo) 
            VALUES ('$titulo', '$desc', '$fecha', '$modalidad', '$cupo')";
    $conn->query($sql);
    header("Location: index.php");
}
include '../includes/header.php';
?>
<div class="row justify-content-center">
    <div class="col-md-6 border p-4 bg-white rounded">
        <h3>Nuevo Evento</h3>
        <form method="POST">
            <label>Título del Evento:</label>
            <input type="text" name="titulo_evento" class="form-control mb-2" required>
            <label>Descripción:</label>
            <textarea name="descripcion" class="form-control mb-2" rows="3"></textarea>
            <label>Fecha y Hora:</label>
            <input type="datetime-local" name="fecha_evento" class="form-control mb-2" required>
            <label>Modalidad:</label>
            <select name="modalidad" class="form-select mb-2">
                <option value="Presencial">Presencial</option>
                <option value="Virtual">Virtual</option>
                <option value="Hibrido">Hibrido</option>
            </select>
            <label>Cupo Máximo:</label>
            <input type="number" name="cupo_maximo" class="form-control mb-3" required>
            <button type="submit" name="crear" class="btn btn-success w-100">GUARDAR EVENTO</button>
            <a href="index.php" class="btn btn-secondary w-100 mt-2">Cancelar</a>
        </form>
    </div>
</div>
<?php include '../includes/footer.php'; ?>