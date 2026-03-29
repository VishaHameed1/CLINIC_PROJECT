<?php
/* Name: [Your Name] | Roll No: [Your ID] 
   Task: 04 - Doctor Schedule using Arrays & Loops
*/

// 1. Associative Array for Doctors
$doctors = [
    ["name" => "Dr. Ahmed Khan", "specialization" => "Cardiology", "days" => ["Monday", "Wednesday"], "fee" => 1500, "room" => "Room 204"],
    ["name" => "Dr. Sara Bibi", "specialization" => "Pediatrics", "days" => ["Tuesday", "Wednesday"], "fee" => 1200, "room" => "Room 101"],
    ["name" => "Dr. Usman Ali", "specialization" => "General", "days" => ["Friday"], "fee" => 800, "room" => "Room 105"],
    ["name" => "Dr. Nadia Gul", "specialization" => "Dermatology", "days" => ["Monday", "Thursday"], "fee" => 2000, "room" => "Room 302"],
    ["name" => "Dr. Zaid Ali", "specialization" => "Orthopedic", "days" => ["Wednesday", "Friday"], "fee" => 1800, "room" => "Room 205"]
];

// 3. Function to filter doctors by day
function getDoctorsByDay($doctors, $day) {
    return array_filter($doctors, fn($doc) => in_array($day, $doc['days']));
}

// 2. Helper Function to render HTML table
function renderTable($data) {
    if (empty($data)) {
        echo "<p>No doctors available.</p>";
        return;
    }
    echo "<table>";
    echo "<tr><th>Name</th><th>Specialization</th><th>Available Days</th><th>Fee (Rs.)</th><th>Room</th></tr>";
    foreach ($data as $d) {
        echo "<tr>
                <td><strong>{$d['name']}</strong></td>
                <td>{$d['specialization']}</td>
                <td>" . implode(", ", $d['days']) . "</td>
                <td>" . number_format($d['fee']) . "</td>
                <td>{$d['room']}</td>
              </tr>";
    }
    echo "</table><br>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Doctor Schedule</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>👨‍⚕️ Clinic Doctor Schedule</h1>

        <h3>All Registered Doctors</h3>
        <?php renderTable($doctors); ?>

        <hr>

        <h3>Available on Wednesday</h3>
        <?php 
            $wednesdayDocs = getDoctorsByDay($doctors, "Wednesday");
            renderTable($wednesdayDocs); 
        ?>

        <div style="background: #f9f9f9; padding: 15px; border-left: 5px solid #3498db; margin-top: 20px;">
            <?php 
            // 5. Calculate Average Fee
            $fees = array_column($doctors, 'fee');
            $avgFee = array_sum($fees) / count($doctors);
            echo "<strong>Average Consultation Fee:</strong> Rs. " . number_format($avgFee, 2); 
            ?>
        </div>

        <br>
        <a href="dashboard.php" class="nav-card" style="display:inline-block; width:auto; padding: 10px 20px;">
            ⬅ Back to Dashboard
        </a>
    </div>
</body>
</html>