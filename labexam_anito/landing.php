<?php
require 'config.php';


$stmt = $pdo->query("
    SELECT c.consultation_id, p.full_name, p.age, p.gender, p.contact_number,
           c.doctor_name, c.consultation_date, c.diagnosis, c.treatment
    FROM consultations c
    INNER JOIN patients p ON c.patient_id = p.patient_id
    ORDER BY c.consultation_date DESC
");
$consultations = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<html>
<head>
    <title>HealthyCare Hospital - Patient Management System</title>
</head>

<body>
    <h2>HealthyCare Hospital - Patient Management System</h2>

    <div class="actions">
        <a href="insert.php?type=patient">Add New Patient</a>
        <a href="insert.php?type=consultation">Add New Consultation</a>
        <a href="select.php">View All Records</a>
    </div>

    <h3>Consultation Records</h3>
    <table>
        <tr>
            <th>Consultation ID</th>
            <th>Patient Name</th>
            <th>Age</th>
            <th>Gender</th>
            <th>Contact</th>
            <th>Doctor</th>
            <th>Date</th>
            <th>Diagnosis</th>
            <th>Treatment</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($consultations as $consultation): ?>
        <tr>
            <td><?php echo $consultation['consultation_id']; ?></td>
            <td><?php echo $consultation['full_name']; ?></td>
            <td><?php echo $consultation['age']; ?></td>
            <td><?php echo $consultation['gender']; ?></td>
            <td><?php echo $consultation['contact_number']; ?></td>
            <td><?php echo $consultation['doctor_name']; ?></td>
            <td><?php echo $consultation['consultation_date']; ?></td>
            <td><?php echo $consultation['diagnosis']; ?></td>
            <td><?php echo $consultation['treatment']; ?></td>
            <td>
                <a href="update.php?id=<?php echo $consultation['consultation_id']; ?>&type=consultation">Edit Consultation</a> |
                <a href="update.php?id=<?php echo $consultation['patient_id']; ?>&type=patients">Edit Patient</a> |
                <a href="delete.php?id=<?php echo $consultation['consultation_id']; ?>&type=consultation" onclick="return confirm('Are you sure you want to delete this consultation?')">Delete Consultation</a> |
                <a href="delete.php?id=<?php echo $consultation['patient_id']; ?>&type=patients" onclick="return confirm('Are you sure you want to delete this patient and all their consultations?')">Delete Patient</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>