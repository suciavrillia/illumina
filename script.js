// ================= HELPER =================
const getCart = () => JSON.parse(localStorage.getItem("cart")) || [];
const saveCart = (cart) => localStorage.setItem("cart", JSON.stringify(cart));

function rupiah(angka) {
  return "Rp " + (angka || 0).toLocaleString("id-ID");
}

// ================= QTY =================
let qty = 1;

function tambahQty() {
  qty++;
  const el = document.getElementById("qty");
  if (el) el.innerText = qty;
}

function kurangQty() {
  if (qty > 1) {
    qty--;
    const el = document.getElementById("qty");
    if (el) el.innerText = qty;
  }
}

// ================= CART =================
function tambahKeCart(btn) {
  if (!btn) return;

  const produk = {
    id: btn.dataset.id || Date.now(),
    nama: btn.dataset.nama || "Produk",
    harga: parseInt(btn.dataset.harga) || 0,
    img: btn.dataset.img || "../images/default.jpg",
    qty: qty
  };

  let cart = getCart();
  let existing = cart.find(item => item.id == produk.id);

  if (existing) {
    existing.qty += produk.qty;
  } else {
    cart.push(produk);
  }

  saveCart(cart);
  updateCartCount();
  alert("Ditambahkan ke keranjang!");
}

// ================= CART COUNT =================
function updateCartCount() {
  let cart = getCart();
  let total = cart.reduce((sum, item) => sum + (item.qty || 0), 0);

  const el = document.getElementById("cartCount");
  if (el) el.innerText = total;
}

updateCartCount();

// ================= CART PAGE =================
const cartList = document.getElementById("cartList");
const totalHargaEl = document.getElementById("totalHarga");

if (cartList) renderCart();

function renderCart() {
  let cart = getCart();

  if (cart.length === 0) {
    cartList.innerHTML = `<p>Keranjang kosong</p>`;
    if (totalHargaEl) totalHargaEl.innerText = "Rp 0";
    return;
  }

  let html = "";
  let total = 0;

  cart.forEach((p, i) => {
    const harga = p.harga || 0;
    const qty = p.qty || 0;
    total += harga * qty;

    html += `
      <div class="cart-item">
        <img src="${p.img || '../images/default.jpg'}">
        <div class="cart-info">
          <h4>${p.nama || 'Produk'}</h4>
          <p>${rupiah(harga)}</p>

          <div class="cart-qty">
            <button class="qty-btn" onclick="kurangItem(${i})">−</button>
            <span>${qty}</span>
            <button class="qty-btn" onclick="tambahItem(${i})">+</button>
          </div>
        </div>

        <div class="cart-right">
          <button class="delete-btn" onclick="hapusItem(${i})">Hapus</button>
        </div>
      </div>
    `;
  });

  cartList.innerHTML = html;
  totalHargaEl.innerText = rupiah(total);
}

// ================= CART ACTION =================
function tambahItem(i) {
  let cart = getCart();
  cart[i].qty++;
  saveCart(cart);
  renderCart();
  updateCartCount();
}

function kurangItem(i) {
  let cart = getCart();
  if (cart[i].qty > 1) cart[i].qty--;
  saveCart(cart);
  renderCart();
  updateCartCount();
}

function hapusItem(i) {
  let cart = getCart();
  cart.splice(i, 1);
  saveCart(cart);
  renderCart();
  updateCartCount();
}

// ================= ADMIN =================
function getProdukAdmin() {
  return JSON.parse(localStorage.getItem("produk")) || [];
}

function saveProdukAdmin(data) {
  localStorage.setItem("produk", JSON.stringify(data));
}

function renderAdmin() {
  const list = document.getElementById("adminList");
  if (!list) return;

  let data = getProdukAdmin();

  if (data.length === 0) {
    list.innerHTML = "<p>Belum ada produk</p>";
    return;
  }

  let html = "";

  data.forEach((p, i) => {
    html += `
      <div class="cart-item">
        <img src="${p.img}">
        <div class="cart-info">
          <h4>${p.nama}</h4>
          <p class="price">${rupiah(p.harga)}</p>
          <small>${p.kategori}</small>
        </div>
        <div class="cart-right">
          <button onclick="editProduk(${i})">Edit</button>
          <button class="delete-btn" onclick="hapusProduk(${i})">Hapus</button>
        </div>
      </div>
    `;
  });

  list.innerHTML = html;
}

function tambahProduk() {
  const nama = document.getElementById("nama").value;
  const harga = document.getElementById("harga").value;
  const kategori = document.getElementById("kategori").value;
  const img = document.getElementById("img").value || "../images/default.jpg";

  if (!nama || !harga) {
    alert("Isi dulu!");
    return;
  }

  let data = getProdukAdmin();

  data.push({
    id: Date.now(),
    nama,
    harga: parseInt(harga),
    kategori,
    img
  });

  saveProdukAdmin(data);
  renderAdmin();
}

function hapusProduk(index) {
  let data = getProdukAdmin();
  data.splice(index, 1);
  saveProdukAdmin(data);
  renderAdmin();
}

function editProduk(index) {
  let data = getProdukAdmin();

  const nama = prompt("Nama baru:", data[index].nama);
  const harga = prompt("Harga baru:", data[index].harga);

  if (nama && harga) {
    data[index].nama = nama;
    data[index].harga = parseInt(harga);
  }

  saveProdukAdmin(data);
  renderAdmin();
}

// AUTO LOAD ADMIN
if (document.getElementById("adminList")) {
  renderAdmin();
}

// ================= CHECKOUT =================
const checkoutList = document.getElementById("checkoutList");

if (checkoutList) {
  let cart = getCart();
  let html = "";
  let total = 0;

  if (cart.length === 0) {
    checkoutList.innerHTML = "<p>Keranjang kosong</p>";
  } else {
    cart.forEach(p => {
      total += (p.harga || 0) * (p.qty || 0);
      html += `
        <div class="checkout-item">
          <p>${p.nama}</p>
          <span>${p.qty}x</span>
          <span>${rupiah(p.harga)}</span>
        </div>
      `;
    });
    checkoutList.innerHTML = html;
  }

  const totalCheckout = document.getElementById("totalCheckout");
  if (totalCheckout) totalCheckout.innerText = rupiah(total);
}

// ================= BAYAR =================
function bayar() {
  let cart = getCart();

  if (cart.length === 0) {
    alert("Keranjang kosong!");
    return;
  }

  alert("Pembayaran berhasil!");
  localStorage.removeItem("cart");
  window.location.href = "index.php";
}

// ================= BACK TO TOP =================
const backBtn = document.getElementById("backToTop");

if (backBtn) {
  window.addEventListener("scroll", () => {
    backBtn.style.display = window.scrollY > 300 ? "block" : "none";
  });

  backBtn.addEventListener("click", () => {
    window.scrollTo({ top: 0, behavior: "smooth" });
  });
}

document.querySelectorAll(".kategori-bar button").forEach(btn => {
  btn.addEventListener("click", function (e) {
    
    const circle = document.createElement("span");
    circle.classList.add("ripple");

    const rect = this.getBoundingClientRect();
    const size = Math.max(rect.width, rect.height);

    circle.style.width = circle.style.height = size + "px";
    circle.style.left = e.clientX - rect.left - size / 2 + "px";
    circle.style.top = e.clientY - rect.top - size / 2 + "px";

    this.appendChild(circle);

    setTimeout(() => {
      circle.remove();
    }, 500);
  });
});