<?php 
  $active_page = 'news';
  $page_title = 'News & Events — Ekiti Knowledge Zone';
  $meta_description = 'Stay updated with the latest news, press releases, and events from Ekiti Knowledge Zone — Africa\'s premier innovation and technology hub.';
  $extra_css = '
  <style>
    /* ===== NEWS & EVENTS PAGE STYLES ===== */

    .page-hero {
      position: relative;
      min-height: 50vh;
      display: flex;
      align-items: center;
      overflow: hidden;
      background: var(--bg-primary);
    }

    .page-hero .container {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 48px;
      align-items: center;
      position: relative;
      z-index: 1;
      padding-top: 100px;
      padding-bottom: 60px;
    }

    .page-hero-text h1 {
      font-size: clamp(2.4rem, 5vw, 3.8rem);
      font-weight: 800;
      line-height: 1.1;
      margin-bottom: 20px;
      color: var(--text-primary);
    }

    .page-hero-text .hero-play {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 48px;
      height: 48px;
      border-radius: 50%;
      border: 2px solid var(--border);
      color: var(--text-secondary);
      font-size: 20px;
      cursor: pointer;
      transition: all 0.3s ease;
      background: var(--glass-bg);
      margin-top: 12px;
    }

    .page-hero-text .hero-play:hover {
      border-color: var(--primary);
      color: var(--primary);
      transform: scale(1.1);
    }

    .page-hero-image {
      border-radius: var(--radius-lg);
      overflow: hidden;
    }

    .page-hero-image img {
      width: 100%;
      height: 350px;
      object-fit: cover;
      display: block;
    }

    /* News Grid */
    .news-section {
      padding: 72px 0;
    }

    .news-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 28px;
      margin-top: 48px;
    }

    .news-card {
      background: var(--glass-bg);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      border: 1px solid var(--border);
      border-radius: var(--radius-lg);
      overflow: hidden;
      transition: all 0.3s ease;
      text-decoration: none;
      display: block;
    }

    .news-card:hover {
      transform: translateY(-4px);
      border-color: var(--primary);
      box-shadow: 0 8px 32px rgba(0, 166, 81, 0.1);
    }

    .news-card-img {
      height: 200px;
      overflow: hidden;
    }

    .news-card-img img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.4s ease;
    }

    .news-card:hover .news-card-img img {
      transform: scale(1.05);
    }

    .news-card-body {
      padding: 24px;
    }

    .news-card-body h3 {
      font-family: "Space Grotesk", sans-serif;
      font-size: 17px;
      font-weight: 700;
      color: var(--text-primary);
      margin-bottom: 16px;
      line-height: 1.4;
    }

    .news-card-body .arrow {
      color: var(--text-secondary);
      font-size: 18px;
      transition: color 0.3s, transform 0.3s;
    }

    .news-card:hover .arrow {
      color: var(--primary);
      transform: translateX(4px);
    }

    /* CTA */
    .news-cta {
      padding: 72px 0;
      text-align: center;
    }

    .cta-box {
      background: linear-gradient(135deg, rgba(0,166,81,0.12), rgba(232,118,42,0.12));
      border: 1px solid var(--primary);
      border-radius: var(--radius-lg);
      padding: 56px 40px;
      max-width: 700px;
      margin: 0 auto;
    }

    .cta-box h2 {
      font-family: "Space Grotesk", sans-serif;
      font-size: 28px;
      font-weight: 700;
      color: var(--text-primary);
      margin-bottom: 24px;
    }

    @media (max-width: 768px) {
      .page-hero .container { grid-template-columns: 1fr; }
      .news-grid { grid-template-columns: 1fr; }
    }
  </style>';
  include 'include/header.php'; 
?>

  <!-- Page Hero -->
  <section class="page-hero">
    <div class="container">
      <div class="page-hero-text">
        <h1>News and<br>Events</h1>
        <a href="#news" class="hero-play" aria-label="Scroll down">
          <i class="ph ph-arrow-down"></i>
        </a>
      </div>
      <div class="page-hero-image">
        <img src="images/neon-arrows.png" alt="Neon arrows">
      </div>
    </div>
  </section>

  <!-- News Grid -->
  <section class="news-section" id="news">
    <div class="container">
      <div style="text-align:center; margin-bottom: 8px;">
        <img src="images/favicon-Ekiti-state-knowledge-zone-trans-2024.png" alt="EKZ" style="width:56px;height:56px;">
      </div>

      <div class="news-grid">
        <a href="news-detail?id=1" class="news-card fade-in">
          <div class="news-card-img">
            <img src="images/ekz-aerial-view.png" alt="EKZ transformation">
          </div>
          <div class="news-card-body">
            <h3>Ekiti Knowledge Zone Set to Transform with $80 Million AfDB Investment</h3>
            <span class="arrow">→</span>
          </div>
        </a>

        <a href="news-detail?id=2" class="news-card fade-in">
          <div class="news-card-img">
            <img src="images/dollar-sign-neon.png" alt="$80 Million boost">
          </div>
          <div class="news-card-body">
            <h3>$80 Million Boost for Ekiti Knowledge Zone Development</h3>
            <span class="arrow">→</span>
          </div>
        </a>

        <a href="news-detail?id=3" class="news-card fade-in">
          <div class="news-card-img">
            <img src="images/free-trade-stamp.png" alt="Free Trade Zone status">
          </div>
          <div class="news-card-body">
            <h3>Free Trade Zone Status Granted to Ekiti Knowledge Zone</h3>
            <span class="arrow">→</span>
          </div>
        </a>

        <a href="news-detail?id=4" class="news-card fade-in">
          <div class="news-card-img">
            <img src="images/neon-arrows.png" alt="Economic landscape">
          </div>
          <div class="news-card-body">
            <h3>Ekiti Knowledge Zone Project: Transforming Nigeria's Economic Landscape</h3>
            <span class="arrow">→</span>
          </div>
        </a>
      </div>
    </div>
  </section>

  <!-- CTA -->
  <section class="news-cta">
    <div class="container">
      <div class="cta-box fade-in">
        <h2>Interested in learning more about EKZ?</h2>
        <a href="#" class="btn btn-primary"><i class="ph ph-envelope"></i> Contact Us</a>
      </div>
    </div>
  </section>

<?php 
  include 'include/footer.php'; 
?>
</body>
</html>
