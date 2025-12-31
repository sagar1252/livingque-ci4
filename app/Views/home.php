<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Roboto+Condensed:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">

  <title>Livingque | Premium Turnkey Interior Solutions</title>
  <link href="https://fonts.googleapis.com/css2?family=Amaranth&family=Bree+Serif&display=swap" rel="stylesheet">
 

  <style>
  
    /* HEADER */
    header {
      position: fixed;
      top:0; left:0;
      width:100%;
      background: rgba(0,0,0,0.85);
      padding:20px 40px;
      display:flex;
      justify-content:space-between;
      align-items:center;
      z-index:100;
      transition: background 0.3s ease;
    }
    header h1 {
      font-family:'Bree Serif', serif;
      font-size:24px;
      color:#FFD700;
      cursor:pointer;
    }
    nav {display:flex; align-items:center;}
    nav a {
      color:#FFD700;
      margin-left:20px;
      text-decoration:none;
      font-size:16px;
      transition: color 0.3s ease;
    }
    nav a:hover {color:#fff;}

    /* HERO */
    .hero {
      height:100vh;
      background:url('images/hero.jpg') center/cover no-repeat;
      display:flex;
      flex-direction:column;
      align-items:center;
      justify-content:center;
      text-align:center;
      color:white;
      padding:0 20px;
    }
    .hero h2 {font-size:48px; letter-spacing:2px; margin-bottom:20px;}
    .hero p {font-size:20px; max-width:700px; margin-bottom:30px;}
    .hero a {padding:12px 25px; background:#FFD700; color:#0d0d0d; text-decoration:none; font-weight:bold; border-radius:5px; transition:0.3s;}
    .hero a:hover {background:#fff;}

    /* SECTIONS */
    section {padding:80px 10%;}
    h2 {font-family:'Bree Serif', serif; font-size:32px; color:#FFD700; margin-bottom:20px;}
    p {color:#bbb; margin-bottom:15px; max-width:750px;}
    .btn {display:inline-block; padding:10px 20px; background:#FFD700; color:#0d0d0d; text-decoration:none; border-radius:5px; margin-top:15px; transition:0.3s;}
    .btn:hover {background:#fff;}

    /* STATS */
    .stats {display:flex; gap:30px; flex-wrap:wrap; margin-top:30px;}
    .stat {flex:1; text-align:center;}
    .stat h3 {color:#FFD700; font-size:28px;}

    /* CARDS */
    .services, .projects, .testimonials, .faqs {display:grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap:30px;}
    .card {background:#1a1a1a; border-radius:10px; overflow:hidden; transition:transform 0.3s ease;}
    .card:hover {transform:scale(1.03);}
    .card img {width:100%; display:block;}
    .card-content {padding:20px;}
    .card-content h3 {color:#FFD700; margin-bottom:10px;}
    .card-content p {color:#ccc;}

    /* PROCESS */
    .process {display:flex; gap:20px; flex-wrap:wrap; margin-top:30px;}
    .process-step {flex:1; background:#1a1a1a; padding:20px; border-radius:10px; text-align:center;}
    .process-step h3 {color:#FFD700; margin-bottom:10px;}
    .process-step p {color:#ccc;}

    /* TESTIMONIAL */
    .testimonial {background:#1a1a1a; padding:20px; border-radius:10px; color:#ccc;}
    .testimonial p {font-style:italic; margin-bottom:10px;}
    .testimonial strong {color:#FFD700;}

    /* FAQ */
    .faq {background:#1a1a1a; padding:15px; border-radius:10px;}
    .faq p {margin-top:5px;}

    /* FOOTER */
    footer {background:#111; padding:40px; text-align:center; color:#666;}
    footer a {color:#FFD700; text-decoration:none;}

    /* WHATSAPP BUTTON */
    .whatsapp-button {position:fixed; bottom:20px; right:20px; background:#25D366; color:white; padding:12px 20px; border-radius:50px; text-decoration:none; font-weight:bold; z-index:100;}

    /* RESPONSIVE */
    @media(max-width:768px){
      header {padding:15px 20px;}
      .hero h2 {font-size:36px;}
      .hero p {font-size:18px;}
      nav a {margin-left:10px; font-size:14px;}
    }
  </style>
</head>
<body>

  <!-- HEADER -->
  <header>
    <?= $this->include('common/header') ?>
  </header>


  <!-- HERO -->
  <div class="hero" id="hero" style="margin-top:80px;">
    <?= $this->include('sections/home_slider') ?>
</div>


  <!-- ABOUT -->
<section class="home-about-section" id="about">
  <div class="home-about-container">
    <!-- LEFT CONTENT -->
    <div class="home-about-content">
      <h2 class="home-about-title">Premium Interior Design & Turnkey Solutions</h2>
      <p class="home-about-subtitle">Designing Elegant Spaces. Delivering Seamless Execution.</p>
      
      <!-- Divider -->
      
      <p>
        Livingque is a premium interior design and turnkey solutions company in Bangalore,
        specializing in residential, office and commercial projects. We transform spaces
        with thoughtful design, superior craftsmanship and end-to-end project execution.
      </p>
      <p>
        <strong>Where Design Meets Precision:</strong> We believe great interiors are a balance
        of aesthetics, functionality and flawless execution. With over a decade of experience,
        we deliver tailored interior solutions that reflect lifestyle, brand identity and
        long-term value.
      </p>
      
      <!-- Buttons -->
      <div class="home-about-buttons">
        <a href="<?= base_url('/about')?>" class="home-about-btn primary-btn">Know More About Us</a>
        <a href="tel:+91 9035278279" class="home-about-btn secondary-btn">Call Us Now</a>
      </div>
    </div>
    
    <!-- RIGHT IMAGE (Single large image) -->
    <div class="home-about-images">
      <div class="home-about-image-single">
        <img src="<?= base_url('assets/Images/Commercial-Page/5.webp') ?>" 
             alt="Premium luxury modern living room interior design with elegant furniture and sophisticated lighting">
      </div>
    </div>
  </div>
</section>
  <!-- SERVICES -->
 
  <div class="service" id="service">
    <?= $this->include('sections/Home_service') ?>
</div>

    
  <!-- Counter -->

  <!-- COUNTER SECTION -->
<!-- COUNTER SECTION -->
<section class="home-counter">
  <div class="home-counter-container">
    <div class="home-counter-item">
      <h3 class="counter" data-target="10">0+</h3>
      <p>Years Experience</p>
    </div>
    <div class="home-counter-item">
      <h3 class="counter" data-target="30">0+</h3>
      <p>Completed Offices</p>
    </div>
    <div class="home-counter-item">
      <h3 class="counter" data-target="40">0+</h3>
      <p>Residential Projects</p>
    </div>
    <div class="home-counter-item">
      <h3 class="counter" data-target="200">0+</h3>
      <p>Custom Furniture Pieces</p>
    </div>
  </div>
</section>

 


  <!-- HOW IT WORKS -->
<!-- HOW IT WORKS -->
<!-- HOW IT WORKS -->
<section class="home-process" id="process">
  <div class="home-process-container">
    <div class="home-process-header">
      <div class="title-wrapper">
        <span class="section-badge">PROCESS</span>
        <h2 class="home-process-title">How It Works</h2>
        <p class="home-process-subtitle">A Simple Process. <span class="highlight">Exceptional Results.</span></p>
      </div>
    </div>
    
    <div class="process-line-wrapper">
      <div class="animated-line"></div>
      <div class="home-process-steps">
        <!-- Step 1 -->
        <div class="home-process-step" data-step="1">
          <div class="step-number">01</div>
          <div class="step-icon-wrapper">
            <div class="step-icon-bg"></div>
            <span class="step-icon">📐</span>
          </div>
          <h3 class="step-title">Discover</h3>
          <p class="step-description">We begin by understanding your vision, lifestyle, workflow and budget.</p>
          <div class="step-progress"></div>
        </div>
        
        <!-- Step 2 -->
        <div class="home-process-step" data-step="2">
          <div class="step-number">02</div>
          <div class="step-icon-wrapper">
            <div class="step-icon-bg"></div>
            <span class="step-icon">🎨</span>
          </div>
          <h3 class="step-title">Design</h3>
          <p class="step-description">Our team develops concepts, layouts and 3D visualizations aligned with your goals.</p>
          <div class="step-progress"></div>
        </div>
        
        <!-- Step 3 -->
        <div class="home-process-step" data-step="3">
          <div class="step-number">03</div>
          <div class="step-icon-wrapper">
            <div class="step-icon-bg"></div>
            <span class="step-icon">📋</span>
          </div>
          <h3 class="step-title">Plan</h3>
          <p class="step-description">Materials, timelines and costs are finalized with complete transparency.</p>
          <div class="step-progress"></div>
        </div>
        
        <!-- Step 4 -->
        <div class="home-process-step" data-step="4">
          <div class="step-number">04</div>
          <div class="step-icon-wrapper">
            <div class="step-icon-bg"></div>
            <span class="step-icon">🔨</span>
          </div>
          <h3 class="step-title">Build</h3>
          <p class="step-description">Execution is managed end-to-end with strict quality and site supervision.</p>
          <div class="step-progress"></div>
        </div>
        
        <!-- Step 5 -->
        <div class="home-process-step" data-step="5">
          <div class="step-number">05</div>
          <div class="step-icon-wrapper">
            <div class="step-icon-bg"></div>
            <span class="step-icon">🏠</span>
          </div>
          <h3 class="step-title">Deliver</h3>
          <p class="step-description">Final inspection, detailing and on-time handover ready to move in.</p>
          <div class="step-progress"></div>
        </div>
      </div>
    </div>
  </div>
</section>


  <!-- PROJECTS -->
  <!-- WHY CHOOSE US -->
  
<!-- WHY CHOOSE US -->
<section class="home-why-section" id="why-choose-us">
  <div class="home-why-container">

    <div class="home-why-header">
      <span class="why-badge">WHY LIVINGQUE</span>
      <h2 class="home-why-title">Why Choose Livingque</h2>
      <p class="home-why-subtitle">
        Premium design. Transparent process. Timely delivery.
      </p>
    </div>

    <div class="home-why-grid">

      <div class="home-why-card">
        <div class="why-icon">🎯</div>
        <h3>Tailored Designs</h3>
        <p>
          Every space is designed around your lifestyle, taste and functional needs.
        </p>
      </div>

      <div class="home-why-card">
        <div class="why-icon">🛠️</div>
        <h3>End-to-End Execution</h3>
        <p>
          From concept to handover, we manage everything with precision and care.
        </p>
      </div>

      <div class="home-why-card">
        <div class="why-icon">📐</div>
        <h3>Expert Team</h3>
        <p>
          Designers, engineers and craftsmen with years of real-world experience.
        </p>
      </div>

      <div class="home-why-card">
        <div class="why-icon">⏱️</div>
        <h3>On-Time Delivery</h3>
        <p>
          Clear timelines, transparent planning and disciplined execution.
        </p>
      </div>

      <div class="home-why-card">
        <div class="why-icon">💎</div>
        <h3>Premium Materials</h3>
        <p>
          High-quality materials, finishes and fittings that last for years.
        </p>
      </div>

      <div class="home-why-card">
        <div class="why-icon">🤝</div>
        <h3>Trusted Support</h3>
        <p>
          Clear communication, dedicated support and post-handover assistance.
        </p>
      </div>

    </div>
  </div>
</section>

  <!-- FAQS -->
  <!-- ================= FAQ SECTION ================= -->
<section class="home-faq-section" id="faq">
  <div class="home-faq-container">
    
    <div class="home-faq-header">
      <span class="faq-badge">FAQ</span>
      <h2 class="home-faq-title">Frequently Asked Questions</h2>
      <p class="home-faq-subtitle">
        Have questions? Find answers to common queries about our interior design process.
      </p>
    </div>

    <div class="home-faq-grid">
      
      <!-- FAQ Item 1 -->
      <div class="home-faq-item">
        <div class="faq-question">
          <h3>Do you offer complete turnkey interior solutions?</h3>
          <span class="faq-toggle">+</span>
        </div>
        <div class="faq-answer">
          <p>Yes. We manage everything from design and procurement to execution and final handover, providing a seamless, stress-free experience.</p>
        </div>
      </div>

      <!-- FAQ Item 2 -->
      <div class="home-faq-item">
        <div class="faq-question">
          <h3>Can I customize the design and materials?</h3>
          <span class="faq-toggle">+</span>
        </div>
        <div class="faq-answer">
          <p>Absolutely. Every Livingque project is fully customized to your preferences, lifestyle, and budget. We work with a wide range of materials and finishes.</p>
        </div>
      </div>

      <!-- FAQ Item 3 -->
      <div class="home-faq-item">
        <div class="faq-question">
          <h3>How long does a typical interior project take?</h3>
          <span class="faq-toggle">+</span>
        </div>
        <div class="faq-answer">
          <p>Timelines vary by scope but we commit to clear schedules and on-time delivery. Residential projects typically take 6-12 weeks, commercial projects 8-16 weeks.</p>
        </div>
      </div>

      <!-- FAQ Item 4 -->
      <div class="home-faq-item">
        <div class="faq-question">
          <h3>Do you handle both residential and commercial projects?</h3>
          <span class="faq-toggle">+</span>
        </div>
        <div class="faq-answer">
          <p>Yes. We specialize in residential interiors, office interiors and commercial fit-outs. Our team has expertise across all project types.</p>
        </div>
      </div>

      <!-- FAQ Item 5 -->
      <div class="home-faq-item">
        <div class="faq-question">
          <h3>What is included in your turnkey package?</h3>
          <span class="faq-toggle">+</span>
        </div>
        <div class="faq-answer">
          <p>Our turnkey package includes space planning, 3D design, material selection, procurement, installation, quality checks, and final handover with post-completion support.</p>
        </div>
      </div>

      <!-- FAQ Item 6 -->
      <div class="home-faq-item">
        <div class="faq-question">
          <h3>Do you provide post-project support?</h3>
          <span class="faq-toggle">+</span>
        </div>
        <div class="faq-answer">
          <p>Yes. We offer 12 months of post-completion support for any issues related to workmanship or materials used in your project.</p>
        </div>
      </div>

    </div>

    <div class="faq-cta">
      <p>Still have questions? <a href="#contact">Contact us directly</a> for personalized assistance.</p>
    </div>

  </div>
</section>

  <!-- TESTIMONIALS -->
  
  <!-- TESTIMONIALS -->
<section class="home-testimonials-section" id="testimonials">
  <div class="testimonials-background">
    <div class="testimonial-overlay"></div>
    <img src="https://images.unsplash.com/photo-1616587226154-91eab0a51dc7?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80" 
         alt="Modern interior design background" class="bg-image">
  </div>
  
  <div class="home-testimonials-container">
    <div class="home-testimonials-header">
      <span class="testimonials-badge">TESTIMONIALS</span>
      <h2 class="home-testimonials-title">What Our Clients Say</h2>
      <p class="home-testimonials-subtitle">
        Real stories from happy homeowners and businesses
      </p>
    </div>

    <div class="testimonials-slider">
      <div class="slider-track">
        <!-- Testimonial 1 -->
        <div class="testimonial-slide active">
          <div class="testimonial-content">
            <div class="quote-icon">❝</div>
            <p class="testimonial-text">
              Livingque handled our home interiors from start to finish with complete professionalism. 
              The design was elegant, the execution was flawless and the delivery was right on schedule. 
              We couldn't have asked for a better experience.
            </p>
            <div class="testimonial-author">
              <div class="author-details">
                <strong>Homeowner</strong>
                <span>Bangalore</span>
              </div>
              <div class="rating">★★★★★</div>
            </div>
          </div>
        </div>

        <!-- Testimonial 2 -->
        <div class="testimonial-slide">
          <div class="testimonial-content">
            <div class="quote-icon">❝</div>
            <p class="testimonial-text">
              Our office interior was executed exactly as envisioned. Livingque understood our brand, 
              workflow and future needs, delivering a workspace that looks premium and works efficiently. 
              Highly recommended for office interiors.
            </p>
            <div class="testimonial-author">
              <div class="author-details">
                <strong>Business Owner</strong>
                <span>Commercial Client</span>
              </div>
              <div class="rating">★★★★★</div>
            </div>
          </div>
        </div>

        <!-- Testimonial 3 -->
        <div class="testimonial-slide">
          <div class="testimonial-content">
            <div class="quote-icon">❝</div>
            <p class="testimonial-text">
              What impressed us most was Livingque's transparency and attention to detail. 
              From material selection to final handover, everything was clearly communicated 
              and professionally managed. The quality truly stands out.
            </p>
            <div class="testimonial-author">
              <div class="author-details">
                <strong>Residential Client</strong>
                <span>Bangalore</span>
              </div>
              <div class="rating">★★★★★</div>
            </div>
          </div>
        </div>

        <!-- Testimonial 4 -->
        <div class="testimonial-slide">
          <div class="testimonial-content">
            <div class="quote-icon">❝</div>
            <p class="testimonial-text">
              We chose Livingque for their turnkey interior solutions and it was the right decision. 
              Having a single point of contact made the entire project smooth and hassle free. 
              The final outcome exceeded our expectations.
            </p>
            <div class="testimonial-author">
              <div class="author-details">
                <strong>Commercial Project Client</strong>
                <span>Corporate Office</span>
              </div>
              <div class="rating">★★★★★</div>
            </div>
          </div>
        </div>

        <!-- Testimonial 5 -->
        <div class="testimonial-slide">
          <div class="testimonial-content">
            <div class="quote-icon">❝</div>
            <p class="testimonial-text">
              Livingque transformed our space into something elegant, functional and timeless. 
              Their design sensibility, craftsmanship and commitment to quality are evident 
              in every detail. A team you can truly trust.
            </p>
            <div class="testimonial-author">
              <div class="author-details">
                <strong>Home & Office Client</strong>
                <span>Bangalore</span>
              </div>
              <div class="rating">★★★★★</div>
            </div>
          </div>
        </div>
      </div>

      <!-- Navigation Dots -->
      <div class="slider-dots">
        <span class="dot active" data-slide="0"></span>
        <span class="dot" data-slide="1"></span>
        <span class="dot" data-slide="2"></span>
        <span class="dot" data-slide="3"></span>
        <span class="dot" data-slide="4"></span>
      </div>

      <!-- Navigation Arrows -->
      <button class="slider-arrow prev-arrow">‹</button>
      <button class="slider-arrow next-arrow">›</button>
    </div>
  </div>
</section>

  <!-- CONTACT -->
 

  <footer>
<?= $this->include('common/footer') ?>
  </footer>

<script src="<?= base_url('assets/js/script.js') ?>"></script>
<script>
// Testimonials Slider
document.addEventListener('DOMContentLoaded', function() {
  const track = document.querySelector('.slider-track');
  const slides = document.querySelectorAll('.testimonial-slide');
  const dots = document.querySelectorAll('.dot');
  const prevBtn = document.querySelector('.prev-arrow');
  const nextBtn = document.querySelector('.next-arrow');
  
  let currentSlide = 0;
  const totalSlides = slides.length;
  
  // Initialize slider
  function updateSlider() {
    track.style.transform = `translateX(-${currentSlide * 100}%)`;
    
    // Update dots
    dots.forEach((dot, index) => {
      dot.classList.toggle('active', index === currentSlide);
    });
    
    // Update slides
    slides.forEach((slide, index) => {
      slide.classList.toggle('active', index === currentSlide);
    });
  }
  
  // Next slide
  function nextSlide() {
    currentSlide = (currentSlide + 1) % totalSlides;
    updateSlider();
  }
  
  // Previous slide
  function prevSlide() {
    currentSlide = (currentSlide - 1 + totalSlides) % totalSlides;
    updateSlider();
  }
  
  // Auto slide every 5 seconds
  let slideInterval = setInterval(nextSlide, 5000);
  
  // Event listeners for arrows
  nextBtn.addEventListener('click', () => {
    clearInterval(slideInterval);
    nextSlide();
    slideInterval = setInterval(nextSlide, 5000);
  });
  
  prevBtn.addEventListener('click', () => {
    clearInterval(slideInterval);
    prevSlide();
    slideInterval = setInterval(nextSlide, 5000);
  });
  
  // Event listeners for dots
  dots.forEach((dot, index) => {
    dot.addEventListener('click', () => {
      clearInterval(slideInterval);
      currentSlide = index;
      updateSlider();
      slideInterval = setInterval(nextSlide, 5000);
    });
  });
  
  // Pause auto-slide on hover
  const slider = document.querySelector('.testimonials-slider');
  slider.addEventListener('mouseenter', () => {
    clearInterval(slideInterval);
  });
  
  slider.addEventListener('mouseleave', () => {
    slideInterval = setInterval(nextSlide, 5000);
  });
  
  // Initialize
  updateSlider();
});
</script>

</body>
</html>
