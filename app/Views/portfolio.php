<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio | Livingque Interior Design</title>

    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Roboto+Condensed:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            margin: 0;
            background: #0d0d0d;
            color: #ddd;
            font-family: 'Roboto Condensed', sans-serif;
        }

        .page-wrapper {
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Header */
      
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

        /* Banner */
        .banner-wrapper {
            height: 450px;
            background: linear-gradient(to bottom, #0a0a0a, #1a1a1a);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            margin-top: 80px;
            border-bottom: 4px solid #d4af37;
        }

        .banner-title {
            font-family: 'Playfair Display', serif;
            font-size: 4.5rem;
            color: #d4af37;
            letter-spacing: 6px;
        }

        .banner-subtitle {
            font-size: 1.5rem;
            color: #bbb;
            margin-top: 10px;
        }

        /* Main Container */
        .main-container {
            max-width: 1400px;
            margin: auto;
            padding: 80px 40px;
        }

        /* Tabs */
        .tabs-header {
            display: flex;
            justify-content: center;
            border-bottom: 2px solid rgba(212,175,55,0.2);
            margin-bottom: 40px;
        }

        .tab-btn {
            background: none;
            border: none;
            padding: 15px 40px;
            font-size: 1.4rem;
            color: #aaa;
            cursor: pointer;
        }

        .tab-btn.active {
            color: #d4af37;
            border-bottom: 3px solid #d4af37;
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        /* Project Title */
        .project-title {
            font-family: 'Playfair Display', serif;
            color: #d4af37;
            font-size: 2.2rem;
            margin: 60px 0 25px;
            letter-spacing: 2px;
        }

        /* Gallery */
        .portfolio-gallery {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
        }

        .portfolio-item {
            border-radius: 15px;
            overflow: hidden;
            cursor: pointer;
            border: 2px solid rgba(255,255,255,0.1);
            transition: 0.4s;
        }

        .portfolio-item:hover {
            transform: translateY(-8px);
            border-color: #d4af37;
        }

        .portfolio-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s;
        }

        .portfolio-item:hover img {
            transform: scale(1.1);
        }

        /* Lightbox */
        .portfolio-lightbox {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.95);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }

        .portfolio-lightbox.active {
            display: flex;
        }

        .lightbox-img {
            max-width: 90%;
            max-height: 85vh;
            border-radius: 15px;
        }

        .lightbox-close {
            position: absolute;
            top: 25px;
            right: 30px;
            font-size: 32px;
            background: #d4af37;
            border: none;
            border-radius: 50%;
            width: 45px;
            height: 45px;
            cursor: pointer;
        }

        .lightbox-nav {
            position: absolute;
            width: 100%;
            display: flex;
            justify-content: space-between;
            padding: 0 30px;
            top: 50%;
        }

        .lightbox-btn {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: #d4af37;
            border: none;
            font-size: 22px;
            cursor: pointer;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .banner-title { font-size: 3rem; }
            .project-title { font-size: 1.8rem; }
        }
    </style>
</head>

<body class="page-wrapper">

<header>
    <?= view('Common/header') ?>
</header>

<div class="banner-wrapper">
    <h1 class="banner-title">Portfolio</h1>
    <p class="banner-subtitle">Our Exceptional Work</p>
</div>

<div class="main-container">

    <div class="tabs-header">
        <button class="tab-btn active" data-tab="residential">Residential</button>
        <button class="tab-btn" data-tab="commercial">Commercial</button>
    </div>

    <!-- Residential -->
    <div class="tab-content active" id="residential"></div>

    <!-- Commercial -->
    <div class="tab-content" id="commercial"></div>

</div>

<!-- Lightbox -->
<div class="portfolio-lightbox" id="lightbox">
    <button class="lightbox-close">&times;</button>
    <img id="lightboxImg" class="lightbox-img">
    <div class="lightbox-nav">
        <button class="lightbox-btn prev-btn">&#8592;</button>
        <button class="lightbox-btn next-btn">&#8594;</button>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {

    const residentialProjects = [
        {
            title: "Project 1",
            images: [
              "<?= base_url('assets/Images/portfolio/Residential/Project 1/1.webp') ?>",
                "<?= base_url('assets/Images/portfolio/Residential/Project 1/2.webp') ?>",
                "<?= base_url('assets/Images/portfolio/Residential/Project 1/3.webp') ?>",
                "<?= base_url('assets/Images/portfolio/Residential/Project 1/4.webp') ?>",
                "<?= base_url('assets/Images/portfolio/Residential/Project 1/5.webp') ?>",
                "<?= base_url('assets/Images/portfolio/Residential/Project 1/6.webp') ?>",
                "<?= base_url('assets/Images/portfolio/Residential/Project 1/7.webp') ?>",
                "<?= base_url('assets/Images/portfolio/Residential/Project 1/8.webp') ?>",
                "<?= base_url('assets/Images/portfolio/Residential/Project 1/9.webp') ?>",
                "<?= base_url('assets/Images/portfolio/Residential/Project 1/10.webp') ?>",
                "<?= base_url('assets/Images/portfolio/Residential/Project 1/11.webp') ?>",
                "<?= base_url('assets/Images/portfolio/Residential/Project 1/12.webp') ?>",
                "<?= base_url('assets/Images/portfolio/Residential/Project 1/13.webp') ?>",
                "<?= base_url('assets/Images/portfolio/Residential/Project 1/14.webp') ?>",
                "<?= base_url('assets/Images/portfolio/Residential/Project 1/15.webp') ?>",
                "<?= base_url('assets/Images/portfolio/Residential/Project 1/16.webp') ?>",
                "<?= base_url('assets/Images/portfolio/Residential/Project 1/17.webp') ?>",
                "<?= base_url('assets/Images/portfolio/Residential/Project 1/18.webp') ?>",
                "<?= base_url('assets/Images/portfolio/Residential/Project 1/19.webp') ?>",
                "<?= base_url('assets/Images/portfolio/Residential/Project 1/20.webp') ?>",
                "<?= base_url('assets/Images/portfolio/Residential/Project 1/21.webp') ?>",
                "<?= base_url('assets/Images/portfolio/Residential/Project 1/22.webp') ?>",
                "<?= base_url('assets/Images/portfolio/Residential/Project 1/23.webp') ?>",
                "<?= base_url('assets/Images/portfolio/Residential/Project 1/24.webp') ?>",
                "<?= base_url('assets/Images/portfolio/Residential/Project 1/25.webp') ?>"
            ]
        },
        {
            title: "Project 2",
            images:[
    "<?= base_url('assets/Images/portfolio/Residential/Project 2/1.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Residential/Project 2/2.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Residential/Project 2/3.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Residential/Project 2/4.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Residential/Project 2/5.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Residential/Project 2/6.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Residential/Project 2/7.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Residential/Project 2/8.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Residential/Project 2/9.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Residential/Project 2/10.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Residential/Project 2/11.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Residential/Project 2/12.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Residential/Project 2/13.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Residential/Project 2/14.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Residential/Project 2/15.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Residential/Project 2/16.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Residential/Project 2/17.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Residential/Project 2/18.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Residential/Project 2/19.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Residential/Project 2/20.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Residential/Project 2/21.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Residential/Project 2/22.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Residential/Project 2/23.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Residential/Project 2/24.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Residential/Project 2/25.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Residential/Project 2/26.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Residential/Project 2/27.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Residential/Project 2/28.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Residential/Project 2/29.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Residential/Project 2/30.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Residential/Project 2/31.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Residential/Project 2/32.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Residential/Project 2/33.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Residential/Project 2/34.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Residential/Project 2/35.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Residential/Project 2/36.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Residential/Project 2/37.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Residential/Project 2/38.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Residential/Project 2/39.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Residential/Project 2/40.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Residential/Project 2/41.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Residential/Project 2/42.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Residential/Project 2/43.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Residential/Project 2/44.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Residential/Project 2/45.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Residential/Project 2/46.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Residential/Project 2/47.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Residential/Project 2/48.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Residential/Project 2/49.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Residential/Project 2/50.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Residential/Project 2/51.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Residential/Project 2/52.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Residential/Project 2/53.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Residential/Project 2/54.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Residential/Project 2/55.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Residential/Project 2/56.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Residential/Project 2/57.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Residential/Project 2/58.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Residential/Project 2/59.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Residential/Project 2/60.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Residential/Project 2/61.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Residential/Project 2/62.webp') ?>",
]

        },
        {
            title: "Purva Park, Bangalore",
            images: [
    "<?= base_url('assets/Images/portfolio/Residential/Purva Park, Bangalore/1.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Residential/Purva Park, Bangalore/2.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Residential/Purva Park, Bangalore/3.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Residential/Purva Park, Bangalore/4.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Residential/Purva Park, Bangalore/5.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Residential/Purva Park, Bangalore/6.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Residential/Purva Park, Bangalore/7.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Residential/Purva Park, Bangalore/8.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Residential/Purva Park, Bangalore/9.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Residential/Purva Park, Bangalore/10.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Residential/Purva Park, Bangalore/11.webp') ?>"
]

        }
    ];

    const commercialProjects = [
        {
            title: "Project 1",
            images: [
    "<?= base_url('assets/Images/portfolio/Commercial/Project 1/1.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Commercial/Project 1/2.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Commercial/Project 1/3.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Commercial/Project 1/4.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Commercial/Project 1/5.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Commercial/Project 1/6.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Commercial/Project 1/7.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Commercial/Project 1/8.webp') ?>",
    "<?= base_url('assets/Images/portfolio/Commercial/Project 1/9.webp') ?>"
]

        }
    ];

    const residentialContainer = document.getElementById('residential');
    const commercialContainer = document.getElementById('commercial');

    const lightbox = document.getElementById('lightbox');
    const lightboxImg = document.getElementById('lightboxImg');

    let currentImages = [];
    let currentIndex = 0;

    function renderProjects(projects, container) {
        projects.forEach(project => {
            const title = document.createElement('h2');
            title.className = "project-title";
            title.textContent = project.title;

            const gallery = document.createElement('div');
            gallery.className = "portfolio-gallery";

            project.images.forEach((img, i) => {
                const item = document.createElement('div');
                item.className = "portfolio-item";
                item.innerHTML = `<img src="${img}" class="portfolio-img">`;
                item.onclick = () => openLightbox(project.images, i);
                gallery.appendChild(item);
            });

            container.appendChild(title);
            container.appendChild(gallery);
        });
    }

    renderProjects(residentialProjects, residentialContainer);
    renderProjects(commercialProjects, commercialContainer);

    function openLightbox(images, index) {
        currentImages = images;
        currentIndex = index;
        lightboxImg.src = currentImages[currentIndex];
        lightbox.classList.add('active');
    }

    document.querySelector('.next-btn').onclick = () => {
        currentIndex = (currentIndex + 1) % currentImages.length;
        lightboxImg.src = currentImages[currentIndex];
    };

    document.querySelector('.prev-btn').onclick = () => {
        currentIndex = (currentIndex - 1 + currentImages.length) % currentImages.length;
        lightboxImg.src = currentImages[currentIndex];
    };

    document.querySelector('.lightbox-close').onclick = () => {
        lightbox.classList.remove('active');
    };

    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.onclick = () => {
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
            btn.classList.add('active');
            document.getElementById(btn.dataset.tab).classList.add('active');
        };
    });

});
</script>

<footer>
    <?= $this->include('common/footer') ?>
</footer>

</body>
</html>
