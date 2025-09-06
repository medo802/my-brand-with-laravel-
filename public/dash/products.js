// Products Management JavaScript for Medo Brand

// Sample products data
let products = [
    {
        id: 1,
        name: "Premium Cotton T-Shirt",
        category: "casual",
        price: 29.99,
        stock: 156,
        status: "active",
        sku: "TSH-001",
        description: "High-quality cotton t-shirt with modern fit",
        image: "https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=80&h=80&fit=crop",
        sales: 2847,
        revenue: 28470
    },
    {
        id: 2,
        name: "Denim Jacket",
        category: "outerwear",
        price: 89.99,
        stock: 23,
        status: "active",
        sku: "DJ-001",
        description: "Classic denim jacket with vintage styling",
        image: "https://images.unsplash.com/photo-1594633312681-425c7b97ccd1?w=80&h=80&fit=crop",
        sales: 1923,
        revenue: 38460
    },
    {
        id: 3,
        name: "Formal Business Shirt",
        category: "business",
        price: 59.99,
        stock: 89,
        status: "active",
        sku: "FBS-001",
        description: "Professional business shirt for formal occasions",
        image: "https://images.unsplash.com/photo-1544966503-7cc5ac882d5f?w=80&h=80&fit=crop",
        sales: 1456,
        revenue: 21840
    },
    {
        id: 4,
        name: "Casual Hoodie",
        category: "casual",
        price: 49.99,
        stock: 67,
        status: "active",
        sku: "CH-001",
        description: "Comfortable hoodie for everyday wear",
        image: "https://images.unsplash.com/photo-1556821840-3a63f95609a7?w=80&h=80&fit=crop",
        sales: 1234,
        revenue: 18510
    },
    {
        id: 5,
        name: "Leather Belt",
        category: "accessories",
        price: 24.99,
        stock: 234,
        status: "active",
        sku: "LB-001",
        description: "Genuine leather belt with classic buckle",
        image: "https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=80&h=80&fit=crop",
        sales: 892,
        revenue: 13380
    },
    {
        id: 6,
        name: "Summer Dress",
        category: "casual",
        price: 79.99,
        stock: 0,
        status: "inactive",
        sku: "SD-001",
        description: "Light summer dress with floral pattern",
        image: "https://images.unsplash.com/photo-1515372039744-b8f02a3ae446?w=80&h=80&fit=crop",
        sales: 567,
        revenue: 17010
    },
    {
        id: 7,
        name: "Winter Coat",
        category: "outerwear",
        price: 129.99,
        stock: 12,
        status: "active",
        sku: "WC-001",
        description: "Warm winter coat with faux fur trim",
        image: "https://images.unsplash.com/photo-1544966503-7cc5ac882d5f?w=80&h=80&fit=crop",
        sales: 345,
        revenue: 17250
    },
    {
        id: 8,
        name: "Business Tie",
        category: "accessories",
        price: 34.99,
        stock: 178,
        status: "active",
        sku: "BT-001",
        description: "Silk business tie in various colors",
        image: "https://images.unsplash.com/photo-1594633312681-425c7b97ccd1?w=80&h=80&fit=crop",
        sales: 678,
        revenue: 10170
    }
];

let currentView = 'grid';
let currentPage = 1;
let itemsPerPage = 20;
let filteredProducts = [...products];
let productToDelete = null;

// Initialize products page
document.addEventListener('DOMContentLoaded', function() {
    initializeProductsPage();
    setupEventListeners();
    renderProducts();
});

// Initialize products page
function initializeProductsPage() {
    // Set up view switching
    const viewBtns = document.querySelectorAll('.view-btn');
    viewBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const view = this.dataset.view;
            switchView(view);
        });
    });

    // Set up select all functionality
    const selectAllCheckbox = document.getElementById('selectAll');
    if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener('change', function() {
            const checkboxes = document.querySelectorAll('.product-checkbox');
            checkboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
        });
    }
}

// Setup event listeners
function setupEventListeners() {
    // Search functionality
    const searchInput = document.querySelector('.search-bar input');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const query = this.value.toLowerCase();
            filterProducts(query);
        });
    }
}

