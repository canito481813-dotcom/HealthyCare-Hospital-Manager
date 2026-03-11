<?php
require 'config.php';

$type = $_GET['type'] ?? '';
$id = $_GET['id'] ?? '';

if ($type == 'patients' && $id) {
    $stmt = $pdo->prepare("DELETE FROM patients WHERE patient_id = ?");
    $stmt->execute([$id]);
    header("Location: landing.php");
    exit;
} 

elseif ($type == 'consultations' && $id) {
    $stmt = $pdo->prepare("DELETE FROM consultations WHERE consultation_id = ?");
    $stmt->execute([$id]);
    header("Location: landing.php");
    exit;
} 

else {
    header("Location: landing.php");
    exit;
}
?>