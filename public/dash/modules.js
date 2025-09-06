// Modular Dashboard JavaScript Utilities for Medo Brand
// This file provides common functionality across all dashboard modules

document.addEventListener('DOMContentLoaded', function() {
    // Initialize common dashboard components
    initializeCommonComponents();
    initializeModuleSpecificFeatures();
});

// Initialize common components across all modules
function initializeCommonComponents() {
    initializeSearchFunctionality();
    initializeNotifications();
    initializeResponsiveSidebar();
    initializeBreadcrumbs();
    initializeFormValidation();
    initializeDataTables();
}

// Initialize module-specific features
function initializeModuleSpecificFeatures() {
    const currentPage = getCurrentPage();
    
                   switch(currentPage) {
                   case 'products':
                       initializeProductsModule();
                       break;
                   case 'users':
                       initializeUsersModule();
                       break;
                   case 'orders':
                       initializeOrdersModule();
                       break;
                   case 'inventory':
                       initializeInventoryModule();
                       break;
                   case 'staff':
                       initializeStaffModule();
                       break;
                   default:
                       // Main dashboard or other pages
                       break;
               }
}

// Get current page for module-specific initialization
function getCurrentPage() {
    const path = window.location.pathname;
    if (path.includes('/products/')) return 'products';
    if (path.includes('/users/')) return 'users';
    if (path.includes('/orders/')) return 'orders';
    return 'dashboard';
}

// Search functionality
function initializeSearchFunctionality() {
    const searchInputs = document.querySelectorAll('.search-bar input');
    searchInputs.forEach(input => {
        input.addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            performSearch(searchTerm);
        });
    });
}

// Perform search based on current module
function performSearch(searchTerm) {
    const currentPage = getCurrentPage();
    
    switch(currentPage) {
        case 'products':
            searchProducts(searchTerm);
            break;
        case 'users':
            searchUsers(searchTerm);
            break;
        case 'orders':
            searchOrders(searchTerm);
            break;
    }
}

// Search products
function searchProducts(searchTerm) {
    const productRows = document.querySelectorAll('.product-row, .table tbody tr');
    productRows.forEach(row => {
        const text = row.textContent.toLowerCase();
        if (text.includes(searchTerm)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

// Search users
function searchUsers(searchTerm) {
    const userRows = document.querySelectorAll('.user-row, .table tbody tr');
    userRows.forEach(row => {
        const text = row.textContent.toLowerCase();
        if (text.includes(searchTerm)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

// Search orders
function searchOrders(searchTerm) {
    const orderRows = document.querySelectorAll('.order-row, .table tbody tr');
    orderRows.forEach(row => {
        const text = row.textContent.toLowerCase();
        if (text.includes(searchTerm)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

// Notifications system
function initializeNotifications() {
    const notificationBells = document.querySelectorAll('.notifications i.fa-bell');
    notificationBells.forEach(bell => {
        bell.addEventListener('click', function() {
            showNotifications();
        });
    });
}

// Show notifications dropdown
function showNotifications() {
    // Create notifications dropdown if it doesn't exist
    let dropdown = document.querySelector('.notifications-dropdown');
    if (!dropdown) {
        dropdown = createNotificationsDropdown();
        document.querySelector('.notifications').appendChild(dropdown);
    }
    
    dropdown.classList.toggle('show');
}

// Create notifications dropdown
function createNotificationsDropdown() {
    const dropdown = document.createElement('div');
    dropdown.className = 'notifications-dropdown';
    dropdown.innerHTML = `
        <div class="notification-item">
            <i class="fas fa-info-circle text-info"></i>
            <span>New order #1234 received</span>
            <small>2 minutes ago</small>
        </div>
        <div class="notification-item">
            <i class="fas fa-exclamation-triangle text-warning"></i>
            <span>Low stock alert for Premium T-Shirt</span>
            <small>15 minutes ago</small>
        </div>
        <div class="notification-item">
            <i class="fas fa-check-circle text-success"></i>
            <span>Payment received for order #1230</span>
            <small>1 hour ago</small>
        </div>
    `;
    return dropdown;
}

// Responsive sidebar
function initializeResponsiveSidebar() {
    const sidebarToggle = document.querySelector('.sidebar-toggle');
    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', function() {
            document.querySelector('.sidebar').classList.toggle('collapsed');
            document.querySelector('.main-content').classList.toggle('expanded');
        });
    }
    
    // Close sidebar on mobile when clicking outside
    document.addEventListener('click', function(e) {
        if (window.innerWidth <= 768) {
            const sidebar = document.querySelector('.sidebar');
            const sidebarToggle = document.querySelector('.sidebar-toggle');
            
            if (!sidebar.contains(e.target) && !sidebarToggle.contains(e.target)) {
                sidebar.classList.remove('show');
            }
        }
    });
}

// Breadcrumb navigation
function initializeBreadcrumbs() {
    const breadcrumbs = document.querySelectorAll('.breadcrumb');
    breadcrumbs.forEach(breadcrumb => {
        const links = breadcrumb.querySelectorAll('a');
        links.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const href = this.getAttribute('href');
                if (href && href !== '#') {
                    window.location.href = href;
                }
            });
        });
    });
}

// Form validation
function initializeFormValidation() {
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!validateForm(this)) {
                e.preventDefault();
                showFormErrors(this);
            }
        });
    });
}

