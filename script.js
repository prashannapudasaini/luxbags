

let products = JSON.parse(localStorage.getItem('luxbags_products')) || [
    {
        id: 1,
        name: "Premium Leather Tote Bag",
        description: "Elegant tote bag with gold accents and multiple compartments",
        price: 24999,
        originalPrice: 29999,
        image: "https://images.unsplash.com/photo-1584917865442-de89df76afd3?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80",
        category: "tote",
        featured: true,
        new: false
    },
    {
        id: 2,
        name: "Gold Clutch Evening Bag",
        description: "Perfect for special occasions with exquisite detailing",
        price: 17999,
        originalPrice: 19999,
        image: "https://images.unsplash.com/photo-1548036328-c9fa89d128fa?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80",
        category: "evening",
        featured: true,
        new: true
    },
    {
        id: 3,
        name: "Black Designer Crossbody Bag",
        description: "Compact yet spacious with adjustable gold chain strap",
        price: 19999,
        originalPrice: 24999,
        image: "https://images.unsplash.com/photo-1591561954557-26941169b49e?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80",
        category: "shoulder",
        featured: true,
        new: false
    },
    {
        id: 4,
        name: "Luxury Vintage Shoulder Bag",
        description: "Classic design with modern functionality",
        price: 29999,
        originalPrice: 34999,
        image: "https://images.unsplash.com/photo-1553062407-98eeb64c6a62?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80",
        category: "shoulder",
        featured: false,
        new: true
    },
    {
        id: 5,
        name: "Designer Bucket Bag",
        description: "Trendy bucket bag with gold hardware",
        price: 21999,
        image: "https://images.unsplash.com/photo-1591561954557-26941169b49e?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80",
        category: "tote",
        featured: false,
        new: true
    },
    {
        id: 6,
        name: "Minimalist Crossbody",
        description: "Sleek design with premium leather",
        price: 15999,
        image: "https://images.unsplash.com/photo-1584917865442-de89df76afd3?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80",
        category: "shoulder",
        featured: false,
        new: true
    }
];

// Cart data
let cart = JSON.parse(localStorage.getItem('luxbags_cart')) || [];
let isAdmin = false;
let currentPage = 'home';
let isLoggedIn = false;
let currentUser = null;

// User data (simulating database)
let users = JSON.parse(localStorage.getItem('luxbags_users')) || [];

// Order data
let orders = JSON.parse(localStorage.getItem('luxbags_orders')) || [];

// DOM Elements
const pages = document.querySelectorAll('.page');
const navLinks = document.querySelectorAll('.nav-link');
const modals = document.querySelectorAll('.modal');
const closeModalButtons = document.querySelectorAll('.close-modal');
const accountBtn = document.getElementById('account-btn');
const accountText = document.getElementById('account-text');
const cartBtn = document.getElementById('cart-btn');
const shopNowBtn = document.getElementById('shop-now-btn');
const showSignupBtn = document.getElementById('show-signup');
const showLoginBtn = document.getElementById('show-login');
const adminLoginBtn = document.getElementById('admin-login');
const showUserLoginBtn = document.getElementById('show-user-login');
const loginSubmitBtn = document.getElementById('login-submit');
const signupSubmitBtn = document.getElementById('signup-submit');
const adminLoginSubmitBtn = document.getElementById('admin-login-submit');
const adminBtn = document.getElementById('admin-btn');
const adminLink = document.getElementById('admin-link');
const logoutAdminBtn = document.getElementById('logout-admin');
const addProductBtn = document.getElementById('add-product-btn');
const updateProductBtn = document.getElementById('update-product-btn');
const categoryCards = document.querySelectorAll('.category-card');
const cartCount = document.querySelector('.cart-count');
const checkoutBtn = document.getElementById('checkout-btn');
const accountLogoutBtn = document.getElementById('account-logout');
const searchInput = document.getElementById('search-input');
const searchBtn = document.getElementById('search-btn');
const placeOrderBtn = document.getElementById('place-order-btn');
const alertOkBtn = document.getElementById('alert-ok');
const adminTabBtns = document.querySelectorAll('.admin-tab-btn');

// Slider elements
const slides = document.querySelectorAll('.slide');
const dots = document.querySelectorAll('.dot');
const prevBtn = document.querySelector('.prev');
const nextBtn = document.querySelector('.next');

// Format price in Nepali Rupees
function formatPrice(price) {
    return `रु ${price.toLocaleString('en-NP')}`;
}

// Show custom alert
function showAlert(title, message) {
    document.getElementById('alert-title').textContent = title;
    document.getElementById('alert-message').textContent = message;
    showModal('alert-modal');
}

// Initialize the application
function init() {
    loadProducts();
    updateCartUI();
    attachEventListeners();
    initSlider();
    
    // Check if user is logged in
    const savedUser = localStorage.getItem('luxbags_currentUser');
    if (savedUser) {
        currentUser = JSON.parse(savedUser);
        isLoggedIn = true;
        updateAccountUI();
    }
    
    // Check if admin is logged in
    const adminStatus = localStorage.getItem('luxbags_adminStatus');
    if (adminStatus === 'true') {
        isAdmin = true;
        adminBtn.style.display = 'inline-block';
        adminLink.style.display = 'block';
    }
}

