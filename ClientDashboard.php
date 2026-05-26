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
    <title>Client Dashboard - Festive</title>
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
        
        .notification-item {
            display: flex;
            align-items: flex-start;
            gap: 15px;
            padding: 15px;
            border-bottom: 1px solid #eee;
        }
        
        .notification-item:last-child {
            border-bottom: none;
        }
        
        .notification-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        
        .notification-icon.info {
            background-color: rgba(13, 32, 95, 0.1);
            color: rgb(13, 32, 95);
        }
        
        .notification-icon.success {
            background-color: rgba(76, 175, 80, 0.1);
            color: #4CAF50;
        }
        
        .notification-icon.warning {
            background-color: rgba(255, 193, 7, 0.1);
            color: #FFC107;
        }
        
        .notification-content h4 {
            font-size: 1rem;
            margin-bottom: 5px;
            color: rgba(13, 32, 95, 0.7);
        }
        
        .notification-content p {
            font-size: 0.9rem;
            color: gray;
            margin-bottom: 5px;
        }
        
        .notification-time {
            font-size: 0.8rem;
            color: #999;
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
            <a href="Booking.php" class="btn book-btn btn-primary">Book Event</a>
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
                <li><a href="#"><i class="fa-solid fa-calendar-check"></i> My Events</a></li>
                <li><a href="#"><i class="fa-solid fa-plus-circle"></i> Book Event</a></li>
                <li><a href="#"><i class="fa-solid fa-bell"></i> Notifications</a></li>
                <li><a href="#"><i class="fa-solid fa-file-invoice"></i> Invoices</a></li>
                <li><a href="#"><i class="fa-solid fa-user-cog"></i> Profile Settings</a></li>
                <li><a href="index.php"><i class="fa-solid fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </aside>

        <main class="main-content">
            <div class="dashboard-header">
                <h1>Client Dashboard</h1>
                <div class="user-info">
                    <span>Welcome, <?php echo isset($_SESSION['Full_Name']) ? htmlspecialchars($_SESSION['Full_Name']) : 'Guest'; ?></span>
                    <div class="user-avatar"><?php echo isset($_SESSION['Full_Name']) ? strtoupper(substr($_SESSION['Full_Name'], 0, 1)) : 'G'; ?></div>
                </div>
            </div>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon blue">
                        <i class="fa-solid fa-calendar-check"></i>
                    </div>
                    <div class="stat-info">
                        <h3>3</h3>
                        <p>My Events</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon coral">
                        <i class="fa-solid fa-clock"></i>
                    </div>
                    <div class="stat-info">
                        <h3>1</h3>
                        <p>Pending</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon green">
                        <i class="fa-solid fa-check-circle"></i>
                    </div>
                    <div class="stat-info">
                        <h3>2</h3>
                        <p>Confirmed</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon purple">
                        <i class="fa-solid fa-dollar-sign"></i>
                    </div>
                    <div class="stat-info">
                        <h3>$4,500</h3>
                        <p>Total Spent</p>
                    </div>
                </div>
            </div>

            <div class="dashboard-section">
                <div class="section-header">
                    <h2>My Booked Events</h2>
                    <a href="registration.php" class="btn btn-primary" style="padding: 8px 20px; font-size: 0.9rem;">Book New Event</a>
                </div>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Event ID</th>
                            <th>Event Type</th>
                            <th>Date</th>
                            <th>Venue</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>#EVT001</td>
                            <td>Wedding</td>
                            <td>2026-06-15</td>
                            <td>Grand Ballroom</td>
                            <td><span class="status-badge confirmed">Confirmed</span></td>
                            <td>
                                <button class="action-btn view"><i class="fa-solid fa-eye"></i></button>
                                <button class="action-btn edit"><i class="fa-solid fa-edit"></i></button>
                            </td>
                        </tr>
                        <tr>
                            <td>#EVT006</td>
                            <td>Birthday Party</td>
                            <td>2026-07-25</td>
                            <td>Rooftop Garden</td>
                            <td><span class="status-badge pending">Pending</span></td>
                            <td>
                                <button class="action-btn view"><i class="fa-solid fa-eye"></i></button>
                                <button class="action-btn edit"><i class="fa-solid fa-edit"></i></button>
                            </td>
                        </tr>
                        <tr>
                            <td>#EVT008</td>
                            <td>Corporate Event</td>
                            <td>2026-05-20</td>
                            <td>Conference Center</td>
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
                    <h2>Recent Notifications</h2>
                </div>
                <div class="notifications-list">
                    <div class="notification-item">
                        <div class="notification-icon success">
                            <i class="fa-solid fa-check"></i>
                        </div>
                        <div class="notification-content">
                            <h4>Event Confirmed</h4>
                            <p>Your wedding event on June 15, 2026 has been confirmed.</p>
                            <span class="notification-time">2 hours ago</span>
                        </div>
                    </div>
                    <div class="notification-item">
                        <div class="notification-icon info">
                            <i class="fa-solid fa-info-circle"></i>
                        </div>
                        <div class="notification-content">
                            <h4>Payment Reminder</h4>
                            <p>Reminder: Final payment for your birthday party is due in 5 days.</p>
                            <span class="notification-time">1 day ago</span>
                        </div>
                    </div>
                    <div class="notification-item">
                        <div class="notification-icon warning">
                            <i class="fa-solid fa-exclamation-triangle"></i>
                        </div>
                        <div class="notification-content">
                            <h4>Venue Update</h4>
                            <p>Your booked venue has been updated with new amenities.</p>
                            <span class="notification-time">3 days ago</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="dashboard-section">
                <div class="section-header">
                    <h2>Quick Actions</h2>
                </div>
                <div style="display: flex; gap: 15px; flex-wrap: wrap;">
                    <a href="registration.php" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Book New Event</a>
                    <a href="#" class="btn btn-secondary" style="border-color: rgb(13, 32, 95); color: rgb(13, 32, 95);"><i class="fa-solid fa-user-cog"></i> Update Profile</a>
                    <a href="contact.php" class="btn btn-secondary" style="border-color: rgb(13, 32, 95); color: rgb(13, 32, 95);"><i class="fa-solid fa-headset"></i> Contact Support</a>
                </div>
            </div>
        </main>
    </div>

    <script src="index.js"></script>
</body>
</html>