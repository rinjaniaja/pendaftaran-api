<?php
header("Content-Type: application/json");

include_once '../config/Database.php';
include_once '../models/Siswa.php';

$db=(new Database())->getConnection();
$siswa=new Siswa($db);

$stmt=$siswa->read();
$data=$stmt->fetchAll(PDO::FETCH_ASSOC);

http_response_code(200);
echo json_encode([
    "status"=>true,
    "message"=>"Data berhasil diambil",
    "data"=>$data
]);
?>