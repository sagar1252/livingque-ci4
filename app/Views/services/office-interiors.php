<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Office Interiors | Livingque Interior Design</title>
    
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Roboto+Condensed:wght@300;400;500;600;700&display=swap" rel="stylesheet">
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

        .page-wrapper {
            font-family: 'Roboto Condensed', sans-serif;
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
            font-family: 'Roboto Condensed', sans-serif;
            font-weight: 400;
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
            font-family: 'Roboto Condensed', sans-serif;
            font-weight: 400;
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
            height: 450px;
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
            height: 350px;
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
            font-family: 'Roboto Condensed', sans-serif;
            font-weight: 600;
        }

        .expertise-text p {
            font-family: 'Roboto Condensed', sans-serif;
            font-weight: 400;
        }

        /* Process */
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

        .process-item p {
            font-family: 'Roboto Condensed', sans-serif;
            font-weight: 400;
        }

        /* CTA */
        .cta-text {
            text-align: center;
            font-size: 1.4rem;
            color: #d4af37;
            margin-top: 50px;
            font-family: 'Roboto Condensed', sans-serif;
            font-weight: 500;
        }

        /* Additional text elements */
        p, li, ul, .hero-description, .section p {
            font-family: 'Roboto Condensed', sans-serif !important;
            font-weight: 400;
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

        /* Extra Responsive Tweaks */

        /* Mobile: Portrait */
        @media (max-width: 480px) {
            header {
                padding: 15px 20px;
                flex-direction: column;
                gap: 10px;
            }

            header h1 {
                font-size: 20px;
            }

            nav a {
                margin-left: 10px;
                font-size: 14px;
            }

            .banner-title {
                font-size: 2.5rem;
                letter-spacing: 2px;
            }

            .banner-subtitle {
                font-size: 1.2rem;
            }

            .hero-tagline {
                font-size: 2rem;
            }

            .hero-description {
                font-size: 1rem;
                padding: 0 10px;
            }

            .section {
                padding: 30px 15px;
            }

            .section-title {
                font-size: 2rem;
            }

            .extra-images {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .image-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .expertise-grid {
                grid-template-columns: 1fr;
                gap: 30px;
            }

            .expertise-item {
                flex-direction: column;
                padding: 20px;
            }

            .expertise-img {
                width: 100%;
                height: 200px;
            }

            .process-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .process-item {
                padding: 20px;
            }

            .cta-text {
                font-size: 1.2rem;
                padding: 0 10px;
            }
        }

        /* Small tablets / Landscape phones */
        @media (max-width: 768px) {
            .banner-title {
                font-size: 3rem;
            }

            .banner-subtitle {
                font-size: 1.4rem;
            }

            .hero-tagline {
                font-size: 2.5rem;
            }

            .hero-description {
                font-size: 1.1rem;
            }

            .section-title {
                font-size: 2.2rem;
            }
        }

        /* Medium Tablets / Laptops */
        @media (max-width: 1024px) {
            .main-container {
                padding: 0 20px 60px;
            }

            .banner-wrapper {
                margin: 80px 15px 50px 15px;
            }

            .section {
                padding: 40px 20px;
            }
        }

    </style>
</head>

<body class="page-wrapper">

<header>
    <?= view('Common/header') ?>
</header>

<div class="banner-wrapper animate-fade">
    <h1 class="banner-title">Office Interior</h1>
    <p class="banner-subtitle">Workspaces Designed to Perform</p>
</div>

<div class="main-container">
    
    <!-- Intro Hero -->
    <section class="hero animate-fade" style="animation-delay: 0.2s;">
        <h2 class="hero-tagline">Workspaces Designed to Perform</h2>
        
        <div class="hero-description">
            <p>At Livingque, we craft premium office interiors that express brand identity, support productivity and elevate the everyday work experience. Our approach blends strategic planning with refined aesthetics to create environments that are both inspiring and highly efficient.</p>
            
            <p>From corporate headquarters and emerging startups to executive suites and co-working environments, we design workplaces that balance clarity, comfort and performance spaces that engage teams, impress clients and evolve with your business.</p>
        </div>

        <!-- Hero Images Grid -->
        <div class="image-grid">
            <div class="grid-image">
                <img src="<?= base_url('assets/Images/Office/1.webp') ?>" alt="Luxury Corporate Office">
            </div>
            <div class="grid-image">
                <img src="<?= base_url('assets/Images/Office/2.webp') ?>" alt="Moody Executive Office">
            </div>
            <div class="grid-image">
                <img src="<?= base_url('assets/Images/Office/3.webp') ?>" alt="Ultramodern Office">
            </div>
        </div>
    </section>

    <!-- Aligned Section -->
    <section class="section animate-fade" style="animation-delay: 0.4s;">
        <h2 class="section-title">Workspaces Aligned to Your Vision</h2>
        
        <div class="hero-description" style="text-align: center; max-width: 1000px; margin: 0 auto;">
            <p>Exceptional workplaces do more than impress, they enable focus, collaboration and innovation. Our office interiors are shaped by intelligent planning, ergonomic precision and refined materiality to create environments that elevate both people and performance.</p>
            
            <p>Through our end-to-end turnkey execution, we deliver a seamless journey from concept to completion clear, controlled and uncompromising in quality.</p>
            
            <p style="font-size: 1.4rem; color: #d4af37; margin-top: 40px;">Schedule a Consultation</p>
        </div>

        <div class="extra-images">
            <div class="extra-image">
                <img src="<?= base_url('assets/Images/Office/4.webp') ?>" alt="Collaborative Co-working">
            </div>
            <div class="extra-image">
                <img src="<?= base_url('assets/Images/Office/5.webp') ?>" alt="Contemporary Executive">
            </div>
            <div class="extra-image">
                <img src="<?= base_url('assets/Images/Office/6.webp') ?>" alt="Luxury Reception">
            </div>
        </div>
    </section>

    <!-- Expertise Section -->
    <section class="section animate-fade" style="animation-delay: 0.6s;">
        <h2 class="section-title">Our Office Interior Expertise</h2>
        <h3 style="text-align: center; font-size: 2rem; color: #d4af37; margin-bottom: 40px; font-family: 'Roboto Condensed', sans-serif; font-weight: 500;">Refined Workplace Solutions</h3>
        
        <div class="expertise-grid">
            <!-- Expertise Items go here, unchanged -->
        </div>
    </section>

    <!-- Process Section -->
    <section class="section animate-fade" style="animation-delay: 0.8s;">
        <h2 class="section-title">Our Process</h2>
        <h3 style="text-align: center; font-size: 2rem; color: #d4af37; margin-bottom: 40px; font-family: 'Roboto Condensed', sans-serif; font-weight: 500;">From Vision to Workplace</h3>
        
        <div class="process-grid">
            <!-- Process Items go here, unchanged -->
        </div>
        
        <p style="text-align: center; margin-top: 40px; font-size: 1.2rem; color: #bbb;">View Our Office Design Process</p>

        <div class="image-grid" style="margin-top: 60px;">
            <div class="grid-image">
                <img src="<?= base_url('assets/Images/Office/7.webp') ?>" alt="3D Office Visualization">
            </div>
            <div class="grid-image">
                <img src="<?= base_url('assets/Images/Office/8.webp') ?>" alt="Modern Office Design">
            </div>
        </div>
    </section>

    <p class="cta-text">Transform your workspace today with Livingque Interior Design.</p>

</div>

<?= view('Common/footer') ?>

</body>
</html>
