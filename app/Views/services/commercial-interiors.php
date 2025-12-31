<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Commercial Interiors | Livingque Interior Design</title>
    
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Roboto+Condensed:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        .page-wrapper {
            font-family: 'Roboto Condensed', sans-serif;
            background: #0a0a0a;
            color: #fff;
            min-height: 100vh;
            overflow-x: hidden;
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

        /* Parallax background layers */
        .parallax-container {
            position: relative;
            overflow: hidden;
        }

        .parallax-layer {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center;
            will-change: transform;
        }

        .layer-back {
    background-image: url('<?= base_url('assets/Images/Commercial-Page/1.webp') ?>');
            opacity: 0.07;
            transform: translateZ(0);
        }

        .layer-mid {
            background-image: radial-gradient(circle at center, rgba(212,175,55,0.03) 0%, transparent 70%);
            opacity: 0.6;
        }

        /* Animations */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(60px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeInLeft {
            from { opacity: 0; transform: translateX(-80px); }
            to { opacity: 1; transform: translateX(0); }
        }

        @keyframes fadeInRight {
            from { opacity: 0; transform: translateX(80px); }
            to { opacity: 1; transform: translateX(0); }
        }

        @keyframes scaleIn {
            from { opacity: 0; transform: scale(0.9); }
            to { opacity: 1; transform: scale(1); }
        }

        .animate-fade-up { opacity: 0; animation: fadeInUp 1.2s ease forwards; }
        .animate-fade-left { opacity: 0; animation: fadeInLeft 1.2s ease forwards; }
        .animate-fade-right { opacity: 0; animation: fadeInRight 1.2s ease forwards; }
        .animate-scale { opacity: 0; animation: scaleIn 1.4s ease forwards; }

        /* Banner */
        .banner-wrapper {
            height: 500px;
            background: linear-gradient(to bottom, #0a0a0a, #1a1a1a);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            margin: 100px 20px 80px 20px;
            position: relative;
            overflow: hidden;
            border-bottom: 5px solid #d4af37;
        }

        .banner-wrapper::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(212,175,55,0.07) 0%, transparent 60%);
        }

        .banner-title {
            font-family: 'Playfair Display', serif;
            font-size: 5.5rem;
            letter-spacing: 8px;
            text-transform: uppercase;
            color: #d4af37;
            text-align: center;
            z-index: 1;
        }

        .banner-subtitle {
            font-size: 1.9rem;
            color: #bbb;
            margin-top: 25px;
            letter-spacing: 3px;
            font-weight: 400;
        }

        /* Main Container */
        .main-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 40px 100px;
            position: relative;
            z-index: 2;
        }

        /* Hero Two-Column */
        .hero-two-col {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 100px;
            align-items: center;
            margin-bottom: 140px;
            padding: 80px;
            background: rgba(26, 26, 26, 0.7);
            border-radius: 20px;
            border: 1px solid rgba(212, 175, 55, 0.2);
            box-shadow: 0 20px 40px rgba(0,0,0,0.6);
            backdrop-filter: blur(5px);
        }

        .hero-text {
            padding-right: 40px;
        }

        .hero-tagline {
            font-family: 'Playfair Display', serif;
            font-size: 3.4rem;
            color: #d4af37;
            margin-bottom: 35px;
            line-height: 1.2;
            font-weight: 600;
        }

        .hero-description {
            font-size: 1.25rem;
            color: #ccc;
            line-height: 2;
        }

        .hero-description p {
            margin-bottom: 30px;
        }

        .hero-image {
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,0.6);
            height: 650px;
        }

        .hero-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 1.2s ease;
        }

        .hero-image:hover img {
            transform: scale(1.12);
        }

        /* Sections */
        .section {
            margin-bottom: 120px;
            padding: 70px;
            background: rgba(26, 26, 26, 0.7);
            border-radius: 20px;
            border: 1px solid rgba(212, 175, 55, 0.2);
            box-shadow: 0 15px 35px rgba(0,0,0,0.5);
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 3rem;
            color: #d4af37;
            margin-bottom: 50px;
            text-align: center;
            position: relative;
        }

        .section-title::after {
            content: '';
            width: 100px;
            height: 4px;
            background: #d4af37;
            position: absolute;
            left: 50%;
            bottom: -20px;
            transform: translateX(-50%);
        }

        /* Expertise grid */
        .solutions-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 40px;
            margin-top: 60px;
        }

        .solution-item {
            display: flex;
            gap: 30px;
            background: rgba(0, 0, 0, 0.4);
            padding: 40px;
            border-radius: 16px;
            border-left: 5px solid #d4af37;
            transition: transform 0.4s ease;
        }

        .solution-item:hover {
            transform: translateX(15px);
        }

        .solution-img {
            flex: 0 0 250px;
            height: 200px;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 8px 20px rgba(0,0,0,0.4);
        }

        .solution-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .solution-text strong {
            font-size: 1.5rem;
            color: #d4af37;
            display: block;
            margin-bottom: 12px;
            font-weight: 600;
        }

        /* Process */
        .process-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 50px;
            margin-top: 60px;
        }

        .process-item {
            text-align: center;
            padding: 40px;
            background: rgba(0,0,0,0.4);
            border-radius: 16px;
            border: 1px solid rgba(212,175,55,0.15);
            transition: transform 0.4s ease;
        }

        .process-item:hover {
            transform: translateY(-15px);
        }

        .process-number {
            font-family: 'Playfair Display', serif;
            font-size: 3.5rem;
            color: #d4af37;
            margin-bottom: 20px;
        }

        /* Image grid */
        .image-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 50px;
            margin-top: 60px;
        }

        .grid-image {
            border-radius: 16px;
            overflow: hidden;
            height: 480px;
            box-shadow: 0 15px 30px rgba(0,0,0,0.5);
        }

        .grid-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 1s ease;
        }

        .grid-image:hover img {
            transform: scale(1.15);
        }

        /* CTA */
        .cta-text {
            text-align: center;
            font-size: 1.6rem;
            color: #d4af37;
            margin-top: 50px;
            font-weight: 500;
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .hero-two-col, .solutions-grid { grid-template-columns: 1fr; }
            .hero-text { padding-right: 0; text-align: center; }
            .solution-item { flex-direction: column; }

            .banner-title { font-size: 4rem; }
            .banner-subtitle { font-size: 1.6rem; }
            .hero-tagline { font-size: 2.8rem; }
            .section-title { font-size: 2.5rem; }
            .process-number { font-size: 2.8rem; }
        }

        @media (max-width: 1024px) {
            .banner-title { font-size: 3.5rem; }
            .banner-subtitle { font-size: 1.5rem; }
            .hero-tagline { font-size: 2.4rem; }
            .section-title { font-size: 2.2rem; }
            .process-number { font-size: 2.5rem; }
        }

        @media (max-width: 768px) {
            .banner-title { font-size: 2.8rem; }
            .banner-subtitle { font-size: 1.3rem; }
            .hero-tagline { font-size: 2rem; }
            .section-title { font-size: 1.8rem; }
            .process-number { font-size: 2rem; }
            .hero-image { height: 400px; }
        }

        @media (max-width: 480px) {
            .banner-title { font-size: 2.2rem; }
            .banner-subtitle { font-size: 1.1rem; }
            .hero-tagline { font-size: 1.6rem; }
            .section-title { font-size: 1.5rem; }
            .process-number { font-size: 1.8rem; }
        }

    </style>
