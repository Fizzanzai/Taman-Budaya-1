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
            line-height: 1.6;
        }
        
        h1, h2, h3, h4, h5, h6, 
        .navbar-brand, .nav-link,
        .section-title, .card-title,
        .lead, .display-4, .display-5 {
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
            transition: all 0.3s ease;
            height: 100%;
            position: relative;
            background: #fff;
            z-index: 1;
        }
        
        .article-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, #FF6B00, #ff8f00);
            opacity: 0;
            z-index: -1;
            transition: opacity 0.3s ease;
        }
        
        .article-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(255, 107, 0, 0.2);
        }
        
        .article-card:hover::before {
            opacity: 0.1;
        }

        /* Hover effect for news cards */
        .news-grid .card,
        .news-sidebar .card {
            transition: all 0.3s ease;
            border: 1px solid rgba(0,0,0,0.05) !important;
        }
        
        .news-grid .card:hover,
        .news-sidebar .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
            border-color: #FF6B00 !important;
        }
        
        .news-grid .card:hover .card-title,
        .news-sidebar .card:hover .card-title {
            color: #FF6B00;
        }
        
        .news-grid .card .btn-outline-warning,
        .news-sidebar .card .btn-outline-warning {
            transition: all 0.3s ease;
        }
        
        .news-grid .card:hover .btn-outline-warning,
        .news-sidebar .card:hover .btn-outline-warning {
            background-color: #FF6B00;
            border-color: #FF6B00;
            color: white !important;
        }
        
        .article-card:hover .article-content h4 {
            color: #FF6B00;
            transition: color 0.3s ease;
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
    </style>
    
</body>
    <!-- Modern Informasi Section -->
    <section class="position-relative overflow-hidden" style="background: #ffffff; padding: 2rem 0 4rem 0; margin-top: 4rem;">
        <!-- Decorative Elements -->
        <div class="position-absolute top-0 end-0 w-50 h-100" style="background: url('https://www.transparenttextures.com/patterns/light-wool.png'); opacity: 0.05; z-index: 0;"></div>
        
        <div class="container position-relative" style="z-index: 1;">
            <!-- Section Header -->
            <div class="row justify-content-center mb-5">
                <div class="col-lg-8 text-center">
                    <span class="d-inline-block px-3 py-1 mb-3 rounded-pill" style="background-color: #FFFFFF; color: #FF6B00; font-weight: 600; border: 1px solid #FF6B00;">INFORMASI TERBARU</span>
                    <h2 class="display-5 fw-bold mb-3">Berita & Kegiatan Terkini</h2>
                    <p class="lead text-muted">Ikuti perkembangan terbaru seputar kegiatan seni dan budaya di Taman Budaya Aceh</p>
                </div>
            </div>
            
            <!-- Featured News -->
            <div class="row mb-5">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <div class="position-relative rounded-4 overflow-hidden h-100" style="min-height: 400px;">
                        <img src="./dino 2.jpg" class="w-100 h-100" style="object-fit: cover;" alt="Featured News">
                        <div class="position-absolute bottom-0 start-0 w-100 p-4" style="background: linear-gradient(transparent, rgba(0,0,0,0.8));">
                            <div class="d-flex align-items-center mb-2">
                                <span class="badge bg-warning text-dark me-2">TERBARU</span>
                                <span class="text-white-50"><i class="far fa-calendar-alt me-1"></i> 05/07/2025</span>
                            </div>
                            <h3 class="h3 text-white mb-0">Pentas Seni Budaya Aceh 2025</h3>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="h-100 d-flex flex-column news-sidebar">
                        <!-- News Item 1 -->
                        <div class="card border-0 shadow-sm mb-4 flex-grow-1" style="border-radius: 12px; border-left: 4px solid #FF6B00 !important;">
                            <div class="row g-0 h-100">
                                <div class="col-md-4">
                                    <img src="./dino 2.jpg" class="img-fluid rounded-start h-100" style="object-fit: cover;" alt="News 1">
                                </div>
                                <div class="col-md-8">
                                    <div class="card-body h-100 d-flex flex-column">
                                        <div class="mb-2">
                                            <span class="badge bg-light text-dark me-2">WORKSHOP</span>
                                            <small class="text-muted"><i class="far fa-calendar-alt me-1"></i> 03/07/2025</small>
                                        </div>
                                        <h5 class="card-title">Workshop Tari Tradisional untuk Remaja</h5>
                                        <p class="card-text text-muted small">Belajar langsung dari para maestro tari tradisional Aceh dalam workshop eksklusif ini.</p>
                                        <a href="#" class="btn btn-link text-warning p-0 mt-auto align-self-start">Baca Selengkapnya <i class="fas fa-arrow-right ms-1"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- News Item 2 -->
                        <div class="card border-0 shadow-sm flex-grow-1" style="border-radius: 12px; border-left: 4px solid #FF6B00 !important;">
                            <div class="row g-0 h-100">
                                <div class="col-md-4">
                                    <img src="./dino 5.jpg" class="img-fluid rounded-start h-100" style="object-fit: cover;" alt="News 2">
                                </div>
                                <div class="col-md-8">
                                    <div class="card-body h-100 d-flex flex-column">
                                        <div class="mb-2">
                                            <span class="badge bg-danger me-2">SEGERA</span>
                                            <small class="text-muted"><i class="far fa-calendar-alt me-1"></i> 10/07/2025</small>
                                        </div>
                                        <h5 class="card-title">Pameran Seni Rupa Kontemporer</h5>
                                        <p class="card-text text-muted small">Karya-karya inovatif dari seniman muda berbakat akan segera dipamerkan.</p>
                                        <a href="#" class="btn btn-link text-warning p-0 mt-auto align-self-start">Baca Selengkapnya <i class="fas fa-arrow-right ms-1"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Additional News Grid -->
            <div class="row g-4 news-grid">
                <div class="col-md-4">
                    <div class="card border-0 h-100 shadow-sm" style="border-radius: 12px; border: 1px solid rgba(0,0,0,0.05);">
                        <div class="position-relative" style="height: 180px;">
                            <img src="./dino 2.jpg" class="card-img-top h-100" style="object-fit: cover; border-radius: 12px 12px 0 0;" alt="News 3">
                        </div>
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-2">
                                <small class="text-muted"><i class="far fa-calendar-alt me-1"></i> 28/06/2025</small>
                                <span class="mx-2 text-muted">•</span>
                                <small class="text-muted"><i class="fas fa-user-edit me-1"></i> Admin</small>
                            </div>
                            <h5 class="card-title h6 fw-bold">Festival Musik Tradisional Nusantara</h5>
                            <p class="card-text text-muted small">Nikmati kolaborasi unik musik tradisional dari berbagai daerah di Indonesia.</p>
                            <a href="#" class="btn btn-sm btn-outline-warning px-3">Selengkapnya</a>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card border-0 h-100 shadow-sm" style="border-radius: 12px; border: 1px solid rgba(0,0,0,0.05);">
                        <div class="position-relative" style="height: 180px;">
                            <img src="./dino 4.jpg" class="card-img-top h-100" style="object-fit: cover; border-radius: 12px 12px 0 0;" alt="News 4">
                        </div>
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-2">
                                <small class="text-muted"><i class="far fa-calendar-alt me-1"></i> 25/06/2025</small>
                                <span class="mx-2 text-muted">•</span>
                                <small class="text-muted"><i class="fas fa-user-edit me-1"></i> Admin</small>
                            </div>
                            <h5 class="card-title h6 fw-bold">Lomba Melukis Tingkat Pelajar</h5>
                            <p class="card-text text-muted small">Ajang kompetisi melukis untuk pelajar se-Aceh dengan hadiah menarik.</p>
                            <a href="#" class="btn btn-sm btn-outline-warning px-3">Selengkapnya</a>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card border-0 h-100 shadow-sm" style="border-radius: 12px; border: 1px solid rgba(0,0,0,0.05);">
                        <div class="position-relative" style="height: 180px;">
                            <img src="./dino 3.jpg" class="card-img-top h-100" style="object-fit: cover; border-radius: 12px 12px 0 0;" alt="News 5">
                        </div>
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-2">
                                <small class="text-muted"><i class="far fa-calendar-alt me-1"></i> 20/06/2025</small>
                                <span class="mx-2 text-muted">•</span>
                                <small class="text-muted"><i class="fas fa-user-edit me-1"></i> Admin</small>
                            </div>
                            <h5 class="card-title h6 fw-bold">Pertunjukan Teater Kolosal</h5>
                            <p class="card-text text-muted small">Menyajikan kisah-kisah epik nusantara dalam pertunjukan teater spektakuler.</p>
                            <a href="#" class="btn btn-sm btn-outline-warning px-3">Selengkapnya</a>
                        </div>
                    </div>
                </div>
            </div>
            

        </div>
        
        <!-- Decorative Elements -->
        <div class="position-absolute bottom-0 start-0 w-100" style="height: 100px; background: url('data:image/svg+xml;utf8,<svg viewBox=\'0 0 1200 120\' xmlns=\'http://www.w3.org/2000/svg\'><path d=\'M0,0V46.29c47.79,22.2,103.59,32.17,158,28,70.36-5.37,136.33-33.31,206.8-37.5C438.64,32.43,512,60,586,60s147.36-27.57,221.2-23.25c70.47,4.19,136.44,32.13,206.8,37.5,54.4,4.17,110.21-5.8,158-28V0Z' fill='%23ffffff' opacity='.25'/><path d='M0,0V15.81C13,36.92,27.64,56.86,47.69,72.05,99.41,111.27,165,111,224.58,91.58c31.15-10.15,60.09-26.07,89.67-39.8,40.92-19,84.73-46,130.83-49.67,36.26-2.85,70.9,9.42,98.6,31.56,31.77,25.39,62.32,62,103.63,73,40.44,10.79,81.35-6.69,119.13-24.28s75.16-39,116.92-43.05c59.73-5.85,113.28,22.88,141.56,73.8,1.5,2.17,3.1,4.29,4.8,6.36V0Z' fill='%23ffffff' opacity='.5'/><path d='M0,0V5.63C149.93,59,314.09,71.32,475.83,42.57c43-7.64,84.23-20.12,127.61-26.46,59-8.63,112.48,12.24,165.56,35.4C827.93,77.22,886,95.24,951.2,90c86.53-7,172.46-45.71,248.8-84.81V0Z' fill='%23ffffff'/></svg>'); background-size: cover; z-index: 0;"></div>
    </section>

    <?php include 'includes/footer.php'; ?> 
</html>