
USE master;
GO

IF EXISTS (SELECT name FROM sys.databases WHERE name = 'IvorPaineHospital')
    DROP DATABASE IvorPaineHospital;
GO

CREATE DATABASE IvorPaineHospital;
GO

USE IvorPaineHospital;
GO

-- ----------------------------
-- 1. WARD 
-- ----------------------------
CREATE TABLE WARD (
    WardName NVARCHAR(50) PRIMARY KEY,
    Specialty NVARCHAR(50) NOT NULL
);
GO

INSERT INTO WARD (WardName, Specialty) VALUES
('Ward A', 'Orthopedic'),
('Ward B', 'Geriatric'),
('Ward C', 'Pediatric'),
('Ward D', 'Cardiology'),
('Ward E', 'Neurology'),
('Ward F', 'Oncology'),
('Ward G', 'Gastroenterology'),
('Ward H', 'Nephrology'),
('Ward I', 'Pulmonology'),
('Ward J', 'Rheumatology'),
('Ward K', 'Dermatology'),
('Ward L', 'Endocrinology'),
('Ward M', 'Hematology'),
('Ward N', 'Infectious Diseases'),
('Ward O', 'Psychiatry');
GO

-- ----------------------------
-- 2. CARE_UNIT 
-- ----------------------------
CREATE TABLE CARE_UNIT (
    CareUnitNo NVARCHAR(10) PRIMARY KEY,
    WardName NVARCHAR(50) NOT NULL,
    FOREIGN KEY (WardName) REFERENCES WARD(WardName)
);
GO

INSERT INTO CARE_UNIT (CareUnitNo, WardName) VALUES
('CU-A1', 'Ward A'), ('CU-A2', 'Ward A'),
('CU-B1', 'Ward B'), ('CU-B2', 'Ward B'),
('CU-C1', 'Ward C'), ('CU-C2', 'Ward C'),
('CU-D1', 'Ward D'), ('CU-D2', 'Ward D'),
('CU-E1', 'Ward E'), ('CU-E2', 'Ward E'),
('CU-F1', 'Ward F'), ('CU-F2', 'Ward F'),
('CU-G1', 'Ward G'), ('CU-G2', 'Ward G'),
('CU-H1', 'Ward H'), ('CU-H2', 'Ward H'),
('CU-I1', 'Ward I'), ('CU-I2', 'Ward I'),
('CU-J1', 'Ward J'), ('CU-J2', 'Ward J'),
('CU-K1', 'Ward K'), ('CU-K2', 'Ward K'),
('CU-L1', 'Ward L'), ('CU-L2', 'Ward L'),
('CU-M1', 'Ward M'), ('CU-M2', 'Ward M'),
('CU-N1', 'Ward N'), ('CU-N2', 'Ward N'),
('CU-O1', 'Ward O'), ('CU-O2', 'Ward O');
GO

-- ----------------------------
-- 3. BED 
-- ----------------------------
CREATE TABLE BED (
    BedNo NVARCHAR(10) PRIMARY KEY,
    Status NVARCHAR(20) CHECK (Status IN ('Available', 'Occupied')),
    WardName NVARCHAR(50) NOT NULL,
    FOREIGN KEY (WardName) REFERENCES WARD(WardName)
);
GO

INSERT INTO BED (BedNo, Status, WardName) VALUES
('B101', 'Occupied', 'Ward A'), ('B102', 'Occupied', 'Ward A'), ('B103', 'Available', 'Ward A'), ('B104', 'Occupied', 'Ward A'),
('B201', 'Occupied', 'Ward B'), ('B202', 'Occupied', 'Ward B'), ('B203', 'Available', 'Ward B'), ('B204', 'Occupied', 'Ward B'),
('B301', 'Occupied', 'Ward C'), ('B302', 'Occupied', 'Ward C'), ('B303', 'Occupied', 'Ward C'), ('B304', 'Available', 'Ward C'),
('B401', 'Occupied', 'Ward D'), ('B402', 'Occupied', 'Ward D'), ('B403', 'Available', 'Ward D'), ('B404', 'Occupied', 'Ward D'),
('B501', 'Occupied', 'Ward E'), ('B502', 'Occupied', 'Ward E'), ('B503', 'Occupied', 'Ward E'), ('B504', 'Available', 'Ward E'),
('B601', 'Occupied', 'Ward F'), ('B602', 'Available', 'Ward F'), ('B603', 'Occupied', 'Ward F'), ('B604', 'Occupied', 'Ward F'),
('B701', 'Occupied', 'Ward G'), ('B702', 'Occupied', 'Ward G'), ('B703', 'Available', 'Ward G'), ('B704', 'Occupied', 'Ward G'),
('B801', 'Occupied', 'Ward H'), ('B802', 'Available', 'Ward H'), ('B803', 'Occupied', 'Ward H'), ('B804', 'Occupied', 'Ward H'),
('B901', 'Occupied', 'Ward I'), ('B902', 'Occupied', 'Ward I'), ('B903', 'Available', 'Ward I'), ('B904', 'Occupied', 'Ward I'),
('B1001', 'Occupied', 'Ward J'), ('B1002', 'Available', 'Ward J'), ('B1003', 'Occupied', 'Ward J'), ('B1004', 'Occupied', 'Ward J'),
('B1101', 'Occupied', 'Ward K'), ('B1102', 'Occupied', 'Ward K'), ('B1103', 'Available', 'Ward K'), ('B1104', 'Occupied', 'Ward K'),
('B1201', 'Occupied', 'Ward L'), ('B1202', 'Available', 'Ward L'), ('B1203', 'Occupied', 'Ward L'), ('B1204', 'Occupied', 'Ward L'),
('B1301', 'Occupied', 'Ward M'), ('B1302', 'Occupied', 'Ward M'), ('B1303', 'Available', 'Ward M'), ('B1304', 'Occupied', 'Ward M'),
('B1401', 'Occupied', 'Ward N'), ('B1402', 'Available', 'Ward N'), ('B1403', 'Occupied', 'Ward N'), ('B1404', 'Occupied', 'Ward N'),
('B1501', 'Occupied', 'Ward O'), ('B1502', 'Occupied', 'Ward O'), ('B1503', 'Available', 'Ward O'), ('B1504', 'Occupied', 'Ward O');
GO

