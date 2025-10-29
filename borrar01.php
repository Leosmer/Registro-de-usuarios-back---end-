<?php

  include './conexion.php';
  $sql = "DELETE FROM personas WHERE id = '$_GET[id]'";
  try {
      $resultado = mysqli_query($enlace, $sql);
      if ($resultado){
        
        $mensaje = "<div class='alert alert-success'><strong>Atención: </strong>Registro fue borrado</div>";
      }else{
        $mensaje = "<div class='alert alert-info'><strong>Atención: </strong>" . mysqli_error($enlace) . "</div>";
      }
      header("location:borrar.php?mensaje=" . $mensaje);
  } catch (\Throwable $th) {
      $mensaje = "<div class='alert alert-danger'><strong>Atención: </strong>";
      $mensaje = $mensaje  . $th->getMessage();
      $mensaje = $mensaje . "</div>";
      header("location:index.php?mensaje=" .  $mensaje);
  }

?>