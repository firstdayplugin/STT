-- ============================================================================
-- Why Us — ubah deskripsi kartu #3 ("Enterprise Solutions Mastery").
-- Baru: "Empowering business through integrated technology and enterprise solutions."
-- Idempotent. Jalankan di phpMyAdmin.
-- ============================================================================
SET NAMES utf8mb4;

UPDATE `content_blocks`
  SET `konten` = 'Empowering business through integrated technology and enterprise solutions.'
  WHERE `page_key` = 'home' AND `block_key` = 'why3_sub';
