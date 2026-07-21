USE master;
GO
IF EXISTS (SELECT name FROM sys.databases WHERE name = 'ivor_pain_hospital')
BEGIN
    ALTER DATABASE ivor_pain_hospital SET SINGLE_USER WITH ROLLBACK IMMEDIATE;
    DROP DATABASE ivor_pain_hospital;
END
GO
CREATE DATABASE ivor_pain_hospital;
GO
USE ivor_pain_hospital;
GO

DROP TABLE IF EXISTS patienttreatment;
DROP TABLE IF EXISTS treatment;
DROP TABLE IF EXISTS complaint;
DROP TABLE IF EXISTS wardadmission;
DROP TABLE IF EXISTS performancereview;
DROP TABLE IF EXISTS doctorexperience;
DROP TABLE IF EXISTS doctor;
DROP TABLE IF EXISTS patient;
DROP TABLE IF EXISTS nurse;
DROP TABLE IF EXISTS careunit;
DROP TABLE IF EXISTS consultant;
DROP TABLE IF EXISTS staff;
DROP TABLE IF EXISTS bed;
DROP TABLE IF EXISTS ward;
DROP TABLE IF EXISTS speciality;
GO

CREATE TABLE speciality(
    specialityid INT IDENTITY(1,1) PRIMARY KEY,
    specialityname VARCHAR(100) NOT NULL UNIQUE
);
CREATE TABLE ward(
    wardid INT IDENTITY(1,1) PRIMARY KEY,
    wardname VARCHAR(100) NOT NULL UNIQUE,
    specialityid INT,
    FOREIGN KEY (specialityid) REFERENCES speciality(specialityid) ON UPDATE CASCADE ON DELETE CASCADE
);
CREATE TABLE bed(
    bedid INT IDENTITY(1,1) PRIMARY KEY,
    wardid INT,
    isoccupied BIT NOT NULL DEFAULT 0,
    FOREIGN KEY (wardid) REFERENCES ward(wardid) ON UPDATE CASCADE ON DELETE CASCADE
);
CREATE TABLE staff(
    staffid INT IDENTITY(1,1) PRIMARY KEY,
    staffname VARCHAR(100) NOT NULL,
    dateofbirth DATE,
    contactinfo VARCHAR(100)
);
CREATE TABLE consultant(
    consultantid INT IDENTITY(1,1) PRIMARY KEY,
    staffid INT,
    specialityid INT,
    FOREIGN KEY (staffid) REFERENCES staff(staffid),
    FOREIGN KEY (specialityid) REFERENCES speciality(specialityid)
);
CREATE TABLE careunit(
    careunitid INT IDENTITY(1,1) PRIMARY KEY,
    wardid INT,
    chargenurseid INT NULL,
    FOREIGN KEY (wardid) REFERENCES ward(wardid) ON UPDATE CASCADE ON DELETE CASCADE,
    FOREIGN KEY (chargenurseid) REFERENCES staff(staffid)
);
CREATE TABLE nurse(
    nurseid INT IDENTITY(1,1) PRIMARY KEY,
    staffid INT,
    role VARCHAR(100),
    wardid INT,
    careunitid INT,
    FOREIGN KEY (staffid) REFERENCES staff(staffid),
    FOREIGN KEY (wardid) REFERENCES ward(wardid),
    FOREIGN KEY (careunitid) REFERENCES careunit(careunitid)
);
CREATE TABLE patient(
    patientid INT IDENTITY(1,1) PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    dateofbirth DATE
);
CREATE TABLE doctor(
    doctorid INT IDENTITY(1,1) PRIMARY KEY,
    staffid INT,
    consultantid INT,
    position VARCHAR(100) CHECK (position IN ('Student','Junior Houseman','Senior Houseman','Assistant Registrar','Registrar')),
    dateofjoin DATE NOT NULL,
    FOREIGN KEY (staffid) REFERENCES staff(staffid),
    FOREIGN KEY (consultantid) REFERENCES consultant(consultantid)
);
CREATE TABLE doctorexperience(
    experienceid INT IDENTITY(1,1) PRIMARY KEY,
    doctorid INT,
    fromdate DATE NOT NULL,
    todate DATE NULL,
    position VARCHAR(100),
    establishment VARCHAR(200),
    FOREIGN KEY (doctorid) REFERENCES doctor(doctorid)
);
CREATE TABLE performancereview(
    reviewid INT IDENTITY(1,1) PRIMARY KEY,
    doctorid INT,
    consultantid INT,
    reviewdate DATE NOT NULL,
    grade VARCHAR(5) NOT NULL,
    FOREIGN KEY (doctorid) REFERENCES doctor(doctorid),
    FOREIGN KEY (consultantid) REFERENCES consultant(consultantid)
);
CREATE TABLE wardadmission(
    admissionid INT IDENTITY(1,1) PRIMARY KEY,
    patientid INT,
    wardid INT,
    bedid INT,
    doctorid INT,
    dateadmitted DATE NOT NULL,
    datedischarged DATE NULL,
    FOREIGN KEY (patientid) REFERENCES patient(patientid),
    FOREIGN KEY (wardid) REFERENCES ward(wardid),
    FOREIGN KEY (bedid) REFERENCES bed(bedid),
    FOREIGN KEY (doctorid) REFERENCES doctor(doctorid)
);
CREATE TABLE complaint(
    complaintid INT IDENTITY(1,1) PRIMARY KEY,
    complaintcode VARCHAR(20) NOT NULL UNIQUE,
    description VARCHAR(255)
);
CREATE TABLE treatment(
    treatmentid INT IDENTITY(1,1) PRIMARY KEY,
    treatmentcode VARCHAR(20) NOT NULL UNIQUE,
    description VARCHAR(255)
);
CREATE TABLE patienttreatment(
    recordid INT IDENTITY(1,1) PRIMARY KEY,
    patientid INT,
    complaintid INT,
    treatmentid INT,
    doctorid INT,
    datestart DATE NOT NULL,
    dateend DATE NULL,
    FOREIGN KEY (patientid) REFERENCES patient(patientid),
    FOREIGN KEY (complaintid) REFERENCES complaint(complaintid),
    FOREIGN KEY (treatmentid) REFERENCES treatment(treatmentid),
    FOREIGN KEY (doctorid) REFERENCES doctor(doctorid)
);

