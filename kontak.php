<?php
include 'koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Kontak Kami</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-light">

<div class="container mt-5">
  <h3 class="text-center mb-4">Hubungi Kami</h3>

  <form id="formKontak" class="p-4 bg-light rounded text-dark shadow-sm">
    <div class="mb-3">
      <input type="text" class="form-control" name="nama" placeholder="Nama Anda" required>
    </div>
    <div class="mb-3">
      <input type="email" class="form-control" name="email" placeholder="Email Anda" required>
    </div>
    <div class="mb-3">
      <textarea class="form-control" name="pesan" rows="4" placeholder="Tulis pesan Anda..." required></textarea>
    </div>
    <div class="d-grid">
      <button type="submit" class="btn btn-primary fw-bold">Kirim Pesan</button>
    </div>
  </form>

  <p id="notifikasi" class="text-center mt-3 fw-bold"></p>
</div>

<script>
document.getElementById('formKontak').addEventListener('submit', function(e) {
  e.preventDefault(); // Cegah reload halaman

  const form = e.target;
  const data = new FormData(form);

  fetch('proseskontak.php', {
    method: 'POST',
    body: data
  })
  .then(res => res.json())
  .then(data => {
    const notif = document.getElementById('notifikasi');
    if (data.status === 'success') {
      notif.textContent = '✅ Pesan berhasil dikirim!';
      notif.style.color = 'lightgreen';
      form.reset(); // Kosongkan form agar bisa kirim lagi
    } else {
      notif.textContent = '❌ Gagal: ' + data.message;
      notif.style.color = 'red';
    }

    // Hilangkan pesan setelah 3 detik
    setTimeout(() => notif.textContent = '', 3000);
  })
  .catch(err => {
    alert('Terjadi kesalahan koneksi jaringan.');
    console.error(err);
  });
});
</script>
</body>
</html>
