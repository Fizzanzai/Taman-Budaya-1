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
        .calendar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.8rem;
            padding: 0 0.5rem;
        }
        
        .calendar-title {
            font-size: 1.8rem;
            font-weight: 700;
            color: #1a237e;
            margin: 0;
            letter-spacing: -0.5px;
        }
        
        .view-all {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 500;
        }
        
        /* Gallery Cards */
        .calendar-nav button {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            border: none;
            background: #f0f2f5;
            color: #1a237e;
            font-size: 1.3rem;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }
        
        .calendar-nav button:hover {
            background: #e3e6ea;
            transform: scale(1.05);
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
        
        .event-badge {
            font-size: 0.7rem;
            padding: 0.15rem 0.3rem;
            margin-bottom: 0.15rem;
            border-radius: 2px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            background: #f0f7ff;
            color: #1a73e8;
            transition: all 0.2s ease;
            line-height: 1.1;
        }
        
        .event-badge:hover {
            background: #e1f0ff;
            transform: translateX(2px);
        }
        
        .calendar-days {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
        }
        
        .date-number {
            font-weight: 600;
            margin-bottom: 0.5rem;
            font-size: 1rem;
            color: #1a237e;
            display: inline-block;
            width: 30px;
            height: 30px;
            line-height: 30px;
            border-radius: 50%;
            text-align: center;
        }
        
        .today .date-number {
            background: var(--secondary-color);
            color: white;
        }
        
        .calendar-day {
            font-weight: 500;
            color: #1a237e;
            font-size: 1rem;
        }
        
        .calendar-dates {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 0.2rem;
            min-height: 6 * 42px;
        }
        
        .calendar-day {
            padding: 0.5rem;
            min-height: auto;
            border: none !important;
            transition: all 0.2s ease;
            position: relative;
            text-align: center;
        }
        
        .calendar-date {
            border: none;
            font-size: 1.02rem;
            color: #333;
            transition: background 0.2s, color 0.2s;
            position: relative;
            outline: none;
        }
    </style>
</head>
<body>
        <?php include 'includes/navbar2.php'; ?> 
        <?php include 'includes/popup-lomba.php'; ?>  

<!-- Kalender Acara Section -->
<div class="container my-5" id="kalender-acara">
    <?php
    // Contoh data acara (bisa diganti dari database)
    $events = [
        [
            'title' => 'Pameran Seni Rupa',
            'date' => '2025-07-12',
            'time' => '09:00 - 17:00',
            'location' => 'Galeri Utama',
            'desc' => 'Pameran karya seni rupa dari seniman Aceh.'
        ],
        [
            'title' => 'Pertunjukan Tari Tradisional',
            'date' => '2025-07-14',
            'time' => '19:00 - 21:00',
            'location' => 'Teater Terbuka',
            'desc' => 'Tari Saman dan tari tradisi lainnya.'
        ],
        [
            'title' => 'Diskusi Budaya',
            'date' => '2025-07-20',
            'time' => '10:00 - 12:00',
            'location' => 'Aula',
            'desc' => 'Diskusi pengembangan budaya Aceh.'
        ],
        [
            'title' => 'Pentas Musik',
            'date' => '2025-07-27',
            'time' => '20:00 - 22:00',
            'location' => 'Panggung Utama',
            'desc' => 'Penampilan musik kontemporer dan tradisional.'
        ],
    ];
    ?>
    <div class="pt-5">
    <h2 class="text-center mb-4" style="color: #FF6B00;">Kalender Acara</h2>
    <div id="calendar" class="mb-4"></div>
    <div id="event-of-day" class="mb-4"></div>
    <h4 class="fw-bold mt-5 mb-3 pt-3" style="color: #FF6B00;">Daftar Acara Bulan Ini</h4>
    <div id="event-list">
        <?php
        $currentMonth = date('Y-m');
        $hasEvent = false;
        foreach ($events as $event) {
            if (strpos($event['date'], $currentMonth) === 0) {
                $hasEvent = true;
                echo '<div class="card mb-3 shadow-sm border-0" style="border-radius: 1rem;">';
                echo '<div class="card-body">';
                echo '<h5 class="card-title mb-1" style="color: var(--secondary-color);">' . htmlspecialchars($event['title']) . '</h5>';
                echo '<div class="mb-2 text-muted" style="font-size: 0.97rem;">' . date('d M Y', strtotime($event['date'])) . ' | ' . htmlspecialchars($event['time']) . ' | ' . htmlspecialchars($event['location']) . '</div>';
                echo '<p class="card-text mb-0" style="font-size: 1.05rem;">' . htmlspecialchars($event['desc']) . '</p>';
                echo '</div>';
                echo '</div>';
            }
        }
        if (!$hasEvent) {
            echo '<div class="alert alert-info">Belum ada acara bulan ini.</div>';
        }
        ?>
    </div>
</div>
</div>

<!-- Kalender & Event JS + CSS -->
<style>
    #calendar {
        max-width: 800px;
        width: 90%;
        margin: 0 auto 10rem auto;
        background: #fff;
        border-radius: 1rem;
        box-shadow: 0 4px 20px rgba(26,35,126,0.1);
        padding: 2rem 1.5rem;
    }
    .calendar-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
    }
    .calendar-header button {
        border: none;
        background: var(--secondary-color);
        color: #fff;
        font-weight: bold;
        border-radius: 50%;
        width: 34px;
        height: 34px;
        font-size: 1.2rem;
        transition: background 0.2s;
    }
    .calendar-header button:hover {
        background: #ff9800;
    }
    .calendar-header span {
        font-size: 1.25rem;
        font-weight: 700;
        letter-spacing: 1px;
    }
    .calendar-days {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 0.2rem;
        text-align: center;
        margin-bottom: 0.5rem;
        font-size: 1.07rem;
    }
    .calendar-day {
        font-weight: 500;
        color: #1a237e;
        font-size: 1rem;
        padding: 0.5rem 0;
        border: none !important;
    }
    .calendar-day.sunday {
        color: #e53935;
    }
    .calendar-dates {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 0.2rem;
        min-height: 6 * 42px;
    }
    .calendar-date {
        padding: 0.5rem 0;
        border-radius: 50%;
        cursor: pointer;
        background: none;
        border: none;
        font-size: 1.25rem;
        color: #333;
        transition: background 0.2s, color 0.2s;
        position: relative;
        outline: none;
        margin: 0 auto;
        width: 44px;
        height: 44px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .calendar-date.other-month {
        color: #bbb;
        background: none;
        font-weight: 400;
    }
    .calendar-date.sunday {
        color: #e53935;
    }
    .calendar-date.today {
        background: #fff3e0;
        color: var(--secondary-color);
        border: 1.5px solid var(--secondary-color);
        font-weight: bold;
    }
    .calendar-date.selected {
        background: var(--primary-color);
        color: #fff;
        font-weight: bold;
        border: 2px solid var(--secondary-color);
    }
    .calendar-date.has-event::after {
        content: '';
        display: block;
        margin: 0 auto;
        margin-top: 2px;
        width: 7px;
        height: 7px;
        background: var(--secondary-color);
        border-radius: 50%;
    }
    #event-of-day {
        min-height: 50px;
        text-align: center;
    }
    #event-of-day .event-detail {
        background: #f8f9fa;
        border-radius: 1rem;
        padding: 1rem 1.3rem;
        margin: 0.5rem auto 0 auto;
        max-width: 410px;
        box-shadow: 0 2px 8px rgba(26,35,126,0.05);
    }
    #event-of-day .event-title {
        color: var(--secondary-color);
        font-weight: bold;
        font-size: 1.1rem;
    }
    #event-of-day .event-meta {
        color: #888;
        font-size: 0.97rem;
        margin-bottom: 0.3rem;
    }
