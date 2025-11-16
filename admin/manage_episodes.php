<?php
session_start();
if (!isset($_SESSION['loggedin'])) {
    header('Location: login.php');
    exit;
}

require_once '../includes/db.php';

$season_id = $_GET['season_id'];

$result = $conn->query("SELECT * FROM episodes WHERE season_id = $season_id ORDER BY episode_number");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Episodes</title>
    <link rel="stylesheet" type="text/css" href="../assets/css/style.css">
</head>
<body>
    <header>
        <h1>Manage Episodes</h1>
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
                    <th>Episode Number</th>
                    <th>Name</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['episode_number']; ?></td>
                        <td><?php echo $row['name']; ?></td>
                        <td>
                            <a href="manage_episode_links.php?episode_id=<?php echo $row['id']; ?>">Manage Links</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </main>
</body>
</html>