// Dashboard JavaScript for Medo Brand

document.addEventListener('DOMContentLoaded', function() {
    // Initialize all dashboard components
    initializeSalesChart();
    initializeTimeFilters();
    initializeMessageHandling();
    initializeSearchFunctionality();
    initializeNotifications();
    initializeResponsiveSidebar();
    
    // Add smooth scrolling and animations
    addScrollAnimations();
});

// Sales Chart Initialization
function initializeSalesChart() {
    const ctx = document.getElementById('salesChart');
    if (!ctx) return;

    // Sample data for different time periods
    const chartData = {
        weekly: {
            labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
            revenue: [12500, 15800, 14200, 18900, 22100, 28400, 26700],
            orders: [89, 112, 98, 134, 156, 189, 167]
        },
        monthly: {
            labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
            revenue: [89000, 102000, 115000, 124580],
            orders: [623, 712, 801, 1247]
        },
        yearly: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            revenue: [89000, 102000, 115000, 124580, 135000, 148000, 156000, 162000, 175000, 189000, 198000, 210000],
            orders: [623, 712, 801, 1247, 1356, 1489, 1567, 1623, 1756, 1892, 1987, 2100]
        }
    };

    // Create the chart
    const salesChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: chartData.weekly.labels,
            datasets: [
                {
                    label: 'Revenue ($)',
                    data: chartData.weekly.revenue,
                    borderColor: '#667eea',
                    backgroundColor: 'rgba(102, 126, 234, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#667eea',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 6,
                    pointHoverRadius: 8
                },
                {
                    label: 'Orders',
                    data: chartData.weekly.orders,
                    borderColor: '#764ba2',
                    backgroundColor: 'rgba(118, 75, 162, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#764ba2',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 6,
                    pointHoverRadius: 8
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        usePointStyle: true,
                        padding: 20,
                        font: {
                            size: 12,
                            weight: '600'
                        }
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    titleColor: '#fff',
                    bodyColor: '#fff',
                    borderColor: '#667eea',
                    borderWidth: 1,
                    cornerRadius: 10,
                    displayColors: true,
                    callbacks: {
                        label: function(context) {
                            if (context.dataset.label === 'Revenue ($)') {
                                return `Revenue: $${context.parsed.y.toLocaleString()}`;
                            }
                            return `Orders: ${context.parsed.y}`;
                        }
                    }
                }
            },
            scales: {
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        font: {
                            size: 12,
                            weight: '600'
                        },
                        color: '#7f8c8d'
                    }
                },
                y: {
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)',
                        drawBorder: false
                    },
                    ticks: {
                        font: {
                            size: 12,
                            weight: '600'
                        },
                        color: '#7f8c8d',
                        callback: function(value, index, values) {
                            if (index === 0) return '';
                            return '$' + value.toLocaleString();
                        }
                    }
                }
            },
            interaction: {
                intersect: false,
                mode: 'index'
            },
            elements: {
                point: {
                    hoverBackgroundColor: '#667eea'
                }
            }
        }
    });

    // Store chart reference for updates
    window.salesChart = salesChart;
    window.chartData = chartData;
}

// Time Filter Functionality
function initializeTimeFilters() {
    const filterBtns = document.querySelectorAll('.filter-btn');
    
    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            // Remove active class from all buttons
            filterBtns.forEach(b => b.classList.remove('active'));
            
            // Add active class to clicked button
            this.classList.add('active');
            
            // Update chart data
            const period = this.dataset.period;
            updateChartData(period);
            
            // Update stats based on period
            updateStatsForPeriod(period);
        });
    });
}

// Update Chart Data
function updateChartData(period) {
    if (!window.salesChart || !window.chartData) return;
    
    const chart = window.salesChart;
    const data = window.chartData[period];
    
    chart.data.labels = data.labels;
    chart.data.datasets[0].data = data.revenue;
    chart.data.datasets[1].data = data.orders;
    
    chart.update('active');
}

// Update Stats for Different Periods
function updateStatsForPeriod(period) {
    const statsData = {
        weekly: {
            revenue: '$24,580',
            orders: '247',
            customers: '92',
            growth: '23.4%'
        },
        monthly: {
            revenue: '$124,580',
            orders: '1,247',
            customers: '892',
            growth: '23.4%'
        },
        yearly: {
            revenue: '$1,456,580',
            orders: '15,247',
            customers: '8,892',
            growth: '23.4%'
        }
    };
    
    const data = statsData[period];
    const statValues = document.querySelectorAll('.stat-value');
    
    if (statValues.length >= 4) {
        statValues[0].textContent = data.revenue;
        statValues[1].textContent = data.orders;
        statValues[2].textContent = data.customers;
        statValues[3].textContent = data.growth;
    }
}

// Message Handling
function initializeMessageHandling() {
    // Mark as read functionality
    const markReadBtns = document.querySelectorAll('.btn-mark-read');
    markReadBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const messageItem = this.closest('.message-item');
            messageItem.classList.remove('unread');
            this.remove();
            
            // Update unread count
            updateUnreadCount();
        });
    });
    
    // Reply functionality
    const replyBtns = document.querySelectorAll('.btn-reply');
    replyBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const customerName = this.closest('.message-content').querySelector('h4').textContent;
            showReplyModal(customerName);
        });
    });
}

