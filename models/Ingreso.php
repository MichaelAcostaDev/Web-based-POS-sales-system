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

    public function activar($idusuario)
    {
        $sql = "UPDATE usuario SET condicion = '1' WHERE idusuario = '$idusuario'";
        return ejecutarConsulta($sql);
    }

    public function desactivar($idusuario)
    {
        $sql = "UPDATE usuario SET condicion = '0' WHERE idusuario = '$idusuario'";
        return ejecutarConsulta($sql);
    }

    public function eliminar($idusuario) 
    {
        global $conexion;

        $conexion->begin_transaction();

        try {
            if (!ejecutarConsulta("DELETE FROM usuario_permiso WHERE idusuario = '$idusuario'")) {
                $conexion->rollback();
                return false;
            }

            if (!ejecutarConsulta("DELETE FROM usuario WHERE idusuario = '$idusuario'")) {
                $conexion->rollback();
                return false;
            }

            if ($conexion->affected_rows === 0) {
                $conexion->rollback();
                return false;
            }

            $conexion->commit();
            return true;
        } catch (Throwable $error) {
            $conexion->rollback();
            throw $error;
        }
    }

    public function mostrar($idusuario)
    {
        $sql = "SELECT idusuario, nombre, tipo_documento, num_documento, direccion, telefono, email, cargo, login, imagen FROM usuario WHERE idusuario = '$idusuario'";
        return ejecutarConsultaUnica($sql);
    }

    public function mostrarDetalle($idusuario)
    {
        $sql = "SELECT idusuario, nombre, tipo_documento, num_documento, direccion, telefono, email, cargo, login, imagen, condicion FROM usuario WHERE idusuario = '$idusuario'";
        return ejecutarConsultaUnica($sql);
    }

    public function listar()
    {
        $sql = "SELECT * FROM usuario";
        return ejecutarConsulta($sql);
    }

    public function listarMarcados($idusuario)
    {
        $sql = "SELECT * FROM usuario_permiso WHERE idusuario = '$idusuario'";
        return ejecutarConsulta($sql);
    }

    public function listarPermisosConNombre($idusuario)
    {
        $sql = "SELECT p.idpermiso, p.nombre
                FROM usuario_permiso up
                INNER JOIN permiso p ON p.idpermiso = up.idpermiso
                WHERE up.idusuario = '" . (int) $idusuario . "'";
        return ejecutarConsulta($sql);
    }

    // Verificar si el usuario y la contraseña son correctos
    public function verificar($login, $clave)
    {
        $sql = "SELECT idusuario, nombre, tipo_documento, num_documento, telefono, email, cargo, imagen, login, clave FROM usuario WHERE (login = '$login' OR email = '$login') AND condicion = '1'";
        $respuesta = ejecutarConsulta($sql);

        if (!$respuesta) {
            return null;
        }

        $usuario = $respuesta->fetch_object();

        if (!$usuario) {
            return null;
        }

        $claveValida = password_verify($clave, $usuario->clave)
            || hash_equals($usuario->clave, hash('sha256', $clave));

        if (!$claveValida) {
            return null;
        }

        unset($usuario->clave);
        return $usuario;
    }
}
