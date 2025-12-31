<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Residential Interiors | Livingque Interior Design</title>
    
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Montserrat:wght@300;400;500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Condensed:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        .page-wrapper {
            font-family: 'Montserrat', sans-serif;
            background: #0a0a0a;
            color: #fff;
            min-height: 100vh;
        }

        body {
            background: #0d0d0d;
            color: #ddd;
            line-height: 1.6;
            font-family: 'Roboto Condensed', sans-serif;
        }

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

        /* Fade-in animation */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade {
            opacity: 0;
            animation: fadeInUp 1s ease forwards;
        }

        /* Banner */
        .banner-wrapper {
            height: 400px;
            background: linear-gradient(to bottom, #0a0a0a, #1a1a1a);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            margin: 100px 20px 60px 20px;
            position: relative;
            overflow: hidden;
            border-bottom: 4px solid #d4af37;
        }

        .banner-wrapper::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(212,175,55,0.05) 0%, transparent 50%);
            pointer-events: none;
        }

        .banner-title {
            font-family: 'Playfair Display', serif;
            font-size: 5rem;
            letter-spacing: 6px;
            text-transform: uppercase;
            color: #d4af37;
            text-align: center;
            position: relative;
            z-index: 1;
        }

        .banner-subtitle {
            font-size: 1.8rem;
            color: #bbb;
            margin-top: 20px;
            letter-spacing: 2px;
        }

        /* Main Container */
        .main-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 40px 100px;
        }

        /* Hero Section */
        .hero {
            text-align: center;
            margin-bottom: 100px;
            padding: 0 20px;
        }

        .hero-tagline {
            font-family: 'Playfair Display', serif;
            font-size: 3.2rem;
            color: #d4af37;
            margin-bottom: 30px;
            font-weight: 600;
            line-height: 1.2;
        }

        .hero-description {
            font-size: 1.2rem;
            color: #ccc;
            line-height: 1.9;
            max-width: 1000px;
            margin: 0 auto 40px;
        }

        /* Sections */
        .section {
            margin-bottom: 100px;
            padding: 60px;
            background: rgba(26, 26, 26, 0.6);
            border-radius: 16px;
            border: 1px solid rgba(212, 175, 55, 0.15);
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 2.8rem;
            color: #d4af37;
            margin-bottom: 40px;
            text-align: center;
            position: relative;
        }

        .section-title::after {
            content: '';
            width: 80px;
            height: 3px;
            background: #d4af37;
            position: absolute;
            left: 50%;
            bottom: -15px;
            transform: translateX(-50%);
        }

        /* Image grids */
        .image-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 40px;
            margin-top: 50px;
        }

        .grid-image {
            border-radius: 12px;
            overflow: hidden;
            /* height: 450px; */
            box-shadow: 0 10px 20px rgba(0,0,0,0.4);
        }

        .grid-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.8s ease;
        }

        .grid-image:hover img {
            transform: scale(1.1);
        }

        .extra-images {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
            margin-top: 60px;
        }

        .extra-image {
            border-radius: 12px;
            overflow: hidden;
            /* height: 350px; */
            box-shadow: 0 8px 20px rgba(0,0,0,0.3);
        }

        .extra-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s ease;
        }

        .extra-image:hover img {
            transform: scale(1.08);
        }

        /* Expertise grid */
        .expertise-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 40px;
            margin-top: 50px;
        }

        .expertise-item {
            display: flex;
            gap: 30px;
            background: rgba(0, 0, 0, 0.4);
            padding: 40px;
            border-radius: 12px;
            border-left: 5px solid #d4af37;
            transition: transform 0.3s ease;
        }

        .expertise-item:hover {
            transform: translateX(10px);
        }

        .expertise-img {
            flex: 0 0 250px;
            height: 200px;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }

        .expertise-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .expertise-text {
            flex: 1;
            align-self: center;
        }

        .expertise-text strong {
            font-size: 1.4rem;
            color: #d4af37;
            display: block;
            margin-bottom: 10px;
        }

        /* Process steps */
        .process-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 40px;
            margin-top: 50px;
        }

        .process-item {
            text-align: center;
            padding: 30px;
            background: rgba(0,0,0,0.3);
            border-radius: 12px;
            border: 1px solid rgba(212,175,55,0.1);
        }

        .process-number {
            font-family: 'Playfair Display', serif;
            font-size: 3rem;
            color: #d4af37;
            margin-bottom: 20px;
        }

        /* Function list */
        .function-list {
            list-style: none;
            margin-top: 40px;
        }

        .function-list li {
            font-size: 1.2rem;
            color: #ccc;
            margin-bottom: 20px;
            padding-left: 30px;
            position: relative;
        }

        .function-list li::before {
            content: '•';
            color: #d4af37;
            position: absolute;
            left: 0;
            font-size: 1.5rem;
        }

        /* CTA */
        .cta-text {
            text-align: center;
            font-size: 1.4rem;
            color: #d4af37;
            margin-top: 50px;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .expertise-grid, .image-grid {
                grid-template-columns: 1fr;
            }
            .extra-images {
                grid-template-columns: 1fr 1fr;
            }
            .expertise-item {
                flex-direction: column;
            }
        }

        @media (max-width: 768px) {
            .banner-title {
                font-size: 3.5rem;
            }
            .extra-images {
                grid-template-columns: 1fr;
            }
        }

        /* Additional Responsive Fixes */
        @media (max-width: 640px) {
            header {
                flex-direction: column;
                padding: 15px 20px;
            }

            header h1 {
                font-size: 20px;
                margin-bottom: 10px;
            }

            nav a {
                margin-left: 15px;
                font-size: 14px;
            }

            .banner-wrapper {
                height: 300px;
                margin: 80px 15px 40px 15px;
            }

            .banner-title {
                font-size: 2.5rem;
                letter-spacing: 4px;
            }

            .banner-subtitle {
                font-size: 1.4rem;
            }

            .hero-tagline {
                font-size: 2rem;
            }

            .hero-description {
                font-size: 1rem;
            }

            .section {
                padding: 30px 20px;
                margin-bottom: 60px;
            }

            .section-title {
                font-size: 2rem;
            }

            .extra-images {
                grid-template-columns: 1fr !important;
                gap: 20px;
            }

            .expertise-grid {
                grid-template-columns: 1fr !important;
                gap: 25px;
            }

            .process-grid {
                grid-template-columns: 1fr !important;
                gap: 25px;
            }

            .function-list li {
                font-size: 1rem;
                padding-left: 20px;
            }

            .process-number {
                font-size: 2.2rem;
            }
        }

        @media (max-width: 480px) {
            header {
                padding: 12px 15px;
            }

            header h1 {
                font-size: 18px;
            }

            nav a {
                margin-left: 10px;
                font-size: 13px;
            }

            .banner-wrapper {
                height: 250px;
                margin: 70px 10px 30px 10px;
            }

            .banner-title {
                font-size: 2rem;
            }

            .banner-subtitle {
                font-size: 1.2rem;
            }

            .hero-tagline {
                font-size: 1.6rem;
            }

            .hero-description {
                font-size: 0.95rem;
                line-height: 1.6;
            }

            .section-title {
                font-size: 1.8rem;
            }

            .extra-images, .image-grid, .expertise-grid, .process-grid {
                gap: 15px;
            }

            .extra-image, .grid-image, .expertise-item, .process-item {
                height: auto;
            }
        }

        /* Ensure all images are responsive */
        .grid-image img,
        .extra-image img,
        .expertise-img img {
            width: 100%;
            height: auto;
        }

        /* Footer adjustments for small screens */
        footer {
            padding: 20px 15px;
            text-align: center;
        }
    </style>