-- ----------------------------
-- 4. DOCTOR 
-- ----------------------------
CREATE TABLE DOCTOR (
    DoctorNo NVARCHAR(10) PRIMARY KEY,
    DoctorName NVARCHAR(100) NOT NULL,
    Position NVARCHAR(50) NOT NULL,
    DateJoinedTeam DATE NOT NULL,
    ConsultantNo NVARCHAR(10) NULL
);
GO

INSERT INTO DOCTOR (DoctorNo, DoctorName, Position, DateJoinedTeam, ConsultantNo) VALUES

('D001', 'Dr. John Smith', 'consultant', '2010-06-01', NULL),
('D002', 'Dr. Sarah Johnson', 'consultant', '2012-08-15', NULL),
('D003', 'Dr. Michael Lee', 'consultant', '2011-03-20', NULL),
('D004', 'Dr. Emily Brown', 'consultant', '2013-11-10', NULL),
('D005', 'Dr. James Wilson', 'consultant', '2009-05-12', NULL),
('D006', 'Dr. Olivia Martinez', 'consultant', '2014-07-19', NULL),

('D007', 'Dr. Liam Garcia', 'registrar', '2018-01-10', 'D001'),
('D008', 'Dr. Emma Davis', 'registrar', '2019-03-15', 'D002'),
('D009', 'Dr. Noah Rodriguez', 'registrar', '2017-11-05', 'D003'),
('D010', 'Dr. Ava Lopez', 'registrar', '2020-02-20', 'D004'),

('D011', 'Dr. William Chen', 'senior houseman', '2019-06-01', 'D001'),
('D012', 'Dr. Sophia Patel', 'senior houseman', '2020-08-15', 'D002'),
('D013', 'Dr. Benjamin Kim', 'senior houseman', '2018-09-10', 'D003'),
('D014', 'Dr. Chloe Nguyen', 'senior houseman', '2021-01-25', 'D004'),

('D015', 'Dr. Daniel Brown', 'junior houseman', '2022-03-01', 'D001'),
('D016', 'Dr. Ella Wilson', 'junior houseman', '2022-05-12', 'D002'),
('D017', 'Dr. Frank Miller', 'junior houseman', '2023-01-20', 'D003'),
('D018', 'Dr. Grace Taylor', 'junior houseman', '2023-04-05', 'D004'),

('D019', 'Dr. Henry Adams', 'student', '2023-09-01', 'D001'),
('D020', 'Dr. Isabella Moore', 'student', '2023-09-01', 'D002');
GO

-- ----------------------------
-- 5. CONSULTANT 
-- ----------------------------
CREATE TABLE CONSULTANT (
    DoctorNo NVARCHAR(10) PRIMARY KEY,
    Specialty NVARCHAR(50) NOT NULL,
    FOREIGN KEY (DoctorNo) REFERENCES DOCTOR(DoctorNo) ON DELETE CASCADE
);
GO


INSERT INTO CONSULTANT (DoctorNo, Specialty) VALUES
('D001', 'Orthopedic'),
('D002', 'Cardiology'),
('D003', 'Neurology'),
('D004', 'Pediatric'),
('D005', 'Oncology'),
('D006', 'Gastroenterology');
GO

-- ----------------------------
-- ADD MISSING FK CONSTRAINT FOR ConsultantNo
-- ----------------------------
ALTER TABLE DOCTOR
ADD CONSTRAINT FK_Doctor_Consultant
FOREIGN KEY (ConsultantNo) REFERENCES CONSULTANT(DoctorNo);
GO

-- ----------------------------
-- 6. NURSE (30 nurses)
-- Note: Subtypes are DISJOINT in this design.
-- A nurse can be ONE of: Day Sister, Night Sister, Staff Nurse, OR Non-Reg Nurse
-- ----------------------------
CREATE TABLE NURSE (
    StaffNo NVARCHAR(10) PRIMARY KEY,
    NurseName NVARCHAR(100) NOT NULL,
    WardName NVARCHAR(50) NOT NULL,
    CareUnitNo NVARCHAR(10) NOT NULL,
    NurseType NVARCHAR(20) NOT NULL CHECK (NurseType IN ('DaySister', 'NightSister', 'StaffNurse', 'NonRegNurse')),
    FOREIGN KEY (WardName) REFERENCES WARD(WardName),
    FOREIGN KEY (CareUnitNo) REFERENCES CARE_UNIT(CareUnitNo)
);
GO

