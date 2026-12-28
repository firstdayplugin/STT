-- ============================================================================
-- FIX HOME 22 Des: (1) ST Analytics/Vision/Language -> AI Analytics / AI Vision /
-- Large Language Model, (2) 6 stat Portfolio tanpa duplikat + foto pasangannya.
-- Jalankan SATU KALI di phpMyAdmin (aman bila terulang). Menggantikan
-- migration_rename_products_ai.sql dan migration_stats_sync.sql.
-- ============================================================================
SET NAMES utf8mb4;

-- ===== 1) STAT PORTFOLIO (semua bahasa) =====
UPDATE content_blocks SET konten='10+', is_active=1 WHERE page_key='home' AND block_key='pf1_num';
INSERT INTO content_blocks (page_key,block_key,lang,block_label,block_type,konten,is_active)
SELECT 'home','pf1_num','id','Stat 1 - angka','text','10+',1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM content_blocks WHERE page_key='home' AND block_key='pf1_num' AND lang='id');
INSERT INTO content_blocks (page_key,block_key,lang,block_label,block_type,konten,is_active)
SELECT 'home','pf1_num','en','Stat 1 - angka','text','10+',1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM content_blocks WHERE page_key='home' AND block_key='pf1_num' AND lang='en');
UPDATE content_blocks SET konten='Years', is_active=1 WHERE page_key='home' AND block_key='pf1_label';
INSERT INTO content_blocks (page_key,block_key,lang,block_label,block_type,konten,is_active)
SELECT 'home','pf1_label','id','Stat 1 - label','text','Years',1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM content_blocks WHERE page_key='home' AND block_key='pf1_label' AND lang='id');
INSERT INTO content_blocks (page_key,block_key,lang,block_label,block_type,konten,is_active)
SELECT 'home','pf1_label','en','Stat 1 - label','text','Years',1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM content_blocks WHERE page_key='home' AND block_key='pf1_label' AND lang='en');
UPDATE content_blocks SET konten='Delivering enterprise technology solutions across Indonesia since 2015.', is_active=1 WHERE page_key='home' AND block_key='pf1_desc';
INSERT INTO content_blocks (page_key,block_key,lang,block_label,block_type,konten,is_active)
SELECT 'home','pf1_desc','id','Stat 1 - deskripsi','text','Delivering enterprise technology solutions across Indonesia since 2015.',1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM content_blocks WHERE page_key='home' AND block_key='pf1_desc' AND lang='id');
INSERT INTO content_blocks (page_key,block_key,lang,block_label,block_type,konten,is_active)
SELECT 'home','pf1_desc','en','Stat 1 - deskripsi','text','Delivering enterprise technology solutions across Indonesia since 2015.',1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM content_blocks WHERE page_key='home' AND block_key='pf1_desc' AND lang='en');
UPDATE content_blocks SET konten='~200', is_active=1 WHERE page_key='home' AND block_key='pf2_num';
INSERT INTO content_blocks (page_key,block_key,lang,block_label,block_type,konten,is_active)
SELECT 'home','pf2_num','id','Stat 2 - angka','text','~200',1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM content_blocks WHERE page_key='home' AND block_key='pf2_num' AND lang='id');
INSERT INTO content_blocks (page_key,block_key,lang,block_label,block_type,konten,is_active)
SELECT 'home','pf2_num','en','Stat 2 - angka','text','~200',1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM content_blocks WHERE page_key='home' AND block_key='pf2_num' AND lang='en');
UPDATE content_blocks SET konten='Professionals', is_active=1 WHERE page_key='home' AND block_key='pf2_label';
INSERT INTO content_blocks (page_key,block_key,lang,block_label,block_type,konten,is_active)
SELECT 'home','pf2_label','id','Stat 2 - label','text','Professionals',1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM content_blocks WHERE page_key='home' AND block_key='pf2_label' AND lang='id');
INSERT INTO content_blocks (page_key,block_key,lang,block_label,block_type,konten,is_active)
SELECT 'home','pf2_label','en','Stat 2 - label','text','Professionals',1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM content_blocks WHERE page_key='home' AND block_key='pf2_label' AND lang='en');
UPDATE content_blocks SET konten='Certified professionals and engineers behind every engagement.', is_active=1 WHERE page_key='home' AND block_key='pf2_desc';
INSERT INTO content_blocks (page_key,block_key,lang,block_label,block_type,konten,is_active)
SELECT 'home','pf2_desc','id','Stat 2 - deskripsi','text','Certified professionals and engineers behind every engagement.',1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM content_blocks WHERE page_key='home' AND block_key='pf2_desc' AND lang='id');
INSERT INTO content_blocks (page_key,block_key,lang,block_label,block_type,konten,is_active)
SELECT 'home','pf2_desc','en','Stat 2 - deskripsi','text','Certified professionals and engineers behind every engagement.',1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM content_blocks WHERE page_key='home' AND block_key='pf2_desc' AND lang='en');
UPDATE content_blocks SET konten='300+', is_active=1 WHERE page_key='home' AND block_key='pf3_num';
INSERT INTO content_blocks (page_key,block_key,lang,block_label,block_type,konten,is_active)
SELECT 'home','pf3_num','id','Stat 3 - angka','text','300+',1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM content_blocks WHERE page_key='home' AND block_key='pf3_num' AND lang='id');
INSERT INTO content_blocks (page_key,block_key,lang,block_label,block_type,konten,is_active)
SELECT 'home','pf3_num','en','Stat 3 - angka','text','300+',1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM content_blocks WHERE page_key='home' AND block_key='pf3_num' AND lang='en');
UPDATE content_blocks SET konten='Customers', is_active=1 WHERE page_key='home' AND block_key='pf3_label';
INSERT INTO content_blocks (page_key,block_key,lang,block_label,block_type,konten,is_active)
SELECT 'home','pf3_label','id','Stat 3 - label','text','Customers',1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM content_blocks WHERE page_key='home' AND block_key='pf3_label' AND lang='id');
INSERT INTO content_blocks (page_key,block_key,lang,block_label,block_type,konten,is_active)
SELECT 'home','pf3_label','en','Stat 3 - label','text','Customers',1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM content_blocks WHERE page_key='home' AND block_key='pf3_label' AND lang='en');
UPDATE content_blocks SET konten='Trusted Sapta Tunas for their business transformation.', is_active=1 WHERE page_key='home' AND block_key='pf3_desc';
INSERT INTO content_blocks (page_key,block_key,lang,block_label,block_type,konten,is_active)
SELECT 'home','pf3_desc','id','Stat 3 - deskripsi','text','Trusted Sapta Tunas for their business transformation.',1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM content_blocks WHERE page_key='home' AND block_key='pf3_desc' AND lang='id');
INSERT INTO content_blocks (page_key,block_key,lang,block_label,block_type,konten,is_active)
SELECT 'home','pf3_desc','en','Stat 3 - deskripsi','text','Trusted Sapta Tunas for their business transformation.',1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM content_blocks WHERE page_key='home' AND block_key='pf3_desc' AND lang='en');
UPDATE content_blocks SET konten='425+', is_active=1 WHERE page_key='home' AND block_key='pf4_num';
INSERT INTO content_blocks (page_key,block_key,lang,block_label,block_type,konten,is_active)
SELECT 'home','pf4_num','id','Stat 4 - angka','text','425+',1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM content_blocks WHERE page_key='home' AND block_key='pf4_num' AND lang='id');
INSERT INTO content_blocks (page_key,block_key,lang,block_label,block_type,konten,is_active)
SELECT 'home','pf4_num','en','Stat 4 - angka','text','425+',1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM content_blocks WHERE page_key='home' AND block_key='pf4_num' AND lang='en');
UPDATE content_blocks SET konten='Projects', is_active=1 WHERE page_key='home' AND block_key='pf4_label';
INSERT INTO content_blocks (page_key,block_key,lang,block_label,block_type,konten,is_active)
SELECT 'home','pf4_label','id','Stat 4 - label','text','Projects',1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM content_blocks WHERE page_key='home' AND block_key='pf4_label' AND lang='id');
INSERT INTO content_blocks (page_key,block_key,lang,block_label,block_type,konten,is_active)
SELECT 'home','pf4_label','en','Stat 4 - label','text','Projects',1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM content_blocks WHERE page_key='home' AND block_key='pf4_label' AND lang='en');
UPDATE content_blocks SET konten='Delivered projects across enterprise and government sectors.', is_active=1 WHERE page_key='home' AND block_key='pf4_desc';
INSERT INTO content_blocks (page_key,block_key,lang,block_label,block_type,konten,is_active)
SELECT 'home','pf4_desc','id','Stat 4 - deskripsi','text','Delivered projects across enterprise and government sectors.',1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM content_blocks WHERE page_key='home' AND block_key='pf4_desc' AND lang='id');
INSERT INTO content_blocks (page_key,block_key,lang,block_label,block_type,konten,is_active)
SELECT 'home','pf4_desc','en','Stat 4 - deskripsi','text','Delivered projects across enterprise and government sectors.',1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM content_blocks WHERE page_key='home' AND block_key='pf4_desc' AND lang='en');
UPDATE content_blocks SET konten='100%', is_active=1 WHERE page_key='home' AND block_key='pf5_num';
INSERT INTO content_blocks (page_key,block_key,lang,block_label,block_type,konten,is_active)
SELECT 'home','pf5_num','id','Stat 5 - angka','text','100%',1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM content_blocks WHERE page_key='home' AND block_key='pf5_num' AND lang='id');
INSERT INTO content_blocks (page_key,block_key,lang,block_label,block_type,konten,is_active)
SELECT 'home','pf5_num','en','Stat 5 - angka','text','100%',1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM content_blocks WHERE page_key='home' AND block_key='pf5_num' AND lang='en');
UPDATE content_blocks SET konten='Satisfaction', is_active=1 WHERE page_key='home' AND block_key='pf5_label';
INSERT INTO content_blocks (page_key,block_key,lang,block_label,block_type,konten,is_active)
SELECT 'home','pf5_label','id','Stat 5 - label','text','Satisfaction',1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM content_blocks WHERE page_key='home' AND block_key='pf5_label' AND lang='id');
INSERT INTO content_blocks (page_key,block_key,lang,block_label,block_type,konten,is_active)
SELECT 'home','pf5_label','en','Stat 5 - label','text','Satisfaction',1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM content_blocks WHERE page_key='home' AND block_key='pf5_label' AND lang='en');
UPDATE content_blocks SET konten='Customer satisfaction driven by our success-first approach.', is_active=1 WHERE page_key='home' AND block_key='pf5_desc';
INSERT INTO content_blocks (page_key,block_key,lang,block_label,block_type,konten,is_active)
SELECT 'home','pf5_desc','id','Stat 5 - deskripsi','text','Customer satisfaction driven by our success-first approach.',1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM content_blocks WHERE page_key='home' AND block_key='pf5_desc' AND lang='id');
INSERT INTO content_blocks (page_key,block_key,lang,block_label,block_type,konten,is_active)
SELECT 'home','pf5_desc','en','Stat 5 - deskripsi','text','Customer satisfaction driven by our success-first approach.',1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM content_blocks WHERE page_key='home' AND block_key='pf5_desc' AND lang='en');
UPDATE content_blocks SET konten='27', is_active=1 WHERE page_key='home' AND block_key='pf6_num';
INSERT INTO content_blocks (page_key,block_key,lang,block_label,block_type,konten,is_active)
SELECT 'home','pf6_num','id','Stat 6 - angka','text','27',1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM content_blocks WHERE page_key='home' AND block_key='pf6_num' AND lang='id');
INSERT INTO content_blocks (page_key,block_key,lang,block_label,block_type,konten,is_active)
SELECT 'home','pf6_num','en','Stat 6 - angka','text','27',1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM content_blocks WHERE page_key='home' AND block_key='pf6_num' AND lang='en');
UPDATE content_blocks SET konten='Awards', is_active=1 WHERE page_key='home' AND block_key='pf6_label';
INSERT INTO content_blocks (page_key,block_key,lang,block_label,block_type,konten,is_active)
SELECT 'home','pf6_label','id','Stat 6 - label','text','Awards',1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM content_blocks WHERE page_key='home' AND block_key='pf6_label' AND lang='id');
INSERT INTO content_blocks (page_key,block_key,lang,block_label,block_type,konten,is_active)
SELECT 'home','pf6_label','en','Stat 6 - label','text','Awards',1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM content_blocks WHERE page_key='home' AND block_key='pf6_label' AND lang='en');
UPDATE content_blocks SET konten='Industry awards recognising our delivery and expertise.', is_active=1 WHERE page_key='home' AND block_key='pf6_desc';
INSERT INTO content_blocks (page_key,block_key,lang,block_label,block_type,konten,is_active)
SELECT 'home','pf6_desc','id','Stat 6 - deskripsi','text','Industry awards recognising our delivery and expertise.',1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM content_blocks WHERE page_key='home' AND block_key='pf6_desc' AND lang='id');
INSERT INTO content_blocks (page_key,block_key,lang,block_label,block_type,konten,is_active)
SELECT 'home','pf6_desc','en','Stat 6 - deskripsi','text','Industry awards recognising our delivery and expertise.',1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM content_blocks WHERE page_key='home' AND block_key='pf6_desc' AND lang='en');

