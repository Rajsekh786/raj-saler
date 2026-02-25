// app.js - Main frontend logic for RAJ SALER

document.addEventListener('DOMContentLoaded', () => {
    initTheme();
    initAuth();
    handleNavigation();
    loadProducts();
    setupProductForm();
    loadStoreSettings();
    initSettingsForm();
    initShareLocation();
    initScrollAnimations();
});

// Navigation Handling
function handleNavigation() {
    const sections = ['home', 'products', 'about', 'myOrders', 'adminDashboard'];

    const navigate = () => {
        const hash = window.location.hash.replace('#', '') || 'home';
        sections.forEach(id => {
            const el = document.getElementById(id);
            if (el) el.style.display = (id === hash) ? 'block' : 'none';
        });

        if (hash === 'myOrders') loadUserOrders();
        if (hash === 'adminDashboard') loadAdminDashboard();
    };

    window.addEventListener('hashchange', navigate);
    navigate();
}

// Theme Management
function initTheme() {
    const themeBtn = document.getElementById('themeToggle');
    const currentTheme = localStorage.getItem('theme') || 'light';

    document.documentElement.setAttribute('data-theme', currentTheme);
    themeBtn.textContent = currentTheme === 'dark' ? '☀️' : '🌙';

    themeBtn.addEventListener('click', () => {
        const theme = document.documentElement.getAttribute('data-theme');
        const newTheme = theme === 'light' ? 'dark' : 'light';

        document.documentElement.setAttribute('data-theme', newTheme);
        localStorage.setItem('theme', newTheme);
        themeBtn.textContent = newTheme === 'dark' ? '☀️' : '🌙';
    });
}

// Authentication Management
function initAuth() {
    const modal = document.getElementById('authModal');
    const loginBtn = document.getElementById('loginBtn');
    const closeBtn = document.querySelector('#authModal .close');
    const showRegister = document.getElementById('showRegister');
    const showLogin = document.getElementById('showLogin');
    const loginContainer = document.getElementById('loginFormContainer');
    const registerContainer = document.getElementById('registerFormContainer');
    const loginForm = document.getElementById('loginForm');
    const registerForm = document.getElementById('registerForm');

    updateAuthUI();

    loginBtn?.addEventListener('click', () => modal.style.display = 'block');
    if (closeBtn) closeBtn.onclick = () => modal.style.display = 'none';
    window.onclick = (event) => { if (event.target == modal) modal.style.display = 'none'; };

    showRegister.onclick = () => {
        loginContainer.style.display = 'none';
        registerContainer.style.display = 'block';
    };
    showLogin.onclick = () => {
        registerContainer.style.display = 'none';
        loginContainer.style.display = 'block';
    };

    loginForm.onsubmit = async (e) => {
        e.preventDefault();
        const email = document.getElementById('loginEmail').value;
        const password = document.getElementById('loginPassword').value;

        try {
            const response = await fetch('api/login.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ email, password })
            });
            const data = await response.json();
            if (response.ok) {
                localStorage.setItem('user', JSON.stringify(data.user));
                modal.style.display = 'none';
                updateAuthUI();
                alert('Login successful!');
                window.location.hash = '#home';
            } else {
                alert(data.message);
            }
        } catch (err) {
            console.error(err);
            alert('An error occurred during login.');
        }
    };

    registerForm.onsubmit = async (e) => {
        e.preventDefault();
        const username = document.getElementById('regUsername').value;
        const email = document.getElementById('regEmail').value;
        const password = document.getElementById('regPassword').value;

        try {
            const response = await fetch('api/register.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ username, email, password })
            });
            const data = await response.json();
            if (response.ok) {
                alert('Registration successful! Please login.');
                showLogin.click();
            } else {
                alert(data.message);
            }
        } catch (err) {
            console.error(err);
            alert('An error occurred during registration.');
        }
    };
}

