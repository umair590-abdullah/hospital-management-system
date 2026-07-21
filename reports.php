<?php
require_once 'db.php';

$reports = [
    1 => [
        'name' => '1. List of consultants and the doctors in their team',
        'query' => "SELECT c_staff.staffname AS ConsultantName, d_staff.staffname AS DoctorName, d.position FROM consultant c JOIN staff c_staff ON c.staffid = c_staff.staffid JOIN doctor d ON c.consultantid = d.consultantid JOIN staff d_staff ON d.staffid = d_staff.staffid"
    ],
    2 => [
        'name' => '2. List of wards with respective sisters, care units and staff nurses',
        'query' => "SELECT w.wardname, n_sister.staffname AS SisterName, n_sister.role AS SisterRole, cu.careunitid, n_charge.staffname AS ChargeNurseName FROM ward w JOIN careunit cu ON w.wardid = cu.wardid JOIN nurse n ON cu.careunitid = n.careunitid JOIN staff n_sister ON n.staffid = n_sister.staffid JOIN nurse n2 ON cu.chargenurseid = n2.staffid JOIN staff n_charge ON n2.staffid = n_charge.staffid WHERE n.role IN ('Day Sister', 'Night Sister')"
    ],
    3 => [
        'name' => '3. List of patients and their complaints, treatments and dates',
        'query' => "SELECT p.name AS PatientName, c.description AS Complaint, t.description AS Treatment, pt.datestart, pt.dateend FROM patienttreatment pt JOIN patient p ON pt.patientid = p.patientid JOIN complaint c ON pt.complaintid = c.complaintid JOIN treatment t ON pt.treatmentid = t.treatmentid"
    ],
    4 => [
        'name' => '4. List junior houseman and their patients and the staff nurse',
        'query' => "SELECT d_staff.staffname AS DoctorName, p.name AS PatientName, n_staff.staffname AS NurseName FROM doctor d JOIN staff d_staff ON d.staffid = d_staff.staffid JOIN wardadmission wa ON d.doctorid = wa.doctorid JOIN patient p ON wa.patientid = p.patientid JOIN careunit cu ON wa.wardid = cu.wardid JOIN staff n_staff ON cu.chargenurseid = n_staff.staffid WHERE d.position = 'Junior Houseman'"
    ],
    5 => [
        'name' => '5. List of consultants with a unique speciality',
        'query' => "SELECT s_staff.staffname AS ConsultantName, sp.specialityname FROM consultant c JOIN staff s_staff ON c.staffid = s_staff.staffid JOIN speciality sp ON c.specialityid = sp.specialityid WHERE sp.specialityid IN (SELECT specialityid FROM consultant GROUP BY specialityid HAVING COUNT(*) = 1)"
    ],
    6 => [
        'name' => '6. List of complaints, treatments given and experience history of doctor',
        'query' => "SELECT c.description AS Complaint, t.description AS Treatment, d_staff.staffname AS DoctorName, de.position AS PastPosition, de.establishment AS PastEstablishment FROM patienttreatment pt JOIN complaint c ON pt.complaintid = c.complaintid JOIN treatment t ON pt.treatmentid = t.treatmentid JOIN doctor d ON pt.doctorid = d.doctorid JOIN staff d_staff ON d.staffid = d_staff.staffid LEFT JOIN doctorexperience de ON d.doctorid = de.doctorid"
    ],
    7 => [
        'name' => '7. List of patients with more than one complaint and their treatments',
        'query' => "SELECT p.name AS PatientName, c.description AS Complaint, t.description AS Treatment FROM patienttreatment pt JOIN patient p ON pt.patientid = p.patientid JOIN complaint c ON pt.complaintid = c.complaintid JOIN treatment t ON pt.treatmentid = t.treatmentid WHERE pt.patientid IN (SELECT patientid FROM patienttreatment GROUP BY patientid HAVING COUNT(DISTINCT complaintid) > 1)"
    ],
    8 => [
        'name' => '8. List of patients grouped by treatment within complaint',
        'query' => "SELECT c.description AS Complaint, t.description AS Treatment, p.name AS PatientName FROM patienttreatment pt JOIN complaint c ON pt.complaintid = c.complaintid JOIN treatment t ON pt.treatmentid = t.treatmentid JOIN patient p ON pt.patientid = p.patientid ORDER BY c.description, t.description, p.name"
    ],
    9 => [
        'name' => '9. Performance history for a particular doctor (Doctor ID = 1)',
        'query' => "SELECT d_staff.staffname AS DoctorName, pr.reviewdate, pr.grade, c_staff.staffname AS Reviewer FROM performancereview pr JOIN doctor d ON pr.doctorid = d.doctorid JOIN staff d_staff ON d.staffid = d_staff.staffid JOIN consultant c ON pr.consultantid = c.consultantid JOIN staff c_staff ON c.staffid = c_staff.staffid WHERE d.doctorid = 1 ORDER BY pr.reviewdate"
    ],
    10 => [
        'name' => '10. Full medical details for a particular patient (Patient ID = 1)',
        'query' => "SELECT p.name, p.dateofbirth, wa.dateadmitted, wa.datedischarged, c.description AS Complaint, t.description AS Treatment, pt.datestart, pt.dateend, d_staff.staffname AS DoctorName FROM patient p LEFT JOIN wardadmission wa ON p.patientid = wa.patientid LEFT JOIN patienttreatment pt ON p.patientid = pt.patientid LEFT JOIN complaint c ON pt.complaintid = c.complaintid LEFT JOIN treatment t ON pt.treatmentid = t.treatmentid LEFT JOIN doctor d ON pt.doctorid = d.doctorid LEFT JOIN staff d_staff ON d.staffid = d_staff.staffid WHERE p.patientid = 1"
    ],
    11 => [
        'name' => '11. List of treatments for C01 complaint between 2022-01-01 and 2023-01-01',
        'query' => "SELECT t.description AS Treatment, pt.datestart, pt.dateend FROM patienttreatment pt JOIN treatment t ON pt.treatmentid = t.treatmentid JOIN complaint c ON pt.complaintid = c.complaintid WHERE c.complaintcode = 'C01' AND pt.datestart >= '2022-01-01' AND (pt.dateend <= '2023-01-01' OR pt.dateend IS NULL) ORDER BY t.description"
    ],
    12 => [
        'name' => '12. List of the different positions held by staff and a count',
        'query' => "SELECT role AS Position, COUNT(*) AS StaffCount FROM nurse GROUP BY role UNION ALL SELECT position AS Position, COUNT(*) AS StaffCount FROM doctor GROUP BY position UNION ALL SELECT 'Consultant' AS Position, COUNT(*) AS StaffCount FROM consultant"
    ]
];

