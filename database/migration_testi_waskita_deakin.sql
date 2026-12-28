-- =============================================================================
-- Add two client testimonials to the home "What they say" slider:
--   1) PT Waskita Karya (Persero) Tbk   (Indonesian quote)
--   2) Deakin University Lancaster University Indonesia / DLI  (English quote)
--
-- Both are text cards; the building photo goes in bg_image (right-side media
-- panel). Low `urutan` keeps them within the home LIMIT 8 so they are visible.
-- Re-runnable: each row only inserts when its company is not already present.
--
-- Image files to upload first (see delivery notes):
--   uploads/klien/testi-waskita-hq.webp
--   uploads/klien/testi-deakin-dli.webp
-- =============================================================================
SET NAMES utf8mb4;

-- Ensure the media column exists. The home testimonial slider renders $t['bg_image']
-- as the right-side photo panel; some testimonial tables predate that column, so add it
-- when missing (MariaDB supports IF NOT EXISTS). No-op where it already exists.
ALTER TABLE `testimonial` ADD COLUMN IF NOT EXISTS `bg_image` VARCHAR(255) NULL AFTER `foto`;

-- 1) PT Waskita Karya (Persero) Tbk -------------------------------------------
INSERT INTO `testimonial`
  (`nama`,`slug`,`jabatan`,`perusahaan`,`isi`,`detail`,`rating`,`tipe`,
   `bg_image`,`urutan`,`is_active`)
SELECT
  'PT Waskita Karya (Persero) Tbk','pt-waskita-karya','','',
  'Adopsi cloud dan otomasi data berjalan sesuai peta jalan. Eksekusi rapi, komunikasi transparan, dan hasilnya langsung terasa pada kecepatan rilis layanan kami.',
  '<p>Adopsi cloud dan otomasi data berjalan sesuai peta jalan. Eksekusi rapi, komunikasi transparan, dan hasilnya langsung terasa pada kecepatan rilis layanan kami.</p>',
  5,'text','klien/testi-waskita-hq.webp',-20,1
FROM DUAL
WHERE NOT EXISTS (
  SELECT 1 FROM `testimonial` WHERE `nama` = 'PT Waskita Karya (Persero) Tbk'
);

-- 2) Deakin University Lancaster University Indonesia (DLI) --------------------
INSERT INTO `testimonial`
  (`nama`,`slug`,`jabatan`,`perusahaan`,`isi`,`detail`,`rating`,`tipe`,
   `bg_image`,`urutan`,`is_active`)
SELECT
  'Deakin University Lancaster University Indonesia (DLI)','deakin-lancaster-university-indonesia','','',
  'PT Sapta Tunas Teknologi have been responsive and professional, helping ensure efficient procurement processes and responsive after-sales support when required.',
  '<p>PT Sapta Tunas Teknologi have been responsive and professional, helping ensure efficient procurement processes and responsive after-sales support when required.</p>',
  5,'text','klien/testi-deakin-dli.webp',-19,1
FROM DUAL
WHERE NOT EXISTS (
  SELECT 1 FROM `testimonial` WHERE `nama` = 'Deakin University Lancaster University Indonesia (DLI)'
);
