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
    <title>Book Your Event - Festive</title>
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
            <a href="Booking.php" class="btn book-btn btn-primary">Book Event</a>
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
                    
                    <form class="booking-form" action="Booking.php" method="POST">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="firstName">First Name *</label>
                                <input type="text" id="firstName" name="firstName" required placeholder="Enter your first name">
                            </div>
                            <div class="form-group">
                                <label for="lastName">Last Name *</label>
                                <input type="text" id="lastName" name="lastName" required placeholder="Enter your last name">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="email">Email Address *</label>
                                <input type="email" id="email" name="email" required placeholder="Enter your email">
                            </div>
                            <div class="form-group">
                                <label for="phone">Phone Number *</label>
                                <input type="tel" id="phone" name="phone" required placeholder="Enter your phone number">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="eventType">Event Type *</label>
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
                                <label for="eventDate">Event Date *</label>
                                <input type="date" id="eventDate" name="eventDate" required>
                            </div>
                            <div class="form-group">
                                <label for="eventTime">Event Time *</label>
                                <input type="time" id="eventTime" name="eventTime" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="guestCount">Expected Guests *</label>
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
                        <i class="fa-solid fa-check-circle"></i>
                        <div>
                            <h4>Expert Planning</h4>
                            <p>15+ years of experience in creating memorable events</p>
                        </div>
                    </div>
                    <div class="info-item">
                        <i class="fa-solid fa-check-circle"></i>
                        <div>
                            <h4>Personalized Service</h4>
                            <p>Tailored solutions to match your unique vision</p>
                        </div>
                    </div>
                    <div class="info-item">
                        <i class="fa-solid fa-check-circle"></i>
                        <div>
                            <h4>Trusted Partners</h4>
                            <p>Access to 100+ verified vendors and service providers</p>
                        </div>
                    </div>
                    <div class="info-item">
                        <i class="fa-solid fa-check-circle"></i>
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