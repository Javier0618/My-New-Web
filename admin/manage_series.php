<?php
session_start();
if (!isset($_SESSION['loggedin'])) {
    header('Location: login.php');
    exit;
}

require_once '../includes/db.php';

// Handle delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM series WHERE id = $id");
    header('Location: manage_series.php');
    exit;
}

$result = $conn->query("SELECT * FROM series");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Series</title>
    <link rel="stylesheet" type="text/css" href="../assets/css/style.css">
</head>
<body>
    <header>
        <h1>Manage Series</h1>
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
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['name']; ?></td>
                        <td>
                            <a href="edit_series.php?id=<?php echo $row['id']; ?>">Edit</a>
                            <a href="manage_series.php?delete=<?php echo $row['id']; ?>">Delete</a>
                            <a href="manage_seasons.php?series_id=<?php echo $row['id']; ?>">Manage Seasons</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </main>
</body>
</html>