<?php
session_start();
include 'db.php';

// If already logged in, go to dashboard
if (isset($_SESSION['student_id'])) {
    header('Location: student_dashboard.php');
    exit;
}

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $dob   = trim($_POST['dob']); // simple login using DOB

    $email_esc = $conn->real_escape_string($email);
    $dob_esc   = $conn->real_escape_string($dob);

    $sql = "SELECT student_id, name FROM students
            WHERE email='$email_esc' AND dob='$dob_esc'
            LIMIT 1";
    $res = $conn->query($sql);

    if ($res && $res->num_rows === 1) {
        $row = $res->fetch_assoc();
        $_SESSION['student_id']   = $row['student_id'];
        $_SESSION['student_name'] = $row['name'];
        header('Location: student_dashboard.php');
        exit;
    } else {
        $msg = "<p class='error'>Invalid login details.</p>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Login - Hostel Management</title>
    <link rel="stylesheet" href="style.css">
    <style>
        :root {
            --primary: #007bff;
            --primary-dark: #0056b3;
            --bg-light: #f7f9fc;
            --text-main: #222;
            --text-muted: #666;
        }
        * { box-sizing:border-box; }
        body {
            margin:0;
            font-family: Arial, sans-serif;
            background:var(--bg-light);
            color:var(--text-main);
            min-height:100vh;
            display:flex;
            align-items:center;
            justify-content:center;
        }
        .auth-wrapper {
            width:100%;
            max-width:420px;
            padding:20px 15px;
        }
        .auth-card {
            background:#ffffff;
            border-radius:12px;
            padding:22px 20px 18px;
            box-shadow:0 8px 24px rgba(15,23,42,0.12);
            border:1px solid #e0e6f1;
        }
        .auth-header {
            display:flex;
            align-items:center;
            gap:10px;
            margin-bottom:10px;
        }
        .auth-logo {
            width:30px; height:30px; border-radius:8px;
            background:var(--primary);
            display:flex; align-items:center; justify-content:center;
            color:#fff; font-weight:bold; font-size:17px;
        }
        .auth-title {
            font-size:18px;
            font-weight:bold;
            color:#111827;
        }
        .auth-subtitle {
            font-size:12px;
            color:var(--text-muted);
            margin-bottom:14px;
        }

        label { display:block; margin-top:10px; color:#555; font-size:13px; }
        input[type="email"],
        input[type="date"] {
            width:100%;
            padding:8px 9px;
            margin-top:4px;
            border:1px solid #d0d7e2;
            border-radius:6px;
            font-size:14px;
            background:#f9fafb;
        }
        input[type="email"]:focus,
        input[type="date"]:focus {
            outline:none;
            border-color:var(--primary);
            background:#ffffff;
            box-shadow:0 0 0 2px rgba(0,123,255,0.12);
        }

        input[type="submit"] {
            margin-top:16px;
            width:100%;
            background:var(--primary);
            color:#fff;
            border:none;
            padding:9px 14px;
            border-radius:999px;
            cursor:pointer;
            font-size:14px;
            font-weight:600;
        }
        input[type="submit"]:hover {
            background:var(--primary-dark);
        }

        .error { color:#d93025; font-size:13px; margin-top:6px; }

        .auth-footer {
            margin-top:12px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            font-size:12px;
            color:var(--text-muted);
        }
        .auth-footer a {
            color:var(--primary-dark);
            text-decoration:none;
        }
        .auth-footer a:hover {
            text-decoration:underline;
        }
        .back-link {
            font-size:12px;
        }
    </style>
</head>
<body>
<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-header">
            <div class="auth-logo">H</div>
            <div>
                <div class="auth-title">Student Login</div>
                <div class="auth-subtitle">Access your hostel room, fees and complaints.</div>
            </div>
        </div>

        <?php echo $msg; ?>

        <form method="POST">
            <label>Email</label>
            <input type="email" name="email" placeholder="your.email@example.com" required>

            <label>Date of Birth</label>
            <input type="date" name="dob" required>

            <input type="submit" value="Login to Student Portal">
        </form>

        <div class="auth-footer">
            <span class="back-link"><a href="index.php">&larr; Back to Home</a></span>
            <span>Are you admin? <a href="admin_login.php">Admin Login</a></span>
        </div>
    </div>
</div>
</body>
</html>
