<?php 
  $active_page = 'contact';
  $page_title = 'Contact Us — Ekiti Knowledge Zone';
  $meta_description = 'Get in touch with Ekiti Knowledge Zone. Our team is here to help with your inquiries about investment, infrastructure, and innovation.';
  $extra_css = '
  <style>
    /* ===== CONTACT PAGE STYLES ===== */
    .contact-hero {
      padding: 160px 0 80px;
      background: linear-gradient(to bottom, var(--bg-secondary), var(--bg-primary));
      text-align: center;
      position: relative;
      overflow: hidden;
    }

    .contact-hero::before {
      content: "";
      position: absolute;
      top: -50%;
      left: -20%;
      width: 140%;
      height: 200%;
      background: radial-gradient(circle, var(--primary-glow) 0%, transparent 70%);
      opacity: 0.15;
      z-index: 0;
    }

    .contact-hero h1 {
      font-size: clamp(2.5rem, 5vw, 4rem);
      font-weight: 800;
      margin-bottom: 20px;
      position: relative;
      z-index: 1;
    }

    .contact-hero p {
      color: var(--text-secondary);
      font-size: 1.1rem;
      max-width: 600px;
      margin: 0 auto;
      position: relative;
      z-index: 1;
    }

    .contact-section {
      padding: 80px 0;
    }

    .contact-grid {
      display: grid;
      grid-template-columns: 1fr 1.5fr;
      gap: 64px;
      align-items: start;
    }

    /* Contact Info */
    .contact-info {
      display: flex;
      flex-direction: column;
      gap: 32px;
    }

    .info-card {
      background: var(--bg-card);
      border: 1px solid var(--border);
      border-radius: var(--radius-lg);
      padding: 32px;
      display: flex;
      gap: 20px;
      transition: all 0.3s ease;
    }

    .info-card:hover {
      border-color: var(--primary);
      transform: translateY(-4px);
    }

    .info-icon {
      width: 48px;
      height: 48px;
      background: rgba(0, 166, 81, 0.1);
      border-radius: var(--radius-md);
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--primary);
      font-size: 24px;
      flex-shrink: 0;
    }

    .info-content h3 {
      font-size: 18px;
      margin-bottom: 8px;
      color: var(--text-primary);
    }

    .info-content p, .info-content a {
      color: var(--text-secondary);
      text-decoration: none;
      font-size: 15px;
      line-height: 1.6;
    }

    .info-content a:hover {
      color: var(--primary);
    }

    /* Contact Form */
    .contact-form-container {
      background: var(--bg-card);
      border: 1px solid var(--border);
      border-radius: var(--radius-lg);
      padding: 48px;
      backdrop-filter: blur(20px);
    }

    .form-group {
      margin-bottom: 24px;
    }

    .form-group label {
      display: block;
      margin-bottom: 8px;
      font-weight: 500;
      color: var(--text-primary);
    }

    .form-group input, 
    .form-group select, 
    .form-group textarea {
      width: 100%;
      padding: 14px 20px;
      background: var(--bg-tertiary);
      border: 1px solid var(--border);
      border-radius: var(--radius-md);
      color: var(--text-primary);
      font-family: inherit;
      outline: none;
      transition: all 0.3s;
    }

    .form-group input:focus, 
    .form-group select:focus, 
    .form-group textarea:focus {
      border-color: var(--primary);
      box-shadow: 0 0 0 4px var(--primary-glow);
    }

    .btn-submit {
      width: 100%;
      padding: 16px;
      background: var(--primary);
      color: #fff;
      border: none;
      border-radius: var(--radius-md);
      font-weight: 600;
      font-size: 16px;
      cursor: pointer;
      transition: all 0.3s;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
    }

    .btn-submit:hover {
      background: var(--primary-dark);
      transform: translateY(-2px);
    }

    /* Social Links Card */
    .social-card {
      margin-top: 16px;
      background: var(--bg-card);
      border: 1px solid var(--border);
      border-radius: var(--radius-lg);
      padding: 32px;
      text-align: center;
    }

    .social-card h3 {
      margin-bottom: 20px;
    }

    .social-links {
      display: flex;
      justify-content: center;
      gap: 16px;
    }

    .social-link {
      width: 44px;
      height: 44px;
      border-radius: 50%;
      background: var(--bg-tertiary);
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--text-secondary);
      font-size: 20px;
      transition: all 0.3s;
    }

    .social-link:hover {
      background: var(--primary);
      color: #fff;
      transform: translateY(-3px);
    }

    /* Responsive */
    @media (max-width: 992px) {
      .contact-grid {
        grid-template-columns: 1fr;
        gap: 48px;
      }
    }

    @media (max-width: 768px) {
      .contact-form-container {
        padding: 32px 24px;
      }
    }
  </style>';
  include 'include/header.php'; 
