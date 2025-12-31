<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Luxury Interior Slider</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;600;700;800&display=swap" rel="stylesheet">

<style>
/* RESET */
.home-slider, .home-slider * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

/* ROOT */
.home-slider {
    width: 100%;
    height: 100vh;
    min-height: 600px;
    background: #0a0a0a;
    font-family: 'Inter', sans-serif;
    overflow: hidden;
    position: relative;
}

/* ANIMATIONS */
@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

@keyframes lineExpand {
    from { width: 0; }
    to { width: 80px; }
}

/* INTERIOR THEMED ANIMATIONS */
@keyframes floatChair {
    0%, 100% {
        transform: translate(0, 0) rotate(0deg);
    }
    25% {
        transform: translate(20px, -15px) rotate(2deg);
    }
    50% {
        transform: translate(-15px, 20px) rotate(-2deg);
    }
    75% {
        transform: translate(10px, -10px) rotate(1deg);
    }
}

@keyframes floatPillow {
    0%, 100% {
        transform: translate(0, 0) scale(1);
    }
    33% {
        transform: translate(25px, 10px) scale(1.05);
    }
    66% {
        transform: translate(-20px, 5px) scale(0.95);
    }
}

@keyframes rotateVase {
    0%, 100% {
        transform: rotate(0deg) scale(1);
    }
    50% {
        transform: rotate(180deg) scale(1.1);
    }
}

@keyframes plantSway {
    0%, 100% {
        transform: rotate(0deg) translateY(0);
    }
    25% {
        transform: rotate(5deg) translateY(-5px);
    }
    75% {
        transform: rotate(-5deg) translateY(5px);
    }
}

@keyframes lightBeam {
    0% {
        opacity: 0.1;
        transform: translateX(-100%) rotate(45deg);
    }
    50% {
        opacity: 0.3;
    }
    100% {
        opacity: 0.1;
        transform: translateX(100%) rotate(45deg);
    }
}

@keyframes curtainWave {
    0%, 100% {
        transform: skewX(0deg) translateX(0);
    }
    25% {
        transform: skewX(2deg) translateX(10px);
    }
    75% {
        transform: skewX(-2deg) translateX(-10px);
    }
}

@keyframes bookshelfPulse {
    0%, 100% {
        opacity: 0.08;
        transform: scale(1);
    }
    50% {
        opacity: 0.15;
        transform: scale(1.02);
    }
}

@keyframes wallpaperPattern {
    0% {
        background-position: 0 0;
    }
    100% {
        background-position: 100px 100px;
    }
}

@keyframes architecturalLine {
    0% {
        stroke-dashoffset: 1000;
    }
    100% {
        stroke-dashoffset: 0;
    }
}

@keyframes paintSplash {
    0%, 100% {
        transform: scale(1) rotate(0deg);
        opacity: 0.05;
    }
    50% {
        transform: scale(1.2) rotate(10deg);
        opacity: 0.1;
    }
}

@keyframes chandelierSwing {
    0%, 100% {
        transform: rotate(0deg);
    }
    25% {
        transform: rotate(3deg);
    }
    75% {
        transform: rotate(-3deg);
    }
}

/* LAYOUT */
.home-slider-layout {
    display: flex;
    height: 100%;
}

/* IMAGE SECTION */
.home-slider-gallery {
    flex: 1.3;
    position: relative;
    overflow: hidden;
}

.home-slider-track {
    display: flex;
    height: 100%;
    transition: transform 0.6s ease;
}

.home-slider-image {
    min-width: 100%;
    position: relative;
}

.home-slider-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    filter: brightness(0.7);
    transform: scale(1.08);
    transition: all 4s ease;
}

.home-slider-image.active .home-slider-img {
    transform: scale(1.15);
    filter: brightness(1);
}

/* IMAGE OVERLAY */
.home-slider-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    padding: 60px;
    background: linear-gradient(to top, rgba(0,0,0,0.95), transparent);
    color: #fff;
    transform: translateY(100%);
    transition: transform 0.6s ease;
}

.home-slider-image.active .home-slider-overlay {
    transform: translateY(0);
}

.home-slider-img-title {
    font-family: 'Playfair Display', serif;
    font-size: 32px;
    color: #ffd700;
}

.home-slider-img-subtitle {
    font-size: 14px;
    letter-spacing: 2px;
}

