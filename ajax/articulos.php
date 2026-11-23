<?php

require_once "../models/Articulos.php";

$articulo = new Articulos();

$idarticulo = isset($_POST["idarticulo"]) ? limpiarCadena($_POST["idarticulo"]) : '';
$idcategoria = isset($_POST["idcategoria"]) ? limpiarCadena($_POST["idcategoria"]) : '';
$codigo = isset($_POST["codigo"]) ? limpiarCadena($_POST["codigo"]) : '';
$nombre = isset($_POST["nombre"]) ? limpiarCadena($_POST["nombre"]) : '';
$stock = isset($_POST["stock"]) ? limpiarCadena($_POST["stock"]) : '';
$descripcion = isset($_POST["descripcion"]) ? limpiarCadena($_POST["descripcion"]) : '';
$imagen = isset($_POST["imagen"]) ? limpiarCadena($_POST["imagen"]) : '';



switch ($_GET["op"]) {
    case 'guardarEditar':

        if ($articulo->nombreExiste($nombre, empty($idarticulo) ? null : $idarticulo)) {
            http_response_code(409);
            echo "Ya existe un artículo con ese nombre";
            break;
        }

        if (!file_exists($_FILES['imagen']['tmp_name']) || !is_uploaded_file($_FILES['imagen']['tmp_name'])) {
            $imagen = $_POST["imagenactual"];
        } else {
            $extensionesPermitidas = array(
                "image/jpg" => "jpg",
                "image/jpeg" => "jpg",
                "image/png" => "png",
            );
            $tipoImagen = $_FILES["imagen"]["type"];

            if (!isset($extensionesPermitidas[$tipoImagen])) {
                http_response_code(415);
                echo "Formato de imagen no permitido";
                break;
            }

            $imagen = bin2hex(random_bytes(16)) . "." . $extensionesPermitidas[$tipoImagen];
            if (!move_uploaded_file($_FILES["imagen"]["tmp_name"], "../files/articulos/" . $imagen)) {
                http_response_code(500);
                echo "No se pudo guardar la imagen";
                break;
            }
        }

        try {
            if (empty($idarticulo)) {
                $respuesta = $articulo->insertar($idcategoria, $codigo, $nombre, $stock, $descripcion, $imagen);
                echo $respuesta ? "Articulo registrado" : "Articulo no se pudo registrar";
            } else {
                $respuesta = $articulo->editar($idarticulo, $idcategoria, $codigo, $nombre, $stock, $descripcion, $imagen);
                echo $respuesta ? "Articulo actualizado" : "Articulo no se pudo actualizar";
            }
        } catch (mysqli_sql_exception $error) {
            if ((int) $error->getCode() !== 1062) {
                throw $error;
            }

            http_response_code(409);
            echo "Ya existe un artículo con ese nombre";
        }

        break;

    case 'desactivar':

        $respuesta = $articulo->desactivar($idarticulo);
        echo $respuesta ? "Articulo desactivada" : "Articulo no se pudo desactivar";

        break;

    case 'activar':

        $respuesta = $articulo->activar($idarticulo);
        echo $respuesta ? "Articulo activada" : "Articulo no se pudo activar";

        break;

    case 'mostrar':

        $respuesta = $articulo->mostrar($idarticulo);
        echo json_encode($respuesta);

        break;

    case 'listar':

        $respuesta = $articulo->listar();
        $data = array();

        while ($resp = $respuesta->fetch_object()) {
            $id = $resp->idarticulo;
            $botonEditar = '<button type="button" class="btn btn-warning btnEditar" data-id="' . $id . '"><i class="fas fa-edit" aria-hidden="true"></i></button>';
            $botonEstado = ($resp->condicion)
                ? '<button type="button" class="btn btn-danger btnDesactivar" data-id="' . $id . '"><i class="fas fa-times-circle" aria-hidden="true"></i></button>'
                : '<button type="button" class="btn btn-success btnActivar" data-id="' . $id . '"><i class="fas fa-check-circle" aria-hidden="true"></i></button>';

            $data[] = array(
                "0" => $botonEditar . ' ' . $botonEstado,
                "1" => $resp->nombre,
                "2" => $resp->categoria,
                "3" => $resp->codigo,
                "4" => $resp->stock,
                "5" => "<img src ='../files/articulos/" . $resp->imagen . "' height = '50px' width = '50'>",
                "6" => ($resp->condicion) ? '<span class="badge bg-success">Activado</span>' : '<span class="badge bg-danger">Desactivado</span>'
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

    case 'selectCategoria':
        require_once "../models/Categoria.php";

        $categoria = new Categoria();
        $respuesta = $categoria->select();

        echo '<option value="">-- Seleccionar categoría --</option>';
        while ($resp = $respuesta->fetch_object()) {
            echo '<option value="' . (int) $resp->idcategoria . '">' . htmlspecialchars($resp->nombre, ENT_QUOTES, 'UTF-8') . '</option>';
        }
        break;
}
