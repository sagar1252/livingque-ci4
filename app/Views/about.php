<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | Livingque Interior Design</title>
    
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Montserrat:wght@300;400;500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Condensed:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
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

        .about-page-wrapper {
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

        /* New Banner - Solid with gold accent, no background image */
        .about-banner-wrapper {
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

        .about-banner-wrapper::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(212,175,55,0.05) 0%, transparent 50%);
            pointer-events: none;
        }

        .about-banner-title {
            font-family: 'Playfair Display', serif;
            font-size: 5rem;
            letter-spacing: 6px;
            text-transform: uppercase;
            color: #d4af37;
            text-align: center;
            position: relative;
            z-index: 1;
        }

        .about-banner-subtitle {
            font-size: 1.8rem;
            color: #bbb;
            margin-top: 20px;
            letter-spacing: 2px;
        }

        /* Main Container */
        .about-main-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 40px 100px;
        }

        /* Hero Section */
        .about-hero {
            text-align: center;
            margin-bottom: 100px;
            padding: 0 20px;
        }

        .about-hero-tagline {
            font-family: 'Playfair Display', serif;
            font-size: 3.2rem;
            color: #d4af37;
            margin-bottom: 30px;
            font-weight: 600;
            line-height: 1.2;
        }

        .about-hero-subtitle {
            font-size: 1.6rem;
            color: #bbb;
            margin-bottom: 50px;
            font-weight: 300;
        }

        .about-hero-description {
            font-size: 1.2rem;
            color: #ccc;
            line-height: 1.9;
            max-width: 1000px;
            margin: 0 auto;
            text-align: left;
        }

        /* Sections */
        .about-section {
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

        /* Excellence Section - Added more images, alternating layout */
        .excellence-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
        }

        .excellence-text {
            font-size: 1.2rem;
            line-height: 1.9;
            color: #ccc;
        }

        .excellence-image {
            border-radius: 12px;
            overflow: hidden;
            height: 450px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.4);
        }

        .excellence-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.8s ease;
        }

        .excellence-image:hover img {
            transform: scale(1.1);
        }

        /* Added extra image rows */
        .extra-images {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
            margin-top: 60px;
        }

        .extra-image {
            border-radius: 12px;
            overflow: hidden;
            height: 300px;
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

        /* Stats Section */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 40px;
            margin-top: 50px;
        }

        .stat-item {
            background: rgba(0, 0, 0, 0.4);
            padding: 40px;
            border-radius: 12px;
            border: 1px solid rgba(212, 175, 55, 0.2);
            transition: all 0.4s ease;
        }

        .stat-item:hover {
            transform: translateY(-15px);
            border-color: #d4af37;
            background: rgba(212, 175, 55, 0.05);
        }

        .stat-number {
            font-family: 'Playfair Display', serif;
            font-size: 3.5rem;
            color: #d4af37;
            font-weight: 700;
        }

        /* Expertise Section - Added images */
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
            flex: 0 0 200px;
            height: 150px;
            border-radius: 8px;
            overflow: hidden;
        }

        .expertise-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .expertise-content {
            flex: 1;
        }

        /* Vision Mission */
        .vm-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            margin-top: 50px;
        }

        /* Ethos */
        .ethos-content {
            text-align: center;
            max-width: 900px;
            margin: 0 auto;
        }

        .ethos-text {
            font-size: 1.4rem;
            color: #ddd;
            line-height: 2;
            font-style: italic;
        }

        /* === Responsive CSS === */
        @media (max-width: 1024px) {
            .excellence-grid, .vm-grid, .expertise-grid, .stats-grid {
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
            .about-banner-title {
                font-size: 3.5rem;
            }
            .extra-images {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 575px) {
            header {
                padding: 15px 20px;
                flex-direction: column;
                align-items: flex-start;
            }

            header h1 {
                font-size: 20px;
                margin-bottom: 10px;
            }

            nav a {
                margin-left: 0;
                margin-right: 15px;
                font-size: 14px;
            }

            .about-banner-wrapper {
                margin: 80px 10px 40px 10px;
                height: 300px;
            }

            .about-banner-title {
                font-size: 2.5rem;
                letter-spacing: 3px;
            }

            .about-banner-subtitle {
                font-size: 1.4rem;
            }

            .about-hero-tagline {
                font-size: 2rem;
            }

            .about-hero-subtitle {
                font-size: 1.2rem;
            }

            .about-hero-description {
                font-size: 1rem;
            }

            .about-section {
                padding: 30px 15px;
            }

            .section-title {
                font-size: 2rem;
            }

            .extra-images {
                grid-template-columns: 1fr;
            }

            .stats-grid {
                grid-template-columns: 1fr 1fr;
            }

            .stat-item {
                padding: 25px 20px;
            }

            .stat-number {
                font-size: 2.5rem;
            }

            .expertise-item {
                flex-direction: column;
                gap: 20px;
            }

            .expertise-img {
                flex: 1 1 100%;
                height: 200px;
            }

            .ethos-text {
                font-size: 1.2rem;
            }
        }
    </style>
</head>

<body class="about-page-wrapper">

<header>
    <?= view('Common/header') ?>
</header>

<div class="about-banner-wrapper animate-fade">
    <h1 class="about-banner-title">About Livingque</h1>
    <p class="about-banner-subtitle">Timeless Luxury Interiors</p>
</div>

<div class="about-main-container">
    
    <!-- Hero Section -->
    <section class="about-hero animate-fade" style="animation-delay: 0.2s;">
        <h2 class="about-hero-tagline">Curated Spaces. Crafted to Endure.</h2>
        <p class="about-hero-subtitle">Premium Interior Design & Turnkey Solutions</p>
        
        <div class="about-hero-description">
            <p>Livingque is a luxury interior design and turnkey execution studio specializing in sophisticated residential and commercial environments. Headquartered in Bangalore, we blend refined aesthetics, engineering precision and masterful execution to create spaces that are elegant, purposeful and timeless.</p>
            
            <p>At Livingque, we believe luxury is not merely about appearance, it is about experience. Every space we design is thoughtfully curated to reflect individuality, elevate functionality and deliver enduring comfort with uncompromised quality.</p>
        </div>
    </section>

    <!-- Excellence Section -->
    <section class="about-section animate-fade" style="animation-delay: 0.4s;">
        <h2 class="section-title">Seamless Turnkey Excellence</h2>
        <div class="excellence-grid">
            <div class="excellence-text">
                <p>We offer a fully integrated, end-to-end interior solution managing every detail from conceptual design and spatial planning to material curation, bespoke fabrication, site execution and final handover. Our turnkey methodology ensures absolute clarity, controlled timelines and flawless delivery, allowing our clients to enjoy a seamless and stress-free journey.</p>
                <p>From private residences and luxury apartments to corporate offices and commercial interiors, our work is defined by precision, restraint and refined craftsmanship.</p>
            </div>
            <div class="excellence-image">
                <img src="<?= base_url('assets/Images/About/1.webp') ?>" alt="Livingque Turnkey Excellence">
            </div>
        </div>

        <div class="excellence-grid" style="margin-top: 60px;">
            <div class="excellence-image">
                <img src="<?= base_url('assets/Images/About/2.webp') ?>" alt="Elegant Living Space">
            </div>
            <div class="excellence-image">
                <img src="<?= base_url('assets/Images/About/3.webp') ?>" alt="Luxury Bedroom">
            </div>
        </div>

        <div class="extra-images">
            <div class="extra-image">
                <img src="<?= base_url('assets/Images/About/4.webp') ?>" alt="Timeless Luxury Details">
            </div>
            <div class="extra-image">
                <img src="<?= base_url('assets/Images/About/5.webp') ?>" alt="Premium Workspace">
            </div>
            <div class="extra-image">
                <img src="<?= base_url('assets/Images/About/6.webp') ?>" alt="High-end Commercial">
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="about-section stats-section animate-fade" style="animation-delay: 0.6s;">
        <h2 class="section-title">Distinction Built on Experience</h2>
        <div class="stats-grid">
            <div class="stat-item">
                <div class="stat-number">15+</div>
                <div class="stat-label">Years of Expertise</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">20+</div>
                <div class="stat-label">Premium Offices</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">40+</div>
                <div class="stat-label">Residential Projects</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">200+</div>
                <div class="stat-label">Custom Furniture</div>
            </div>
        </div>
        <p style="margin-top: 40px; color: #bbb; font-size: 1.2rem; text-align: center;">
            Each project reflects our commitment to design integrity, material excellence and uncompromising execution standards.
        </p>
    </section>

    <!-- Expertise Section -->
    <section class="about-section animate-fade" style="animation-delay: 0.8s;">
        <h2 class="section-title">Our Expertise</h2>
        <div class="expertise-grid">
            <div class="expertise-item">
                <div class="expertise-img">
                    <img src="<?= base_url('assets/Images/About/7.webp') ?>" alt="Luxury Residential">
                </div>
                <div class="expertise-content">
                    <h3 class="expertise-title">Luxury Residential Interiors</h3>
                    <p class="expertise-description">Bespoke homes curated for comfort, elegance and modern living.</p>
                </div>
            </div>
            <div class="expertise-item">
                <div class="expertise-img">
                    <img src="<?= base_url('assets/Images/About/8.webp') ?>" alt="Premium Office">
                </div>
                <div class="expertise-content">
                    <h3 class="expertise-title">Premium Office Interiors</h3>
                    <p class="expertise-description">Sophisticated workspaces that embody brand identity and performance.</p>
                </div>
            </div>
            <div class="expertise-item">
                <div class="expertise-img">
                    <img src="<?= base_url('assets/Images/About/9.webp') ?>" alt="Commercial Fit-Out">
                </div>
                <div class="expertise-content">
                    <h3 class="expertise-title">Commercial Fit-Outs</h3>
                    <p class="expertise-description">Thoughtfully engineered interiors for high-end retail and business environments.</p>
                </div>
            </div>
            <div class="expertise-item">
                <div class="expertise-img">
                    <img src="<?= base_url('assets/Images/About/10.webp') ?>" alt="Turnkey Solutions">
                </div>
                <div class="expertise-content">
                    <h3 class="expertise-title">Turnkey Interior Solutions</h3>
                    <p class="expertise-description">Comprehensive design-to-delivery services under a single point of responsibility.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Vision & Mission Section -->
    <section class="about-section animate-fade" style="animation-delay: 1s;">
        <h2 class="section-title">Our Vision & Mission</h2>
        <div class="vm-grid">
            <div class="vision-box">
                <h3 style="color: #d4af37; margin-bottom: 20px; font-size: 1.8rem;">Our Vision</h3>
                <p style="color: #ccc; line-height: 1.7;">
                    To be a distinguished interior design brand recognized for creating timeless, refined spaces that seamlessly unite aesthetics, functionality and craftsmanship setting enduring standards in luxury interior execution.
                </p>
            </div>
            <div class="mission-box">
                <h3 style="color: #d4af37; margin-bottom: 20px; font-size: 1.8rem;">Our Mission</h3>
                <ul class="mission-list">
                    <li>To deliver meticulously crafted, tailor-made interior solutions that surpass expectations.</li>
                    <li>To uphold excellence through transparency, professionalism and precision.</li>
                    <li>To execute every project with discipline, efficiency and exceptional attention to detail.</li>
                    <li>To build enduring relationships grounded in trust and design excellence.</li>
                </ul>
            </div>
        </div>
    </section>

    <!-- Ethos Section -->
    <section class="about-section animate-fade" style="background: rgba(212, 175, 55, 0.08); animation-delay: 1.2s;">
        <div class="ethos-content">
            <h2 class="section-title">Our Ethos</h2>
            <p class="ethos-text">
                We do not simply design interiors, we curate environments that enrich living and working experiences. At Livingque, every line is intentional, every material is considered and every detail is executed with purpose.
            </p>
            <div class="ethos-signature" style="font-size: 1.8rem; margin-top: 40px;">
                Livingque — Thoughtfully Curated. Impeccably Crafted.
            </div>
        </div>
    </section>

</div>

<footer><?= $this->include('common/footer') ?></footer>

<!-- Simple script to trigger animations on scroll (optional enhancement) -->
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
