<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Acara - Taman Seni dan Budaya Provinsi Aceh</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #FF6B00;
            --secondary-color: #1a237e;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f8f9fa;
            color: #333;
        }
        
        .event-header {
            position: relative;
            height: 60vh;
            min-height: 400px;
            overflow: hidden;
        }
        
        .event-header img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: brightness(0.7);
        }
        
        .event-header-content {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 2rem;
            color: white;
            background: linear-gradient(transparent, rgba(0,0,0,0.8));
        }
        
        .event-title {
            font-family: 'Playfair Display', serif;
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }
        
        .event-meta {
            display: flex;
            gap: 2rem;
            margin-bottom: 1rem;
            font-size: 1.1rem;
        }
        
        .event-meta i {
            color: var(--primary-color);
            margin-right: 0.5rem;
        }
        
        .event-content {
            max-width: 1200px;
            margin: 3rem auto;
            padding: 0 2rem;
        }
        
        .event-description {
            font-size: 1.1rem;
            line-height: 1.8;
            margin-bottom: 2rem;
        }
        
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
            margin-top: 1rem;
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
        
        @media (max-width: 768px) {
            .event-title {
                font-size: 2rem;
            }
            
            .event-meta {
                flex-direction: column;
                gap: 0.5rem;
            }
            
            .event-header {
                height: 50vh;
            }
        }
    </style>
