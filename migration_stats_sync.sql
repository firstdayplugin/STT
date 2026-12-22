-- Migration: samakan angka statistik (Portfolio home 6 item + Services).
-- Jalankan di phpMyAdmin (DB u383853027_tombed). Idempotent & aman diulang.
-- content_blocks: (page_key, block_key, lang, block_label, block_type, konten, is_active)

-- ===== HOME — Our Portfolio (pf1..pf6) =====
UPDATE content_blocks SET konten='10+', is_active=1 WHERE page_key='home' AND block_key='pf1_num';
INSERT INTO content_blocks (page_key, block_key, lang, block_label, block_type, konten, is_active)
SELECT 'home','pf1_num','id','Stat 1 — angka','text','10+',1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM content_blocks WHERE page_key='home' AND block_key='pf1_num' AND lang='id');

UPDATE content_blocks SET konten='Years', is_active=1 WHERE page_key='home' AND block_key='pf1_label';
INSERT INTO content_blocks (page_key, block_key, lang, block_label, block_type, konten, is_active)
SELECT 'home','pf1_label','id','Stat 1 — label','text','Years',1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM content_blocks WHERE page_key='home' AND block_key='pf1_label' AND lang='id');

UPDATE content_blocks SET konten='Years delivering enterprise technology solutions across Indonesia since 2015.', is_active=1 WHERE page_key='home' AND block_key='pf1_desc';
INSERT INTO content_blocks (page_key, block_key, lang, block_label, block_type, konten, is_active)
SELECT 'home','pf1_desc','id','Stat 1 — deskripsi','text','Years delivering enterprise technology solutions across Indonesia since 2015.',1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM content_blocks WHERE page_key='home' AND block_key='pf1_desc' AND lang='id');

UPDATE content_blocks SET konten='~200', is_active=1 WHERE page_key='home' AND block_key='pf2_num';
INSERT INTO content_blocks (page_key, block_key, lang, block_label, block_type, konten, is_active)
SELECT 'home','pf2_num','id','Stat 2 — angka','text','~200',1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM content_blocks WHERE page_key='home' AND block_key='pf2_num' AND lang='id');

UPDATE content_blocks SET konten='Professionals', is_active=1 WHERE page_key='home' AND block_key='pf2_label';
INSERT INTO content_blocks (page_key, block_key, lang, block_label, block_type, konten, is_active)
SELECT 'home','pf2_label','id','Stat 2 — label','text','Professionals',1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM content_blocks WHERE page_key='home' AND block_key='pf2_label' AND lang='id');

UPDATE content_blocks SET konten='Certified professionals and engineers behind every engagement.', is_active=1 WHERE page_key='home' AND block_key='pf2_desc';
INSERT INTO content_blocks (page_key, block_key, lang, block_label, block_type, konten, is_active)
SELECT 'home','pf2_desc','id','Stat 2 — deskripsi','text','Certified professionals and engineers behind every engagement.',1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM content_blocks WHERE page_key='home' AND block_key='pf2_desc' AND lang='id');

UPDATE content_blocks SET konten='300+', is_active=1 WHERE page_key='home' AND block_key='pf3_num';
INSERT INTO content_blocks (page_key, block_key, lang, block_label, block_type, konten, is_active)
SELECT 'home','pf3_num','id','Stat 3 — angka','text','300+',1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM content_blocks WHERE page_key='home' AND block_key='pf3_num' AND lang='id');

UPDATE content_blocks SET konten='Customers', is_active=1 WHERE page_key='home' AND block_key='pf3_label';
INSERT INTO content_blocks (page_key, block_key, lang, block_label, block_type, konten, is_active)
SELECT 'home','pf3_label','id','Stat 3 — label','text','Customers',1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM content_blocks WHERE page_key='home' AND block_key='pf3_label' AND lang='id');

UPDATE content_blocks SET konten='Trusted Sapta Tunas for their business transformation.', is_active=1 WHERE page_key='home' AND block_key='pf3_desc';
INSERT INTO content_blocks (page_key, block_key, lang, block_label, block_type, konten, is_active)
SELECT 'home','pf3_desc','id','Stat 3 — deskripsi','text','Trusted Sapta Tunas for their business transformation.',1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM content_blocks WHERE page_key='home' AND block_key='pf3_desc' AND lang='id');

