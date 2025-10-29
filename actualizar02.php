<?php

   include './conexion.php';

   $sql = "UPDATE personas SET nombres = '$_POST[nombres]',
                              apellidos = '$_POST[apellidos]',
                              sexo = '$_POST[sexo]',
                              fechanac = '$_POST[fechanac]',
                              direccion = '$_POST[direccion]',
                              telefono = '$_POST[telefono]'
                              WHERE id = '$_POST[id]'";
   
   try {
      $resultado = mysqli_query($enlace, $sql);
      if ($resultado){
         $mensaje = "<div class='alert alert-success'><strong>Atención: </strong>Registro fué actualizado con éxito.</div>";
      }else{
         $mensaje = "<div class='alert alert-warning'><strong>Atención: </strong>" . mysqli_errno($enlace) . ",". mysqli_error($enlace) . "</div>";
      }
   } catch (\Throwable $th) {
      $mensaje = "<div class='alert alert-danger'><strong>Atención: </strong>";
      $mensaje = $mensaje  . $th->getMessage();
      $mensaje = $mensaje . "</div>";
   }
   header("location:actualizar.php?mensaje=" . $mensaje);
   
?>