</style>
<script>
    // Data acara dari PHP ke JS
    const events = <?php echo json_encode($events); ?>;
    function getEventsByDate(dateStr) {
        return events.filter(ev => ev.date === dateStr);
    }
    let today = new Date();
    let currentMonth = today.getMonth();
    let currentYear = today.getFullYear();
    let selectedDate = today.toISOString().split('T')[0];
    renderCalendar();
    function renderCalendar() {
        const calendar = document.getElementById('calendar');
        const monthNames = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        let firstDay = new Date(currentYear, currentMonth, 1).getDay(); // 0=Min, 1=Sen, ...
        let daysInMonth = new Date(currentYear, currentMonth + 1, 0).getDate();
        let daysInPrevMonth = new Date(currentYear, currentMonth, 0).getDate();
        let html = '';
        html += `<div class='calendar-header'>
            <button onclick='changeMonth(-1)'>&lt;</button>
            <span>${monthNames[currentMonth]} ${currentYear}</span>
            <button onclick='changeMonth(1)'>&gt;</button>
        </div>`;
        html += `<div class='calendar-days'>`;
        ['Min','Sen','Sel','Rab','Kam','Jum','Sab'].forEach((d,i)=>{
            html += `<div class='calendar-day${i==0?" sunday":""}'>${d}</div>`;
        });
        html += `</div><div class='calendar-dates'>`;
        // Tanggal dari bulan sebelumnya
        let prevMonthDaysToShow = firstDay === 0 ? 0 : firstDay; // 0=Min, jadi kalau Min, tidak perlu prev month
        for (let i = 0; i < prevMonthDaysToShow; i++) {
            let dateNum = daysInPrevMonth - prevMonthDaysToShow + i + 1;
            let prevMonth = currentMonth === 0 ? 11 : currentMonth-1;
            let prevYear = currentMonth === 0 ? currentYear-1 : currentYear;
            let dateStr = `${prevYear}-${String(prevMonth+1).padStart(2,'0')}-${String(dateNum).padStart(2,'0')}`;
            let classes = 'calendar-date other-month';
            if ((i)%7==0) classes += ' sunday';
            if (events.some(ev => ev.date === dateStr)) classes += ' has-event';
            html += `<button class='${classes}' tabindex='-1' disabled>${dateNum}</button>`;
        }
        // Tanggal bulan ini
        for (let d = 1; d <= daysInMonth; d++) {
            let dateStr = `${currentYear}-${String(currentMonth+1).padStart(2,'0')}-${String(d).padStart(2,'0')}`;
            let dateObj = new Date(currentYear, currentMonth, d);
            let isSunday = dateObj.getDay() == 0;
            let hasEvent = events.some(ev => ev.date === dateStr);
            let isToday = dateStr === (new Date()).toISOString().split('T')[0];
            let isSelected = dateStr === selectedDate;
            let classes = 'calendar-date';
            if (isSunday) classes += ' sunday';
            if (hasEvent) classes += ' has-event';
            if (isToday) classes += ' today';
            if (isSelected) classes += ' selected';
            html += `<button class='${classes}' onclick='selectDate("${dateStr}")'>${d}</button>`;
        }
        // Tanggal bulan berikutnya
        let totalCells = prevMonthDaysToShow + daysInMonth;
        let nextDays = 42 - totalCells;
        let nextMonth = currentMonth === 11 ? 0 : currentMonth+1;
        let nextYear = currentMonth === 11 ? currentYear+1 : currentYear;
        for (let i = 1; i <= nextDays; i++) {
            let dateStr = `${nextYear}-${String(nextMonth+1).padStart(2,'0')}-${String(i).padStart(2,'0')}`;
            let classes = 'calendar-date other-month';
            if ((totalCells+i-1)%7==0) classes += ' sunday';
            if (events.some(ev => ev.date === dateStr)) classes += ' has-event';
            html += `<button class='${classes}' tabindex='-1' disabled>${i}</button>`;
        }
        html += `</div>`;
        calendar.innerHTML = html;
        renderEventsOfDay(selectedDate);
    }
    function changeMonth(diff) {
        currentMonth += diff;
        if (currentMonth < 0) {
            currentMonth = 11;
            currentYear--;
        }
        if (currentMonth > 11) {
            currentMonth = 0;
            currentYear++;
        }
        selectedDate = `${currentYear}-${String(currentMonth+1).padStart(2,'0')}-01`;
        renderCalendar();
    }
    function selectDate(dateStr) {
        selectedDate = dateStr;
        renderCalendar();
    }
    function renderEventsOfDay(dateStr) {
        const container = document.getElementById('event-of-day');
        const eventsToday = getEventsByDate(dateStr);
        if (eventsToday.length === 0) {
            container.innerHTML = '<div class="alert alert-light border">Tidak ada acara pada tanggal ini.</div>';
        } else {
            let html = '';
            eventsToday.forEach(ev => {
                html += `<div class='event-detail mb-2'>
                    <div class='event-title'>${ev.title}</div>
                    <div class='event-meta'>${new Date(ev.date).toLocaleDateString('id-ID', { day:'2-digit', month:'short', year:'numeric'})} | ${ev.time} | ${ev.location}</div>
                    <div class='event-desc'>${ev.desc}</div>
                </div>`;
            });
            container.innerHTML = html;
        }
    }
</script>

    <style>
        body { 
            padding-top: 120px; /* Increased from 80px to 120px for more space below navbar */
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
        <?php include 'includes/footer.php'; ?> 
</html>