function updateAuthUI() {
    const authLinks = document.getElementById('authLinks');
    const user = JSON.parse(localStorage.getItem('user'));
    const userOnlyLinks = document.querySelectorAll('.user-only');
    const adminOnlyLinks = document.querySelectorAll('.admin-only');

    if (user) {
        userOnlyLinks.forEach(el => el.style.display = 'block');
        if (user.role === 'admin') adminOnlyLinks.forEach(el => el.style.display = 'block');

        authLinks.innerHTML = `
            <div class="user-info">
                <span>Welcome, ${user.username}</span>
                <a href="javascript:void(0)" class="logout-btn" onclick="logout()">Logout</a>
            </div>
        `;
    } else {
        userOnlyLinks.forEach(el => el.style.display = 'none');
        adminOnlyLinks.forEach(el => el.style.display = 'none');

        authLinks.innerHTML = `<a href="javascript:void(0)" id="loginBtn">Login</a>`;
        document.getElementById('loginBtn')?.addEventListener('click', () => {
            document.getElementById('authModal').style.display = 'block';
        });
    }
}

function logout() {
    localStorage.removeItem('user');
    updateAuthUI();
    window.location.hash = '#home';
    location.reload();
}

// Product Loading (Public View)
async function loadProducts() {
    const productList = document.getElementById('productList');

    try {
        const response = await fetch('api/products.php');
        const products = await response.json();

        if (!products || products.length === 0) {
            productList.innerHTML = '<p>No products found.</p>';
            return;
        }

        productList.innerHTML = products.map(p => `
            <div class="card product-card">
                <div class="card-visual">
                    ${p.image_url ? `<img src="${p.image_url}" alt="${p.name}">` : `<div style="font-size: 3rem; opacity: 0.2;">📦</div>`}
                </div>
                <div class="card-content">
                    <span class="category-pill">${p.category}</span>
                    <div class="star-rating" style="cursor: pointer;" onclick="openReviewModal(${p.id}, '${p.name.replace(/'/g, "\\'")}')">
                        ${renderStars(p.avg_rating)}
                        <span class="review-count">(${p.review_count})</span>
                    </div>
                    <h3>${p.name}</h3>
                    <p class="description">${p.description}</p>
                    <div class="card-footer">
                        <p class="price">$${parseFloat(p.price).toFixed(2)}</p>
                        <div style="display: flex; gap: 8px;">
                            <button class="cta-btn secondary" style="padding: 0.5rem 1rem;" onclick="openReviewModal(${p.id}, '${p.name.replace(/'/g, "\\'")}')">Reviews</button>
                            <button class="cta-btn primary" onclick="orderProduct(${p.id})">Order Now</button>
                        </div>
                    </div>
                </div>
            </div>
        `).join('');
    } catch (err) {
        console.error(err);
        productList.innerHTML = '<p>Error loading products.</p>';
    }
}

async function orderProduct(id) {
    const user = JSON.parse(localStorage.getItem('user'));
    if (!user) {
        alert('Please login to place an order.');
        document.getElementById('loginBtn').click();
        return;
    }

    const payMethod = confirm("Pay with UPI? (Cancel for Cash on Delivery)") ? 'UPI' : 'COD';

    if (payMethod === 'UPI') {
        const upiId = window.storeUpiId || '';
        if (!upiId || upiId === 'Not set') {
            alert('UPI payment is not configured yet. Please use Cash on Delivery or contact admin.');
            return;
        }
        alert(`Please pay to UPI ID: ${upiId}\nA QR code and payment link will also be generated in the order confirmation.`);
    }

    try {
        const response = await fetch('api/orders.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                user_id: user.id,
                product_id: id,
                quantity: 1,
                payment_method: payMethod
            })
        });
        const data = await response.json();
        if (response.ok) {
            alert(`Order placed successfully using ${payMethod}!`);
            loadUserOrders();
        } else {
            alert(data.message);
        }
    } catch (err) {
        console.error(err);
        alert('Error placing order.');
    }
}

