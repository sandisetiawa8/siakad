-- =============================================================================
-- SIAKAD — Skema Database
-- MySQL / MariaDB (InnoDB, utf8mb4)
--
-- Jalankan:  mysql -u root < database/schema.sql
-- Catatan:   Skrip ini idempoten (CREATE ... IF NOT EXISTS) dan TIDAK menghapus
--            tabel/data yang sudah ada.
-- =============================================================================

CREATE DATABASE IF NOT EXISTS `db_sekolah`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `db_sekolah`;

-- -----------------------------------------------------------------------------
-- Pengguna aplikasi
-- -----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `users` (
    `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `nama`       VARCHAR(100) NOT NULL,
    `username`   VARCHAR(50)  NOT NULL,
    `password`   VARCHAR(255) NOT NULL,
    `role`       ENUM('admin','guru','operator') NOT NULL DEFAULT 'admin',
    `is_active`  TINYINT(1) NOT NULL DEFAULT 1,
    `last_login` DATETIME NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_users_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Data guru
-- -----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `guru` (
    `id`            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `nip`           VARCHAR(30)  NOT NULL,
    `nama`          VARCHAR(100) NOT NULL,
    `jenis_kelamin` ENUM('L','P') NOT NULL DEFAULT 'L',
    `tanggal_lahir` DATE NULL,
    `no_hp`         VARCHAR(20) NULL,
    `email`         VARCHAR(100) NULL,
    `alamat`        TEXT NULL,
    `status`        ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
    `created_at`    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_guru_nip` (`nip`),
    KEY `idx_guru_nama` (`nama`),
    KEY `idx_guru_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Data kelas
-- -----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `kelas` (
    `id`            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `nama_kelas`    VARCHAR(50) NOT NULL,
    `tingkat`       ENUM('X','XI','XII') NOT NULL,
    `jurusan`       VARCHAR(50) NULL,
    `wali_kelas_id` INT UNSIGNED NULL,
    `tahun_ajaran`  VARCHAR(9) NOT NULL,
    `created_at`    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_kelas_nama_tahun` (`nama_kelas`, `tahun_ajaran`),
    KEY `idx_kelas_tahun` (`tahun_ajaran`),
    KEY `idx_kelas_wali` (`wali_kelas_id`),
    CONSTRAINT `fk_kelas_wali` FOREIGN KEY (`wali_kelas_id`)
        REFERENCES `guru` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Data siswa
-- -----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `siswa` (
    `id`            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `nis`           VARCHAR(20)  NOT NULL,
    `nisn`          VARCHAR(20)  NULL,
    `nama`          VARCHAR(100) NOT NULL,
    `jenis_kelamin` ENUM('L','P') NOT NULL DEFAULT 'L',
    `tempat_lahir`  VARCHAR(100) NULL,
    `tanggal_lahir` DATE NULL,
    `alamat`        TEXT NULL,
    `no_hp`         VARCHAR(20) NULL,
    `email`         VARCHAR(100) NULL,
    `kelas_id`      INT UNSIGNED NULL,
    `tahun_masuk`   YEAR NULL,
    `status`        ENUM('aktif','lulus','pindah','nonaktif') NOT NULL DEFAULT 'aktif',
    `created_at`    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_siswa_nis` (`nis`),
    UNIQUE KEY `uq_siswa_nisn` (`nisn`),
    KEY `idx_siswa_nama` (`nama`),
    KEY `idx_siswa_kelas` (`kelas_id`),
    KEY `idx_siswa_status` (`status`),
    CONSTRAINT `fk_siswa_kelas` FOREIGN KEY (`kelas_id`)
        REFERENCES `kelas` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Data mata pelajaran
-- -----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `mapel` (
    `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `kode`       VARCHAR(20)  NOT NULL,
    `nama_mapel` VARCHAR(100) NOT NULL,
    `kelompok`   VARCHAR(50)  NOT NULL DEFAULT 'Umum',
    `kkm`        TINYINT UNSIGNED NOT NULL DEFAULT 75,
    `guru_id`    INT UNSIGNED NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_mapel_kode` (`kode`),
    KEY `idx_mapel_nama` (`nama_mapel`),
    KEY `idx_mapel_guru` (`guru_id`),
    CONSTRAINT `fk_mapel_guru` FOREIGN KEY (`guru_id`)
        REFERENCES `guru` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Data nilai
-- -----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `nilai` (
    `id`           INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `siswa_id`     INT UNSIGNED NOT NULL,
    `mapel_id`     INT UNSIGNED NOT NULL,
    `jenis_nilai`  ENUM('Tugas','UTS','UAS','Praktik') NOT NULL DEFAULT 'Tugas',
    `nilai`        DECIMAL(5,2) NOT NULL,
    `semester`     ENUM('Ganjil','Genap') NOT NULL DEFAULT 'Ganjil',
    `tahun_ajaran` VARCHAR(9) NOT NULL,
    `keterangan`   VARCHAR(255) NULL,
    `created_at`   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_nilai_unik` (`siswa_id`, `mapel_id`, `jenis_nilai`, `semester`, `tahun_ajaran`),
    KEY `idx_nilai_mapel` (`mapel_id`),
    KEY `idx_nilai_semester` (`semester`, `tahun_ajaran`),
    CONSTRAINT `fk_nilai_siswa` FOREIGN KEY (`siswa_id`)
        REFERENCES `siswa` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_nilai_mapel` FOREIGN KEY (`mapel_id`)
        REFERENCES `mapel` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
