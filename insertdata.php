<?php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');
header('Access-Control-Allow-Origin: *');

include 'koneksi.php';

$produk = [];
$jumlah = [];

// Query untuk mengambil data produk dan jumlah pembelian
$sql = "SELECT produk, jumlah FROM item ORDER BY produk ASC";

if ($result = $conn->query($sql)) {
    while ($row = $result->fetch_assoc()) {
        $produk[] = $row['produk'];
        $jumlah[] = (int)$row['jumlah'];
    }
    $result->free();
    
    echo json_encode([
        "produk" => $produk,
        "jumlah" => $jumlah
    ], JSON_UNESCAPED_UNICODE);
} else {
    http_response_code(500);
    echo json_encode([
        "error" => "Query gagal",
        "details" => $conn->error
    ], JSON_UNESCAPED_UNICODE);
}

$conn->close();
?>