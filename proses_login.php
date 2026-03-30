<?php
session_start();
require_once 'koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE username = $1";
$result = pg_query_params($conn, $sql, [$username]);
$data = pg_fetch_assoc($result);

if($data && password_verify($password, $data['password'])){
    // simpan session
    $_SESSION['username'] = $data['username'];

    // arahkan ke dashboard
    header("Location: dashboard.php");
    exit();
}else{
    echo "<script>
        alert('Login gagal!');
        window.location='login.php';
    </script>";
}
?>
