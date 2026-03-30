<?php
session_start();
include 'koneksi.php';

// Accept filters via GET
$filter_sto = $_GET['sto'] ?? '';
$filter_bulan = $_GET['bulan'] ?? ''; // format YYYY-MM

if(isset($_GET['download'])){
    $where = [];
    $params = [];
    $i = 1;

    if(!empty($filter_bulan)){
        $where[] = "to_char(tanggal, 'YYYY-MM') = $".$i++;
        $params[] = $filter_bulan;
    }
    if(!empty($filter_sto)){
        $where[] = "sto ILIKE '%' || $".$i++." || '%'";
        $params[] = $filter_sto;
    }

    $sql = "SELECT * FROM data_qc";
    if(count($where)) $sql .= " WHERE " . implode(" AND ", $where);
    $sql .= " ORDER BY id ASC";

    $res = pg_query_params($conn, $sql, $params);
    if(!$res) die("Gagal mengambil data untuk Excel: " . pg_last_error());

    // Prepare grouped fields
    $keterangan = ['no','thn','bln','tanggal','waspang','nama_aswas'];
    $data_order = ['sto','sc','inet','telpn','nama_plgn','alamat_plgn','odp_wo','odp_real','port_odp','dc','redaman','or_code','tag_plgn','crew'];
    $fakta = ['mitra_teknisi','nama_teknisi','thn_kabel','panjang','qr_code','odp_cek','claim_odp','lamp_hook','claim_rm','bentangan_rapi','ikr_rapi','patchcore','roset','otp','door_kabel','kesimpulan'];
    $status_field = ['status'];

    // headers to force download as Excel-readable HTML
    header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
    header('Content-Disposition: attachment; filename="data_qc.xls"');
    echo "<html><meta http-equiv=\"Content-Type\" content=\"text/html; charset=UTF-8\" />";
    echo "<body>";
    echo "<table border='1' cellpadding='4' cellspacing='0' style='border-collapse:collapse;'>";

    // First row: group headers with background colors (no leading No column)
    echo "<tr style='background:#9ca3af;color:#fff;font-weight:700;'>";
    echo "<td colspan='".count($keterangan)."' style='background:#6b7280;color:#fff;text-align:center'>Keterangan</td>";
    echo "<td colspan='".count($data_order)."' style='background:#4b5563;color:#fff;text-align:center'>Data Order</td>";
    echo "<td colspan='".count($fakta)."' style='background:#374151;color:#fff;text-align:center'>Fakta Lapangan</td>";
    echo "<td colspan='".count($status_field)."' style='background:#8b5cf6;color:#fff;text-align:center'>Status QC</td>";
    echo "</tr>";

    // Second row: individual field headers
    echo "<tr style='background:#f3f4f6;font-weight:600;'>";
    foreach($keterangan as $k) echo "<td>".htmlspecialchars($k)."</td>";
    foreach($data_order as $k) echo "<td>".htmlspecialchars($k)."</td>";
    foreach($fakta as $k) echo "<td>".htmlspecialchars($k)."</td>";
    foreach($status_field as $k) echo "<td>".htmlspecialchars($k)."</td>";
    echo "</tr>";

    // Data rows — color the cells differently per group for readability
    while($row = pg_fetch_assoc($res)){
        echo "<tr>";
        foreach($keterangan as $k){ echo "<td style='background:#7fffd4'>".htmlspecialchars($row[$k] ?? '')."</td>"; }
        foreach($data_order as $k){ echo "<td style='background:#ff7f50'>".htmlspecialchars($row[$k] ?? '')."</td>"; }
        foreach($fakta as $k){ echo "<td style='background:#00ffff'>".htmlspecialchars($row[$k] ?? '')."</td>"; }
        foreach($status_field as $k){ echo "<td style='background:#d8b4fe'>".htmlspecialchars($row[$k] ?? '')."</td>"; }
        echo "</tr>";
    }

    echo "</table></body></html>";
    exit;
}

