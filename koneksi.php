<?php
if (!isset($conn)) {
    $host = "localhost";
    $user = "root";
    $pass = "";
    $db   = "user_20236010";

    $conn = new mysqli($host, $user, $pass, $db);

    if ($conn->connect_error) {
        error_log("Koneksi gagal: " . $conn->connect_error);
        exit("Terjadi kesalahan koneksi ke database.");
    }
    
    $conn->set_charset("utf8mb4");
}
?>
