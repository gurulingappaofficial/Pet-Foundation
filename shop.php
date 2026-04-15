<?php
// Shop page has been disabled
// Redirecting to homepage as shop is no longer available
header("Location: index.php");
exit();
?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop - Bharat Pets Foundation</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .shop-hero {
            background: linear-gradient(rgba(44, 90, 160, 0.8), rgba(44, 90, 160, 0.8)),
                        url('https://images.unsplash.com/photo-1548199973-03cce0bbc87b?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 100px 0;
            text-align: center;
        }

        .shop-hero h1 {
            font-size: 42px;
            margin-bottom: 20px;
        }

        .shop-hero p {
            font-size: 18px;
            max-width: 600px;
            margin: 0 auto 30px;
            opacity: 0.9;
        }

        .shop-section {
            padding: 80px 0;
            background: #f8f9fa;
        }

        .shop-filters {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 40px;
            flex-wrap: wrap;
        }

        .filter-btn {
            padding: 10px 25px;
            border: 2px solid #2c5aa0;
            background: white;
            color: #2c5aa0;
            border-radius: 50px;
            cursor: pointer;
            transition: all 0.3s;
            font-weight: 500;
        }

        .filter-btn:hover,
        .filter-btn.active {
            background: #2c5aa0;
            color: white;
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-bottom: 50px;
        }

        .product-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }

        .product-card:hover {
            transform: translateY(-5px);
        }

        .product-image {
            width: 100%;
            height: 250px;
            object-fit: cover;
            background: #f0f0f0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #666;
            font-size: 14px;
        }

        .product-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: #ff6b35;
            color: white;
            padding: 5px 15px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 600;
        }

        .product-info {
            padding: 25px;
        }

        .product-category {
            color: #666;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .product-name {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 10px;
            color: #2c5aa0;
        }

        .product-description {
            color: #666;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 15px;
        }

        .product-price {
            font-size: 24px;
            font-weight: 600;
            color: #ff6b35;
            margin-bottom: 20px;
        }

        .product-actions {
            display: flex;
            gap: 10px;
        }

        .btn-cart {
            flex: 1;
            padding: 12px;
            background: #2c5aa0;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            transition: background 0.3s;
        }

        .btn-cart:hover {
            background: #1e3d6f;
        }

        .btn-wishlist {
            width: 45px;
            height: 45px;
            border: 2px solid #ddd;
            background: white;
            border-radius: 8px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
        }

        .btn-wishlist:hover {
            border-color: #ff6b35;
            color: #ff6b35;
        }

        .cart-summary {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: #2c5aa0;
            color: white;
            padding: 15px 25px;
            border-radius: 50px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
            cursor: pointer;
            transition: all 0.3s;
            z-index: 1000;
        }

        .cart-summary:hover {
            background: #1e3d6f;
            transform: translateY(-2px);
        }

        .cart-count {
            background: #ff6b35;
            color: white;
            width: 25px;
            height: 25px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            margin-left: 10px;
        }

        .empty-cart {
            text-align: center;
            padding: 60px 20px;
            color: #666;
        }

        .empty-cart i {
            font-size: 64px;
            margin-bottom: 20px;
            opacity: 0.5;
        }

        @media (max-width: 768px) {
            .shop-hero h1 {
                font-size: 32px;
            }

            .products-grid {
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
                gap: 20px;
            }

            .cart-summary {
                bottom: 20px;
                right: 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Header (same as index.php) -->
    <header class="header">
        <div class="container">
            <div class="header-top">
                <div class="logo">
                    <i class="fas fa-paw"></i>
                    <span>Bharat Pets Foundation</span>
                </div>
                <div class="header-info">
                    <span><i class="fas fa-phone"></i> +91 98765 43210</span>
                    <span><i class="fas fa-envelope"></i> info@bharatpets.org</span>
                </div>
            </div>
            <nav class="navbar">
                <ul class="nav-menu">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="index.php#involved">Get Involved</a></li>
                    <li><a href="shop.php" class="active">Shop</a></li>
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

    <!-- Shop Hero Section -->
    <section class="shop-hero">
        <div class="container">
            <h1>Shop for a Cause</h1>
            <p>Every purchase helps us continue our mission to create a better world for pets and the people who love them across India.</p>
            <div class="hero-buttons">
                <a href="#products" class="btn btn-secondary">Browse Products</a>
                <a href="index.php#donate" class="btn btn-primary">Make a Donation</a>
            </div>
        </div>
    </section>

    <!-- Shop Section -->
    <section id="products" class="shop-section">
        <div class="container">
            <div class="shop-filters">
                <button class="filter-btn active" data-category="all">All Products</button>
                <button class="filter-btn" data-category="Accessories">Accessories</button>
                <button class="filter-btn" data-category="Toys">Toys</button>
                <button class="filter-btn" data-category="Grooming">Grooming</button>
                <button class="filter-btn" data-category="Furniture">Furniture</button>
                <button class="filter-btn" data-category="Travel">Travel</button>
            </div>

            <div class="products-grid">
                <?php if (empty($products)): ?>
                    <div class="empty-cart">
                        <i class="fas fa-shopping-bag"></i>
                        <h3>No products available</h3>
                        <p>Check back soon for new products!</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($products as $product): ?>
                        <div class="product-card" data-category="<?php echo htmlspecialchars($product['category']); ?>">
                            <div style="position: relative;">
                                <div class="product-image">
                                    <?php if ($product['image']): ?>
                                        <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                                    <?php else: ?>
                                        <i class="fas fa-box" style="font-size: 48px; opacity: 0.3;"></i>
                                    <?php endif; ?>
                                </div>
                                <?php if ($product['featured']): ?>
                                    <span class="product-badge">Featured</span>
                                <?php endif; ?>
                            </div>
                            <div class="product-info">
                                <div class="product-category"><?php echo htmlspecialchars($product['category']); ?></div>
                                <h3 class="product-name"><?php echo htmlspecialchars($product['name']); ?></h3>
                                <p class="product-description"><?php echo htmlspecialchars(substr($product['description'], 0, 100)); ?>...</p>
                                <div class="product-price">₹<?php echo number_format($product['price'], 2); ?></div>
                                <div class="product-actions">
                                    <button class="btn-cart" onclick="addToCart(<?php echo $product['id']; ?>)">
                                        <i class="fas fa-shopping-cart"></i> Add to Cart
                                    </button>
                                    <button class="btn-wishlist" onclick="addToWishlist(<?php echo $product['id']; ?>)">
                                        <i class="far fa-heart"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Cart Summary -->
    <div class="cart-summary" onclick="viewCart()">
        <i class="fas fa-shopping-cart"></i>
        <span>Cart</span>
        <span class="cart-count" id="cartCount">0</span>
    </div>

    <!-- Footer (same as index.php) -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <div class="footer-logo">
                        <i class="fas fa-paw"></i>
                        <span>Bharat Pets Foundation</span>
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
                        <li><a href="shop.php">Shop</a></li>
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
        // Shopping Cart functionality
        let cart = JSON.parse(localStorage.getItem('petShopCart')) || [];
        let wishlist = JSON.parse(localStorage.getItem('petShopWishlist')) || [];

        // Update cart count
        function updateCartCount() {
            const cartCount = document.getElementById('cartCount');
            if (cartCount) {
                const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
                cartCount.textContent = totalItems;
            }
        }

        // Add to cart
        function addToCart(productId) {
            const existingItem = cart.find(item => item.id === productId);
            
            if (existingItem) {
                existingItem.quantity += 1;
            } else {
                cart.push({
                    id: productId,
                    quantity: 1
                });
            }
            
            localStorage.setItem('petShopCart', JSON.stringify(cart));
            updateCartCount();
            showNotification('Product added to cart!');
        }

        // Add to wishlist
        function addToWishlist(productId) {
            if (!wishlist.includes(productId)) {
                wishlist.push(productId);
                localStorage.setItem('petShopWishlist', JSON.stringify(wishlist));
                showNotification('Product added to wishlist!');
            } else {
                showNotification('Product already in wishlist!');
            }
        }

        // View cart
        function viewCart() {
            alert('Cart functionality would be implemented here. Total items: ' + cart.reduce((sum, item) => sum + item.quantity, 0));
        }

        // Show notification
        function showNotification(message) {
            const notification = document.createElement('div');
            notification.textContent = message;
            notification.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                background: #27ae60;
                color: white;
                padding: 15px 25px;
                border-radius: 8px;
                box-shadow: 0 5px 20px rgba(0,0,0,0.2);
                z-index: 10000;
                animation: slideIn 0.3s ease;
            `;
            
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.remove();
            }, 3000);
        }

        // Filter products
        document.addEventListener('DOMContentLoaded', function() {
            const filterButtons = document.querySelectorAll('.filter-btn');
            const productCards = document.querySelectorAll('.product-card');
            
            filterButtons.forEach(button => {
                button.addEventListener('click', function() {
                    // Remove active class from all buttons
                    filterButtons.forEach(btn => btn.classList.remove('active'));
                    this.classList.add('active');
                    
                    const category = this.dataset.category;
                    
                    productCards.forEach(card => {
                        if (category === 'all' || card.dataset.category === category) {
                            card.style.display = 'block';
                        } else {
                            card.style.display = 'none';
                        }
                    });
                });
            });
            
            // Initialize cart count
            updateCartCount();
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

        // Add CSS animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes slideIn {
                from {
                    transform: translateX(100%);
                    opacity: 0;
                }
                to {
                    transform: translateX(0);
                    opacity: 1;
                }
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>
