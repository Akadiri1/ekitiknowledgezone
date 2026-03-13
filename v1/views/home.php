    <?php 
  $active_page = 'home';
  $page_title = 'Ekiti Knowledge Zone — Africa\'s Premier Innovation & Technology Hub';
  $meta_description = 'Ekiti Knowledge Zone (EKZ) is a transformative technology and innovation hub in Ekiti State, Nigeria. Discover opportunities for businesses, investors, and the community.';
  include 'include/header.php'; 
?>

  <!-- Hero Section -->
  <section class="hero" id="hero">
    <!-- Hero Slider (Video + Image) -->
    <div class="hero-slider" id="heroSlider">
      <!-- Slide 1: Video -->
      <div class="hero-slide active">
        <video autoplay muted loop playsinline preload="auto">
          <source src="images/test-video.mp4" type="video/mp4">
        </video>
      </div>
      <!-- Slide 2: Image -->
      <div class="hero-slide">
        <img src="images/new-hero-bg-2.png" alt="Futuristic aerial view of Ekiti Knowledge Zone">
      </div>
    </div>

    <div class="hero-content">
      <!-- Badge commented out as requested -->
      <!--
      <div class="hero-badge">
        <span class="dot"></span>
        Now Open for Investment
      </div>
      -->
      <h1>
        Welcome to<br>
        <span class="gradient-text">Ekiti Knowledge Zone</span>
      </h1>
      <p class="hero-description">
        Africa's next-generation technology and innovation hub — transforming Ekiti State 
        into a beacon of prosperity, knowledge, and groundbreaking innovation.
      </p>
      <div class="hero-actions">
        <a href="#innovation" class="btn btn-primary">
          <i class="ph ph-rocket-launch"></i> Discover EKZ
        </a>
        <a href="#contact" class="btn btn-outline">
          <i class="ph ph-play-circle"></i> Watch Video
        </a>
      </div>
      <div class="hero-stats">
        <div class="hero-stat">
          <div class="number">$80M</div>
          <div class="label">AfDB Investment</div>
        </div>
        <div class="hero-stat">
          <div class="number">10K+</div>
          <div class="label">Jobs Created</div>
        </div>
        <div class="hero-stat">
          <div class="number">FTZ</div>
          <div class="label">Free Trade Zone</div>
        </div>
      </div>

      <!-- Slider Indicators -->
      <div class="slider-indicators" id="sliderIndicators">
        <div class="slider-dot active" data-slide="0"></div>
        <div class="slider-dot" data-slide="1"></div>
      </div>
    </div>
  </section>

  <!-- Innovation Section -->
  <section class="innovation" id="innovation">
    <div class="container">
      <div class="innovation-grid">
        <div class="innovation-visual fade-in-left">
          <img src="images/innovation.png" alt="Digital brain representing innovation at EKZ">
        </div>
        <div class="innovation-content fade-in-right">
          <div class="section-label">About EKZ</div>
          <h2>Where Innovation <span class="gradient-text">Thrives</span></h2>
          <p>
            Welcome to the epicentre of innovation in West Africa. The Ekiti Knowledge Zone (EKZ) is a
            bold, transformative effort to turn Ekiti State into a beacon of prosperity and innovation.
          </p>
          <p>
            Situated in the heart of Nigeria's "Fountain of Knowledge," EKZ will integrate cutting‑edge 
            infrastructure, education, and culture while creating a vibrant community to transform 
            Ekiti State into West Africa's premier technology hub.
          </p>
          <div class="innovation-features">
            <div class="innovation-feature">
              <div class="icon">🏗️</div>
              <div>
                <h4>World-Class Infrastructure</h4>
                <p>State-of-the-art tech parks, research labs, and business incubation centres.</p>
              </div>
            </div>
            <div class="innovation-feature">
              <div class="icon">🎓</div>
              <div>
                <h4>Education & Research</h4>
                <p>Partnering with top universities to drive innovation and skills development.</p>
              </div>
            </div>
            <div class="innovation-feature">
              <div class="icon">🌍</div>
              <div>
                <h4>Free Trade Zone Status</h4>
                <p>Enjoy tax incentives, duty-free imports, and a business-friendly regulatory environment.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Opportunities Section -->
  <section class="opportunities" id="opportunities">
    <div class="container">
      <div class="section-header fade-in">
        <div class="section-label">Opportunities</div>
        <h2 class="section-title">A Hub of <span class="gradient-text">Opportunities</span></h2>
        <p class="section-subtitle">
          EKZ will be a world-class hub attracting diverse local and international companies, 
          unlocking value for investors and businesses alike.
        </p>
      </div>

      <div class="opportunities-grid">
        <div class="opportunity-card fade-in" style="transition-delay: 0.1s">
          <div class="opportunity-image">
            <img src="images/business.png" alt="Modern business hub">
          </div>
          <div class="opportunity-body">
            <div class="opportunity-icon">🚀</div>
            <h3>For Businesses</h3>
            <p>
              Whether you're a budding startup or an established tech company, EKZ offers modern 
              facilities, a competitive ecosystem, and a network of opportunities to thrive.
            </p>
            <a href="#" class="opportunity-link">
              Explore Business Opportunities
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
          </div>
        </div>

        <div class="opportunity-card fade-in" style="transition-delay: 0.2s">
          <div class="opportunity-image">
            <img src="images/investors.png" alt="Investors in modern boardroom">
          </div>
          <div class="opportunity-body">
            <div class="opportunity-icon">💰</div>
            <h3>For Investors</h3>
            <p>
              With robust government support and strategic infrastructure, EKZ represents a 
              compelling investment proposition in Africa's fastest-growing economies.
            </p>
            <a href="#" class="opportunity-link">
              Investment Opportunities
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
          </div>
        </div>

        <div class="opportunity-card fade-in" style="transition-delay: 0.3s">
          <div class="opportunity-image">
            <img src="images/community.png" alt="Community space">
          </div>
          <div class="opportunity-body">
            <div class="opportunity-icon">🤝</div>
            <h3>For the Community</h3>
            <p>
              At the heart of EKZ is a commitment to community development — from green spaces 
              and digital literacy to skill-building and educational partnerships.
            </p>
            <a href="#" class="opportunity-link">
              Community Programs
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- News Section -->
  <section class="news" id="news">
    <div class="container">
      <div class="section-header fade-in">
        <div class="section-label">Latest Updates</div>
        <h2 class="section-title">EKZ in the <span class="gradient-text">News</span></h2>
        <p class="section-subtitle">
          Stay informed about the latest developments, milestones, and announcements from Ekiti Knowledge Zone.
        </p>
      </div>

      <div class="news-grid">
        <div class="news-card fade-in" style="transition-delay: 0.1s">
          <div class="news-image">
            <img src="images/news1.png" alt="EKZ investment signing">
            <span class="news-tag">Investment</span>
          </div>
          <div class="news-body">
            <p class="news-date">February 15, 2026</p>
            <h3>Ekiti Knowledge Zone Set to Transform with $80 Million AfDB Investment</h3>
            <p>The African Development Bank commits $80 million to accelerate the development of EKZ.</p>
            <a href="#" class="news-read-more">
              Read More
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
          </div>
        </div>

        <div class="news-card fade-in" style="transition-delay: 0.2s">
          <div class="news-image">
            <img src="images/business.png" alt="EKZ development">
            <span class="news-tag">Development</span>
          </div>
          <div class="news-body">
            <p class="news-date">January 28, 2026</p>
            <h3>$80 Million Boost for Ekiti Knowledge Zone Development</h3>
            <p>Major construction milestones reached as EKZ breaks ground on phase one.</p>
            <a href="#" class="news-read-more">
              Read More
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
          </div>
        </div>

        <div class="news-card fade-in" style="transition-delay: 0.3s">
          <div class="news-image">
            <img src="images/investors.png" alt="Free Trade Zone">
            <span class="news-tag">Policy</span>
          </div>
          <div class="news-body">
            <p class="news-date">December 10, 2025</p>
            <h3>Free Trade Zone Status Granted to Ekiti Knowledge Zone</h3>
            <p>Nigeria's Federal Government officially grants Free Trade Zone status to EKZ.</p>
            <a href="#" class="news-read-more">
              Read More
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA Section -->
  <section class="cta-section" id="contact">
    <div class="container">
      <div class="cta-card fade-in">
        <h2>Interested in learning more about <span class="gradient-text">EKZ</span>?</h2>
        <p>
          Join Africa's most ambitious innovation project. Whether you're a business, investor, 
          or simply curious — we'd love to hear from you.
        </p>
        <a href="mailto:info@ekitiknowledgezone.com" class="btn btn-primary">
          <i class="ph ph-envelope-simple"></i> Contact Us
        </a>
      </div>
    </div>
  </section>