// Customer Orders
async function loadUserOrders() {
    const user = JSON.parse(localStorage.getItem('user'));
    if (!user) return;

    const ordersBody = document.getElementById('ordersBody');
    try {
        const response = await fetch(`api/orders.php?user_id=${user.id}`);
        const orders = await response.json();

        ordersBody.innerHTML = orders.map(o => `
            <tr>
                <td>#${o.id}</td>
                <td>${o.product_name}</td>
                <td>$${parseFloat(o.total_amount).toFixed(2)}</td>
                <td class="status-${o.status}">${o.status}</td>
                <td>
                    <span class="status-${o.payment_status}" style="padding: 2px 8px; border-radius: 4px; font-size: 0.8rem;">
                        ${o.payment_status.toUpperCase()}
                    </span>
                </td>
                <td>${o.payment_method}</td>
                <td>${new Date(o.created_at).toLocaleDateString()}</td>
            </tr>
        `).join('');
    } catch (err) {
        console.error(err);
        ordersBody.innerHTML = '<tr><td colspan="5">Error loading orders.</td></tr>';
    }
}

// Admin Dashboard
async function loadAdminDashboard() {
    const user = JSON.parse(localStorage.getItem('user'));
    if (!user || user.role !== 'admin') return;

    loadAdminProducts();
    loadAdminOrders();
    loadStoreSettings();
}

async function loadAdminProducts() {
    const adminProductsBody = document.getElementById('adminProductsBody');
    try {
        const response = await fetch('api/products.php');
        const products = await response.json();

        adminProductsBody.innerHTML = products.map(p => `
            <tr>
                <td>${p.id}</td>
                <td>${p.name}</td>
                <td>$${parseFloat(p.price).toFixed(2)}</td>
                <td>${p.stock}</td>
                <td>
                    <button class="action-btn edit-btn" onclick='showEditProductModal(${JSON.stringify(p)})'>Edit</button>
                    <button class="action-btn delete-btn" onclick="deleteProduct(${p.id})">Delete</button>
                </td>
            </tr>
        `).join('');
    } catch (err) {
        console.error(err);
    }
}

async function loadAdminOrders() {
    const adminOrdersBody = document.getElementById('adminOrdersBody');
    try {
        const response = await fetch('api/orders.php?admin=true');
        const orders = await response.json();

        adminOrdersBody.innerHTML = orders.map(o => `
            <tr>
                <td>#${o.id}</td>
                <td>User #${o.user_id}</td>
                <td>${o.product_name}</td>
                <td>$${parseFloat(o.total_amount).toFixed(2)}</td>
                <td class="status-${o.status}">${o.status}</td>
                <td>
                    <span class="status-${o.payment_status}" style="padding: 2px 8px; border-radius: 4px; font-size: 0.8rem;">
                        ${o.payment_status.toUpperCase()}
                    </span>
                    ${o.payment_status === 'unpaid' ? `
                        <button class="action-btn edit-btn" style="margin-top: 5px; padding: 2px 5px; font-size: 0.7rem;" onclick="updatePaymentStatus(${o.id}, 'paid')">✓ Mark Paid</button>
                    ` : ''}
                </td>
                <td>${o.payment_method}</td>
                <td>${new Date(o.created_at).toLocaleDateString()}</td>
                <td>
                    ${o.payment_method === 'UPI' && o.payment_status === 'unpaid' ? `
                        <button class="action-btn edit-btn" style="background-color: var(--primary-color);" onclick="showPaymentQR(${o.id}, '${o.total_amount}')">📍 Take Payment</button>
                    ` : ''}
                    ${o.status === 'pending' ? `<button class="action-btn edit-btn" onclick="updateOrderStatus(${o.id}, 'approved')">Approve</button>` : ''}
                    ${o.status === 'approved' ? `<button class="action-btn edit-btn" style="background-color: #2ecc71;" onclick="updateOrderStatus(${o.id}, 'completed')">Complete</button>` : ''}
                    ${(o.status === 'pending' || o.status === 'approved') ? `<button class="action-btn delete-btn" onclick="updateOrderStatus(${o.id}, 'cancelled')">Cancel</button>` : '-'}
                </td>
            </tr>
        `).join('');
    } catch (err) {
        console.error(err);
    }
}

