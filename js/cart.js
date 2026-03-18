// cart.js - Enhanced Client-side Shopping Cart
// localStorage persistence, qty controls in dropdown, toast notifications, no alerts

function normalizeImgPath(img) {
  img = String(img || '');
  // Older pages stored `images/<file>` but food uploads live in `images/food/<file>`
  if (img.startsWith('images/') && !img.startsWith('images/food/')) {
    return 'images/food/' + img.slice('images/'.length);
  }
  return img;
}

let cart = (JSON.parse(localStorage.getItem('cart')) || []).map(item => ({
  ...item,
  img: normalizeImgPath(item.img)
}));
// Persist normalized cart so checkout renders correctly
localStorage.setItem('cart', JSON.stringify(cart));

function hashString(str) {
  // Unicode-safe string hash (stable across sessions)
  str = String(str);
  let hash = 0;
  for (let i = 0; i < str.length; i++) {
    hash = ((hash << 5) - hash) + str.charCodeAt(i);
    hash |= 0; // 32-bit
  }
  // Convert to unsigned base36 for compactness
  return (hash >>> 0).toString(36);
}

function itemId(name, price, img) {
  return `item_${hashString(`${name}|${price}|${img}`)}`;
}

function saveCart() {
  localStorage.setItem('cart', JSON.stringify(cart));
}

function findItem(id) {
  return cart.find(item => item.id === id);
}

function addToCart(name, price, img) {
  console.log('addToCart called with:', {name, price, img});
  try {
    img = normalizeImgPath(img);
    const id = itemId(name, price, img);
    let item = findItem(id);
    if (item) {
      item.qty += 1;
    } else {
      cart.push({id, name, price: parseFloat(price), img, qty: 1});
    }
    console.log('Item ID:', id, 'Cart length:', cart.length);
    saveCart();
    updateCartUI();
    showToast(`${name} added to cart (+1)`);
  } catch (error) {
    console.error('addToCart error:', error);
    showToast('Error adding to cart. Check console.');
  }
}

function changeQty(id, delta) {
  const item = findItem(id);
  if (item) {
    item.qty = Math.max(1, item.qty + delta);
    if (item.qty === 0) removeItem(id);
    else {
      saveCart();
      updateCartUI();
    }
  }
}

function removeItem(id) {
  cart = cart.filter(item => item.id !== id);
  saveCart();
  updateCartUI();
  showToast('Item removed');
}

function getTotal() {
  return cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
}

function updateCartUI() {
  // Update badge
  const badges = document.querySelectorAll('.cart-badge');
  const totalItems = cart.reduce((sum, item) => sum + item.qty, 0);
  badges.forEach(b => b.textContent = totalItems);

  // Update dropdowns
  const dropdowns = document.querySelectorAll('.cart-dropdown');
  dropdowns.forEach(dropdown => {
    if (cart.length === 0) {
      dropdown.innerHTML = '<p style="padding:12px;color:var(--muted)">Cart empty</p>';
    } else {
      dropdown.innerHTML = cart.map(item => `
        <div class="cart-item">
          <img src="${item.img}" alt="${item.name}" style="width:50px;height:50px;border-radius:8px;object-fit:cover;">
          <div style="flex:1;">
            <h4 style="margin:0 0 4px;font-size:0.95rem;">${item.name}</h4>
            <p style="margin:0 0 4px;color:var(--muted);font-size:0.85rem;">₱${item.price.toFixed(2)} x </p>
            <div style="display:flex;align-items:center;gap:4px;">
              <button onclick="changeQty('${item.id}', -1)" style="width:28px;height:28px;border:1px solid #d1d5db;border-radius:4px;background:white;cursor:pointer;font-size:16px;">-</button>
              <span style="min-width:24px;text-align:center;font-weight:600;">${item.qty}</span>
              <button onclick="changeQty('${item.id}', 1)" style="width:28px;height:28px;border:1px solid #d1d5db;border-radius:4px;background:white;cursor:pointer;font-size:16px;">+</button>
            </div>
          </div>
          <button onclick="removeItem('${item.id}')" style="background:#ef4444;color:white;border:none;border-radius:4px;width:28px;height:28px;cursor:pointer;font-size:16px;">×</button>
        </div>
      `).join('') + `
        <div class="cart-total" style="padding:12px 16px;font-weight:600;border-top:1px solid #eef2f7;background:var(--surface);">Total: ₱${getTotal().toFixed(2)}</div>
        <div style="padding:12px;">
          <a href="cart.php" style="display:inline-block;width:48%;text-align:center;margin-right:4%;" class="btn secondary">View Cart</a>
          <a href="checkout.php" style="display:inline-block;width:48%;" class="btn primary">Checkout</a>
        </div>
      `;
    }
  });

  // Update dedicated cart pages if present
  const itemsDiv = document.getElementById('cart-items');
  if (itemsDiv) renderDedicatedCart();
}

