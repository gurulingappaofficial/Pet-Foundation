<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FurryFamily Care | About Us - Animal Rescue & Pet Welfare</title>
    <link rel="stylesheet" href="style-new.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .about-hero {
            background: linear-gradient(rgba(44, 90, 160, 0.8), rgba(44, 90, 160, 0.8)),
                        url('https://images.unsplash.com/photo-1601758228041-f3b2795255f1?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 100px 0;
            text-align: center;
        }

        .about-hero h1 {
            font-size: 42px;
            margin-bottom: 20px;
        }

        .about-hero p {
            font-size: 18px;
            max-width: 600px;
            margin: 0 auto;
            opacity: 0.9;
        }

        .mission-section {
            padding: 80px 0;
            background: white;
        }

        .mission-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
        }

        .mission-text h2 {
            font-size: 36px;
            color: #2c5aa0;
            margin-bottom: 20px;
        }

        .mission-text p {
            color: #666;
            line-height: 1.8;
            margin-bottom: 20px;
        }

        .mission-image {
            text-align: center;
        }

        .mission-image img {
            width: 100%;
            max-width: 500px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .values-section {
            padding: 80px 0;
            background: #f8f9fa;
        }

        .values-section h2 {
            text-align: center;
            font-size: 36px;
            color: #2c5aa0;
            margin-bottom: 60px;
        }

        .values-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
        }

        .value-card {
            text-align: center;
            padding: 40px 30px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }

        .value-card:hover {
            transform: translateY(-5px);
        }

        .value-icon {
            width: 80px;
            height: 80px;
            background: #2c5aa0;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }

        .value-icon i {
            font-size: 30px;
            color: white;
        }

        .value-card h3 {
            font-size: 24px;
            margin-bottom: 15px;
            color: #2c5aa0;
        }

        .value-card p {
            color: #666;
            line-height: 1.6;
        }

        .team-section {
            padding: 80px 0;
            background: white;
        }

        .team-section h2 {
            text-align: center;
            font-size: 36px;
            color: #2c5aa0;
            margin-bottom: 20px;
        }

        .team-subtitle {
            text-align: center;
            font-size: 18px;
            color: #666;
            margin-bottom: 60px;
        }

        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 40px;
        }

        .team-member {
            text-align: center;
            background: #f8f9fa;
            border-radius: 15px;
            overflow: hidden;
            transition: transform 0.3s;
        }

        .team-member:hover {
            transform: translateY(-5px);
        }

        .member-photo {
            height: 250px;
            background: linear-gradient(135deg, #2c5aa0, #1e3d6f);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 18px;
        }

        .member-info {
            padding: 30px 20px;
        }

        .member-name {
            font-size: 22px;
            font-weight: 600;
            color: #2c5aa0;
            margin-bottom: 5px;
        }

        .member-role {
            color: #ff6b35;
            font-weight: 500;
            margin-bottom: 15px;
        }

        .member-bio {
            color: #666;
            font-size: 14px;
            line-height: 1.6;
        }

        .stats-section {
            padding: 80px 0;
            background: linear-gradient(135deg, #2c5aa0, #1e3d6f);
            color: white;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 40px;
            text-align: center;
        }

        .stat-item {
            padding: 20px;
        }

        .stat-number {
            font-size: 48px;
            font-weight: 700;
            color: #ff6b35;
            margin-bottom: 10px;
        }

        .stat-label {
            font-size: 18px;
            opacity: 0.9;
        }

        .timeline-section {
            padding: 80px 0;
            background: #f8f9fa;
        }

        .timeline-section h2 {
            text-align: center;
            font-size: 36px;
            color: #2c5aa0;
            margin-bottom: 60px;
        }

        .timeline {
            max-width: 800px;
            margin: 0 auto;
            position: relative;
        }

        .timeline::before {
            content: '';
            position: absolute;
            left: 50%;
            top: 0;
            bottom: 0;
            width: 2px;
            background: #2c5aa0;
            transform: translateX(-50%);
        }

        .timeline-item {
            display: flex;
            justify-content: flex-end;
            padding-right: 30px;
            position: relative;
            margin: 50px 0;
            width: 50%;
        }

        .timeline-item:nth-child(even) {
            align-self: flex-end;
            justify-content: flex-start;
            padding-left: 30px;
            padding-right: 0;
            margin-left: 50%;
        }

        .timeline-content {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            width: 100%;
        }

        .timeline-date {
            color: #ff6b35;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .timeline-title {
            font-size: 20px;
            font-weight: 600;
            color: #2c5aa0;
            margin-bottom: 10px;
        }

        .timeline-description {
            color: #666;
            line-height: 1.6;
        }

        .timeline-dot {
            position: absolute;
            width: 20px;
            height: 20px;
            background: #ff6b35;
            border-radius: 50%;
            top: 30px;
            right: -40px;
        }

        .timeline-item:nth-child(even) .timeline-dot {
            left: -40px;
            right: auto;
        }

        @media (max-width: 768px) {
            .mission-content {
                grid-template-columns: 1fr;
                gap: 40px;
            }

            .timeline::before {
                left: 30px;
            }

            .timeline-item {
                width: 100%;
                padding-left: 80px;
                padding-right: 0;
            }

            .timeline-item:nth-child(even) {
                margin-left: 0;
                padding-left: 80px;
            }

            .timeline-dot {
                left: 20px !important;
                right: auto !important;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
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
                    <li><a href="about.php" class="active">About Us</a></li>
                    <li><a href="#impact">Our Impact</a></li>
                    <li><a href="#team">Meet Our Team</a></li>
                    <li><a href="index.php#involved">Get Involved</a></li>
                    <li><a href="index.php#donate">Donate</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
                <div class="hamburger">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </nav>
        </div>
    </header>

    <!-- About Hero Section -->
    <section class="about-hero">
        <div class="container">
            <h1>About FurryFamily Care</h1>
            <p>Dedicated to creating a better world for pets and the people who love them across India</p>
        </div>
    </section>

    <!-- Mission Section -->
    <section class="mission-section">
        <div class="container">
            <div class="mission-content">
                <div class="mission-text">
                    <h2>Our Mission</h2>
                    <p>FurryFamily Care is committed to improving the lives of animals and their human companions throughout India. Founded in 2020, we have grown from a small local initiative to a nationwide movement touching thousands of lives each year.</p>
                    <p>Our work encompasses rescue operations, medical care, adoption services, education programs, and community outreach. We believe that every animal deserves love, care, and respect, and every person deserves the joy that comes from the human-animal bond.</p>
                    <p>Through partnerships with local rescue centres, veterinary hospitals, and community organizations, we create a comprehensive support network that addresses the diverse needs of pets and their families across urban and rural India.</p>
                </div>
                <div class="mission-image">
                    <img src="https://ichef.bbci.co.uk/ace/standard/1920/cpsprodpb/4db4/live/25fad120-ee9f-11ef-a319-fb4e7360c4ec.jpg" alt="Our Mission">
                </div>
            </div>
        </div>
    </section>

    <!-- Values Section -->
    <section class="values-section">
        <div class="container">
            <h2>Our Values</h2>
            <div class="values-grid">
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h3>Compassion</h3>
                    <p>We approach every animal and person with empathy, kindness, and understanding, recognizing the deep emotional bonds between pets and their families.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3>Protection</h3>
                    <p>We are dedicated to safeguarding vulnerable animals from harm, neglect, and abandonment while promoting responsible pet ownership.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-hands-helping"></i>
                    </div>
                    <h3>Community</h3>
                    <p>We build strong, supportive communities that work together to create better lives for pets and people across all regions of India.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <h3>Education</h3>
                    <p>We believe in the power of knowledge to create lasting change through awareness programs, workshops, and community outreach initiatives.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section id="impact" class="stats-section">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-number" data-target="15000">15,000+</div>
                    <div class="stat-label">Animals Rescued</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number" data-target="50">50+</div>
                    <div class="stat-label">Rescue Centres</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number" data-target="25">25+</div>
                    <div class="stat-label">Cities Covered</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number" data-target="1000">1,000+</div>
                    <div class="stat-label">Volunteers</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section id="team" class="team-section">
        <div class="container">
            <h2>Meet Our Team</h2>
            <p class="team-subtitle">Passionate individuals dedicated to making a difference</p>
            <div class="team-grid">
                <div class="team-member">
                    <div class="member-photo">
                        <img src="https://t4.ftcdn.net/jpg/02/57/48/67/360_F_257486764_GnnrHRNIBV93mAwR0aiNkS0x5UjDfIcl.jpg" alt="Dr. Rajesh Kumar">
                    </div>
                    <div class="member-info">
                        <h3 class="member-name">Dr. Rajesh Kumar</h3>
                        <p class="member-role">Founder & Director</p>
                        <p class="member-bio">Veterinarian with 20+ years of experience. Passionate about animal welfare and community education.</p>
                    </div>
                </div>
                <div class="team-member">
                    <div class="member-photo">
                        <img src="https://media.istockphoto.com/id/1483473258/photo/smiling-young-woman-professional-in-formal-wear-with-arms-crossed-and-looking-at-camera.jpg?s=612x612&w=0&k=20&c=GONEgP4Dcxbj66r3KcA6LpoZGWcOEaiUGEcXjOuBybE=" alt="Priya Sharma">
                    </div>
                    <div class="member-info">
                        <h3 class="member-name">Priya Sharma</h3>
                        <p class="member-role">Operations Manager</p>
                        <p class="member-bio">Expert in animal care management and rescue operations. Leads our day-to-day operations with compassion and efficiency.</p>
                    </div>
                </div>
                <div class="team-member">
                    <div class="member-photo">
                        <img src="https://www.shutterstock.com/image-photo/indian-boy-playing-beagle-dog-260nw-1768857767.jpg" alt="Amit Patel">
                    </div>
                    <div class="member-info">
                        <h3 class="member-name">Amit Patel</h3>
                        <p class="member-role">Community Outreach</p>
                        <p class="member-bio">Leads our education and awareness programs across schools and communities in India.</p>
                    </div>
                </div>
                <div class="team-member">
                    <div class="member-photo">
                        <img src="https://t3.ftcdn.net/jpg/06/59/35/12/360_F_659351223_69kRn9mMX1FNW6krWRIOCUW8K0vHwaPw.jpg" alt="Dr. Anjali Reddy">
                    </div>
                    <div class="member-info">
                        <h3 class="member-name">Dr. Anjali Reddy</h3>
                        <p class="member-role">Medical Director</p>
                        <p class="member-bio">Specializes in emergency veterinary care and oversees all medical treatments at our centres.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Timeline Section -->
    <section class="timeline-section">
        <div class="container">
            <h2>Our Journey</h2>
            <div class="timeline">
                <div class="timeline-item">
                    <div class="timeline-content">
                        <div class="timeline-date">2020</div>
                        <h3 class="timeline-title">Foundation Established</h3>
                        <p class="timeline-description">Started with a small rescue centre in Mumbai and a team of 5 volunteers.</p>
                    </div>
                    <div class="timeline-dot"></div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-content">
                        <div class="timeline-date">2021</div>
                        <h3 class="timeline-title">Expansion to Delhi</h3>
                        <p class="timeline-description">Opened our second rescue centre in Delhi and partnered with 10 local organizations.</p>
                    </div>
                    <div class="timeline-dot"></div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-content">
                        <div class="timeline-date">2022</div>
                        <h3 class="timeline-title">South India Launch</h3>
                        <p class="timeline-description">Expanded operations to Bangalore and Chennai, covering 15 cities across India.</p>
                    </div>
                    <div class="timeline-dot"></div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-content">
                        <div class="timeline-date">2023</div>
                        <h3 class="timeline-title">National Recognition</h3>
                        <p class="timeline-description">Received national award for excellence in animal welfare and rescue operations.</p>
                    </div>
                    <div class="timeline-dot"></div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-content">
                        <div class="timeline-date">2024</div>
                        <h3 class="timeline-title">Digital Transformation</h3>
                        <p class="timeline-description">Launched nationwide digital platform for adoption, donations, and volunteer management.</p>
                    </div>
                    <div class="timeline-dot"></div>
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
        // Mobile Navigation
        document.addEventListener('DOMContentLoaded', function() {
            const hamburger = document.querySelector('.hamburger');
            const navMenu = document.querySelector('.nav-menu');

            hamburger.addEventListener('click', function() {
                hamburger.classList.toggle('active');
                navMenu.classList.toggle('active');
            });

            document.querySelectorAll('.nav-menu a').forEach(link => {
                link.addEventListener('click', function(e) {
                    // Close mobile menu
                    hamburger.classList.remove('active');
                    navMenu.classList.remove('active');
                    
                    // Smooth scroll for anchor links
                    const href = this.getAttribute('href');
                    if (href.startsWith('#')) {
                        e.preventDefault();
                        const targetId = href.substring(1);
                        const targetSection = document.getElementById(targetId);
                        
                        if (targetSection) {
                            const headerHeight = document.querySelector('.header').offsetHeight;
                            const targetPosition = targetSection.offsetTop - headerHeight;
                            
                            window.scrollTo({
                                top: targetPosition,
                                behavior: 'smooth'
                            });
                        }
                    }
                });
            });

            // Check for hash in URL and scroll to section
            if (window.location.hash) {
                const targetId = window.location.hash.substring(1);
                const targetSection = document.getElementById(targetId);
                
                if (targetSection) {
                    setTimeout(() => {
                        const headerHeight = document.querySelector('.header').offsetHeight;
                        const targetPosition = targetSection.offsetTop - headerHeight;
                        
                        window.scrollTo({
                            top: targetPosition,
                            behavior: 'smooth'
                        });
                    }, 100);
                }
            }
        });

        // Animate stats numbers
        const statsNumbers = document.querySelectorAll('.stat-number');
        const animateStats = () => {
            statsNumbers.forEach(stat => {
                const target = parseInt(stat.textContent.replace(/[^0-9]/g, ''));
                const increment = target / 100;
                let current = 0;
                
                const updateNumber = () => {
                    current += increment;
                    if (current < target) {
                        stat.textContent = Math.ceil(current).toLocaleString() + '+';
                        requestAnimationFrame(updateNumber);
                    } else {
                        stat.textContent = target.toLocaleString() + '+';
                    }
                };
                
                updateNumber();
            });
        };

        // Trigger animation when stats section is in view
        const statsSection = document.querySelector('.stats-section');
        const statsObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animateStats();
                    statsObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });

        statsObserver.observe(statsSection);
    </script>
</body>
</html>