// Update Order Status
window.updateOrderStatus = async (id, status) => {
    if (confirm(`Are you sure you want to change this order status to ${status.charAt(0).toUpperCase() + status.slice(1)}?`)) {
        try {
            const response = await fetch('api/orders.php', {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id, status })
            });
            if (response.ok) {
                alert(`Order status updated to ${status}`);
                loadAdminOrders();
            } else {
                const data = await response.json();
                alert(data.message);
            }
        } catch (err) {
            console.error(err);
        }
    }
};

window.updatePaymentStatus = async (id, payment_status) => {
    if (confirm(`Mark this order as ${payment_status.toUpperCase()}?`)) {
        try {
            const response = await fetch('api/orders.php', {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id, payment_status })
            });
            if (response.ok) {
                alert(`Payment marked as ${payment_status}`);
                loadAdminOrders();
            }
        } catch (err) {
            console.error(err);
        }
    }
};

window.showPaymentQR = (orderId, amount) => {
    const upiId = window.storeUpiId || 'admin@upi';
    if (upiId === 'Not set') {
        alert('Please set a UPI ID in Store Settings first.');
        return;
    }

    const qrContainer = document.getElementById('qrContainer');
    const qrUpiId = document.getElementById('qrUpiId');
    const qrAmount = document.getElementById('qrAmount');

    qrUpiId.textContent = upiId;
    qrAmount.textContent = `$${parseFloat(amount).toFixed(2)}`;

    // Generate UPI URL: upi://pay?pa=ID&pn=NAME&am=AMOUNT&cu=CURR
    const upiUrl = `upi://pay?pa=${upiId}&pn=RAJ%20SALER&am=${amount}&cu=INR&tn=Order%20ID%20${orderId}`;
    const qrUrl = `https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=${encodeURIComponent(upiUrl)}`;

    qrContainer.innerHTML = `<img src="${qrUrl}" alt="QR Code" style="border: 10px solid white; border-radius: 10px;">`;

    document.getElementById('qrModal').style.display = 'block';
};

window.closeQRModal = () => {
    document.getElementById('qrModal').style.display = 'none';
};

// Admin Product Management
function setupProductForm() {
    const form = document.getElementById('productForm');
    form.onsubmit = async (e) => {
        e.preventDefault();
        const id = document.getElementById('prodId').value;
        const formData = new FormData();

        formData.append('id', id);
        formData.append('name', document.getElementById('prodName').value);
        formData.append('description', document.getElementById('prodDesc').value);
        formData.append('price', document.getElementById('prodPrice').value);
        formData.append('category', document.getElementById('prodCategory').value);
        formData.append('stock', document.getElementById('prodStock').value);
        formData.append('existing_image_url', document.getElementById('existingImageUrl').value);

        const imageFile = document.getElementById('prodImage').files[0];
        if (imageFile) {
            formData.append('image', imageFile);
        }

        try {
            const response = await fetch('api/products.php', {
                method: 'POST', // We use POST for both create and update with files
                body: formData
            });
            if (response.ok) {
                alert('Product saved successfully!');
                closeProductModal();
                loadAdminProducts();
                loadProducts();
            } else {
                const err = await response.json();
                alert(err.message);
            }
        } catch (err) {
            console.error(err);
            alert('Error saving product.');
        }
    };
}

function showAddProductModal() {
    document.getElementById('productModalTitle').textContent = 'Add Product';
    document.getElementById('productForm').reset();
    document.getElementById('prodId').value = '';
    document.getElementById('productModal').style.display = 'block';
}

window.showEditProductModal = (product) => {
    document.getElementById('productModalTitle').textContent = 'Edit Product';
    document.getElementById('prodId').value = product.id;
    document.getElementById('prodName').value = product.name;
    document.getElementById('prodDesc').value = product.description;
    document.getElementById('prodPrice').value = product.price;
    document.getElementById('prodCategory').value = product.category;
    document.getElementById('prodStock').value = product.stock;
    document.getElementById('existingImageUrl').value = product.image_url || '';
    document.getElementById('prodImage').value = ''; // Reset file input
    document.getElementById('productModal').style.display = 'block';
};

