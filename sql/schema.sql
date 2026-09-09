-- sql/schema.sql
-- UniVehicleRental database schema (MVP).
-- Run via: mysql -u root < schema.sql

-- Create database (safe to re-run).
CREATE DATABASE IF NOT EXISTS `uitm_vehicle_rental`
    DEFAULT CHARACTER SET utf8mb4
    DEFAULT COLLATE utf8mb4_unicode_ci;

USE `uitm_vehicle_rental`;

-- Primary table: rental_forms
-- See ARCHITECTURE.md §4.1 for column-by-column rationale.
CREATE TABLE IF NOT EXISTS `rental_forms` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `reference_no` VARCHAR(20) UNIQUE NOT NULL,

    -- Section A: Vehicle
    `vehicle_type` ENUM('Bas', 'Lori') NOT NULL,
    `registration_number` VARCHAR(20) DEFAULT NULL,

    -- Section B: Applicant
    `applicant_name` VARCHAR(150) NOT NULL,
    `position` VARCHAR(100) DEFAULT NULL,
    `department` VARCHAR(150) DEFAULT NULL,
    `programme` VARCHAR(255) DEFAULT NULL,
    `applicant_id` VARCHAR(30) NOT NULL,
    `contact_phone` VARCHAR(20) NOT NULL,

    -- Section C: Rental Schedule
    `rental_date` DATE NOT NULL,
    `rental_end_date` DATE DEFAULT NULL,
    `time_from` TIME NOT NULL,
    `time_until` TIME NOT NULL,
    `waiting_place` VARCHAR(255) NOT NULL,
    `departure_time` TIME NOT NULL,
    `return_time` TIME NOT NULL,
    `destination` TEXT NOT NULL,

    -- Section D: Office-Use Cost Inputs
    `actual_km` INT UNSIGNED DEFAULT NULL,
    `actual_hours` DECIMAL(6,2) DEFAULT NULL,
    `current_diesel_price` DECIMAL(6,2) DEFAULT NULL,
    `current_petrol_price` DECIMAL(6,2) DEFAULT NULL,

    -- Calculated Costs
    `rental_cost` DECIMAL(10,2) DEFAULT NULL,
    `fuel_cost` DECIMAL(10,2) DEFAULT NULL,
    `maintenance_cost` DECIMAL(10,2) DEFAULT NULL,
    `grand_total` DECIMAL(10,2) DEFAULT NULL,

    -- Office-Use Approval
    `applicant_signature_date` DATE DEFAULT NULL,
    `applicant_notes` TEXT DEFAULT NULL,
    `officer_signature_date` DATE DEFAULT NULL,
    `officer_remarks` TEXT DEFAULT NULL,
    `approval_status` ENUM('Pending', 'Approved', 'Rejected') NOT NULL DEFAULT 'Pending',
    `driver_1_name` VARCHAR(150) DEFAULT NULL,
    `driver_2_name` VARCHAR(150) DEFAULT NULL,

    -- Metadata
    `submitted_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `ip_address` VARCHAR(45) DEFAULT NULL,

    INDEX `idx_reference` (`reference_no`),
    INDEX `idx_applicant_id` (`applicant_id`),
    INDEX `idx_rental_date` (`rental_date`),
    INDEX `idx_approval_status` (`approval_status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Users table — reserved for future SSO integration. Empty in MVP.
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `staff_id` VARCHAR(30) UNIQUE NOT NULL,
    `full_name` VARCHAR(150) NOT NULL,
    `email` VARCHAR(150) DEFAULT NULL,
    `role` ENUM('Applicant', 'Officer', 'Driver', 'Admin') NOT NULL DEFAULT 'Applicant',
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;