<?php 
  $active_page = 'news';
  $page_title = 'News Detail — Ekiti Knowledge Zone';
  $meta_description = 'Read the full article about Ekiti Knowledge Zone\'s latest developments, partnerships, and tech hub milestones.';
  $extra_css = '
  <style>
    /* ===== NEWS DETAIL PAGE STYLES ===== */

    .detail-hero {
      position: relative;
      min-height: 60vh;
      display: flex;
      align-items: center;
      overflow: hidden;
      background: var(--bg-primary);
    }

    .detail-hero .container {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 48px;
      align-items: center;
      position: relative;
      z-index: 1;
      padding-top: 100px;
      padding-bottom: 60px;
    }

    .detail-hero-content {
      position: relative;
      z-index: 2;
    }

    .detail-badge {
      display: inline-block;
      padding: 6px 16px;
      background: rgba(255,255,255,0.1);
      border: 1px solid rgba(255,255,255,0.2);
      border-radius: var(--radius-xl);
      color: #fff;
      font-size: 14px;
      font-weight: 600;
      letter-spacing: 1px;
      margin-bottom: 20px;
      text-transform: uppercase;
    }

    .detail-hero-content h1 {
      font-size: clamp(2rem, 4vw, 3.2rem);
      font-weight: 800;
      line-height: 1.2;
      margin-bottom: 24px;
      color: var(--text-primary);
    }
    
    .detail-hero-content h1 span {
      background: linear-gradient(135deg, var(--primary), var(--accent));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    .detail-hero-content .hero-play {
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
    }

    .detail-hero-content .hero-play:hover {
      border-color: var(--primary);
      color: var(--primary);
      transform: scale(1.1);
    }

    .detail-hero-bg {
      position: relative;
      border-radius: var(--radius-lg);
      overflow: hidden;
    }

    .detail-hero-bg img {
      width: 100%;
      height: 400px;
      object-fit: cover;
      display: block;
    }

    /* Article Content */
    .article-section {
      padding: 72px 0;
    }

    .article-grid {
      display: grid;
      grid-template-columns: 320px 1fr;
      gap: 60px;
      align-items: start;
    }

    .article-sidebar {
      position: sticky;
      top: 100px;
    }

    .article-date {
      font-family: "Space Grotesk", sans-serif;
      font-size: 20px;
      font-weight: 700;
      color: var(--text-primary);
      margin-bottom: 24px;
      padding-bottom: 16px;
      border-bottom: 2px solid var(--border);
    }

    .sidebar-img {
      border-radius: var(--radius-md);
      overflow: hidden;
      margin-bottom: 24px;
    }

    .sidebar-img img {
      width: 100%;
      height: 200px;
      object-fit: cover;
      display: block;
    }

    .article-content {
      color: var(--text-secondary);
      font-size: 16px;
      line-height: 1.8;
    }

    .article-content p {
      margin-bottom: 24px;
    }

    .article-main-image {
      margin: 32px 0;
      border-radius: var(--radius-lg);
      overflow: hidden;
      border: 1px solid var(--border);
      background: #fff;
    }

    .article-main-image img {
      width: 100%;
      height: auto;
      display: block;
    }

    .article-content h2 {
      font-family: "Space Grotesk", sans-serif;
      font-size: 24px;
      font-weight: 700;
      color: var(--text-primary);
      margin: 40px 0 20px;
    }

    .article-source {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-top: 48px;
      padding-top: 24px;
      border-top: 1px solid var(--border);
    }

    .source-info {
      display: flex;
      align-items: center;
      gap: 12px;
      font-weight: 600;
      color: var(--text-primary);
    }

    .source-info img {
      width: 32px;
      height: 32px;
      border-radius: 50%;
    }

    .share-icon {
      color: var(--text-secondary);
      font-size: 20px;
      cursor: pointer;
      transition: color 0.3s;
    }

    .share-icon:hover {
      color: var(--primary);
    }

    .back-btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 48px;
      height: 48px;
      border-radius: 50%;
      border: 1px solid var(--border);
      color: var(--text-primary);
      font-size: 20px;
      background: transparent;
      cursor: pointer;
      transition: all 0.3s ease;
      margin-bottom: 32px;
    }

    .back-btn:hover {
      background: var(--glass-bg);
      border-color: var(--text-secondary);
    }

    @media (max-width: 992px) {
      .article-grid {
        grid-template-columns: 1fr;
      }
      .article-sidebar {
        position: static;
        order: 2;
      }
      .article-content {
        order: 1;
      }
      .page-hero .container {
        grid-template-columns: 1fr;
      }
    }
  </style>';
  include 'include/header.php'; 
