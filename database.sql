CREATE DATABASE IF NOT EXISTS perpustakaan;
USE perpustakaan;

CREATE TABLE IF NOT EXISTS buku (
  id INT AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR(150) NOT NULL,
  penulis VARCHAR(100) NOT NULL,
  edisi INT NOT NULL DEFAULT 1,
  stok INT NOT NULL DEFAULT 0
);

INSERT INTO buku (judul, penulis, edisi, stok) VALUES
('Laskar Pelangi', 'Andrea Hirata', 1, 5),
('Bumi Manusia', 'Pramoedya Ananta Toer', 1, 3);
