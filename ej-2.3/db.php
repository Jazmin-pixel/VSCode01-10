<?php

function getDB(): PDO {
    static $pdo = null;
    if ($pdo === null) {
      
        $serverName = "localhost\\SQLEXPRESS"; 
        $database = "indel_inventario";
        $uid = ""; 
        $pwd = ""; 

        try {
            $pdo = new PDO(
                "sqlsrv:server=$serverName;Database=$database",
                $uid,
                $pwd,
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]
            );
        } catch (PDOException $e) {
            die("Error crítico de conexión: " . $e->getMessage());
        }
    }
    return $pdo;
}