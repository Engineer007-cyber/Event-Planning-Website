<!DOCTYPE php>
<php lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="index.css">
    <link rel="stylesheet" href="fonts/css/all.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <title>Admin Dashboard - Festive</title>
    <style>
        .dashboard-container {
            display: flex;
            min-height: 100vh;
            margin-top: 70px;
        }
        
        .sidebar {
            width: 250px;
            background-color: rgb(13, 32, 95);
            padding: 20px;
            position: fixed;
            height: calc(100vh - 70px);
            overflow-y: auto;
        }
        
        .sidebar-menu {
            list-style: none;
            padding: 0;
        }
        
        .sidebar-menu li {
            margin-bottom: 10px;
        }
        
        .sidebar-menu a {
            display: flex;
            align-items: center;
            padding: 12px 15px;
            color: rgba(255, 255, 255, 0.8);
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        
        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background-color: coral;
            color: white;
        }
        
        .sidebar-menu a i {
            margin-right: 12px;
            width: 20px;
        }
        
        .main-content {
            flex: 1;
            margin-left: 250px;
            padding: 30px;
            background-color: lavender;
        }
        
        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        
        .dashboard-header h1 {
            font-size: 2rem;
            color: rgba(13, 32, 95, 0.7);
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .user-avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background-color: coral;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }
        
        .stat-icon.blue {
            background-color: rgba(13, 32, 95, 0.1);
            color: rgb(13, 32, 95);
        }
        
        .stat-icon.coral {
            background-color: rgba(255, 127, 80, 0.1);
            color: coral;
        }
        
        .stat-icon.green {
            background-color: rgba(76, 175, 80, 0.1);
            color: #4CAF50;
        }
        
        .stat-icon.purple {
            background-color: rgba(156, 39, 176, 0.1);
            color: #9C27B0;
        }
        
        .stat-info h3 {
            font-size: 1.8rem;
            margin-bottom: 5px;
            color: rgba(13, 32, 95, 0.7);
        }
        
        .stat-info p {
            color: gray;
            font-size: 0.9rem;
        }
        
        .dashboard-section {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
        }
        
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .section-header h2 {
            font-size: 1.5rem;
            color: rgba(13, 32, 95, 0.7);
        }
        
        .data-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .data-table th,
        .data-table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        
        .data-table th {
            background-color: rgba(13, 32, 95, 0.05);
            color: rgba(13, 32, 95, 0.7);
            font-weight: 600;
        }
        
        .data-table tr:hover {
            background-color: rgba(13, 32, 95, 0.02);
        }
        
        .status-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
        }
        
        .status-badge.pending {
            background-color: rgba(255, 193, 7, 0.1);
            color: #FFC107;
        }
        
        .status-badge.confirmed {
            background-color: rgba(76, 175, 80, 0.1);
            color: #4CAF50;
        }
        
        .status-badge.cancelled {
            background-color: rgba(244, 67, 54, 0.1);
            color: #F44336;
        }
        
        .action-btn {
            padding: 6px 12px;
            border-radius: 5px;
            border: none;
            cursor: pointer;
            font-size: 0.85rem;
            margin-right: 5px;
            transition: all 0.3s ease;
        }
        
        .action-btn.view {
            background-color: rgba(13, 32, 95, 0.1);
            color: rgb(13, 32, 95);
        }
        
        .action-btn.edit {
            background-color: rgba(255, 127, 80, 0.1);
            color: coral;
        }
        
        .action-btn.delete {
            background-color: rgba(244, 67, 54, 0.1);
            color: #F44336;
        }
        
        .action-btn:hover {
            transform: translateY(-2px);
        }
        
        @media (max-width: 992px) {
            .sidebar {
                width: 200px;
            }
            
            .main-content {
                margin-left: 200px;
            }
        }
        
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .data-table {
                display: block;
                overflow-x: auto;
            }
        }
    </style>
