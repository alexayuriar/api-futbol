<?php
require_once "models/Futbolista.php";

class FutbolistaController {

    public static function handleRequest() {
        header("Content-Type: application/json");

        $method = $_SERVER['REQUEST_METHOD'];
        $uri = explode("/", $_SERVER['REQUEST_URI']);
        $id = $uri[3] ?? null;

        switch ($method) {

            case 'GET':
                if ($id) {
                    echo json_encode(Futbolista::getById($id));
                } else {
                    echo json_encode(Futbolista::getAll());
                }
                break;

            case 'POST':
                $data = json_decode(file_get_contents("php://input"), true);
                Futbolista::create($data);
                echo json_encode(["mensaje" => "Creado"]);
                break;

            case 'PUT':
                $data = json_decode(file_get_contents("php://input"), true);
                Futbolista::update($id, $data);
                echo json_encode(["mensaje" => "Actualizado"]);
                break;

            case 'DELETE':
                Futbolista::delete($id);
                echo json_encode(["mensaje" => "Eliminado"]);
                break;
        }
    }
}