<?php
session_start();
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit;
}

include "koneksi.php";

// Run migration to add status column if it doesn't exist
$checkColumn = pg_query($conn, "SELECT column_name FROM information_schema.columns 
WHERE table_name='data_qc' AND column_name='status'");

if(pg_num_rows($checkColumn) == 0){
    // Column doesn't exist, add it
    $result = pg_query($conn, "ALTER TABLE data_qc ADD COLUMN status VARCHAR(20) DEFAULT 'not'");
    
    if($result){
        $message = "✓ Migrasi berhasil! Kolom 'status' telah ditambahkan ke tabel data_qc.";
        $type = "success";
    } else {
        $message = "✗ Migrasi gagal: " . pg_last_error($conn);
        $type = "error";
    }
} else {
    $message = "Kolom 'status' sudah ada di tabel data_qc.";
    $type = "info";
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Migration Status</title>
<style>
body{font-family:Arial,sans-serif;padding:20px;background:#f5f5f5}
.container{max-width:600px;margin:0 auto;background:white;padding:20px;border-radius:8px;box-shadow:0 2px 8px rgba(0,0,0,0.1)}
.message{padding:15px;border-radius:6px;margin-bottom:15px}
.success{background:#d4edda;color:#155724;border:1px solid #c3e6cb}
.error{background:#f8d7da;color:#721c24;border:1px solid #f5c6cb}
.info{background:#d1ecf1;color:#0c5460;border:1px solid #bee5eb}
a{color:#0066cc;text-decoration:none}
a:hover{text-decoration:underline}
</style>
</head>
<body>
<div class="container">
    <h2>Database Migration</h2>
    <div class="message <?= $type ?>">
        <?= htmlspecialchars($message) ?>
    </div>
    <p><a href="data_qc.php">← Kembali ke Data QC</a></p>
</div>
</body>
</html>
