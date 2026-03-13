<?php 
  $active_page = 'about';
  $page_title = 'About — Ekiti Knowledge Zone';
  $meta_description = 'Learn about the Ekiti Knowledge Zone (EKZ), its vision, mission, national mandate, and project milestones.';
  $extra_css = '
  <style>
    /* ===== ABOUT PAGE SPECIFIC STYLES ===== */

    /* Page Hero */
    .page-hero {
      position: relative;
      min-height: 55vh;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      overflow: hidden;
    }

    .page-hero-bg {
      position: absolute;
      inset: 0;
      z-index: 0;
    }

    .page-hero-bg img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      filter: brightness(0.35);
    }

    .page-hero-bg::after {
      content: "";
      position: absolute;
      inset: 0;
      background: rgba(10, 14, 23, 0.45);
      z-index: 1;
    }

    .page-hero-content {
      position: relative;
      z-index: 2;
      padding: 120px 24px 60px;
      max-width: 800px;
    }

    .page-hero-content h1 {
      font-size: clamp(2.2rem, 5vw, 3.8rem);
      font-weight: 800;
      line-height: 1.1;
      margin-bottom: 20px;
      background: linear-gradient(135deg, #fff 0%, #ccc 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      animation: fadeInUp 0.8s ease both;
    }

    .page-hero-content .hero-play {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 56px;
      height: 56px;
      border-radius: 50%;
      border: 2px solid rgba(255,255,255,0.4);
      color: #fff;
      font-size: 22px;
      cursor: pointer;
      transition: all 0.3s ease;
      background: rgba(255,255,255,0.08);
      backdrop-filter: blur(8px);
      margin-top: 12px;
    }

    .page-hero-content .hero-play:hover {
      border-color: var(--primary);
      background: rgba(0, 166, 81, 0.15);
      transform: scale(1.1);
    }

    /* Vision & Mission */
    .vision-mission {
      padding: 72px 0;
    }

    .vm-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 32px;
      margin-top: 48px;
    }

    .vm-card {
      position: relative;
      border-radius: var(--radius-lg);
      overflow: hidden;
      min-height: 280px;
      display: flex;
      flex-direction: column;
      justify-content: flex-end;
      padding: 32px;
      border: 1px solid var(--border);
    }

    .vm-card-bg {
      position: absolute;
      inset: 0;
      z-index: 0;
    }

    .vm-card-bg img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      filter: brightness(0.3);
    }

    .vm-card-content {
      position: relative;
      z-index: 1;
    }

    .vm-card-label {
      display: inline-block;
      padding: 6px 18px;
      border-radius: var(--radius-xl);
      font-size: 13px;
      font-weight: 700;
      letter-spacing: 1px;
      text-transform: uppercase;
      margin-bottom: 16px;
      border: 1px solid var(--primary);
      color: var(--primary);
      background: rgba(0, 166, 81, 0.1);
    }

    .vm-card-content p {
      color: rgba(255, 255, 255, 0.85);
      font-size: 15px;
      line-height: 1.7;
    }

    /* Financial Stats */
    .financial-stats {
      padding: 72px 0;
    }

    .stats-row {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 48px;
      align-items: center;
    }

    .stat-big .number {
      font-family: "Space Grotesk", sans-serif;
      font-size: clamp(3rem, 6vw, 5rem);
      font-weight: 800;
      background: linear-gradient(135deg, var(--primary), var(--accent));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      line-height: 1;
    }

    .stat-big .label {
      font-size: 14px;
      color: var(--text-secondary);
      margin-top: 12px;
      text-transform: uppercase;
      letter-spacing: 1.5px;
      font-weight: 600;
    }

    .stat-description {
      color: var(--text-secondary);
      font-size: 15px;
      line-height: 1.8;
    }

    .stat-description strong {
      color: var(--text-primary);
    }

    /* National Mandate */
    .national-mandate {
      padding: 72px 0;
    }

    .mandate-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 48px;
      align-items: center;
      margin-top: 40px;
    }

    .mandate-text p {
      color: var(--text-secondary);
      font-size: 15px;
      line-height: 1.8;
      margin-bottom: 16px;
    }

    .mandate-image {
      border-radius: var(--radius-lg);
      overflow: hidden;
      border: 1px solid var(--border);
    }

    .mandate-image img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }

    /* Project Milestones */
    .milestones {
      padding: 72px 0;
    }

    .milestones-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 24px;
      margin-top: 48px;
    }

    .milestone-card {
      background: var(--glass-bg);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      border: 1px solid var(--border);
      border-radius: var(--radius-lg);
      padding: 32px;
      transition: all 0.3s ease;
    }

    .milestone-card:hover {
      transform: translateY(-4px);
      border-color: var(--primary);
      box-shadow: 0 8px 32px rgba(0, 166, 81, 0.1);
    }

    .milestone-card.highlight {
      background: linear-gradient(135deg, rgba(0,166,81,0.08), rgba(232,118,42,0.08));
      border-color: var(--primary);
    }

    .milestone-card .stat-value {
      font-family: "Space Grotesk", sans-serif;
      font-size: 2.4rem;
      font-weight: 800;
      background: linear-gradient(135deg, var(--primary), var(--accent));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      margin-bottom: 8px;
    }

    .milestone-card h3 {
      font-family: "Space Grotesk", sans-serif;
      font-size: 18px;
      font-weight: 700;
      color: var(--text-primary);
      margin-bottom: 12px;
      line-height: 1.3;
    }

    .milestone-card .date {
      font-size: 12px;
      color: var(--primary);
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 1px;
      margin-bottom: 12px;
    }

    .milestone-card p {
      color: var(--text-secondary);
      font-size: 14px;
      line-height: 1.7;
    }

    /* CTA Section */
    .about-cta {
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
      .vm-grid,
      .stats-row,
      .mandate-grid {
        grid-template-columns: 1fr;
      }

      .milestones-grid {
        grid-template-columns: 1fr;
      }

      .page-hero {
        min-height: 45vh;
      }
    }
  </style>
  <script>
    document.body.classList.add("has-dark-hero");
  </script>';
  include 'include/header.php'; 
