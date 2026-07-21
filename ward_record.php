<?php
require_once 'db.php';

$stmt = $conn->query("SELECT wardname FROM ward");
$wards = $stmt->fetchAll(PDO::FETCH_ASSOC);

$selected_ward = null;
$ward_info = null;
$nurses = [];
$patients = [];

if (isset($_GET['wardname']) && !empty($_GET['wardname'])) {
    $selected_ward = $_GET['wardname'];
    
    $stmtInfo = $conn->prepare("
        SELECT w.wardid, w.wardname, s.specialityname 
        FROM ward w
        JOIN speciality s ON w.specialityid = s.specialityid
        WHERE w.wardname = ?
    ");
    $stmtInfo->execute([$selected_ward]);
    $ward_info = $stmtInfo->fetch(PDO::FETCH_ASSOC);

    if ($ward_info) {
        $stmtNurses = $conn->prepare("
            SELECT st.staffname, n.role 
            FROM nurse n
            JOIN staff st ON n.staffid = st.staffid
            WHERE n.wardid = ?
        ");
        $stmtNurses->execute([$ward_info['wardid']]);
        $nurses = $stmtNurses->fetchAll(PDO::FETCH_ASSOC);

        $stmtPatients = $conn->prepare("
            SELECT p.patientid, p.name as patientname, c_staff.staffname as consultant, cu.careunitid, wa.bedid, wa.dateadmitted
            FROM wardadmission wa
            JOIN patient p ON wa.patientid = p.patientid
            JOIN bed b ON wa.bedid = b.bedid
            JOIN careunit cu ON b.wardid = cu.wardid
            JOIN doctor d ON wa.doctorid = d.doctorid
            JOIN consultant c ON d.consultantid = c.consultantid
            JOIN staff c_staff ON c.staffid = c_staff.staffid
            WHERE wa.wardid = ? AND wa.datedischarged IS NULL
        ");
        $stmtPatients->execute([$ward_info['wardid']]);
        $patients = $stmtPatients->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Ward Record - Ivor Paine Memorial Hospital</title>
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
        <h2>Ward Record</h2>
        <form method="GET" action="">
            <div class="form-group">
                <label for="wardname">Select Ward Name:</label>
                <select name="wardname" id="wardname" required>
                    <option value="">-- Select Ward --</option>
                    <?php foreach ($wards as $w): ?>
                        <option value="<?php echo htmlspecialchars($w['wardname']); ?>" <?php if($selected_ward === $w['wardname']) echo 'selected'; ?>>
                            <?php echo htmlspecialchars($w['wardname']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit">View Record</button>
        </form>

        <?php if ($selected_ward): ?>
            <?php if ($ward_info): ?>
                <h3>Ward Details</h3>
                <p><strong>Ward Name:</strong> <?php echo htmlspecialchars($ward_info['wardname']); ?></p>
                <p><strong>Specialty:</strong> <?php echo htmlspecialchars($ward_info['specialityname']); ?></p>
                
                <h4>Nursing Staff</h4>
                <ul>
                    <?php foreach ($nurses as $n): ?>
                        <li><?php echo htmlspecialchars($n['role'] . ': ' . $n['staffname']); ?></li>
                    <?php endforeach; ?>
                </ul>

                <h3>Patient Information</h3>
                <?php if (count($patients) > 0): ?>
                    <table>
                        <tr>
                            <th>Patient Name</th>
                            <th>Patient No</th>
                            <th>Consultant</th>
                            <th>Care Unit</th>
                            <th>Bed</th>
                            <th>Date Admitted</th>
                        </tr>
                        <?php foreach ($patients as $p): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($p['patientname']); ?></td>
                            <td><?php echo htmlspecialchars($p['patientid']); ?></td>
                            <td><?php echo htmlspecialchars($p['consultant']); ?></td>
                            <td><?php echo htmlspecialchars($p['careunitid']); ?></td>
                            <td><?php echo htmlspecialchars($p['bedid']); ?></td>
                            <td><?php echo htmlspecialchars($p['dateadmitted']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                <?php else: ?>
                    <p>No admitted patients found in this ward currently.</p>
                <?php endif; ?>
            <?php else: ?>
                <p class="error">Ward not found.</p>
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
