<?php

require_once "../models/Ingreso.php";

$ingreso = new Ingreso();

$idingreso = isset($_POST["idingreso"]) ? limpiarCadena($_POST["idingreso"]) : "";
$idproveedor = isset($_POST["idproveedor"]) ? limpiarCadena($_POST["idproveedor"]) : "";
$idusuario = isset($_POST["idusuario"]) ? limpiarCadena($_POST["idusuario"]) : "";
$tipo_comprobante = isset($_POST["tipo_comprobante"]) ? limpiarCadena($_POST["tipo_comprobante"]) : "";
$serie_comprobante = isset($_POST["serie_comprobante"]) ? limpiarCadena($_POST["serie_comprobante"]) : "";
$num_comprobante = isset($_POST["num_comprobante"]) ? limpiarCadena($_POST["num_comprobante"]) : "";
$fecha_hora = isset($_POST["fecha_hora"]) ? limpiarCadena($_POST["fecha_hora"]) : "";
$impuesto = isset($_POST["impuesto"]) ? limpiarCadena($_POST["impuesto"]) : "";
$total_compra = isset($_POST["total_compra"]) ? limpiarCadena($_POST["total_compra"]) : "";

switch ($_GET["op"]) {
    case 'guardarEditar':

        if (empty($idingreso)) {
            $respuesta = $ingreso->insertar($idproveedor, $idusuario, $tipo_comprobante, $serie_comprobante, $num_comprobante, $fecha_hora, $impuesto, $total_compra, $_POST["idarticulo"], $_POST["cantidad"], $_POST["precio_compra"], $_POST["precio_venta"]);
            echo $respuesta ? "Ingreso registrado" : "No se pudo registrar el ingreso";
        }

        break;

    case 'anular':

        $respuesta = $ingreso->anular($idingreso);
        echo $respuesta ? "Ingreso anulado" : "No se pudo anular el ingreso";

        break;

    case 'mostrar':

        $respuesta = $ingreso->mostrar($idingreso);
        echo json_encode($respuesta);
        break;

    case 'listarDetalle':

        $id = $_GET['id'];

        $respuesta = $ingreso->listarDetalle($id);

        $total = 0;

        echo '<thead style="background-color:#A9D0F5">
                <th>Opciones</th>
                <th>Artículo</th>
                <th>Cantidad</th>
                <th>Precio Compra</th>
                <th>Precio Venta</th>
                <th>Subtotal</th>
            </thead>';

        while ($reg = $respuesta->fetch_object()) {
            echo '<tr class="filas">
                    <td></td>
                    <td>' . $reg->nombre . '</td>
                    <td>' . $reg->cantidad . '</td>
                    <td>' . $reg->precio_compra . '</td>
                    <td>' . $reg->precio_venta . '</td>
                    <td>' . $reg->cantidad * $reg->precio_compra . '</td>
                </tr>';

            $total += $reg->cantidad * $reg->precio_compra;
        }

        echo '<tfoot>
                <th>TOTAL</th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th><h4 id="total">S/. ' . $total . '</h4><input type="hidden" name="total_compra" id="total_compra"></th>
            </tfoot>';

        break;

    case 'listar':

        $respuesta = $ingreso->listar();

        $data = array();

        while ($reg = $respuesta->fetch_object()) {
            $data[] = array(
                "0" => ($reg->estado == 'Aceptado') ? '<button class="btn btn-warning" onclick="mostrar(' . $reg->idingreso . ')"><i class="fa fa-eye"></i></button>' .
                    ' <button class="btn btn-danger" onclick="anular(' . $reg->idingreso . ')"><i class="fa fa-close"></i></button>' :
                    '<button class="btn btn-warning" onclick="mostrar(' . $reg->idingreso . ')"><i class="fa fa-eye"></i></button>',
                "1" => $reg->fecha,
                "2" => $reg->proveedor,
                "3" => $reg->usuario,
                "4" => $reg->tipo_comprobante,
                "5" => $reg->serie_comprobante . '-' . $reg->num_comprobante,
                "6" => $reg->total_compra,
                "7" => ($reg->estado == 'Aceptado') ? '<span class="label bg-green">Aceptado</span>' :
                    '<span class="label bg-red">Anulado</span>'
            );
        }

        $results = array(
            "sEcho" => 1,
            "iTotalRecords" => count($data),
            "iTotalDisplayRecords" => count($data),
            "aaData" => $data
        );
        echo json_encode($results);

        break;

    case 'selectProveedor':
        require_once "../models/Persona.php";
        $persona = new Persona();

        $respuesta = $persona->listarP();

        while ($reg = $respuesta->fetch_object()) {
            echo '<option value=' . $reg->idpersona . '>' . $reg->nombre . '</option>';
        }

        break;

    case 'listarArticulos':
        require_once "../models/Articulos.php";

        $articulo = new Articulos();

        $respuesta = $articulo->listar();

        $data = array();

        while ($reg = $respuesta->fetch_object()) {
            $data[] = array(
                "0" => $reg->nombre,
                "1" => $reg->categoria,
                "2" => $reg->precio_venta,
                "3" => $reg->stock
            );
        }

        $results = array(
            "sEcho" => 1,
            "iTotalRecords" => count($data),
            "iTotalDisplayRecords" => count($data),
            "aaData" => $data
        );
        echo json_encode($results);

        break;
}
