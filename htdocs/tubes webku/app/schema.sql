-- ============================================================
--  RS GRIN MEDIKA — Database Schema
--  Database : db_rs
--  MySQL 5.7+ / MariaDB
--
--  CARA IMPORT KE phpMyAdmin:
--  1. Buka phpMyAdmin
--  2. Klik tab "Import"
--  3. Pilih file schema.sql ini
--  4. Klik tombol "Go" / "Impor"
--  5. Database db_rs otomatis terbuat ✅
--
--  Setelah import → daftar akun baru lewat halaman register.php
--  Tidak ada password default — semua akun dibuat sendiri oleh user
-- ============================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+07:00";

-- ============================================================
-- BUAT DATABASE
-- ============================================================
CREATE DATABASE IF NOT EXISTS `db_rs`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `db_rs`;

-- ============================================================
-- Hapus tabel lama jika ada (urutan penting karena foreign key)
-- ============================================================
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `antrian`;
DROP TABLE IF EXISTS `pemeriksaan`;
DROP TABLE IF EXISTS `dokter`;
DROP TABLE IF EXISTS `pasien`;
DROP TABLE IF EXISTS `users`;
SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================
-- Tabel: users
-- Semua akun login: admin, dokter, pasien
-- ============================================================
CREATE TABLE `users` (
  `id`         INT(11)      NOT NULL AUTO_INCREMENT,
  `nama`       VARCHAR(100) NOT NULL,
  `username`   VARCHAR(50)  NOT NULL,
  `password`   VARCHAR(255) NOT NULL COMMENT 'Disimpan dengan password_hash() PHP',
  `role`       ENUM('admin','dokter','pasien') NOT NULL DEFAULT 'pasien',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Tabel akun login semua pengguna';

-- ============================================================
-- Tabel: pasien
-- ============================================================
CREATE TABLE `pasien` (
  `id_pasien`     INT(11)      NOT NULL AUTO_INCREMENT,
  `user_id`       INT(11)      DEFAULT NULL COMMENT 'Link ke tabel users (opsional)',
  `nik`           VARCHAR(20)  NOT NULL,
  `nama`          VARCHAR(100) NOT NULL,
  `jenis_kelamin` ENUM('Laki-laki','Perempuan') NOT NULL DEFAULT 'Laki-laki',
  `no_hp`         VARCHAR(20)  DEFAULT NULL,
  `created_at`    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_pasien`),
  KEY `idx_user_id` (`user_id`),
  CONSTRAINT `fk_pasien_user`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Tabel: dokter
-- ============================================================
CREATE TABLE `dokter` (
  `id_dokter`   INT(11)      NOT NULL AUTO_INCREMENT,
  `user_id`     INT(11)      NOT NULL COMMENT 'Wajib terhubung ke users',
  `kode_dokter` VARCHAR(20)  NOT NULL,
  `spesialis`   VARCHAR(100) DEFAULT NULL,
  `no_hp`       VARCHAR(20)  DEFAULT NULL,
  `created_at`  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_dokter`),
  UNIQUE KEY `uq_kode_dokter` (`kode_dokter`),
  KEY `idx_user_id` (`user_id`),
  CONSTRAINT `fk_dokter_user`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Tabel: pemeriksaan (rekam medis)
-- ============================================================
CREATE TABLE `pemeriksaan` (
  `id_periksa`  INT(11)   NOT NULL AUTO_INCREMENT,
  `pasien_id`   INT(11)   NOT NULL,
  `dokter_id`   INT(11)   NOT NULL,
  `tanggal`     DATE      NOT NULL,
  `keluhan`     TEXT      DEFAULT NULL,
  `diagnosa`    TEXT      DEFAULT NULL,
  `tindakan`    TEXT      DEFAULT NULL,
  `resep`       TEXT      DEFAULT NULL,
  `created_at`  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_periksa`),
  KEY `idx_pasien` (`pasien_id`),
  KEY `idx_dokter` (`dokter_id`),
  CONSTRAINT `fk_periksa_pasien`
    FOREIGN KEY (`pasien_id`) REFERENCES `pasien` (`id_pasien`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_periksa_dokter`
    FOREIGN KEY (`dokter_id`) REFERENCES `dokter` (`id_dokter`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Tabel: antrian
-- Nomor antrian pasien untuk periksa ke dokter tertentu.
-- Nomor antrian di-reset per dokter, per hari.
-- ============================================================
CREATE TABLE `antrian` (
  `id_antrian`    INT(11)   NOT NULL AUTO_INCREMENT,
  `pasien_id`     INT(11)   NOT NULL,
  `dokter_id`     INT(11)   NOT NULL,
  `nomor_antrian` INT(11)   NOT NULL,
  `tanggal`       DATE      NOT NULL,
  `keluhan`       VARCHAR(255) DEFAULT NULL,
  `status`        ENUM('menunggu','dipanggil','selesai','batal') NOT NULL DEFAULT 'menunggu',
  `created_at`    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_antrian`),
  KEY `idx_pasien` (`pasien_id`),
  KEY `idx_dokter_tanggal` (`dokter_id`, `tanggal`),
  CONSTRAINT `fk_antrian_pasien`
    FOREIGN KEY (`pasien_id`) REFERENCES `pasien` (`id_pasien`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_antrian_dokter`
    FOREIGN KEY (`dokter_id`) REFERENCES `dokter` (`id_dokter`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Antrian periksa pasien ke dokter, per hari';

-- ============================================================
-- TIDAK ADA DATA DEFAULT / SEED
-- Semua akun dibuat langsung oleh user lewat halaman:
--   auth/register.php  → isi Nama, Username, Password, Role
--   Klik "Daftar Sekarang" → data masuk ke tabel users
--   Langsung bisa login di auth/login.php
--
-- Alur lengkap:
--   1. Buka register.php
--   2. Isi nama, username, password, pilih role (admin/dokter/pasien)
--   3. Submit → data tersimpan ke db_rs.users
--   4. Login dengan username & password yang baru dibuat
-- ============================================================

-- ============================================================
-- Tabel: surat
-- Surat Rujukan / Surat Keterangan Sakit / Surat Keterangan Sehat
-- dibuat oleh dokter untuk pasien
-- ============================================================
CREATE TABLE IF NOT EXISTS `surat` (
  `id_surat`       INT(11)      NOT NULL AUTO_INCREMENT,
  `nomor_surat`    VARCHAR(50)  NOT NULL,
  `jenis`          ENUM('rujukan','sakit','sehat') NOT NULL DEFAULT 'rujukan',
  `pasien_id`      INT(11)      NOT NULL,
  `dokter_id`      INT(11)      NOT NULL,
  `tujuan`         VARCHAR(150) DEFAULT NULL COMMENT 'RS/dokter/spesialis tujuan (khusus surat rujukan)',
  `diagnosa`       TEXT         DEFAULT NULL,
  `catatan`        TEXT         DEFAULT NULL COMMENT 'Isi/keterangan tambahan surat',
  `lama_istirahat` INT(11)      DEFAULT NULL COMMENT 'Jumlah hari istirahat (khusus surat sakit)',
  `tanggal_surat`  DATE         NOT NULL,
  `created_at`     TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_surat`),
  KEY `idx_surat_pasien` (`pasien_id`),
  KEY `idx_surat_dokter` (`dokter_id`),
  CONSTRAINT `fk_surat_pasien`
    FOREIGN KEY (`pasien_id`) REFERENCES `pasien` (`id_pasien`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_surat_dokter`
    FOREIGN KEY (`dokter_id`) REFERENCES `dokter` (`id_dokter`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Surat rujukan / keterangan sakit / keterangan sehat';

-- ============================================================
-- Tabel: video_edukasi
-- Video edukasi kesehatan (embed YouTube) dikelola admin
-- ============================================================
CREATE TABLE IF NOT EXISTS `video_edukasi` (
  `id_video`    INT(11)      NOT NULL AUTO_INCREMENT,
  `judul`       VARCHAR(150) NOT NULL,
  `deskripsi`   TEXT         DEFAULT NULL,
  `youtube_id`  VARCHAR(30)  NOT NULL COMMENT 'ID video YouTube (contoh: dQw4w9WgXcQ)',
  `kategori`    VARCHAR(50)  NOT NULL DEFAULT 'Umum',
  `created_at`  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_video`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Video edukasi kesehatan dari YouTube';

COMMIT;

-- ============================================================
-- SELESAI ✅
-- Struktur tabel siap digunakan.
-- Tidak ada password hardcoded — semua user daftar sendiri.
-- ============================================================
