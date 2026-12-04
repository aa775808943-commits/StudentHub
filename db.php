<?php
$server = 'muhanad\SQL2025_NEW';
$database = "StudentHub";
$dsn = "sqlsrv:Server=$server;Database=$database;Encrypt=yes;TrustServerCertificate=yes";
// null,
// null
$conn = new PDO($dsn, null, null);
// );
$conn->setAttribute(
    PDO::ATTR_ERRMODE,
    PDO::ERRMODE_EXCEPTION
);
