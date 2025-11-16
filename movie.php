<?php
require_once 'includes/functions.php';

if (isset($_GET['id'])) {
    $movie = get_movie($_GET['id']);
    $links = get_movie_links($_GET['id']);
    $page_title = $movie['title'];
} else {
    function get_all_movies() {
        global $conn;
        return $conn->query("SELECT 'movie' as type, id, title as name, poster_path FROM movies ORDER BY title");
    }
    $movies = get_all_movies();
    $page_title = 'All Movies';
}
?>
<!DOCTYPE html>
<html>
<head>
    <title><?php echo $page_title; ?></title>
    <link rel="stylesheet" type="text/css" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <?php if (isset($movie)): ?>
        <section class="movie-details" style="background-image: url('https://image.tmdb.org/t/p/original<?php echo $movie['backdrop_path']; ?>');">
            <div class="details-content">
                <h1><?php echo $movie['title']; ?></h1>
                <p><?php echo $movie['overview']; ?></p>
                <h3>Watch Links</h3>
                <ul>
                    <?php while ($link = $links->fetch_assoc()): ?>
                        <li><a href="<?php echo $link['url']; ?>" target="_blank"><?php echo $link['quality'] . ' - ' . $link['language']; ?></a></li>
                    <?php endwhile; ?>
                </ul>
            </div>
        </section>
    <?php else: ?>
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
    <?php endif; ?>

    <?php include 'includes/footer.php'; ?>
</body>
</html>