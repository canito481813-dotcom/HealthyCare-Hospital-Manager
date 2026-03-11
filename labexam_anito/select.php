<?php
require 'config.php';


$patients = $pdo->query("SELECT * FROM patients ORDER BY full_name")->fetchAll(PDO::FETCH_ASSOC);


$consultations = $pdo->query("
    SELECT c.*, p.full_name, p.age, p.gender, p.contact_number
    FROM consultations c
    INNER JOIN patients p ON c.patient_id = p.patient_id
    ORDER BY c.consultation_date DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<html>
<head>
    <title>View Records</title>
</head>

<body>
    <h2>View All Records</h2>
    <a href="landing.php">Back to Home</a>

    <div class="section">
        <h3>Patients</h3>
        <table>
            <tr>
                <th>Patient ID</th>
                <th>Full Name</th>
                <th>Age</th>
                <th>Gender</th>
                <th>Contact Number</th>
            </tr>
            <?php foreach ($patients as $patient): ?>
            <tr>
                <td><?php echo $patient['patient_id']; ?></td>
                <td><?php echo $patient['full_name']; ?></td>
                <td><?php echo $patient['age']; ?></td>
                <td><?php echo $patient['gender']; ?></td>
                <td><?php echo $patient['contact_number']; ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <div class="section">
        <h3>Consultations</h3>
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
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</body>
</html>