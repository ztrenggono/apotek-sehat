<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apotek Jaya Abadi - Landing Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        .hero {
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
            color: white;
            padding: 100px 0;
        }
        .feature-card {
            transition: transform 0.3s;
        }
        .feature-card:hover {
            transform: translateY(-10px);
        }
        .navbar-brand {
            font-weight: bold;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="#"><i class="bi bi-capsule"></i> Apotek Jaya Abadi</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#home">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#features">Fitur</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">Tentang</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Kontak</a>
                    </li>
                    @auth
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('home.page') }}">Dashboard</a>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">Register</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="container text-center">
            <h1 class="display-4 fw-bold">Selamat Datang di Apotek Jaya Abadi</h1>
            <p class="lead">Solusi kesehatan terpercaya dengan layanan modern dan obat berkualitas tinggi</p>
            <a href="#features" class="btn btn-light btn-lg mt-3">Pelajari Lebih Lanjut</a>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-5 text-primary">Fitur Unggulan Kami</h2>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card feature-card h-100 border-primary">
                        <div class="card-body text-center">
                            <i class="bi bi-capsule-pill text-primary" style="font-size: 3rem;"></i>
                            <h5 class="card-title mt-3">Beragam Obat</h5>
                            <p class="card-text">Koleksi lengkap obat-obatan untuk berbagai kebutuhan kesehatan Anda.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card feature-card h-100 border-primary">
                        <div class="card-body text-center">
                            <i class="bi bi-person-check text-primary" style="font-size: 3rem;"></i>
                            <h5 class="card-title mt-3">Konsultasi Ahli</h5>
                            <p class="card-text">Tim apoteker profesional siap memberikan konsultasi kesehatan.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card feature-card h-100 border-primary">
                        <div class="card-body text-center">
                            <i class="bi bi-clock text-primary" style="font-size: 3rem;"></i>
                            <h5 class="card-title mt-3">Layanan 24/7</h5>
                            <p class="card-text">Pelayanan kesehatan yang tersedia kapan saja Anda butuhkan.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h2 class="text-primary mb-4">Tentang Apotek Jaya Abadi</h2>
                    <p>Apotek Jaya Abadi telah melayani masyarakat dengan komitmen tinggi terhadap kesehatan dan kesejahteraan. Kami menyediakan obat-obatan berkualitas dengan harga terjangkau dan layanan yang ramah.</p>
                    <p>Dengan tim apoteker berpengalaman dan fasilitas modern, kami siap membantu Anda menjaga kesehatan keluarga.</p>
                    <a href="#contact" class="btn btn-primary">Hubungi Kami</a>
                </div>
                <div class="col-md-6">
                    <img src="https://via.placeholder.com/500x300/007bff/ffffff?text=Apotek+Jaya+Abadi" alt="Apotek Jaya Abadi" class="img-fluid rounded shadow">
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-5 text-primary">Hubungi Kami</h2>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="text-center">
                        <i class="bi bi-geo-alt text-primary" style="font-size: 2rem;"></i>
                        <h5 class="mt-3">Alamat</h5>
                        <p>Jl. Kenangan No. 123, Kota Sejahtera</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="text-center">
                        <i class="bi bi-telephone text-primary" style="font-size: 2rem;"></i>
                        <h5 class="mt-3">Telepon</h5>
                        <p>(021) 123-4567</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="text-center">
                        <i class="bi bi-envelope text-primary" style="font-size: 2rem;"></i>
                        <h5 class="mt-3">Email</h5>
                        <p>info@apotekjayaabadi.com</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-primary text-white py-4">
        <div class="container text-center">
            <p>&copy; 2024 Apotek Jaya Abadi. All rights reserved.</p>
            <p>Dibuat dengan <i class="bi bi-heart-fill text-danger"></i> untuk kesehatan masyarakat</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Smooth scrolling
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
    </script>
</body>
</html>
