<?php 
include '../config/db.php';
if (isset($_GET['idEditar'])){
    $id = $_GET['idEditar'];
    $sql = "SELECT * FROM eventos_academicos WHERE id = $id";
    $resultado = $conn->query($sql);
    $ev = $resultado->fetch_assoc();
}

if(isset($_POST['actualizar'])){
    $id = $_POST['id'];
    $titulo = $_POST['titulo_evento'];
    $desc = $_POST['descripcion'];
    $fecha = $_POST['fecha_evento'];
    $modalidad = $_POST['modalidad'];
    $cupo = $_POST['cupo_maximo'];

    $sql = "UPDATE eventos_academicos SET titulo_evento='$titulo', descripcion='$desc', 
            fecha_evento='$fecha', modalidad='$modalidad', cupo_maximo='$cupo' WHERE id = $id";
    $conn->query($sql);
    header("Location: index.php");
}
include '../includes/header.php';
?>
<div class="row justify-content-center">
    <div class="col-md-6 border p-4 bg-white rounded">
        <h3>Editar Evento</h3>
        <form method="POST">
            <input type="hidden" name="id" value="<?php echo $ev['id']; ?>">
            <label>Título:</label>
            <input type="text" name="titulo_evento" class="form-control mb-2" value="<?php echo $ev['titulo_evento']; ?>">
            <label>Descripción:</label>
            <textarea name="descripcion" class="form-control mb-2" rows="3"><?php echo $ev['descripcion']; ?></textarea>
            <label>Fecha y Hora:</label>
            <input type="datetime-local" name="fecha_evento" class="form-control mb-2" value="<?php echo date('Y-m-d\TH:i', strtotime($ev['fecha_evento'])); ?>">
            <label>Modalidad:</label>
            <select name="modalidad" class="form-select mb-2">
                <option value="Presencial" <?php echo ($ev['modalidad']=='Presencial')?'selected':''; ?>>Presencial</option>
                <option value="Virtual" <?php echo ($ev['modalidad']=='Virtual')?'selected':''; ?>>Virtual</option>
                <option value="Hibrido" <?php echo ($ev['modalidad']=='Hibrido')?'selected':''; ?>>Hibrido</option>
            </select>
            <label>Cupo:</label>
            <input type="number" name="cupo_maximo" class="form-control mb-3" value="<?php echo $ev['cupo_maximo']; ?>">
            <button type="submit" name="actualizar" class="btn btn-primary w-100">GUARDAR CAMBIOS</button>
            <a href="index.php" class="btn btn-secondary w-100 mt-2">Volver</a>
        </form>
    </div>
</div>
<?php include '../includes/footer.php'; ?>