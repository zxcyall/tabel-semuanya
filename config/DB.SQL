-- Database: joki_management

CREATE DATABASE IF NOT EXISTS joki_management;
USE joki_management;

-- Tabel Referrals (Sales)
CREATE TABLE referrals (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_sales VARCHAR(100) NOT NULL,
    code_live VARCHAR(50) UNIQUE NOT NULL,
    code_general VARCHAR(50) UNIQUE NOT NULL,
    total_komisi DECIMAL(15,2) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Projects
CREATE TABLE projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_transaksi VARCHAR(4) NOT NULL,
    nama_customer VARCHAR(100) NOT NULL,
    deadline DATE NOT NULL,
    status ENUM('LUNAS', 'DP', 'MISSING', 'REVISI') NOT NULL,
    dp_amount DECIMAL(15,2) DEFAULT 0,
    pajak DECIMAL(15,2) NOT NULL,
    total_price DECIMAL(15,2) NOT NULL,
    fee DECIMAL(15,2) NOT NULL,
    margin DECIMAL(15,2) NOT NULL,
    worker VARCHAR(100) NOT NULL,
    code_referral VARCHAR(50),
    referral_type ENUM('LIVE', 'GENERAL'),
    sales_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (sales_id) REFERENCES referrals(id) ON DELETE SET NULL
);

-- Tabel Cashflow
CREATE TABLE cashflow (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tanggal DATE NOT NULL,
    tipe ENUM('PEMASUKAN', 'PENGELUARAN') NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    jumlah DECIMAL(15,2) NOT NULL,
    keterangan TEXT,
    saldo_awal DECIMAL(15,2) NOT NULL,
    saldo_akhir DECIMAL(15,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert data sample
INSERT INTO referrals (nama_sales, code_live, code_general) VALUES
('Ahmad Rizki', 'LIVE001', 'GEN001'),
('Siti Nurhaliza', 'LIVE002', 'GEN002');