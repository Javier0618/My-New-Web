<?php
session_start();
if (!isset($_SESSION['loggedin'])) {
    header('Location: login.php');
    exit;
}

require_once '../includes/db.php';

$episode_id = $_GET['episode_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_link'])) {
        $url = $_POST['url'];
        $quality = $_POST['quality'];
        $language = $_POST['language'];
        $stmt = $conn->prepare("INSERT INTO episode_links (episode_id, url, quality, language) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isss", $episode_id, $url, $quality, $language);
        $stmt->execute();
    } elseif (isset($_POST['update_link'])) {
        $id = $_POST['id'];
        $url = $_POST['url'];
        $quality = $_POST['quality'];
        $language = $_POST['language'];
        $stmt = $conn->prepare("UPDATE episode_links SET url = ?, quality = ?, language = ? WHERE id = ?");
        $stmt->bind_param("sssi", $url, $quality, $language, $id);
        $stmt->execute();
    }
    header("Location: manage_episode_links.php?episode_id=$episode_id");
    exit;
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM episode_links WHERE id = $id");
    header("Location: manage_episode_links.php?episode_id=$episode_id");
    exit;
}

$result = $conn->query("SELECT * FROM episode_links WHERE episode_id = $episode_id");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Episode Links</title>
    <link rel="stylesheet" type="text/css" href="../assets/css/style.css">
</head>
<body>
    <header>
        <h1>Manage Episode Links</h1>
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
        <h2>Add New Link</h2>
        <form method="post">
            <input type="hidden" name="add_link" value="1">
            <input type="text" name="url" placeholder="URL" required>
            <input type="text" name="quality" placeholder="Quality">
            <input type="text" name="language" placeholder="Language">
            <button type="submit">Add Link</button>
        </form>

        <h2>Existing Links</h2>
        <table>
            <thead>
                <tr>
                    <th>URL</th>
                    <th>Quality</th>
                    <th>Language</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <form method="post">
                            <input type="hidden" name="update_link" value="1">
                            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                            <td><input type="text" name="url" value="<?php echo $row['url']; ?>" required></td>
                            <td><input type="text" name="quality" value="<?php echo $row['quality']; ?>"></td>
                            <td><input type="text" name="language" value="<?php echo $row['language']; ?>"></td>
                            <td>
                                <button type="submit">Update</button>
                                <a href="manage_episode_links.php?episode_id=<?php echo $episode_id; ?>&delete=<?php echo $row['id']; ?>">Delete</a>
                            </td>
                        </form>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </main>
</body>
</html>