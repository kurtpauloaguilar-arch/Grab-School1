<?php
$pageTitle = 'Home - Grab School';
$activePage = 'home';
include('partials-front/menu.php');
?>

    <!-- fOOD sEARCH Section Starts Here -->
    <section class="hero">
        <div class="container hero-inner">
            <div class="hero-copy">
                <h1>Skip the Line, Savor the Time.</h1>
                <p>Discover campus favorites and new cravings. Search dishes, browse categories, and order in seconds.</p>
                <form action="food-search.php" method="POST" class="search-bar">
                    <input type="search" name="search" placeholder="Search for food..." required>
                    <button class="btn primary" type="submit" name="submit">Search</button>
                </form>
            </div>
            <div class="hero-media">
                <img src="images/Grabschool.jpg" alt="Delicious food collage">
            </div>
        </div>
    </section>
    <!-- fOOD sEARCH Section Ends Here -->

    <!-- CAtegories Section Starts Here -->
    <section class="home-categories">
        <div class="container">
            <header class="section-header">
                <h2>Explore Categories</h2>
                <a class="link" href="categories.php">View all</a>
            </header>
            <div class="grid three">
                <a class="card category" href="category-foods.php?category_id=1">
                    <img src="images/bgnoodle.jpg" alt="Noodle Dish">
                    <span>Noodle Dish</span>
                </a>
                <a class="card category" href="category-foods.php?category_id=2">
                    <img src="images/coke.jpg" alt="Drinks">
                    <span>Drinks</span>
                </a>
                <a class="card category" href="category-foods.php?category_id=3">
                    <img src="images/siopao.jpg" alt="Steamed">
                    <span>Steamed</span>
                </a>
                <a class="card category" href="category-foods.php?category_id=3">
                    <img src="images/fries.jpg" alt="Snacks">
                    <span>Snacks</span>
                </a>
                <a class="card category" href="category-foods.php?category_id=4">
                    <img src="images/choco.jpg" alt="Desserts">
                    <span>Desserts</span>
                </a>
            </div>
        </div>
    </section>
    <!-- Categories Section Ends Here -->

    <!-- fOOD MEnu Section Starts Here -->
    <section class="menu-preview">
        <div class="container">
            <header class="section-header">
                <h2>Popular Dishes</h2>
                <a class="link" href="foods.php">See all foods</a>
            </header>
            <div class="grid three">
                <article class="card food">
                    <img src="images/chilimansi.jpg" alt="Pancit Canton">
                    <div class="food-info">
                        <h3>Pancit Canton (Chilimansi)</h3>
                        <p class="price">₱50.00</p>
                        <p class="muted">Stir-fried noodles with savory sauce.</p>
                        <a class="btn primary" href="checkout.php">Order Now</a>
                        <button class="add-to-cart" onclick="addToCart('Pancit Canton (Chilimansi)', 50.00, 'images/chilimansi.jpg')">Add to Cart</button>
                    </div>
                </article>
                <article class="card food">
                    <img src="images/waffle.jpg" alt="Waffle">
                    <div class="food-info">
                        <h3>Waffle</h3>
                        <p class="price">₱80.00</p>
                        <p class="muted">Sweet and soft waffle with syrup or chocolate.</p>
                        <a class="btn primary" href="checkout.php">Order Now</a>
                        <button class="add-to-cart" onclick="addToCart('Waffle', 80.00, 'images/waffle.jpg')">Add to Cart</button>
                    </div>
                </article>
                <article class="card food">
                    <img src="images/fries.jpg" alt="Fries">
                    <div class="food-info">
                        <h3>Fries</h3>
                        <p class="price">₱50.00</p>
                        <p class="muted">Fried potato fries served with ketchup.</p>
                        <a class="btn primary" href="checkout.php">Order Now</a>
                        <button class="add-to-cart" onclick="addToCart('Fries', 50.00, 'images/fries.jpg')">Add to Cart</button>
                    </div>
                </article>
            </div>
        </div>
    </section>
    <!-- fOOD Menu Section Ends Here -->

<?php include('partials-front/footer.php'); ?>

