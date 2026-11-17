<?php

require_once "../models/Categoria.php";

$categoria = new Categoria();


$idcategoria = isset($_POST["idcategoria"]) ? limpiarCadena($_POST["idcategoria"]) : '';

$nombre = isset($_POST["nombre"]) ? limpiarCadena($_POST["nombre"]) : '';

$descripcion = isset($_POST["descripcion"]) ? limpiarCadena($_POST["descripcion"]) : '';

switch ($_GET["op"]) {
    case 'guardarEditar':

        if ($categoria->nombreExiste($nombre, empty($idcategoria) ? null : $idcategoria)) {
            http_response_code(409);
            echo "Ya existe una categoría con ese nombre";
            break;
        }

        try {
            if (empty($idcategoria)) {
                $respuesta = $categoria->insertar($nombre, $descripcion);
                echo $respuesta ? "Categoría registrada" : "Categoría no se pudo registrar";
            } else {
                $respuesta = $categoria->editar($idcategoria, $nombre, $descripcion);
                echo $respuesta ? "Categoría actualizada" : "Categoría no se pudo actualizar";
            }
        } catch (mysqli_sql_exception $error) {
            if ((int) $error->getCode() !== 1062) {
                throw $error;
            }

            http_response_code(409);
            echo "Ya existe una categoría con ese nombre";
        }

        break;

    case 'desactivar':

        $respuesta = $categoria->desactivar($idcategoria);
        echo $respuesta ? "Categoría desactivada" : "Categoría no se pudo desactivar";

        break;

    case 'activar':

        $respuesta = $categoria->activar($idcategoria);
        echo $respuesta ? "Categoría activada" : "Categoría no se pudo activar";

        break;

    case 'mostrar':

        $respuesta = $categoria->mostrar($idcategoria);
        echo json_encode($respuesta);

        break;

    case 'listar':

        $respuesta = $categoria->listar();
        $data = array();

        while ($resp = $respuesta->fetch_object()) {
            $id = $resp->idcategoria;
            $botonEditar = '<button type="button" class="btn btn-warning btnEditar" data-id="' . $id . '"><i class="fas fa-edit" aria-hidden="true"></i></button>';
            $botonEstado = ($resp->condicion)
                ? '<button type="button" class="btn btn-danger btnDesactivar" data-id="' . $id . '"><i class="fas fa-times-circle" aria-hidden="true"></i></button>'
                : '<button type="button" class="btn btn-success btnActivar" data-id="' . $id . '"><i class="fas fa-check-circle" aria-hidden="true"></i></button>';

            $data[] = array(
                "0" => $botonEditar . ' ' . $botonEstado,
                "1" => $resp->nombre,
                "2" => $resp->descripcion,
                "3" => ($resp->condicion) ? '<span class="badge bg-success">Activado</span>' : '<span class="badge bg-danger">Desactivado</span>'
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
