<?php
require_once 'includes/functions.php';

$category_id = $_GET['id'];
$movies = get_movies_by_category($category_id);
$series = get_series_by_category($category_id);

// Get category name
global $conn;
$stmt = $conn->prepare("SELECT name FROM categories WHERE id = ?");
$stmt->bind_param("i", $category_id);
$stmt->execute();
$category_name = $stmt->get_result()->fetch_assoc()['name'];
?>
<!DOCTYPE html>
<html>
<head>
    <title><?php echo $category_name; ?></title>
    <link rel="stylesheet" type="text/css" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <section class="category-content">
        <h2><?php echo $category_name; ?></h2>

        <h3>Movies</h3>
        <div class="poster-grid">
            <?php while ($item = $movies->fetch_assoc()): ?>
                <a href="movie.php?id=<?php echo $item['id']; ?>">
                    <img src="https://image.tmdb.org/t/p/w500<?php echo $item['poster_path']; ?>" alt="<?php echo $item['title']; ?>">
                </a>
            <?php endwhile; ?>
        </div>

        <h3>Series</h3>
        <div class="poster-grid">
            <?php while ($item = $series->fetch_assoc()): ?>
                <a href="series.php?id=<?php echo $item['id']; ?>">
                    <img src="https://image.tmdb.org/t/p/w500<?php echo $item['poster_path']; ?>" alt="<?php echo $item['name']; ?>">
                </a>
            <?php endwhile; ?>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
</body>
</html>