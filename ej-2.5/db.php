<?php

function getDB(): PDO {
    $serverName = "localhost\SQLEXPRESS"; 
    $database   = "sistema_apuntes";

    try {
        $dsn = "sqlsrv:server=$serverName;database=$database;Encrypt=false;TrustServerCertificate=true";
        $pdo = new PDO($dsn);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        return $pdo;
    } catch (PDOException $e) {
        die("Error de conexión a SQL Server: " . $e->getMessage());
    }
}