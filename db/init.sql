CREATE DATABASE IF NOT EXISTS sleeplog_db;
USE sleeplog_db;

CREATE TABLE IF NOT EXISTS sleep_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tanggal DATE NOT NULL,
    jam_tidur TIME NOT NULL,
    jam_bangun TIME NOT NULL,
    durasi_jam DECIMAL(4,2) NOT NULL,
    kualitas ENUM('Buruk', 'Cukup', 'Baik', 'Sangat Baik') NOT NULL,
    catatan VARCHAR(255) DEFAULT '',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Data contoh awal agar tampilan tidak kosong saat pertama dibuka
INSERT INTO sleep_logs (tanggal, jam_tidur, jam_bangun, durasi_jam, kualitas, catatan) VALUES
('2026-12-16', '23:00:00', '06:30:00', 7.50, 'Baik', 'Tidur nyenyak setelah olahraga sore'),
('2026-12-17', '00:30:00', '06:00:00', 5.50, 'Buruk', 'Begadang mengerjakan tugas kuliah');