INSERT INTO speciality (specialityname) VALUES 
('Cardiology'), ('Neurology'), ('Orthopedics'), ('General Medicine'), 
('Pediatrics'), ('Dermatology'), ('ENT'), ('Psychiatry'), 
('Oncology'), ('Urology');

INSERT INTO ward (wardname, specialityid) VALUES 
('Cardiac Ward', 1), ('Neuro Ward', 2), ('Ortho Ward', 3), 
('General Ward A', 4), ('General Ward B', 4), ('Pediatric Ward', 5), 
('Skin Ward', 6), ('ENT Ward', 7), ('Mental Ward', 8), ('Cancer Ward', 9);

INSERT INTO bed (wardid, isoccupied) VALUES 
(1,0),(1,0),(1,0),(2,0),(2,0),(2,0),(3,0),(3,0),(3,0),(4,0),
(4,0),(5,0),(5,0),(6,0),(6,0),(7,0),(7,0),(8,0),(8,0),(9,0),
(9,0),(10,0),(10,0),(1,0),(2,0);

INSERT INTO staff (staffname, dateofbirth, contactinfo) VALUES 
('Dr. Ayesha Qureshi', '1970-01-01', '0300-1111111'), 
('Dr. Bilal Ahmed', '1971-01-01', '0300-2222222'), 
('Dr. Zara Khan', '1972-01-01', '0300-3333333'), 
('Dr. Usman Tariq', '1973-01-01', '0300-4444444'), 
('Dr. Fatima Noor', '1974-01-01', '0300-5555555'),
('Dr. Abdul Sami', '1980-01-01', '0321-1111111'), 
('Dr. Hira Nadeem', '1981-01-01', '0321-2222222'),
('Dr. Omar Farooq', '1982-01-01', '0321-3333333'), 
('Dr. Sana Javed', '1983-01-01', '0321-4444444'),
('Dr. Ali Raza', '1984-01-01', '0321-5555555'), 
('Dr. Zainab Abbas', '1985-01-01', '0321-6666666'),
('Dr. Saad Rehman', '1986-01-01', '0321-7777777'), 
('Dr. Fahad Mustafa', '1987-01-01', '0321-8888888'),
('Dr. Kinza Hashmi', '1988-01-01', '0321-9999999'), 
('Dr. Hamza Malik', '1989-01-01', '0321-0000000'),
('Nurse Amna Shafiq', '1990-01-01', '0333-1111111'), 
('Nurse Maryam Nawaz', '1991-01-01', '0333-2222222'),
('Nurse Sadaf Kanwal', '1992-01-01', '0333-3333333'), 
('Nurse Mahira Khan', '1993-01-01', '0333-4444444'),
('Nurse Sajal Aly', '1994-01-01', '0333-5555555'), 
('Nurse Iqra Aziz', '1995-01-01', '0333-6666666'),
('Nurse Hania Amir', '1996-01-01', '0333-7777777'), 
('Nurse Maya Ali', '1997-01-01', '0333-8888888'),
('Nurse Yumna Zaidi', '1998-01-01', '0333-9999999'), 
('Nurse Minal Khan', '1999-01-01', '0333-0000000'),
('Nurse Sana Mir', '1990-02-01', '0345-1111111'), 
('Nurse Nida Yasir', '1991-02-01', '0345-2222222'),
('Nurse Zara Noor', '1992-02-01', '0345-3333333'), 
('Nurse Mehwish Hayat', '1993-02-01', '0345-4444444'),
('Nurse Kinza Razzak', '1994-02-01', '0345-5555555');

