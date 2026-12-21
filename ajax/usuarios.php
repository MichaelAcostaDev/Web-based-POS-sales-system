<?php

require_once "../models/Usuario.php";
require_once "../models/Permiso.php";

$usuario = new Usuario();

$idusuario = isset($_POST["idusuario"]) ? limpiarCadena($_POST["idusuario"]) : '';
$nombre = isset($_POST["nombre"]) ? limpiarCadena($_POST["nombre"]) : '';
$tipo_documento = isset($_POST["tipo_documento"]) ? limpiarCadena($_POST["tipo_documento"]) : '';
$num_documento = isset($_POST["num_documento"]) ? limpiarCadena($_POST["num_documento"]) : '';
$direccion = isset($_POST["direccion"]) ? limpiarCadena($_POST["direccion"]) : '';
$telefono = isset($_POST["telefono"]) ? limpiarCadena($_POST["telefono"]) : '';
$email = isset($_POST["email"]) ? limpiarCadena($_POST["email"]) : '';
$cargo = isset($_POST["cargo"]) ? limpiarCadena($_POST["cargo"]) : '';
$login = isset($_POST["login"]) ? limpiarCadena($_POST["login"]) : '';
$clave = isset($_POST["clave"]) ? (string) $_POST["clave"] : '';
$imagen = isset($_POST["imagen"]) ? limpiarCadena($_POST["imagen"]) : '';
$permisos = isset($_POST["permiso"]) && is_array($_POST["permiso"]) ? $_POST["permiso"] : [];

