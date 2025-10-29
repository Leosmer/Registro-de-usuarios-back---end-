<?php
/* Conexion a base de datos*/
  include './conexion.php';
# Defiir instrucciona procesar #
$cedula = $_POST['documento'] . $_POST['numero'];

$sql = "INSERT INTO personas(nombres,apellidos,cedula,sexo,fechanac,direccion,telefono,correo) VALUES ('$_POST[nombre]', '$_POST[apellidos]', '$cedula', '$_POST[sexo]','$_POST[fechanac]','$_POST[direccion]', '$_POST[telefono]', '$_POST[correo]')";

try {
  $resultado = mysqli_query($enlace, $sql);
  if ($resultado){
    $mensaje = "<div class='alert alert-success'><strong>Atención: </strong>Registro fué almacenado con éxito.</div>";
  }else{
    if (mysqli_errno($enlace) == 1062){
        $mensaje = "<div class='alert alert-warning'><strong>Atención: </strong> Se intentó duplicar un dato, ". mysqli_error($enlace) . "</div>";
    }else{
        $mensaje = "<div class='alert alert-warning'><strong>Atención: </strong>" . mysqli_errno($enlace) . ",". mysqli_error($enlace) . "</div>";
    }
  }
} catch (\Throwable $th) {
  $mensaje = "<div class='alert alert-danger'><strong>Atención: </strong>";
  $mensaje = $mensaje  . $th->getMessage();
  $mensaje = $mensaje . "</div>";
}
header("location:ingresar.php?mensaje=" . $mensaje);
?>