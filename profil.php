<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <script src="js/popup-lomba.js"></script>
    <link href="css/popup-lomba.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
   
    <style>
        /* Custom Styles */
        :root {
            --primary-color: #1a237e;
            --secondary-color: #ffc107;
            --font-primary: 'Playfair Display', serif;
        }
        
        body {
            font-family: var(--font-primary);
            margin: 0;
            padding: 0;
            background-color:rgb(70, 70, 70);
            line-height: 1.6;
        }
        
        h1, h2, h3, h4, h5, h6, 
        .navbar-brand, .nav-link,
        .section-title, .card-title,
        .lead, .display-4 {
            font-family: var(--font-primary);
            font-weight: 600;
        }
        
        /* Hero Section */
        .hero {
            background: linear-gradient(rgba(0, 0, 0, 0.23), rgba(255, 255, 255, 0.57)), 
                        url('./uptdd.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            background-repeat: no-repeat;
            color: white;
            padding: 180px 0;
            text-align: center;
            margin-bottom: 50px;
            position: relative;
            min-height: 80vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .hero h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 20px;
            text-shadow: 10px 10px 10px rgba(0, 0, 0, 0.5);
        }
        
        .btn-visit {
            background-color: #FF6B00;
            color: white;
            font-weight: 600;
            padding: 10px 30px;
            border-radius: 30px;
            text-decoration: none;
            transition: all 0.3s;
            display: inline-block;
            margin-top: 20px;
        }
        
        .btn-visit:hover {
            background-color:#91C8E4;
            transform: translateY(-3px);
            box-shadow: 0 10px 10px rgba(0, 0, 0, 0.2);
            color: #fffff;
        }
        
        /* Section Headers */
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding: 0 15px;
        }
        
        .section-title {
            font-size: 1.8rem;
            font-weight: 700;
            color: #FF6B00;
            margin: 0;
        }
        
        .view-all {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 500;
        }
        
        /* Gallery Cards */
        .gallery-card {
            min-width: 200px;
            height: 200px;
            margin: 10px;
            border-radius: 8px;
            overflow: hidden;
            position: relative;
            transition: all 0.3s ease;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 1.2rem;
            cursor: pointer;
        }
        
        .gallery-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.3);
            opacity: 0.7;
            transition: opacity 0.3s ease;
        }
        
        .gallery-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }
        
        .gallery-card:hover::before {
            opacity: 0.5;
        }
        
        .gallery-card span {
            position: relative;
            z-index: 1;
            transition: transform 0.3s ease;
        }
        
        .gallery-card:hover span {
            transform: scale(1.1);
        }
        
        /* Event Cards */
        .event-card {
            width: 300px;
            height: 200px;
            border-radius: 10px;
            padding: 20px;
            margin: 10px;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            position: relative;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        
        .event-card h3 {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 10px;
        }
        
        /* Article Cards */
        .article-card {
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
            transition: transform 0.3s;
            height: 100%;
        }
        
        .article-card:hover {
            transform: translateY(-5px);
        }
        
        .article-img {
            height: 180px;
            background: linear-gradient(135deg, #ff9a9e 0%, #fad0c4 100%);
            position: relative;
            overflow: hidden;
        }
        
        .article-date {
            position: absolute;
            top: 10px;
            left: 10px;
            background-color: rgba(0, 0, 0, 0.7);
            color: white;
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 0.8rem;
        }
        
        .article-content {
            padding: 20px;
        }
        
        .article-content h4 {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 10px;
            color: #333;
        }
        
        .article-content p {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 0;
        }
        
        /* Navigation Arrows */
        .nav-arrow {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: white;
            color: var(--primary-color);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
            cursor: pointer;
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            z-index: 10;
            border: none;
            outline: none;
        }
        
        .nav-arrow.left {
            left: 10px;
        }
        
        .nav-arrow.right {
            right: 10px;
        }
        
        /* Custom Scrollbar */
        .scroll-container {
            width: 100%;
            overflow-x: auto;
            overflow-y: hidden;
            scroll-behavior: smooth;
            padding: 20px 0;
            position: relative;
            margin: 0 -15px;
            scrollbar-width: thin;
            scrollbar-color: #888 #f1f1f1;
        }
        
        /* Custom scrollbar for WebKit browsers */
        .scroll-container::-webkit-scrollbar {
            height: 8px;
        }
        
        .scroll-container::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 4px;
        }
        
        .scroll-container::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 4px;
        }
        
        .scroll-container::-webkit-scrollbar-thumb:hover {
            background: #555;
        }
            display: inline-flex;
            gap: 20px;
            padding: 0 15px;
            min-width: max-content;
        }
        
        .scroll-container.centered {
            display: flex;
            justify-content: center;
            padding-bottom: 20px; /* Add some space for the scrollbar */
        }
        
        /* Custom scrollbar styling */
        .scroll-container::-webkit-scrollbar {
            height: 8px;
        }
        
        .scroll-container::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 4px;
        }
        
        .scroll-container::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 4px;
        }
        
        .scroll-container::-webkit-scrollbar-thumb:hover {
            width: 100%;
            color: blue;
        }
        
        .search-box .form-control {
            height: 50px;
            font-size: 1.1rem;
            padding: 0.5rem 1rem;
            border-radius: 10px 0 0 10px;
        }
        
        .search-box .btn {
            height: 50px;
            width: 60px;
            font-size: 1.2rem;
            border-radius: 0 10px 10px 0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            background-color:#FF6B00;
            border-color: #FF6B00;
            transition: all 0.3s ease;
        }
        
        .search-box .btn:hover {
            background-color:rgb(206, 87, 3);
            border-color:rgb(206, 87, 3);
            color:rgb(255, 255, 255);
        }
        
        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .hero {
                padding: 150px 0;
            }
            
            .hero h1 {
                font-size: 2rem;
            }
            
            .section-title {
                font-size: 1.5rem;
            }
            
            .search-box {
                max-width: 100%;
                margin-top: 15px;
            }
            
            .section-header {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>
<?php include 'includes/navbar2.php'; ?> 
<?php include 'includes/popup-lomba.php'; ?> 
    <style>
        body { 
            padding-top: 80px; /* Match navbar height */
        }
        
        /* Add smooth scrolling for all anchor links */
        html {
            scroll-behavior: smooth;
        }
        .navbar {
            box-shadow: 0 2px 15px rgba(0,0,0,0.08);
            background-color: #ffffff !important;
            padding: 15px 0;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1030;
            transition: all 0.3s ease;
        }
        .navbar-brand img {
            transition: transform 0.3s ease;
        }
        .navbar-brand:hover img {
            transform: scale(1.05);
        }
        .nav-link {
            font-family: 'Playfair Display', serif;
            font-weight: 500;
            margin: 0 20px;
            position: relative;
            padding: 15px 0;
            font-size: 1.25rem;
            color: #FF6B00 !important;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }
        .nav-link:hover,
        .nav-link.active {
            color: #e65c00 !important;
        }
        .nav-link:after {
            content: '';
            position: absolute;
            width: 0;
            height: 3px;
            bottom: 0;
            left: 0;
            background-color: #FF6B00;
            transition: width 0.3s ease;
        }
        .nav-link:hover:after,
        .nav-link.active:after {
            width: 100%;
        }
        .navbar-toggler {
            border: 2px solid #FF6B00;
            padding: 0.75rem;
            margin-right: 10px;
        }
        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28255, 107, 0, 1%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e") !important;
        }
        .navbar-toggler:focus {
            box-shadow: 0 0 0 0.15rem rgba(255, 107, 0, 0.25);
        }
        @media (max-width: 991.98px) {
            .navbar-collapse {
                background-color: #ffffff;
                padding: 15px;
                border-radius: 5px;
                margin-top: 10px;
                box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            }
            .nav-link {
                margin: 10px 0;
                padding: 12px 20px;
                border-bottom: 1px solid #f0f0f0;
            }
            .nav-link:last-child {
            }
        }
        /* Main Content Styles */
        body {
            background-color: #f8f9fa;
        }
        .content-wrapper {
            min-height: auto;
            padding: 5rem 0 2rem;
            background-color:rgb(231, 231, 231);
        }
        
        /* Sidebar Navigation */
        .sidebar-nav {
            background: white;
            border-radius: 10px;
            padding: 1.5rem;
            box-shadow: 0 0 15px rgba(0,0,0,0.05);
            display: flex;
            flex-direction: column;
            height: fit-content;
        }
        
        .sidebar-nav .nav-link {
            color: #333;
            font-weight: 500;
            padding: 12px 20px;
            border-radius: 5px;
            margin-bottom: 8px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            text-decoration: none;
            background-color: #f8f9fa;
        }
        
        .sidebar-nav .nav-link i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
            color: #666;
        }
        
        .sidebar-nav .nav-link.active {
            background-color: #FF6B00;
            color: white !important;
            transform: translateX(5px);
        }
        
        .sidebar-nav .nav-link:active,
        .sidebar-nav .nav-link:focus {
            color: white !important;
        }
        
        .sidebar-nav .nav-link.active i {
            color: white;
        }
        
        /* Content Area */
        .content-area {
            background: white;
            border-radius: 10px;
            padding: 2rem;
            box-shadow: 0 0 15px rgba(0,0,0,0.05);
            min-height: 600px;
            width: 100%;
            margin-bottom: 0;
        }
        
        .section-title {
            color: #FF6B00;
            font-weight: 600;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #f0f0f0;
        }
        
        /* Responsive adjustments */
        @media (max-width: 991.98px) {
            .sidebar-col {
                margin-bottom: 2rem;
            }
        }
    </style>
