-- ============================================================
-- IVOR PAINE MEMORIAL HOSPITAL
-- MILESTONE 3 - SQL QUERIES
-- Group: 24i-0727, 24i-0675, 24i-0572 Section D
-- ============================================================

USE IvorPaineHospital;
GO

-- ============================================================
-- QUERY 1: A list of consultants and the doctors in their team.
-- ============================================================
SELECT 
    C.DoctorNo        AS ConsultantNo,
    CONDR.DoctorName  AS ConsultantName,
    C.Specialty,
    D.DoctorNo,
    D.DoctorName,
    D.Position,
    D.DateJoinedTeam
FROM CONSULTANT C
JOIN DOCTOR CONDR ON C.DoctorNo = CONDR.DoctorNo
JOIN DOCTOR D     ON D.ConsultantNo = C.DoctorNo
ORDER BY C.DoctorNo, D.Position;
GO

-- ============================================================
-- QUERY 2: A list of wards with respective sisters, care units
--          and staff nurses in charge of care units.
-- ============================================================
SELECT 
    W.WardName,
    W.Specialty,
    DS_N.NurseName  AS DaySister,
    NS_N.NurseName  AS NightSister,
    CU.CareUnitNo,
    SN_N.NurseName  AS StaffNurseInCharge
FROM WARD W
JOIN CARE_UNIT CU ON CU.WardName = W.WardName
LEFT JOIN NURSE DS_N  ON DS_N.WardName = W.WardName AND DS_N.NurseType = 'DaySister'
LEFT JOIN NURSE NS_N  ON NS_N.WardName = W.WardName AND NS_N.NurseType = 'NightSister'
LEFT JOIN STAFF_NURSE SN ON SN.CareUnitNo = CU.CareUnitNo
LEFT JOIN NURSE SN_N ON SN_N.StaffNo = SN.StaffNo
ORDER BY W.WardName, CU.CareUnitNo;
GO

-- ============================================================
-- QUERY 3: A list of patients and their complaints, treatments
--          and dates of treatment.
-- ============================================================
SELECT 
    P.PatientNo,
    P.PatientName,
    CO.ComplaintCode,
    CO.Description  AS Complaint,
    T.TreatmentCode,
    T.Description   AS Treatment,
    RT.DateStarted,
    RT.DateEnded
FROM PATIENT P
JOIN RECEIVES_TREATMENT RT ON RT.PatientNo = P.PatientNo
JOIN COMPLAINT CO          ON CO.ComplaintCode = RT.ComplaintCode
JOIN TREATMENT T           ON T.TreatmentCode  = RT.TreatmentCode
ORDER BY P.PatientNo, CO.ComplaintCode, RT.DateStarted;
GO

-- ============================================================
-- QUERY 4: A list of junior housemen and their patients and
--          the staff nurse for the care-unit of that patient.
-- ============================================================
SELECT 
    D.DoctorNo,
    D.DoctorName            AS JuniorHouseman,
    P.PatientNo,
    P.PatientName,
    P.CareUnitNo,
    SN_N.NurseName          AS StaffNurseInCharge
FROM DOCTOR D
JOIN PATIENT P   ON P.DoctorNo = D.DoctorNo
JOIN STAFF_NURSE SN  ON SN.CareUnitNo = P.CareUnitNo
JOIN NURSE SN_N      ON SN_N.StaffNo = SN.StaffNo
WHERE D.Position = 'junior houseman'
ORDER BY D.DoctorNo, P.PatientNo;
GO

-- ============================================================
-- QUERY 5: A list of consultants with a unique speciality.
-- ============================================================
SELECT 
    C.DoctorNo,
    D.DoctorName  AS ConsultantName,
    C.Specialty
FROM CONSULTANT C
JOIN DOCTOR D ON D.DoctorNo = C.DoctorNo
WHERE C.Specialty IN (
    SELECT Specialty
    FROM CONSULTANT
    GROUP BY Specialty
    HAVING COUNT(*) = 1
)
ORDER BY C.Specialty;
GO

-- ============================================================
-- QUERY 6: A list of complaints, treatments given for that
--          complaint and experience history of the doctor
--          giving that particular treatment.
-- ============================================================
SELECT 
    CO.ComplaintCode,
    CO.Description          AS Complaint,
    T.TreatmentCode,
    T.Description           AS Treatment,
    D.DoctorNo,
    D.DoctorName            AS TreatingDoctor,
    E.FromDate,
    E.ToDate,
    E.Position              AS PreviousPosition,
    E.Establishment
FROM RECEIVES_TREATMENT RT
JOIN COMPLAINT CO   ON CO.ComplaintCode = RT.ComplaintCode
JOIN TREATMENT T    ON T.TreatmentCode  = RT.TreatmentCode
JOIN DOCTOR D       ON D.DoctorNo       = RT.TreatingDoctorNo
LEFT JOIN EXPERIENCE E ON E.DoctorNo    = RT.TreatingDoctorNo
ORDER BY CO.ComplaintCode, T.TreatmentCode, D.DoctorNo, E.FromDate;
GO

-- ============================================================
-- QUERY 7: A list of patients with more than one complaint
--          and their treatments.
-- ============================================================
SELECT 
    P.PatientNo,
    P.PatientName,
    CO.ComplaintCode,
    CO.Description   AS Complaint,
    T.TreatmentCode,
    T.Description    AS Treatment,
    RT.DateStarted,
    RT.DateEnded