</head>
<body>
    <header class="header">
        <nav class="navbar">
            <a href="index.php" class="logo">Festive</a>
            <ul class="menu">
                <li class="item"><a href="index.php" class="link">Home</a></li>
                <li class="item"><a href="event.php" class="link">Events</a></li>
                <li class="item"><a href="about.php" class="link">About</a></li>
                <li class="item"><a href="gallery.php" class="link">Gallery</a></li>
                <li class="item"><a href="contact.php" class="link">Contact</a></li>
            </ul>
            <a href="AdminDashboard.php" class="btn book-btn btn-primary">Admin Dashboard</a>
            <div class="media-menu">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </div>
        </nav>
    </header>

    <div class="dashboard-container">
        <aside class="sidebar">
            <ul class="sidebar-menu">
                <li><a href="#" class="active"><i class="fa-solid fa-home"></i> Dashboard</a></li>
                <li><a href="#"><i class="fa-solid fa-calendar-check"></i> Events</a></li>
                <li><a href="#"><i class="fa-solid fa-users"></i> Users</a></li>
                <li><a href="#"><i class="fa-solid fa-building"></i> Venues</a></li>
                <li><a href="#"><i class="fa-solid fa-truck"></i> Vendors</a></li>
                <li><a href="#"><i class="fa-solid fa-chart-line"></i> Reports</a></li>
                <li><a href="#"><i class="fa-solid fa-cog"></i> Settings</a></li>
                <li><a href="index.php"><i class="fa-solid fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </aside>

        <main class="main-content">
            <div class="dashboard-header">
                <h1>Admin Dashboard</h1>
                <div class="user-info">
                    <span>Welcome, Admin</span>
                    <div class="user-avatar">A</div>
                </div>
            </div>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon blue">
                        <i class="fa-solid fa-calendar-check"></i>
                    </div>
                    <div class="stat-info">
                        <h3>156</h3>
                        <p>Total Events</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon coral">
                        <i class="fa-solid fa-users"></i>
                    </div>
                    <div class="stat-info">
                        <h3>1,245</h3>
                        <p>Total Users</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon green">
                        <i class="fa-solid fa-check-circle"></i>
                    </div>
                    <div class="stat-info">
                        <h3>89</h3>
                        <p>Confirmed Bookings</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon purple">
                        <i class="fa-solid fa-dollar-sign"></i>
                    </div>
                    <div class="stat-info">
                        <h3>$52K</h3>
                        <p>Revenue</p>
                    </div>
                </div>
            </div>

            <div class="dashboard-section">
                <div class="section-header">
                    <h2>Recent Event Bookings</h2>
                    <a href="#" class="btn btn-primary" style="padding: 8px 20px; font-size: 0.9rem;">View All</a>
                </div>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Event ID</th>
                            <th>Client Name</th>
                            <th>Event Type</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>#EVT001</td>
                            <td>John Smith</td>
                            <td>Wedding</td>
                            <td>2026-06-15</td>
                            <td><span class="status-badge confirmed">Confirmed</span></td>
                            <td>
                                <button class="action-btn view"><i class="fa-solid fa-eye"></i></button>
                                <button class="action-btn edit"><i class="fa-solid fa-edit"></i></button>
                                <button class="action-btn delete"><i class="fa-solid fa-trash"></i></button>
                            </td>
                        </tr>
                        <tr>
                            <td>#EVT002</td>
                            <td>Sarah Johnson</td>
                            <td>Corporate Event</td>
                            <td>2026-07-20</td>
                            <td><span class="status-badge pending">Pending</span></td>
                            <td>
                                <button class="action-btn view"><i class="fa-solid fa-eye"></i></button>
                                <button class="action-btn edit"><i class="fa-solid fa-edit"></i></button>
                                <button class="action-btn delete"><i class="fa-solid fa-trash"></i></button>
                            </td>
                        </tr>
                        <tr>
                            <td>#EVT003</td>
                            <td>Michael Brown</td>
                            <td>Concert</td>
                            <td>2026-08-10</td>
                            <td><span class="status-badge confirmed">Confirmed</span></td>
                            <td>
                                <button class="action-btn view"><i class="fa-solid fa-eye"></i></button>
                                <button class="action-btn edit"><i class="fa-solid fa-edit"></i></button>
                                <button class="action-btn delete"><i class="fa-solid fa-trash"></i></button>
                            </td>
                        </tr>
                        <tr>
                            <td>#EVT004</td>
                            <td>Emily Davis</td>
                            <td>Exhibition</td>
                            <td>2026-09-05</td>
                            <td><span class="status-badge cancelled">Cancelled</span></td>
                            <td>
                                <button class="action-btn view"><i class="fa-solid fa-eye"></i></button>
                                <button class="action-btn edit"><i class="fa-solid fa-edit"></i></button>
                                <button class="action-btn delete"><i class="fa-solid fa-trash"></i></button>
                            </td>
                        </tr>
                        <tr>
                            <td>#EVT005</td>
                            <td>David Wilson</td>
                            <td>Wedding</td>
                            <td>2026-10-12</td>
                            <td><span class="status-badge pending">Pending</span></td>
                            <td>
                                <button class="action-btn view"><i class="fa-solid fa-eye"></i></button>
                                <button class="action-btn edit"><i class="fa-solid fa-edit"></i></button>
                                <button class="action-btn delete"><i class="fa-solid fa-trash"></i></button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="dashboard-section">
                <div class="section-header">
                    <h2>Quick Actions</h2>
                </div>
                <div style="display: flex; gap: 15px; flex-wrap: wrap;">
                    <a href="#" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add New Event</a>
                    <a href="#" class="btn btn-secondary" style="border-color: rgb(13, 32, 95); color: rgb(13, 32, 95);"><i class="fa-solid fa-user-plus"></i> Add User</a>
                    <a href="#" class="btn btn-secondary" style="border-color: rgb(13, 32, 95); color: rgb(13, 32, 95);"><i class="fa-solid fa-file-export"></i> Export Report</a>
                </div>
            </div>
        </main>
    </div>

    <script src="index.js"></script>
</body>
</php>