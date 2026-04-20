-- ============================================================
-- DATABASE: SPK Pemilihan Laptop untuk Mahasiswa (Metode SAW)
-- Dibuat untuk tugas Sistem Pendukung Keputusan
-- Total: 50 Alternatif Laptop, 5 Kriteria, 250 Nilai
-- ============================================================

CREATE DATABASE IF NOT EXISTS spk_laptop;
USE spk_laptop;

-- ============================================================
-- TABEL LAPTOP (Alternatif)
-- ============================================================
CREATE TABLE IF NOT EXISTS laptop (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL COMMENT 'Nama/model laptop',
    merek VARCHAR(50) NOT NULL COMMENT 'Merek laptop',
    deskripsi TEXT COMMENT 'Deskripsi singkat laptop',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- TABEL KRITERIA
-- ============================================================
CREATE TABLE IF NOT EXISTS kriteria (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    bobot DECIMAL(5,2) NOT NULL COMMENT 'Total harus 100%',
    tipe ENUM('benefit', 'cost') NOT NULL,
    satuan VARCHAR(30),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- TABEL NILAI ALTERNATIF
-- ============================================================
CREATE TABLE IF NOT EXISTS nilai_alternatif (
    id INT AUTO_INCREMENT PRIMARY KEY,
    laptop_id INT NOT NULL,
    kriteria_id INT NOT NULL,
    nilai DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (laptop_id) REFERENCES laptop(id) ON DELETE CASCADE,
    FOREIGN KEY (kriteria_id) REFERENCES kriteria(id) ON DELETE CASCADE,
    UNIQUE KEY unique_nilai (laptop_id, kriteria_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- TABEL REFERENSI BENCHMARK PROCESSOR
-- Skor berdasarkan performa multi-core relatif (skala 60-100)
-- Sumber referensi: Cinebench R23 & Passmark (dinormalisasi)
-- ============================================================
CREATE TABLE IF NOT EXISTS processor_benchmark (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL COMMENT 'Nama lengkap processor',
    brand ENUM('Intel', 'AMD') NOT NULL,
    kategori VARCHAR(30) NOT NULL COMMENT 'Entry/Mid/High/Ultra',
    skor INT NOT NULL COMMENT 'Skor performa 60-100',
    keterangan VARCHAR(200) COMMENT 'Catatan singkat'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- === DATA PROCESSOR (40 processor umum laptop) ===
INSERT INTO processor_benchmark (nama, brand, kategori, skor, keterangan) VALUES
-- INTEL — Entry Level
('Intel Core i3-1005G1',       'Intel', 'Entry',  60, 'Gen 10 — Untuk kebutuhan dasar'),
('Intel Core i3-1115G4',       'Intel', 'Entry',  62, 'Gen 11 — Browsing & Office'),
('Intel Core i3-1215U',        'Intel', 'Entry',  65, 'Gen 12 — Hybrid architecture'),
('Intel Core i3-1315U',        'Intel', 'Entry',  67, 'Gen 13 — Entry terbaru'),
('Intel Celeron N4500',        'Intel', 'Entry',  55, 'Chromebook & laptop murah'),
('Intel Pentium Gold 8505',    'Intel', 'Entry',  58, 'Budget laptop dasar'),

-- INTEL — Mid Level
('Intel Core i5-10210U',       'Intel', 'Mid',    68, 'Gen 10 — Quad-core standar'),
('Intel Core i5-1135G7',       'Intel', 'Mid',    72, 'Gen 11 — Iris Xe integrated'),
('Intel Core i5-1235U',        'Intel', 'Mid',    78, 'Gen 12 — 10 core hybrid'),
('Intel Core i5-1240P',        'Intel', 'Mid',    80, 'Gen 12 — Performance class'),
('Intel Core i5-1335U',        'Intel', 'Mid',    79, 'Gen 13 — Ultrabook populer'),
('Intel Core i5-1340P',        'Intel', 'Mid',    82, 'Gen 13 — Performance class'),
('Intel Core i5-13500H',       'Intel', 'Mid',    84, 'Gen 13 — Laptop gaming mid'),
('Intel Core Ultra 5 125H',    'Intel', 'Mid',    83, 'Meteor Lake — NPU AI baru'),
('Intel Core Ultra 5 125U',    'Intel', 'Mid',    80, 'Meteor Lake — Ultra-efisien'),

-- INTEL — High Level
('Intel Core i7-1165G7',       'Intel', 'High',   75, 'Gen 11 — Populer 2021-2022'),
('Intel Core i7-1255U',        'Intel', 'High',   82, 'Gen 12 — Ultrabook premium'),
('Intel Core i7-1260P',        'Intel', 'High',   84, 'Gen 12 — Performance premium'),
('Intel Core i7-1355U',        'Intel', 'High',   83, 'Gen 13 — Ultrabook premium'),
('Intel Core i7-1360P',        'Intel', 'High',   86, 'Gen 13 — Kreator konten'),
('Intel Core i7-12700H',       'Intel', 'High',   88, 'Gen 12 — Laptop gaming kuat'),
('Intel Core i7-13700H',       'Intel', 'High',   90, 'Gen 13 — Gaming & workstation'),
('Intel Core i7-13620H',       'Intel', 'High',   87, 'Gen 13 — Gaming mid-high'),
('Intel Core Ultra 7 155H',    'Intel', 'High',   89, 'Meteor Lake — Premium AI'),

-- INTEL — Ultra Level
('Intel Core i9-12900H',       'Intel', 'Ultra',  92, 'Gen 12 — Workstation mobile'),
('Intel Core i9-13900H',       'Intel', 'Ultra',  94, 'Gen 13 — Power user'),
('Intel Core i9-13900HX',      'Intel', 'Ultra',  96, 'Gen 13 — Desktop replacement'),
('Intel Core i9-14900HX',      'Intel', 'Ultra',  98, 'Gen 14 — Flagship terkuat'),
('Intel Core Ultra 9 185H',    'Intel', 'Ultra',  95, 'Meteor Lake — Ultra premium'),

-- AMD — Entry Level
('AMD Ryzen 3 5300U',          'AMD',   'Entry',  62, 'Zen 2 — Budget laptop'),
('AMD Ryzen 3 7320U',          'AMD',   'Entry',  63, 'Zen 2 refresh — Entry 2023'),

-- AMD — Mid Level
('AMD Ryzen 5 5500U',          'AMD',   'Mid',    72, 'Zen 2 — Mid-range populer'),
('AMD Ryzen 5 5600H',          'AMD',   'Mid',    78, 'Zen 3 — Gaming budget'),
('AMD Ryzen 5 6600H',          'AMD',   'Mid',    80, 'Zen 3+ — RDNA 2 iGPU'),
('AMD Ryzen 5 7520U',          'AMD',   'Mid',    70, 'Zen 2 — Budget 2023'),
('AMD Ryzen 5 7530U',          'AMD',   'Mid',    74, 'Zen 3 — Mid-range 2023'),
('AMD Ryzen 5 7535HS',         'AMD',   'Mid',    79, 'Zen 3+ refresh — Gaming'),
('AMD Ryzen 5 7640HS',         'AMD',   'Mid',    83, 'Zen 4 — Performa tinggi'),

-- AMD — High Level
('AMD Ryzen 7 5800H',          'AMD',   'High',   82, 'Zen 3 — Gaming kuat 2021'),
('AMD Ryzen 7 6800H',          'AMD',   'High',   85, 'Zen 3+ — RDNA 2 intgrated'),
('AMD Ryzen 7 7730U',          'AMD',   'High',   80, 'Zen 3 — Ultrabook 2023'),
('AMD Ryzen 7 7735HS',         'AMD',   'High',   84, 'Zen 3+ — Gaming mid-high'),
('AMD Ryzen 7 7840HS',         'AMD',   'High',   89, 'Zen 4 — Performa premium'),
('AMD Ryzen 7 7840U',          'AMD',   'High',   86, 'Zen 4 — Ultrabook premium'),

-- AMD — Ultra Level
('AMD Ryzen 9 6900HX',         'AMD',   'Ultra',  90, 'Zen 3+ — Flagship 2022'),
('AMD Ryzen 9 7845HX',         'AMD',   'Ultra',  94, 'Zen 4 — Desktop-class'),
('AMD Ryzen 9 7945HX',         'AMD',   'Ultra',  97, 'Zen 4 — Flagship terkuat');

-- ============================================================
-- DATA KRITERIA (5 Kriteria — Total Bobot = 100%)
-- ============================================================
INSERT INTO kriteria (nama, bobot, tipe, satuan) VALUES
('Harga',     25, 'cost',    'Juta Rupiah'),  -- C1: semakin murah semakin baik
('RAM',       20, 'benefit', 'GB'),            -- C2: semakin besar semakin baik
('Processor', 25, 'benefit', 'Score'),         -- C3: semakin tinggi semakin baik
('Storage',   15, 'benefit', 'GB'),            -- C4: semakin besar semakin baik
('Berat',     15, 'cost',    'Kg');            -- C5: semakin ringan semakin baik

-- ============================================================
-- DATA LAPTOP (50 Alternatif)
-- Merek: Lenovo(10), Asus(10), Acer(7), HP(6), Dell(5),
--        Samsung(4), MSI(4), Huawei, Xiaomi, Microsoft, LG
-- ============================================================
INSERT INTO laptop (nama, merek, deskripsi) VALUES
-- ===== LENOVO (1-10) =====
('IdeaPad Slim 3 Gen 8',       'Lenovo',    'Laptop entry-level terjangkau untuk kebutuhan kuliah sehari-hari'),
('IdeaPad Gaming 3i',          'Lenovo',    'Laptop gaming budget dengan GPU dedicated untuk mahasiswa gamer'),
('ThinkPad E14 Gen 5',         'Lenovo',    'Laptop bisnis premium dengan keyboard terbaik di kelasnya'),
('ThinkPad X1 Carbon Gen 11',  'Lenovo',    'Ultrabook bisnis super tipis dengan build quality kelas dunia'),
('Yoga Slim 7i Pro',           'Lenovo',    'Laptop konten kreator dengan layar OLED 90Hz yang memukau'),
('IdeaPad 5 Pro 14',           'Lenovo',    'Laptop mid-range seimbang untuk produktivitas dan hiburan'),
('Legion 5i Gen 8',            'Lenovo',    'Laptop gaming serius dengan RTX 4060 untuk performa tinggi'),
('ThinkBook 14 Gen 5',         'Lenovo',    'Laptop kerja modern dengan desain stylish dan performa solid'),
('IdeaPad Slim 5 Gen 8',       'Lenovo',    'Laptop tipis dengan layar 2.8K OLED bertenaga AMD Ryzen'),
('Legion Slim 5i Gen 8',       'Lenovo',    'Laptop gaming tipis dan ringan cocok dibawa ke kampus'),

-- ===== ASUS (11-20) =====
('VivoBook 14 A1405',          'Asus',      'Laptop ringan dengan performa seimbang untuk produktivitas mahasiswa'),
('VivoBook S 15 OLED',         'Asus',      'Laptop tipis dengan layar OLED HDR untuk kreator konten muda'),
('ZenBook 14 UX3402',          'Asus',      'Ultrabook premium ringan dengan layar OLED 2.8K memukau'),
('ZenBook Pro 14 OLED',        'Asus',      'Laptop profesional dengan layar OLED 4K dan performa tinggi'),
('ROG Strix G15',              'Asus',      'Laptop gaming bertenaga untuk mahasiswa teknik dan desainer 3D'),
('TUF Gaming A15',             'Asus',      'Laptop gaming tangguh dengan daya tahan baterai sangat baik'),
('ExpertBook B9 OLED',         'Asus',      'Laptop bisnis ultra-ringan hanya 880 gram, baterai 15 jam'),
('Chromebook Plus CX34',       'Asus',      'Laptop ChromeOS ringan untuk browsing dan Google Workspace'),
('ProArt Studiobook 16',       'Asus',      'Laptop workstation untuk desainer grafis dan video editor profesional'),
('ROG Zephyrus G14',           'Asus',      'Laptop gaming premium AMD dengan layar Mini LED 165Hz'),

-- ===== ACER (21-27) =====
('Aspire 5 A514-56',           'Acer',      'Laptop serbaguna mid-range dengan spesifikasi solid untuk kuliah'),
('Swift Go 14 OLED',           'Acer',      'Laptop tipis premium dengan layar OLED dan Intel Core Ultra'),
('Nitro 5 AN515-58',           'Acer',      'Laptop gaming terjangkau dengan pendinginan Dual-Fan bertenaga'),
('Predator Helios 16',         'Acer',      'Laptop gaming high-end dengan layar 240Hz untuk esports'),
('Swift X 16',                 'Acer',      'Laptop kreatif dengan GPU diskrit RTX untuk mobile creation'),
('Aspire 3 A315-59',           'Acer',      'Laptop paling terjangkau untuk kebutuhan dasar dan browsing'),
('Swift Edge 16',              'Acer',      'Laptop tipis 16 inci dengan panel OLED 4K dan AMD Ryzen 7'),

-- ===== HP (28-33) =====
('Pavilion 15-eg3001TX',       'HP',        'Laptop serbaguna HP dengan desain modern dan performa baik'),
('Spectre x360 14',            'HP',        'Laptop 2-in-1 premium dengan OLED dan stylus untuk kreativitas'),
('OMEN 16',                    'HP',        'Laptop gaming dengan pendinginan liquid metal terdepan'),
('EliteBook 840 G10',          'HP',        'Laptop bisnis premium dengan fitur keamanan enterprise tinggi'),
('Laptop 14s-dq5003TU',        'HP',        'Laptop harian terjangkau HP untuk kebutuhan dasar mahasiswa'),
('Victus Gaming 15',           'HP',        'Laptop gaming entry HP dengan RTX 3050 harga terjangkau'),

-- ===== DELL (34-38) =====
('Inspiron 14 5430',           'Dell',      'Laptop tipis ringan Dell untuk produktivitas dan mobilitas mahasiswa'),
('XPS 13 9340',                'Dell',      'Ultrabook premium Dell dengan layar InfinityEdge tanpa bingkai'),
('XPS 15 9530',                'Dell',      'Laptop kreatif profesional dengan layar OLED 3.5K memukau'),
('G15 Gaming 5535',            'Dell',      'Laptop gaming AMD bertenaga dengan RTX 4060 harga kompetitif'),
('Latitude 5540',              'Dell',      'Laptop bisnis enterprise dengan fitur manajemen IT terpadu'),

-- ===== SAMSUNG (39-42) =====
('Galaxy Book3 Pro 14',        'Samsung',   'Laptop tipis premium Samsung dengan layar AMOLED Dynamic 2X'),
('Galaxy Book3 Ultra',         'Samsung',   'Laptop ultra premium Samsung dengan dGPU Arc untuk video editing'),
('Galaxy Book3 360',           'Samsung',   'Laptop 2-in-1 Samsung dengan S Pen untuk mencatat kuliah'),
('Galaxy Book2 Pro',           'Samsung',   'Laptop tipis bertenaga dengan integrasi ekosistem Galaxy terbaik'),

-- ===== MSI (43-46) =====
('Modern 14 C7M',              'MSI',       'Laptop tipis modern MSI untuk profesional muda dan mahasiswa'),
('Katana 15 B12VGK',           'MSI',       'Laptop gaming MSI bertenaga dengan RTX 4070 dan layar 144Hz'),
('Creator M16',                'MSI',       'Laptop workstation MSI untuk desainer dan animator 3D profesional'),
('Cyborg 15 A12VE',            'MSI',       'Laptop gaming transparan unik MSI dengan harga terjangkau'),

-- ===== LAIN-LAIN (47-50) =====
('MateBook D 14',              'Huawei',    'Laptop tipis Huawei dengan FullView display tanpa notch'),
('RedmiBook Pro 15',           'Xiaomi',    'Laptop Xiaomi dengan layar 3.2K OLED dan AMD Ryzen 7 bertenaga'),
('Surface Laptop 5',           'Microsoft', 'Laptop premium Microsoft dengan Dolby Atmos dan layar sentuh PixelSense'),
('LG Gram 14',                 'LG',        'Laptop teringan kelas dunia 999 gram bersertifikat MIL-STD');

-- ============================================================
-- DATA NILAI ALTERNATIF (50 × 5 = 250 baris)
-- C1=Harga(Juta Rp), C2=RAM(GB), C3=Processor Score,
-- C4=Storage(GB),    C5=Berat(Kg)
-- ============================================================

-- ===== LENOVO (id 1-10) =====
-- 1 IdeaPad Slim 3 Gen 8
INSERT INTO nilai_alternatif(laptop_id,kriteria_id,nilai) VALUES(1,1,6.50),(1,2,8),(1,3,68),(1,4,512),(1,5,1.65);
-- 2 IdeaPad Gaming 3i
INSERT INTO nilai_alternatif(laptop_id,kriteria_id,nilai) VALUES(2,1,10.50),(2,2,16),(2,3,82),(2,4,512),(2,5,2.20);
-- 3 ThinkPad E14 Gen 5
INSERT INTO nilai_alternatif(laptop_id,kriteria_id,nilai) VALUES(3,1,11.00),(3,2,16),(3,3,85),(3,4,512),(3,5,1.77);
-- 4 ThinkPad X1 Carbon Gen 11
INSERT INTO nilai_alternatif(laptop_id,kriteria_id,nilai) VALUES(4,1,25.00),(4,2,16),(4,3,90),(4,4,512),(4,5,1.12);
-- 5 Yoga Slim 7i Pro
INSERT INTO nilai_alternatif(laptop_id,kriteria_id,nilai) VALUES(5,1,16.50),(5,2,16),(5,3,88),(5,4,512),(5,5,1.40);
-- 6 IdeaPad 5 Pro 14
INSERT INTO nilai_alternatif(laptop_id,kriteria_id,nilai) VALUES(6,1,12.00),(6,2,16),(6,3,84),(6,4,512),(6,5,1.46);
-- 7 Legion 5i Gen 8
INSERT INTO nilai_alternatif(laptop_id,kriteria_id,nilai) VALUES(7,1,19.00),(7,2,16),(7,3,92),(7,4,512),(7,5,2.40);
-- 8 ThinkBook 14 Gen 5
INSERT INTO nilai_alternatif(laptop_id,kriteria_id,nilai) VALUES(8,1,13.50),(8,2,16),(8,3,86),(8,4,512),(8,5,1.40);
-- 9 IdeaPad Slim 5 Gen 8
INSERT INTO nilai_alternatif(laptop_id,kriteria_id,nilai) VALUES(9,1,11.50),(9,2,16),(9,3,83),(9,4,512),(9,5,1.46);
-- 10 Legion Slim 5i Gen 8
INSERT INTO nilai_alternatif(laptop_id,kriteria_id,nilai) VALUES(10,1,17.50),(10,2,16),(10,3,91),(10,4,512),(10,5,2.00);

-- ===== ASUS (id 11-20) =====
-- 11 VivoBook 14 A1405
INSERT INTO nilai_alternatif(laptop_id,kriteria_id,nilai) VALUES(11,1,7.20),(11,2,8),(11,3,75),(11,4,512),(11,5,1.50);
-- 12 VivoBook S 15 OLED
INSERT INTO nilai_alternatif(laptop_id,kriteria_id,nilai) VALUES(12,1,9.50),(12,2,16),(12,3,80),(12,4,512),(12,5,1.65);
-- 13 ZenBook 14 UX3402
INSERT INTO nilai_alternatif(laptop_id,kriteria_id,nilai) VALUES(13,1,15.00),(13,2,16),(13,3,89),(13,4,1000),(13,5,1.39);
-- 14 ZenBook Pro 14 OLED
INSERT INTO nilai_alternatif(laptop_id,kriteria_id,nilai) VALUES(14,1,20.00),(14,2,32),(14,3,91),(14,4,1000),(14,5,1.49);
-- 15 ROG Strix G15
INSERT INTO nilai_alternatif(laptop_id,kriteria_id,nilai) VALUES(15,1,22.00),(15,2,16),(15,3,94),(15,4,1000),(15,5,2.30);
-- 16 TUF Gaming A15
INSERT INTO nilai_alternatif(laptop_id,kriteria_id,nilai) VALUES(16,1,13.00),(16,2,16),(16,3,87),(16,4,512),(16,5,2.30);
-- 17 ExpertBook B9 OLED
INSERT INTO nilai_alternatif(laptop_id,kriteria_id,nilai) VALUES(17,1,24.00),(17,2,32),(17,3,90),(17,4,1000),(17,5,0.88);
-- 18 Chromebook Plus CX34
INSERT INTO nilai_alternatif(laptop_id,kriteria_id,nilai) VALUES(18,1,5.50),(18,2,8),(18,3,65),(18,4,128),(18,5,1.59);
-- 19 ProArt Studiobook 16
INSERT INTO nilai_alternatif(laptop_id,kriteria_id,nilai) VALUES(19,1,35.00),(19,2,64),(19,3,96),(19,4,2000),(19,5,2.40);
-- 20 ROG Zephyrus G14
INSERT INTO nilai_alternatif(laptop_id,kriteria_id,nilai) VALUES(20,1,21.00),(20,2,16),(20,3,93),(20,4,1000),(20,5,1.65);

-- ===== ACER (id 21-27) =====
-- 21 Aspire 5 A514-56
INSERT INTO nilai_alternatif(laptop_id,kriteria_id,nilai) VALUES(21,1,8.00),(21,2,16),(21,3,80),(21,4,512),(21,5,1.90);
-- 22 Swift Go 14 OLED
INSERT INTO nilai_alternatif(laptop_id,kriteria_id,nilai) VALUES(22,1,12.00),(22,2,16),(22,3,90),(22,4,512),(22,5,1.25);
-- 23 Nitro 5 AN515-58
INSERT INTO nilai_alternatif(laptop_id,kriteria_id,nilai) VALUES(23,1,11.50),(23,2,16),(23,3,84),(23,4,512),(23,5,2.45);
-- 24 Predator Helios 16
INSERT INTO nilai_alternatif(laptop_id,kriteria_id,nilai) VALUES(24,1,27.00),(24,2,32),(24,3,95),(24,4,1000),(24,5,2.60);
-- 25 Swift X 16
INSERT INTO nilai_alternatif(laptop_id,kriteria_id,nilai) VALUES(25,1,14.00),(25,2,16),(25,3,88),(25,4,1000),(25,5,1.85);
-- 26 Aspire 3 A315-59
INSERT INTO nilai_alternatif(laptop_id,kriteria_id,nilai) VALUES(26,1,5.00),(26,2,8),(26,3,62),(26,4,512),(26,5,1.78);
-- 27 Swift Edge 16
INSERT INTO nilai_alternatif(laptop_id,kriteria_id,nilai) VALUES(27,1,15.00),(27,2,32),(27,3,88),(27,4,1000),(27,5,1.17);

-- ===== HP (id 28-33) =====
-- 28 Pavilion 15
INSERT INTO nilai_alternatif(laptop_id,kriteria_id,nilai) VALUES(28,1,9.50),(28,2,16),(28,3,78),(28,4,1000),(28,5,1.96);
-- 29 Spectre x360 14
INSERT INTO nilai_alternatif(laptop_id,kriteria_id,nilai) VALUES(29,1,23.00),(29,2,16),(29,3,91),(29,4,1000),(29,5,1.41);
-- 30 OMEN 16
INSERT INTO nilai_alternatif(laptop_id,kriteria_id,nilai) VALUES(30,1,20.00),(30,2,16),(30,3,93),(30,4,512),(30,5,2.38);
-- 31 EliteBook 840 G10
INSERT INTO nilai_alternatif(laptop_id,kriteria_id,nilai) VALUES(31,1,22.00),(31,2,16),(31,3,89),(31,4,512),(31,5,1.37);
-- 32 HP Laptop 14s
INSERT INTO nilai_alternatif(laptop_id,kriteria_id,nilai) VALUES(32,1,6.00),(32,2,8),(32,3,67),(32,4,512),(32,5,1.47);
-- 33 Victus Gaming 15
INSERT INTO nilai_alternatif(laptop_id,kriteria_id,nilai) VALUES(33,1,10.50),(33,2,8),(33,3,81),(33,4,512),(33,5,2.29);

-- ===== DELL (id 34-38) =====
-- 34 Inspiron 14 5430
INSERT INTO nilai_alternatif(laptop_id,kriteria_id,nilai) VALUES(34,1,13.00),(34,2,16),(34,3,87),(34,4,512),(34,5,1.43);
-- 35 XPS 13 9340
INSERT INTO nilai_alternatif(laptop_id,kriteria_id,nilai) VALUES(35,1,22.00),(35,2,16),(35,3,92),(35,4,512),(35,5,1.17);
-- 36 XPS 15 9530
INSERT INTO nilai_alternatif(laptop_id,kriteria_id,nilai) VALUES(36,1,30.00),(36,2,32),(36,3,94),(36,4,1000),(36,5,1.86);
-- 37 G15 Gaming 5535
INSERT INTO nilai_alternatif(laptop_id,kriteria_id,nilai) VALUES(37,1,14.00),(37,2,16),(37,3,89),(37,4,512),(37,5,2.85);
-- 38 Latitude 5540
INSERT INTO nilai_alternatif(laptop_id,kriteria_id,nilai) VALUES(38,1,18.00),(38,2,16),(38,3,88),(38,4,512),(38,5,1.59);

-- ===== SAMSUNG (id 39-42) =====
-- 39 Galaxy Book3 Pro 14
INSERT INTO nilai_alternatif(laptop_id,kriteria_id,nilai) VALUES(39,1,16.50),(39,2,16),(39,3,90),(39,4,512),(39,5,1.17);
-- 40 Galaxy Book3 Ultra
INSERT INTO nilai_alternatif(laptop_id,kriteria_id,nilai) VALUES(40,1,32.00),(40,2,32),(40,3,95),(40,4,1000),(40,5,1.79);
-- 41 Galaxy Book3 360
INSERT INTO nilai_alternatif(laptop_id,kriteria_id,nilai) VALUES(41,1,14.00),(41,2,16),(41,3,86),(41,4,512),(41,5,1.51);
-- 42 Galaxy Book2 Pro
INSERT INTO nilai_alternatif(laptop_id,kriteria_id,nilai) VALUES(42,1,13.50),(42,2,16),(42,3,85),(42,4,512),(42,5,1.37);

-- ===== MSI (id 43-46) =====
-- 43 Modern 14 C7M
INSERT INTO nilai_alternatif(laptop_id,kriteria_id,nilai) VALUES(43,1,9.50),(43,2,16),(43,3,79),(43,4,512),(43,5,1.40);
-- 44 Katana 15 B12VGK
INSERT INTO nilai_alternatif(laptop_id,kriteria_id,nilai) VALUES(44,1,18.00),(44,2,16),(44,3,92),(44,4,512),(44,5,2.25);
-- 45 Creator M16
INSERT INTO nilai_alternatif(laptop_id,kriteria_id,nilai) VALUES(45,1,26.00),(45,2,32),(45,3,93),(45,4,1000),(45,5,2.00);
-- 46 Cyborg 15 A12VE
INSERT INTO nilai_alternatif(laptop_id,kriteria_id,nilai) VALUES(46,1,10.00),(46,2,16),(46,3,82),(46,4,512),(46,5,2.35);

-- ===== LAIN-LAIN (id 47-50) =====
-- 47 Huawei MateBook D 14
INSERT INTO nilai_alternatif(laptop_id,kriteria_id,nilai) VALUES(47,1,8.50),(47,2,16),(47,3,79),(47,4,512),(47,5,1.38);
-- 48 Xiaomi RedmiBook Pro 15
INSERT INTO nilai_alternatif(laptop_id,kriteria_id,nilai) VALUES(48,1,10.00),(48,2,16),(48,3,83),(48,4,512),(48,5,1.80);
-- 49 Microsoft Surface Laptop 5
INSERT INTO nilai_alternatif(laptop_id,kriteria_id,nilai) VALUES(49,1,20.00),(49,2,16),(49,3,89),(49,4,512),(49,5,1.29);
-- 50 LG Gram 14
INSERT INTO nilai_alternatif(laptop_id,kriteria_id,nilai) VALUES(50,1,17.00),(50,2,16),(50,3,87),(50,4,512),(50,5,0.99);