?>

  <!-- Hero Section -->
  <header class="contact-hero">
    <div class="container">
      <h1 class="fade-in">Get in Touch</h1>
      <p class="fade-in">Have questions about investment opportunities or want to visit the zone? Our team is ready to assist you.</p>
    </div>
  </header>

  <!-- Contact Section -->
  <main class="contact-section">
    <div class="container">
      <div class="contact-grid">
        <!-- Left: Info -->
        <div class="contact-info">
          <div class="info-card fade-in">
            <div class="info-icon">
              <i class="ph ph-envelope-simple"></i>
            </div>
            <div class="info-content">
              <h3>Email Us</h3>
              <p>General Inquiries:</p>
              <a href="mailto:info@ekz.gov.ng">info@ekz.gov.ng</a>
              <p style="margin-top: 8px;">Technical Support:</p>
              <a href="mailto:support@ekz.gov.ng">support@ekz.gov.ng</a>
            </div>
          </div>

          <div class="info-card fade-in">
            <div class="info-icon">
              <i class="ph ph-map-pin"></i>
            </div>
            <div class="info-content">
              <h3>Our Location</h3>
              <p>Ekiti Knowledge Zone,<br>Iworoko-Are Road,<br>Ado Ekiti, Ekiti State,<br>Nigeria</p>
            </div>
          </div>

          <div class="info-card fade-in">
            <div class="info-icon">
              <i class="ph ph-phone"></i>
            </div>
            <div class="info-content">
              <h3>Call Us</h3>
              <p>Reception:</p>
              <a href="tel:+2348000000000">+234 (0) 800 000 0000</a>
              <p style="margin-top: 8px;">Investment Office:</p>
              <a href="tel:+2349000000000">+234 (0) 900 000 0000</a>
            </div>
          </div>

          <div class="social-card fade-in">
            <h3>Follow Us</h3>
            <div class="social-links">
              <a href="#" class="social-link"><i class="ph ph-facebook-logo"></i></a>
              <a href="#" class="social-link"><i class="ph ph-instagram-logo"></i></a>
              <a href="#" class="social-link"><i class="ph ph-linkedin-logo"></i></a>
            </div>
          </div>
        </div>

        <!-- Right: Form -->
        <div class="contact-form-container fade-in">
          <form id="contactForm" onsubmit="event.preventDefault(); alert('Message sent successfully!'); this.reset();">
            <div class="form-group">
              <label for="name">Full Name</label>
              <input type="text" id="name" placeholder="John Doe" required>
            </div>
            <div class="form-group">
              <label for="email">Email Address</label>
              <input type="email" id="email" placeholder="john@example.com" required>
            </div>
            <div class="form-group">
              <label for="subject">Inquiry Type</label>
              <select id="subject" required>
                <option value="">Select an option</option>
                <option value="investment">Investment Opportunities</option>
                <option value="tenant">Tenant Applications</option>
                <option value="support">Technical Support</option>
                <option value="media">Media Inquiry</option>
                <option value="other">Other</option>
              </select>
            </div>
            <div class="form-group">
              <label for="message">Your Message</label>
              <textarea id="message" rows="5" placeholder="How can we help you?" required></textarea>
            </div>
            <button type="submit" class="btn-submit">
              Send Message <i class="ph ph-paper-plane-tilt"></i>
            </button>
          </form>
        </div>
      </div>
    </div>
  </main>

<?php 
  include 'include/footer.php'; 
?>
</body>
</html>
