<?php
session_start();
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit;
}
include "koneksi.php";
$page = basename($_SERVER['PHP_SELF']);

$status = $_GET['status'] ?? '';

if($status=="all"){
    $sql = "SELECT * FROM data_qc ORDER BY id DESC";
}else{
    $status_safe = pg_escape_string($status);
    if($status_safe=="tindak_lanjut"){
        $sql = "SELECT * FROM data_qc WHERE LOWER(status) LIKE '%tindak%' ORDER BY id DESC";
    } else {
        $sql = "SELECT * FROM data_qc WHERE LOWER(status)='$status_safe' ORDER BY id DESC";
    }
}

$result = pg_query($conn,$sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Detail Status</title>
<style>
:root{
    --navy:#6b7280;
    --navy-2:#4b5563;
    --navy-3:#374151;
}
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial,sans-serif;}
body{background:#eef4fb;color:var(--navy-3);}

/* HEADER SAMA DENGAN DASHBOARD */
.header{
    background:var(--navy);
    color:white;
    padding:10px 25px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 2px 6px rgba(0,0,0,0.12);
    position:fixed;
    width:100%;
    top:0;
    z-index:1000;
    height:70px;
}
.header .left{display:flex;align-items:center;gap:15px}
.header .left img{height:50px}
.header a{color:white;text-decoration:none;font-weight:bold}

.nav-menu{
    display:flex;
    gap:0;
    align-items:center;
    margin-left:30px;
}
.nav-menu a{
    padding:10px 18px;
    color:white;
    text-decoration:none;
    font-size:14px;
    border-bottom:3px solid transparent;
    transition:0.18s;
}
.nav-menu a:hover{background:rgba(255,255,255,0.06)}
.nav-menu a.active{
    border-bottom-color:white;
    font-weight:700;
}

/* CONTENT */
.container{
    margin-top:110px;
    max-width:1200px;
    margin-left:auto;
    margin-right:auto;
    padding:20px;
}

.table-box{
    background:white;
    padding:20px;
    border-radius:12px;
    box-shadow:0 4px 10px rgba(0,0,0,0.08);
}

table{
    width:100%;
    border-collapse:collapse;
}
th,td{
    padding:10px;
    border-bottom:1px solid #ddd;
    text-align:center;
}
th{
    background:#6b7280;
    color:white;
}

.back{
    margin-bottom:15px;
    display:inline-block;
    padding:8px 15px;
    background:#6b7280;
    color:white;
    border-radius:6px;
    text-decoration:none;
}
.back:hover{background:#4b5563;}
</style>
</head>

<body>

<!-- HEADER -->
<div class="header">
    <div class="left">
        <img src="logo3.png" alt="Logo">
        <div class="nav-menu">
            <a href="dashboard.php" class="<?=($page=='dashboard.php')?'active':'';?>">🏠 Dashboard</a>
            <a href="data_qc.php" class="<?=($page=='data_qc.php')?'active':'';?>">📋 Data QC</a>
        </div>
    </div>
    <div>👤 <?= htmlspecialchars($_SESSION['username']); ?> | <a href="logout.php">Logout</a></div>
</div>

<div class="container">

<a href="dashboard.php" class="back">⬅ Kembali ke Dashboard</a>

<div class="table-box">
<h3>Data Status: <?= strtoupper(htmlspecialchars($status)) ?></h3>

<table>
<tr>
    <th>No</th>
    <th>Tanggal</th>
    <th>Nama Pelanggan</th>
    <th>Alamat</th>
    <th>STO</th>
    <th>Status</th>
</tr>

<?php $no=1; while($row=pg_fetch_assoc($result)): ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= htmlspecialchars($row['tanggal']) ?></td>
    <td><?= htmlspecialchars($row['nama_plgn']) ?></td>
    <td><?= htmlspecialchars($row['alamat_plgn']) ?></td>
    <td><?= htmlspecialchars($row['sto']) ?></td>
    <td><?= htmlspecialchars($row['status']) ?></td>
</tr>
<?php endwhile; ?>

</table>
</div>

</div>

</body>
</html>
