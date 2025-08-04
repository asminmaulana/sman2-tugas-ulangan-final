CREATE DATABASE IF NOT EXISTS sman2;
USE sman2;

CREATE TABLE siswa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    kelas VARCHAR(10),
    password VARCHAR(50)
);

CREATE TABLE tugas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_siswa VARCHAR(100),
    file VARCHAR(255),
    nilai INT DEFAULT NULL
);

CREATE TABLE ulangan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    soal TEXT,
    a TEXT,
    b TEXT,
    c TEXT,
    d TEXT,
    e TEXT,
    jawaban VARCHAR(1)
);

CREATE TABLE jawaban (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_siswa VARCHAR(100),
    soal_id INT,
    jawaban VARCHAR(1),
    benar TINYINT(1)
);

CREATE TABLE presensi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_siswa VARCHAR(100),
    waktu DATETIME DEFAULT CURRENT_TIMESTAMP
);