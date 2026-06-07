<?php
// solve.php
// LP Solver using corner point enumeration (2 variables, 2 constraints) - Maximisation only

require_once 'db_config.php';

// Helper function to check if a point satisfies all constraints
function satisfiesConstraints($x, $y, $con1_c1, $con1_c2, $con1_rhs, $con2_c1, $con2_c2, $con2_rhs, $eps = 1e-8) {
    if ($x < -$eps || $y < -$eps) return false;
    $x = max(0, $x);
    $y = max(0, $y);
    if ($con1_c1 * $x + $con1_c2 * $y > $con1_rhs + $eps) return false;
    if ($con2_c1 * $x + $con2_c2 * $y > $con2_rhs + $eps) return false;
    return true;
}

// Solve LP for MAXIMISATION only
function solveLP($objC1, $objC2, $c1a, $c1b, $c1rhs, $c2a, $c2b, $c2rhs) {
    $eps = 1e-8;
    $candidates = [];
    
    // 1. Origin
    $candidates[] = ['x' => 0, 'y' => 0];
    
    // 2. Intercepts with axes for constraint 1
    if (abs($c1a) > $eps) {
        $x_int = $c1rhs / $c1a;
        if ($x_int >= -$eps) $candidates[] = ['x' => max(0, $x_int), 'y' => 0];
    }
    if (abs($c1b) > $eps) {
        $y_int = $c1rhs / $c1b;
        if ($y_int >= -$eps) $candidates[] = ['x' => 0, 'y' => max(0, $y_int)];
    }
    
    // 3. Intercepts with axes for constraint 2
    if (abs($c2a) > $eps) {
        $x_int = $c2rhs / $c2a;
        if ($x_int >= -$eps) $candidates[] = ['x' => max(0, $x_int), 'y' => 0];
    }
    if (abs($c2b) > $eps) {
        $y_int = $c2rhs / $c2b;
        if ($y_int >= -$eps) $candidates[] = ['x' => 0, 'y' => max(0, $y_int)];
    }
    
    // 4. Intersection of constraint1 and constraint2
    $det = $c1a * $c2b - $c2a * $c1b;
    if (abs($det) > $eps) {
        $x_int = ($c1rhs * $c2b - $c2rhs * $c1b) / $det;
        $y_int = ($c1a * $c2rhs - $c2a * $c1rhs) / $det;
        if ($x_int >= -$eps && $y_int >= -$eps) {
            $candidates[] = ['x' => max(0, $x_int), 'y' => max(0, $y_int)];
        }
    }
    
    // Remove duplicates with tolerance and filter feasibility
    $unique = [];
    foreach ($candidates as $p) {
        $x = round($p['x'], 10);
        $y = round($p['y'], 10);
        $key = $x . ',' . $y;
        if (!isset($unique[$key]) && satisfiesConstraints($x, $y, $c1a, $c1b, $c1rhs, $c2a, $c2b, $c2rhs, $eps)) {
            $unique[$key] = ['x' => $x, 'y' => $y];
        }
    }
    
    if (empty($unique)) {
        return ['status' => 'infeasible', 'message' => 'No feasible solution found. Check constraints.'];
    }
    
    // Evaluate objective at each feasible corner (MAXIMISATION)
    $bestValue = -INF;
    $bestPoint = null;
    foreach ($unique as $point) {
        $val = $objC1 * $point['x'] + $objC2 * $point['y'];
        if ($val > $bestValue + $eps) {
            $bestValue = $val;
            $bestPoint = $point;
        }
    }
    
    if ($bestPoint === null) {
        return ['status' => 'error', 'message' => 'Could not determine optimum.'];
    }
    
    return [
        'status' => 'optimal',
        'x' => round($bestPoint['x'], 4),
        'y' => round($bestPoint['y'], 4),
        'optimum' => round($bestValue, 4),
        'corners' => $unique
    ];
}

