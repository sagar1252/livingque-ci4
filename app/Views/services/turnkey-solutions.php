<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Turnkey Solutions | Livingque Interior Design</title>
    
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
            background-image: url('https://images.unsplash.com/photo-1618220048045-10a6a1d3f1e0?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80');
            opacity: 0.07;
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

        /* Capabilities list */
        .capabilities-list {
            list-style: none;
            columns: 2;
            column-gap: 80px;
            margin-top: 60px;
            font-size: 1.3rem;
            color: #ccc;
        }

        .capabilities-list li {
            margin-bottom: 20px;
            padding-left: 30px;
            position: relative;
        }

        .capabilities-list li::before {
            content: '▪';
            color: #d4af37;
            position: absolute;
            left: 0;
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
        @media (max-width: 1024px) {
            .hero-two-col {
                grid-template-columns: 1fr;
            }
            .hero-text {
                padding-right: 0;
                text-align: center;
            }
            .capabilities-list {
                columns: 1;
            }
        }

        @media (max-width: 768px) {
            .banner-title {
                font-size: 3.8rem;
            }
            .hero-image {
                height: 400px;
            }
        }

        /* Additional Responsive Enhancements */
        @media (max-width: 1200px) {
            .banner-wrapper {
                height: 400px;
                margin: 80px 20px 60px 20px;
            }
            .banner-title {
                font-size: 4.5rem;
                letter-spacing: 6px;
            }
            .banner-subtitle {
                font-size: 1.6rem;
            }
            .hero-two-col {
                gap: 60px;
                padding: 50px;
            }
            .hero-tagline {
                font-size: 2.8rem;
            }
        }

        @media (max-width: 992px) {
            .hero-two-col {
                grid-template-columns: 1fr;
                padding: 40px 20px;
            }
            .hero-text {
                text-align: center;
                padding-right: 0;
            }
            .hero-tagline {
                font-size: 2.4rem;
            }
            .hero-description {
                font-size: 1.15rem;
            }
            .hero-image {
                height: 350px;
            }
            .section {
                padding: 40px 20px;
            }
            .section-title {
                font-size: 2.5rem;
            }
        }

        @media (max-width: 768px) {
            .banner-wrapper {
                height: 320px;
                margin: 60px 15px 50px 15px;
            }
            .banner-title {
                font-size: 3.2rem;
                letter-spacing: 4px;
            }
            .banner-subtitle {
                font-size: 1.4rem;
            }
            .hero-image {
                height: 300px;
            }
            .hero-tagline {
                font-size: 2rem;
            }
            .hero-description {
                font-size: 1rem;
                line-height: 1.6;
            }
            .capabilities-list {
                column-gap: 40px;
                font-size: 1.1rem;
            }
            .process-grid {
                gap: 30px;
            }
            .process-item {
                padding: 30px 20px;
            }
            .grid-image {
                height: 300px;
            }
        }

        @media (max-width: 480px) {
            header {
                padding: 15px 20px;
            }
            nav a {
                margin-left: 10px;
                font-size: 14px;
            }
            .banner-wrapper {
                height: 250px;
                margin: 50px 10px 40px 10px;
            }
            .banner-title {
                font-size: 2.2rem;
                letter-spacing: 2px;
            }
            .banner-subtitle {
                font-size: 1.1rem;
            }
            .hero-tagline {
                font-size: 1.6rem;
            }
            .hero-description p {
                font-size: 0.95rem;
            }
            .hero-image {
                height: 220px;
            }
            .section-title {
                font-size: 2rem;
            }
            .capabilities-list {
                columns: 1;
                column-gap: 0;
                font-size: 1rem;
            }
            .process-grid {
                grid-template-columns: 1fr;
                gap: 25px;
            }
            .grid-image {
                height: 220px;
            }
            .cta-text {
                font-size: 1.2rem;
            }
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
    <h1 class="banner-title">Turnkey</h1>
    <p class="banner-subtitle">One Partner. One Process. Complete Peace of Mind.</p>
</div>

<div class="main-container">

    <!-- Hero Two-Column -->
    <section class="hero-two-col">
        <div class="hero-text animate-fade-left" style="animation-delay: 0.3s;">
            <h2 class="hero-tagline">One Partner. One Process. Complete Peace of Mind.</h2>
            
            <div class="hero-description">
                <p>Livingque offers fully integrated turnkey interior solutions designed to deliver clarity, control and confidence from start to finish. From initial concept to final handover, we take complete ownership of your project ensuring consistency, uncompromised quality and disciplined timelines.</p>
                
                <p>Whether residential, corporate or commercial, our turnkey model provides a single point of responsibility with premium, precisely executed results.</p>
            </div>
        </div>

        <div class="hero-image animate-scale" style="animation-delay: 0.6s;">
            <img src="<?= base_url('assets/Images/Turnkey Solution/5.webp') ?>" alt="Turnkey Interior Execution">
        </div>
    </section>

    <!-- Design to Delivery Section -->
    <section class="section animate-fade-up" style="animation-delay: 0.4s;">
        <h2 class="section-title">Design to Delivery. Under One Roof.</h2>
        
        <div class="hero-description" style="text-align: center; max-width: 1100px; margin: 0 auto;">
            <p>Our turnkey approach unites design, planning, procurement, execution and project management into one seamless process. By eliminating fragmented coordination, we reduce complexity, prevent delays and ensure your vision is executed exactly as intended.</p>
            
            <p>With Livingque, every stage is transparent, controlled and expertly managed.</p>
            
            <p style="font-size: 1.6rem; color: #d4af37; margin-top: 50px;">Begin Your Turnkey Project</p>
        </div>

        <div class="image-grid">
            <div class="grid-image animate-scale" style="animation-delay: 0.7s;">
                <img src="<?= base_url('assets/Images/Turnkey Solution/1.webp') ?>" alt="Design Phase">
            </div>
            <div class="grid-image animate-scale" style="animation-delay: 0.9s;">
                <img src="<?= base_url('assets/Images/Turnkey Solution/2.webp') ?>" alt="Execution">
            </div>
            <div class="grid-image animate-scale" style="animation-delay: 1.1s;">
                <img src="<?= base_url('assets/Images/Turnkey Solution/3.webp') ?>" alt="Final Handover">
            </div>
        </div>
    </section>

    <!-- Capabilities Section -->
    <section class="section animate-fade-up" style="animation-delay: 0.6s;">
        <h2 class="section-title">Our Turnkey Capabilities</h2>
        
        <ul class="capabilities-list">
            <li>Concept Design & Space Planning</li>
            <li>3D Visualization & Design Finalization</li>
            <li>Material Curation & Procurement</li>
            <li>Bespoke Furniture Manufacturing</li>
            <li>Civil, Electrical & MEP Works</li>
            <li>Carpentry, Flooring & Finishing</li>
            <li>Lighting, Ceilings & Installations</li>
            <li>Quality Validation & Final Handover</li>
        </ul>
    </section>

    <!-- Methodology Section -->
    <section class="section animate-fade-up" style="animation-delay: 0.8s;">
        <h2 class="section-title">Our Turnkey Methodology</h2>
        
        <div class="process-grid">
            <div class="process-item animate-fade-up" style="animation-delay: 1s;">
                <div class="process-number">1</div>
                <p>Discovery & Site Evaluation<br>Understanding requirements, context and spatial potential.</p>
            </div>
            <div class="process-item animate-fade-up" style="animation-delay: 1.1s;">
                <div class="process-number">2</div>
                <p>Design Development & Investment Planning<br>Refining concepts with clarity on scope and cost.</p>
            </div>
            <div class="process-item animate-fade-up" style="animation-delay: 1.2s;">
                <div class="process-number">3</div>
                <p>Execution & Project Leadership<br>Precision-led coordination and on-site management.</p>
            </div>
            <div class="process-item animate-fade-up" style="animation-delay: 1.3s;">
                <div class="process-number">4</div>
                <p>Quality Assurance & Timely Delivery<br>Controlled execution to exacting standards.</p>
            </div>
            <div class="process-item animate-fade-up" style="animation-delay: 1.4s;">
                <div class="process-number">5</div>
                <p>Final Styling & Handover<br>A seamless transition ready to be lived or worked in.</p>
            </div>
        </div>
        
        <p style="text-align: center; margin-top: 50px; font-size: 1.3rem; color: #bbb;">View Our Turnkey Process</p>
    </section>

    <!-- Excellence Section -->
    <section class="section animate-fade-up" style="animation-delay: 1s; background: rgba(212, 175, 55, 0.08);">
        <h2 class="section-title">Built for Ease. Defined by Excellence.</h2>
        
        <div class="hero-description" style="text-align: center; max-width: 900px; margin: 0 auto;">
            <p>Our turnkey interiors are designed for clients who value efficiency, accountability and refined outcomes without compromise.</p>
        </div>
    </section>

    <!-- Final CTA -->
    <section class="hero animate-fade-up" style="animation-delay: 1.2s; text-align: center;">
        <p class="cta-text">
            If you seek a reliable partner to manage your entire interior journey with precision and professionalism, Livingque is here to deliver.<br><br>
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
