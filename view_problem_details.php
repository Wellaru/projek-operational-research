<?php
// view_problem_details.php
// Show full details of a single saved LP problem

require_once 'db_config.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$problem = null;

if ($id > 0) {
    $stmt = $conn->prepare("SELECT * FROM lp_problems WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $problem = $result->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Problem Details - LP System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>📄 Problem Details</h1>
        </header>
        <nav>
            <a href="index.php">🏠 Home</a>
            <a href="input_form.php">➕ New Problem</a>
            <a href="view_problems.php">📋 Saved Problems</a>
        </nav>
        <main>
            <?php if ($problem): ?>
                <div class="result-card">
                    <h2><?php echo htmlspecialchars($problem['title']); ?></h2>
                    <div class="lp-formulation">
                        <h3>📐 LP Formulation</h3>
                        <p><strong>Objective:</strong> Maximise Profit 
                        Z = <?php echo $problem['obj_coeff1']; ?>·(<?php echo htmlspecialchars($problem['var1_name']); ?>) + <?php echo $problem['obj_coeff2']; ?>·(<?php echo htmlspecialchars($problem['var2_name']); ?>)</p>
                        <p><strong>Constraints:</strong><br>
                        <?php echo $problem['constraint1_coeff1']; ?>·(<?php echo htmlspecialchars($problem['var1_name']); ?>) + <?php echo $problem['constraint1_coeff2']; ?>·(<?php echo htmlspecialchars($problem['var2_name']); ?>) ≤ <?php echo $problem['constraint1_rhs']; ?> (Time)<br>
                        <?php echo $problem['constraint2_coeff1']; ?>·(<?php echo htmlspecialchars($problem['var1_name']); ?>) + <?php echo $problem['constraint2_coeff2']; ?>·(<?php echo htmlspecialchars($problem['var2_name']); ?>) ≤ <?php echo $problem['constraint2_rhs']; ?> (Distance)<br>
                        x ≥ 0, y ≥ 0
                        </p>
                    </div>
                    <div class="solution-box">
                        <h3>🏆 Optimal Solution (from saved record)</h3>
                        <p><?php echo htmlspecialchars($problem['var1_name']); ?> = <strong><?php echo $problem['solution_x']; ?></strong></p>
                        <p><?php echo htmlspecialchars($problem['var2_name']); ?> = <strong><?php echo $problem['solution_y']; ?></strong></p>
                        <p><strong>Optimum Value:</strong> RM<?php echo $problem['optimum_value']; ?></p>
                        <p><small>Saved on: <?php echo $problem['created_at']; ?></small></p>
                    </div>
                </div>
            <?php else: ?>
                <div class="error-box">
                    <p>Problem not found.</p>
                    <a href="view_problems.php" class="btn-primary">Back to List</a>
                </div>
            <?php endif; ?>
        </main>
        <footer>
            <p>Group Project - Linear Programming System | PHP + MySQL | GitHub Submission</p>
        </footer>
    </div>
</body>
</html>