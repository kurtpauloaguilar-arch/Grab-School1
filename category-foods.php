<?php
$categoryId = isset($_GET['category_id']) ? (int)$_GET['category_id'] : 0;

include_once(__DIR__ . '/config/constants.php');

$categoryTitle = 'Category';
if ($categoryId > 0) {
    $sqlCat = "SELECT title FROM tbl_category WHERE id=$categoryId LIMIT 1";
    if ($resCat = mysqli_query($conn, $sqlCat)) {
        if ($rowCat = mysqli_fetch_assoc($resCat)) {
            $categoryTitle = $rowCat['title'];
        }
    }
}

$pageTitle = $categoryTitle . ' - Grab School';
$activePage = 'categories';
include('partials-front/menu.php');

$foods = [];
if ($categoryId > 0) {
    $sql = "SELECT id, title, description, price, image_name FROM tbl_food WHERE active='Yes' AND category_id=$categoryId ORDER BY id DESC";
    if ($res = mysqli_query($conn, $sql)) {
        while ($row = mysqli_fetch_assoc($res)) {
            $foods[] = $row;
        }
    }
}
?>

<section class="menu-preview">
    <div class="container">
        <header class="section-header">
            <h2><?php echo htmlspecialchars($categoryTitle); ?></h2>
            <a class="link" href="categories.php">Back to categories</a>
        </header>

        <div class="grid three">
            <?php if ($categoryId <= 0) { ?>
                <p class="no-results">Invalid category.</p>
            <?php } elseif (empty($foods)) { ?>
                <p class="no-results">No foods found in this category.</p>
            <?php } else { ?>
                <?php foreach ($foods as $food) { ?>
                    <div class="card food">
                        <img src="images/food/<?php echo htmlspecialchars($food['image_name']); ?>" alt="<?php echo htmlspecialchars($food['title']); ?>">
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
                                data-img="<?php echo htmlspecialchars('images/food/'.$food['image_name'], ENT_QUOTES); ?>"
                            >Add to Cart</button>
                        </div>
                    </div>
                <?php } ?>
            <?php } ?>
        </div>
    </div>
</section>

<?php include('partials-front/footer.php'); ?>