// Process POST data
$formData = [];
$solution = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize and store form data
    $formData['title'] = trim($_POST['title'] ?? '');
    $formData['objective_type'] = 'max';   // forced to max
    $formData['var1_name'] = trim($_POST['var1_name'] ?? 'x');
    $formData['var2_name'] = trim($_POST['var2_name'] ?? 'y');
    $formData['obj_coeff1'] = floatval($_POST['obj_coeff1'] ?? 0);
    $formData['obj_coeff2'] = floatval($_POST['obj_coeff2'] ?? 0);
    $formData['con1_coeff1'] = floatval($_POST['con1_coeff1'] ?? 0);
    $formData['con1_coeff2'] = floatval($_POST['con1_coeff2'] ?? 0);
    $formData['con1_rhs'] = floatval($_POST['con1_rhs'] ?? 0);
    $formData['con2_coeff1'] = floatval($_POST['con2_coeff1'] ?? 0);
    $formData['con2_coeff2'] = floatval($_POST['con2_coeff2'] ?? 0);
    $formData['con2_rhs'] = floatval($_POST['con2_rhs'] ?? 0);
    
    // Solve LP (maximisation only)
    $solution = solveLP(
        $formData['obj_coeff1'],
        $formData['obj_coeff2'],
        $formData['con1_coeff1'],
        $formData['con1_coeff2'],
        $formData['con1_rhs'],
        $formData['con2_coeff1'],
        $formData['con2_coeff2'],
        $formData['con2_rhs']
    );
    
    if ($solution['status'] !== 'optimal') {
        $error = $solution['message'];
        $solution = null;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>LP Solution - Rider Allocation</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>📊 Optimal Solution (Maximise Profit)</h1>
            <p>Linear Programming Result – Graphical Method</p>
        </header>
        <nav>
            <a href="index.php">🏠 Home</a>
            <a href="input_form.php">➕ New Problem</a>
            <a href="view_problems.php">📋 Saved Problems</a>
        </nav>
        <main>
            <?php if ($error): ?>
                <div class="error-box">
                    <h3>⚠️ Error</h3>
                    <p><?php echo htmlspecialchars($error); ?></p>
                    <a href="input_form.php" class="btn-primary">Go back & edit</a>
                </div>
            <?php elseif ($solution): ?>
                <div class="result-card">
                    <h2>✅ Optimal Solution Found</h2>
                    <div class="lp-formulation">
                        <h3>📐 LP Formulation</h3>
                        <p><strong>Problem:</strong> <?php echo htmlspecialchars($formData['title']); ?></p>
                        <p><strong>Objective (Maximise Profit):</strong> 
                        Z = <?php echo $formData['obj_coeff1']; ?>·(<?php echo htmlspecialchars($formData['var1_name']); ?>) + <?php echo $formData['obj_coeff2']; ?>·(<?php echo htmlspecialchars($formData['var2_name']); ?>)</p>
                        <p><strong>Constraints:</strong><br>
                        <?php echo $formData['con1_coeff1']; ?>·<?php echo htmlspecialchars($formData['var1_name']); ?> + <?php echo $formData['con1_coeff2']; ?>·<?php echo htmlspecialchars($formData['var2_name']); ?> ≤ <?php echo $formData['con1_rhs']; ?> (Time)<br>
                        <?php echo $formData['con2_coeff1']; ?>·<?php echo htmlspecialchars($formData['var1_name']); ?> + <?php echo $formData['con2_coeff2']; ?>·<?php echo htmlspecialchars($formData['var2_name']); ?> ≤ <?php echo $formData['con2_rhs']; ?> (Distance)<br>
                        x ≥ 0, y ≥ 0
                        </p>
                    </div>
                    
                    <div class="solution-box">
                        <h3>🏆 Optimal Decision Variables</h3>
                        <p><?php echo htmlspecialchars($formData['var1_name']); ?> = <strong><?php echo $solution['x']; ?></strong></p>
                        <p><?php echo htmlspecialchars($formData['var2_name']); ?> = <strong><?php echo $solution['y']; ?></strong></p>
                        <h3>🎯 Maximum Profit (RM)</h3>
                        <p class="optimum-value">RM <?php echo $solution['optimum']; ?></p>
                    </div>
                    
                    <div class="corner-points">
                        <h4>📌 Feasible Corner Points Evaluated:</h4>
                        <ul>
                            <?php foreach ($solution['corners'] as $pt): ?>
                                <li>(<?php echo $pt['x']; ?>, <?php echo $pt['y']; ?>) → Profit = RM <?php echo round($formData['obj_coeff1']*$pt['x'] + $formData['obj_coeff2']*$pt['y'], 4); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
                
                <!-- Form to save the solved problem into database -->
                <div class="save-section">
                    <h3>💾 Save This Problem & Solution</h3>
                    <form action="save_problem.php" method="POST">
                        <input type="hidden" name="title" value="<?php echo htmlspecialchars($formData['title']); ?>">
                        <input type="hidden" name="objective_type" value="max">
                        <input type="hidden" name="var1_name" value="<?php echo htmlspecialchars($formData['var1_name']); ?>">
                        <input type="hidden" name="var2_name" value="<?php echo htmlspecialchars($formData['var2_name']); ?>">
                        <input type="hidden" name="obj_coeff1" value="<?php echo $formData['obj_coeff1']; ?>">
                        <input type="hidden" name="obj_coeff2" value="<?php echo $formData['obj_coeff2']; ?>">
                        <input type="hidden" name="con1_coeff1" value="<?php echo $formData['con1_coeff1']; ?>">
                        <input type="hidden" name="con1_coeff2" value="<?php echo $formData['con1_coeff2']; ?>">
                        <input type="hidden" name="con1_rhs" value="<?php echo $formData['con1_rhs']; ?>">
                        <input type="hidden" name="con2_coeff1" value="<?php echo $formData['con2_coeff1']; ?>">
                        <input type="hidden" name="con2_coeff2" value="<?php echo $formData['con2_coeff2']; ?>">
                        <input type="hidden" name="con2_rhs" value="<?php echo $formData['con2_rhs']; ?>">
                        <input type="hidden" name="solution_x" value="<?php echo $solution['x']; ?>">
                        <input type="hidden" name="solution_y" value="<?php echo $solution['y']; ?>">
                        <input type="hidden" name="optimum_value" value="<?php echo $solution['optimum']; ?>">
                        <button type="submit" class="btn-save">📀 Save to Database</button>
                    </form>
                </div>
            <?php else: ?>
                <div class="error-box">
                    <p>No data submitted. Please go back and enter a problem.</p>
                    <a href="input_form.php" class="btn-primary">Enter Problem</a>
                </div>
            <?php endif; ?>
            
            <div class="back-link">
                <a href="input_form.php">← Solve another problem</a>
            </div>
        </main>
        <footer>
            <p>Group Project - Linear Programming System | PHP + MySQL | GitHub Submission</p>
        </footer>
    </div>
</body>
</html>