// Switch between grid and list view
function switchView(view) {
    currentView = view;
    
    // Update active button
    const viewBtns = document.querySelectorAll('.view-btn');
    viewBtns.forEach(btn => {
        btn.classList.remove('active');
        if (btn.dataset.view === view) {
            btn.classList.add('active');
        }
    });

    // Show/hide appropriate view
    const gridView = document.getElementById('productsGrid');
    const listView = document.getElementById('productsList');
    
    if (view === 'grid') {
        gridView.classList.remove('hidden');
        listView.classList.add('hidden');
    } else {
        gridView.classList.add('hidden');
        listView.classList.remove('hidden');
    }

    renderProducts();
}

// Filter products based on search query and filters
function filterProducts(query = '') {
    filteredProducts = products.filter(product => {
        const matchesSearch = product.name.toLowerCase().includes(query) ||
                            product.description.toLowerCase().includes(query) ||
                            product.sku.toLowerCase().includes(query);
        
        const categoryFilter = document.getElementById('categoryFilter').value;
        const statusFilter = document.getElementById('statusFilter').value;
        const stockFilter = document.getElementById('stockFilter').value;
        const minPrice = document.getElementById('minPrice').value;
        const maxPrice = document.getElementById('maxPrice').value;

        const matchesCategory = !categoryFilter || product.category === categoryFilter;
        const matchesStatus = !statusFilter || product.status === statusFilter;
        
        let matchesStock = true;
        if (stockFilter === 'in-stock') matchesStock = product.stock > 10;
        else if (stockFilter === 'low-stock') matchesStock = product.stock <= 10 && product.stock > 0;
        else if (stockFilter === 'out-of-stock') matchesStock = product.stock === 0;

        const matchesPrice = (!minPrice || product.price >= parseFloat(minPrice)) &&
                           (!maxPrice || product.price <= parseFloat(maxPrice));

        return matchesSearch && matchesCategory && matchesStatus && matchesStock && matchesPrice;
    });

    currentPage = 1;
    renderProducts();
    updateResultsCount();
}

// Apply filters
function applyFilters() {
    filterProducts();
}

// Clear all filters
function clearFilters() {
    document.getElementById('categoryFilter').value = '';
    document.getElementById('statusFilter').value = '';
    document.getElementById('stockFilter').value = '';
    document.getElementById('minPrice').value = '';
    document.getElementById('maxPrice').value = '';
    
    const searchInput = document.querySelector('.search-bar input');
    if (searchInput) searchInput.value = '';
    
    filterProducts();
}

// Render products based on current view
function renderProducts() {
    if (currentView === 'grid') {
        renderGridView();
    } else {
        renderListView();
    }
}

// Render grid view
function renderGridView() {
    const gridContainer = document.getElementById('productsGrid');
    const startIndex = (currentPage - 1) * itemsPerPage;
    const endIndex = startIndex + itemsPerPage;
    const pageProducts = filteredProducts.slice(startIndex, endIndex);

    gridContainer.innerHTML = pageProducts.map(product => `
        <div class="product-card" data-id="${product.id}">
            <div class="product-image">
                <img src="${product.image}" alt="${product.name}">
                <div class="product-actions">
                    <button class="action-btn edit" onclick="editProduct(${product.id})" title="Edit">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button class="action-btn delete" onclick="deleteProduct(${product.id})" title="Delete">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
            <div class="product-info">
                <h4>${product.name}</h4>
                <p class="product-category">${getCategoryName(product.category)}</p>
                <div class="product-price">$${product.price.toFixed(2)}</div>
                <div class="product-stock ${getStockClass(product.stock)}">
                    ${getStockText(product.stock)}
                </div>
                <div class="product-status ${product.status}">
                    ${product.status.charAt(0).toUpperCase() + product.status.slice(1)}
                </div>
                <div class="product-sales">
                    <span>${product.sales} sold</span>
                    <span>$${product.revenue.toLocaleString()}</span>
                </div>
            </div>
        </div>
    `).join('');
}

