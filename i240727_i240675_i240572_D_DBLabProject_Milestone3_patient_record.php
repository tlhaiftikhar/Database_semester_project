<?php
// patient_record.php
// Form: Input Patient No → Show Patient Record with complaints/treatments
// Also includes Add Patient, Add Treatment Record
require_once 'php/config.php';

$msg = '';

// ---- HANDLE ADD PATIENT ----
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {

    if ($_POST['action'] === 'add_patient') {
        $sql = "INSERT INTO PATIENT 
                    (PatientNo, PatientName, DateOfBirth, WardName, CareUnitNo, BedNo, DateAdmitted, DoctorNo)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $params = [
            trim($_POST['PatientNo']),
            trim($_POST['PatientName']),
            trim($_POST['DateOfBirth']),
            $_POST['WardName'],
            $_POST['CareUnitNo'],
            $_POST['BedNo'],
            trim($_POST['DateAdmitted']),
            $_POST['DoctorNo'],
        ];
        $stmt = sqlsrv_query($conn, $sql, $params);
        $msg = $stmt ? '<div class="alert alert-success">✅ Patient added successfully.</div>'
                     : '<div class="alert alert-error">❌ Error: ' . print_r(sqlsrv_errors(), true) . '</div>';
    }

    if ($_POST['action'] === 'add_treatment') {
        $sql = "INSERT INTO RECEIVES_TREATMENT
                    (PatientNo, ComplaintCode, TreatmentCode, TreatingDoctorNo, DateStarted, DateEnded)
                VALUES (?, ?, ?, ?, ?, ?)";
        $dateEnded = !empty($_POST['DateEnded']) ? trim($_POST['DateEnded']) : null;
        $params = [
            trim($_POST['PatientNo']),
            $_POST['ComplaintCode'],
            $_POST['TreatmentCode'],
            $_POST['TreatingDoctorNo'],
            trim($_POST['DateStarted']),
            $dateEnded,
        ];
        $stmt = sqlsrv_query($conn, $sql, $params);
        $msg = $stmt ? '<div class="alert alert-success">✅ Treatment record added.</div>'
                     : '<div class="alert alert-error">❌ Error: ' . print_r(sqlsrv_errors(), true) . '</div>';
    }

    if ($_POST['action'] === 'delete_patient') {
        sqlsrv_query($conn, "DELETE FROM OVERSEES WHERE PatientNo = ?", [trim($_POST['del_PatientNo'])]);
        sqlsrv_query($conn, "DELETE FROM RECEIVES_TREATMENT WHERE PatientNo = ?", [trim($_POST['del_PatientNo'])]);
        $stmt = sqlsrv_query($conn, "DELETE FROM PATIENT WHERE PatientNo = ?", [trim($_POST['del_PatientNo'])]);
        $msg = $stmt ? '<div class="alert alert-success">✅ Patient deleted.</div>'
                     : '<div class="alert alert-error">❌ Error deleting patient.</div>';
    }
}

// ---- LOOK UP PATIENT ----
$searchNo  = isset($_GET['patientNo']) ? trim($_GET['patientNo']) : '';
$patient   = null;
$treatments = [];

