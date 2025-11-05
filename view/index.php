<?php
        if (isset($_SESSION["nombreUsuario"]) && isset($_SESSION['psw'])) {
          header('Location: paginaSegura.php');
        }
        ?>
<!DOCTYPE html>
<html lang="es">


<head>
  <meta charset="UTF-8">
  <title>Inicio del Proyecto</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-dark text-white d-flex justify-content-center align-items-center vh-100">

  <div class="container text-center">
    <div class="card bg-secondary bg-opacity-25 border-0 mx-auto p-4" style="max-width: 400px;">
      <h2 class="mb-4 text-white">Bienvenido</h2>
      <div class="d-grid gap-3">
        <a href="listarUsuario.php" class="btn btn-primary btn-lg">Ver a los registrados</a>
        
        <a href="login.php" class="btn btn-success btn-lg">Probar usuario y contraseña</a>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>