// Render list view
function renderListView() {
    const tableBody = document.getElementById('productsTableBody');
    const startIndex = (currentPage - 1) * itemsPerPage;
    const endIndex = startIndex + itemsPerPage;
    const pageProducts = filteredProducts.slice(startIndex, endIndex);

    tableBody.innerHTML = pageProducts.map(product => `
        <tr data-id="${product.id}">
            <td>
                <input type="checkbox" class="product-checkbox" value="${product.id}">
            </td>
            <td>
                <div class="product-cell">
                    <img src="${product.image}" alt="${product.name}">
                    <div>
                        <h4>${product.name}</h4>
                        <p>SKU: ${product.sku}</p>
                    </div>
                </div>
            </td>
            <td>${getCategoryName(product.category)}</td>
            <td>$${product.price.toFixed(2)}</td>
            <td>
                <span class="stock-badge ${getStockClass(product.stock)}">
                    ${product.stock}
                </span>
            </td>
            <td>
                <span class="status-badge ${product.status}">
                    ${product.status.charAt(0).toUpperCase() + product.status.slice(1)}
                </span>
            </td>
            <td>
                <div class="action-buttons">
                    <button class="btn-icon edit" onclick="editProduct(${product.id})" title="Edit">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button class="btn-icon delete" onclick="deleteProduct(${product.id})" title="Delete">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </td>
        </tr>
    `).join('');
}

// Get category name
function getCategoryName(category) {
    const categories = {
        'casual': 'Casual Wear',
        'business': 'Business Wear',
        'outerwear': 'Outerwear',
        'accessories': 'Accessories'
    };
    return categories[category] || category;
}

// Get stock class for styling
function getStockClass(stock) {
    if (stock === 0) return 'out-of-stock';
    if (stock <= 10) return 'low-stock';
    return 'in-stock';
}

// Get stock text
function getStockText(stock) {
    if (stock === 0) return 'Out of Stock';
    if (stock <= 10) return `${stock} left`;
    return `${stock} in stock`;
}

// Update results count
function updateResultsCount() {
    const resultsCount = document.querySelector('.results-count');
    if (resultsCount) {
        const total = filteredProducts.length;
        const start = total > 0 ? (currentPage - 1) * itemsPerPage + 1 : 0;
        const end = Math.min(currentPage * itemsPerPage, total);
        resultsCount.textContent = `Showing ${start}-${end} of ${total} products`;
    }
}

// Change page
function changePage(direction) {
    const totalPages = Math.ceil(filteredProducts.length / itemsPerPage);
    
    if (direction === 'prev' && currentPage > 1) {
        currentPage--;
    } else if (direction === 'next' && currentPage < totalPages) {
        currentPage++;
    }
    
    renderProducts();
    updatePagination();
}

// Update pagination
function updatePagination() {
    const totalPages = Math.ceil(filteredProducts.length / itemsPerPage);
    const pagination = document.querySelector('.pagination');
    
    if (pagination) {
        const pageNumbers = pagination.querySelector('.page-numbers');
        pageNumbers.innerHTML = '';
        
        for (let i = 1; i <= totalPages; i++) {
            if (i === 1 || i === totalPages || (i >= currentPage - 2 && i <= currentPage + 2)) {
                const button = document.createElement('button');
                button.className = `page-btn ${i === currentPage ? 'active' : ''}`;
                button.textContent = i;
                button.onclick = () => {
                    currentPage = i;
                    renderProducts();
                    updatePagination();
                };
                pageNumbers.appendChild(button);
            } else if (i === currentPage - 3 || i === currentPage + 3) {
                const span = document.createElement('span');
                span.textContent = '...';
                pageNumbers.appendChild(span);
            }
        }
    }
}

// Open add product modal
function openAddProductModal() {
    const modal = document.getElementById('addProductModal');
    modal.classList.add('show');
    document.body.style.overflow = 'hidden';
}

// Close add product modal
function closeAddProductModal() {
    const modal = document.getElementById('addProductModal');
    modal.classList.remove('show');
    document.body.style.overflow = '';
    
    // Reset form
    document.getElementById('addProductForm').reset();
}

