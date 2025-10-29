<?php

   include './encabezado1.php';
   include './conexion.php';

   $sql = "SELECT * FROM personas WHERE id = '$_GET[id]'";

   try {
      $resultado = mysqli_query($enlace, $sql);
      if ($resultado){
         $cantidad = mysqli_num_rows($resultado);
         if ($cantidad > 0){
            $data = mysqli_fetch_array($resultado);
            ?>
               <div class="form-group">
                  <label for="cedula">Cédula:</label>
                  <input type="text" class="form-control" name="numero" value="<?php echo $data['cedula'];?>" readonly>
               </div>
               <div class="form-group">
                  <label for="nombres">Nombres:</label>
                  <input type="text" class="form-control" id="nombres" name="nombres" value="<?php echo $data['nombres'];?>" readonly>
               </div>
               <div class="form-group">
                  <label for="apellidos">Apellidos:</label>
                  <input type="text" class="form-control" id="apellidos" name="apellidos" value="<?php echo $data['apellidos'];?>" readonly>
               </div>
               <div class="form-group">
                  <label for="sexo">Sexo:</label>
                  <?php if ($data['sexo'] == 'F') { ?>
                     <input type="text" class="form-control" id="sexo" name="sexo" value="FEMENINO" readonly>
                  <?php } else {?>
                     <input type="text" class="form-control" id="sexo" name="sexo" value="MASCULINO" readonly>
                  <?php } ?>
               </div>
               <div class="form-group">
                  <label for="fechanac">Fecha de Nacimiento:</label>
                  <input class="form-control" type="date" id="fechanac" name="fechanac" value="<?php echo $data['fechanac'];?>" readonly>
               </div>
               <div class="form-group">
                  <label for="direccion">Dirección:</label>
                  <textarea rows="4" cols="50" name="direccion" id="direccion" style="resize:none;" class="form-control" readonly><?php echo $data['direccion'];?></textarea>
               </div>
               <div class="form-group">
                  <label for="telefono">Teléfono:</label>
                  <input type="text" class="form-control" id="telefono" name="telefono" value= "<?php echo $data['telefono'];?>" readonly>
               </div>
               <div class="form-group">
                  <label for="correo">Correo:</label>
                  <input type="email" class="form-control" id="correo" name="correo"  value= "<?php echo $data['correo'];?>" readonly>
               </div>
            <?php
            $mensaje = "<div class='alert alert-info'><strong>Atención: </strong>Fin de la  consulta.</div>";
            $_GET['mensaje'] = $mensaje;
         }else{
            $mensaje = "<div class='alert alert-info'><strong>Atención: </strong>No se tiene información.</div>";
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