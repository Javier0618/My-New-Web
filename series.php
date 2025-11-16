<?php
require_once 'includes/functions.php';

if (isset($_GET['id'])) {
    $series = get_series($_GET['id']);
    $seasons = get_seasons($_GET['id']);
    $page_title = $series['name'];
} else {
    function get_all_series() {
        global $conn;
        return $conn->query("SELECT 'series' as type, id, name, poster_path FROM series ORDER BY name");
    }
    $series_list = get_all_series();
    $page_title = 'All Series';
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

    <?php if (isset($series)): ?>
        <section class="series-details" style="background-image: url('https://image.tmdb.org/t/p/original<?php echo $series['backdrop_path']; ?>');">
            <div class="details-content">
                <h1><?php echo $series['name']; ?></h1>
                <p><?php echo $series['overview']; ?></p>
                <h3>Seasons</h3>
                <?php while ($season = $seasons->fetch_assoc()): ?>
                    <h4><?php echo $season['name']; ?></h4>
                    <ul>
                        <?php
                        $episodes = get_episodes($season['id']);
                        while ($episode = $episodes->fetch_assoc()):
                            $links = get_episode_links($episode['id']);
                        ?>
                            <li>
                                <?php echo $episode['episode_number'] . '. ' . $episode['name']; ?>
                                <ul>
                                    <?php while ($link = $links->fetch_assoc()): ?>
                                        <li><a href="<?php echo $link['url']; ?>" target="_blank"><?php echo $link['quality'] . ' - ' . $link['language']; ?></a></li>
                                    <?php endwhile; ?>
                                </ul>
                            </li>
                        <?php endwhile; ?>
                    </ul>
                <?php endwhile; ?>
            </div>
        </section>
    <?php else: ?>
        <section class="all-content">
            <h2>All Series</h2>
            <div class="poster-grid">
                <?php while ($item = $series_list->fetch_assoc()): ?>
                    <a href="series.php?id=<?php echo $item['id']; ?>">
                        <img src="https://image.tmdb.org/t/p/w500<?php echo $item['poster_path']; ?>" alt="<?php echo $item['name']; ?>">
                    </a>
                <?php endwhile; ?>
            </div>
        </section>
    <?php endif; ?>

    <?php include 'includes/footer.php'; ?>
</body>
</html>