INSERT INTO NURSE (StaffNo, NurseName, WardName, CareUnitNo, NurseType) VALUES
-- Day Sisters (one per ward)
('N001', 'Alice Cooper', 'Ward A', 'CU-A1', 'DaySister'),
('N003', 'Carol White', 'Ward B', 'CU-B1', 'DaySister'),
('N005', 'Emma Green', 'Ward C', 'CU-C1', 'DaySister'),
('N007', 'Grace Lewis', 'Ward D', 'CU-D1', 'DaySister'),
('N009', 'Irene Scott', 'Ward E', 'CU-E1', 'DaySister'),
('N011', 'Karen Young', 'Ward F', 'CU-F1', 'DaySister'),
('N013', 'Mona Baker', 'Ward G', 'CU-G1', 'DaySister'),
('N015', 'Olga Hill', 'Ward H', 'CU-H1', 'DaySister'),
('N017', 'Quinn Fox', 'Ward I', 'CU-I1', 'DaySister'),
('N019', 'Steve Irwin', 'Ward J', 'CU-J1', 'DaySister'),
('N021', 'Uma Thurman', 'Ward K', 'CU-K1', 'DaySister'),
('N023', 'Will Smith', 'Ward L', 'CU-L1', 'DaySister'),
('N025', 'Yara Greyjoy', 'Ward M', 'CU-M1', 'DaySister'),
('N027', 'Amy Santiago', 'Ward N', 'CU-N1', 'DaySister'),
('N029', 'Clark Kent', 'Ward O', 'CU-O1', 'DaySister'),
-- Night Sisters (one per ward)
('N002', 'Bob Miller', 'Ward A', 'CU-A2', 'NightSister'),
('N004', 'David Black', 'Ward B', 'CU-B2', 'NightSister'),
('N006', 'Frank Harris', 'Ward C', 'CU-C2', 'NightSister'),
('N008', 'Henry Adams', 'Ward D', 'CU-D2', 'NightSister'),
('N010', 'Jack Turner', 'Ward E', 'CU-E2', 'NightSister'),
('N012', 'Leo King', 'Ward F', 'CU-F2', 'NightSister'),
('N014', 'Nick Evans', 'Ward G', 'CU-G2', 'NightSister'),
('N016', 'Paul Ward', 'Ward H', 'CU-H2', 'NightSister'),
('N018', 'Rachel Grey', 'Ward I', 'CU-I2', 'NightSister'),
('N020', 'Tina Fey', 'Ward J', 'CU-J2', 'NightSister'),
('N022', 'Vera Wang', 'Ward K', 'CU-K2', 'NightSister'),
('N024', 'Xena Warrior', 'Ward L', 'CU-L2', 'NightSister'),
('N026', 'Zach Morris', 'Ward M', 'CU-M2', 'NightSister'),
('N028', 'Bruce Wayne', 'Ward N', 'CU-N2', 'NightSister'),
('N030', 'Diana Prince', 'Ward O', 'CU-O2', 'NightSister');
GO

-- STAFF_NURSE (separate table for staff nurses - disjoint subtype)
CREATE TABLE STAFF_NURSE (
    StaffNo NVARCHAR(10) PRIMARY KEY,
    CareUnitNo NVARCHAR(10) NOT NULL,
    FOREIGN KEY (StaffNo) REFERENCES NURSE(StaffNo) ON DELETE CASCADE,
    FOREIGN KEY (CareUnitNo) REFERENCES CARE_UNIT(CareUnitNo)
);
GO

-- Insert staff nurses (different nurses - not the same as Day/Night sisters)
INSERT INTO NURSE (StaffNo, NurseName, WardName, CareUnitNo, NurseType) VALUES
('S001', 'Sarah Connor', 'Ward A', 'CU-A1', 'StaffNurse'),
('S002', 'John Matrix', 'Ward A', 'CU-A2', 'StaffNurse'),
('S003', 'Ellen Ripley', 'Ward B', 'CU-B1', 'StaffNurse'),
('S004', 'Dutch Schaefer', 'Ward B', 'CU-B2', 'StaffNurse'),
('S005', 'Martin Riggs', 'Ward C', 'CU-C1', 'StaffNurse'),
('S006', 'John McClane', 'Ward C', 'CU-C2', 'StaffNurse'),
('S007', 'James Bond', 'Ward D', 'CU-D1', 'StaffNurse'),
('S008', 'Ethan Hunt', 'Ward D', 'CU-D2', 'StaffNurse'),
('S009', 'Jason Bourne', 'Ward E', 'CU-E1', 'StaffNurse'),
('S010', 'Jack Ryan', 'Ward E', 'CU-E2', 'StaffNurse'),
('S011', 'Indiana Jones', 'Ward F', 'CU-F1', 'StaffNurse'),
('S012', 'Han Solo', 'Ward F', 'CU-F2', 'StaffNurse'),
('S013', 'Luke Skywalker', 'Ward G', 'CU-G1', 'StaffNurse'),
('S014', 'Leia Organa', 'Ward G', 'CU-G2', 'StaffNurse'),
('S015', 'Harry Potter', 'Ward H', 'CU-H1', 'StaffNurse'),
('S016', 'Hermione Granger', 'Ward H', 'CU-H2', 'StaffNurse'),
('S017', 'Ron Weasley', 'Ward I', 'CU-I1', 'StaffNurse'),
('S018', 'Frodo Baggins', 'Ward I', 'CU-I2', 'StaffNurse'),
('S019', 'Aragorn', 'Ward J', 'CU-J1', 'StaffNurse'),
('S020', 'Gandalf', 'Ward J', 'CU-J2', 'StaffNurse'),
('S021', 'Bilbo Baggins', 'Ward K', 'CU-K1', 'StaffNurse'),
('S022', 'Thorin', 'Ward K', 'CU-K2', 'StaffNurse'),
('S023', 'Legolas', 'Ward L', 'CU-L1', 'StaffNurse'),
('S024', 'Gimli', 'Ward L', 'CU-L2', 'StaffNurse'),
('S025', 'Tony Stark', 'Ward M', 'CU-M1', 'StaffNurse'),
('S026', 'Steve Rogers', 'Ward M', 'CU-M2', 'StaffNurse'),
('S027', 'Natasha Romanoff', 'Ward N', 'CU-N1', 'StaffNurse'),
('S028', 'Bruce Banner', 'Ward N', 'CU-N2', 'StaffNurse'),
('S029', 'Thor Odinson', 'Ward O', 'CU-O1', 'StaffNurse'),
('S030', 'Peter Parker', 'Ward O', 'CU-O2', 'StaffNurse');
GO

