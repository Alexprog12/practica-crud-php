<?php 
include '../config/db.php';
if (isset($_GET['idEditar'])){
    $id = $_GET['idEditar'];
    $res = $conn->query("SELECT * FROM equipos_laboratorio WHERE id=$id");
    $eq = $res->fetch_assoc();
}

if(isset($_POST['actualizar'])){
    $id = $_POST['id'];
    $serie = $_POST['numero_serie'];
    $nombre = $_POST['nombre_equipo'];
    $tipo = $_POST['tipo'];
    $fecha = $_POST['fecha_adquisicion'];
    $estado = $_POST['estado_operativo'];

    $sql = "UPDATE equipos_laboratorio SET numero_serie='$serie', nombre_equipo='$nombre', tipo='$tipo', 
            fecha_adquisicion='$fecha', estado_operativo='$estado' WHERE id=$id";
    $conn->query($sql);
    header("Location: index.php");
}
include '../includes/header.php';
?>
<h2>Editar Equipo</h2>
<form method="POST" class="border p-4">
    <input type="hidden" name="id" value="<?php echo $eq['id']; ?>">
    <label>N° Serie:</label><input type="text" name="numero_serie" class="form-control mb-2" value="<?php echo $eq['numero_serie']; ?>">
    <label>Nombre:</label><input type="text" name="nombre_equipo" class="form-control mb-2" value="<?php echo $eq['nombre_equipo']; ?>">
    <label>Tipo:</label>
    <select name="tipo" class="form-select mb-2">
        <option value="Computadora" <?php echo ($eq['tipo']=='Computadora')?'selected':''; ?>>Computadora</option>
        <option value="Proyector" <?php echo ($eq['tipo']=='Proyector')?'selected':''; ?>>Proyector</option>
        <option value="Servidor" <?php echo ($eq['tipo']=='Servidor')?'selected':''; ?>>Servidor</option>
        <option value="Redes" <?php echo ($eq['tipo']=='Redes')?'selected':''; ?>>Redes</option>
    </select>
    <label>Fecha:</label><input type="date" name="fecha_adquisicion" class="form-control mb-2" value="<?php echo $eq['fecha_adquisicion']; ?>">
    <label>Estado:</label>
    <select name="estado_operativo" class="form-select mb-3">
        <option value="1" <?php echo ($eq['estado_operativo']==1)?'selected':''; ?>>Activo</option>
        <option value="0" <?php echo ($eq['estado_operativo']==0)?'selected':''; ?>>En Reparación</option>
    </select>
    <button type="submit" name="actualizar" class="btn btn-primary">ACTUALIZAR</button>
</form>
<?php include '../includes/footer.php'; ?>