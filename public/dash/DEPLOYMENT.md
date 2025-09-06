# Deployment Guide - Medo Brand Dashboard

This guide covers the deployment process for the Medo Brand Dashboard across different environments and hosting platforms.

## 🚀 Quick Start

### Prerequisites
- Node.js 16+ and npm 8+
- Git
- Modern web browser
- Web server (Apache, Nginx, or cloud hosting)

### Local Development Setup
```bash
# Clone the repository
git clone https://github.com/medobrand/dashboard.git
cd dashboard

# Install dependencies (optional for static hosting)
npm install

# Start development server
npm start
```

## 📁 Project Structure

```
medo-brand-dashboard/
├── index.html              # Main dashboard
├── products/               # Products module
│   ├── index.html         # Products listing
│   ├── add.html           # Add product form
│   ├── edit.html          # Edit product form
│   └── delete.html        # Delete confirmation
├── users/                  # Users module
│   ├── index.html         # Users listing
│   ├── add.html           # Add user form
│   ├── edit.html          # Edit user form
│   └── delete.html        # Delete confirmation
├── orders/                 # Orders module
│   ├── index.html         # Orders listing
│   └── details.html       # Order details
├── styles.css              # Main stylesheet
├── modules.css             # Module-specific styles
├── script.js               # Main JavaScript
├── modules.js              # Module utilities
├── config.js               # Configuration
├── package.json            # Dependencies
└── README.md               # Documentation
```

## 🌐 Deployment Options

### 1. Static Hosting (Recommended for Simple Deployments)

#### GitHub Pages
```bash
# Create a new branch for deployment
git checkout -b gh-pages

# Push to GitHub
git push origin gh-pages

# Enable GitHub Pages in repository settings
# Set source to gh-pages branch
```

#### Netlify
1. Connect your GitHub repository to Netlify
2. Set build command: `npm run build` (optional)
3. Set publish directory: `.`
4. Deploy automatically on push to main branch

#### Vercel
1. Install Vercel CLI: `npm i -g vercel`
2. Deploy: `vercel --prod`

### 2. Traditional Web Server

#### Apache Configuration
```apache
# .htaccess file
RewriteEngine On
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.*)$ index.html [QSA,L]

# Enable compression
<IfModule mod_deflate.c>
    AddOutputFilterByType DEFLATE text/plain
    AddOutputFilterByType DEFLATE text/html
    AddOutputFilterByType DEFLATE text/xml
    AddOutputFilterByType DEFLATE text/css
    AddOutputFilterByType DEFLATE application/xml
    AddOutputFilterByType DEFLATE application/xhtml+xml
    AddOutputFilterByType DEFLATE application/rss+xml
    AddOutputFilterByType DEFLATE application/javascript
    AddOutputFilterByType DEFLATE application/x-javascript
</IfModule>

# Cache static assets
<IfModule mod_expires.c>
    ExpiresActive on
    ExpiresByType text/css "access plus 1 year"
    ExpiresByType application/javascript "access plus 1 year"
    ExpiresByType image/png "access plus 1 year"
    ExpiresByType image/jpg "access plus 1 year"
    ExpiresByType image/jpeg "access plus 1 year"
</IfModule>
```

#### Nginx Configuration
```nginx
server {
    listen 80;
    server_name dashboard.medobrand.com;
    root /var/www/medo-dashboard;
    index index.html;

    # Enable gzip compression
    gzip on;
    gzip_vary on;
    gzip_min_length 1024;
    gzip_types text/plain text/css text/xml text/javascript application/javascript application/xml+rss application/json;

    # Cache static assets
    location ~* \.(css|js|png|jpg|jpeg|gif|ico|svg)$ {
        expires 1y;
        add_header Cache-Control "public, immutable";
    }

    # Handle SPA routing
    location / {
        try_files $uri $uri/ /index.html;
    }

    # Security headers
    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-XSS-Protection "1; mode=block" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header Referrer-Policy "no-referrer-when-downgrade" always;
    add_header Content-Security-Policy "default-src 'self' http: https: data: blob: 'unsafe-inline'" always;
}
```

### 3. Cloud Hosting

#### AWS S3 + CloudFront
```bash
# Install AWS CLI
pip install awscli

# Configure AWS credentials
aws configure

# Create S3 bucket
aws s3 mb s3://medo-dashboard

# Upload files
aws s3 sync . s3://medo-dashboard --exclude "node_modules/*" --exclude ".git/*"

# Create CloudFront distribution
# Point to S3 bucket origin
# Set default root object to index.html
```

#### Google Cloud Storage
```bash
# Install gcloud CLI
# Create bucket
gsutil mb gs://medo-dashboard

# Upload files
gsutil -m rsync -r . gs://medo-dashboard

# Make bucket public
gsutil iam ch allUsers:objectViewer gs://medo-dashboard
```

#### Azure Blob Storage
```bash
# Install Azure CLI
# Create storage account and container
az storage account create --name medodashboard --resource-group myResourceGroup --location eastus --sku Standard_LRS

# Upload files
az storage blob upload-batch --source . --destination medodashboard --destination-path dashboard
```

## 🔧 Environment Configuration

