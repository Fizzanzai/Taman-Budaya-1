<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Taman Seni dan Budaya Provinsi Aceh</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <script src="js/popup-lomba.js"></script>
    <link href="css/style.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #1a237e;
            --secondary-color: #ffc107;
            --font-primary: 'Playfair Display', serif;
        }
        
        body {
            background-color: #111111;
            color:rgb(5, 5, 5);
            font-family: var(--font-p   rimary);
            margin: 0;
            padding: 0;
            line-height: 1.6;
        }
        
        h1, h2, h3, h4, h5, h6, 
        .navbar-brand, .nav-link,
        .section-title, .card-title {
            font-family: var(--font-primary);
            font-weight: 600;
        }
        /* Custom Styles */
        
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
            background-color:rgb(206, 86, 0);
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
            margin-top: 20px;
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

    <?php include 'includes/navbar.php'; ?>  
    <?php include 'includes/popup-lomba.php'; ?>  
    
    <style>
        body { 
            margin: 0;
            padding: 0;
        }
        
        /* Add smooth scrolling for all anchor links */
        html {
            scroll-behavior: smooth;
        }
        
        .hero {
            position: relative;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            margin: 0;
            padding: 0;
        }
        
        .hero img {
            position: absolute;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: -1;
        }
        
        .hero-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.4);
            z-index: 0;
        }
        
        .hero-content {
            position: center;
            z-index: 1;
            text-align: center;
            color: white;
            padding-top: 130px; /* Adjusted for new navbar position */

        }
        
        .hero-content h1 {
            font-size: 3.5rem;
            margin-bottom: 10px;
            font-family: 'Playfair Display', serif;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.7);
        }
        
        .hero-content p {
            font-size: 2.5rem;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.7);
        }
        
        .btn-visit {
            font-family: 'Playfair Display', serif;
            font-size: 1.7rem;
            background-color: #FF6B00;
            border: none;
            padding: 12px 30px;
            border-radius: 30px;
            text-decoration: none;
            color: white;
            transition: all 0.3s ease;
            display: inline-block;
        }
    </style>
    <!-- Hero Section -->
    <section class="hero">
        <!-- Background Image -->
        <img src="uptdd.jpg" alt="Taman Seni dan Budaya Aceh">
        
        <!-- Overlay -->
        <div class="hero-overlay"></div>
        
        <!-- Content -->
        <div class="hero-content">
            <h1>TAMAN SENI DAN BUDAYA PROVINSI ACEH</h1>
            <p>Budaya Aceh, Detak Jantung Nusantara</p>
            <a href="#acara-terkini" class="btn btn-visit">KUNJUNGI</a>
        </div>
    </section>

    <!-- Latest Events Section -->
    <section id="acara-terkini" class="container mb-5">
        <div class="section-header">
            <h2 class="section-title" style="font-family: var(--font-primary); font-size: 2rem; color:#FF6B00;">Acara Terkini</h2>
            <div class="search-box" style="width: 100%; margin: 0 0 20px auto; max-width: 500px;">
                <div class="input-group">
                    <input type="text" class="form-control" placeholder="Cari Acara Terkini" style="padding: 8px 15px; font-size: 1rem; border-radius: 20px 0 0 20px; border-right: none;">
                    <button class="btn btn-outline-secondary" type="button" id="searchButton" style="padding: 0 20px; background-color: #FF6B00; border-color: #FF6B00; border-radius: 0 20px 20px 0; transition: background-color 0.3s ease;">
                        <i class="fas fa-search" style="color: white;"></i>
                    </button>
                    <style>
                        #searchButton:hover {
                            background-color: #e05d00 !important; /* Darker orange on hover */
                            border-color: #e05d00 !important;
                        }
                    </style>
                </div>
                <!-- No Results Message (initially hidden) -->
                <div id="noResults" class="mt-3" style="display: none; margin: 0 -15px;">
                    <div class="p-3 text-center" style="background-color: #f8f9fa; border-radius: 0; border-top: 1px solid #eee; border-bottom: 1px solid #eee;">
                        <i class="fas fa-search mb-2" style="font-size: 1.5rem; color: #6c757d;"></i>
                        <p class="mb-0" style="color: #3D74B6; font-weight: 500; font-size: 1.1rem;">Tidak ada acara yang sesuai dengan pencarian Anda</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="position-relative">
            <button class="nav-arrow left" style="left: -40px;">
                <i class="fas fa-chevron-left"></i>
            </button>
            <div class="scroll-container" style="overflow-x: auto; padding: 10px 0; margin: 0 -15px;">
                <div class="scroll-content" style="display: inline-flex; gap: 20px; padding: 0 15px; margin-left: auto;">
                    <a href="detail_acara.php?event=pameran_seni_rupa" class="text-decoration-none text-white">
                        <div style="background: url('uptdd.jpg') no-repeat center center/cover;" class="event-card">
                            <h3>Pameran Seni Rupa</h3>
                            <p>15 Juli 2025</p>
                        </div>
                    </a>
                    <a href="detail_acara.php?event=festival_budaya_aceh" class="text-decoration-none text-white">
                        <div style="background: url('uptdd.jpg') no-repeat center center/cover;" class="event-card">
                            <h3>Festival Budaya Aceh</h3>
                            <p>20-25 Juli 2025</p>
                        </div>
                    </a>
                    <a href="detail_acara.php?event=pagelaran_tari" class="text-decoration-none text-white">
                        <div style="background: url('uptdd.jpg') no-repeat center center/cover;" class="event-card">
                            <h3>Pagelaran Tari Tradisional</h3>
                            <p>1 Agustus 2025</p>
                        </div>
                    </a>
                    <a href="detail_acara.php?event=konser_musik_etnik" class="text-decoration-none text-white">
                        <div style="background: url('uptdd.jpg') no-repeat center center/cover;" class="event-card">
                            <h3>Konser Musik Etnik</h3>
                            <p>10 Agustus 2025</p>
                        </div>
                    </a>
                    <a href="detail_acara.php?event=workshop_seni_rupa" class="text-decoration-none text-white">
                        <div style="background: url('uptdd.jpg') no-repeat center center/cover;" class="event-card">
                            <h3>Workshop Seni Rupa</h3>
                            <p>15-17 Agustus 2025</p>
                        </div>
                    </a>
                    <a href="detail_acara.php?event=workshop_seni_rupa" class="text-decoration-none text-white">
                        <div style="background: url('uptdd.jpg') no-repeat center center/cover;" class="event-card">
                            <h3>seni dan tari</h3>
                            <p>Klik untuk melihat detail acara</p>
                        </div>
                    </a>
                </div>
            </div>
            <button class="nav-arrow right" style="right: -40px;">
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>
    </section>

    <!-- Galeri Acara Section -->
    <section class="container mb-5">
        <div class="section-header">
            <h2 class="section-title" style="font-family: var(--font-primary); font-size: 2rem; color:#fe6b01;">Galeri Acara</h2>
            <a href="#" class="view-all">Lihat selengkapnya <i class="fas fa-arrow-right"></i></a>
        </div>
        <div class="row g-4">
            <!-- First Row -->
            <div class="col-md-3 col-6">
                <div class="gallery-card" style="background-image: url('./uptdd.jpg'); background-size: cover; background-position: center;">
                    <span>Galeri 1</span>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="gallery-card" style="background-image: url('./uptdd.jpg'); background-size: cover; background-position: center;">
                    <span>Galeri 2</span>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="gallery-card" style="background-image: url('./uptdd.jpg'); background-size: cover; background-position: center;">
                    <span>Galeri 3</span>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="gallery-card" style="background-image: url('./uptdd.jpg'); background-size: cover; background-position: center;">
                    <span>Galeri 4</span>
                </div>
            </div>
            <!-- Second Row -->
            <div class="col-md-3 col-6">
                <div class="gallery-card" style="background-image: url('./uptdd.jpg'); background-size: cover; background-position: center;">
                    <span>Galeri 5</span>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="gallery-card" style="background-image: url('./uptdd.jpg'); background-size: cover; background-position: center;">
                    <span>Galeri 6</span>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="gallery-card" style="background-image: url('./uptdd.jpg'); background-size: cover; background-position: center;">
                    <span>Galeri 7</span>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="gallery-card" style="background-image: url('./uptdd.jpg'); background-size: cover; background-position: center;">
                    <span>Galeri 8</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Articles Section -->
    <section class="container mb-5">
        <div class="section-header">
            <h2 class="section-title" style="font-family: var(--font-primary); font-size: 2rem;">Artikel</h2>
            <a href="daftar_artikel.php" class="view-all">Lihat selengkapnya <i class="fas fa-arrow-right"></i></a>
        </div>
        
        <div class="row">
            <!-- Article 1 -->
            <div class="col-md-6 col-lg-4 mb-4">
                <a href="detail_artikel.php?article=sheila_on_7" class="text-decoration-none text-dark">
                    <div class="article-card h-100">
                        <div class="article-img" style="background: url('uptdd.jpg') center/cover;">
                            <div class="article-date">4 Jul 2024</div>
                        </div>
                        <div class="article-content">
                            <h4>Sheila On 7</h4>
                            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
                        </div>
                    </div>
                </a>
            </div>
            
            <!-- Article 2 -->
            <div class="col-md-6 col-lg-4 mb-4">
                <a href="detail_artikel.php?article=festival_2024" class="text-decoration-none text-dark">
                    <div class="article-card h-100">
                        <div class="article-img" style="background: url('uptdd.jpg') center/cover;">
                            <div class="article-date">19 Jul 2024</div>
                        </div>
                        <div class="article-content">
                            <h4>Festival 2024</h4>
                            <p>Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>
                        </div>
                    </div>
                </a>
            </div>
            
            <!-- Article 3 -->
            <div class="col-md-6 col-lg-4 mb-4">
                <a href="detail_artikel.php?article=pameran_seni_rupa" class="text-decoration-none text-dark">
                    <div class="article-card h-100">
                        <div class="article-img" style="background: url('uptdd.jpg') center/cover;">
                            <div class="article-date">27 Jun 2024</div>
                        </div>
                        <div class="article-content">
                            <h4>Pameran Seni Rupa</h4>
                            <p>Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.</p>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </section>



    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize scrolling functionality
        const scrollContainers = document.querySelectorAll('.scroll-container');
        
        scrollContainers.forEach(container => {
            const scrollContent = container.querySelector('.scroll-content');
            const prevBtn = container.previousElementSibling;
            const nextBtn = container.nextElementSibling;
            const scrollAmount = 300; // Adjust scroll amount as needed
            
            if (prevBtn && nextBtn) {
                prevBtn.addEventListener('click', () => {
                    container.scrollBy({
                        left: -scrollAmount,
                        behavior: 'smooth'
                    });
                });
                
                nextBtn.addEventListener('click', () => {
                    container.scrollBy({
                        left: scrollAmount,
                        behavior: 'smooth'
                    });
                });
            }
        });
        
        // Search functionality
        const searchInput = document.querySelector('.search-box input');
        const searchButton = document.getElementById('searchButton');
        const eventCards = document.querySelectorAll('.event-card');
        const noResults = document.getElementById('noResults');
        const navArrows = document.querySelectorAll('.nav-arrow');
        const scrollContainer = document.querySelector('.scroll-container');
        
        // Simple search function
        function handleSearch() {
            const searchTerm = searchInput.value.toLowerCase().trim();
            let hasMatches = false;
            let firstMatch = null;
            
            // Reset all cards first
            eventCards.forEach(card => {
                card.style.border = '';
                card.style.borderRadius = '';
                card.style.padding = '';
                card.style.margin = '0 10px';
                card.style.opacity = '1';
            });
            
            // Hide no results message by default
            noResults.style.display = 'none';
            
            // Show navigation arrows by default
            navArrows.forEach(arrow => arrow.style.display = 'flex');
            
            // If search is empty, show all cards normally
            if (!searchTerm) {
                return;
            }
            
            // Check each card for matches
            eventCards.forEach((card) => {
                const title = card.querySelector('h3').textContent.toLowerCase();
                const isMatch = title.includes(searchTerm);
                
                if (isMatch) {
                    hasMatches = true;
                    if (!firstMatch) firstMatch = card;
                    
                    // Highlight matching card
                    card.style.border = '2px solid #3D74B6';
                    card.style.borderRadius = '8px';
                    card.style.padding = '10px';
                    card.style.margin = '0 10px';
                } else {
                    // Fade out non-matching cards slightly
                    card.style.opacity = '0.5';
                }
            });
            
            // Handle search results
            if (hasMatches && firstMatch) {
                // Scroll to first match
                firstMatch.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center',
                    inline: 'center'
                });
                
                // Keep navigation arrows visible
                navArrows.forEach(arrow => arrow.style.display = 'flex');
            } else if (searchTerm) {
                // Show no results message without scrolling
                noResults.style.display = 'block';
                // Keep navigation arrows visible
                navArrows.forEach(arrow => arrow.style.display = 'flex');
                // Don't scroll to the message to prevent page jumping
            }
        }
        
        // Event listeners
        searchInput.addEventListener('input', handleSearch);
        searchButton.addEventListener('click', handleSearch);
        
        // Handle clear button in search input (for browsers that support it)
        searchInput.addEventListener('search', function() {
            if (this.value === '') {
                handleSearch();
            }
        });
        
        // Initialize
        handleSearch();
    });
    </script>
    <script>
        // Simple carousel functionality for the event and gallery sections
        document.addEventListener('DOMContentLoaded', function() {
            // Handle navigation arrows
            const leftArrows = document.querySelectorAll('.nav-arrow.left');
            const rightArrows = document.querySelectorAll('.nav-arrow.right');
            
            leftArrows.forEach(arrow => {
                arrow.addEventListener('click', function() {
                    const container = this.nextElementSibling;
                    container.scrollBy({
                        left: -300,
                        behavior: 'smooth'
                    });
                });
            });
            
            rightArrows.forEach(arrow => {
                const container = arrow.previousElementSibling;
                arrow.addEventListener('click', function() {
                    container.scrollBy({
                        left: 300,
                        behavior: 'smooth'
                    });
                });
            });
            
            // Add hover effect to cards
            const cards = document.querySelectorAll('.event-card, .gallery-card, .article-card');
            cards.forEach(card => {
                card.style.transition = 'transform 0.3s, box-shadow 0.3s';
                
                card.addEventListener('mouseenter', function() {
                    this.style.boxShadow = '0 10px 20px rgba(0,0,0,0.2)';
                });
                
                card.addEventListener('mouseleave', function() {
                    this.style.boxShadow = '0 4px 8px rgba(0,0,0,0.1)';
                });
            });
        });
    </script>
    <?php include 'includes/footer.php'; ?> 
    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
    
    <!-- Custom Scripts -->
    <script src="assets/js/script.js"></script>
</body>
</html>
