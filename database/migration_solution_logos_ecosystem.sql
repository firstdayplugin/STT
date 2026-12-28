-- ============================================================================
-- Samakan logo partner tiap kategori Solutions dengan slide "TECHNOLOGY
-- ECOSYSTEM" (acuan klien). Rebuild per section (DELETE + INSERT) agar hasil
-- live persis slide, apa pun kondisi sebelumnya. Idempotent.
--
-- Perlu upload file baru ke <site-root>/uploads/solutions/logos/ :
--   satu1-ai-v4.png   satu1-soc-v4.png   f5-v4.png
-- (sisanya sudah ada di server.)
-- Jalankan di phpMyAdmin setelah upload.
-- ============================================================================
SET NAMES utf8mb4;

-- 1) Enterprise Infrastructure
SET @s1 := (SELECT id FROM solutions_section WHERE urutan=1 LIMIT 1);
DELETE FROM `solution_logos` WHERE `solution_id`=@s1;
INSERT INTO `solution_logos` (`solution_id`,`gambar`,`nama`,`urutan`,`is_active`) VALUES
  (@s1,'solutions/logos/dell-v4.png','Dell Technologies',1,1),
  (@s1,'solutions/logos/amd-v4.png','AMD',2,1),
  (@s1,'solutions/logos/intel-v4.png','Intel',3,1),
  (@s1,'solutions/logos/redhat-v4.png','RedHat',4,1),
  (@s1,'solutions/logos/infraon-v4.png','Infraon',5,1),
  (@s1,'solutions/logos/vmware-v4.png','VMware by Broadcom',6,1),
  (@s1,'solutions/logos/nutanix-v4.png','Nutanix',7,1),
  (@s1,'solutions/logos/sangfor-v4.png','Sangfor',8,1),
  (@s1,'solutions/logos/commvault-v4.png','CommVault',9,1),
  (@s1,'solutions/logos/hycu-v4.png','Hycu',10,1),
  (@s1,'solutions/logos/veeam-v4.png','Veeam',11,1);

-- 2) Cybersecurity
SET @s2 := (SELECT id FROM solutions_section WHERE urutan=2 LIMIT 1);
DELETE FROM `solution_logos` WHERE `solution_id`=@s2;
INSERT INTO `solution_logos` (`solution_id`,`gambar`,`nama`,`urutan`,`is_active`) VALUES
  (@s2,'solutions/logos/satu1-soc-v4.png','SATU1.SOC',1,1),
  (@s2,'solutions/logos/elastic-v4.png','Elastic',2,1),
  (@s2,'solutions/logos/cyble-v4.png','Cyble',3,1),
  (@s2,'solutions/logos/fortinet-v4.png','Fortinet',4,1),
  (@s2,'solutions/logos/cisco-v4.png','Cisco',5,1),
  (@s2,'solutions/logos/f5-v4.png','F5',6,1);

-- 3) Data Management
SET @s3 := (SELECT id FROM solutions_section WHERE urutan=3 LIMIT 1);
DELETE FROM `solution_logos` WHERE `solution_id`=@s3;
INSERT INTO `solution_logos` (`solution_id`,`gambar`,`nama`,`urutan`,`is_active`) VALUES
  (@s3,'solutions/logos/xeratic-v4.png','Xeratic',1,1),
  (@s3,'solutions/logos/weka-v4.png','Weka',2,1);

-- 4) Artificial Intelligence (AI)
SET @s4 := (SELECT id FROM solutions_section WHERE urutan=4 LIMIT 1);
DELETE FROM `solution_logos` WHERE `solution_id`=@s4;
INSERT INTO `solution_logos` (`solution_id`,`gambar`,`nama`,`urutan`,`is_active`) VALUES
  (@s4,'solutions/logos/sensetime-v4.png','SenseTime',1,1),
  (@s4,'solutions/logos/meshdefend-v4.png','MeshDefend',2,1),
  (@s4,'solutions/logos/nvidia-v4.png','NVidia',3,1),
  (@s4,'solutions/logos/soca-v4.png','Soca',4,1),
  (@s4,'solutions/logos/rafay-v4.png','Rafay',5,1);

-- 5) AI Platform & Applications
SET @s5 := (SELECT id FROM solutions_section WHERE urutan=5 LIMIT 1);
DELETE FROM `solution_logos` WHERE `solution_id`=@s5;
INSERT INTO `solution_logos` (`solution_id`,`gambar`,`nama`,`urutan`,`is_active`) VALUES
  (@s5,'solutions/logos/satu1-ai-v4.png','SATU1.AI',1,1),
  (@s5,'solutions/logos/sensetime-v4.png','SenseTime',2,1),
  (@s5,'solutions/logos/soca-v4.png','Soca',3,1);

-- Cek hasil:
-- SELECT ss.urutan, sl.urutan, sl.nama, sl.gambar FROM solution_logos sl
--   JOIN solutions_section ss ON ss.id=sl.solution_id ORDER BY ss.urutan, sl.urutan;
