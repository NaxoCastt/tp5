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

    ?>
    <div class="container text-center d-flex w-50 container-fluid">
        <div class="card bg-secondary bg-opacity-25 border-0 mx-auto p-4 w-100 align-items-center d-flex flex-column">


            <h1 class='mb-3 text-light'>Bienvenido! Sesion iniciada</h1>
            <div class="d-flex gap-3">
                <br><a href="index.php" class="btn btn-success">Volver</a>
                <br><a href="accion/cerrarSesion.php" class="btn btn-primary">Cerrar sesion</a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>