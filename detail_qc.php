<?php
session_start();
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit;
}

include "koneksi.php";

$page = basename($_SERVER['PHP_SELF']);

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$data = null;
if($id){
    $r = pg_query_params($conn, "SELECT * FROM data_qc WHERE id=$1", [$id]);
    if($r) $data = pg_fetch_assoc($r);
}

$photos = [];
if($data){
    $rp = pg_query_params($conn, "SELECT * FROM qc_foto WHERE data_qc_id=$1 ORDER BY id ASC", [$data['id']]);
    if($rp){ while($pp = pg_fetch_assoc($rp)) $photos[] = $pp; }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Detail Data QC</title>
<style>
:root{
  --navy:#6b7280; /* gray */
  --navy-2:#4b5563; /* darker gray */
  --navy-3:#374151; /* dark gray text */
  --accent:#9ca3af; /* muted accent */
  --muted:#d1d5db;
  --ok:#1aa06a;
  --nok:#e05252;
  --na:#f39c12;
}
*{margin:0;padding:0;box-sizing:border-box;font-family:Inter, system-ui, Arial, sans-serif}
body{background:linear-gradient(180deg,#f6fbff 0%, #ffffff 100%);color:var(--navy-3)}

/* Header (same as dashboard) */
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
.nav-menu{display:flex;gap:0;align-items:center;flex:1;margin-left:30px}
.nav-menu a{padding:10px 18px;color:white;text-decoration:none;font-size:14px;display:flex;align-items:center;gap:8px;border-bottom:3px solid transparent;transition:0.18s}
.nav-menu a:hover{background:rgba(255,255,255,0.06)}
.nav-menu a.active{border-bottom-color:white;font-weight:700}

.container{margin-top:96px;max-width:1000px;margin-left:auto;margin-right:auto;padding:18px}
.card{background:white;padding:16px;border-radius:10px;box-shadow:0 6px 20px rgba(8,32,58,0.06)}
table{width:100%;border-collapse:collapse}
th,td{padding:8px;text-align:left;border-bottom:1px solid #eef6ff}
.photos{display:flex;flex-wrap:wrap;gap:10px;margin-top:8px}
.photo{width:160px;background:#fff;border:1px solid #eee;padding:8px;border-radius:8px;text-align:center}
.btn{display:inline-block;padding:8px 12px;background:var(--navy);color:white;border-radius:8px;text-decoration:none}

/* Modal for fullsize photo */
.photo-modal{display:none;position:fixed;z-index:2000;left:0;top:0;width:100%;height:100%;background:rgba(0,0,0,0.7);align-items:center;justify-content:center}
.photo-modal.show{display:flex}
.photo-modal-content{position:relative;max-width:85vw;max-height:85vh}
.photo-modal img{width:100%;height:auto;border-radius:8px}
.photo-modal .close{position:absolute;top:-30px;right:0;color:#fff;font-size:28px;font-weight:bold;cursor:pointer}
.photo-modal .close:hover{color:#ccc}

.photo{cursor:pointer}
</style>
</head>
<body>
  <div class="header">
    <div class="left">
      <img src="logo3.png" alt="Logo">
    </div>
    <div class="nav-menu">
      <a href="dashboard.php" class="<?=($page=='dashboard.php')?'active':'';?>">🏠 Dashboard</a>
      <a href="data_qc.php" class="<?=($page=='data_qc.php')?'active':'';?>">📋 Data QC</a>
    </div>
    <div>👤 <?= htmlspecialchars($_SESSION['username']); ?> | <a href="logout.php">Logout</a></div>
  </div>

  <div class="container">
    <a href="data_qc.php" class="btn">⟵ Kembali</a>
    <br><br>
    <div class="card">
      <?php if(!$data): ?>
        <h3>Data tidak ditemukan</h3>
      <?php else: ?>
        <h3>Informasi Umum</h3>
        <table>
        <?php foreach($data as $k=>$v): if($k==='id') continue; ?>
          <tr><th style="width:30%"><?= htmlspecialchars($k) ?></th><td><?= htmlspecialchars((string)$v) ?></td></tr>
        <?php endforeach; ?>
        </table>

        <h3 style="margin-top:12px">Foto</h3>
        <div class="photos">
          <?php if(empty($photos)): ?>
            <div class="muted">Tidak ada foto.</div>
          <?php else: foreach($photos as $p): ?>
            <div class="photo" onclick="openPhotoModal('uploads_qc/<?= htmlspecialchars($p['nama_file']) ?>')">
              <img src="uploads_qc/<?= htmlspecialchars($p['nama_file']) ?>" style="max-width:140px;max-height:120px;display:block;margin:0 auto 6px">
              <div style="font-size:13px"><?= htmlspecialchars($p['jenis_foto']) ?></div>
              <div style="margin-top:6px"><a href="uploads_qc/<?= htmlspecialchars($p['nama_file']) ?>" download onclick="event.stopPropagation()">⬇ Download</a></div>
            </div>
          <?php endforeach; endif; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Photo modal -->
  <div id="photoModal" class="photo-modal">
    <div class="photo-modal-content">
      <span class="close" onclick="closePhotoModal()">&times;</span>
      <img src="" alt="Full size photo">
    </div>
  </div>

  <script>
  function openPhotoModal(src){
    const modal = document.getElementById('photoModal');
    if(modal){
      modal.querySelector('img').src = src;
      modal.classList.add('show');
    }
  }

  function closePhotoModal(){
    const modal = document.getElementById('photoModal');
    if(modal) modal.classList.remove('show');
  }

  document.addEventListener('DOMContentLoaded', function(){
    const modal = document.getElementById('photoModal');
    if(modal){
      modal.addEventListener('click', function(e){
        if(e.target === modal) closePhotoModal();
      });
    }
  });
  </script>
</body>
</html>
