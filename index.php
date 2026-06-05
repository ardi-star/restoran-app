<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Luxury Restaurant</title>

<link rel="stylesheet" href="assets/css/style.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

</head>
<body>

<!-- ================= HEADER ================= -->

<header>

<nav>

<div class="logo">
    Luxury Restaurant
</div>

<ul class="navbar">

<li>
<a href="#">Home</a>
</li>

<li>
<a href="#">About</a>
</li>

<li>
<a href="#">Gallery</a>
</li>

<li>
<a href="#">Reservation</a>
</li>

<li>
<a href="#" onclick="openChatbot()">
AI Chatbot
</a>
</li>

<li>
<a href="#" class="nav-btn">
Contact
</a>
</li>

</ul>

</nav>

<div class="hero">

<h1>Opulent Gourmet Dining Encounter</h1>

<p>
Nikmati makanan premium dengan suasana restoran mewah
dan pelayanan profesional kelas internasional.
</p>

<button onclick="openMenu()">
    Pesan Sekarang
</button>

</div>

</header>

<!-- ================= SECTION ================= -->

<section class="section">

<!-- ROW 1 -->

<div class="row">

<img
src="https://images.unsplash.com/photo-1552566626-52f8b828add9?q=80&w=1200&auto=format&fit=crop"
class="hidden-left"
>

<div class="text hidden-right">

<h2>Interior Elegan</h2>

<p>
Desain restoran modern dengan pencahayaan hangat
membuat pengalaman makan semakin eksklusif dan nyaman
untuk keluarga maupun pasangan.
</p>

</div>

</div>

<!-- ROW 2 -->

<div class="row">

<div class="text hidden-left">

<h2>Makanan Premium</h2>

<p>
Steak wagyu dan makanan terbaik disiapkan langsung
oleh chef profesional dengan kualitas premium.
</p>

</div>

<img
src="https://images.unsplash.com/photo-1544025162-d76694265947?q=80&w=1200&auto=format&fit=crop"
class="hidden-right"
>

</div>

</section>

<!-- ================= LUXURY GALLERY ================= -->

<section class="luxury-gallery">

<div class="gallery-title hidden-right">

<h1>Luxury Food Gallery</h1>

<p>
Koleksi hidangan premium, interior modern,
dan pengalaman fine dining eksklusif.
</p>

</div>

<div class="gallery-wrapper">

<!-- FOTO 1 -->

<div class="gallery-card big hidden-left">

<img src="https://images.unsplash.com/photo-1544025162-d76694265947?q=80&w=1200&auto=format&fit=crop">

<div class="overlay">
<h2>Premium Steak</h2>
</div>

</div>

<!-- FOTO 2 -->

<div class="gallery-card hidden-right">

<img src="https://images.unsplash.com/photo-1559339352-11d035aa65de?q=80&w=1200&auto=format&fit=crop">

<div class="overlay">
<h2>Luxury Dessert</h2>
</div>

</div>

<!-- FOTO 3 -->

<div class="gallery-card hidden-left">

<img src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?q=80&w=1200&auto=format&fit=crop">

<div class="overlay">
<h2>Restaurant Interior</h2>
</div>

</div>

<!-- FOTO 4 -->

<div class="gallery-card hidden-right">

<img src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?q=80&w=1200&auto=format&fit=crop">

<div class="overlay">
<h2>Modern Dining</h2>
</div>

</div>

<!-- FOTO 5 -->

<div class="gallery-card wide hidden-left">

<img src="https://images.unsplash.com/photo-1504674900247-0877df9cc836?q=80&w=1200&auto=format&fit=crop">

<div class="overlay">
<h2>Luxury Food Experience</h2>
</div>

</div>

<!-- FOTO 6 -->

<div class="gallery-card hidden-right">

<img src="https://images.unsplash.com/photo-1528605248644-14dd04022da1?q=80&w=1200&auto=format&fit=crop">

<div class="overlay">
<h2>Exclusive Drinks</h2>
</div>

</div>

<!-- FOTO 7 -->

<div class="gallery-card hidden-left">

<img src="https://images.unsplash.com/photo-1551218808-94e220e084d2?q=80&w=1200&auto=format&fit=crop">

<div class="overlay">
<h2>Chef Special</h2>
</div>

</div>

<!-- FOTO 8 -->

<div class="gallery-card hidden-right">