// Update Unread Count
function updateUnreadCount() {
    const unreadMessages = document.querySelectorAll('.message-item.unread');
    const unreadCount = document.querySelector('.unread-count');
    
    if (unreadCount) {
        unreadCount.textContent = `${unreadMessages.length} unread`;
    }
}

// Show Reply Modal
function showReplyModal(customerName) {
    // Create modal HTML
    const modalHTML = `
        <div class="reply-modal" id="replyModal">
            <div class="modal-content">
                <div class="modal-header">
                    <h3>Reply to ${customerName}</h3>
                    <button class="close-modal">&times;</button>
                </div>
                <div class="modal-body">
                    <textarea placeholder="Type your reply here..." rows="4"></textarea>
                </div>
                <div class="modal-footer">
                    <button class="btn-cancel">Cancel</button>
                    <button class="btn-send">Send Reply</button>
                </div>
            </div>
        </div>
    `;
    
    // Add modal to body
    document.body.insertAdjacentHTML('beforeend', modalHTML);
    
    // Add modal styles
    addModalStyles();
    
    // Add event listeners
    const modal = document.getElementById('replyModal');
    const closeBtn = modal.querySelector('.close-modal');
    const cancelBtn = modal.querySelector('.btn-cancel');
    const sendBtn = modal.querySelector('.btn-send');
    
    closeBtn.addEventListener('click', () => removeModal());
    cancelBtn.addEventListener('click', () => removeModal());
    sendBtn.addEventListener('click', () => sendReply());
    
    // Close on outside click
    modal.addEventListener('click', (e) => {
        if (e.target === modal) removeModal();
    });
}

// Add Modal Styles
function addModalStyles() {
    const style = document.createElement('style');
    style.textContent = `
        .reply-modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10000;
            animation: fadeIn 0.3s ease;
        }
        
        .modal-content {
            background: white;
            border-radius: 20px;
            width: 90%;
            max-width: 500px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            animation: slideUp 0.3s ease;
        }
        
        .modal-header {
            padding: 1.5rem;
            border-bottom: 1px solid #ecf0f1;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .modal-header h3 {
            color: #2c3e50;
            margin: 0;
        }
        
        .close-modal {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: #7f8c8d;
            padding: 0;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: all 0.3s ease;
        }
        
        .close-modal:hover {
            background: #f8f9fa;
            color: #2c3e50;
        }
        
        .modal-body {
            padding: 1.5rem;
        }
        
        .modal-body textarea {
            width: 100%;
            border: 2px solid #ecf0f1;
            border-radius: 10px;
            padding: 1rem;
            font-family: inherit;
            font-size: 1rem;
            resize: vertical;
            transition: border-color 0.3s ease;
        }
        
        .modal-body textarea:focus {
            outline: none;
            border-color: #3498db;
        }
        
        .modal-footer {
            padding: 1.5rem;
            border-top: 1px solid #ecf0f1;
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
        }
        
        .btn-cancel,
        .btn-send {
            padding: 10px 20px;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-cancel {
            background: #ecf0f1;
            color: #7f8c8d;
        }
        
        .btn-cancel:hover {
            background: #bdc3c7;
        }
        
        .btn-send {
            background: #3498db;
            color: white;
        }
        
        .btn-send:hover {
            background: #2980b9;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        @keyframes slideUp {
            from { transform: translateY(30px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
    `;
    
    document.head.appendChild(style);
}

// Remove Modal
function removeModal() {
    const modal = document.getElementById('replyModal');
    if (modal) {
        modal.remove();
    }
}

// Send Reply
function sendReply() {
    const textarea = document.querySelector('#replyModal textarea');
    const message = textarea.value.trim();
    
    if (message) {
        // Show success message
        showNotification('Reply sent successfully!', 'success');
        removeModal();
    } else {
        showNotification('Please enter a message before sending.', 'error');
    }
}

// Search Functionality
function initializeSearchFunctionality() {
    const searchInput = document.querySelector('.search-bar input');
    
    searchInput.addEventListener('input', function() {
        const query = this.value.toLowerCase();
        
        // Search through different sections
        searchInSection('top-products', query);
        searchInSection('inventory-status', query);
        searchInSection('recent-orders', query);
        searchInSection('staff-performance', query);
    });
}

// Search in Section
function searchInSection(sectionClass, query) {
    const section = document.querySelector(`.${sectionClass}`);
    if (!section) return;
    
    const items = section.querySelectorAll('.product-card, .inventory-card, .staff-card, tr');
    
    items.forEach(item => {
        const text = item.textContent.toLowerCase();
        if (text.includes(query)) {
            item.style.display = '';
            item.style.opacity = '1';
        } else {
            item.style.opacity = '0.3';
        }
    });
}

// Notifications
function initializeNotifications() {
    const notificationBtn = document.querySelector('.notifications');
    
    notificationBtn.addEventListener('click', function() {
        showNotification('You have 3 new notifications!', 'info');
    });
}