window.closeProductModal = () => {
    document.getElementById('productModal').style.display = 'none';
};

window.deleteProduct = async (id) => {
    if (confirm('Are you sure you want to delete this product?')) {
        try {
            const response = await fetch('api/products.php', {
                method: 'DELETE',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id })
            });
            if (response.ok) {
                alert('Product deleted.');
                loadAdminProducts();
                loadProducts();
            }
        } catch (err) {
            console.error(err);
        }
    }
};

// Store Settings Management
async function loadStoreSettings() {
    try {
        const response = await fetch('api/settings.php');
        const settings = await response.json();

        let location = 'Not set';
        let phone = '';
        let email = '';
        let upiId = '';
        const privacy = {
            collection: true,
            usage: true,
            security: true,
            cookies: true,
            thirdparties: true
        };

        settings.forEach(s => {
            if (s.setting_key === 'store_location') location = s.setting_value;
            if (s.setting_key === 'contact_phone') phone = s.setting_value;
            if (s.setting_key === 'contact_email') email = s.setting_value;
            if (s.setting_key === 'upi_id') upiId = s.setting_value;
            if (s.setting_key.startsWith('privacy_')) {
                const key = s.setting_key.replace('privacy_', '');
                privacy[key] = s.setting_value === 'true';
            }
        });

        // Update UI
        document.getElementById('headerLocation').textContent = `📍 ${location}`;
        const contactEl = document.getElementById('headerContact');
        if (contactEl) {
            contactEl.innerHTML = `
                ${phone ? `📞 ${phone}` : ''} 
                ${email ? ` | ✉️ ${email}` : ''}
            `;
        }

        // Store upiId globally for ordering
        window.storeUpiId = upiId;

        // Update Form if admin
        const locInput = document.getElementById('storeLocationInput');
        const phoneInput = document.getElementById('contactPhoneInput');
        const emailInput = document.getElementById('contactEmailInput');
        const upiInput = document.getElementById('upiIdInput');

        if (locInput) locInput.value = location;
        if (phoneInput) phoneInput.value = phone;
        if (emailInput) emailInput.value = email;
        if (upiInput) upiInput.value = upiId;

        // Privacy Options for Admin
        const privacyOptionsList = document.getElementById('privacyOptionsList');
        if (privacyOptionsList) {
            privacyOptionsList.innerHTML = Object.keys(privacy).map(key => `
                <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                    <input type="checkbox" name="privacy_${key}" ${privacy[key] ? 'checked' : ''}>
                    Enable ${key.charAt(0).toUpperCase() + key.slice(1)} clause
                </label>
            `).join('') + `<button onclick="savePrivacySettings()" class="cta-btn" style="width: fit-content; margin-top: 10px;">Save Privacy Options</button>`;
        }

        // Render Privacy Policy
        renderPrivacyPolicy(privacy);

    } catch (err) {
        console.error('Error loading settings:', err);
    }
}

async function savePrivacySettings() {
    const inputs = document.querySelectorAll('#privacyOptionsList input[type="checkbox"]');
    try {
        for (const input of inputs) {
            await fetch('api/settings.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ key: input.name, value: input.checked ? 'true' : 'false' })
            });
        }
        alert('Privacy settings updated!');
        loadStoreSettings();
    } catch (err) {
        console.error(err);
    }
}

function renderPrivacyPolicy(privacy) {
    const content = document.getElementById('privacyContent');
    if (!content) return;

    const sections = {
        collection: '<strong>1. Information Collection:</strong> We collect information you provide when registering and placing orders.',
        usage: '<strong>2. Usage:</strong> Your data is used for order fulfillment and account management.',
        security: '<strong>3. Security:</strong> We use industry-standard encryption to protect your password and sensitive data.',
        cookies: '<strong>4. Cookies:</strong> We use local storage to maintain your theme preferences and login session.',
        thirdparties: '<strong>5. Third Parties:</strong> We do not sell or share your personal data with third parties.'
    };

    content.innerHTML = Object.keys(privacy)
        .filter(key => privacy[key])
        .map(key => `<p>${sections[key]}</p>`)
        .join('');
}