INSERT INTO STAFF_NURSE (StaffNo, CareUnitNo) VALUES
('S001', 'CU-A1'), ('S002', 'CU-A2'),
('S003', 'CU-B1'), ('S004', 'CU-B2'),
('S005', 'CU-C1'), ('S006', 'CU-C2'),
('S007', 'CU-D1'), ('S008', 'CU-D2'),
('S009', 'CU-E1'), ('S010', 'CU-E2'),
('S011', 'CU-F1'), ('S012', 'CU-F2'),
('S013', 'CU-G1'), ('S014', 'CU-G2'),
('S015', 'CU-H1'), ('S016', 'CU-H2'),
('S017', 'CU-I1'), ('S018', 'CU-I2'),
('S019', 'CU-J1'), ('S020', 'CU-J2'),
('S021', 'CU-K1'), ('S022', 'CU-K2'),
('S023', 'CU-L1'), ('S024', 'CU-L2'),
('S025', 'CU-M1'), ('S026', 'CU-M2'),
('S027', 'CU-N1'), ('S028', 'CU-N2'),
('S029', 'CU-O1'), ('S030', 'CU-O2');
GO

-- NON_REG_NURSE (separate table for non-reg nurses - disjoint subtype)
CREATE TABLE NON_REG_NURSE (
    StaffNo NVARCHAR(10) PRIMARY KEY,
    FOREIGN KEY (StaffNo) REFERENCES NURSE(StaffNo) ON DELETE CASCADE
);
GO

INSERT INTO NURSE (StaffNo, NurseName, WardName, CareUnitNo, NurseType) VALUES
('R001', 'Alfred Pennyworth', 'Ward A', 'CU-A1', 'NonRegNurse'),
('R002', 'Robin', 'Ward A', 'CU-A2', 'NonRegNurse'),
('R003', 'Catwoman', 'Ward B', 'CU-B1', 'NonRegNurse'),
('R004', 'Joker', 'Ward B', 'CU-B2', 'NonRegNurse'),
('R005', 'Harley Quinn', 'Ward C', 'CU-C1', 'NonRegNurse'),
('R006', 'Poison Ivy', 'Ward C', 'CU-C2', 'NonRegNurse'),
('R007', 'Bane', 'Ward D', 'CU-D1', 'NonRegNurse'),
('R008', 'Scarecrow', 'Ward D', 'CU-D2', 'NonRegNurse'),
('R009', 'Riddler', 'Ward E', 'CU-E1', 'NonRegNurse'),
('R010', 'Penguin', 'Ward E', 'CU-E2', 'NonRegNurse'),
('R011', 'Two-Face', 'Ward F', 'CU-F1', 'NonRegNurse'),
('R012', 'Ra''s al Ghul', 'Ward F', 'CU-F2', 'NonRegNurse'),
('R013', 'Darth Vader', 'Ward G', 'CU-G1', 'NonRegNurse'),
('R014', 'Emperor Palpatine', 'Ward G', 'CU-G2', 'NonRegNurse'),
('R015', 'Kylo Ren', 'Ward H', 'CU-H1', 'NonRegNurse'),
('R016', 'Voldemort', 'Ward H', 'CU-H2', 'NonRegNurse'),
('R017', 'Bellatrix', 'Ward I', 'CU-I1', 'NonRegNurse'),
('R018', 'Draco Malfoy', 'Ward I', 'CU-I2', 'NonRegNurse'),
('R019', 'Sauron', 'Ward J', 'CU-J1', 'NonRegNurse'),
('R020', 'Saruman', 'Ward J', 'CU-J2', 'NonRegNurse'),
('R021', 'Gollum', 'Ward K', 'CU-K1', 'NonRegNurse'),
('R022', 'Witch-King', 'Ward K', 'CU-K2', 'NonRegNurse'),
('R023', 'Loki', 'Ward L', 'CU-L1', 'NonRegNurse'),
('R024', 'Hela', 'Ward L', 'CU-L2', 'NonRegNurse'),
('R025', 'Thanos', 'Ward M', 'CU-M1', 'NonRegNurse'),
('R026', 'Ultron', 'Ward M', 'CU-M2', 'NonRegNurse'),
('R027', 'Green Goblin', 'Ward N', 'CU-N1', 'NonRegNurse'),
('R028', 'Doctor Octopus', 'Ward N', 'CU-N2', 'NonRegNurse'),
('R029', 'Venom', 'Ward O', 'CU-O1', 'NonRegNurse'),
('R030', 'Carnage', 'Ward O', 'CU-O2', 'NonRegNurse');
GO

INSERT INTO NON_REG_NURSE (StaffNo) VALUES
('R001'), ('R002'), ('R003'), ('R004'), ('R005'), ('R006'), ('R007'), ('R008'), ('R009'), ('R010'),
('R011'), ('R012'), ('R013'), ('R014'), ('R015'), ('R016'), ('R017'), ('R018'), ('R019'), ('R020'),
('R021'), ('R022'), ('R023'), ('R024'), ('R025'), ('R026'), ('R027'), ('R028'), ('R029'), ('R030');
GO

