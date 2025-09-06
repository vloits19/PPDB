<?php
// Installer script to reset and set up the database.
// DELETE THIS FILE AFTER RUNNING IT!

header('Content-Type: text/plain');

include 'config.php'; // For $conn

echo "Starting database setup for 'ppdb2'...\n\n";

// 1. Drop all existing tables to ensure a clean slate
$conn->query('SET foreign_key_checks = 0');
if ($result = $conn->query("SHOW TABLES")) {
    echo "Dropping existing tables...\n";
    while($row = $result->fetch_array(MYSQLI_NUM)) {
        $tableName = $row[0];
        echo "- Dropping table: $tableName\n";
        $conn->query("DROP TABLE IF EXISTS `$tableName`");
    }
}
$conn->query('SET foreign_key_checks = 1');
echo "All old tables dropped.\n\n";


// 2. SQL to create new tables and insert data
$sql = "
CREATE TABLE `admin` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `level` enum('admin','superadmin') NOT NULL DEFAULT 'admin',
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `admin` (`id`, `username`, `nama_lengkap`, `password`, `level`) VALUES
(1, 'superadmin', 'Super Administrator', '$2y$10$gL.o2s1X9gJ5kG0.sS9L5uF8v.2b5Y3a1E6c4H9f8G7i0J1k2L3m', 'superadmin');

CREATE TABLE `pendaftar` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tahun_ajaran_id` int(11) NOT NULL,
  `no_pendaftaran` varchar(20) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL,
  `nisn` varchar(10) NOT NULL,
  `nik` varchar(16) NOT NULL,
  `tempat_lahir` varchar(50) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `alamat` text NOT NULL,
  `asal_sekolah` varchar(100) NOT NULL,
  `no_hp_siswa` varchar(15) NOT NULL,
  `jurusan` varchar(50) NOT NULL,
  `nilai_rata` decimal(5,2) NOT NULL,
  `nama_ayah` varchar(100) NOT NULL,
  `nama_ibu` varchar(100) NOT NULL,
  `no_hp_ortu` varchar(15) NOT NULL,
  `foto` varchar(255) NOT NULL,
  `ijazah` varchar(255) DEFAULT NULL,
  `status` enum('pending','diverifikasi','diterima','ditolak') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `no_pendaftaran` (`no_pendaftaran`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `pengumuman` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `judul` varchar(255) NOT NULL,
  `isi` text NOT NULL,
  `tanggal` date NOT NULL,
  `admin_id` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `tahun_ajaran` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tahun` varchar(9) NOT NULL,
  `status` enum('aktif','nonaktif') NOT NULL DEFAULT 'nonaktif',
  PRIMARY KEY (`id`),
  UNIQUE KEY `tahun` (`tahun`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `tahun_ajaran` (`id`, `tahun`, `status`) VALUES
(1, '2025/2026', 'aktif');
";

// 3. Execute the multi-query
echo "Creating new tables and inserting default data...\n";
if ($conn->multi_query($sql)) {
    do {
        // Store first result set
        if ($result = $conn->store_result()) {
            $result->free();
        }
    } while ($conn->next_result());
    echo "Tables created and data inserted successfully.\n\n";
} else {
    echo "Error during multi_query: " . $conn->error . "\n\n";
}

$conn->close();

echo "====================================================\n";
echo "SETUP COMPLETE!\n";
echo "====================================================\n\n";
echo "You can now login with:\n";
echo "Username: superadmin\n";
echo "Password: superadmin\n\n";
echo "IMPORTANT: For security, please DELETE THIS FILE (install.php) NOW!\n";

?>