### Development
```javascript
// config.js - Development settings
environment: {
    development: {
        debug: true,
        logLevel: "debug",
        enableHotReload: true,
        mockData: true
    }
}
```

### Staging
```javascript
// config.js - Staging settings
environment: {
    staging: {
        debug: false,
        logLevel: "info",
        enableHotReload: false,
        mockData: false
    }
}
```

### Production
```javascript
// config.js - Production settings
environment: {
    production: {
        debug: false,
        logLevel: "error",
        enableHotReload: false,
        mockData: false
    }
}
```

## 📦 Build Process

### Development Build
```bash
# Install dependencies
npm install

# Start development server
npm run dev
```

### Production Build
```bash
# Build optimized assets
npm run build

# The build process will:
# 1. Compile and minify CSS
# 2. Minify JavaScript files
# 3. Optimize images (if configured)
# 4. Generate source maps
```

### Custom Build Configuration
```bash
# Build with specific environment
NODE_ENV=production npm run build

# Build with custom output directory
npm run build -- --output-dir=dist
```

## 🔒 Security Considerations

### HTTPS Configuration
- Always use HTTPS in production
- Redirect HTTP to HTTPS
- Use HSTS headers
- Configure SSL certificates (Let's Encrypt recommended)

### Security Headers
```nginx
# Nginx security headers
add_header X-Frame-Options "SAMEORIGIN" always;
add_header X-XSS-Protection "1; mode=block" always;
add_header X-Content-Type-Options "nosniff" always;
add_header Referrer-Policy "no-referrer-when-downgrade" always;
add_header Content-Security-Policy "default-src 'self' http: https: data: blob: 'unsafe-inline'" always;
```

### CORS Configuration
```javascript
// If using a backend API
app.use(cors({
    origin: ['https://dashboard.medobrand.com'],
    credentials: true
}));
```

## 📊 Performance Optimization

### Asset Optimization
- Enable gzip compression
- Use CDN for static assets
- Implement lazy loading
- Optimize images (WebP format)
- Minify CSS/JS files

### Caching Strategy
```nginx
# Nginx caching
location ~* \.(css|js|png|jpg|jpeg|gif|ico|svg)$ {
    expires 1y;
    add_header Cache-Control "public, immutable";
}

location ~* \.(html|xml|txt)$ {
    expires 1h;
    add_header Cache-Control "public, must-revalidate";
}
```

### CDN Configuration
```javascript
// config.js - CDN settings
performance: {
    enableCDN: true,
    cdnUrl: "https://cdn.medobrand.com",
    imageOptimization: true
}
```

## 🚨 Monitoring and Maintenance

### Health Checks
```bash
# Simple health check endpoint
curl -f https://dashboard.medobrand.com/health || exit 1

# Check response time
curl -w "@curl-format.txt" -o /dev/null -s "https://dashboard.medobrand.com/"
```

### Log Monitoring
- Monitor access logs
- Set up error alerting
- Track performance metrics
- Monitor uptime

### Backup Strategy
- Regular backups of configuration
- Version control for all code
- Document deployment procedures
- Test recovery procedures

## 🔄 CI/CD Pipeline

### GitHub Actions Example
```yaml
name: Deploy Dashboard
on:
  push:
    branches: [ main ]

jobs:
  deploy:
    runs-on: ubuntu-latest
    steps:
    - uses: actions/checkout@v2
    
    - name: Setup Node.js
      uses: actions/setup-node@v2
      with:
        node-version: '16'
    
    - name: Install dependencies
      run: npm ci
    
    - name: Build project
      run: npm run build
    
    - name: Deploy to server
      uses: appleboy/ssh-action@v0.1.5
      with:
        host: ${{ secrets.HOST }}
        username: ${{ secrets.USERNAME }}
        key: ${{ secrets.KEY }}
        script: |
          cd /var/www/medo-dashboard
          git pull origin main
          npm run build
          sudo systemctl reload nginx
```

## 🐛 Troubleshooting

### Common Issues

#### 404 Errors on Refresh
- Ensure proper SPA routing configuration
- Check server configuration for fallback to index.html

#### CORS Issues
- Verify CORS configuration on backend
- Check allowed origins

#### Performance Issues
- Enable gzip compression
- Check CDN configuration
- Optimize images and assets

#### SSL Issues
- Verify SSL certificate validity
- Check SSL configuration
- Ensure proper redirects

### Debug Mode
```javascript
// Enable debug mode in development
const config = getCurrentConfig();
if (config.debug) {
    console.log('Debug mode enabled');
    console.log('Current configuration:', config);
}
```

## 📚 Additional Resources

- [Bootstrap 5 Documentation](https://getbootstrap.com/docs/5.3/)
- [Font Awesome Icons](https://fontawesome.com/icons)
- [Chart.js Documentation](https://www.chartjs.org/docs/)
- [Web Performance Best Practices](https://web.dev/performance/)
- [Security Headers Guide](https://owasp.org/www-project-secure-headers/)

## 🆘 Support

For deployment support:
- Email: dev@medobrand.com
- Documentation: https://docs.medobrand.com
- Issues: https://github.com/medobrand/dashboard/issues

---

**Note**: This deployment guide is specific to the Medo Brand Dashboard v2.0.0. Always refer to the latest documentation for the most current information.