-- Create Day Sister and Night Sister tables (if needed for ERD completeness)
-- Note: These are empty if we use NurseType, but included for ERD mapping
CREATE TABLE DAY_SISTER (
    StaffNo NVARCHAR(10) PRIMARY KEY,
    FOREIGN KEY (StaffNo) REFERENCES NURSE(StaffNo) ON DELETE CASCADE
);
GO

CREATE TABLE NIGHT_SISTER (
    StaffNo NVARCHAR(10) PRIMARY KEY,
    FOREIGN KEY (StaffNo) REFERENCES NURSE(StaffNo) ON DELETE CASCADE
);
GO

-- Populate Day_Sister and Night_Sister from Nurse table
INSERT INTO DAY_SISTER (StaffNo) SELECT StaffNo FROM NURSE WHERE NurseType = 'DaySister';
INSERT INTO NIGHT_SISTER (StaffNo) SELECT StaffNo FROM NURSE WHERE NurseType = 'NightSister';
GO

-- ----------------------------
-- 7. PATIENT (35 patients)
-- ----------------------------
CREATE TABLE PATIENT (
    PatientNo NVARCHAR(10) PRIMARY KEY,
    PatientName NVARCHAR(100) NOT NULL,
    DateOfBirth DATE NOT NULL,
    WardName NVARCHAR(50) NOT NULL,
    CareUnitNo NVARCHAR(10) NOT NULL,
    BedNo NVARCHAR(10) NOT NULL,
    DateAdmitted DATE NOT NULL,
    DoctorNo NVARCHAR(10) NULL,
    FOREIGN KEY (WardName) REFERENCES WARD(WardName),
    FOREIGN KEY (CareUnitNo) REFERENCES CARE_UNIT(CareUnitNo),
    FOREIGN KEY (BedNo) REFERENCES BED(BedNo),
    FOREIGN KEY (DoctorNo) REFERENCES DOCTOR(DoctorNo)
);
GO

INSERT INTO PATIENT (PatientNo, PatientName, DateOfBirth, WardName, CareUnitNo, BedNo, DateAdmitted, DoctorNo) VALUES
('P001', 'John Doe', '1945-03-12', 'Ward A', 'CU-A1', 'B101', '2024-01-10', 'D001'),
('P002', 'Mary Smith', '1950-07-22', 'Ward A', 'CU-A1', 'B102', '2024-01-15', 'D007'),
('P003', 'Robert Johnson', '1935-11-02', 'Ward B', 'CU-B1', 'B201', '2024-01-20', 'D002'),
('P004', 'Patricia Brown', '1962-09-18', 'Ward B', 'CU-B1', 'B202', '2024-01-25', 'D008'),
('P005', 'Michael Williams', '2010-05-30', 'Ward C', 'CU-C1', 'B301', '2024-02-01', 'D004'),
('P006', 'Linda Jones', '1948-12-14', 'Ward C', 'CU-C1', 'B302', '2024-02-05', 'D009'),
('P007', 'David Garcia', '1975-04-25', 'Ward D', 'CU-D1', 'B401', '2024-02-10', 'D002'),
('P008', 'Susan Martinez', '1980-08-19', 'Ward D', 'CU-D1', 'B402', '2024-02-15', 'D010'),
('P009', 'Thomas Rodriguez', '1955-06-07', 'Ward E', 'CU-E1', 'B501', '2024-02-20', 'D003'),
('P010', 'Karen Lee', '1968-10-11', 'Ward E', 'CU-E1', 'B502', '2024-02-25', 'D009'),
('P011', 'Charles Wilson', '1942-01-23', 'Ward F', 'CU-F1', 'B601', '2024-03-01', 'D005'),
('P012', 'Nancy Davis', '1958-04-05', 'Ward F', 'CU-F1', 'B603', '2024-03-05', 'D007'),
('P013', 'Daniel White', '1930-09-17', 'Ward G', 'CU-G1', 'B701', '2024-03-10', 'D006'),
('P014', 'Betty Harris', '1965-11-29', 'Ward G', 'CU-G1', 'B702', '2024-03-15', 'D008'),
('P015', 'Christopher Martin', '2015-07-04', 'Ward H', 'CU-H1', 'B801', '2024-03-20', 'D001'),
('P016', 'Jessica Thompson', '1972-12-01', 'Ward H', 'CU-H1', 'B803', '2024-03-25', 'D011'),
('P017', 'Matthew Moore', '1953-02-14', 'Ward I', 'CU-I1', 'B901', '2024-04-01', 'D002'),
('P018', 'Sarah Taylor', '1988-06-27', 'Ward I', 'CU-I1', 'B902', '2024-04-05', 'D012'),
('P019', 'Anthony Anderson', '1940-08-08', 'Ward J', 'CU-J1', 'B1001', '2024-04-10', 'D003'),
('P020', 'Lisa Thomas', '1960-03-19', 'Ward J', 'CU-J1', 'B1003', '2024-04-15', 'D013'),
('P021', 'Kevin Jackson', '1978-09-09', 'Ward K', 'CU-K1', 'B1101', '2024-04-20', 'D004'),
('P022', 'Laura White', '1952-05-21', 'Ward K', 'CU-K1', 'B1102', '2024-04-25', 'D014'),
('P023', 'Jason Moore', '1985-10-13', 'Ward L', 'CU-L1', 'B1201', '2024-05-01', 'D005'),
('P024', 'Amanda Lee', '1990-12-31', 'Ward L', 'CU-L1', 'B1203', '2024-05-05', 'D015'),
('P025', 'Brian Harris', '1947-07-17', 'Ward M', 'CU-M1', 'B1301', '2024-05-10', 'D006'),
('P026', 'Michelle Clark', '1963-01-26', 'Ward M', 'CU-M1', 'B1302', '2024-05-15', 'D016'),
('P027', 'Timothy Lewis', '1938-04-04', 'Ward N', 'CU-N1', 'B1401', '2024-05-20', 'D007'),
('P028', 'Stephanie Robinson', '1982-11-11', 'Ward N', 'CU-N1', 'B1403', '2024-05-25', 'D017'),
('P029', 'George Walker', '1950-06-30', 'Ward O', 'CU-O1', 'B1501', '2024-06-01', 'D008'),
('P030', 'Rebecca Young', '1975-09-15', 'Ward O', 'CU-O1', 'B1502', '2024-06-05', 'D018'),
('P031', 'Frank Castle', '1960-11-11', 'Ward A', 'CU-A2', 'B104', '2024-06-10', 'D001'),
('P032', 'Eleanor Rigby', '1945-08-09', 'Ward B', 'CU-B2', 'B204', '2024-06-12', 'D002'),
('P033', 'Winston Churchill', '1920-11-30', 'Ward C', 'CU-C2', 'B304', '2024-06-15', 'D003'),
('P034', 'Marie Curie', '1867-11-07', 'Ward D', 'CU-D2', 'B404', '2024-06-18', 'D004'),
('P035', 'Alan Turing', '1912-06-23', 'Ward E', 'CU-E2', 'B504', '2024-06-20', 'D005');
GO

