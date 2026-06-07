<?php
// view_problems.php
// List all saved LP problems from database

require_once 'db_config.php';

$result = $conn->query("SELECT id, title, objective_type, optimum_value, created_at FROM lp_problems ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Saved LP Problems - Rider Allocation</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>📚 Saved Optimization Problems</h1>
            <p>Previously solved LP models</p>
        </header>
        <nav>
            <a href="index.php">🏠 Home</a>
            <a href="input_form.php">➕ New Problem</a>
            <a href="view_problems.php">📋 Saved Problems</a>
        </nav>
        <main>
            <?php if ($result && $result->num_rows > 0): ?>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Max. Profits</th>
                            <th>Optimum Value</th>
                            <th>Date Created</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td><?php echo htmlspecialchars($row['title']); ?></td>
                                <td><?php echo strtoupper($row['objective_type']); ?></td>
                                <td>RM<?php echo $row['optimum_value']; ?></td>
                                <td><?php echo $row['created_at']; ?></td>
                                <td><a href="view_problem_details.php?id=<?php echo $row['id']; ?>" class="btn-small">View Details</a></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="info-box">
                    <p>No problems saved yet. <a href="input_form.php">Create your first LP problem</a>.</p>
                </div>
            <?php endif; ?>
        </main>
        <footer>
            <p>Group Project - Linear Programming System | PHP + MySQL | GitHub Submission</p>
        </footer>
    </div>
</body>
</html>