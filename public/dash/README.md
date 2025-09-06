# Medo Brand Dashboard

A modern, responsive admin dashboard built with Bootstrap 5 for managing a fashion brand's operations.

## 🚀 Features

- **Modern Design**: Clean, professional interface using Bootstrap 5
- **Responsive Layout**: Works seamlessly on desktop, tablet, and mobile devices
- **Modular Structure**: Organized into logical modules for easy maintenance
- **Interactive Elements**: Charts, tables, and forms with modern UI/UX
- **Font Awesome Icons**: Beautiful iconography throughout the interface

## 📁 Project Structure

```
medo-brand-dashboard/
├── index.html                 # Main dashboard page
├── styles.css                 # Custom CSS styles
├── script.js                  # JavaScript functionality
├── products/                  # Products management module
│   ├── index.html            # Products listing with CRUD actions
│   ├── add.html              # Add new product form
│   ├── edit.html             # Edit existing product form
│   └── delete.html           # Product deletion confirmation
├── users/                     # Users management module
│   ├── index.html            # Users listing with CRUD actions
│   ├── add.html              # Add new user form
│   ├── edit.html             # Edit existing user form
│   └── delete.html           # User deletion confirmation
├── orders/                    # Orders management module
│   ├── index.html            # Orders listing with status tracking
│   └── details.html          # Detailed order view with timeline
├── inventory.html             # Inventory management page
├── staff.html                 # Staff performance tracking
├── analytics.html             # Analytics and reporting
└── customers.html             # Customer management
```

## 🛠️ Modules Overview

### 1. Products Module (`/products/`)
- **index.html**: Complete product catalog with search, filtering, and pagination
- **add.html**: Comprehensive form for adding new products with image upload
- **edit.html**: Pre-filled form for editing existing products
- **delete.html**: Confirmation page for safe product deletion

**Features:**
- Product images, names, categories, prices, and stock levels
- Status management (Active, Inactive, Draft)
- Image upload with drag & drop support
- SKU generation and inventory tracking

### 2. Users Module (`/users/`)
- **index.html**: User management with role-based access control
- **add.html**: User registration form with permissions setup
- **edit.html**: User profile editing with current data pre-filled
- **delete.html**: Safe user account deletion

**Features:**
- User roles (Administrator, Manager, Staff, Customer)
- Department assignments and permissions
- Profile avatar management
- Account status control

### 3. Orders Module (`/orders/`)
- **index.html**: Order management with status tracking and statistics
- **details.html**: Comprehensive order view with timeline

**Features:**
- Order status tracking (Pending, Processing, Shipped, Delivered)
- Customer information and shipping details
- Product breakdown with pricing
- Order timeline visualization
- Payment and shipping information

## 🎨 Design Features

- **Consistent Navigation**: Unified sidebar and header across all pages
- **Bootstrap 5 Components**: Modern cards, tables, forms, and buttons
- **Responsive Grid**: Mobile-first design approach
- **Color-coded Status**: Visual indicators for different states
- **Interactive Elements**: Hover effects, transitions, and animations
- **Professional Typography**: Clean, readable text hierarchy

## 🔧 Technical Details

- **Frontend Framework**: Bootstrap 5.3.0
- **Icons**: Font Awesome 6.0.0
- **Charts**: Chart.js integration
- **CSS**: Custom styles with CSS Grid and Flexbox
- **JavaScript**: Vanilla JS with modern ES6+ features
- **Responsive**: Mobile-first responsive design

## 📱 Responsive Breakpoints

- **Mobile**: < 768px
- **Tablet**: 768px - 1024px
- **Desktop**: > 1024px

## 🚀 Getting Started

1. **Clone or Download** the project files
2. **Open `index.html`** in your web browser
3. **Navigate** through different modules using the sidebar
4. **Customize** colors, branding, and functionality as needed

## 🎯 Key Features by Module

### Dashboard (`index.html`)
- Sales overview with interactive charts
- Top-selling products display
- Inventory status monitoring
- Recent orders tracking
- Staff performance metrics
- Customer messages and notifications

### Products Management
- Comprehensive product catalog
- Image upload and management
- Category and inventory control
- Pricing and stock management
- Product status tracking

### Users Management
- Role-based access control
- Department assignments
- Permission management
- Profile avatar handling
- Account status control

### Orders Management
- Order lifecycle tracking
- Customer information display
- Shipping and payment details
- Order timeline visualization
- Status updates and notifications

## 🔒 Security Considerations

- Form validation on all input fields
- Confirmation dialogs for destructive actions
- Role-based access control structure
- Secure file upload handling
- Input sanitization and validation

## 🎨 Customization

### Colors
- Primary: `#3498db` (Blue)
- Secondary: `#2c3e50` (Dark Blue)
- Success: `#27ae60` (Green)
- Warning: `#f39c12` (Orange)
- Danger: `#e74c3c` (Red)

### Typography
- Font Family: Segoe UI, Tahoma, Geneva, Verdana, sans-serif
- Headings: Bold weights with proper hierarchy
- Body Text: Regular weight for readability

## 📈 Future Enhancements

- **API Integration**: Connect to backend services
- **Real-time Updates**: WebSocket integration for live data
- **Advanced Analytics**: More detailed reporting and insights
- **Multi-language Support**: Internationalization features
- **Dark Mode**: Theme switching capability
- **Export Functionality**: PDF/Excel export options

## 🤝 Contributing

1. Fork the project
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## 📄 License

This project is open source and available under the [MIT License](LICENSE).

## 📞 Support

For questions or support, please contact the development team or create an issue in the project repository.

---

**Built with ❤️ for Medo Brand**
