-- Halaman /solutions, slide 05 "AI Platform & Applications": gambar baru (logo SATU1.AI).
-- Upload dulu uploads/solutions/ai-platform-satu1.jpg, lalu jalankan di phpMyAdmin. Aman diulang.
-- Hanya tabel halaman Solutions; gambar di Home (solution_slides) tidak disentuh.
SET NAMES utf8mb4;
UPDATE solutions_section SET gambar='solutions/ai-platform-satu1.jpg' WHERE judul LIKE '%AI Platform%';
-- Hasil: hanya baris AI Platform yang berisi ai-platform-satu1.jpg
SELECT urutan, judul, gambar FROM solutions_section ORDER BY urutan;
