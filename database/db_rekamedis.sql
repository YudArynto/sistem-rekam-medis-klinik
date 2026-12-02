-- Database dummy untuk portofolio Sistem Rekam Medis Klinik
-- Semua data di bawah ini fiktif. Password semua akun: 12345

CREATE DATABASE IF NOT EXISTS `db_rekamedis` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `db_rekamedis`;

DROP TABLE IF EXISTS `tbl_rekamedis`, `tbl_pasien`, `tbl_obat`, `tabel_user`;

CREATE TABLE `tabel_user` (
  `user_id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(30) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `jabatan` enum('1','2','3') NOT NULL COMMENT '1=Administrator, 2=Petugas, 3=Dokter',
  `alamat` varchar(100) NOT NULL,
  `gambar` varchar(100) NOT NULL,
  PRIMARY KEY (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `tbl_obat` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `kegunaan` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `tbl_pasien` (
  `id` varchar(20) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `tgl_lahir` date NOT NULL,
  `jenis_kelamin` enum('P','W') NOT NULL COMMENT 'P=Pria, W=Wanita',
  `telepon` varchar(15) NOT NULL,
  `alamat` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `tbl_rekamedis` (
  `no_rm` varchar(15) NOT NULL,
  `tgl_rm` date NOT NULL,
  `id_pasien` varchar(20) NOT NULL,
  `keluhan` text NOT NULL,
  `id_dokter` int(11) NOT NULL,
  `diagnosa` text NOT NULL,
  `obat` text NOT NULL,
  PRIMARY KEY (`no_rm`),
  KEY `id_pasien` (`id_pasien`),
  KEY `id_dokter` (`id_dokter`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `tabel_user` (`user_id`, `username`, `fullname`, `password`, `jabatan`, `alamat`, `gambar`) VALUES
(1, 'admin',   'Administrator Klinik', '$2y$10$2E8fIlTmKVJN56A0LpewMuEW3uFiH18ss45J4E53Fct74Ztn8mf8K', '1', 'Semarang',   'user.png'),
(2, 'petugas', 'Rina Petugas',         '$2y$10$2E8fIlTmKVJN56A0LpewMuEW3uFiH18ss45J4E53Fct74Ztn8mf8K', '2', 'Semarang',   'user.png'),
(3, 'dokter',  'dr. Budi Santoso',     '$2y$10$2E8fIlTmKVJN56A0LpewMuEW3uFiH18ss45J4E53Fct74Ztn8mf8K', '3', 'Pekalongan', 'user.png'),
(4, 'dokter2', 'dr. Sari Lestari',     '$2y$10$2E8fIlTmKVJN56A0LpewMuEW3uFiH18ss45J4E53Fct74Ztn8mf8K', '3', 'Kendal',     'user.png');

INSERT INTO `tbl_obat` (`id`, `nama`, `kegunaan`) VALUES
(1, 'Parasetamol', 'Menurunkan demam dan meredakan nyeri'),
(2, 'Amoksisilin', 'Antibiotik untuk infeksi bakteri'),
(3, 'Cetirizine',  'Meredakan gejala alergi'),
(4, 'Antasida',    'Meredakan maag dan asam lambung'),
(5, 'Oralit',      'Mengganti cairan tubuh saat diare');

INSERT INTO `tbl_pasien` (`id`, `nama`, `tgl_lahir`, `jenis_kelamin`, `telepon`, `alamat`) VALUES
('260105080000', 'Andi Pratama',   '1990-03-12', 'P', '081200000001', 'Jl. Contoh No. 1, Semarang'),
('260110081500', 'Siti Aminah',    '1985-07-21', 'W', '081200000002', 'Jl. Contoh No. 2, Semarang'),
('260203090000', 'Joko Susilo',    '1978-11-02', 'P', '081200000003', 'Jl. Contoh No. 3, Kendal'),
('260315093000', 'Dewi Anggraini', '2001-01-30', 'W', '081200000004', 'Jl. Contoh No. 4, Pekalongan'),
('260420100000', 'Rudi Hartono',   '1995-09-09', 'P', '081200000005', 'Jl. Contoh No. 5, Demak');

INSERT INTO `tbl_rekamedis` (`no_rm`, `tgl_rm`, `id_pasien`, `keluhan`, `id_dokter`, `diagnosa`, `obat`) VALUES
('RM-001-050126', '2026-01-05', '260105080000', 'Demam dan badan lemas',      3, 'Demam',            'Parasetamol'),
('RM-002-100126', '2026-01-10', '260110081500', 'Bersin dan gatal di kulit',  3, 'Alergi',           'Cetirizine'),
('RM-003-030226', '2026-02-03', '260203090000', 'Nyeri ulu hati',             4, 'Maag',             'Antasida'),
('RM-004-150326', '2026-03-15', '260315093000', 'Sakit tenggorokan, demam',   3, 'Faringitis',       'Amoksisilin, Parasetamol'),
('RM-005-200426', '2026-04-20', '260420100000', 'Diare sejak kemarin',        4, 'Gastroenteritis',  'Oralit'),
('RM-006-120526', '2026-05-12', '260105080000', 'Batuk dan pilek',            3, 'ISPA ringan',      'Parasetamol, Cetirizine'),
('RM-007-080726', '2026-07-08', '260110081500', 'Perut perih setelah makan',  4, 'Maag',             'Antasida');
