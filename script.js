const products = [{ id: 'jeruk', name: 'Jus Jeruk', price: 5000, cat: 'juice', emoji: '🍊', image: 'gambar/jusjeruk.jpg', desc: 'Perasan 100% jeruk segar pilihan yang diproses secara higienis tanpa tambahan pemanis buatan maupun pengawet.' }, { id: 'mangga', name: 'Jus Mangga', price: 12000, cat: 'juice', emoji: '🥭', image: 'gambar/jusmangga.webp', desc: 'Jus mangga manis dan lembut dengan rasa buah yang segar.' }, { id: 'nanas', name: 'Jus Nanas', price: 12000, cat: 'juice', emoji: '🍍', image: 'gambar/jusnanas.jpg', desc: 'Jus nanas segar dengan rasa tropis yang ringan dan menyegarkan.' }, { id: 'pisang', name: 'Jus Pisang', price: 12000, cat: 'juice', emoji: '🍌', image: 'gambar/juspisang.webp', desc: 'Jus pisang creamy yang cocok untuk sarapan atau teman beraktivitas.' }, { id: 'buah-naga', name: 'Jus Buah Naga', price: 12000, cat: 'juice', emoji: '🍉', image: 'gambar/jusbuahnaga.jpg', desc: 'Jus buah naga segar dengan warna alami dan rasa manis lembut.' }, { id: 'alpukat', name: 'Jus Alpukat', price: 12000, cat: 'juice', emoji: '🥑', image: 'gambar/jusalpukat.jpeg', desc: 'Jus alpukat creamy dari buah pilihan, bisa ditambah cokelat sesuai selera.' }, { id: 'salad-buah', name: 'Salad Buah', price: 15000, cat: 'salad', emoji: '🍓', color: 'red', desc: 'Potongan buah segar dengan saus creamy yang ringan.' }, { id: 'sop-buah', name: 'Sop Buah', price: 15000, cat: 'sop', emoji: '🍧', color: 'yellow', desc: 'Campuran buah segar dengan kuah manis yang menyegarkan.' }];
    let cart = JSON.parse(localStorage.getItem('drinkjuice_cart') || '{}'), orders = JSON.parse(localStorage.getItem('drinkjuice_orders') || '[]'), currentCat = 'all';
    const defaultAccounts = [{ username: 'admin', password: 'admin123', name: 'Administrator' }, { username: 'user', password: 'user123', name: 'User' }];
    let storedAccounts = JSON.parse(localStorage.getItem('drinkjuice_accounts') || '[]');
    let accounts = [...defaultAccounts, ...storedAccounts.filter(saved => !defaultAccounts.some(base => base.username === saved.username))];
    let currentUser = null;
    function saveAccounts() { localStorage.setItem('drinkjuice_accounts', JSON.stringify(accounts)); }
    function loadProfile() { if (!currentUser) return; document.getElementById('profileTitle').textContent = 'Profil ' + currentUser.username; document.getElementById('profileName').value = currentUser.name; document.getElementById('profilePassword').value = currentUser.password; document.getElementById('profileName').readOnly = true; document.getElementById('profilePassword').readOnly = true; document.getElementById('profileButton').textContent = 'Edit'; }
    const money = n => 'Rp' + n.toLocaleString('id-ID'); const get = (id) => products.find(p => p.id === id); const save = () => localStorage.setItem('drinkjuice_cart', JSON.stringify(cart));
    function showScreen(id) { document.querySelectorAll('.screen').forEach(s => s.classList.remove('active')); document.getElementById(id).classList.add('active'); if (id === 'profile') loadProfile(); if (id === 'shop') renderProducts(); if (id === 'cart') renderCart(); if (['orders', 'progress', 'completed'].includes(id)) renderOrders(id); if (id === 'revenue') renderRevenue(); }
    function toast(msg) { let t = document.getElementById('toast'); t.textContent = msg; t.classList.add('show'); setTimeout(() => t.classList.remove('show'), 2200) }
    function login() { let username = loginEmail.value.trim().toLowerCase(), password = loginPassword.value; if (!username || !password) return toast('Isi username dan password dulu'); let account = accounts.find(a => a.username.toLowerCase() === username && a.password === password); if (!account) return toast('Username atau password salah'); currentUser = account; document.getElementById('userName').textContent = account.name; if (rememberMe.checked) localStorage.setItem('drinkjuice_session', account.username); else sessionStorage.setItem('drinkjuice_session', account.username); showScreen('shop'); toast('Selamat datang, ' + account.name) }
    function register() { let ids = ['regEmail', 'regName', 'regUser', 'regPass', 'regRepeat']; if (ids.some(id => !document.getElementById(id).value)) return toast('Lengkapi semua data'); if (regPass.value !== regRepeat.value) return toast('Password belum sama'); if (accounts.some(a => a.username.toLowerCase() === regUser.value.trim().toLowerCase())) return toast('Username sudah digunakan'); accounts.push({ username: regUser.value.trim(), password: regPass.value, name: regName.value.trim() }); saveAccounts(); toast('Akun berhasil dibuat'); showScreen('login') }
    function resetPassword() { let username = forgotEmail.value.trim().toLowerCase(), newPassword = forgotNewPassword.value; let account = accounts.find(a => a.username.toLowerCase() === username); if (!account) return toast('Username tidak ditemukan'); if (!newPassword) return toast('Masukkan password baru'); account.password = newPassword; saveAccounts(); toast('Password berhasil direset'); showScreen('login') }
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
        <button class="add" aria-label="Tambah ${p.name} ke keranjang" onclick="event.stopPropagation();addToCart('${p.id}')">Add Cart 🛒</button>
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
    function openDetail(id) { let p = get(id); document.getElementById('modalBox').innerHTML = `<button class="modal-close" onclick="closeModal()">‹ Kembali</button>${p.image ? `<img src="${p.image}" alt="${p.name}">` : `<div class="card-img ${p.color || ''}" style="height:155px;font-size:90px">${p.emoji}</div>`}<h2>${p.name}</h2><p>“${p.desc || 'Jus buah segar pilihan, dibuat dengan bahan berkualitas untuk menemani aktivitas Anda.'}”</p><p><b>Detail Produk:</b></p><ul><li>Dibuat dari bahan segar pilihan</li><li>Tersedia ukuran 250 ml / 350 ml / 500 ml</li><li>Dikemas higienis dan tersegel</li><li>Simpan dingin untuk rasa terbaik</li></ul><h3>${money(p.price)}</h3><button class="btn" onclick="addToCart('${id}');closeModal()">Tambah ke Keranjang</button>`; document.getElementById('modal').classList.add('show') }
    function closeModal() { document.getElementById('modal').classList.remove('show') }
    function renderCart() { let ids = Object.keys(cart); document.getElementById('cartList').innerHTML = ids.length ? ids.map(id => { let p = get(id), q = cart[id]; return `<div class="cart-row"><div class="thumb">${p.image ? `<img src="${p.image}" alt="${p.name}">` : p.emoji}</div><div><b>${p.name}</b><div class="subtle">Type: <span class="green">${p.cat}</span></div></div><div><b>${money(p.price * q)}</b><div class="qty"><button aria-label="Kurangi ${p.name}" onclick="changeQty('${id}',-1)">−</button>${q}<button aria-label="Tambah ${p.name}" onclick="changeQty('${id}',1)">+</button></div></div></div>` }).join('') + `<button class="add-more" onclick="showScreen('shop')">Add more item <span>›</span></button>` : '<div class="empty">Keranjang masih kosong.<br>Yuk pilih jus favoritmu!</div><button class="add-more" onclick="showScreen(\'shop\')">Add more item <span>›</span></button>'; let total = ids.reduce((s, id) => s + get(id).price * cart[id], 0), itemCount = ids.reduce((sum, id) => sum + cart[id], 0); document.getElementById('cartTotal').textContent = money(total); document.getElementById('cartItemCount').textContent = `(${itemCount} item${itemCount === 1 ? '' : 's'})` }
    function changeQty(id, d) { cart[id] += d; if (cart[id] <= 0) delete cart[id]; save(); renderCart() }
    function checkout() { if (!Object.keys(cart).length) return toast('Keranjang masih kosong'); let name = document.getElementById('customerName').value || 'Pelanggan'; let items = Object.keys(cart).map(id => ({ id, qty: cart[id] })); let total = items.reduce((s, x) => s + get(x.id).price * x.qty, 0); orders.push({ no: String(orders.length + 1).padStart(3, '0'), name, items, total, note: document.getElementById('request').value || 'Tanpa gula, es sedikit aja', status: 'new' }); localStorage.setItem('drinkjuice_orders', JSON.stringify(orders)); cart = {}; save(); toast('Pesanan berhasil dibuat'); showScreen('orders') }
    function orderCard(o, action) { let lines = o.items.map(x => `<div class="order-line"><span>${get(x.id).name}</span><span>x${x.qty}</span></div>`).join(''); return `<div class="order-card"><h3>Pesanan #${o.no}</h3>${lines}<div class="order-note">Tambahan: &nbsp;${o.note}</div><div class="total" style="margin:15px 0 10px;font-size:16px;border-top:1px solid var(--line);padding-top:10px"><span>Total Bayar</span><b>${money(o.total)}</b></div>${action ? `<button class="btn" onclick="advanceOrder('${o.no}')">${action}</button>` : ''}</div>` }
    function renderOrders(screen) { let status = screen === 'orders' ? 'new' : screen === 'progress' ? 'processing' : 'done'; let list = orders.filter(o => status === 'new' ? o.status === 'new' : o.status === status); document.getElementById(screen + 'List').innerHTML = list.length ? list.map(o => orderCard(o, status === 'new' ? 'Proses Pesanan' : status === 'processing' ? 'Selesaikan Pesanan' : '')).join('') : '<div class="empty">Belum ada pesanan di sini.</div>' }
    function advanceOrder(no) { let o = orders.find(x => x.no === no); o.status = o.status === 'new' ? 'processing' : 'done'; localStorage.setItem('drinkjuice_orders', JSON.stringify(orders)); toast(o.status === 'done' ? 'Pesanan selesai' : 'Pesanan sedang diproses'); showScreen(o.status === 'done' ? 'completed' : 'progress') }
    function renderRevenue() { let sold = {}; orders.filter(o => o.status === 'done').forEach(o => o.items.forEach(x => sold[x.id] = (sold[x.id] || 0) + x.qty)); let total = orders.filter(o => o.status === 'done').reduce((s, o) => s + o.total, 0); document.getElementById('revenueBox').innerHTML = Object.keys(sold).map(id => { let p = get(id); return `<div class="cart-row"><div class="thumb">${p.emoji}</div><div><b>${p.name}</b><div class="subtle">Type: <span class="green">${p.cat}</span></div></div><div><b>${money(p.price * sold[id])}</b><br><span class="subtle">${sold[id]}</span></div></div>` }).join('') + `<div style="height:210px"></div><div class="total" style="margin:15px 0 0;border-top:1px solid var(--line);padding-top:12px"><span>Total<br>Keuntungan</span><b>${money(total)}</b></div>` }
    function toggleProfileEdit() { let btn = document.getElementById('profileButton'); let editable = btn.textContent === 'Edit'; document.getElementById('profileName').readOnly = !editable; document.getElementById('profilePassword').readOnly = !editable; btn.textContent = editable ? 'Simpan' : 'Edit'; if (!editable) { let name = profileName.value.trim(), password = profilePassword.value; if (!name || !password) return toast('Nama dan password tidak boleh kosong'); currentUser.name = name; currentUser.password = password; saveAccounts(); document.getElementById('userName').textContent = name; toast('Profil berhasil disimpan') } }
    function logout() { localStorage.removeItem('drinkjuice_session'); sessionStorage.removeItem('drinkjuice_session'); currentUser = null; document.getElementById('loginPassword').value = ''; document.getElementById('rememberMe').checked = false; showScreen('login'); toast('Berhasil logout') }
    function restoreSession() { let username = localStorage.getItem('drinkjuice_session') || sessionStorage.getItem('drinkjuice_session'); let account = accounts.find(a => a.username === username); if (account) { currentUser = account; userName.textContent = account.name; showScreen('shop'); } else showScreen('login'); }
    document.getElementById('modal').addEventListener('click', event => { if (event.target.id === 'modal') closeModal(); });
    saveAccounts(); renderProducts(); restoreSession();
