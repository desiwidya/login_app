<?php
session_start();

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit;
}

include "koneksi.php";

/* ================= EDIT INDEX ================= */
$editIndex = isset($_GET['edit']) ? (int)$_GET['edit'] : null;

/* ================= LOAD DATA + FILTER ================= */

$filter_date  = $_GET['tanggal'] ?? '';
$filter_month = $_GET['bulan'] ?? '';
$filter_year  = $_GET['tahun'] ?? '';
$filter_sto   = trim($_GET['sto'] ?? '');

$where  = [];
$params = [];
$index  = 1;

/* FILTER STO */
if($filter_sto !== ''){
    $where[]  = "sto ILIKE $" . $index++;
    $params[] = "%" . $filter_sto . "%";
}

/* FILTER TANGGAL */
if(!empty($filter_date)){
    $where[]  = "tanggal = $" . $index++;
    $params[] = $filter_date;
}

/* ================= FIX FILTER BULAN ================= */
if(!empty($filter_month)){
    // input month = YYYY-MM
    $where[]  = "TO_CHAR(tanggal,'YYYY-MM') = $" . $index++;
    $params[] = $filter_month;
}
/* ==================================================== */

/* FILTER TAHUN */
if(!empty($filter_year)){
    $where[]  = "EXTRACT(YEAR FROM tanggal) = $" . $index++;
    $params[] = (int)$filter_year;
}

/* QUERY */
$sql = "SELECT * FROM data_qc";
if(!empty($where)){
    $sql .= " WHERE " . implode(" AND ", $where);
}
$sql .= " ORDER BY id ASC";

$result = pg_query_params($conn, $sql, $params);

$data = [];
while($row = pg_fetch_assoc($result)){
    $data[] = $row;
}

/* ================= PAGINATION ================= */
$perPage   = 5;
$page      = max(1, (int)($_GET['page'] ?? 1));
$totalData = count($data);
$totalPage = ceil($totalData / $perPage);
$start     = ($page - 1) * $perPage;
$showData  = array_slice($data, $start, $perPage, true);
$no        = $start + 1;

/* ================= EDIT DATA ================= */
if($editIndex !== null){
    $res = pg_query_params($conn,
        "SELECT * FROM data_qc WHERE id=$1",
        [$editIndex]
    );

    if($res && pg_num_rows($res) > 0){
        $editData = pg_fetch_assoc($res);

        $resPhoto = pg_query_params($conn,
            "SELECT * FROM qc_foto WHERE data_qc_id=$1 ORDER BY id ASC",
            [$editIndex]
        );

        while($p = pg_fetch_assoc($resPhoto)){
            $editPhotos[] = $p;
        }
    }
}

/* ================= VIEW DETAIL ================= */
$viewData   = null;
$viewPhotos = [];

if(isset($_GET['id']) && $_GET['id'] !== ''){
    $viewId = (int)$_GET['id'];

    $res = pg_query_params($conn,
        "SELECT * FROM data_qc WHERE id=$1",
        [$viewId]
    );

    if($res && pg_num_rows($res) > 0){
        $viewData = pg_fetch_assoc($res);

        $resPhoto = pg_query_params($conn,
            "SELECT * FROM qc_foto WHERE data_qc_id=$1 ORDER BY id ASC",
            [$viewId]
        );

        while($p = pg_fetch_assoc($resPhoto)){
            $viewPhotos[] = $p;
        }
    }
}

?>