UPDATE content_blocks SET konten='425+', is_active=1 WHERE page_key='home' AND block_key='pf4_num';
INSERT INTO content_blocks (page_key, block_key, lang, block_label, block_type, konten, is_active)
SELECT 'home','pf4_num','id','Stat 4 — angka','text','425+',1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM content_blocks WHERE page_key='home' AND block_key='pf4_num' AND lang='id');

UPDATE content_blocks SET konten='Projects', is_active=1 WHERE page_key='home' AND block_key='pf4_label';
INSERT INTO content_blocks (page_key, block_key, lang, block_label, block_type, konten, is_active)
SELECT 'home','pf4_label','id','Stat 4 — label','text','Projects',1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM content_blocks WHERE page_key='home' AND block_key='pf4_label' AND lang='id');

UPDATE content_blocks SET konten='Delivered projects across enterprise and government sectors.', is_active=1 WHERE page_key='home' AND block_key='pf4_desc';
INSERT INTO content_blocks (page_key, block_key, lang, block_label, block_type, konten, is_active)
SELECT 'home','pf4_desc','id','Stat 4 — deskripsi','text','Delivered projects across enterprise and government sectors.',1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM content_blocks WHERE page_key='home' AND block_key='pf4_desc' AND lang='id');

UPDATE content_blocks SET konten='100%', is_active=1 WHERE page_key='home' AND block_key='pf5_num';
INSERT INTO content_blocks (page_key, block_key, lang, block_label, block_type, konten, is_active)
SELECT 'home','pf5_num','id','Stat 5 — angka','text','100%',1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM content_blocks WHERE page_key='home' AND block_key='pf5_num' AND lang='id');

UPDATE content_blocks SET konten='Satisfaction', is_active=1 WHERE page_key='home' AND block_key='pf5_label';
INSERT INTO content_blocks (page_key, block_key, lang, block_label, block_type, konten, is_active)
SELECT 'home','pf5_label','id','Stat 5 — label','text','Satisfaction',1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM content_blocks WHERE page_key='home' AND block_key='pf5_label' AND lang='id');

UPDATE content_blocks SET konten='Customer satisfaction driven by our success-first approach.', is_active=1 WHERE page_key='home' AND block_key='pf5_desc';
INSERT INTO content_blocks (page_key, block_key, lang, block_label, block_type, konten, is_active)
SELECT 'home','pf5_desc','id','Stat 5 — deskripsi','text','Customer satisfaction driven by our success-first approach.',1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM content_blocks WHERE page_key='home' AND block_key='pf5_desc' AND lang='id');

UPDATE content_blocks SET konten='27', is_active=1 WHERE page_key='home' AND block_key='pf6_num';
INSERT INTO content_blocks (page_key, block_key, lang, block_label, block_type, konten, is_active)
SELECT 'home','pf6_num','id','Stat 6 — angka','text','27',1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM content_blocks WHERE page_key='home' AND block_key='pf6_num' AND lang='id');

UPDATE content_blocks SET konten='Awards', is_active=1 WHERE page_key='home' AND block_key='pf6_label';
INSERT INTO content_blocks (page_key, block_key, lang, block_label, block_type, konten, is_active)
SELECT 'home','pf6_label','id','Stat 6 — label','text','Awards',1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM content_blocks WHERE page_key='home' AND block_key='pf6_label' AND lang='id');

UPDATE content_blocks SET konten='Industry awards recognising our delivery and expertise.', is_active=1 WHERE page_key='home' AND block_key='pf6_desc';
INSERT INTO content_blocks (page_key, block_key, lang, block_label, block_type, konten, is_active)
SELECT 'home','pf6_desc','id','Stat 6 — deskripsi','text','Industry awards recognising our delivery and expertise.',1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM content_blocks WHERE page_key='home' AND block_key='pf6_desc' AND lang='id');

-- ===== SERVICES — stats band + hero ring (biasanya tanpa override; UPDATE aman walau 0 baris) =====
UPDATE content_blocks SET konten='300+', is_active=1 WHERE page_key='services' AND block_key='stat2_n';
UPDATE content_blocks SET konten='Customers', is_active=1 WHERE page_key='services' AND block_key='stat2_l';
UPDATE content_blocks SET konten='~200', is_active=1 WHERE page_key='services' AND block_key='stat4_n';
UPDATE content_blocks SET konten='Professionals', is_active=1 WHERE page_key='services' AND block_key='stat4_l';
UPDATE content_blocks SET konten='10+ years · 300+ customers', is_active=1 WHERE page_key='services' AND block_key='hero_core_sub';
