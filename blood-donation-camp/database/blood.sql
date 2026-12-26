-- BloodLink: database setup
-- Creates the `blood` database and the donor table used by the PHP files.
-- Import in phpMyAdmin (Import tab) or run:  mysql -u root -p < database/blood.sql

CREATE DATABASE IF NOT EXISTS blood
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE blood;

CREATE TABLE IF NOT EXISTS `blood donation` (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  Fullname   VARCHAR(100) NOT NULL,
  Email      VARCHAR(120) NOT NULL UNIQUE,
  Password   VARCHAR(255) NOT NULL,          -- long enough for password_hash() output
  Bloodgroup VARCHAR(3)   NOT NULL,          -- A+, A-, B+, B-, AB+, AB-, O+, O-
  Ph_Number  VARCHAR(15)  NOT NULL,
  City       VARCHAR(60)  NOT NULL
);
