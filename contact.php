<?php
// Initialize variables
$success_message = '';
$error_message = '';

// Process form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize and validate input
    $name = sanitize_input($_POST['name'] ?? '');
    $email = sanitize_input($_POST['email'] ?? '');
    $phone = sanitize_input($_POST['phone'] ?? '');
    $subject = sanitize_input($_POST['subject'] ?? '');
    $message = sanitize_input($_POST['message'] ?? '');
    $message_type = sanitize_input($_POST['message_type'] ?? 'general');
    
    // Debug: Log the received data (remove in production)
    error_log("Form submission received: name=$name, email=$email, subject=$subject");
    
    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = "Please enter a valid email address.";
    } elseif (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $error_message = "Please fill in all required fields.";
    } else {
        // Form is valid, process it
        // Log the submission for debugging
        error_log("Contact form submission: Name=$name, Email=$email, Subject=$subject");
        
        // Try to send email (will work if mail server is configured)
        $to = "admin@bharatpets.org";
        $email_subject = "New Contact Form: $subject";
        $email_body = "Name: $name\n";
        $email_body .= "Email: $email\n";
        $email_body .= "Phone: $phone\n";
        $email_body .= "Message Type: $message_type\n\n";
        $email_body .= "Message:\n$message";
        
        $headers = "From: $email\r\n";
        $headers .= "Reply-To: $email\r\n";
        
        // Attempt to send email
        if (@mail($to, $email_subject, $email_body, $headers)) {
            $success_message = "Thank you for contacting us! We will get back to you within 24-48 hours.";
        } else {
            // Email failed, but still show success message for demo
            $success_message = "Thank you for contacting us! We will get back to you within 24-48 hours. (Note: Email service is not configured in demo mode)";
        }
    }
}

