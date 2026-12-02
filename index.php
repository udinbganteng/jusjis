<?php
// DrinkJuice prototype: intentionally database-free. Replace localStorage calls with MySQL APIs later.
?><!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>DrinkJuice — E-Commerce App</title>
  <style>
    :root {
      --green: #4f6026;
      --deep: #202019;
      --cream: #f5f0e5;
      --muted: #d9cbaa;
      --line: #b7b2a7;
      --white: #fff
    }

    * {
      box-sizing: border-box
    }

    body {
      margin: 0;
      background: #ddd;
      font-family: Arial, sans-serif;
      color: #111
    }

    button,
    input,
    textarea {
      font: inherit
    }

    button {
      cursor: pointer;
      border: 0
    }

    .app {
      width: min(100%, 414px);
      min-height: 100vh;
      margin: auto;
      background: var(--cream);
      overflow: hidden;
      position: relative
    }

    .screen {
      display: none;
      min-height: 100vh
    }

    .screen.active {
      display: block
    }

    .green {
      color: var(--green)
    }

    .brand {
      font-weight: 900;
      letter-spacing: 1px
    }

    .btn {
      background: var(--green);
      color: #fff;
      border-radius: 28px;
      padding: 13px 20px;
      font-weight: 800;
      border: 0
    }

    .btn.outline {
      background: transparent;
      border: 2px solid currentColor;
      color: var(--green)
    }

    .back {
      background: transparent;
      font-weight: 700;
      font-size: 16px
    }

    .topbar {
      height: 80px;
      background: var(--green);
      color: #fff;
      border-radius: 0 0 16px 16px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 20px
    }

    .topbar .user {
      font-size: 11px;
      text-align: right
    }

    .topbar .avatar {
      width: 38px;
      height: 38px;
      border: 3px solid #fff;
      border-radius: 50%;
      background: #996b54;
      display: inline-grid;
      place-items: center;
      margin-left: 8px
    }

    .hero-logo {
      text-align: center;
      padding: 70px 25px 35px
    }

    .hero-logo .mark {
      font-size: 88px;
      line-height: .8;
      color: var(--green)
    }

    .hero-logo h1 {
      font-size: 48px;
      margin: 28px 0 5px;
      color: var(--green);
      letter-spacing: -2px
    }

    .hero-logo p {
      font-size: 25px;
      color: var(--green);
      margin: 0
    }

    .auth-card {
      background: #fff;
      border-radius: 20px;
      padding: 30px 34px;
      position: relative;
      margin: 35px 31px 0
    }

    .auth-card input,
    .field {
      width: 100%;
      border: 0;
      background: #e4e0e1;
      border-radius: 30px;
      padding: 14px 18px;
      margin: 8px 0 18px;
      outline: 0
    }

    .auth-card .links {
      display: flex;
      justify-content: space-between;
      font-size: 12px;
      color: #3786df;
      margin: 0 10px 18px
    }

    .auth-card .btn {
      width: 100%;
      font-size: 20px
    }

    .auth-card small {
      display: block;
      text-align: center;
      margin-top: 33px
    }

    .auth-card a {
      color: #3786df;
      cursor: pointer
    }

    .form-screen {
      padding-bottom: 40px
    }

    .form-head {
      background: var(--green);
      color: white;
      border-radius: 0 0 18px 18px;
      padding: 35px 42px 15px;
      height: 233px
    }

    .form-head h1 {
      font-size: 44px;
      line-height: 1.3;
      margin: 38px 0 0
    }

    .form-body {
      padding: 65px 42px
    }

    .form-body input,
    .form-body textarea {
      display: block;
      width: 100%;
      background: #fff;
      border: 0;
      border-radius: 30px;
      padding: 15px 37px;
      margin-bottom: 36px;
      outline: 0
    }

    .form-body textarea {
      border-radius: 20px;
      min-height: 120px;
      resize: vertical
    }

    .form-body .btn {
      width: 100%;
      font-size: 20px
    }

    .form-body .hint {
      text-align: center;
      font-size: 13px;
      margin-top: 18px
    }

    .forgot-body {
      text-align: center;
      padding: 35px 42px
    }

    .lock {
      font-size: 65px;
      color: var(--green);
      margin-bottom: 22px
    }

    .forgot-body h2 {
      font-size: 20px
    }

    .forgot-body p {
      line-height: 1.5;
      margin-bottom: 38px
    }

    .footer-link {
      position: fixed;
      bottom: 0;
      width: min(100%, 414px);
      background: var(--green);
      color: #fff;
      text-align: center;
      padding: 20px;
      font-size: 21px
    }

    .content {
      padding: 20px
    }

    .promo-title,
    .menu-title {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin: 5px 7px 12px
    }

    .promo-title h3,
    .menu-title h3 {
      margin: 0;
      font-size: 16px
    }

    .see {
      font-size: 11px;
      cursor: pointer
    }

    .promo-grid,
    .product-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 12px
    }

    .promo-grid {
      grid-auto-rows: 122px;
    }

    .card {
      background: #231e1b;
      border-radius: 11px;
      padding: 8px;
      color: #fff;
      overflow: hidden
    }

    .promo-grid .card {
      height: 100px;
      display: flex;
      flex-direction: column
    }

    .card-img {
      height: 78px;
      border-radius: 7px;
      background: linear-gradient(135deg, #efbe35, #ed6b24);
      display: grid;
      place-items: center;
      font-size: 46px
    }

    .promo-grid .card-img {
      height: 76px;
      flex: 0 0 76px
    }

    .product-card .card-img {
      height: 92px;
      flex: 0 0 92px
    }

    .card-img.greenish {
      background: linear-gradient(135deg, #a1b85b, #517229)
    }

    .card-img.red {
      background: linear-gradient(135deg, #d52e60, #f5b54d)
    }

    .card-img.yellow {
      background: linear-gradient(135deg, #f6e546, #eca21e)
    }

    .card-img img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      border-radius: 7px
    }

    .card-info {
      display: flex;
      justify-content: space-between;
      font-size: 9px;
      padding: 8px 4px 2px;
      align-items: center
    }

    .promo-grid .card-info {
      margin-top: auto
    }

    .card-title {
      font-weight: 800;
      font-size: 11px;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis
    }

    .card-desc {
      color: #d4d0cb;
      font-size: 9px;
      line-height: 11px;
      height: 22px;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      padding: 0 4px 2px
    }

    .price {
      background: var(--green);
      border-radius: 8px;
      padding: 4px 7px;
      font-size: 8px;
      white-space: nowrap
    }

    .search {
      background: #5e5b5a;
      color: #fff;
      border-radius: 16px;
      border: 0;
      padding: 7px 11px;
      font-size: 9px;
      width: 184px
    }

    .categories {
      display: flex;
      gap: 10px;
      margin: 15px 0 22px
    }

    .categories button {
      background: #5e5b5a;
      color: #fff;
      border-radius: 20px;
      padding: 8px 17px;
      font-size: 11px
    }

    .categories button.active {
      background: var(--green)
    }

    .product-grid {
      grid-auto-rows: 151px
    }

    .product-grid .card {
      height: 151px;
      display: flex;
      flex-direction: column
    }

    .product-grid .card-info:last-child {
      margin-top: auto
    }

    .product-card {
      position: relative;
      cursor: pointer
    }

    .add {
      background: transparent;
      color: #fff;
      font-size: 10px
    }

    .empty {
      padding: 40px 10px;
      text-align: center;
      color: #777
    }

    .modal {
      display: none;
      position: fixed;
      inset: 0;
      background: #0009;
      z-index: 20;
      align-items: center;
      justify-content: center;
      padding: 42px
    }

    .modal.show {
      display: flex
    }

    .modal-box {
      background: #222;
      color: #fff;
      border-radius: 9px;
      padding: 16px;
      width: 100%;
      max-height: 85vh;
      overflow: auto
    }

    .modal-box img {
      width: 100%;
      max-height: 160px;
      object-fit: cover;
      border-radius: 8px
    }

    .modal-box h2 {
      margin: 16px 5px 8px
    }

    .modal-box p,
    .modal-box li {
      font-size: 12px;
      line-height: 1.35
    }

    .modal-close {
      color: #fff;
      background: transparent;
      text-decoration: underline;
      font-size: 20px;
      font-weight: 800
    }

    .bottom-nav {
      position: fixed;
      bottom: 0;
      width: min(100%, 414px);
      height: 62px;
      background: var(--green);
      display: flex;
      justify-content: space-around;
      align-items: center;
      color: #fff;
      font-size: 25px;
      z-index: 10
    }

    .bottom-nav button {
      background: transparent;
      color: #fff;
      font-size: 24px
    }

    .bottom-nav small {
      display: block;
      font-size: 9px
    }

    .cart-list,
    .order-card,
    .revenue-box {
      background: #fff;
      border: 1px solid #111;
      border-radius: 10px;
      padding: 14px 16px
    }

    .cart-list {
      margin-top: 15px
    }

    .cart-row {
      display: grid;
      grid-template-columns: 46px 1fr auto;
      gap: 9px;
      align-items: center;
      padding: 7px 0;
      border-bottom: 1px solid var(--line)
    }

    .thumb {
      width: 42px;
      height: 42px;
      border-radius: 6px;
      background: #f2b632;
      display: grid;
      place-items: center;
      font-size: 22px
    }

    .qty button {
      background: var(--green);
      color: #fff;
      border-radius: 50%;
      width: 19px;
      height: 19px;
      line-height: 15px
    }

    .qty {
      display: flex;
      align-items: center;
      gap: 7px
    }

    .subtle {
      font-size: 12px
    }

    .checkout {
      padding: 0 22px 80px
    }

    .total {
      display: flex;
      justify-content: space-between;
      align-items: end;
      margin: 45px 0 20px;
      font-weight: 800;
      font-size: 20px
    }

    .order-card {
      margin-bottom: 32px
    }

    .order-card h3 {
      margin: 0 0 6px
    }

    .order-line {
      display: flex;
      justify-content: space-between;
      padding: 5px 0;
      border-top: 1px solid var(--line);
      font-weight: 700
    }

    .order-note {
      font-size: 12px;
      color: #4f6026;
      margin: 6px 0 65px
    }

    .order-card .btn {
      width: 100%;
      background: #fff;
      color: #111;
      border: 1px solid #111;
      padding: 8px
    }

    .profile-top {
      height: 318px;
      text-align: center;
      padding-top: 65px;
      background: #eaf4f6
    }

    .profile-top h1 {
      font-size: 54px;
      margin: 20px 0 8px;
      color: var(--green)
    }

    .profile-panel {
      background: var(--green);
      color: #fff;
      min-height: 580px;
      border-radius: 30px 30px 0 0;
      padding: 42px
    }

    .profile-panel h2 {
      font-size: 38px;
      margin: 0 0 34px
    }

    .profile-panel label {
      display: block;
      margin: 0 0 12px;
      font-size: 20px
    }

    .profile-panel input {
      width: 100%;
      border: 0;
      border-radius: 35px;
      padding: 17px 26px;
      background: #ddcca8;
      margin-bottom: 40px;
      outline: 0
    }

    .profile-panel .btn {
      display: block;
      margin: auto;
      border: 2px solid #fff;
      background: transparent
    }

    .toast {
      position: fixed;
      bottom: 75px;
      left: 50%;
      transform: translateX(-50%);
      background: #222;
      color: #fff;
      padding: 12px 17px;
      border-radius: 20px;
      z-index: 30;
      display: none;
      font-size: 12px
    }

    .toast.show {
      display: block
    }

    .promo-grid,
    .product-grid {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 12px;
      align-items: stretch;
    }

    .promo-grid {
      grid-auto-rows: 112px;
    }

    .product-grid {
      grid-auto-rows: 168px;
    }

    .card {
      background: #231e1b;
      border-radius: 9px;
      padding: 4px;
      color: #fff;
      overflow: hidden;
      display: flex;
      flex-direction: column;
      height: 100%;
    }

    .card-img {
      position: relative;
      border-radius: 7px;
      background: linear-gradient(135deg, #efbe35, #ed6b24);
      display: grid;
      place-items: center;
      font-size: 42px;
      overflow: hidden;
    }

    .promo-grid .card-img {
      height: 74px;
      flex: 0 0 74px;
    }

    .product-grid .card-img {
      height: 88px;
      flex: 0 0 88px;
    }

    .card-img img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      border-radius: 7px;
      display: block;
    }

    .card-img .price {
      position: absolute;
      top: 6px;
      left: 6px;
      z-index: 2;
    }

    .card-info {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 6px;
      padding: 5px 4px 2px;
      font-size: 9px;
    }

    .promo-grid .card-info,
    .product-grid .card-info:last-child {
      margin-top: auto;
    }

    .card-title {
      font-weight: 800;
      font-size: 11px;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      min-width: 0;
    }

    .card-desc {
      color: #d4d0cb;
      font-size: 9px;
      line-height: 12px;
      height: 12px;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      padding: 0 4px;
    }

    .price {
      background: var(--green);
      color: #fff;
      border-radius: 8px;
      padding: 3px 7px;
      font-size: 8px;
      font-weight: 700;
      white-space: nowrap;
      flex-shrink: 0;
    }

    .add {
      background: transparent;
      color: #fff;
      font-size: 10px;
      padding: 0;
      white-space: nowrap;
      flex-shrink: 0;
    }
  </style>
</head>

<body>
  <main class="app">
    <section id="login" class="screen active">
      <div class="hero-logo">
        <div class="mark">🥤</div>
        <h1>DRINKJUICE</h1>
        <p>E-COMMERCE APP</p>
      </div>
      <div class="auth-card"><input id="loginEmail" placeholder="◉  Email"><input id="loginPassword" type="password"
          placeholder="♙  Password">
        <div class="links"><label><input type="checkbox" style="width:auto;margin:0"> Remember Me</label><a
            onclick="showScreen('forgot')">Forgot Password?</a></div><button class="btn"
          onclick="login()">Login</button><small>Don't have an account? <a onclick="showScreen('register')">Create an
            account</a></small>
      </div>
    </section>
    <section id="register" class="screen form-screen">
      <div class="form-head"><button class="back" onclick="showScreen('login')">‹ Back</button>
        <h1>CREATE YOUR<br>ACCOUNT</h1>
      </div>
      <div class="form-body"><input id="regEmail" placeholder="Email"><input id="regName" placeholder="Full Name"><input
          id="regUser" placeholder="Username"><input id="regPass" type="password" placeholder="Password"><input
          id="regRepeat" type="password" placeholder="Repeat Password"><button class="btn" onclick="register()">Create
          Account</button></div>
    </section>
    <section id="forgot" class="screen form-screen">
      <div class="form-head"><button class="back" onclick="showScreen('login')">‹ Back</button>
        <h1>FORGOT<br>PASSWORD</h1>
      </div>
      <div class="forgot-body">
        <div class="lock">♙</div>
        <h2>Trouble Logging in?</h2>
        <p>Enter your email and we'll send you<br>a link to reset your password.</p><input id="forgotEmail"
          class="field" placeholder="Email"><button class="btn" style="width:100%" onclick="resetPassword()">Reset
          Password</button>
      </div>
      <div class="footer-link" onclick="showScreen('login')">Return to Login Page</div>
    </section>
    <section id="profile" class="screen">
      <div class="profile-top"><button class="back" style="position:absolute;left:42px;top:42px"
          onclick="showScreen('shop')">‹ Back</button>
        <h1 id="profileTitle">Profil</h1>
        <div class="mark" style="font-size:75px">🥤</div>
      </div>
      <div class="profile-panel">
        <h2>Informasi</h2><label>Name</label><input id="profileName" value="Olivia Wilson"><label>Password</label><input
          id="profilePassword" type="password" value="admin123#"><button id="profileButton" class="btn outline"
          onclick="toggleProfileEdit()">Edit</button>
      </div>
    </section>
    <section id="shop" class="screen">
      <div class="topbar">
        <div style="font-size:24px">☰ <span class="brand" style="font-size:20px">DrinkJuice</span></div><button
          class="user" style="background:transparent;color:#fff" onclick="showScreen('profile')"><b id="userName">Olivia
            Wilson</b><br>Penjual</button><button class="avatar" onclick="showScreen('cart')">🙂</button>
      </div>
      <div class="content">
        <div class="promo-title">
          <h3>Promo for you!</h3><span class="see" onclick="toast('Semua promo sedang ditampilkan')">See more ›</span>
        </div>
        <div class="promo-grid" id="promoGrid"></div>
        <div class="menu-title" style="margin-top:30px">
          <h3>All Menu Juice</h3><input class="search" id="search" placeholder="Search juice here 🔍"
            oninput="renderProducts()">
        </div>
        <div class="categories"><button class="active" data-cat="all">All Menu</button><button
            data-cat="juice">Juice</button><button data-cat="salad">Salad</button><button data-cat="sop">Sop</button>
        </div>
        <div class="product-grid" id="productGrid"></div>
      </div>
      <nav class="bottom-nav"><button onclick="showScreen('cart')">🛒<small>Keranjang</small></button><button
          onclick="showScreen('orders')">🧾<small>Pesanan</small></button><button
          onclick="showScreen('progress')">◷<small>Proses</small></button><button
          onclick="showScreen('completed')">☑<small>Selesai</small></button><button
          onclick="showScreen('revenue')">◕<small>Omzet</small></button></nav>
    </section>
    <section id="detail" class="screen">
      <div class="topbar"><button class="back" style="color:#fff" onclick="showScreen('shop')">‹
          Kembali</button><b>Detail Produk</b><span>🛒</span></div>
      <div class="content" id="detailContent"></div>
    </section>
    <section id="cart" class="screen">
      <div class="simple-head"><button class="back" onclick="showScreen('shop')">‹ Back</button>
        <h1>Keranjang</h1><span class="green">🛒</span>
      </div>
      <div class="checkout">
        <div class="cart-list" id="cartList"></div>
        <h2>Nama Pemesan</h2><input id="customerName" class="field" placeholder="Nama Pemesan...">
        <h2>Permintaan Tambahan</h2><textarea id="request" class="field"
          placeholder="Permintaan tambahan..."></textarea>
        <div class="total"><span>Total Bayar</span><strong id="cartTotal">Rp0</strong></div><button class="btn"
          style="width:100%" onclick="checkout()">Proceed to Checkout</button>
      </div>
    </section>
    <section id="orders" class="screen">
      <div class="simple-head"><button class="back" onclick="showScreen('shop')">‹ Back</button>
        <h1>Daftar Pesanan</h1><span class="green">🛒</span>
      </div>
      <div class="content" id="ordersList"></div>
    </section>
    <section id="progress" class="screen">
      <div class="simple-head"><button class="back" onclick="showScreen('shop')">‹ Back</button>
        <h1>Pesanan Diproses</h1><span class="green">🛒</span>
      </div>
      <div class="content" id="progressList"></div>
    </section>
    <section id="completed" class="screen">
      <div class="simple-head"><button class="back" onclick="showScreen('shop')">‹ Back</button>
        <h1>Pesanan Selesai</h1><span class="green">🛒</span>
      </div>
      <div class="content" id="completedList"></div>
    </section>
    <section id="revenue" class="screen">
      <div class="simple-head"><button class="back" onclick="showScreen('shop')">‹ Back</button>
        <h1>Rekap Omzet</h1><span class="green">🛒</span>
      </div>
      <div class="content">
        <div class="revenue-box" id="revenueBox"></div>
      </div>
    </section>
    <div id="modal" class="modal">
      <div class="modal-box" id="modalBox"></div>
    </div>
    <div id="toast" class="toast"></div>
  </main>
  <style>
    .simple-head {
      height: 105px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 22px 40px 0
    }

    .simple-head h1 {
      font-size: 23px;
      margin: 0
    }

    .simple-head+.content {
      padding-top: 18px
    }
  </style>
  <script>
    const products = [{ id: 'jeruk', name: 'Jus Jeruk', price: 5000, cat: 'juice', emoji: '🍊', image: 'gambar/jusjeruk.jpg', desc: 'Perasan 100% jeruk segar pilihan yang diproses secara higienis tanpa tambahan pemanis buatan maupun pengawet.' }, { id: 'mangga', name: 'Jus Mangga', price: 12000, cat: 'juice', emoji: '🥭', image: 'gambar/jusmangga.webp', desc: 'Jus mangga manis dan lembut dengan rasa buah yang segar.' }, { id: 'nanas', name: 'Jus Nanas', price: 12000, cat: 'juice', emoji: '🍍', image: 'gambar/jusnanas.jpg', desc: 'Jus nanas segar dengan rasa tropis yang ringan dan menyegarkan.' }, { id: 'pisang', name: 'Jus Pisang', price: 12000, cat: 'juice', emoji: '🍌', image: 'gambar/juspisang.webp', desc: 'Jus pisang creamy yang cocok untuk sarapan atau teman beraktivitas.' }, { id: 'buah-naga', name: 'Jus Buah Naga', price: 12000, cat: 'juice', emoji: '🍉', image: 'gambar/jusbuahnaga.jpg', desc: 'Jus buah naga segar dengan warna alami dan rasa manis lembut.' }, { id: 'alpukat', name: 'Jus Alpukat', price: 12000, cat: 'juice', emoji: '🥑', image: 'gambar/jusalpukat.jpeg', desc: 'Jus alpukat creamy dari buah pilihan, bisa ditambah cokelat sesuai selera.' }, { id: 'salad-buah', name: 'Salad Buah', price: 15000, cat: 'salad', emoji: '🍓', color: 'red', desc: 'Potongan buah segar dengan saus creamy yang ringan.' }, { id: 'sop-buah', name: 'Sop Buah', price: 15000, cat: 'sop', emoji: '🍧', color: 'yellow', desc: 'Campuran buah segar dengan kuah manis yang menyegarkan.' }];
    let cart = JSON.parse(localStorage.getItem('drinkjuice_cart') || '{}'), orders = JSON.parse(localStorage.getItem('drinkjuice_orders') || '[]'), currentCat = 'all';
    const money = n => 'Rp' + n.toLocaleString('id-ID'); const get = (id) => products.find(p => p.id === id); const save = () => localStorage.setItem('drinkjuice_cart', JSON.stringify(cart));
    function showScreen(id) { document.querySelectorAll('.screen').forEach(s => s.classList.remove('active')); document.getElementById(id).classList.add('active'); if (id === 'shop') renderProducts(); if (id === 'cart') renderCart(); if (['orders', 'progress', 'completed'].includes(id)) renderOrders(id); if (id === 'revenue') renderRevenue(); }
    function toast(msg) { let t = document.getElementById('toast'); t.textContent = msg; t.classList.add('show'); setTimeout(() => t.classList.remove('show'), 2200) }
    function login() { if (!document.getElementById('loginEmail').value || !document.getElementById('loginPassword').value) return toast('Isi email dan password dulu'); document.getElementById('userName').textContent = 'Olivia Wilson'; showScreen('shop'); toast('Selamat datang di DrinkJuice') }
    function register() { let ids = ['regEmail', 'regName', 'regUser', 'regPass', 'regRepeat']; if (ids.some(id => !document.getElementById(id).value)) return toast('Lengkapi semua data'); if (regPass.value !== regRepeat.value) return toast('Password belum sama'); localStorage.setItem('drinkjuice_user', regName.value); toast('Akun berhasil dibuat'); showScreen('login') }
    function resetPassword() { if (!forgotEmail.value) return toast('Masukkan email Anda'); toast('Link reset password demo sudah dikirim'); showScreen('login') }
    function renderPromos() {
      document.getElementById('promoGrid').innerHTML = products.slice(0, 4).map(p => `
    <div class="card product-card" onclick="openDetail('${p.id}')">
      <div class="card-img ${p.color || ''}">
        <span class="price">${money(p.price)}</span>
        ${p.image ? `<img src="${p.image}" alt="${p.name}">` : p.emoji}
      </div>
      <div class="card-info">
        <span class="card-title">${p.name}</span>
        <button class="add" onclick="event.stopPropagation();addToCart('${p.id}')">Add Cart 🛒</button>
      </div>
    </div>
  `).join('');
    }

    function renderProducts() {
      renderPromos();
      let q = (document.getElementById('search')?.value || '').toLowerCase();
      let list = products.filter(p => (currentCat === 'all' || p.cat === currentCat) && p.name.toLowerCase().includes(q));
      document.getElementById('productGrid').innerHTML = list.map(p => `
    <div class="card product-card" onclick="openDetail('${p.id}')">
      <div class="card-img ${p.color || ''}">
        <span class="price">${money(p.price)}</span>
        ${p.image ? `<img src="${p.image}" alt="${p.name}">` : p.emoji}
      </div>
      <div class="card-info">
        <span class="card-title">${p.name}</span>
      </div>
      <div class="card-desc">${p.desc}</div>
      <div class="card-info">
        <button class="add" onclick="event.stopPropagation();openDetail('${p.id}')">Detail</button>
        <button class="add" onclick="event.stopPropagation();addToCart('${p.id}')">Add Cart 🛒</button>
      </div>
    </div>
  `).join('') || '<div class="empty">Menu tidak ditemukan</div>';

      document.querySelectorAll('.categories button').forEach(b => b.onclick = () => {
        currentCat = b.dataset.cat;
        document.querySelectorAll('.categories button').forEach(x => x.classList.remove('active'));
        b.classList.add('active');
        renderProducts();
      });
    } function addToCart(id) { cart[id] = (cart[id] || 0) + 1; save(); toast('Ditambahkan ke keranjang'); }
    function openDetail(id) { let p = get(id); document.getElementById('modalBox').innerHTML = `<button class="modal-close" onclick="closeModal()">‹ Kembali</button>${p.image ? `<img src="${p.image}">` : `<div class="card-img ${p.color || ''}" style="height:155px;font-size:90px">${p.emoji}</div>`}<h2>${p.name}</h2><p>“${p.desc || 'Jus buah segar pilihan, dibuat dengan bahan berkualitas untuk menemani aktivitas Anda.'}”</p><p><b>Detail Produk:</b></p><ul><li>Komposisi buah segar pilihan</li><li>Volume 250 ml / 350 ml / 500 ml</li><li>Kemasan food grade, tersegel</li><li>Bisa request tanpa gula</li></ul><h3>${money(p.price)}</h3><button class="btn" style="width:100%" onclick="addToCart('${id}');closeModal()">Tambah ke Keranjang</button>`; document.getElementById('modal').classList.add('show') }
    function closeModal() { document.getElementById('modal').classList.remove('show') }
    function renderCart() { let ids = Object.keys(cart); document.getElementById('cartList').innerHTML = ids.length ? ids.map(id => { let p = get(id), q = cart[id]; return `<div class="cart-row"><div class="thumb">${p.emoji}</div><div><b>${p.name}</b><div class="subtle">Type: <span class="green">${p.cat}</span></div></div><div><b>${money(p.price * q)}</b><div class="qty"><button onclick="changeQty('${id}',-1)">−</button>${q}<button onclick="changeQty('${id}',1)">+</button></div></div></div>` }).join('') : '<div class="empty">Keranjang masih kosong.<br>Yuk pilih jus favoritmu!</div>'; let total = ids.reduce((s, id) => s + get(id).price * cart[id], 0); document.getElementById('cartTotal').textContent = money(total) }
    function changeQty(id, d) { cart[id] += d; if (cart[id] <= 0) delete cart[id]; save(); renderCart() }
    function checkout() { if (!Object.keys(cart).length) return toast('Keranjang masih kosong'); let name = document.getElementById('customerName').value || 'Pelanggan'; let items = Object.keys(cart).map(id => ({ id, qty: cart[id] })); let total = items.reduce((s, x) => s + get(x.id).price * x.qty, 0); orders.push({ no: String(orders.length + 1).padStart(3, '0'), name, items, total, note: document.getElementById('request').value || 'Tanpa gula, es sedikit aja', status: 'new' }); localStorage.setItem('drinkjuice_orders', JSON.stringify(orders)); cart = {}; save(); toast('Pesanan berhasil dibuat'); showScreen('orders') }
    function orderCard(o, action) { let lines = o.items.map(x => `<div class="order-line"><span>${get(x.id).name}</span><span>x${x.qty}</span></div>`).join(''); return `<div class="order-card"><h3>Pesanan #${o.no}</h3>${lines}<div class="order-note">Tambahan: &nbsp;${o.note}</div><div class="total" style="margin:15px 0 10px;font-size:16px;border-top:1px solid var(--line);padding-top:10px"><span>Total Bayar</span><b>${money(o.total)}</b></div>${action ? `<button class="btn" onclick="advanceOrder('${o.no}')">${action}</button>` : ''}</div>` }
    function renderOrders(screen) { let status = screen === 'orders' ? 'new' : screen === 'progress' ? 'processing' : 'done'; let list = orders.filter(o => status === 'new' ? o.status === 'new' : o.status === status); document.getElementById(screen + 'List').innerHTML = list.length ? list.map(o => orderCard(o, status === 'new' ? 'Proses Pesanan' : status === 'processing' ? 'Selesaikan Pesanan' : '')).join('') : '<div class="empty">Belum ada pesanan di sini.</div>' }
    function advanceOrder(no) { let o = orders.find(x => x.no === no); o.status = o.status === 'new' ? 'processing' : 'done'; localStorage.setItem('drinkjuice_orders', JSON.stringify(orders)); toast(o.status === 'done' ? 'Pesanan selesai' : 'Pesanan sedang diproses'); showScreen(o.status === 'done' ? 'completed' : 'progress') }
    function renderRevenue() { let sold = {}; orders.filter(o => o.status === 'done').forEach(o => o.items.forEach(x => sold[x.id] = (sold[x.id] || 0) + x.qty)); let total = orders.filter(o => o.status === 'done').reduce((s, o) => s + o.total, 0); document.getElementById('revenueBox').innerHTML = Object.keys(sold).map(id => { let p = get(id); return `<div class="cart-row"><div class="thumb">${p.emoji}</div><div><b>${p.name}</b><div class="subtle">Type: <span class="green">${p.cat}</span></div></div><div><b>${money(p.price * sold[id])}</b><br><span class="subtle">${sold[id]}</span></div></div>` }).join('') + `<div style="height:210px"></div><div class="total" style="margin:15px 0 0;border-top:1px solid var(--line);padding-top:12px"><span>Total<br>Keuntungan</span><b>${money(total)}</b></div>` }
    function toggleProfileEdit() { let btn = document.getElementById('profileButton'); let editable = btn.textContent === 'Edit'; document.getElementById('profileName').readOnly = !editable; document.getElementById('profilePassword').readOnly = !editable; btn.textContent = editable ? 'Simpan' : 'Edit'; if (!editable) { document.getElementById('userName').textContent = document.getElementById('profileName').value; toast('Profil berhasil disimpan') } }
    renderProducts(); showScreen('login');
  </script>
</body>

</html>