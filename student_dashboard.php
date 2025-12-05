<?php
session_start();
include 'db.php';

// only logged-in student can access
if (!isset($_SESSION['student_id'])) {
    header('Location: student_login.php');
    exit;
}

$student_id = (int)$_SESSION['student_id'];

// fetch basic student info
$sql_stu = "SELECT name, email, phone, dob, gender, address
            FROM students
            WHERE student_id = $student_id";
$res_stu = $conn->query($sql_stu);
$stu     = $res_stu && $res_stu->num_rows === 1 ? $res_stu->fetch_assoc() : null;

// fetch latest room allotment
$sql_room = "SELECT r.room_number, r.room_type, r.capacity, a.allotment_date
             FROM allotments a
             JOIN rooms r ON a.room_id = r.room_id
             WHERE a.student_id = $student_id
             ORDER BY a.allotment_date DESC
             LIMIT 1";
$res_room = $conn->query($sql_room);
$room     = $res_room && $res_room->num_rows === 1 ? $res_room->fetch_assoc() : null;

// fetch fee history
$sql_fee = "SELECT fee_id, amount, paid_date, payment_mode
            FROM fees
            WHERE student_id = $student_id
            ORDER BY paid_date DESC";
$res_fee = $conn->query($sql_fee);

// fetch complaints
$sql_comp = "SELECT complaint_id, complaint_text, complaint_date, status
             FROM complaints
             WHERE student_id = $student_id
             ORDER BY complaint_date DESC";
