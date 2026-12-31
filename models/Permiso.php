<?php

namespace Models;

require_once "../config/conexion.php";

class Permiso
{

    public function __construct() {}

    public function listar()
    {
        $sql = "SELECT * FROM permiso";
        return ejecutarConsulta($sql);
    }

    public function mostrar($idpermiso)
    {
        $idpermiso = (int) $idpermiso;
        $sql = "SELECT idpermiso, nombre FROM permiso WHERE idpermiso = '$idpermiso'";
        return ejecutarConsultaUnica($sql);
    }

    public function existe($nombre, $idpermiso = null)
    {
        $nombre = mysqli_real_escape_string($GLOBALS["conexion"], trim($nombre));
        $sql = "SELECT idpermiso FROM permiso WHERE nombre = '$nombre'";
        if ($idpermiso !== null) {
            $sql .= " AND idpermiso <> '" . (int) $idpermiso . "'";
        }
        return ejecutarConsultaUnica($sql) !== null;
    }

    public function insertar($nombre)
    {
        $nombre = mysqli_real_escape_string($GLOBALS["conexion"], trim($nombre));
        $sql = "INSERT INTO permiso(nombre) VALUES('$nombre')";
        return ejecutarConsulta_retornarID($sql);
    }

    public function editar($idpermiso, $nombre)
    {
        $nombre = mysqli_real_escape_string($GLOBALS["conexion"], trim($nombre));
        $sql = "UPDATE permiso SET nombre = '$nombre' WHERE idpermiso = '" . (int) $idpermiso . "'";
        return ejecutarConsulta($sql);
    }

    public function eliminar($idpermiso)
    {
        global $conexion;
        $conexion->begin_transaction();
        try {
            $idpermiso = (int) $idpermiso;
            ejecutarConsulta("DELETE FROM usuario_permiso WHERE idpermiso = '$idpermiso'");
            $resultado = ejecutarConsulta("DELETE FROM permiso WHERE idpermiso = '$idpermiso'");
            if (!$resultado) {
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
}
