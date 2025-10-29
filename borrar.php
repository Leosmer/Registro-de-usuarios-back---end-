<?php

   include './conexion.php';
   include './encabezado1.php';

   $sql = "SELECT * FROM personas";
   
   try {
      $resultado = mysqli_query($enlace, $sql);
      if ($resultado){
         $cantidad = mysqli_num_rows($resultado);
         if ($cantidad > 0){
            ?>
               <div class='table-responsive'>
                  <table class='table table-bordered table-hover'>
                     <thead>
                        <tr>
                           <th>Cédula</th>
                           <th>Nombres</th>
                           <th>Apellidos</th>
                           <th>Correo Electrónico</th>
                           <th>Teléfono</th>
                           <th>Acción</th>
                        </tr>
                     </thead>
                     <tbody>
               <?php while ($data = mysqli_fetch_array($resultado)) { ?>
                        <tr>
                          <td>
                          <?php echo $data['cedula'];?></a></td>
                          <td><?php echo $data['nombres'];?></td>
                          <td><?php echo $data['apellidos'];?></td>
                          <td><?php echo $data['correo'];?></td>
                          <td><?php echo $data['telefono'];?></td>
                          <td><a class="btn btn-danger" href="./borrar.php?id=<?php echo $data['id'];?>">Borrar</a></td>
                        </tr>
               <?php } ?>
                     </tbody>
                  </table>
               </div>
            <?php
               $mensaje = "<div class='alert alert-info'><strong>Atención: </strong>Fin del reporte.</div>";
               $_GET['mensaje'] = $mensaje;
         }else{
            $mensaje = "<div class='alert alert-info'><strong>Atención: </strong>No se tienen registro almacenados.</div>";
            $_GET['mensaje'] = $mensaje;
         }
      }else{
         $mensaje = "<div class='alert alert-warning'><strong>Atención: </strong>" . mysqli_errno($enlace) . ",". mysqli_error($enlace) . "</div>";
         $_GET['mensaje'] = $mensaje;
      }
   } catch (\Throwable $th) {
      $mensaje = "<div class='alert alert-danger'><strong>Atención: </strong>";
      $mensaje = $mensaje  . $th->getMessage();
      $mensaje = $mensaje . "</div>";
      header("location:index.php?mensaje=" .  $mensaje);
   }
   include './pie1.php';
?>