-- ============================================================
--  PERBAIKAN & TAMBAHAN VIDEO EDUKASI — RS GRIN MEDIKA
--  Jalankan file ini di phpMyAdmin (tab Import / SQL) pada
--  database db_rs yang sudah ada.
--
--  1. Memperbaiki video "Cuci Tangan" yang ID YouTube-nya salah
--     ketik (makanya muncul "Video tidak tersedia").
--  2. Menambahkan beberapa video edukasi kesehatan lain supaya
--     halaman Video Edukasi tidak kosong / hanya 1 video.
-- ============================================================

USE `db_rs`;

-- 1) Perbaiki ID video yang salah ketik (IisgnbMoS1U -> IisgnbMfKvI)
UPDATE `video_edukasi`
SET `youtube_id` = 'IisgnbMfKvI'
WHERE `youtube_id` = 'IisgnbMoS1U';

-- 2) Tambahan video edukasi kesehatan (aman untuk di-embed)
INSERT INTO `video_edukasi` (`judul`, `deskripsi`, `youtube_id`, `kategori`)
SELECT * FROM (SELECT
  '7 Langkah Cuci Tangan Sesuai Standar WHO & NHS' AS judul,
  'Panduan visual 7 langkah cuci tangan yang benar untuk mencegah penyebaran kuman dan virus.' AS deskripsi,
  'IvTgd4SwTkU' AS youtube_id,
  'Pencegahan Penyakit' AS kategori
) AS tmp WHERE NOT EXISTS (SELECT 1 FROM `video_edukasi` WHERE youtube_id = 'IvTgd4SwTkU');

INSERT INTO `video_edukasi` (`judul`, `deskripsi`, `youtube_id`, `kategori`)
SELECT * FROM (SELECT
  'Mengenal Pola Makan Sehat untuk Keluarga' AS judul,
  'Edukasi gizi seimbang: karbohidrat, protein, lemak, vitamin, dan mineral untuk tubuh yang sehat.' AS deskripsi,
  'a-084pqI05U' AS youtube_id,
  'Gizi & Nutrisi' AS kategori
) AS tmp WHERE NOT EXISTS (SELECT 1 FROM `video_edukasi` WHERE youtube_id = 'a-084pqI05U');

INSERT INTO `video_edukasi` (`judul`, `deskripsi`, `youtube_id`, `kategori`)
SELECT * FROM (SELECT
  'Pentingnya Menjaga Kesehatan Mental' AS judul,
  'Animasi edukasi tentang apa itu kesehatan mental dan mengapa semua orang perlu memperhatikannya.' AS deskripsi,
  'DxIDKZHW3-E' AS youtube_id,
  'Kesehatan Mental' AS kategori
) AS tmp WHERE NOT EXISTS (SELECT 1 FROM `video_edukasi` WHERE youtube_id = 'DxIDKZHW3-E');

INSERT INTO `video_edukasi` (`judul`, `deskripsi`, `youtube_id`, `kategori`)
SELECT * FROM (SELECT
  'WHO: Cara Cuci Tangan dengan Sabun dan Air' AS judul,
  'Demonstrasi resmi WHO tentang teknik mencuci tangan dengan sabun dan air yang benar dan efektif.' AS deskripsi,
  '3PmVJQUCm4E' AS youtube_id,
  'Pencegahan Penyakit' AS kategori
) AS tmp WHERE NOT EXISTS (SELECT 1 FROM `video_edukasi` WHERE youtube_id = '3PmVJQUCm4E');

INSERT INTO `video_edukasi` (`judul`, `deskripsi`, `youtube_id`, `kategori`)
SELECT * FROM (SELECT
  '6 Pelatihan Dasar Pertolongan Pertama pada Kecelakaan' AS judul,
  'Video edukasi dasar-dasar pertolongan pertama (P3K) yang perlu diketahui setiap orang.' AS deskripsi,
  '15wBdjtHMP0' AS youtube_id,
  'Pertolongan Pertama' AS kategori
) AS tmp WHERE NOT EXISTS (SELECT 1 FROM `video_edukasi` WHERE youtube_id = '15wBdjtHMP0');

INSERT INTO `video_edukasi` (`judul`, `deskripsi`, `youtube_id`, `kategori`)
SELECT * FROM (SELECT
  'Pola Makan Sehat untuk Dunia yang Lebih Sehat' AS judul,
  'Mengapa pola makan seimbang penting bagi tubuh, keluarga, dan lingkungan sekitar kita.' AS deskripsi,
  'XMcab1MFaLc' AS youtube_id,
  'Gizi & Nutrisi' AS kategori
) AS tmp WHERE NOT EXISTS (SELECT 1 FROM `video_edukasi` WHERE youtube_id = 'XMcab1MFaLc');

INSERT INTO `video_edukasi` (`judul`, `deskripsi`, `youtube_id`, `kategori`)
SELECT * FROM (SELECT
  'Peduli pada Kesehatan Mental Orang di Sekitar Kita' AS judul,
  'Pentingnya saling memperhatikan dan mengenali tanda-tanda seseorang sedang kesulitan secara mental.' AS deskripsi,
  'tX8TgVR33KM' AS youtube_id,
  'Kesehatan Mental' AS kategori
) AS tmp WHERE NOT EXISTS (SELECT 1 FROM `video_edukasi` WHERE youtube_id = 'tX8TgVR33KM');

-- ============================================================
-- SELESAI ✅  Video edukasi sudah diperbaiki dan ditambah.
-- Admin tetap bisa menambah/menghapus video lain lewat menu
-- Video Edukasi di panel Admin kapan saja.
-- ============================================================
