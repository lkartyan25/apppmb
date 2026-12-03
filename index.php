<?php 
require 'config.php'; 
cek_login();
include 'sidebar.php';
include 'header.php';

// === PROSES PENCARIAN ===
$cari = isset($_GET['cari']) ? trim($_GET['cari']) : '';
$where = "WHERE 1=1";
if(!empty($cari)){
    $cari_aman = mysqli_real_escape_string($koneksi, $cari);
    $where .= " AND (pasien.no_rm LIKE '%$cari_aman%' 
                OR pasien.nama_lengkap LIKE '%$cari_aman%' 
                OR kecamatan.nama_kecamatan LIKE '%$cari_aman%')";
}

// === AMBIL DATA PASIEN — TAMBAH kolom alamat ===
$pasien = mysqli_query($koneksi,"SELECT pasien.*, kecamatan.nama_kecamatan 
                                 FROM pasien 
                                 JOIN kecamatan ON pasien.id_kecamatan = kecamatan.id 
                                 $where 
                                 ORDER BY pasien.id DESC");

if (!$pasien) {
    die("Kesalahan Kueri: " . mysqli_error($koneksi));
}

// === FUNGSI HITUNG UMUR ===
function hitung_umur($tgl_lahir){
    if(empty($tgl_lahir) || $tgl_lahir == '0000-00-00') return '-';
    $lahir = new DateTime($tgl_lahir);
    $sekarang = new DateTime();
    $diff = $sekarang->diff($lahir);
    return $diff->y . ' th ' . $diff->m . ' bln';
}

// === FUNGSI SINGKATAN JENIS KELAMIN ===
function singkat_jk($jk){
    $jk = strtolower(trim($jk));
    if($jk === 'laki-laki' || $jk === 'laki laki' || $jk === 'lk' || $jk === 'l') return 'L';
    if($jk === 'perempuan' || $jk === 'pr' || $jk === 'p') return 'P';
    return '-';
}
?>

<style>
* { box-sizing: border-box; margin: 0; padding: 0; }
html, body { width: 100%; overflow-x: hidden; font-size: 0.85rem; }

/* === CARD — RINGKAS & MEMANJANG === */
.card {
    border: none;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(79, 70, 229, 0.08);
    overflow: hidden;
    margin-bottom: 1rem;
}

/* === HEADER — GRADASI SAMA SEPERTI SIDEBAR === */
.card-header {
    background: linear-gradient(90deg, #1e1b4b 0%, #312e81 40%, #4f46e5 100%) !important;
    color: #fff !important;
    padding: 10px 16px !important;
    font-weight: 600;
    font-size: 0.9rem;
    border: none;
    letter-spacing: 0.3px;
}

.card-body {
    background: linear-gradient(180deg, #f5f7ff 0%, #ffffff 100%);
    padding: 12px !important;
}

/* === TABEL — RINGKAS, MEMANJANG === */
.table-responsive {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
    border-radius: 8px;
}

table.table {
    width: 100%;
    min-width: 1050px; /* Diperlebar karena tambah kolom */
    margin-bottom: 0;
    border-collapse: collapse;
    font-size: 0.8rem; /* ✅ Diperbaiki dari 0.10rem */
}

/* === HEADER TABEL — GRADASI SAMA SIDEBAR === */
table.table thead th {
    background: linear-gradient(90deg, #312e81 0%, #4338ca 100%) !important;
    color: #fff !important;
    font-weight: 600;
    font-size: 0.78rem;
    padding: 8px 6px !important;
    border: none;
    white-space: nowrap;
    vertical-align: middle;
    text-align: center; /* Semua judul rata tengah */
}

/* === ISI TABEL — RINGKAS === */
table.table tbody td {
    padding: 7px 6px !important;
    font-size: 0.8rem;
    border-bottom: 1px solid #e0e7ff;
    vertical-align: middle;
    transition: all 0.28s ease;
}

table.table tbody tr {
    background: #fff;
    transition: all 0.3s ease;
    position: relative;
}

table.table tbody tr:nth-child(even) {
    background: linear-gradient(90deg, #eff1ff 0%, #eef2ff 100%);
}

/* === EFEK HOVER BARIS TABEL === */
table.table tbody tr:hover {
    background: linear-gradient(90deg, #dedeff 0%, #c7d2fe 100%) !important;
    transform: translateY(-1px) scale(1.002);
    box-shadow: 0 4px 12px rgba(79, 70, 229, 0.18);
}

table.table tbody tr:hover td {
    border-bottom-color: #a5b4fc;
}

/* === TIPOGRAFI === */
.no-rm {
    color: #dc2626;
    font-weight: 700;
    font-size: 0.82rem;
    transition: color 0.2s ease;
}
table.table tbody tr:hover .no-rm {
    color: #b91c1c;
}

.jk-kode {
    font-weight: 700;
    color: #4f46e5;
    text-align: center;
}

.alamat {
    font-size: 0.78rem;
    color: #374151;
}

.kec-sumowono { color: #1d4ed8; font-weight: 600; transition: all 0.2s ease; }
.kec-bandungan { color: #16a34a; font-weight: 600; transition: all 0.2s ease; }
table.table tbody tr:hover .kec-sumowono { color: #1e40af; text-shadow: 0 0 1px rgba(29,78,216,0.2); }
table.table tbody tr:hover .kec-bandungan { color: #15803d; text-shadow: 0 0 1px rgba(22,163,74,0.2); }

.umur { color: #4338ca; font-weight: 500; transition: color 0.2s ease; }
table.table tbody tr:hover .umur { color: #3730a3; }

.tgl { font-size: 0.78rem; color: #475569; transition: color 0.2s ease; }
table.table tbody tr:hover .tgl { color: #1f2937; font-weight: 500; }

/* === DROPDOWN — KECIL & RAPI === */
.form-select-sm {
    padding: 3px 4px !important;
    font-size: 0.75rem !important;
    border-radius: 6px !important;
    border: 1px solid #c7d2fe !important;
    background: linear-gradient(180deg, #eef2ff 0%, #e0e7ff 100%) !important;
    width: 70px !important; /* ✅ Diperkecil */
    transition: all 0.25s ease !important;
    cursor: pointer;
}
.form-select-sm:hover {
    border-color: #a5b4fc !important;
    background: linear-gradient(180deg, #4d64ae 0%, #9298ad 100%) !important;
}
.form-select-sm:focus {
    border-color: #4f46e5 !important;
    box-shadow: 0 0 0 2px rgba(79,70,229,0.15);
    outline: none;
}

/* === TOMBOL — KECIL & GRADASI + HOVER === */
.btn-sm {
    padding: 2px 6px !important;
    font-size: 0.75rem !important;
    border-radius: 6px !important;
    font-weight: 500;
    border: none !important;
    color: #fff !important;
    transition: all 0.25s ease !important;
    box-shadow: 0 2px 4px rgba(0,0,0,0.08);
}
.btn-primary {
    background: linear-gradient(90deg, #4f46e5 0%, #6366f1 100%) !important;
}
.btn-primary:hover {
    background: linear-gradient(90deg, #1908d3 0%, #4f46e5 100%) !important;
    transform: translateY(-1px);
    box-shadow: 0 3px 8px rgba(79,70,229,0.35);
}
.btn-danger {
    background: linear-gradient(90deg, #dc2626 0%, #ef4444 100%) !important;
}
.btn-danger:hover {
    background: linear-gradient(90deg, #b91c1c 0%, #dc2626 100%) !important;
    transform: translateY(-1px);
    box-shadow: 0 3px 8px rgba(220,38,38,0.35);
}

/* === KOSONG === */
.kosong { padding: 20px; color: #64748b; font-style: italic; }

/* === RESPONSIF === */
@media (max-width: 767px) {
    .card-header { padding: 8px 12px !important; font-size: 0.85rem; }
    table.table thead th, table.table tbody td { padding: 6px 4px !important; font-size: 0.75rem; }
    .form-select-sm { width: 100px !important; font-size: 0.74rem !important; }
    .btn-sm { padding: 2px 4px !important; font-size: 0.72rem !important; }
}
</style>

<!-- === TABEL PASIEN === -->
<div class="card">
    <div class="card-header">📋 Daftar Seluruh Pasien</div>
    <div class="card-body table-responsive">
        <table class="table table-sm">
            <thead>
    <tr>
        <th width="2%">No</th>
        <th width="4%">No RM</th>
        <th width="9%">Nama Lengkap</th>
        <th width="6%">Umur</th>
        <th width="3%">JK</th>
        <th width="9%">Alamat</th>
        
        <th width="7%">Kecamatan</th>
        <th width="6%">Tgl Daftar</th>
        <th width="5%">Jenis Periksa</th>
        <th width="7%">Aksi</th>
    </tr>
</thead>
            <?php 
            $no=1; 
            if (mysqli_num_rows($pasien) > 0):
                while($d=mysqli_fetch_assoc($pasien)){ 
                    $umur = hitung_umur($d['tgl_lahir'] ?? '');
                    $kode_jk = singkat_jk($d['jenis_kelamin'] ?? '');
                    $kec = strtolower(trim($d['nama_kecamatan'] ?? ''));
                    $kelas_kec = '';
                    if ($kec == 'sumowono') $kelas_kec = 'kec-sumowono';
                    elseif ($kec == 'bandungan') $kelas_kec = 'kec-bandungan';
                    $tgl_sekarang = date('Y-m-d');
            ?>
                <tr>
                    <td class="text-center"><?= $no++ ?></td>
                    <td class="no-rm"><?=$d['no_rm']?></td>
                    <td>
                        <a href="rekam_medis_umum.php?id=<?=$d['id']?>" style="color:#4f46e5; font-weight:600; text-decoration:none;">
                            <?=htmlspecialchars($d['nama_lengkap'])?>
                        </a>
                    </td>
                    <td class="umur"><?=$umur?></td>
                    <td class="jk-kode"><?=$kode_jk?></td>
                    <td class="alamat"><?=htmlspecialchars($d['alamat'] ?? '-')?></td>
                    
                    <td class="<?=$kelas_kec?>"><?=htmlspecialchars($d['nama_kecamatan'] ?? '-')?></td>
                    <td class="tgl"><?=date('d-m-Y', strtotime($d['tgl_daftar']))?></td>
                    <td>
                        <select onchange="if(this.value) window.location.href=this.value" class="form-select form-select-sm">
                            <option value="">-- Pilih --</option>
                            <option value="pemeriksaan_umum.php?id=<?=$d['id']?>&jenis=Umum&tgl=<?=$tgl_sekarang?>">Umum</option>
                            <option value="anc.php?id=<?=$d['id']?>&tgl=<?=$tgl_sekarang?>">ANC</option>
                            <option value="anak.php?id=<?=$d['id']?>&tgl=<?=$tgl_sekarang?>">Anak</option>
                            <option value="catat_imunisasi.php?id_pasien=<?=$d['id']?>&tgl=<?=$tgl_sekarang?>">Imunisasi</option>
                            <option value="catat_kb.php?id=<?=$d['id']?>&tgl=<?=$tgl_sekarang?>">KB</option>
                            <option value="partus.php?id=<?=$d['id']?>&tgl=<?=$tgl_sekarang?>">Partus</option>
                        </select>
                    </td>
                    <td class="text-center">
                        <a href="update_pasien.php?id=<?=$d['id']?>" class="btn btn-sm btn-primary me-1">Ubah</a>
                        <a href="hapus.php?id=<?=$d['id']?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">Hapus</a>
                    </td>
                </tr>
            <?php 
                } 
            else:
                echo '<tr><td colspan="10" class="text-center kosong">📭 Belum ada data pasien</td></tr>';
            endif;
            ?>
            </tbody>
        </table>
    </div>
</div>

</div>

<script>
function pilihPeriksa(jenis, id){
    const tgl = new Date().toISOString().split('T')[0];
    const hal = {
        'ANC':'anc.php','Anak':'anak.php','catat_kb':'kb.php',
        'Partus':'partus.php','Umum':'pemeriksaan_umum.php','Imunisasi':'catat_imunisasi.php'
    };
    const param = jenis==='Umum' ? `jenis=Umum&tgl=${tgl}` : `tgl=${tgl}`;
    window.location.href = hal[jenis] + '?id=' + id + '&' + param;
}
</script>

</body>
</html>