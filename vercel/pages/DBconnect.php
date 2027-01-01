<?php
// Connects to the database and starts the login session.
//
// On Vercel the settings come from Environment Variables (TiDB Cloud).
// On your own laptop (XAMPP) those are empty, so it uses localhost / root / no password.

$servername = getenv('TIDB_HOST') ?: "localhost";
$port       = getenv('TIDB_PORT') ?: 3306;
$username   = getenv('TIDB_USER') ?: "root";
$password   = getenv('TIDB_PASSWORD') ?: "";
$dbname     = getenv('TIDB_DATABASE') ?: "bracu_coop";

$conn = mysqli_init();

try {
    if (getenv('TIDB_HOST')) {
        // TiDB Cloud only accepts secure (TLS) connections.
        // Use the server's own list of trusted certificates.
        $ca = null;
        foreach (array("/etc/pki/tls/certs/ca-bundle.crt", "/etc/ssl/certs/ca-certificates.crt", "/etc/ssl/cert.pem") as $file) {
            if (file_exists($file)) { $ca = $file; break; }
        }
        mysqli_ssl_set($conn, null, null, $ca, null, null);
        mysqli_real_connect($conn, $servername, $username, $password, $dbname, (int)$port, null, MYSQLI_CLIENT_SSL);
    }
    else {
        mysqli_real_connect($conn, $servername, $username, $password, $dbname, (int)$port);
    }
}
catch (mysqli_sql_exception $e) {
    die("Connection failed: " . $e->getMessage());
}

mysqli_set_charset($conn, "utf8mb4");   // names may be written in Bangla

// date() gives the date in Bangladesh, wherever the server is
date_default_timezone_set("Asia/Dhaka");

// Vercel runs every request on a fresh server, so normal PHP sessions (saved as files)
// would be lost. Save them in the database instead.
require_once(__DIR__ . '/session_db.php');
?>
