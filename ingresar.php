<?php
  include "./encabezado1.php";
?>
<form action="./ingresar01.php" method="post">
  <label for="cedula">Cédula:</label>
  <div class="input-group">
        <select class="form-control" name="documento">
            <option value="V">V</option>
            <option value="E">E</option>
            <option value="P">P</option>
        </select>
        <span class="input-group-addon">-</span>
        <input type="text" class="form-control" name="numero">
  </div>
      <div class="form-group">
        <label for="nombres">nombres:</label>
        <input type="text" name="nombres" class="form-control" id="nombres">
      </div>
  <div class="form-group">
    <label for="apellidos">apellidos:</label>
    <input type="Text" class="form-control" id="apellidos" name="apellidos">
  </div>
  <div calss="formgroup">
<label for="sexo">sex</label>
  <div class="radio">
    <label><input type="radio" id="sexo" name="sexo" value="M">FEMENINO</label>
  </div>
    <div class="radio">
      <label><input type="radio" id="sexo" name="sexo" value="F">MASCULINO</label>
    </div>
  </div>

  <div class="form-group">
    <label for="fechanac">Fecha de nacimiento</label>
    <input class="form-control" type="date" name="fechanac" name="fechanac" required>
  </div>
  <div class="form-group">
      <label for="direccion">Dirección:</label>
      <textarea rows="4" cols="50" name="direccion" id="direccion" style="resize:none;" class="form-control" required></textarea>
  </div>
  <div class="form-group">
      <label for="telefono">Teléfono:</label>
      <input type="text" class="form-control" id="telefono" name="telefono" required>
  </div>
  <div class="form-group">
      <label for="correo">Correo:</label>
      <input type="email" class="form-control" id="correo" name="correo" required>
  </div>
  <button type="submit" class="btn btn-primary">GUARDAR</button>
</form>
<?php
  include "./pie1.php";
?>