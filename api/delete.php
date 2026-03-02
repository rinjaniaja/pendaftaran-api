<?php
session_start();
header("Content-Type: application/json");

if(!isset($_SESSION['admin'])){
    http_response_code(401);
    echo json_encode(["status"=>false,"message"=>"Silakan login terlebih dahulu"]);
    exit;
}

include_once '../config/Database.php';
include_once '../models/Siswa.php';

$db=(new Database())->getConnection();
$siswa=new Siswa($db);

$data=json_decode(file_get_contents("php://input"));

if(empty($data->id)||!is_numeric($data->id)){
    http_response_code(400);
    echo json_encode(["status"=>false,"message"=>"ID harus angka"]);
    exit;
}

$siswa->id=$data->id;

if($siswa->delete()){
    http_response_code(200);
    echo json_encode(["status"=>true,"message"=>"Data berhasil dihapus"]);
}else{
    http_response_code(500);
    echo json_encode(["status"=>false,"message"=>"Gagal menghapus"]);
}
?>