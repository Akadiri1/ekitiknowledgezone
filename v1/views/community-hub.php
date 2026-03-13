<?php 
  $active_page = 'community';
  $page_title = 'Community Hub — Ekiti Knowledge Zone';
  $meta_description = 'Join the Ekiti Knowledge Zone community. Discover how EKZ drives local economic growth, skill development, internships, and community initiatives across Ekiti State.';
  $extra_css = '
  <style>
    /* ===== COMMUNITY HUB PAGE STYLES ===== */

    /* Page Hero */
    .page-hero {
      position: relative;
      min-height: 55vh;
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

    .page-hero-text h1 span {
      background: linear-gradient(135deg, var(--primary), var(--accent));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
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
      border: 1px solid var(--border);
    }

    .page-hero-image img {
      width: 100%;
      height: 400px;
      object-fit: cover;
      display: block;
    }

    /* Commitment Section */
    .commitment {
      padding: 72px 0;
    }

    .commitment-icon {
      text-align: center;
      margin-bottom: 8px;
    }

    .commitment-icon img {
      width: 64px;
      height: 64px;
    }

    .impact-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 28px;
      margin-top: 48px;
    }

    .impact-card {
      background: var(--glass-bg);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      border: 1px solid var(--border);
      border-radius: var(--radius-lg);
      overflow: hidden;
      transition: all 0.3s ease;
    }

    .impact-card:hover {
      transform: translateY(-4px);
      border-color: var(--primary);
      box-shadow: 0 8px 32px rgba(0, 166, 81, 0.1);
    }

    .impact-card-img {
      height: 180px;
      overflow: hidden;
    }

    .impact-card-img img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .impact-card-body {
      padding: 24px;
    }

    .impact-card-body h3 {
      font-family: "Space Grotesk", sans-serif;
      font-size: 17px;
      font-weight: 700;
      color: var(--text-primary);
      margin-bottom: 10px;
    }

    .impact-card-body p {
      color: var(--text-secondary);
      font-size: 13px;
      line-height: 1.7;
    }

    /* Community Initiatives */
    .initiatives {
      padding: 72px 0;
    }

    .initiatives-icon {
      text-align: center;
      margin-bottom: 8px;
    }

    .initiatives-icon img {
      width: 64px;
      height: 64px;
    }

    .initiatives-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 32px;
      margin-top: 48px;
    }

    .initiative-card {
      background: var(--glass-bg);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      border: 1px solid var(--border);
      border-radius: var(--radius-lg);
      overflow: hidden;
      transition: all 0.3s ease;
    }

    .initiative-card:hover {
      transform: translateY(-4px);
      border-color: var(--primary);
      box-shadow: 0 8px 32px rgba(0, 166, 81, 0.1);
    }

    .initiative-card-images {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 4px;
      height: 240px;
      overflow: hidden;
    }

    .initiative-card-images img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.5s ease;
    }

    .initiative-card:hover .initiative-card-images img {
      transform: scale(1.05);
    }

    .initiative-card-body {
      padding: 32px 28px;
      background: var(--bg-card);
      position: relative;
      z-index: 2;
    }

    .initiative-card-body h3 {
      font-family: "Space Grotesk", sans-serif;
      font-size: 18px;
      font-weight: 700;
      color: var(--text-primary);
      margin-bottom: 10px;
    }

    .initiative-card-body p {
      color: var(--text-secondary);
      font-size: 14px;
      line-height: 1.7;
      margin-bottom: 16px;
    }

    .btn-sm {
      display: inline-block;
      padding: 8px 20px;
      font-size: 13px;
      font-weight: 600;
      border-radius: var(--radius-xl);
      background: var(--primary);
      color: #fff;
      text-decoration: none;
      transition: all 0.3s ease;
    }

    .btn-sm:hover {
      background: var(--primary-dark);
      transform: translateY(-1px);
    }

    /* CTA Section */
    .community-cta {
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

    /* Responsive */
    @media (max-width: 768px) {
      .page-hero .container {
        grid-template-columns: 1fr;
      }

      .impact-grid {
        grid-template-columns: 1fr;
      }

      .initiatives-grid {
        grid-template-columns: 1fr;
      }

      .initiative-card-images {
        grid-template-columns: 1fr 1fr;
      }
    }
  </style>';
  include 'include/header.php'; 
?>

  <!-- Page Hero -->
  <section class="page-hero">
    <div class="container">
      <div class="page-hero-text">
        <h1>Shaping <span>Ekiti's</span><br>Future<br>Together</h1>
        <a href="#" class="hero-play" aria-label="Watch video">
          <i class="ph ph-play-circle"></i>
        </a>
      </div>
      <div class="page-hero-image">
        <img src="images/community-hero.png" alt="VR innovation experience">
      </div>
    </div>
  </section>

  <!-- Our Commitment to Community Impact -->
  <section class="commitment">
    <div class="container">
      <div class="commitment-icon">
        <img src="images/favicon-Ekiti-state-knowledge-zone-trans-2024.png" alt="EKZ emblem">
      </div>
      <div class="section-header fade-in" style="text-align:center;">
        <h2>Our Commitment to Community Impact</h2>
      </div>

      <div class="impact-grid">
        <div class="impact-card fade-in">
          <div class="impact-card-img">
            <img src="images/diverse-industry.png" alt="Local economic growth">
          </div>
          <div class="impact-card-body">
            <h3>Local Economic Growth</h3>
            <p>EKZ is projected to create approximately 10,000 jobs, significantly reducing unemployment in the region and providing sustainable economic opportunities for residents.</p>
          </div>
        </div>

        <div class="impact-card fade-in">
          <div class="impact-card-img">
            <img src="images/skill-development.png" alt="Skill development">
          </div>
          <div class="impact-card-body">
            <h3>Skill Development</h3>
            <p>With a focus on educating and training residents, EKZ will offer extensive ICT training programs and skills enhancement workshops to ensure the local workforce is equipped for the jobs of tomorrow.</p>
          </div>
        </div>

        <div class="impact-card fade-in">
          <div class="impact-card-img">
            <img src="images/mentorship-training.png" alt="Collaborations with local institutions">
          </div>
          <div class="impact-card-body">
            <h3>Collaborations with Local Institutions</h3>
            <p>EKZ will have strong partnerships with local universities and vocational institutions. These partnerships will help bridge the gap between academic learning and practical industry skills.</p>
          </div>
        </div>

        <div class="impact-card fade-in">
          <div class="impact-card-img">
            <img src="images/intern-neon.png" alt="Internships and training">
          </div>
          <div class="impact-card-body">
            <h3>Internships and Training Programs</h3>
            <p>Students and graduates will have the opportunity to gain practical experience through international training programs directly within the ecosystem, providing stepping stones to careers in tech.</p>
          </div>
        </div>

        <div class="impact-card fade-in">
          <div class="impact-card-img">
            <img src="images/infrastructure-dev.png" alt="Infrastructure development">
          </div>
          <div class="impact-card-body">
            <h3>Infrastructure Development</h3>
            <p>Beyond digital infrastructure, EKZ is committed to improving basic amenities including roads, public services, and green spaces, ensuring the overall quality of life for surrounding communities.</p>
          </div>
        </div>

        <div class="impact-card fade-in">
          <div class="impact-card-img">
            <img src="images/funding-investment.png" alt="Feedback and participation">
          </div>
          <div class="impact-card-body">
            <h3>Feedback and Participation</h3>
            <p>We value the voices of our community. Regular feedback mechanisms and open forums ensure that community inputs and suggestions are integrated into planning and development.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Community Initiatives -->
  <section class="initiatives">
    <div class="container">
      <div class="initiatives-icon">
        <img src="images/favicon-Ekiti-state-knowledge-zone-trans-2024.png" alt="EKZ emblem">
      </div>
      <div class="section-header fade-in" style="text-align:center;">
        <h2>Community Initiatives</h2>
      </div>

      <div class="initiatives-grid">
        <div class="initiative-card fade-in">
          <div class="initiative-card-images">
            <img src="images/community-hero.png" alt="Volunteer activities">
            <img src="images/diverse-industry.png" alt="Community volunteers">
          </div>
          <div class="initiative-card-body">
            <h3>Volunteer with Us</h3>
            <p>Get involved with EKZ's community projects and initiatives by volunteering. Your participation can make a significant difference.</p>
            <a href="#" class="btn-sm">Volunteer</a>
          </div>
        </div>

        <div class="initiative-card fade-in">
          <div class="initiative-card-images">
            <img src="images/skill-development.png" alt="Events">
            <img src="images/funding-investment.png" alt="Community events">
          </div>
          <div class="initiative-card-body">
            <h3>Attend Our Events</h3>
            <p>Be part of our regular community events to connect and collaborate with other innovators and stakeholders in the knowledge zone.</p>
            <a href="#" class="btn-sm">Events</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA Section -->
  <section class="community-cta">
    <div class="container">
      <div class="cta-box fade-in">
        <h2>Join the community!</h2>
        <a href="#" class="btn btn-primary"><i class="ph ph-envelope"></i> Contact Us</a>
      </div>
    </div>
  </section>

<?php 
  include 'include/footer.php'; 
?>

</body>
</html>
