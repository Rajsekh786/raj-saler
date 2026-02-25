<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RAJ SALER - Business & Shop</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <header>
        <nav>
            <div class="container" style="display: flex; justify-content: space-between; align-items: center;">
                <div class="logo">RAJ SALER</div>
                <ul class="nav-links">
                    <li><a href="#home">Home</a></li>
                    <li><a href="#products">Products</a></li>
                    <li><a href="#about">About</a></li>
                    <li class="user-only" style="display: none;"><a href="#myOrders">My Orders</a></li>
                    <li class="admin-only" style="display: none;"><a href="#adminDashboard">Admin Dashboard</a></li>
                    <li class="store-info-nav" style="margin-left: 15px; font-size: 0.85rem; color: var(--text-color); line-height: 1.2;">
                        <div id="headerLocation">📍 Loading location...</div>
                        <div id="headerContact" style="opacity: 0.8;"></div>
                    </li>
                    <li id="authLinks">
                        <a href="javascript:void(0)" id="loginBtn">Login</a>
                    </li>
                </ul>
                <button id="themeToggle" class="theme-btn">🌙</button>
            </div>
        </nav>
    </header>

    <main id="app">
        <section id="home" class="hero">
            <div class="container">
                <div class="hero-content">
                    <span class="hero-badge">Welcome to Excellence</span>
                    <h1>Modern Solutions for <br><span>Your Business & Life</span></h1>
                    <p>Experience the next generation of digital commerce and expert services at RAJ SALER.</p>
                    <div class="hero-actions">
                        <button class="cta-btn primary" onclick="location.hash='#products'">Explore Shop</button>
                        <button class="cta-btn secondary" onclick="location.hash='#about'">Learn More</button>
                    </div>
                </div>
            </div>
            <div class="hero-visual"></div>
        </section>

        <section id="products" class="grid-section">
            <div class="container">
                <div class="section-header">
                    <h2>Featured Collections</h2>
                    <p>Meticulously crafted for your productivity and growth.</p>
                </div>
                <div id="productList" class="grid">
                    <!-- Products will be loaded here -->
                </div>
            </div>
        </section>

        <!-- About Us Section -->
        <section id="about" class="grid-section alternate-bg">
            <div class="container">
                <div class="section-header">
                    <h2>The RAJ SALER Story</h2>
                    <p>Bridging the gap between ambitious technology and transformative business growth.</p>
                </div>
                <div class="about-grid grid">
                    <div class="card glass">
                        <div class="card-icon">🚀</div>
                        <h3>Innovation First</h3>
                        <p>We leverage the latest digital frameworks to build products that define futures.</p>
                    </div>
                    <div class="card glass">
                        <div class="card-icon">🛡️</div>
                        <h3>Ironclad Security</h3>
                        <p>Your trust is our foundation. We implement banking-grade encryption for all data.</p>
                    </div>
                    <div class="card glass">
                        <div class="card-icon">🤝</div>
                        <h3>Unmatched Support</h3>
                        <p>Our dedicated experts are available 24/7 to ensure your digital continuity.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Customer Order History Section -->
        <section id="myOrders" class="grid-section" style="display: none;">
            <div class="container">
                <h2>My Order History</h2>
                <div class="table-container">
                    <table id="ordersTable">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Product</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Payment Status</th>
                                <th>Payment Method</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody id="ordersBody">
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- Admin Dashboard Section -->
        <section id="adminDashboard" class="grid-section" style="display: none;">
            <div class="container">
                <h2>Admin Dashboard</h2>
                <div class="dashboard-controls">
                    <button class="cta-btn" onclick="showAddProductModal()">Add New Product</button>
                </div>

                <h3>Manage Products</h3>
                <div class="table-container">
                    <table id="adminProductsTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="adminProductsBody">
                        </tbody>
                    </table>
                </div>

                <h3>Total Orders</h3>
                <div class="table-container">
                    <table id="adminOrdersTable">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>User</th>
                                <th>Product</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Payment Status</th>
                                <th>Payment Method</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="adminOrdersBody">
                        </tbody>
                    </table>
                </div>

                <h3>Store Settings</h3>
                <div class="table-container">
                    <form id="settingsForm" style="display: flex; flex-direction: column; gap: 10px; max-width: 500px;">
                        <label for="storeLocationInput">Store Location Address:</label>
                        <textarea id="storeLocationInput" placeholder="Enter store address" required style="padding: 10px; border-radius: 5px; border: 1px solid #ddd;"></textarea>
                        
                        <label for="contactPhoneInput">Contact Phone:</label>
                        <input type="text" id="contactPhoneInput" placeholder="Enter phone number" style="padding: 10px; border-radius: 5px; border: 1px solid #ddd;">
                        
                        <label for="contactEmailInput">Contact Email:</label>
                        <input type="email" id="contactEmailInput" placeholder="Enter email address" style="padding: 10px; border-radius: 5px; border: 1px solid #ddd;">
                        
                        <label for="upiIdInput">UPI ID for Payments:</label>
                        <input type="text" id="upiIdInput" placeholder="Enter UPI ID (e.g. yourname@okaxis)" style="padding: 10px; border-radius: 5px; border: 1px solid #ddd;">
                        
                        <div style="display: flex; gap: 10px;">
                            <button type="submit" class="cta-btn" style="width: fit-content;">Save Settings</button>
                            <button type="button" id="shareLocationBtn" class="cta-btn" style="width: fit-content; background-color: var(--secondary-color);">Share Live Location</button>
                        </div>
                    </form>
                </div>

                <h3>Privacy Policy Options</h3>
                <div class="table-container">
                    <div id="privacyOptionsList" style="display: flex; flex-direction: column; gap: 15px; padding: 10px;">
                        <!-- Privacy toggles will be loaded here -->
                    </div>
                </div>
            </div>
        </section>

        <!-- Add/Edit Product Modal -->
        <div id="productModal" class="modal">
            <div class="modal-content">
                <span class="close" onclick="closeProductModal()">&times;</span>
                <h2 id="productModalTitle">Add Product</h2>
                <form id="productForm">
                    <input type="hidden" id="prodId">
                    <input type="text" id="prodName" placeholder="Product Name" required>
                    <textarea id="prodDesc" placeholder="Description"></textarea>
                    <input type="number" step="0.01" id="prodPrice" placeholder="Price" required>
                    <input type="text" id="prodCategory" placeholder="Category">
                    <input type="number" id="prodStock" placeholder="Stock">
                    <label for="prodImage">Product Photo:</label>
                    <input type="file" id="prodImage" accept="image/*" style="margin-bottom: 10px;">
                    <input type="hidden" id="existingImageUrl">
                    <button type="submit" class="cta-btn">Save Product</button>
                </form>
            </div>
        </div>

        <!-- Auth Modal -->
        <div id="authModal" class="modal">
            <div class="modal-content">
                <span class="close">&times;</span>
                <div id="loginFormContainer">
                    <h2>Login</h2>
                    <form id="loginForm">
                        <input type="email" id="loginEmail" placeholder="Email" required>
                        <input type="password" id="loginPassword" placeholder="Password" required>
                        <button type="submit" class="cta-btn">Login</button>
                    </form>
                    <p>Don't have an account? <a href="javascript:void(0)" id="showRegister">Register here</a></p>
                </div>
                <div id="registerFormContainer" style="display: none;">
                    <h2>Register</h2>
                    <form id="registerForm">
                        <input type="text" id="regUsername" placeholder="Username" required>
                        <input type="email" id="regEmail" placeholder="Email" required>
                        <input type="password" id="regPassword" placeholder="Password" required>
                        <button type="submit" class="cta-btn">Register</button>
                    </form>
                    <p>Already have an account? <a href="javascript:void(0)" id="showLogin">Login here</a></p>
                </div>
            </div>
        </div>
    </main>

    <footer id="contact">
        <div class="container">
            <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); text-align: left; gap: 4rem;">
                <div>
                    <h3>RAJ SALER</h3>
                    <p>Empowering your digital journey.</p>
                </div>
                <div>
                    <h3>Quick Links</h3>
                    <ul style="list-style: none;">
                        <li><a href="#home" style="color: white; text-decoration: none;">Home</a></li>
                        <li><a href="#products" style="color: white; text-decoration: none;">Shop</a></li>
                        <li><a href="#about" style="color: white; text-decoration: none;">About</a></li>
                    </ul>
                </div>
                <div>
                    <h3>Connect</h3>
                    <p><a href="javascript:void(0)" onclick="openPrivacyPolicy()" style="color: white; text-decoration: none;">Privacy Policy</a></p>
                    <div style="display: flex; gap: 1rem; margin-top: 1rem; font-size: 1.5rem;">
                        <span>📱</span> <span>📧</span> <span>📍</span>
                    </div>
                </div>
            </div>
            <div style="margin-top: 3rem; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 2rem;">
                <p>&copy; 2026 RAJ SALER. All rights reserved. Built with excellence.</p>
            </div>
        </div>
    </footer>

    <!-- Privacy Policy Modal -->
    <div id="privacyModal" class="modal">
        <div class="modal-content" style="max-width: 800px;">
            <span class="close" onclick="closePrivacyPolicy()">&times;</span>
            <h2>Privacy Policy</h2>
            <div id="privacyContent" style="max-height: 400px; overflow-y: auto; text-align: left; padding: 20px;">
                <p><strong>1. Information Collection:</strong> We collect information you provide when registering and placing orders.</p>
                <p><strong>2. Usage:</strong> Your data is used for order fulfillment and account management.</p>
                <p><strong>3. Security:</strong> We use industry-standard encryption to protect your password and sensitive data.</p>
                <p><strong>4. Cookies:</strong> We use local storage to maintain your theme preferences and login session.</p>
                <p><strong>5. Third Parties:</strong> We do not sell or share your personal data with third parties.</p>
            </div>
        </div>
    </div>

    <!-- UPI QR Modal -->
    <div id="qrModal" class="modal">
        <div class="modal-content" style="text-align: center;">
            <span class="close" onclick="closeQRModal()">&times;</span>
            <h2 id="qrTitle">Take Payment</h2>
            <p id="qrMessage">Scan this QR code to pay via UPI</p>
            <div id="qrContainer" style="margin: 20px 0;">
                <!-- QR Code image will be injected here -->
            </div>
            <p style="font-size: 1.2rem; font-weight: bold; color: var(--primary-color);" id="qrUpiId"></p>
            <p style="font-size: 0.9rem; margin-top: 10px;">Amount: <span id="qrAmount"></span></p>
            <button onclick="closeQRModal()" class="cta-btn">Close</button>
        </div>
    </div>

    <!-- Review Modal -->
    <div id="reviewModal" class="modal">
        <div class="modal-content" style="max-width: 700px;">
            <span class="close" onclick="closeReviewModal()">&times;</span>
            <div id="reviewModalHeader" style="margin-bottom: 1.5rem;">
                <h2 id="reviewModalTitle" style="margin-bottom: 0.5rem;">Product Reviews</h2>
                <div id="reviewStats"></div>
            </div>
            
            <div id="reviewsList" style="max-height: 400px; overflow-y: auto; margin-bottom: 1.5rem; padding-right: 10px;">
                <!-- Reviews will be loaded here -->
            </div>

            <div class="review-form-section" id="reviewFormSection" style="display: none;">
                <hr style="margin: 1.5rem 0; border: none; border-top: 1px solid var(--glass-border);">
                <h3 style="margin-bottom: 1rem;">Share Your Experience</h3>
                <form id="reviewForm">
                    <input type="hidden" id="reviewProductId">
                    <div class="rating-input-group">
                        <span class="rating-label">Rate this product</span>
                        <div id="ratingInput" class="star-rating interactive">
                            <i class="far fa-star" data-value="1"></i>
                            <i class="far fa-star" data-value="2"></i>
                            <i class="far fa-star" data-value="3"></i>
                            <i class="far fa-star" data-value="4"></i>
                            <i class="far fa-star" data-value="5"></i>
                        </div>
                        <input type="hidden" id="selectedRating" value="0">
                    </div>

                    <div class="form-group" style="margin-bottom: 1rem;">
                        <label for="reviewComment">Your Feedback</label>
                        <textarea id="reviewComment" rows="3" placeholder="What did you like or dislike?" style="width: 100%; padding: 0.75rem; border-radius: var(--radius-sm); border: 1px solid var(--glass-border); background: var(--bg-surface); color: var(--text-main);"></textarea>
                    </div>

                    <div class="form-group">
                        <label for="reviewImage">Add Photo</label>
                        <input type="file" id="reviewImage" accept="image/*" style="display: block; margin-top: 0.5rem;">
                    </div>

                    <button type="submit" class="cta-btn primary" style="width: 100%; margin-top: 1.5rem;">Post Review</button>
                </form>
            </div>
            
            <div id="loginToReview" style="display: none; text-align: center; padding: 1.5rem;">
                <p>Please <button class="btn-link" style="background: none; border: none; color: var(--primary); cursor: pointer; text-decoration: underline; font: inherit;" onclick="openAuthModal()">login</button> to share your review.</p>
            </div>
        </div>
    </div>

    <script src="app.js"></script>
</body>

</html>