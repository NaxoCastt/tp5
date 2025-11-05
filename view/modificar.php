<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <title>Ver registros</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>

<body class="bg-dark text-white d-flex justify-content-center align-items-center vh-100 w-100">
  <?php
  include_once('../config.php');
  $datos = data_submitted();
  $obj = new VerUsuarios();
  $usuario = $obj->verUsuario($datos['idusuario']);
  $rol = $obj->verRolesUsuario($datos['idusuario']);
  $soloFecha = date('Y-m-d', strtotime($usuario->getUsdeshabilitado()));


  ?>
  <div class="container text-center d-flex w-50 container-fluid">
    <div class="card bg-secondary bg-opacity-25 border-0 mx-auto p-4 w-100 align-items-center ">
      <h2 class="mb-4 text-white">Modificar</h2>

      <form action="accion/actualizarLogin.php" class="w-50 align-items-center justify-content-center" method="post">

        <div class="mb-3 text-start ">
          <label for="usnombre" class="form-label text-light">Nombre:</label>
          <input type="text" class="form-control" id="usnombre" name="usnombre" value="<?php echo $usuario->getUsnombre(); ?>">
        </div>
        <div class="mb-3 text-start">
          <label for="uspass" class="form-label text-light">Contraseña:</label>
          <input type="text" class="form-control" id="uspass" name="uspass" value="<?php echo $usuario->getUspass(); ?>">
        </div>
        <div class="mb-3 text-start">
          <label for="usmail" class="form-label text-light">Mail:</label>
          <input type="text" class="form-control" id="usmail" name="usmail" value="<?php echo $usuario->getUsmail(); ?>">
        </div>
        <div class="mb-3 text-start">
          <label for="usdeshabilitado" class="form-label text-light">Fecha de habilitacion</label>
          <input type="date" class="form-control" id="usfecha" name="usfecha" value="<?php echo $soloFecha; ?>">
        </div>
        <?php
        $rolActual = $rol->getIdrol();
        $roles = [
          0 => 'Jefe',
          1 => 'Obrero',
          2 => 'Carpintero',
          3 => 'Sub-Jefe',
          4 => 'Barrendero'
        ];
        ?>
        <div class="mb-5 text-start">
          <label for="idrol" class="form-label text-light">Rol</label>
          <select class="form-select" id="idrol" name="idrol">
            <?php foreach ($roles as $id => $descripcion): ?>
              <option value="<?php echo $id; ?>" <?php echo ($id == $rolActual) ? 'selected' : ''; ?>>
                <?php echo ucfirst($descripcion); ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>


        <div class="mb-3 text-start justify-content-center align-items-center d-flex gap-3">
          <input type="hidden" name="idusuario" value="<?php echo $usuario->getIdusuario(); ?>">

          <button type="submit" class="btn btn-success">Modificar</button>
          <a href="listarUsuario.php" class="btn btn-light">Volver</a>
        </div>
      </form>

    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>