<?php
require_once 'db.php';

$patient = null;
$history = [];

if (isset($_GET['patientid']) && !empty($_GET['patientid'])) {
    $patientid = $_GET['patientid'];
    
    $stmt = $conn->prepare("SELECT * FROM patient WHERE patientid = ?");
    $stmt->execute([$patientid]);
    $patient = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($patient) {
        $stmtHistory = $conn->prepare("
            SELECT c.description as complaint, t.description as treatment, d_staff.staffname as doctor, pt.datestart, pt.dateend 
            FROM patienttreatment pt
            JOIN complaint c ON pt.complaintid = c.complaintid
            JOIN treatment t ON pt.treatmentid = t.treatmentid
            JOIN doctor d ON pt.doctorid = d.doctorid
            JOIN staff d_staff ON d.staffid = d_staff.staffid
            WHERE pt.patientid = ?
        ");
        $stmtHistory->execute([$patientid]);
        $history = $stmtHistory->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Patient Record - Ivor Paine Memorial Hospital</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="header-top">
            <span class="logo">HMS</span>
            <span class="hospital-name">Ivor Paine Memorial Hospital</span>
            <span class="contact-info">Emergency: 911 | Contact: +1 800-123-4567</span>
        </div>
        <div class="header-bottom">
            <p>Advanced Healthcare Management System</p>
        </div>
    </header>
    <nav>
        <a href="index.php">Home</a>
        <a href="patient_record.php">Patient Record</a>
        <a href="ward_record.php">Ward Record</a>
        <a href="consultant_record.php">Consultant Record</a>
        <a href="reports.php">Reports</a>
    </nav>
    <div class="container">
        <h2>Patient Record</h2>
        <form method="GET" action="">
            <div class="form-group">
                <label for="patientid">Input Patient No:</label>
                <input type="number" id="patientid" name="patientid" required>
            </div>
            <button type="submit">Search</button>
        </form>

        <?php if (isset($_GET['patientid'])): ?>
            <?php if ($patient): ?>
                <h3>Patient Details</h3>
                <p><strong>Patient No:</strong> <?php echo htmlspecialchars($patient['patientid']); ?></p>
                <p><strong>Patient Name:</strong> <?php echo htmlspecialchars($patient['name']); ?></p>
                <p><strong>Date of Birth:</strong> <?php echo htmlspecialchars($patient['dateofbirth']); ?></p>
                
                <h3>Medical History</h3>
                <?php if (count($history) > 0): ?>
                    <table>
                        <tr>
                            <th>Complaint</th>
                            <th>Treatment</th>
                            <th>Doctor</th>
                            <th>Date Started</th>
                            <th>Date Ended</th>
                        </tr>
                        <?php foreach ($history as $row): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['complaint']); ?></td>
                            <td><?php echo htmlspecialchars($row['treatment']); ?></td>
                            <td><?php echo htmlspecialchars($row['doctor']); ?></td>
                            <td><?php echo htmlspecialchars($row['datestart']); ?></td>
                            <td><?php echo htmlspecialchars($row['dateend']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                <?php else: ?>
                    <p>No medical history found for this patient.</p>
                <?php endif; ?>
            <?php else: ?>
                <p class="error">Patient not found.</p>
            <?php endif; ?>
        <?php endif; ?>
    </div>
    <footer>
        <p>&copy; <?php echo date("Y"); ?> Ivor Paine Memorial Hospital. All Rights Reserved.</p>
        <p>123 Medical Avenue, Health City, HC 45678</p>
        <p>Privacy Policy | Terms of Service | Staff Portal</p>
    </footer>
</body>
</html>