-- ===== 2) FOTO tiap stat. Hanya mengganti foto bawaan; foto yang sudah diganti lewat admin tidak disentuh. =====
UPDATE content_blocks SET konten='home/why-3.png' WHERE page_key='home' AND block_key='pf_img2' AND konten='home/pf-2.png';
UPDATE content_blocks SET konten='home/pf-2.png' WHERE page_key='home' AND block_key='pf_img3' AND konten='home/pf-3.png';
UPDATE content_blocks SET konten='home/why-2.png' WHERE page_key='home' AND block_key='pf_img4' AND konten='home/pf-4.png';
UPDATE content_blocks SET konten='home/pf-3.png', is_active=1 WHERE page_key='home' AND block_key='pf_img5' AND (konten IS NULL OR konten='');
INSERT INTO content_blocks (page_key,block_key,lang,block_label,block_type,konten,is_active)
SELECT 'home','pf_img5','id','Portfolio - gambar 5','image','home/pf-3.png',1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM content_blocks WHERE page_key='home' AND block_key='pf_img5' AND lang='id');
INSERT INTO content_blocks (page_key,block_key,lang,block_label,block_type,konten,is_active)
SELECT 'home','pf_img5','en','Portfolio - gambar 5','image','home/pf-3.png',1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM content_blocks WHERE page_key='home' AND block_key='pf_img5' AND lang='en');
UPDATE content_blocks SET konten='home/pf-4.png', is_active=1 WHERE page_key='home' AND block_key='pf_img6' AND (konten IS NULL OR konten='');
INSERT INTO content_blocks (page_key,block_key,lang,block_label,block_type,konten,is_active)
SELECT 'home','pf_img6','id','Portfolio - gambar 6','image','home/pf-4.png',1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM content_blocks WHERE page_key='home' AND block_key='pf_img6' AND lang='id');
INSERT INTO content_blocks (page_key,block_key,lang,block_label,block_type,konten,is_active)
SELECT 'home','pf_img6','en','Portfolio - gambar 6','image','home/pf-4.png',1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM content_blocks WHERE page_key='home' AND block_key='pf_img6' AND lang='en');

