CREATE DATABASE IF NOT EXISTS `service_hp_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `service_hp_db`;

-- Tabel users (analog dengan tabel users di SIAKAD)
CREATE TABLE `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `user` varchar(50) NOT NULL,
  `pass` varchar(255) NOT NULL,
  `role` enum('teknisi','pelanggan') NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Akun default:
-- teknisi1 / 12345  (MD5: 827ccb0eea8a706c4c34a16891f84e7b)
-- user1    / 12345  (MD5: 827ccb0eea8a706c4c34a16891f84e7b)
INSERT INTO `users` (`id`, `nama`, `user`, `pass`, `role`) VALUES
(1, 'Teknisi Utama', 'teknisi1', '827ccb0eea8a706c4c34a16891f84e7b', 'teknisi'),
(2, 'Pelanggan Demo', 'user1', '827ccb0eea8a706c4c34a16891f84e7b', 'pelanggan');

-- Tabel servis (menggantikan tabel pengumuman pada referensi)
CREATE TABLE `servis` (
  `id` int NOT NULL AUTO_INCREMENT,
  `kode_resi` varchar(30) NOT NULL,
  `user_pelanggan` varchar(50) NOT NULL,
  `nama_pelanggan` varchar(100) NOT NULL,
  `no_wa` varchar(20) NOT NULL,
  `tipe_hp` varchar(100) NOT NULL,
  `keluhan` text NOT NULL,
  `diagnosa` text,
  `biaya` int DEFAULT 0,
  `status` enum('Antrean','Pengecekan','Dikerjakan','Selesai') NOT NULL DEFAULT 'Antrean',
  `waktu_masuk` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `servis` (`kode_resi`, `user_pelanggan`, `nama_pelanggan`, `no_wa`, `tipe_hp`, `keluhan`, `diagnosa`, `biaya`, `status`, `waktu_masuk`) VALUES
('SRV-2026001', 'user1', 'Pelanggan Demo', '081234567890', 'iPhone 13 Pro', 'LCD bergaris hijau setelah jatuh', 'Ganti modul OLED + kalibrasi', 1450000, 'Dikerjakan', '2026-11-25 10:00:00');