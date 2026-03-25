<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — NexusAdmin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        /* ===== RESET & TOKENS ===== */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --sidebar-w: 256px;
            --topbar-h: 62px;
            --primary:       #2563eb;
            --primary-dark:  #1d4ed8;
            --primary-light: #eff6ff;
            --sidebar-bg:    #0f172a;
            --sidebar-hover: #1e293b;
            --sidebar-active:#1e3a8a;
            --sidebar-text:  #94a3b8;
            --sidebar-text-active: #f1f5f9;
            --topbar-bg:     #ffffff;
            --body-bg:       #f1f5f9;
            --card-bg:       #ffffff;
            --text-1:        #1e293b;
            --text-2:        #64748b;
            --text-3:        #94a3b8;
            --border:        #e2e8f0;
            --success:       #10b981;
            --warning:       #f59e0b;
            --danger:        #ef4444;
            --info:          #06b6d4;
            --radius:        12px;
            --shadow-sm: 0 1px 3px rgba(0,0,0,.06),0 1px 2px rgba(0,0,0,.04);
            --shadow-md: 0 4px 6px -1px rgba(0,0,0,.07),0 2px 4px -1px rgba(0,0,0,.04);
        }
        html, body {
            height: 100%;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: var(--body-bg);
            color: var(--text-1);
            font-size: 14px;
            line-height: 1.5;
        }

        /* ===== APP SHELL ===== */
        .app { display: flex; min-height: 100vh; }

        /* ===== SIDEBAR ===== */
        .sidebar {
            width: var(--sidebar-w);
            background: var(--sidebar-bg);
            position: fixed; top: 0; left: 0; bottom: 0;
            display: flex; flex-direction: column;
            z-index: 200;
        }
        .sb-brand {
            display: flex; align-items: center; gap: 11px;
            padding: 18px 20px;
            border-bottom: 1px solid rgba(255,255,255,.06);
            text-decoration: none;
        }
        .sb-brand-icon {
            width: 34px; height: 34px; border-radius: 9px;
            background: var(--primary);
            display: flex; align-items: center; justify-content: center;
            font-size: 15px; color: #fff; flex-shrink: 0;
        }
        .sb-brand-text .name { font-size: 16px; font-weight: 700; color: #f1f5f9; letter-spacing: -.3px; }
        .sb-brand-text .tag  { font-size: 10px; color: var(--sidebar-text); text-transform: uppercase; letter-spacing: .5px; }

        .sb-section { padding: 18px 12px 6px; }
        .sb-label {
            font-size: 10px; font-weight: 700; text-transform: uppercase;
            letter-spacing: 1px; color: var(--sidebar-text);
            padding: 0 8px; margin-bottom: 5px;
        }
        .nav-link {
            display: flex; align-items: center; gap: 11px;
            padding: 9px 11px; border-radius: 7px;
            color: var(--sidebar-text); text-decoration: none;
            font-size: 13.5px; font-weight: 500;
            transition: background .15s, color .15s;
            margin-bottom: 2px;
        }
        .nav-link i { width: 17px; text-align: center; font-size: 13px; }
        .nav-link:hover  { background: var(--sidebar-hover); color: var(--sidebar-text-active); }
        .nav-link.active { background: var(--sidebar-active); color: #fff; }
        .nav-link.active i { color: #93c5fd; }
        .nav-badge {
            margin-left: auto;
            background: var(--primary); color: #fff;
            font-size: 10px; font-weight: 700;
            padding: 1px 6px; border-radius: 20px;
        }

        .sb-bottom {
            margin-top: auto; padding: 14px;
            border-top: 1px solid rgba(255,255,255,.06);
        }
        .sb-user {
            display: flex; align-items: center; gap: 9px;
            padding: 9px 10px; border-radius: 7px;
            transition: background .15s; cursor: default;
        }
        .sb-user:hover { background: var(--sidebar-hover); }
        .sb-user .u-avatar {
            width: 32px; height: 32px; border-radius: 50%;
            background: linear-gradient(135deg,var(--primary),#7c3aed);
            display: flex; align-items: center; justify-content: center;
            font-size: 12px; font-weight: 700; color: #fff; flex-shrink: 0;
        }
        .sb-user .u-name { font-size: 13px; font-weight: 600; color: #f1f5f9; }
        .sb-user .u-role { font-size: 11px; color: var(--sidebar-text); }
        .sb-user .u-logout {
            margin-left: auto; color: var(--sidebar-text);
            font-size: 14px; text-decoration: none;
            transition: color .15s;
        }
        .sb-user .u-logout:hover { color: var(--danger); }

        /* ===== MAIN ===== */
        .main { margin-left: var(--sidebar-w); flex: 1; display: flex; flex-direction: column; min-height: 100vh; }

        /* ===== TOPBAR ===== */
        .topbar {
            height: var(--topbar-h);
            background: var(--topbar-bg);
            border-bottom: 1px solid var(--border);
            display: flex; align-items: center;
            padding: 0 26px; gap: 14px;
            position: sticky; top: 0; z-index: 100;
        }
        .topbar-page { font-size: 15px; font-weight: 700; color: var(--text-1); }
        .topbar-search {
            flex: 1; max-width: 360px;
            margin-left: 20px; position: relative;
        }
        .topbar-search input {
            width: 100%; padding: 8px 14px 8px 36px;
            border: 1.5px solid var(--border); border-radius: 8px;
            background: var(--body-bg); font-size: 13px;
            color: var(--text-1); outline: none; font-family: inherit;
            transition: border-color .2s, box-shadow .2s;
        }
        .topbar-search input:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(37,99,235,.1); }
        .topbar-search input::placeholder { color: var(--text-3); }
        .topbar-search i { position: absolute; left: 11px; top: 50%; transform: translateY(-50%); color: var(--text-3); font-size: 12px; }

        .topbar-right { margin-left: auto; display: flex; align-items: center; gap: 8px; }
        .tb-icon {
            width: 36px; height: 36px; border: 1.5px solid var(--border);
            border-radius: 8px; background: #fff;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; color: var(--text-2); font-size: 14px;
            position: relative; transition: border-color .2s, color .2s;
        }
        .tb-icon:hover { border-color: var(--primary); color: var(--primary); }
        .tb-icon .dot {
            position: absolute; top: 7px; right: 7px;
            width: 7px; height: 7px; background: var(--danger);
            border-radius: 50%; border: 1.5px solid #fff;
        }
        .tb-divider { width: 1px; height: 26px; background: var(--border); }
        .tb-user {
            display: flex; align-items: center; gap: 8px;
            padding: 5px 10px; border-radius: 8px; cursor: pointer;
            transition: background .15s;
        }
        .tb-user:hover { background: var(--body-bg); }
        .tb-user .av {
            width: 30px; height: 30px; border-radius: 50%;
            background: linear-gradient(135deg,var(--primary),#7c3aed);
            display: flex; align-items: center; justify-content: center;
            font-size: 11px; font-weight: 700; color: #fff;
        }
        .tb-user .tb-uname { font-size: 13px; font-weight: 600; color: var(--text-1); }
        .tb-user .tb-urole { font-size: 11px; color: var(--text-3); }

        /* ===== PAGE CONTENT ===== */
        .content { padding: 26px; flex: 1; }

        /* ===== PAGE HEADER ===== */
        .page-header { margin-bottom: 24px; }
        .pg-eyebrow { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: var(--primary); margin-bottom: 4px; }
        .page-header h1 { font-size: 23px; font-weight: 800; color: var(--text-1); letter-spacing: -.5px; }
        .page-header .sub { font-size: 13.5px; color: var(--text-2); margin-top: 4px; }
        .ph-actions { display: flex; gap: 9px; margin-top: 14px; }

        .btn-primary {
            display: inline-flex; align-items: center; gap: 7px;
            padding: 8px 18px; background: var(--primary); color: #fff;
            border: none; border-radius: 8px; font-size: 13px; font-weight: 600;
            cursor: pointer; text-decoration: none; font-family: inherit;
            transition: background .2s, transform .1s;
        }
        .btn-primary:hover { background: var(--primary-dark); }
        .btn-primary:active { transform: scale(.98); }
        .btn-outline {
            display: inline-flex; align-items: center; gap: 7px;
            padding: 8px 18px; background: #fff; color: var(--text-1);
            border: 1.5px solid var(--border); border-radius: 8px;
            font-size: 13px; font-weight: 600; cursor: pointer;
            text-decoration: none; font-family: inherit;
            transition: border-color .2s, color .2s;
        }
        .btn-outline:hover { border-color: var(--primary); color: var(--primary); }

        /* ===== KPI GRID ===== */
        .kpi-grid { display: grid; grid-template-columns: repeat(4,1fr); gap: 16px; margin-bottom: 22px; }
        .kpi {
            background: var(--card-bg); border: 1px solid var(--border);
            border-radius: var(--radius); padding: 20px 22px;
            box-shadow: var(--shadow-sm);
            transition: box-shadow .2s, transform .2s;
        }
        .kpi:hover { box-shadow: var(--shadow-md); transform: translateY(-1px); }
        .kpi-top { display: flex; align-items: center; justify-content: space-between; margin-bottom: 13px; }
        .kpi-lbl { font-size: 11.5px; font-weight: 700; text-transform: uppercase; letter-spacing: .5px; color: var(--text-3); }
        .kpi-ico {
            width: 36px; height: 36px; border-radius: 9px;
            display: flex; align-items: center; justify-content: center;
            font-size: 15px;
        }
        .ico-blue  { background: #eff6ff; color: var(--primary); }
        .ico-green { background: #f0fdf4; color: var(--success); }
        .ico-amber { background: #fffbeb; color: var(--warning); }
        .ico-rose  { background: #fff1f2; color: var(--danger);  }
        .kpi-val { font-size: 28px; font-weight: 800; color: var(--text-1); letter-spacing: -1px; line-height: 1; margin-bottom: 9px; }
        .kpi-trend { display: flex; align-items: center; gap: 5px; font-size: 12px; font-weight: 600; }
        .kpi-trend.up   { color: var(--success); }
        .kpi-trend.down { color: var(--danger);  }
        .kpi-trend .lbl { color: var(--text-3); font-weight: 400; }

        /* ===== MAIN GRID ===== */
        .mid-grid { display: grid; grid-template-columns: 1fr 320px; gap: 18px; margin-bottom: 20px; }

        /* ===== CARD ===== */
        .card { background: var(--card-bg); border: 1px solid var(--border); border-radius: var(--radius); box-shadow: var(--shadow-sm); overflow: hidden; }
        .card-head {
            display: flex; align-items: center; justify-content: space-between;
            padding: 16px 20px; border-bottom: 1px solid var(--border);
        }
        .card-title  { font-size: 14px; font-weight: 700; color: var(--text-1); }
        .card-hint   { font-size: 12px; color: var(--text-3); margin-top: 2px; }
        .card-body   { padding: 20px; }
        .card-link   { font-size: 12px; color: var(--primary); font-weight: 600; text-decoration: none; display: flex; align-items: center; gap: 4px; }
        .card-link:hover { text-decoration: underline; }

        /* ===== DATA TABLE ===== */
        .tbl { width: 100%; border-collapse: collapse; }
        .tbl th {
            text-align: left; font-size: 11px; font-weight: 700;
            text-transform: uppercase; letter-spacing: .5px; color: var(--text-3);
            padding: 10px 16px; border-bottom: 1px solid var(--border);
            background: #fafafa;
        }
        .tbl td { padding: 12px 16px; font-size: 13px; color: var(--text-1); border-bottom: 1px solid var(--border); }
        .tbl tr:last-child td { border-bottom: none; }
        .tbl tbody tr:hover td { background: var(--body-bg); }

        .badge {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 3px 9px; border-radius: 20px;
            font-size: 11px; font-weight: 600;
        }
        .badge-success  { background: #f0fdf4; color: #15803d; }
        .badge-warning  { background: #fffbeb; color: #b45309; }
        .badge-danger   { background: #fef2f2; color: #b91c1c; }
        .badge-dot { width: 6px; height: 6px; border-radius: 50%; background: currentColor; }

        .av-row { display: flex; align-items: center; gap: 8px; }
        .av-sm {
            width: 26px; height: 26px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 10px; font-weight: 700; color: #fff; flex-shrink: 0;
        }
        .av-a { background: linear-gradient(135deg,#2563eb,#7c3aed); }
        .av-b { background: linear-gradient(135deg,#10b981,#06b6d4); }
        .av-c { background: linear-gradient(135deg,#f59e0b,#ef4444); }
        .av-d { background: linear-gradient(135deg,#8b5cf6,#ec4899); }
        .mono { font-family: 'Cascadia Code', 'Consolas', monospace; font-size: 12px; color: var(--text-2); }

        /* ===== ACTIVITY FEED ===== */
        .feed { list-style: none; }
        .feed-item { display: flex; gap: 11px; padding: 13px 0; border-bottom: 1px solid var(--border); }
        .feed-item:last-child { border-bottom: none; padding-bottom: 0; }
        .feed-ico {
            width: 32px; height: 32px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 13px; flex-shrink: 0;
        }
        .fi-login    { background: #eff6ff; color: var(--primary); }
        .fi-register { background: #f0fdf4; color: var(--success); }
        .fi-update   { background: #fffbeb; color: var(--warning); }
        .fi-alert    { background: #fff1f2; color: var(--danger);  }
        .feed-text  { font-size: 13px; color: var(--text-1); line-height: 1.4; }
        .feed-text strong { font-weight: 600; }
        .feed-time  { font-size: 11px; color: var(--text-3); margin-top: 3px; }

        /* ===== BOTTOM GRID ===== */
        .bot-grid { display: grid; grid-template-columns: repeat(3,1fr); gap: 18px; }

        /* ===== BAR CHART ===== */
        .chart {
            height: 150px; display: flex; align-items: flex-end;
            gap: 5px; padding: 0 2px;
        }
        .bar-col { flex: 1; display: flex; flex-direction: column; align-items: center; gap: 5px; }
        .bar {
            width: 100%; border-radius: 5px 5px 0 0;
            transition: opacity .2s;
        }
        .bar:hover { opacity: .8; }
        .bar-lbl { font-size: 10px; color: var(--text-3); }
        .chart-legend { display: flex; gap: 14px; margin-top: 10px; }
        .leg-item { display: flex; align-items: center; gap: 5px; font-size: 11px; color: var(--text-2); }
        .leg-dot { width: 8px; height: 8px; border-radius: 2px; }

        /* ===== PROGRESS BARS ===== */
        .prog-list { display: flex; flex-direction: column; gap: 17px; }
        .prog-labels { display: flex; justify-content: space-between; margin-bottom: 6px; }
        .prog-labels span { font-size: 13px; font-weight: 500; color: var(--text-1); }
        .prog-labels .pct { font-size: 12px; font-weight: 700; color: var(--text-2); }
        .prog-track { height: 6px; background: var(--border); border-radius: 99px; overflow: hidden; }
        .prog-fill { height: 100%; border-radius: 99px; }
        .pf-blue  { background: var(--primary); }
        .pf-green { background: var(--success); }
        .pf-amber { background: var(--warning); }
        .pf-rose  { background: var(--danger);  }

        /* ===== QUICK ACTIONS ===== */
        .qa-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 9px; }
        .qa {
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            gap: 7px; padding: 15px 10px;
            background: var(--body-bg); border: 1.5px solid var(--border);
            border-radius: 9px; cursor: pointer; text-decoration: none;
            transition: background .15s, border-color .15s;
        }
        .qa:hover { background: var(--primary-light); border-color: var(--primary); }
        .qa i   { font-size: 19px; color: var(--primary); }
        .qa span { font-size: 11.5px; font-weight: 600; color: var(--text-2); text-align: center; }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 1200px) {
            .kpi-grid { grid-template-columns: repeat(2,1fr); }
            .bot-grid  { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 900px) {
            .mid-grid { grid-template-columns: 1fr; }
            .bot-grid  { grid-template-columns: 1fr; }
        }
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .main   { margin-left: 0; }
            .kpi-grid { grid-template-columns: 1fr 1fr; }
        }
    </style>
</head>
<body>
<div class="app">

    <!-- ========== SIDEBAR ========== -->
    <aside class="sidebar">
        <a href="#" class="sb-brand">
            <div class="sb-brand-icon"><i class="fa-solid fa-bolt"></i></div>
            <div class="sb-brand-text">
                <div class="name">NexusAdmin</div>
                <div class="tag">Enterprise Portal</div>
            </div>
        </a>

        <div class="sb-section">
            <div class="sb-label">Main</div>
            <a href="#" class="nav-link active"><i class="fa-solid fa-gauge-high"></i> Dashboard</a>
            <a href="#" class="nav-link"><i class="fa-solid fa-users"></i> Users <span class="nav-badge">24</span></a>
            <a href="#" class="nav-link"><i class="fa-solid fa-chart-line"></i> Analytics</a>
            <a href="#" class="nav-link"><i class="fa-solid fa-file-invoice"></i> Reports</a>
        </div>
        <div class="sb-section">
            <div class="sb-label">Management</div>
            <a href="#" class="nav-link"><i class="fa-solid fa-shield-halved"></i> Security</a>
            <a href="#" class="nav-link"><i class="fa-solid fa-gear"></i> Settings</a>
            <a href="#" class="nav-link"><i class="fa-regular fa-bell"></i> Notifications <span class="nav-badge">3</span></a>
        </div>

        <div class="sb-bottom">
            <div class="sb-user">
                <div class="u-avatar"><?php echo strtoupper(substr(htmlspecialchars($_SESSION['username']), 0, 2)); ?></div>
                <div>
                    <div class="u-name"><?php echo htmlspecialchars($_SESSION['username']); ?></div>
                    <div class="u-role">Administrator</div>
                </div>
                <a href="logout.php" class="u-logout" title="Sign out"><i class="fa-solid fa-right-from-bracket"></i></a>
            </div>
        </div>
    </aside>

    <!-- ========== MAIN ========== -->
    <div class="main">

        <!-- TOPBAR -->
        <header class="topbar">
            <span class="topbar-page">Overview</span>
            <div class="topbar-search">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" placeholder="Search users, reports, settings…">
            </div>
            <div class="topbar-right">
                <div class="tb-icon" title="Notifications"><i class="fa-regular fa-bell"></i><span class="dot"></span></div>
                <div class="tb-icon" title="Messages"><i class="fa-regular fa-envelope"></i></div>
                <div class="tb-divider"></div>
                <div class="tb-user">
                    <div class="av"><?php echo strtoupper(substr(htmlspecialchars($_SESSION['username']), 0, 2)); ?></div>
                    <div>
                        <div class="tb-uname"><?php echo htmlspecialchars($_SESSION['username']); ?></div>
                        <div class="tb-urole">Admin</div>
                    </div>
                    <i class="fa-solid fa-chevron-down" style="font-size:9px;color:var(--text-3);margin-left:4px"></i>
                </div>
            </div>
        </header>

        <!-- PAGE CONTENT -->
        <main class="content">

            <!-- PAGE HEADER -->
            <div class="page-header">
                <div class="pg-eyebrow"><?php
                    $h = (int)date('H');
                    echo $h < 12 ? 'Good Morning' : ($h < 17 ? 'Good Afternoon' : 'Good Evening');
                ?></div>
                <h1>Welcome back, <?php echo htmlspecialchars($_SESSION['username']); ?>.</h1>
                <p class="sub">Here's what's happening in your workspace — <?php echo date('l, F j, Y'); ?>.</p>
                <div class="ph-actions">
                    <a href="#" class="btn-primary"><i class="fa-solid fa-plus"></i> New Report</a>
                    <a href="#" class="btn-outline"><i class="fa-solid fa-arrow-up-from-bracket"></i> Export</a>
                </div>
            </div>

            <!-- KPI CARDS -->
            <div class="kpi-grid">
                <div class="kpi">
                    <div class="kpi-top">
                        <span class="kpi-lbl">Total Users</span>
                        <div class="kpi-ico ico-blue"><i class="fa-solid fa-users"></i></div>
                    </div>
                    <div class="kpi-val">2,847</div>
                    <div class="kpi-trend up"><i class="fa-solid fa-arrow-trend-up"></i> +12.4% <span class="lbl">vs last month</span></div>
                </div>
                <div class="kpi">
                    <div class="kpi-top">
                        <span class="kpi-lbl">Active Sessions</span>
                        <div class="kpi-ico ico-green"><i class="fa-solid fa-circle-dot"></i></div>
                    </div>
                    <div class="kpi-val">183</div>
                    <div class="kpi-trend up"><i class="fa-solid fa-arrow-trend-up"></i> +5.7% <span class="lbl">vs last hour</span></div>
                </div>
                <div class="kpi">
                    <div class="kpi-top">
                        <span class="kpi-lbl">Pending Reviews</span>
                        <div class="kpi-ico ico-amber"><i class="fa-solid fa-clock"></i></div>
                    </div>
                    <div class="kpi-val">47</div>
                    <div class="kpi-trend down"><i class="fa-solid fa-arrow-trend-down"></i> -3.2% <span class="lbl">vs yesterday</span></div>
                </div>
                <div class="kpi">
                    <div class="kpi-top">
                        <span class="kpi-lbl">Security Alerts</span>
                        <div class="kpi-ico ico-rose"><i class="fa-solid fa-shield-halved"></i></div>
                    </div>
                    <div class="kpi-val">6</div>
                    <div class="kpi-trend down"><i class="fa-solid fa-arrow-trend-down"></i> -2 <span class="lbl">vs yesterday</span></div>
                </div>
            </div>

            <!-- MID GRID: Table + Feed -->
            <div class="mid-grid">
                <div class="card">
                    <div class="card-head">
                        <div>
                            <div class="card-title">Recent User Activity</div>
                            <div class="card-hint">Latest authentication events across the platform</div>
                        </div>
                        <a href="#" class="card-link">View all <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                    <table class="tbl">
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Action</th>
                                <th>IP Address</th>
                                <th>Time</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><div class="av-row"><div class="av-sm av-a">JD</div> John Doe</div></td>
                                <td>Login</td>
                                <td><span class="mono">192.168.1.10</span></td>
                                <td style="color:var(--text-3)">2 min ago</td>
                                <td><span class="badge badge-success"><span class="badge-dot"></span>Success</span></td>
                            </tr>
                            <tr>
                                <td><div class="av-row"><div class="av-sm av-b">SA</div> Sarah A.</div></td>
                                <td>Register</td>
                                <td><span class="mono">10.0.0.42</span></td>
                                <td style="color:var(--text-3)">14 min ago</td>
                                <td><span class="badge badge-success"><span class="badge-dot"></span>Success</span></td>
                            </tr>
                            <tr>
                                <td><div class="av-row"><div class="av-sm av-c">MK</div> Mike K.</div></td>
                                <td>Login</td>
                                <td><span class="mono">172.16.0.5</span></td>
                                <td style="color:var(--text-3)">31 min ago</td>
                                <td><span class="badge badge-warning"><span class="badge-dot"></span>Pending</span></td>
                            </tr>
                            <tr>
                                <td><div class="av-row"><div class="av-sm av-d">AL</div> Amy L.</div></td>
                                <td>Password Reset</td>
                                <td><span class="mono">192.168.2.88</span></td>
                                <td style="color:var(--text-3)">1 hr ago</td>
                                <td><span class="badge badge-danger"><span class="badge-dot"></span>Failed</span></td>
                            </tr>
                            <tr>
                                <td><div class="av-row"><div class="av-sm av-a">RB</div> Robert B.</div></td>
                                <td>Login</td>
                                <td><span class="mono">10.10.5.1</span></td>
                                <td style="color:var(--text-3)">2 hr ago</td>
                                <td><span class="badge badge-success"><span class="badge-dot"></span>Success</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- ACTIVITY FEED -->
                <div class="card">
                    <div class="card-head">
                        <div>
                            <div class="card-title">Live Activity</div>
                            <div class="card-hint">System events in real-time</div>
                        </div>
                    </div>
                    <div class="card-body">
                        <ul class="feed">
                            <li class="feed-item">
                                <div class="feed-ico fi-login"><i class="fa-solid fa-right-to-bracket"></i></div>
                                <div>
                                    <div class="feed-text"><strong>John Doe</strong> logged in successfully</div>
                                    <div class="feed-time">2 minutes ago</div>
                                </div>
                            </li>
                            <li class="feed-item">
                                <div class="feed-ico fi-register"><i class="fa-solid fa-user-plus"></i></div>
                                <div>
                                    <div class="feed-text">New user <strong>sarah_a</strong> registered</div>
                                    <div class="feed-time">14 minutes ago</div>
                                </div>
                            </li>
                            <li class="feed-item">
                                <div class="feed-ico fi-alert"><i class="fa-solid fa-triangle-exclamation"></i></div>
                                <div>
                                    <div class="feed-text">Failed login from <strong>172.16.0.99</strong></div>
                                    <div class="feed-time">38 minutes ago</div>
                                </div>
                            </li>
                            <li class="feed-item">
                                <div class="feed-ico fi-update"><i class="fa-solid fa-pen-to-square"></i></div>
                                <div>
                                    <div class="feed-text">System config <strong>updated</strong> by admin</div>
                                    <div class="feed-time">1 hour ago</div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- BOTTOM GRID: Chart + Health + Quick Actions -->
            <div class="bot-grid">

                <!-- Login Activity Chart -->
                <div class="card">
                    <div class="card-head">
                        <div>
                            <div class="card-title">Login Activity</div>
                            <div class="card-hint">Last 7 days</div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="chart">
                            <div class="bar-col"><div class="bar" style="height:70%;background:var(--primary)"></div><span class="bar-lbl">Mon</span></div>
                            <div class="bar-col"><div class="bar" style="height:44%;background:var(--primary)"></div><span class="bar-lbl">Tue</span></div>
                            <div class="bar-col"><div class="bar" style="height:85%;background:var(--primary)"></div><span class="bar-lbl">Wed</span></div>
                            <div class="bar-col"><div class="bar" style="height:60%;background:var(--primary)"></div><span class="bar-lbl">Thu</span></div>
                            <div class="bar-col"><div class="bar" style="height:92%;background:var(--info)"></div><span class="bar-lbl">Fri</span></div>
                            <div class="bar-col"><div class="bar" style="height:53%;background:var(--info)"></div><span class="bar-lbl">Sat</span></div>
                            <div class="bar-col"><div class="bar" style="height:38%;background:var(--primary)"></div><span class="bar-lbl">Sun</span></div>
                        </div>
                        <div class="chart-legend">
                            <div class="leg-item"><div class="leg-dot" style="background:var(--primary)"></div> Logins</div>
                            <div class="leg-item"><div class="leg-dot" style="background:var(--info)"></div> Registrations</div>
                        </div>
                    </div>
                </div>

                <!-- System Health -->
                <div class="card">
                    <div class="card-head">
                        <div>
                            <div class="card-title">System Health</div>
                            <div class="card-hint">Resource utilization</div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="prog-list">
                            <div>
                                <div class="prog-labels"><span>CPU Usage</span><span class="pct">42%</span></div>
                                <div class="prog-track"><div class="prog-fill pf-blue" style="width:42%"></div></div>
                            </div>
                            <div>
                                <div class="prog-labels"><span>Memory</span><span class="pct">68%</span></div>
                                <div class="prog-track"><div class="prog-fill pf-amber" style="width:68%"></div></div>
                            </div>
                            <div>
                                <div class="prog-labels"><span>Disk I/O</span><span class="pct">29%</span></div>
                                <div class="prog-track"><div class="prog-fill pf-green" style="width:29%"></div></div>
                            </div>
                            <div>
                                <div class="prog-labels"><span>Network</span><span class="pct">81%</span></div>
                                <div class="prog-track"><div class="prog-fill pf-rose" style="width:81%"></div></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="card">
                    <div class="card-head">
                        <div>
                            <div class="card-title">Quick Actions</div>
                            <div class="card-hint">Common administrative tasks</div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="qa-grid">
                            <a href="#" class="qa"><i class="fa-solid fa-user-plus"></i><span>Add User</span></a>
                            <a href="#" class="qa"><i class="fa-solid fa-file-export"></i><span>Export Data</span></a>
                            <a href="#" class="qa"><i class="fa-solid fa-shield-halved"></i><span>Security Audit</span></a>
                            <a href="logout.php" class="qa"><i class="fa-solid fa-right-from-bracket"></i><span>Sign Out</span></a>
                        </div>
                    </div>
                </div>

            </div><!-- /bot-grid -->

        </main>
    </div><!-- /main -->
</div><!-- /app -->
</body>
</html>