-- ----------------------------
-- 8. COMPLAINT (20 records)
-- ----------------------------
CREATE TABLE COMPLAINT (
    ComplaintCode NVARCHAR(10) PRIMARY KEY,
    Description NVARCHAR(200) NOT NULL
);
GO

INSERT INTO COMPLAINT (ComplaintCode, Description) VALUES
('C001', 'Hypertension'), ('C002', 'Diabetes Type 2'), ('C003', 'Fractured Hip'),
('C004', 'Pneumonia'), ('C005', 'Migraine'), ('C006', 'Asthma'),
('C007', 'Arthritis'), ('C008', 'Depression'), ('C009', 'Appendicitis'),
('C010', 'Kidney Stone'), ('C011', 'Bronchitis'), ('C012', 'Allergic Reaction'),
('C013', 'COVID-19'), ('C014', 'Stroke'), ('C015', 'Myocardial Infarction'),
('C016', 'Urinary Tract Infection'), ('C017', 'Gastroenteritis'), ('C018', 'Anemia'),
('C019', 'Thyroid Disorder'), ('C020', 'Osteoporosis');
GO

-- ----------------------------
-- 9. TREATMENT (20 records)
-- ----------------------------
CREATE TABLE TREATMENT (
    TreatmentCode NVARCHAR(10) PRIMARY KEY,
    Description NVARCHAR(200) NOT NULL
);
GO

INSERT INTO TREATMENT (TreatmentCode, Description) VALUES
('T001', 'ACE Inhibitors'), ('T002', 'Insulin Therapy'), ('T003', 'Surgical Repair'),
('T004', 'Antibiotics IV'), ('T005', 'Triptans'), ('T006', 'Inhaler (Bronchodilator)'),
('T007', 'NSAIDs'), ('T008', 'SSRI Antidepressants'), ('T009', 'Appendectomy'),
('T010', 'Lithotripsy'), ('T011', 'Chest Physiotherapy'), ('T012', 'Antihistamines'),
('T013', 'Antiviral Therapy'), ('T014', 'Thrombolytics'), ('T015', 'Beta Blockers'),
('T016', 'Antibiotics Oral'), ('T017', 'IV Fluids'), ('T018', 'Iron Supplementation'),
('T019', 'Levothyroxine'), ('T020', 'Bisphosphonates');
GO

-- ----------------------------
-- 10. RECEIVES_TREATMENT (50+ records - now actually 50+)
-- ----------------------------
CREATE TABLE RECEIVES_TREATMENT (
    PatientNo NVARCHAR(10),
    ComplaintCode NVARCHAR(10),
    TreatmentCode NVARCHAR(10),
    TreatingDoctorNo NVARCHAR(10) NOT NULL,
    DateStarted DATE NOT NULL,
    DateEnded DATE NULL,
    PRIMARY KEY (PatientNo, ComplaintCode, TreatmentCode, DateStarted),
    FOREIGN KEY (PatientNo) REFERENCES PATIENT(PatientNo),
    FOREIGN KEY (ComplaintCode) REFERENCES COMPLAINT(ComplaintCode),
    FOREIGN KEY (TreatmentCode) REFERENCES TREATMENT(TreatmentCode),
    FOREIGN KEY (TreatingDoctorNo) REFERENCES DOCTOR(DoctorNo)
);
GO

