<?php
header("Content-Type: application/json");

include_once '../config/Database.php';
include_once '../models/Siswa.php';

$db=(new Database())->getConnection();
$siswa=new Siswa($db);

if(!isset($_GET['id'])||!is_numeric($_GET['id'])){
    http_response_code(400);
    echo json_encode(["status"=>false,"message"=>"ID harus angka"]);
    exit;
}

$siswa->id=$_GET['id'];
$stmt=$siswa->readOne();
$data=$stmt->fetch(PDO::FETCH_ASSOC);

if($data){
    http_response_code(200);
    echo json_encode(["status"=>true,"data"=>$data]);
}else{
    http_response_code(404);
    echo json_encode(["status"=>false,"message"=>"Data tidak ditemukan"]);
}
?>