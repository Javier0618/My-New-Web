<?php
session_start();
if (!isset($_SESSION['loggedin'])) {
    header('Location: login.php');
    exit;
}

require_once '../includes/db.php';

$id = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $overview = $_POST['overview'];
    $is_premiere = isset($_POST['is_premiere']) ? 1 : 0;

    $stmt = $conn->prepare("UPDATE movies SET title = ?, overview = ?, is_premiere = ? WHERE id = ?");
    $stmt->bind_param("ssii", $title, $overview, $is_premiere, $id);
    $stmt->execute();
    header('Location: manage_movies.php');
    exit;
}

$result = $conn->query("SELECT * FROM movies WHERE id = $id");
$movie = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Movie</title>
    <link rel="stylesheet" type="text/css" href="../assets/css/style.css">
</head>
<body>
    <header>
        <h1>Edit Movie</h1>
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
            <label for="title">Title:</label>
            <input type="text" id="title" name="title" value="<?php echo $movie['title']; ?>" required>
            <label for="overview">Overview:</label>
            <textarea id="overview" name="overview" required><?php echo $movie['overview']; ?></textarea>
            <label for="is_premiere">Premiere:</label>
            <input type="checkbox" id="is_premiere" name="is_premiere" <?php echo $movie['is_premiere'] ? 'checked' : ''; ?>>
            <button type="submit">Update</button>
        </form>
    </main>
</body>
</html>