INSERT INTO consultant (staffid, specialityid) VALUES 
(1,1), (2,2), (3,3), (4,4), (5,5);

INSERT INTO careunit (wardid, chargenurseid) VALUES 
(1,16), (2,17), (3,18), (4,19), (5,20), 
(6,21), (7,22), (8,23), (9,24), (10,25);

INSERT INTO nurse (staffid, role, wardid, careunitid) VALUES 
(16,'Day Sister',1,1), (17,'Night Sister',2,2), (18,'Staff',3,3),
(19,'Non-registered',4,4), (20,'Day Sister',5,5), (21,'Night Sister',6,6),
(22,'Staff',7,7), (23,'Non-registered',8,8), (24,'Day Sister',9,9),
(25,'Night Sister',10,10), (26,'Staff',1,1), (27,'Staff',2,2),
(28,'Staff',3,3), (29,'Staff',4,4), (30,'Staff',5,5);

INSERT INTO patient (name, dateofbirth) VALUES 
('Abdullah Razzaq', '1950-01-01'), ('Bilal Saeed', '1951-01-01'), 
('Atif Aslam', '1952-01-01'), ('Ali Zafar', '1953-01-01'), 
('Asim Azhar', '1954-01-01'), ('Farhan Saeed', '1955-01-01'), 
('Hadiqa Kiani', '1956-01-01'), ('Aima Baig', '1957-01-01'), 
('Momina Mustehsan', '1958-01-01'), ('Shafqat Amanat Ali', '1959-01-01'), 
('Rahat Fateh Ali Khan', '1960-01-01'), ('Abida Parveen', '1961-01-01'), 
('Nusrat Fateh Ali Khan', '1962-01-01'), ('Sajjad Ali', '1963-01-01'), 
('Ali Noor', '1964-01-01'), ('Ali Hamza', '1965-01-01'), 
('Haroon', '1966-01-01'), ('Faakhir', '1967-01-01'), 
('Shehzad Roy', '1968-01-01'), ('Junaid Jamshed', '1969-01-01'), 
('Nazia Hassan', '1970-01-01'), ('Zoheb Hassan', '1971-01-01'), 
('Hasan Raheem', '1972-01-01'), ('Talha Anjum', '1973-01-01'), 
('Faris Shafi', '1974-01-01'), ('Meesha Shafi', '1975-01-01'), 
('Quratulain Balouch', '1976-01-01'), ('Abrar Ul Haq', '1977-01-01'), 
('Jawad Ahmad', '1978-01-01'), ('Ali Azmat', '1979-01-01');

