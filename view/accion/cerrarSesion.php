<?php
    include_once("../../config.php");
    $obj = new Session();
    $obj->cerrar();
    header('Location: ../login.php');