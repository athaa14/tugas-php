-- Database dan tabel untuk daftar ikan LautKita
-- Host: localhost | User: root | Password: (kosong) | DB: db_ikan

CREATE DATABASE IF NOT EXISTS db_ikan;
USE db_ikan;

DROP TABLE IF EXISTS ikan;

CREATE TABLE ikan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    kesegaran TINYINT NOT NULL COMMENT '1=Sangat Segar, 2=Segar, 3=Perlu Segera Dijual',
    stok INT NOT NULL DEFAULT 0
);

-- Isi record (minimal 7 data)
INSERT INTO ikan (nama, kesegaran, stok) VALUES
('Ikan Tuna', 1, 35),
('Ikan Kakap', 2, 0),
('Udang Vaname', 3, 12),
('Ikan Tongkol', 1, 8),
('Cumi-cumi', 2, 18),
('Ikan Kembung', 1, 25),
('Ikan Layur', 2, 10);
