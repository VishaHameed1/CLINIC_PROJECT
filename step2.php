<?php 
session_start(); 
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Save Step 1 data into Session
    foreach ($_POST as $key => $value) {
        $_SESSION[$key] = $value;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="style.css">
    <title>Step 2 - Medical Info</title>
</head>
<body>
    <div class="container">
        <h1>Step 2: Medical Information</h1>
        <form action="step3.php" method="POST">
            <label>Weight (kg):</label>
            <input type="number" name="p_weight" step="0.1" value="<?= $_SESSION['p_weight'] ?? '' ?>" required>

            <label>Height (cm):</label>
            <input type="number" name="p_height" value="<?= $_SESSION['p_height'] ?? '' ?>" required>

            <label>Blood Pressure:</label>
            <select name="p_bp">
                <option value="Normal">Normal</option>
                <option value="High">High</option>
                <option value="Low">Low</option>
            </select>

            <label>Current Medications:</label>
            <textarea name="p_meds"><?= $_SESSION['p_meds'] ?? '' ?></textarea>

            <div style="display: flex; gap: 10px;">
                <a href="step1.php" style="background:#95a5a6; color:white; padding:10px; text-decoration:none; border-radius:5px; flex:1; text-align:center;">⬅ Back</a>
                <button type="submit" style="flex:2;">Review & Confirm ➡</button>
            </div>
        </form>
    </div>
</body>
</html>