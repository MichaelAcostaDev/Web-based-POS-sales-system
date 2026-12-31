<?php

namespace Models;

require_once "../config/conexion.php";

class Articulos
{

    public function __construct() {}


    public function insertar($idcategoria, $codigo, $nombre, $stock, $descripcion, $imagen)
    {
        $sql = "INSERT INTO articulo (idcategoria, codigo, nombre, stock, descripcion, imagen, condicion) VALUES ('$idcategoria', '$codigo', '$nombre', '$stock', '$descripcion', '$imagen', '1')";
        return ejecutarConsulta($sql);
    }

    public function editar($idarticulo, $idcategoria, $codigo, $nombre, $stock, $descripcion, $imagen)
    {
        $sql = "UPDATE articulo SET idcategoria = '$idcategoria', codigo = '$codigo', nombre = '$nombre', stock = '$stock', descripcion = '$descripcion', imagen = '$imagen' WHERE idarticulo = '$idarticulo'";
        return ejecutarConsulta($sql);
    }

    public function activar($idarticulo)
    {
        $sql = "UPDATE articulo SET condicion = '1' WHERE idarticulo = '$idarticulo'";
        return ejecutarConsulta($sql);
    }

    public function desactivar($idarticulo)
    {
        $sql = "UPDATE articulo SET condicion = '0' WHERE idarticulo = '$idarticulo'";
        return ejecutarConsulta($sql);
    }

    public function mostrar($idarticulo)
    {
        $sql = "SELECT * FROM articulo WHERE idarticulo = '$idarticulo'";
        return ejecutarConsultaUnica($sql);
    }

    public function listar()
    {
        $sql = "SELECT articulo.*, categoria.nombre AS categoria
                FROM articulo
                LEFT JOIN categoria ON articulo.idcategoria = categoria.idcategoria";
        return ejecutarConsulta($sql);
    }


    public function nombreExiste($nombre, $idarticulo = null)
    {
        $sql = "SELECT idarticulo FROM articulo WHERE nombre = '$nombre'";

        if ($idarticulo !== null) {
            $sql .= " AND idarticulo <> '$idarticulo'";
        }

        return ejecutarConsultaUnica($sql) !== null;
    }
}
