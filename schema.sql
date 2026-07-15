-- ==========================================
-- โครงสร้างฐานข้อมูลระบบตรวจไซต์งาน
-- นำเข้าไฟล์นี้ผ่าน phpMyAdmin หรือคำสั่ง mysql -u root -p < schema.sql
-- ==========================================
CREATE DATABASE IF NOT EXISTS site_inspection CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE site_inspection;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') NOT NULL DEFAULT 'user',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS checkins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    site_name VARCHAR(200) NOT NULL,
    note TEXT NULL,
    status ENUM('pending', 'approved', 'rejected') NOT NULL DEFAULT 'pending',
    checkin_time DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    approved_by INT NULL,
    approved_at DATETIME NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (approved_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- หมายเหตุ: หลังจากสร้างตารางแล้ว ให้เปิดไฟล์ setup.php ผ่านเบราว์เซอร์
-- เพียงครั้งเดียวเพื่อสร้างบัญชีแอดมินคนแรก (ไฟล์จะลบตัวเองไม่ได้ กรุณาลบทิ้งหลังใช้งาน)
