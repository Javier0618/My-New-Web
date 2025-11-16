<?php
session_start();
if (!isset($_SESSION['loggedin'])) {
    header('Location: login.php');
    exit;
}

require_once '../includes/tmdb.php';
require_once '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $query = $_POST['query'];
    $type = $_POST['type'];
    $results = search_tmdb($query, $type);
}

if (isset($_GET['import_id']) && isset($_GET['type'])) {
    $tmdb_id = $_GET['import_id'];
    $type = $_GET['type'];

    if ($type === 'movie') {
        $details = get_movie_details($tmdb_id);
        $stmt = $conn->prepare("INSERT INTO movies (tmdb_id, title, overview, poster_path, backdrop_path, release_date, vote_average) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isssssd", $details['id'], $details['title'], $details['overview'], $details['poster_path'], $details['backdrop_path'], $details['release_date'], $details['vote_average']);
        $stmt->execute();
        $movie_id = $stmt->insert_id;

        foreach ($details['genres'] as $genre) {
            // Check if category exists
            $stmt = $conn->prepare("SELECT id FROM categories WHERE tmdb_id = ?");
            $stmt->bind_param("i", $genre['id']);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result->num_rows > 0) {
                $category_id = $result->fetch_assoc()['id'];
            } else {
                // Insert category
                $stmt = $conn->prepare("INSERT INTO categories (tmdb_id, name) VALUES (?, ?)");
                $stmt->bind_param("is", $genre['id'], $genre['name']);
                $stmt->execute();
                $category_id = $stmt->insert_id;
            }

            // Insert into movie_categories
            $stmt = $conn->prepare("INSERT INTO movie_categories (movie_id, category_id) VALUES (?, ?)");
            $stmt->bind_param("ii", $movie_id, $category_id);
            $stmt->execute();
        }


    } elseif ($type === 'tv') {
        $details = get_series_details($tmdb_id);
        $stmt = $conn->prepare("INSERT INTO series (tmdb_id, name, overview, poster_path, backdrop_path, first_air_date, vote_average) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isssssd", $details['id'], $details['name'], $details['overview'], $details['poster_path'], $details['backdrop_path'], $details['first_air_date'], $details['vote_average']);
        $stmt->execute();
        $series_id = $stmt->insert_id;

        foreach ($details['genres'] as $genre) {
            // Check if category exists
            $stmt = $conn->prepare("SELECT id FROM categories WHERE tmdb_id = ?");
            $stmt->bind_param("i", $genre['id']);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result->num_rows > 0) {
                $category_id = $result->fetch_assoc()['id'];
            } else {
                // Insert category
                $stmt = $conn->prepare("INSERT INTO categories (tmdb_id, name) VALUES (?, ?)");
                $stmt->bind_param("is", $genre['id'], $genre['name']);
                $stmt->execute();
                $category_id = $stmt->insert_id;
            }

            // Insert into series_categories
            $stmt = $conn->prepare("INSERT INTO series_categories (series_id, category_id) VALUES (?, ?)");
            $stmt->bind_param("ii", $series_id, $category_id);
            $stmt->execute();
        }


        foreach ($details['seasons'] as $season_data) {
            $season_details = get_season_details($tmdb_id, $season_data['season_number']);
            $stmt = $conn->prepare("INSERT INTO seasons (series_id, tmdb_id, season_number, name, overview, poster_path, air_date) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("iiissss", $series_id, $season_details['id'], $season_details['season_number'], $season_details['name'], $season_details['overview'], $season_details['poster_path'], $season_details['air_date']);
            $stmt->execute();
            $season_id = $stmt->insert_id;

            foreach ($season_details['episodes'] as $episode_data) {
                $stmt = $conn->prepare("INSERT INTO episodes (season_id, tmdb_id, episode_number, name, overview, still_path, air_date) VALUES (?, ?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("iiissss", $season_id, $episode_data['id'], $episode_data['episode_number'], $episode_data['name'], $episode_data['overview'], $episode_data['still_path'], $episode_data['air_date']);
                $stmt->execute();
            }
        }
    }
    $redirect_type = ($type === 'tv') ? 'series' : $type;
    header("Location: manage_{$redirect_type}.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Import from TMDB</title>
    <link rel="stylesheet" type="text/css" href="../assets/css/style.css">
</head>
<body>
    <header>
        <h1>Import from TMDB</h1>
    </header>
    <nav>
        <ul>
            <li><a href="index.php">Dashboard</a></li>
            <li><a href="import.php">Import</a></li>
            <li><a href="manage_movies.php">Manage Movies</a></li>
            <li><a href="manage_series.php">Manage Series</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </nav>
    <main>
        <form method="post">
            <input type="text" name="query" placeholder="Search on TMDB" required>
            <select name="type">
                <option value="movie">Movie</option>
                <option value="tv">Series</option>
            </select>
            <button type="submit">Search</button>
        </form>

        <?php if (isset($results)): ?>
            <h2>Search Results</h2>
            <ul>
                <?php foreach ($results['results'] as $result): ?>
                    <li>
                        <?php if (isset($result['title'])): ?>
                            <h3><?php echo $result['title']; ?></h3>
                        <?php else: ?>
                            <h3><?php echo $result['name']; ?></h3>
                        <?php endif; ?>
                        <a href="import.php?import_id=<?php echo $result['id']; ?>&type=<?php echo $type; ?>">Import</a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </main>
</body>
</html>