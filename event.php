<!DOCTYPE php>
<php lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Events - EventMaster</title>
    <link rel="stylesheet" href="index.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>

    <header class="header">
             <nav class="navbar">
                <a href="index.php class="logo">Festive</a>
                <ul class="menu">
                    <li class="item"><a href="index.php" class="link">Home</a></li>
                    <li class="item"><a href="event.php" class="link active">Events</a></li>
                    <li class="item"><a href="about.php" class="link">About</a></li>
                    <li class="item"><a href="gallery.php" class="link">Gallery</a></li>
                    <li class="item"><a href="contact.php" class="link">Contact</a></li>
                </ul>
                <a href="registration.php" class="btn book-btn btn-primary">Book Event</a>
                <div class="media-menu">
                    <span class="bar"></span>
                    <span class="bar"></span>
                    <span class="bar"></span>
                </div>
            </nav>
    </header>

    <main>
        <section class="page-header">
            <div class="container">
                <h1>Our Events</h1>
                <p>From intimate gatherings to grand celebrations, we handle it all</p>
            </div>
        </section>

        <section id="event-types" class="event-types-section">
            <div class="container">
                <div class="event-grid">
                    <div class="event-card">
                        <img src="images/2.jpg" alt="Corporate Event">
                        <div class="event-card-content">
                            <h3>Corporate Events</h3>
                            <p>Professional conferences, seminars, and business gatherings that leave lasting impressions.</p>
                            <a href="#corporate-events" class="learn-more">Learn More <i class="fa-solid fa-arrow-right"></i></a>
                        </div>
                    </div>
                    <div class="event-card">
                        <img src="images/5.jpg" alt="Wedding">
                        <div class="event-card-content">
                            <h3>Weddings</h3>
                            <p>Elegant celebrations crafted to perfection, making your special day unforgettable.</p>
                            <a href="#wedding-celebrations" class="learn-more">Learn More <i class="fa-solid fa-arrow-right"></i></a>
                        </div>
                    </div>
                    <div class="event-card">
                        <img src="https://images.unsplash.com/photo-1511578314322-379afb476865?q=80&w=2069&auto=format&fit=crop" alt="Exhibition">
                        <div class="event-card-content">
                            <h3>Exhibitions</h3>
                            <p>Dynamic trade shows and exhibitions designed to showcase your brand effectively.</p>
                            <a href="#exhibitions-shows" class="learn-more">Learn More <i class="fa-solid fa-arrow-right"></i></a>
                        </div>
                    </div>
                    <div class="event-card">
                        <img src="https://images.unsplash.com/photo-1514525253161-7a46d19cd819?q=80&w=1974&auto=format&fit=crop" alt="Concert">
                        <div class="event-card-content">
                            <h3>Concerts & Entertainment</h3>
                            <p>Spectacular live performances with state-of-the-art production and management.</p>
                            <a href="#concerts-entertainment" class="learn-more">Learn More <i class="fa-solid fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="event-details" class="event-details-section">
             <div class="container">
                <div id="corporate-events" class="event-detail-item">
                    <div class="event-image">
                        <img src="images/2.jpg" alt="Corporate Events & Conferences">
                    </div>
                    <div class="event-info">
                        <h2>Corporate Events & Conferences</h2>
                        <p>Elevate your business gatherings with our professional corporate event management. We specialize in conferences, seminars, product launches, and team-building activities.</p>
                        <div class="event-specs">
                            <p><i class="fa-solid fa-users"></i> <strong>Capacity:</strong> 50-5000 attendees</p>
                            <p><i class="fa-solid fa-clock"></i> <strong>Duration:</strong> Half-day to multi-day events</p>
                        </div>
                        <h3>Key Features:</h3>
                        <ul>
                            <li>Strategic event planning and execution</li>
                            <li>Professional AV and technical support</li>
                            <li>Venue selection and management</li>
                            <li>Registration and attendee management</li>
                            <li>Catering and hospitality services</li>
                            <li>Post-event analytics and reporting</li>
                        </ul>
                        <!-- <a href="contact.php" class="btn btn-dark">Request Proposal</a> -->
                    </div>
                </div>

                <div id="wedding-celebrations" class="event-detail-item reverse">
                    <div class="event-image">
                        <img src="images/5.jpg" alt="Wedding Celebrations">
                    </div>
                    <div class="event-info">
                        <h2>Wedding Celebrations</h2>
                        <p>Create your dream wedding with our comprehensive wedding planning services. From intimate ceremonies to grand receptions, we handle every detail with care and precision.</p>
                        <div class="event-specs">
                            <p><i class="fa-solid fa-users"></i> <strong>Capacity:</strong> Intimate to 1000+ guests</p>
                            <p><i class="fa-solid fa-clock"></i> <strong>Duration:</strong> Single or multi-day celebrations</p>
                        </div>
                        <h3>Key Features:</h3>
                        <ul>
                            <li>Complete wedding planning and coordination</li>
                            <li>Venue decoration and floral arrangements</li>
                            <li>Catering and menu planning</li>
                            <li>Entertainment and music coordination</li>
                            <li>Photography and videography</li>
                            <li>Guest management and accommodation</li>
                        </ul>
                        <!-- <a href="contact.php" class="btn btn-dark">Request Proposal</a> -->
                    </div>
                </div>
                
                <div id="exhibitions-shows" class="event-detail-item">
                    <div class="event-image">
                        <img src="https://images.unsplash.com/photo-1511578314322-379afb476865?q=80&w=2069&auto=format&fit=crop" alt="Exhibitions & Trade Shows">
                    </div>
                    <div class="event-info">
                        <h2>Exhibitions & Trade Shows</h2>
                        <p>Showcase your brand effectively with our exhibition management services. We create engaging spaces that attract visitors and generate leads.</p>
                        <div class="event-specs">
                            <p><i class="fa-solid fa-users"></i> <strong>Capacity:</strong> Small booths to full pavilions</p>
                            <p><i class="fa-solid fa-clock"></i> <strong>Duration:</strong> 1-7 day exhibitions</p>
                        </div>
                        <h3>Key Features:</h3>
                        <ul>
                            <li>Booth design and construction</li>
                            <li>Exhibition logistics management</li>
                            <li>Lead capture systems</li>
                            <li>Staff training and coordination</li>
                            <li>Marketing and promotion</li>
                            <li>Post-event follow-up support</li>
                        </ul>
                        <!-- <a href="contact.php" class="btn btn-dark">Request Proposal</a> -->
                    </div>
                </div>

                <div id="concerts-entertainment" class="event-detail-item reverse">
                     <div class="event-image">
                        <img src="https://images.unsplash.com/photo-1514525253161-7a46d19cd819?q=80&w=1974&auto=format&fit=crop" alt="Concerts & Entertainment">
                    </div>
                    <div class="event-info">
                        <h2>Concerts & Entertainment</h2>
                        <p>From rock concerts to theatre productions, we provide complete management for spectacular live performances that captivate audiences.</p>
                        <div class="event-specs">
                            <p><i class="fa-solid fa-users"></i> <strong>Capacity:</strong> 100 - 10,000+ attendees</p>
                            <p><i class="fa-solid fa-clock"></i> <strong>Duration:</strong> Single evening events</p>
                        </div>
                        <h3>Key Features:</h3>
                        <ul>
                            <li>State-of-the-art sound and lighting</li>
                            <li>Artist booking and management</li>
                            <li>Ticket sales and management</li>
                            <li>Security and crowd control</li>
                            <li>Permits and licensing</li>
                        </ul>
                        <!-- <a href="contact.php" class="btn btn-dark">Request Proposal</a> -->
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer id="footer" class="footer">
        <div class="container footer-container">
            <div class="footer-col"><h3> Festive</h3><p>Creating unforgettable experiences through exceptional event management and planning services.</p><div class="social-icons"><a href="#"><i class="fa-brands fa-facebook-f"></i></a><a href="#"><i class="fa-brands fa-twitter"></i></a><a href="#"><i class="fa-brands fa-instagram"></i></a><a href="#"><i class="fa-brands fa-linkedin-in"></i></a></div></div>
            <div class="footer-col"><h4>Quick Links</h4><ul><li><a href="event.php">Events</a></li><li><a href="about.php">About Us</a></li><li><a href="gallery.html">Gallery</a></li><li><a href="contact.html">Contact</a></li></ul></div>
            <div class="footer-col"><h4>Services</h4><ul><li><a href="event.html#corporate-events">Corporate Events</a></li><li><a href="events.html#wedding-celebrations">Weddings</a></li><li><a href="events.html#exhibitions-shows">Exhibitions</a></li><li><a href="events.html#concerts-entertainment">Concerts</a></li></ul></div>
            <div class="footer-col"><h4>Contact Us</h4><ul><li><i class="fa-solid fa-map-marker-alt"></i> 123 Event Street, City, Country</li><li><i class="fa-solid fa-phone"></i> +1 234 567 8900</li><li><i class="fa-solid fa-envelope"></i> info@eventmaster.com</li></ul></div>
        </div>
        <div class="footer-bottom"><div class="container bottom-container"><p>© 2025 EventMaster. All rights reserved.</p><div class="footer-legal"><a href="#">Terms & Conditions</a><a href="#">Refund Policy</a></div></div></div>
    </footer>

    <script src="index.js"></script>
</body>
</html>