</head>

<body class="page-wrapper">

<header>
    <?= view('Common/header') ?>
</header>

<div class="banner-wrapper animate-fade">
    <h1 class="banner-title">Residential</h1>
    <p class="banner-subtitle">Homes Designed Around You</p>
</div>

<div class="main-container">
    
    <!-- Intro Hero -->
    <section class="hero animate-fade" style="animation-delay: 0.2s;">
        <h2 class="hero-tagline">Homes Designed Around You</h2>
        
        <div class="hero-description">
            <p>We create residential interiors that transcend aesthetics spaces that are deeply personal, intuitively functional and enduring in character. From refined contemporary apartments to bespoke luxury villas, we transform houses into thoughtfully curated homes that reflect your lifestyle, values and aspirations.</p>
            
            <p>Every home tells a story. At Livingque, we interpret that story through intelligent planning, hand-selected premium materials and meticulous execution. The result is a living environment that feels effortless, elegant and distinctly yours crafted to be lived in, cherished and experienced every day.</p>
        </div>

        <!-- Hero Images Grid -->
        <div class="image-grid">
            <div class="grid-image">
<img src="<?= base_url('assets/Images/Resedential-Page/1.webp') ?>" alt="Elegant Luxury Living Room 1">
            </div>
            <div class="grid-image">
                <img src="<?= base_url('assets/Images/Resedential-Page/2.webp') ?>" alt="Dark Sophisticated Interior">
            </div>
            <div class="grid-image">
                <img src="<?= base_url('assets/Images/Resedential-Page/3.webp') ?>" alt="Contemporary Family Room">
            </div>
             <div class="grid-image">
                <img src="<?= base_url('assets/Images/Resedential-Page/4.webp') ?>" alt="Contemporary Family Room">
            </div>
        </div>
    </section>

    <!-- Personalized Section -->
    <section class="section animate-fade" style="animation-delay: 0.4s;">
        <h2 class="section-title">Personalized Design. Impeccably Executed.</h2>
        
        <div class="hero-description" style="text-align: center; max-width: 1000px; margin: 0 auto;">
            <p>Our residential interiors are meticulously tailored where every layout, material and finish is thoughtfully aligned with your vision and lifestyle. Whether your preference is refined minimalism, timeless elegance or a sophisticated blend of styles, our designers collaborate closely with you to craft spaces that are distinctly personal and effortlessly refined.</p>
            
            <p>With our comprehensive end-to-end turnkey approach, we manage every detail from concept to completion ensuring a seamless, transparent and stress-free experience while you enjoy the journey of seeing your home come to life.</p>
            
            <p style="font-size: 1.4rem; color: #d4af37; margin-top: 40px;">Book a Design Consultation and take the first step toward a home that truly reflects you.</p>
        </div>

        <div class="extra-images">
            <div class="extra-image">
                <img src="<?= base_url('assets/Images/Resedential-Page/5.webp') ?>" alt="Modern Bedroom">
            </div>
            <div class="extra-image">
                <img src="<?= base_url('assets/Images/Resedential-Page/6.webp') ?>" alt="Luxury Kitchen">
            </div>
            <div class="extra-image">
                <img src="<?= base_url('assets/Images/Resedential-Page/7.webp') ?>" alt="Elegant Bathroom">
            </div>
        </div>
    </section>

    <!-- Expertise Section -->
    <section class="section animate-fade" style="animation-delay: 0.6s;">
        <h2 class="section-title">Our Expertise</h2>
        <h3 style="text-align: center; font-size: 2rem; color: #d4af37; margin-bottom: 40px;">Residential Interiors, Reimagined</h3>
        
        <div class="expertise-grid">
            <div class="expertise-item">
                <div class="expertise-img">
                    <img src="<?= base_url('assets/Images/Resedential-Page/22.webp') ?>" alt="Living & Family Spaces">
                </div>
                <div class="expertise-text">
                    <strong>Living & Family Spaces</strong>
                    Poised environments designed for elevated everyday living.
                </div>
            </div>
            
            <div class="expertise-item">
                <div class="expertise-img">
                    <img src="<?= base_url('assets/Images/Resedential-Page/21.webp') ?>" alt="Kitchens & Dining">
                </div>
                <div class="expertise-text">
                    <strong>Kitchens & Dining</strong>
                    Precisely planned spaces where form meets function.
                </div>
            </div>
            
            <div class="expertise-item">
                <div class="expertise-img">
                    <img src="<?= base_url('assets/Images/Resedential-Page/20.webp') ?>" alt="Bedrooms & Wardrobes">
                </div>
                <div class="expertise-text">
                    <strong>Bedrooms & Wardrobes</strong>
                    Private sanctuaries shaped by comfort, craft and calm.
                </div>
            </div>
            
            <div class="expertise-item">
                <div class="expertise-img">
                    <img src="<?= base_url('assets/Images/Resedential-Page/14.webp') ?>" alt="Bathrooms & Utilities">
                </div>
                <div class="expertise-text">
                    <strong>Bathrooms & Utilities</strong>
                    Refined spaces defined by detail and durability.
                </div>
            </div>
            
            <div class="expertise-item">
                <div class="expertise-img">
                    <img src="<?= base_url('assets/Images/Resedential-Page/15.webp') ?>" alt="Ceilings & Lighting">
                </div>
                <div class="expertise-text">
                    <strong>Ceilings & Lighting</strong>
                    Architectural elements that shape mood and movement.
                </div>
            </div>
            
            <div class="expertise-item">
                <div class="expertise-img">
                    <img src="<?= base_url('assets/Images/Resedential-Page/16.webp') ?>" alt="Bespoke Furniture & Storage">
                </div>
                <div class="expertise-text">
                    <strong>Bespoke Furniture & Storage</strong>
                    Custom pieces, crafted to belong.
                </div>
            </div>
        </div>
    </section>

    <!-- Process Section -->
    <section class="section animate-fade" style="animation-delay: 0.8s;">
        <h2 class="section-title">From Concept to Completion</h2>
        <h3 style="text-align: center; font-size: 2rem; color: #d4af37; margin-bottom: 40px;">A Refined Design Journey</h3>
        
        <div class="process-grid">
            <div class="process-item">
                <div class="process-number">1</div>
                <p>Understanding You<br>Interpreting your lifestyle, preferences and functional needs.</p>
            </div>
            <div class="process-item">
                <div class="process-number">2</div>
                <p>Concept & Visualization<br>Translating ideas into considered design narratives and 3D visuals.</p>
            </div>
            <div class="process-item">
                <div class="process-number">3</div>
                <p>Material Curation & Planning<br>Thoughtful selection of materials with clarity on scope and investment.</p>
            </div>
            <div class="process-item">
                <div class="process-number">4</div>
                <p>Execution & Oversight<br>Precise coordination, craftsmanship and disciplined project management.</p>
            </div>
            <div class="process-item">
                <div class="process-number">5</div>
                <p>Styling & Handover<br>Finishing touches that complete the experience ready to be lived in.</p>
            </div>
        </div>
        
        <p style="text-align: center; margin-top: 40px; font-size: 1.2rem; color: #bbb;">View Our Design Process.</p>

        <div class="image-grid" style="margin-top: 60px;">
            <div class="grid-image">
                <img src="<?= base_url('assets/Images/Resedential-Page/8.webp') ?>" alt="3D Visualization">
            </div>
            <div class="grid-image">
                <img src="<?= base_url('assets/Images/Resedential-Page/9.webp') ?>" alt="Luxury Interior Rendering">
            </div>
        </div>
    </section>

    <!-- Function Section -->
    <section class="section animate-fade" style="animation-delay: 1s; background: rgba(212, 175, 55, 0.08);">
        <h2 class="section-title">Where Beauty Meets Function</h2>
        
        <div class="hero-description" style="text-align: center; max-width: 900px; margin: 0 auto 40px;">
            <p>We believe exceptional interiors are both visually compelling and intuitively livable. Every design is guided by clarity, comfort and performance.</p>
        </div>
        
        <ul class="function-list" style="max-width: 800px; margin: 0 auto;">
            <li>Intelligent Space Planning<br>Spaces shaped for flow, balance and everyday ease.</li>
            <li>Light & Ventilation<br>Natural light and air thoughtfully harnessed to enhance well-being.</li>
            <li>Enduring Materials<br>Carefully selected finishes chosen for longevity and refinement.</li>
            <li>Ergonomic Design<br>Layouts that feel effortless, practical and precise.</li>
        </ul>

        <div class="extra-images">
            <div class="extra-image">
                <img src="<?= base_url('assets/Images/Resedential-Page/11.webp') ?>" alt="Intelligent Space Planning">
            </div>
            <div class="extra-image">
                <img src="<?= base_url('assets/Images/Resedential-Page/12.webp') ?>" alt="Quiet Luxury Flow">
            </div>
            <div class="extra-image">
                <img src="<?= base_url('assets/Images/Resedential-Page/13.webp') ?>" alt="Enduring Storage">
            </div>
        </div>
    </section>

    <!-- Final CTA -->
    <section class="hero animate-fade" style="animation-delay: 1.2s;">
        <p class="cta-text">
            Whether you are shaping a new residence or refining an existing one, Livingque partners with you to craft interiors that inspire, endure and elevate everyday living.<br><br>
            Begin the Conversation
        </p>
    </section>

</div>

<footer><?= $this->include('common/footer') ?></footer>

<!-- Scroll trigger for animations -->
<script>
    document.addEventListener('scroll', function() {
        document.querySelectorAll('.animate-fade').forEach(el => {
            if (el.getBoundingClientRect().top < window.innerHeight * 0.8) {
                el.style.opacity = 1;
                el.style.transform = 'translateY(0)';
            }
        });
    });
</script>

</body>
</html>
