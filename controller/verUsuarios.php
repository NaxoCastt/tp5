<?php 

    include_once(__DIR__ . '/../config.php');


    class VerUsuarios{


        public function listarUsuarios(){

            $obj = new Usuario();

            $arrayUsuarios = $obj->listar("usdeshabilitado IS NOT NULL");

            return $arrayUsuarios;
        }

        public function verUsuario($idusuario){

            $obj = new Usuario();

            $obj->setIdusuario($idusuario);

            $obj->buscar($idusuario);

            return $obj;
        }

        public function modificarUsuario($datos){

            $obj = new Usuario();
            $obj2 = new Usuariorol();
            
            $resp = false;
            if ($obj->buscar($datos['idusuario']) && $obj2->buscar($datos['idusuario'])) { 
                $obj->setUsnombre($datos['usnombre']);
                $obj->setUspass($datos['uspass']);
                $obj->setUsmail($datos['usmail']);
                $obj->setUsdeshabilitado($datos['usfecha']);
                $obj2->setIdrol($datos['idrol']);
                $obj2->setIdusuario($datos['idusuario']);
                if($obj->modificar() && $obj2->modificar()){
                    $resp = true;
                }
            }
            return $resp;
        }

        public function verRolesUsuario($idusuario){

            $obj = new Usuariorol();
            $obj2 = new Rol();
            $obj->buscar($idusuario);
            $idRol = $obj->getIdrol();
            $obj2->buscar($idRol);

            return $obj2;
        }

        public function eliminarUsuario($idusuario){

            $obj = new Usuario();
            $resp = false;
            if ($obj->buscar($idusuario)) { 
                $obj->setUsdeshabilitado(null);
                if($obj->modificar() !== false){
                    $resp = true;
                }
            }
            return $resp;
        }

        public function verificarUsuarioLogueado($usuario, $psw){

            $obj = new Usuario();
            $resp = false;
            $query = "usnombre='" . $usuario . "' AND uspass='" . $psw . "' AND usdeshabilitado IS NOT NULL";
            if(count($obj->listar($query)) > 0){
                $resp = true;
            }
            return $resp;
        }

        public function encontrarId($nombre, $psw){

            $obj = new Usuario();

            $usuario = null;
            
            $usuarios = $obj->listar("usnombre='" . $nombre . "' AND uspass='" . $psw . "' AND usdeshabilitado IS NOT NULL");

            if (count($usuarios) >0 ){

                $usuario = $usuarios[0];
            }

            return $usuario;
        }
    }