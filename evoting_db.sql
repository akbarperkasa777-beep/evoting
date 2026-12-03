CREATE DATABASE IF NOT EXISTS evoting_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE evoting_db;

SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS votes;
DROP TABLE IF EXISTS voters;
DROP TABLE IF EXISTS candidates;
DROP TABLE IF EXISTS settings;
DROP TABLE IF EXISTS admins;
SET FOREIGN_KEY_CHECKS=1;

CREATE TABLE admins (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  username VARCHAR(50) NOT NULL,
  password VARCHAR(255) NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_admin_username (username)
) ENGINE=InnoDB;

CREATE TABLE candidates (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nomor_urut INT UNSIGNED NOT NULL,
  nama VARCHAR(100) NOT NULL,
  kelas VARCHAR(30) NOT NULL,
  foto VARCHAR(255) NULL,
  visi TEXT NOT NULL,
  misi TEXT NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_candidate_number (nomor_urut)
) ENGINE=InnoDB;

CREATE TABLE voters (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nama VARCHAR(100) NOT NULL,
  kelas VARCHAR(30) NOT NULL,
  token VARCHAR(50) NOT NULL,
  rfid_uid VARCHAR(100) NULL,
  status_memilih TINYINT NOT NULL DEFAULT 0,
  PRIMARY KEY (id),
  UNIQUE KEY uq_voter_token (token),
  UNIQUE KEY uq_voter_rfid (rfid_uid),
  CONSTRAINT chk_voter_status CHECK (status_memilih IN (0,1))
) ENGINE=InnoDB;

CREATE TABLE votes (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  voter_id INT UNSIGNED NOT NULL,
  candidate_id INT UNSIGNED NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_vote_voter (voter_id),
  CONSTRAINT fk_vote_voter FOREIGN KEY (voter_id) REFERENCES voters(id) ON DELETE CASCADE,
  CONSTRAINT fk_vote_candidate FOREIGN KEY (candidate_id) REFERENCES candidates(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE settings (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  status_pemilihan ENUM('dibuka','ditutup') NOT NULL DEFAULT 'dibuka',
  PRIMARY KEY (id)
) ENGINE=InnoDB;

INSERT INTO admins (username, password) VALUES
('admin', '$2y$10$l.h4mufHVL1RKrFrszNoUeDh1jOTCYBF6SavHjnnRR3NDWgiZH5Sy');

INSERT INTO candidates (nomor_urut, nama, kelas, foto, visi, misi) VALUES
(1, 'Alya Putri', 'XII RPL 1', NULL, 'Menjadikan organisasi aktif, kreatif, dan kolaboratif.', 'Mengadakan pelatihan berkala dan kegiatan literasi digital.'),
(2, 'Bima Pratama', 'XII RPL 2', NULL, 'Mewujudkan organisasi yang disiplin, terbuka, dan berprestasi.', 'Memperkuat kerja sama antaranggota dan kegiatan sosial.'),
(3, 'Citra Nirmala', 'XII TJK 1', NULL, 'Membangun organisasi inovatif yang bermanfaat bagi sekolah.', 'Mengembangkan program lingkungan dan teknologi siswa.');

INSERT INTO voters (nama, kelas, token, rfid_uid, status_memilih) VALUES
('Siswa Contoh 1', 'XII RPL 1', 'EVOTE001', 'RFID001', 0),
('Siswa Contoh 2', 'XII RPL 1', 'EVOTE002', 'RFID002', 0),
('Siswa Contoh 3', 'XII RPL 2', 'EVOTE003', NULL, 0),
('Siswa Contoh 4', 'XII RPL 2', 'EVOTE004', 'RFID004', 0);

INSERT INTO settings (status_pemilihan) VALUES ('dibuka');
