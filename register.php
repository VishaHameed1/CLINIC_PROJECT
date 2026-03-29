<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Patient Registration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>🏥 Patient Registration Form</h2>
        <form action="process_register.php" method="POST">
            <label>Patient Full Name:</label>
            <input type="text" name="p_name" required>

            <label>Age:</label>
            <input type="number" name="p_age" required>

            <label>Gender:</label><br>
            <input type="radio" name="p_gender" value="Male" required> Male
            <input type="radio" name="p_gender" value="Female"> Female
            <input type="radio" name="p_gender" value="Other"> Other
            <br><br>

            <label>Blood Group:</label>
            <select name="p_blood">
                <option>A+</option><option>A-</option><option>B+</option><option>B-</option>
                <option>O+</option><option>O-</option><option>AB+</option><option>AB-</option>
            </select>

            <label>Contact Number:</label>
            <input type="text" name="p_contact" required>

            <label>Known Allergies:</label>
            <textarea name="p_allergies" placeholder="Mention any allergies..."></textarea>

            <button type="submit">Register Patient</button>
        </form>
        <br>
        <a href="dashboard.php" style="text-decoration:none; color:#3498db;">⬅ Back to Dashboard</a>
    </div>
</body>
</html>