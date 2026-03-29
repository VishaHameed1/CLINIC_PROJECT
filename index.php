<?php
/* Name: [Your Name] 
   Roll Number: [Your Roll Number] 
   Task: 01 - Clinic Welcome Page
*/

// Variables
$clinicName = "City Care Clinic";
$establishedYear = 2005;
$consultationFee = 500.00;
$isOpenToday = true;

$currentYear = date("Y");
$yearsOperating = $currentYear - $establishedYear;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Clinic Welcome Page</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <?php
        echo "<h1>Welcome to $clinicName</h1>";
        echo "<p><strong>Established:</strong> $establishedYear ($yearsOperating years in service)</p>";
        echo "<p><strong>Consultation Fee:</strong> Rs. " . number_format($consultationFee, 2) . "</p>";

        echo "<p><strong>Status:</strong> ";
        if ($isOpenToday) {
            echo "<span style='color: green;'>Clinic is OPEN today — Walk-ins Welcome</span>";
        } else {
            echo "<span style='color: red;'>Clinic is CLOSED today — Please call ahead</span>";
        }
        echo "</p>";
        ?>
        
        <hr>
        <a href="dashboard.php" class="nav-card" style="display:inline-block; width:auto; padding: 10px 20px;">
            ⬅ Back to Dashboard
        </a>
    </div>
</body>
</html>