<!DOCTYPE html>
<html>
<head>
<title>Data QC</title>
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
*{margin:0;padding:0;box-sizing:border-box;font-family:Inter, system-ui, Arial, sans-serif;}
body{background:linear-gradient(180deg,#e9f2fb 0%, #f6fbff 100%);color:var(--navy-3);}

/* Header (copied from dashboard.php) */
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
.nav-menu{display:flex;gap:0;align-items:center;flex:1;margin-left:30px}
.nav-menu a{padding:10px 18px;color:white;text-decoration:none;font-size:14px;display:flex;align-items:center;gap:8px;border-bottom:3px solid transparent;transition:0.18s}
.nav-menu a:hover{background:rgba(255,255,255,0.06)}
.nav-menu a.active{border-bottom-color:white;font-weight:700}

.header .aux{display:flex;align-items:center;gap:12px}
.bell{position:relative;width:44px;height:44px;display:inline-flex;align-items:center;justify-content:center;border-radius:8px;color:rgba(255,255,255,0.95);cursor:pointer;background:transparent;border:1px solid rgba(255,255,255,0.03);transition:transform .12s}
.bell:active{transform:scale(.98)}
.bell .dot{position:absolute;top:8px;right:8px;width:10px;height:10px;background:#ff6b6b;border-radius:50%;box-shadow:0 0 0 4px rgba(255,107,107,0.10)}
.user-area{display:flex;align-items:center;gap:10px;cursor:pointer;padding:6px 10px;border-radius:8px;transition:background .12s}
.user-area .avatar{width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,var(--accent),#6fb8ff);display:inline-flex;align-items:center;justify-content:center;color:white;font-weight:700}
.user-area .name{font-size:14px;color:rgba(255,255,255,0.95)}
.hamburger{display:none;border-radius:8px;padding:8px;cursor:pointer;background:rgba(255,255,255,0.02);border:1px solid rgba(255,255,255,0.03)}
.hamburger .bar{width:18px;height:2px;background:rgba(255,255,255,0.9);margin:3px 0;border-radius:2px}

.dropdown{position:absolute;right:26px;top:76px;background:white;color:var(--navy-3);min-width:220px;border-radius:10px;box-shadow:0 18px 40px rgba(8,32,58,0.12);overflow:hidden;border:1px solid rgba(8,32,58,0.04);display:none;z-index:1200}
.dropdown a{display:block;padding:10px 14px;color:var(--navy-3);text-decoration:none;font-size:14px}
.dropdown a:hover{background:#f2f8ff}
.notif-panel{position:absolute;right:80px;top:76px;background:white;color:var(--navy-3);min-width:280px;border-radius:10px;box-shadow:0 18px 40px rgba(8,32,58,0.12);overflow:hidden;border:1px solid rgba(8,32,58,0.04);display:none;z-index:1200}
.notif-panel .head{padding:12px 14px;border-bottom:1px solid #eef6ff;background:linear-gradient(90deg,var(--navy),var(--navy-2));color:white;font-weight:600}
.notif-panel .item{padding:10px 14px;border-bottom:1px solid #f4f8ff;font-size:14px}
.notif-panel .item:last-child{border-bottom:0}

/* Container / layout */
.container{margin-top:96px;padding:28px 36px;max-width:1100px;margin-left:auto;margin-right:auto}

/* Page-specific form styles (kept from original) */
.card{background:white;padding:15px;border-radius:8px;margin-bottom:15px}
.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:10px}
input,select,textarea{padding:8px;border:1px solid #ccc;border-radius:5px;width:100%}
button{padding:8px 15px;border:none;border-radius:5px;background:#2e7d32;color:white;cursor:pointer}

table{width:100%;border-collapse:collapse}
th,td{border:1px solid #ddd;padding:6px;font-size:13px;word-wrap:break-word}
th{background:#eee;font-weight:600}
th:nth-child(1){width:4%}
th:nth-child(2){width:9%}
th:nth-child(3){width:8%}
th:nth-child(4){width:15%}
th:nth-child(5){width:20%}
th:nth-child(6){width:12%}
th:nth-child(7){width:8%}
th:nth-child(8){width:14%}

/* Status indicator colors */
.status-not{background:#ffcdd2;color:#c62828;font-weight:600;padding:4px 8px;border-radius:4px}
.status-ok{background:#c8e6c9;color:#2e7d32;font-weight:600;padding:4px 8px;border-radius:4px}
.status-repair{background:#fff9c4;color:#f57f17;font-weight:600;padding:4px 8px;border-radius:4px}
.status-tindak_lanjut{background:#b3e5fc;color:#01579b;font-weight:600;padding:4px 8px;border-radius:4px}

.upload-item{border:2px dashed #ccc;padding:12px;border-radius:8px;margin-bottom:12px;background:#fafafa}
.drop-area{border:2px dashed #999;padding:15px;text-align:center;cursor:pointer;border-radius:8px;background:#f4f4f4}
.drop-area.dragover{background:#e3f2fd;border-color:var(--navy)}

/* Modal for fullsize photo */
.photo-modal{display:none;position:fixed;z-index:2000;left:0;top:0;width:100%;height:100%;background:rgba(0,0,0,0.7);align-items:center;justify-content:center}
.photo-modal.show{display:flex}
.photo-modal-content{position:relative;max-width:85vw;max-height:85vh}
.photo-modal img{width:100%;height:auto;border-radius:8px}
.photo-modal .close{position:absolute;top:-30px;right:0;color:#fff;font-size:28px;font-weight:bold;cursor:pointer}
.photo-modal .close:hover{color:#ccc}

.notif-modal{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.45);
    display:flex;
    justify-content:center;
    align-items:center;
    z-index:9999;
}

.notif-content{
    background:#e6fffa;
    color:#065f46;
    padding:22px 30px;
    border-radius:10px;
    font-size:16px;
    font-weight:600;
    box-shadow:0 10px 25px rgba(0,0,0,0.3);
    animation:fadeIn .3s ease;
}

@keyframes fadeIn{
    from{opacity:0;transform:scale(.8);}
    to{opacity:1;transform:scale(1);}
}

</style>

<script>
setTimeout(()=>{
    const modal = document.getElementById("notifModal");
    if(modal){
        modal.style.opacity="0";
        modal.style.transition="0.5s";
        setTimeout(()=>modal.remove(),500);
    }
},2000); // 2 detik
</script>



</head>

<body>
    <?php if(isset($_SESSION['notif'])): ?>
<div id="notifModal" class="notif-modal">
    <div class="notif-content">
        <?= $_SESSION['notif']; ?>
    </div>
</div>
<?php unset($_SESSION['notif']); endif; ?>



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

<?php if(isset($_SESSION['notif'])): ?>
<div id="notifBox" style="
    background:#d1fae5;
    color:#065f46;
    padding:12px 18px;
    border-radius:8px;
    margin-bottom:15px;
    font-weight:600;
">
    ✅ <?= $_SESSION['notif']; ?>
</div>

<script>
setTimeout(()=>{
    const n = document.getElementById("notifBox");
    if(n) n.style.display = "none";
},3000);
</script>
<?php unset($_SESSION['notif']); endif; ?>

<form method="POST" action="crud.php" enctype="multipart/form-data">

<?php if($editIndex !== null): ?>
<input type="hidden" name="id" value="<?= $editData['id'] ?>">
<input type="hidden" name="action" value="update">
<?php else: ?>
<input type="hidden" name="action" value="add">
<?php endif; ?>

<!-- 1. Keterangan -->
<div class="card">
<h3>1. Keterangan</h3>
<div class="grid">
<input name="no" placeholder="No" value="<?= $editData['no'] ?? '' ?>">
<input name="thn" placeholder="Tahun" value="<?= $editData['thn'] ?? '' ?>">
<input name="bln" placeholder="Bulan" value="<?= $editData['bln'] ?? '' ?>">
<input type="date" name="tanggal" value="<?= $editData['tanggal'] ?? '' ?>">
<input name="waspang" placeholder="Waspang" value="<?= $editData['waspang'] ?? '' ?>">
<input name="nama_aswas" placeholder="Nama Aswas" value="<?= $editData['nama_aswas'] ?? '' ?>">
</div>
</div>

<!-- 2. Data Order -->
<div class="card">
<h3>2. Data Order</h3>
<div class="grid">
<input name="sto" placeholder="STO" value="<?= $editData['sto'] ?? '' ?>">
<input name="sc" placeholder="SC" value="<?= $editData['sc'] ?? '' ?>">
<input name="inet" placeholder="Inet" value="<?= $editData['inet'] ?? '' ?>">
<input name="telpn" placeholder="Telp" value="<?= $editData['telpn'] ?? '' ?>">
<input name="nama_plgn" placeholder="Nama Pelanggan" value="<?= $editData['nama_plgn'] ?? '' ?>">
<input name="alamat_plgn" placeholder="Alamat" value="<?= $editData['alamat_plgn'] ?? '' ?>">
<input name="odp_wo" placeholder="ODP WO" value="<?= $editData['odp_wo'] ?? '' ?>">
<input name="odp_real" placeholder="ODP Real" value="<?= $editData['odp_real'] ?? '' ?>">
<input name="port_odp" placeholder="Port ODP" value="<?= $editData['port_odp'] ?? '' ?>">
<input name="dc" placeholder="DC" value="<?= $editData['dc'] ?? '' ?>">
<input name="redaman" placeholder="Redaman" value="<?= $editData['redaman'] ?? '' ?>">
<input name="or_code" placeholder="OR Code" value="<?= $editData['or_code'] ?? '' ?>">
<input name="tag_plgn" placeholder="Tag Pelanggan" value="<?= $editData['tag_plgn'] ?? '' ?>">
<input name="crew" placeholder="Crew" value="<?= $editData['crew'] ?? '' ?>">
</div>
</div>

<!-- 3. Fakta Lapangan -->
<div class="card">
<!-- 3. Fakta Lapangan -->
<div class="card">
<h3>3. Fakta Lapangan</h3>
<div class="grid">
<input name="mitra_teknisi" placeholder="Mitra Teknisi" value="<?= $editData['mitra_teknisi'] ?? '' ?>">
<input name="nama_teknisi" placeholder="Nama Teknisi" value="<?= $editData['nama_teknisi'] ?? '' ?>">
<input name="thn_kabel" placeholder="Tahun Kabel" value="<?= $editData['thn_kabel'] ?? '' ?>">
<input name="panjang" placeholder="Panjang" value="<?= $editData['panjang'] ?? '' ?>">
<input name="qr_code" placeholder="QR Code" value="<?= $editData['qr_code'] ?? '' ?>">

<!-- ODP CEK -->
<select name="odp_cek">
    <option value="">-- ODP Cek --</option>
    <option value="sesuai" <?= (($editData['odp_cek'] ?? '')=='sesuai')?'selected':'' ?>>Sesuai</option>
    <option value="tidak sesuai" <?= (($editData['odp_cek'] ?? '')=='tidak sesuai')?'selected':'' ?>>Tidak Sesuai</option>
</select>

<!-- S-CLAMP ODP -->
<select name="S-Clamp_odp">
    <option value="">-- S-Clamp ODP --</option>
    <option value="ada" <?= (($editData['S-Clamp_odp'] ?? '')=='ada')?'selected':'' ?>>Ada</option>
    <option value="tidak ada" <?= (($editData['S-Clamp_odp'] ?? '')=='tidak ada')?'selected':'' ?>>Tidak Ada</option>
</select>

<!-- S-CLAMP HOOK -->
<select name="S-Clamp_hook">
    <option value="">-- S-Clamp Hook --</option>
    <option value="ada" <?= (($editData['S-Clamp_hook'] ?? '')=='ada')?'selected':'' ?>>Ada</option>
    <option value="tidak ada" <?= (($editData['S-Clamp_hook'] ?? '')=='tidak ada')?'selected':'' ?>>Tidak Ada</option>
</select>

<!-- S-CLAMP RM -->
<select name="S-Clamp_rm">
    <option value="">-- S-Clamp RM --</option>
    <option value="ada" <?= (($editData['S-Clamp_rm'] ?? '')=='ada')?'selected':'' ?>>Ada</option>
    <option value="tidak ada" <?= (($editData['S-Clamp_rm'] ?? '')=='tidak ada')?'selected':'' ?>>Tidak Ada</option>
</select>

<!-- BENTANGAN -->
<select name="bentangan_rapi">
    <option value="">-- Bentangan --</option>
    <option value="ok" <?= (($editData['bentangan_rapi'] ?? '')=='ok')?'selected':'' ?>>OK</option>
    <option value="not" <?= (($editData['bentangan_rapi'] ?? '')=='not')?'selected':'' ?>>NOT</option>
</select>

<!-- IKR -->
<select name="ikr_rapi">
    <option value="">-- IKR --</option>
    <option value="ok" <?= (($editData['ikr_rapi'] ?? '')=='ok')?'selected':'' ?>>OK</option>
    <option value="not" <?= (($editData['ikr_rapi'] ?? '')=='not')?'selected':'' ?>>NOT</option>
</select>

<!-- PATCHCORE -->
<select name="patchcore">
    <option value="">-- Patchcore --</option>
    <option value="ada" <?= (($editData['patchcore'] ?? '')=='ada')?'selected':'' ?>>Ada</option>
    <option value="tidak ada" <?= (($editData['patchcore'] ?? '')=='tidak ada')?'selected':'' ?>>Tidak Ada</option>
</select>

<!-- ROSET -->
<select name="roset">
    <option value="">-- Roset --</option>
    <option value="ada" <?= (($editData['roset'] ?? '')=='ada')?'selected':'' ?>>Ada</option>
    <option value="tidak ada" <?= (($editData['roset'] ?? '')=='tidak ada')?'selected':'' ?>>Tidak Ada</option>
</select>

<!-- OTP -->
<select name="otp">
    <option value="">-- OTP --</option>
    <option value="ada" <?= (($editData['otp'] ?? '')=='ada')?'selected':'' ?>>Ada</option>
    <option value="tidak ada" <?= (($editData['otp'] ?? '')=='tidak ada')?'selected':'' ?>>Tidak Ada</option>
</select>

<!-- INDOOR KABEL -->
<select name="door_kabel">
    <option value="">-- Indoor Kabel --</option>
    <option value="ada" <?= (($editData['door_kabel'] ?? '')=='ada')?'selected':'' ?>>Ada</option>
    <option value="tidak ada" <?= (($editData['door_kabel'] ?? '')=='tidak ada')?'selected':'' ?>>Tidak Ada</option>
</select>

</div>

<textarea name="kesimpulan" placeholder="Kesimpulan"><?= $editData['kesimpulan'] ?? '' ?></textarea>
</div>


<!-- Status --> <label style="display:block;margin-top:12px;font-weight:600">Status QC:</label> <select name="status" style="margin-top:6px"> <option value="not" <?= (($editData['status'] ?? 'not') == 'not') ? 'selected' : '' ?>>NOT (Tidak Sesuai)</option> <option value="ok" <?= (($editData['status'] ?? 'not') == 'ok') ? 'selected' : '' ?>>OK (Sesuai)</option> <option value="repair" <?= (($editData['status'] ?? 'not') == 'repair') ? 'selected' : '' ?>>REPAIR (Perbaikan)</option> <option value="tindak_lanjut" <?= (($editData['status'] ?? 'not') == 'tindak_lanjut') ? 'selected' : '' ?>>TINDAK LANJUT</option> </select> </div>

<!-- 4. Upload Foto -->
<div class="card">
<h3>4. Upload Foto</h3>

<div id="upload-wrapper">
<div class="upload-item">
<select name="jenis_foto[]">
<option value="">-- Pilih Jenis Foto --</option>
<option>barcode</option>
<option>sclamp di odp</option>
<option>tiang pertama dari odp</option>
<option>otp</option>
<option>bentangan dc dari odp kepelanggan</option>
<option>jarak tarikan dc dari odp</option>
<option>foto depan rumah pelanggan</option>
<option>eviden di odp</option>
<option>lainnya</option>
</select>

<textarea name="ket_foto[]" placeholder="Keterangan Foto"></textarea>

<div class="drop-area" onclick="this.querySelector('input').click()">
📂 Klik untuk upload foto
<input type="file" name="foto[]" hidden accept="image/*">
</div>
<div class="preview" style="margin-top:8px"></div>
</div>
</div>

<button type="button" onclick="tambahFoto()">+ Tambah Foto</button>
</div>

<?php if(!empty($editPhotos)): ?>
<div class="card">
    <h3>Hasil Upload Foto</h3>
    <div style="display:flex;flex-wrap:wrap;gap:12px">
        <?php foreach($editPhotos as $p): ?>
            <div style="width:160px;border:1px solid #eee;padding:8px;border-radius:6px;text-align:center;background:#fff">
                <img src="uploads_qc/<?= htmlspecialchars($p['nama_file']) ?>" style="max-width:140px;max-height:120px;display:block;margin:0 auto 8px">
                <div style="font-size:13px;margin-bottom:6px;"><?= htmlspecialchars($p['jenis_foto']) ?></div>
                <a href="uploads_qc/<?= htmlspecialchars($p['nama_file']) ?>" download style="display:inline-block;margin-right:6px">⬇</a>
                <a href="data_qc.php?edit=<?= $editIndex ?>&delete_photo=<?= $p['id'] ?>" onclick="return confirm('Hapus foto ini?')" style="color:red;">🗑</a>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<button type="submit">Simpan Data</button>
</form>

<!-- Table: List saved QC data -->
<div class="container" style="padding-top:20px;margin-top:-10px;">
    <?php if(!empty($viewData)): ?>
    <div class="card">
        <h3>Detail Data QC</h3>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
            <div>
                <table style="width:100%">
                <?php foreach($viewData as $k=>$v): if(in_array($k,['id'])) continue; ?>
                    <tr><th style="text-align:left;width:35%"><?= htmlspecialchars($k) ?></th><td style="text-align:left"><?= htmlspecialchars((string)$v) ?></td></tr>
                <?php endforeach; ?>
                </table>
            </div>
            <div>
                <h4>Foto</h4>
                <div style="display:flex;flex-wrap:wrap;gap:10px">
                    <?php if(!empty($viewPhotos)): foreach($viewPhotos as $vp): ?>
                        <div style="width:140px;text-align:center;background:#fff;padding:6px;border:1px solid #eee;border-radius:6px;cursor:pointer" onclick="openPhotoModal('uploads_qc/<?= htmlspecialchars($vp['nama_file']) ?>')">
                            <img src="uploads_qc/<?= htmlspecialchars($vp['nama_file']) ?>" style="max-width:120px;max-height:120px;display:block;margin:0 auto 6px">
                            <div style="font-size:13px"><?= htmlspecialchars($vp['jenis_foto']) ?></div>
                        </div>
                    <?php endforeach; else: ?>
                        <div class="muted">Tidak ada foto.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
    <div class="card">
        <h3>Daftar Data QC</h3>
        <form method="get" style="display:flex;gap:8px;align-items:center;margin-bottom:12px;flex-wrap:wrap">
            <label style="font-size:13px">STO: <input type="text" name="sto" value="<?= htmlspecialchars($_GET['sto'] ?? '') ?>" placeholder="Cari STO"></label>
            <label style="font-size:13px">Bulan: <input type="month" name="bulan" value="<?= htmlspecialchars($_GET['bulan'] ?? '') ?>"></label>
            <button type="submit">Filter</button>
            <a href="data_qc.php" style="margin-left:6px;color:#666;text-decoration:none">Reset</a>
            <a href="export_excel.php?download=1&sto=<?= urlencode($_GET['sto'] ?? '') ?>&bulan=<?= urlencode($_GET['bulan'] ?? '') ?>" target="_blank" style="margin-left:8px;padding:8px 10px;background:#374151;color:#fff;border-radius:6px;text-decoration:none">Download Excel</a>
        </form>
        <table>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>STO</th>
                <th>Nama Pelanggan</th>
                <th>Kesimpulan</th>
                <th>Status</th>
                <th>Foto</th>
                <th>Aksi</th>
            </tr>
            <?php foreach($showData as $i => $d): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($d['tanggal'] ?? '') ?></td>
                <td><?= htmlspecialchars($d['sto'] ?? '') ?></td>
                <td><?= htmlspecialchars($d['nama_plgn'] ?? '') ?></td>
                <td><?= htmlspecialchars($d['kesimpulan'] ?? '') ?></td>
                <td>
                    <form method="POST" action="crud.php" style="margin:0">
                        <input type="hidden" name="action" value="update_status">
                        <input type="hidden" name="id" value="<?= $d['id'] ?>">
                        <?php 
                        $statusText = [
                            'not' => 'NOT',
                            'ok' => 'OK',
                            'repair' => 'REPAIR',
                            'tindak_lanjut' => 'TL'
                        ];
                        $currentStatus = $d['status'] ?? 'not';
                        ?>
                        <select name="status" onchange="this.form.submit()" style="padding:6px;border:1px solid #ccc;border-radius:4px;background-color:#f5f5f5;cursor:pointer">
                            <option value="not" <?= ($currentStatus == 'not') ? 'selected' : '' ?>>NOT (Tidak Sesuai)</option>
                            <option value="ok" <?= ($currentStatus == 'ok') ? 'selected' : '' ?>>OK (Sesuai)</option>
                            <option value="repair" <?= ($currentStatus == 'repair') ? 'selected' : '' ?>>REPAIR (Perbaikan)</option>
                            <option value="tindak_lanjut" <?= ($currentStatus == 'tindak_lanjut') ? 'selected' : '' ?>>TL (Tindak Lanjut)</option>
                        </select>
                    </form>
                </td>
                <td>
                    <?php
                        // count photos for this data (from qc_foto table)
                        $cnt = 0;
                        $r = pg_query_params($conn, "SELECT COUNT(*) AS c FROM qc_foto WHERE data_qc_id=$1", [$d['id'] ?? 0]);
                        if($r){ $rr = pg_fetch_assoc($r); $cnt = $rr['c'] ?? 0; }
                        echo $cnt ? (int)$cnt . ' foto' : '-';
                    ?>
                </td>
                <td>
                        <a href="detail_qc.php?id=<?= $d['id'] ?>">Detail</a> |
                        <a href="data_qc.php?edit=<?= $d['id'] ?>">Edit</a>

                        <a href="crud.php?action=delete&id=<?= $d['id'] ?>" onclick="return confirm('Hapus data QC ini dan semua fotonya?')" style="color:red;">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</div>

<script>
// ===============================
// TAMBAH FOTO (FIXED + PREVIEW)
// ===============================
function tambahFoto(){
    let w = document.getElementById("upload-wrapper");
    let d = document.createElement("div");
    d.className = "upload-item";
    d.innerHTML = `
    <select name="jenis_foto[]">
        <option value="">-- Pilih Jenis Foto --</option>
        <option>barcode</option>
        <option>aclamp di odp</option>
        <option>tiang pertama dari odp</option>
        <option>otp</option>
        <option>bentangan dc dari odp kepelanggan</option>
        <option>jarak tarikan dc dari odp</option>
        <option>foto depan rumah pelanggan</option>
        <option>eviden di odp</option>
        <option>lainnya</option>
    </select>

    <textarea name="ket_foto[]" placeholder="Keterangan Foto"></textarea>

    <div class="drop-area" onclick="this.querySelector('input').click()">
        📂 Klik untuk upload foto
        <input type="file" name="foto[]" hidden accept="image/*">
    </div>

    <div class="preview" style="margin-top:8px"></div>

    <button type="button" onclick="this.parentElement.remove()">Hapus</button>
    `;
    w.appendChild(d);
}

// ===============================
// VALIDASI FOTO
// ===============================
document.querySelector('form').addEventListener('submit', function(e){
    const items = Array.from(document.querySelectorAll('.upload-item'));
    for(const it of items){
        const fileInput = it.querySelector('input[type=file]');
        const select = it.querySelector('select[name="jenis_foto[]"]');
        if(fileInput && fileInput.files.length > 0){
            if(!select.value){
                alert('Pilih jenis foto untuk setiap file yang Anda upload.');
                e.preventDefault();
                return false;
            }
        }
    }
});

// ===============================
// DRAG & DROP + PREVIEW
// ===============================
document.addEventListener('dragover', function(e){
    const da = e.target.closest('.drop-area');
    if(da){
        e.preventDefault();
        da.classList.add('dragover');
    }
});

document.addEventListener('dragleave', function(e){
    const da = e.target.closest('.drop-area');
    if(da) da.classList.remove('dragover');
});

document.addEventListener('drop', function(e){
    const da = e.target.closest('.drop-area');
    if(!da) return;
    e.preventDefault();
    da.classList.remove('dragover');
    const input = da.querySelector('input[type=file]');
    input.files = e.dataTransfer.files;
    showPreview(input.files, da.parentElement.querySelector('.preview'));
});

document.addEventListener('change', function(e){
    if(e.target.type === 'file'){
        const previewEl = e.target.closest('.upload-item')?.querySelector('.preview');
        if(previewEl) showPreview(e.target.files, previewEl);
    }
});

function showPreview(files, previewEl){
    previewEl.innerHTML = '';
    for(let file of files){
        if(!file.type.startsWith('image/')) continue;
        const reader = new FileReader();
        reader.onload = function(evt){
            const img = document.createElement('img');
            img.src = evt.target.result;
            img.style.width = '120px';
            img.style.height = '120px';
            img.style.objectFit = 'cover';
            img.style.borderRadius = '6px';
            img.style.marginRight = '8px';
            previewEl.appendChild(img);
        };
        reader.readAsDataURL(file);
    }
}

// ===============================
// PHOTO MODAL
// ===============================
function openPhotoModal(src){
    const modal = document.getElementById('photoModal');
    modal.querySelector('img').src = src;
    modal.classList.add('show');
}

function closePhotoModal(){
    document.getElementById('photoModal').classList.remove('show');
}

// ===============================
// 🔥 NAVIGASI KEYBOARD (ARROW KEY)
// ===============================
document.addEventListener("keydown", function(e){

    if(!["ArrowUp","ArrowDown","ArrowLeft","ArrowRight"].includes(e.key))
        return;

    const active = document.activeElement;
    if(!active || !active.closest("form")) return;

    let elements = Array.from(
        document.querySelectorAll("form input, form select, form textarea")
    ).filter(el =>
        el.offsetParent !== null &&
        el.type !== "hidden" &&
        !el.disabled
    );

    if(!elements.includes(active)) return;

    // ============================
    // URUTKAN SESUAI POSISI LAYAR
    // ============================
    elements.sort((a,b)=>{
        const ra = a.getBoundingClientRect();
        const rb = b.getBoundingClientRect();

        // Jika beda baris
        if(Math.abs(ra.top - rb.top) > 5){
            return ra.top - rb.top;
        }

        // Jika satu baris
        return ra.left - rb.left;
    });

    const index = elements.indexOf(active);
    if(index === -1) return;

    e.preventDefault();

    let nextIndex = index;

    switch(e.key){

        case "ArrowRight":
            nextIndex = index + 1;
            break;

        case "ArrowLeft":
            nextIndex = index - 1;
            break;

        case "ArrowDown":
            nextIndex = index + getColumnCount(elements);
            break;

        case "ArrowUp":
            nextIndex = index - getColumnCount(elements);
            break;
    }

    if(nextIndex >= 0 && nextIndex < elements.length){
        elements[nextIndex].focus();
    }

});

// ============================
// HITUNG JUMLAH KOLOM OTOMATIS
// ============================
function getColumnCount(elements){

    if(elements.length === 0) return 1;

    const firstTop = elements[0].getBoundingClientRect().top;
    let count = 0;

    elements.forEach(el=>{
        const r = el.getBoundingClientRect();
        if(Math.abs(r.top - firstTop) < 5){
            count++;
        }
    });

    return count || 1;
}


</script>


<!-- Photo modal -->
<div id="photoModal" class="photo-modal">
    <div class="photo-modal-content">
        <span class="close" onclick="closePhotoModal()">&times;</span>
        <img src="" alt="Full size photo">
    </div>
</div>

<div id="bottom"></div>

<script>
if(window.location.hash === "#bottom"){
    window.scrollTo({
        top: document.body.scrollHeight,
        behavior: "smooth"
    });
}
</script>

</body>
</html>
