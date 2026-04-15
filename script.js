// Mobile Navigation Toggle
document.addEventListener('DOMContentLoaded', function() {
    const hamburger = document.querySelector('.hamburger');
    const navMenu = document.querySelector('.nav-menu');

    hamburger.addEventListener('click', function() {
        hamburger.classList.toggle('active');
        navMenu.classList.toggle('active');
    });

    // Close mobile menu when clicking on a link
    document.querySelectorAll('.nav-menu a').forEach(link => {
        link.addEventListener('click', () => {
            hamburger.classList.remove('active');
            navMenu.classList.remove('active');
        });
    });
});

// Donation Form Interaction
document.addEventListener('DOMContentLoaded', function() {
    const amountButtons = document.querySelectorAll('.amount-btn');
    const customAmountInput = document.getElementById('customAmount');
    const donationForm = document.getElementById('donationForm');

    // Handle amount button clicks
    amountButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Remove active class from all buttons
            amountButtons.forEach(btn => btn.classList.remove('active'));
            
            // Add active class to clicked button
            this.classList.add('active');
            
            // Set the custom amount input value
            customAmountInput.value = this.dataset.amount;
        });
    });

    // Clear active class when typing in custom amount
    customAmountInput.addEventListener('input', function() {
        amountButtons.forEach(btn => btn.classList.remove('active'));
    });

    // Form submission
    if (donationForm) {
        donationForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Validate amount
            const amount = customAmountInput.value;
            if (!amount || amount < 100) {
                alert('Please enter a minimum donation amount of ₹100');
                return;
            }

            // Get form data
            const formData = new FormData(this);
            
            // Show loading state
            const submitButton = this.querySelector('button[type="submit"]');
            const originalText = submitButton.textContent;
            submitButton.textContent = 'Processing...';
            submitButton.disabled = true;

            // Simulate form submission (replace with actual submission)
            setTimeout(() => {
                // Success message
                const successMessage = document.createElement('div');
                successMessage.style.cssText = `
                    background: #28a745;
                    color: white;
                    padding: 20px;
                    border-radius: 8px;
                    margin-bottom: 20px;
                    border: 1px solid #28a745;
                    text-align: center;
                    font-size: 16px;
                    font-weight: 500;
                    box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
                `;
                successMessage.innerHTML = `
                    <strong>✓ Donation Initiated Successfully!</strong><br>
                    Thank you for your generous donation of ₹${amount}. Redirecting to payment page...
                `;
                
                // Insert success message before the form
                this.parentNode.insertBefore(successMessage, this);
                
                // Reset form
                this.reset();
                amountButtons.forEach(btn => btn.classList.remove('active'));
                
                // Reset button
                submitButton.textContent = originalText;
                submitButton.disabled = false;
                
                // Scroll to success message
                successMessage.scrollIntoView({ behavior: 'smooth', block: 'center' });
                
                // Remove success message after 5 seconds
                setTimeout(() => {
                    successMessage.remove();
                }, 5000);
                
                // Log the donation (replace with actual backend call)
                console.log('Donation Form Submission:', {
                    amount: amount,
                    formData: Object.fromEntries(formData),
                    timestamp: new Date().toISOString()
                });
                
            }, 2000);
        });
    }
});

// Smooth Scrolling for Navigation Links
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            // Skip dropdown menu items
            if (this.closest('.dropdown-menu')) {
                return;
            }
            
            const targetId = this.getAttribute('href').substring(1);
            const targetSection = document.getElementById(targetId);
            
            if (targetSection) {
                e.preventDefault();
                const headerHeight = document.querySelector('.header') ? document.querySelector('.header').offsetHeight : 80;
                const targetPosition = targetSection.offsetTop - headerHeight;
                
                window.scrollTo({
                    top: targetPosition,
                    behavior: 'smooth'
                });
            }
        });
    });
});