// Save new product
function saveProduct() {
    const form = document.getElementById('addProductForm');
    const formData = new FormData(form);
    
    // Validate required fields
    const name = document.getElementById('productName').value.trim();
    const category = document.getElementById('productCategory').value;
    const price = document.getElementById('productPrice').value;
    const stock = document.getElementById('productStock').value;
    
    if (!name || !category || !price || !stock) {
        showNotification('Please fill in all required fields.', 'error');
        return;
    }
    
    // Create new product
    const newProduct = {
        id: products.length + 1,
        name: name,
        category: category,
        price: parseFloat(price),
        stock: parseInt(stock),
        status: document.getElementById('productStatus').value,
        sku: document.getElementById('productSKU').value || generateSKU(),
        description: document.getElementById('productDescription').value,
        image: document.getElementById('productImage').files[0] ? 
               URL.createObjectURL(document.getElementById('productImage').files[0]) :
               'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=80&h=80&fit=crop',
        sales: 0,
        revenue: 0
    };
    
    // Add to products array
    products.push(newProduct);
    
    // Close modal and refresh
    closeAddProductModal();
    filterProducts();
    showNotification('Product added successfully!', 'success');
}

// Generate SKU
function generateSKU() {
    const prefix = 'PROD';
    const timestamp = Date.now().toString().slice(-6);
    return `${prefix}-${timestamp}`;
}

// Edit product
function editProduct(productId) {
    const product = products.find(p => p.id === productId);
    if (!product) return;
    
    // For now, just show a notification
    // In a real application, you would open an edit modal
    showNotification(`Editing product: ${product.name}`, 'info');
    
    // You could implement edit functionality here
    // openEditProductModal(product);
}

// Delete product
function deleteProduct(productId) {
    const product = products.find(p => p.id === productId);
    if (!product) return;
    
    productToDelete = product;
    document.getElementById('deleteProductName').textContent = product.name;
    
    const modal = document.getElementById('deleteConfirmModal');
    modal.classList.add('show');
    document.body.style.overflow = 'hidden';
}

// Close delete modal
function closeDeleteModal() {
    const modal = document.getElementById('deleteConfirmModal');
    modal.classList.remove('show');
    document.body.style.overflow = '';
    productToDelete = null;
}

// Confirm delete
function confirmDelete() {
    if (!productToDelete) return;
    
    // Remove product from array
    const index = products.findIndex(p => p.id === productToDelete.id);
    if (index > -1) {
        products.splice(index, 1);
    }
    
    // Close modal and refresh
    closeDeleteModal();
    filterProducts();
    showNotification(`Product "${productToDelete.name}" deleted successfully!`, 'success');
}

// Show notification
function showNotification(message, type = 'info') {
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.innerHTML = `
        <div class="notification-content">
            <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : 'info-circle'}"></i>
            <span>${message}</span>
        </div>
        <button class="notification-close">&times;</button>
    `;
    
    // Add to body
    document.body.appendChild(notification);
    
    // Show notification
    setTimeout(() => notification.classList.add('show'), 100);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        notification.classList.remove('show');
        setTimeout(() => notification.remove(), 300);
    }, 5000);
    
    // Close button functionality
    const closeBtn = notification.querySelector('.notification-close');
    closeBtn.addEventListener('click', () => {
        notification.classList.remove('show');
        setTimeout(() => notification.remove(), 300);
    });
}

// Close modals when clicking outside
document.addEventListener('click', function(e) {
    const modals = document.querySelectorAll('.modal');
    modals.forEach(modal => {
        if (e.target === modal) {
            modal.classList.remove('show');
            document.body.style.overflow = '';
        }
    });
});

// Close modals with Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        const modals = document.querySelectorAll('.modal');
        modals.forEach(modal => {
            if (modal.classList.contains('show')) {
                modal.classList.remove('show');
                document.body.style.overflow = '';
            }
        });
    }
});

// Export functions for external use
window.ProductsManager = {
    addProduct: saveProduct,
    editProduct: editProduct,
    deleteProduct: deleteProduct,
    filterProducts: filterProducts,
    switchView: switchView
};