// Initialize the hero slider
function initSlider() {
    let currentSlide = 0;
    
    // Function to show a specific slide
    function showSlide(index) {
        // Hide all slides
        slides.forEach(slide => slide.classList.remove('active'));
        dots.forEach(dot => dot.classList.remove('active'));
        
        // Show the selected slide
        slides[index].classList.add('active');
        dots[index].classList.add('active');
        currentSlide = index;
    }
    
    // Next slide
    function nextSlide() {
        let nextIndex = (currentSlide + 1) % slides.length;
        showSlide(nextIndex);
    }
    
    // Previous slide
    function prevSlide() {
        let prevIndex = (currentSlide - 1 + slides.length) % slides.length;
        showSlide(prevIndex);
    }
    
    // Event listeners for controls
    nextBtn.addEventListener('click', nextSlide);
    prevBtn.addEventListener('click', prevSlide);
    
    // Event listeners for dots
    dots.forEach(dot => {
        dot.addEventListener('click', () => {
            let slideIndex = parseInt(dot.getAttribute('data-slide'));
            showSlide(slideIndex);
        });
    });
    
    // Auto slide every 5 seconds
    setInterval(nextSlide, 5000);
}

// Load products to the page
function loadProducts() {
    const featuredProductsContainer = document.getElementById('featured-products');
    const newProductsContainer = document.getElementById('new-products');
    const allProductsContainer = document.getElementById('all-products');
    
    // Clear existing content
    featuredProductsContainer.innerHTML = '';
    newProductsContainer.innerHTML = '';
    allProductsContainer.innerHTML = '';
    
    // Load featured products
    products.filter(product => product.featured).forEach(product => {
        featuredProductsContainer.appendChild(createProductCard(product));
    });
    
    // Load new products
    products.filter(product => product.new).forEach(product => {
        newProductsContainer.appendChild(createProductCard(product));
    });
    
    // Load all products
    products.forEach(product => {
        allProductsContainer.appendChild(createProductCard(product));
    });
    
    // Load admin products list
    loadAdminProducts();
}

// Create product card HTML
function createProductCard(product) {
    const card = document.createElement('div');
    card.className = 'product-card';
    card.innerHTML = `
        <div class="product-image">
            <img src="${product.image}" alt="${product.name}">
        </div>
        <div class="product-info">
            <h3>${product.name}</h3>
            <p>${product.description}</p>
            <div class="product-price">
                <div>
                    <span class="price">${formatPrice(product.price)}</span>
                    ${product.originalPrice ? `<span class="discount">${formatPrice(product.originalPrice)}</span>` : ''}
                </div>
                <button class="add-to-cart" data-id="${product.id}">Add to Cart</button>
            </div>
        </div>
    `;
    
    // Add event listener to the add to cart button
    card.querySelector('.add-to-cart').addEventListener('click', () => {
        if (!isLoggedIn) {
            showModal('login-modal');
            showAlert('Login Required', 'Please login to add items to cart');
        } else {
            addToCart(product.id);
        }
    });
    
    return card;
}

// Add product to cart
function addToCart(productId) {
    const product = products.find(p => p.id === productId);
    if (product) {
        const existingItem = cart.find(item => item.id === productId);
        if (existingItem) {
            existingItem.quantity += 1;
        } else {
            cart.push({
                id: product.id,
                name: product.name,
                price: product.price,
                originalPrice: product.originalPrice,
                image: product.image,
                quantity: 1,
                selected: true
            });
        }
        updateCartUI();
        localStorage.setItem('luxbags_cart', JSON.stringify(cart));
        showAlert('Success', `${product.name} added to cart!`);
    }
}

// Update cart UI
function updateCartUI() {
    const cartItemsContainer = document.getElementById('cart-items');
    cartItemsContainer.innerHTML = '';
    
    let subtotal = 0;
    let discount = 0;
    
    if (cart.length === 0) {
        cartItemsContainer.innerHTML = '<p class="empty-cart">Your cart is empty</p>';
    } else {
        cart.forEach(item => {
            const itemTotal = item.price * item.quantity;
            const itemOriginalTotal = item.originalPrice ? item.originalPrice * item.quantity : itemTotal;
            const itemDiscount = item.originalPrice ? (item.originalPrice - item.price) * item.quantity : 0;
            
            if (item.selected) {
                subtotal += itemTotal;
                discount += itemDiscount;
            }
            
            const cartItem = document.createElement('div');
            cartItem.className = 'cart-item';
            cartItem.innerHTML = `
                <input type="checkbox" class="cart-item-select" ${item.selected ? 'checked' : ''} data-id="${item.id}">
                <img src="${item.image}" alt="${item.name}" class="cart-item-image">
                <div class="cart-item-details">
                    <h3 class="cart-item-title">${item.name}</h3>
                    <p class="cart-item-price">${formatPrice(item.price)} ${item.originalPrice ? `<span style="text-decoration: line-through; color: #777;">${formatPrice(item.originalPrice)}</span>` : ''}</p>
                    <div class="cart-item-quantity">
                        <button class="quantity-btn decrease" data-id="${item.id}">-</button>
                        <input type="number" class="quantity-input" value="${item.quantity}" min="1" data-id="${item.id}">
                        <button class="quantity-btn increase" data-id="${item.id}">+</button>
                    </div>
                    <button class="remove-item" data-id="${item.id}">Remove</button>
                </div>
            `;
            
            cartItemsContainer.appendChild(cartItem);
        });
    }
    
    // Update cart summary
    const shipping = subtotal > 0 ? 200 : 0; // NPR 200 shipping if items in cart
    const total = subtotal + shipping;
    
    document.getElementById('cart-subtotal').textContent = formatPrice(subtotal);
    document.getElementById('cart-discount').textContent = `-${formatPrice(discount)}`;
    document.getElementById('cart-shipping').textContent = formatPrice(shipping);
    document.getElementById('cart-total').textContent = formatPrice(total);
    
    // Update cart count
    const totalItems = cart.reduce((total, item) => total + item.quantity, 0);
    cartCount.textContent = totalItems;
    
    // Attach event listeners to cart items
    attachCartEventListeners();
}