?>

  <!-- Detail Hero -->
  <section class="detail-hero">
    <div class="container">
      <div class="detail-hero-content fade-in">
        <div class="detail-badge">NEWS</div>
        <h1>Ekiti Knowledge Zone Set to Transform with <span>$80 Million AfDB Investment</span></h1>
        <a href="#article" class="hero-play" aria-label="Scroll down">
          <i class="ph ph-arrow-down"></i>
        </a>
      </div>
      <div class="detail-hero-bg fade-in">
        <img src="images/neon-arrows.png" alt="Neon arrows background">
      </div>
    </div>
  </section>

  <!-- Article Section -->
  <section class="article-section" id="article">
    <div class="container">
      <a href="news" class="back-btn" aria-label="Go back">
        <i class="ph ph-arrow-left"></i>
      </a>
      
      <div class="article-grid">
        <div class="article-sidebar fade-in">
          <div class="article-date">November 28, 2023</div>
          <div class="sidebar-img">
            <img src="images/ekz-aerial-view.png" alt="EKZ Aerial view">
          </div>
          <div class="sidebar-img">
            <img src="images/ekz-aerial-view.png" alt="EKZ Infrastructure" style="opacity: 0.8;">
          </div>
        </div>
        
        <div class="article-content fade-in">
          <p>The Ekiti Knowledge Zone (EKZ) is set to transform into West Africa's premier tech hub following an $80 million investment from the African Development Bank (AfDB). The project will drive innovation, attract international tech companies, and create thousands of jobs, focusing on youth and women. Spanning a 209-hectare site, the EKZ will serve as a beacon of growth for the region.</p>

          <div class="article-main-image">
            <div style="background:#0F8943; padding: 20px 40px; display:flex; align-items:center; gap:20px; color:white;">
              <img src="images/favicon-Ekiti-state-knowledge-zone-trans-2024.png" alt="EKSG Logo" style="width:60px;height:60px;background:white;border-radius:50%;padding:4px;">
              <h2 style="margin:0; font-size:36px; padding-left:20px; border-left:2px solid rgba(255,255,255,0.3); color:white;">EKSG PRESS RELEASE</h2>
            </div>
          </div>

          <h2>African Development Bank Approves $80 Million Loan For Ekiti State Knowledge Zone Development</h2>
          
          <p><strong>Ado-Ekiti | Tuesday | November 28, 2023.</strong> Ekiti State is set to become West Africa's premier tech hub with the African Development Bank's (AfDB) approval of an $80 million loan to support the development of the Ekiti Knowledge Zone.</p>
          
          <p>The financing will help fund the construction of world-class infrastructure within the 209-hectare zone, including reliable power supply, high-speed internet connectivity, roads, and modern office facilities designed to attract tech startups, BPO companies, and research institutions.</p>

          <p>According to the Ekiti State Government, this strategic investment aligns with the state's vision of transitioning into a knowledge-driven economy. By creating an enabling environment for innovation, the zone aims to reduce youth unemployment and drive sustainable economic diversification.</p>

          <p><a href="#" style="color:var(--primary); text-decoration:underline;">Continue reading</a></p>

          <div class="article-source">
            <div class="source-info">
              <img src="images/favicon-Ekiti-state-knowledge-zone-trans-2024.png" alt="EKSG">
              Ekiti State Government Website
            </div>
            <i class="ph ph-share-network share-icon"></i>
          </div>
        </div>
      </div>
    </div>
  </section>

<?php 
  include 'include/footer.php'; 
?>
</body>
</html>
