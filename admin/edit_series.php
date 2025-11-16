<?php
session_start();
if (!isset($_SESSION['loggedin'])) {
    header('Location: login.php');
    exit;
}

require_once '../includes/db.php';

$id = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $overview = $_POST['overview'];
    $is_premiere = isset($_POST['is_premiere']) ? 1 : 0;

    $stmt = $conn->prepare("UPDATE series SET name = ?, overview = ?, is_premiere = ? WHERE id = ?");
    $stmt->bind_param("ssii", $name, $overview, $is_premiere, $id);
    $stmt->execute();
    header('Location: manage_series.php');
    exit;
}

$result = $conn->query("SELECT * FROM series WHERE id = $id");
$series = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Series</title>
    <link rel="stylesheet" type="text/css" href="../assets/css/style.css">
</head>
<body>
    <header>
        <h1>Edit Series</h1>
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
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" value="<?php echo $series['name']; ?>" required>
            <label for="overview">Overview:</label>
            <textarea id="overview" name="overview" required><?php echo $series['overview']; ?></textarea>
            <label for="is_premiere">Premiere:</label>
            <input type="checkbox" id="is_premiere" name="is_premiere" <?php echo $series['is_premiere'] ? 'checked' : ''; ?>>
            <button type="submit">Update</button>
        </form>
    </main>
</body>
</html>