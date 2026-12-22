-- HANYA MEMBACA, tidak mengubah apa pun. Tempel di phpMyAdmin > tab SQL, lalu screenshot hasilnya.
SET NAMES utf8mb4;
SELECT '1. Nama ST di hero' AS cek, IF(COUNT(*)=0,'OK','BELUM') AS status, 'migration_fix_home_22des.sql' AS file_sql FROM hero_slides WHERE CONCAT_WS(' ',eyebrow,judul,subtitle,deskripsi) LIKE '%ST Vision%' OR CONCAT_WS(' ',eyebrow,judul,subtitle,deskripsi) LIKE '%ST Analytics%' OR CONCAT_WS(' ',eyebrow,judul,subtitle,deskripsi) LIKE '%ST Language%'
UNION ALL SELECT '2. Stat home tidak dobel', IF(SUM(konten='Projects')=1 AND SUM(konten='Years')=1,'OK','BELUM'), 'migration_fix_home_22des.sql' FROM (SELECT DISTINCT block_key,konten FROM content_blocks WHERE page_key='home' AND block_key REGEXP '^pf[1-6]_label$') x
UNION ALL SELECT '3. Our Capabilities (Solutions)', IF(SUM(detail LIKE '%Unified Data Lakehouse%')>=1,'OK','BELUM'), 'migration_fix_capabilities_full.sql' FROM solutions_section
UNION ALL SELECT '4. Logo partner Solutions', IF(SUM(gambar IN ('solutions/logos/f5-v4.png','solutions/logos/satu1-soc-v4.png','solutions/logos/satu1-ai-v4.png'))>=3,'OK','BELUM'), 'migration_solution_logos_ecosystem.sql' FROM solution_logos
UNION ALL SELECT '5. Foto milestone 2017', IF(SUM(gambar='about/milestone-2017-jps.jpg')>=1,'OK','BELUM'), 'migration_milestone_2015_2017.sql' FROM about_items
UNION ALL SELECT '6. Teks Why Us kartu 3', IF(SUM(konten LIKE 'Empowering business through%')=COUNT(*),'OK','BELUM'), 'migration_whyus_why3_sub.sql' FROM content_blocks WHERE page_key='home' AND block_key='why3_sub'
UNION ALL SELECT '7. Technical Credentials (About)', IF(COUNT(*)=0,'OK','BELUM'), 'migration_revisi_konten_dec.sql' FROM content_blocks WHERE page_key='about' AND block_key='certs_title' AND konten NOT LIKE '%Credentials%'
UNION ALL SELECT '8. Manufacturing & FMCG', IF(SUM(label='Manufacturing & FMCG')>=1,'OK','BELUM'), 'migration_rename_manufacturing.sql' FROM industri
UNION ALL SELECT '9. Testimoni Waskita + Deakin', IF(SUM(nama LIKE '%Waskita%')>=1 AND SUM(nama LIKE '%Deakin%')>=1,'OK','BELUM'), 'migration_testi_waskita_deakin.sql' FROM testimonial;