function initSettingsForm() {
    const form = document.getElementById('settingsForm');
    if (!form) return;

    form.onsubmit = async (e) => {
        e.preventDefault();
        const location = document.getElementById('storeLocationInput').value;
        const phone = document.getElementById('contactPhoneInput').value;
        const email = document.getElementById('contactEmailInput').value;
        const upiId = document.getElementById('upiIdInput').value;

        try {
            const settings = [
                { key: 'store_location', value: location },
                { key: 'contact_phone', value: phone },
                { key: 'contact_email', value: email },
                { key: 'upi_id', value: upiId }
            ];

            for (const s of settings) {
                await fetch('api/settings.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(s)
                });
            }

            alert('Store settings updated successfully!');
            loadStoreSettings();
        } catch (err) {
            console.error('Error updating settings:', err);
            alert('Failed to update settings.');
        }
    };
}

function initShareLocation() {
    const shareBtn = document.getElementById('shareLocationBtn');
    if (!shareBtn) return;

    shareBtn.addEventListener('click', () => {
        if (!navigator.geolocation) {
            alert('Geolocation is not supported by your browser.');
            return;
        }

        shareBtn.textContent = '📍 Locating...';
        shareBtn.disabled = true;

        navigator.geolocation.getCurrentPosition((position) => {
            const lat = position.coords.latitude;
            const lng = position.coords.longitude;
            const googleMapsUrl = `https://www.google.com/maps?q=${lat},${lng}`;

            document.getElementById('storeLocationInput').value = googleMapsUrl;

            shareBtn.textContent = 'Share Live Location';
            shareBtn.disabled = false;

            alert('Live location captured! Click "Save Location" to finalize.');
        }, (error) => {
            console.error('Geolocation error:', error);
            alert('Unable to retrieve your location. Please check your browser permissions.');
            shareBtn.textContent = 'Share Live Location';
            shareBtn.disabled = false;
        });
    });
}

// Privacy Policy Modal
window.openPrivacyPolicy = () => {
    document.getElementById('privacyModal').style.display = 'block';
};

window.closePrivacyPolicy = () => {
    document.getElementById('privacyModal').style.display = 'none';
};

function initScrollAnimations() {
    const reveals = document.querySelectorAll('.card, .grid-section h2');

    const reveal = () => {
        reveals.forEach(el => {
            const windowHeight = window.innerHeight;
            const elementTop = el.getBoundingClientRect().top;
            const elementVisible = 150;

            if (elementTop < windowHeight - elementVisible) {
                el.style.opacity = '1';
                el.style.transform = 'translateY(0)';
            }
        });
    };

    reveals.forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(30px)';
        el.style.transition = 'all 0.6s ease-out';
    });

    window.addEventListener('scroll', reveal);
    reveal();
}
// Review System
function renderStars(rating) {
    let stars = '';
    const r = parseFloat(rating);
    for (let i = 1; i <= 5; i++) {
        if (i <= r) stars += '<i class="fas fa-star"></i>';
        else if (i - 0.5 <= r) stars += '<i class="fas fa-star-half-alt"></i>';
        else stars += '<i class="far fa-star"></i>';
    }
    return stars;
}

