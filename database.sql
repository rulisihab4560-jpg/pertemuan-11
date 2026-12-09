CREATE DATABASE IF NOT EXISTS pbo_pertemuan11
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE pbo_pertemuan11;

CREATE TABLE IF NOT EXISTS buku (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(150) NOT NULL,
    penulis VARCHAR(100) NOT NULL,
    tahun INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO buku (judul, penulis, tahun) VALUES
    ('Laskar Pelangi', 'Andrea Hirata', 2005),
    ('Bumi Manusia', 'Pramoedya Ananta Toer', 1980),
    ('Negeri 5 Menara', 'Ahmad Fuadi', 2009);