<img src="https://images.unsplash.com/photo-1555396273-367ea4eb4db5?q=80&w=1200&auto=format&fit=crop">

<div class="overlay">
<h2>Fine Dining</h2>
</div>

</div>

<!-- FOTO 9 -->

<div class="gallery-card hidden-left">

<img src="https://images.unsplash.com/photo-1466978913421-dad2ebd01d17?q=80&w=1200&auto=format&fit=crop">

<div class="overlay">
<h2>Luxury Restaurant</h2>
</div>

</div>

</div>

</section>

<!-- ================= POPUP ================= -->

<div class="popup" id="popupMenu">

<div class="popup-content">

<span class="close" onclick="closeMenu()">
✖
</span>

<h2>Menu Makanan</h2>

<input
type="text"
id="namaPelanggan"
placeholder="Masukkan Nama Anda"
>

<div class="food">

<span>Nasi Goreng Premium - Rp 50.000</span>

<button onclick="addToCart('Nasi Goreng Premium',50000)">
Tambah
</button>

</div>

<div class="food">

<span>Steak Wagyu - Rp 100.000</span>

<button onclick="addToCart('Steak Wagyu',100000)">
Tambah
</button>

</div>

<div class="food">

<span>Burger Beef - Rp 40.000</span>

<button onclick="addToCart('Burger Beef',40000)">
Tambah
</button>

</div>

<div class="food">

<span>Steak Chicken - Rp 50.000</span>

<button onclick="addToCart('Steak Chicken',50000)">
Tambah
</button>

</div>

<div class="food">

<span>Lobster Bbq - Rp 150.000</span>

<button onclick="addToCart('Lobster Bbq',150000)">
Tambah
</button>

</div>

<h3>Pesanan :</h3>

<ul id="cartList">
<li>Keranjang kosong...</li>
</ul>

<h2>Total : Rp <span id="totalPrice">0</span></h2>

<button class="pay-btn" onclick="bayar()">
Bayar Sekarang
</button>

<div class="waiting-box" id="waitingBox">

<h2>Pembayaran Berhasil</h2>

<p>
Terima kasih
<span id="displayNama"></span>
</p>

<div id="timer">
15:00
</div>

</div>

</div>

</div>

<!-- ================= AI CHATBOT ================= -->

<div class="chatbot-popup" id="chatbotPopup">

<div class="chatbot-box">

<div class="chatbot-header">

<h2>AI Restaurant Assistant</h2>

<span onclick="closeChatbot()">✖</span>

</div>

<div class="chatbot-body" id="chatBody">

<div class="bot-message">
Halo 👋 Selamat datang di Luxury Restaurant.
Ada yang bisa kami bantu?
</div>

</div>

<div class="chatbot-input">

<input
type="text"
id="userInput"
placeholder="Ketik pesan..."
>

<button onclick="sendMessage()">
Kirim
</button>

</div>

</div>

</div>

<!-- ================= FOOTER ================= -->

<footer class="footer">

<div class="footer-container">

<!-- KOLOM 1 -->

<div class="footer-box">

<h2 class="footer-logo">
RestoLuxury
</h2>

<p>
Nikmati pengalaman fine dining mewah dengan
hidangan premium dan pelayanan kelas internasional.
</p>

<div class="footer-social">

<a href="#">Facebook</a>
<a href="#">Instagram</a>
<a href="#">Twitter</a>

</div>

</div>

<!-- KOLOM 2 -->

<div class="footer-box">

<h3>
Navigation
</h3>

<ul>

<li><a href="#">Home</a></li>
<li><a href="#">About</a></li>
<li><a href="#">Gallery</a></li>
<li><a href="#">Reservation</a></li>

</ul>

</div>

<!-- KOLOM 3 -->

<div class="footer-box">

<h3>
Contact Info
</h3>

<p>📍 Jakarta Selatan, Indonesia</p>
<p>📞 +62 821 2345 6789</p>
<p>📧 luxuryresto@gmail.com</p>

</div>

<!-- KOLOM 4 -->

<div class="footer-box">

<h3>
Opening Hours
</h3>

<p>Monday - Friday : 09.00 - 22.00</p>
<p>Saturday : 10.00 - 23.00</p>
<p>Sunday : 10.00 - 21.00</p>

</div>

</div>

<div class="footer-bottom">

<p>
© 2026 RestoLuxury. All Rights Reserved.
</p>

</div>

</footer>

<script src="assets/js/script.js"></script>

</body>
</html>