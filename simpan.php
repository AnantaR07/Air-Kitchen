<?php
$conn = mysqli_connect("localhost","root","","monitoring_gas");

if(!$conn){
    die("Koneksi gagal: " . mysqli_connect_error());
}

$gas = $_GET['gas'];
$api = $_GET['api'];
$statusGas = $_GET['statusGas'];
$statusApi = $_GET['statusApi'];
$hasil = $_GET['hasil'];

$sql = "INSERT INTO data_sensor
(nilai_gas,nilai_api,status_gas,kondisi_api,keterangan)
VALUES
('$gas','$api','$statusGas','$statusApi','$hasil')";

if(mysqli_query($conn,$sql)){
    echo "BERHASIL";
}else{
    echo "ERROR: " . mysqli_error($conn);
}
?>