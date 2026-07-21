USE ivor_pain_hospital;
GO

-- 1. A list of consultants and the doctors in their team.
SELECT c_staff.staffname AS ConsultantName, d_staff.staffname AS DoctorName, d.position
FROM consultant c
JOIN staff c_staff ON c.staffid = c_staff.staffid
JOIN doctor d ON c.consultantid = d.consultantid
JOIN staff d_staff ON d.staffid = d_staff.staffid;

-- 2. A list of wards with respective sisters, care units and staff nurses in charge of care units.
SELECT w.wardname, n_sister.staffname AS SisterName, n_sister.role AS SisterRole, cu.careunitid, n_charge.staffname AS ChargeNurseName
FROM ward w
JOIN careunit cu ON w.wardid = cu.wardid
JOIN nurse n ON cu.careunitid = n.careunitid
JOIN staff n_sister ON n.staffid = n_sister.staffid
JOIN nurse n2 ON cu.chargenurseid = n2.staffid
JOIN staff n_charge ON n2.staffid = n_charge.staffid
WHERE n.role IN ('Day Sister', 'Night Sister');

-- 3. A list of patients and their complaints, treatments and dates of treatment.
SELECT p.name AS PatientName, c.description AS Complaint, t.description AS Treatment, pt.datestart, pt.dateend
FROM patienttreatment pt
JOIN patient p ON pt.patientid = p.patientid
JOIN complaint c ON pt.complaintid = c.complaintid
JOIN treatment t ON pt.treatmentid = t.treatmentid;

-- 4. A list junior houseman and their patients and the staff nurse for the care-unit of that patient.
SELECT d_staff.staffname AS DoctorName, p.name AS PatientName, n_staff.staffname AS NurseName
FROM doctor d
JOIN staff d_staff ON d.staffid = d_staff.staffid
JOIN wardadmission wa ON d.doctorid = wa.doctorid
JOIN patient p ON wa.patientid = p.patientid
JOIN careunit cu ON wa.wardid = cu.wardid
JOIN staff n_staff ON cu.chargenurseid = n_staff.staffid
WHERE d.position = 'jh';

-- 5. A list of consultants with a unique speciality.
SELECT s_staff.staffname AS ConsultantName, sp.specialityname
FROM consultant c
JOIN staff s_staff ON c.staffid = s_staff.staffid
JOIN speciality sp ON c.specialityid = sp.specialityid
WHERE sp.specialityid IN (
    SELECT specialityid FROM consultant GROUP BY specialityid HAVING COUNT(*) = 1
);

-- 6. A list of complaints, treatments given for that complaint and experience history of the doctor giving that particular treatment.
SELECT c.description AS Complaint, t.description AS Treatment, d_staff.staffname AS DoctorName, de.position AS PastPosition, de.establishment AS PastEstablishment
FROM patienttreatment pt
JOIN complaint c ON pt.complaintid = c.complaintid
JOIN treatment t ON pt.treatmentid = t.treatmentid
JOIN doctor d ON pt.doctorid = d.doctorid
JOIN staff d_staff ON d.staffid = d_staff.staffid
LEFT JOIN doctorexperience de ON d.doctorid = de.doctorid;

-- 7. A list of patients with more than one complaint and their treatments.
SELECT p.name AS PatientName, c.description AS Complaint, t.description AS Treatment
FROM patienttreatment pt
JOIN patient p ON pt.patientid = p.patientid
JOIN complaint c ON pt.complaintid = c.complaintid
JOIN treatment t ON pt.treatmentid = t.treatmentid
WHERE pt.patientid IN (
    SELECT patientid FROM patienttreatment GROUP BY patientid HAVING COUNT(DISTINCT complaintid) > 1
);

-- 8. A list of patients grouped by treatment within complaint.
SELECT c.description AS Complaint, t.description AS Treatment, p.name AS PatientName
FROM patienttreatment pt
JOIN complaint c ON pt.complaintid = c.complaintid
JOIN treatment t ON pt.treatmentid = t.treatmentid
JOIN patient p ON pt.patientid = p.patientid
ORDER BY c.description, t.description, p.name;

-- 9. A performance history for a particular doctor. (Example: doctorid = 1)
SELECT d_staff.staffname AS DoctorName, pr.reviewdate, pr.grade, c_staff.staffname AS Reviewer
FROM performancereview pr
JOIN doctor d ON pr.doctorid = d.doctorid
JOIN staff d_staff ON d.staffid = d_staff.staffid
JOIN consultant c ON pr.consultantid = c.consultantid
JOIN staff c_staff ON c.staffid = c_staff.staffid
WHERE d.doctorid = 1
ORDER BY pr.reviewdate;

-- 10. Full medical details for a particular patient. (Example: patientid = 1)
SELECT p.name, p.dateofbirth, wa.dateadmitted, wa.datedischarged, c.description AS Complaint, t.description AS Treatment, pt.datestart, pt.dateend, d_staff.staffname AS DoctorName
FROM patient p
LEFT JOIN wardadmission wa ON p.patientid = wa.patientid
LEFT JOIN patienttreatment pt ON p.patientid = pt.patientid
LEFT JOIN complaint c ON pt.complaintid = c.complaintid
LEFT JOIN treatment t ON pt.treatmentid = t.treatmentid
LEFT JOIN doctor d ON pt.doctorid = d.doctorid
LEFT JOIN staff d_staff ON d.staffid = d_staff.staffid
WHERE p.patientid = 1;

-- 11. A list of treatments that have been given for a particular complaint between two given dates ordered by treatment.
SELECT t.description AS Treatment, pt.datestart, pt.dateend
FROM patienttreatment pt
JOIN treatment t ON pt.treatmentid = t.treatmentid
JOIN complaint c ON pt.complaintid = c.complaintid
WHERE c.complaintcode = 'C01' AND pt.datestart >= '2022-01-01' AND (pt.dateend <= '2023-01-01' OR pt.dateend IS NULL)
ORDER BY t.description;

-- 12. A list of the different positions held by staff in the hospital and a count of the number of staff in each position.
SELECT role AS Position, COUNT(*) AS StaffCount FROM nurse GROUP BY role
UNION ALL
SELECT position AS Position, COUNT(*) AS StaffCount FROM doctor GROUP BY position
UNION ALL
SELECT 'Consultant' AS Position, COUNT(*) AS StaffCount FROM consultant;
