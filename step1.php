<?php 
session_start(); 
/* Name: [Your Name] | Task 06 - Step 1 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="style.css">
    <title>Step 1 - Personal Info</title>
</head>
<body>
    <div class="container">
        <h1>Step 1: Personal Information</h1>
        <form action="step2.php" method="POST">
            <label>Full Name:</label>
            <input type="text" name="p_name" value="<?= $_SESSION['p_name'] ?? '' ?>" required>

            <label>Date of Birth:</label>
            <input type="date" name="p_dob" value="<?= $_SESSION['p_dob'] ?? '' ?>" required>

            <label>City:</label>
            <input type="text" name="p_city" value="<?= $_SESSION['p_city'] ?? '' ?>" required>

            <button type="submit">Next: Medical Info ➡</button>
        </form>
        <br><a href="dashboard.php">⬅ Back to Dashboard</a>
    </div>
</body>
</html>