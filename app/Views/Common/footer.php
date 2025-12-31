<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Livingque Footer</title>

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Amaranth&display=swap" rel="stylesheet">

<style>
/* ================= FOOTER BASE ================= */
.lq-footer {
  width: 100%;
  background: url('<?= base_url("images/footer-bg.jpg") ?>') center/cover no-repeat;
  position: relative;
  font-family: 'Amaranth', sans-serif;
  color: #ddd;
}

.footer-overlay {
  position: absolute;
  inset: 0;
  background: rgba(0,0,0,0.85);
}

/* ================= FOOTER GRID ================= */
.footer-container {
  max-width: 1400px;
  margin: auto;
  padding: 60px 40px;
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 40px;
  position: relative;
  z-index: 1;
}

/* ================= COLUMNS ================= */
.footer-column {
  text-align: left;
}

.footer-logo {
  color: #FFD700;
  font-size: 28px;
  margin-bottom: 15px;
}

.footer-column h3 {
  color: #FFD700;
  font-size: 20px;
  margin-bottom: 15px;
}

.footer-text {
  font-size: 14px;
  line-height: 1.7;
}

.footer-column ul {
  list-style: none;
  padding: 0;
  margin: 0;
}

.footer-column ul li {
  margin-bottom: 10px;
}

.footer-column a {
  color: #ddd;
  text-decoration: none;
  transition: 0.3s;
}

.footer-column a:hover {
  color: #FFD700;
}

/* ================= SOCIAL (NO ICONS) ================= */
.social-links {
  display: flex;
  gap: 12px;
  margin-top: 10px;
}

.social-btn {
  padding: 8px 14px;
  border: 1px solid #FFD700;
  color: #FFD700;
  font-size: 14px;
  text-decoration: none;
  border-radius: 30px;
  transition: all 0.3s ease;
}

.social-btn:hover {
  background: #FFD700;
  color: #000;
}

/* ================= FOOTER BOTTOM ================= */
.footer-bottom {
  border-top: 1px solid #333;
  padding: 20px 40px;
  font-size: 14px;
  color: #aaa;
  position: relative;
  z-index: 1;
  text-align: left;
}

.footer-bottom a {
  color: #FFD700;
  text-decoration: none;
}

/* ================= WHATSAPP BUTTON (TEXT ONLY) ================= */
.whatsapp-button {
  position: fixed;
  bottom: 25px;
  right: 25px;
  background: #25D366;
  color: #fff;
  padding: 14px 18px;
  border-radius: 50px;
  font-weight: bold;
  text-decoration: none;
  display: inline-block;
  box-shadow: 0 5px 15px rgba(0,0,0,0.3);
  z-index: 999;
}

/* ================= TABLET ================= */
@media (max-width: 992px) {
  .footer-container {
    grid-template-columns: repeat(2, 1fr);
    padding: 50px 25px;
  }
}

/* ================= MOBILE ================= */
@media (max-width: 576px) {
  .footer-container {
    grid-template-columns: 1fr;
    padding: 40px 20px;
    gap: 30px;
  }

  .whatsapp-button {
    padding: 12px 14px;
    font-size: 14px;
  }
}

</style>
</head>

<body>

<footer class="lq-footer">
  <div class="footer-overlay"></div>

  <div class="footer-container">

    <!-- LOGO & SOCIAL -->
    <div class="footer-column">
      <h2 class="footer-logo">Livingque</h2>
      <p class="footer-text">Follow us on:</p>

      <div class="social-links">
        <a href="https://instagram.com/livingque2024" target="_blank" class="social-btn">Instagram</a>
        <a href="https://youtube.com/@livingque?si=WgIHsZlrVAcYF3Uj" class="social-btn">Youtube</a>
        
      </div>
    </div>

    <!-- QUICK LINKS -->
    <div class="footer-column">
      <h3>Quick Links</h3>
      <ul>
        <li><a href="<?= base_url('/') ?>">Home</a></li>
        <li><a href="<?= base_url('/about') ?>">About</a></li>
        <li><a href="<?= base_url('/contact') ?>">Contact Us</a></li>
      </ul>
    </div>

    <!-- SERVICES -->
    <div class="footer-column">
      <h3>Services</h3>
      <ul>
        <li><a href="<?= base_url('/services/residentialInteriors') ?>">Residential Interiors</a></li>
        <li><a href="<?= base_url('/services/officeInteriors') ?>">Office Interiors</a></li>
        <li><a href="<?= base_url('/services/commercialFitouts') ?>">Commercial Fitouts</a></li>
        <li><a href="<?= base_url('/services/turnkeySolutions') ?>">Turnkey Solutions</a></li>
      </ul>
    </div>

    <!-- CONTACT -->
    <div class="footer-column">
      <h3>Contact Us</h3>
      <p class="footer-text"><strong>Call:</strong> +91 9035278279</p>
      <p class="footer-text"><strong>Email:</strong> livingque2024@gmail.com</p>
      <p class="footer-text"><strong>Belagavi:</strong><br>#17, Mahaveer Colony, Hosur, Belagavi 590003</p>
      <p class="footer-text"><strong>Bengaluru:</strong><br>#54/3, Shruthi Building, Chunchagatta Road, Bengaluru 560062</p>
    </div>

  </div>

  <div class="footer-bottom">
    © 2025 Livingque. All Rights Reserved |
<a href="https://webhostingbaba.com/" style="color: red;" target="_blank">Hosting Baba</a>
  </div>

  <!-- WHATSAPP -->
<div class="contact-vertical">
    <a class="whatsapp-button" href="https://wa.me/919035278279" target="_blank">
        WhatsApp Now
    </a>

    
</div>


</footer>

</body>
</html>
