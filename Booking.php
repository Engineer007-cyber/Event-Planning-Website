<?php 
include 'config.php'; 

$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = isset($_SESSION['User_Id']) ? $_SESSION['User_Id'] : 1;
    
    $eventType      = $_POST['eventType'];
    $eventDate      = $_POST['eventDate'];
    $eventTime      = $_POST['eventTime'];
    $guestCount     = $_POST['guestCount'];
    $budget         = $_POST['budget'];
    $location       = $_POST['location'];
    $specialRequests = $_POST['specialRequests'];
    
    // -----------------------------------------------------------------
    // Step 1: Try to find a matching Event_Id by keyword in Title
    // -----------------------------------------------------------------
    $event_id = null;
    $eventTypeKeywords = [
        'corporate'  => 'corporate',
        'wedding'    => 'wedding',
        'exhibition' => 'exhibition',
        'concert'    => 'concert',
        'birthday'   => 'birthday',
        'other'      => null
    ];
    $keyword = $eventTypeKeywords[$eventType] ?? null;

    if ($keyword !== null) {
        $ev_stmt = $conn->prepare("SELECT Event_Id FROM event WHERE LOWER(Title) LIKE ? LIMIT 1");
        $like_keyword = '%' . strtolower($keyword) . '%';
        $ev_stmt->bind_param("s", $like_keyword);
        $ev_stmt->execute();
        $ev_stmt->bind_result($event_id);
        $ev_stmt->fetch();
        $ev_stmt->close();
    }

    // -----------------------------------------------------------------
    // Step 2: Fallback – grab the first available Event_Id
    // -----------------------------------------------------------------
    if (!$event_id) {
        $fb_res = $conn->query("SELECT Event_Id FROM event ORDER BY Event_Id LIMIT 1");
        if ($fb_res && $fb_row = $fb_res->fetch_row()) {
            $event_id = $fb_row[0];
        }
    }

    // -----------------------------------------------------------------
    // Step 3: If still no event found, send a direct notification to
    //         all admins and skip the booking table INSERT entirely.
    //         The admin sees the request in their dashboard notifications.
    // -----------------------------------------------------------------
    if (!$event_id) {
        $admin_query = $conn->query("SELECT User_Id FROM users WHERE Role='admin'");
        if ($admin_query && $admin_query->num_rows > 0) {
            // Manual Notification_id generation (no AUTO_INCREMENT)
            $nid_res  = $conn->query("SELECT MAX(Notification_id) FROM notification");
            $nid_row  = $nid_res->fetch_row();
            $next_nid = ($nid_row[0] === null) ? 1 : $nid_row[0] + 1;

            $notif_stmt  = $conn->prepare("INSERT INTO notification (Notification_id, User_Id, Title, Message) VALUES (?, ?, ?, ?)");
            $notif_title = "New Booking Request (Pending Event Setup)";
            $notif_msg   = "A new $eventType booking request was submitted by user #$user_id "
                         . "for $guestCount guest(s). No event record matched — please review and process manually.";

            while ($admin = $admin_query->fetch_assoc()) {
                $admin_id = $admin['User_Id'];
                $notif_stmt->bind_param("iiss", $next_nid, $admin_id, $notif_title, $notif_msg);
                $notif_stmt->execute();
                $next_nid++;
            }
            $notif_stmt->close();

            $message     = "Booking request submitted successfully! Our team will contact you shortly.";
            $messageType = "success";
        } else {
            $message     = "Could not process booking. Please contact us directly.";
            $messageType = "error";
        }
    }

    // -----------------------------------------------------------------
    // Step 4: If a valid event_id was found, insert a full booking row
    // -----------------------------------------------------------------
    $total_amount = $guestCount * 50;

    if ($event_id) {
        // Manual BookingID generation (no AUTO_INCREMENT)
        $res     = $conn->query("SELECT MAX(BookingID) FROM booking");
        $row     = $res->fetch_row();
        $next_id = ($row[0] === null) ? 1 : $row[0] + 1;

        $stmt = $conn->prepare(
            "INSERT INTO booking (BookingID, User_Id, Event_Id, Number_of_Tickets, Total_Amount, Booking_Status) 
             VALUES (?, ?, ?, ?, ?, 'pending')"
        );
        $stmt->bind_param("iiiid", $next_id, $user_id, $event_id, $guestCount, $total_amount);

        if ($stmt->execute()) {
            $booking_id = $next_id;
            $message    = "Booking request submitted successfully!";
            $messageType = "success";

            // Notify all admins
            $admin_query = $conn->query("SELECT User_Id FROM users WHERE Role='admin'");
            if ($admin_query) {
                // Manual Notification_id generation (no AUTO_INCREMENT)
                $nid_res  = $conn->query("SELECT MAX(Notification_id) FROM notification");
                $nid_row  = $nid_res->fetch_row();
                $next_nid = ($nid_row[0] === null) ? 1 : $nid_row[0] + 1;

                $notif_stmt  = $conn->prepare("INSERT INTO notification (Notification_id, User_Id, Title, Message) VALUES (?, ?, ?, ?)");
                $notif_title = "New Booking Request";
                $notif_msg   = "A new $eventType booking request (#$booking_id) has been submitted.";

                while ($admin = $admin_query->fetch_assoc()) {
                    $admin_id = $admin['User_Id'];
                    $notif_stmt->bind_param("iiss", $next_nid, $admin_id, $notif_title, $notif_msg);
                    $notif_stmt->execute();
                    $next_nid++;
                }
                $notif_stmt->close();
            }
        } else {
            $message     = "Error saving booking: " . $stmt->error;
            $messageType = "error";
        }
        $stmt->close();
    } else {
        // This path should now be virtually unreachable
        $message     = "Could not process booking. Please try again or contact support.";
        $messageType = "error";
    }
}
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="index.css">
    <link rel="stylesheet" href="fonts/css/all.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <title>Book Your Event - Festive</title>
    <style>
        .booking-section {
            padding: 100px 0;
            background-color: #f8fafc;
            position: relative;
            overflow: hidden;
        }

        .booking-section::before {
            content: '';
            position: absolute;
            top: -100px;
            right: -100px;
            width: 300px;
            height: 300px;
            background: rgba(255, 127, 80, 0.05);
            border-radius: 50%;
            z-index: 0;
        }

        .booking-container {
            display: grid;
            grid-template-columns: 1.8fr 1fr;
            gap: 40px;
            align-items: start;
            position: relative;
            z-index: 1;
        }

        .booking-form-wrapper {
            background: white;
            padding: 60px;
            border-radius: 20px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.04);
            border: 1px solid rgba(0, 0, 0, 0.02);
        }

        .booking-form-wrapper h3 {
            font-size: 2.2rem;
            margin-bottom: 10px;
            color: #1e1b4b;
            font-weight: 700;
        }

        .form-subtitle {
            color: #64748b;
            margin-bottom: 40px;
            font-size: 1.1rem;
        }

        .booking-form {
            display: flex;
            flex-direction: column;
            gap: 25px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group label {
            margin-bottom: 10px;
            font-weight: 600;
            color: #1e1b4b;
            font-size: 0.95rem;
        }

        .booking-form input,
        .booking-form select,
        .booking-form textarea {
            width: 100%;
            padding: 16px 20px;
            border-radius: 12px;
            border: 2px solid #f1f5f9;
            background-color: #f8fafc;
            font-family: inherit;
            font-size: 1rem;
            color: #1e1b4b;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .booking-form input::placeholder {
            color: #94a3b8;
        }

        .booking-form input:focus,
        .booking-form select:focus,
        .booking-form textarea:focus {
            outline: none;
            border-color: coral;
            background-color: white;
            box-shadow: 0 0 0 4px rgba(255, 127, 80, 0.1);
            transform: translateY(-2px);
        }

        .booking-form select {
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%23475569'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 15px center;
            background-size: 20px;
        }

        .checkbox-group {
            margin: 10px 0;
        }

        .checkbox-label {
            display: flex;
            align-items: center;
            cursor: pointer;
            font-size: 0.95rem;
            color: #475569;
        }

        .checkbox-label input[type=checkbox] {
            width: 20px;
            height: 20px;
            margin-right: 12px;
            border-radius: 6px;
            border: 2px solid #e2e8f0;
            cursor: pointer;
            accent-color: coral;
        }

        .submit-btn {
            width: 100%;
            padding: 18px 30px;
            font-size: 1.1rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: all 0.3s ease;
        }

        .submit-btn i {
            transition: transform 0.3s ease;
        }

        .submit-btn:hover i {
            transform: translateX(5px);
        }

        .booking-info {
            background: #1e1b4b;
            padding: 50px 40px;
            border-radius: 20px;
            color: white;
            box-shadow: 0 20px 40px rgba(13, 32, 95, 0.2);
        }

        .booking-info h3 {
            font-size: 1.8rem;
            margin-bottom: 35px;
            color: white;
            font-weight: 700;
            position: relative;
            padding-bottom: 15px;
        }

        .booking-info h3::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 4px;
            background: coral;
            border-radius: 2px;
        }

        .info-item {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
            align-items: flex-start;
        }

        .info-item i {
            background: rgba(255, 127, 80, 0.1);
            color: coral;
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            font-size: 1.2rem;
            flex-shrink: 0;
        }

        .info-item h4 {
            font-size: 1.2rem;
            margin-bottom: 8px;
            color: white;
            font-weight: 600;
        }

        .info-item p {
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.95rem;
            line-height: 1.5;
        }

        .contact-box {
            margin-top: 40px;
            padding-top: 35px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .contact-box h4 {
            font-size: 1.2rem;
            margin-bottom: 20px;
            color: white;
        }

        .contact-box p {
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 15px;
            font-size: 1rem;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .contact-box i {
            color: coral;
            font-size: 1.1rem;
            width: auto;
        }

        @media (max-width: 1200px) {
            .booking-container {
                gap: 30px;
            }
            .booking-form-wrapper {
                padding: 40px;
            }
        }

        @media (max-width: 992px) {
            .booking-container {
                grid-template-columns: 1fr;
            }
            .booking-info {
                order: -1;
            }
        }

        @media (max-width: 768px) {
            .booking-form-wrapper {
                padding: 35px 25px;
            }
            .form-row {
                grid-template-columns: 1fr;
                gap: 20px;
            }
        }
    </style>
</head>
<body>
    
    <header class="header">
        <nav class="navbar">
            <a href="index.php" class="logo"> Festive</a>
            <ul class="menu">
                <li class="item"><a href="index.php" class="link">Home</a></li>
                <li class="item"><a href="event.php" class="link">Events</a></li>
                <li class="item"><a href="about.php" class="link">About</a></li>
                <li class="item"><a href="gallery.php" class="link">Gallery</a></li>
                <li class="item"><a href="contact.php" class="link">Contact</a></li>
            </ul>
            <a href="ClientDashboard.php" class="btn book-btn btn-primary">My Dashboard</a>
            <div class="media-menu">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </div>
        </nav>
    </header>

    <section class="page-header">
        <div class="container">
            <h1>Book Your Event</h1>
            <p>Fill out the form below and let us create your perfect event</p>
        </div>
    </section>

    <section class="booking-section">
        <div class="container">
            <div class="booking-container">
                <div class="booking-form-wrapper">
                    <h3>Event Booking Form</h3>
                    <p class="form-subtitle">Tell us about your event and we'll make it unforgettable</p>
                    
                    <?php if ($message): ?>
                        <div style="padding: 15px; margin-bottom: 20px; border-radius: 8px; background: <?php echo $messageType == 'success' ? '#dcfce7' : '#fee2e2'; ?>; color: <?php echo $messageType == 'success' ? '#166534' : '#991b1b'; ?>;">
                            <?php echo $message; ?>
                        </div>
                    <?php endif; ?>
                    
                    <form class="booking-form" action="Booking.php" method="POST">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="firstName">First Name</label>
                                <input type="text" id="firstName" name="firstName" required placeholder="Enter your first name">
                            </div>
                            <div class="form-group">
                                <label for="lastName">Last Name</label>
                                <input type="text" id="lastName" name="lastName" required placeholder="Enter your last name">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="email">Email Address</label>
                                <input type="email" id="email" name="email" required placeholder="Enter your email">
                            </div>
                            <div class="form-group">
                                <label for="phone">Phone Number</label>
                                <input type="tel" id="phone" name="phone" required placeholder="Enter your phone number">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="eventType">Event Type</label>
                            <select id="eventType" name="eventType" required>
                                <option value="">Select event type</option>
                                <option value="corporate">Corporate Event</option>
                                <option value="wedding">Wedding</option>
                                <option value="exhibition">Exhibition</option>
                                <option value="concert">Concert & Entertainment</option>
                                <option value="birthday">Birthday Party</option>
                                <option value="other">Other</option>
                            </select>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="eventDate">Event Date</label>
                                <input type="date" id="eventDate" name="eventDate" required>
                            </div>
                            <div class="form-group">
                                <label for="eventTime">Event Time</label>
                                <input type="time" id="eventTime" name="eventTime" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="guestCount">Expected Guests</label>
                                <input type="number" id="guestCount" name="guestCount" min="1" required placeholder="Number of guests">
                            </div>
                            <div class="form-group">
                                <label for="budget">Estimated Budget</label>
                                <input type="text" id="budget" name="budget" placeholder="Your budget range">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="location">Event Location</label>
                            <input type="text" id="location" name="location" placeholder="Venue or location preference">
                        </div>

                        <div class="form-group">
                            <label for="specialRequests">Special Requirements</label>
                            <textarea id="specialRequests" name="specialRequests" rows="4" placeholder="Tell us about any special requests, themes, or preferences"></textarea>
                        </div>

                        <div class="form-group checkbox-group">
                            <label class="checkbox-label">
                                <input type="checkbox" name="terms" required>
                                <span>I agree to the terms and conditions</span>
                            </label>
                        </div>

                        <button type="submit" class="btn btn-primary submit-btn">Submit Booking Request <i class="fa-solid fa-arrow-right"></i></button>
                    </form>
                </div>

                <div class="booking-info">
                    <h3>Why Book With Us?</h3>
                    <div class="info-item">
                        <i class="fa-solid fa-calendar-check"></i>
                        <div>
                            <h4>Expert Planning</h4>
                            <p>15+ years of experience in creating memorable events</p>
                        </div>
                    </div>
                    <div class="info-item">
                        <i class="fa-solid fa-magic-wand-sparkles"></i>
                        <div>
                            <h4>Personalized Service</h4>
                            <p>Tailored solutions to match your unique vision</p>
                        </div>
                    </div>
                    <div class="info-item">
                        <i class="fa-solid fa-handshake"></i>
                        <div>
                            <h4>Trusted Partners</h4>
                            <p>Access to 100+ verified vendors and service providers</p>
                        </div>
                    </div>
                    <div class="info-item">
                        <i class="fa-solid fa-headset"></i>
                        <div>
                            <h4>24/7 Support</h4>
                            <p>Dedicated support team available around the clock</p>
                        </div>
                    </div>
                    
                    <div class="contact-box">
                        <h4>Need Help?</h4>
                        <p><i class="fa-solid fa-phone"></i> +1 234 567 8900</p>
                        <p><i class="fa-solid fa-envelope"></i> festive@gmail.com</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="footer">
        <div class="container footer-container">
            <div class="footer-col">
                <h3>Festive</h3>
                <p>Creating unforgettable experiences through exceptional event management and planning services.</p>
                <div class="social-icons">
                    <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#"><i class="fa-brands fa-twitter"></i></a>
                    <a href="#"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#"><i class="fa-brands fa-linkedin-in"></i></a>
                </div>
            </div>
            <div class="footer-col">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="event.php">Events</a></li>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="gallery.php">Gallery</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Services</h4>
                <ul>
                    <li><a href="event.php#corporate-events">Corporate Events</a></li>
                    <li><a href="event.php#wedding-celebrations">Weddings</a></li>
                    <li><a href="event.php#exhibitions-shows">Exhibitions</a></li>
                    <li><a href="event.php#concerts-entertainment">Concerts</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Contact Us</h4>
                <ul>
                    <li><i class="fa-solid fa-map-marker-alt"></i> 123 Festive Street, City, Country</li>
                    <li><i class="fa-solid fa-phone"></i> +1 234 567 8900</li>
                    <li><i class="fa-solid fa-envelope"></i> festive@gmail.com</li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="container bottom-container">
                <p>© 2026 Festive. All rights reserved.</p>
                <div class="footer-legal">
                    <a href="#">Terms & Conditions</a>
                    <a href="#">Refund Policy</a>
                </div>
            </div>
        </div>
    </footer>
    <script src="index.js"></script>
</body>
</html>