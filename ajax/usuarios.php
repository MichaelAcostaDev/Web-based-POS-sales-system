<?php

require_once "../models/Usuario.php";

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
$clave = isset($_POST["clave"]) ? limpiarCadena($_POST["clave"]) : '';
$imagen = isset($_POST["imagen"]) ? limpiarCadena($_POST["imagen"]) : '';

switch ($_GET["op"]) {
    case 'guardarEditar':

        if (!isset($_FILES['imagen']['tmp_name']) || !is_uploaded_file($_FILES['imagen']['tmp_name'])) {
            $imagen = $_POST["imagen_actual"];
        } else {
            $ext = explode(".", $_FILES["imagen"]["name"]);
            if ($_FILES['imagen']['type'] == "image/jpg" || $_FILES['imagen']['type'] == "image/jpeg" || $_FILES['imagen']['type'] == "image/png") {
                $imagen = round(microtime(true)) . '.' . end($ext);
                move_uploaded_file($_FILES["imagen"]["tmp_name"], "../files/usuarios/" . $imagen);
            }
        }

        if ($usuario->nombreExiste($nombre, empty($idusuario) ? null : $idusuario)) {
            http_response_code(409);
            echo "Ya existe esta usuario con ese nombre";
            break;
        }

        try {
            if (empty($idusuario)) {
                $respuesta = $usuario->insertar($nombre, $tipo_documento, $num_documento, $direccion, $telefono, $email, $cargo, $login, $clave, $imagen, $_POST['permisos']);
                echo $respuesta ? "usuario registrada" : "usuario no se pudo registrar";
            } else {
                $respuesta = $usuario->editar($idusuario, $nombre, $tipo_documento, $num_documento, $direccion, $telefono, $email, $cargo, $login, $clave, $imagen, $_POST['permisos']);
                echo $respuesta ? "usuario actualizada" : "usuario no se pudo actualizar";
            }
        } catch (mysqli_sql_exception $error) {
            if ((int) $error->getCode() !== 1062) {
                throw $error;
            }

            http_response_code(409);
            echo "Ya existe una usuario con ese nombre";
        }

        break;

    case 'activar':
        $respuesta = $usuario->activar($idusuario);
        echo $respuesta ? "usuario activada" : "usuario no se pudo activar";
        break;

    case 'desactivar':
        $respuesta = $usuario->desactivar($idusuario);
        echo $respuesta ? "usuario desactivada" : "usuario no se pudo desactivar";
        break;

    case 'mostrar':

        $respuesta = $usuario->mostrar($idusuario);
        // Codificar la respuesta como JSON antes de enviarla al cliente
        echo json_encode($respuesta);

        break;

    // Listar Proveedores
    case 'listar':

        $respuesta = $usuario->listar();
        $data = array();

        while ($resp = $respuesta->fetch_object()) {
            $id = $resp->idusuario;
            $botonEditar = '<button type="button" class="btn btn-warning btnEditar" data-id="' . $id . '"><i class="fas fa-edit" aria-hidden="true"></i></button>';
            $botonCerrar = '<button type="button" class="btn btn-danger botonCerrar" data-id="' . $id . '"><i class="fas fa-trash" aria-hidden="true"></i></button>';
            $botonMostrar = '<button type="button" class="btn btn-info btnMostrar" data-id="' . $id . '"><i class="fas fa-eye" aria-hidden="true"></i></button>';
            $botonDesactivar = '<button type="button" class="btn btn-secondary btnDesactivar" data-id="' . $id . '"><i class="fas fa-check" aria-hidden="true"></i></button>';

            $data[] = array(
                "0" => $botonMostrar . ' ' . $botonDesactivar . ' ' . $botonEditar . ' ' . $botonCerrar,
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
            "echo" => 1,
            "totalRecords" => count($data),
            "iTotalDisplayRecords" => count($data),
            "aaData" => $data,
        );

        echo json_encode($result);

        break;
}
