<?php

require_once "../models/Permiso.php";

$permiso = new Permiso();

switch ($_GET["op"]) {

    // Listar permisos
    case 'listar':
        $respuesta = $permiso->listar();
        $data = array();
        while ($resp = $respuesta->fetch_object()) {
            $data[] = array(
                "0" => '<button type="button" class="btn btn-warning btnEditar" data-id="' . $resp->idpermiso . '"><i class="fas fa-edit"></i></button> '
                    . '<button type="button" class="btn btn-danger btnEliminar" data-id="' . $resp->idpermiso . '"><i class="fas fa-trash"></i></button>',
                "1" => htmlspecialchars($resp->nombre)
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

    case 'guardarEditar':
        header('Content-Type: application/json');
        $idpermiso = isset($_POST['idpermiso']) ? (int) $_POST['idpermiso'] : 0;
        $nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
        if ($nombre === '') {
            http_response_code(400);
            echo json_encode(['ok' => false, 'message' => 'El nombre del permiso es obligatorio']);
            break;
        }
        if ($permiso->existe($nombre, $idpermiso ?: null)) {
            http_response_code(409);
            echo json_encode(['ok' => false, 'message' => 'Ya existe un permiso con ese nombre']);
            break;
        }
        $resultado = $idpermiso ? $permiso->editar($idpermiso, $nombre) : $permiso->insertar($nombre);
        echo json_encode(['ok' => (bool) $resultado, 'message' => $resultado ? 'Permiso guardado correctamente' : 'No se pudo guardar el permiso']);
        break;

    case 'mostrar':
        header('Content-Type: application/json');
        echo json_encode($permiso->mostrar((int) ($_GET['idpermiso'] ?? 0)));
        break;

    case 'eliminar':
        header('Content-Type: application/json');
        $resultado = $permiso->eliminar((int) ($_POST['idpermiso'] ?? 0));
        echo json_encode(['ok' => (bool) $resultado, 'message' => $resultado ? 'Permiso eliminado correctamente' : 'No se pudo eliminar el permiso']);
        break;
}
