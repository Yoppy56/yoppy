<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Selalu Bahagia Kopi</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center" href="#home">
        <img src="img/logo.png" alt="Logo" class="rounded-circle me-2">
        <span>SELALU BAHAGIA KOPI</span>
      </a>
      <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav">
          <li class="nav-item"><a class="nav-link active" href="#home">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="#tentang">Tentang</a></li>
          <li class="nav-item"><a class="nav-link" href="#produk">Produk</a></li>
          <li class="nav-item"><a class="nav-link" href="#metrics">Grafik</a></li>
          <li class="nav-item"><a class="nav-link" href="#lokasi">Lokasi</a></li>
          <li class="nav-item"><a class="nav-link" href="#kontak">Kontak</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <section id="home" class="hero-section">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-6 hero-content">
          <h1 class="hero-title">SELALU<br>BAHAGIA<br>KOPI</h1>
          <p class="hero-subtitle">Walau hati berantakan, jangan lupa <strong>SELALU BAHAGIA ☕</strong></p>
          <a href="#produk" class="hero-cta">Lihat Produk Kami</a>
        </div>

        <!-- Carousel Foto -->
        <div class="col-lg-6 hero-image text-center mt-5 mt-lg-0">
          <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">
            <div class="carousel-indicators">
              <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
              <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
              <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
              <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="3"></button>
            </div>

            <div class="carousel-inner rounded-4 shadow-lg">
              <div class="carousel-item active">
                <img src="img/boot.jpg" class="d-block w-100 rounded-4 hero-img" alt="Kopi 1">
              </div>
              <div class="carousel-item">
                <img src="img/bos.jpg" class="d-block w-100 rounded-4 hero-img" alt="Kopi 2">
              </div>
              <div class="carousel-item">
                <img src="img/jualan cfd.jpg" class="d-block w-100 rounded-4 hero-img" alt="Kopi 3">
              </div>
              <div class="carousel-item">
                <img src="img/suasana sore.jpg" class="d-block w-100 rounded-4 hero-img" alt="Kopi 4">
              </div>
            </div>

            <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
              <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
              <span class="carousel-control-next-icon"></span>
            </button>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Tentang Kami -->
  <section id="tentang" class="about-section">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-6 mb-5 mb-lg-0">
          <div class="about-image">
            <img src="img/jual.jpg" alt="Tentang Kami" class="img-fluid">
          </div>
        </div>
        <div class="col-lg-6">
          <p class="section-label">Tentang Kami</p>
          <h2 class="section-title">Gerakan Kecil dengan Cerita Besar</h2>
          <p class="section-text">
            Kami percaya bahwa secangkir kopi bisa menyatukan banyak cerita.
            Berawal dari motor listrik dan semangat berbagi rasa, kami hadir setiap sore menyajikan kopi terbaik langsung ke tempat Anda.
          </p>
          <p class="section-text">
            Setiap tegukan adalah perjalanan rasa yang kami hadirkan dengan penuh cinta dan dedikasi untuk membuat hari Anda lebih bahagia.
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- Produk -->
  <section id="produk" class="products-section">
    <div class="container">
      <div class="text-center mb-5">
        <p class="section-label">Menu Spesial</p>
        <h2 class="section-title">Produk Kami</h2>
      </div>

      <div class="row g-4">
        <!-- Product cards remain the same -->
        <div class="col-md-6 col-lg-3">
          <div class="product-card">
            <img src="img/kopsu aren.jpg" class="product-image" alt="Kopi Susu Gula Aren">
            <h5 class="product-title">Kopi Susu Gula Aren</h5>
            <p class="product-desc">Perpaduan kopi, susu segar, dan gula aren yang pas di setiap tegukan.</p>
          </div>
        </div>

        <div class="col-md-6 col-lg-3">
          <div class="product-card">
            <img src="img/redvelvet.jpg" class="product-image" alt="Red Velvet">
            <h5 class="product-title">Red Velvet</h5>
            <p class="product-desc">Rasa red velvet lembut berpadu dengan susu dan gula alami.</p>
          </div>
        </div>

        <div class="col-md-6 col-lg-3">
          <div class="product-card">
            <img src="img/choco.jpg" class="product-image" alt="Choco">
            <h5 class="product-title">Choco</h5>
            <p class="product-desc">Perpaduan coklat, susu, dan manisnya gula alami.</p>
          </div>
        </div>

        <div class="col-md-6 col-lg-3">
          <div class="product-card">
            <img src="img/cookiescream.jpg" class="product-image" alt="Cookies and Cream">
            <h5 class="product-title">Cookies and Cream</h5>
            <p class="product-desc">Manis dan lembut menggabungkan kue coklat dengan es krim vanilla.</p>
          </div>
        </div>

        <div class="col-md-6 col-lg-3">
          <div class="product-card">
            <img src="img/kopsu.jpg" class="product-image" alt="Kopi Susu">
            <h5 class="product-title">Kopi Susu</h5>
            <p class="product-desc">Perpaduan kopi berkualitas dan susu segar dengan cita rasa pas.</p>
          </div>
        </div>

        <div class="col-md-6 col-lg-3">
          <div class="product-card">
            <img src="img/kopsu rasa.jpg" class="product-image" alt="Kopi Susu Rasa">
            <h5 class="product-title">Kopi Susu Rasa</h5>
            <p class="product-desc">Tersedia rasa Butterscotch, Hazelnut, Vanilla, dan lainnya.</p>
          </div>
        </div>

        <div class="col-md-6 col-lg-3">
          <div class="product-card">
            <img src="img/americano.jpg" class="product-image" alt="Americano">
            <h5 class="product-title">Americano</h5>
            <p class="product-desc">Kopi murni tanpa gula dengan cita rasa klasik.</p>
          </div>
        </div>

        <div class="col-md-6 col-lg-3">
          <div class="product-card">
            <img src="img/matcha.jpg" class="product-image" alt="Matcha">
            <h5 class="product-title">Matcha</h5>
            <p class="product-desc">Rasa matcha berpadu lembut dengan manis alami gula.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- GRAFIK PEMBELIAN PRODUK -->
  <section id="metrics" class="metrics-section">
    <div class="container">
      <div class="metrics-header">
        <h1 class="metrics-main-title">Grafik Pembelian Produk</h1>
        <p class="metrics-subtitle">Data penjualan berbagai varian produk Selalu Bahagia Kopi ☕</p>
      </div>
      <div class="chart-container text-center">
        <canvas id="salesChart" height="100"></canvas>
      </div>
    </div>
  </section>

  <!-- Location Section -->
  <section id="lokasi" class="location-section">
    <div class="container">
      <div class="text-center mb-5">
        <p class="section-label">Temukan Kami</p>
        <h2 class="section-title">Lokasi Kami</h2>
        <div class="time-badge">
          ☀️ Pagi: 08.00–16.00 | 🌙 Malam: 15.00–23.00
        </div>
      </div>

      <div class="row">
        <div class="col-lg-6 mb-5">
          <h4 class="mb-4 fw-bold" style="color: #f59e0b;">☀️ Lokasi Pagi</h4>
          
          <div class="location-card">
            <p class="location-name">📍 Depan Solo Techno Park / Pintu Belakang UNS</p>
            <a href="https://maps.app.goo.gl/oa8cnGdSwbVuTCir6" target="_blank" class="location-btn">Buka Maps</a>
          </div>

          <div class="location-card">
            <p class="location-name">📍 Depan Pengadilan Negeri Surakarta</p>
            <a href="https://maps.app.goo.gl/wAKFKA8nHyKDnuGYA" target="_blank" class="location-btn">Buka Maps</a>
          </div>

          <div class="location-card">
            <p class="location-name">📍 Kantor Pos Besar Indonesia</p>
            <a href="https://maps.app.goo.gl/drtB89nwn8PAx9hP8" target="_blank" class="location-btn">Buka Maps</a>
          </div>
        </div>

        <div class="col-lg-6">
          <h4 class="mb-4 fw-bold" style="color: #f59e0b;">🌙 Lokasi Malam</h4>
          
          <div class="location-card">
            <p class="location-name">📍 Depan Solo Techno Park / Pintu Belakang UNS</p>
            <a href="https://maps.app.goo.gl/oa8cnGdSwbVuTCir6" target="_blank" class="location-btn">Buka Maps</a>
          </div>

          <div class="location-card">
            <p class="location-name">📍 Depan Pengadilan Negeri Surakarta</p>
            <a href="https://maps.app.goo.gl/wAKFKA8nHyKDnuGYA" target="_blank" class="location-btn">Buka Maps</a>
          </div>

          <div class="location-card">
            <p class="location-name">📍 Depan Solo Grand Mall</p>
            <a href="https://maps.app.goo.gl/3gZRhVQdrVivHcav5" target="_blank" class="location-btn">Buka Maps</a>
          </div>

          <div class="location-card">
            <p class="location-name">📍 Depan Warung Bu Trini</p>
            <a href="https://maps.app.goo.gl/piXjQ5Gn5sHDTijf6" target="_blank" class="location-btn">Buka Maps</a>
          </div>

          <div class="location-card">
            <p class="location-name">📍 Solo Baru - Apartemen The Kayangan</p>
            <a href="https://maps.app.goo.gl/y6qHvZvJ2Z6B5cft9" target="_blank" class="location-btn">Buka Maps</a>
          </div>

          <div class="location-card">
            <p class="location-name">📍 Parkiran Gate 1 Benteng Vastenburg</p>
            <a href="https://maps.app.goo.gl/3gZRhVQdrVivHcav5" target="_blank" class="location-btn">Buka Maps</a>
          </div>

          <div class="location-card">
            <p class="location-name">📍 Mandiri KCP Slamet Riyadi</p>
            <a href="https://maps.app.goo.gl/HRZcg7n3spHHXbjE9" target="_blank" class="location-btn">Buka Maps</a>
          </div>

          <div class="location-card">
            <p class="location-name">📍 Depan Toko Asia Baru</p>
            <a href="https://maps.app.goo.gl/mtrnxT1vuRLq8oHH6" target="_blank" class="location-btn">Buka Maps</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Kontak -->
  <section id="kontak" class="contact-section">
    <div class="container">
      <h2 class="contact-title">Hubungi Kami</h2>
      <p class="contact-info"><strong>Telp/WA:</strong> 0859-9806-6235</p>
      <p class="contact-info"><strong>Instagram:</strong> @selalubahagiakopi</p>
      
      <!-- Form Kontak dengan AJAX -->
      <div class="row justify-content-center mt-4">
        <div class="col-md-8">
          <div class="card shadow">
            <div class="card-body">
              <h5 class="card-title text-center mb-4">Kirim Pesan kepada Kami</h5>
              
              <form id="contactForm" action="proseskontak.php" method="POST">
                <div class="mb-3">
                  <input type="text" name="nama" class="form-control" placeholder="Nama Anda" required>
                </div>
                <div class="mb-3">
                  <input type="email" name="email" class="form-control" placeholder="Email Anda" required>
                </div>
                <div class="mb-3">
                  <textarea name="pesan" class="form-control" rows="4" placeholder="Tulis pesan Anda..." required></textarea>
                </div>
                <button type="submit" class="btn btn-warning w-100">Kirim Pesan</button>
              </form>
              
              <div id="notification" class="mt-3 text-center"></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <footer class="text-center py-3">
    <p class="mb-0">© 2025 Selalu Bahagia Kopi | Kota Surakarta</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <script>
    // Grafik Pembelian Produk
    document.addEventListener('DOMContentLoaded', function () {
      let chart;

      function loadGrafik() {
        fetch('insertdata.php?t=' + new Date().getTime())
          .then(response => response.json())
          .then(data => {
            const ctx = document.getElementById('salesChart').getContext('2d');

            if (chart) {
              chart.data.labels = data.produk;
              chart.data.datasets[0].data = data.jumlah;
              chart.update();
            } else {
              chart = new Chart(ctx, {
                type: 'bar',
                data: {
                  labels: data.produk,
                  datasets: [{
                    label: 'Jumlah Pembelian',
                    data: data.jumlah,
                    backgroundColor: 'white',
                    borderColor: 'orange',
                    hoverBackgroundColor: 'orange',
                    borderWidth: 2,
                    borderRadius: 10
                  }]
                },
                options: {
                  responsive: true,
                  plugins: {
                    legend: {
                      display: true,
                      position: 'top',
                      labels: { color: 'white', font: { weight: '600' } }
                    },
                    title: {
                      display: true,
                      text: 'Data Pembelian Produk Bulan Ini',
                      color: 'white',
                      font: { size: 18, weight: '700' }
                    }
                  },
                  scales: {
                    x: {
                      ticks: { color: 'white', font: { weight: '500' } },
                      grid: { display: false }
                    },
                    y: {
                      beginAtZero: true,
                      ticks: { color: 'white' },
                      grid: { color: 'white' }
                    }
                  }
                }
              });
            }
          })
          .catch(error => console.error('Gagal mengambil data grafik:', error));
      }

      // Jalankan pertama kali
      loadGrafik();

      // Perbarui otomatis setiap 5 detik
      setInterval(loadGrafik, 0);
    });
  </script>

</body>
</html>