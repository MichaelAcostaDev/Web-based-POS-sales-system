<?php

namespace Models;

require_once "../config/conexion.php";

class Usuario
{

    public function __construct() {}


    public function insertar($nombre, $tipo_documento, $num_documento, $direccion, $telefono, $email, $cargo, $login, $clavehash, $imagen, $permisos)
    {
        $sql = "INSERT INTO usuario (nombre, tipo_documento, num_documento, direccion, telefono, email, cargo, login, clave, imagen, condicion) VALUES ('$nombre', '$tipo_documento', '$num_documento', '$direccion', '$telefono', '$email', '$cargo', '$login', '$clavehash', '$imagen', '1')";
        $idusuarioNuevo = ejecutarConsulta_retornarID($sql);

        if (!$idusuarioNuevo) {
            return false;
        }

        return $this->guardarPermisos($idusuarioNuevo, $permisos);
    }

    public function nombreExiste($nombre, $idusuario = null)
    {
        $sql = "SELECT idusuario FROM usuario WHERE nombre = '$nombre'";

        if ($idusuario !== null) {
            $sql .= " AND idusuario <> '$idusuario'";
        }

        return ejecutarConsultaUnica($sql) !== null;
    }

    public function editar($idusuario, $nombre, $tipo_documento, $num_documento, $direccion, $telefono, $email, $cargo, $login, $clavehash, $imagen, $permisos)
    {

        $sql = "UPDATE usuario SET nombre = '$nombre', tipo_documento = '$tipo_documento', num_documento = '$num_documento', direccion = '$direccion', telefono = '$telefono', email = '$email', cargo = '$cargo', login = '$login', imagen = '$imagen'";
        if ($clavehash !== null) {
            $sql .= ", clave = '$clavehash'";
        }
        $sql .= " WHERE idusuario = '$idusuario'";

        if (!ejecutarConsulta($sql)) {
            return false;
        }

        $sql_delete = "DELETE FROM usuario_permiso WHERE idusuario = '$idusuario'";
        if (!ejecutarConsulta($sql_delete)) {
            return false;
        }

        return $this->guardarPermisos($idusuario, $permisos);
    }

    private function guardarPermisos($idusuario, array $permisos)
    {
        foreach ($permisos as $idpermiso) {
            $sql = "INSERT INTO usuario_permiso(idusuario, idpermiso) VALUES('$idusuario', '$idpermiso')";
            if (!ejecutarConsulta($sql)) {
                return false;
            }
        }

        return true;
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
