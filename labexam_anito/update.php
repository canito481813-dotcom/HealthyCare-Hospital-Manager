<?php
require 'config.php';

// UPDATE orders
if (isset($_POST['update_patiens'])) {
    $patient_id = $_POST['patient_id'];
    $full_name = $_POST['full_name'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $contact_number = $_POST['contact_number'];

    $stmt = $pdo->prepare("UPDATE patients SET full_name = ?, age = ?, gender = ?, contact_number = ? WHERE patient_id = ?");
    $stmt->execute([$full_name, $age, $gender, $contact_number, $patient_id]);
    header("Location: landing.php");
    exit;
}

// UPDATE 

if (isset($_POST['update_consultations'])) {
    $consultation_id = $_POST['consultation_id'];
    $patient_id = $_POST['patient_id'];
    $doctor_name = $_POST['doctor_name'];
    $consultation_date = $_POST['consultation_date'];
    $diagnosis = $_POST['diagnosis'];
    $treatment = $_POST['treatment'];

    $stmt = $pdo->prepare("UPDATE consultations SET patient_id = ?, doctor_name = ?, consultation_date = ?, diagnosis = ?, treatment = ? WHERE consultation_id = ?");
    $stmt->execute([$patient_id, $doctor_name, $consultation_date, $diagnosis, $treatment, $consultation_id]);
    header("Location: landing.php");
    exit;
}


$type = $_GET['type'] ?? '';
$id = $_GET['id'] ?? '';

if ($type == 'patient' && $id) {
    $stmt = $pdo->prepare("SELECT * FROM patients WHERE patient_id = ?");
    $stmt->execute([$id]);
    $record = $stmt->fetch(PDO::FETCH_ASSOC);
}

elseif ($type == 'consultations' && $id) {
    $stmt = $pdo->prepare("
        SELECT c.*, p.full_name
        FROM consultations c
        JOIN patients p ON c.patient_id = p.patient_id
        WHERE c.consultation_id = ?
    ");
    $stmt->execute([$id]);
    $record = $stmt->fetch(PDO::FETCH_ASSOC);
}


$patients = $pdo->query("SELECT patient_id, full_name FROM patients ORDER BY full_name")->fetchAll(PDO::FETCH_ASSOC);
?>

