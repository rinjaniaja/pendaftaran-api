<?php
session_start();
header("Content-Type: application/json");

include_once '../config/Database.php';

$db = (new Database())->getConnection();
$data = json_decode(file_get_contents("php://input"));

if(empty($data->username) || empty($data->password)){
    http_response_code(400);
    echo json_encode(["message" => "Username dan password wajib diisi"]);
    exit;
}

$query = "SELECT * FROM admin WHERE username = ? AND password = ?";
$stmt = $db->prepare($query);
$stmt->execute([$data->username, $data->password]);

if($stmt->rowCount() > 0){
    $_SESSION['admin'] = $data->username;

    http_response_code(200);
    echo json_encode(["message" => "Login berhasil"]);
}else{
    http_response_code(401);
    echo json_encode(["message" => "Login gagal"]);
}
?>