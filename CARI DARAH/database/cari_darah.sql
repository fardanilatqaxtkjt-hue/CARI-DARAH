CREATE DATABASE IF NOT EXISTS cari_darah
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE cari_darah;

CREATE TABLE users (
  id_user INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','pendonor') NOT NULL DEFAULT 'pendonor',
  status ENUM('aktif','nonaktif','menunggu') NOT NULL DEFAULT 'menunggu',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE golongan_darah (
  id_golongan INT AUTO_INCREMENT PRIMARY KEY,
  golongan ENUM('A','B','AB','O') NOT NULL,
  rhesus ENUM('+','-') NOT NULL,
  deskripsi TEXT,
  UNIQUE KEY uniq_golongan_rhesus (golongan, rhesus)
) ENGINE=InnoDB;

CREATE TABLE pendonor (
  id_pendonor INT AUTO_INCREMENT PRIMARY KEY,
  id_user INT NOT NULL,
  nama_lengkap VARCHAR(120) NOT NULL,
  nik VARCHAR(30) NOT NULL UNIQUE,
  jenis_kelamin ENUM('Laki-laki','Perempuan') NOT NULL,
  tanggal_lahir DATE NOT NULL,
  golongan_darah ENUM('A','B','AB','O') NOT NULL,
  rhesus ENUM('+','-') NOT NULL,
  no_hp VARCHAR(25) NOT NULL,
  alamat TEXT NOT NULL,
  kecamatan VARCHAR(100) NOT NULL,
  kota VARCHAR(100) NOT NULL,
  provinsi VARCHAR(100) NOT NULL DEFAULT 'Aceh',
  berat_badan DECIMAL(5,2),
  status_ketersediaan ENUM('tersedia','tidak tersedia','menunggu verifikasi') NOT NULL DEFAULT 'menunggu verifikasi',
  tanggal_daftar DATE NOT NULL DEFAULT (CURRENT_DATE),
  CONSTRAINT fk_pendonor_user FOREIGN KEY (id_user) REFERENCES users(id_user)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE permintaan_darah (
  id_permintaan INT AUTO_INCREMENT PRIMARY KEY,
  nama_pasien VARCHAR(120) NOT NULL,
  nama_pemohon VARCHAR(120) NOT NULL,
  golongan_darah ENUM('A','B','AB','O') NOT NULL,
  rhesus ENUM('+','-') NOT NULL,
  jumlah_kantong INT NOT NULL DEFAULT 1,
  rumah_sakit VARCHAR(150) NOT NULL,
  lokasi TEXT NOT NULL,
  kontak_pemohon VARCHAR(25) NOT NULL,
  tingkat_urgensi ENUM('normal','mendesak','sangat mendesak') NOT NULL DEFAULT 'normal',
  status_permintaan ENUM('menunggu','diproses','selesai','dibatalkan') NOT NULL DEFAULT 'menunggu',
  tanggal_permintaan TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE riwayat_donor (
  id_riwayat INT AUTO_INCREMENT PRIMARY KEY,
  id_pendonor INT NOT NULL,
  tanggal_donor DATE NOT NULL,
  lokasi_donor VARCHAR(150) NOT NULL,
  jumlah_donor VARCHAR(20) NOT NULL,
  keterangan TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_riwayat_pendonor FOREIGN KEY (id_pendonor) REFERENCES pendonor(id_pendonor)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE stok_darah (
  id_stok INT AUTO_INCREMENT PRIMARY KEY,
  golongan_darah ENUM('A','B','AB','O') NOT NULL,
  rhesus ENUM('+','-') NOT NULL,
  jumlah_kantong INT NOT NULL DEFAULT 0,
  lokasi_penyimpanan VARCHAR(150) NOT NULL,
  tanggal_update TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO users (nama, email, password, role, status) VALUES
('Admin Cari Darah', 'admin@caridarah.local', '$2y$10$contohhashpasswordadmin', 'admin', 'aktif'),
('Ahmad Fauzi', 'ahmad@email.com', '$2y$10$contohhashpasswordpendonor', 'pendonor', 'aktif'),
('Siti Rahmah', 'siti@email.com', '$2y$10$contohhashpasswordpendonor', 'pendonor', 'aktif'),
('Munawar Khalil', 'munawar@email.com', '$2y$10$contohhashpasswordpendonor', 'pendonor', 'aktif');

INSERT INTO golongan_darah (golongan, rhesus, deskripsi) VALUES
('A', '+', 'Golongan darah A rhesus positif'),
('A', '-', 'Golongan darah A rhesus negatif'),
('B', '+', 'Golongan darah B rhesus positif'),
('B', '-', 'Golongan darah B rhesus negatif'),
('AB', '+', 'Golongan darah AB rhesus positif'),
('AB', '-', 'Golongan darah AB rhesus negatif'),
('O', '+', 'Golongan darah O rhesus positif'),
('O', '-', 'Golongan darah O rhesus negatif');

INSERT INTO pendonor
(id_user, nama_lengkap, nik, jenis_kelamin, tanggal_lahir, golongan_darah, rhesus, no_hp, alamat, kecamatan, kota, provinsi, berat_badan, status_ketersediaan) VALUES
(2, 'Ahmad Fauzi', '1171010101900001', 'Laki-laki', '1990-01-01', 'A', '+', '0812-1111-2222', 'Syiah Kuala', 'Syiah Kuala', 'Banda Aceh', 'Aceh', 65.00, 'tersedia'),
(3, 'Siti Rahmah', '1171010202920002', 'Perempuan', '1992-02-02', 'O', '+', '0813-3333-4444', 'Darul Imarah', 'Darul Imarah', 'Aceh Besar', 'Aceh', 58.00, 'tersedia'),
(4, 'Munawar Khalil', '1171010303880003', 'Laki-laki', '1988-03-03', 'B', '-', '0812-5555-6666', 'Kuta Alam', 'Kuta Alam', 'Banda Aceh', 'Aceh', 70.00, 'tersedia');

INSERT INTO permintaan_darah
(nama_pasien, nama_pemohon, golongan_darah, rhesus, jumlah_kantong, rumah_sakit, lokasi, kontak_pemohon, tingkat_urgensi, status_permintaan) VALUES
('Rahmad', 'Ali', 'O', '+', 3, 'RSUDZA Banda Aceh', 'Ruang rawat intensif', '0812-9999-1111', 'sangat mendesak', 'diproses'),
('Nuraini', 'Yusra', 'A', '+', 2, 'RS Meuraxa', 'IGD', '0812-2222-3333', 'mendesak', 'menunggu'),
('Fahri', 'Nanda', 'B', '-', 1, 'RS Tgk Fakinah', 'Ruang rawat inap', '0812-4444-5555', 'normal', 'selesai');

INSERT INTO riwayat_donor (id_pendonor, tanggal_donor, lokasi_donor, jumlah_donor, keterangan) VALUES
(1, '2026-06-10', 'PMI Banda Aceh', '350 ml', 'Donor rutin'),
(2, '2026-05-01', 'Kegiatan kampus', '250 ml', 'Kegiatan sosial'),
(3, '2026-04-18', 'PMI Aceh Besar', '350 ml', 'Kondisi sehat');

INSERT INTO stok_darah (golongan_darah, rhesus, jumlah_kantong, lokasi_penyimpanan) VALUES
('A', '+', 18, 'PMI Banda Aceh'),
('B', '+', 14, 'PMI Banda Aceh'),
('AB', '+', 5, 'PMI Banda Aceh'),
('O', '+', 22, 'PMI Banda Aceh');
