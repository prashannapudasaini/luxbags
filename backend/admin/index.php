<?php
// Admin dashboard - simple authentication check
session_start();

// Check if user is logged in as admin
if (!isset($_SESSION['user']) || !$_SESSION['user']['is_admin']) {
    header("Location: ../api/auth.php?action=admin_login");
    exit();
}

// Simple admin dashboard UI
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LuxBags Admin Dashboard</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .logout { color: #fff; background: #d9534f; padding: 8px 15px; text-decoration: none; border-radius: 4px; }
        .tabs { display: flex; border-bottom: 1px solid #ddd; margin-bottom: 20px; }
        .tab { padding: 10px 20px; cursor: pointer; }
        .tab.active { border-bottom: 2px solid #D4AF37; font-weight: bold; }
        .tab-content { display: none; }
        .tab-content.active { display: block; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #f5f5f5; }
        .btn { padding: 5px 10px; text-decoration: none; border-radius: 3px; }
        .btn-edit { background: #5bc0de; color: white; }
        .btn-delete { background: #d9534f; color: white; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>LuxBags Admin Dashboard</h1>
        <a href="../api/auth.php?action=logout" class="logout">Logout</a>
    </div>

    <div class="tabs">
        <div class="tab active" data-tab="products">Products</div>
        <div class="tab" data-tab="orders">Orders</div>
        <div class="tab" data-tab="add-product">Add Product</div>
    </div>

    <div class="tab-content active" id="products-tab">
        <h2>Product Management</h2>
        <table id="products-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Category</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <!-- Products will be loaded via JavaScript -->
            </tbody>
        </table>
    </div>

    <div class="tab-content" id="orders-tab">
        <h2>Order Management</h2>
        <table id="orders-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Customer</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <!-- Orders will be loaded via JavaScript -->
            </tbody>
        </table>
    </div>

    <div class="tab-content" id="add-product-tab">
        <h2>Add New Product</h2>
        <form id="add-product-form" enctype="multipart/form-data">
            <div class="form-group">
                <label for="name">Product Name</label>
                <input type="text" id="name" name="name" required>
            </div>
            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="4" required></textarea>
            </div>
            <div class="form-group">
                <label for="price">Price (NPR)</label>
                <input type="number" id="price" name="price" step="0.01" required>
            </div>
            <div class="form-group">
                <label for="original_price">Original Price (NPR) - Optional</label>
                <input type="number" id="original_price" name="original_price" step="0.01">
            </div>
            <div class="form-group">
                <label for="category_id">Category</label>
                <select id="category_id" name="category_id" required>
                    <option value="">Select Category</option>
                    <!-- Categories will be loaded via JavaScript -->
                </select>
            </div>
            <div class="form-group">
                <label for="image">Product Image</label>
                <input type="file" id="image" name="image" accept="image/*" required>
            </div>
            <div class="form-group">
                <label for="featured">Featured</label>
                <select id="featured" name="featured">
                    <option value="0">No</option>
                    <option value="1">Yes</option>
                </select>
            </div>
            <div class="form-group">
                <label for="new">New Arrival</label>
                <select id="new" name="new">
                    <option value="0">No</option>
                    <option value="1">Yes</option>
                </select>
            </div>
            <div class="form-group">
                <label for="stock">Stock</label>
                <input type="number" id="stock" name="stock" value="0" required>
            </div>
            <button type="submit">Add Product</button>
        </form>
    </div>

    <script>
        // Simple JavaScript to handle tabs and API calls
        document.addEventListener('DOMContentLoaded', function() {
            // Tab functionality
            const tabs = document.querySelectorAll('.tab');
            const tabContents = document.querySelectorAll('.tab-content');
            
            tabs.forEach(tab => {
                tab.addEventListener('click', () => {
                    const tabId = tab.getAttribute('data-tab');
                    
                    // Update active tab
                    tabs.forEach(t => t.classList.remove('active'));
                    tabContents.forEach(tc => tc.classList.remove('active'));
                    
                    tab.classList.add('active');
                    document.getElementById(`${tabId}-tab`).classList.add('active');
                    
                    // Load data if needed
                    if (tabId === 'products') loadProducts();
                    if (tabId === 'orders') loadOrders();
                    if (tabId === 'add-product') loadCategories();
                });
            });
            
            // Load initial data
            loadProducts();
            loadCategories();
            
            // Form submission
            document.getElementById('add-product-form').addEventListener('submit', function(e) {
                e.preventDefault();
                addProduct();
            });
        });
        
        function loadProducts() {
            // Load products from API
            fetch('../api/products.php')
                .then(response => response.json())
                .then(data => {
                    const tbody = document.querySelector('#products-table tbody');
                    tbody.innerHTML = '';
                    
                    if (data.records && data.records.length > 0) {
                        data.records.forEach(product => {
                            const row = document.createElement('tr');
                            row.innerHTML = `
                                <td>${product.id}</td>
                                <td>${product.name}</td>
                                <td>रु ${product.price}</td>
                                <td>${product.category_name}</td>
                                <td>
                                    <a href="#" class="btn btn-edit" data-id="${product.id}">Edit</a>
                                    <a href="#" class="btn btn-delete" data-id="${product.id}">Delete</a>
                                </td>
                            `;
                            tbody.appendChild(row);
                        });
                    }
                })
                .catch(error => console.error('Error loading products:', error));
        }
        
        function loadOrders() {
            // Load orders from API
            fetch('../api/orders.php')
                .then(response => response.json())
                .then(data => {
                    const tbody = document.querySelector('#orders-table tbody');
                    tbody.innerHTML = '';
                    
                    if (data.records && data.records.length > 0) {
                        data.records.forEach(order => {
                            const row = document.createElement('tr');
                            row.innerHTML = `
                                <td>${order.id}</td>
                                <td>${order.user_name}</td>
                                <td>रु ${order.total_amount}</td>
                                <td>${order.status}</td>
                                <td>${order.created_at}</td>
                                <td>
                                    <a href="#" class="btn btn-edit" data-id="${order.id}">View</a>
                                </td>
                            `;
                            tbody.appendChild(row);
                        });
                    }
                })
                .catch(error => console.error('Error loading orders:', error));
        }
        
        function loadCategories() {
            // Load categories for dropdown
            fetch('../api/categories.php')
                .then(response => response.json())
                .then(data => {
                    const select = document.getElementById('category_id');
                    select.innerHTML = '<option value="">Select Category</option>';
                    
                    if (data.records && data.records.length > 0) {
                        data.records.forEach(category => {
                            const option = document.createElement('option');
                            option.value = category.id;
                            option.textContent = category.name;
                            select.appendChild(option);
                        });
                    }
                })
                .catch(error => console.error('Error loading categories:', error));
        }
        
        function addProduct() {
            const form = document.getElementById('add-product-form');
            const formData = new FormData(form);
            
            // Add admin token (in a real app, this would be handled securely)
            formData.append('token', '<?php echo $_SESSION['user']['token'] ?? ''; ?>');
            
            fetch('../api/products.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 201) {
                    alert('Product added successfully!');
                    form.reset();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error adding product:', error);
                alert('Error adding product');
            });
        }
    </script>
</body>
</html>