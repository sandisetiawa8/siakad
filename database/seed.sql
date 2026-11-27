-- =============================================================================
-- SIAKAD — Data Awal (seed)
-- Jalankan SETELAH database/schema.sql
--
--   mysql -u root < database/schema.sql
--   mysql -u root < database/seed.sql
--
-- Login default:  username: admin   password: admin123
-- (Segera ganti password setelah instalasi.)
-- =============================================================================

USE `db_sekolah`;

-- -----------------------------------------------------------------------------
-- Administrator
-- -----------------------------------------------------------------------------
INSERT IGNORE INTO `users` (`id`, `nama`, `username`, `password`, `role`, `is_active`) VALUES
(1, 'Administrator Sekolah', 'admin', '$2y$10$w/l4BX3jjeLMu3l9ff.XNeicJhxijGdreT2ihCfdkSosjmSFKk8ha', 'admin', 1);

-- -----------------------------------------------------------------------------
-- Guru
-- -----------------------------------------------------------------------------
INSERT IGNORE INTO `guru`
(`id`, `nip`, `nama`, `jenis_kelamin`, `tanggal_lahir`, `no_hp`, `email`, `alamat`, `status`) VALUES
(1, '197501012000031001', 'Drs. Ahmad Fauzi, M.Pd.',   'L', '1975-01-01', '081234567801', 'ahmad.fauzi@sekolah.sch.id',  'Jl. Melati No. 10, Nusantara', 'aktif'),
(2, '198203152006042002', 'Siti Nurhaliza, S.Pd.',     'P', '1982-03-15', '081234567802', 'siti.nurhaliza@sekolah.sch.id', 'Jl. Anggrek No. 21, Nusantara', 'aktif'),
(3, '197911202003121003', 'Budi Santoso, S.Pd.',       'L', '1979-11-20', '081234567803', 'budi.santoso@sekolah.sch.id',  'Jl. Kenanga No. 5, Nusantara', 'aktif'),
(4, '198507072010011004', 'Rina Wulandari, S.Si.',     'P', '1985-07-07', '081234567804', 'rina.wulandari@sekolah.sch.id', 'Jl. Mawar No. 8, Nusantara', 'aktif'),
(5, '198812252012022005', 'Dewi Lestari, S.Pd.',       'P', '1988-12-25', '081234567805', 'dewi.lestari@sekolah.sch.id',  'Jl. Dahlia No. 12, Nusantara', 'aktif'),
(6, '198104182005011006', 'Agus Setiawan, M.Pd.',      'L', '1981-04-18', '081234567806', 'agus.setiawan@sekolah.sch.id', 'Jl. Cempaka No. 3, Nusantara', 'aktif'),
(7, '199002102014031007', 'Maya Sari, S.E.',           'P', '1990-02-10', '081234567807', 'maya.sari@sekolah.sch.id',     'Jl. Flamboyan No. 17, Nusantara', 'aktif'),
(8, '198609302011011008', 'Hendra Gunawan, S.Sn.',     'L', '1986-09-30', '081234567808', 'hendra.gunawan@sekolah.sch.id','Jl. Teratai No. 9, Nusantara', 'aktif');

-- -----------------------------------------------------------------------------
-- Kelas
-- -----------------------------------------------------------------------------
INSERT IGNORE INTO `kelas`
(`id`, `nama_kelas`, `tingkat`, `jurusan`, `wali_kelas_id`, `tahun_ajaran`) VALUES
(1, 'X IPA 1',   'X',   'IPA', 1, '2025/2026'),
(2, 'X IPA 2',   'X',   'IPA', 2, '2025/2026'),
(3, 'XI IPA 1',  'XI',  'IPA', 3, '2025/2026'),
(4, 'XI IPS 1',  'XI',  'IPS', 4, '2025/2026'),
(5, 'XII IPA 1', 'XII', 'IPA', 5, '2025/2026'),
(6, 'XII IPS 1', 'XII', 'IPS', 6, '2025/2026');

-- -----------------------------------------------------------------------------
-- Mata Pelajaran
-- -----------------------------------------------------------------------------
INSERT IGNORE INTO `mapel` (`id`, `kode`, `nama_mapel`, `kelompok`, `kkm`, `guru_id`) VALUES
(1, 'MTK', 'Matematika',        'MIPA',         75, 1),
(2, 'BIN', 'Bahasa Indonesia',  'Umum',         75, 2),
(3, 'BIG', 'Bahasa Inggris',    'Umum',         75, 3),
(4, 'FIS', 'Fisika',            'MIPA',         75, 4),
(5, 'KIM', 'Kimia',             'MIPA',         75, 5),
(6, 'BIO', 'Biologi',           'MIPA',         75, 6),
(7, 'EKO', 'Ekonomi',           'IPS',          75, 7),
(8, 'SBD', 'Seni Budaya',       'Muatan Lokal', 75, 8);

