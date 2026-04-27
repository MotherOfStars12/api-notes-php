<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: PUT"); // Nota: Usamos PUT para actualizar

include_once '../config/database.php';
include_once '../models/Note.php';

$database = new Database();
$db = $database->getConnection();
$note = new Note($db);

$data = json_decode(file_get_contents("php://input"));

// Necesitamos el ID para saber cuál editar
if(!empty($data->id)) {
    $note->id = $data->id;
    $note->title = $data->title;
    $note->author = $data->author;
    $note->body = $data->body;
    $note->category = $data->category;

    if($note->update()){
        echo json_encode(array("message" => "Nota actualizada."));
    } else {
        echo json_encode(array("message" => "No se pudo actualizar."));
    }
}
?>