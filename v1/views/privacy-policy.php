<?php 
  $page_title = 'Privacy Policy — Ekiti Knowledge Zone';
  $meta_description = 'Privacy Policy for Ekiti Knowledge Zone. Learn how we collect, use, and protect your personal data.';
  $body_class = 'legal-page';
  $extra_css = '
  <style>
    /* ===== LEGAL PAGE STYLES ===== */

    .legal-header {
      padding: 100px 0 20px;
      border-bottom: 1px solid var(--border);
      text-align: center;
    }

    .legal-header h1 {
      font-size: clamp(2rem, 4vw, 3.5rem);
      font-weight: 800;
      color: var(--text-primary);
      margin-bottom: 0;
    }

    .legal-content {
      padding: 40px 0 60px;
      max-width: 900px;
      margin: 0 auto;
      text-align: center;
    }

    .legal-content p {
      color: var(--text-secondary);
      font-size: 15px;
      line-height: 1.6;
      margin-bottom: 12px;
    }

    .legal-content h3 {
      font-family: inherit;
      font-size: 16px;
      font-weight: 700;
      color: var(--text-primary);
      margin: 24px 0 8px;
    }

    .legal-content ul, .legal-content ol {
      margin-bottom: 12px;
      padding-left: 0;
      color: var(--text-secondary);
      font-size: 15px;
      line-height: 1.6;
      list-style-type: none;
      display: inline-block;
      text-align: left;
    }

    .legal-content ul li {
      margin-bottom: 12px;
      position: relative;
      padding-left: 10px;
    }

    /* Modal Styles */
    .grm-btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      padding: 16px 32px;
      background: var(--primary);
      color: #fff;
      font-weight: 600;
      border-radius: var(--radius-xl);
      border: none;
      cursor: pointer;
      font-size: 16px;
      transition: all 0.3s;
      margin-top: 20px;
    }
    .grm-btn:hover {
      background: var(--primary-dark);
      transform: translateY(-2px);
    }

    .modal-overlay {
      position: fixed;
      inset: 0;
      background: rgba(0,0,0,0.85);
      backdrop-filter: blur(12px);
      z-index: 9999;
      display: none;
      align-items: center;
      justify-content: center;
      padding: 24px;
    }

    .modal-overlay.active {
      display: flex;
    }

    .modal-content {
      width: 100%;
      max-width: 800px;
      max-height: 90vh;
      overflow-y: auto;
      background: var(--bg-primary);
      border: 1px solid var(--border);
      border-radius: var(--radius-lg);
      position: relative;
      display: flex;
      flex-direction: column;
    }

    .modal-bg {
      position: absolute;
      inset: 0;
      z-index: 0;
    }
    .modal-bg img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      opacity: 0.2;
    }

    .modal-inner {
      position: relative;
      z-index: 1;
      padding: 48px;
    }

    .modal-close {
      position: absolute;
      top: 24px;
      right: 24px;
      background: none;
      border: none;
      color: #fff;
      font-size: 28px;
      cursor: pointer;
      z-index: 2;
    }

    .modal-header {
      text-align: center;
      margin-bottom: 40px;
    }

    .modal-header img {
      width: 48px;
      height: 48px;
      margin-bottom: 16px;
    }

    .modal-header h2 {
      font-size: 32px;
      font-weight: 700;
      color: #fff;
      margin-bottom: 16px;
    }

    .modal-header p {
      color: #eee;
      line-height: 1.6;
      font-size: 15px;
    }

    .grm-form {
      display: grid;
      gap: 16px;
    }

    .form-row {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 16px;
    }

    .grm-form input, .grm-form textarea {
      width: 100%;
      padding: 16px;
      background: #fff;
      border: 1px solid #ddd;
      border-radius: 4px;
      font-family: inherit;
      font-size: 15px;
      color: #333;
    }

    .grm-form textarea {
      resize: vertical;
      min-height: 150px;
    }

    .grm-form button {
      background: var(--primary);
      color: #fff;
      border: none;
      padding: 16px 40px;
      font-weight: 700;
      font-size: 16px;
      border-radius: var(--radius-xl);
      cursor: pointer;
      justify-self: center;
      margin-top: 16px;
    }
    @media (max-width: 768px) {
      .form-row { grid-template-columns: 1fr; }
      .modal-inner { padding: 32px 24px; }
    }
  </style>';
  include 'include/header.php'; 