<?php 
  $extra_js = '
  <script>
    // ===== HERO SLIDER =====
    const slides = document.querySelectorAll(".hero-slide");
    const dots = document.querySelectorAll(".slider-dot");
    let currentSlide = 0;
    let slideInterval;

    function goToSlide(index) {
      slides[currentSlide].classList.remove("active");
      dots[currentSlide].classList.remove("active");
      currentSlide = index;
      slides[currentSlide].classList.add("active");
      dots[currentSlide].classList.add("active");
    }

    function nextSlide() {
      goToSlide((currentSlide + 1) % slides.length);
    }

    function startSlider() {
      slideInterval = setInterval(nextSlide, 6000);
    }

    if (dots.length > 0) {
      dots.forEach(dot => {
        dot.addEventListener("click", () => {
          clearInterval(slideInterval);
          goToSlide(parseInt(dot.dataset.slide));
          startSlider();
        });
      });
      startSlider();
    }

    // ===== COUNTER ANIMATION =====
    function animateCounter(element, target, suffix = "") {
      const isNumber = !isNaN(parseFloat(target));
      if (!isNumber) return;
      let current = 0;
      const increment = target / 60;
      const timer = setInterval(() => {
        current += increment;
        if (current >= target) {
          current = target;
          clearInterval(timer);
        }
        element.textContent = Math.floor(current).toLocaleString() + suffix;
      }, 16);
    }

    const statsObserver = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          const stats = entry.target.querySelectorAll(".hero-stat .number");
          stats.forEach(stat => {
            const text = stat.textContent;
            if (text.includes("$")) {
              animateCounter(stat, 80, "");
              setTimeout(() => { stat.textContent = "$80M"; }, 1100);
            } else if (text.includes("K")) {
              animateCounter(stat, 10, "");
              setTimeout(() => { stat.textContent = "10K+"; }, 1100);
            }
          });
          statsObserver.unobserve(entry.target);
        }
      });
    }, { threshold: 0.5 });

    const heroStats = document.querySelector(".hero-stats");
    if (heroStats) statsObserver.observe(heroStats);
  </script>';
  include 'include/footer.php'; 
?>

</body>
</html>
