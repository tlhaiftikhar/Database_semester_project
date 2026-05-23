<?php
// ============================================================
// config.php — SQL Server Connection
// Ivor Paine Memorial Hospital System
// ============================================================

define('DB_SERVER',   'localhost');   // Change to your SQL Server host
define('DB_DATABASE', 'IvorPaineHospital');
define('DB_USERNAME', 'sa');          // Change to your SQL Server username
define('DB_PASSWORD', 'YourPassword'); // Change to your SQL Server password

$connectionOptions = [
    "Database"       => DB_DATABASE,
    "Uid"            => DB_USERNAME,
    "PWD"            => DB_PASSWORD,
    "CharacterSet"   => "UTF-8",
    "TrustServerCertificate" => true,
];

$conn = sqlsrv_connect(DB_SERVER, $connectionOptions);

if ($conn === false) {
    die("<p class='error'>Database connection failed:<br>" 
        . print_r(sqlsrv_errors(), true) . "</p>");
}
?>