// Validate form fields
function validateForm(form) {
    let isValid = true;
    const requiredFields = form.querySelectorAll('[required]');
    
    requiredFields.forEach(field => {
        if (!field.value.trim()) {
            isValid = false;
            field.classList.add('is-invalid');
        } else {
            field.classList.remove('is-invalid');
        }
    });
    
    // Email validation
    const emailFields = form.querySelectorAll('input[type="email"]');
    emailFields.forEach(field => {
        if (field.value && !isValidEmail(field.value)) {
            isValid = false;
            field.classList.add('is-invalid');
        }
    });
    
    return isValid;
}

// Email validation helper
function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

// Show form errors
function showFormErrors(form) {
    const errorDiv = form.querySelector('.form-errors') || createFormErrorsDiv(form);
    errorDiv.innerHTML = '<div class="alert alert-danger">Please fill in all required fields correctly.</div>';
    errorDiv.style.display = 'block';
}

// Create form errors div
function createFormErrorsDiv(form) {
    const errorDiv = document.createElement('div');
    errorDiv.className = 'form-errors mb-3';
    form.insertBefore(errorDiv, form.firstChild);
    return errorDiv;
}

// Data tables functionality
function initializeDataTables() {
    const tables = document.querySelectorAll('.table');
    tables.forEach(table => {
        initializeTableSorting(table);
        initializeTablePagination(table);
    });
}

// Initialize table sorting
function initializeTableSorting(table) {
    const headers = table.querySelectorAll('th[data-sortable]');
    headers.forEach(header => {
        header.addEventListener('click', function() {
            const column = this.cellIndex;
            const rows = Array.from(table.querySelectorAll('tbody tr'));
            const isAscending = this.classList.contains('sort-asc');
            
            // Sort rows
            rows.sort((a, b) => {
                const aValue = a.cells[column].textContent.trim();
                const bValue = b.cells[column].textContent.trim();
                
                if (isAscending) {
                    return bValue.localeCompare(aValue);
                } else {
                    return aValue.localeCompare(bValue);
                }
            });
            
            // Update table
            const tbody = table.querySelector('tbody');
            rows.forEach(row => tbody.appendChild(row));
            
            // Update sort indicators
            headers.forEach(h => h.classList.remove('sort-asc', 'sort-desc'));
            this.classList.add(isAscending ? 'sort-desc' : 'sort-asc');
        });
    });
}

// Initialize table pagination
function initializeTablePagination(table) {
    const pagination = table.nextElementSibling;
    if (pagination && pagination.classList.contains('pagination')) {
        const pageLinks = pagination.querySelectorAll('.page-link');
        pageLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const page = this.getAttribute('data-page');
                if (page) {
                    goToPage(table, parseInt(page));
                }
            });
        });
    }
}

// Go to specific page
function goToPage(table, page) {
    const rows = table.querySelectorAll('tbody tr');
    const rowsPerPage = 10; // Default rows per page
    const startIndex = (page - 1) * rowsPerPage;
    const endIndex = startIndex + rowsPerPage;
    
    rows.forEach((row, index) => {
        if (index >= startIndex && index < endIndex) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
    
    // Update pagination active state
    updatePaginationActiveState(table, page);
}

// Update pagination active state
function updatePaginationActiveState(table, activePage) {
    const pagination = table.nextElementSibling;
    if (pagination) {
        const pageLinks = pagination.querySelectorAll('.page-link');
        pageLinks.forEach(link => {
            link.parentElement.classList.remove('active');
            if (link.getAttribute('data-page') == activePage) {
                link.parentElement.classList.add('active');
            }
        });
    }
}

// Products module specific initialization
function initializeProductsModule() {
    initializeProductForms();
    initializeProductActions();
}

// Initialize product forms
function initializeProductForms() {
    const addForm = document.querySelector('#addProductForm');
    const editForm = document.querySelector('#editProductForm');
    
    if (addForm) {
        addForm.addEventListener('submit', handleProductSubmit);
    }
    
    if (editForm) {
        editForm.addEventListener('submit', handleProductSubmit);
    }
}

// Handle product form submission
function handleProductSubmit(e) {
    e.preventDefault();
    
    // Show loading state
    const submitBtn = e.target.querySelector('button[type="submit"]');
    const originalText = submitBtn.textContent;
    submitBtn.textContent = 'Saving...';
    submitBtn.disabled = true;
    
    // Simulate API call
    setTimeout(() => {
        showSuccessMessage('Product saved successfully!');
        submitBtn.textContent = originalText;
        submitBtn.disabled = false;
        
        // Redirect to products list
        setTimeout(() => {
            window.location.href = '../index.html';
        }, 1500);
    }, 1000);
}

// Initialize product actions
function initializeProductActions() {
    const deleteButtons = document.querySelectorAll('.btn-delete');
    deleteButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const productId = this.getAttribute('data-product-id');
            if (productId) {
                showDeleteConfirmation(productId);
            }
        });
    });
}