-- ===== 3) RENAME PRODUK =====
UPDATE hero_slides SET
  eyebrow = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(eyebrow,'ST Analytics','AI Analytics'),'ST Vision','AI Vision'),'ST Language','Large Language Model'),'ST ANALYTICS','AI ANALYTICS'),'ST VISION','AI VISION'),'ST LANGUAGE','LARGE LANGUAGE MODEL'),
  judul = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(judul,'ST Analytics','AI Analytics'),'ST Vision','AI Vision'),'ST Language','Large Language Model'),'ST ANALYTICS','AI ANALYTICS'),'ST VISION','AI VISION'),'ST LANGUAGE','LARGE LANGUAGE MODEL'),
  subtitle = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(subtitle,'ST Analytics','AI Analytics'),'ST Vision','AI Vision'),'ST Language','Large Language Model'),'ST ANALYTICS','AI ANALYTICS'),'ST VISION','AI VISION'),'ST LANGUAGE','LARGE LANGUAGE MODEL'),
  deskripsi = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(deskripsi,'ST Analytics','AI Analytics'),'ST Vision','AI Vision'),'ST Language','Large Language Model'),'ST ANALYTICS','AI ANALYTICS'),'ST VISION','AI VISION'),'ST LANGUAGE','LARGE LANGUAGE MODEL');

