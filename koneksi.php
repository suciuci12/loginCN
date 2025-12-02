<?php

$host = "localhost";
$user = "root";
$pw = "";
$db = "db_manuli";

$koneksi = mysqli_connect($host, $user, $pw, $db);

if(!$koneksi){
    die("Koneksi gagal:".mysqli_connect_error());
}
?>