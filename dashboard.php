<?php
session_start();
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit;
}
include "koneksi.php";
$page = basename($_SERVER['PHP_SELF']);

// ================= AMBIL DATA =================
$sql = "SELECT bln, thn, tanggal, status FROM data_qc";
$result = pg_query($conn, $sql);

$data = [];
while($row = pg_fetch_assoc($result)){
    $data[] = $row;
}

// ================= REKAP =================
$rekap = [];
$total_ok = $total_not = $total_repair = $total_tindak = 0;

foreach($data as $d){
    $bulan_part = $d['bln'] ?? '';
    $tahun_part = $d['thn'] ?? '';

    if(empty($tahun_part) && !empty($d['tanggal'])){
        if(preg_match('/(\d{4})/', $d['tanggal'], $m)){
            $tahun_part = $m[1];
        }
    }

    $bulan = trim(($bulan_part ?: 'Unknown') . ($tahun_part ? ' '.$tahun_part : ''));
    $status = strtoupper(trim($d['status'] ?? 'NOT'));

    if(!isset($rekap[$bulan])){
        $rekap[$bulan] = ['OK'=>0,'NOT'=>0,'REPAIR'=>0,'TINDAK LANJUT'=>0,'total'=>0];
    }

    switch($status){
        case 'OK': $rekap[$bulan]['OK']++; $total_ok++; break;
        case 'REPAIR': $rekap[$bulan]['REPAIR']++; $total_repair++; break;
        case 'TINDAK LANJUT': $rekap[$bulan]['TINDAK LANJUT']++; $total_tindak++; break;
        default: $rekap[$bulan]['NOT']++; $total_not++;
    }

    $rekap[$bulan]['total']++;
}
$total_all = $total_ok + $total_not + $total_repair + $total_tindak;
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard QC</title>
<style>
:root{
  --navy:#6b7280;
  --navy-2:#4b5563;
  --navy-3:#374151;
  --ok:#16a34a;
  --nok:#dc2626;
  --repair:#f59e0b;
}
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial, sans-serif;}
body{background:#eef4fb;color:var(--navy-3);}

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

.container{
  margin-top:110px;
  padding:30px;
  max-width:1200px;
  margin-left:auto;
  margin-right:auto;
}

h2{margin-bottom:20px}

.cards{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
  gap:20px;
  margin-bottom:30px;
}
.card{
  background:white;
  padding:22px;
  border-radius:14px;
  text-align:center;
  box-shadow:0 4px 12px rgba(0,0,0,0.08);
  transition:0.2s;
}
.card:hover{transform:translateY(-5px)}
.card h3{font-size:15px;color:#666}
.card h1{margin-top:8px;font-size:34px}

.ok{color:var(--ok)}
.nok{color:var(--nok)}
.repair{color:var(--repair)}

.table-box{
  background:white;
  padding:20px;
  border-radius:14px;
  box-shadow:0 4px 12px rgba(0,0,0,0.08);
}

.table-scroll{
  max-height:350px;
  overflow-y:auto;
}

table{
  width:100%;
  border-collapse:collapse;
}
th,td{
  padding:12px;
  text-align:center;
  border-bottom:1px solid #eee;
}
th{
  background:var(--navy);
  color:white;
  position:sticky;
  top:0;
}
tr:hover{
  background:#f3f8ff;
  transition:0.15s;
}

.cards a{
  text-decoration:none;
  color:inherit;
}
</style>
</head>

<body>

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

<h2>📊 Dashboard QC</h2>

<div class="cards">

<a href="detail_status.php?status=ok">
<div class="card">
<h3>Total OK</h3>
<h1 class="ok"><?= $total_ok ?></h1>
</div>
</a>

<a href="detail_status.php?status=not">
<div class="card">
<h3>Total NOT</h3>
<h1 class="nok"><?= $total_not ?></h1>
</div>
</a>

<a href="detail_status.php?status=repair">
<div class="card">
<h3>Total REPAIR</h3>
<h1 class="repair"><?= $total_repair ?></h1>
</div>
</a>

<a href="detail_status.php?status=tindak_lanjut">
<div class="card">
<h3>TINDAK LANJUT</h3>
<h1><?= $total_tindak ?></h1>
</div>
</a>

<div class="card">
<h3>Grand Total</h3>
<h1><?= $total_all ?></h1>
</div>

</div>

<div class="table-box">
<h3>📅 Rekap Status per Bulan</h3>

<div class="table-scroll">
<table>
<tr>
  <th>Bulan</th>
  <th>OK</th>
  <th>NOT</th>
  <th>REPAIR</th>
  <th>TINDAK LANJUT</th>
  <th>Grand Total</th>
</tr>

<?php foreach($rekap as $bulan=>$r): ?>
<tr>
  <td><?= htmlspecialchars($bulan) ?></td>
  <td class="ok"><?= $r['OK'] ?></td>
  <td class="nok"><?= $r['NOT'] ?></td>
  <td class="repair"><?= $r['REPAIR'] ?></td>
  <td><?= $r['TINDAK LANJUT'] ?></td>
  <td><b><?= $r['total'] ?></b></td>
</tr>
<?php endforeach; ?>
</table>
</div>

</div>

</div>
</body>
</html>