-- -----------------------------------------------------------------------------
-- Siswa (5 siswa per kelas)
-- -----------------------------------------------------------------------------
INSERT IGNORE INTO `siswa`
(`id`, `nis`, `nisn`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `alamat`, `no_hp`, `email`, `kelas_id`, `tahun_masuk`, `status`) VALUES
(1,  '2025001', '0071234501', 'Aditya Pratama',      'L', 'Jakarta',   '2009-01-12', 'Jl. Merdeka No. 1',    '081300000001', 'aditya.pratama@student.sch.id',  1, 2025, 'aktif'),
(2,  '2025002', '0071234502', 'Bunga Citra Lestari', 'P', 'Bandung',   '2009-02-20', 'Jl. Sudirman No. 2',   '081300000002', 'bunga.citra@student.sch.id',     1, 2025, 'aktif'),
(3,  '2025003', '0071234503', 'Candra Wijaya',       'L', 'Surabaya',  '2009-03-05', 'Jl. Diponegoro No. 3','081300000003', 'candra.wijaya@student.sch.id',   1, 2025, 'aktif'),
(4,  '2025004', '0071234504', 'Dinda Ayu Safitri',   'P', 'Yogyakarta','2009-04-17', 'Jl. Malioboro No. 4',  '081300000004', 'dinda.ayu@student.sch.id',       1, 2025, 'aktif'),
(5,  '2025005', '0071234505', 'Eko Prasetyo',        'L', 'Semarang',  '2009-05-09', 'Jl. Pandanaran No. 5', '081300000005', 'eko.prasetyo@student.sch.id',    1, 2025, 'aktif'),
(6,  '2025006', '0071234506', 'Fitri Handayani',     'P', 'Malang',    '2009-06-21', 'Jl. Ijen No. 6',       '081300000006', 'fitri.handayani@student.sch.id', 2, 2025, 'aktif'),
(7,  '2025007', '0071234507', 'Gilang Ramadhan',     'L', 'Medan',     '2009-07-14', 'Jl. Gatot Subroto No. 7','081300000007','gilang.ramadhan@student.sch.id', 2, 2025, 'aktif'),
(8,  '2025008', '0071234508', 'Hana Permata Sari',   'P', 'Palembang', '2009-08-30', 'Jl. Sudirman No. 8',   '081300000008', 'hana.permata@student.sch.id',    2, 2025, 'aktif'),
(9,  '2025009', '0071234509', 'Irfan Hakim',         'L', 'Makassar',  '2009-09-11', 'Jl. Ahmad Yani No. 9', '081300000009', 'irfan.hakim@student.sch.id',     2, 2025, 'aktif'),
(10, '2025010', '0071234510', 'Jihan Aulia',         'P', 'Bogor',     '2009-10-03', 'Jl. Pajajaran No. 10', '081300000010', 'jihan.aulia@student.sch.id',     2, 2025, 'aktif'),
(11, '2024001', '0061234511', 'Krisna Bayu',         'L', 'Denpasar',  '2008-01-19', 'Jl. Sunset Road No. 11','081300000011','krisna.bayu@student.sch.id',     3, 2024, 'aktif'),
(12, '2024002', '0061234512', 'Lintang Maharani',    'P', 'Solo',      '2008-02-27', 'Jl. Slamet Riyadi No. 12','081300000012','lintang.maharani@student.sch.id',3, 2024, 'aktif'),
(13, '2024003', '0061234513', 'Muhammad Rizky',      'L', 'Padang',    '2008-03-08', 'Jl. Imam Bonjol No. 13','081300000013','muhammad.rizky@student.sch.id',  3, 2024, 'aktif'),
(14, '2024004', '0061234514', 'Nadia Putri',         'P', 'Pekanbaru', '2008-04-22', 'Jl. Jend. Sudirman No. 14','081300000014','nadia.putri@student.sch.id',   3, 2024, 'aktif'),
(15, '2024005', '0061234515', 'Oscar Firmansyah',    'L', 'Batam',     '2008-05-16', 'Jl. Engku Putri No. 15','081300000015','oscar.firmansyah@student.sch.id',3, 2024, 'aktif'),
(16, '2024006', '0061234516', 'Putri Amelia',        'P', 'Bandar Lampung','2008-06-04','Jl. Kartini No. 16', '081300000016', 'putri.amelia@student.sch.id',    4, 2024, 'aktif'),
(17, '2024007', '0061234517', 'Qori Ramadhani',      'L', 'Banjarmasin','2008-07-18','Jl. Lambung Mangkurat No. 17','081300000017','qori.ramadhani@student.sch.id',4, 2024, 'aktif'),
(18, '2024008', '0061234518', 'Rani Kusuma',         'P', 'Pontianak', '2008-08-25', 'Jl. Gajah Mada No. 18','081300000018', 'rani.kusuma@student.sch.id',     4, 2024, 'aktif'),
(19, '2024009', '0061234519', 'Satria Nugraha',      'L', 'Manado',    '2008-09-07', 'Jl. Sam Ratulangi No. 19','081300000019','satria.nugraha@student.sch.id',4, 2024, 'aktif'),
(20, '2024010', '0061234520', 'Tika Aprilia',        'P', 'Mataram',   '2008-10-29', 'Jl. Pejanggik No. 20', '081300000020', 'tika.aprilia@student.sch.id',    4, 2024, 'aktif'),
(21, '2023001', '0051234521', 'Umar Faruq',          'L', 'Aceh',      '2007-01-15', 'Jl. Tgk. Chik Di Tiro No. 21','081300000021','umar.faruq@student.sch.id',  5, 2023, 'aktif'),
(22, '2023002', '0051234522', 'Vina Oktaviani',      'P', 'Lampung',   '2007-02-26', 'Jl. Wolter Monginsidi No. 22','081300000022','vina.oktaviani@student.sch.id',5, 2023, 'aktif'),
(23, '2023003', '0051234523', 'Wahyu Hidayat',       'L', 'Cirebon',   '2007-03-13', 'Jl. Siliwangi No. 23', '081300000023', 'wahyu.hidayat@student.sch.id',   5, 2023, 'aktif'),
(24, '2023004', '0051234524', 'Xena Maharani',       'P', 'Tegal',     '2007-04-09', 'Jl. Pemuda No. 24',    '081300000024', 'xena.maharani@student.sch.id',   5, 2023, 'aktif'),
(25, '2023005', '0051234525', 'Yoga Pratama',        'L', 'Purwokerto','2007-05-31', 'Jl. Jend. Sudirman No. 25','081300000025','yoga.pratama@student.sch.id', 5, 2023, 'aktif'),
(26, '2023006', '0051234526', 'Zahra Nabila',        'P', 'Cilacap',   '2007-06-12', 'Jl. A. Yani No. 26',   '081300000026', 'zahra.nabila@student.sch.id',    6, 2023, 'aktif'),
(27, '2023007', '0051234527', 'Arif Budiman',        'L', 'Kudus',     '2007-07-24', 'Jl. Sunan Muria No. 27','081300000027','arif.budiman@student.sch.id',    6, 2023, 'aktif'),
(28, '2023008', '0051234528', 'Bella Safira',        'P', 'Salatiga',  '2007-08-06', 'Jl. Diponegoro No. 28','081300000028', 'bella.safira@student.sch.id',    6, 2023, 'aktif'),
(29, '2023009', '0051234529', 'Cahyo Wibowo',        'L', 'Klaten',    '2007-09-19', 'Jl. Pemuda No. 29',    '081300000029', 'cahyo.wibowo@student.sch.id',    6, 2023, 'aktif'),
(30, '2023010', '0051234530', 'Dewi Anggraini',      'P', 'Magelang',  '2007-10-02', 'Jl. Tentara Pelajar No. 30','081300000030','dewi.anggraini@student.sch.id',6, 2023, 'aktif');