// Update checkout UI
function updateCheckoutUI() {
    const checkoutItemsContainer = document.getElementById('checkout-items');
    checkoutItemsContainer.innerHTML = '';
    
    let subtotal = 0;
    let discount = 0;
    
    const selectedItems = cart.filter(item => item.selected);
    
    if (selectedItems.length === 0) {
        checkoutItemsContainer.innerHTML = '<p class="empty-cart">No items selected</p>';
    } else {
        selectedItems.forEach(item => {
            const itemTotal = item.price * item.quantity;
            const itemOriginalTotal = item.originalPrice ? item.originalPrice * item.quantity : itemTotal;
            const itemDiscount = item.originalPrice ? (item.originalPrice - item.price) * item.quantity : 0;
            
            subtotal += itemTotal;
            discount += itemDiscount;
            
            const checkoutItem = document.createElement('div');
            checkoutItem.className = 'checkout-item';
            checkoutItem.innerHTML = `
                <img src="${item.image}" alt="${item.name}" class="checkout-item-image">
                <div class="checkout-item-details">
                    <h3 class="checkout-item-name">${item.name}</h3>
                    <p class="checkout-item-price">${formatPrice(item.price)} ${item.originalPrice ? `<span style="text-decoration: line-through; color: #777;">${formatPrice(item.originalPrice)}</span>` : ''}</p>
                    <p class="checkout-item-quantity">Quantity: ${item.quantity}</p>
                </div>
            `;
            
            checkoutItemsContainer.appendChild(checkoutItem);
        });
    }
    
    // Update checkout summary
    const shipping = subtotal > 0 ? 200 : 0; // NPR 200 shipping if items in cart
    const total = subtotal + shipping;
    
    document.getElementById('checkout-subtotal').textContent = formatPrice(subtotal);
    document.getElementById('checkout-discount').textContent = `-${formatPrice(discount)}`;
    document.getElementById('checkout-shipping').textContent = formatPrice(shipping);
    document.getElementById('checkout-total').textContent = formatPrice(total);
}

// Attach event listeners to cart items
function attachCartEventListeners() {
    // Increase quantity
    document.querySelectorAll('.increase').forEach(button => {
        button.addEventListener('click', (e) => {
            const id = parseInt(e.target.dataset.id);
            const item = cart.find(item => item.id === id);
            if (item) {
                item.quantity += 1;
                updateCartUI();
                localStorage.setItem('luxbags_cart', JSON.stringify(cart));
            }
        });
    });
    
    // Decrease quantity
    document.querySelectorAll('.decrease').forEach(button => {
        button.addEventListener('click', (e) => {
            const id = parseInt(e.target.dataset.id);
            const item = cart.find(item => item.id === id);
            if (item) {
                if (item.quantity > 1) {
                    item.quantity -= 1;
                } else {
                    cart = cart.filter(i => i.id !== id);
                }
                updateCartUI();
                localStorage.setItem('luxbags_cart', JSON.stringify(cart));
            }
        });
    });
    
    // Remove item
    document.querySelectorAll('.remove-item').forEach(button => {
        button.addEventListener('click', (e) => {
            const id = parseInt(e.target.dataset.id);
            cart = cart.filter(item => item.id !== id);
            updateCartUI();
            localStorage.setItem('luxbags_cart', JSON.stringify(cart));
        });
    });
    
    // Input quantity change
    document.querySelectorAll('.quantity-input').forEach(input => {
        input.addEventListener('change', (e) => {
            const id = parseInt(e.target.dataset.id);
            const item = cart.find(item => item.id === id);
            if (item) {
                const newQuantity = parseInt(e.target.value);
                if (newQuantity > 0) {
                    item.quantity = newQuantity;
                    updateCartUI();
                    localStorage.setItem('luxbags_cart', JSON.stringify(cart));
                }
            }
        });
    });
    
    // Item selection
    document.querySelectorAll('.cart-item-select').forEach(checkbox => {
        checkbox.addEventListener('change', (e) => {
            const id = parseInt(e.target.dataset.id);
            const item = cart.find(item => item.id === id);
            if (item) {
                item.selected = e.target.checked;
                updateCartUI();
                localStorage.setItem('luxbags_cart', JSON.stringify(cart));
            }
        });
    });
}