/* CONTENT SECTION */
.home-slider-content {
    flex: 0.9;
    background: linear-gradient(160deg, #0f0f0f, #121212);
    padding: 80px 60px;
    display: flex;
    align-items: flex-start;
    justify-content: center;
    position: relative;
    overflow: hidden;
}

/* INTERIOR ANIMATION ELEMENTS */
/* Architectural lines */
.interior-arch-lines {
    position: absolute;
    width: 100%;
    height: 100%;
    top: 0;
    left: 0;
    z-index: 0;
    opacity: 0.15;
}

.arch-line {
    position: absolute;
    background: rgba(255, 215, 0, 0.3);
    border-radius: 2px;
}

.arch-line-1 {
    width: 1px;
    height: 80%;
    top: 10%;
    left: 20%;
    animation: architecturalLine 8s ease-in-out infinite;
}

.arch-line-2 {
    width: 1px;
    height: 60%;
    top: 20%;
    right: 25%;
    animation: architecturalLine 10s ease-in-out infinite reverse;
}

.arch-line-3 {
    width: 80%;
    height: 1px;
    top: 40%;
    left: 10%;
    animation: architecturalLine 12s ease-in-out infinite;
}

/* Interior elements */
.interior-elements {
    position: absolute;
    width: 100%;
    height: 100%;
    top: 0;
    left: 0;
    z-index: 0;
}

.interior-element {
    position: absolute;
    background: rgba(255, 215, 0, 0.05);
    border: 1px solid rgba(255, 215, 0, 0.1);
    border-radius: 4px;
}

.element-chair {
    width: 80px;
    height: 100px;
    top: 20%;
    left: 15%;
    border-radius: 10px 10px 0 0;
    animation: floatChair 20s ease-in-out infinite;
    background: linear-gradient(135deg, rgba(255,215,0,0.05), rgba(255,215,0,0.02));
}

.element-pillow {
    width: 60px;
    height: 40px;
    top: 65%;
    right: 20%;
    border-radius: 20px;
    animation: floatPillow 15s ease-in-out infinite;
    background: radial-gradient(circle at 30% 30%, rgba(255,215,0,0.08), transparent);
}

.element-vase {
    width: 50px;
    height: 80px;
    bottom: 25%;
    left: 70%;
    border-radius: 10px;
    animation: rotateVase 25s linear infinite;
    background: linear-gradient(45deg, rgba(255,215,0,0.03), rgba(255,215,0,0.08));
}

.element-plant {
    width: 70px;
    height: 100px;
    top: 35%;
    right: 10%;
    border-radius: 0 0 10px 10px;
    animation: plantSway 8s ease-in-out infinite;
    background: linear-gradient(to bottom, rgba(255,215,0,0.06), rgba(255,215,0,0.02));
}

/* Light beams */
.light-beams {
    position: absolute;
    width: 100%;
    height: 100%;
    top: 0;
    left: 0;
    z-index: 0;
    opacity: 0.15;
}

.light-beam {
    position: absolute;
    background: linear-gradient(90deg, transparent, rgba(255, 215, 0, 0.3), transparent);
    transform: rotate(45deg);
    animation: lightBeam 15s linear infinite;
}

.light-beam-1 {
    width: 300px;
    height: 1px;
    top: 30%;
    left: -100px;
    animation-delay: 0s;
}

.light-beam-2 {
    width: 400px;
    height: 2px;
    top: 60%;
    left: -150px;
    animation-delay: 5s;
}

.light-beam-3 {
    width: 250px;
    height: 1px;
    bottom: 40%;
    left: -100px;
    animation-delay: 10s;
}

/* Wallpaper pattern */
.wallpaper-pattern {
    position: absolute;
    width: 100%;
    height: 100%;
    top: 0;
    left: 0;
    background-image: 
        radial-gradient(circle at 25% 25%, rgba(255,215,0,0.02) 2px, transparent 2px),
        radial-gradient(circle at 75% 75%, rgba(255,215,0,0.02) 2px, transparent 2px);
    background-size: 100px 100px;
    animation: wallpaperPattern 40s linear infinite;
    z-index: 0;
    opacity: 0.3;
}

/* Bookshelf */
.bookshelf {
    position: absolute;
    width: 120px;
    height: 180px;
    bottom: 10%;
    left: 5%;
    z-index: 0;
    opacity: 0.08;
}

.bookshelf::before {
    content: '';
    position: absolute;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, 
        rgba(255,215,0,0.1) 20%, 
        transparent 20%, 
        transparent 40%, 
        rgba(255,215,0,0.1) 40%, 
        rgba(255,215,0,0.1) 60%, 
        transparent 60%, 
        transparent 80%, 
        rgba(255,215,0,0.1) 80%);
    animation: bookshelfPulse 6s ease-in-out infinite;
}