// Show Notification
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
    
    // Add notification styles
    addNotificationStyles();
    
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

// Add Notification Styles
function addNotificationStyles() {
    if (document.querySelector('#notificationStyles')) return;
    
    const style = document.createElement('style');
    style.id = 'notificationStyles';
    style.textContent = `
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            background: white;
            border-radius: 15px;
            padding: 1rem 1.5rem;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            z-index: 10000;
            transform: translateX(400px);
            transition: transform 0.3s ease;
            display: flex;
            align-items: center;
            gap: 1rem;
            min-width: 300px;
        }
        
        .notification.show {
            transform: translateX(0);
        }
        
        .notification-content {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            flex: 1;
        }
        
        .notification-content i {
            font-size: 1.2rem;
        }
        
        .notification-success i {
            color: #27ae60;
        }
        
        .notification-error i {
            color: #e74c3c;
        }
        
        .notification-info i {
            color: #3498db;
        }
        
        .notification-close {
            background: none;
            border: none;
            font-size: 1.2rem;
            cursor: pointer;
            color: #7f8c8d;
            padding: 0;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: all 0.3s ease;
        }
        
        .notification-close:hover {
            background: #f8f9fa;
            color: #2c3e50;
        }
    `;
    
    document.head.appendChild(style);
}

// Responsive Sidebar
function initializeResponsiveSidebar() {
    const sidebar = document.querySelector('.sidebar');
    const mainContent = document.querySelector('.main-content');
    
    // Add mobile menu toggle button
    const mobileMenuBtn = document.createElement('button');
    mobileMenuBtn.className = 'mobile-menu-btn';
    mobileMenuBtn.innerHTML = '<i class="fas fa-bars"></i>';
    mobileMenuBtn.style.cssText = `
        position: fixed;
        top: 20px;
        left: 20px;
        z-index: 1001;
        background: #3498db;
        color: white;
        border: none;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        cursor: pointer;
        display: none;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        box-shadow: 0 5px 20px rgba(52, 152, 219, 0.3);
        transition: all 0.3s ease;
    `;
    
    document.body.appendChild(mobileMenuBtn);
    
    // Toggle sidebar
    mobileMenuBtn.addEventListener('click', () => {
        sidebar.classList.toggle('open');
    });
    
    // Close sidebar when clicking outside on mobile
    document.addEventListener('click', (e) => {
        if (window.innerWidth <= 768) {
            if (!sidebar.contains(e.target) && !mobileMenuBtn.contains(e.target)) {
                sidebar.classList.remove('open');
            }
        }
    });
    
    // Show/hide mobile menu button based on screen size
    function toggleMobileMenu() {
        if (window.innerWidth <= 768) {
            mobileMenuBtn.style.display = 'flex';
            sidebar.style.transform = 'translateX(-100%)';
        } else {
            mobileMenuBtn.style.display = 'none';
            sidebar.style.transform = 'translateX(0)';
        }
    }
    
    // Initial call
    toggleMobileMenu();
    
    // Listen for resize
    window.addEventListener('resize', toggleMobileMenu);
}

// Scroll Animations
function addScrollAnimations() {
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);
    
    // Observe all sections
    const sections = document.querySelectorAll('section');
    sections.forEach(section => {
        section.style.opacity = '0';
        section.style.transform = 'translateY(30px)';
        section.style.transition = 'all 0.6s ease';
        observer.observe(section);
    });
}

// Real-time Updates Simulation
function simulateRealTimeUpdates() {
    setInterval(() => {
        // Update notification count randomly
        const badge = document.querySelector('.badge');
        if (badge) {
            const currentCount = parseInt(badge.textContent);
            const newCount = Math.max(0, currentCount + Math.floor(Math.random() * 3) - 1);
            badge.textContent = newCount;
        }
        
        // Update some stats randomly
        const statValues = document.querySelectorAll('.stat-value');
        if (statValues.length > 0) {
            const revenueElement = statValues[0];
            const currentRevenue = parseInt(revenueElement.textContent.replace(/[$,]/g, ''));
            const change = Math.floor(Math.random() * 1000) - 500;
            const newRevenue = Math.max(0, currentRevenue + change);
            revenueElement.textContent = '$' + newRevenue.toLocaleString();
        }
    }, 10000); // Update every 10 seconds
}

// Initialize real-time updates
setTimeout(simulateRealTimeUpdates, 5000);

// Add some interactive hover effects
document.addEventListener('DOMContentLoaded', function() {
    // Add hover effects to cards
    const cards = document.querySelectorAll('.stat-card, .product-card, .inventory-card, .staff-card');
    
    cards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px) scale(1.02)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
        });
    });
    
    // Add click effects to buttons
    const buttons = document.querySelectorAll('button, .btn-reply, .btn-mark-read');
    
    buttons.forEach(button => {
        button.addEventListener('click', function() {
            this.style.transform = 'scale(0.95)';
            setTimeout(() => {
                this.style.transform = 'scale(1)';
            }, 150);
        });
    });
});

// Export functions for potential external use
window.MedoBrandDashboard = {
    updateChartData,
    showNotification,
    updateStatsForPeriod
};