// Load admin products list
function loadAdminProducts() {
    const adminProductsList = document.getElementById('admin-products-list');
    adminProductsList.innerHTML = '';
    
    products.forEach(product => {
        const productItem = document.createElement('div');
        productItem.className = 'admin-product-item';
        productItem.innerHTML = `
            <img src="${product.image}" alt="${product.name}" class="admin-product-image">
            <div class="admin-product-info">
                <h4>${product.name}</h4>
                <p class="admin-product-category">Category: ${product.category} | Price: ${formatPrice(product.price)}</p>
                <p class="admin-product-features">
                    ${product.featured ? '<span class="featured-badge">Featured</span>' : ''}
                    ${product.new ? '<span class="new-badge">New</span>' : ''}
                </p>
            </div>
            <div class="admin-product-actions">
                <button class="edit-product-btn" data-id="${product.id}">Edit</button>
                <button class="remove-product-btn" data-id="${product.id}">Remove</button>
            </div>
        `;
        adminProductsList.appendChild(productItem);
    });
    
    // Add event listeners to edit buttons
    document.querySelectorAll('.edit-product-btn').forEach(button => {
        button.addEventListener('click', (e) => {
            const id = parseInt(e.target.dataset.id);
            const product = products.find(p => p.id === id);
            if (product) {
                openEditProductModal(product);
            }
        });
    });
    
    // Add event listeners to remove buttons
    document.querySelectorAll('.remove-product-btn').forEach(button => {
        button.addEventListener('click', (e) => {
            const id = parseInt(e.target.dataset.id);
            if (confirm('Are you sure you want to remove this product?')) {
                products = products.filter(product => product.id !== id);
                localStorage.setItem('luxbags_products', JSON.stringify(products));
                loadProducts();
                showAlert('Success', 'Product removed successfully!');
            }
        });
    });
}

// Open edit product modal
function openEditProductModal(product) {
    document.getElementById('edit-product-id').value = product.id;
    document.getElementById('edit-product-name').value = product.name;
    document.getElementById('edit-product-description').value = product.description;
    document.getElementById('edit-product-price').value = product.price;
    document.getElementById('edit-product-original-price').value = product.originalPrice || '';
    document.getElementById('edit-product-image').value = product.image;
    document.getElementById('edit-product-category').value = product.category;
    document.getElementById('edit-product-featured').checked = product.featured;
    document.getElementById('edit-product-new').checked = product.new;
    
    showModal('edit-product-modal');
}

// Update product
function updateProduct() {
    const id = parseInt(document.getElementById('edit-product-id').value);
    const name = document.getElementById('edit-product-name').value;
    const description = document.getElementById('edit-product-description').value;
    const price = parseFloat(document.getElementById('edit-product-price').value);
    const originalPrice = document.getElementById('edit-product-original-price').value ? 
        parseFloat(document.getElementById('edit-product-original-price').value) : null;
    const image = document.getElementById('edit-product-image').value;
    const category = document.getElementById('edit-product-category').value;
    const featured = document.getElementById('edit-product-featured').checked;
    const isNew = document.getElementById('edit-product-new').checked;
    
    if (name && description && price && category && image) {
        const productIndex = products.findIndex(p => p.id === id);
        if (productIndex !== -1) {
            products[productIndex] = {
                ...products[productIndex],
                name,
                description,
                price,
                originalPrice,
                image,
                category,
                featured,
                new: isNew
            };
            
            localStorage.setItem('luxbags_products', JSON.stringify(products));
            loadProducts();
            hideModal('edit-product-modal');
            showAlert('Success', 'Product updated successfully!');
        }
    } else {
        showAlert('Error', 'Please fill all required fields');
    }
}

// Add new product from admin form
function addNewProduct() {
    const name = document.getElementById('product-name').value;
    const description = document.getElementById('product-description').value;
    const price = parseFloat(document.getElementById('product-price').value);
    const originalPrice = document.getElementById('product-original-price').value ? 
        parseFloat(document.getElementById('product-original-price').value) : null;
    const image = document.getElementById('product-image').value;
    const category = document.getElementById('product-category').value;
    const featured = document.getElementById('product-featured').checked;
    const isNew = document.getElementById('product-new').checked;
    
    if (name && description && price && category && image) {
        const newProduct = {
            id: products.length > 0 ? Math.max(...products.map(p => p.id)) + 1 : 1,
            name,
            description,
            price,
            originalPrice,
            image,
            category,
            featured,
            new: isNew
        };
        
        products.push(newProduct);
        localStorage.setItem('luxbags_products', JSON.stringify(products));
        loadProducts();
        
        // Clear form
        document.getElementById('product-name').value = '';
        document.getElementById('product-description').value = '';
        document.getElementById('product-price').value = '';
        document.getElementById('product-original-price').value = '';
        document.getElementById('product-image').value = '';
        document.getElementById('product-category').value = '';
        document.getElementById('product-featured').checked = false;
        document.getElementById('product-new').checked = false;
        
        showAlert('Success', 'Product added successfully!');
    } else {
        showAlert('Error', 'Please fill all required fields');
    }
}

