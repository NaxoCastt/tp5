<?php 
    include_once('../config.php');

    class Session{

        public function __construct(){
            session_start();
        }

        public function iniciar($nombreUsuario, $psw){
            $_SESSION['nombreUsuario'] = $nombreUsuario;
            $_SESSION['psw'] = $psw;
        }

        public function validar(){

            $bandera = false;

            if(isset($_SESSION['nombreUsuario']) && isset($_SESSION['psw'])){
                $bandera = true;
            }
            return $bandera;
        }

        public function activa(){
            return session_status() == PHP_SESSION_ACTIVE;
        }

        public function getUsuario(){
            return $_SESSION['nombreUsuario'];
        }

        public function getRol(){
            return $_SESSION['rol'];
        }

        public function cerrar(){
            session_unset();
            session_destroy();
        }
        
    }