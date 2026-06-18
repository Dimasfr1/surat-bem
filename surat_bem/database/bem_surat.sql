CREATE DATABASE IF NOT EXISTS bem_surat;
USE bem_surat;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    role ENUM('Admin', 'TU', 'BPH', 'Departemen', 'Bidang', 'Staff') NOT NULL
);

-- Insert dummy data (Password semua: 12345, idealnya pakai password_hash di PHP)
INSERT INTO users (username, password, nama_lengkap, role) VALUES
('admin', '12345', 'Super Admin', 'Admin'),
('tu_fasilkom', '12345', 'Tata Usaha Fakultas', 'TU'),
('bph_bem', '12345', 'BPH BEM', 'BPH'),
('kadep_kominfo', '12345', 'Kepala Departemen', 'Departemen'),
('kabid_media', '12345', 'Kepala Bidang', 'Bidang'),
('staff_fasilkom', '12345', 'Staff BEM', 'Staff');

CREATE TABLE surat (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_pengaju INT NOT NULL,
    judul_surat VARCHAR(200) NOT NULL,
    file_surat VARCHAR(255) NOT NULL,
    status_approval INT DEFAULT 1, -- 1: Pending Bidang, 2: Dept, 3: BPH, 4: TU, 5: Accepted, -1: Revisi
    catatan_revisi TEXT NULL,
    tanggal_pengajuan TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_pengaju) REFERENCES users(id)
);