<?php
$serverName = "UMAIRABDULLAH12\\UMAIR";
$database   = "ivor_pain_hospital";

try {
    // Omitting $uid and $pwd tells SQL Server to use Windows Authentication
    $conn = new PDO("sqlsrv:server=$serverName;Database=$database");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Connected successfully!";
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>