window.openReviewModal = async (productId, productName) => {
    const modal = document.getElementById('reviewModal');
    const title = document.getElementById('reviewModalTitle');
    const container = document.getElementById('reviewsList');
    const statsContainer = document.getElementById('reviewStats');
    const formSection = document.getElementById('reviewFormSection');
    const loginPrompt = document.getElementById('loginToReview');
    const user = JSON.parse(localStorage.getItem('user'));

    title.textContent = `Reviews for ${productName}`;
    document.getElementById('reviewProductId').value = productId;
    modal.style.display = 'block';

    // Show form if logged in
    if (user) {
        formSection.style.display = 'block';
        loginPrompt.style.display = 'none';
        setupStarInput();
    } else {
        formSection.style.display = 'none';
        loginPrompt.style.display = 'block';
    }

    try {
        const response = await fetch(`api/reviews.php?product_id=${productId}`);
        const data = await response.json();

        statsContainer.innerHTML = `
            <div class="avg-rating-display">
                <span class="avg-number">${data.stats.average}</span>
                <div>
                    <div class="star-rating">${renderStars(data.stats.average)}</div>
                    <span class="review-count">Based on ${data.stats.count} reviews</span>
                </div>
            </div>
        `;

        if (data.reviews.length === 0) {
            container.innerHTML = '<p style="text-align: center; color: var(--text-muted); padding: 2rem;">No reviews yet. Be the first to share your experience!</p>';
        } else {
            container.innerHTML = data.reviews.map(r => `
                <div class="review-card">
                    <div class="review-header">
                        <div>
                            <span class="review-user">${r.username}</span>
                            <div class="star-rating">${renderStars(r.rating)}</div>
                        </div>
                        <span class="review-date">${new Date(r.created_at).toLocaleDateString()}</span>
                    </div>
                    <p class="review-comment">${r.comment}</p>
                    ${r.image_url ? `<div class="review-images"><img src="${r.image_url}" class="review-image" onclick="window.open('${r.image_url}', '_blank')"></div>` : ''}
                </div>
            `).join('');
        }
    } catch (err) {
        console.error(err);
        container.innerHTML = '<p>Error loading reviews.</p>';
    }
};

window.closeReviewModal = () => {
    document.getElementById('reviewModal').style.display = 'none';
    document.getElementById('reviewForm').reset();
    resetStarInput();
};

function setupStarInput() {
    const stars = document.querySelectorAll('#ratingInput i');
    const hiddenInput = document.getElementById('selectedRating');

    stars.forEach(star => {
        star.onclick = () => {
            const val = parseInt(star.getAttribute('data-value'));
            hiddenInput.value = val;
            updateStarDisplay(val);
        };
        star.onmouseover = () => updateStarDisplay(parseInt(star.getAttribute('data-value')));
        star.onmouseout = () => updateStarDisplay(parseInt(hiddenInput.value));
    });
}

function updateStarDisplay(val) {
    const stars = document.querySelectorAll('#ratingInput i');
    stars.forEach(s => {
        const sVal = parseInt(s.getAttribute('data-value'));
        if (sVal <= val) {
            s.classList.remove('far');
            s.classList.add('fas');
        } else {
            s.classList.remove('fas');
            s.classList.add('far');
        }
    });
}

function resetStarInput() {
    document.getElementById('selectedRating').value = 0;
    updateStarDisplay(0);
}

document.getElementById('reviewForm').onsubmit = async (e) => {
    e.preventDefault();
    const user = JSON.parse(localStorage.getItem('user'));
    const productId = document.getElementById('reviewProductId').value;
    const rating = document.getElementById('selectedRating').value;
    const comment = document.getElementById('reviewComment').value;
    const image = document.getElementById('reviewImage').files[0];

    if (rating == 0) {
        alert('Please select a rating star.');
        return;
    }

    const formData = new FormData();
    formData.append('user_id', user.id);
    formData.append('product_id', productId);
    formData.append('rating', rating);
    formData.append('comment', comment);
    if (image) formData.append('image', image);

    try {
        const response = await fetch('api/reviews.php', {
            method: 'POST',
            body: formData
        });
        if (response.ok) {
            alert('Review submitted successfully!');
            const productName = document.getElementById('reviewModalTitle').textContent.replace('Reviews for ', '');
            openReviewModal(productId, productName);
            loadProducts();
        } else {
            const data = await response.json();
            alert(data.message);
        }
    } catch (err) {
        console.error(err);
    }
};
