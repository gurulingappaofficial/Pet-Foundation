<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <title>FurryFamily Care | Animal Rescue & Indian Pet Adoption Charity</title>
    <link rel="stylesheet" href="style-new.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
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
                    <li class="dropdown">
                        <a href="about.php">About Us ▼</a>
                        <ul class="dropdown-menu">
                            <li><a href="about.php#impact">Our Impact</a></li>
                            <li><a href="about.php#team">Meet the Team</a></li>
                        </ul>
                    </li>
                    <li class="dropdown">
                        <a href="#involved">Get Involved ▼</a>
                        <ul class="dropdown-menu">
                            <li><a href="#donate">Donate</a></li>
                            <li><a href="#volunteer-section">Volunteer</a></li>
                        </ul>
                    </li>
                    <li><a href="contact.php">Get In Touch</a></li>
                </ul>
                <div class="hamburger">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="container">
            <div class="hero-content">
                <h1>To create a better world for pets and the people who love them</h1>
                <p>Supporting animal welfare across India through rescue, rehabilitation, and rehoming</p>
                <div class="hero-buttons">
                    <a href="#adopt" class="btn btn-secondary">Adopt a Pet</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Impact Section -->
    <section id="impact" class="impact">
        <div class="container">
            <h2>Our Impact</h2>
            <div class="impact-grid">
                <div class="impact-card">
                    <div class="impact-icon">
                        <i class="fas fa-home"></i>
                    </div>
                    <h3>Rescue Centres</h3>
                    <p>Supporting 50+ rescue centres across India with funding, training, and resources</p>
                    <a href="#adopt" class="btn btn-outline">Learn More</a>
                </div>
                <div class="impact-card">
                    <div class="impact-icon">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h3>Pets Assisting People</h3>
                    <p>Therapy animals helping in hospitals, schools, and rehabilitation centers</p>
                    <a href="#pets-assisting" class="btn btn-outline">Learn More</a>
                </div>
                <div class="impact-card">
                    <div class="impact-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3>Preventing Relinquishment</h3>
                    <p>Education and support programs to keep pets with their loving families</p>
                    <a href="#preventing-relinquishment" class="btn btn-outline">Learn More</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Get Involved Section -->
    <section id="involved" class="get-involved">
        <div class="container">
            <h2>Get Involved</h2>
            <div class="involved-grid">
                <div id="donate" class="involved-card">
                    <h3>Donate</h3>
                    <p>Your generous donation helps us continue our vital work across India, saving and improving the lives of countless animals.</p>
                </div>
                <div id="volunteer" class="involved-card">
                    <h3>Volunteer</h3>
                    <p>Join our team of dedicated volunteers making a difference across India. Your time and skills can help transform lives.</p>
                    <a href="contact.php" class="btn btn-primary">Become a Volunteer</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Donation Section -->
    <section id="donate" class="donation">
        <div class="container">
            <h2>Make A Donation</h2>
            <p>Your generous donation helps us continue our vital work across India</p>
            
            <div class="donation-form">
                <form id="donationForm" action="process_payment.php" method="POST">
                    <div class="form-group">
                        <label for="name">Full Name *</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Phone Number *</label>
                        <input type="tel" id="phone" name="phone" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="amount">Donation Amount (INR) *</label>
                        <input type="number" id="amount" name="amount" min="10" step="1" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Payment Method *</label>
                        <div class="payment-methods">
                            <label class="payment-option">
                                <input type="radio" name="payment_method" value="upi" checked onclick="showPaymentFields('upi')">
                                <span>UPI</span>
                            </label>
                            <label class="payment-option">
                                <input type="radio" name="payment_method" value="netbanking" onclick="showPaymentFields('netbanking')">
                                <span>Net Banking</span>
                            </label>
                            <label class="payment-option">
                                <input type="radio" name="payment_method" value="card" onclick="showPaymentFields('card')">
                                <span>Credit/Debit Card</span>
                            </label>
                        </div>
                    </div>
                    
                    <!-- UPI Payment Fields -->
                    <div id="upi-fields" class="payment-fields">
                        <div class="form-group">
                            <label for="upi_id">UPI ID *</label>
                            <input type="text" id="upi_id" name="upi_id" placeholder="yourname@upi">
                        </div>
                    </div>
                    
                    <!-- Net Banking Fields -->
                    <div id="netbanking-fields" class="payment-fields" style="display: none;">
                        <div class="form-group">
                            <label for="bank_name">Bank Name *</label>
                            <select id="bank_name" name="bank_name">
                                <option value="">Select Bank</option>
                                <option value="SBI">State Bank of India</option>
                                <option value="HDFC">HDFC Bank</option>
                                <option value="ICICI">ICICI Bank</option>
                                <option value="AXIS">Axis Bank</option>
                                <option value="other">Other Bank</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="account_number">Account Number *</label>
                            <input type="text" id="account_number" name="account_number">
                        </div>
                    </div>
                    
                    <!-- Card Payment Fields -->
                    <div id="card-fields" class="payment-fields" style="display: none;">
                        <div class="form-group">
                            <label for="card_holder">Name on Card *</label>
                            <input type="text" id="card_holder" name="card_holder">
                        </div>
                        <div class="form-group">
                            <label for="card_number">Card Number *</label>
                            <input type="text" id="card_number" name="card_number" placeholder="1234 5678 9012 3456">
                        </div>
                        <div class="form-row">
                            <div class="form-group half">
                                <label for="expiry_date">Expiry Date *</label>
                                <input type="text" id="expiry_date" name="expiry_date" placeholder="MM/YY">
                            </div>
                            <div class="form-group half">
                                <label for="cvv">CVV *</label>
                                <input type="text" id="cvv" name="cvv" maxlength="4" placeholder="123">
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <button type="submit" class="btn btn-donate">Donate Now</button>
                    </div>
                </form>
            </div>
            
            <style>
                .donation-form {
                    max-width: 600px;
                    margin: 30px auto;
                    background: #fff;
                    padding: 30px;
                    border-radius: 10px;
                    box-shadow: 0 0 20px rgba(0,0,0,0.1);
                }
                .form-group {
                    margin-bottom: 20px;
                }
                .form-group label {
                    display: block;
                    margin-bottom: 8px;
                    font-weight: 500;
                }
                .form-group input[type="text"],
                .form-group input[type="email"],
                .form-group input[type="tel"],
                .form-group input[type="number"],
                .form-group select {
                    width: 100%;
                    padding: 12px 15px;
                    border: 1px solid #ddd;
                    border-radius: 5px;
                    font-size: 16px;
                }
                .payment-methods {
                    display: flex;
                    gap: 15px;
                    margin: 15px 0;
                }
                .payment-option {
                    display: flex;
                    align-items: center;
                    padding: 10px 15px;
                    border: 1px solid #ddd;
                    border-radius: 5px;
                    cursor: pointer;
                    transition: all 0.3s;
                }
                .payment-option:hover {
                    border-color: #4CAF50;
                }
                .payment-option input[type="radio"] {
                    margin-right: 8px;
                }
                .form-row {
                    display: flex;
                    gap: 15px;
                }
                .form-group.half {
                    flex: 1;
                }
                .btn-donate {
                    background: #4CAF50;
                    color: white;
                    border: none;
                    padding: 12px 30px;
                    font-size: 16px;
                    border-radius: 5px;
                    cursor: pointer;
                    width: 100%;
                    transition: background 0.3s;
                }
                .btn-donate:hover {
                    background: #45a049;
                }
                .payment-fields {
                    margin: 20px 0;
                    padding: 20px;
                    border: 1px solid #eee;
                    border-radius: 5px;
                }
            </style>
            
            <script>
                function showPaymentFields(method) {
                    // Hide all payment fields
                    document.querySelectorAll('.payment-fields').forEach(function(field) {
                        field.style.display = 'none';
                    });
                    
                    // Show selected payment fields
                    document.getElementById(method + '-fields').style.display = 'block';
                }
                
                function validateForm() {
                    const form = document.getElementById('donationForm');
                    
                    // Basic validation - simplified
                    if (!form.name.value.trim()) {
                        alert('Please enter your name');
                        return false;
                    }
                    
                    if (!form.email.value.trim()) {
                        alert('Please enter your email address');
                        return false;
                    }
                    
                    if (!form.phone.value.trim()) {
                        alert('Please enter your phone number');
                        return false;
                    }
                    
                    if (!form.amount.value || parseFloat(form.amount.value) < 10) {
                        alert('Please enter a valid donation amount (minimum ₹10)');
                        return false;
                    }
                    
                    // For demo purposes, allow submission without strict payment validation
                    return true;
                }
                
                // Validation helper functions
                function isValidEmail(email) {
                    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                    return re.test(email);
                }
                
                function isValidPhone(phone) {
                    const re = /^[0-9]{10,15}$/;
                    return re.test(phone);
                }
                
                function isValidUpiId(upi) {
                    const re = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9]+$/;
                    return re.test(upi);
                }
                
                function isValidAccountNumber(account) {
                    const re = /^[0-9]{9,18}$/;
                    return re.test(account);
                }
                
                function isValidCardNumber(card) {
                    // Remove all non-digit characters
                    const value = card.replace(/\D/g, '');
                    return value.length >= 13 && value.length <= 19;
                }
                
                function isValidExpiryDate(expiry) {
                    const re = /^(0[1-9]|1[0-2])\/([0-9]{2})$/;
                    if (!re.test(expiry)) return false;
                    
                    const [_, month, year] = expiry.match(/(\d{2})\/(\d{2})/);
                    const expiryDate = new Date(2000 + parseInt(year), month, 1);
                    const currentDate = new Date();
                    currentDate.setHours(0, 0, 0, 0);
                    
                    return expiryDate >= currentDate;
                }
                
                function isValidCVV(cvv) {
                    const re = /^[0-9]{3,4}$/;
                    return re.test(cvv);
                }
                
                // Format card number with spaces
                document.getElementById('card_number')?.addEventListener('input', function(e) {
                    let value = e.target.value.replace(/\D/g, '');
                    value = value.replace(/(\d{4})(?=\d)/g, '$1 ').trim();
                    e.target.value = value;
                });
                
                // Format expiry date
                document.getElementById('expiry_date')?.addEventListener('input', function(e) {
                    let value = e.target.value.replace(/\D/g, '');
                    if (value.length > 2) {
                        value = value.substring(0, 2) + '/' + value.substring(2, 4);
                    }
                    e.target.value = value;
                });
                
                // Initialize the form
                document.addEventListener('DOMContentLoaded', function() {
                    showPaymentFields('upi');
                });
            </script>
            
            <div class="donation-form-container">
                <form id="donationForm" class="donation-form">
                    <div class="amount-selection">
                        <h3>Select Amount (₹)</h3>
                        <div class="amount-buttons">
                            <button type="button" class="amount-btn" data-amount="500">₹500</button>
                            <button type="button" class="amount-btn" data-amount="1000">₹1,000</button>
                            <button type="button" class="amount-btn" data-amount="2000">₹2,000</button>
                            <button type="button" class="amount-btn" data-amount="5000">₹5,000</button>
                            <button type="button" class="amount-btn" data-amount="10000">₹10,000</button>
                        </div>
                        <div class="custom-amount">
                            <input type="number" id="customAmount" name="amount" placeholder="Custom amount (₹)" min="100">
                        </div>
                    </div>

                    <div class="donation-type">
                        <h3>Donation Type</h3>
                        <div class="radio-group">
                            <label><input type="radio" name="donation_type" value="one_time" checked> One-time</label>
                            <label><input type="radio" name="donation_type" value="monthly"> Monthly</label>
                        </div>
                    </div>

                    <div class="personal-info">
                        <h3>Personal Information</h3>
                        <div class="form-row">
                            <input type="text" name="first_name" placeholder="First Name" required>
                            <input type="text" name="last_name" placeholder="Last Name" required>
                        </div>
                        <div class="form-row">
                            <input type="email" name="email" placeholder="Email Address" required>
                            <input type="tel" name="phone" placeholder="Phone Number" required>
                        </div>
                        <input type="text" name="address" placeholder="Address" required>
                        <div class="form-row">
                            <input type="text" name="city" placeholder="City" required>
                            <input type="text" name="state" placeholder="State" required>
                            <input type="text" name="pincode" placeholder="PIN Code" required>
                        </div>
                    </div>

                    <div class="payment-method">
                        <h3>Payment Method</h3>
                        <div class="payment-options">
                            <label class="payment-option">
                                <input type="radio" name="payment_method" value="upi" checked>
                                <i class="fas fa-mobile-alt"></i> UPI
                            </label>
                            <label class="payment-option">
                                <input type="radio" name="payment_method" value="card">
                                <i class="fas fa-credit-card"></i> Credit/Debit Card
                            </label>
                            <label class="payment-option">
                                <input type="radio" name="payment_method" value="netbanking">
                                <i class="fas fa-university"></i> Net Banking
                            </label>
                        </div>
                    </div>

                    <div class="form-submit">
                        <button type="submit" class="btn btn-primary btn-large">Donate Now 🙏</button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- Volunteer Section -->
    <section id="volunteer-section" class="volunteer-section">
        <div class="container">
            <h2>Volunteer With Us</h2>
            <p>Join our compassionate community of volunteers and make a real difference in the lives of animals across India. Your time and skills can transform lives.</p>
            
            <div class="volunteer-grid">
                <div class="volunteer-card">
                    <div class="volunteer-icon">
                        <i class="fas fa-paw"></i>
                    </div>
                    <h3>Animal Care</h3>
                    <p>Help us provide daily care, feeding, and enrichment for rescued animals at our centers.</p>
                    <ul>
                        <li>Daily feeding and care routines</li>
                        <li>Cleaning and maintaining enclosures</li>
                        <li>Exercise and playtime activities</li>
                        <li>Health monitoring assistance</li>
                    </ul>
                </div>
                
                <div class="volunteer-card">
                    <div class="volunteer-icon">
                        <i class="fas fa-heartbeat"></i>
                    </div>
                    <h3>Medical Support</h3>
                    <p>Assist our veterinary team with medical care, treatment administration, and recovery support.</p>
                    <ul>
                        <li>Assisting veterinarians during treatments</li>
                        <li>Post-surgery care and monitoring</li>
                        <li>Medication administration support</li>
                        <li>Medical record maintenance</li>
                    </ul>
                </div>
                
                <div class="volunteer-card">
                    <div class="volunteer-icon">
                        <i class="fas fa-home"></i>
                    </div>
                    <h3>Adoption Events</h3>
                    <p>Help organize and run adoption events, match pets with families, and conduct home visits.</p>
                    <ul>
                        <li>Event planning and coordination</li>
                        <li>Pet-family matching assistance</li>
                        <li>Home visit assessments</li>
                        <li>Follow-up support calls</li>
                    </ul>
                </div>
                
                <div class="volunteer-card">
                    <div class="volunteer-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <h3>Education & Outreach</h3>
                    <p>Conduct awareness programs, school visits, and community education about animal welfare.</p>
                    <ul>
                        <li>School and college presentations</li>
                        <li>Community awareness campaigns</li>
                        <li>Social media content creation</li>
                        <li>Fundraising event assistance</li>
                    </ul>
                </div>
            </div>
            
            <div class="volunteer-requirements">
                <h3>Volunteer Requirements</h3>
                <div class="requirements-grid">
                    <div class="requirement-item">
                        <i class="fas fa-clock"></i>
                        <h4>Time Commitment</h4>
                        <p>Minimum 4 hours per week for 3 months</p>
                    </div>
                    <div class="requirement-item">
                        <i class="fas fa-user-check"></i>
                        <h4>Age Requirement</h4>
                        <p>18+ years (16-17 with parental consent)</p>
                    </div>
                    <div class="requirement-item">
                        <i class="fas fa-heart"></i>
                        <h4>Passion for Animals</h4>
                        <p>Genuine love and compassion for animals</p>
                    </div>
                    <div class="requirement-item">
                        <i class="fas fa-users"></i>
                        <h4>Team Player</h4>
                        <p>Ability to work well in a team environment</p>
                    </div>
                </div>
            </div>
            
            <div class="volunteer-cta">
                <h3>Ready to Make a Difference?</h3>
                <p>Join our volunteer family and help us create a better world for animals across India.</p>
                <div class="cta-buttons">
                    <a href="contact.php" class="btn btn-primary">Apply Now</a>
                    <a href="#donate" class="btn btn-secondary">Support Our Work</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Adoption Section -->
    <section id="adopt" class="adoption-section">
        <div class="container">
            <h2>Adopt a Pet</h2>
            <p>Find your perfect companion and give a deserving animal a loving home</p>
            <div class="adoption-grid">
                <div class="adoption-card">
                    <img src="https://images.unsplash.com/photo-1633722715463-d30f4f325e24?fm=jpg&q=60&w=3000&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8Z29sZGVuJTIwcmV0cmlldmVyfGVufDB8fDB8fHww" alt="Buddy - Golden Retriever">
                    <h3>Buddy</h3>
                    <p>Golden Retriever • 2 years • Male</p>
                    <p class="pet-description">Friendly and energetic, perfect for families with kids</p>
                    <a href="contact.php" class="btn btn-primary">Adopt Buddy</a>
                </div>
                <div class="adoption-card">
                    <img src="https://media.os.fressnapf.com/cms/2020/04/Ratgeber-Rassenportrait-Perser-weiss_1200x527.jpg?t=seoimg_703" alt="Luna - Persian Cat">
                    <h3>Luna</h3>
                    <p>Persian Cat • 1 year • Female</p>
                    <p class="pet-description">Calm and loving, enjoys quiet environments</p>
                    <a href="contact.php" class="btn btn-primary">Adopt Luna</a>
                </div>
                <div class="adoption-card">
                    <img src="https://pethelpful.com/.image/w_3840,q_auto:good,c_limit/MTczODE0MTc1NTc0MDA5NDAy/german-shepherd-puppies.jpg" alt="Max - German Shepherd">
                    <h3>Max</h3>
                    <p>German Shepherd • 3 years • Male</p>
                    <p class="pet-description">Loyal and protective, great companion</p>
                    <a href="contact.php" class="btn btn-primary">Adopt Max</a>
                </div>
                <div class="adoption-card">
                    <img src="https://images.unsplash.com/photo-1573865526739-10659fec78a5?w=300&h=250&fit=crop&crop=face&auto=format" alt="Whiskers - Tabby Cat">
                    <h3>Whiskers</h3>
                    <p>Tabby Cat • 6 months • Male</p>
                    <p class="pet-description">Playful kitten, loves to explore</p>
                    <a href="contact.php" class="btn btn-primary">Adopt Whiskers</a>
                </div>
            </div>
            <div class="adoption-cta">
                <h3>Ready to Welcome a New Family Member?</h3>
                <p>Contact us today to start the adoption process</p>
                <a href="contact.php" class="btn btn-large btn-primary">Start Adoption Process</a>
            </div>
        </div>
    </section>

    
    <!-- Pets Assisting People Section -->
    <section id="pets-assisting" class="pets-assisting-section">
        <div class="container">
            <h2>Pets Assisting People</h2>
            <p>Our therapy animal programs bring comfort, healing, and joy to people in hospitals, schools, and rehabilitation centers across India.</p>
            
            <div class="assisting-grid">
                <div class="assisting-card">
                    <div class="assisting-icon">
                        <i class="fas fa-hospital"></i>
                    </div>
                    <h3>Hospital Therapy Programs</h3>
                    <p>Trained therapy dogs and cats visit hospitals to provide emotional support to patients, reduce stress, and speed up recovery. Our animals bring smiles to children's wards, elderly care units, and rehabilitation centers.</p>
                    <ul>
                        <li>Weekly therapy sessions in 15+ hospitals</li>
                        <li>Trained and certified therapy animals</li>
                        <li>Partnership with major healthcare providers</li>
                    </ul>
                </div>
                
                <div class="assisting-card">
                    <div class="assisting-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <h3>School Education Programs</h3>
                    <p>Therapy animals help children with special needs, reduce anxiety, and teach empathy and responsibility. Our programs reach over 50 schools, helping students develop emotional intelligence and social skills.</p>
                    <ul>
                        <li>Reading assistance programs with therapy dogs</li>
                        <li>Special needs support in mainstream schools</li>
                        <li>Animal welfare education for all ages</li>
                    </ul>
                </div>
                
                <div class="assisting-card">
                    <div class="assisting-icon">
                        <i class="fas fa-user-md"></i>
                    </div>
                    <h3>Rehabilitation & Recovery</h3>
                    <p>Assistance animals provide crucial support for people with disabilities, PTSD, and mental health challenges. Our programs match trained animals with individuals who need daily support and companionship.</p>
                    <ul>
                        <li>Service dog training and placement</li>
                        <li>PTSD and anxiety support programs</li>
                        <li>Elderly companion animal services</li>
                    </ul>
                </div>
            </div>
            
            <div class="assisting-impact">
                <h3>Our Impact This Year</h3>
                <div class="impact-stats">
                    <div class="stat-item">
                        <h4>5,000+</h4>
                        <p>People Helped Monthly</p>
                    </div>
                    <div class="stat-item">
                        <h4>85</h4>
                        <p>Therapy Animals Trained</p>
                    </div>
                    <div class="stat-item">
                        <h4>50+</h4>
                        <p>Institutions Served</p>
                    </div>
                </div>
            </div>
            
            <div class="assisting-cta">
                <h3>Get Involved in Our Therapy Programs</h3>
                <p>Whether you're interested in volunteering, donating, or having our therapy animals visit your institution, we'd love to hear from you.</p>
                <div class="cta-buttons">
                    <a href="#contact" class="btn btn-primary">Contact Us</a>
                    <a href="#donate" class="btn btn-secondary">Support These Programs</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Preventing Relinquishment Section -->
    <section id="preventing-relinquishment" class="preventing-relinquishment-section">
        <div class="container">
            <h2>Preventing Pet Relinquishment</h2>
            <p>We believe every pet deserves to stay in their loving home. Our comprehensive programs provide education, resources, and support to help families overcome challenges and keep their beloved pets.</p>
            
            <div class="preventing-grid">
                <div class="preventing-card">
                    <div class="preventing-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <h3>Pet Parent Education</h3>
                    <p>Free educational workshops and resources to help pet owners understand their responsibilities, learn proper training techniques, and address common behavioral issues before they become problems.</p>
                    <ul>
                        <li>Monthly training workshops in 20+ cities</li>
                        <li>Online courses on pet care and behavior</li>
                        <li>Free training guides and video tutorials</li>
                    </ul>
                </div>
                
                <div class="preventing-card">
                    <div class="preventing-icon">
                        <i class="fas fa-hand-holding-medical"></i>
                    </div>
                    <h3>Financial Assistance</h3>
                    <p>Emergency medical funds and subsidized veterinary care for families facing temporary financial hardships, ensuring pets receive the medical care they need without forcing owners to give them up.</p>
                    <ul>
                        <li>Emergency medical fund for critical treatments</li>
                        <li>Subsidized vaccination and sterilization programs</li>
                        <li>Partnership with 100+ veterinary clinics</li>
                    </ul>
                </div>
                
                <div class="preventing-card">
                    <div class="preventing-icon">
                        <i class="fas fa-home"></i>
                    </div>
                    <h3>Housing Support</h3>
                    <p>Working with landlords and housing societies to create pet-friendly policies, and providing resources for pet owners facing housing challenges due to their beloved companions.</p>
                    <ul>
                        <li>Pet-friendly housing advocacy program</li>
                        <li>Landlord education and mediation services</li>
                        <li>Temporary foster care during housing transitions</li>
                    </ul>
                </div>
            </div>
            
            <div class="preventing-impact">
                <h3>Our Impact This Year</h3>
                <div class="impact-stats">
                    <div class="stat-item">
                        <h4>2,500+</h4>
                        <p>Families Supported</p>
                    </div>
                    <div class="stat-item">
                        <h4>85%</h4>
                        <p>Pets Kept in Homes</p>
                    </div>
                    <div class="stat-item">
                        <h4>₹45L</h4>
                        <p>Medical Aid Provided</p>
                    </div>
                </div>
            </div>
            
            <div class="preventing-cta">
                <h3>Need Help Keeping Your Pet?</h3>
                <p>We're here to support you through any challenges. Don't give up on your furry family member - reach out to us today.</p>
                <div class="cta-buttons">
                    <a href="#contact" class="btn btn-primary">Get Support</a>
                    <a href="#donate" class="btn btn-secondary">Support This Program</a>
                </div>
            </div>
        </div>
    </section>

    
    <!-- Contact Section -->
    <section id="contact" class="contact-section">
        <div class="container">
            <div class="contact-image-container">
                <img src="https://img.freepik.com/free-photo/hot-line-contact-us-call-center-search-interface_53876-124009.jpg?semt=ais_hybrid&w=740&q=80&t=20251119" alt="Contact Us" class="contact-main-image">
                <div class="contact-overlay">
                    <h2>Get In Touch</h2>
                    <p>We'd love to hear from you! Whether you want to adopt, volunteer, donate, or just learn more about our work.</p>
                    <div class="contact-buttons">
                        <a href="mailto:info@bharatpets.org" class="btn btn-primary">Email Us</a>
                        <a href="tel:+919876543210" class="btn btn-secondary">Call Us</a>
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
                        <li><a href="about.php#impact">Our Impact</a></li>
                        <li><a href="#donate">Donate</a></li>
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
                        <li><i class="fas fa-map-marker-alt"></i> Head Office, 100 Feet Road, Indiranagar, Bangalore, Karnataka 560038</li>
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

    <script src="script.js"></script>
</body>
</html>
