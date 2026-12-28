-- ============================================================================
-- Rename "Manufacture & FMCG" -> "Manufacturing & FMCG"
-- (label menu Industry + kartu/judul halaman Industry + penyebutan testimoni).
-- Idempotent & target by slug/url. Jalankan di phpMyAdmin.
-- ============================================================================
SET NAMES utf8mb4;

-- 1) Label menu dropdown: Industry > Manufacture & FMCG
UPDATE `menus` SET `nama` = 'Manufacturing & FMCG'
  WHERE `url` = '/industri/manufacture';

-- 2) Kartu + judul (hero) halaman Industry
UPDATE `industri`
  SET `label` = 'Manufacturing & FMCG',
      `judul` = 'Manufacturing <b>& FMCG</b>'
  WHERE `slug` = 'manufacture';

-- 3) (opsional) penyebutan di testimoni home page
UPDATE `testimonial` SET `jabatan` = 'Manufacturing & FMCG'
  WHERE `jabatan` = 'Manufacture & FMCG';