$results = null;
$columns = null;
$selected_report = null;

if (isset($_GET['report_id']) && array_key_exists($_GET['report_id'], $reports)) {
    $selected_report = $_GET['report_id'];
    $stmt = $conn->query($reports[$selected_report]['query']);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    if ($results && count($results) > 0) {
        $columns = array_keys($results[0]);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reports - Ivor Paine Memorial Hospital</title>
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
        <h2>Generate Reports</h2>
        <form method="GET" action="">
            <div class="form-group">
                <label for="report_id">Select Report:</label>
                <select name="report_id" id="report_id" required>
                    <option value="">-- Select a Report --</option>
                    <?php foreach ($reports as $id => $report): ?>
                        <option value="<?php echo $id; ?>" <?php if($selected_report == $id) echo 'selected'; ?>>
                            <?php echo htmlspecialchars($report['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit">Generate Report</button>
        </form>

        <?php if ($selected_report): ?>
            <h3><?php echo htmlspecialchars($reports[$selected_report]['name']); ?></h3>
            <?php if ($results && count($results) > 0): ?>
                <table>
                    <tr>
                        <?php foreach ($columns as $col): ?>
                            <th><?php echo htmlspecialchars(ucwords(str_replace('_', ' ', $col))); ?></th>
                        <?php endforeach; ?>
                    </tr>
                    <?php foreach ($results as $row): ?>
                        <tr>
                            <?php foreach ($columns as $col): ?>
                                <td><?php echo htmlspecialchars($row[$col]); ?></td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                </table>
            <?php else: ?>
                <p>No records found for this report.</p>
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