UPDATE solution_slides SET
  eyebrow = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(eyebrow,'ST Analytics','AI Analytics'),'ST Vision','AI Vision'),'ST Language','Large Language Model'),'ST ANALYTICS','AI ANALYTICS'),'ST VISION','AI VISION'),'ST LANGUAGE','LARGE LANGUAGE MODEL'),
  judul = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(judul,'ST Analytics','AI Analytics'),'ST Vision','AI Vision'),'ST Language','Large Language Model'),'ST ANALYTICS','AI ANALYTICS'),'ST VISION','AI VISION'),'ST LANGUAGE','LARGE LANGUAGE MODEL'),
  deskripsi = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(deskripsi,'ST Analytics','AI Analytics'),'ST Vision','AI Vision'),'ST Language','Large Language Model'),'ST ANALYTICS','AI ANALYTICS'),'ST VISION','AI VISION'),'ST LANGUAGE','LARGE LANGUAGE MODEL'),
  label = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(label,'ST Analytics','AI Analytics'),'ST Vision','AI Vision'),'ST Language','Large Language Model'),'ST ANALYTICS','AI ANALYTICS'),'ST VISION','AI VISION'),'ST LANGUAGE','LARGE LANGUAGE MODEL');

UPDATE solutions_section SET
  judul = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(judul,'ST Analytics','AI Analytics'),'ST Vision','AI Vision'),'ST Language','Large Language Model'),'ST ANALYTICS','AI ANALYTICS'),'ST VISION','AI VISION'),'ST LANGUAGE','LARGE LANGUAGE MODEL'),
  solusi = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(solusi,'ST Analytics','AI Analytics'),'ST Vision','AI Vision'),'ST Language','Large Language Model'),'ST ANALYTICS','AI ANALYTICS'),'ST VISION','AI VISION'),'ST LANGUAGE','LARGE LANGUAGE MODEL'),
  detail = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(detail,'ST Analytics','AI Analytics'),'ST Vision','AI Vision'),'ST Language','Large Language Model'),'ST ANALYTICS','AI ANALYTICS'),'ST VISION','AI VISION'),'ST LANGUAGE','LARGE LANGUAGE MODEL');

