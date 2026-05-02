<?php
// Konfigurasi SQLite (Alternatif MySQL)
define('DB_FILE', __DIR__ . '/../harvest_hub.sqlite');

// Koneksi SQLite
function getConnection() {
    try {
        $db = new PDO('sqlite:' . DB_FILE);
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        // Enable foreign keys
        $db->exec('PRAGMA foreign_keys = ON;');
        return $db;
    } catch(PDOException $e) {
        die("Koneksi gagal: " . $e->getMessage());
    }
}

// Fungsi helper untuk query (kompatibel dengan MySQL version)
function query($sql) {
    $db = getConnection();
    $result = $db->query($sql);
    return $result;
}

function execute($sql) {
    $db = getConnection();
    $result = $db->exec($sql);
    return $result;
}
?>
