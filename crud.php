<?php
session_start();
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit;
}

include "koneksi.php";

$action = $_POST['action'] ?? $_GET['action'] ?? '';
$id     = $_POST['id'] ?? $_GET['id'] ?? null;
$redirect = "data_qc.php#bottom";

/* ================= INPUT DATA ================= */
$no = $_POST['no'] ?? '';
$thn = $_POST['thn'] ?? '';
$bln = $_POST['bln'] ?? '';
$tanggal = !empty($_POST['tanggal']) ? $_POST['tanggal'] : null;

$waspang = $_POST['waspang'] ?? '';
$nama_aswas = $_POST['nama_aswas'] ?? '';
$sto = $_POST['sto'] ?? '';
$sc = $_POST['sc'] ?? '';
$inet = $_POST['inet'] ?? '';
$telpn = $_POST['telpn'] ?? '';
$nama_plgn = $_POST['nama_plgn'] ?? '';
$alamat_plgn = $_POST['alamat_plgn'] ?? '';
$odp_wo = $_POST['odp_wo'] ?? '';
$odp_real = $_POST['odp_real'] ?? '';
$port_odp = $_POST['port_odp'] ?? '';
$dc = $_POST['dc'] ?? '';
$redaman = $_POST['redaman'] ?? '';
$or_code = $_POST['or_code'] ?? '';
$tag_plgn = $_POST['tag_plgn'] ?? '';
$crew = $_POST['crew'] ?? '';
$mitra_teknisi = $_POST['mitra_teknisi'] ?? '';
$nama_teknisi = $_POST['nama_teknisi'] ?? '';
$thn_kabel = $_POST['thn_kabel'] ?? '';
$panjang = $_POST['panjang'] ?? '';
$qr_code = $_POST['qr_code'] ?? '';
$odp_cek = $_POST['odp_cek'] ?? '';
$claim_odp = $_POST['S-Clamp_odp'] ?? '';
$lamp_hook = $_POST['S-Clamp_hook'] ?? '';
$claim_rm = $_POST['S-Clamp_rm'] ?? '';
$bentangan_rapi = $_POST['bentangan_rapi'] ?? '';
$ikr_rapi = $_POST['ikr_rapi'] ?? '';
$patchcore = $_POST['patchcore'] ?? '';
$roset = $_POST['roset'] ?? '';
$otp = $_POST['otp'] ?? '';
$door_kabel = $_POST['door_kabel'] ?? '';
$kesimpulan = $_POST['kesimpulan'] ?? '';
$status = $_POST['status'] ?? 'not';

/* validasi status */
$allowed_status = ['not','ok','repair','tindak_lanjut'];
if(!in_array($status,$allowed_status)){
    $status = 'not';
}

/* ================= FOLDER UPLOAD ================= */
$uploadDir = "uploads_qc/";
if(!is_dir($uploadDir)){
    mkdir($uploadDir,0777,true);
}

/* ================= ADD ================= */
if($action == "add"){

$sql = "INSERT INTO data_qc
(no, thn, bln, tanggal, waspang, nama_aswas, sto, sc, inet, telpn,
 nama_plgn, alamat_plgn, odp_wo, odp_real, port_odp, dc, redaman, or_code, tag_plgn, crew,
 mitra_teknisi, nama_teknisi, thn_kabel, panjang, qr_code, odp_cek, claim_odp, lamp_hook, claim_rm,
 bentangan_rapi, ikr_rapi, patchcore, roset, otp, door_kabel, kesimpulan, status)
VALUES
($1,$2,$3,$4,$5,$6,$7,$8,$9,$10,
 $11,$12,$13,$14,$15,$16,$17,$18,$19,$20,
 $21,$22,$23,$24,$25,$26,$27,$28,$29,$30,
 $31,$32,$33,$34,$35,$36,$37)
RETURNING id";

$result = pg_query_params($conn,$sql,[
$no,$thn,$bln,$tanggal,$waspang,$nama_aswas,$sto,$sc,$inet,$telpn,
$nama_plgn,$alamat_plgn,$odp_wo,$odp_real,$port_odp,$dc,$redaman,$or_code,$tag_plgn,$crew,
$mitra_teknisi,$nama_teknisi,$thn_kabel,$panjang,$qr_code,$odp_cek,$claim_odp,$lamp_hook,$claim_rm,
$bentangan_rapi,$ikr_rapi,$patchcore,$roset,$otp,$door_kabel,$kesimpulan,$status
]);

if(!$result) die(pg_last_error($conn));

$row = pg_fetch_assoc($result);
$data_qc_id = $row['id'];

/* SIMPAN FOTO */
if(!empty($_FILES['foto']['name'][0])){
    foreach($_FILES['foto']['name'] as $i=>$name){
        if($_FILES['foto']['error'][$i]==0){

            $jenis_foto = $_POST['jenis_foto'][$i] ?? '';
            $ket_foto   = $_POST['ket_foto'][$i] ?? '';

            $ext = pathinfo($name,PATHINFO_EXTENSION);
            $newName = time()."_".$i.".".$ext;
            move_uploaded_file($_FILES['foto']['tmp_name'][$i],$uploadDir.$newName);

            pg_query_params($conn,
                "INSERT INTO qc_foto(data_qc_id,jenis_foto,ket_foto,nama_file)
                 VALUES($1,$2,$3,$4)",
                [$data_qc_id,$jenis_foto,$ket_foto,$newName]
            );
        }
    }
}

$_SESSION['notif'] = "Data berhasil ditambahkan";
$redirect = "data_qc.php#bottom";
}

