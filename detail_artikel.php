<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Artikel - Taman Seni dan Budaya Provinsi Aceh</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #FF6B00;
            --secondary-color: #1a237e;
            --text-color: #333;
            --light-gray: #f8f9fa;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #fff;
            color: var(--text-color);
            line-height: 1.7;
        }
        
        .article-hero {
            position: relative;
            height: 70vh;
            min-height: 500px;
            overflow: hidden;
            margin-bottom: 3rem;
        }
        
        .article-hero img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: brightness(0.7);
        }
        
        .hero-content {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 3rem 0;
            color: white;
            background: linear-gradient(transparent, rgba(0,0,0,0.8));
        }
        
        .article-title {
            font-family: 'Playfair Display', serif;
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            line-height: 1.2;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }
        
        .article-meta {
            display: flex;
            gap: 1.5rem;
            margin-bottom: 1.5rem;
            font-size: 1rem;
            opacity: 0.9;
        }
        
        .article-meta i {
            color: var(--primary-color);
            margin-right: 0.5rem;
        }
        
        .article-container {
            max-width: 1140px;
            margin: -5rem auto 5rem;
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            position: relative;
            padding: 3rem;
        }
        
        .article-content {
            font-size: 1.1rem;
            line-height: 1.9;
            color: #444;
        }
        
        .article-content p {
            margin-bottom: 1.5rem;
        }
        
        .article-content h2, 
        .article-content h3, 
        .article-content h4 {
            font-family: 'Playfair Display', serif;
            color: var(--secondary-color);
            margin: 2.5rem 0 1.5rem;
        }
        
        .article-content img {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            margin: 2rem 0;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .article-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin: 2rem 0;
        }
        
        .tag {
            background-color: var(--light-gray);
            color: var(--secondary-color);
            padding: 0.3rem 1rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
        }
        
        .share-buttons {
            display: flex;
            gap: 1rem;
            margin: 2rem 0;
        }
        
        .share-button {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-decoration: none;
            transition: transform 0.3s ease;
        }
        
        .share-button:hover {
            transform: translateY(-3px);
        }
        
        .facebook { background-color: #3b5998; }
        .twitter { background-color: #1da1f2; }
        .whatsapp { background-color: #25d366; }
        
        .back-button {
            display: inline-flex;
            align-items: center;
            background-color: var(--primary-color);
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            margin-top: 2rem;
            border: none;
            cursor: pointer;
        }
        
        .back-button:hover {
            background-color: #e05e00;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 107, 0, 0.3);
            color: white;
        }
        
        .back-button i {
            margin-right: 0.5rem;
        }
        
        .author-card {
            background: var(--light-gray);
            border-radius: 10px;
            padding: 2rem;
            margin: 3rem 0;
            display: flex;
            align-items: center;
            gap: 2rem;
        }
        
        .author-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid white;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }
        
        .author-info h4 {
            margin: 0 0 0.5rem;
            font-family: 'Playfair Display', serif;
            color: var(--secondary-color);
        }
        
        .author-bio {
            color: #666;
            font-size: 0.95rem;
            margin-bottom: 0;
        }
        
        @media (max-width: 992px) {
            .article-container {
                margin: 0 auto 3rem;
                border-radius: 0;
            }
            
            .article-title {
                font-size: 2.5rem;
            }
            
            .article-hero {
                height: 50vh;
            }
            
            .author-card {
                flex-direction: column;
                text-align: center;
            }
        }
        
        @media (max-width: 768px) {
            .article-container {
                padding: 2rem 1.5rem;
            }
            
            .article-title {
                font-size: 2rem;
            }
            
            .article-meta {
                flex-direction: column;
                gap: 0.5rem;
            }
        }
    </style>
</head>
<body>
    <?php
    // Default article data
    $article = isset($_GET['article']) ? $_GET['article'] : 'sejarah_budaya_aceh';
    
    // Article data array
    $articles = [
        'sejarah_budaya_aceh' => [
            'title' => 'Mengenal Lebih Dalam Sejarah dan Budaya Aceh yang Kaya',
            'date' => '10 Juli 2025 14:30:00',
            'author' => 'Dr. Teuku Malik',
            'author_avatar' => 'https://randomuser.me/api/portraits/men/32.jpg',
            'author_bio' => 'Sejarawan dan Budayawan Aceh, Dosen Fakultas Ilmu Budaya Universitas Syiah Kuala',
            'category' => 'Budaya',
            'read_time' => '8 min read',
            'image' => 'uptdd.jpg',
            'content' => '<p>Aceh, yang terletak di ujung barat Indonesia, memiliki warisan budaya yang kaya dan sejarah yang panjang. Sebagai pintu gerbang masuknya Islam ke Nusantara, Aceh memegang peranan penting dalam penyebaran agama Islam di Asia Tenggara.</p>
            
            <h3>Masa Kejayaan Kesultanan Aceh</h3>
            <p>Kesultanan Aceh Darussalam mencapai puncak kejayaannya pada abad ke-17 di bawah kepemimpinan Sultan Iskandar Muda. Pada masa ini, Aceh menjadi pusat perdagangan dan pendidikan Islam yang penting di kawasan ini.</p>
            
            <img src="uptdd.jpg" alt="Peninggalan Sejarah Aceh" class="img-fluid">
            
            <h3>Warisan Budaya Tak Benda</h3>
            <p>Aceh memiliki berbagai warisan budaya tak benda yang diakui UNESCO, antara lain:</p>
            <ul>
                <li>Tari Saman - Warisan Budaya Takbenda UNESCO</li>
                <li>Rencong - Senjata Tradisional Aceh</li>
                <li>Kopiah Riman - Penutup Kepala Tradisional</li>
                <li>Rapa&apos;i Geleng - Seni Musik Tradisional</li>
            </ul>
            
            <p>Kekayaan budaya Aceh tidak hanya terlihat dari peninggalan fisik, tetapi juga dari tradisi lisan, ritual, dan pengetahuan tradisional yang terus dilestarikan hingga saat ini.</p>',
            'tags' => ['Sejarah', 'Budaya', 'Warisan', 'Aceh']
        ],
        // Add more articles as needed
    ];
    
    $currentArticle = isset($articles[$article]) ? $articles[$article] : $articles['sejarah_budaya_aceh'];
    ?>
    
    <!-- Hero Section -->
    <section class="article-hero">
        <img src="<?php echo htmlspecialchars($currentArticle['image']); ?>" alt="<?php echo htmlspecialchars($currentArticle['title']); ?>">
        <div class="hero-content">
            <div class="container">
                <h1 class="article-title"><?php echo htmlspecialchars($currentArticle['title']); ?></h1>
                <div class="article-meta">
                    <span><i class="far fa-calendar-alt"></i> <?php echo htmlspecialchars($currentArticle['date']); ?></span>
                    <span><i class="far fa-user"></i> <?php echo htmlspecialchars($currentArticle['author']); ?></span>
                    <span><i class="far fa-clock"></i> <?php echo date('H:i', strtotime($currentArticle['date'])); ?> WIB</span>
                    <span><i class="fas fa-tag"></i> <?php echo htmlspecialchars($currentArticle['category']); ?></span>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Article Content -->
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="article-container">
                    <div class="article-content">
                        <?php echo $currentArticle['content']; ?>
                        
                        <!-- Tags -->
                        <div class="article-tags">
                            <?php foreach ($currentArticle['tags'] as $tag): ?>
                                <span class="tag">#<?php echo htmlspecialchars($tag); ?></span>
                            <?php endforeach; ?>
                        </div>
                        
                        <!-- Back Button -->
                        <a href="index.php#artikel" class="back-button">
                            <i class="fas fa-arrow-left"></i> Kembali ke Daftar Artikel
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
    
    <script>
        // Add smooth scrolling to all links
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
