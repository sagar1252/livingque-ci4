<header>
  <h1 class="logo">Livingque</h1>
  
  <!-- Hamburger for mobile -->
  <input type="checkbox" id="menu-toggle" class="menu-toggle">
  <label for="menu-toggle" class="hamburger">
    <span></span>
    <span></span>
    <span></span>
  </label>
  
  <nav class="main-nav">
    <ul class="menu">
      <li><a href="<?= base_url('/') ?>">Home</a></li>
      <li><a href="<?= base_url('/about') ?>">About</a></li>
      
      <li class="dropdown">
        <a href="#">Services ▾</a>
        <ul class="dropdown-menu">
          <li><a href="<?= base_url('/services/residentialInteriors') ?>">Residential Interiors</a></li>
          <li><a href="<?= base_url('/services/officeInteriors') ?>">Office Interiors</a></li>
          <li><a href="<?= base_url('/services/commercialInterior') ?>">Commercial Interiors</a></li>
          <li><a href="<?= base_url('/services/turnkeySolutions') ?>">Turnkey Solutions</a></li>
        </ul>
      </li>

      <li><a href="<?= base_url('/portfolio') ?>">Portfolio</a></li>
      <li><a href="<?= base_url('/contact') ?>">Contact</a></li>
    </ul>
  </nav>
</header>

<style>
  header {
    position: fixed;
    width: 100%;
    background: rgba(0,0,0,0.8);
    padding: 20px 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    z-index: 100;
    box-sizing: border-box;
  }

  .logo {
    font-family: 'Bree Serif', serif;
    color: #FFD700;
    font-size: 28px;
    margin: 0;
    z-index: 101;
  }

  /* Hide checkbox */
  .menu-toggle {
    display: none;
  }

  /* Hamburger icon */
  .hamburger {
    display: none;
    cursor: pointer;
    z-index: 101;
  }

  .hamburger span {
    display: block;
    width: 30px;
    height: 3px;
    background: #FFD700;
    margin: 6px 0;
    transition: 0.3s;
  }

  nav ul {
    list-style: none;
    display: flex;
    align-items: center;
    gap: 20px;
    margin: 0;
    padding: 0;
  }

  nav ul li {
    position: relative;
  }

  nav ul li a {
    color: #FFD700;
    text-decoration: none;
    font-size: 16px;
    padding: 8px 12px;
    transition: 0.3s;
  }

  nav ul li a:hover {
    color: #fff;
  }

  /* Desktop dropdown */
  nav ul li.dropdown:hover > .dropdown-menu {
    display: block;
  }

  .dropdown-menu {
    display: none;
    position: absolute;
    top: 100%;
    left: 0;
    background: #1a1a1a;
    border-radius: 5px;
    min-width: 220px;
    padding: 10px 0;
    z-index: 200;
  }

  .dropdown-menu li {
    width: 100%;
  }

  .dropdown-menu li a {
    display: block;
    padding: 10px 20px;
    color: #FFD700;
    font-size: 15px;
  }

  .dropdown-menu li a:hover {
    background: #333;
    color: #fff;
  }

  /* ================== MOBILE RESPONSIVE ================== */
  @media (max-width: 768px) {
    header {
      padding: 15px 20px;
    }

    .logo {
      font-size: 24px;
    }

    .hamburger {
      display: block;
    }

    .main-nav {
      position: fixed;
      top: 0;
      right: -100%;
      height: 100vh;
      width: 280px;
      background: rgba(0,0,0,0.95);
      transition: right 0.3s ease;
      padding-top: 100px;
      box-sizing: border-box;
    }

    /* When checkbox is checked, slide in menu */
    #menu-toggle:checked ~ .main-nav {
      right: 0;
    }

    /* Overlay when menu open */
    #menu-toggle:checked ~ .hamburger span:nth-child(1) {
      transform: rotate(45deg) translate(5px, 5px);
    }
    #menu-toggle:checked ~ .hamburger span:nth-child(2) {
      opacity: 0;
    }
    #menu-toggle:checked ~ .hamburger span:nth-child(3) {
      transform: rotate(-45deg) translate(7px, -6px);
    }

    nav ul {
      flex-direction: column;
      align-items: flex-start;
      gap: 0;
    }

    nav ul li {
      width: 100%;
    }

    nav ul li a {
      display: block;
      padding: 15px 30px;
      font-size: 18px;
    }

    /* Dropdown on mobile - show as sub-items */
    .dropdown > a::after {
      content: " ▾";
    }

    .dropdown-menu {
      position: static;
      display: none;
      background: transparent;
      padding: 0;
      min-width: auto;
      box-shadow: none;
    }

    /* Show submenu when parent is "active" - since no hover, we can make it always visible in mobile or add click toggle if needed */
    /* For simplicity, showing submenu indented under Services */
    .dropdown .dropdown-menu {
      display: block; /* Always visible in mobile menu */
    }

    .dropdown-menu li a {
      padding-left: 50px;
      font-size: 16px;
      color: #ccc;
    }

    .dropdown-menu li a:hover {
      color: #fff;
      background: #333;
    }
  }

  @media (max-width: 480px) {
    .logo {
      font-size: 22px;
    }
    
    .main-nav {
      width: 100%;
    }
  }
</style>