</head>
<body>
    <!-- Existing Navbar -->
    
    <!-- Main Content -->
    <div class="content-wrapper">
        <div class="container-fluid px-4">
            <div class="row g-4">
                <!-- Sidebar Navigation -->
                <div class="col-lg-3">
                    <div class="sidebar-nav">
                        <a href="#pengantar" class="nav-link active" id="nav-pengantar">
                            <i class="fas fa-home"></i> Pengantar
                        </a>
                        <a href="#sejarah" class="nav-link" id="nav-sejarah">
                            <i class="fas fa-history"></i> Sejarah
                        </a>
                        <a href="#kepala-uptd" class="nav-link" id="nav-kepala">
                            <i class="fas fa-user-tie"></i> Kepala UPTD
                        </a>
                        <a href="#identitas" class="nav-link" id="nav-identitas">
                            <i class="fas fa-id-card"></i> Identitas
                        </a>
                        <a href="#visi-misi" class="nav-link" id="nav-visi">
                            <i class="fas fa-bullseye"></i> Visi & Misi
                        </a>
                        <a href="#tujuan" class="nav-link" id="nav-tujuan">
                            <i class="fas fa-flag"></i> Tujuan
                        </a>
                        <a href="#struktur" class="nav-link" id="nav-struktur">
                            <i class="fas fa-sitemap"></i> Struktur Organisasi
                        </a>
                    </div>
                </div>
                
                <!-- Content Area -->
                <div class="col-lg-9">
                    <div class="content-area">
                        <!-- Pengantar -->
                        <div id="pengantar" class="content-section">
                            <div class="text-center mb-5">
                                <h2 class="section-title">Sambutan Kepala UPTD Taman Budaya Provinsi Aceh</h2>
                                <div class="divider mx-auto" style="width: 80px; height: 3px; background-color: #FF6B00; margin: 15px auto 30px;"></div>
                            </div>
                            
                            <div class="row align-items-center mb-5">
                                <div class="col-lg-4 text-center mb-4 mb-lg-0">
                                    <div class="position-relative d-inline-block">
                                        <img src="./dino 5.jpg" alt="Kepala UPTD Taman Budaya Banda Aceh" class="img-fluid rounded-circle shadow" style="width: 250px; height: 250px; object-fit: cover; border: 5px solid #fff; box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;">
                                        <div class="position-absolute bottom-0 end-0 bg-orange text-white rounded-circle p-2" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; border: 3px solid #fff;">
                                            <i class="fas fa-quote-right"></i>
                                        </div>
                                    </div>
                                    <h4 class="mt-4 mb-1">Nama Kepala UPTD</h4>
                                    <p class="text-muted">Kepala UPTD Taman Budaya Banda Aceh</p>
                                </div>
                                <div class="col-lg-8">
                                    <div class="card border-0 shadow-sm h-100">
                                        <div class="card-body p-5">
                                            <!-- Header with decorative elements -->
                                            <div class="text-center mb-5">
                                                <div class="position-relative d-inline-block mb-4">
                                                    <h1 class="display-5 fw-bold" style="color: #FF6B00;">Kata Pengantar</h1>
                                                    <div class="position-absolute bottom-0 start-50 translate-middle-x" style="width: 60px; height: 4px; background: linear-gradient(90deg, #FF6B00, #FFA040); border-radius: 2px;"></div>
                                                </div>
                                            </div>
                                            
                                            <!-- Content with improved typography -->
                                            <div class="mb-4" style="color: #444; line-height: 1.8; font-size: 1.05rem;">
                                                <p class="mb-4"><span class="d-block fw-semibold mb-2" style="color: #FF6B00;">Assalamu'alaikum Warahmatullahi Wabarakatuh</span></p>
                                                
                                                <p class="mb-4">Selamat datang di website resmi UPTD Taman Budaya Banda Aceh. Kami dengan bangga mempersembahkan portal informasi yang menjadi jendela bagi masyarakat untuk mengenal lebih dekat kekayaan seni dan budaya Aceh yang kami lestarikan.</p>
                                                
                                                <div class="bg-light-orange p-4 rounded-3 mb-4" style="border-left: 4px solid #FF6B00; background-color: #FFF8F2;">
                                                    <p class="mb-0 fst-italic">"Melestarikan warisan budaya adalah tanggung jawab kita bersama untuk generasi mendatang."</p>
                                                </div>
                                                
                                                <p class="mb-4">Sebagai lembaga yang bertanggung jawab dalam pelestarian dan pengembangan seni budaya Aceh, kami berkomitmen untuk terus memajukan dan melestarikan warisan budaya daerah yang adiluhung. Melalui website ini, kami berharap dapat memberikan informasi yang akurat dan bermanfaat seputar kegiatan, koleksi, dan program-program unggulan kami.</p>
                                                
                                                <p class="mb-0">Terima kasih atas kunjungan Anda. Mari bersama-sama kita jaga dan lestarikan warisan budaya Aceh untuk generasi mendatang.</p>
                                                
                                                <p class="mt-4 mb-0 fw-semibold">Wassalamu'alaikum Warahmatullahi Wabarakatuh</p>
                                                
                                                <div class="text-end mt-5">
                                                    <div class="d-inline-block text-end">
                                                        <div class="fw-bold" style="color: #FF6B00;">UPTD Taman Budaya</div>
                                                        <div class="text-muted small">Banda Aceh</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <style>
                                /* Gaya untuk tabel dengan aksen oranye */
                                .table-custom {
                                    width: 100%;
                                    border-collapse: separate;
                                    border-spacing: 0;
                                    border-radius: 10px;
                                    overflow: hidden;
                                    box-shadow: 0 4px 12px rgba(255, 107, 0, 0.1);
                                }
                                
                                .table-custom thead th {
                                    background-color: #FF6B00;
                                    color: white;
                                    font-weight: 600;
                                    padding: 15px 20px;
                                    text-transform: uppercase;
                                    font-size: 0.9rem;
                                    letter-spacing: 0.5px;
                                    border: none;
                                }
                                
                                .table-custom tbody tr {
                                    transition: all 0.3s ease;
                                }
                                
                                .table-custom tbody tr:hover {
                                    background-color: #FFF8F2;
                                }
                                
                                .table-custom tbody td {
                                    padding: 15px 20px;
                                    border-bottom: 1px solid #FFE8D9;
                                    vertical-align: middle;
                                }
                                
                                .table-custom tbody tr:last-child td {
                                    border-bottom: none;
                                }
                                
                                .table-custom .highlight-orange {
                                    color: #FF6B00;
                                    font-weight: 600;
                                }
                                
                                .table-custom .badge-orange {
                                    background-color: #FFE8D9;
                                    color: #E65100;
                                    font-weight: 500;
                                    padding: 5px 12px;
                                    border-radius: 15px;
                                    font-size: 0.8rem;
                                }
                                
                                .table-custom .icon-orange {
                                    color: #FF6B00;
                                    margin-right: 8px;
                                }
                            </style>

                        </div>
                        
                        <!-- Struktur Organisasi -->
                        <div id="struktur" class="content-section d-none">
                            <h2 class="section-title">Struktur Organisasi</h2>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th style="width: 30%;">Nama</th>
                                            <th style="width: 25%;">Jabatan</th>
                                            <th>Bidang Tugas</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="d-flex align-items-center">
                                                <div style="width: 80px; height: 80px; overflow: hidden; border-radius: 8px; margin-right: 1rem; flex-shrink: 0; border: 1px solid #eee;">
                                                    <img src="./dino.jpg" alt="Kepala UPTD" class="w-100 h-100" style="object-fit: cover;">
                                                </div>
                                                <div>Dr. H. Ahmad Fauzi, M.Si</div>
                                            </td>
                                            <td>Kepala UPTD Taman Budaya</td>
                                            <td>Mengkoordinasikan seluruh kegiatan UPTD Taman Budaya</td>
                                        </tr>
                                        <tr>
                                            <td class="d-flex align-items-center">
                                                <div style="width: 80px; height: 80px; overflow: hidden; border-radius: 8px; margin-right: 1rem; flex-shrink: 0; border: 1px solid #eee;">
                                                    <img src="./dino 2.jpg" alt="Kepala Bidang" class="w-100 h-100" style="object-fit: cover;">
                                                </div>
                                                <div>Drs. Muhammad Ali, M.Sn</div>
                                            </td>
                                            <td>Kepala Bidang Kesenian</td>
                                            <td>Mengkoordinasikan kegiatan kesenian dan pertunjukan</td>
                                        </tr>
                                        <tr>
                                            <td class="d-flex align-items-center">
                                                <div style="width: 80px; height: 80px; overflow: hidden; border-radius: 8px; margin-right: 1rem; flex-shrink: 0; border: 1px solid #eee;">
                                                    <img src="./dino 3.jpg" alt="Kepala Bidang" class="w-100 h-100" style="object-fit: cover;">
                                                </div>
                                                <div>Dra. Siti Aisyah, M.Hum</div>
                                            </td>
                                            <td>Kepala Bidang Kebudayaan</td>
                                            <td>Mengkoordinasikan pelestarian dan pengembangan kebudayaan</td>
                                        </tr>
                                        <tr>
                                            <td class="d-flex align-items-center">
                                                <div style="width: 80px; height: 80px; overflow: hidden; border-radius: 8px; margin-right: 1rem; flex-shrink: 0; border: 1px solid #eee;">
                                                    <img src="./dino 4.jpg" alt="Bendahara" class="w-100 h-100" style="object-fit: cover;">
                                                </div>
                                                <div>Nurul Hikmah, S.E.</div>
                                            </td>
                                            <td>Bendahara</td>
                                            <td>Mengelola keuangan dan administrasi keuangan UPTD</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Identitas -->
                        <div id="identitas" class="content-section d-none">
                            <div class="container-fluid px-0">
                                <div class="card border-0 shadow">
                                    <div class="card-header bg-white py-3">
                                        <h2 class="text-center m-0" style="color:#FF6B00; font-size: 2.5rem; font-weight: 700; letter-spacing: 0.5px; font-family: 'Playfair Display', serif;">
                                            Identitas Kantor
                                        </h2>
                                    </div>
                                    <div class="card-body p-5 p-lg-5">
                                        <div class="row justify-content-center">
                                            <div class="col-lg-10">
                                                <div class="table-responsive">
                                                    <table class="table table-hover align-middle" style="background-color: #fff; border: 3px solid #FF6B00; border-radius: 10px; overflow: hidden; font-size: 1.2rem;">
                                                        <tbody>
                                                            <tr>
                                                                <td class="fw-bold" style="width: 25%; background-color: #FFF8F2; color:#FF6B00; font-size: 1.3rem; padding: 1.5rem;">Nama Lembaga</td>
                                                                <td style="padding: 1.5rem; font-size: 1.3rem;">UPTD Taman Budaya Provinsi Aceh</td>
                                                            </tr>
                                                            <tr>
                                                                <td class="fw-bold" style="background-color: #FFF8F2; color: #FF6B00; font-size: 1.3rem; padding: 1.5rem;">Alamat</td>
                                                                <td style="padding: 1.5rem; font-size: 1.3rem;">
                                                                    <i class="fas fa-map-marker-alt me-3" style="color: #FF6B00; font-size: 1.4rem;"></i>
                                                                    Jl. Sultan Malikussaleh No. 59, Kp. Baru, Kec. Baiturrahman, Kota Banda Aceh, Aceh 23126
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td class="fw-bold" style="background-color: #FFF8F2; color: #FF6B00; font-size: 1.3rem; padding: 1.5rem;">Kontak</td>
                                                                <td style="padding: 1.5rem;">
                                                                    <div class="d-flex flex-column gap-4">
                                                                        <div class="d-flex align-items-center"><i class="fas fa-phone-alt me-3" style="color: #FF6B00; font-size: 1.4rem; min-width: 30px;"></i> <span style="font-size: 1.3rem;">(0651) 34146</span></div>
                                                                        <div class="d-flex align-items-center"><i class="fas fa-envelope me-3" style="color: #FF6B00; font-size: 1.4rem; min-width: 30px;"></i> <span style="font-size: 1.3rem;">tamanbudaya.aceh@disbudpar.acehprov.go.id</span></div>
                                                                        <div class="d-flex align-items-center"><i class="fas fa-globe me-3" style="color: #FF6B00; font-size: 1.4rem; min-width: 30px;"></i> <span style="font-size: 1.3rem;">www.tamanbudaya.acehprov.go.id</span></div>
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td class="fw-bold" style="background-color: #FFF8F2; color: #FF6B00; font-size: 1.3rem; padding: 1.5rem;">Jam Operasional</td>
                                                                <td style="padding: 1.5rem; font-size: 1.3rem;">
                                                                    <i class="far fa-clock me-3" style="color: #FF6B00; font-size: 1.4rem;"></i>
                                                                    Senin - Minggu, 08:00 - 17:00 WIB
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td class="fw-bold" style="background-color: #FFF8F2; color: #FF6B00; font-size: 1.3rem; padding: 1.5rem;">Dasar Hukum</td>
                                                                <td style="padding: 1.5rem; font-size: 1.3rem;">
                                                                    <i class="fas fa-gavel me-3" style="color: #FF6B00; font-size: 1.4rem;"></i>
                                                                    Peraturan Gubernur Aceh Nomor 51 Tahun 2016
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Visi & Misi -->
                        <div id="visi-misi" class="content-section d-none">
                            <div class="text-center mb-5">
                                <h2 class="section-title">Visi & Misi</h2>
                                <div class="divider mx-auto" style="width: 80px; height: 3px; background-color: #FF6B00; margin: 15px auto 30px;"></div>
                                <p class="lead">Menjadi Pusat Pelestarian dan Pengembangan Kebudayaan Aceh yang Unggul dan Berkelanjutan</p>
                            </div>
                            
                            <div class="row g-5">
                                <!-- Visi -->
                                <div class="col-lg-6">
                                    <div class="card h-100 border-0 shadow-sm">
                                        <div class="card-header bg-orange text-white py-3">
                                            <h3 class="h4 mb-0"><i class="fas fa-bullseye me-2"></i>Visi</h3>
                                        </div>
                                        <div class="card-body">
                                            <p class="card-text">"Menjadikan Taman Budaya Aceh Sebagai Pusat Pelestarian dan Pengembangan Kebudayaan yang Unggul, Kreatif, dan Berkelanjutan di Tingkat Nasional dan Internasional"</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Misi -->
                                <div class="col-lg-6">
                                    <div class="card h-100 border-0 shadow-sm">
                                        <div class="card-header bg-orange text-white py-3">
                                            <h3 class="h4 mb-0"><i class="fas fa-tasks me-2"></i>Misi</h3>
                                        </div>
                                        <div class="card-body">
                                            <ol class="mb-0 ps-3">
                                                <li class="mb-2">Melestarikan dan mengembangkan warisan budaya Aceh yang berlandaskan nilai-nilai Islam dan kearifan lokal</li>
                                                <li class="mb-2">Meningkatkan apresiasi masyarakat terhadap seni dan budaya Aceh melalui berbagai kegiatan yang edukatif dan kreatif</li>
                                                <li class="mb-2">Mengembangkan sarana dan prasarana yang memadai untuk mendukung kegiatan seni dan budaya</li>
                                                <li class="mb-2">Membangun jaringan kerjasama dengan berbagai pihak dalam pengembangan seni dan budaya</li>
                                                <li class="mb-0">Meningkatkan kualitas sumber daya manusia di bidang seni dan budaya yang profesional dan berintegritas</li>
                                            </ol>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Nilai Inti -->
                                <div class="col-12">
                                    <div class="card border-0 shadow-sm">
                                        <div class="card-header bg-orange text-white py-3">
                                            <h3 class="h4 mb-0"><i class="fas fa-star me-2"></i>Nilai-Nilai Inti</h3>
                                        </div>
                                        <div class="card-body">
                                            <div class="row g-4">
                                                <div class="col-md-4">
                                                    <div class="text-center p-3 h-100" style="background-color: #FFF3E0; border-radius: 8px;">
                                                        <div class="icon-box bg-orange text-white mx-auto mb-3" style="width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 24px;">
                                                            <i class="fas fa-hands-helping"></i>
                                                        </div>
                                                        <h4 class="h5 mb-2">Kolaborasi</h4>
                                                        <p class="mb-0">Bekerja sama dengan berbagai pihak untuk mencapai tujuan bersama dalam melestarikan budaya Aceh</p>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="text-center p-3 h-100" style="background-color: #FFF3E0; border-radius: 8px;">
                                                        <div class="icon-box bg-orange text-white mx-auto mb-3" style="width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 24px;">
                                                            <i class="fas fa-lightbulb"></i>
                                                        </div>
                                                        <h4 class="h5 mb-2">Inovasi</h4>
                                                        <p class="mb-0">Terus berinovasi dalam melestarikan dan mengembangkan seni budaya dengan pendekatan yang kreatif</p>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="text-center p-3 h-100" style="background-color: #FFF3E0; border-radius: 8px;">
                                                        <div class="icon-box bg-orange text-white mx-auto mb-3" style="width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 24px;">
                                                            <i class="fas fa-shield-alt"></i>
                                                        </div>
                                                        <h4 class="h5 mb-2">Integritas</h4>
                                                        <p class="mb-0">Menjunjung tinggi kejujuran, transparansi, dan akuntabilitas dalam setiap kegiatan</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <style>
                                .bg-orange {
                                    background-color: #FF6B00 !important;
                                }
                                .icon-box {
                                    transition: transform 0.3s ease;
                                }
                                .card {
                                    transition: transform 0.3s ease, box-shadow 0.3s ease;
                                    border-radius: 10px;
                                    overflow: hidden;
                                }
                                .card:hover {
                                    transform: translateY(-5px);
                                    box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
                                }
                                .card-header {
                                    border-bottom: none;
                                }
                                ol {
                                    counter-reset: item;
                                    padding-left: 0;
                                }
                                ol li {
                                    counter-increment: item;
                                    list-style-type: none;
                                    position: relative;
                                    padding-left: 30px;
                                }
                                ol li:before {
                                    content: counter(item);
                                    background: #FF6B00;
                                    color: white;
                                    font-weight: bold;
                                    border-radius: 50%;
                                    width: 24px;
                                    height: 24px;
                                    text-align: center;
                                    display: inline-block;
                                    position: absolute;
                                    left: 0;
                                    top: 0;
                                    font-size: 0.85em;
                                    line-height: 24px;
                                }
                            </style>
                        </div>
                        
                        <!-- Tujuan Kantor -->
                        <div id="tujuan" class="content-section d-none">
                            <div class="text-center mb-5">
                                <h2 class="section-title">Tujuan Kantor</h2>
                                <div class="divider mx-auto" style="width: 80px; height: 3px; background-color: #FF6B00; margin: 15px auto 30px;"></div>
                                <p class="lead">Mewujudkan Pelestarian dan Pengembangan Kebudayaan Aceh yang Berkelanjutan</p>
                            </div>
                            
                            <div class="row g-4">
                                <!-- Main Goals -->
                                <div class="col-12 mb-5">
                                    <div class="card border-0 shadow-sm h-100">
                                        <div class="card-header bg-orange text-white py-3">
                                            <h3 class="h4 mb-0"><i class="fas fa-bullseye me-2"></i>Tujuan Utama</h3>
                                        </div>
                                        <div class="card-body">
                                            <div class="row g-4">
                                                <div class="col-lg-6">
                                                    <div class="d-flex h-100">
                                                        <div class="me-3 text-orange">
                                                            <i class="fas fa-check-circle fa-2x"></i>
                                                        </div>
                                                        <div>
                                                            <h4 class="h5 mb-2">Pelestarian Budaya</h4>
                                                            <p class="mb-0">Menjaga dan melestarikan warisan budaya Aceh sebagai identitas dan jati diri masyarakat yang berlandaskan nilai-nilai Islam dan kearifan lokal.</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-6">
                                                    <div class="d-flex h-100">
                                                        <div class="me-3 text-orange">
                                                            <i class="fas fa-check-circle fa-2x"></i>
                                                        </div>
                                                        <div>
                                                            <h4 class="h5 mb-2">Pengembangan Seni</h4>
                                                            <p class="mb-0">Mengembangkan potensi seni dan budaya Aceh melalui berbagai program inovatif dan kreatif yang berkelanjutan.</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-6">
                                                    <div class="d-flex h-100">
                                                        <div class="me-3 text-orange">
                                                            <i class="fas fa-check-circle fa-2x"></i>
                                                        </div>
                                                        <div>
                                                            <h4 class="h5 mb-2">Pendidikan Budaya</h4>
                                                            <p class="mb-0">Meningkatkan pemahaman dan apresiasi masyarakat terhadap seni dan budaya Aceh melalui program edukasi yang komprehensif.</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-6">
                                                    <div class="d-flex h-100">
                                                        <div class="me-3 text-orange">
                                                            <i class="fas fa-check-circle fa-2x"></i>
                                                        </div>
                                                        <div>
                                                            <h4 class="h5 mb-2">Pemberdayaan Masyarakat</h4>
                                                            <p class="mb-0">Memberdayakan masyarakat dalam pengelolaan dan pengembangan potensi seni dan budaya lokal.</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Program Strategis -->
                                <div class="col-12">
                                    <div class="card border-0 shadow-sm">
                                        <div class="card-header bg-orange text-white py-3">
                                            <h3 class="h4 mb-0"><i class="fas fa-list-check me-2"></i>Program Strategis</h3>
                                        </div>
                                        <div class="card-body p-0">
                                            <div class="row g-0">
                                                <div class="col-md-4">
                                                    <div class="program-item h-100 p-4" style="background-color: #FFF8F2;">
                                                        <div class="program-icon mb-3">
                                                            <i class="fas fa-monument"></i>
                                                        </div>
                                                        <h4 class="h5 mb-3">Pelestarian Budaya</h4>
                                                        <ul class="list-unstyled">
                                                            <li class="mb-2"><i class="fas fa-check text-orange me-2"></i>Pendokumentasian warisan budaya</li>
                                                            <li class="mb-2"><i class="fas fa-check text-orange me-2"></i>Revitalisasi kesenian tradisional</li>
                                                            <li class="mb-0"><i class="fas fa-check text-orange me-2"></i>Konservasi cagar budaya</li>
                                                        </ul>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="program-item h-100 p-4" style="background-color: #F5F5F5;">
                                                        <div class="program-icon mb-3">
                                                            <i class="fas fa-graduation-cap"></i>
                                                        </div>
                                                        <h4 class="h5 mb-3">Pendidikan & Pelatihan</h4>
                                                        <ul class="list-unstyled">
                                                            <li class="mb-2"><i class="fas fa-check text-orange me-2"></i>Workshop seni tradisional</li>
                                                            <li class="mb-2"><i class="fas fa-check text-orange me-2"></i>Pelatihan pengelolaan budaya</li>
                                                            <li class="mb-0"><i class="fas fa-check text-orange me-2"></i>Program magang budaya</li>
                                                        </ul>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="program-item h-100 p-4" style="background-color: #FFF8F2;">
                                                        <div class="program-icon mb-3">
                                                            <i class="fas fa-calendar-alt"></i>
                                                        </div>
                                                        <h4 class="h5 mb-3">Event Budaya</h4>
                                                        <ul class="list-unstyled">
                                                            <li class="mb-2"><i class="fas fa-check text-orange me-2"></i>Festival seni tahunan</li>
                                                            <li class="mb-2"><i class="fas fa-check text-orange me-2"></i>Pameran budaya</li>
                                                            <li class="mb-0"><i class="fas fa-check text-orange me-2"></i>Pagelaran seni tradisional</li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Pencapaian -->
                                <div class="col-12 mt-5">
                                    <div class="card border-0 shadow-sm">
                                        <div class="card-header bg-orange text-white py-3">
                                            <h3 class="h4 mb-0"><i class="fas fa-trophy me-2"></i>Target Pencapaian</h3>
                                        </div>
                                        <div class="card-body">
                                            <div class="row text-center">
                                                <div class="col-md-3 col-6 mb-4">
                                                    <div class="counter-box p-4 rounded-3 h-100" style="background-color: #FFF8F2;">
                                                        <div class="counter-icon mb-3">
                                                            <i class="fas fa-users fa-2x text-orange"></i>
                                                        </div>
                                                        <h3 class="counter mb-1" data-target="10000">0</h3>
                                                        <p class="mb-0 fw-bold">Peserta Kegiatan</p>
                                                    </div>
                                                </div>
                                                <div class="col-md-3 col-6 mb-4">
                                                    <div class="counter-box p-4 rounded-3 h-100" style="background-color: #F5F5F5;">
                                                        <div class="counter-icon mb-3">
                                                            <i class="fas fa-calendar-check fa-2x text-orange"></i>
                                                        </div>
                                                        <h3 class="counter mb-1" data-target="50">0</h3>
                                                        <p class="mb-0 fw-bold">Kegiatan Tahunan</p>
                                                    </div>
                                                </div>
                                                <div class="col-md-3 col-6 mb-4">
                                                    <div class="counter-box p-4 rounded-3 h-100" style="background-color: #FFF8F2;">
                                                        <div class="counter-icon mb-3">
                                                            <i class="fas fa-landmark fa-2x text-orange"></i>
                                                        </div>
                                                        <h3 class="counter mb-1" data-target="30">0</h3>
                                                        <p class="mb-0 fw-bold">Kemitraan</p>
                                                    </div>
                                                </div>
                                                <div class="col-md-3 col-6 mb-4">
                                                    <div class="counter-box p-4 rounded-3 h-100" style="background-color: #F5F5F5;">
                                                        <div class="counter-icon mb-3">
                                                            <i class="fas fa-book fa-2x text-orange"></i>
                                                        </div>
                                                        <h3 class="counter mb-1" data-target="100">0</h3>
                                                        <p class="mb-0 fw-bold">Karya Budaya</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <style>
                                .program-icon {
                                    width: 70px;
                                    height: 70px;
                                    background-color: rgba(255, 107, 0, 0.1);
                                    border-radius: 50%;
                                    display: flex;
                                    align-items: center;
                                    justify-content: center;
                                    margin: 0 auto 15px;
                                    font-size: 28px;
                                    color: #FF6B00;
                                }
                                
                                .counter-box {
                                    transition: transform 0.3s ease, box-shadow 0.3s ease;
                                }
                                
                                .counter-box:hover {
                                    transform: translateY(-5px);
                                    box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
                                }
                                
                                .counter {
                                    font-size: 2.5rem;
                                    font-weight: 700;
                                    color: #333;
                                }
                                
                                .counter-icon {
                                    width: 60px;
                                    height: 60px;
                                    background-color: rgba(255, 107, 0, 0.1);
                                    border-radius: 50%;
                                    display: flex;
                                    align-items: center;
                                    justify-content: center;
                                    margin: 0 auto 15px;
                                }
                                
                                .text-orange {
                                    color: #FF6B00 !important;
                                }
                                
                                .program-item {
                                    transition: transform 0.3s ease;
                                    border-right: 1px solid rgba(0,0,0,0.05);
                                }
                                
                                .program-item:last-child {
                                    border-right: none;
                                }
                                
                                .program-item:hover {
                                    transform: translateY(-5px);
                                }
                                
                                @media (max-width: 767.98px) {
                                    .program-item {
                                        border-right: none;
                                        border-bottom: 1px solid rgba(0,0,0,0.05);
                                    }
                                    
                                    .program-item:last-child {
                                        border-bottom: none;
                                    }
                                }
                                
                                /* Animation for counters */
                                @keyframes countUp {
                                    from { opacity: 0; transform: translateY(20px); }
                                    to { opacity: 1; transform: translateY(0); }
                                }
                                
                                .counter {
                                    animation: countUp 1s ease-out forwards;
                                }
                            </style>
                            
                            <script>
                                // Counter animation
                                document.addEventListener('DOMContentLoaded', function() {
                                    const counters = document.querySelectorAll('.counter');
                                    const speed = 200; // The lower the slower
                                    
                                    function animateCounter(counter) {
                                        const target = +counter.getAttribute('data-target');
                                        const count = +counter.innerText;
                                        const increment = target / speed;
                                        
                                        if (count < target) {
                                            counter.innerText = Math.ceil(count + increment);
                                            setTimeout(() => animateCounter(counter), 10);
                                        } else {
                                            counter.innerText = target.toLocaleString();
                                        }
                                    }
                                    
                                    // Start counter when section is in view
                                    const observer = new IntersectionObserver((entries) => {
                                        entries.forEach(entry => {
                                            if (entry.isIntersecting) {
                                                counters.forEach(counter => {
                                                    animateCounter(counter);
                                                });
                                                observer.disconnect();
                                            }
                                        });
                                    }, { threshold: 0.5 });
                                    
                                    const tujuanSection = document.getElementById('tujuan');
                                    if (tujuanSection) {
                                        observer.observe(tujuanSection);
                                    }
                                });
                            </script>
                        </div>
                        
                        <!-- Sejarah -->
                        <div id="sejarah" class="content-section d-none">
                            <div class="text-center mb-5">
                                <h2 class="section-title">Sejarah Gedung Taman Budaya</h2>
                                <div class="divider mx-auto" style="width: 80px; height: 3px; background-color: #FF6B00; margin: 15px auto 30px;"></div>
                                <p class="lead">Mengukir Sejarah, Melestarikan Warisan Budaya Aceh</p>
                            </div>
                            
                            <div class="row g-5">
                                <!-- Era 1970 -->
                                <div class="col-12 mb-5">
                                    <div class="card border-0 shadow-lg overflow-hidden h-100">
                                        <div class="row g-0">
                                            <div class="col-lg-6 position-relative">
                                                <div class="h-100" style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('./dino 2.jpg') center/cover;">
                                                    <div class="d-flex flex-column justify-content-between h-100 p-4 text-white">
                                                        <div>
                                                            <span class="badge bg-orange px-3 py-2 mb-3">1970</span>
                                                            <h2 class="display-5 fw-bold mb-3">Awal Berdiri</h2>
                                                        </div>
                                                        <div class="d-flex align-items-center">
                                                            <i class="fas fa-quote-left fa-2x me-3 text-orange"></i>
                                                            <p class="lead mb-0">"Lahirnya pusat kebudayaan yang menjadi kebanggaan masyarakat Aceh"</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="p-4 p-lg-5">
                                                    <div class="d-flex mb-4">
                                                        <div class="me-4">
                                                            <div class="icon-box bg-light-orange">
                                                                <i class="fas fa-landmark text-orange"></i>
                                                            </div>
                                                        </div>
                                                        <div>
                                                            <h3 class="h4 mb-3">Pendirian Taman Budaya</h3>
                                                            <p class="text-muted">Taman Budaya Banda Aceh didirikan sebagai wujud komitmen pemerintah dalam melestarikan dan mengembangkan seni budaya Aceh. Awalnya menempati gedung sederhana di pusat kota yang menjadi pusat aktivitas seni dan budaya.</p>
                                                        </div>
                                                    </div>
                                                    <div class="row g-3">
                                                        <div class="col-md-6">
                                                            <div class="d-flex">
                                                                <i class="fas fa-check-circle text-success mt-1 me-2"></i>
                                                                <div>
                                                                    <h6 class="mb-1">Pusat Kegiatan Seni</h6>
                                                                    <p class="small text-muted mb-0">Tempat berkumpulnya para seniman dan budayawan</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="d-flex">
                                                                <i class="fas fa-check-circle text-success mt-1 me-2"></i>
                                                                <div>
                                                                    <h6 class="mb-1">Pameran Seni Rupa</h6>
                                                                    <p class="small text-muted mb-0">Menyelenggarakan pameran seni rupa berkala</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="d-flex">
                                                                <i class="fas fa-check-circle text-success mt-1 me-2"></i>
                                                                <div>
                                                                    <h6 class="mb-1">Latihan Seni</h6>
                                                                    <p class="small text-muted mb-0">Tempat latihan berbagai kesenian tradisional</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Era 2004 -->
                                <div class="col-12 mb-5">
                                    <div class="card border-0 shadow-lg overflow-hidden h-100">
                                        <div class="row g-0 flex-row-reverse">
                                            <div class="col-lg-6 position-relative">
                                                <div class="h-100" style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('./dino 3.jpg') center/cover;">
                                                    <div class="d-flex flex-column justify-content-between h-100 p-4 text-white">
                                                        <div>
                                                            <span class="badge bg-orange px-3 py-2 mb-3">2004</span>
                                                            <h2 class="display-5 fw-bold mb-3">Transformasi Besar</h2>
                                                        </div>
                                                        <div class="d-flex align-items-center">
                                                            <i class="fas fa-quote-left fa-2x me-3 text-orange"></i>
                                                            <p class="lead mb-0">"Melangkah lebih maju dengan fasilitas yang lebih representatif"</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="p-4 p-lg-5">
                                                    <div class="d-flex mb-4">
                                                        <div class="me-4">
                                                            <div class="icon-box bg-light-orange">
                                                                <i class="fas fa-building text-orange"></i>
                                                            </div>
                                                        </div>
                                                        <div>
                                                            <h3 class="h4 mb-3">Pembangunan Gedung Baru</h3>
                                                            <p class="text-muted">Pembangunan gedung baru Taman Budaya yang lebih modern dan representatif. Dilengkapi dengan fasilitas yang memadai untuk mendukung berbagai kegiatan seni dan budaya yang semakin berkembang.</p>
                                                        </div>
                                                    </div>
                                                    <div class="row g-3">
                                                        <div class="col-md-6">
                                                            <div class="d-flex">
                                                                <i class="fas fa-check-circle text-success mt-1 me-2"></i>
                                                                <div>
                                                                    <h6 class="mb-1">Teater Modern</h6>
                                                                    <p class="small text-muted mb-0">Teater berkapasitas 500 penonton</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="d-flex">
                                                                <i class="fas fa-check-circle text-success mt-1 me-2"></i>
                                                                <div>
                                                                    <h6 class="mb-1">Galeri Seni</h6>
                                                                    <p class="small text-muted mb-0">Ruang pameran seni rupa modern</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="d-flex">
                                                                <i class="fas fa-check-circle text-success mt-1 me-2"></i>
                                                                <div>
                                                                    <h6 class="mb-1">Workshop</h6>
                                                                    <p class="small text-muted mb-0">Ruang diskusi dan pelatihan seni</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Era Sekarang -->
                                <div class="col-12">
                                    <div class="card border-0 shadow-lg overflow-hidden h-100">
                                        <div class="row g-0">
                                            <div class="col-lg-6 position-relative">
                                                <div class="h-100" style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('./dino 4.jpg') center/cover;">
                                                    <div class="d-flex flex-column justify-content-between h-100 p-4 text-white">
                                                        <div>
                                                            <span class="badge bg-orange px-3 py-2 mb-3">Sekarang</span>
                                                            <h2 class="display-5 fw-bold mb-3">Pusat Kebudayaan</h2>
                                                        </div>
                                                        <div class="d-flex align-items-center">
                                                            <i class="fas fa-quote-left fa-2x me-3 text-orange"></i>
                                                            <p class="lead mb-0">"Menjadi garda terdepan pelestarian budaya Aceh di era modern"</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="p-4 p-lg-5">
                                                    <div class="d-flex mb-4">
                                                        <div class="me-4">
                                                            <div class="icon-box bg-light-orange">
                                                                <i class="fas fa-globe-asia text-orange"></i>
                                                            </div>
                                                        </div>
                                                        <div>
                                                            <h3 class="h4 mb-3">Pusat Kebudayaan Terkemuka</h3>
                                                            <p class="text-muted">Kami telah berkembang menjadi salah satu pusat kebudayaan terkemuka di Indonesia dengan berbagai program inovatif dan kolaborasi internasional yang memperkaya khazanah budaya Aceh.</p>
                                                        </div>
                                                    </div>
                                                    <div class="row g-3">
                                                        <div class="col-md-6">
                                                            <div class="d-flex">
                                                                <i class="fas fa-check-circle text-success mt-1 me-2"></i>
                                                                <div>
                                                                    <h6 class="mb-1">Digitalisasi Budaya</h6>
                                                                    <p class="small text-muted mb-0">Pelestarian naskah kuno digital</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="d-flex">
                                                                <i class="fas fa-check-circle text-success mt-1 me-2"></i>
                                                                <div>
                                                                    <h6 class="mb-1">Residensi Seniman</h6>
                                                                    <p class="small text-muted mb-0">Program pertukaran seniman</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="d-flex">
                                                                <i class="fas fa-check-circle text-success mt-1 me-2"></i>
                                                                <div>
                                                                    <h6 class="mb-1">Festival Budaya</h6>
                                                                    <p class="small text-muted mb-0">Penyelenggaraan festival tahunan</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <style>
                                .icon-box {
                                    width: 60px;
                                    height: 60px;
                                    border-radius: 10px;
                                    display: flex;
                                    align-items: center;
                                    justify-content: center;
                                    font-size: 1.5rem;
                                }
                                
                                .bg-light-orange {
                                    background-color: rgba(255, 107, 0, 0.1) !important;
                                }
                                
                                .bg-orange {
                                    background-color: #FF6B00 !important;
                                }
                                
                                .text-orange {
                                    color: #FF6B00 !important;
                                }
                                
                                .card {
                                    transition: transform 0.3s ease, box-shadow 0.3s ease;
                                    border: none;
                                    border-radius: 15px;
                                    overflow: hidden;
                                }
                                
                                .card:hover {
                                    transform: translateY(-5px);
                                    box-shadow: 0 10px 30px rgba(0,0,0,0.15) !important;
                                }
                                
                                .badge {
                                    font-weight: 500;
                                    letter-spacing: 0.5px;
                                    text-transform: uppercase;
                                    font-size: 0.75rem;
                                }
                                
                                .display-5 {
                                    font-size: 2.5rem;
                                    font-weight: 700;
                                    line-height: 1.2;
                                }
                                
                                @media (max-width: 991.98px) {
                                    .display-5 {
                                        font-size: 2rem;
                                    }
                                    
                                    .icon-box {
                                        width: 50px;
                                        height: 50px;
                                        font-size: 1.25rem;
                                    }
                                }
                            </style>
                        </div>
                        
                        <!-- Kepala UPTD -->
                        <div id="kepala-uptd" class="content-section d-none">
                            <div class="text-center mb-5">
                                <h2 class="section-title">Kepala UPTD</h2>
                                <div class="divider mx-auto" style="width: 80px; height: 3px; background-color: #FF6B00; margin: 15px auto 30px;"></div>
                            </div>
                            
                            <div class="container">
                                <!-- Current Leader -->
                                <div class="row justify-content-center mb-5">
                                    <div class="col-lg-10">
                                        <div class="card border-0 shadow-lg overflow-hidden">
                                            <div class="row g-0">
                                                <div class="col-md-5 p-0 overflow-hidden">
                                                    <div style="position: relative; width: 100%; height: 0; padding-bottom: 100%;">
                                                        <img src="./dino.jpg" class="position-absolute w-100 h-100" style="object-fit: cover;" alt="Dr. H. Ahmad Fauzi, M.Si">
                                                        <div class="position-absolute bottom-0 start-0 w-100 p-3 text-white" style="background: linear-gradient(transparent, rgba(0,0,0,0.8));">
                                                            <h3 class="mb-0">2015 - Sekarang</h3>
                                                            <span class="badge bg-orange px-3 py-2 mb-2">Kepala UPTD Saat Ini</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-7 p-4">
                                                    <div class="card-body p-0">
                                                        <h2 class="fw-bold mb-3" style="color: #1a237e;">Dr. H. Ahmad Fauzi, M.Si</h2>
                                                        <p class="text-muted mb-4">Kepala UPTD Taman Budaya Banda Aceh</p>
                                                        
                                                        <div class="mb-4">
                                                            <p class="mb-4">Memimpin berbagai inovasi dalam pengembangan seni budaya Aceh, termasuk digitalisasi arsip budaya dan pengembangan program seni kontemporer berbasis kearifan lokal. Berhasil membawa Taman Budaya Banda Aceh menjadi pusat kebudayaan terkemuka di Sumatra.</p>
                                                            
                                                            <div class="bg-light p-4 rounded">
                                                                <h5 class="fw-bold mb-3">Prestasi Utama:</h5>
                                                                <ul class="list-unstyled">
                                                                    <li><i class="fas fa-trophy text-warning me-2"></i> Penerima Anugerah Kebudayaan 2022</li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Previous Leader -->
                                <div class="row justify-content-center">
                                    <div class="col-lg-10">
                                        <div class="card border-0 shadow-lg overflow-hidden">
                                            <div class="row g-0 flex-row-reverse">
                                                <div class="col-md-5 p-0 overflow-hidden">
                                                    <div style="position: relative; width: 100%; height: 0; padding-bottom: 100%;">
                                                        <img src="./dino 2.jpg" class="position-absolute w-100 h-100" style="object-fit: cover;" alt="Drs. Muhammad Arifin, M.Hum">
                                                        <div class="position-absolute bottom-0 start-0 w-100 p-3 text-white" style="background: linear-gradient(transparent, rgba(0,0,0,0.8));">
                                                            <h4 class="mb-0">2010 - 2015</h4>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-7 p-4">
                                                    <div class="card-body p-0">
                                                        <h2 class="fw-bold mb-3" style="color: #1a237e;">Drs. Muhammad Arifin, M.Hum</h2>
                                                        <p class="text-muted mb-4">Kepala UPTD Taman Budaya Banda Aceh</p>
                                                        
                                                        <div class="mb-4">
                                                            <p class="mb-4">Menginisiasi program revitalisasi cagar budaya dan pelatihan seniman muda Aceh. Berhasil mendirikan pusat dokumentasi budaya Aceh yang menjadi referensi penting bagi peneliti dan akademisi.</p>
                                                            
                                                            <div class="bg-light p-4 rounded">
                                                                <h5 class="fw-bold mb-3">Pencapaian:</h5>
                                                                <ul class="list-unstyled">
                                                                    <li class="mb-2"><i class="fas fa-award text-warning me-2"></i> Penerima Penghargaan Pelestari Budaya 2014</li>
                                                                    <li><i class="fas fa-landmark text-warning me-2"></i> Pendiri Pusat Dokumentasi Budaya Aceh</li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                                    
                                    
                                </div>
                            </div>
                            
                            <style>
                                .leadership-showcase {
                                    position: relative;
                                    padding: 40px 0;
                                }
                                
                                .timeline {
                                    position: relative;
                                    max-width: 1200px;
                                    margin: 0 auto;
                                }
                                
                                .timeline::after {
                                    content: '';
                                    position: absolute;
                                    width: 4px;
                                    background: linear-gradient(to bottom, #FF6B00, #FF8E53);
                                    top: 0;
                                    bottom: 0;
                                    left: 50%;
                                    margin-left: -2px;
                                    border-radius: 10px;
                                }
                                
                                .timeline-item {
                                    padding: 10px 40px;
                                    position: relative;
                                    width: 50%;
                                    box-sizing: border-box;
                                    margin-bottom: 40px;
                                }
                                
                                .timeline-item:nth-child(odd) {
                                    left: 0;
                                    padding-right: 80px;
                                }
                                
                                .timeline-item:nth-child(even) {
                                    left: 50%;
                                    padding-left: 80px;
                                }
                                
                                .timeline-content {
                                    padding: 20px;
                                    background: white;
                                    position: relative;
                                    border-radius: 10px;
                                    box-shadow: 0 5px 25px rgba(0,0,0,0.05);
                                    transition: all 0.3s ease;
                                }
                                
                                .timeline-item:hover .timeline-content {
                                    transform: translateY(-5px);
                                    box-shadow: 0 8px 30px rgba(0,0,0,0.1);
                                }
                                
                                .timeline-year {
                                    position: absolute;
                                    top: -15px;
                                    right: 30px;
                                    background: #FF6B00;
                                    color: white;
                                    border-radius: 20px;
                                    padding: 5px 15px;
                                    font-size: 0.9rem;
                                    font-weight: 600;
                                    z-index: 1;
                                }
                                
                                .leader-card {
                                    display: flex;
                                    gap: 20px;
                                    align-items: flex-start;
                                }
                                
                                .leader-image {
                                    position: relative;
                                    flex-shrink: 0;
                                }
                                
                                .leader-image img {
                                    width: 120px;
                                    height: 120px;
                                    border-radius: 50%;
                                    object-fit: cover;
                                    border: 5px solid white;
                                    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
                                    transition: all 0.3s ease;
                                }
                                
                                .leader-card:hover .leader-image img {
                                    transform: scale(1.05);
                                    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
                                }
                                
                                .leader-badge {
                                    position: absolute;
                                    top: -10px;
                                    right: -10px;
                                    background: #FF6B00;
                                    color: white;
                                    padding: 5px 12px;
                                    border-radius: 20px;
                                    font-size: 0.8rem;
                                    font-weight: 600;
                                    box-shadow: 0 3px 10px rgba(255,107,0,0.3);
                                }
                                
                                .leader-details {
                                    flex-grow: 1;
                                }
                                
                                .leader-details h3, 
                                .leader-details h4 {
                                    color: #1a237e;
                                    margin: 0 0 5px 0;
                                }
                                
                                .position {
                                    color: #666;
                                    font-size: 0.95rem;
                                    margin-bottom: 10px;
                                }
                                
                                .tenure {
                                    color: #FF6B00;
                                    font-weight: 600;
                                    font-size: 0.9rem;
                                    margin-bottom: 10px;
                                }
                                
                                .achievement {
                                    display: flex;
                                    align-items: center;
                                    margin: 8px 0;
                                    font-size: 0.9rem;
                                    color: #555;
                                }
                                
                                .achievement i {
                                    color: #FF6B00;
                                    margin-right: 8px;
                                    width: 20px;
                                    text-align: center;
                                }
                                
                                /* Current leader styles */
                                .timeline-item.current .leader-card {
                                    flex-direction: column;
                                    align-items: center;
                                    text-align: center;
                                }
                                
                                .timeline-item.current .leader-image img {
                                    width: 180px;
                                    height: 180px;
                                    margin-bottom: 15px;
                                }
                                
                                .timeline-item.current .timeline-content {
                                    background: linear-gradient(135deg, #fff8f2, #ffffff);
                                    border: 1px solid #ffe8d9;
                                }
                                
                                /* Responsive */
                                @media (max-width: 768px) {
                                    .timeline::after {
                                        left: 31px;
                                    }
                                    
                                    .timeline-item {
                                        width: 100%;
                                        padding-left: 70px;
                                        padding-right: 25px;
                                    }
                                    
                                    .timeline-item:nth-child(even) {
                                        left: 0;
                                        padding-left: 70px;
                                    }
                                    
                                    .leader-card {
                                        flex-direction: column;
                                        align-items: flex-start;
                                    }
                                    
                                    .leader-image {
                                        margin-bottom: 15px;
                                    }
                                    
                                    .timeline-item.current .leader-card {
                                        align-items: center;
                                    }
                                }
                            </style>
                        </div>
                    </div>


                </div>
            </div>
        </div>
    </div>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Show first section by default
            document.querySelector('.content-section').classList.remove('d-none');
            
            // Handle navigation clicks
            document.querySelectorAll('.sidebar-nav .nav-link').forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    // Remove active class from all nav links
                    document.querySelectorAll('.sidebar-nav .nav-link').forEach(navLink => {
                        navLink.classList.remove('active');
                    });
                    
                    // Add active class to clicked link
                    this.classList.add('active');
                    
                    // Get target section id
                    const targetId = this.getAttribute('href').substring(1);
                    
                    // Hide all content sections
                    document.querySelectorAll('.content-section').forEach(section => {
                        section.classList.add('d-none');
                    });
                    
                    // Show target section
                    document.getElementById(targetId).classList.remove('d-none');
                });
            });
        });
    </script>
    <?php include 'includes/footer.php'; ?> 
</body>

