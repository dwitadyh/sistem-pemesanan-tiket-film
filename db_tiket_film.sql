CREATE DATABASE IF NOT EXISTS db_tiket_film
    CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE db_tiket_film;

-- 1. Akun kasir
CREATE TABLE users (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    username     VARCHAR(50) NOT NULL UNIQUE,
    password     VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Master film
CREATE TABLE film (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    judul        VARCHAR(100) NOT NULL,
    genre        VARCHAR(50)  NOT NULL,
    durasi_menit INT          NOT NULL,
    rating_usia  VARCHAR(5)   NOT NULL,
    sinopsis     TEXT         NOT NULL
);

-- 3. Jadwal tayang (yang dijual)
CREATE TABLE jadwal (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    film_id        INT         NOT NULL,
    studio         VARCHAR(20) NOT NULL,
    tanggal_tayang DATE        NOT NULL,
    jam_tayang     TIME        NOT NULL,
    harga          INT         NOT NULL,
    sisa_kursi     INT         NOT NULL,
    FOREIGN KEY (film_id) REFERENCES film(id)
);

-- 4. Transaksi (data utama)
CREATE TABLE transaksi (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    kode_transaksi VARCHAR(30)  NOT NULL UNIQUE,
    tanggal        TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    user_id        INT          NOT NULL,
    nama_pelanggan VARCHAR(100) NOT NULL,
    total          INT          NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- 5. Detail transaksi (anak dari transaksi)
CREATE TABLE detail_transaksi (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    transaksi_id INT NOT NULL,
    jadwal_id    INT NOT NULL,
    jumlah       INT NOT NULL,
    harga_satuan INT NOT NULL,
    subtotal     INT NOT NULL,
    FOREIGN KEY (transaksi_id) REFERENCES transaksi(id) ON DELETE CASCADE,
    FOREIGN KEY (jadwal_id)    REFERENCES jadwal(id)
);