<?php


include 'koneksi.php';


// Pastikan semua field diisi
if (isset($_POST['nama']) && isset($_POST['email']) && isset($_POST['pesan'])) {
    $nama  = $conn->real_escape_string(trim($_POST['nama']));
    $email = $conn->real_escape_string(trim($_POST['email']));
    $pesan = $conn->real_escape_string(trim($_POST['pesan']));
    
    // Validasi input
    if (empty($nama) || empty($email) || empty($pesan)) {
        echo json_encode(["status" => "error", "message" => "Semua field harus diisi"]);
        exit;
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(["status" => "error", "message" => "Format email tidak valid"]);
        exit;
    }

    // Query insert ke tabel kontak
    $sql = "INSERT INTO kontak (nama, email, pesan, tanggal) VALUES ('$nama', '$email', '$pesan', NOW())";

    if ($conn->query($sql) === TRUE) {
        echo json_encode(["status" => "success", "message" => "Pesan berhasil dikirim!"]);
        header('Location:index.php');
    } else {
        error_log("Database error: " . $conn->error);
        echo json_encode(["status" => "error", "message" => "Gagal menyimpan ke database: " . $conn->error]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Data tidak lengkap"]);
}

$conn->close();
?>