// Scroll to Top Button
window.addEventListener('scroll', function() {
    const scrollToTop = document.querySelector('.scroll-to-top');
    if (scrollToTop) {
        if (window.pageYOffset > 300) {
            scrollToTop.style.display = 'block';
        } else {
            scrollToTop.style.display = 'none';
        }
    }
});

// Create scroll to top button if it doesn't exist
document.addEventListener('DOMContentLoaded', function() {
    if (!document.querySelector('.scroll-to-top')) {
        const scrollBtn = document.createElement('button');
        scrollBtn.className = 'scroll-to-top';
        scrollBtn.innerHTML = '<i class="fas fa-arrow-up"></i>';
        scrollBtn.style.cssText = `
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 50px;
            height: 50px;
            background: #2c5aa0;
            color: white;
            border: none;
            border-radius: 50%;
            cursor: pointer;
            display: none;
            z-index: 1000;
            transition: all 0.3s;
            font-size: 18px;
        `;
        
        scrollBtn.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });

        scrollBtn.addEventListener('mouseenter', function() {
            this.style.background = '#ff6b35';
            this.style.transform = 'scale(1.1)';
        });

        scrollBtn.addEventListener('mouseleave', function() {
            this.style.background = '#2c5aa0';
            this.style.transform = 'scale(1)';
        });

        document.body.appendChild(scrollBtn);
    }
});

// Form Validation Enhancements
document.addEventListener('DOMContentLoaded', function() {
    const inputs = document.querySelectorAll('input[required]');
    
    inputs.forEach(input => {
        input.addEventListener('blur', function() {
            validateField(this);
        });

        input.addEventListener('input', function() {
            if (this.classList.contains('error')) {
                validateField(this);
            }
        });
    });
});

function validateField(field) {
    const value = field.value.trim();
    let isValid = true;
    let errorMessage = '';

    // Remove existing error message
    const existingError = field.parentNode.querySelector('.error-message');
    if (existingError) {
        existingError.remove();
    }

    field.classList.remove('error');

    // Validation rules
    if (field.hasAttribute('required') && !value) {
        isValid = false;
        errorMessage = 'This field is required';
    } else if (field.type === 'email' && value && !isValidEmail(value)) {
        isValid = false;
        errorMessage = 'Please enter a valid email address';
    } else if (field.type === 'tel' && value && !isValidPhone(value)) {
        isValid = false;
        errorMessage = 'Please enter a valid phone number';
    } else if (field.name === 'pincode' && value && !isValidPincode(value)) {
        isValid = false;
        errorMessage = 'Please enter a valid 6-digit PIN code';
    }

    // Show error if invalid
    if (!isValid) {
        field.classList.add('error');
        const errorDiv = document.createElement('div');
        errorDiv.className = 'error-message';
        errorDiv.textContent = errorMessage;
        errorDiv.style.cssText = `
            color: #e74c3c;
            font-size: 14px;
            margin-top: 5px;
        `;
        field.parentNode.appendChild(errorDiv);
    }

    return isValid;
}

function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

function isValidPhone(phone) {
    const phoneRegex = /^[6-9]\d{9}$/;
    return phoneRegex.test(phone.replace(/\s/g, ''));
}

function isValidPincode(pincode) {
    const pincodeRegex = /^\d{6}$/;
    return pincodeRegex.test(pincode);
}

// Add CSS styles for validation
const validationStyles = document.createElement('style');
validationStyles.textContent = `
    input.error {
        border-color: #e74c3c !important;
        box-shadow: 0 0 0 2px rgba(231, 76, 60, 0.2) !important;
    }
    
    input:focus {
        outline: none;
        border-color: #2c5aa0 !important;
        box-shadow: 0 0 0 2px rgba(44, 90, 160, 0.2) !important;
    }
`;
document.head.appendChild(validationStyles);

