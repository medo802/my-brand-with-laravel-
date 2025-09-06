@include("dashboard.layout.navbar")



            <!-- Dashboard Content -->
            <div class="dashboard-content">
                <!-- Sales Overview Section -->
                <section class="sales-overview">
                    <div class="section-header">
                        <h2>Sales Overview</h2>
                        <div class="time-filters">
                            <button class="filter-btn active" data-period="weekly">Weekly</button>
                            <button class="filter-btn" data-period="monthly">Monthly</button>
                            <button class="filter-btn" data-period="yearly">Yearly</button>
                        </div>
                    </div>
                    <div class="stats-grid">
                        <div class="stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-dollar-sign"></i>
                            </div>
                            <div class="stat-content">
                                <h3>Total Revenue</h3>
                                <p class="stat-value">$124,580</p>
                                <span class="stat-change positive">+12.5% <i class="fas fa-arrow-up"></i></span>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-shopping-bag"></i>
                            </div>
                            <div class="stat-content">
                                <h3>Orders</h3>
                                <p class="stat-value">1,247</p>
                                <span class="stat-change positive">+8.3% <i class="fas fa-arrow-up"></i></span>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-users"></i>
                            </div>
                            <div class="stat-content">
                                <h3>Customers</h3>
                                <p class="stat-value">892</p>
                                <span class="stat-change positive">+15.2% <i class="fas fa-arrow-up"></i></span>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <div class="stat-content">
                                <h3>Growth</h3>
                                <p class="stat-value">23.4%</p>
                                <span class="stat-change positive">+2.1% <i class="fas fa-arrow-up"></i></span>
                            </div>
                        </div>
                    </div>
                    <div class="chart-container">
                        <canvas id="salesChart"></canvas>
                    </div>
                </section>

                <!-- Top Selling Products Section -->
                <section class="top-products">
                    <div class="section-header">
                        <h2>Top Selling Products</h2>
                        <a href="#" class="view-all">View All <i class="fas fa-arrow-right"></i></a>
                    </div>
                    <div class="products-grid">
                        <div class="product-card">
                            <div class="product-image">
                                <img src="https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=80&h=80&fit=crop" alt="Product 1">
                                <span class="product-rank">#1</span>
                            </div>
                            <div class="product-info">
                                <h4>Premium Cotton T-Shirt</h4>
                                <p class="product-category">Casual Wear</p>
                                <div class="product-stats">
                                    <span class="sales-count">2,847 sold</span>
                                    <span class="revenue">$28,470</span>
                                </div>
                            </div>
                        </div>
                        <div class="product-card">
                            <div class="product-image">
                                <img src="https://images.unsplash.com/photo-1594633312681-425c7b97ccd1?w=80&h=80&fit=crop" alt="Product 2">
                                <span class="product-rank">#2</span>
                            </div>
                            <div class="product-info">
                                <h4>Denim Jacket</h4>
                                <p class="product-category">Outerwear</p>
                                <div class="product-stats">
                                    <span class="sales-count">1,923 sold</span>
                                    <span class="revenue">$38,460</span>
                                </div>
                            </div>
                        </div>
                        <div class="product-card">
                            <div class="product-image">
                                <img src="https://images.unsplash.com/photo-1544966503-7cc5ac882d5f?w=80&h=80&fit=crop" alt="Product 3">
                                <span class="product-rank">#3</span>
                            </div>
                            <div class="product-info">
                                <h4>Formal Shirt</h4>
                                <p class="product-category">Business Wear</p>
                                <div class="product-stats">
                                    <span class="sales-count">1,456 sold</span>
                                    <span class="revenue">$21,840</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Inventory Status Section -->
                <section class="inventory-status">
                    <div class="section-header">
                        <h2>Inventory Status</h2>
                        <div class="inventory-summary">
                            <span class="total-items">Total: 15,847 items</span>
                        </div>
                    </div>
                    <div class="inventory-grid">
                        <div class="inventory-card low-stock">
                            <div class="inventory-header">
                                <h4>Low Stock Items</h4>
                                <span class="count">23</span>
                            </div>
                            <div class="inventory-items">
                                <div class="inventory-item">
                                    <span class="item-name">Premium T-Shirt (XL)</span>
                                    <span class="item-stock">5 left</span>
                                </div>
                                <div class="inventory-item">
                                    <span class="item-name">Denim Jacket (M)</span>
                                    <span class="item-stock">3 left</span>
                                </div>
                                <div class="inventory-item">
                                    <span class="item-name">Formal Shirt (L)</span>
                                    <span class="item-stock">7 left</span>
                                </div>
                            </div>
                        </div>
                        <div class="inventory-card out-of-stock">
                            <div class="inventory-header">
                                <h4>Out of Stock</h4>
                                <span class="count">8</span>
                            </div>
                            <div class="inventory-items">
                                <div class="inventory-item">
                                    <span class="item-name">Premium T-Shirt (S)</span>
                                    <span class="item-stock">0 left</span>
                                </div>
                                <div class="inventory-item">
                                    <span class="item-name">Denim Jacket (L)</span>
                                    <span class="item-stock">0 left</span>
                                </div>
                            </div>
                        </div>
                        <div class="inventory-card well-stocked">
                            <div class="inventory-header">
                                <h4>Well Stocked</h4>
                                <span class="count">1,247</span>
                            </div>
                            <div class="inventory-items">
                                <div class="inventory-item">
                                    <span class="item-name">Premium T-Shirt (M)</span>
                                    <span class="item-stock">156 left</span>
                                </div>
                                <div class="inventory-item">
                                    <span class="item-name">Formal Shirt (M)</span>
                                    <span class="item-stock">89 left</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Customer Messages Section -->
                <section class="customer-messages">
                    <div class="section-header">
                        <h2>Customer Messages & Notifications</h2>
                        <span class="unread-count">12 unread</span>
                    </div>
                    <div class="messages-container">
                        <div class="message-item unread">
                            <div class="message-avatar">
                                <img src="https://images.unsplash.com/photo-1494790108755-2616b612b786?w=40&h=40&fit=crop&crop=face" alt="Customer">
                            </div>
                            <div class="message-content">
                                <div class="message-header">
                                    <h4>Sarah Johnson</h4>
                                    <span class="message-time">2 min ago</span>
                                </div>
                                <p>Hi! I'm interested in the new summer collection. When will it be available?</p>
                                <div class="message-actions">
                                    <button class="btn-reply">Reply</button>
                                    <button class="btn-mark-read">Mark Read</button>
                                </div>
                            </div>
                        </div>
                        <div class="message-item unread">
                            <div class="message-avatar">
                                <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=40&h=40&fit=crop&crop=face" alt="Customer">
                            </div>
                            <div class="message-content">
                                <div class="message-header">
                                    <h4>Mike Chen</h4>
                                    <span class="message-time">15 min ago</span>
                                </div>
                                <p>Do you have the denim jacket in size L? I need it for next week's event.</p>
                                <div class="message-actions">
                                    <button class="btn-reply">Reply</button>
                                    <button class="btn-mark-read">Mark Read</button>
                                </div>
                            </div>
                        </div>
                        <div class="message-item">
                            <div class="message-avatar">
                                <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=40&h=40&fit=crop&crop=face" alt="Customer">
                            </div>
                            <div class="message-content">
                                <div class="message-header">
                                    <h4>Emma Wilson</h4>
                                    <span class="message-time">1 hour ago</span>
                                </div>
                                <p>Thank you for the quick delivery! The quality is amazing.</p>
                                <div class="message-actions">
                                    <button class="btn-reply">Reply</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Recent Orders Section -->
                <section class="recent-orders">
                    <div class="section-header">
                        <h2>Recent Orders</h2>
                        <a href="#" class="view-all">View All <i class="fas fa-arrow-right"></i></a>
                    </div>
                    <div class="orders-table">
                        <table>
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Customer</th>
                                    <th>Products</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>#ORD-001</td>
                                    <td>
                                        <div class="customer-info">
                                            <img src="https://images.unsplash.com/photo-1494790108755-2616b612b786?w=32&h=32&fit=crop&crop=face" alt="Customer">
                                            <span>Sarah Johnson</span>
                                        </div>
                                    </td>
                                    <td>Premium T-Shirt, Denim Jacket</td>
                                    <td>$89.99</td>
                                    <td><span class="status delivered">Delivered</span></td>
                                    <td>Today, 2:30 PM</td>
                                </tr>
                                <tr>
                                    <td>#ORD-002</td>
                                    <td>
                                        <div class="customer-info">
                                            <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=32&h=32&fit=crop&crop=face" alt="Customer">
                                            <span>Mike Chen</span>
                                        </div>
                                    </td>
                                    <td>Formal Shirt, Premium T-Shirt</td>
                                    <td>$67.50</td>
                                    <td><span class="status processing">Processing</span></td>
                                    <td>Today, 1:15 PM</td>
                                </tr>
                                <tr>
                                    <td>#ORD-003</td>
                                    <td>
                                        <div class="customer-info">
                                            <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=32&h=32&fit=crop&crop=face" alt="Customer">
                                            <span>Emma Wilson</span>
                                        </div>
                                    </td>
                                    <td>Denim Jacket</td>
                                    <td>$45.99</td>
                                    <td><span class="status shipped">Shipped</span></td>
                                    <td>Yesterday, 4:20 PM</td>
                                </tr>
                                <tr>
                                    <td>#ORD-004</td>
                                    <td>
                                        <div class="customer-info">
                                            <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=32&h=32&fit=crop&crop=face" alt="Customer">
                                            <span>David Brown</span>
                                        </div>
                                    </td>
                                    <td>Premium T-Shirt (2x), Formal Shirt</td>
                                    <td>$112.48</td>
                                    <td><span class="status pending">Pending</span></td>
                                    <td>Yesterday, 11:30 AM</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </section>

                <!-- Staff Performance Section -->
                <section class="staff-performance">
                    <div class="section-header">
                        <h2>Staff Performance</h2>
                        <div class="performance-period">
                            <span>This Month</span>
                        </div>
                    </div>
                    <div class="staff-grid">
                        <div class="staff-card">
                            <div class="staff-header">
                                <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=60&h=60&fit=crop&crop=face" alt="Staff Member">
                                <div class="staff-info">
                                    <h4>Alex Rodriguez</h4>
                                    <span class="staff-role">Sales Manager</span>
                                </div>
                                <div class="performance-score">
                                    <span class="score">95%</span>
                                </div>
                            </div>
                            <div class="performance-metrics">
                                <div class="metric">
                                    <span class="metric-label">Sales</span>
                                    <span class="metric-value">$45,680</span>
                                </div>
                                <div class="metric">
                                    <span class="metric-label">Orders</span>
                                    <span class="metric-value">234</span>
                                </div>
                                <div class="metric">
                                    <span class="metric-label">Customers</span>
                                    <span class="metric-value">156</span>
                                </div>
                            </div>
                        </div>
                        <div class="staff-card">
                            <div class="staff-header">
                                <img src="https://images.unsplash.com/photo-1494790108755-2616b612b786?w=60&h=60&fit=crop&crop=face" alt="Staff Member">
                                <div class="staff-info">
                                    <h4>Maria Garcia</h4>
                                    <span class="staff-role">Sales Associate</span>
                                </div>
                                <div class="performance-score">
                                    <span class="score">88%</span>
                                </div>
                            </div>
                            <div class="performance-metrics">
                                <div class="metric">
                                    <span class="metric-label">Sales</span>
                                    <span class="metric-value">$32,450</span>
                                </div>
                                <div class="metric">
                                    <span class="metric-label">Orders</span>
                                    <span class="metric-value">187</span>
                                </div>
                                <div class="metric">
                                    <span class="metric-label">Customers</span>
                                    <span class="metric-value">134</span>
                                </div>
                            </div>
                        </div>
                        <div class="staff-card">
                            <div class="staff-header">
                                <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=60&h=60&fit=crop&crop=face" alt="Staff Member">
                                <div class="staff-info">
                                    <h4>James Wilson</h4>
                                    <span class="staff-role">Sales Associate</span>
                                </div>
                                <div class="performance-score">
                                    <span class="score">82%</span>
                                </div>
                            </div>
                            <div class="performance-metrics">
                                <div class="metric">
                                    <span class="metric-label">Sales</span>
                                    <span class="metric-value">$28,920</span>
                                </div>
                                <div class="metric">
                                    <span class="metric-label">Orders</span>
                                    <span class="metric-value">156</span>
                                </div>
                                <div class="metric">
                                    <span class="metric-label">Customers</span>
                                    <span class="metric-value">98</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </main>
    </div>

    <script src="{{asset('dash')}}/script.js"></script>
</body>
</html>

