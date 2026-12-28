-- ============================================================================
-- Milestone About Us: tukar foto 2015 & 2017.
--   * 2015  -> pakai foto yang SEKARANG ada di 2017 (apa pun nama filenya).
--   * 2017  -> foto baru "Joint Planning Session / BUMA" (file terlampir).
-- Langkah:
--   1) Upload file  milestone-2017-jps.jpg  ke  <site-root>/uploads/about/
--   2) Jalankan SQL ini di phpMyAdmin (tab SQL).
-- Idempotent (nama file 2017 baru dibuat beda agar tak menimpa foto 2015 lama).
-- ============================================================================
SET NAMES utf8mb4;

-- Simpan dulu gambar 2017 saat ini, lalu pasang ke 2015.
SET @img2017 := (SELECT `gambar` FROM `about_items`
                 WHERE `seksi`='milestone' AND `tahun`='2017'
                 ORDER BY `urutan`, `id` LIMIT 1);

UPDATE `about_items` SET `gambar` = @img2017
  WHERE `seksi`='milestone' AND `tahun`='2015';

-- 2017 pakai foto baru.
UPDATE `about_items` SET `gambar` = 'about/milestone-2017-jps.jpg'
  WHERE `seksi`='milestone' AND `tahun`='2017';

-- Cek hasil:
-- SELECT tahun, gambar FROM about_items WHERE seksi='milestone' ORDER BY urutan, id;
