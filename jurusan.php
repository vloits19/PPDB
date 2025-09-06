<?php
// File jurusan.php - Daftar jurusan yang dapat dimodifikasi

// Daftar jurusan yang tersedia
$jurusan_list = [
    'PPLG' => 'Pengembangan Perangkat Lunak dan Gim (PPLG)',
    'TKJ' => 'Teknik Komputer dan Jaringan (TKJ)',
    'DKV' => 'Desain Komunikasi Visual (DKV)',
    'AKL' => 'Akuntansi dan Keuangan Lembaga (AKL)',
    'MPLB' => 'Manajemen Perkantoran dan Layanan Bisnis (MPLB)',
    'TKR' => 'Teknik Kendaraan Ringan (TKR)'
];

// Fungsi untuk mendapatkan daftar jurusan
function getJurusanList() {
    global $jurusan_list;
    return $jurusan_list;
}

// Fungsi untuk mendapatkan nama jurusan berdasarkan kode
function getNamaJurusan($kode) {
    global $jurusan_list;
    return isset($jurusan_list[$kode]) ? $jurusan_list[$kode] : $kode;
}

// Fungsi untuk menambah jurusan baru
function tambahJurusan($kode, $nama) {
    global $jurusan_list;
    $jurusan_list[$kode] = $nama;
}

// Fungsi untuk menghapus jurusan
function hapusJurusan($kode) {
    global $jurusan_list;
    if (isset($jurusan_list[$kode])) {
        unset($jurusan_list[$kode]);
        return true;
    }
    return false;
}
?>