UPDATE content_blocks SET
  konten = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(konten,'ST Analytics','AI Analytics'),'ST Vision','AI Vision'),'ST Language','Large Language Model'),'ST ANALYTICS','AI ANALYTICS'),'ST VISION','AI VISION'),'ST LANGUAGE','LARGE LANGUAGE MODEL');

-- Rapikan redundansi copy 'AI Analytics AI-powered' -> 'AI Analytics'.
UPDATE hero_slides   SET deskripsi = REPLACE(deskripsi,'AI Analytics AI-powered','AI Analytics') WHERE deskripsi LIKE '%AI Analytics AI-powered%';
UPDATE content_blocks SET konten   = REPLACE(konten,'AI Analytics AI-powered','AI Analytics')    WHERE konten   LIKE '%AI Analytics AI-powered%';

-- ===== HASIL: 6 stat berbeda, dan sisa_nama_lama harus 0 =====
SELECT block_key, lang, konten FROM content_blocks WHERE page_key='home' AND block_key REGEXP '^pf([1-6]_(num|label)|_img[1-6])$' ORDER BY lang, block_key;
SELECT COUNT(*) AS sisa_nama_lama FROM hero_slides WHERE CONCAT_WS(' ',eyebrow,judul,subtitle,deskripsi) REGEXP 'ST (Analytics|Vision|Language)';
