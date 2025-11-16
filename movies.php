<?php
require_once 'includes/functions.php';

function get_all_movies() {
    global $conn;
    return $conn->query("SELECT 'movie' as type, id, title as name, poster_path FROM movies ORDER BY title");
}

$movies = get_all_movies();
?>
<!DOCTYPE html>
<html>
<head>
    <title>All Movies</title>
    <link rel="stylesheet" type="text/css" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <section class="all-content">
        <h2>All Movies</h2>
        <div class="poster-grid">
            <?php while ($item = $movies->fetch_assoc()): ?>
                <a href="movie.php?id=<?php echo $item['id']; ?>">
                    <img src="https://image.tmdb.org/t/p/w500<?php echo $item['poster_path']; ?>" alt="<?php echo $item['name']; ?>">
                </a>
            <?php endwhile; ?>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
</body>
</html>