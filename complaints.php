<?php


include 'db.php';

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = $_POST['student_id'];
    $complaint_text = $_POST['complaint_text'];
    $date = date('Y-m-d');

    $sql = "INSERT INTO complaints (student_id, complaint_text, complaint_date, status)
            VALUES ($student_id, '$complaint_text', '$date', 'Pending')";
    if ($conn->query($sql)) {
        $msg = "<p class='success'>Complaint submitted successfully.</p>";
    } else {
        $msg = "<p class='error'>Error: " . $conn->error . "</p>";
    }
}

$students = $conn->query("SELECT student_id, name FROM students");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Submit Complaint - Hostel Management</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Submit Complaint</h2>
    <?php echo $msg; ?>

    <form method="POST">
        <label>Select Student:</label>
        <select name="student_id" required>
            <option value="">Choose Student</option>
            <?php while ($stu = $students->fetch_assoc()): ?>
                <option value="<?php echo $stu['student_id']; ?>">
                    <?php echo htmlspecialchars($stu['name']); ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label>Complaint:</label>
        <textarea name="complaint_text" required></textarea>

        <input type="submit" value="Submit Complaint">
    </form>

    <p style="margin-top:15px;"><a href="index.php">Home</a></p>
</div>
</body>
</html>