</head>
<body>
    <?php
    // Default event data
    $event = isset($_GET['event']) ? $_GET['event'] : 'pameran_seni_rupa';
    
    // Event data array
    $events = [
        'pameran_seni_rupa' => [
            'title' => 'Pameran Seni Rupa Kontemporer Aceh',
            'date' => '15 Juli 2025',
            'time' => '09:00 - 17:00 WIB',
            'location' => 'Galeri Utama Taman Budaya Aceh',
            'image' => 'uptdd.jpg',
            'description' => 'Pameran seni rupa kontemporer yang menampilkan karya-karya terbaik dari seniman-seniman Aceh. Acara ini akan menampilkan berbagai aliran seni modern dengan sentuhan kearifan lokal Aceh yang khas.',
            'schedule' => [
                '09:00 - 10:00 : Registrasi dan Pembukaan',
                '10:00 - 12:00 : Kunjungan Pameran',
                '12:00 - 13:00 : Istirahat',
                '13:00 - 15:00 : Diskusi Seni dengan Para Seniman',
                '15:00 - 17:00 : Workshop Singkat Seni Rupa'
            ]
        ],
        'festival_budaya_aceh' => [
            'title' => 'Festival Budaya Aceh 2025',
            'date' => '20-25 Juli 2025',
            'time' => '08:00 - 22:00 WIB',
            'location' => 'Halaman Taman Budaya Aceh',
            'image' => 'uptdd.jpg',
            'description' => 'Festival Budaya Aceh tahunan yang menampilkan kekayaan seni dan budaya Aceh. Acara ini akan menampilkan berbagai pertunjukan tradisional, pameran kerajinan tangan, kuliner khas, dan berbagai kegiatan interaktif untuk seluruh keluarga.',
            'schedule' => [
                '08:00 - 10:00 : Pawai Budaya Pembukaan',
                '10:00 - 12:00 : Workshop Seni dan Kerajinan Tradisional',
                '13:00 - 15:00 : Pertunjukan Tari Tradisional',
                '15:00 - 17:00 : Lomba Makan Kue Tradisional',
                '19:00 - 22:00 : Malam Puncak dengan Konser Musik Etnik'
            ]
        ],
        'pagelaran_tari' => [
            'title' => 'Pagelaran Tari Tradisional Aceh',
            'date' => '1 Agustus 2025',
            'time' => '19:00 - 22:00 WIB',
            'location' => 'Gedung Teater Taman Budaya Aceh',
            'image' => 'uptdd.jpg',
            'description' => 'Menyaksikan keindahan dan keanggunan tarian tradisional Aceh yang penuh makna dan filosofi. Acara ini menampilkan berbagai tarian khas Aceh seperti Tari Saman, Tari Seudati, Tari Rapa\'i Geleng, dan masih banyak lagi.',
            'schedule' => [
                '19:00 - 19:30 : Registrasi dan Pembukaan',
                '19:30 - 20:00 : Tari Saman oleh Sanggar Tari Aceh',
                '20:00 - 20:30 : Tari Seudati oleh Sanggar Seudati Aceh',
                '20:30 - 21:00 : Tari Rapa\'i Geleng',
                '21:00 - 21:30 : Kolaborasi Tari Nusantara',
                '21:30 - 22:00 : Penutupan dan Foto Bersama'
            ]
        ],
        'konser_musik_etnik' => [
            'title' => 'Konser Musik Etnik Nusantara',
            'date' => '10 Agustus 2025',
            'time' => '20:00 - 23:00 WIB',
            'location' => 'Panggung Terbuka Taman Budaya Aceh',
            'image' => 'uptdd.jpg',
            'description' => 'Malam spektakuler yang menampilkan kolaborasi musik etnik dari berbagai daerah di Nusantara. Menghadirkan musisi-musisi berbakat dengan alat musik tradisional yang dimainkan secara harmonis dengan sentuhan modern.',
            'schedule' => [
                '20:00 - 20:30 : Pembukaan dengan Tari Saman',
                '20:30 - 21:15 : Orkestra Rapa\'i Aceh',
                '21:15 - 22:00 : Kolaborasi Musik Tradisional Nusantara',
                '22:00 - 22:45 : Penampilan Spesial Bintang Tamu',
                '22:45 - 23:00 : Penutupan'
            ]
        ],
        'workshop_seni_rupa' => [
            'title' => 'Workshop Seni Rupa Kontemporer',
            'date' => '15-17 Agustus 2025',
            'time' => '09:00 - 15:00 WIB',
            'location' => 'Ruang Kreatif Taman Budaya Aceh',
            'image' => 'uptdd.jpg',
            'description' => 'Bergabunglah dalam workshop seni rupa selama 3 hari yang akan dipandu oleh seniman profesional. Peserta akan mempelajari berbagai teknik melukis kontemporer dengan sentuhan kearifan lokal Aceh.',
            'schedule' => [
                '09:00 - 12:00 : Sesi Pembelajaran dan Praktik',
                '12:00 - 13:00 : Istirahat Makan Siang',
                '13:00 - 15:00 : Lanjutan Praktik dan Penyelesaian Karya',
                'Hari ke-3 : Pameran Karya Peserta'
            ]
        ]
    ];

    // Get current event data or default to first event
    $currentEvent = isset($events[$event]) ? $events[$event] : $events['pameran_seni_rupa'];
    ?>

    <!-- Event Header with Image -->
    <header class="event-header">
        <img src="<?php echo htmlspecialchars($currentEvent['image']); ?>" alt="<?php echo htmlspecialchars($currentEvent['title']); ?>">
        <div class="event-header-content">
            <div class="container">
                <h1 class="event-title"><?php echo htmlspecialchars($currentEvent['title']); ?></h1>
                <div class="event-meta">
                    <span><i class="far fa-calendar-alt"></i> <?php echo htmlspecialchars($currentEvent['date']); ?></span>
                    <span><i class="far fa-clock"></i> <?php echo htmlspecialchars($currentEvent['time']); ?></span>
                    <span><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($currentEvent['location']); ?></span>
                </div>
            </div>
        </div>
    </header>

    <!-- Event Content -->
    <section class="event-content">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="event-description">
                        <p><?php echo nl2br(htmlspecialchars($currentEvent['description'])); ?></p>
                        
                        <p><strong>Susunan Acara:</strong></p>
                        <ul>
                            <?php foreach ($currentEvent['schedule'] as $item): ?>
                                <li><?php echo htmlspecialchars($item); ?></li>
                            <?php endforeach; ?>
                        </ul>
                        
                        <p>Tunggu apa lagi? Segera daftarkan diri Anda untuk mengikuti acara ini!</p>
                    </div>
                    
                    <a href="index.php#acara-terkini" class="back-button">
                        <i class="fas fa-arrow-left"></i> Kembali ke Daftar Acara
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
</body>
</html>
