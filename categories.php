<?php
$pageTitle = 'Categories - Grab School';
$activePage = 'categories';
include('partials-front/menu.php');

$categories = [];
$sql = "SELECT id, title, image_name FROM tbl_category WHERE active='Yes' ORDER BY id ASC";
if ($res = mysqli_query($conn, $sql)) {
    while ($row = mysqli_fetch_assoc($res)) {
        $categories[] = $row;
    }
}
?>

<section class="food-search text-center">
    <div class="container">
        <header class="section-header">
            <h2>Categories</h2>
        </header>

        <div class="grid three">
            <?php if (empty($categories)) { ?>
                <p class="no-results">No categories found.</p>
            <?php } else { ?>
                <?php foreach ($categories as $cat) { ?>
                    <a class="card category" href="category-foods.php?category_id=<?php echo (int)$cat['id']; ?>">
                        <img src="images/category/<?php echo htmlspecialchars($cat['image_name']); ?>" alt="<?php echo htmlspecialchars($cat['title']); ?>">
                        <span><?php echo htmlspecialchars($cat['title']); ?></span>
                    </a>
                <?php } ?>
            <?php } ?>
        </div>
    </div>
</section>

<?php include('partials-front/footer.php'); ?>