?>

  <!-- Page Hero -->
  <section class="page-hero">
    <div class="page-hero-bg">
      <img src="images/about-hero-bg.png" alt="Ekiti Knowledge Zone aerial view">
    </div>
    <div class="page-hero-content">
      <h1>Where Opportunity<br>Meets Potential.</h1>
      <a href="#" class="hero-play" aria-label="Watch video">
        <i class="ph ph-play-circle"></i>
      </a>
    </div>
  </section>

  <!-- Vision & Mission Section -->
  <section class="vision-mission" id="vision-mission">
    <div class="container">
      <div class="section-header fade-in" style="text-align:center;">
        <div class="section-badge"><span class="dot"></span>Who We Are</div>
        <h2>Our Vision and Mission</h2>
      </div>

      <div class="vm-grid">
        <div class="vm-card fade-in">
          <div class="vm-card-bg">
            <img src="images/vision-mission-bg.png" alt="Vision background">
          </div>
          <div class="vm-card-content">
            <span class="vm-card-label">Vision</span>
            <p>To establish Ekiti State as a globally recognized knowledge and innovation hub, driving sustainable economic growth through technology, education, and strategic partnerships across West Africa and beyond.</p>
          </div>
        </div>

        <div class="vm-card fade-in">
          <div class="vm-card-bg">
            <img src="images/vision-mission-bg.png" alt="Mission background">
          </div>
          <div class="vm-card-content">
            <span class="vm-card-label">Mission</span>
            <p>To create a world-class economic zone that attracts global investment, fosters innovation, and empowers the people of Ekiti State with the skills and opportunities needed to thrive in the 21st century economy.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Financial Stats Section -->
  <section class="financial-stats">
    <div class="container">
      <div class="stats-row fade-in">
        <div class="stat-big">
          <div class="number">$1.8m</div>
          <div class="label">World Bank Building, Education<br>& Innovation Budget</div>
        </div>
        <div class="stat-description">
          <p>The <strong>Ekiti Knowledge Zone</strong> has secured critical funding support from the <strong>World Bank</strong> and other international development partners to build a comprehensive ecosystem for education, technology, and innovation. This investment is designed to catalyze sustainable economic growth, create <strong>jobs for over 10,000 residents</strong>, and position Ekiti State as West Africa's premier knowledge-driven economy.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- National Mandate Section -->
  <section class="national-mandate">
    <div class="container">
      <div class="section-header fade-in">
        <div class="section-badge"><span class="dot"></span>Our Foundation</div>
        <h2>A National Mandate</h2>
      </div>

      <div class="mandate-grid">
        <div class="mandate-text fade-in">
          <p>Ekiti Knowledge Zone is anchored in a <strong>national mandate</strong>, established through a collaboration between the Federal Government of Nigeria and the Ekiti State Government, with support from the <strong>African Development Bank (AfDB)</strong>.</p>
          <p>The project is part of the broader <strong>Special Agro-Industrial Processing Zone (SAPZ)</strong> initiative, designed to transform resource-rich states into industrial and innovation powerhouses, fostering sustainable development and economic diversification for Nigeria's growing population.</p>
          <p>As a designated <strong>Free Trade Zone (FTZ)</strong>, the Ekiti Knowledge Zone offers investors a unique combination of fiscal incentives, strategic location, and access to a vast pool of educated, innovative talent in the heart of Nigeria.</p>
        </div>
        <div class="mandate-image fade-in-right">
          <img src="images/vision-mission-bg.png" alt="Technology innovation background">
        </div>
      </div>
    </div>
  </section>

  <!-- Project Milestones Section -->
  <section class="milestones">
    <div class="container">
      <div class="section-header fade-in" style="text-align:center;">
        <div class="section-badge"><span class="dot"></span>Progress</div>
        <h2>Project Updates</h2>
        <p class="section-desc" style="color:var(--text-secondary); margin-top:8px;">Milestones</p>
      </div>

      <div class="milestones-grid">

        <div class="milestone-card fade-in">
          <h3>Legislation for EKSPA: A Major Milestone</h3>
          <div class="date">Completed 2024</div>
          <p>The passage of the EKSPA bill into law ensures that the EKZ framework is backed by legislation, providing long-term stability and investor confidence for all stakeholders.</p>
        </div>

        <div class="milestone-card highlight fade-in">
          <div class="stat-value">$7,726</div>
          <h3>Initial Investment Secured</h3>
          <div class="date">Funding Round</div>
          <p>Early-stage investment secured to kick-start foundational infrastructure, feasibility studies, and stakeholder engagement across the zone.</p>
        </div>

        <div class="milestone-card fade-in">
          <h3>Strategic Roadmap Report for Economic Zone Infrastructure Completed</h3>
          <div class="date">Completed 2024</div>
          <p>A comprehensive roadmap detailing the phased development of infrastructure, including roads, utilities, and digital connectivity across the EKZ.</p>
        </div>

        <div class="milestone-card fade-in">
          <h3>Provisional ESIA Approval Secured</h3>
          <div class="date">Milestone Met</div>
          <p>The Environmental and Social Impact Assessment (ESIA) has received provisional approval, clearing a critical regulatory hurdle for project advancement.</p>
        </div>

        <div class="milestone-card fade-in">
          <h3>Resettlement Action Plan (RAP) Disclosure Completed</h3>
          <div class="date">Community Engagement</div>
          <p>Comprehensive resettlement action plan ensuring local communities are supported and involved in the development process with fair compensation frameworks.</p>
        </div>

        <div class="milestone-card fade-in">
          <h3>Ekiti Zone Approved as a Free Trade Zone</h3>
          <div class="date">Federal Approval</div>
          <p>Official federal approval granting the Ekiti Zone Free Trade Zone status, unlocking significant fiscal incentives for businesses and investors in the zone.</p>
        </div>

        <div class="milestone-card highlight fade-in">
          <div class="stat-value">$1 Million</div>
          <h3>Subsidiary Loan Agreement Executed for Ekiti Knowledge Zone</h3>
          <div class="date">Financial Milestone</div>
          <p>A subsidiary loan agreement has been executed, securing additional funding for the phased rollout of key infrastructure and development priorities.</p>
        </div>

        <div class="milestone-card fade-in">
          <h3>Project Work and Procurement Plan Finalized for 2024–2025</h3>
          <div class="date">Planning Complete</div>
          <p>Detailed project work and procurement plans for the next phase have been finalized, ensuring transparent and efficient execution of all development activities.</p>
        </div>

        <div class="milestone-card fade-in">
          <h3>Consultant Selected for Resettlement Plan Implementation</h3>
          <div class="date">Advisory Engagement</div>
          <p>A qualified consultant has been appointed to oversee the implementation of the Resettlement Action Plan, ensuring compliance with international best practices.</p>
        </div>

      </div>
    </div>
  </section>

  <!-- CTA Section -->
  <section class="about-cta">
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
