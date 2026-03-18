<?php
$pageTitle = 'Cart - Grab School';
$activePage = '';

$pageScripts = <<<HTML
<script>
  document.addEventListener('DOMContentLoaded', () => {
    if (typeof updateCartUI === 'function') updateCartUI();
  });
</script>
HTML;

include('partials-front/menu.php');
?>

<section class="order-section">
    <div class="container">
        <h2 class="text-center">Shopping Cart</h2>
        <div class="grid">
            <div class="card">
                <h3>Your Items (<span id="cart-count">0</span>)</h3>
                <div id="cart-items"></div>
                <div class="cart-total" id="cart-total">Total: ₱0.00</div>
            </div>

            <div class="card">
                <h3>Quick Checkout</h3>
                <a href="checkout.php" class="btn primary" id="checkout-btn" style="width:100%;margin-top:10px;display:inline-block;text-align:center;">Proceed to Checkout</a>
            </div>
        </div>
    </div>
</section>

<?php include('partials-front/footer.php'); ?>

