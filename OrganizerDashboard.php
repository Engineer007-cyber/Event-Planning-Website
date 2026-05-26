<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="index.css">
    <link rel="stylesheet" href="fonts/css/all.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <title>Organizer Dashboard - Festive</title>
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
        
        .status-badge.active {
            background-color: rgba(76, 175, 80, 0.1);
            color: #4CAF50;
        }
        
        .status-badge.completed {
            background-color: rgba(13, 32, 95, 0.1);
            color: rgb(13, 32, 95);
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
                <li><a href="#"><i class="fa-solid fa-calendar-alt"></i> Managed Events</a></li>
                <li><a href="#"><i class="fa-solid fa-tasks"></i> Tasks</a></li>
                <li><a href="#"><i class="fa-solid fa-users-viewfinder"></i> Attendees</a></li>
                <li><a href="#"><i class="fa-solid fa-bullhorn"></i> Marketing</a></li>
                <li><a href="#"><i class="fa-solid fa-comment-dots"></i> Feedback</a></li>
                <li><a href="index.php"><i class="fa-solid fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </aside>

        <main class="main-content">
            <div class="dashboard-header">
                <h1>Organizer Dashboard</h1>
                <div class="user-info">
                    <span>Welcome, <?php echo isset($_SESSION['Full_Name']) ? htmlspecialchars($_SESSION['Full_Name']) : 'Organizer'; ?></span>
                    <div class="user-avatar"><?php echo isset($_SESSION['Full_Name']) ? strtoupper(substr($_SESSION['Full_Name'], 0, 1)) : 'O'; ?></div>
                </div>
            </div>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon blue">
                        <i class="fa-solid fa-calendar-day"></i>
                    </div>
                    <div class="stat-info">
                        <h3>12</h3>
                        <p>Active Events</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon coral">
                        <i class="fa-solid fa-user-group"></i>
                    </div>
                    <div class="stat-info">
                        <h3>580</h3>
                        <p>Total Attendees</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon green">
                        <i class="fa-solid fa-clipboard-check"></i>
                    </div>
                    <div class="stat-info">
                        <h3>85%</h3>
                        <p>Completion Rate</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon purple">
                        <i class="fa-solid fa-star"></i>
                    </div>
                    <div class="stat-info">
                        <h3>4.8</h3>
                        <p>Avg Rating</p>
                    </div>
                </div>
            </div>

            <div class="dashboard-section">
                <div class="section-header">
                    <h2>Events Under Management</h2>
                    <a href="#" class="btn btn-primary" style="padding: 8px 20px; font-size: 0.9rem;">Add New Event</a>
                </div>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Ref ID</th>
                            <th>Event Title</th>
                            <th>Venue</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>#ORG001</td>
                            <td>Tech Summit 2026</td>
                            <td>Grand Hall</td>
                            <td>2026-06-10</td>
                            <td><span class="status-badge active">Active</span></td>
                            <td>
                                <button class="action-btn view"><i class="fa-solid fa-eye"></i></button>
                                <button class="action-btn edit"><i class="fa-solid fa-edit"></i></button>
                            </td>
                        </tr>
                        <tr>
                            <td>#ORG002</td>
                            <td>Music Festival</td>
                            <td>City Park</td>
                            <td>2026-07-15</td>
                            <td><span class="status-badge pending">Pending</span></td>
                            <td>
                                <button class="action-btn view"><i class="fa-solid fa-eye"></i></button>
                                <button class="action-btn edit"><i class="fa-solid fa-edit"></i></button>
                            </td>
                        </tr>
                        <tr>
                            <td>#ORG003</td>
                            <td>Fashion Week</td>
                            <td>Expo Center</td>
                            <td>2026-05-25</td>
                            <td><span class="status-badge completed">Completed</span></td>
                            <td>
                                <button class="action-btn view"><i class="fa-solid fa-eye"></i></button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="dashboard-section">
                <div class="section-header">
                    <h2>Active Planning Tasks</h2>
                </div>
                <div style="display: flex; flex-direction: column; gap: 10px;">
                    <div style="display: flex; justify-content: space-between; padding: 10px; background: rgba(13, 32, 95, 0.05); border-radius: 5px;">
                        <span>Finalize Venue Contact - Tech Summit</span>
                        <span style="color: coral;">High Priority</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; padding: 10px; background: rgba(13, 32, 95, 0.05); border-radius: 5px;">
                        <span>Confirm Vendor Catering - Music Festival</span>
                        <span style="color: #4CAF50;">Due Tomorrow</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; padding: 10px; background: rgba(13, 32, 95, 0.05); border-radius: 5px;">
                        <span>Send Invitations - Fashion Week Review</span>
                        <span style="color: gray;">Regular</span>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="index.js"></script>
</body>
</html>