if ($searchNo !== '') {
    $res = sqlsrv_query($conn,
        "SELECT P.*, D.DoctorName, D.Position,
                C.DoctorNo AS ConsultantNo, CD.DoctorName AS ConsultantName, C.Specialty
         FROM PATIENT P
         JOIN DOCTOR D ON D.DoctorNo = P.DoctorNo
         LEFT JOIN CONSULTANT C ON C.DoctorNo = D.ConsultantNo
         LEFT JOIN DOCTOR CD ON CD.DoctorNo = C.DoctorNo
         WHERE P.PatientNo = ?", [$searchNo]);
    $patient = sqlsrv_fetch_array($res, SQLSRV_FETCH_ASSOC);

    $res2 = sqlsrv_query($conn,
        "SELECT RT.ComplaintCode, CO.Description AS Complaint,
                RT.TreatmentCode, T.Description AS Treatment,
                RT.TreatingDoctorNo, D.DoctorName AS TreatingDoctor,
                RT.DateStarted, RT.DateEnded
         FROM RECEIVES_TREATMENT RT
         JOIN COMPLAINT CO ON CO.ComplaintCode = RT.ComplaintCode
         JOIN TREATMENT T  ON T.TreatmentCode  = RT.TreatmentCode
         JOIN DOCTOR D     ON D.DoctorNo        = RT.TreatingDoctorNo
         WHERE RT.PatientNo = ?
         ORDER BY CO.ComplaintCode, RT.DateStarted", [$searchNo]);
    while ($row = sqlsrv_fetch_array($res2, SQLSRV_FETCH_ASSOC)) {
        $treatments[] = $row;
    }
}

// ---- DROP-DOWN DATA ----
function fetchPairs($conn, $sql, $keyCol, $labelCol) {
    $res = sqlsrv_query($conn, $sql);
    $out = [];
    while ($r = sqlsrv_fetch_array($res, SQLSRV_FETCH_ASSOC)) {
        $out[$r[$keyCol]] = $r[$labelCol];
    }
    return $out;
}
$wards      = fetchPairs($conn, "SELECT WardName, WardName AS N FROM WARD ORDER BY WardName", 'WardName', 'N');
$careUnits  = fetchPairs($conn, "SELECT CareUnitNo, CareUnitNo AS N FROM CARE_UNIT ORDER BY CareUnitNo", 'CareUnitNo', 'N');
$beds       = fetchPairs($conn, "SELECT BedNo, BedNo AS N FROM BED WHERE Status='Available' OR Status='Occupied' ORDER BY BedNo", 'BedNo', 'N');
$doctors    = fetchPairs($conn, "SELECT DoctorNo, DoctorName FROM DOCTOR ORDER BY DoctorName", 'DoctorNo', 'DoctorName');
$complaints = fetchPairs($conn, "SELECT ComplaintCode, Description FROM COMPLAINT ORDER BY ComplaintCode", 'ComplaintCode', 'Description');
$treatments_list = fetchPairs($conn, "SELECT TreatmentCode, Description FROM TREATMENT ORDER BY TreatmentCode", 'TreatmentCode', 'Description');

// ALL patients list
$allPatients = [];
$res = sqlsrv_query($conn, "SELECT PatientNo, PatientName FROM PATIENT ORDER BY PatientNo");
while ($r = sqlsrv_fetch_array($res, SQLSRV_FETCH_ASSOC)) $allPatients[] = $r;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Patient Record — IPMH</title>
<link rel="stylesheet" href="css/style.css">
<script src="js/app.js" defer></script>
</head>
<body>
<?php include 'php/header.php'; ?>
<div class="container">
    <div class="page-title">🏥 Patient Record</div>
    <?= $msg ?>

    <!-- SEARCH FORM -->
    <div class="card">
        <h2>Search Patient Record</h2>
        <form method="GET" action="patient_record.php">
            <div class="form-row">
                <div class="form-group">
                    <label>Select Patient</label>
                    <select name="patientNo">
                        <option value="">-- Select --</option>
                        <?php foreach ($allPatients as $p): ?>
                        <option value="<?= htmlspecialchars($p['PatientNo']) ?>"
                            <?= $searchNo == $p['PatientNo'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($p['PatientNo'] . ' — ' . $p['PatientName']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group" style="justify-content:flex-end">
                    <label>&nbsp;</label>
                    <button type="submit" class="btn btn-primary">🔍 View Record</button>
                </div>
            </div>
        </form>
    </div>

    <!-- PATIENT RECORD DISPLAY -->
    <?php if ($patient): ?>
    <div class="card">
        <h2>IVOR PAINE MEMORIAL HOSPITAL — PATIENT RECORD</h2>
        <div class="form-row">
            <div class="form-group"><label>Patient No</label>
                <input type="text" value="<?= htmlspecialchars($patient['PatientNo']) ?>" readonly></div>
            <div class="form-group"><label>Doctor No</label>
                <input type="text" value="<?= htmlspecialchars($patient['DoctorNo']) ?>" readonly></div>
        </div>
        <div class="form-row">
            <div class="form-group"><label>Doctor Name</label>
                <input type="text" value="<?= htmlspecialchars($patient['DoctorName']) ?>" readonly></div>
            <div class="form-group"><label>Consultant</label>
                <input type="text" value="<?= htmlspecialchars($patient['ConsultantName'] ?? 'N/A') ?>" readonly></div>
        </div>
        <div class="form-row">
            <div class="form-group"><label>Patient Name</label>
                <input type="text" value="<?= htmlspecialchars($patient['PatientName']) ?>" readonly></div>
            <div class="form-group"><label>Date of Birth</label>
                <input type="text" value="<?= is_object($patient['DateOfBirth']) ? $patient['DateOfBirth']->format('Y-m-d') : htmlspecialchars($patient['DateOfBirth']) ?>" readonly></div>
        </div>
        <div class="form-row">
            <div class="form-group"><label>Ward</label>
                <input type="text" value="<?= htmlspecialchars($patient['WardName']) ?>" readonly></div>
            <div class="form-group"><label>Care Unit</label>
                <input type="text" value="<?= htmlspecialchars($patient['CareUnitNo']) ?>" readonly></div>
            <div class="form-group"><label>Bed No</label>
                <input type="text" value="<?= htmlspecialchars($patient['BedNo']) ?>" readonly></div>
            <div class="form-group"><label>Date Admitted</label>
                <input type="text" value="<?= is_object($patient['DateAdmitted']) ? $patient['DateAdmitted']->format('Y-m-d') : htmlspecialchars($patient['DateAdmitted']) ?>" readonly></div>
        </div>
        <hr style="margin:16px 0;border-color:#dde8f5">
        <h2>Medical History</h2>
        <?php if ($treatments): ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Complaint Code</th>
                        <th>Complaint</th>
                        <th>Treatment Code</th>
                        <th>Treatment</th>
                        <th>Doctor</th>
                        <th>Date Started</th>
                        <th>Date Ended</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($treatments as $t): ?>
                    <tr>
                        <td><span class="badge badge-blue"><?= htmlspecialchars($t['ComplaintCode']) ?></span></td>
                        <td><?= htmlspecialchars($t['Complaint']) ?></td>
                        <td><span class="badge badge-green"><?= htmlspecialchars($t['TreatmentCode']) ?></span></td>
                        <td><?= htmlspecialchars($t['Treatment']) ?></td>
                        <td><?= htmlspecialchars($t['TreatingDoctor']) ?></td>
                        <td><?= is_object($t['DateStarted']) ? $t['DateStarted']->format('Y-m-d') : htmlspecialchars($t['DateStarted']) ?></td>
                        <td><?= $t['DateEnded'] ? (is_object($t['DateEnded']) ? $t['DateEnded']->format('Y-m-d') : htmlspecialchars($t['DateEnded'])) : '<em>Ongoing</em>' ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
        <p class="no-data">No treatment records found.</p>
        <?php endif; ?>

        <!-- DELETE PATIENT -->
        <form method="POST" style="margin-top:14px"
              onsubmit="return confirm('Delete patient <?= htmlspecialchars($patient['PatientNo']) ?>? This will remove all related records.')">
            <input type="hidden" name="action" value="delete_patient">
            <input type="hidden" name="del_PatientNo" value="<?= htmlspecialchars($patient['PatientNo']) ?>">
            <button type="submit" class="btn btn-danger btn-sm">🗑 Delete This Patient</button>
        </form>
    </div>
    <?php elseif ($searchNo !== ''): ?>
    <div class="alert alert-error">No patient found with No: <?= htmlspecialchars($searchNo) ?></div>
    <?php endif; ?>

    <!-- ADD NEW PATIENT FORM -->
    <div class="card">
        <h2>➕ Add New Patient</h2>
        <form method="POST" action="patient_record.php">
            <input type="hidden" name="action" value="add_patient">
            <div class="form-row">
                <div class="form-group">
                    <label>Patient No *</label>
                    <input type="text" name="PatientNo" placeholder="e.g. P036" required>
                </div>
                <div class="form-group">
                    <label>Patient Name *</label>
                    <input type="text" name="PatientName" placeholder="Full Name" required>
                </div>
                <div class="form-group">
                    <label>Date of Birth *</label>
                    <input type="date" name="DateOfBirth" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Ward *</label>
                    <select name="WardName" required>
                        <option value="">-- Select Ward --</option>
                        <?php foreach ($wards as $k => $v): ?>
                        <option value="<?= htmlspecialchars($k) ?>"><?= htmlspecialchars($v) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Care Unit *</label>
                    <select name="CareUnitNo" required>
                        <option value="">-- Select Care Unit --</option>
                        <?php foreach ($careUnits as $k => $v): ?>
                        <option value="<?= htmlspecialchars($k) ?>"><?= htmlspecialchars($v) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Bed No *</label>
                    <select name="BedNo" required>
                        <option value="">-- Select Bed --</option>
                        <?php foreach ($beds as $k => $v): ?>
                        <option value="<?= htmlspecialchars($k) ?>"><?= htmlspecialchars($v) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Date Admitted *</label>
                    <input type="date" name="DateAdmitted" required>
                </div>
                <div class="form-group">
                    <label>Assigned Doctor *</label>
                    <select name="DoctorNo" required>
                        <option value="">-- Select Doctor --</option>
                        <?php foreach ($doctors as $k => $v): ?>
                        <option value="<?= htmlspecialchars($k) ?>"><?= htmlspecialchars($k . ' — ' . $v) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <button type="submit" class="btn btn-success">💾 Add Patient</button>
        </form>
    </div>

    <!-- ADD TREATMENT RECORD -->
    <div class="card">
        <h2>💊 Add Treatment Record</h2>
        <form method="POST" action="patient_record.php">
            <input type="hidden" name="action" value="add_treatment">
            <div class="form-row">
                <div class="form-group">
                    <label>Patient *</label>
                    <select name="PatientNo" required>
                        <option value="">-- Select Patient --</option>
                        <?php foreach ($allPatients as $p): ?>
                        <option value="<?= htmlspecialchars($p['PatientNo']) ?>">
                            <?= htmlspecialchars($p['PatientNo'] . ' — ' . $p['PatientName']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Complaint *</label>
                    <select name="ComplaintCode" required>
                        <option value="">-- Select --</option>
                        <?php foreach ($complaints as $k => $v): ?>
                        <option value="<?= htmlspecialchars($k) ?>"><?= htmlspecialchars($k . ' — ' . $v) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Treatment *</label>
                    <select name="TreatmentCode" required>
                        <option value="">-- Select --</option>
                        <?php foreach ($treatments_list as $k => $v): ?>
                        <option value="<?= htmlspecialchars($k) ?>"><?= htmlspecialchars($k . ' — ' . $v) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Treating Doctor *</label>
                    <select name="TreatingDoctorNo" required>
                        <option value="">-- Select --</option>
                        <?php foreach ($doctors as $k => $v): ?>
                        <option value="<?= htmlspecialchars($k) ?>"><?= htmlspecialchars($k . ' — ' . $v) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Date Started *</label>
                    <input type="date" name="DateStarted" required>
                </div>
                <div class="form-group">
                    <label>Date Ended (leave blank if ongoing)</label>
                    <input type="date" name="DateEnded">
                </div>
            </div>
            <button type="submit" class="btn btn-success">💾 Add Treatment Record</button>
        </form>
    </div>
</div>
<?php include 'php/footer.php'; ?>
</body>
</html>
