<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: DELETE");

include_once '../config/database.php';
include_once '../models/Note.php';

$database = new Database();
$db = $database->getConnection();
$note = new Note($db);

$data = json_decode(file_get_contents("php://input"));

if(!empty($data->id)) {
    $note->id = $data->id;
    if($note->delete()){
        echo json_encode(array("message" => "Nota eliminada."));
    } else {
        echo json_encode(array("message" => "No se pudo eliminar."));
    }
}
?>