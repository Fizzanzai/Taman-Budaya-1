<html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Navbar</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
<nav class="navbar-custom">
  <div class="navbar-container">
    <a href="index.php" class="navbar-logo">
      <img src="logoo.png" alt="Logo" class="logo-img">
      <span class="logo-text" style="font-family: 'Playfair Display', serif;">UPTD Taman Budaya Aceh</span>
    </a>
    <button class="navbar-toggle" id="navbarToggle" aria-label="Toggle navigation">
      <span class="bar"></span><span class="bar"></span><span class="bar"></span>
    </button>
    <ul class="navbar-menu" id="navbarMenu">
      <li><a href="beranda.php" class="nav-item<?php if($active=='beranda') echo ' active'; ?>">BERANDA</a></li>
      <li><a href="profil.php" class="nav-item<?php if($active=='profil') echo ' active'; ?>">PROFIL</a></li>
      <li><a href="informasi.php" class="nav-item<?php if($active=='informasi') echo ' active'; ?>">INFORMASI</a></li>
      <li><a href="acara.php" class="nav-item<?php if($active=='acara') echo ' active'; ?>">ACARA & KALENDER</a></li>
      <li><a href="kontak.php" class="nav-item<?php if($active=='kontak') echo ' active'; ?>">KONTAK</a></li>
    </ul>
  </div>
</nav>
<style>
body {
  background-color:rgb(231, 231, 231);
  margin: 0;
  padding: 0;
}

.navbar-custom {
  background: transparent;
  padding: 1.5rem 2rem;
  position: fixed;
  width: 100%;
  z-index: 1000;
  border: none;
  box-shadow: none;
  margin: 0;
  top: 20px;
  transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
}

.navbar-custom.scrolled {
  background: #ffffff;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
  top: 0;
  padding: 0 2rem;
}

.logo-text {
  font-size: 1.5rem;
  font-weight: bold;
  color: white;
  text-transform: uppercase;
  text-shadow: 5px 5px 5px rgba(0,0,0,0.5);
  transition: color 0.3s ease;
}

.navbar-custom.scrolled .logo-text {
  color: #000;
}

  transition: color 0.3s ease;
}

.navbar-custom.scrolled .logo-text {
  color: #000;
}

.navbar-custom.scrolled .navbar-container ul li a {
  color: #FF6B00;
  transition: color 0.3s ease;
}

.navbar-container {
  max-width: 1200px;
  margin: 0 auto;
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding-left: 0;
  border: none;
}

.navbar-logo {
  display: flex;
  align-items: center;
  text-decoration: none;
  color: white;
  margin-left: 0;
}

.logo-img {
  height: 40px;
  width: auto;
  margin-right: 1rem;
  margin-top: 0;
}

.logo-text {
  font-size: 1.5rem;
  font-weight: bold;
  color: white;
  text-transform: uppercase;
  text-shadow: 5px 5px 5px rgba(0,0,0,0.5);
  
}

.navbar-toggle {
  display: none;
  background: transparent;
  border: none;
  cursor: pointer;
  padding: 0.75rem;
  margin-right: 0;
  transition: all 0.3s ease;
  position: relative;
  z-index: 1;
  border-radius: 50%;
  width: 40px;
  height: 40px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.navbar-toggle:hover {
  background: rgba(255, 255, 255, 0.1);
  box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
  transform: scale(1.1);
  border: 2px solid rgba(255, 107, 0, 0.3);
}

.bar {
  display: block;
  width: 20px;
  height: 2px;
  background-color: #FF6B00;
  margin: 3px 0;
  transition: all 0.3s ease;
  position: relative;
  z-index: 1;
  border-radius: 2px;
}

.navbar-menu {
  display: flex;
  list-style: none;
  margin: 0;
  padding: 0;
  gap: 1.5rem;
  margin-right: 0;
}

.navbar-container ul li a {
  color: #FF6B00;
  text-decoration: none;
  font-size: 1.1rem;
  font-weight: 500;
  transition: all 0.3s ease;
  padding: 0.5rem 1rem;
  border-radius: 8px;
  margin: 0 0.5rem;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  font-family: 'Playfair Display', serif;
  position: relative;
  background: transparent;
  border: none;
  box-shadow: none;
}

.navbar-container ul li a:hover {
  color: #fff;
  background: #FF6B00;
  transform: translateY(-1px);
  position: relative;
  z-index: 1;
  text-decoration: none;
}

.navbar-container ul li a.active {
  color: #fff;
  background: #FF6B00;
  position: relative;
  z-index: 1;
  text-decoration: none;
}

@media (max-width: 768px) {
  .navbar-toggle {
    display: block;
  }

  .navbar-menu {
    display: none;
    position: absolute;
    top: 100%;
    left: 0;
    width: 100%;
    background: #2c3e50;
    padding: 1rem;
    flex-direction: column;
    gap: 1rem;
  }

  .navbar-menu.open {
    display: flex;
  }

  .navbar-toggle.open .bar:nth-child(1) {
    transform: rotate(45deg) translate(6px, 6px);
    background-color: white;
  }

  .navbar-toggle.open .bar:nth-child(2) {
    opacity: 0;
    background-color: white;
  }

  .navbar-toggle.open .bar:nth-child(3) {
    transform: rotate(-45deg) translate(6px, -6px);
    background-color: white;
  }
}
</style>
<script>
// Navbar scroll animation
let lastScroll = 0;
const navbar = document.querySelector('.navbar-custom');
const logoText = document.querySelector('.logo-text');

// Different scroll points for each page
const scrollPoints = {
  '/index.php': 300,     // Home page
  '/profile.php': 1,    // Profile page
  '/about.php': 10,     // About page
  '/contact.php': 10,   // Contact page
  '/events.php': 10,    // Events page
  '/gallery.php': 10,   // Gallery page
  '/news.php': 10,      // News page
  '/services.php': 10   // Services page
};

window.addEventListener('scroll', function() {
  const currentScroll = window.pageYOffset;
  const currentPage = window.location.pathname;
  const imageContainerHeight = scrollPoints[currentPage] || 600; // Adjust this value based on your image container height
  
  // Check if we're in the image container
  if (currentScroll <= imageContainerHeight) {
    navbar.style.background = 'transparent';
    navbar.style.boxShadow = 'none';
    navbar.style.top = '20px';
    logoText.style.color = 'white';
  } else {
    // Check if we're scrolling up or down
    if (currentScroll > lastScroll) {
      // Scrolling down
      navbar.style.background = '#ffffff';
      navbar.style.boxShadow = '0 4px 20px rgba(0, 0, 0, 0.05)';
      navbar.style.top = '0';
      logoText.style.color = '#000';
    } else {
      // Scrolling up
      navbar.style.background = 'transparent';
      navbar.style.boxShadow = 'none';
      navbar.style.top = '20px';
      logoText.style.color = 'white';
    }
  }
  
  lastScroll = currentScroll;
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function() {
  var toggle = document.getElementById('navbarToggle');
  var menu = document.getElementById('navbarMenu');
  toggle.onclick = function() {
    menu.classList.toggle('open');
    toggle.classList.toggle('open');
  };
});
</script>
