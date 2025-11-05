<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Ver registros</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>
<body class="bg-dark text-white d-flex justify-content-center align-items-center vh-100">

  <div class="container text-center d-flex flex-column">
    <div class="card bg-secondary bg-opacity-25 border-0 mx-auto p-4 justify-content-center align-items-center">
      <h2 class="mb-4 text-white">Usuarios</h2>

        <?php include_once ('accion/tabla.php');  ?>

        <a href="index.php" class="btn btn-light w-25 justify-content-center align-items-center">Volver</a>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>