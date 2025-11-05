<?php 
session_start();
if(isset($_SESSION["nombreUsuario"]) && isset($_SESSION['psw'])){
    header('Location: paginaSegura.php');
    exit;
  }
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <title>Login</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-dark text-white d-flex justify-content-center align-items-center vh-100">
  <?php if (isset($_GET['error']) && $_GET['error'] == 1): ?>
    <div class="alert alert-danger text-center">
      ⚠️ Usuario o contraseña incorrectos.
    </div>
  <?php endif; ?>

  <div class="container mt-5" style="max-width: 400px;">
    <div class="card bg-secondary bg-opacity-25 border-0 mx-auto p-4 text-light shadow">
      <div class="card-body">
        <h4 class="card-title text-center mb-4">🔐 Iniciar sesión</h4>
        <form action="accion/verificarLogin.php" method="post" novalidate>


          <div class="mb-3">
            <label for="usnombre" class="form-label">Nombre</label>
            <input type="text" class="form-control" id="usnombre" name="usnombre" minlength="3" required>
            <div class="invalid-feedback">Ingresá tu nombre de usuario.</div>
          </div>


          <div class="mb-3">
            <label for="uspass" class="form-label">Contraseña</label>
            <input type="password" class="form-control" id="uspass" pattern="[A-Za-z0-9]{6,20}" name="uspass" minlength="3" required>
            <div class="invalid-feedback">Ingresá tu contraseña.</div>
          </div>


          <div class="d-grid gap-3 w-50 d-flex justify-content-center align-items-center mx-auto">
            <button type="submit" class="btn btn-primary">
              <i class="bi bi-box-arrow-in-right"></i> Entrar
            </button>
            <a href="index.php" class="btn btn-light w-100 justify-content-center align-items-center">Volver</a>
          </div>

        </form>
      </div>
    </div>
  </div>
  <script>
    (() => {
      'use strict';
      const forms = document.querySelectorAll('form');
      Array.from(forms).forEach(form => {
        form.addEventListener('submit', event => {
          if (!form.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();
          }
          form.classList.add('was-validated');
        }, false);
      });
    })();
  </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>