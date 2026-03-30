<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak - Taman Budaya Aceh</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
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
            --primary-color: #FF6B00;
            --secondary-color: #FFC107;
            --dark-color: #1a1a2e;
            --light-color: #f8f9fa;
            --accent-color: #e94560;
            --font-primary: 'Playfair Display', serif;
            --font-secondary: 'Poppins', sans-serif;
        }
        
        body {
            font-family: var(--font-secondary);
            margin: 0;
            padding: 0;
            color: #333;
            line-height: 1.6;
            overflow-x: hidden;
            background-color: white;
        }
        
        /* Navbar styles */
        .navbar {
            background-color: white !important;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            padding: 0.2rem 0;
        }
        
        /* Remove any additional spacing or borders */
        .navbar::after {
            display: none;
        }
        
        h1, h2, h3, h4, h5, h6, 
        .navbar-brand, .nav-link,
        .section-title, .card-title,
        .display-4, .display-5 {
            font-family: var(--font-primary);
            font-weight: 600;
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            color: var(--dark-color);
        }
        
        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), 
                        url('./dino 2.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: white;
            padding: 5px 0 5px;
            text-align: center;
            position: relative;
            min-height: 8vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: 0;
        }
        
        .hero h1 {
            font-size: 3rem;
            margin: 0.5rem 0;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }
        
        .breadcrumb {
            background: transparent;
            justify-content: center;
            margin: 0;
            padding: 0.5rem 1rem;
        }
        
        .breadcrumb-item a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .breadcrumb-item a:hover {
            color: var(--primary-color);
        }
        
        .breadcrumb-item.active {
            color: white;
        }
        
        .breadcrumb-item + .breadcrumb-item::before {
            color: rgba(255, 255, 255, 0.6);
            content: '›';
            padding: 0 0.5rem;
        }
        
        .hero h1 {
            font-size: 1.8rem;
            font-weight: 700;
            margin: 0;
            padding-top: 0.5rem;
            text-shadow: 5px 5px 5px rgba(0, 0, 0, 0.5);
        }
        
        /* Contact Section */
        .contact-section {
            padding: 20px 0 40px;
            background-color: white;
        }
        
        .section-title {
            position: relative;
            margin: 10px 0 20px;
            text-align: center;
        }
        
        .section-title h2 {
            font-size: 2.5rem;
            color: var(--dark-color);
            margin-bottom: 15px;
            position: relative;
            display: inline-block;
        }
        
        .section-title h2::after {
            content: '';
            position: absolute;
            width: 60px;
            height: 3px;
            background: var(--primary-color);
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
        }
        
        .section-title p {
            color: #666;
            max-width: 700px;
            margin: 0 auto 0;
        }
        
        /* Contact Info Cards */
        .contact-info {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            height: 100%;
            border-left: 4px solid var(--primary-color);
        }
        
        .contact-info:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
        
        .contact-info i {
            font-size: 2rem;
            color: var(--primary-color);
            margin-bottom: 20px;
            display: inline-block;
        }
        
        .contact-info h4 {
            font-size: 1.3rem;
            margin-bottom: 15px;
            color: var(--dark-color);
        }
        
        .contact-info p, .contact-info a {
            color: #666;
            margin-bottom: 5px;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .contact-info a:hover {
            color: var(--primary-color);
            padding-left: 5px;
        }
        
        /* Contact Form */
        .contact-form {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }
        
        .form-control {
            height: 50px;
            border: 1px solid #eee;
            border-radius: 5px;
            padding: 10px 15px;
            margin-bottom: 20px;
            transition: all 0.3s;
        }
        
        .form-control:focus {
            box-shadow: none;
            border-color: var(--primary-color);
        }
        
        textarea.form-control {
            height: 150px;
            resize: none;
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            border: none;
            padding: 12px 30px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 1px;
            border-radius: 30px;
            transition: all 0.3s;
        }
        
        .btn-primary:hover {
            background-color: #e05d00;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 107, 0, 0.3);
        }
        
        /* Map Section */
        .map-section {
            padding: 80px 0;
            background: white;
        }
        
        #map {
            height: 500px;
            width: 100%;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        /* Social Media */
        .social-links {
            margin-top: 30px;
        }
        
        .social-links a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: #f5f5f5;
            color: #333;
            border-radius: 50%;
            margin-right: 10px;
            transition: all 0.3s;
        }
        
        .social-links a:hover {
            background: var(--primary-color);
            color: white;
            transform: translateY(-3px);
        }
        
        /* Responsive */
        @media (max-width: 991px) {
            .contact-info {
                margin-bottom: 30px;
            }
            
            .section-title h2 {
                font-size: 2rem;
            }
        }
        
        @media (max-width: 767px) {
            .hero h1 {
                font-size: 2.5rem;
            }
            
            .contact-form {
                padding: 20px;
            }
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
    </style>
    
</body>
<br>
<br>
<br>
<br>
<br>
<br>
    <!-- Contact Section -->
    <section class="contact-section">
        <div class="container">
            <div class="section-title">
                <h2>Hubungi Kami</h2>
                <p>Kami siap membantu Anda. Jangan ragu untuk menghubungi kami melalui formulir di bawah ini atau langsung melalui kontak yang tersedia.</p>
            </div>
            
            <div class="row g-4 mb-5">
                <div class="col-lg-4 col-md-6">
                    <div class="contact-info">
                        <i class="fas fa-map-marker-alt"></i>
                        <h4>Lokasi Kami</h4>
                        <p>Jl. Tgk. H. M. Daud Beureueh No. 20, Kp. Baru, Kec. Baiturrahman, Kota Banda Aceh, Aceh 23126</p>
                        <p>Indonesia</p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="contact-info">
                        <i class="fas fa-envelope"></i>
                        <h4>Email Kami</h4>
                        <p>info tamanbudayabandaaceh@gmail.com</p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 mx-auto">
                    <div class="contact-info">
                        <i class="fas fa-phone-alt"></i>
                        <h4>Telepon</h4>
                        <p>-</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row mt-5">
                <div class="col-lg-6">
                    <div class="contact-form">
                        <h3 class="mb-4">Kirim Pesan</h3>
                        <form id="contactForm">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <input type="text" class="form-control" placeholder="Nama Lengkap" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <input type="email" class="form-control" placeholder="Alamat Email" required>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <input type="text" class="form-control" placeholder="Subjek">
                            </div>
                            <div class="form-group">
                                <textarea class="form-control" placeholder="Pesan Anda" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">Kirim Pesan</button>
                        </form>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="opening-hours bg-light p-4 rounded-3 h-100">
                        <h3 class="mb-4 text-center">Jam Operasional</h3>
                        <div class="opening-hours-grid">
                            <div class="day-time">
                                <span class="day">Senin - Sabtu</span>
                                <span class="time">08.00 - 17.00 WIB</span>
                            </div>
                            <div class="day-time closed">
                                <span class="day">Minggu & Hari Libur</span>
                                <span class="time">Tutup</span>
                            </div>
                        </div>
                        <div class="mt-4">
                            <h4>Lokasi</h4>
                            <p class="text-muted">Kami berada di pusat kota Banda Aceh, mudah dijangkau dengan kendaraan umum maupun pribadi.</p>
                        </div>
                        <style>
                            .opening-hours-grid {
                                display: flex;
                                flex-direction: column;
                                gap: 12px;
                            }
                            .day-time {
                                display: flex;
                                justify-content: space-between;
                                padding: 15px 20px;
                                background: white;
                                border-radius: 8px;
                                box-shadow: 0 2px 5px rgba(0,0,0,0.05);
                                transition: all 0.3s ease;
                            }
                            .day-time:hover {
                                transform: translateY(-2px);
                                box-shadow: 0 5px 15px rgba(0,0,0,0.1);
                            }
                            .day {
                                font-weight: 500;
                                color: #333;
                                font-size: 1.05rem;
                            }
                            .time {
                                color: #666;
                                font-weight: 400;
                                font-size: 1.05rem;
                            }
                            .closed .time {
                                color: #e74c3c;
                                font-weight: 500;
                            }
                        </style>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <?php include 'includes/footer.php'; ?> 
    
    <script>
        // Form submission
        document.addEventListener('DOMContentLoaded', function() {
            const contactForm = document.getElementById('contactForm');
            if (contactForm) {
                contactForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    alert('Terima kasih! Pesan Anda telah terkirim. Kami akan segera menghubungi Anda.');
                    contactForm.reset();
                });
            }
        });
    </script>
    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>