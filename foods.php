<?php
$pageTitle = 'Foods - Grab School';
$activePage = 'foods';
include('partials-front/menu.php');

$foods = [];
$sql = "SELECT id, title, description, price, image_name FROM tbl_food WHERE active='Yes' ORDER BY id DESC";
if ($res = mysqli_query($conn, $sql)) {
    while ($row = mysqli_fetch_assoc($res)) {
        $foods[] = $row;
    }
}
?>

<section class="food-search-section">
    <div class="container">
        <form action="food-search.php" method="POST" class="search-bar">
            <input type="search" name="search" placeholder="Search for Food..." required>
            <button type="submit" class="btn primary">Search</button>
        </form>
    </div>
</section>

<section class="menu-preview">
    <div class="container">
        <div class="section-header">
            <h2>Food Menu</h2>
        </div>

        <div class="grid three">
            <?php if (empty($foods)) { ?>
                <p class="no-results">No foods available.</p>
            <?php } else { ?>
                <?php foreach ($foods as $food) { ?>
                    <div class="card food">
                        <?php
                        $imgName = (string)($food['image_name'] ?? '');
                        $imgSrc = $imgName !== '' ? 'images/food/' . $imgName : 'images/grab.jpg';
                        ?>
                        <img src="<?php echo htmlspecialchars($imgSrc); ?>" alt="<?php echo htmlspecialchars($food['title']); ?>">
                        <div class="food-info">
                            <h3><?php echo htmlspecialchars($food['title']); ?></h3>
                            <p class="price">₱<?php echo number_format((float)$food['price'], 2); ?></p>
                            <p class="muted"><?php echo htmlspecialchars($food['description']); ?></p>
                            <a href="checkout.php" class="btn primary">Order Now</a>
                            <button
                                class="add-to-cart"
                                type="button"
                                data-name="<?php echo htmlspecialchars($food['title'], ENT_QUOTES); ?>"
                                data-price="<?php echo htmlspecialchars((string)$food['price'], ENT_QUOTES); ?>"
                                data-img="<?php echo htmlspecialchars($imgSrc, ENT_QUOTES); ?>"
                            >Add to Cart</button>
                        </div>
                    </div>
                <?php } ?>
            <?php } ?>
        </div>
    </div>
</section>

<?php include('partials-front/footer.php'); ?>

