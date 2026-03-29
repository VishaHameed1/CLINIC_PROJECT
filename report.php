<?php
/* Name: [Your Name] | Roll No: [Your ID] 
   Task: 05 - Patient Report Generator using String Functions
*/
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Patient Report Generator</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>📑 Patient Report Generator</h1>
        <form method="POST" action="">
            <label>Patient Full Name:</label>
            <input type="text" name="name" required>

            <label>Diagnosis Notes (Messy text allowed):</label>
            <textarea name="diagnosis" rows="3" required></textarea>

            <label>Prescribed Medicines (comma-separated):</label>
            <input type="text" name="meds" placeholder="e.g. Panadol, Arinac, Flagyl" required>

            <label>Doctor's Remarks:</label>
            <textarea name="remarks" rows="3"></textarea>

            <label>Discharge Status:</label>
            <select name="status">
                <option value="Discharged">Discharged</option>
                <option value="Admitted">Admitted</option>
                <option value="Under Observation">Under Observation</option>
            </select>

            <button type="submit" name="generate">Generate Report Card</button>
        </form>

        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['generate'])) {
            // 1. Process Name to UPPERCASE
            $name = strtoupper($_POST['name']);
            
            // 2. Trim and Clean Diagnosis (remove extra spaces/tabs)
            $diagnosis = preg_replace('/\s+/', ' ', trim($_POST['diagnosis']));
            
            // 3. Explode medicines and clean each one
            $medsInput = $_POST['meds'];
            $medsArray = explode(",", $medsInput);
            
            // 4. Remarks word count
            $remarks = $_POST['remarks'];
            $wordCount = str_word_count($remarks);
            
            // 5. Status logic for color badge
            $status = $_POST['status'];
            $badgeColor = "#27ae60"; // Default Green
            if ($status == "Admitted") $badgeColor = "#e74c3c"; // Red
            if ($status == "Under Observation") $badgeColor = "#f39c12"; // Orange

            // --- DISPLAY REPORT CARD ---
            echo "<hr style='margin: 30px 0;'>";
            echo "<div style='border: 2px solid #ddd; padding: 20px; border-radius: 10px; background: #fff;'>";
            echo "<h2 style='text-align:center; color:#2c3e50; border:none;'>REPORT FOR: $name</h2>";
            
            echo "<p><strong>Cleaned Diagnosis:</strong> $diagnosis</p>";
            
            echo "<strong>Prescribed Medicines:</strong>";
            echo "<ol style='margin-top:10px;'>";
            foreach($medsArray as $m) {
                $cleanMed = trim($m);
                if(!empty($cleanMed)) echo "<li>$cleanMed</li>";
            }
            echo "</ol>";

            echo "<p><strong>Doctor's Remarks:</strong> $remarks <br>";
            echo "<small>(Total Words: $wordCount)</small></p>";

            echo "<p><strong>Current Status:</strong> 
                  <span style='background:$badgeColor; color:white; padding:5px 12px; border-radius:15px; font-size:0.9em;'>$status</span>
                  </p>";
            
            echo "<p style='font-size: 0.8em; color: #7f8c8d; text-align:right;'>Report Generated: " . date("d-M-Y h:i A") . "</p>";
            echo "</div>";
        }
        ?>

        <br>
        <a href="dashboard.php" style="text-decoration:none; color:#3498db;">⬅ Back to Dashboard</a>
    </div>
</body>
</html>