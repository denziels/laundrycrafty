CREATE DATABASE laundrycrafty;
USE laundrycrafty;

CREATE TABLE user (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50),
  password VARCHAR(255)
);

CREATE TABLE pelanggan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100),
  no_hp VARCHAR(20),
  alamat VARCHAR(255)
);

CREATE TABLE transaksi (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_pelanggan INT,
  tanggal DATE,
  berat DECIMAL(10,2),
  harga_per_kg DECIMAL(10,2),
  total DECIMAL(10,2),
  status VARCHAR(50),
  FOREIGN KEY (id_pelanggan) REFERENCES pelanggan(id)
);

-- akun login (username: admin, password: admin)
INSERT INTO user (username, password) VALUES ('admin', 'admin');