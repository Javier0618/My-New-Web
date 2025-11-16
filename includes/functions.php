<?php
require_once 'db.php';

function get_hero_content() {
    global $conn;
    $sql = "SELECT 'movie' as type, id, title as name, backdrop_path FROM movies WHERE backdrop_path IS NOT NULL
            UNION
            SELECT 'series' as type, id, name, backdrop_path FROM series WHERE backdrop_path IS NOT NULL
            ORDER BY RAND() LIMIT 5";
    return $conn->query($sql);
}

function get_recently_added() {
    global $conn;
    $sql = "(SELECT 'movie' as type, id, title as name, poster_path, created_at FROM movies ORDER BY created_at DESC LIMIT 10)
            UNION
            (SELECT 'series' as type, id, name, poster_path, created_at FROM series ORDER BY created_at DESC LIMIT 10)
            ORDER BY created_at DESC LIMIT 10";
    return $conn->query($sql);
}

function get_premieres() {
    global $conn;
    $sql = "(SELECT 'movie' as type, id, title as name, poster_path FROM movies WHERE is_premiere = 1)
            UNION
            (SELECT 'series' as type, id, name, poster_path FROM series WHERE is_premiere = 1)
            ORDER BY RAND() LIMIT 10";
    return $conn->query($sql);
}

function get_categories() {
    global $conn;
    return $conn->query("SELECT * FROM categories");
}

function get_movies_by_category($category_id) {
    global $conn;
    $stmt = $conn->prepare("SELECT m.* FROM movies m JOIN movie_categories mc ON m.id = mc.movie_id WHERE mc.category_id = ?");
    $stmt->bind_param("i", $category_id);
    $stmt->execute();
    return $stmt->get_result();
}

function get_series_by_category($category_id) {
    global $conn;
    $stmt = $conn->prepare("SELECT s.* FROM series s JOIN series_categories sc ON s.id = sc.series_id WHERE sc.category_id = ?");
    $stmt->bind_param("i", $category_id);
    $stmt->execute();
    return $stmt->get_result();
}

function get_movie($id) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM movies WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

function get_series($id) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM series WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

function get_seasons($series_id) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM seasons WHERE series_id = ? ORDER BY season_number");
    $stmt->bind_param("i", $series_id);
    $stmt->execute();
    return $stmt->get_result();
}

function get_episodes($season_id) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM episodes WHERE season_id = ? ORDER BY episode_number");
    $stmt->bind_param("i", $season_id);
    $stmt->execute();
    return $stmt->get_result();
}

function get_movie_links($movie_id) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM movie_links WHERE movie_id = ?");
    $stmt->bind_param("i", $movie_id);
    $stmt->execute();
    return $stmt->get_result();
}

function get_episode_links($episode_id) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM episode_links WHERE episode_id = ?");
    $stmt->bind_param("i", $episode_id);
    $stmt->execute();
    return $stmt->get_result();
}
?>