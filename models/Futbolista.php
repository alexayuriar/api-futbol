<?php
require_once "config/Database.php";

class Futbolista {

    public static function getAll() {
        $db = Database::connect();
        return $db->query("SELECT * FROM futbolistas")->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getById($id) {
        $db = Database::connect();
        $stmt = $db->prepare("SELECT * FROM futbolistas WHERE id=?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function create($data) {
        $db = Database::connect();
        $stmt = $db->prepare("INSERT INTO futbolistas(nombre,posicion,numero,edad,equipo) VALUES (?,?,?,?,?)");
        return $stmt->execute([
            $data['nombre'],
            $data['posicion'],
            $data['numero'],
            $data['edad'],
            $data['equipo']
        ]);
    }

    public static function update($id, $data) {
        $db = Database::connect();
        $stmt = $db->prepare("UPDATE futbolistas SET nombre=?, posicion=?, numero=?, edad=?, equipo=? WHERE id=?");
        return $stmt->execute([
            $data['nombre'],
            $data['posicion'],
            $data['numero'],
            $data['edad'],
            $data['equipo'],
            $id
        ]);
    }

    public static function delete($id) {
        $db = Database::connect();
        $stmt = $db->prepare("DELETE FROM futbolistas WHERE id=?");
        return $stmt->execute([$id]);
    }
}