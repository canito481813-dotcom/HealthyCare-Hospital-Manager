<?php
require 'config.php';

// INSE

if (isset($_POST['add_patient'])) {
    $full_name = $_POST['full_name'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $contact_number = $_POST['contact_number'];

    $stmt = $pdo->prepare("INSERT INTO patients (full_name, age, gender, contact_number) VALUES (?, ?, ?, ?)");
    $stmt->execute([$full_name, $age, $gender, $contact_number]);
    header("Location: landing.php");
    exit;
}

if (isset($_POST['add_consultation'])) {
    $patient_id = $_POST['patient_id'];
    $doctor_name = $_POST['doctor_name'];
    $consultation_date = $_POST['consultation_date'];
    $diagnosis = $_POST['diagnosis'];
    $treatment = $_POST['treatment'];

    $stmt = $pdo->prepare("INSERT INTO consultations (patient_id, doctor_name, consultation_date, diagnosis, treatment) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$patient_id, $doctor_name, $consultation_date, $diagnosis, $treatment]);
    header("Location: landing.php");
    exit;
}


$patients = $pdo->query("SELECT patient_id, full_name FROM patients ORDER BY full_name")->fetchAll(PDO::FETCH_ASSOC);
?>

<html>
<head>
    <title>Add New Record</title>
</head>

<body>
    <h2>Add New Record</h2>
    <a href="landing.php">Back to Home</a>

    <?php if (!isset($_GET['type']) || $_GET['type'] == 'patient'): ?>
    <div class="form-section">
        <h3>Add New Patient</h3>
        <form method="POST">
            <label>Full Name:</label>
            <input type="text" name="full_name" required>

            <label>Age:</label>
            <input type="number" name="age" required>

            <label>Gender:</label>
            <select name="gender" required>
                <option value="">Select Gender</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
            </select>

            <label>Contact Number:</label>
            <input type="text" name="contact_number" required>

            <button type="submit" name="add_patient">Add Patient</button>
        </form>
    </div>
    <?php endif; ?>

    <?php if (!isset($_GET['type']) || $_GET['type'] == 'consultation'): ?>
    <div class="form-section">
        <h3>Add New Consultation</h3>
        <form method="POST">
            <label>Patient:</label>
            <select name="patient_id" required>
                <option value="">Select Patient</option>
                <?php foreach ($patients as $patient): ?>
                    <option value="<?php echo $patient['patient_id']; ?>"><?php echo $patient['full_name']; ?></option>
                <?php endforeach; ?>
            </select>

            <label>Doctor Name:</label>
            <input type="text" name="doctor_name" required>

            <label>Consultation Date:</label>
            <input type="date" name="consultation_date" required>

            <label>Diagnosis:</label>
            <textarea name="diagnosis" required></textarea>

            <label>Treatment:</label>
            <textarea name="treatment" required></textarea>

            <button type="submit" name="add_consultation">Add Consultation</button>
        </form>
    </div>
    <?php endif; ?>
</body>
</html>