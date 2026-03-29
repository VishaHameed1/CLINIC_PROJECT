<?php
/* Name: [Your Name] | Roll No: [Your ID] 
   Task: 03 - Appointment Booking with Validation
*/

// Initialize variables to avoid "undefined" errors
$p_name = $d_name = $date = $time = $reason = "";
$errors = [];
$success_msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Collect data from $_POST
    $p_name = trim($_POST['p_name']);
    $d_name = $_POST['d_name'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $reason = trim($_POST['reason']);
    $is_emergency = isset($_POST['emergency']) ? "Yes" : "No";

    // 2. PHP Validation Rules
    if (empty($p_name) || strlen($p_name) < 3) {
        $errors[] = "Patient Name must be at least 3 characters long.";
    }

    if (empty($date)) {
        $errors[] = "Please select an appointment date.";
    } elseif (strtotime($date) < strtotime(date("Y-m-d"))) {
        $errors[] = "Appointment Date cannot be in the past.";
    }

    if (strlen($reason) > 200) {
        $errors[] = "Reason for visit must not exceed 200 characters.";
    }

    // 3. If no errors, show success and clear form
    if (empty($errors)) {
        $success_msg = "✅ Appointment Confirmed! Dr. $d_name is looking forward to seeing you.";
        // Reset variables after success
        $p_name = $date = $reason = ""; 
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Appointment Booking</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .error-box { background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px; margin-bottom: 20px; border: 1px solid #f5c6cb; }
        .success-box { background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin-bottom: 20px; border: 1px solid #c3e6cb; }
    </style>
</head>
<body>
    <div class="container">
        <h1>📅 Book an Appointment</h1>

        <?php if (!empty($errors)): ?>
            <div class="error-box">
                <strong>Please fix the following:</strong>
                <ul>
                    <?php foreach ($errors as $error) echo "<li>$error</li>"; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if ($success_msg): ?>
            <div class="success-box">
                <?php echo $success_msg; ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST">
            <label>Patient Name:</label>
            <input type="text" name="p_name" value="<?php echo htmlspecialchars($p_name); ?>" placeholder="Enter full name">

            <label>Select Doctor:</label>
            <select name="d_name">
                <option <?php if($d_name=="Dr. Ahmed – Cardiology") echo "selected"; ?>>Dr. Ahmed – Cardiology</option>
                <option <?php if($d_name=="Dr. Sara – Pediatrics") echo "selected"; ?>>Dr. Sara – Pediatrics</option>
                <option <?php if($d_name=="Dr. Usman – General") echo "selected"; ?>>Dr. Usman – General</option>
                <option <?php if($d_name=="Dr. Nadia – Dermatology") echo "selected"; ?>>Dr. Nadia – Dermatology</option>
            </select>

            <label>Appointment Date:</label>
            <input type="date" name="date" value="<?php echo $date; ?>">

            <label>Preferred Time Slot:</label>
            <select name="time">
                <option <?php if($time=="Morning 9am–12pm") echo "selected"; ?>>Morning 9am–12pm</option>
                <option <?php if($time=="Afternoon 1pm–4pm") echo "selected"; ?>>Afternoon 1pm–4pm</option>
                <option <?php if($time=="Evening 5pm–8pm") echo "selected"; ?>>Evening 5pm–8pm</option>
            </select>

            <label>Reason for Visit (Max 200 chars):</label>
            <textarea name="reason" rows="3"><?php echo htmlspecialchars($reason); ?></textarea>

            <label>
                <input type="checkbox" name="emergency" style="width: auto;"> This is an Emergency Case
            </label>

            <button type="submit">Confirm Appointment</button>
        </form>

        <br>
        <a href="dashboard.php" style="text-decoration:none; color:#3498db;">⬅ Back to Dashboard</a>
    </div>
</body>
</html>