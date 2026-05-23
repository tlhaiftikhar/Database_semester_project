<?php
// ward_record.php
// Form & Report: Input Ward Name → Show Ward Record
require_once 'php/config.php';

$msg = '';

// ---- ADD WARD ----
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'add_ward') {
        $stmt = sqlsrv_query($conn,
            "INSERT INTO WARD (WardName, Specialty) VALUES (?, ?)",
            [trim($_POST['WardName']), trim($_POST['Specialty'])]);
        $msg = $stmt ? '<div class="alert alert-success">✅ Ward added.</div>'
                     : '<div class="alert alert-error">❌ Error: ' . print_r(sqlsrv_errors(), true) . '</div>';
    }
}

$selectedWard = isset($_GET['ward']) ? trim($_GET['ward']) : '';
$wardData     = null;
$wardPatients = [];

if ($selectedWard !== '') {
    $r = sqlsrv_query($conn, "SELECT * FROM WARD WHERE WardName = ?", [$selectedWard]);
    $wardData = sqlsrv_fetch_array($r, SQLSRV_FETCH_ASSOC);

    // Day/Night sisters for this ward
    $rs = sqlsrv_query($conn,
        "SELECT NurseName, NurseType FROM NURSE WHERE WardName = ? AND NurseType IN ('DaySister','NightSister')",
        [$selectedWard]);
    $sisters = ['DaySister' => [], 'NightSister' => []];
    while ($row = sqlsrv_fetch_array($rs, SQLSRV_FETCH_ASSOC)) {
        $sisters[$row['NurseType']][] = $row['NurseName'];
    }

    // Staff & Non-Reg nurses
    $rn = sqlsrv_query($conn,
        "SELECT NurseName, NurseType FROM NURSE WHERE WardName = ? AND NurseType IN ('StaffNurse','NonRegNurse') ORDER BY NurseType, NurseName",
        [$selectedWard]);
    $nurseGroups = ['StaffNurse' => [], 'NonRegNurse' => []];
    while ($row = sqlsrv_fetch_array($rn, SQLSRV_FETCH_ASSOC)) {
        $nurseGroups[$row['NurseType']][] = $row['NurseName'];
    }

    // Patients in the ward
    $rp = sqlsrv_query($conn,
        "SELECT P.PatientNo, P.PatientName, P.CareUnitNo, P.BedNo, P.DateAdmitted,
                D.DoctorName, C.DoctorNo AS ConsultantNo, CD.DoctorName AS ConsultantName
         FROM PATIENT P
         JOIN DOCTOR D ON D.DoctorNo = P.DoctorNo
         LEFT JOIN CONSULTANT C ON C.DoctorNo = D.ConsultantNo
         LEFT JOIN DOCTOR CD ON CD.DoctorNo = C.DoctorNo
         WHERE P.WardName = ?
         ORDER BY P.CareUnitNo, P.BedNo", [$selectedWard]);
    while ($row = sqlsrv_fetch_array($rp, SQLSRV_FETCH_ASSOC)) {
        $wardPatients[] = $row;
    }
}

// Wards for dropdown
$wards = [];
$r = sqlsrv_query($conn, "SELECT WardName, Specialty FROM WARD ORDER BY WardName");
while ($row = sqlsrv_fetch_array($r, SQLSRV_FETCH_ASSOC)) $wards[] = $row;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Ward Record — IPMH</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include 'php/header.php'; ?>
<div class="container">
    <div class="page-title">🏢 Ward Record</div>
    <?= $msg ?>

    <!-- SELECT WARD -->
    <div class="card">
        <h2>Select Ward</h2>
        <form method="GET" action="ward_record.php">
            <div class="form-row">
                <div class="form-group">
                    <label>Ward Name</label>
                    <select name="ward">
                        <option value="">-- Select Ward --</option>
                        <?php foreach ($wards as $w): ?>
                        <option value="<?= htmlspecialchars($w['WardName']) ?>"
                            <?= $selectedWard == $w['WardName'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($w['WardName'] . ' (' . $w['Specialty'] . ')') ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group" style="justify-content:flex-end">
                    <label>&nbsp;</label>
                    <button type="submit" class="btn btn-primary">🔍 View Ward Record</button>
                </div>
            </div>
        </form>
    </div>

    <!-- WARD RECORD DISPLAY -->
    <?php if ($wardData): ?>
    <div class="card">
        <h2>IVOR PAINE MEMORIAL HOSPITAL — WARD RECORD</h2>
        <div class="form-row">
            <div class="form-group"><label>Ward Name</label>
                <input type="text" value="<?= htmlspecialchars($wardData['WardName']) ?>" readonly></div>
            <div class="form-group"><label>Specialty</label>
                <input type="text" value="<?= htmlspecialchars($wardData['Specialty']) ?>" readonly></div>
        </div>
        <div class="form-row">
            <div class="form-group"><label>Day Sister(s)</label>
                <input type="text" value="<?= htmlspecialchars(implode(', ', $sisters['DaySister']) ?: 'N/A') ?>" readonly></div>
            <div class="form-group"><label>Night Sister(s)</label>
                <input type="text" value="<?= htmlspecialchars(implode(', ', $sisters['NightSister']) ?: 'N/A') ?>" readonly></div>
        </div>
        <div class="form-row">
            <div class="form-group"><label>Staff Nurses</label>
                <textarea readonly><?= htmlspecialchars(implode(', ', $nurseGroups['StaffNurse']) ?: 'N/A') ?></textarea></div>
            <div class="form-group"><label>Non-Registered Nurses</label>
                <textarea readonly><?= htmlspecialchars(implode(', ', $nurseGroups['NonRegNurse']) ?: 'N/A') ?></textarea></div>
        </div>
        <hr style="margin:16px 0;border-color:#dde8f5">
        <h2>Patient Information</h2>
        <?php if ($wardPatients): ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Patient No</th>
                        <th>Patient Name</th>
                        <th>Care Unit</th>
                        <th>Bed No</th>
                        <th>Consultant</th>
                        <th>Date Admitted</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($wardPatients as $p): ?>
                    <tr>
                        <td><a href="patient_record.php?patientNo=<?= urlencode($p['PatientNo']) ?>">
                            <?= htmlspecialchars($p['PatientNo']) ?></a></td>
                        <td><?= htmlspecialchars($p['PatientName']) ?></td>
                        <td><?= htmlspecialchars($p['CareUnitNo']) ?></td>
                        <td><?= htmlspecialchars($p['BedNo']) ?></td>
                        <td><?= htmlspecialchars($p['ConsultantName'] ?? 'N/A') ?></td>
                        <td><?= is_object($p['DateAdmitted']) ? $p['DateAdmitted']->format('Y-m-d') : htmlspecialchars($p['DateAdmitted']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
        <p class="no-data">No patients currently in this ward.</p>
        <?php endif; ?>
    </div>
    <?php elseif ($selectedWard !== ''): ?>
    <div class="alert alert-error">Ward not found.</div>
    <?php endif; ?>

    <!-- ADD WARD FORM -->
    <div class="card">
        <h2>➕ Add New Ward</h2>
        <form method="POST" action="ward_record.php">
            <input type="hidden" name="action" value="add_ward">
            <div class="form-row">
                <div class="form-group">
                    <label>Ward Name *</label>
                    <input type="text" name="WardName" placeholder="e.g. Ward P" required>
                </div>
                <div class="form-group">
                    <label>Specialty *</label>
                    <input type="text" name="Specialty" placeholder="e.g. Ophthalmology" required>
                </div>
            </div>
            <button type="submit" class="btn btn-success">💾 Add Ward</button>
        </form>
    </div>
</div>
<?php include 'php/footer.php'; ?>
</body>
</html>