// Load admin orders
function loadAdminOrders() {
    const adminOrdersList = document.getElementById('admin-orders-list');
    adminOrdersList.innerHTML = '';
    
    if (orders.length === 0) {
        adminOrdersList.innerHTML = '<div class="no-orders">No orders found.</div>';
        return;
    }
    
    orders.forEach(order => {
        const orderItem = document.createElement('div');
        orderItem.className = 'admin-order-item';
        
        // Find customer name
        const customer = users.find(user => user.id === order.userId);
        const customerName = customer ? customer.name : 'Unknown Customer';
        
        orderItem.innerHTML = `
            <span>#${order.id}</span>
            <span>${customerName}</span>
            <span>${new Date(order.date).toLocaleDateString()}</span>
            <span>${formatPrice(order.total)}</span>
            <span class="admin-order-status status-${order.status}">${order.status}</span>
            <div class="admin-order-actions">
                <button class="view-order-btn" data-id="${order.id}">View</button>
                <button class="update-status-btn" data-id="${order.id}">Update Status</button>
            </div>
        `;
        
        adminOrdersList.appendChild(orderItem);
    });
    
    // Add event listeners to view buttons
    document.querySelectorAll('.view-order-btn').forEach(button => {
        button.addEventListener('click', (e) => {
            const id = parseInt(e.target.dataset.id);
            const order = orders.find(o => o.id === id);
            if (order) {
                showOrderDetails(order);
            }
        });
    });
    
    // Add event listeners to update status buttons
    document.querySelectorAll('.update-status-btn').forEach(button => {
        button.addEventListener('click', (e) => {
            const id = parseInt(e.target.dataset.id);
            const order = orders.find(o => o.id === id);
            if (order) {
                updateOrderStatus(order);
            }
        });
    });
}

// Show order details
function showOrderDetails(order) {
    const orderDetailsContent = document.getElementById('order-details-content');
    
    // Find customer
    const customer = users.find(user => user.id === order.userId);
    
    let orderHTML = `
        <div class="order-details-container">
            <div class="order-details-header">
                <div>
                    <h3>Order #${order.id}</h3>
                    <p>Date: ${new Date(order.date).toLocaleDateString()}</p>
                </div>
                <div class="order-status status-${order.status}">${order.status}</div>
            </div>
            
            <div class="order-details-customer">
                <h4>Customer Information</h4>
                <p><strong>Name:</strong> ${customer ? customer.name : 'Unknown'}</p>
                <p><strong>Email:</strong> ${customer ? customer.email : 'Unknown'}</p>
                <p><strong>Phone:</strong> ${customer ? customer.phone : 'Unknown'}</p>
                <p><strong>Address:</strong> ${order.shipping.address}</p>
            </div>
            
            <div class="order-details-items">
                <h4>Order Items</h4>
    `;
    
    order.items.forEach(item => {
        orderHTML += `
            <div class="order-details-item">
                <img src="${item.image}" alt="${item.name}" class="order-details-item-image">
                <div class="order-details-item-info">
                    <h4>${item.name}</h4>
                    <p>${formatPrice(item.price)} x ${item.quantity}</p>
                    <p>Total: ${formatPrice(item.price * item.quantity)}</p>
                </div>
            </div>
        `;
    });
    
    orderHTML += `
            </div>
            
            <div class="order-details-summary">
                <h4>Order Summary</h4>
                <div class="order-details-summary-item">
                    <span>Subtotal:</span>
                    <span>${formatPrice(order.subtotal)}</span>
                </div>
                <div class="order-details-summary-item">
                    <span>Shipping:</span>
                    <span>${formatPrice(order.shippingCost)}</span>
                </div>
                <div class="order-details-total">
                    <span>Total:</span>
                    <span>${formatPrice(order.total)}</span>
                </div>
            </div>
            
            <div class="payment-info">
                <h4>Payment Information</h4>
                <p><strong>Method:</strong> ${order.paymentMethod.toUpperCase()}</p>
                <p><strong>Status:</strong> ${order.status}</p>
            </div>
        </div>
    `;
    
    orderDetailsContent.innerHTML = orderHTML;
    showModal('order-details-modal');
}

// Update order status
function updateOrderStatus(order) {
    const newStatus = prompt('Enter new status (pending, processing, shipped, delivered, cancelled):', order.status);
    
    if (newStatus && ['pending', 'processing', 'shipped', 'delivered', 'canned'].includes(newStatus.toLowerCase())) {
        order.status = newStatus.toLowerCase();
        localStorage.setItem('luxbags_orders', JSON.stringify(orders));
        loadAdminOrders();
        showAlert('Success', 'Order status updated successfully!');
    } else if (newStatus) {
        showAlert('Error', 'Invalid status. Please use: pending, processing, shipped, delivered, or cancelled');
    }
}

// Show a specific page
function showPage(pageId) {
    pages.forEach(page => {
        page.style.display = 'none';
    });
    
    document.getElementById(`${pageId}-page`).style.display = 'block';
    currentPage = pageId;
    
    // If showing categories page, load category products
    if (pageId === 'categories') {
        loadCategoryProducts('tote');
    }
    
    // If showing cart page, update cart UI
    if (pageId === 'cart') {
        updateCartUI();
    }
    
    // If showing checkout page, update checkout UI
    if (pageId === 'checkout') {
        updateCheckoutUI();
    }
    
    // If showing admin page, load admin data
    if (pageId === 'admin') {
        loadAdminProducts();
        loadAdminOrders();
    }
}

// Load products by category
function loadCategoryProducts(category) {
    const categoryProductsContainer = document.getElementById('category-products');
    categoryProductsContainer.innerHTML = '';
    
    const categoryProducts = products.filter(product => product.category === category);
    
    if (categoryProducts.length === 0) {
        categoryProductsContainer.innerHTML = '<p class="no-products">No products found in this category</p>';
    } else {
        categoryProducts.forEach(product => {
            categoryProductsContainer.appendChild(createProductCard(product));
        });
    }
}

// Show a modal
function showModal(modalId) {
    modals.forEach(modal => {
        modal.style.display = 'none';
    });
    
    document.getElementById(modalId).style.display = 'flex';
}

// Hide a modal
function hideModal(modalId) {
    document.getElementById(modalId).style.display = 'none';
}