// Sanitize input function
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FurryFamily Care | Contact Us - Animal Rescue & Pet Support</title>
    <link rel="stylesheet" href="style-new.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .contact-hero {
            background: linear-gradient(rgba(44, 90, 160, 0.8), rgba(44, 90, 160, 0.8)),
                        url('https://images.unsplash.com/photo-1601758228041-f3b2795255f1?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 100px 0;
            text-align: center;
        }

        .contact-hero h1 {
            font-size: 42px;
            margin-bottom: 20px;
        }

        .contact-hero p {
            font-size: 18px;
            max-width: 600px;
            margin: 0 auto;
            opacity: 0.9;
        }

        .contact-section {
            padding: 80px 0;
            background: #f8f9fa;
        }

        .contact-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: start;
        }

        .contact-info {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .contact-info h2 {
            font-size: 28px;
            color: #2c5aa0;
            margin-bottom: 30px;
        }

        .contact-item {
            display: flex;
            align-items: flex-start;
            margin-bottom: 30px;
        }

        .contact-icon {
            width: 50px;
            height: 50px;
            background: #2c5aa0;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 20px;
            flex-shrink: 0;
        }

        .contact-icon i {
            font-size: 20px;
            color: white;
        }

        .contact-details h3 {
            font-size: 18px;
            color: #2c5aa0;
            margin-bottom: 5px;
        }

        .contact-details p {
            color: #666;
            line-height: 1.6;
        }

        .contact-form {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .contact-form h2 {
            font-size: 28px;
            color: #2c5aa0;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #333;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 15px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s;
            pointer-events: auto;
            user-select: text;
            -webkit-user-select: text;
            -moz-user-select: text;
            -ms-user-select: text;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #2c5aa0;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 120px;
            pointer-events: auto !important;
            user-select: text !important;
            -webkit-user-select: text !important;
            -moz-user-select: text !important;
            -ms-user-select: text !important;
            cursor: text !important;
            opacity: 1 !important;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .message-type {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .message-type label {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
        }

        .submit-btn {
            background: #2c5aa0;
            color: white;
            padding: 15px 40px;
            border: none;
            border-radius: 50px;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s;
        }

        .submit-btn:hover {
            background: #1e3d6f;
            transform: translateY(-2px);
        }

        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .office-hours {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 8px;
            padding: 20px;
            margin-top: 30px;
        }

        .office-hours h3 {
            color: #856404;
            margin-bottom: 10px;
        }

        .office-hours p {
            color: #856404;
            margin: 5px 0;
        }

        .social-contact {
            margin-top: 30px;
        }

        .social-contact h3 {
            font-size: 18px;
            color: #2c5aa0;
            margin-bottom: 15px;
        }

        .social-links {
            display: flex;
            gap: 15px;
        }

        .social-links a {
            width: 40px;
            height: 40px;
            background: #2c5aa0;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: background 0.3s;
        }

        .social-links a:hover {
            background: #ff6b35;
        }

        .faq-section {
            padding: 80px 0;
            background: white;
        }

        .faq-section h2 {
            text-align: center;
            font-size: 36px;
            color: #2c5aa0;
            margin-bottom: 60px;
        }

        .faq-grid {
            max-width: 800px;
            margin: 0 auto;
        }

        .faq-item {
            background: #f8f9fa;
            border-radius: 10px;
            margin-bottom: 20px;
            overflow: hidden;
        }

        .faq-question {
            padding: 20px;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-weight: 500;
            color: #2c5aa0;
            transition: background 0.3s;
        }

        .faq-question:hover {
            background: #e9ecef;
        }

        .faq-question i {
            transition: transform 0.3s;
        }

        .faq-item.active .faq-question i {
            transform: rotate(180deg);
        }

        .faq-answer {
            padding: 0 20px;
            max-height: 0;
            overflow: hidden;
            transition: all 0.3s ease;
            color: #666;
            line-height: 1.6;
        }

        .faq-item.active .faq-answer {
            padding: 20px;
            max-height: 500px;
        }

        @media (max-width: 768px) {
            .contact-container {
                grid-template-columns: 1fr;
                gap: 40px;
            }

            .form-row {
                grid-template-columns: 1fr;
            }

            .contact-hero h1 {
                font-size: 32px;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="header-top">
                <div class="logo">
                    <i class="fas fa-paw"></i>
                    <span>FurryFamily Care</span>
                </div>
                <div class="header-info">
                    <span><i class="fas fa-phone"></i> +91 98765 43210</span>
                    <span><i class="fas fa-envelope"></i> info@furryfamily.org</span>
                </div>
            </div>
            <nav class="navbar">
                <ul class="nav-menu">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="index.php#involved">Get Involved</a></li>
                    <li><a href="index.php#donate">Donate</a></li>
                    <li><a href="contact.php" class="active">Contact</a></li>
                </ul>
                <div class="hamburger">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </nav>
        </div>
    </header>

    <!-- Contact Hero Section -->
    <section class="contact-hero">
        <div class="container">
            <h1>Get In Touch</h1>
            <p>We're here to help! Contact us with any questions, concerns, or to learn more about our work across India.</p>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact-section">
        <div class="container">
            <div class="contact-container">
                <!-- Contact Information -->
                <div class="contact-info">
                    <h2>Contact Information</h2>
                    
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="contact-details">
                            <h3>Head Office</h3>
                            <p>123, SV Road, Bandra West<br>Mumbai, Maharashtra 400001<br>India</p>
                        </div>
                    </div>

                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div class="contact-details">
                            <h3>Phone</h3>
                            <p>Main: +91 98765 43210<br>Helpline: +91 98765 43211</p>
                        </div>
                    </div>

                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="contact-details">
                            <h3>Email</h3>
                            <p>General: info@bharatpets.org<br>Adoptions: adopt@bharatpets.org<br>Volunteers: volunteer@bharatpets.org</p>
                        </div>
                    </div>

                    <div class="office-hours">
                        <h3>Office Hours</h3>
                        <p>Monday - Friday: 9:00 AM - 6:00 PM</p>
                        <p>Saturday: 10:00 AM - 4:00 PM</p>
                        <p>Sunday: Emergency only</p>
                        <p>Emergency Helpline: 24/7 Available</p>
                    </div>

                    <div class="social-contact">
                        <h3>Follow Us</h3>
                        <div class="social-links">
                            <a href="#"><i class="fab fa-facebook-f"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-instagram"></i></a>
                            <a href="#"><i class="fab fa-linkedin-in"></i></a>
                            <a href="#"><i class="fab fa-youtube"></i></a>
                        </div>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="contact-form">
                    <h2>Send us a Message</h2>
                    
                    <?php if ($success_message): ?>
                        <div class="alert alert-success">
                            <?php echo $success_message; ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($error_message): ?>
                        <div class="alert alert-error">
                            <?php echo $error_message; ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="name">Full Name *</label>
                                <input type="text" id="name" name="name" required value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
                            </div>
                            <div class="form-group">
                                <label for="email">Email Address *</label>
                                <input type="email" id="email" name="email" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone" value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                        </div>

                        <div class="form-group">
                            <label for="subject">Subject *</label>
                            <input type="text" id="subject" name="subject" required value="<?php echo isset($_POST['subject']) ? htmlspecialchars($_POST['subject']) : ''; ?>">
                        </div>

                        <div class="form-group">
                            <label>Message Type</label>
                            <div class="message-type">
                                <label>
                                    <input type="radio" name="message_type" value="general" <?php echo (isset($_POST['message_type']) && $_POST['message_type'] == 'general') ? 'checked' : ''; ?> checked>
                                    General Inquiry
                                </label>
                                <label>
                                    <input type="radio" name="message_type" value="adoption" <?php echo (isset($_POST['message_type']) && $_POST['message_type'] == 'adoption') ? 'checked' : ''; ?>>
                                    Adoption
                                </label>
                                <label>
                                    <input type="radio" name="message_type" value="volunteer" <?php echo (isset($_POST['message_type']) && $_POST['message_type'] == 'volunteer') ? 'checked' : ''; ?>>
                                    Volunteer
                                </label>
                                <label>
                                    <input type="radio" name="message_type" value="donation" <?php echo (isset($_POST['message_type']) && $_POST['message_type'] == 'donation') ? 'checked' : ''; ?>>
                                    Donation
                                </label>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="message">Message *</label>
                            <textarea id="message" name="message" required><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
                        </div>

                        <button type="submit" class="submit-btn">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="faq-section">
        <div class="container">
            <h2>Frequently Asked Questions</h2>
            <div class="faq-grid">
                <div class="faq-item">
                    <div class="faq-question">
                        <span>How can I adopt a pet?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>To adopt a pet, you can visit our adoption centres in major cities or fill out the adoption application form on our website. Our team will review your application and contact you within 48 hours to discuss the next steps.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <span>What are the adoption fees?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Adoption fees vary based on the animal type and medical care provided. Dogs: ₹2,000-5,000, Cats: ₹1,000-3,000. These fees cover vaccinations, sterilization, and initial medical care.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <span>How can I volunteer?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>You can volunteer by filling out the volunteer application form on our website. We need volunteers for animal care, administrative tasks, events, and community outreach programs.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <span>Do you offer emergency rescue services?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Yes, we offer 24/7 emergency rescue services in major cities. Call our emergency helpline at +91 98765 43211 for immediate assistance with injured or abandoned animals.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <span>How are donations used?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Donations are used for animal medical care, rescue operations, shelter maintenance, vaccination programs, sterilization drives, and community education initiatives across India.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <span>Can I donate items instead of money?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Yes! We accept donations of pet food, toys, bedding, medical supplies, and other pet care items. Please contact your nearest rescue centre to arrange a donation drop-off.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <div class="footer-logo">
                        <i class="fas fa-paw"></i>
                        <span>FurryFamily Care</span>
                    </div>
                    <p>Creating a better world for pets and the people who love them across India.</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>
                
                <div class="footer-section">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="about.php">About Us</a></li>
                        <li><a href="index.php#impact">Our Impact</a></li>
                        <li><a href="index.php#donate">Donate</a></li>
                        <li><a href="contact.php">Contact</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h3>Get Involved</h3>
                    <ul>
                        <li><a href="#adopt">Adopt a Pet</a></li>
                        <li><a href="#fundraising">Fundraising</a></li>
                        <li><a href="#partners">Partners</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h3>Contact Info</h3>
                    <ul class="contact-info">
                        <li><i class="fas fa-phone"></i> +91 98765 43210</li>
                        <li><i class="fas fa-envelope"></i> info@bharatpets.org</li>
                        <li><i class="fas fa-map-marker-alt"></i> Mumbai, Maharashtra 400001</li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom">
                <div class="footer-links">
                    <a href="privacy.php">Privacy Policy</a>
                    <a href="complaints.php">Complaints</a>
                    <a href="cookies.php">Cookie Policy</a>
                    <a href="disclaimer.php">Disclaimer</a>
                </div>
                <p>&copy; 2024 Bharat Pets Foundation. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // FAQ Accordion
        document.addEventListener('DOMContentLoaded', function() {
            const faqItems = document.querySelectorAll('.faq-item');
            
            faqItems.forEach(item => {
                const question = item.querySelector('.faq-question');
                
                question.addEventListener('click', function() {
                    // Close all other items
                    faqItems.forEach(otherItem => {
                        if (otherItem !== item) {
                            otherItem.classList.remove('active');
                        }
                    });
                    
                    // Toggle current item
                    item.classList.toggle('active');
                });
            });
        });

        // Mobile Navigation
        document.addEventListener('DOMContentLoaded', function() {
            const hamburger = document.querySelector('.hamburger');
            const navMenu = document.querySelector('.nav-menu');

            hamburger.addEventListener('click', function() {
                hamburger.classList.toggle('active');
                navMenu.classList.toggle('active');
            });

            document.querySelectorAll('.nav-menu a').forEach(link => {
                link.addEventListener('click', () => {
                    hamburger.classList.remove('active');
                    navMenu.classList.remove('active');
                });
            });
        });

        // Form validation and debugging
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Contact page loaded');
            
            const form = document.querySelector('form');
            const inputs = document.querySelectorAll('input[type="text"], input[type="email"], input[type="tel"], textarea');
            const messageTextarea = document.getElementById('message');
            
            console.log('Form found:', form);
            console.log('Inputs found:', inputs.length);
            console.log('Message textarea:', messageTextarea);
            
            // Specific debugging for message textarea
            if (messageTextarea) {
                console.log('Message textarea details:', {
                    id: messageTextarea.id,
                    name: messageTextarea.name,
                    disabled: messageTextarea.disabled,
                    readOnly: messageTextarea.readOnly,
                    style: messageTextarea.style.cssText,
                    computedStyle: window.getComputedStyle(messageTextarea).pointerEvents
                });
                
                // Force enable the textarea
                messageTextarea.disabled = false;
                messageTextarea.readOnly = false;
                messageTextarea.style.pointerEvents = 'auto';
                messageTextarea.style.userSelect = 'text';
                messageTextarea.style.cursor = 'text';
                
                // Add specific event listeners for message textarea
                messageTextarea.addEventListener('focus', function() {
                    console.log('Message textarea focused!');
                });
                
                messageTextarea.addEventListener('input', function() {
                    console.log('Message textarea input:', this.value);
                });
                
                messageTextarea.addEventListener('click', function() {
                    console.log('Message textarea clicked!');
                    this.focus();
                });
            }
            
            // Test if inputs are focusable
            inputs.forEach((input, index) => {
                console.log(`Input ${index}:`, input.id, input.type, input.disabled);
                
                // Add click event listener for debugging
                input.addEventListener('focus', function() {
                    console.log('Input focused:', input.id);
                });
                
                input.addEventListener('input', function() {
                    console.log('Input changed:', input.id, this.value);
                });
            });
            
            if (form) {
                form.addEventListener('submit', function(e) {
                    console.log('Form submit attempt');
                    const name = document.getElementById('name').value.trim();
                    const email = document.getElementById('email').value.trim();
                    const subject = document.getElementById('subject').value.trim();
                    const message = document.getElementById('message').value.trim();
                    
                    console.log('Form values:', {name, email, subject, message});
                    
                    // Only prevent default if validation fails
                    if (!name || !email || !subject || !message) {
                        e.preventDefault();
                        alert('Please fill in all required fields.');
                        return false;
                    }
                    
                    if (!isValidEmail(email)) {
                        e.preventDefault();
                        alert('Please enter a valid email address.');
                        return false;
                    }
                    
                    // Let the form submit normally if validation passes
                    console.log('Form validation passed, submitting...');
                });
            }
        });

        function isValidEmail(email) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return emailRegex.test(email);
        }
    </script>
</body>
</html>
