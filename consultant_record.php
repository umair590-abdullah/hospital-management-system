<?php
require_once 'db.php';

$doctor = null;
$experience = [];
$reviews = [];

if (isset($_GET['staffno']) && !empty($_GET['staffno'])) {
    $staffno = $_GET['staffno'];
    
    $stmt = $conn->prepare("
        SELECT d.doctorid, s.staffid, s.staffname, d.position, d.dateofjoin 
        FROM doctor d
        JOIN staff s ON d.staffid = s.staffid
        WHERE s.staffid = ?
    ");
    $stmt->execute([$staffno]);
    $doctor = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($doctor) {
        $stmtExp = $conn->prepare("SELECT * FROM doctorexperience WHERE doctorid = ? ORDER BY fromdate");
        $stmtExp->execute([$doctor['doctorid']]);
        $experience = $stmtExp->fetchAll(PDO::FETCH_ASSOC);

        $stmtRev = $conn->prepare("SELECT * FROM performancereview WHERE doctorid = ? ORDER BY reviewdate");
        $stmtRev->execute([$doctor['doctorid']]);
        $reviews = $stmtRev->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Consultant Team Record - Ivor Paine Memorial Hospital</title>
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
        <h2>Consultant Team Record</h2>
        <form method="GET" action="">
            <div class="form-group">
                <label for="staffno">Input Doctor Staff No:</label>
                <input type="number" id="staffno" name="staffno" required>
            </div>
            <button type="submit">Search</button>
        </form>

        <?php if (isset($_GET['staffno'])): ?>
            <?php if ($doctor): ?>
                <h3>Doctor Details</h3>
                <p><strong>Staff No:</strong> <?php echo htmlspecialchars($doctor['staffid']); ?></p>
                <p><strong>Name:</strong> <?php echo htmlspecialchars($doctor['staffname']); ?></p>
                <p><strong>Position:</strong> <?php echo htmlspecialchars($doctor['position']); ?></p>
                <p><strong>Date Joined Team:</strong> <?php echo htmlspecialchars($doctor['dateofjoin']); ?></p>
                
                <h3>Previous Experience</h3>
                <?php if (count($experience) > 0): ?>
                    <table>
                        <tr>
                            <th>From Date</th>
                            <th>To Date</th>
                            <th>Position</th>
                            <th>Establishment</th>
                        </tr>
                        <?php foreach ($experience as $exp): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($exp['fromdate']); ?></td>
                            <td><?php echo htmlspecialchars($exp['todate'] ? $exp['todate'] : 'Present'); ?></td>
                            <td><?php echo htmlspecialchars($exp['position']); ?></td>
                            <td><?php echo htmlspecialchars($exp['establishment']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                <?php else: ?>
                    <p>No previous experience recorded.</p>
                <?php endif; ?>

                <h3>Progress / Performance Grades</h3>
                <?php if (count($reviews) > 0): ?>
                    <table>
                        <tr>
                            <th>Review Date</th>
                            <th>Performance Grade</th>
                        </tr>
                        <?php foreach ($reviews as $rev): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($rev['reviewdate']); ?></td>
                            <td><?php echo htmlspecialchars($rev['grade']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                <?php else: ?>
                    <p>No performance reviews recorded.</p>
                <?php endif; ?>
            <?php else: ?>
                <p class="error">Doctor not found with that Staff No.</p>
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
