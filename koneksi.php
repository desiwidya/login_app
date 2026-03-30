<?php
$host = "localhost";
$port = "5432";
$dbname = "qc_telkom";
$user = "postgres";
$password = "admin12345";

$conn = pg_connect("host=$host port=$port dbname=$dbname user=$user password=$password");

if(!$conn){
    die("Koneksi ke PostgreSQL gagal: " . pg_last_error());
}
?>