// Show delete confirmation
function showDeleteConfirmation(productId) {
    if (confirm('Are you sure you want to delete this product? This action cannot be undone.')) {
        // Simulate deletion
        showSuccessMessage('Product deleted successfully!');
        setTimeout(() => {
            window.location.href = '../index.html';
        }, 1500);
    }
}

// Users module specific initialization
function initializeUsersModule() {
    initializeUserForms();
    initializeUserActions();
}

// Initialize user forms
function initializeUserForms() {
    const addForm = document.querySelector('#addUserForm');
    const editForm = document.querySelector('#editUserForm');
    
    if (addForm) {
        addForm.addEventListener('submit', handleUserSubmit);
    }
    
    if (editForm) {
        editForm.addEventListener('submit', handleUserSubmit);
    }
}

// Handle user form submission
function handleUserSubmit(e) {
    e.preventDefault();
    
    // Show loading state
    const submitBtn = e.target.querySelector('button[type="submit"]');
    const originalText = submitBtn.textContent;
    submitBtn.textContent = 'Saving...';
    submitBtn.disabled = true;
    
    // Simulate API call
    setTimeout(() => {
        showSuccessMessage('User saved successfully!');
        submitBtn.textContent = originalText;
        submitBtn.disabled = false;
        
        // Redirect to users list
        setTimeout(() => {
            window.location.href = '../index.html';
        }, 1500);
    }, 1000);
}

// Initialize user actions
function initializeUserActions() {
    const deleteButtons = document.querySelectorAll('.btn-delete');
    deleteButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const userId = this.getAttribute('data-user-id');
            if (userId) {
                showDeleteConfirmation(userId);
            }
        });
    });
}

// Orders module specific initialization
function initializeOrdersModule() {
    initializeOrderActions();
}

// Initialize order actions
function initializeOrderActions() {
    const viewButtons = document.querySelectorAll('.btn-view');
    viewButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const orderId = this.getAttribute('data-order-id');
            if (orderId) {
                window.location.href = `details.html?id=${orderId}`;
            }
        });
    });
}

// Utility functions
function showSuccessMessage(message) {
    const alertDiv = document.createElement('div');
    alertDiv.className = 'alert alert-success alert-dismissible fade show';
    alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    // Insert at the top of the main content
    const mainContent = document.querySelector('.main-content');
    const firstChild = mainContent.firstChild;
    mainContent.insertBefore(alertDiv, firstChild);
    
    // Auto-remove after 5 seconds
    setTimeout(() => {
        if (alertDiv.parentNode) {
            alertDiv.remove();
        }
    }, 5000);
}

function showErrorMessage(message) {
    const alertDiv = document.createElement('div');
    alertDiv.className = 'alert alert-danger alert-dismissible fade show';
    alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    // Insert at the top of the main content
    const mainContent = document.querySelector('.main-content');
    const firstChild = mainContent.firstChild;
    mainContent.insertBefore(alertDiv, firstChild);
    
    // Auto-remove after 5 seconds
    setTimeout(() => {
        if (alertDiv.parentNode) {
            alertDiv.remove();
        }
    }, 5000);
}

// Initialize inventory module
function initializeInventoryModule() {
    initializeInventoryActions();
}

// Initialize inventory actions
function initializeInventoryActions() {
    const deleteButtons = document.querySelectorAll('.btn-delete');
    deleteButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const itemId = this.getAttribute('data-item-id');
            if (itemId) {
                showDeleteConfirmation(itemId);
            }
        });
    });
}

// Initialize staff module
function initializeStaffModule() {
    initializeStaffActions();
}

// Initialize staff actions
function initializeStaffActions() {
    const deleteButtons = document.querySelectorAll('.btn-delete');
    deleteButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const staffId = this.getAttribute('data-staff-id');
            if (staffId) {
                showDeleteConfirmation(staffId);
            }
        });
    });
}

// Export functions for use in other modules
window.MedoDashboard = {
    showSuccessMessage,
    showErrorMessage,
    performSearch,
    validateForm,
    initializeCommonComponents
};
