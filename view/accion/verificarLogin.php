<?php


    include_once(__DIR__ . '/../../config.php');

    
    $datos = data_submitted();
    $obj = new Session();
    $obj2 = new VerUsuarios();

    if ($obj2->verificarUsuarioLogueado($datos['usnombre'], $datos['uspass'])){

        $usuario = $obj2->encontrarId($datos['usnombre'], $datos['uspass']);

        $rol = $obj2->verRolesUsuario($usuario->getIdusuario())->getRodescripcion();
        $_SESSION['rol'] = $rol;
        $obj->iniciar($datos['usnombre'], $datos['uspass']);
    }

    if($obj->validar()){

         header('Location: ../paginaSegura.php');
    }
    else{

         header('Location: login.php?error=1');
    }
