<?php
class DatabaseConfig {
    const HOST = 'localhost';
    const USER = 'root';
    const PASS = '';
    const DBNAME = 'sistema_tramites';
    const CHARSET = 'utf8mb4';
}

function getDBConnection() {
    try {
        $dsn = "mysql:host=" . DatabaseConfig::HOST . ";dbname=" . DatabaseConfig::DBNAME . ";charset=" . DatabaseConfig::CHARSET;
        $pdo = new PDO($dsn, DatabaseConfig::USER, DatabaseConfig::PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    } catch (PDOException $e) {
        die("Error de conexión: " . $e->getMessage());
    }
}
?>