switch ($_GET["op"]) {
    case 'logout':
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
        $_SESSION = array();
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params["path"], $params["domain"], $params["secure"], $params["httponly"]);
        }
        session_destroy();
        header('Location: /views/login.php');
        exit;

    case 'guardarEditar':

        if (!isset($_FILES['imagen']['tmp_name']) || !is_uploaded_file($_FILES['imagen']['tmp_name'])) {
            $imagen = isset($_POST["imagenactual"]) ? limpiarCadena($_POST["imagenactual"]) : '';
        } else {
            $ext = explode(".", $_FILES["imagen"]["name"]);
            if ($_FILES['imagen']['type'] == "image/jpg" || $_FILES['imagen']['type'] == "image/jpeg" || $_FILES['imagen']['type'] == "image/png") {
                $imagen = round(microtime(true)) . '.' . end($ext);
                move_uploaded_file($_FILES["imagen"]["tmp_name"], "../files/usuarios/" . $imagen);
            }
        }

        if (empty($idusuario) && $clave === '') {
            http_response_code(400);
            echo "La clave es obligatoria";
            break;
        }

        $clavehash = $clave === '' ? null : password_hash($clave, PASSWORD_DEFAULT);
        if ($clavehash === false) {
            http_response_code(500);
            echo "No se pudo proteger la clave";
            break;
        }

        if ($usuario->nombreExiste($nombre, empty($idusuario) ? null : $idusuario)) {
            http_response_code(409);
            echo "Ya existe un usuario con este nombre";
            break;
        }

        try {
            if (empty($idusuario)) {
                $respuesta = $usuario->insertar($nombre, $tipo_documento, $num_documento, $direccion, $telefono, $email, $cargo, $login, $clavehash, $imagen, $permisos);
                echo $respuesta ? "usuario registrada" : "usuario no se pudo registrar";
            } else {
                $respuesta = $usuario->editar($idusuario, $nombre, $tipo_documento, $num_documento, $direccion, $telefono, $email, $cargo, $login, $clavehash, $imagen, $permisos);
                echo $respuesta ? "usuario actualizada" : "usuario no se pudo actualizar";
            }
        } catch (mysqli_sql_exception $error) {
            if ((int) $error->getCode() !== 1062) {
                throw $error;
            }

            http_response_code(409);
            echo "Ya existe un usuario con este nombre";
        }

        break;

    case 'activar':
        $respuesta = $usuario->activar($idusuario);
        http_response_code($respuesta ? 200 : 500);
        echo $respuesta ? "usuario activada" : "usuario no se pudo activar";
        break;

    case 'desactivar':
        $respuesta = $usuario->desactivar($idusuario);
        http_response_code($respuesta ? 200 : 500);
        echo $respuesta ? "usuario desactivada" : "usuario no se pudo desactivar";
        break;

    case 'eliminar':
        try {
            $respuesta = $usuario->eliminar($idusuario);
        } catch (mysqli_sql_exception $error) {
            if ((int) $error->getCode() !== 1451) {
                throw $error;
            }

            http_response_code(409);
            echo "No se puede eliminar el usuario porque tiene registros asociados.";
            break;
        }

        http_response_code($respuesta ? 200 : 404);
        echo $respuesta ? "Usuario eliminado" : "No se encontró el usuario";
        break;

    case 'mostrar':

        $respuesta = $usuario->mostrar($idusuario);
        // Codificar la respuesta como JSON antes de enviarla al cliente
        echo json_encode($respuesta);

        break;

    case 'detalle':
        $respuesta = $usuario->mostrarDetalle($idusuario);
        echo json_encode($respuesta);
        break;

    // Listar Proveedores
    case 'listar':

        $respuesta = $usuario->listar();
        $data = array();

        while ($resp = $respuesta->fetch_object()) {
            $id = $resp->idusuario;
            $botonEditar = '<button type="button" class="btn btn-warning btnEditar" data-id="' . $id . '"><i class="fas fa-edit" aria-hidden="true"></i></button>';
            $botonMostrar = '<button type="button" class="btn btn-info btnMostrar" data-id="' . $id . '" title="Ver usuario" aria-label="Ver usuario"><i class="fas fa-eye" aria-hidden="true"></i></button>';
            $botonEliminar = '<button type="button" class="btn btn-danger btnEliminar" data-id="' . $id . '" title="Eliminar usuario" aria-label="Eliminar usuario"><i class="fas fa-trash" aria-hidden="true"></i></button>';
            $botonEstado = ($resp->condicion)
                ? '<button type="button" class="btn btn-danger btnDesactivar" data-id="' . $id . '" title="Desactivar usuario" aria-label="Desactivar usuario"><i class="fas fa-times-circle" aria-hidden="true"></i></button>'
                : '<button type="button" class="btn btn-success btnActivar" data-id="' . $id . '" title="Activar usuario" aria-label="Activar usuario"><i class="fas fa-check-circle" aria-hidden="true"></i></button>';

            $data[] = array(
                "0" => $botonMostrar . ' ' . $botonEstado . ' ' . $botonEditar . ' ' . $botonEliminar,
                "1" => $resp->nombre,
                "2" => $resp->tipo_documento,
                "3" => $resp->num_documento,
                "4" => $resp->telefono,
                "5" => $resp->email,
                "6" => $resp->login,
                "7" => "<img src ='../files/usuarios/" . $resp->imagen . "' height = '50px' width = '50'>",
                "8" => ($resp->condicion) ? '<span class="badge bg-success">Activado</span>' : '<span class="badge bg-danger">Desactivado</span>'
            );
        }

        $result = array(
            "sEcho" => 1,
            "iTotalRecords" => count($data),
            "iTotalDisplayRecords" => count($data),
            "aaData" => $data,
        );

        echo json_encode($result);

        break;

    case 'permisos':

        $permiso = new Permiso();

        $respuesta = $permiso->listar();
        $id = $_GET['id'];
        $marcados = $usuario->listarMarcados($id);

        $valores = array();

        while ($per = $marcados->fetch_object()) {
            array_push($valores, $per->idpermiso);
        }

        while ($resp = $respuesta->fetch_object()) {
            $sw = in_array($resp->idpermiso, $valores) ? 'checked' : '';
            echo '<li> <input type="checkbox" ' . $sw . ' name="permiso[]" value="' . $resp->idpermiso . '">' . $resp->nombre . '</li>';
        }

        break;

    case 'verificar':

        header('Content-Type: application/json');

        $login = isset($_POST['login']) ? limpiarCadena($_POST['login']) : '';
        $clave = isset($_POST['clave']) ? (string) $_POST['clave'] : '';

        $fetch = $usuario->verificar($login, $clave);

        if ($fetch !== null) {
            session_start();
            $_SESSION['idusuario'] = $fetch->idusuario;
            $_SESSION['nombre'] = $fetch->nombre;
            $_SESSION['imagen'] = $fetch->imagen;
            $_SESSION['login'] = $fetch->login;

            $marcados = $usuario->listarPermisosConNombre($fetch->idusuario);
            $valores = array();
            $nombres = array();

            if ($marcados !== false) {
                while ($per = $marcados->fetch_object()) {
                    $valores[] = (int) $per->idpermiso;
                    $nombres[] = $per->nombre;
                }
            }

            $_SESSION['permisos'] = $nombres;

            echo json_encode(array(
                'ok' => true,
                'usuario' => $fetch,
                'permisos' => $nombres
            ));
        } else {
            echo json_encode(array('ok' => false));
        }

        break;
}