/* ================= UPDATE ================= */
elseif($action=="update" && !empty($id)){

$sql="UPDATE data_qc SET
no=$1, thn=$2, bln=$3, tanggal=$4, waspang=$5, nama_aswas=$6, sto=$7, sc=$8, inet=$9, telpn=$10,
nama_plgn=$11, alamat_plgn=$12, odp_wo=$13, odp_real=$14, port_odp=$15, dc=$16, redaman=$17, or_code=$18, tag_plgn=$19, crew=$20,
mitra_teknisi=$21, nama_teknisi=$22, thn_kabel=$23, panjang=$24, qr_code=$25, odp_cek=$26, claim_odp=$27, lamp_hook=$28, claim_rm=$29,
bentangan_rapi=$30, ikr_rapi=$31, patchcore=$32, roset=$33, otp=$34, door_kabel=$35, kesimpulan=$36, status=$37
WHERE id=$38";

pg_query_params($conn,$sql,[
$no,$thn,$bln,$tanggal,$waspang,$nama_aswas,$sto,$sc,$inet,$telpn,
$nama_plgn,$alamat_plgn,$odp_wo,$odp_real,$port_odp,$dc,$redaman,$or_code,$tag_plgn,$crew,
$mitra_teknisi,$nama_teknisi,$thn_kabel,$panjang,$qr_code,$odp_cek,$claim_odp,$lamp_hook,$claim_rm,
$bentangan_rapi,$ikr_rapi,$patchcore,$roset,$otp,$door_kabel,$kesimpulan,$status,$id
]);

/* SIMPAN FOTO BARU */
if(!empty($_FILES['foto']['name'][0])){
    foreach($_FILES['foto']['name'] as $i=>$name){
        if($_FILES['foto']['error'][$i]==0){

            $jenis_foto = $_POST['jenis_foto'][$i] ?? '';
            $ket_foto   = $_POST['ket_foto'][$i] ?? '';

            $ext = pathinfo($name,PATHINFO_EXTENSION);
            $newName = time()."_".$i.".".$ext;
            move_uploaded_file($_FILES['foto']['tmp_name'][$i],$uploadDir.$newName);

            pg_query_params($conn,
                "INSERT INTO qc_foto(data_qc_id,jenis_foto,ket_foto,nama_file)
                 VALUES($1,$2,$3,$4)",
                [$id,$jenis_foto,$ket_foto,$newName]
            );
        }
    }
}

$_SESSION['notif'] = "Data berhasil diupdate";
$redirect="data_qc.php?reset_form=1#bottom";
}

/* ================= UPDATE STATUS ================= */
elseif($action=="update_status" && !empty($id)){
    $status = $_POST['status'] ?? 'not';
    if(!in_array($status,$allowed_status)) $status='not';

    pg_query_params($conn,
        "UPDATE data_qc SET status=$1 WHERE id=$2",
        [$status,$id]
    );

    $_SESSION['notif'] = "Status berhasil diupdate";
    $redirect="data_qc.php#bottom";
}

/* ================= DELETE ================= */
elseif($action=="delete" && !empty($id)){
    pg_query_params($conn,"DELETE FROM qc_foto WHERE data_qc_id=$1",[$id]);
    pg_query_params($conn,"DELETE FROM data_qc WHERE id=$1",[$id]);

    $_SESSION['notif'] = "Data berhasil dihapus";
    $redirect="data_qc.php#bottom";
}

/* ================= REDIRECT ================= */
header("Location: $redirect");
exit;
?>
