<?php
require_once 'includes/functions.php';

$hero_content = get_hero_content();
$recently_added = get_recently_added();
$premieres = get_premieres();
$categories = get_categories();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Movies and Series</title>
    <link rel="stylesheet" type="text/css" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <section class="hero-slider">
        <?php while ($item = $hero_content->fetch_assoc()): ?>
            <div class="slide" style="background-image: url('https://image.tmdb.org/t/p/original<?php echo $item['backdrop_path']; ?>');">
                <div class="slide-content">
                    <h2><?php echo $item['name']; ?></h2>
                    <a href="<?php echo $item['type']; ?>.php?id=<?php echo $item['id']; ?>">View More</a>
                </div>
            </div>
        <?php endwhile; ?>
    </section>

    <section class="recently-added">
        <h2>Recently Added</h2>
        <div class="poster-grid">
            <?php while ($item = $recently_added->fetch_assoc()): ?>
                <a href="<?php echo $item['type']; ?>.php?id=<?php echo $item['id']; ?>">
                    <img src="https://image.tmdb.org/t/p/w500<?php echo $item['poster_path']; ?>" alt="<?php echo $item['name']; ?>">
                </a>
            <?php endwhile; ?>
        </div>
    </section>

    <section class="premieres">
        <h2>Premieres</h2>
        <div class="poster-grid">
            <?php while ($item = $premieres->fetch_assoc()): ?>
                <a href="<?php echo $item['type']; ?>.php?id=<?php echo $item['id']; ?>">
                    <img src="https://image.tmdb.org/t/p/w500<?php echo $item['poster_path']; ?>" alt="<?php echo $item['name']; ?>">
                </a>
            <?php endwhile; ?>
        </div>
    </section>

    <section class="categories">
        <h2>Categories</h2>
        <ul>
            <?php while ($category = $categories->fetch_assoc()): ?>
                <li><a href="category.php?id=<?php echo $category['id']; ?>"><?php echo $category['name']; ?></a></li>
            <?php endwhile; ?>
        </ul>
    </section>

    <?php include 'includes/footer.php'; ?>
    <script src="assets/js/main.js"></script>
</body>
</html>