<?php 
session_start(); 
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    foreach ($_POST as $key => $value) {
        $_SESSION[$key] = $value;
    }
}

// Calculate BMI
$weight = $_SESSION['p_weight'] ?? 0;
$height_cm = $_SESSION['p_height'] ?? 0;
$bmi = 0;
$class = "N/A";

if ($weight > 0 && $height_cm > 0) {
    $height_m = $height_cm / 100;
    $bmi = $weight / ($height_m * $height_m);
    
    if ($bmi < 18.5) $class = "Underweight";
    elseif ($bmi < 25) $class = "Normal Weight";
    elseif ($bmi < 30) $class = "Overweight";
    else $class = "Obese";
}

// Final Confirm Logic
if (isset($_GET['action']) && $_GET['action'] == 'confirm') {
    $ref = rand(10000, 99999);
    session_destroy(); // Clear session after submission
    echo "<script>alert('Patient Intake Complete! Ref: $ref'); window.location='dashboard.php';</script>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="style.css">
    <title>Step 3 - Summary</title>
</head>
<body>
    <div class="container">
        <h1>Step 3: Review & Confirm</h1>
        <div style="background: #fdfdfd; border: 1px solid #ddd; padding: 20px; border-radius: 8px;">
            <h3>Summary of Information</h3>
            <p><strong>Name:</strong> <?= $_SESSION['p_name'] ?></p>
            <p><strong>City:</strong> <?= $_SESSION['p_city'] ?></p>
            <p><strong>BMI Score:</strong> <?= round($bmi, 1) ?> (<?= $class ?>)</p>
            <p><strong>Current Meds:</strong> <?= $_SESSION['p_meds'] ?></p>
        </div>

        <div style="margin-top: 20px; display: flex; gap: 10px;">
            <a href="step1.php" style="background:#e67e22; color:white; padding:10px; text-decoration:none; border-radius:5px; flex:1; text-align:center;">Edit Info</a>
            <a href="step3.php?action=confirm" style="background:#27ae60; color:white; padding:10px; text-decoration:none; border-radius:5px; flex:2; text-align:center;">Confirm & Submit ✅</a>
        </div>
    </div>
</body>
</html>