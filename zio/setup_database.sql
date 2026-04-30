CREATE DATABASE IF NOT EXISTS db_zio;
USE db_zio;

CREATE TABLE IF NOT EXISTS pesan (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nama        VARCHAR(100)  NOT NULL,
    email       VARCHAR(150)  NOT NULL,
    tgl_lahir   DATE          NOT NULL,
    pesan       TEXT,
    waktu_kirim TIMESTAMP     DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS admin (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50)  NOT NULL,
    password VARCHAR(255) NOT NULL
);

INSERT INTO admin (username, password)
VALUES ('admin', MD5('admin123'));