-- 52 records 
INSERT INTO RECEIVES_TREATMENT (PatientNo, ComplaintCode, TreatmentCode, TreatingDoctorNo, DateStarted, DateEnded) VALUES
('P001', 'C001', 'T001', 'D007', '2024-01-11', NULL),
('P001', 'C003', 'T003', 'D001', '2024-01-12', '2024-01-25'),
('P002', 'C002', 'T002', 'D007', '2024-01-16', NULL),
('P003', 'C003', 'T003', 'D008', '2024-01-21', '2024-02-05'),
('P004', 'C004', 'T004', 'D008', '2024-01-26', '2024-02-10'),
('P005', 'C006', 'T006', 'D009', '2024-02-02', NULL),
('P006', 'C007', 'T007', 'D009', '2024-02-06', NULL),
('P007', 'C001', 'T001', 'D010', '2024-02-11', NULL),
('P008', 'C002', 'T002', 'D010', '2024-02-16', NULL),
('P009', 'C005', 'T005', 'D009', '2024-02-21', '2024-03-05'),
('P010', 'C008', 'T008', 'D009', '2024-02-26', NULL),
('P011', 'C013', 'T013', 'D007', '2024-03-02', '2024-03-15'),
('P012', 'C014', 'T014', 'D008', '2024-03-06', '2024-03-20'),
('P013', 'C015', 'T015', 'D009', '2024-03-11', '2024-03-25'),
('P014', 'C009', 'T009', 'D010', '2024-03-16', '2024-03-30'),
('P015', 'C016', 'T016', 'D011', '2024-03-21', '2024-04-05'),
('P016', 'C010', 'T010', 'D012', '2024-03-26', '2024-04-05'),
('P017', 'C017', 'T017', 'D013', '2024-04-02', '2024-04-15'),
('P018', 'C018', 'T018', 'D014', '2024-04-06', '2024-04-20'),
('P019', 'C019', 'T019', 'D015', '2024-04-11', NULL),
('P020', 'C020', 'T020', 'D016', '2024-04-16', NULL),
('P021', 'C003', 'T003', 'D017', '2024-04-21', '2024-05-05'),
('P022', 'C011', 'T011', 'D018', '2024-04-26', '2024-05-10'),
('P023', 'C002', 'T002', 'D001', '2024-05-02', NULL),
('P024', 'C004', 'T016', 'D002', '2024-05-06', '2024-05-20'),
('P025', 'C007', 'T007', 'D003', '2024-05-11', NULL),
('P026', 'C008', 'T008', 'D004', '2024-05-16', NULL),
('P027', 'C001', 'T001', 'D005', '2024-05-21', NULL),
('P028', 'C006', 'T006', 'D006', '2024-05-26', NULL),
('P029', 'C012', 'T012', 'D007', '2024-06-02', '2024-06-10'),
('P030', 'C005', 'T005', 'D008', '2024-06-06', NULL),
('P031', 'C001', 'T015', 'D001', '2024-06-11', NULL),
('P032', 'C002', 'T002', 'D002', '2024-06-13', NULL),
('P033', 'C014', 'T014', 'D003', '2024-06-16', '2024-06-30'),
('P034', 'C015', 'T015', 'D004', '2024-06-19', NULL),
('P035', 'C013', 'T013', 'D005', '2024-06-21', NULL),
('P001', 'C007', 'T007', 'D001', '2024-02-01', NULL),
('P003', 'C001', 'T001', 'D002', '2024-02-10', NULL),
('P005', 'C012', 'T012', 'D004', '2024-02-15', '2024-02-28'),
('P007', 'C010', 'T010', 'D002', '2024-03-01', '2024-03-15'),
('P009', 'C011', 'T011', 'D003', '2024-03-10', '2024-03-25'),
('P011', 'C002', 'T002', 'D001', '2024-03-20', NULL),
('P013', 'C004', 'T004', 'D002', '2024-04-01', '2024-04-15'),
('P015', 'C005', 'T005', 'D004', '2024-04-10', '2024-04-20'),
('P017', 'C006', 'T006', 'D002', '2024-04-25', NULL),
('P019', 'C001', 'T001', 'D003', '2024-05-05', NULL),
('P002', 'C018', 'T018', 'D007', '2024-02-20', NULL),
('P004', 'C016', 'T016', 'D008', '2024-02-28', '2024-03-10'),
('P006', 'C019', 'T019', 'D009', '2024-03-05', NULL),
('P008', 'C020', 'T020', 'D010', '2024-03-12', NULL),
('P010', 'C017', 'T017', 'D009', '2024-03-18', '2024-03-28'),
('P012', 'C003', 'T003', 'D008', '2024-03-22', '2024-04-08'),
('P014', 'C005', 'T005', 'D010', '2024-04-02', '2024-04-18');
GO

-- ----------------------------
-- 11. EXPERIENCE 
-- ----------------------------
CREATE TABLE EXPERIENCE (
    DoctorNo NVARCHAR(10),
    FromDate DATE,
    Position NVARCHAR(50) NOT NULL,
    ToDate DATE NOT NULL,
    Establishment NVARCHAR(100) NOT NULL,
    PRIMARY KEY (DoctorNo, FromDate),
    FOREIGN KEY (DoctorNo) REFERENCES DOCTOR(DoctorNo)
);
GO

