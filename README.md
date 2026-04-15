# Bharat Pets Foundation Website

An Indian adaptation of the Pets Foundation website, built with HTML, CSS, PHP, and MySQL. This website provides a platform for pet adoption, donations, volunteer opportunities, and a shop for pet-related products.

## Features

- **Responsive Design**: Works seamlessly on desktop, tablet, and mobile devices
- **Indian Localization**: Content adapted for Indian context with INR currency
- **Donation Processing**: Secure donation handling with multiple payment methods
- **Pet Adoption**: Browse and apply for pet adoption
- **Volunteer Management**: Sign up and manage volunteer applications
- **Online Shop**: E-commerce functionality for pet products
- **Contact System**: Contact forms with database integration
- **Newsletter Subscription**: Email newsletter management

## File Structure

```
pets/
├── index.php              # Main homepage
├── about.php              # About us page
├── shop.php               # Online shop
├── contact.php            # Contact page with form
├── process_donation.php   # Donation processing backend
├── database_setup.sql     # Database schema and sample data
├── style.css              # Main stylesheet
├── script.js              # JavaScript functionality
└── README.md              # This file
```

## Database Setup

1. Create a MySQL database named `bharat_pets_foundation`
2. Import the `database_setup.sql` file to create all necessary tables
3. Update database credentials in PHP files if needed

### Database Tables

- `donations` - Donation records and transactions
- `rescue_centres` - Information about rescue centres
- `success_stories` - Pet adoption success stories
- `events` - Foundation events and activities
- `volunteers` - Volunteer applications and records
- `newsletter_subscribers` - Newsletter subscribers
- `contact_messages` - Contact form submissions
- `adoption_applications` - Pet adoption applications
- `shop_products` - E-commerce products
- `orders` - Shop orders
- `order_items` - Order line items

## Configuration

### Database Settings

Update the database connection details in PHP files:

```php
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'bharat_pets_foundation';
```

### Payment Gateway Integration

The donation system currently simulates payment gateway redirects. To integrate with real payment gateways:

1. Update `process_donation.php` with actual API credentials
2. Implement webhook handling for payment confirmations
3. Add proper error handling and retry mechanisms

## Features Breakdown

### Main Homepage (index.php)
- Hero section with call-to-action
- Impact statistics
- Get involved section (adopt, volunteer, donate)
- Donation form with INR amounts
- Success stories carousel
- Newsletter signup
- Footer with navigation

### Shop Page (shop.php)
- Product catalog with categories
- Shopping cart functionality
- Wishlist management
- Product filtering
- Local storage for cart persistence

### Contact Page (contact.php)
- Contact form with validation
- Multiple message types
- FAQ section
- Office hours and contact information
- Social media links

### About Page (about.php)
- Mission and vision
- Core values
- Team information
- Organization timeline
- Impact statistics

### Donation Processing (process_donation.php)
- Form validation and sanitization
- Transaction ID generation
- Database insertion
- Payment method routing
- Error handling

## Installation Instructions

1. **Web Server Setup**
   - Install Apache/Nginx with PHP support
   - Ensure PHP extensions: mysqli, json, session

2. **Database Setup**
   ```sql
   CREATE DATABASE bharat_pets_foundation;
   USE bharat_pets_foundation;
   SOURCE database_setup.sql;
   ```

3. **File Upload**
   - Upload all files to your web server directory
   - Ensure proper file permissions (755 for directories, 644 for files)

4. **Configuration**
   - Update database credentials in PHP files
   - Configure email settings for notifications
   - Set up payment gateway credentials

5. **Testing**
   - Test all forms and functionality
   - Verify database connections
   - Check responsive design on different devices

## Security Considerations

- Input validation and sanitization implemented
- SQL injection prevention using prepared statements
- XSS protection with output escaping
- CSRF protection for forms (to be implemented)
- File upload restrictions (if implemented)

## Browser Compatibility

- Chrome 60+
- Firefox 55+
- Safari 12+
- Edge 79+

## Mobile Responsiveness

- Mobile-first design approach
- Touch-friendly interface
- Optimized images and performance
- Hamburger menu for navigation

## Performance Optimization

- CSS and JavaScript minification recommended
- Image optimization for web
- Lazy loading for images (to be implemented)
- Caching headers configuration

## Future Enhancements

- Admin panel for content management
- User authentication system
- Real-time chat support
- Mobile app development
- API integration for third-party services
- Advanced analytics and reporting

## Support

For technical support or questions:
- Email: info@bharatpets.org
- Phone: +91 98765 43210
- Website: www.bharatpets.org

## License

This project is licensed under the MIT License.

## Contributing

1. Fork the repository
2. Create a feature branch
3. Commit your changes
4. Push to the branch
5. Create a Pull Request

## Acknowledgments

- Original Pets Foundation UK for inspiration
- Font Awesome for icons
- Unsplash for stock images
- Open source community for tools and libraries
