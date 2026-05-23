<?php
// index.php — Dashboard
require_once 'php/config.php';

// Count stats
function getCount($conn, $table) {
    $res = sqlsrv_query($conn, "SELECT COUNT(*) AS cnt FROM $table");
    $row = sqlsrv_fetch_array($res, SQLSRV_FETCH_ASSOC);
    return $row['cnt'];
}
$stats = [
    'Patients'   => getCount($conn, 'PATIENT'),
    'Doctors'    => getCount($conn, 'DOCTOR'),
    'Nurses'     => getCount($conn, 'NURSE'),
    'Wards'      => getCount($conn, 'WARD'),
    'Care Units' => getCount($conn, 'CARE_UNIT'),
    'Complaints' => getCount($conn, 'COMPLAINT'),
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Ivor Paine Memorial Hospital</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include 'php/header.php'; ?>
<div class="container">
    <div class="page-title">📊 Dashboard</div>

    <div class="tiles">
        <?php
        $icons = ['Patients'=>'🏥','Doctors'=>'👨‍⚕️','Nurses'=>'👩‍⚕️',
                  'Wards'=>'🏢','Care Units'=>'🩺','Complaints'=>'📋'];
        $links = ['Patients'=>'patient_record.php','Doctors'=>'consultant_team.php',
                  'Nurses'=>'ward_record.php','Wards'=>'ward_record.php',
                  'Care Units'=>'ward_record.php','Complaints'=>'patient_record.php'];
        foreach ($stats as $label => $count): ?>
        <a href="<?= $links[$label] ?>" class="tile">
            <div class="icon"><?= $icons[$label] ?></div>
            <div class="count"><?= $count ?></div>
            <div class="label"><?= $label ?></div>
        </a>
        <?php endforeach; ?>
    </div>

    <div class="card">
        <h2>📌 Quick Navigation — Forms &amp; Reports</h2>
        <div class="form-row" style="flex-wrap:wrap;gap:10px;">
            <a href="patient_record.php" class="btn btn-primary">🏥 Patient Record</a>
            <a href="ward_record.php"    class="btn btn-primary">🏢 Ward Record</a>
            <a href="consultant_team.php" class="btn btn-primary">👨‍⚕️ Consultant Team Record</a>
        </div>
    </div>

    <div class="card">
        <h2>📊 Reports / Queries</h2>
        <div class="form-row" style="flex-wrap:wrap;gap:10px;">
            <a href="reports.php?q=1" class="btn btn-secondary btn-sm">Q1: Consultants &amp; Teams</a>
            <a href="reports.php?q=2" class="btn btn-secondary btn-sm">Q2: Wards &amp; Sisters</a>
            <a href="reports.php?q=3" class="btn btn-secondary btn-sm">Q3: Patient Complaints</a>
            <a href="reports.php?q=4" class="btn btn-secondary btn-sm">Q4: Junior Housemen</a>
            <a href="reports.php?q=5" class="btn btn-secondary btn-sm">Q5: Unique Specialities</a>
            <a href="reports.php?q=6" class="btn btn-secondary btn-sm">Q6: Complaint Treatments</a>
            <a href="reports.php?q=7" class="btn btn-secondary btn-sm">Q7: Multi-Complaint Patients</a>
            <a href="reports.php?q=8" class="btn btn-secondary btn-sm">Q8: Grouped by Treatment</a>
            <a href="reports.php?q=9" class="btn btn-secondary btn-sm">Q9: Doctor Performance</a>
            <a href="reports.php?q=10" class="btn btn-secondary btn-sm">Q10: Full Patient Details</a>
            <a href="reports.php?q=11" class="btn btn-secondary btn-sm">Q11: Treatments by Date</a>
            <a href="reports.php?q=12" class="btn btn-secondary btn-sm">Q12: Staff Positions Count</a>
        </div>
    </div>
</div>
<?php include 'php/footer.php'; ?>
</body>
</html>
