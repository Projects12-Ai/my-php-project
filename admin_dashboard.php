<?php
session_start();

/*
  Stop browser from showing old cached dashboard pages
*/
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");

/*
  Only allow logged-in admin to see this page
*/
if (!isset($_SESSION['admin'])) {
    header('Location: admin_login.php');
    exit;
}

include 'db.php';

/*
  1. DASHBOARD STATS (for home page cards)
*/

// total students
$stat_students = 0;
$result = $conn->query("SELECT COUNT(*) AS total FROM students");
if ($result) {
    $row = $result->fetch_assoc();
    $stat_students = (int)$row['total'];
}

// total rooms
$stat_rooms = 0;
$result = $conn->query("SELECT COUNT(*) AS total FROM rooms");
if ($result) {
    $row = $result->fetch_assoc();
    $stat_rooms = (int)$row['total'];
}

// total complaints
$stat_complaints = 0;
$result = $conn->query("SELECT COUNT(*) AS total FROM complaints");
if ($result) {
    $row = $result->fetch_assoc();
    $stat_complaints = (int)$row['total'];
}

// total fees sum
$stat_fees = 0;
$result = $conn->query("SELECT SUM(amount) AS total FROM fees");
if ($result) {
    $row = $result->fetch_assoc();
    if (!empty($row['total'])) {
        $stat_fees = (float)$row['total'];
    }
}

/*
  2. WHICH PAGE/SECTION TO SHOW
  (home, students, rooms, allotment, complaints, room_details, fee_pay, fee_report)
*/
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

/*
  3. MESSAGE AREA (success / error)
*/
$msg = "";

