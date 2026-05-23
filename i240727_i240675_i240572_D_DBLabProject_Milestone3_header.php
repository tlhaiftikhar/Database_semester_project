<?php
// Detect current page for active nav highlighting
$page = basename($_SERVER['PHP_SELF']);
?>
<header>
    <div class="logo">🏥</div>
    <div>
        <h1>Ivor Paine Memorial Hospital</h1>
        <p>Hospital Management System &mdash; CS204 Database Systems Lab Project</p>
    </div>
</header>
<nav>
    <a href="index.php"            class="<?= $page=='index.php'?'active':'' ?>">Dashboard</a>
    <a href="patient_record.php"   class="<?= $page=='patient_record.php'?'active':'' ?>">Patient Record</a>
    <a href="ward_record.php"      class="<?= $page=='ward_record.php'?'active':'' ?>">Ward Record</a>
    <a href="consultant_team.php"  class="<?= $page=='consultant_team.php'?'active':'' ?>">Consultant Team</a>
    <a href="reports.php"          class="<?= $page=='reports.php'?'active':'' ?>">Reports</a>
</nav>
