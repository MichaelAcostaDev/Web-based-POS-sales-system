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


        if (empty($idarticulo)) {
            $respuesta = $articulo->insertar($idcategoria, $codigo, $nombre, $stock, $descripcion, $imagen);
            echo $respuesta ? "Articulo registrada" : "Articulo no se pudo registrar";
        } else {
            $respuesta = $articulo->editar($idarticulo, $idcategoria, $codigo, $nombre, $stock, $descripcion, $imagen);
            echo $respuesta ? "Articulo actualizada" : "Articulo no se pudo actualizar";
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
                "6" => $resp->descripcion,
                "7" => ($resp->condicion) ? '<span class="badge bg-success">Activado</span>' : '<span class="badge bg-danger">Desactivado</span>'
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
