<?php
$pageTitle = 'Checkout - Grab School';
$activePage = '';

$pageScripts = <<<'HTML'
<script>
  document.addEventListener('DOMContentLoaded', () => {
    if (typeof updateCartUI === 'function') updateCartUI();
  });

  document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('checkout-form');
    if (!form) return;

    form.addEventListener('submit', (e) => {
      e.preventDefault();
      const formData = new FormData(e.target);

      const order = {
        cart,
        customer: {
          name: formData.get('name'),
          grade: formData.get('grade'),
          strand: formData.get('strand'),
          phone: formData.get('phone'),
          section: formData.get('section'),
          room: formData.get('room')
        },
        total: (typeof getTotal === 'function') ? getTotal() : 0,
        timestamp: new Date().toISOString()
      };

      fetch('api/create-order.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ cart: order.cart, customer: order.customer })
      })
      .then(r => r.json().then(j => ({ ok: r.ok, status: r.status, body: j })))
      .then(({ ok, body }) => {
        if (!ok || !body?.ok) throw new Error(body?.error || 'Failed to place order');
        order.order_ref = body.order.order_ref;
        order.backend_total = body.order.total;

        localStorage.setItem('lastOrder', JSON.stringify(order));

        if (typeof showToast === 'function') showToast('Pickup order successful! Saved & cart cleared.');
        cart = [];
        if (typeof saveCart === 'function') saveCart();
        if (typeof updateCartUI === 'function') updateCartUI();
        setTimeout(() => window.location.href = `order.php?ref=${encodeURIComponent(order.order_ref)}`, 900);
      })
      .catch((err) => {
        console.error('Order API error:', err);
        if (typeof showToast === 'function') showToast('Order failed. Please try again.');
      });
    });
  });
</script>
HTML;

include('partials-front/menu.php');
?>

<section class="order-section">
    <div class="container">
        <h2 class="text-center">Checkout</h2>
        <div class="grid">
            <div class="card">
                <h3>Your Cart (<span id="cart-count">0</span> items)</h3>
                <div id="cart-items"></div>
                <div class="cart-total" id="cart-total">Total: ₱0.00</div>
            </div>

            <div class="card">
                <h3>Pickup Information</h3>
                <form id="checkout-form" class="pickup-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="name">Student Name</label>
                            <input type="text" id="name" name="name" placeholder="E.g. Aguilar, Kurt" required>
                        </div>
                        <div class="form-group">
                            <label for="grade">Grade Level</label>
                            <input type="text" id="grade" name="grade" placeholder="E.g. Grade 11" required>
                        </div>
                        <div class="form-group">
                            <label for="strand">Strand</label>
                            <input type="text" id="strand" name="strand" placeholder="E.g. ICT" required>
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone</label>
                            <input type="tel" id="phone" name="phone" placeholder="09xxxxxxxxx" pattern="09[0-9]{9}" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="section">Section</label>
                            <input type="text" id="section" name="section" placeholder="E.g. A2" required>
                        </div>
                        <div class="form-group">
                            <label for="room">Room #</label>
                            <input type="text" id="room" name="room" placeholder="E.g. Room 202" required>
                        </div>
                    </div>
                    <button type="submit" class="btn primary">Place Order for Pickup</button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php include('partials-front/footer.php'); ?>