-- -----------------------------------------------------------------------------
-- Nilai contoh: seluruh siswa × mapel × jenis nilai × 2 semester
-- Nilai deterministik 70–95 agar grafik dan laporan terisi.
-- -----------------------------------------------------------------------------
INSERT IGNORE INTO `nilai`
(`siswa_id`, `mapel_id`, `jenis_nilai`, `nilai`, `semester`, `tahun_ajaran`, `keterangan`)
SELECT
    s.`id`,
    m.`id`,
    j.`jenis`,
    ROUND(
        70 + MOD(
            s.`id` * 7 + m.`id` * 3
            + (CASE sem.`semester` WHEN 'Ganjil' THEN 0 ELSE 4 END)
            + (CASE j.`jenis` WHEN 'Tugas' THEN 0 WHEN 'UTS' THEN 3 ELSE 6 END),
            26
        ),
        2
    ) AS `nilai`,
    sem.`semester`,
    '2025/2026',
    NULL
FROM `siswa` s
CROSS JOIN `mapel` m
CROSS JOIN (
    SELECT 'Tugas' AS `jenis`
    UNION ALL SELECT 'UTS'
    UNION ALL SELECT 'UAS'
) j
CROSS JOIN (
    SELECT 'Ganjil' AS `semester`
    UNION ALL SELECT 'Genap'
) sem;
