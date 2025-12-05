<?php
session_start();
include 'db.php';

// only logged-in student can access
if (!isset($_SESSION['student_id'])) {
    header('Location: student_login.php');
    exit;
}

$student_id = (int)$_SESSION['student_id'];
$msg = '';

// handle submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $text = trim($_POST['complaint_text']);
    if ($text === '') {
        $msg = "<p class='error'>Please enter a complaint.</p>";
    } else {
        $text_esc = $conn->real_escape_string($text);
        $date     = date('Y-m-d');
        $sql = "INSERT INTO complaints (student_id, complaint_text, complaint_date, status)
                VALUES ($student_id, '$text_esc', '$date', 'New')";
        if ($conn->query($sql)) {
            $msg = "<p class='success'>Complaint submitted successfully.</p>";
        } else {
            $msg = "<p class='error'>Error: ".$conn->error."</p>";
        }
    }
}

// fetch this student's complaints
$sql_comp = "SELECT complaint_id, complaint_text, complaint_date, status
             FROM complaints
             WHERE student_id = $student_id
             ORDER BY complaint_date DESC";
$res_comp = $conn->query($sql_comp);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Complaints - Hostel Management</title>
    <link rel="stylesheet" href="style.css">
    <style>
        :root {
            --primary: #007bff;
            --primary-dark: #0056b3;
            --bg-light: #f7f9fc;
            --text-main: #222;
            --text-muted: #64748b;
        }
        * { box-sizing:border-box; }
        body {
            margin:0;
            font-family: Arial, sans-serif;
            background:var(--bg-light);
            color:var(--text-main);
        }
        .topbar {
            background:#007bff; color:#fff; padding:10px 18px;
            display:flex; justify-content:space-between; align-items:center;
            box-shadow:0 2px 6px rgba(0,0,0,0.15);
        }
        .topbar-left {
            font-size:15px; font-weight:bold;
        }
        .topbar-right {
            display:flex; align-items:center; gap:10px;
            font-size:13px;
        }
        .topbar-right a {
            color:#fff; text-decoration:none;
            padding:4px 8px;
            border-radius:999px;
            border:1px solid rgba(255,255,255,0.5);
            font-size:12px;
        }
        .topbar-right a:hover {
            background:rgba(255,255,255,0.16);
        }

        .wrap {
            max-width: 900px;
            margin: 20px auto;
            padding: 0 15px 25px;
        }
        .page-header {
            display:flex;
            justify-content:space-between;
            align-items:flex-end;
            gap:10px;
            margin-bottom:10px;
        }
        .page-header h1 {
            margin:0;
            font-size:20px;
            color:#111827;
        }
        .page-sub {
            font-size:13px;
            color:var(--text-muted);
        }
        .page-chip {
            font-size:11px;
            padding:4px 10px;
            border-radius:999px;
            background:#e0f2fe;
            border:1px solid #bae6fd;
            color:#075985;
        }

        h2 { color:#111827; margin-top:20px; font-size:17px; }

        .card {
            background:#ffffff;
            border-radius:10px;
            padding:12px 14px;
            box-shadow:0 2px 6px rgba(0,0,0,0.06);
            margin-top:10px;
            border:1px solid #e0e6f1;
        }
        .card-header {
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:6px;
        }
        .card-title {
            font-size:15px;
            font-weight:bold;
            color:#111827;
        }
        .card-subtitle {
            font-size:12px;
            color:var(--text-muted);
        }

        label { display:block; margin-top:8px; color:#555; font-size:13px; }
        textarea {
            width:100%; padding:8px 9px; margin-top:4px;
            border:1px solid #d0d7e2; border-radius:6px; resize:vertical;
            font-size:14px; background:#f9fafb;
        }
        textarea:focus {
            outline:none;
            border-color:var(--primary);
            background:#ffffff;
            box-shadow:0 0 0 2px rgba(0,123,255,0.12);
        }
        input[type="submit"] {
            margin-top:12px; background:var(--primary); color:#fff; border:none;
            padding:8px 16px; border-radius:999px; cursor:pointer; font-size:14px;
            font-weight:600;
        }
        input[type="submit"]:hover { background:var(--primary-dark); }

        table { width:100%; border-collapse:collapse; margin-top:10px; }
        th, td { padding:8px; border:1px solid #e2e8f0; font-size:13px; vertical-align:top; }
        th { background:#f1f5f9; text-align:left; }
        .success { color:#0f9d58; font-size:13px; }
        .error { color:#d93025; font-size:13px; }

        .status-pill {
            display:inline-block;
            padding:3px 8px;
            border-radius:999px;
            font-size:11px;
            font-weight:600;
        }
        .status-new {
            background:#eff6ff;
            color:#1d4ed8;
        }
        .status-progress {
            background:#fef9c3;
            color:#92400e;
        }
        .status-closed {
            background:#dcfce7;
            color:#166534;
        }
    </style>
</head>
<body>
<div class="topbar">
    <div class="topbar-left">Student Complaints</div>
    <div class="topbar-right">
        <a href="index.php">Home</a>
        <a href="student_dashboard.php">Dashboard</a>
        <span>Hi, <strong><?php echo htmlspecialchars($_SESSION['student_name']); ?></strong></span>
        <a href="student_logout.php">Logout</a>
    </div>
</div>

<div class="wrap">
    <div class="page-header">
        <div>
            <h1>Hostel Help & Support</h1>
            <div class="page-sub">Submit maintenance, discipline or other hostel-related complaints to the warden.</div>
        </div>
        <div class="page-chip">Student Support · Hostel Management</div>
    </div>

    <h2>Submit a New Complaint</h2>
    <div class="card">
        <div class="card-header">
            <div class="card-title">Complaint Form</div>
            <div class="card-subtitle">Describe your issue clearly so the hostel staff can resolve it faster.</div>
        </div>
        <?php echo $msg; ?>
        <form method="POST">
            <label>Your Complaint</label>
            <textarea name="complaint_text" rows="4" placeholder="Example: Bathroom tap is leaking in Room 203." required></textarea>
            <input type="submit" value="Submit Complaint">
        </form>
    </div>

    <h2>Your Previous Complaints</h2>
    <div class="card">
        <div class="card-header">
            <div class="card-title">Complaint History</div>
            <div class="card-subtitle">Track the status of all complaints submitted from your student account.</div>
        </div>
        <table>
            <tr>
                <th>ID</th>
                <th>Complaint</th>
                <th>Date</th>
                <th>Status</th>
            </tr>
            <?php
            if ($res_comp && $res_comp->num_rows > 0) {
                while ($c = $res_comp->fetch_assoc()) {
                    $statusClass = 'status-new';
                    if ($c['status'] === 'In Progress') {
                        $statusClass = 'status-progress';
                    } elseif ($c['status'] === 'Closed') {
                        $statusClass = 'status-closed';
                    }
                    echo "<tr>
                            <td>{$c['complaint_id']}</td>
                            <td>".nl2br(htmlspecialchars($c['complaint_text']))."</td>
                            <td>{$c['complaint_date']}</td>
                            <td><span class='status-pill {$statusClass}'>".htmlspecialchars($c['status'])."</span></td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='4'>No complaints submitted yet.</td></tr>";
            }
            ?>
        </table>
    </div>
</div>
</body>
</html>
