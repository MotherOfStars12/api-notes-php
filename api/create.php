<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../config/database.php';
include_once '../models/Note.php';

$database = new Database();
$db = $database->getConnection();

$note = new Note($db);


$data = json_decode(file_get_contents("php://input"));

if(!empty($data->title) && !empty($data->author) && !empty($data->body) && !empty($data->category)){
    
    $note->title = $data->title;
    $note->author = $data->author;
    $note->body = $data->body;
    $note->category = $data->category;

    if($note->create()){
        http_response_code(201);
        echo json_encode(array("message" => "Nota creada exitosamente."));
    } else {
        http_response_code(503);
        echo json_encode(array("message" => "No se pudo crear la nota."));
    }
} else {
    http_response_code(400);
    echo json_encode(array("message" => "Datos incompletos."));
}
?>