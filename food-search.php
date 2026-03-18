<?php
$search = isset($_POST['search']) ? trim((string)$_POST['search']) : '';

$pageTitle = 'Search - Grab School';
$activePage = 'foods';
include('partials-front/menu.php');

$matchingFoods = [];
if ($search !== '') {
    $safe = mysqli_real_escape_string($conn, $search);
    $sql = "SELECT id, title, description, price, image_name
            FROM tbl_food
            WHERE active='Yes' AND (title LIKE '%$safe%' OR description LIKE '%$safe%')
            ORDER BY id DESC";
    if ($res = mysqli_query($conn, $sql)) {
        while ($row = mysqli_fetch_assoc($res)) {
            $matchingFoods[] = $row;
        }
    }
}
?>

<section class="hero">
    <div class="container">
        <h1>Search Results for "<?php echo htmlspecialchars($search); ?>"</h1>
        <form action="food-search.php" method="POST" class="search-bar">
            <input type="search" name="search" placeholder="Search foods..." value="<?php echo htmlspecialchars($search); ?>" required>
            <button class="btn primary" type="submit">Search</button>
        </form>
    </div>
</section>

<section class="menu-preview">
    <div class="container">
        <div class="grid three">
            <?php if ($search === '') { ?>
                <p class="no-results">Type something to search.</p>
            <?php } elseif (empty($matchingFoods)) { ?>
                <p class="no-results">No foods found matching "<?php echo htmlspecialchars($search); ?>".</p>
            <?php } else { ?>
                <?php foreach ($matchingFoods as $food) { ?>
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
                                onclick="addToCart(<?php echo json_encode($food['title']); ?>, <?php echo (float)$food['price']; ?>, <?php echo json_encode($imgSrc); ?>)"
                            >Add to Cart</button>
                        </div>
                    </div>
                <?php } ?>
            <?php } ?>
        </div>
    </div>
</section>

<?php include('partials-front/footer.php'); ?>

