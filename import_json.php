<?php
$conn = pg_connect("host=localhost port=5432 dbname=qc_telkom user=postgres password=admin12345");

$dataFile = "data.json";
$data = json_decode(file_get_contents($dataFile), true);

foreach($data as $row){
    pg_query_params($conn, "
        INSERT INTO data_qc (
            no, thn, bln, tanggal, waspang, nama_aswas, sto, sc, inet, telpn,
            nama_plgn, alamat_plgn, odp_wo, odp_real, port_odp, dc, redaman,
            or_code, tag_plgn, crew, mitra_teknisi, nama_teknisi, thn_kabel,
            panjang, qr_code, odp_cek, claim_odp, lamp_hook, claim_rm,
            bentangan_rapi, ikr_rapi, patchcore, roset, otp, door_kabel, kesimpulan
        ) VALUES (
            $1,$2,$3,$4,$5,$6,$7,$8,$9,$10,
            $11,$12,$13,$14,$15,$16,$17,$18,$19,$20,
            $21,$22,$23,$24,$25,$26,$27,$28,$29,$30,
            $31,$32,$33,$34,$35,$36,$37
        )
    ", [
        $row['no'] ?? null,
        $row['thn'] ?? null,
        $row['bln'] ?? null,
        $row['tanggal'] ?? null,
        $row['waspang'] ?? null,
        $row['nama_aswas'] ?? null,
        $row['sto'] ?? null,
        $row['sc'] ?? null,
        $row['inet'] ?? null,
        $row['telpn'] ?? null,
        $row['nama_plgn'] ?? null,
        $row['alamat_plgn'] ?? null,
        $row['odp_wo'] ?? null,
        $row['odp_real'] ?? null,
        $row['port_odp'] ?? null,
        $row['dc'] ?? null,
        $row['redaman'] ?? null,
        $row['or_code'] ?? null,
        $row['tag_plgn'] ?? null,
        $row['crew'] ?? null,
        $row['mitra_teknisi'] ?? null,
        $row['nama_teknisi'] ?? null,
        $row['thn_kabel'] ?? null,
        $row['panjang'] ?? null,
        $row['qr_code'] ?? null,
        $row['odp_cek'] ?? null,
        $row['claim_odp'] ?? null,
        $row['lamp_hook'] ?? null,
        $row['claim_rm'] ?? null,
        $row['bentangan_rapi'] ?? null,
        $row['ikr_rapi'] ?? null,
        $row['patchcore'] ?? null,
        $row['roset'] ?? null,
        $row['otp'] ?? null,
        $row['door_kabel'] ?? null,
        $row['kesimpulan'] ?? null
    ]);
}
echo "Data berhasil diimport!";
?>
