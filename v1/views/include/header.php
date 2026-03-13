<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo isset($page_title) ? $page_title : "Ekiti Knowledge Zone — Africa's Premier Innovation & Technology Hub"; ?></title>
  <meta name="description" content="<?php echo isset($meta_description) ? $meta_description : "Ekiti Knowledge Zone (EKZ) is a transformative technology and innovation hub in Ekiti State, Nigeria. Discover opportunities for businesses, investors, and the community."; ?>">
  <meta name="keywords" content="Ekiti Knowledge Zone, EKZ, Nigeria technology hub, innovation, Africa tech, Ekiti State">
  <link rel="stylesheet" href="styles.css">
  <link rel="icon" type="image/png" href="images/favicon-Ekiti-state-knowledge-zone-trans-2024.png">
  <!-- Phosphor Icons -->
  <link rel="stylesheet" href="https://unpkg.com/@phosphor-icons/web@2.0.3/src/regular/style.css">
  <?php if (isset($extra_css)) echo $extra_css; ?>
</head>
<body class="<?php echo isset($body_class) ? $body_class : ""; ?>">

  <!-- Background Particles -->
  <div class="bg-particles">
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
  </div>

  <!-- Navigation -->
  <nav class="navbar" id="navbar">
    <div class="container">
      <a href="home" class="nav-logo">
      <img src="images/favicon-Ekiti-state-knowledge-zone-trans-2024.png" alt="EKZ Logo" class="logo-img">
        <div class="logo-text">
          <span class="brand">Ekiti Knowledge Zone</span>
          <span class="tagline">Innovation Hub</span>
        </div>
      </a>

      <div class="nav-right">
        <div class="nav-links" id="navLinks">
          <a href="home" class="<?php echo ($active_page == 'home') ? 'active' : ''; ?>">Home</a>
          <a href="about" class="<?php echo ($active_page == 'about') ? 'active' : ''; ?>">About Us</a>
          <a href="tenant-opportunity" class="<?php echo ($active_page == 'opportunities') ? 'active' : ''; ?>">Opportunities</a>
          <a href="community-hub" class="<?php echo ($active_page == 'community') ? 'active' : ''; ?>">Community Hub</a>
          <a href="news" class="<?php echo ($active_page == 'news') ? 'active' : ''; ?>">News & Events</a>
          <a href="contact" class="nav-cta <?php echo ($active_page == 'contact') ? 'active' : ''; ?>">Get Involved</a>
          <div class="sidebar-socials">
            <a href="#" aria-label="Facebook"><i class="ph ph-facebook-logo"></i></a>
            <a href="#" aria-label="Instagram"><i class="ph ph-instagram-logo"></i></a>
            <a href="#" aria-label="LinkedIn"><i class="ph ph-linkedin-logo"></i></a>
          </div>
        </div>
        <!-- Theme Toggle -->
        <button class="search-btn" id="searchBtn" aria-label="Search"><i class="ph ph-magnifying-glass"></i></button>
        <button class="theme-toggle" id="themeToggle" aria-label="Toggle theme">
          <i class="ph ph-moon icon-moon"></i>
          <i class="ph ph-sun icon-sun"></i>
        </button>

        <div class="nav-toggle" id="navToggle" aria-label="Toggle navigation">
          <span></span>
          <span></span>
          <span></span>
        </div>
      </div>
    </div>
  </nav>
  <div class="nav-overlay" id="navOverlay"></div>

  <!-- Search Overlay -->
  <div class="search-overlay" id="searchOverlay">
    <div class="search-container">
      <button class="close-search" id="closeSearch"><i class="ph ph-x"></i></button>
      <form class="search-form">
        <input type="text" placeholder="Search for opportunities, news, or hub info..." id="searchInput">
      </form>
    </div>
  </div>
