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

    case 'listar':

        $respuesta = $ingreso->listar();
        $data = array();

        while ($resp = $respuesta->fetch_object()) {
            $id = $resp->idingreso;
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
}