function renderDedicatedCart() {
  const itemsDiv = document.getElementById('cart-items');
  const countSpan = document.getElementById('cart-count');
  const totalSpan = document.getElementById('cart-total');
  const checkoutBtn = document.getElementById('checkout-btn');
  const count = cart.reduce((sum, item) => sum + item.qty, 0);
  
  if (countSpan) countSpan.textContent = count;
  if (totalSpan) totalSpan.textContent = `Total: ₱${getTotal().toFixed(2)}`;
  
  if (itemsDiv) {
    itemsDiv.innerHTML = cart.length ? cart.map(item => `
      <div class="cart-item" style="display:flex;gap:20px;justify-content:space-between;align-items:center;padding:16px 0;border-bottom:1px solid #eef2f7;">
        <img src="${item.img}" alt="${item.name}" style="width:60px;height:60px;border-radius:8px;object-fit:cover;flex-shrink:0;">
        <div style="flex:1;min-width:0;">
          <h4 style="margin:0 0 4px;font-size:1rem;">${item.name}</h4>
          <p style="margin:0 0 8px;color:var(--muted);font-size:0.95rem;">₱${item.price.toFixed(2)} x ${item.qty}</p>
          <div style="display:flex;gap:8px;align-items:center;justify-content:center;">
            <button onclick="changeQty('${item.id}', -1)" class="qty-btn" style="width:32px;height:32px;border:1px solid #d1d5db;border-radius:6px;background:white;cursor:pointer;">-</button>
            <span style="font-weight:600;min-width:32px;text-align:center;">${item.qty}</span>
            <button onclick="changeQty('${item.id}', 1)" class="qty-btn" style="width:32px;height:32px;border:1px solid #d1d5db;border-radius:6px;background:white;cursor:pointer;">+</button>
          </div>
        </div>
        <div style="flex-shrink:0;text-align:right;">
          <div style="font-weight:600;margin-bottom:4px;">₱${(item.price * item.qty).toFixed(2)}</div>
          <button onclick="removeItem('${item.id}')" style="background:#ef4444;color:white;border:none;border-radius:50%;width:36px;height:36px;cursor:pointer;font-size:18px;font-weight:bold;margin:0 auto;display:block;">×</button>
        </div>
      </div>
    `).join('') : '<p>Cart is empty. <a href="index.php">Continue Shopping</a></p>';
  }
  
  if (checkoutBtn) {
    checkoutBtn.style.display = 'block';
    checkoutBtn.disabled = count === 0;
    checkoutBtn.textContent = count === 0 ? 'Cart empty - Add items first' : 'Proceed to Checkout';
  }
}

function toggleCart() {
  const dropdowns = document.querySelectorAll('.cart-dropdown');
  dropdowns.forEach(dropdown => dropdown.classList.toggle('active'));
}

function showToast(msg) {
  // Remove existing toasts
  document.querySelectorAll('.toast').forEach(t => t.remove());
  
  const toast = document.createElement('div');
  toast.className = 'toast';
  toast.style.cssText = `
    position:fixed; top:80px; right:20px; background:#10b981; color:white; 
    padding:12px 20px; border-radius:8px; z-index:10000; font-weight:500;
    box-shadow:0 4px 12px rgba(0,0,0,0.15); max-width:300px;
  `;
  toast.textContent = msg;
  document.body.appendChild(toast);
  setTimeout(() => toast.remove(), 3000);
}

function checkout() {
  // console.log('Checkout triggered, cart length:', cart.length);
  if (cart.length === 0) {
    showToast('Cart empty');
    return;
  }
  window.location.href = 'checkout.php';
}

// Global exports for onclick
window.addToCart = addToCart;
window.changeQty = changeQty;
window.removeItem = removeItem;
window.toggleCart = toggleCart;
window.checkout = checkout;
window.getTotal = getTotal;
window.updateCartUI = updateCartUI;
window.showToast = showToast;

// Init
document.addEventListener('DOMContentLoaded', () => {
  updateCartUI();

  // Reliable click handler for pages that render buttons dynamically
  document.addEventListener('click', (e) => {
    const btn = e.target && e.target.closest ? e.target.closest('button.add-to-cart') : null;
    if (!btn) return;

    const name = btn.getAttribute('data-name');
    const price = btn.getAttribute('data-price');
    const img = btn.getAttribute('data-img');

    if (name != null && price != null && img != null) {
      addToCart(name, price, img);
    }
  });
});
