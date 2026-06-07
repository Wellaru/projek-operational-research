<?php
// index.php
// Landing page with project overview and navigation

require_once 'db_config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Food Delivery Rider Allocation - LP System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>🍔 Food Delivery Rider Allocation System</h1>
            <p>Linear Programming Optimization (Maximize Profits | Time & Distance Constraints)</p>
        </header>

        <nav>
            <a href="index.php">🏠 Home</a>
            <a href="input_form.php">➕ New Problem</a>
            <a href="view_problems.php">📋 Saved Problems</a>
        </nav>

        <main>
            <div class="hero">
                <h2>Optimize Your Rider's Daily Deliveries</h2>
                <p>This system uses <strong>Linear Programming with 2 variables and 2 constraints</strong> (time and distance) to maximize the profits for a food delivery rider.</p>
                <p>Rider constraints: limited <strong>working hours</strong> and <strong>total distance</strong> per shift. Each delivery zone consumes different time and distance per ride.</p>
                <a href="input_form.php" class="btn-primary">Get Started →</a>
            </div>

            <div class="info-section">
                <h3>📐 How It Works (Graphical Method)</h3>
                <p>With only two decision variables, the system evaluates all corner points of the feasible region:</p>
                <ul>
                    <li>Origin (0,0)</li>
                    <li>Intercepts of each constraint with X-axis and Y-axis</li>
                    <li>Intersection point of the two constraint lines</li>
                </ul>
                <p>The objective function (maximize profits) is then evaluated at each feasible corner to find the optimal solution.</p>

                <h3>📊 Example Scenario</h3>
                <p><strong>Zone A:</strong> 0.5 hours & 10 km per ride &nbsp;&nbsp;|&nbsp;&nbsp;
                   <strong>Zone B:</strong> 1 hour & 5 km per ride<br>
                   <strong>Rider limits:</strong> Max 8 hours, Max 100 km<br>
                   <strong>Objective:</strong> Maximize profits = x + y</p>
                <p>👉 The system will compute optimal allocation: e.g., 10 rides in Zone A, 3 rides in Zone B (or as per optimal corner).</p>
            </div>
        </main>

        <footer>
            <p>Group Project - Linear Programming System | PHP + MySQL | GitHub Submission</p>
        </footer>
    </div>
</body>
</html>