FROM PATIENT P
JOIN RECEIVES_TREATMENT RT ON RT.PatientNo     = P.PatientNo
JOIN COMPLAINT CO          ON CO.ComplaintCode = RT.ComplaintCode
JOIN TREATMENT T           ON T.TreatmentCode  = RT.TreatmentCode
WHERE P.PatientNo IN (
    SELECT PatientNo
    FROM RECEIVES_TREATMENT
    GROUP BY PatientNo
    HAVING COUNT(DISTINCT ComplaintCode) > 1
)
ORDER BY P.PatientNo, CO.ComplaintCode;
GO

-- ============================================================
-- QUERY 8: A list of patients grouped by treatment within
--          complaint.
-- ============================================================
SELECT 
    CO.ComplaintCode,
    CO.Description  AS Complaint,
    T.TreatmentCode,
    T.Description   AS Treatment,
    P.PatientNo,
    P.PatientName,
    RT.DateStarted,
    RT.DateEnded
FROM RECEIVES_TREATMENT RT
JOIN PATIENT P    ON P.PatientNo    = RT.PatientNo
JOIN COMPLAINT CO ON CO.ComplaintCode = RT.ComplaintCode
JOIN TREATMENT T  ON T.TreatmentCode  = RT.TreatmentCode
ORDER BY CO.ComplaintCode, T.TreatmentCode, P.PatientNo;
GO

-- ============================================================
-- QUERY 9: A performance history for a particular doctor.
--          (Pass the DoctorNo as a parameter -- replace 'D001')
-- ============================================================
SELECT 
    D.DoctorNo,
    D.DoctorName,
    D.Position,
    P.Date          AS ReviewDate,
    P.Grade
FROM DOCTOR D
JOIN PERFORMANCE P ON P.DoctorNo = D.DoctorNo
WHERE D.DoctorNo = 'D001'   -- << change as needed
ORDER BY P.Date;
GO

-- ============================================================
-- QUERY 10: Full medical details for a particular patient.
--           (Pass the PatientNo as parameter -- replace 'P001')
-- ============================================================
SELECT 
    P.PatientNo,
    P.PatientName,
    P.DateOfBirth,
    P.DateAdmitted,
    P.WardName,
    P.CareUnitNo,
    P.BedNo,
    D.DoctorName    AS PrimaryDoctor,
    D.Position      AS DoctorPosition,
    CN.DoctorNo     AS ConsultantNo,
    CD.DoctorName   AS ConsultantName,
    CN.Specialty    AS ConsultantSpecialty,
    CO.ComplaintCode,
    CO.Description  AS Complaint,
    T.TreatmentCode,
    T.Description   AS Treatment,
    RT.TreatingDoctorNo,
    TD.DoctorName   AS TreatingDoctorName,
    RT.DateStarted,
    RT.DateEnded
FROM PATIENT P
JOIN DOCTOR D       ON D.DoctorNo      = P.DoctorNo
LEFT JOIN CONSULTANT CN ON CN.DoctorNo = D.ConsultantNo
LEFT JOIN DOCTOR CD ON CD.DoctorNo     = CN.DoctorNo
JOIN RECEIVES_TREATMENT RT ON RT.PatientNo     = P.PatientNo
JOIN COMPLAINT CO          ON CO.ComplaintCode = RT.ComplaintCode
JOIN TREATMENT T           ON T.TreatmentCode  = RT.TreatmentCode
JOIN DOCTOR TD             ON TD.DoctorNo      = RT.TreatingDoctorNo
WHERE P.PatientNo = 'P001'  -- << change as needed
ORDER BY CO.ComplaintCode, RT.DateStarted;
GO

-- ============================================================
-- QUERY 11: A list of treatments given for a particular
--           complaint between two given dates, ordered by
--           treatment.
--           (Replace complaint code and dates as needed)
-- ============================================================
SELECT 
    CO.ComplaintCode,
    CO.Description  AS Complaint,
    T.TreatmentCode,
    T.Description   AS Treatment,
    P.PatientNo,
    P.PatientName,
    D.DoctorName    AS TreatingDoctor,
    RT.DateStarted,
    RT.DateEnded
FROM RECEIVES_TREATMENT RT
JOIN COMPLAINT CO ON CO.ComplaintCode = RT.ComplaintCode
JOIN TREATMENT T  ON T.TreatmentCode  = RT.TreatmentCode
JOIN PATIENT P    ON P.PatientNo      = RT.PatientNo
JOIN DOCTOR D     ON D.DoctorNo       = RT.TreatingDoctorNo
WHERE RT.ComplaintCode = 'C001'                     -- << change complaint
  AND RT.DateStarted BETWEEN '2024-01-01' AND '2024-12-31'  -- << change dates
ORDER BY T.TreatmentCode, RT.DateStarted;
GO

-- ============================================================
-- QUERY 12: A list of the different positions held by staff
--           in the hospital and a count of the number of
--           staff in each position.
-- ============================================================
SELECT 
    Position,
    COUNT(*) AS StaffCount
FROM (
    -- Doctor positions
    SELECT Position FROM DOCTOR
    UNION ALL
    -- Nurse types from NURSE table
    SELECT NurseType AS Position FROM NURSE
) AS AllStaff
GROUP BY Position
ORDER BY StaffCount DESC;
GO
