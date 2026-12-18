<?php 
// DB credentials.
define('DB_HOST','localhost');
define('DB_USER','postgres');
define('DB_PASS','admin');
define('DB_NAME','donorflow');
define('DB_PORT','5432');
// Establish database connection.
try {
    $dbh = new PDO("pgsql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); 
    echo "<Script> alert('Connected');</script>";
    // Optional: Set error mode
} catch (PDOException $e) {
    exit("Error: " . $e->getMessage());
}
?>