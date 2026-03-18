<?php
$pageTitle = 'Order Confirmation - Grab School';
$activePage = '';

$pageScripts = <<<'HTML'
<script src="js/qrcode.min.js"></script>
<script>
  document.addEventListener('DOMContentLoaded', () => {
    if (typeof updateCartUI === 'function') updateCartUI();
    loadOrderDetails();
  });

  function loadOrderDetails() {
    const detailsDiv = document.getElementById('order-details');
    if (!detailsDiv) return;

    const params = new URLSearchParams(window.location.search);
    const ref = params.get('ref');

    const render = ({ orderId, customer, items, total, timeIso }) => {
      const time = new Date(timeIso).toLocaleString('en-PH');

      const itemsHtml = (items || []).map(item =>
        `<div style="display: flex; gap: 16px; padding: 12px 0; border-bottom: 1px solid #eef2f7;">
            <img src="${item.img || item.image || ''}" alt="${item.name}" style="width: 60px; height: 60px; border-radius: 8px; object-fit: cover;">
            <div style="flex: 1;">
              <h4 style="margin: 0 0 4px;">${item.name}</h4>
              <p style="margin: 0 0 4px; color: var(--muted);">₱${Number(item.price).toFixed(2)} × ${item.qty}</p>
            </div>
            <strong>₱${(Number(item.price) * item.qty).toFixed(2)}</strong>
         </div>`
      ).join('');

      const qrData = `${orderId}|${customer.phone}|${customer.room}`;

      detailsDiv.innerHTML = `
        <div class="pickup-info" style="background: #f0fdf4; padding: 20px; border-radius: 12px; margin-bottom: 24px;">
          <h3>Pickup Student Details</h3>
          <p><strong>Order ID:</strong> <span style="font-family: monospace;">${orderId}</span></p>
          <p><strong>Name:</strong> ${customer.name}</p>
          <p><strong>Grade:</strong> ${customer.grade}</p>
          <p><strong>Strand:</strong> ${customer.strand}</p>
          <p><strong>Phone:</strong> ${customer.phone}</p>
          <p><strong>Section:</strong> ${customer.section}</p>
          <p><strong>Room:</strong> ${customer.room}</p>
        </div>
        <div id="qr-section" style="text-align: center; background: white; padding: 20px; border-radius: 12px; margin-bottom: 24px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
          <h3>QR Code for Staff</h3>
          <p style="color: var(--muted); font-size: 0.9rem;">Scan at pickup counter</p>
          <canvas id="qr-canvas" style="width: 200px; height: 200px; border: 1px solid #e5e7eb; border-radius: 8px;"></canvas>
          <p style="font-family: monospace; font-size: 0.8rem; word-break: break-all; margin-top: 12px; padding: 8px; background: #f8fafc; border-radius: 4px;">${qrData}</p>
        </div>
        <div>
          <h3>Order Items</h3>
          ${itemsHtml}
          <div style="border-top: 2px solid #000; padding-top: 16px; font-size: 1.2rem; font-weight: 700; text-align: right;">
            Total: ₱${Number(total).toFixed(2)}
          </div>
        </div>
        <div style="margin-top: 20px; padding: 16px; background: #f8fafc; border-radius: 8px;">
          <p><strong>Order Time:</strong> ${time}</p>
          <p><em>Show QR or Order ID to staff at pickup counter.</em></p>
        </div>
      `;

      if (window.QRCode && QRCode.toCanvas) {
        QRCode.toCanvas(document.getElementById('qr-canvas'), qrData, {
          width: 200,
          margin: 1,
          color: { dark: '#000', light: '#FFF' }
        }, (error) => {
          if (error) console.error('QR error:', error);
        });
      }
    };

    const fallbackFromLocal = () => {
      const lastOrder = JSON.parse(localStorage.getItem('lastOrder') || 'null');
      if (!lastOrder || !lastOrder.cart || lastOrder.cart.length === 0) {
        detailsDiv.innerHTML = '<p class="text-center" style="color: #ef4444;">No recent order found.</p>';
        return;
      }
      const customer = lastOrder.customer || {};
      const orderId = lastOrder.order_ref || `GS${Date.now().toString(36).slice(-6).toUpperCase()}-${String(customer.room || '').replace(/[^a-z0-9]/gi, '')}`;
      render({
        orderId,
        customer,
        items: lastOrder.cart,
        total: lastOrder.total,
        timeIso: lastOrder.timestamp
      });
    };

    if (ref) {
      fetch(`api/get-order.php?ref=${encodeURIComponent(ref)}`)
        .then(r => r.json().then(j => ({ ok: r.ok, body: j })))
        .then(({ ok, body }) => {
          if (!ok || !body?.ok) throw new Error(body?.error || 'Order not found');
          const o = body.order;
          render({
            orderId: o.order_ref,
            customer: o.customer || {},
            items: (o.items || []).map(i => ({ name: i.name, price: i.price, qty: i.qty, img: i.img })),
            total: o.total,
            timeIso: o.created_at
          });
        })
        .catch((err) => {
          console.error('Order load error:', err);
          fallbackFromLocal();
        });
      return;
    }

    fallbackFromLocal();
  }

  function printOrder() {
    window.print();
  }
</script>
HTML;

include('partials-front/menu.php');
?>

<section class="order-section">
    <div class="container">
        <div class="card" style="max-width: 800px; margin: auto;">
            <h2 class="text-center" style="color: #10b981;">✅ Pickup Order Confirmed!</h2>
            <p class="text-center" style="color: var(--muted);">Order saved. Ready for pickup at your specified room. Show QR to staff.</p>

            <div id="order-details" style="margin: 30px 0;"></div>

            <div style="display: flex; gap: 12px; justify-content: center; flex-wrap: wrap;">
                <button onclick="printOrder()" class="btn secondary">Print Order</button>
                <a href="index.php" class="btn primary" onclick="localStorage.removeItem('lastOrder')">New Order</a>
            </div>
        </div>
    </div>
</section>

<?php include('partials-front/footer.php'); ?>

