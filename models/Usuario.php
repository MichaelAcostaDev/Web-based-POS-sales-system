<?php

require_once "../config/conexion.php";

class Usuario
{

    public function __construct() {}


    public function insertar($nombre, $tipo_documento, $num_documento, $direccion, $telefono, $email, $cargo, $login, $clave, $imagen, $permisos)
    {
        $sql = "INSERT INTO usuario (nombre, tipo_documento, num_documento, direccion, telefono, email, cargo, login, clave, imagen, permisos) VALUES ('$nombre', '$tipo_documento', '$num_documento', '$direccion', '$telefono', '$email', '$cargo', '$login', '$clave', '$imagen', '$permisos', '1')";
        return ejecutarConsulta($sql);
    }

    public function nombreExiste($nombre, $idusuario = null)
    {
        $sql = "SELECT idusuario FROM usuario WHERE nombre = '$nombre'";

        if ($idusuario !== null) {
            $sql .= " AND idusuario <> '$idusuario'";
        }

        return ejecutarConsultaUnica($sql) !== null;
    }

    public function editar($idusuario, $nombre, $tipo_documento, $num_documento, $direccion, $telefono, $email, $cargo, $login, $clave, $imagen, $permisos)
    {

        $sql = "UPDATE usuario SET nombre = '$nombre', tipo_documento = '$tipo_documento', num_documento = '$num_documento', direccion = '$direccion', telefono = '$telefono', email = '$email', cargo = '$cargo', login = '$login', clave = '$clave', imagen = '$imagen', permisos = '$permisos' WHERE idusuario = '$idusuario'";
        return ejecutarConsulta($sql);
    }

    /*
        public function eliminar($idusuario)
        {
            $sql = "DELETE FROM usuario WHERE idusuario = '$idusuario'";
            return ejecutarConsulta($sql);
        }
    */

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

    public function mostrar($idusuario)
    {
        $sql = "SELECT * FROM usuario WHERE idusuario = '$idusuario'";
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
}