// Animate elements on scroll
document.addEventListener('DOMContentLoaded', function() {
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);

    // Observe all cards and sections
    const animateElements = document.querySelectorAll('.impact-card, .involved-card, .story-card, section');
    animateElements.forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(30px)';
        el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(el);
    });
});

// Currency formatting for donation amounts
document.addEventListener('DOMContentLoaded', function() {
    const customAmount = document.getElementById('customAmount');
    
    if (customAmount) {
        customAmount.addEventListener('input', function(e) {
            // Remove any non-numeric characters
            let value = e.target.value.replace(/[^\d]/g, '');
            
            // Ensure minimum value
            if (value && parseInt(value) < 100) {
                value = '100';
            }
            
            e.target.value = value;
        });
    }
});

// Contact Form Functionality
document.addEventListener('DOMContentLoaded', function() {
    const contactForm = document.getElementById('contactForm');
    
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Get form values by name
            const name = this.elements['name'].value.trim();
            const email = this.elements['email'].value.trim();
            const phone = this.elements['phone'].value.trim();
            const subject = this.elements['subject'].value;
            const message = this.elements['message'].value.trim();
            
            // Validation
            let isValid = true;
            let errorMessage = '';
            
            if (!name) {
                errorMessage = 'Please enter your name';
                isValid = false;
            } else if (!email || !isValidEmail(email)) {
                errorMessage = 'Please enter a valid email address';
                isValid = false;
            } else if (!subject) {
                errorMessage = 'Please select a subject';
                isValid = false;
            } else if (!message) {
                errorMessage = 'Please enter your message';
                isValid = false;
            } else if (message.length < 10) {
                errorMessage = 'Please enter at least 10 characters in your message';
                isValid = false;
            }
            
            if (!isValid) {
                alert(errorMessage);
                return;
            }
            
            // Show loading state
            const submitButton = this.querySelector('button[type="submit"]');
            const originalText = submitButton.textContent;
            submitButton.textContent = 'Sending...';
            submitButton.disabled = true;
            
            // Simulate form submission (replace with actual backend submission)
            setTimeout(() => {
                // Success message
                const successMessage = document.createElement('div');
                successMessage.style.cssText = `
                    background: #28a745;
                    color: white;
                    padding: 20px;
                    border-radius: 8px;
                    margin-bottom: 20px;
                    border: 1px solid #28a745;
                    text-align: center;
                    font-size: 16px;
                    font-weight: 500;
                    box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
                `;
                successMessage.innerHTML = `
                    <strong>✓ Message Sent Successfully!</strong><br>
                    Thank you for contacting us. We'll get back to you within 24 hours.
                `;
                
                // Insert success message before the form
                this.parentNode.insertBefore(successMessage, this);
                
                // Reset form
                this.reset();
                
                // Reset button
                submitButton.textContent = originalText;
                submitButton.disabled = false;
                
                // Scroll to success message
                successMessage.scrollIntoView({ behavior: 'smooth', block: 'center' });
                
                // Remove success message after 5 seconds
                setTimeout(() => {
                    successMessage.remove();
                }, 5000);
                
                // Log the submission (replace with actual backend call)
                console.log('Contact Form Submission:', {
                    name,
                    email,
                    phone,
                    subject,
                    message,
                    timestamp: new Date().toISOString()
                });
                
            }, 1500);
        });
    }
});

// Payment method selection
document.addEventListener('DOMContentLoaded', function() {
    const paymentOptions = document.querySelectorAll('input[name="payment_method"]');
    
    paymentOptions.forEach(option => {
        option.addEventListener('change', function() {
            // Remove active class from all payment option labels
            document.querySelectorAll('.payment-option').forEach(label => {
                label.style.borderColor = '#ddd';
                label.style.background = 'white';
            });
            
            // Add active class to selected payment option
            const selectedLabel = this.closest('.payment-option');
            if (selectedLabel) {
                selectedLabel.style.borderColor = '#2c5aa0';
                selectedLabel.style.background = '#f0f7ff';
            }
        });
    });
});