/*
  4. HANDLE FORM SUBMISSIONS
*/
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    /*
      4.1 Update complaint status
    */
    if (isset($_POST['action']) && $_POST['action'] === 'update_complaint_status') {

        $complaint_id = (int)$_POST['complaint_id'];
        $new_status   = $_POST['status'];  // New / In Progress / Closed

        $allowed_status = ['New', 'In Progress', 'Closed'];

        if (in_array($new_status, $allowed_status, true)) {
            $sql = "UPDATE complaints SET status = '$new_status' WHERE complaint_id = $complaint_id";
            if ($conn->query($sql)) {
                $msg = "<p class='success'>Complaint status updated.</p>";
            } else {
                $msg = "<p class='error'>Error updating status: " . $conn->error . "</p>";
            }
        } else {
            $msg = "<p class='error'>Invalid status selected.</p>";
        }
    }

    /*
      4.2 Register student (page = students)
    */
    if ($page === 'students') {

        $name    = $_POST['name'];
        $dob     = $_POST['dob'];
        $gender  = $_POST['gender'];
        $phone   = $_POST['phone'];
        $email   = $_POST['email'];
        $address = $_POST['address'];

        $sql = "INSERT INTO students (name, dob, gender, phone, email, address)
                VALUES ('$name', '$dob', '$gender', '$phone', '$email', '$address')";

        if ($conn->query($sql)) {
            $msg = "<p class='success'>Student registered successfully.</p>";
        } else {
            $msg = "<p class='error'>Error: " . $conn->error . "</p>";
        }
    }

    /*
      4.3 Add new room (page = rooms)
    */
    if ($page === 'rooms') {

        $room_number = $_POST['room_number'];
        $room_type   = $_POST['room_type'];
        $capacity    = (int)$_POST['capacity'];

        $sql = "INSERT INTO rooms (room_number, room_type, capacity, occupied)
                VALUES ('$room_number', '$room_type', $capacity, 0)";

        if ($conn->query($sql)) {
            $msg = "<p class='success'>Room added successfully.</p>";
        } else {
            $msg = "<p class='error'>Error: " . $conn->error . "</p>";
        }
    }

    /*
      4.4 Allot room to student (page = allotment)
    */
    if ($page === 'allotment') {

        $student_id     = (int)$_POST['student_id'];
        $room_id        = (int)$_POST['room_id'];
        $allotment_date = date('Y-m-d');

        // Check room capacity first
        $check = $conn->query("SELECT capacity, occupied FROM rooms WHERE room_id = $room_id");
        $room_info = $check ? $check->fetch_assoc() : null;

        if ($room_info && $room_info['occupied'] < $room_info['capacity']) {

            // Insert into allotments table
            $sql = "INSERT INTO allotments (student_id, room_id, allotment_date)
                    VALUES ($student_id, $room_id, '$allotment_date')";

            if ($conn->query($sql)) {
                // Increase occupied count
                $conn->query("UPDATE rooms SET occupied = occupied + 1 WHERE room_id = $room_id");
                $msg = "<p class='success'>Room allotted successfully.</p>";
            } else {
                $msg = "<p class='error'>Error: " . $conn->error . "</p>";
            }

        } else {
            $msg = "<p class='error'>Room capacity full. Choose another room.</p>";
        }
    }

    /*
      4.5 Record fee payment (page = fee_pay)
    */
    if ($page === 'fee_pay') {

        $student_id   = (int)$_POST['student_id'];
        $amount       = (float)$_POST['amount'];
        $payment_mode = $_POST['payment_mode'];
        $paid_date    = date('Y-m-d');

        $sql = "INSERT INTO fees (student_id, amount, paid_date, payment_mode)
                VALUES ($student_id, $amount, '$paid_date', '$payment_mode')";

        if ($conn->query($sql)) {
            // After saving, move to fee report page
            header("Location: admin_dashboard.php?page=fee_report");
            exit;
        } else {
            $msg = "<p class='error'>Error: " . $conn->error . "</p>";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - Hostel Management</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* YOUR ORIGINAL CSS KEPT SAME */
        body { margin:0; font-family: Arial, sans-serif; background:#f7f9fc; color:#222; }
        .layout { display:flex; height:100vh; flex-direction:column; }

        .header {
            background:#007bff; color:#fff; padding:10px 20px;
            display:flex; justify-content:space-between; align-items:center;
            box-shadow:0 2px 6px rgba(0,0,0,0.15);
        }
        .header-left {
            display:flex; align-items:center; gap:10px;
        }
        .header-logo {
            width:30px; height:30px; border-radius:6px;
            background:#fff; color:#007bff;
            display:flex; align-items:center; justify-content:center;
            font-weight:bold; font-size:17px;
        }
        .header-title { font-size:18px; font-weight:bold; }
        .header-right {
            display:flex; align-items:center; gap:10px;
            font-size:13px;
        }
        .header-right a {
            color:#fff; text-decoration:none;
            padding:5px 10px;
            border-radius:999px;
            border:1px solid rgba(255,255,255,0.4);
            font-size:12px;
        }
        .header-right a:hover {
            background:rgba(255,255,255,0.15);
        }

        .main-area { display:flex; flex:1; min-height:0; }

        .sidebar {
            width:230px; background:#ffffff; border-right:1px solid #dde3f0;
            padding:15px 10px; box-shadow:2px 0 6px rgba(0,0,0,0.04);
        }
        .sidebar h3 { margin-top:0; font-size:15px; color:#333; margin-bottom:12px; }
        .menu { display:flex; flex-direction:column; gap:6px; }
        .menu a {
            padding:8px 10px; background:#f3f6ff; color:#333; text-decoration:none;
            border-radius:5px; font-size:13px;
            border:1px solid transparent;
        }
        .menu a.active {
            background:#007bff; color:#fff;
        }
        .menu a:hover {
            background:#e0ebff;
        }

        .content { flex:1; padding:20px; overflow:auto; }
        .content h2 { margin-top:0; color:#222; font-size:19px; }
        .content p { color:#555; font-size:14px; }

        table { width:100%; border-collapse:collapse; margin-top:15px; }
        th, td { padding:8px; border:1px solid:#ddd; font-size:14px; vertical-align:top; }
        th { background:#f0f2f8; text-align:left; }

        form label { margin-top:10px; display:block; color:#555; font-size:13px; }
        form input[type="text"],
        form input[type="date"],
        form input[type="number"],
        form input[type="tel"],
        form input[type="email"],
        form select,
        form textarea {
            width:100%;
            padding:8px;
            margin-top:4px;
            border:1px solid:#d0d7e2;
            border-radius:4px;
            font-size:14px;
            background:#fff;
        }
        form textarea { resize:vertical; }
        form input[type="submit"] {
            margin-top:15px;
            background:#007bff;
            color:#fff;
            border:none;
            padding:9px 14px;
            border-radius:4px;
            cursor:pointer;
            font-size:14px;
        }
        form input[type="submit"]:hover { background:#0056b3; }

        .success { color:#0f9d58; font-size:13px; }
        .error { color:#d93025; font-size:13px; }

        /* dashboard cards */
        .dash-grid {
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(180px,1fr));
            gap:15px;
            margin-top:15px;
        }
        .dash-card {
            background:#ffffff;
            border-radius:8px;
            padding:12px 14px;
            box-shadow:0 2px 6px rgba(0,0,0,0.06);
            border:1px solid #e0e6f1;
        }
        .dash-card-title {
            font-size:12px;
            color:#666;
            margin-bottom:4px;
            text-transform:uppercase;
            letter-spacing:0.03em;
        }
        .dash-card-value {
            font-size:22px;
            font-weight:bold;
            color:#222;
        }
        .dash-card-note {
            font-size:11px;
            color:#888;
            margin-top:4px;
        }

        .small-form { margin:0; }
        .small-form select {
            font-size:12px;
            padding:2px 4px;
            width:auto;
        }
        .small-form button {
            margin-top:4px;
            padding:3px 8px;
            font-size:11px;
            background:#007bff;
            border:none;
            border-radius:3px;
            color:#fff;
            cursor:pointer;
        }
        .small-form button:hover { background:#0056b3; }
    </style>
</head>
<body>
<div class="layout">
    <div class="header">
        <div class="header-left">
            <div class="header-logo">H</div>
            <div class="header-title">Hostel Management - Admin Panel</div>
        </div>
        <div class="header-right">
            <span>Logged in as: <strong><?php echo htmlspecialchars($_SESSION['admin']); ?></strong></span>
            <a href="index.php">Back to Home</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>

    <div class="main-area">
        <div class="sidebar">
            <h3>Navigation</h3>
            <div class="menu">
                <a href="admin_dashboard.php?page=home"         class="<?php if($page=='home')         echo 'active'; ?>">Dashboard Home</a>
                <a href="admin_dashboard.php?page=students"     class="<?php if($page=='students')     echo 'active'; ?>">Register Student</a>
                <a href="admin_dashboard.php?page=allotment"    class="<?php if($page=='allotment')    echo 'active'; ?>">Allot Room</a>
                <a href="admin_dashboard.php?page=rooms"        class="<?php if($page=='rooms')        echo 'active'; ?>">Manage Rooms</a>
                <a href="admin_dashboard.php?page=complaints"   class="<?php if($page=='complaints')   echo 'active'; ?>">View Complaints</a>
                <a href="admin_dashboard.php?page=room_details" class="<?php if($page=='room_details') echo 'active'; ?>">Student Room Details</a>
                <a href="admin_dashboard.php?page=fee_pay"      class="<?php if($page=='fee_pay')      echo 'active'; ?>">Record Fee</a>
                <a href="admin_dashboard.php?page=fee_report"   class="<?php if($page=='fee_report')   echo 'active'; ?>">Fee Report</a>
            </div>
        </div>

        <div class="content">
            <?php echo $msg; ?>

            <?php
            /*
              5. SHOW PAGE CONTENT
            */

            // 5.1 Home - dashboard cards
            if ($page == 'home') {
                ?>
                <h2>Dashboard Overview</h2>
                <p>Quick summary of hostel students, rooms, complaints and fee collection.</p>

                <div class="dash-grid">
                    <div class="dash-card">
                        <div class="dash-card-title">Total Students</div>
                        <div class="dash-card-value"><?php echo $stat_students; ?></div>
                        <div class="dash-card-note">Registered in hostel</div>
                    </div>
                    <div class="dash-card">
                        <div class="dash-card-title">Total Rooms</div>
                        <div class="dash-card-value"><?php echo $stat_rooms; ?></div>
                        <div class="dash-card-note">Configured in system</div>
                    </div>
                    <div class="dash-card">
                        <div class="dash-card-title">Total Complaints</div>
                        <div class="dash-card-value"><?php echo $stat_complaints; ?></div>
                        <div class="dash-card-note">Student issues logged</div>
                    </div>
                    <div class="dash-card">
                        <div class="dash-card-title">Fees Collected</div>
                        <div class="dash-card-value">₹<?php echo number_format($stat_fees, 2); ?></div>
                        <div class="dash-card-note">Sum of all payments</div>
                    </div>
                </div>
                <?php
            }

            // 5.2 Register student page
            elseif ($page == 'students') {
                ?>
                <h2>Register Student</h2>
                <form method="POST">
                    <label>Name:</label>
                    <input type="text" name="name" required>

                    <label>Date of Birth:</label>
                    <input type="date" name="dob" required>

                    <label>Gender:</label>
                    <select name="gender" required>
                        <option value="">Select Gender</option>
                        <option>Male</option>
                        <option>Female</option>
                        <option>Other</option>
                    </select>

                    <label>Phone:</label>
                    <input type="tel" name="phone">

                    <label>Email:</label>
                    <input type="email" name="email">

                    <label>Address:</label>
                    <textarea name="address"></textarea>

                    <input type="submit" value="Register Student">
                </form>
                <?php
            }

            // 5.3 Manage rooms page
            elseif ($page == 'rooms') {
                ?>
                <h2>Manage Rooms</h2>
                <form method="POST">
                    <label>Room Number:</label>
                    <input type="text" name="room_number" required>

                    <label>Room Type:</label>
                    <input type="text" name="room_type" placeholder="Single / Double / etc.">

                    <label>Capacity (beds):</label>
                    <input type="number" name="capacity" min="1" required>

                    <input type="submit" value="Add Room">
                </form>
                <?php
                $rooms = $conn->query("SELECT room_id, room_number, room_type, capacity, occupied FROM rooms");

                echo "<h3 style='margin-top:20px;'>All Rooms</h3>";
                echo "<table><tr><th>ID</th><th>Room No</th><th>Type</th><th>Capacity</th><th>Occupied</th></tr>";

                if ($rooms && $rooms->num_rows > 0) {
                    while ($r = $rooms->fetch_assoc()) {
                        echo "<tr>
                                <td>{$r['room_id']}</td>
                                <td>".htmlspecialchars($r['room_number'])."</td>
                                <td>".htmlspecialchars($r['room_type'])."</td>
                                <td>{$r['capacity']}</td>
                                <td>{$r['occupied']}</td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='5'>No rooms found.</td></tr>";
                }
                echo "</table>";
            }

            // 5.4 Allotment page
            elseif ($page == 'allotment') {
                ?>
                <h2>Allot Room</h2>
                <?php
                $students = $conn->query("SELECT student_id, name FROM students");
                $rooms    = $conn->query("SELECT room_id, room_number FROM rooms WHERE capacity > occupied");
                ?>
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

                    <label>Select Room:</label>
                    <select name="room_id" required>
                        <option value="">Choose Room</option>
                        <?php while ($room = $rooms->fetch_assoc()): ?>
                            <option value="<?php echo $room['room_id']; ?>">
                                Room <?php echo htmlspecialchars($room['room_number']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>

                    <input type="submit" value="Allot Room">
                </form>
                <?php
            }

            // 5.5 Complaints page
            elseif ($page == 'complaints') {

                echo "<h2>View Complaints</h2>";

                $q = "SELECT c.complaint_id, c.complaint_text, c.complaint_date, c.status,
                             s.name AS student_name
                      FROM complaints c
                      JOIN students s ON c.student_id = s.student_id
                      ORDER BY c.complaint_date DESC";

                $complaints = $conn->query($q);

                echo "<table><tr><th>ID</th><th>Student</th><th>Complaint</th><th>Date</th><th>Status / Update</th></tr>";

                if ($complaints && $complaints->num_rows > 0) {
                    while ($c = $complaints->fetch_assoc()) {
                        ?>
                        <tr>
                            <td><?php echo $c['complaint_id']; ?></td>
                            <td><?php echo htmlspecialchars($c['student_name']); ?></td>
                            <td><?php echo nl2br(htmlspecialchars($c['complaint_text'])); ?></td>
                            <td><?php echo $c['complaint_date']; ?></td>
                            <td>
                                <div>Current: <strong><?php echo htmlspecialchars($c['status']); ?></strong></div>
                                <form method="POST" class="small-form" style="margin-top:4px;">
                                    <input type="hidden" name="action" value="update_complaint_status">
                                    <input type="hidden" name="complaint_id" value="<?php echo $c['complaint_id']; ?>">
                                    <select name="status">
                                        <option value="New" <?php if($c['status']=='New') echo 'selected'; ?>>New</option>
                                        <option value="In Progress" <?php if($c['status']=='In Progress') echo 'selected'; ?>>In Progress</option>
                                        <option value="Closed" <?php if($c['status']=='Closed') echo 'selected'; ?>>Closed</option>
                                    </select>
                                    <button type="submit">Update</button>
                                </form>
                            </td>
                        </tr>
                        <?php
                    }
                } else {
                    echo "<tr><td colspan='5'>No complaints found.</td></tr>";
                }
                echo "</table>";
            }

            // 5.6 Student room details page
            elseif ($page == 'room_details') {

                echo "<h2>Student Room Details</h2>";

                $students = $conn->query("SELECT student_id, name FROM students");
                ?>
                <form method="GET">
                    <input type="hidden" name="page" value="room_details">
                    <label>Select Student:</label>
                    <select name="student_id" required>
                        <option value="">Choose Student</option>
                        <?php while ($stu = $students->fetch_assoc()): ?>
                            <option value="<?php echo $stu['student_id']; ?>"
                                <?php if (isset($_GET['student_id']) && $_GET['student_id']==$stu['student_id']) echo 'selected'; ?>>
                                <?php echo htmlspecialchars($stu['name']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                    <input type="submit" value="Get Details">
                </form>
                <?php

                if (isset($_GET['student_id'])) {
                    $sid = (int)$_GET['student_id'];

                    $sql = "SELECT s.name, s.email, s.phone,
                                   r.room_number, r.room_type, r.capacity,
                                   a.allotment_date
                            FROM students s
                            JOIN allotments a ON s.student_id = a.student_id
                            JOIN rooms r ON a.room_id = r.room_id
                            WHERE s.student_id = $sid
                            ORDER BY a.allotment_date DESC
                            LIMIT 1";

                    $res = $conn->query($sql);

                    if ($res && $res->num_rows == 1) {
                        $d = $res->fetch_assoc();
                        echo "<div style='margin-top:15px; padding:12px; background:#f4f7ff; border-radius:6px; border:1px solid #d0dcff;'>";
                        echo "<p><strong>Name:</strong> ".htmlspecialchars($d['name'])."</p>";
                        echo "<p><strong>Phone:</strong> ".htmlspecialchars($d['phone'])."</p>";
                        echo "<p><strong>Email:</strong> ".htmlspecialchars($d['email'])."</p>";
                        echo "<p><strong>Room Number:</strong> ".htmlspecialchars($d['room_number'])."</p>";
                        echo "<p><strong>Room Type:</strong> ".htmlspecialchars($d['room_type'])."</p>";
                        echo "<p><strong>Capacity:</strong> ".$d['capacity']."</p>";
                        echo "<p><strong>Allotment Date:</strong> ".$d['allotment_date']."</p>";
                        echo "</div>";
                    } else {
                        echo "<p class='error' style='margin-top:10px;'>No room allotted to this student.</p>";
                    }
                }
            }

            // 5.7 Record fee page
            elseif ($page == 'fee_pay') {

                echo "<h2>Record Fee Payment</h2>";

                $students = $conn->query("SELECT student_id, name FROM students");
                ?>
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

                    <label>Amount:</label>
                    <input type="number" name="amount" step="0.01" min="0" required>

                    <label>Payment Mode:</label>
                    <select name="payment_mode" required>
                        <option value="">Select Mode</option>
                        <option>Cash</option>
                        <option>UPI</option>
                        <option>Card</option>
                        <option>Net Banking</option>
                    </select>

                    <input type="submit" value="Save Payment">
                </form>
                <?php
            }

            // 5.8 Fee report page
            elseif ($page == 'fee_report') {

                echo "<h2>Fee Report</h2>";

                $q = "SELECT f.fee_id, f.amount, f.paid_date, f.payment_mode,
                             s.name AS student_name
                      FROM fees f
                      JOIN students s ON f.student_id = s.student_id
                      ORDER BY f.paid_date DESC";

                $fees = $conn->query($q);

                echo "<table><tr><th>ID</th><th>Student</th><th>Amount</th><th>Mode</th><th>Date</th></tr>";

                if ($fees && $fees->num_rows > 0) {
                    while ($f = $fees->fetch_assoc()) {
                        echo "<tr>
                                <td>{$f['fee_id']}</td>
                                <td>".htmlspecialchars($f['student_name'])."</td>
                                <td>{$f['amount']}</td>
                                <td>".htmlspecialchars($f['payment_mode'])."</td>
                                <td>{$f['paid_date']}</td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='5'>No fee records found.</td></tr>";
                }
                echo "</table>";
            }
            ?>
        </div>
    </div>
</div>
</body>
</html>
