<?php
// consultant_team.php
// Form: Input Staff No → Show Consultant Team Record
require_once 'php/config.php';

$msg = '';

// ---- ADD PERFORMANCE RECORD ----
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'add_performance') {
        $stmt = sqlsrv_query($conn,
            "INSERT INTO PERFORMANCE (DoctorNo, Date, Grade) VALUES (?, ?, ?)",
            [trim($_POST['DoctorNo']), trim($_POST['Date']), trim($_POST['Grade'])]);
        $msg = $stmt ? '<div class="alert alert-success">✅ Performance record added.</div>'
                     : '<div class="alert alert-error">❌ Error: ' . print_r(sqlsrv_errors(), true) . '</div>';
    }
    if ($_POST['action'] === 'add_experience') {
        $stmt = sqlsrv_query($conn,
            "INSERT INTO EXPERIENCE (DoctorNo, FromDate, Position, ToDate, Establishment) VALUES (?, ?, ?, ?, ?)",
            [trim($_POST['DoctorNo']), trim($_POST['FromDate']),
             trim($_POST['Position']), trim($_POST['ToDate']),
             trim($_POST['Establishment'])]);
        $msg = $stmt ? '<div class="alert alert-success">✅ Experience record added.</div>'
                     : '<div class="alert alert-error">❌ Error: ' . print_r(sqlsrv_errors(), true) . '</div>';
    }
}

$searchNo  = isset($_GET['staffNo']) ? trim($_GET['staffNo']) : '';
$doctor    = null;
$experience = [];
$performance = [];

