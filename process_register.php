<?php
/* Name: [Your Name] | Task 02 - Handler */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="style.css">
    <title>Registration Summary</title>
</head>
<body>
    <div class="container">
        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            // 1. Receive data
            $name = $_POST['p_name'];
            $age = (int)$_POST['p_age'];
            $gender = $_POST['p_gender'] ?? 'Not Specified';
            $blood = $_POST['p_blood'];
            $contact = $_POST['p_contact'];
            $allergies = !empty($_POST['p_allergies']) ? $_POST['p_allergies'] : "None";

            // 2. Age Category Logic
            if ($age < 13) $category = "Child";
            elseif ($age >= 13 && $age <= 17) $category = "Teenager";
            elseif ($age >= 18 && $age <= 59) $category = "Adult";
            else $category = "Senior Citizen";

            // 3. Display Result
            echo "<h2>✅ Patient Registered Successfully</h2>";
            echo "<div style='background: #eef9f0; padding: 15px; border-radius: 8px;'>";
            echo "<strong>Name:</strong> $name <br>";
            echo "<strong>Age:</strong> $age ($category) <br>";
            echo "<strong>Gender:</strong> $gender <br>";
            echo "<strong>Blood Group:</strong> $blood <br>";
            echo "<strong>Contact:</strong> $contact <br>";
            echo "<strong>Allergies:</strong> $allergies <br>";
            echo "</div>";
        }
        ?>
        <br>
        <a href="register.php" class="nav-card" style="display:inline-block; width:auto; padding: 10px 20px;">Register Another</a>
        <a href="dashboard.php" style="margin-left:20px; text-decoration:none; color:#3498db;">Back to Dashboard</a>
    </div>
</body>
</html>