/* Paint splashes */
.paint-splashes {
    position: absolute;
    width: 100%;
    height: 100%;
    top: 0;
    left: 0;
    z-index: 0;
}

.paint-splash {
    position: absolute;
    width: 80px;
    height: 80px;
    background: radial-gradient(circle, rgba(255,215,0,0.05) 0%, transparent 70%);
    border-radius: 50%;
    animation: paintSplash 20s ease-in-out infinite;
}

.paint-splash-1 {
    top: 15%;
    right: 30%;
    animation-delay: 0s;
}

.paint-splash-2 {
    bottom: 25%;
    left: 25%;
    animation-delay: 10s;
}

/* Chandelier */
.chandelier {
    position: absolute;
    width: 60px;
    height: 100px;
    top: 10%;
    right: 30%;
    z-index: 0;
    opacity: 0.1;
}

.chandelier::before {
    content: '';
    position: absolute;
    width: 60px;
    height: 60px;
    background: radial-gradient(circle, rgba(255,215,0,0.1) 0%, transparent 70%);
    border-radius: 50%;
    top: 0;
    left: 0;
    animation: chandelierSwing 8s ease-in-out infinite;
}

.chandelier::after {
    content: '';
    position: absolute;
    width: 2px;
    height: 40px;
    background: rgba(255,215,0,0.3);
    top: 60px;
    left: 29px;
}

/* Curtain effect */
.curtain-effect {
    position: absolute;
    width: 150px;
    height: 100%;
    right: 0;
    top: 0;
    background: linear-gradient(90deg, 
        transparent, 
        rgba(255,215,0,0.02) 10%, 
        rgba(255,215,0,0.04) 30%, 
        rgba(255,215,0,0.02) 50%,
        transparent);
    z-index: 0;
    animation: curtainWave 12s ease-in-out infinite;
}

/* FORCE LEFT ALIGNMENT */
.home-slider-content-track,
.home-slider-content-slide,
.home-slider-content {
    text-align: left;
}

.home-slider-content-slide {
    display: none;
}

.home-slider-content-slide.active {
    display: block;
}

/* TAG */
.home-slider-tag {
    display: inline-block;
    color: #ffd700;
    letter-spacing: 3px;
    font-size: 12px;
    margin-bottom: 25px;
    padding: 6px 18px;
    border-radius: 20px;
    border: 1px solid rgba(255,215,0,0.3);
    background: rgba(255,215,0,0.1);
    opacity: 0;
}

/* TITLE */
.home-slider-title {
    font-family: 'Playfair Display', serif;
    font-size: 48px;
    color: #fff;
    margin-bottom: 25px;
    opacity: 0;
    position: relative;
}

.home-slider-title::after {
    content: "";
    position: absolute;
    left: 0;
    bottom: -10px;
    height: 3px;
    width: 0;
    background: #ffd700;
}

.home-slider-content-slide.active .home-slider-title::after {
    animation: lineExpand 0.6s ease forwards;
}

/* DESCRIPTION */
.home-slider-description {
    font-size: 18px;
    color: rgba(255,255,255,0.85);
    line-height: 1.6;
    margin-bottom: 40px;
    opacity: 0;
}

/* BUTTON */
.home-slider-btn {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    padding: 18px 40px;
    border-radius: 50px;
    border: 2px solid rgba(255,215,0,0.8);
    color: #fff;
    text-decoration: none;
    font-weight: 600;
    letter-spacing: 1px;
    background: rgba(255,215,0,0.1);
    opacity: 0;
    position: relative;
    z-index: 1;
    overflow: hidden;
    transition: all 0.3s ease;
}

.home-slider-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,215,0,0.2), transparent);
    transition: left 0.5s ease;
    z-index: -1;
}

.home-slider-btn:hover::before {
    left: 100%;
}

.home-slider-btn:hover {
    background: rgba(255,215,0,0.2);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(255,215,0,0.1);
}

.home-slider-btn i {
    transition: transform 0.3s ease;
}

.home-slider-btn:hover i {
    transform: translateX(6px);
}

/* ACTIVE ANIMATION */
.home-slider-content-slide.active .home-slider-tag {
    opacity: 1;
    animation: fadeInUp 0.5s ease forwards;
}

.home-slider-content-slide.active .home-slider-title {
    opacity: 1;
    animation: fadeInUp 0.5s ease 0.1s forwards;
}

.home-slider-content-slide.active .home-slider-description {
    opacity: 1;
    animation: fadeInUp 0.5s ease 0.2s forwards;
}

