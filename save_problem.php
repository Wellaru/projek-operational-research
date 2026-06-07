<?php
// save_problem.php
// Saves the LP problem and solution to MySQL database

require_once 'db_config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve all fields
    $title = $conn->real_escape_string(trim($_POST['title']));
    $objective_type = 'max';
    $var1_name = $conn->real_escape_string(trim($_POST['var1_name']));
    $var2_name = $conn->real_escape_string(trim($_POST['var2_name']));
    $obj_coeff1 = floatval($_POST['obj_coeff1']);
    $obj_coeff2 = floatval($_POST['obj_coeff2']);
    $con1_coeff1 = floatval($_POST['con1_coeff1']);
    $con1_coeff2 = floatval($_POST['con1_coeff2']);
    $con1_rhs = floatval($_POST['con1_rhs']);
    $con2_coeff1 = floatval($_POST['con2_coeff1']);
    $con2_coeff2 = floatval($_POST['con2_coeff2']);
    $con2_rhs = floatval($_POST['con2_rhs']);
    $solution_x = floatval($_POST['solution_x']);
    $solution_y = floatval($_POST['solution_y']);
    $optimum_value = floatval($_POST['optimum_value']);
    
    $sql = "INSERT INTO lp_problems 
            (title, objective_type, var1_name, var2_name, obj_coeff1, obj_coeff2,
             constraint1_coeff1, constraint1_coeff2, constraint1_rhs,
             constraint2_coeff1, constraint2_coeff2, constraint2_rhs,
             solution_x, solution_y, optimum_value)
            VALUES 
            ('$title', '$objective_type', '$var1_name', '$var2_name', $obj_coeff1, $obj_coeff2,
             $con1_coeff1, $con1_coeff2, $con1_rhs,
             $con2_coeff1, $con2_coeff2, $con2_rhs,
             $solution_x, $solution_y, $optimum_value)";
    
    if ($conn->query($sql) === TRUE) {
        $success = "Problem saved successfully!";
        $saved_id = $conn->insert_id;
    } else {
        $error = "Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Save Problem - LP System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>💾 Save Status</h1>
        </header>
        <nav>
            <a href="index.php">🏠 Home</a>
            <a href="input_form.php">➕ New Problem</a>
            <a href="view_problems.php">📋 Saved Problems</a>
        </nav>
        <main>
            <?php if (isset($success)): ?>
                <div class="success-box">
                    <h3>✅ Success!</h3>
                    <p><?php echo $success; ?></p>
                    <p>Problem ID: <?php echo $saved_id; ?></p>
                    <a href="view_problems.php" class="btn-primary">View All Saved Problems</a>
                    <a href="input_form.php" class="btn-secondary">Solve Another</a>
                </div>
            <?php elseif (isset($error)): ?>
                <div class="error-box">
                    <h3>⚠️ Database Error</h3>
                    <p><?php echo htmlspecialchars($error); ?></p>
                    <a href="input_form.php" class="btn-primary">Go Back</a>
                </div>
            <?php else: ?>
                <div class="error-box">
                    <p>Invalid request.</p>
                    <a href="input_form.php">Start Over</a>
                </div>
            <?php endif; ?>
        </main>
        <footer>
            <p>Group Project - Linear Programming System | PHP + MySQL | GitHub Submission</p>
        </footer>
    </div>
</body>
</html>