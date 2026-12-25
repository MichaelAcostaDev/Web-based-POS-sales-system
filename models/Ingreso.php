<?php

require_once "../config/conexion.php";

class Ingreso
{

    public function __construct() {}


    public function insertar($idproveedor, $idusuario, $tipo_comprobante, $serie_comprobante, $num_comprobante, $fecha_hora, $impuesto, $total_compra, $idarticulo, $cantidad, $precio_compra, $precio_venta)
    {
        $sql = "INSERT INTO ingreso (idproveedor, idusuario, tipo_comprobante, serie_comprobante, num_comprobante, fecha_hora, impuesto, total_compra, estado) VALUES ('$idproveedor', '$idusuario', '$tipo_comprobante', '$serie_comprobante', '$num_comprobante', '$fecha_hora', '$impuesto', '$total_compra', 'Aceptado')";

        $idingresoNuevo = ejecutarConsulta_retornarID($sql);

        $num_elementos = 0;
        $sw = true;

        if (!$idingresoNuevo) {
            return false;
        }

        while ($num_elementos < count($idarticulo)) {
            $sql_detalle = "INSERT INTO detalle_ingreso (idingreso, idarticulo, cantidad, precio_compra, precio_venta) VALUES ('$idingresoNuevo', '$idarticulo[$num_elementos]', '$cantidad[$num_elementos]', '$precio_compra[$num_elementos]', '$precio_venta[$num_elementos]')";
            ejecutarConsulta($sql_detalle) or $sw = false;
            $num_elementos++;
        }

        return $sw;
    }

    public function anular($idingreso)
    {
        $sql = "UPDATE ingreso SET estado = 'Anulado' WHERE idingreso = '$idingreso'";
        return ejecutarConsulta($sql);
    }

    public function mostrar($idingreso)
    {
        $sql = "SELECT i.idingreso,";
        return ejecutarConsultaSimpleFila($sql);
    }
}