// Update account UI
function updateAccountUI() {
    if (isLoggedIn && currentUser) {
        accountText.textContent = 'My Account';
    } else {
        accountText.textContent = 'Login';
    }
}

// Show account info
function showAccountInfo() {
    if (isLoggedIn && currentUser) {
        document.getElementById('account-name').textContent = currentUser.name;
        document.getElementById('account-username').textContent = currentUser.username;
        document.getElementById('account-email').textContent = currentUser.email;
        document.getElementById('account-phone').textContent = currentUser.phone;
        document.getElementById('account-address').textContent = currentUser.address;
        
        // Load order history
        loadOrderHistory();
        
        showModal('account-modal');
    } else {
        showModal('login-modal');
    }
}

// Load order history
function loadOrderHistory() {
    const ordersList = document.getElementById('orders-list');
    ordersList.innerHTML = '';
    
    const userOrders = orders.filter(order => order.userId === currentUser.id);
    
    if (userOrders.length === 0) {
        ordersList.innerHTML = '<div class="no-orders">You haven\'t placed any orders yet.</div>';
    } else {
        userOrders.forEach(order => {
            const orderItem = document.createElement('div');
            orderItem.className = 'order-item';
            
            let orderHTML = `
                <div class="order-header">
                    <span class="order-id">Order #${order.id}</span>
                    <div>
                        <span class="order-date">${new Date(order.date).toLocaleDateString()}</span>
                        <span class="order-status status-${order.status}">${order.status}</span>
                    </div>
                </div>
                <div class="order-products">
            `;
            
            order.items.forEach(item => {
                orderHTML += `
                    <div class="order-product">
                        <img src="${item.image}" alt="${item.name}">
                        <div class="order-product-info">
                            <div class="order-product-name">${item.name}</div>
                            <div class="order-product-price">${formatPrice(item.price)} x ${item.quantity}</div>
                        </div>
                    </div>
                `;
            });
            
            orderHTML += `
                </div>
                <div class="order-total">Total: ${formatPrice(order.total)}</div>
            `;
            
            orderItem.innerHTML = orderHTML;
            ordersList.appendChild(orderItem);
        });
    }
}

// Validate form fields
function validateForm() {
    let isValid = true;
    
    // Reset error messages
    document.querySelectorAll('.validation-error').forEach(el => {
        el.textContent = '';
    });
    
    // Validate name
    const name = document.getElementById('signup-name').value;
    if (!name) {
        document.getElementById('name-error').textContent = 'Name is required';
        isValid = false;
    }
    
    // Validate username
    const username = document.getElementById('signup-username').value;
    if (!username) {
        document.getElementById('username-error').textContent = 'Username is required';
        isValid = false;
    } else if (users.find(user => user.username === username)) {
        document.getElementById('username-error').textContent = 'Username already exists';
        isValid = false;
    }
    
    // Validate phone
    const phone = document.getElementById('signup-phone').value;
    const phoneRegex = /^[0-9]{10}$/;
    if (!phone) {
        document.getElementById('phone-error').textContent = 'Phone number is required';
        isValid = false;
    } else if (!phoneRegex.test(phone)) {
        document.getElementById('phone-error').textContent = 'Please enter a valid phone number';
        isValid = false;
    }
    
    // Validate address
    const address = document.getElementById('signup-address').value;
    if (!address) {
        document.getElementById('address-error').textContent = 'Address is required';
        isValid = false;
    }
    
    // Validate email
    const email = document.getElementById('signup-email').value;
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!email) {
        document.getElementById('email-error').textContent = 'Email is required';
        isValid = false;
    } else if (!emailRegex.test(email)) {
        document.getElementById('email-error').textContent = 'Please enter a valid email';
        isValid = false;
    } else if (users.find(user => user.email === email)) {
        document.getElementById('email-error').textContent = 'Email already exists';
        isValid = false;
    }
    
    // Validate password
    const password = document.getElementById('signup-password').value;
    if (!password) {
        document.getElementById('password-error').textContent = 'Password is required';
        isValid = false;
    } else if (password.length < 6) {
        document.getElementById('password-error').textContent = 'Password must be at least 6 characters';
        isValid = false;
    }
    
    // Validate confirm password
    const confirmPassword = document.getElementById('signup-confirm').value;
    if (!confirmPassword) {
        document.getElementById('confirm-error').textContent = 'Please confirm your password';
        isValid = false;
    } else if (password !== confirmPassword) {
        document.getElementById('confirm-error').textContent = 'Passwords do not match';
        isValid = false;
    }
    
    return isValid;
}

// Login function
function login(email, password) {
    // Simple validation
    if (email && password) {
        // Check if user exists
        const user = users.find(user => user.email === email && user.password === password);
        if (user) {
            isLoggedIn = true;
            currentUser = user;
            localStorage.setItem('luxbags_currentUser', JSON.stringify(user));
            updateAccountUI();
            showAlert('Success', 'Login successful!');
            hideModal('login-modal');
            return true;
        } else {
            showAlert('Error', 'Invalid email or password');
            return false;
        }
    } else {
        showAlert('Error', 'Please enter email and password');
        return false;
    }
}

