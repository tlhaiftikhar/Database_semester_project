<?php
// reports.php — All 12 required queries
require_once 'php/config.php';

$q = isset($_GET['q']) ? (int)$_GET['q'] : 0;

$titles = [
    1  => "Q1: Consultants and the Doctors in Their Team",
    2  => "Q2: Wards with Sisters, Care Units and Staff Nurses",
    3  => "Q3: Patients, Their Complaints, Treatments and Dates",
    4  => "Q4: Junior Housemen, Their Patients and Staff Nurse",
    5  => "Q5: Consultants with a Unique Speciality",
    6  => "Q6: Complaints, Treatments and Doctor Experience History",
    7  => "Q7: Patients with More Than One Complaint and Treatments",
    8  => "Q8: Patients Grouped by Treatment Within Complaint",
    9  => "Q9: Performance History for a Particular Doctor",
    10 => "Q10: Full Medical Details for a Particular Patient",
    11 => "Q11: Treatments for a Complaint Between Two Dates",
    12 => "Q12: Staff Positions and Count",
];

// Param inputs for Q9, Q10, Q11
$doctorFilter    = isset($_GET['doctorNo'])    ? trim($_GET['doctorNo'])    : '';
$patientFilter   = isset($_GET['patientNo'])   ? trim($_GET['patientNo'])   : '';
$complaintFilter = isset($_GET['complaint'])   ? trim($_GET['complaint'])   : '';
$dateFrom        = isset($_GET['dateFrom'])    ? trim($_GET['dateFrom'])    : '2024-01-01';
$dateTo          = isset($_GET['dateTo'])      ? trim($_GET['dateTo'])      : '2024-12-31';

function runQuery($conn, $sql, $params = []) {
    $res = $params ? sqlsrv_query($conn, $sql, $params) : sqlsrv_query($conn, $sql);
    if (!$res) return [];
    $rows = [];
    while ($row = sqlsrv_fetch_array($res, SQLSRV_FETCH_ASSOC)) {
        // Convert DateTime objects to strings
        foreach ($row as $k => $v) {
            if ($v instanceof DateTime) $row[$k] = $v->format('Y-m-d');
        }
        $rows[] = $row;
    }
    return $rows;
}

$rows = [];
$paramFormHtml = '';