$res_comp = $conn->query($sql_comp);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard - Hostel Management</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { margin:0; font-family: Arial, sans-serif; background:#f7f9fc; color:#222; }
        .topbar {
            background:#007bff; color:#fff; padding:10px 18px;
            display:flex; justify-content:space-between; align-items:center;
            box-shadow:0 2px 6px rgba(0,0,0,0.12);
        }
        .topbar-left {
            display:flex; align-items:center; gap:10px;
            font-size:15px; font-weight:bold;
        }
        .topbar-logo {
            width:28px; height:28px; border-radius:6px;
            background:#fff; color:#007bff;
            display:flex; align-items:center; justify-content:center;
            font-weight:bold; font-size:16px;
        }
        .topbar-right {
            display:flex; align-items:center; gap:10px;
            font-size:13px;
        }
        .topbar a {
            color:#fff; text-decoration:none;
            padding:5px 10px;
            border-radius:999px;
            border:1px solid rgba(255,255,255,0.4);
            font-size:12px;
        }
        .topbar a:hover {
            background:rgba(255,255,255,0.15);
        }

        .wrap {
            max-width: 1100px;
            margin: 20px auto;
            padding: 0 15px 25px;
        }
        .page-header {
            display:flex;
            justify-content:space-between;
            align-items:flex-end;
            gap:10px;
        }
        .page-header h1 {
            margin:0;
            font-size:22px;
            color:#222;
        }
        .page-header-sub {
            font-size:13px;
            color:#777;
        }
        .meta-chip {
            font-size:11px;
            padding:4px 8px;
            border-radius:999px;
            background:#e3f2ff;
            color:#0b5394;
            border:1px solid #bbdefb;
        }

        h2 { color:#333; margin-top:24px; font-size:18px; }

        .card {
            background:#ffffff;
            border-radius:10px;
            padding:12px 14px;
            box-shadow:0 2px 6px rgba(0,0,0,0.06);
            margin-top:10px;
            border:1px solid #e0e6f1;
        }
        .card-header {
            display:flex; justify-content:space-between; align-items:center;
            margin-bottom:6px;
        }
        .card-title {
            font-size:15px;
            font-weight:bold;
            color:#333;
        }
        .card-subtitle {
            font-size:12px;
            color:#888;
        }
        .badge {
            font-size:11px;
            padding:2px 8px;
            border-radius:999px;
            background:#f1f5f9;
            color:#475569;
            border:1px solid #e2e8f0;
        }

        table { width:100%; border-collapse:collapse; margin-top:10px; }
        th, td { padding:8px; border:1px solid #ddd; font-size:14px; vertical-align:top; }
        th { background:#f0f2f8; text-align:left; }
        .label { font-weight:bold; color:#555; }

        .link-inline {
            color:#007bff; text-decoration:none; font-size:13px;
        }
        .link-inline:hover {
            text-decoration:underline;
        }
        .error { color:#c53030; font-size:13px; }
    </style>
</head>
<body>
<div class="topbar">
    <div class="topbar-left">
        <div class="topbar-logo">H</div>
        <span>Student Dashboard</span>
    </div>
    <div class="topbar-right">
        <span>Logged in as: <strong><?php echo htmlspecialchars($_SESSION['student_name']); ?></strong></span>
        <a href="index.php">Back to Home</a>
        <a href="student_logout.php">Logout</a>
    </div>
</div>

<div class="wrap">

    <div class="page-header">
        <div>
            <h1>Welcome, <?php echo htmlspecialchars($_SESSION['student_name']); ?></h1>
            <div class="page-header-sub">
                View your hostel profile, room details, payments and complaint status in one place.
            </div>
        </div>
        <div class="meta-chip">
            Student Portal · Hostel Management System
        </div>
    </div>

    <!-- Student Profile -->
    <h2>Your Profile</h2>
    <div class="card">
        <div class="card-header">
            <div class="card-title">Personal Information</div>
        </div>
        <?php if ($stu): ?>
            <p><span class="label">Name:</span> <?php echo htmlspecialchars($stu['name']); ?></p>
            <p><span class="label">Email:</span> <?php echo htmlspecialchars($stu['email']); ?></p>
            <p><span class="label">Phone:</span> <?php echo htmlspecialchars($stu['phone']); ?></p>
            <p><span class="label">Gender:</span> <?php echo htmlspecialchars($stu['gender']); ?></p>
            <p><span class="label">Date of Birth:</span> <?php echo htmlspecialchars($stu['dob']); ?></p>
            <p><span class="label">Address:</span> <?php echo nl2br(htmlspecialchars($stu['address'])); ?></p>
        <?php else: ?>
            <p class="error">Profile not found. Please contact hostel administration.</p>
        <?php endif; ?>
    </div>

    <!-- Room Details -->
    <h2>Your Room Details</h2>
    <div class="card">
        <div class="card-header">
            <div class="card-title">Current Allotment</div>
            <span class="badge">Updated automatically by admin panel</span>
        </div>
        <?php if ($room): ?>
            <p><span class="label">Room Number:</span> <?php echo htmlspecialchars($room['room_number']); ?></p>
            <p><span class="label">Room Type:</span> <?php echo htmlspecialchars($room['room_type']); ?></p>
            <p><span class="label">Capacity:</span> <?php echo (int)$room['capacity']; ?></p>
            <p><span class="label">Allotment Date:</span> <?php echo htmlspecialchars($room['allotment_date']); ?></p>
        <?php else: ?>
            <p class="error">No room allotted yet. Please contact the hostel office.</p>
        <?php endif; ?>
    </div>

    <!-- Fee History -->
    <h2>Your Fee Payments</h2>
    <div class="card">
        <div class="card-header">
            <div class="card-title">Payment History</div>
            <div class="card-subtitle">Details recorded by the hostel admin.</div>
        </div>
        <table>
            <tr>
                <th>ID</th>
                <th>Amount</th>
                <th>Mode</th>
                <th>Date</th>
            </tr>
            <?php
            if ($res_fee && $res_fee->num_rows > 0) {
                while ($f = $res_fee->fetch_assoc()) {
                    echo "<tr>
                            <td>{$f['fee_id']}</td>
                            <td>{$f['amount']}</td>
                            <td>".htmlspecialchars($f['payment_mode'])."</td>
                            <td>{$f['paid_date']}</td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='4'>No fee records found.</td></tr>";
            }
            ?>
        </table>
    </div>

    <!-- Complaints -->
    <h2>Your Complaints</h2>
    <div class="card">
        <div class="card-header">
            <div class="card-title">Complaint History</div>
            <a href="complains.php" class="link-inline">Submit a new complaint</a>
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
                    echo "<tr>
                            <td>{$c['complaint_id']}</td>
                            <td>".nl2br(htmlspecialchars($c['complaint_text']))."</td>
                            <td>{$c['complaint_date']}</td>
                            <td>".htmlspecialchars($c['status'])."</td>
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
