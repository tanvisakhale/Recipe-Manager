<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];
    
    $to = "info@recipemanager.com";
    $headers = "From: " . $email . "\r\n";
    $headers .= "Reply-To: " . $email . "\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion();
    
    mail($to, $subject, $message, $headers);
    
    // You might want to add proper error handling and success messages
    $success_message = "Thank you for your message! We will get back to you soon.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Recipe Manager</title>
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">
    <link rel="stylesheet" href="style.css">
    <!-- CSS styles remain the same as contact.html -->
    <style>
        /* Copy all the CSS from contact.html */
        .contact-section {
            padding: 80px 0;
            background-color: #f9f9f9;
        }
        /* ... (include all the CSS from contact.html) ... */
    </style>
</head>
<body>
    <!-- Header Section -->
    <header class="site-header">
        <div class="container">
            <div class="row">
                <div class="col-lg-2">
                    <div class="header-logo">
                        <a href="index.php">
                            <img src="logo.png" width="160" height="36" alt="Logo">
                        </a>
                    </div>
                </div>
                <div class="col-lg-10">
                    <div class="main-navigation">
                        <nav class="header-menu">
                            <ul class="menu food-nav-menu">
                                <li><a href="index.php">Home</a></li>
                                <li><a href="about.php">About</a></li>
                                <li><a href="menu.php">Menu</a></li>
                                <li><a href="gallery.php">Gallery</a></li>
                                <li><a href="blog.php">Blog</a></li>
                                <li><a href="contact.php">Contact</a></li>
                            </ul>
                        </nav>
                        <div class="header-right">
                            <div class="welcome-text">Welcome, Guest</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Contact Section -->
    <section class="contact-section">
        <div class="container">
            <div class="contact-content">
                <div class="contact-header">
                    <h1>Get in Touch</h1>
                    <p>Have questions or feedback? We'd love to hear from you!</p>
                    <?php if(isset($success_message)): ?>
                        <div class="alert alert-success"><?php echo $success_message; ?></div>
                    <?php endif; ?>
                </div>

                <div class="contact-grid">
                    <!-- Contact Information -->
                    <div class="contact-info">
                        <!-- Same info cards as contact.html -->
                        <div class="info-card">
                            <i class="uil uil-map-marker"></i>
                            <h3>Our Location</h3>
                            <p>123 Food Street, Culinary District<br>City, State 12345</p>
                        </div>
                        <div class="info-card">
                            <i class="uil uil-phone"></i>
                            <h3>Phone Number</h3>
                            <p>+1 (555) 123-4567<br>+1 (555) 987-6543</p>
                        </div>
                        <div class="info-card">
                            <i class="uil uil-envelope"></i>
                            <h3>Email Address</h3>
                            <p>info@recipemanager.com<br>support@recipemanager.com</p>
                        </div>
                        <div class="info-card">
                            <i class="uil uil-clock"></i>
                            <h3>Working Hours</h3>
                            <p>Monday - Friday: 9:00 AM - 10:00 PM<br>Saturday - Sunday: 10:00 AM - 11:00 PM</p>
                        </div>
                    </div>

                    <!-- Contact Form -->
                    <div class="contact-form">
                        <form method="POST" action="<?php echo $_SERVER['PHP_SELF']; ?>">
                            <div class="form-group">
                                <label for="name">Full Name</label>
                                <input type="text" id="name" name="name" required>
                            </div>
                            <div class="form-group">
                                <label for="email">Email Address</label>
                                <input type="email" id="email" name="email" required>
                            </div>
                            <div class="form-group">
                                <label for="subject">Subject</label>
                                <input type="text" id="subject" name="subject" required>
                            </div>
                            <div class="form-group">
                                <label for="message">Message</label>
                                <textarea id="message" name="message" rows="5" required></textarea>
                            </div>
                            <button type="submit" class="submit-btn">
                                <i class="uil uil-message"></i>
                                Send Message
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Map Section -->
                <div class="map-section">
                    <h2>Find Us on Map</h2>
                    <div class="map-container">
                        <iframe 
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d387193.30591910525!2d-74.25986532942815!3d40.69714941978941!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c24fa5d33f083b%3A0xc80b8f06e177fe62!2sNew%20York%2C%20NY%2C%20USA!5e0!3m2!1sen!2s!4v1641234567890!5m2!1sen!2s" 
                            width="100%" 
                            height="450" 
                            style="border:0;" 
                            allowfullscreen="" 
                            loading="lazy">
                        </iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>
</body>
</html>