.home-slider-content-slide.active .home-slider-btn {
    opacity: 1;
    animation: fadeInUp 0.5s ease 0.3s forwards;
}

/* Ensure content stays above animations */
.home-slider-content-track,
.home-slider-indicators,
.home-slider-controls {
    position: relative;
    z-index: 1;
}

/* CONTROLS */
.home-slider-controls {
    position: absolute;
    right: 30px;
    bottom: 30px;
    display: flex;
    gap: 15px;
    z-index: 10;
}

.home-slider-arrow {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    border: 2px solid rgba(255,215,0,0.5);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    background: rgba(0,0,0,0.3);
    transition: all 0.3s ease;
    font-size: 20px;
}

.home-slider-arrow:hover {
    background: rgba(255,215,0,0.2);
    border-color: #ffd700;
    transform: scale(1.1);
}

/* INDICATORS */
.home-slider-indicators {
    position: absolute;
    left: 60px;
    bottom: 35px;
    display: flex;
    gap: 10px;
    z-index: 10;
}

.home-slider-indicator {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background: rgba(255,255,255,0.3);
    cursor: pointer;
    transition: all 0.3s ease;
}

.home-slider-indicator.active {
    background: #ffd700;
    transform: scale(1.2);
    box-shadow: 0 0 10px rgba(255,215,0,0.5);
}

.home-slider-indicator:hover {
    transform: scale(1.3);
    background: rgba(255,215,0,0.8);
}

/* RESPONSIVE STYLES */
@media (max-width: 1024px) {
    .home-slider-layout {
        flex-direction: column;
    }
    
    .home-slider-gallery {
        flex: none;
        height: 55vh;
    }
    
    .home-slider-content {
        flex: none;
        height: 45vh;
        padding: 60px 40px;
    }
    
    .home-slider-overlay {
        padding: 40px;
    }
    
    .home-slider-img-title {
        font-size: 28px;
    }
    
    .home-slider-title {
        font-size: 42px;
    }
    
    .home-slider-description {
        font-size: 17px;
    }
    
    .home-slider-controls {
        right: 20px;
        bottom: 20px;
    }
    
    .home-slider-arrow {
        width: 45px;
        height: 45px;
        font-size: 18px;
    }
    
    .home-slider-indicators {
        left: 40px;
        bottom: 25px;
    }
}

@media (max-width: 768px) {
    .home-slider-gallery {
        height: 50vh;
    }
    
    .home-slider-content {
        height: 50vh;
        padding: 50px 30px;
        align-items: center;
        text-align: center;
    }
    
    .home-slider-content-track,
    .home-slider-content-slide {
        text-align: center;
    }
    
    .home-slider-title {
        font-size: 38px;
    }
    
    .home-slider-title::after {
        left: 50%;
        transform: translateX(-50%);
    }
    
    .home-slider-description {
        font-size: 16px;
    }
    
    .home-slider-btn {
        padding: 16px 35px;
    }
    
    .home-slider-overlay {
        padding: 30px;
    }
    
    .home-slider-img-title {
        font-size: 24px;
    }
    
    .home-slider-img-subtitle {
        font-size: 13px;
    }
    
    /* Hide complex background animations on mobile for performance */
    .interior-arch-lines,
    .interior-elements,
    .light-beams,
    .wallpaper-pattern,
    .bookshelf,
    .paint-splashes,
    .chandelier,
    .curtain-effect {
        display: none;
    }
    
    .home-slider-indicators {
        bottom: 15px;
        left: 50%;
        transform: translateX(-50%);
    }
    
    .home-slider-controls {
        bottom: 15px;
        right: 50%;
        transform: translateX(50%);
    }
}

@media (max-width: 480px) {
    .home-slider-title {
        font-size: 32px;
    }
    
    .home-slider-description {
        font-size: 15px;
        margin-bottom: 30px;
    }
    
    .home-slider-btn {
        padding: 14px 30px;
        font-size: 14px;
    }
    
    .home-slider-overlay {
        padding: 20px;
    }
    
    .home-slider-img-title {
        font-size: 22px;
    }
    
    .home-slider-img-subtitle {
        font-size: 12px;
    }
    
    .home-slider-arrow {
        width: 40px;
        height: 40px;
        font-size: 16px;
    }
}
</style>
</head>

<body>

<section class="home-slider">
<div class="home-slider-layout">

<!-- IMAGES -->
<div class="home-slider-gallery">
<div class="home-slider-track" id="track">