// Admin login function
function adminLogin(email, password) {
    // Simple validation
    if (email === 'admin@luxbags.com' && password === 'admin123') {
        isAdmin = true;
        isLoggedIn = true;
        adminBtn.style.display = 'inline-block';
        adminLink.style.display = 'block';
        localStorage.setItem('luxbags_adminStatus', 'true');
        showAlert('Success', 'Admin login successful!');
        hideModal('admin-login-modal');
        showPage('admin');
        return true;
    } else {
        showAlert('Error', 'Invalid admin credentials');
        return false;
    }
}

// Signup function
function signup() {
    if (validateForm()) {
        const name = document.getElementById('signup-name').value;
        const username = document.getElementById('signup-username').value;
        const phone = document.getElementById('signup-phone').value;
        const address = document.getElementById('signup-address').value;
        const email = document.getElementById('signup-email').value;
        const password = document.getElementById('signup-password').value;
        
        // Create new user
        const newUser = {
            id: users.length > 0 ? Math.max(...users.map(u => u.id)) + 1 : 1,
            name,
            username,
            phone,
            address,
            email,
            password
        };
        
        // Add to users array
        users.push(newUser);
        localStorage.setItem('luxbags_users', JSON.stringify(users));
        
        // Set as current user
        isLoggedIn = true;
        currentUser = newUser;
        localStorage.setItem('luxbags_currentUser', JSON.stringify(newUser));
        updateAccountUI();
        
        showAlert('Success', 'Account created successfully!');
        hideModal('signup-modal');
        return true;
    }
    return false;
}

// Logout function
function logout() {
    isLoggedIn = false;
    currentUser = null;
    isAdmin = false;
    adminBtn.style.display = 'none';
    adminLink.style.display = 'none';
    localStorage.removeItem('luxbags_currentUser');
    localStorage.removeItem('luxbags_adminStatus');
    updateAccountUI();
    showPage('home');
    showAlert('Success', 'Logged out successfully!');
}

// Checkout function
function checkout() {
    if (cart.length === 0) {
        showAlert('Error', 'Your cart is empty!');
        return;
    }
    
    const selectedItems = cart.filter(item => item.selected);
    if (selectedItems.length === 0) {
        showAlert('Error', 'Please select at least one item to checkout');
        return;
    }
    
    showPage('checkout');
}

// Place order function
function placeOrder() {
    const shippingName = document.getElementById('shipping-name').value;
    const shippingAddress = document.getElementById('shipping-address').value;
    const shippingPhone = document.getElementById('shipping-phone').value;
    const paymentMethod = document.querySelector('input[name="payment-method"]:checked').value;
    
    if (!shippingName || !shippingAddress || !shippingPhone) {
        showAlert('Error', 'Please fill all shipping information');
        return;
    }
    
    const selectedItems = cart.filter(item => item.selected);
    const subtotal = selectedItems.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    const total = subtotal + 200; // Adding shipping cost
    
    // Create order
    const order = {
        id: orders.length > 0 ? Math.max(...orders.map(o => o.id)) + 1 : 1,
        userId: currentUser.id,
        date: new Date().toISOString(),
        items: selectedItems,
        shipping: {
            name: shippingName,
            address: shippingAddress,
            phone: shippingPhone
        },
        paymentMethod,
        status: 'pending',
        payment_status: 'pending',
        subtotal,
        shippingCost: 200,
        total
    };
    
    // Add to orders
    orders.push(order);
    localStorage.setItem('luxbags_orders', JSON.stringify(orders));
    
    // Process payment based on method
    if (paymentMethod === 'esewa') {
        initiateEsewaPayment(order.id, order.total);
    } else {
        // For COD, just complete the order
        completeOrder(order);
    }
}

// eSewa Payment Integration
function initiateEsewaPayment(orderId, amount) {
    // Show loading or redirecting message
    showAlert('Info', 'Redirecting to eSewa payment gateway...');
    
    // In a real implementation, you would make an API call to your backend
    // which would return the eSewa payment URL with parameters
    
    // For demonstration, we'll simulate the eSewa payment process
    setTimeout(() => {
        // Simulate payment success after 3 seconds
        simulateEsewaSuccess(orderId);
    }, 3000);
}

function simulateEsewaSuccess(orderId) {
    // Find the order
    const order = orders.find(o => o.id === orderId);
    if (order) {
        order.status = 'processing';
        order.payment_status = 'completed';
        localStorage.setItem('luxbags_orders', JSON.stringify(orders));
        
        // Remove items from cart
        cart = cart.filter(item => !item.selected);
        localStorage.setItem('luxbags_cart', JSON.stringify(cart));
        
        updateCartUI();
        showAlert('Success', `eSewa payment successful! Your order ID is #${orderId}`);
        showPage('home');
    }
}

// Complete order after payment
function completeOrder(order) {
    // Remove items from cart
    cart = cart.filter(item => !item.selected);
    localStorage.setItem('luxbags_cart', JSON.stringify(cart));
    
    updateCartUI();
    showAlert('Success', `Order placed successfully! Your order ID is #${order.id}`);
    showPage('home');
}

// Search products
function searchProducts() {
    const searchTerm = searchInput.value.toLowerCase().trim();
    
    if (searchTerm === '') {
        showAlert('Search', 'Please enter a search term');
        return;
    }
    
    // Filter products based on search term
    const filteredProducts = products.filter(product => 
        product.name.toLowerCase().includes(searchTerm) || 
        product.description.toLowerCase().includes(searchTerm) ||
        product.category.toLowerCase().includes(searchTerm)
    );
    
    // Show products page with filtered results
    showPage('products');
    
    const allProductsContainer = document.getElementById('all-products');
    allProductsContainer.innerHTML = '';
    
    if (filteredProducts.length === 0) {
        allProductsContainer.innerHTML = '<p class="no-products">No products found matching your search</p>';
    } else {
        filteredProducts.forEach(product => {
            allProductsContainer.appendChild(createProductCard(product));
        });
    }
}

