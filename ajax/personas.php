<?php

require_once "../models/Persona.php";

$persona = new Persona();

$idpersona = isset($_POST["idpersona"]) ? limpiarCadena($_POST["idpersona"]) : '';
$tipo_persona = isset($_POST["tipo_persona"]) ? limpiarCadena($_POST["tipo_persona"]) : '';
$nombre = isset($_POST["nombre"]) ? limpiarCadena($_POST["nombre"]) : '';
$tipo_documento = isset($_POST["tipo_documento"]) ? limpiarCadena($_POST["tipo_documento"]) : '';
$num_documento = isset($_POST["num_documento"]) ? limpiarCadena($_POST["num_documento"]) : '';
$direccion = isset($_POST["direccion"]) ? limpiarCadena($_POST["direccion"]) : '';
$telefono = isset($_POST["telefono"]) ? limpiarCadena($_POST["telefono"]) : '';
$email = isset($_POST["email"]) ? limpiarCadena($_POST["email"]) : '';

switch ($_GET["op"]) {
    case 'guardarEditar':

        if ($persona->nombreExiste($nombre, empty($idpersona) ? null : $idpersona)) {
            http_response_code(409);
            echo "Ya existe esta persona con ese nombre";
            break;
        }

        try {
            if (empty($idpersona)) {
                $respuesta = $persona->insertar($tipo_persona, $nombre, $tipo_documento, $num_documento, $direccion, $telefono, $email);
                echo $respuesta ? "Persona registrada" : "Persona no se pudo registrar";
            } else {
                $respuesta = $persona->editar($idpersona, $tipo_persona, $nombre, $tipo_documento, $num_documento, $direccion, $telefono, $email);
                echo $respuesta ? "Persona actualizada" : "Persona no se pudo actualizar";
            }
        } catch (mysqli_sql_exception $error) {
            if ((int) $error->getCode() !== 1062) {
                throw $error;
            }

            http_response_code(409);
            echo "Ya existe una persona con ese nombre";
        }

        break;

    case 'mostrar':

        $respuesta = $persona->mostrar($idpersona);
        // Codificar la respuesta como JSON antes de enviarla al cliente
        echo json_encode($respuesta);

        break;

    case 'eliminar':

        $respuesta = $persona->eliminar($idpersona);
        // Enviar una respuesta al cliente indicando si la eliminación fue exitosa o no
        http_response_code($respuesta ? 200 : 404);
        echo $respuesta ? "Persona eliminada" : "Persona no se pudo eliminar";

        break;

    // Listar Proveedores
    case 'listarp':

        $respuesta = $persona->listarp();
        $data = array();

        while ($resp = $respuesta->fetch_object()) {
            $id = $resp->idpersona;
            $botonEditar = '<button type="button" class="btn btn-warning btnEditar" data-id="' . $id . '"><i class="fas fa-edit" aria-hidden="true"></i></button>';
            $botonEstado = '<button type="button" class="btn btn-danger btnEliminar" data-id="' . $id . '"><i class="fas fa-trash" aria-hidden="true"></i></button>';

            $data[] = array(
                "0" => $botonEditar . ' ' . $botonEstado,
                "1" => $resp->nombre,
                "2" => $resp->tipo_documento,
                "3" => $resp->num_documento,
                "4" => $resp->direccion,
                "5" => $resp->telefono,
                "6" => $resp->email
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

    // Listar Clientes
    case 'listarc':

        $respuesta = $persona->listarc();
        $data = array();

        while ($resp = $respuesta->fetch_object()) {
            $id = $resp->idpersona;
            $botonEditar = '<button type="button" class="btn btn-warning btnEditar" data-id="' . $id . '"><i class="fas fa-edit" aria-hidden="true"></i></button>';
            $botonEstado = '<button type="button" class="btn btn-danger btnEliminar" data-id="' . $id . '"><i class="fas fa-trash" aria-hidden="true"></i></button>';

            $data[] = array(
                "0" => $botonEditar . ' ' . $botonEstado,
                "1" => $resp->nombre,
                "2" => $resp->tipo_documento,
                "3" => $resp->num_documento,
                "4" => $resp->direccion,
                "5" => $resp->telefono,
                "6" => $resp->email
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