?>

  <!-- Header -->
  <section class="legal-header">
    <div class="container fade-in">
      <h1>Privacy Policy</h1>
    </div>
  </section>

  <!-- Legal Content -->
  <section class="legal-content">
    <div class="container fade-in">
      <p>Ekiti Knowledge Zone ("EKZ", "we", "us", "our") values your personal data and are committed to protecting your privacy whenever you interact with us. Please read the applicable Privacy Policy to understand our policies, processes and procedures regarding the processing of your personal data.</p>
      
      <p>We explain how your personal data is collected, used, managed and transferred by EKZ, and how you can update your personal data with us and exercise your rights in respect of the personal data provided to us.</p>

      <h3>The Personal Data that we collect</h3>
      <p>We collect the personal data that you provide us with, for example, by filling in an online form or registering your details through our website.</p>
      <p>We may also automatically collect some technical information when you visit our website such as your IP address, and information about your visit, such as the pages that you viewed. This information helps us understand visitor interests and helps us improve our website. When you visit our website, the pages that you look at, and a short text file called a cookie, are downloaded to your computer. By visiting and using our website, you agree to our use of cookies in line with EKZ' policies.</p>

      <h3>What purpose do we use your Personal Data for?</h3>
      <p>We may process your personal data to communicate with you, provide you with further information about our service solutions and how we can serve you better, respond to your requests, process your application for employment with EKZ or to fulfil our contractual obligations with you. We may also process your personal data to comply with provisions of applicable laws.</p>

      <h3>Who do we share your Personal Data with?</h3>
      <p>We respect your privacy and we limit disclosure of your personal data to third parties. We do not sell, give or trade any personal data that we obtain from you to any third party for data-mining or marketing purposes. However, we may share your personal data with companies within EKZ or third parties such as service providers engaged by us to provide services to EKZ subject to appropriate data security and protection. We may also share your information where there is a regulatory or statutory obligation to disclose such personal data in accordance with provisions of applicable laws.</p>

      <h3>Security and Retention of your Personal Data</h3>
      <p>Your personal data is kept private and we make every effort to ensure it is secure, including restricting access to personal data held with us on a need to know basis. We require our staff and any third parties who carry out any work on our behalf to comply with appropriate security standards to protect personal data.</p>
      <p>We take appropriate measures to ensure that your personal data is only processed for the minimum period necessary in line with the purposes set out in this Notice or as required by applicable laws, until a time it is no longer required or has no use. Once your personal data is no longer required, we destroy it in a safe and secure manner.</p>

      <h3>What Constitutes your Consent?</h3>
      <p>Where processing of personal data is based on consent, we shall obtain the requisite consent at the time of collection of the data. In this regard, you consent to the processing of your personal data when you access our platforms, or use our services, content, features, technologies or functions offered on our website or other digital platforms.</p>

      <h3>Your Rights</h3>
      <p>EKZ collects personal data only for the purposes identified in this Policy and such information cannot be reused for another purpose that is incompatible with the original purpose.</p>
      <p>You can exercise the following rights with respect to your personal data with EKZ:</p>
      <ul>
        <li>a) request for and access your personal data collected and stored by EKZ;</li>
        <li>b) withdraw consent at any time;</li>
        <li>c) object to automated decision making;</li>
        <li>d) request rectification and modification of personal data kept by EKZ;</li>
        <li>e) request for deletion of your personal data;</li>
        <li>f) be informed of and entitled to provide consent prior to the processing of personal data for purposes other than that for which the personal data were collected;</li>
        <li>g) request that EKZ restricts processing of your personal data; and</li>
        <li>h) request for information regarding any specific processing of your personal data.</li>
      </ul>
      <p>You also have the right to lodge a complaint with the Regulator regarding any issue relating to the processing of your personal data.</p>

      <h3>Changes to our Privacy Policy</h3>
      <p>Due to constant changes in technology and regulatory requirements, we may need to change or update our privacy notices from time to time. You will always be able to find the most recent version of our updated Privacy Notices on this site.</p>

      <h3>Contact & Communication</h3>
      <p>If you would like further information, please contact <strong>ekz@ekitistate.gov.ng</strong></p>

      <button class="grm-btn" id="openGrmModal">
        Grievance Redress<br>Mechanism (GRM)
      </button>

    </div>
  </section>

  <!-- GRM Modal -->
  <div class="modal-overlay" id="grmModal">
    <div class="modal-content">
      <div class="modal-bg">
        <img src="images/infrastructure-dev.png" alt="Infrastructure background">
        <div style="position:absolute;inset:0;background:rgba(0,0,0,0.4);"></div>
      </div>
      <button class="modal-close" id="closeGrmModal"><i class="ph ph-x"></i></button>
      <div class="modal-inner">
        <div class="modal-header">
          <img src="images/favicon-Ekiti-state-knowledge-zone-trans-2024.png" alt="EKZ">
          <h2>Grievance Redress<br>Mechanism (GRM)</h2>
          <p>The Grievance Redress Mechanism (GRM) is an avenue for individuals and communities to submit complaints directly to the EKZ project team if they believe that this project has or will have an adverse effect on them or their community, or their environment. The GRM improves our ability to be responsive and accountable and we are committed to reviewing and addressing all valid grievances submitted via this portal.</p>
        </div>
        <form class="grm-form" onsubmit="event.preventDefault()">
          <div class="form-row">
            <input type="text" placeholder="First Name" required>
            <input type="text" placeholder="Surname" required>
          </div>
          <input type="email" placeholder="Email" required>
          <input type="text" placeholder="Company">
          <textarea placeholder="Message" required></textarea>
          <button type="submit">Submit</button>
        </form>
      </div>
    </div>
  </div>

<?php 
  $extra_js = '
  <script>
    const openGrmModal = document.getElementById(\'openGrmModal\');
    const grmModal = document.getElementById(\'grmModal\');
    const closeGrmModal = document.getElementById(\'closeGrmModal\');

    if (openGrmModal) {
      openGrmModal.addEventListener(\'click\', () => {
        grmModal.classList.add(\'active\');
        document.body.style.overflow = \'hidden\';
      });
    }

    if (closeGrmModal) {
      closeGrmModal.addEventListener(\'click\', () => {
        grmModal.classList.remove(\'active\');
        document.body.style.overflow = \'\';
      });
    }

    if (grmModal) {
      grmModal.addEventListener(\'click\', (e) => {
        if (e.target === grmModal) {
          grmModal.classList.remove(\'active\');
          document.body.style.overflow = \'\';
        }
      });
    }
  </script>';
  include 'include/footer.php'; 
?>
