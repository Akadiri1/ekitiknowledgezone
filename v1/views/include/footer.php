  <!-- Footer -->
  <footer class="footer">
    <div class="container">
      <div class="footer-grid">
        <div class="footer-brand">
          <a href="home" class="nav-logo">
            <img src="images/favicon-Ekiti-state-knowledge-zone-trans-2024.png" alt="EKZ Logo" class="logo-img">
            <div class="logo-text">
              <span class="brand">Ekiti Knowledge Zone</span>
              <span class="tagline">Innovation Hub</span>
            </div>
          </a>
          <p>
            Transforming Ekiti State into West Africa's premier technology and innovation 
            hub through world-class infrastructure and collaborative partnerships.
          </p>
          <div class="footer-socials">
            <a href="#" aria-label="Facebook"><i class="ph ph-facebook-logo"></i></a>
            <a href="#" aria-label="Instagram"><i class="ph ph-instagram-logo"></i></a>
            <a href="#" aria-label="LinkedIn"><i class="ph ph-linkedin-logo"></i></a>
          </div>
        </div>

        <div class="footer-col">
          <h4>Quick Links</h4>
          <ul>
            <li><a href="home">Home</a></li>
            <li><a href="about">About Us</a></li>
            <li><a href="tenant-opportunity">Opportunities</a></li>
            <li><a href="community-hub">Community Hub</a></li>
            <li><a href="news">News & Events</a></li>
          </ul>
        </div>

        <div class="footer-col">
          <h4>Resources</h4>
          <ul>
            <li><a href="#">Investment Guide</a></li>
            <li><a href="#">Business Directory</a></li>
            <li><a href="community-hub">Community Hub</a></li>
            <li><a href="#">Media Kit</a></li>
            <li><a href="#">FAQs</a></li>
          </ul>
        </div>

        <div class="footer-col footer-newsletter">
          <h4>Stay Updated</h4>
          <p>Subscribe to our newsletter for the latest news and investment opportunities.</p>
          <form class="newsletter-form" onsubmit="event.preventDefault()">
            <input type="email" placeholder="Your email address" required>
            <button type="submit">Subscribe</button>
          </form>
        </div>
      </div>

      <div class="footer-bottom">
        <p>&copy; <?php echo date("Y"); ?> Ekiti Knowledge Zone. All Rights Reserved.</p>
        <div class="footer-bottom-links">
          <a href="privacy-policy">Privacy Policy</a>
          <a href="terms-of-service">Terms of Service</a>
        </div>
      </div>
    </div>
  </footer>

  <script>
    // ===== THEME TOGGLE =====
    const themeToggle = document.getElementById('themeToggle');
    const html = document.documentElement;

    // Check saved preference
    const savedTheme = localStorage.getItem('ekz-theme') || 'dark';
    html.setAttribute('data-theme', savedTheme);

    themeToggle.addEventListener('click', () => {
      const current = html.getAttribute('data-theme');
      const next = current === 'dark' ? 'light' : 'dark';
      html.setAttribute('data-theme', next);
      localStorage.setItem('ekz-theme', next);
    });

    // ===== NAVBAR SCROLL EFFECT =====
    const navbar = document.getElementById('navbar');
    window.addEventListener('scroll', () => {
      navbar.classList.toggle('scrolled', window.scrollY > 50);
    });

    // ===== MOBILE NAVIGATION =====
    const navToggle = document.getElementById('navToggle');
    const navLinks = document.getElementById('navLinks');
    const navOverlay = document.getElementById('navOverlay');

    function toggleNav() {
      navToggle.classList.toggle('active');
      navLinks.classList.toggle('open');
      navOverlay.classList.toggle('active');
      document.body.style.overflow = navLinks.classList.contains('open') ? 'hidden' : '';
    }

    if (navToggle) navToggle.addEventListener('click', toggleNav);
    if (navOverlay) navOverlay.addEventListener('click', toggleNav);

    if (navLinks) {
      navLinks.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', () => {
          if (navLinks.classList.contains('open')) toggleNav();
        });
      });
    }

    // ===== SEARCH OVERLAY =====
    const searchBtn = document.getElementById('searchBtn');
    const searchOverlay = document.getElementById('searchOverlay');
    const closeSearch = document.getElementById('closeSearch');
    const searchInput = document.getElementById('searchInput');

    function openSearch() {
      if (searchOverlay) searchOverlay.classList.add('active');
      document.body.style.overflow = 'hidden';
      if (searchInput) setTimeout(() => searchInput.focus(), 300);
    }

    function hideSearch() {
      if (searchOverlay) searchOverlay.classList.remove('active');
      if (navLinks && !navLinks.classList.contains('open')) {
        document.body.style.overflow = '';
      }
    }

    if (searchBtn) searchBtn.addEventListener('click', openSearch);
    if (closeSearch) closeSearch.addEventListener('click', hideSearch);
    if (searchOverlay) {
      searchOverlay.addEventListener('click', (e) => {
        if (e.target === searchOverlay) hideSearch();
      });
    }

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && searchOverlay && searchOverlay.classList.contains('active')) hideSearch();
    });

    // ===== SCROLL REVEAL ANIMATIONS =====
    const observerOptions = {
      threshold: 0.15,
      rootMargin: '0px 0px -60px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
          observer.unobserve(entry.target);
        }
      });
    }, observerOptions);

    document.querySelectorAll('.fade-in, .fade-in-left, .fade-in-right').forEach(el => {
      observer.observe(el);
    });

    // ===== SMOOTH SCROLL =====
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function(e) {
        e.preventDefault();
        const href = this.getAttribute('href');
        if (href === '#') return;
        const target = document.querySelector(href);
        if (target) {
          const offset = 80;
          const pos = target.getBoundingClientRect().top + window.scrollY - offset;
          window.scrollTo({ top: pos, behavior: 'smooth' });
        }
      });
    });
  </script>
  <?php if (isset($extra_js)) echo $extra_js; ?>
</body>
</html>
