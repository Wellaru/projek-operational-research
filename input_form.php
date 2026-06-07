<?php
// input_form.php
// Form to enter LP problem (2 vars, 2 constraints) - Maximisation only

require_once 'db_config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Enter LP Problem - Rider Allocation</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>✏️ Define Your Optimisation Problem</h1>
            <p>Fill in the coefficients for objective function and constraints (time & distance)</p>
        </header>

        <nav>
            <a href="index.php">🏠 Home</a>
            <a href="input_form.php">➕ New Problem</a>
            <a href="view_problems.php">📋 Saved Problems</a>
        </nav>

        <main>
            <form action="solve.php" method="POST" class="lp-form">
                <fieldset>
                    <legend>📌 Problem Information</legend>
                    <label>Problem Title:</label>
                    <input type="text" name="title" value="Food Delivery Rider Allocation" required>

                    <!-- Objective type is fixed to 'max' (hidden field) -->
                    <input type="hidden" name="objective_type" value="max">
                </fieldset>

                <fieldset>
                    <legend>🎯 Decision Variables</legend>
                    <label>Variable 1 Name (e.g., Zone A Deliveries):</label>
                    <input type="text" name="var1_name" value="Zone A Deliveries" required>
                    
                    <label>Variable 2 Name (e.g., Zone B Deliveries):</label>
                    <input type="text" name="var2_name" value="Zone B Deliveries" required>
                </fieldset>

                <fieldset>
                    <legend>📈 Objective Function (Maximise Profit)</legend>
                    <label>Profit per delivery in <?php echo isset($_POST['var1_name']) ? htmlspecialchars($_POST['var1_name']) : 'Zone A'; ?> (e.g. RM, 8):</label>
                    <input type="number" step="any" name="obj_coeff1" value="8" required>
                    
                    <label>Profit per delivery in <?php echo isset($_POST['var2_name']) ? htmlspecialchars($_POST['var2_name']) : 'Zone B'; ?> (e.g. RM, 12):</label>
                    <input type="number" step="any" name="obj_coeff2" value="12" required>
                    <small>Enter the RM value earned per delivery in each zone.</small>
                </fieldset>

                <fieldset>
                    <legend>⏱️ Constraint 1: Time Limit (≤)</legend>
                    <label>Time per delivery in Variable 1 (hours):</label>
                    <input type="number" step="any" name="con1_coeff1" value="0.2" required>
                    <label>Time per delivery in Variable 2 (hours):</label>
                    <input type="number" step="any" name="con1_coeff2" value="0.4" required>
                    <label>Total hours available:</label>
                    <input type="number" step="any" name="con1_rhs" value="4" required>
                </fieldset>

                <fieldset>
                    <legend>🛣️ Constraint 2: Distance Limit (≤)</legend>
                    <label>Distance per delivery in Variable 1 (km):</label>
                    <input type="number" step="any" name="con2_coeff1" value="2" required>
                    <label>Distance per delivery in Variable 2 (km):</label>
                    <input type="number" step="any" name="con2_coeff2" value="6" required>
                    <label>Total km available:</label>
                    <input type="number" step="any" name="con2_rhs" value="60" required>
                </fieldset>

                <div class="form-buttons">
                    <button type="submit" class="btn-primary">🔍 Solve LP Problem</button>
                    <button type="reset" class="btn-secondary">Reset</button>
                </div>
            </form>

            <div class="info-note">
                <p><strong>Note:</strong> All constraints are of type ≤ (less than or equal). Non‑negativity constraints (x ≥ 0, y ≥ 0) are automatically applied.</p>
                <p>System uses <strong>graphical method / corner point enumeration</strong> (not Simplex) to <strong>maximise profit</strong>.</p>
            </div>
        </main>

        <footer>
            <p>Group Project - Linear Programming System | PHP + MySQL | GitHub Submission</p>
        </footer>
    </div>
</body>
</html>