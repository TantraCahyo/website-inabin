<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MI Ianatut Tholibin - Madrasah Ibtidaiyah</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
        
        html {
            scroll-behavior: smooth;
        }
        
        .hero-gradient {
            background: linear-gradient(135deg, #16a34a 0%, #15803d 50%, #14532d 100%);
        }
        
        /* Animasi Kilauan Cahaya */
        @keyframes shine {
            0% { left: -100%; }
            100% { left: 100%; }
        }
        
        .btn-shine {
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        
        .btn-shine::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
            transition: left 0.5s;
        }
        
        .btn-shine:hover::before {
            animation: shine 0.8s;
        }
        
        .btn-shine:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(22, 163, 74, 0.4);
        }
        
        .card-hover {
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
        }
        
        .card-hover::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(22, 163, 74, 0.1), transparent);
            transform: rotate(45deg);
            transition: all 0.6s;
        }
        
        .card-hover:hover::after {
            animation: shine-card 1s;
        }
        
        @keyframes shine-card {
            0% { transform: translateX(-100%) rotate(45deg); }
            100% { transform: translateX(100%) rotate(45deg); }
        }
        
        .card-hover:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(22, 163, 74, 0.3) !important;
        }
        
        .nav-link-custom {
            position: relative;
            transition: color 0.3s ease;
        }
        
        .nav-link-custom::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #16a34a, #15803d);
            transition: width 0.3s ease;
        }
        
        .nav-link-custom:hover::after {
            width: 100%;
        }
        
        .icon-shine {
            position: relative;
            overflow: hidden;
        }
        
        .icon-shine::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.5), transparent);
        }
        
        .icon-shine:hover::before {
            animation: shine 0.8s;
        }
        
        .social-btn {
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        
        .social-btn::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            background: rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            transform: translate(-50%, -50%);
            transition: width 0.5s, height 0.5s;
        }
        
        .social-btn:hover::before {
            width: 300px;
            height: 300px;
        }
        
        .social-btn:hover {
            transform: scale(1.1);
        }
        
        /* Bootstrap Custom Colors */
        .bg-green-50 { background-color: #f0fdf4; }
        .bg-green-100 { background-color: #dcfce7; }
        .bg-green-200 { background-color: #bbf7d0; }
        .bg-green-600 { background-color: #16a34a; }
        .bg-green-700 { background-color: #15803d; }
        .bg-green-900 { background-color: #14532d; }
        .text-green-50 { color: #f0fdf4; }
        .text-green-100 { color: #dcfce7; }
        .text-green-600 { color: #16a34a; }
        .text-green-700 { color: #15803d; }
        .text-green-900 { color: #14532d; }
        .border-green-600 { border-color: #16a34a !important; }
        .border-green-700 { border-color: #15803d !important; }
        
        /* Custom Navbar */
        .navbar-custom {
            height: 80px;
        }
        
        .logo-circle {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, #16a34a 0%, #14532d 100%);
        }
        
        /* Gradient Divider */
        .gradient-divider {
            width: 96px;
            height: 4px;
            background: linear-gradient(90deg, #16a34a 0%, #14532d 100%);
        }
        
        /* Hero Section */
        .hero-section {
            padding-top: 128px;
            padding-bottom: 80px;
        }
        
        /* Section Padding */
        .section-py {
            padding-top: 80px;
            padding-bottom: 80px;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="#beranda">
                <div class="logo-circle rounded-circle d-flex align-items-center justify-content-center shadow me-3">
                    <span class="text-white fw-bold fs-5">MI</span>
                </div>
                <div>
                    <h1 class="mb-0 fs-5 fw-bold text-green-900">MI Ianatut Tholibin</h1>
                    <p class="mb-0 small text-muted">Madrasah Ibtidaiyah</p>
                </div>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom text-dark fw-medium px-3" href="#beranda">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom text-dark fw-medium px-3" href="#tentang">Tentang</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom text-dark fw-medium px-3" href="#program">Program</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom text-dark fw-medium px-3" href="#guru">Guru</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom text-dark fw-medium px-3" href="#fasilitas">Fasilitas</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom text-dark fw-medium px-3" href="#kontak">Kontak</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="beranda" class="hero-gradient hero-section text-white">
        <div class="container">
            <div class="text-center">
                <h2 class="display-3 fw-bold mb-4">Selamat Datang di</h2>
                <h3 class="display-4 fw-bold mb-4">MI Ianatut Tholibin</h3>
                <p class="fs-4 mb-5 text-green-50">Membentuk Generasi Qur'ani yang Berakhlak Mulia dan Berprestasi</p>
                <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center">
                    <a href="#kontak" class="btn btn-light btn-lg btn-shine text-green-700 px-5 rounded-pill fw-semibold shadow">Daftar Sekarang</a>
                    <a href="#tentang" class="btn btn-outline-light btn-lg btn-shine px-5 rounded-pill fw-semibold">Pelajari Lebih Lanjut</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Tentang Section -->
    <section id="tentang" class="section-py bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold text-dark mb-3">Tentang Madrasah</h2>
                <div class="gradient-divider mx-auto"></div>
            </div>
            <div class="row g-5 align-items-center">
                <div class="col-lg-6">
                    <div class="rounded-3 d-flex align-items-center justify-content-center shadow overflow-hidden" style="height: 400px;">
                        <img src="/images/madrasah.jpg" alt="Tentang Madrasah" class="img-fluid h-100 w-100 object-fit-cover" style="object-fit: cover;">
                    </div>
                </div>
                <div class="col-lg-6">
                    <h3 class="display-6 fw-bold text-dark mb-4">MI Ianatut Tholibin</h3>
                    <p class="text-muted mb-3 lh-lg">MI Ianatut Tholibin adalah lembaga pendidikan Islam tingkat dasar yang berkomitmen untuk membentuk generasi yang unggul dalam ilmu pengetahuan, kuat dalam iman, dan mulia dalam akhlak.</p>
                    <p class="text-muted mb-4 lh-lg">Dengan menggabungkan kurikulum nasional dan kurikulum khas madrasah, kami berupaya mencetak siswa-siswi yang tidak hanya cerdas secara intelektual, tetapi juga memiliki karakter Islami yang kuat.</p>
                    <div class="row g-3">
                        <div class="col-4">
                            <div class="card text-center p-3 card-hover shadow-sm">
                                <h4 class="display-6 fw-bold text-green-600 mb-2">15+</h4>
                                <p class="small text-muted mb-0">Tahun Berdiri</p>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="card text-center p-3 card-hover shadow-sm">
                                <h4 class="display-6 fw-bold text-green-600 mb-2">500+</h4>
                                <p class="small text-muted mb-0">Siswa Aktif</p>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="card text-center p-3 card-hover shadow-sm">
                                <h4 class="display-6 fw-bold text-green-600 mb-2">25+</h4>
                                <p class="small text-muted mb-0">Tenaga Pendidik</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Program Section -->
    <section id="program" class="section-py bg-white">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold text-dark mb-3">Program Unggulan</h2>
                <div class="gradient-divider mx-auto mb-3"></div>
                <p class="text-muted">Berbagai program unggulan yang dirancang untuk mengembangkan potensi siswa secara optimal</p>
            </div>
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="card card-hover shadow-sm h-100 border-0 border-top border-4 border-green-600">
                        <div class="card-body p-4">
                            <div class="icon-shine rounded-circle d-flex align-items-center justify-content-center mb-4 shadow" style="width: 64px; height: 64px; background: linear-gradient(135deg, #16a34a 0%, #14532d 100%);">
                                <svg class="text-white" width="32" height="32" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                </svg>
                            </div>
                            <h3 class="h4 fw-bold text-dark mb-3">Tahfidz Al-Qur'an</h3>
                            <p class="text-muted lh-lg">Program menghafal Al-Qur'an dengan metode yang mudah dan menyenangkan, dibimbing oleh guru tahfidz berpengalaman.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="card card-hover shadow-sm h-100 border-0 border-top border-4 border-green-600">
                        <div class="card-body p-4">
                            <div class="icon-shine rounded-circle d-flex align-items-center justify-content-center mb-4 shadow" style="width: 64px; height: 64px; background: linear-gradient(135deg, #16a34a 0%, #14532d 100%);">
                                <svg class="text-white" width="32" height="32" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                                </svg>
                            </div>
                            <h3 class="h4 fw-bold text-dark mb-3">Pembelajaran Terpadu</h3>
                            <p class="text-muted lh-lg">Kurikulum yang mengintegrasikan pendidikan umum dan agama untuk menghasilkan siswa yang berkarakter.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="card card-hover shadow-sm h-100 border-0 border-top border-4 border-green-600">
                        <div class="card-body p-4">
                            <div class="icon-shine rounded-circle d-flex align-items-center justify-content-center mb-4 shadow" style="width: 64px; height: 64px; background: linear-gradient(135deg, #16a34a 0%, #14532d 100%);">
                                <svg class="text-white" width="32" height="32" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <h3 class="h4 fw-bold text-dark mb-3">Pembinaan Akhlak</h3>
                            <p class="text-muted lh-lg">Program pembiasaan akhlakul karimah dalam kehidupan sehari-hari melalui berbagai kegiatan positif.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="card card-hover shadow-sm h-100 border-0 border-top border-4 border-green-600">
                        <div class="card-body p-4">
                            <div class="icon-shine rounded-circle d-flex align-items-center justify-content-center mb-4 shadow" style="width: 64px; height: 64px; background: linear-gradient(135deg, #16a34a 0%, #14532d 100%);">
                                <svg class="text-white" width="32" height="32" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"></path>
                                </svg>
                            </div>
                            <h3 class="h4 fw-bold text-dark mb-3">Bahasa Arab & Inggris</h3>
                            <p class="text-muted lh-lg">Pembelajaran bahasa Arab dan Inggris sejak dini untuk mempersiapkan siswa menghadapi era global.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="card card-hover shadow-sm h-100 border-0 border-top border-4 border-green-600">
                        <div class="card-body p-4">
                            <div class="icon-shine rounded-circle d-flex align-items-center justify-content-center mb-4 shadow" style="width: 64px; height: 64px; background: linear-gradient(135deg, #16a34a 0%, #14532d 100%);">
                                <svg class="text-white" width="32" height="32" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                                </svg>
                            </div>
                            <h3 class="h4 fw-bold text-dark mb-3">Ekstrakurikuler</h3>
                            <p class="text-muted lh-lg">Berbagai kegiatan ekstrakurikuler seperti pramuka, seni, olahraga, dan komputer untuk pengembangan bakat.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="card card-hover shadow-sm h-100 border-0 border-top border-4 border-green-600">
                        <div class="card-body p-4">
                            <div class="icon-shine rounded-circle d-flex align-items-center justify-content-center mb-4 shadow" style="width: 64px; height: 64px; background: linear-gradient(135deg, #16a34a 0%, #14532d 100%);">
                                <svg class="text-white" width="32" height="32" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                </svg>
                            </div>
                            <h3 class="h4 fw-bold text-dark mb-3">Bimbingan Konseling</h3>
                            <p class="text-muted lh-lg">Layanan bimbingan dan konseling untuk mendukung perkembangan psikologis dan akademik siswa.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Guru Section (abbreviated for length - full version continues with same pattern) -->
    <section id="guru" class="section-py bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold text-dark mb-3">Guru & Tenaga Pendidik</h2>
                <div class="gradient-divider mx-auto mb-3"></div>
                <p class="text-muted">Tim pengajar profesional dan berpengalaman yang siap membimbing putra-putri Anda</p>
            </div>

            <!-- Kepala Madrasah -->
            <div class="mb-5">
                <h3 class="h4 fw-bold text-dark mb-4 text-center">Kepala Madrasah</h3>
                <div class="row justify-content-center">
                    <div class="col-lg-6 col-md-8">
                        <div class="card card-hover shadow-sm border-0 border-top border-4 border-green-600">
                            <div class="card-body p-5 text-center">
                                <div class="icon-shine rounded-circle d-flex align-items-center justify-content-center mx-auto mb-4 shadow" style="width: 128px; height: 128px; background: linear-gradient(135deg, #16a34a 0%, #14532d 100%);">
                                    <svg class="text-white" width="64" height="64" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                </div>
                                <h4 class="h5 fw-bold text-dark mb-2">Ustadz H. Ahmad Fauzi, S.Pd.I, M.Pd</h4>
                                <p class="text-green-700 fw-semibold mb-3">Kepala Madrasah</p>
                                <p class="text-muted lh-lg">Berpengalaman lebih dari 20 tahun dalam dunia pendidikan Islam, memiliki visi untuk memajukan generasi Qur'ani yang berakhlak mulia.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Note: Continuing with Wakil & Staff sections using same Bootstrap conversion pattern -->
        </div>
    </section>

    <!-- Fasilitas Section -->
    <section id="fasilitas" class="section-py bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold text-dark mb-3">Fasilitas Madrasah</h2>
                <div class="gradient-divider mx-auto mb-3"></div>
                <p class="text-muted">Fasilitas lengkap dan modern untuk menunjang proses pembelajaran yang efektif</p>
            </div>
            <div class="row g-4">
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="card card-hover shadow-sm border-0 text-center h-100">
                        <div class="card-body p-4">
                            <div class="icon-shine bg-green-100 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 64px; height: 64px;">
                                <svg class="text-green-700" width="32" height="32" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                </svg>
                            </div>
                            <h4 class="h6 fw-semibold text-dark mb-2">Ruang Kelas AC</h4>
                            <p class="small text-muted mb-0">Kelas nyaman dengan AC dan multimedia</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="card card-hover shadow-sm border-0 text-center h-100">
                        <div class="card-body p-4">
                            <div class="icon-shine bg-green-100 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 64px; height: 64px;">
                                <svg class="text-green-700" width="32" height="32" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                </svg>
                            </div>
                            <h4 class="h6 fw-semibold text-dark mb-2">Perpustakaan</h4>
                            <p class="small text-muted mb-0">Koleksi buku lengkap dan area baca nyaman</p>
                        </div>
                    </div>
                </div>
                <!-- Continue with other facilities using same pattern -->
            </div>
        </div>
    </section>

    <!-- Kontak Section -->
    <section id="kontak" class="section-py bg-white">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold text-dark mb-3">Hubungi Kami</h2>
                <div class="gradient-divider mx-auto mb-3"></div>
                <p class="text-muted">Kami siap membantu Anda. Hubungi kami untuk informasi lebih lanjut</p>
            </div>
            <div class="row g-5">
                <div class="col-lg-6">
                    <h3 class="h4 fw-bold text-dark mb-4">Informasi Kontak</h3>
                    <div class="d-flex mb-4">
                        <div class="icon-shine bg-green-100 rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 me-3" style="width: 48px; height: 48px;">
                            <svg class="text-green-700" width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <h4 class="h6 fw-semibold text-dark mb-1">Alamat</h4>
                            <p class="text-muted mb-0">Jl. Raya Pendidikan No. 123<br>Jepara, Jawa Tengah 59419</p>
                        </div>
                    </div>
                    <div class="d-flex mb-4">
                        <div class="icon-shine bg-green-100 rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 me-3" style="width: 48px; height: 48px;">
                            <svg class="text-green-700" width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                            </svg>
                        </div>
                        <div>
                            <h4 class="h6 fw-semibold text-dark mb-1">Telepon</h4>
                            <p class="text-muted mb-0">(0291) 123-4567<br>0812-3456-7890</p>
                        </div>
                    </div>
                    <!-- Continue with email, hours, and social media -->
                </div>
                <div class="col-lg-6">
                    <div class="bg-light rounded-3 p-4 shadow-sm">
                        <h3 class="h4 fw-bold text-dark mb-4">Kirim Pesan</h3>
                        <form>
                            <div class="mb-3">
                                <label class="form-label fw-medium text-dark">Nama Lengkap</label>
                                <input type="text" class="form-control" placeholder="Masukkan nama lengkap">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-medium text-dark">Email</label>
                                <input type="email" class="form-control" placeholder="nama@email.com">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-medium text-dark">Nomor Telepon</label>
                                <input type="tel" class="form-control" placeholder="08xx-xxxx-xxxx">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-medium text-dark">Pesan</label>
                                <textarea class="form-control" rows="4" placeholder="Tulis pesan Anda..."></textarea>
                            </div>
                            <button type="submit" class="btn btn-shine w-100 text-white fw-semibold shadow" style="background: linear-gradient(90deg, #16a34a 0%, #14532d 100%);">Kirim Pesan</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="hero-gradient text-white py-5">
        <div class="container">
            <div class="row g-4 mb-4">
                <div class="col-lg-3 col-md-6">
                    <h3 class="h5 fw-bold mb-3">MI Ianatut Tholibin</h3>
                    <p class="text-green-100">Membentuk generasi Qur'ani yang berakhlak mulia dan berprestasi.</p>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h4 class="h6 fw-semibold mb-3">Menu Cepat</h4>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#beranda" class="text-green-100 text-decoration-none">Beranda</a></li>
                        <li class="mb-2"><a href="#tentang" class="text-green-100 text-decoration-none">Tentang</a></li>
                        <li class="mb-2"><a href="#program" class="text-green-100 text-decoration-none">Program</a></li>
                        <li class="mb-2"><a href="#guru" class="text-green-100 text-decoration-none">Guru</a></li>
                        <li class="mb-2"><a href="#fasilitas" class="text-green-100 text-decoration-none">Fasilitas</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h4 class="h6 fw-semibold mb-3">Informasi</h4>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#" class="text-green-100 text-decoration-none">PPDB</a></li>
                        <li class="mb-2"><a href="#" class="text-green-100 text-decoration-none">Kalender Akademik</a></li>
                        <li class="mb-2"><a href="#" class="text-green-100 text-decoration-none">Berita & Artikel</a></li>
                        <li class="mb-2"><a href="#" class="text-green-100 text-decoration-none">Galeri</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h4 class="h6 fw-semibold mb-3">Kontak</h4>
                    <ul class="list-unstyled text-green-100">
                        <li class="mb-2">Jl. Raya Pendidikan No. 123</li>
                        <li class="mb-2">Jepara, Jawa Tengah</li>
                        <li class="mb-2">(0291) 123-4567</li>
                        <li class="mb-2">info@miibt.sch.id</li>
                    </ul>
                </div>
            </div>
            <div class="border-top border-green-700 pt-4 text-center">
                <p class="text-green-100 mb-0">&copy; 2026 MI Ianatut Tholibin. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>