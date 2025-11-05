<?php
include_once('../config.php');

$obj = new VerUsuarios;
$arrayUsuarios = $obj->listarUsuarios();

if (empty($arrayUsuarios)) {

    echo '<h1 class="text-light h-100">No se encuentran personas cargadas</h1>';
} else {
?>


    <table class="table table-dark table-striped table-hover ">
        <thead>
            <tr>
                <th scope="col">Id</th>
                <th scope="col">Nombre</th>
                <th scope="col">Contraseña</th>
                <th scope="col">Dni Mail</th>
                <th scope="col">Habilitacion</th>
                <th scope="col">Rol</th>
                <th scope="col"></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($arrayUsuarios as $auto) { ?>
                <tr>
                    <th scope="row"><?php echo $auto->getIdusuario(); ?></th>
                    <td><?php echo $auto->getUsnombre(); ?></td>
                    <td><?php echo $auto->getUspass(); ?></td>
                    <td><?php echo $auto->getUsmail(); ?></td>
                    <td><?php echo $auto->getUsdeshabilitado(); ?></td>
                    <td><?php $rol = $obj->verRolesUsuario($auto->getIdusuario()); echo $rol->getRodescripcion()  ?></td>
                    <td class="d-flex h-100 gap-4">
                        <form action="modificar.php" method="post">
                            <input type="hidden" name="idusuario" value="<?php echo $auto->getIdusuario(); ?>">
                            <input type="hidden" name="idrol" value="<?php echo $rol->getIdrol(); ?>">
                            <button type="submit" class="btn btn-link p-0 text-decoration-none">
                                <i class="bi bi-pencil"></i>
                            </button>
                        </form>

                        <form action="accion/eliminarLogin.php" method="post">
                            <input type="hidden" name="idusuario" value="<?php echo $auto->getIdusuario(); ?>">
                            <input type="hidden" name="idrol" value="<?php echo $rol->getIdrol(); ?>">
                            <button type="submit" class="btn btn-link p-0 text-decoration-none" onclick="return confirm('¿Estás seguro de que querés eliminar este usuario?')">
                                <i class="bi bi-trash3 text-danger"></i>
                            </button>
                        </form>
                    </td>

                </tr>
            <?php } ?>
        </tbody>
    </table>

<?php
} ?>