if ($searchNo !== '') {
    $res = sqlsrv_query($conn,
        "SELECT D.DoctorNo, D.DoctorName, D.Position, D.DateJoinedTeam,
                D.ConsultantNo, CD.DoctorName AS ConsultantName, C.Specialty
         FROM DOCTOR D
         LEFT JOIN CONSULTANT C  ON C.DoctorNo  = D.ConsultantNo
         LEFT JOIN DOCTOR CD     ON CD.DoctorNo  = C.DoctorNo
         WHERE D.DoctorNo = ?", [$searchNo]);
    $doctor = sqlsrv_fetch_array($res, SQLSRV_FETCH_ASSOC);

    $re = sqlsrv_query($conn,
        "SELECT FromDate, ToDate, Position, Establishment
         FROM EXPERIENCE WHERE DoctorNo = ? ORDER BY FromDate", [$searchNo]);
    while ($row = sqlsrv_fetch_array($re, SQLSRV_FETCH_ASSOC)) $experience[] = $row;

    $rp = sqlsrv_query($conn,
        "SELECT Date, Grade FROM PERFORMANCE WHERE DoctorNo = ? ORDER BY Date", [$searchNo]);
    while ($row = sqlsrv_fetch_array($rp, SQLSRV_FETCH_ASSOC)) $performance[] = $row;
}

// All doctors for dropdown
$allDoctors = [];
$r = sqlsrv_query($conn, "SELECT DoctorNo, DoctorName, Position FROM DOCTOR ORDER BY DoctorNo");
while ($row = sqlsrv_fetch_array($r, SQLSRV_FETCH_ASSOC)) $allDoctors[] = $row;

$positions = ['student', 'junior houseman', 'senior houseman', 'assistant registrar', 'registrar', 'consultant'];
$grades    = ['A', 'B', 'C', 'D', 'F'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Consultant Team Record — IPMH</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include 'php/header.php'; ?>
<div class="container">
    <div class="page-title">👨‍⚕️ Consultant Team Record</div>
    <?= $msg ?>

    <!-- SEARCH -->
    <div class="card">
        <h2>Search Staff Record</h2>
        <form method="GET" action="consultant_team.php">
            <div class="form-row">
                <div class="form-group">
                    <label>Select Staff Member</label>
                    <select name="staffNo">
                        <option value="">-- Select Staff --</option>
                        <?php foreach ($allDoctors as $d): ?>
                        <option value="<?= htmlspecialchars($d['DoctorNo']) ?>"
                            <?= $searchNo == $d['DoctorNo'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($d['DoctorNo'] . ' — ' . $d['DoctorName'] . ' (' . $d['Position'] . ')') ?>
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

    <?php if ($doctor): ?>
    <!-- TEAM RECORD DISPLAY -->
    <div class="card">
        <h2>IVOR PAINE MEMORIAL HOSPITAL — CONSULTANT TEAM RECORD</h2>
        <div class="form-row">
            <div class="form-group"><label>Staff No</label>
                <input type="text" value="<?= htmlspecialchars($doctor['DoctorNo']) ?>" readonly></div>
            <div class="form-group"><label>Name</label>
                <input type="text" value="<?= htmlspecialchars($doctor['DoctorName']) ?>" readonly></div>
        </div>
        <div class="form-row">
            <div class="form-group"><label>Position</label>
                <input type="text" value="<?= htmlspecialchars($doctor['Position']) ?>" readonly></div>
            <div class="form-group"><label>Date Joined Team</label>
                <input type="text" value="<?= is_object($doctor['DateJoinedTeam']) ? $doctor['DateJoinedTeam']->format('Y-m-d') : htmlspecialchars($doctor['DateJoinedTeam']) ?>" readonly></div>
        </div>
        <?php if ($doctor['ConsultantNo']): ?>
        <div class="form-row">
            <div class="form-group"><label>Consultant (Team Leader)</label>
                <input type="text" value="<?= htmlspecialchars($doctor['ConsultantNo'] . ' — ' . ($doctor['ConsultantName'] ?? '')) ?>" readonly></div>
            <div class="form-group"><label>Specialty</label>
                <input type="text" value="<?= htmlspecialchars($doctor['Specialty'] ?? '') ?>" readonly></div>
        </div>
        <?php endif; ?>

        <hr style="margin:16px 0;border-color:#dde8f5">
        <h2>Previous Experience</h2>
        <?php if ($experience): ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>From Date</th><th>To Date</th><th>Position</th><th>Establishment</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($experience as $e): ?>
                    <tr>
                        <td><?= is_object($e['FromDate']) ? $e['FromDate']->format('Y-m-d') : htmlspecialchars($e['FromDate']) ?></td>
                        <td><?= is_object($e['ToDate'])   ? $e['ToDate']->format('Y-m-d')   : htmlspecialchars($e['ToDate'])   ?></td>
                        <td><?= htmlspecialchars($e['Position']) ?></td>
                        <td><?= htmlspecialchars($e['Establishment']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?><p class="no-data">No experience records found.</p><?php endif; ?>

        <hr style="margin:16px 0;border-color:#dde8f5">
        <h2>Progress / Performance History</h2>
        <?php if ($performance): ?>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Review Date</th><th>Performance Grade</th></tr></thead>
                <tbody>
                    <?php foreach ($performance as $p): ?>
                    <tr>
                        <td><?= is_object($p['Date']) ? $p['Date']->format('Y-m-d') : htmlspecialchars($p['Date']) ?></td>
                        <td>
                            <?php
                            $grade = htmlspecialchars($p['Grade']);
                            $cls = ['A'=>'badge-green','B'=>'badge-blue','C'=>'badge-orange','D'=>'badge-red','F'=>'badge-red'];
                            ?>
                            <span class="badge <?= $cls[$grade] ?? 'badge-blue' ?>"><?= $grade ?></span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?><p class="no-data">No performance records found.</p><?php endif; ?>
    </div>
    <?php elseif ($searchNo !== ''): ?>
    <div class="alert alert-error">No staff found with No: <?= htmlspecialchars($searchNo) ?></div>
    <?php endif; ?>

    <!-- ADD PERFORMANCE -->
    <div class="card">
        <h2>➕ Add Performance Record</h2>
        <form method="POST" action="consultant_team.php<?= $searchNo ? '?staffNo=' . urlencode($searchNo) : '' ?>">
            <input type="hidden" name="action" value="add_performance">
            <div class="form-row">
                <div class="form-group">
                    <label>Doctor *</label>
                    <select name="DoctorNo" required>
                        <option value="">-- Select --</option>
                        <?php foreach ($allDoctors as $d): ?>
                        <option value="<?= htmlspecialchars($d['DoctorNo']) ?>"
                            <?= $searchNo == $d['DoctorNo'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($d['DoctorNo'] . ' — ' . $d['DoctorName']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Review Date *</label>
                    <input type="date" name="Date" required>
                </div>
                <div class="form-group">
                    <label>Grade *</label>
                    <select name="Grade" required>
                        <option value="">-- Select --</option>
                        <?php foreach ($grades as $g): ?>
                        <option value="<?= $g ?>"><?= $g ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <button type="submit" class="btn btn-success">💾 Save Performance</button>
        </form>
    </div>

    <!-- ADD EXPERIENCE -->
    <div class="card">
        <h2>➕ Add Experience Record</h2>
        <form method="POST" action="consultant_team.php<?= $searchNo ? '?staffNo=' . urlencode($searchNo) : '' ?>">
            <input type="hidden" name="action" value="add_experience">
            <div class="form-row">
                <div class="form-group">
                    <label>Doctor *</label>
                    <select name="DoctorNo" required>
                        <option value="">-- Select --</option>
                        <?php foreach ($allDoctors as $d): ?>
                        <option value="<?= htmlspecialchars($d['DoctorNo']) ?>"
                            <?= $searchNo == $d['DoctorNo'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($d['DoctorNo'] . ' — ' . $d['DoctorName']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>From Date *</label>
                    <input type="date" name="FromDate" required>
                </div>
                <div class="form-group">
                    <label>To Date *</label>
                    <input type="date" name="ToDate" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Position *</label>
                    <select name="Position" required>
                        <option value="">-- Select --</option>
                        <?php foreach ($positions as $pos): ?>
                        <option value="<?= htmlspecialchars($pos) ?>"><?= htmlspecialchars(ucwords($pos)) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Establishment *</label>
                    <input type="text" name="Establishment" placeholder="Hospital/University name" required>
                </div>
            </div>
            <button type="submit" class="btn btn-success">💾 Save Experience</button>
        </form>
    </div>
</div>
<?php include 'php/footer.php'; ?>
</body>
</html>