INSERT INTO EXPERIENCE (DoctorNo, FromDate, Position, ToDate, Establishment) VALUES
('D001', '2000-09-01', 'student', '2001-06-30', 'Harvard Medical School'),
('D001', '2001-07-01', 'junior houseman', '2003-06-30', 'Mass General Hospital'),
('D001', '2003-07-01', 'registrar', '2006-06-30', 'Johns Hopkins Hospital'),
('D002', '2002-09-01', 'student', '2003-06-30', 'Stanford Medical School'),
('D002', '2003-07-01', 'junior houseman', '2005-06-30', 'Cleveland Clinic'),
('D002', '2005-07-01', 'registrar', '2008-06-30', 'Mayo Clinic'),
('D003', '2001-09-01', 'student', '2002-06-30', 'Oxford Medical School'),
('D003', '2002-07-01', 'junior houseman', '2004-06-30', 'UCSF Medical Center'),
('D003', '2004-07-01', 'registrar', '2007-06-30', 'NYU Langone'),
('D004', '2003-09-01', 'student', '2004-06-30', 'Johns Hopkins Medical School'),
('D004', '2004-07-01', 'junior houseman', '2006-06-30', 'Childrens Hospital LA'),
('D004', '2006-07-01', 'registrar', '2009-06-30', 'Boston Childrens Hospital'),
('D005', '1999-09-01', 'student', '2000-06-30', 'UCLA Medical School'),
('D005', '2000-07-01', 'junior houseman', '2002-06-30', 'MD Anderson'),
('D005', '2002-07-01', 'registrar', '2005-06-30', 'Memorial Sloan Kettering'),
('D006', '2004-09-01', 'student', '2005-06-30', 'Columbia Medical School'),
('D006', '2005-07-01', 'junior houseman', '2007-06-30', 'Mount Sinai Hospital'),
('D006', '2007-07-01', 'registrar', '2010-06-30', 'Cleveland Clinic'),
('D007', '2008-09-01', 'student', '2009-06-30', 'Yale Medical School'),
('D007', '2009-07-01', 'junior houseman', '2011-06-30', 'NYU Langone'),
('D008', '2009-09-01', 'student', '2010-06-30', 'Duke Medical School'),
('D008', '2010-07-01', 'junior houseman', '2012-06-30', 'Johns Hopkins'),
('D009', '2007-09-01', 'student', '2008-06-30', 'Northwestern Medical School'),
('D009', '2008-07-01', 'junior houseman', '2010-06-30', 'Mayo Clinic'),
('D010', '2010-09-01', 'student', '2011-06-30', 'Cornell Medical School'),
('D011', '2009-09-01', 'student', '2010-06-30', 'University of Michigan'),
('D012', '2010-09-01', 'student', '2011-06-30', 'University of Chicago'),
('D013', '2008-09-01', 'student', '2009-06-30', 'University of Pennsylvania'),
('D014', '2011-09-01', 'student', '2012-06-30', 'University of Washington'),
('D015', '2012-09-01', 'student', '2013-06-30', 'Boston University');
GO

-- ----------------------------
-- 12. PERFORMANCE 
-- ----------------------------
CREATE TABLE PERFORMANCE (
    DoctorNo NVARCHAR(10),
    Date DATE NOT NULL,
    Grade NVARCHAR(2) CHECK (Grade IN ('A', 'B', 'C', 'D', 'F')),
    PRIMARY KEY (DoctorNo, Date),
    FOREIGN KEY (DoctorNo) REFERENCES DOCTOR(DoctorNo)
);
GO

INSERT INTO PERFORMANCE (DoctorNo, Date, Grade) VALUES
('D001', '2024-01-15', 'A'), ('D002', '2024-01-15', 'B'), ('D003', '2024-01-15', 'A'),
('D004', '2024-01-15', 'B'), ('D005', '2024-01-15', 'A'), ('D006', '2024-01-15', 'B'),
('D007', '2024-01-15', 'B'), ('D008', '2024-01-15', 'A'), ('D009', '2024-01-15', 'B'),
('D010', '2024-01-15', 'C'), ('D011', '2024-01-15', 'B'), ('D012', '2024-01-15', 'C'),
('D013', '2024-01-15', 'B'), ('D014', '2024-01-15', 'A'), ('D015', '2024-01-15', 'C'),
('D016', '2024-01-15', 'B'), ('D017', '2024-01-15', 'C'), ('D018', '2024-01-15', 'B'),
('D019', '2024-01-15', 'D'), ('D020', '2024-01-15', 'C'),
('D001', '2024-07-15', 'A'), ('D002', '2024-07-15', 'A'), ('D003', '2024-07-15', 'B'),
('D004', '2024-07-15', 'A'), ('D005', '2024-07-15', 'A'), ('D006', '2024-07-15', 'B'),
('D007', '2024-07-15', 'A'), ('D008', '2024-07-15', 'B');
GO

-- ----------------------------
-- 13. OVERSEES 
-- ----------------------------
CREATE TABLE OVERSEES (
    DoctorNo NVARCHAR(10),
    PatientNo NVARCHAR(10),
    PRIMARY KEY (DoctorNo, PatientNo),
    FOREIGN KEY (DoctorNo) REFERENCES DOCTOR(DoctorNo),
    FOREIGN KEY (PatientNo) REFERENCES PATIENT(PatientNo)
);
GO

INSERT INTO OVERSEES (DoctorNo, PatientNo) VALUES
('D001', 'P001'), ('D001', 'P011'), ('D001', 'P015'), ('D001', 'P021'), ('D001', 'P031'),
('D002', 'P003'), ('D002', 'P007'), ('D002', 'P013'), ('D002', 'P017'), ('D002', 'P027'), ('D002', 'P032'),
('D003', 'P009'), ('D003', 'P019'), ('D003', 'P025'), ('D003', 'P033'),
('D004', 'P005'), ('D004', 'P015'), ('D004', 'P021'), ('D004', 'P034'),
('D005', 'P011'), ('D005', 'P023'), ('D005', 'P035'),
('D006', 'P013'), ('D006', 'P025'),
('D007', 'P002'), ('D007', 'P012'), ('D007', 'P022'), ('D007', 'P027'), ('D007', 'P029'),
('D008', 'P004'), ('D008', 'P014'), ('D008', 'P018'), ('D008', 'P024'), ('D008', 'P030'),
('D009', 'P006'), ('D009', 'P010'), ('D009', 'P016'), ('D009', 'P026'),
('D010', 'P008'), ('D010', 'P014'), ('D010', 'P028'),
('D011', 'P015'), ('D012', 'P018'), ('D013', 'P020'), ('D014', 'P022'),
('D015', 'P024'), ('D016', 'P026'), ('D017', 'P028'), ('D018', 'P030'),
('D019', 'P031'), ('D020', 'P032'), ('D007', 'P035'), ('D008', 'P034');
GO




