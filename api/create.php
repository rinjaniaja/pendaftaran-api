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

if(
    empty($data->nama)||
    empty($data->tempat_lahir)||
    empty($data->tanggal_lahir)||
    empty($data->jenis_kelamin)||
    empty($data->alamat)||
    empty($data->no_hp)||
    empty($data->asal_sekolah)
){
    http_response_code(400);
    echo json_encode(["status"=>false,"message"=>"Semua field wajib diisi"]);
    exit;
}

if(!is_numeric($data->no_hp)){
    http_response_code(400);
    echo json_encode(["status"=>false,"message"=>"No HP harus angka"]);
    exit;
}

$siswa->nama=$data->nama;
$siswa->tempat_lahir=$data->tempat_lahir;
$siswa->tanggal_lahir=$data->tanggal_lahir;
$siswa->jenis_kelamin=$data->jenis_kelamin;
$siswa->alamat=$data->alamat;
$siswa->no_hp=$data->no_hp;
$siswa->asal_sekolah=$data->asal_sekolah;

if($siswa->create()){
    http_response_code(201);
    echo json_encode(["status"=>true,"message"=>"Data berhasil ditambahkan"]);
}else{
    http_response_code(500);
    echo json_encode(["status"=>false,"message"=>"Gagal menambahkan data"]);
}
?>