</head>

<body class="page-wrapper">

<!-- Subtle parallax background -->
<div class="parallax-container">
    <div class="parallax-layer layer-back"></div>
    <div class="parallax-layer layer-mid"></div>
</div>

<header>
    <?= view('Common/header') ?>
</header>

<div class="banner-wrapper animate-fade-up">
    <h1 class="banner-title">Commercial Interior</h1>
    <p class="banner-subtitle">Commercial Spaces, Perfected</p>
</div>

<div class="main-container">

    <!-- Hero Two-Column -->
    <section class="hero-two-col">
        <div class="hero-text animate-fade-left" style="animation-delay: 0.3s;">
            <h2 class="hero-tagline">Commercial Spaces, Perfected</h2>
            
            <div class="hero-description">
                <p>Livingque delivers premium commercial fit-outs where strategic design, operational clarity and refined execution converge. Every environment is thoughtfully composed to strengthen brand presence, optimize functionality and elevate the customer experience.</p>
                
                <p>From retail boutiques and flagship showrooms to hospitality destinations and corporate environments, our commercial interiors are designed with precision supporting seamless operations today while positioning your business for sustained growth.</p>
            </div>
        </div>

        <div class="hero-image animate-scale" style="animation-delay: 0.6s;">
<img src="<?= base_url('assets/Images/Commercial-Page/1.webp') ?>" alt="Premium Commercial Space">
        </div>
    </section>

    <!-- End-to-End Section -->
    <section class="section animate-fade-up" style="animation-delay: 0.4s;">
        <h2 class="section-title">End-to-End Commercial Fit-Out Excellence</h2>
        
        <div class="hero-description" style="text-align: center; max-width: 1100px; margin: 0 auto;">
            <p>Livingque delivers fully integrated commercial fit-out solutions from strategic concept and design through precise execution and final handover. Our turnkey approach ensures absolute consistency, uncompromised quality and disciplined timelines across every stage of delivery.</p>
            
            <p>We collaborate closely with business leaders, architects and project stakeholders to create environments that balance brand expression with operational performance spaces designed to work as powerfully as they look.</p>
        </div>

        <div class="image-grid">
            <div class="grid-image animate-scale" style="animation-delay: 0.7s;">
                <img src="<?= base_url('assets/Images/Commercial-Page/2.webp') ?>" alt="Luxury Restaurant Interior">
            </div>
            <div class="grid-image animate-scale" style="animation-delay: 0.9s;">
                <img src="<?= base_url('assets/Images/Commercial-Page/3.webp') ?>" alt="Flagship Retail Showroom">
            </div>
            <div class="grid-image animate-scale" style="animation-delay: 1.1s;">
                <img src="<?= base_url('assets/Images/Commercial-Page/4.webp') ?>" alt="Modern Reception Area">
            </div>
        </div>
    </section>

    <!-- Solutions Section -->
    <section class="section animate-fade-up" style="animation-delay: 0.6s;">
        <h2 class="section-title">Our Commercial Solutions</h2>
        
        <div class="solutions-grid">
            <div class="solution-item animate-fade-left" style="animation-delay: 0.8s;">
                <div class="solution-img">
                    <img src="<?= base_url('assets/Images/Commercial-Page/5.webp') ?>" alt="Retail Store">
                </div>
                <div class="solution-text">
                    <strong>Retail Stores & Flagship Showrooms</strong>
                    Brand-led spaces designed to engage, convert and endure.
                </div>
            </div>

            <div class="solution-item animate-fade-right" style="animation-delay: 0.9s;">
                <div class="solution-img">
                    <img src="<?= base_url('assets/Images/Commercial-Page/6.webp') ?>" alt="Restaurant Interior">
                </div>
                <div class="solution-text">
                    <strong>Restaurants, Cafés & Hospitality Environments</strong>
                    Experiential interiors that elevate ambience and guest flow.
                </div>
            </div>

            <div class="solution-item animate-fade-left" style="animation-delay: 1s;">
                <div class="solution-img">
                    <img src="<?= base_url('assets/Images/Commercial-Page/7.webp') ?>" alt="Corporate Space">
                </div>
                <div class="solution-text">
                    <strong>Corporate & Commercial Spaces</strong>
                    Purpose-driven environments aligned with business objectives.
                </div>
            </div>

            <div class="solution-item animate-fade-right" style="animation-delay: 1.1s;">
                <div class="solution-img">
                    <img src="<?= base_url('assets/Images/Commercial-Page/8.webp') ?>" alt="Clinic Interior">
                </div>
                <div class="solution-text">
                    <strong>Clinics, Studios & Service Centres</strong>
                    Efficient, compliant spaces with a refined, professional presence.
                </div>
            </div>

            <div class="solution-item animate-fade-left" style="animation-delay: 1.2s;">
                <div class="solution-img">
                    <img src="<?= base_url('assets/Images/Commercial-Page/9.webp') ?>" alt="Reception Zone">
                </div>
                <div class="solution-text">
                    <strong>Reception, Display & Customer Interaction Zones</strong>
                    First impressions crafted with clarity and intent.
                </div>
            </div>

            <div class="solution-item animate-fade-right" style="animation-delay: 1.3s;">
                <div class="solution-img">
                    <img src="<?= base_url('assets/Images/Commercial-Page/10.webp') ?>" alt="Bespoke Elements">
                </div>
                <div class="solution-text">
                    <strong>Bespoke Furniture, Signage & Finishes</strong>
                    Custom elements designed to complete the brand narrative.
                </div>
            </div>
        </div>
    </section>

    <!-- Process Section -->
    <section class="section animate-fade-up" style="animation-delay: 0.8s;">
        <h2 class="section-title">Our Fit-Out Process</h2>
        
        <div class="process-grid">
            <div class="process-item animate-fade-up" style="animation-delay: 1s;">
                <div class="process-number">1</div>
                <p>Business Insight & Space Evaluation<br>Understanding operational needs, brand vision and spatial potential.</p>
            </div>
            <div class="process-item animate-fade-up" style="animation-delay: 1.1s;">
                <div class="process-number">2</div>
                <p>Concept Design & Visualization<br>Translating strategy into refined design narratives and 3D visuals.</p>
            </div>
            <div class="process-item animate-fade-up" style="animation-delay: 1.2s;">
                <div class="process-number">3</div>
                <p>Material Curation & Investment Planning<br>Thoughtful selections with transparency on scope and cost.</p>
            </div>
            <div class="process-item animate-fade-up" style="animation-delay: 1.3s;">
                <div class="process-number">4</div>
                <p>Execution & Quality Governance<br>Disciplined coordination, precision craftsmanship and control.</p>
            </div>
            <div class="process-item animate-fade-up" style="animation-delay: 1.4s;">
                <div class="process-number">5</div>
                <p>Final Review & Handover<br>Delivered to exacting standards ready for business.</p>
            </div>
        </div>
        
        <p style="text-align: center; margin-top: 50px; font-size: 1.3rem; color: #bbb;">View Our Fit-Out Process</p>
    </section>

    <!-- Final CTA -->
    <section class="hero animate-fade-up" style="animation-delay: 1s; text-align: center;">
        <p class="cta-text">
            Whether launching a new destination or refining an existing one, Livingque ensures a seamless fit-out journey with premium, performance-driven results.<br><br>
            Begin the Conversation
        </p>
    </section>

</div>

<footer><?= $this->include('common/footer') ?></footer>

<script>
    // Parallax scroll
    window.addEventListener('scroll', () => {
        const scrolled = window.pageYOffset;
        const back = document.querySelector('.layer-back');
        const mid = document.querySelector('.layer-mid');
        if (back) back.style.transform = `translateY(${scrolled * 0.4}px)`;
        if (mid) mid.style.transform = `translateY(${scrolled * 0.2}px)`;
    });

    // Intersection Observer for animations
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = 1;
                entry.target.style.transform = 'none';
            }
        });
    }, { threshold: 0.15, rootMargin: '0px 0px -50px 0px' });

    document.querySelectorAll('.animate-fade-up, .animate-fade-left, .animate-fade-right, .animate-scale').forEach(el => {
        observer.observe(el);
    });
</script>

</body>
</html>