// Attach event listeners
function attachEventListeners() {
    // Navigation links
    navLinks.forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            const page = e.target.dataset.page;
            showPage(page);
        });
    });
    
    // Footer links
    document.querySelectorAll('.footer-section a[data-page]').forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            const page = e.target.dataset.page;
            showPage(page);
        });
    });
    
    // Hero section buttons
    document.querySelectorAll('.slide-content .gold-button').forEach(button => {
        button.addEventListener('click', (e) => {
            e.preventDefault();
            const page = e.target.dataset.page;
            showPage(page);
        });
    });
    
    // Category cards
    categoryCards.forEach(card => {
        card.addEventListener('click', () => {
            const category = card.dataset.category;
            if (currentPage === 'categories') {
                loadCategoryProducts(category);
            } else {
                showPage('categories');
                setTimeout(() => {
                    loadCategoryProducts(category);
                }, 100);
            }
        });
    });
    
    // Modal triggers
    accountBtn.addEventListener('click', (e) => {
        e.preventDefault();
        if (isLoggedIn) {
            showAccountInfo();
        } else {
            showModal('login-modal');
        }
    });
    
    cartBtn.addEventListener('click', (e) => {
        e.preventDefault();
        if (!isLoggedIn) {
            showModal('login-modal');
            showAlert('Login Required', 'Please login to view your cart');
        } else {
            showPage('cart');
        }
    });
    
    shopNowBtn.addEventListener('click', (e) => {
        e.preventDefault();
        showPage('products');
    });
    
    showSignupBtn.addEventListener('click', (e) => {
        e.preventDefault();
        hideModal('login-modal');
        showModal('signup-modal');
    });
    
    showLoginBtn.addEventListener('click', (e) => {
        e.preventDefault();
        hideModal('signup-modal');
        showModal('login-modal');
    });
    
    adminLoginBtn.addEventListener('click', (e) => {
        e.preventDefault();
        hideModal('login-modal');
        showModal('admin-login-modal');
    });
    
    showUserLoginBtn.addEventListener('click', (e) => {
        e.preventDefault();
        hideModal('admin-login-modal');
        showModal('login-modal');
    });
    
    // Close modal buttons
    closeModalButtons.forEach(button => {
        button.addEventListener('click', () => {
            const modalId = button.dataset.modal;
            hideModal(modalId);
        });
    });
    
    // Click outside modal to close
    modals.forEach(modal => {
        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                hideModal(modal.id);
            }
        });
    });
    
    // Form submissions
    loginSubmitBtn.addEventListener('click', () => {
        const email = document.getElementById('login-email').value;
        const password = document.getElementById('login-password').value;
        login(email, password);
    });
    
    signupSubmitBtn.addEventListener('click', signup);
    
    adminLoginSubmitBtn.addEventListener('click', () => {
        const email = document.getElementById('admin-email').value;
        const password = document.getElementById('admin-password').value;
        adminLogin(email, password);
    });
    
    // Admin functionality
    adminBtn.addEventListener('click', (e) => {
        e.preventDefault();
        showPage('admin');
    });
    
    adminLink.addEventListener('click', (e) => {
        e.preventDefault();
        showPage('admin');
    });
    
    logoutAdminBtn.addEventListener('click', logout);
    
    addProductBtn.addEventListener('click', addNewProduct);
    
    updateProductBtn.addEventListener('click', updateProduct);
    
    // Checkout button
    checkoutBtn.addEventListener('click', checkout);
    
    // Place order button
    placeOrderBtn.addEventListener('click', placeOrder);
    
    // Account logout
    accountLogoutBtn.addEventListener('click', logout);
    
    // Search button
    searchBtn.addEventListener('click', searchProducts);
    
    // Search on enter key
    searchInput.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') {
            searchProducts();
        }
    });
    
    // Alert OK button
    alertOkBtn.addEventListener('click', () => {
        hideModal('alert-modal');
    });
    
    // Account tabs
    document.querySelectorAll('.tab-btn').forEach(button => {
        button.addEventListener('click', () => {
            const tab = button.dataset.tab;
            
            // Remove active class from all tabs and contents
            document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
            document.querySelectorAll('.tab-content').forEach(content => content.classList.remove('active'));
            
            // Add active class to clicked tab and corresponding content
            button.classList.add('active');
            document.getElementById(`${tab}-tab`).classList.add('active');
        });
    });
    
    // Admin tabs
    adminTabBtns.forEach(button => {
        button.addEventListener('click', () => {
            const tab = button.dataset.tab;
            
            // Remove active class from all tabs and contents
            document.querySelectorAll('.admin-tab-btn').forEach(btn => btn.classList.remove('active'));
            document.querySelectorAll('.admin-tab-content').forEach(content => content.classList.remove('active'));
            
            // Add active class to clicked tab and corresponding content
            button.classList.add('active');
            document.getElementById(`admin-${tab}-tab`).classList.add('active');
        });
    });
}

// Initialize the app when DOM is loaded
document.addEventListener('DOMContentLoaded', init);