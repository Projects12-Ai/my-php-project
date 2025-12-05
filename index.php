<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hostel Management System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Global styles -->
    <link rel="stylesheet" href="style.css">
    <style>
        :root {
            --primary: #007bff;
            --primary-dark: #0056b3;
            --accent: #0b6354;
            --text-main: #222;
            --text-muted: #666;
            --bg-light: #f7f9fc;
        }

        body {
            margin:0;
            background:var(--bg-light);
            color:var(--text-main);
        }

        /* Top nav (matches admin header style) */
        .navbar {
            background:#ffffff;
            border-bottom:1px solid #dde3f0;
            box-shadow:0 2px 6px rgba(0,0,0,0.04);
            position:sticky;
            top:0;
            z-index:50;
        }
        .nav-inner {
            max-width:1100px;
            margin:0 auto;
            padding:10px 18px;
            display:flex;
            align-items:center;
            justify-content:space-between;
        }
        .nav-brand {
            display:flex;
            align-items:center;
            gap:8px;
            font-weight:bold;
            font-size:18px;
            color:var(--primary-dark);
            text-decoration:none;
        }
        .nav-logo {
            width:28px; height:28px;
            border-radius:6px;
            background:var(--primary);
            display:flex; align-items:center; justify-content:center;
            color:#fff; font-size:16px;
        }
        .nav-links {
            display:flex;
            gap:18px;
            font-size:14px;
        }
        .nav-links a {
            color:var(--text-muted);
            text-decoration:none;
        }
        .nav-links a:hover {
            color:var(--primary-dark);
        }
        .nav-cta {
            display:flex;
            align-items:center;
            gap:8px;
        }

        /* Hero section */
        .hero {
            max-width:1100px;
            margin:25px auto 40px;
            padding:0 18px;
            display:grid;
            grid-template-columns:minmax(0,1.4fr) minmax(0,1.2fr);
            gap:28px;
            align-items:center;
        }
        @media (max-width: 900px) {
            .hero { grid-template-columns:1fr; margin-top:20px; }
        }
        .hero-eyebrow {
            font-size:11px;
            letter-spacing:0.06em;
            text-transform:uppercase;
            color:var(--accent);
            margin-bottom:6px;
            font-weight:bold;
        }
        .hero-title {
            font-size:30px;
            line-height:1.2;
            font-weight:800;
            color:#111827;
            margin:0 0 10px;
        }
        .hero-title span {
            color:var(--primary);
        }
        .hero-sub {
            font-size:14px;
            color:var(--text-muted);
            max-width:450px;
            margin-bottom:18px;
        }
        .hero-meta {
            font-size:12px;
            color:#94a3b8;
        }

        /* Illustration / info card (light dashboard preview) */
        .hero-panel {
            background:#ffffff;
            border-radius:14px;
            padding:16px 16px 14px;
            border:1px solid #dde3f0;
            box-shadow:0 10px 25px rgba(15,23,42,0.08);
        }
        .panel-header {
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:10px;
            font-size:13px;
            color:var(--text-muted);
        }
        .pill {
            padding:3px 10px;
            border-radius:999px;
            border:1px solid #e2e8f0;
            font-size:11px;
            color:#64748b;
            background:#f8fafc;
        }
        .stat-grid {
            display:grid;
            grid-template-columns:repeat(2,minmax(0,1fr));
            gap:10px;
            margin-bottom:12px;
        }
        .stat-card {
            background:#f9fafb;
            border-radius:10px;
            padding:9px 10px;
            border:1px solid #e5e7eb;
        }
        .stat-label { font-size:11px; color:#6b7280; }
        .stat-value { margin-top:4px; font-size:18px; font-weight:700; color:#111827; }
        .stat-note { font-size:11px; color:#16a34a; margin-top:1px; }

        .role-row {
            display:flex;
            gap:10px;
            margin-top:4px;
        }
        .role-card {
            flex:1;
            background:#f9fafb;
            border-radius:10px;
            padding:8px 9px;
            border:1px solid #e5e7eb;
            font-size:12px;
        }
        .role-title {
            font-weight:600;
            color:#111827;
            margin-bottom:3px;
            font-size:12px;
        }
        .role-desc {
            font-size:11px;
            color:#6b7280;
        }

        /* Features strip */
        .features {
            background:#ffffff;
            border-top:1px solid #e5e7eb;
            border-bottom:1px solid #e5e7eb;
        }
        .features-inner {
            max-width:1100px;
            margin:0 auto;
            padding:18px 18px;
            display:flex;
            flex-wrap:wrap;
            gap:16px;
            justify-content:space-between;
            font-size:12px;
            color:#6b7280;
        }
        .feature-item {
            display:flex;
            gap:8px;
            align-items:flex-start;
            max-width:240px;
        }
        .feature-dot {
            width:8px; height:8px; border-radius:999px;
            background:var(--primary);
            margin-top:4px;
        }
        .feature-label {
            font-weight:600;
            color:#111827;
            margin-bottom:2px;
            font-size:12px;
        }

        .footer {
            text-align:center;
            font-size:11px;
            color:#9ca3af;
            padding:14px 18px 18px;
        }
    </style>
</head>
<body>

<header class="navbar">
    <div class="nav-inner">
        <a href="index.php" class="nav-brand">
            <div class="nav-logo">H</div>
            <span>Hostel Management</span>
        </a>
        <nav class="nav-links">
            <a href="#about">About</a>
            <a href="#access">Access</a>
        </nav>
        <div class="nav-cta">
            <!-- Student = outline, Admin = primary -->
            <a href="student_login.php" class="btn-sm btn-outline-clean">Student Login</a>
            <a href="admin_login.php" class="btn-sm btn-primary">Admin Login</a>
        </div>
    </div>
</header>

<main class="hero" id="access">
    <section>
        <div class="hero-eyebrow" id="about">College Hostel Web Portal</div>
        <h1 class="hero-title">
            Simple, clean control for your
            <span>hostel &amp; students.</span>
        </h1>
        <p class="hero-sub">
            A lightweight PHP &amp; MySQL system to manage student registration, room allotment,
            fee records and hostel complaints from one place. Design matches the admin and
            student dashboards for a consistent experience.
        </p>

        <!-- Hero CTAs: Admin primary, Student ghost -->
        <div class="hero-buttons">
            <a href="admin_login.php" class="btn-lg btn-primary">
                Admin Panel
            </a>
            <a href="student_login.php" class="btn-lg btn-ghost-clean">
                Student Portal
            </a>
        </div>

        <div class="hero-meta">
            Use your existing admin and student login pages – this is only a landing view on top.
        </div>
    </section>

    <aside class="hero-panel">
        <div class="panel-header">
            <span>Hostel Snapshot (sample)</span>
            <span class="pill">Demo Overview</span>
        </div>

        <div class="stat-grid">
            <div class="stat-card">
                <div class="stat-label">Total Students</div>
                <div class="stat-value">128</div>
                <div class="stat-note">Registered in hostel</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Total Rooms</div>
                <div class="stat-value">60</div>
                <div class="stat-note">Configured in system</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Open Complaints</div>
                <div class="stat-value">7</div>
                <div class="stat-note">New &amp; In Progress</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Fees Collected</div>
                <div class="stat-value">₹ 3,45,000</div>
                <div class="stat-note">Current session</div>
            </div>
        </div>

        <div class="role-row">
            <div class="role-card">
                <div class="role-title">Admin Login</div>
                <div class="role-desc">
                    Manage student registration, allot rooms, update fee payments and track student complaints.
                </div>
            </div>
            <div class="role-card">
                <div class="role-title">Student Login</div>
                <div class="role-desc">
                    Students can check their room details, view fee history and submit hostel‑related complaints.
                </div>
            </div>
        </div>
    </aside>
</main>

<section class="features">
    <div class="features-inner">
        <div class="feature-item">
            <div class="feature-dot"></div>
            <div>
                <div class="feature-label">Consistent UI</div>
                <div>Same colors and typography as admin and student dashboards for a seamless feel.</div>
            </div>
        </div>
        <div class="feature-item">
            <div class="feature-dot"></div>
            <div>
                <div class="feature-label">Mobile Friendly</div>
                <div>Responsive layout that works on phones, tablets and desktops.</div>
            </div>
        </div>
        <div class="feature-item">
            <div class="feature-dot"></div>
            <div>
                <div class="feature-label">Simple Routing</div>
                <div>Buttons directly open existing admin_login.php and student_login.php.</div>
            </div>
        </div>
    </div>
</section>

<footer class="footer">
    Hostel Management System &middot; PHP &amp; MySQL project interface
</footer>

</body>
</html>
