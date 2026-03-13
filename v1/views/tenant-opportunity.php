<?php 
  $active_page = 'opportunities';
  $page_title = 'Tenant Opportunity — Ekiti Knowledge Zone';
  $meta_description = 'Discover tenant opportunities at Ekiti Knowledge Zone. Explore incubator programs, funding, mentorship, and competitive leasing options in Africa\'s premier innovation hub.';
  $extra_css = '
  <style>
    /* ===== TENANT OPPORTUNITY PAGE STYLES ===== */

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
      filter: brightness(0.4);
    }

    .page-hero-bg::after {
      content: "";
      position: absolute;
      inset: 0;
      background: rgba(10, 14, 23, 0.5);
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
      margin-bottom: 16px;
      background: linear-gradient(135deg, #fff 0%, #ccc 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      animation: fadeInUp 0.8s ease both;
    }

    .page-hero-content .hero-sub {
      color: rgba(255,255,255,0.75);
      font-size: 16px;
      line-height: 1.7;
      max-width: 580px;
      margin: 0 auto 24px;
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
    }

    .page-hero-content .hero-play:hover {
      border-color: var(--primary);
      background: rgba(0, 166, 81, 0.15);
      transform: scale(1.1);
    }

    /* Why Choose EKZ */
    .why-choose {
      padding: 72px 0;
    }

    .features-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 28px;
      margin-top: 48px;
    }

    .feature-card {
      background: var(--glass-bg);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      border: 1px solid var(--border);
      border-radius: var(--radius-lg);
      padding: 36px 28px;
      transition: all 0.3s ease;
    }

    .feature-card:hover {
      transform: translateY(-4px);
      border-color: var(--primary);
      box-shadow: 0 8px 32px rgba(0, 166, 81, 0.1);
    }

    .feature-card .icon {
      width: 52px;
      height: 52px;
      border-radius: var(--radius-md);
      background: linear-gradient(135deg, rgba(0,166,81,0.15), rgba(232,118,42,0.1));
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 24px;
      color: var(--primary);
      margin-bottom: 20px;
    }

    .feature-card h3 {
      font-family: "Space Grotesk", sans-serif;
      font-size: 18px;
      font-weight: 700;
      color: var(--text-primary);
      margin-bottom: 12px;
    }

    .feature-card p {
      color: var(--text-secondary);
      font-size: 14px;
      line-height: 1.7;
    }

    /* Content Blocks (alternating text + image) */
    .content-block {
      padding: 72px 0;
    }

    .content-row {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 48px;
      align-items: center;
    }

    .content-row.reverse {
      direction: rtl;
    }

    .content-row.reverse > * {
      direction: ltr;
    }

    .content-text h2 {
      font-family: "Space Grotesk", sans-serif;
      font-size: clamp(1.6rem, 3vw, 2.2rem);
      font-weight: 700;
      color: var(--text-primary);
      margin-bottom: 20px;
      line-height: 1.2;
    }

    .content-text p {
      color: var(--text-secondary);
      font-size: 15px;
      line-height: 1.8;
      margin-bottom: 16px;
    }

    .content-image {
      border-radius: var(--radius-lg);
      overflow: hidden;
      border: 1px solid var(--border);
    }

    .content-image img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
      aspect-ratio: 4/3;
    }

    /* Tenants Community */
    .community {
      padding: 72px 0;
    }

    .community-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 32px;
      margin-top: 48px;
    }

    .community-card {
      background: var(--glass-bg);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      border: 1px solid var(--border);
      border-radius: var(--radius-lg);
      overflow: hidden;
      transition: all 0.3s ease;
    }

    .community-card:hover {
      transform: translateY(-4px);
      border-color: var(--primary);
      box-shadow: 0 8px 32px rgba(0, 166, 81, 0.1);
    }

    .community-card-img {
      height: 220px;
      overflow: hidden;
    }

    .community-card-img img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .community-card-body {
      padding: 28px;
    }

    .community-card-body h3 {
      font-family: "Space Grotesk", sans-serif;
      font-size: 20px;
      font-weight: 700;
      color: var(--text-primary);
      margin-bottom: 12px;
    }

    .community-card-body p {
      color: var(--text-secondary);
      font-size: 14px;
      line-height: 1.7;
    }

    /* Lease Section */
    .lease-section {
      padding: 72px 0;
    }

    .lease-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 48px;
      align-items: start;
      margin-top: 40px;
    }

    .lease-info h3 {
      font-family: "Space Grotesk", sans-serif;
      font-size: 22px;
      font-weight: 700;
      color: var(--text-primary);
      margin-bottom: 16px;
    }

    .lease-info p {
      color: var(--text-secondary);
      font-size: 15px;
      line-height: 1.8;
      margin-bottom: 16px;
    }

    .lease-features {
      list-style: none;
      padding: 0;
      margin: 0;
    }

    .lease-features li {
      display: flex;
      align-items: flex-start;
      gap: 12px;
      padding: 12px 0;
      border-bottom: 1px solid var(--border);
      color: var(--text-secondary);
      font-size: 14px;
      line-height: 1.6;
    }

    .lease-features li i {
      color: var(--primary);
      font-size: 18px;
      margin-top: 2px;
      flex-shrink: 0;
    }

    /* CTA Section */
    .tenant-cta {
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
      .features-grid {
        grid-template-columns: 1fr;
      }

      .content-row,
      .content-row.reverse {
        grid-template-columns: 1fr;
        direction: ltr;
      }

      .community-grid,
      .lease-grid {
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
      <img src="images/tenant-hero-bg.png" alt="Innovation portal">
    </div>
    <div class="page-hero-content">
      <h1>Your Space to<br>Innovate</h1>
      <p class="hero-sub">Explore opportunities to be part of a dynamic knowledge-driven ecosystem, offering world-class infrastructure, business support, and a collaborative community for innovators and entrepreneurs.</p>
      <a href="#" class="hero-play" aria-label="Watch video">
        <i class="ph ph-play-circle"></i>
      </a>
    </div>
  </section>

  <!-- Why Choose EKZ -->
  <section class="why-choose">
    <div class="container">
      <div class="section-header fade-in" style="text-align:center;">
        <div class="section-badge"><span class="dot"></span>Benefits</div>
        <h2>Why Choose EKZ?</h2>
      </div>

      <div class="features-grid">
        <div class="feature-card fade-in">
          <div class="icon"><i class="ph ph-map-pin"></i></div>
          <h3>Prime Location</h3>
          <p>Strategically positioned in the heart of Ekiti State with excellent road connectivity, close proximity to major cities, and access to a growing talent pool from nearby universities and institutions.</p>
        </div>

        <div class="feature-card fade-in">
          <div class="icon"><i class="ph ph-buildings"></i></div>
          <h3>Advanced Infrastructure</h3>
          <p>World-class facilities including high-speed fiber optic internet, reliable power supply, modern office spaces, co-working labs, and cutting-edge technology infrastructure designed for innovation.</p>
        </div>

        <div class="feature-card fade-in">
          <div class="icon"><i class="ph ph-chart-line-up"></i></div>
          <h3>Opportunities for Growth</h3>
          <p>As a Free Trade Zone, tenants enjoy tax incentives, duty-free imports, streamlined business registration, and access to a thriving network of investors, mentors, and industry leaders.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Incubator Programs -->
  <section class="content-block">
    <div class="container">
      <div class="section-header fade-in" style="text-align:center; margin-bottom: 48px;">
        <div class="section-badge"><span class="dot"></span>Programs</div>
        <h2>Incubator and Accelerator Programs</h2>
      </div>

      <div class="content-row fade-in">
        <div class="content-text">
          <h2>Funding & Investment</h2>
          <p>Access up to $500,000 in seed funding and investment opportunities through our partnership network of venture capitalists, angel investors, and development finance institutions.</p>
          <p>Our structured funding pipeline connects early-stage startups with mentors, investors, and grant opportunities, giving your business the financial support it needs to scale rapidly across Africa and beyond.</p>
        </div>
        <div class="content-image">
          <img src="images/funding-investment.png" alt="Funding and investment">
        </div>
      </div>
    </div>
  </section>

  <!-- Mentorship & Training -->
  <section class="content-block">
    <div class="container">
      <div class="content-row reverse fade-in">
        <div class="content-text">
          <h2>Mentorship and Training</h2>
          <p>Our world-class mentorship program pairs tenants with seasoned industry professionals, serial entrepreneurs, and technical experts who provide hands-on guidance tailored to your business goals.</p>
          <p>Access specialized training workshops, bootcamps, and certification programs covering everything from product development and market strategy to fundraising and corporate governance.</p>
        </div>
        <div class="content-image">
          <img src="images/mentorship-training.png" alt="Mentorship and training">
        </div>
      </div>
    </div>
  </section>

  <!-- Tenants Community -->
  <section class="community">
    <div class="container">
      <div class="section-header fade-in" style="text-align:center;">
        <div class="section-badge"><span class="dot"></span>Community</div>
        <h2>Tenants Community</h2>
      </div>

      <div class="community-grid">
        <div class="community-card fade-in">
          <div class="community-card-img">
            <img src="images/diverse-industry.png" alt="Diverse industry representation">
          </div>
          <div class="community-card-body">
            <h3>Diverse Industry Representation</h3>
            <p>Our tenant community spans technology, agriculture, fintech, healthcare, education, and creative industries — creating a rich ecosystem of cross-sector collaboration and innovation.</p>
          </div>
        </div>

        <div class="community-card fade-in">
          <div class="community-card-img">
            <img src="images/mentorship-training.png" alt="Collaboration and synergy">
          </div>
          <div class="community-card-body">
            <h3>Collaboration and Synergy</h3>
            <p>Regular networking events, demo days, and collaborative projects bring tenants together to share ideas, form partnerships, and build solutions that address Africa's most pressing challenges.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Lease Information -->
  <section class="lease-section">
    <div class="container">
      <div class="section-header fade-in" style="text-align:center;">
        <div class="section-badge"><span class="dot"></span>Get Started</div>
        <h2>Lease Information and Application</h2>
      </div>

      <div class="lease-grid">
        <div class="lease-info fade-in">
          <h3>Competitive Leasing Options</h3>
          <p>We offer flexible leasing terms designed to accommodate businesses of all sizes — from early-stage startups to established enterprises looking to expand into West Africa's fastest-growing innovation zone.</p>
          <ul class="lease-features">
            <li><i class="ph ph-check-circle"></i> Flexible lease terms from 6 months to 10 years</li>
            <li><i class="ph ph-check-circle"></i> Subsidized rates for startups and social enterprises</li>
            <li><i class="ph ph-check-circle"></i> All-inclusive pricing covering utilities and maintenance</li>
            <li><i class="ph ph-check-circle"></i> Free Trade Zone tax exemptions and duty-free imports</li>
            <li><i class="ph ph-check-circle"></i> Dedicated business support and concierge services</li>
          </ul>
        </div>

        <div class="lease-info fade-in">
          <h3>Application Process</h3>
          <p>Our streamlined application process ensures quick turnaround so you can focus on what matters most — building your business.</p>
          <ul class="lease-features">
            <li><i class="ph ph-number-circle-one"></i> Submit your application with business profile and requirements</li>
            <li><i class="ph ph-number-circle-two"></i> Our team reviews and schedules a virtual or in-person tour</li>
            <li><i class="ph ph-number-circle-three"></i> Receive a tailored lease proposal based on your needs</li>
            <li><i class="ph ph-number-circle-four"></i> Sign the lease agreement and move into your new space</li>
            <li><i class="ph ph-number-circle-five"></i> Get onboarded into the EKZ community and support network</li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA Section -->
  <section class="tenant-cta">
    <div class="container">
      <div class="cta-box fade-in">
        <h2>Interested in becoming a tenant at EKZ?</h2>
        <a href="#" class="btn btn-primary"><i class="ph ph-paper-plane-tilt"></i> Apply Now</a>
      </div>
    </div>
  </section>

<?php 
  include 'include/footer.php'; 
?>

</body>
</html>
