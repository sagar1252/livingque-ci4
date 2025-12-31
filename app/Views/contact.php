<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact Us | Livingque Interior Design</title>

<link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Roboto+Condensed:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box}
body{background:#0d0d0d;color:#ddd;font-family:'Roboto Condensed',sans-serif}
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

.banner{
height:500px;
margin:100px 20px 80px;
display:flex;
flex-direction:column;
justify-content:center;
align-items:center;
border-bottom:5px solid #d4af37;
}
.banner h1{
font-family:'Playfair Display',serif;
font-size:5rem;
letter-spacing:6px;
color:#d4af37;
}
.banner p{color:#bbb;font-size:1.6rem}

.container{max-width:1400px;margin:auto;padding:40px}

.info-grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(300px,1fr));
gap:40px;
margin:100px 0;
}

.info-card{
background:#1a1a1a;
padding:50px;
border-radius:18px;
border:1px solid rgba(212,175,55,.3);
text-align:center;
}
.info-card h3{
color:#d4af37;
font-family:'Playfair Display',serif;
font-size:2rem;
margin-bottom:15px;
}
.info-card span{
display:block;
width:60px;
height:3px;
background:#d4af37;
margin:20px auto;
}

.form-box{
background:#1a1a1a;
padding:70px;
border-radius:20px;
max-width:900px;
margin:auto;
border:1px solid rgba(212,175,55,.3);
}
.form-box h2{
color:#d4af37;
text-align:center;
font-family:'Playfair Display',serif;
font-size:2.6rem;
margin-bottom:50px;
}

.form-grid{
display:grid;
grid-template-columns:1fr 1fr;
gap:30px;
}
.form-grid input,
.form-grid textarea,
.form-grid select{
width:100%;
padding:16px;
background:#000;
border:1px solid rgba(212,175,55,.3);
border-radius:10px;
color:#fff;
}
.form-full{grid-column:1/-1}

.submit-btn{
margin-top:30px;
width:100%;
padding:18px;
background:#d4af37;
color:#000;
border:none;
border-radius:12px;
font-size:1.2rem;
cursor:pointer;
}

.locations{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(400px,1fr));
gap:40px;
margin:120px 0;
}
.location{
background:#1a1a1a;
padding:45px;
border-radius:18px;
border:1px solid rgba(212,175,55,.3);
}
.location h3{
font-family:'Playfair Display',serif;
font-size:2rem;
color:#d4af37;
margin-bottom:20px;
}
.location p{margin-bottom:10px}

.social{
text-align:center;
margin:120px 0;
}
.social a{
display:inline-block;
margin:0 12px;
padding:14px 28px;
border:1px solid rgba(212,175,55,.4);
border-radius:30px;
color:#d4af37;
text-decoration:none;
font-size:1rem;
transition:.3s;
}
.social a:hover{
background:#d4af37;
color:#000;
}

@media(max-width:768px){
.form-grid{grid-template-columns:1fr}
.banner h1{font-size:3.5rem}
}
</style>
</head>

<body>

<header><?= view('Common/header') ?></header>

<div class="banner">
<h1>Contact Us</h1>
<p>Transform Your Space With Expert Design</p>
</div>

<div class="container">

<section class="info-grid">
<div class="info-card">
<h3>Call Us</h3>
<span></span>
<p>+91 9035278279</p>
<p>Mon–Sat · 9:00 AM – 8:00 PM</p>
</div>

<div class="info-card">
<h3>Email</h3>
<span></span>
<p>livingque2024@gmail.com</p>
<p>Response within 24 hours</p>
</div>

<div class="info-card">
<h3>Consultation</h3>
<span></span>
<p>Free Design Session</p>
<p>Online or In-Studio</p>
</div>
</section>

<section class="form-box">
<h2>Get Your Free Design Consultation</h2>
<form>
<div class="form-grid">
<input type="text" placeholder="Full Name">
<input type="email" placeholder="Email Address">
<input type="tel" placeholder="Phone Number">
<select>
<option>Select Service</option>
<option>Residential Interior</option>
<option>Commercial Interior</option>
<option>Office Interiors</option>
<option>Turnkey Solutions</option>
</select>
<textarea class="form-full" placeholder="Project Details"></textarea>
</div>
<button class="submit-btn">Submit Request</button>
</form>
</section>

<section class="locations">
<div class="location">
<h3>Belagavi</h3>
<p>#17, Mahaveer Colony, Hosur</p>
<p>Call: +91 9035278279</p>
<p>Email: livingque2024@gmail.com</p>
</div>

<div class="location">
<h3>Bengaluru</h3>
<p>#54/3, Shruthi Building, Chunchagatta Road</p>
<p>Call: +91 9035278279</p>
<p>Email: livingque2024@gmail.com</p>
</div>
</section>

<section class="social">
<a href="https://www.instagram.com/livingque2024/">Instagram</a>
<a href="#">Facebook</a>
<a href="https://www.youtube.com/@livingque">YouTube</a>
<a href="#">Pinterest</a>
<a href="#">LinkedIn</a>
</section>

</div>

<footer><?= $this->include('common/footer') ?></footer>

</body>
</html>
