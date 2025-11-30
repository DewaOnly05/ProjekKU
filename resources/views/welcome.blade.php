<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Sistem Input & Rekap Nilai</title>

  <!-- Google Fonts: Poppins & Nunito -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=Nunito:wght@300;400;600;700&display=swap" rel="stylesheet">
  <!-- Bootstrap 5.3 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css">
  <!-- Animate.css -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
  <!-- AOS (Animate On Scroll) -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css">

  <!-- Custom CSS -->
  <style>
    :root {
      --primary-color: #6777ef;
      --secondary-color: #4e73df;
      --accent-color: #2b5fc9;
      --success-color: #28a745;
      --light-bg: #f9f9f9;
      --text-color: #333;
    }
    body {
      font-family: 'Poppins', 'Nunito', sans-serif;
      background: var(--light-bg);
      color: var(--text-color);
      margin: 0;
      padding: 0;
      overflow-x: hidden;
    }
    /* HERO SECTION */
    .hero {
      min-height: 100vh;
      background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      text-align: center;
      padding: 0 20px;
      color: #fff;
      position: relative;
      overflow: hidden;
    }
    .hero::before {
      content: '';
      position: absolute;
      width: 200%;
      height: 200%;
      background: radial-gradient(circle, rgba(255,255,255,0.1) 10%, transparent 10%);
      background-size: 50px 50px;
      animation: moveBackground 20s linear infinite;
    }
    @keyframes moveBackground {
      0% { transform: translate(0, 0); }
      100% { transform: translate(50px, 50px); }
    }
    .hero-content {
      position: relative;
      z-index: 1;
    }
    .hero h1 {
      font-size: 3.5rem;
      font-weight: 700;
      margin-bottom: 20px;
    }
    .hero p {
      font-size: 1.3rem;
      margin-bottom: 30px;
      max-width: 700px;
    }
    .btn-cta {
      background-color: #fff;
      color: var(--secondary-color);
      padding: 14px 45px;
      border: none;
      border-radius: 50px;
      font-weight: 600;
      font-size: 1.1rem;
      transition: all 0.3s ease;
      margin: 0 10px;
      display: inline-block;
    }
    .btn-cta:hover {
      background-color: var(--success-color);
      color: #fff;
      transform: scale(1.05);
    }
    .btn-cta-outline {
      background-color: transparent;
      color: #fff;
      border: 2px solid #fff;
    }
    .btn-cta-outline:hover {
      background-color: #fff;
      color: var(--secondary-color);
    }
    /* SECTION STYLE */
    .section {
      padding: 80px 20px;
    }
    .section-title {
      font-size: 2.5rem;
      font-weight: 600;
      margin-bottom: 50px;
      color: var(--secondary-color);
    }
    /* FEATURE CARDS */
    .feature-card {
      border: none;
      border-radius: 15px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      background-color: #fff;
      height: 100%;
    }
    .feature-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
    }
    .feature-card i {
      font-size: 3.5rem;
      margin-bottom: 20px;
    }
    .feature-card.admin i { color: #dc3545; }
    .feature-card.teacher i { color: #28a745; }
    .feature-card.parent i { color: #ffc107; }
    .feature-card h5 {
      font-weight: 600;
      color: var(--text-color);
      margin-bottom: 15px;
    }
    /* ROLES SECTION */
    .roles-section {
      background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    }
    /* LOGIN OPTIONS */
    .login-option {
      background: #fff;
      border-radius: 15px;
      padding: 30px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
      transition: all 0.3s ease;
      margin-bottom: 20px;
    }
    .login-option:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    }
    .login-option i {
      font-size: 3rem;
      margin-bottom: 15px;
    }
    .login-option.admin i { color: #dc3545; }
    .login-option.teacher i { color: #28a745; }
    .login-option.parent i { color: #ffc107; }
    /* FOOTER */
    footer {
      background: var(--secondary-color);
      color: #fff;
      text-align: center;
      padding: 40px 20px;
    }
    footer a {
      color: #fff;
      text-decoration: none;
    }
    footer a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

  <!-- HERO SECTION -->
  <section class="hero">
    <div class="hero-content">
      <h1 class="animate__animated animate__fadeInDown">Sistem Input & Rekap Nilai</h1>
      <p class="animate__animated animate__fadeInUp">
        Platform digital untuk manajemen nilai siswa yang memudahkan guru dalam input nilai dan orang tua dalam memantau perkembangan akademik anak.
      </p>
      <div class="animate__animated animate__zoomIn">
        <a href="#login" class="btn btn-cta">Login Sekarang</a>
        <a href="#features" class="btn btn-cta btn-cta-outline">Lihat Fitur</a>
      </div>
    </div>
  </section>

  <!-- FEATURES SECTION -->
  <section class="section" id="features">
    <div class="container">
      <h2 class="section-title text-center" data-aos="fade-up">Fitur Unggulan</h2>
      <div class="row g-4">
        <div class="col-md-4" data-aos="flip-up">
          <div class="card feature-card admin p-4 text-center">
            <i class="fas fa-user-shield"></i>
            <h5 class="card-title mt-3">Admin Dashboard</h5>
            <p class="card-text">
              Kelola pengguna, siswa, mata pelajaran, dan tahun ajaran dengan mudah. Kontrol penuh sistem nilai sekolah.
            </p>
          </div>
        </div>
        <div class="col-md-4" data-aos="flip-up" data-aos-delay="100">
          <div class="card feature-card teacher p-4 text-center">
            <i class="fas fa-chalkboard-teacher"></i>
            <h5 class="card-title mt-3">Input Nilai Guru</h5>
            <p class="card-text">
              Guru dapat menginput nilai harian, tugas, UTS, UAS dengan cepat. Rekap nilai otomatis dan efisien.
            </p>
          </div>
        </div>
        <div class="col-md-4" data-aos="flip-up" data-aos-delay="200">
          <div class="card feature-card parent p-4 text-center">
            <i class="fas fa-user-friends"></i>
            <h5 class="card-title mt-3">Pantau Perkembangan</h5>
            <p class="card-text">
              Orang tua dapat melihat nilai dan perkembangan akademik anak secara real-time dari mana saja.
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ROLES SECTION -->
  <section class="section roles-section" id="roles">
    <div class="container">
      <h2 class="section-title text-center" data-aos="fade-up">Sistem Role-Based Access</h2>
      <div class="row g-4">
        <div class="col-md-4" data-aos="zoom-in">
          <div class="card feature-card p-4 text-center">
            <i class="fas fa-users-cog" style="color: #dc3545;"></i>
            <h5>Administrator</h5>
            <p>Kelola semua data sistem: user, siswa, mata pelajaran, dan tahun ajaran. Akses penuh ke seluruh fitur.</p>
          </div>
        </div>
        <div class="col-md-4" data-aos="zoom-in" data-aos-delay="100">
          <div class="card feature-card p-4 text-center">
            <i class="fas fa-user-graduate" style="color: #28a745;"></i>
            <h5>Guru</h5>
            <p>Input nilai siswa, rekap nilai per kelas, dan lihat mata pelajaran yang diampu dengan dashboard khusus.</p>
          </div>
        </div>
        <div class="col-md-4" data-aos="zoom-in" data-aos-delay="200">
          <div class="card feature-card p-4 text-center">
            <i class="fas fa-heart" style="color: #ffc107;"></i>
            <h5>Orang Tua</h5>
            <p>Lihat nilai dan perkembangan akademik anak. Login mudah dengan NISN dan nama orang tua.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- LOGIN SECTION -->
  <section class="section" id="login">
    <div class="container">
      <h2 class="section-title text-center" data-aos="fade-up">Login Portal</h2>
      <div class="row g-4 justify-content-center">
        <div class="col-md-5" data-aos="fade-right">
          <div class="login-option admin text-center">
            <i class="fas fa-user-shield"></i>
            <h4>Admin & Guru</h4>
            <p class="mb-3">Login menggunakan email dan password</p>
            <a href="{{ route('login') }}" class="btn btn-danger btn-lg">
              <i class="fas fa-sign-in-alt"></i> Login Admin/Guru
            </a>
          </div>
        </div>
        <div class="col-md-5" data-aos="fade-left">
          <div class="login-option parent text-center">
            <i class="fas fa-user-friends"></i>
            <h4>Orang Tua</h4>
            <p class="mb-3">Login dengan NISN siswa dan nama orang tua</p>
            <a href="{{ route('parent.login') }}" class="btn btn-warning btn-lg">
              <i class="fas fa-sign-in-alt"></i> Login Orang Tua
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- FOOTER -->
  <footer>
    <div class="container">
      <p class="mb-2">&copy; {{ date('Y') }} Sistem Input & Rekap Nilai. All Rights Reserved.</p>
      <p class="mb-1">Dibangun dengan Laravel 12 + Stisla Template</p>
      <p class="mb-0">
        <a href="https://github.com/vickymaulana/laravel12-stisla" target="_blank">
          <i class="fab fa-github"></i> View on GitHub
        </a>
      </p>
    </div>
  </footer>

  <!-- JS Libraries -->
  <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
  <script>
    AOS.init({
      once: true,
      duration: 800,
    });
  </script>
</body>
</html>