INSERT INTO doctor (staffid, consultantid, position, dateofjoin) VALUES 
(6, 1, 'Junior Houseman', '2020-01-01'), 
(7, 1, 'Senior Houseman', '2020-02-01'), 
(8, 2, 'Assistant Registrar', '2020-03-01'),
(9, 2, 'Registrar', '2020-04-01'), 
(10, 3, 'Student', '2020-05-01'), 
(11, 3, 'Junior Houseman', '2020-06-01'),
(12, 4, 'Senior Houseman', '2020-07-01'), 
(13, 4, 'Assistant Registrar', '2020-08-01'), 
(14, 5, 'Registrar', '2020-09-01'),
(15, 5, 'Student', '2020-10-01');

INSERT INTO doctorexperience (doctorid, fromdate, todate, position, establishment) VALUES 
(1, '2015-01-01', '2019-12-31', 'Student', 'City Hosp'), 
(2, '2016-01-01', '2019-12-31', 'Junior Houseman', 'City Hosp'),
(3, '2017-01-01', '2019-12-31', 'Senior Houseman', 'Gen Hosp'), 
(4, '2018-01-01', '2019-12-31', 'Assistant Registrar', 'Gen Hosp'),
(5, '2019-01-01', '2019-12-31', 'Registrar', 'West Hosp'), 
(6, '2015-01-01', '2019-12-31', 'Student', 'West Hosp'),
(7, '2016-01-01', '2019-12-31', 'Junior Houseman', 'East Hosp'), 
(8, '2017-01-01', '2019-12-31', 'Senior Houseman', 'East Hosp'),
(9, '2018-01-01', '2019-12-31', 'Assistant Registrar', 'North Hosp'), 
(10, '2019-01-01', '2019-12-31', 'Registrar', 'North Hosp');

INSERT INTO performancereview (doctorid, consultantid, reviewdate, grade) VALUES 
(1,1,'2021-01-01','A'), (2,1,'2021-01-01','B'), (3,2,'2021-01-01','A'),
(4,2,'2021-01-01','A'), (5,3,'2021-01-01','C'), (6,3,'2021-01-01','B'),
(7,4,'2021-01-01','A'), (8,4,'2021-01-01','B'), (9,5,'2021-01-01','A'),
(10,5,'2021-01-01','A');

INSERT INTO wardadmission (patientid, wardid, bedid, doctorid, dateadmitted, datedischarged) VALUES 
(1,1,1,1,'2022-01-01',NULL), (2,1,2,2,'2022-02-01','2022-02-10'),
(3,2,4,3,'2022-03-01',NULL), (4,2,5,4,'2022-04-01','2022-04-10'),
(5,3,7,5,'2022-05-01',NULL), (6,3,8,6,'2022-06-01','2022-06-10'),
(7,4,10,7,'2022-07-01',NULL), (8,4,11,8,'2022-08-01','2022-08-10'),
(9,5,12,9,'2022-09-01',NULL), (10,5,13,10,'2022-10-01','2022-10-10');

INSERT INTO complaint (complaintcode, description) VALUES 
('C01','Fever'), ('C02','Headache'), ('C03','Fracture'),
('C04','Chest Pain'), ('C05','Cough'), ('C06','Nausea'),
('C07','Dizziness'), ('C08','Back Pain'), ('C09','Rash'),
('C10','Fatigue'), ('C11','Short Breath'), ('C12','Bleeding');

INSERT INTO treatment (treatmentcode, description) VALUES 
('T01','Aspirin'), ('T02','Surgery'), ('T03','Cast'),
('T04','ECG'), ('T05','Syrup'), ('T06','Antacid'),
('T07','Rest'), ('T08','Physio'), ('T09','Ointment'),
('T10','Vitamins'), ('T11','Oxygen'), ('T12','Bandage');

INSERT INTO patienttreatment (patientid, complaintid, treatmentid, doctorid, datestart, dateend) VALUES 
(1,1,1,1,'2022-01-02',NULL), (2,2,7,2,'2022-02-02','2022-02-09'),
(3,3,3,3,'2022-03-02',NULL), (4,4,4,4,'2022-04-02','2022-04-09'),
(5,5,5,5,'2022-05-02',NULL), (6,6,6,6,'2022-06-02','2022-06-09'),
(7,7,7,7,'2022-07-02',NULL), (8,8,8,8,'2022-08-02','2022-08-09'),
(9,9,9,9,'2022-09-02',NULL), (10,10,10,10,'2022-10-02','2022-10-09'),
(11,1,1,1,'2022-11-02',NULL), (12,2,7,2,'2022-12-02','2022-12-09');