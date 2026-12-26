
CREATE DATABASE IF NOT EXISTS concrete_curing_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE concrete_curing_db;


-- =====================================
-- 1. SENSOR READINGS TABLE
-- =====================================

CREATE TABLE IF NOT EXISTS sensor_readings (

    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    device_id VARCHAR(50) NOT NULL,

    temperature DECIMAL(8,2) NOT NULL,

    moisture_raw DECIMAL(10,2) NOT NULL,

    pump_status TINYINT UNSIGNED NOT NULL,

    water_liters DECIMAL(10,3) DEFAULT NULL,

    recorded_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_sensor_recorded (recorded_at),

    INDEX idx_sensor_device (device_id)

) ENGINE=InnoDB;


-- =====================================
-- 2. WATERING EVENTS TABLE
-- =====================================

CREATE TABLE IF NOT EXISTS watering_events (

    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    device_id VARCHAR(50) NOT NULL,

    event_type ENUM('ON', 'OFF') NOT NULL,

    event_time TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    duration_seconds INT UNSIGNED DEFAULT NULL,

    water_liters DECIMAL(10,3) DEFAULT NULL,

    INDEX idx_event_time (event_time),

    INDEX idx_event_device (device_id)

) ENGINE=InnoDB;
