// Dashboard Configuration for Medo Brand
// Central configuration file for all dashboard settings

const MedoConfig = {
    // Application Information
    app: {
        name: "Medo Brand Dashboard",
        version: "2.0.0",
        description: "Comprehensive business management dashboard for Medo Brand",
        company: "Medo Brand Inc.",
        supportEmail: "support@medobrand.com",
        website: "https://medobrand.com"
    },

    // API Configuration
    api: {
        baseUrl: "https://api.medobrand.com/v1",
        timeout: 30000,
        retryAttempts: 3,
        endpoints: {
                           products: "/products",
               users: "/users",
               orders: "/orders",
               inventory: "/inventory",
               staff: "/staff",
               analytics: "/analytics",
               auth: "/auth",
               uploads: "/uploads"
        }
    },

    // Dashboard Settings
    dashboard: {
        defaultPageSize: 10,
        maxPageSize: 100,
        refreshInterval: 30000, // 30 seconds
        autoSave: true,
        autoSaveInterval: 60000, // 1 minute
        enableNotifications: true,
        enableSound: false,
        theme: "light", // light, dark, auto
        language: "en" // en, ar, fr, es
    },

    // Module Configuration
    modules: {
        products: {
            enabled: true,
            permissions: ["view", "create", "edit", "delete"],
            features: {
                bulkActions: true,
                importExport: true,
                categories: true,
                inventory: true,
                pricing: true,
                images: true
            },
            fields: {
                required: ["name", "price", "category"],
                optional: ["description", "sku", "brand", "weight", "dimensions"]
            }
        },
        users: {
            enabled: true,
            permissions: ["view", "create", "edit", "delete"],
            features: {
                roles: true,
                departments: true,
                permissions: true,
                activityLog: true,
                twoFactorAuth: true
            },
            fields: {
                required: ["firstName", "lastName", "email", "role"],
                optional: ["username", "phone", "department", "avatar"]
            }
        },
        orders: {
            enabled: true,
            permissions: ["view", "create", "edit", "delete"],
            features: {
                statusTracking: true,
                notifications: true,
                shipping: true,
                payments: true,
                returns: true,
                analytics: true
            },
            fields: {
                required: ["customer", "products", "total"],
                optional: ["shippingAddress", "paymentMethod", "notes"]
            }
        },
        inventory: {
            enabled: true,
            permissions: ["view", "create", "edit", "delete"],
            features: {
                stockTracking: true,
                lowStockAlerts: true,
                supplierManagement: true,
                barcodeScanning: true,
                locationTracking: true,
                expiryTracking: true
            },
            fields: {
                required: ["itemName", "sku", "category", "quantity", "unit"],
                optional: ["description", "unitPrice", "supplier", "location", "minQuantity", "notes"]
            }
        },
        staff: {
            enabled: true,
            permissions: ["view", "create", "edit", "delete"],
            features: {
                performanceTracking: true,
                salesMetrics: true,
                roleManagement: true,
                departmentAssignment: true,
                emergencyContacts: true,
                permissions: true
            },
            fields: {
                required: ["firstName", "lastName", "email", "employeeId", "role", "department", "hireDate"],
                optional: ["phone", "dateOfBirth", "gender", "address", "salary", "emergencyContact", "avatar", "notes"]
            }
        }
    },

    // UI Configuration
    ui: {
        colors: {
            primary: "#667eea",
            secondary: "#764ba2",
            success: "#28a745",
            danger: "#dc3545",
            warning: "#ffc107",
            info: "#17a2b8",
            light: "#f8f9fa",
            dark: "#343a40"
        },
        fonts: {
            primary: "'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif",
            secondary: "'Poppins', sans-serif",
            monospace: "'Fira Code', 'Monaco', 'Consolas', monospace"
        },
        spacing: {
            xs: "0.25rem",
            sm: "0.5rem",
            md: "1rem",
            lg: "1.5rem",
            xl: "3rem"
        },
        borderRadius: {
            sm: "0.375rem",
            md: "0.5rem",
            lg: "0.75rem",
            xl: "1rem"
        },
        shadows: {
            sm: "0 1px 2px 0 rgba(0, 0, 0, 0.05)",
            md: "0 4px 6px -1px rgba(0, 0, 0, 0.1)",
            lg: "0 10px 15px -3px rgba(0, 0, 0, 0.1)",
            xl: "0 20px 25px -5px rgba(0, 0, 0, 0.1)"
        }
    },

    // Validation Rules
    validation: {
        email: {
            pattern: /^[^\s@]+@[^\s@]+\.[^\s@]+$/,
            message: "Please enter a valid email address"
        },
        phone: {
            pattern: /^[\+]?[1-9][\d]{0,15}$/,
            message: "Please enter a valid phone number"
        },
        password: {
            minLength: 8,
            requireUppercase: true,
            requireLowercase: true,
            requireNumbers: true,
            requireSpecialChars: true,
            message: "Password must be at least 8 characters with uppercase, lowercase, number, and special character"
        },
        url: {
            pattern: /^https?:\/\/(www\.)?[-a-zA-Z0-9@:%._\+~#=]{1,256}\.[a-zA-Z0-9()]{1,6}\b([-a-zA-Z0-9()@:%_\+.~#?&//=]*)$/,
            message: "Please enter a valid URL"
        }
    },

    // Notification Settings
    notifications: {
        types: {
            success: {
                icon: "fas fa-check-circle",
                duration: 5000,
                sound: "success.mp3"
            },
            error: {
                icon: "fas fa-exclamation-circle",
                duration: 8000,
                sound: "error.mp3"
            },
            warning: {
                icon: "fas fa-exclamation-triangle",
                duration: 6000,
                sound: "warning.mp3"
            },
            info: {
                icon: "fas fa-info-circle",
                duration: 4000,
                sound: "info.mp3"
            }
        },
        positions: ["top-right", "top-left", "bottom-right", "bottom-left", "top-center", "bottom-center"],
        defaultPosition: "top-right"
    },

    // Local Storage Keys
    storage: {
        userPreferences: "medo_user_preferences",
        theme: "medo_theme",
        language: "medo_language",
        sidebarState: "medo_sidebar_state",
        tableSettings: "medo_table_settings",
        formData: "medo_form_data"
    },

    // Feature Flags
    features: {
        darkMode: true,
        multiLanguage: true,
        advancedSearch: true,
        dataExport: true,
        realTimeUpdates: true,
        mobileApp: false,
        offlineMode: false,
        advancedAnalytics: true,
        customReports: true,
        workflowAutomation: true
    },

    // Security Settings
    security: {
        sessionTimeout: 3600000, // 1 hour
        maxLoginAttempts: 5,
        lockoutDuration: 900000, // 15 minutes
        requireTwoFactor: false,
        passwordExpiryDays: 90,
        enableAuditLog: true,
        allowedFileTypes: [".jpg", ".jpeg", ".png", ".gif", ".pdf", ".doc", ".docx", ".xls", ".xlsx"],
        maxFileSize: 10485760 // 10MB
    },

    // Performance Settings
    performance: {
        enableLazyLoading: true,
        enableCaching: true,
        cacheExpiry: 300000, // 5 minutes
        enableCompression: true,
        enableMinification: true,
        enableCDN: true,
        imageOptimization: true
    },

    // Integration Settings
    integrations: {
        stripe: {
            enabled: true,
            publishableKey: "pk_test_...",
            webhookSecret: "whsec_..."
        },
        sendgrid: {
            enabled: true,
            apiKey: "SG...",
            fromEmail: "noreply@medobrand.com"
        },
        slack: {
            enabled: false,
            webhookUrl: "",
            channel: "#notifications"
        },
        googleAnalytics: {
            enabled: true,
            trackingId: "GA_MEASUREMENT_ID"
        }
    },

    // Environment Configuration
    environment: {
        development: {
            debug: true,
            logLevel: "debug",
            enableHotReload: true,
            mockData: true
        },
        staging: {
            debug: false,
            logLevel: "info",
            enableHotReload: false,
            mockData: false
        },
        production: {
            debug: false,
            logLevel: "error",
            enableHotReload: false,
            mockData: false
        }
    }
};

// Environment detection
const getEnvironment = () => {
    const hostname = window.location.hostname;
    if (hostname === 'localhost' || hostname === '127.0.0.1') {
        return 'development';
    } else if (hostname.includes('staging') || hostname.includes('test')) {
        return 'staging';
    } else {
        return 'production';
    }
};

// Get current environment config
const getCurrentConfig = () => {
    const env = getEnvironment();
    return {
        ...MedoConfig,
        ...MedoConfig.environment[env]
    };
};

// Export configuration
if (typeof module !== 'undefined' && module.exports) {
    module.exports = MedoConfig;
} else {
    window.MedoConfig = MedoConfig;
    window.getCurrentConfig = getCurrentConfig;
}

// Configuration validation
const validateConfig = () => {
    const config = getCurrentConfig();
    const errors = [];

    // Validate required fields
    if (!config.app.name) errors.push("App name is required");
    if (!config.api.baseUrl) errors.push("API base URL is required");
    if (!config.dashboard.defaultPageSize) errors.push("Default page size is required");

    // Validate module configuration
    Object.keys(config.modules).forEach(moduleName => {
        const module = config.modules[moduleName];
        if (!module.hasOwnProperty('enabled')) {
            errors.push(`Module ${moduleName} missing 'enabled' property`);
        }
    });

    if (errors.length > 0) {
        console.error("Configuration validation errors:", errors);
        return false;
    }

    return true;
};

// Initialize configuration
if (typeof window !== 'undefined') {
    document.addEventListener('DOMContentLoaded', () => {
        if (validateConfig()) {
            console.log("Medo Brand Dashboard configuration loaded successfully");
        } else {
            console.error("Medo Brand Dashboard configuration validation failed");
        }
    });
}
