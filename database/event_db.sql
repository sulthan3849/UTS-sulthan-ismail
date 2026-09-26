CREATE DATABASE IF NOT EXISTS uts_is63;
USE uts_is63;

CREATE TABLE IF NOT EXISTS event (
    id_event INT(11) AUTO_INCREMENT PRIMARY KEY,
    nama_event VARCHAR(100) NOT NULL,
    lokasi VARCHAR(50) NOT NULL,
    tanggal_event DATE NOT NULL,
    jumlah_peserta INT(11) NOT NULL
);
