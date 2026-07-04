-- ============================================================
--  UPDATE FITUR BARU — RS GRIN MEDIKA
--  Jalankan file ini di phpMyAdmin (tab Import / SQL) pada
--  database db_rs yang SUDAH ADA, jika tidak ingin mengulang
--  import schema.sql dari awal (supaya data lama tidak hilang).
--
--  Fitur baru:
--  1. Tabel `surat`         -> Surat Rujukan / Keterangan Sakit / Sehat
--  2. Tabel `video_edukasi` -> Video edukasi kesehatan (YouTube)
-- ============================================================

USE `db_rs`;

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

-- Contoh data video edukasi (boleh dihapus/diganti lewat menu admin)
INSERT INTO `video_edukasi` (`judul`, `deskripsi`, `youtube_id`, `kategori`)
SELECT * FROM (SELECT
  'Pentingnya Cuci Tangan Pakai Sabun' AS judul,
  'Edukasi langkah cuci tangan yang benar untuk mencegah penyakit menular.' AS deskripsi,
  'IisgnbMfKvI' AS youtube_id,
  'Pencegahan Penyakit' AS kategori
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM `video_edukasi` WHERE youtube_id = 'IisgnbMfKvI');

-- ============================================================
-- SELESAI ✅  Tabel `surat` dan `video_edukasi` siap digunakan.
-- ============================================================