<div class="home-slider-image active">
<img class="home-slider-img" src="<?= base_url('assets/Images/Home/1.webp') ?>" alt="Modern Living Room">
<div class="home-slider-overlay">
<div class="home-slider-img-title">Modern Living Room</div>
<div class="home-slider-img-subtitle">Clean & Elegant</div>
</div>
</div>

<div class="home-slider-image">
<img class="home-slider-img" src="<?= base_url('assets/Images/Home/4.webp') ?>" alt="Luxury Bedroom">
<div class="home-slider-overlay">
<div class="home-slider-img-title">Luxury Bedroom</div>
<div class="home-slider-img-subtitle">Comfort & Serenity</div>
</div>
</div>

<div class="home-slider-image">
<img class="home-slider-img" src="<?= base_url('assets/Images/Home/3.webp') ?>" alt="Designer Kitchen">
<div class="home-slider-overlay">
<div class="home-slider-img-title">Designer Kitchen</div>
<div class="home-slider-img-subtitle">Smart & Functional</div>
</div>
</div>

</div>
</div>

<!-- CONTENT -->
<div class="home-slider-content">
    <!-- Interior-themed background animations -->
    <div class="interior-arch-lines">
        <div class="arch-line arch-line-1"></div>
        <div class="arch-line arch-line-2"></div>
        <div class="arch-line arch-line-3"></div>
    </div>
    
    <div class="interior-elements">
        <div class="interior-element element-chair"></div>
        <div class="interior-element element-pillow"></div>
        <div class="interior-element element-vase"></div>
        <div class="interior-element element-plant"></div>
    </div>
    
    <div class="light-beams">
        <div class="light-beam light-beam-1"></div>
        <div class="light-beam light-beam-2"></div>
        <div class="light-beam light-beam-3"></div>
    </div>
    
    <div class="wallpaper-pattern"></div>
    
    <div class="bookshelf"></div>
    
    <div class="paint-splashes">
        <div class="paint-splash paint-splash-1"></div>
        <div class="paint-splash paint-splash-2"></div>
    </div>
    
    <div class="chandelier"></div>
    
    <div class="curtain-effect"></div>
    
<div class="home-slider-content-track">

<div class="home-slider-content-slide active">
<h1 class="home-slider-title">Interiors Crafted to Impress. Built to Last.</h1>
<p class="home-slider-description">
Premium interior design and turnkey solutions tailored for homes, offices and commercial spaces.
</p>
<a href="#" class="home-slider-btn">Book a Consultation <i class="fas fa-arrow-right"></i></a>
</div>

<div class="home-slider-content-slide">
<h1 class="home-slider-title">From Concept to Completion, Perfectly Delivered.</h1>
<p class="home-slider-description">
One trusted partner for design, execution and flawless interior delivery.
</p>
<a href="#" class="home-slider-btn">Start Your Project Today <i class="fas fa-arrow-right"></i></a>
</div>

<div class="home-slider-content-slide">
<h1 class="home-slider-title">Where Thoughtful Design Meets Precision Execution.</h1>
<p class="home-slider-description">
Transforming spaces into elegant, functional environments with premium craftsmanship.
</p>
<a href="#" class="home-slider-btn">Explore Our Work <i class="fas fa-arrow-right"></i></a>
</div>

</div>

<div class="home-slider-indicators">
<div class="home-slider-indicator active" onclick="goToSlide(0)"></div>
<div class="home-slider-indicator" onclick="goToSlide(1)"></div>
<div class="home-slider-indicator" onclick="goToSlide(2)"></div>
</div>

<div class="home-slider-controls">
<div class="home-slider-arrow" onclick="prev()">‹</div>
<div class="home-slider-arrow" onclick="next()">›</div>
</div>

</div>
</div>
</section>

<script>
let index = 0;
const slides = document.querySelectorAll('.home-slider-image');
const content = document.querySelectorAll('.home-slider-content-slide');
const indicators = document.querySelectorAll('.home-slider-indicator');
const track = document.getElementById('track');

function update() {
    track.style.transform = `translateX(-${index * 100}%)`;
    slides.forEach(s => s.classList.remove('active'));
    content.forEach(c => c.classList.remove('active'));
    indicators.forEach(i => i.classList.remove('active'));

    slides[index].classList.add('active');
    content[index].classList.add('active');
    indicators[index].classList.add('active');
}

function next() {
    index = (index + 1) % slides.length;
    update();
}

function prev() {
    index = (index - 1 + slides.length) % slides.length;
    update();
}

function goToSlide(i) {
    index = i;
    update();
}

setInterval(next, 4000);
</script>

</body>
</html>