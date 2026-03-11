<?php
require 'config.php';

try {
    $pdo->exec("CREATE TABLE IF NOT EXISTS patients (
        patient_id INT PRIMARY KEY AUTO_INCREMENT,
        full_name VARCHAR(100) NOT NULL,
        age INT NOT NULL,
        gender VARCHAR(10) NOT NULL,
        contact_number VARCHAR(20) NOT NULL
    )");
    $pdo->exec("CREATE TABLE IF NOT EXISTS consultations (
        consultation_id INT PRIMARY KEY AUTO_INCREMENT,
        patient_id INT NOT NULL,
        doctor_name VARCHAR(100) NOT NULL,
        consultation_date DATE NOT NULL,
        diagnosis VARCHAR(255) NOT NULL,
        treatment VARCHAR(255) NOT NULL,
        FOREIGN KEY (patient_id) REFERENCES patients(patient_id) ON DELETE CASCADE
    )");

    echo "Tables created successfully!";
} catch (PDOException $e) {
    die("Error creating tables: " . $e->getMessage());
}
?>