if ($q === 1) {
    $rows = runQuery($conn,
        "SELECT C.DoctorNo AS ConsultantNo, CONDR.DoctorName AS ConsultantName, C.Specialty,
                D.DoctorNo, D.DoctorName, D.Position, D.DateJoinedTeam
         FROM CONSULTANT C
         JOIN DOCTOR CONDR ON C.DoctorNo = CONDR.DoctorNo
         JOIN DOCTOR D     ON D.ConsultantNo = C.DoctorNo
         ORDER BY C.DoctorNo, D.Position");
}
if ($q === 2) {
    $rows = runQuery($conn,
        "SELECT W.WardName, W.Specialty,
                MAX(CASE WHEN N.NurseType='DaySister' THEN N.NurseName END) AS DaySister,
                MAX(CASE WHEN N.NurseType='NightSister' THEN N.NurseName END) AS NightSister,
                CU.CareUnitNo,
                SN_N.NurseName AS StaffNurseInCharge
         FROM WARD W
         JOIN CARE_UNIT CU ON CU.WardName = W.WardName
         LEFT JOIN NURSE N ON N.WardName = W.WardName AND N.NurseType IN ('DaySister','NightSister')
         LEFT JOIN STAFF_NURSE SN ON SN.CareUnitNo = CU.CareUnitNo
         LEFT JOIN NURSE SN_N ON SN_N.StaffNo = SN.StaffNo
         GROUP BY W.WardName, W.Specialty, CU.CareUnitNo, SN_N.NurseName
         ORDER BY W.WardName, CU.CareUnitNo");
}
if ($q === 3) {
    $rows = runQuery($conn,
        "SELECT P.PatientNo, P.PatientName, CO.ComplaintCode, CO.Description AS Complaint,
                T.TreatmentCode, T.Description AS Treatment, RT.DateStarted, RT.DateEnded
         FROM PATIENT P
         JOIN RECEIVES_TREATMENT RT ON RT.PatientNo = P.PatientNo
         JOIN COMPLAINT CO ON CO.ComplaintCode = RT.ComplaintCode
         JOIN TREATMENT T  ON T.TreatmentCode  = RT.TreatmentCode
         ORDER BY P.PatientNo, CO.ComplaintCode, RT.DateStarted");
}
if ($q === 4) {
    $rows = runQuery($conn,
        "SELECT D.DoctorNo, D.DoctorName AS JuniorHouseman, P.PatientNo, P.PatientName,
                P.CareUnitNo, SN_N.NurseName AS StaffNurseInCharge
         FROM DOCTOR D
         JOIN PATIENT P ON P.DoctorNo = D.DoctorNo
         JOIN STAFF_NURSE SN ON SN.CareUnitNo = P.CareUnitNo
         JOIN NURSE SN_N ON SN_N.StaffNo = SN.StaffNo
         WHERE D.Position = 'junior houseman'
         ORDER BY D.DoctorNo, P.PatientNo");
}
if ($q === 5) {
    $rows = runQuery($conn,
        "SELECT C.DoctorNo, D.DoctorName AS ConsultantName, C.Specialty
         FROM CONSULTANT C JOIN DOCTOR D ON D.DoctorNo = C.DoctorNo
         WHERE C.Specialty IN (
             SELECT Specialty FROM CONSULTANT GROUP BY Specialty HAVING COUNT(*) = 1
         )
         ORDER BY C.Specialty");
}
if ($q === 6) {
    $rows = runQuery($conn,
        "SELECT CO.ComplaintCode, CO.Description AS Complaint, T.TreatmentCode,
                T.Description AS Treatment, D.DoctorNo, D.DoctorName AS TreatingDoctor,
                E.FromDate, E.ToDate, E.Position AS PreviousPosition, E.Establishment
         FROM RECEIVES_TREATMENT RT
         JOIN COMPLAINT CO ON CO.ComplaintCode = RT.ComplaintCode
         JOIN TREATMENT T  ON T.TreatmentCode  = RT.TreatmentCode
         JOIN DOCTOR D     ON D.DoctorNo        = RT.TreatingDoctorNo
         LEFT JOIN EXPERIENCE E ON E.DoctorNo   = RT.TreatingDoctorNo
         ORDER BY CO.ComplaintCode, T.TreatmentCode, D.DoctorNo, E.FromDate");
}
if ($q === 7) {
    $rows = runQuery($conn,
        "SELECT P.PatientNo, P.PatientName, CO.ComplaintCode, CO.Description AS Complaint,
                T.TreatmentCode, T.Description AS Treatment, RT.DateStarted, RT.DateEnded
         FROM PATIENT P
         JOIN RECEIVES_TREATMENT RT ON RT.PatientNo     = P.PatientNo
         JOIN COMPLAINT CO          ON CO.ComplaintCode = RT.ComplaintCode
         JOIN TREATMENT T           ON T.TreatmentCode  = RT.TreatmentCode
         WHERE P.PatientNo IN (
             SELECT PatientNo FROM RECEIVES_TREATMENT
             GROUP BY PatientNo HAVING COUNT(DISTINCT ComplaintCode) > 1
         )
         ORDER BY P.PatientNo, CO.ComplaintCode");
}
if ($q === 8) {
    $rows = runQuery($conn,
        "SELECT CO.ComplaintCode, CO.Description AS Complaint, T.TreatmentCode,
                T.Description AS Treatment, P.PatientNo, P.PatientName, RT.DateStarted, RT.DateEnded
         FROM RECEIVES_TREATMENT RT
         JOIN PATIENT P    ON P.PatientNo    = RT.PatientNo
         JOIN COMPLAINT CO ON CO.ComplaintCode = RT.ComplaintCode
         JOIN TREATMENT T  ON T.TreatmentCode  = RT.TreatmentCode
         ORDER BY CO.ComplaintCode, T.TreatmentCode, P.PatientNo");
}
if ($q === 9) {
    // Doctor selector
    $allDr = [];
    $r = sqlsrv_query($conn, "SELECT DoctorNo, DoctorName FROM DOCTOR ORDER BY DoctorNo");
    while ($row = sqlsrv_fetch_array($r, SQLSRV_FETCH_ASSOC)) $allDr[] = $row;

    ob_start(); ?>
    <form method="GET" action="reports.php" style="margin-bottom:16px">
        <input type="hidden" name="q" value="9">
        <div class="form-row">
            <div class="form-group">
                <label>Select Doctor</label>
                <select name="doctorNo" required>
                    <option value="">-- Select --</option>
                    <?php foreach ($allDr as $d): ?>
                    <option value="<?= htmlspecialchars($d['DoctorNo']) ?>"
                        <?= $doctorFilter == $d['DoctorNo'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($d['DoctorNo'] . ' — ' . $d['DoctorName']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group" style="justify-content:flex-end">
                <label>&nbsp;</label>
                <button type="submit" class="btn btn-primary">View</button>
            </div>
        </div>
    </form>
    <?php $paramFormHtml = ob_get_clean();
    if ($doctorFilter) {
        $rows = runQuery($conn,
            "SELECT D.DoctorNo, D.DoctorName, D.Position, P.Date AS ReviewDate, P.Grade
             FROM DOCTOR D JOIN PERFORMANCE P ON P.DoctorNo = D.DoctorNo
             WHERE D.DoctorNo = ? ORDER BY P.Date", [$doctorFilter]);
    }
}
if ($q === 10) {
    $allPt = [];
    $r = sqlsrv_query($conn, "SELECT PatientNo, PatientName FROM PATIENT ORDER BY PatientNo");
    while ($row = sqlsrv_fetch_array($r, SQLSRV_FETCH_ASSOC)) $allPt[] = $row;

    ob_start(); ?>
    <form method="GET" action="reports.php" style="margin-bottom:16px">
        <input type="hidden" name="q" value="10">
        <div class="form-row">
            <div class="form-group">
                <label>Select Patient</label>
                <select name="patientNo" required>
                    <option value="">-- Select --</option>
                    <?php foreach ($allPt as $p): ?>
                    <option value="<?= htmlspecialchars($p['PatientNo']) ?>"
                        <?= $patientFilter == $p['PatientNo'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($p['PatientNo'] . ' — ' . $p['PatientName']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group" style="justify-content:flex-end">
                <label>&nbsp;</label>
                <button type="submit" class="btn btn-primary">View</button>
            </div>
        </div>
    </form>
    <?php $paramFormHtml = ob_get_clean();
    if ($patientFilter) {
        $rows = runQuery($conn,
            "SELECT P.PatientNo, P.PatientName, P.DateOfBirth, P.DateAdmitted,
                    P.WardName, P.CareUnitNo, P.BedNo,
                    D.DoctorName AS PrimaryDoctor, D.Position AS DoctorPosition,
                    CD.DoctorName AS ConsultantName, CN.Specialty,
                    CO.ComplaintCode, CO.Description AS Complaint,
                    T.TreatmentCode, T.Description AS Treatment,
                    TD.DoctorName AS TreatingDoctor, RT.DateStarted, RT.DateEnded
             FROM PATIENT P
             JOIN DOCTOR D ON D.DoctorNo = P.DoctorNo
             LEFT JOIN CONSULTANT CN ON CN.DoctorNo = D.ConsultantNo
             LEFT JOIN DOCTOR CD ON CD.DoctorNo = CN.DoctorNo
             JOIN RECEIVES_TREATMENT RT ON RT.PatientNo = P.PatientNo
             JOIN COMPLAINT CO ON CO.ComplaintCode = RT.ComplaintCode
             JOIN TREATMENT T  ON T.TreatmentCode  = RT.TreatmentCode
             JOIN DOCTOR TD    ON TD.DoctorNo       = RT.TreatingDoctorNo
             WHERE P.PatientNo = ? ORDER BY CO.ComplaintCode, RT.DateStarted", [$patientFilter]);
    }
}
if ($q === 11) {
    $allCo = [];
    $r = sqlsrv_query($conn, "SELECT ComplaintCode, Description FROM COMPLAINT ORDER BY ComplaintCode");
    while ($row = sqlsrv_fetch_array($r, SQLSRV_FETCH_ASSOC)) $allCo[] = $row;

    ob_start(); ?>
    <form method="GET" action="reports.php" style="margin-bottom:16px">
        <input type="hidden" name="q" value="11">
        <div class="form-row">
            <div class="form-group">
                <label>Complaint</label>
                <select name="complaint">
                    <option value="">-- Select --</option>
                    <?php foreach ($allCo as $c): ?>
                    <option value="<?= htmlspecialchars($c['ComplaintCode']) ?>"
                        <?= $complaintFilter == $c['ComplaintCode'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($c['ComplaintCode'] . ' — ' . $c['Description']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Date From</label>
                <input type="date" name="dateFrom" value="<?= htmlspecialchars($dateFrom) ?>">
            </div>
            <div class="form-group">
                <label>Date To</label>
                <input type="date" name="dateTo" value="<?= htmlspecialchars($dateTo) ?>">
            </div>
            <div class="form-group" style="justify-content:flex-end">
                <label>&nbsp;</label>
                <button type="submit" class="btn btn-primary">View</button>
            </div>
        </div>
    </form>
    <?php $paramFormHtml = ob_get_clean();
    if ($complaintFilter) {
        $rows = runQuery($conn,
            "SELECT CO.ComplaintCode, CO.Description AS Complaint, T.TreatmentCode,
                    T.Description AS Treatment, P.PatientNo, P.PatientName,
                    D.DoctorName AS TreatingDoctor, RT.DateStarted, RT.DateEnded
             FROM RECEIVES_TREATMENT RT
             JOIN COMPLAINT CO ON CO.ComplaintCode = RT.ComplaintCode
             JOIN TREATMENT T  ON T.TreatmentCode  = RT.TreatmentCode
             JOIN PATIENT P    ON P.PatientNo       = RT.PatientNo
             JOIN DOCTOR D     ON D.DoctorNo        = RT.TreatingDoctorNo
             WHERE RT.ComplaintCode = ? AND RT.DateStarted BETWEEN ? AND ?
             ORDER BY T.TreatmentCode, RT.DateStarted",
            [$complaintFilter, $dateFrom, $dateTo]);
    }
}
if ($q === 12) {
    $rows = runQuery($conn,
        "SELECT Position, COUNT(*) AS StaffCount FROM (
             SELECT Position FROM DOCTOR
             UNION ALL
             SELECT NurseType AS Position FROM NURSE
         ) AS AllStaff
         GROUP BY Position ORDER BY StaffCount DESC");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Reports — IPMH</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include 'php/header.php'; ?>
<div class="container">
    <div class="page-title">📊 Reports &amp; Queries</div>

    <!-- QUERY NAV -->
    <div class="card" style="padding:16px">
        <div style="display:flex;flex-wrap:wrap;gap:8px">
            <?php for ($i = 1; $i <= 12; $i++): ?>
            <a href="reports.php?q=<?= $i ?>"
               class="btn btn-sm <?= $q == $i ? 'btn-primary' : 'btn-secondary' ?>">
                Q<?= $i ?>
            </a>
            <?php endfor; ?>
        </div>
    </div>

    <?php if ($q > 0): ?>
    <div class="card">
        <h2><?= htmlspecialchars($titles[$q] ?? '') ?></h2>
        <?= $paramFormHtml ?>

        <?php if ($rows): ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <?php foreach (array_keys($rows[0]) as $col): ?>
                        <th><?= htmlspecialchars(str_replace('_', ' ', $col)) ?></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $row): ?>
                    <tr>
                        <?php foreach ($row as $val): ?>
                        <td><?= htmlspecialchars($val ?? '') ?></td>
                        <?php endforeach; ?>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <p style="font-size:.82rem;color:#888;margin-top:10px">
            <?= count($rows) ?> row(s) returned.
        </p>
        <?php elseif (in_array($q, [9,10,11]) && !$paramFormHtml == ''): ?>
            <!-- waiting for input -->
        <?php else: ?>
        <p class="no-data">No results found.</p>
        <?php endif; ?>
    </div>
    <?php else: ?>
    <div class="card">
        <p class="no-data">Select a report from the buttons above.</p>
    </div>
    <?php endif; ?>
</div>
<?php include 'php/footer.php'; ?>
</body>
</html>
