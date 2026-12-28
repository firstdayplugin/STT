-- Migration: rename produk ST -> AI di SELURUH konten DB.
--   ST Analytics -> AI Analytics | ST Vision -> AI Vision | ST Language -> Large Language Model
-- Jalankan di phpMyAdmin (DB u383853027_tombed). Idempotent & aman (REPLACE no-op bila tak ada).
SET NAMES utf8mb4;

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
