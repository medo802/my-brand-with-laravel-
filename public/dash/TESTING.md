# Testing Guide - Medo Brand Dashboard

This guide covers comprehensive testing procedures for the Medo Brand Dashboard to ensure quality, functionality, and user experience across all modules.

## 🧪 Testing Overview

### Testing Pyramid
```
    E2E Tests (Few, Slow)
        /\
       /  \
      /    \
   Integration Tests
      /    \
     /      \
  Unit Tests (Many, Fast)
```

### Testing Types
- **Unit Tests**: Individual functions and components
- **Integration Tests**: Module interactions
- **E2E Tests**: Complete user workflows
- **Visual Tests**: UI consistency and responsiveness
- **Performance Tests**: Load time and responsiveness
- **Accessibility Tests**: WCAG compliance
- **Security Tests**: Vulnerability assessment

## 🚀 Quick Start

### Prerequisites
```bash
# Install dependencies
npm install

# Install testing tools
npm install --save-dev jest @testing-library/jest-dom @testing-library/user-event
```

### Run All Tests
```bash
# Run all tests
npm test

# Run tests in watch mode
npm run test:watch

# Run tests with coverage
npm run test:coverage
```

## 📋 Test Structure

```
tests/
├── unit/                    # Unit tests
│   ├── modules.test.js     # Module functionality
│   ├── utils.test.js       # Utility functions
│   └── validation.test.js  # Form validation
├── integration/             # Integration tests
│   ├── api.test.js         # API interactions
│   └── modules.test.js     # Module interactions
├── e2e/                    # End-to-end tests
│   ├── products.test.js    # Product workflows
│   ├── users.test.js       # User workflows
│   └── orders.test.js      # Order workflows
├── visual/                  # Visual regression tests
│   ├── screenshots/        # Baseline screenshots
│   └── comparisons/        # Test comparisons
└── fixtures/               # Test data
    ├── products.json       # Sample products
    ├── users.json          # Sample users
    └── orders.json         # Sample orders
```

## 🧩 Unit Testing

### Configuration (jest.config.js)
```javascript
module.exports = {
  testEnvironment: 'jsdom',
  setupFilesAfterEnv: ['<rootDir>/tests/setup.js'],
  moduleNameMapping: {
    '\\.(css|less|scss|sass)$': 'identity-obj-proxy',
    '\\.(jpg|jpeg|png|gif|eot|otf|webp|svg|ttf|woff|woff2|mp4|webm|wav|mp3|m4a|aac|oga)$': '<rootDir>/tests/__mocks__/fileMock.js'
  },
  collectCoverageFrom: [
    '*.js',
    '!node_modules/**',
    '!tests/**',
    '!coverage/**'
  ],
  coverageThreshold: {
    global: {
      branches: 80,
      functions: 80,
      lines: 80,
      statements: 80
    }
  }
};
```

### Test Setup (tests/setup.js)
```javascript
import '@testing-library/jest-dom';

// Mock localStorage
const localStorageMock = {
  getItem: jest.fn(),
  setItem: jest.fn(),
  removeItem: jest.fn(),
  clear: jest.fn(),
};
global.localStorage = localStorageMock;

// Mock fetch
global.fetch = jest.fn();

// Mock Chart.js
global.Chart = {
  register: jest.fn(),
  defaults: {},
};
```

### Example Unit Tests

#### Module Functions (tests/unit/modules.test.js)
```javascript
import { 
  validateForm, 
  performSearch, 
  showSuccessMessage 
} from '../../modules.js';

describe('Module Functions', () => {
  describe('validateForm', () => {
    test('should return true for valid form', () => {
      const mockForm = {
        querySelectorAll: jest.fn().mockReturnValue([
          { value: 'test@email.com', type: 'email' },
          { value: 'password123', type: 'password' }
        ])
      };
      
      expect(validateForm(mockForm)).toBe(true);
    });

    test('should return false for invalid form', () => {
      const mockForm = {
        querySelectorAll: jest.fn().mockReturnValue([
          { value: '', type: 'email' },
          { value: 'password123', type: 'password' }
        ])
      };
      
      expect(validateForm(mockForm)).toBe(false);
    });
  });

  describe('performSearch', () => {
    beforeEach(() => {
      document.body.innerHTML = `
        <table>
          <tbody>
            <tr><td>Product 1</td></tr>
            <tr><td>Product 2</td></tr>
            <tr><td>Another Item</td></tr>
          </tbody>
        </table>
      `;
    });

    test('should filter table rows based on search term', () => {
      performSearch('Product');
      const visibleRows = document.querySelectorAll('tbody tr:not([style*="display: none"])');
      expect(visibleRows).toHaveLength(2);
    });
  });
});
```

#### Configuration Tests (tests/unit/config.test.js)
```javascript
import { MedoConfig, getCurrentConfig } from '../../config.js';

describe('Configuration', () => {
  test('should have required app properties', () => {
    expect(MedoConfig.app.name).toBeDefined();
    expect(MedoConfig.app.version).toBeDefined();
    expect(MedoConfig.app.description).toBeDefined();
  });

  test('should have valid API configuration', () => {
    expect(MedoConfig.api.baseUrl).toBeDefined();
    expect(MedoConfig.api.timeout).toBeGreaterThan(0);
    expect(MedoConfig.api.retryAttempts).toBeGreaterThan(0);
  });

  test('should have module configurations', () => {
    expect(MedoConfig.modules.products).toBeDefined();
    expect(MedoConfig.modules.users).toBeDefined();
    expect(MedoConfig.modules.orders).toBeDefined();
  });
});
```

## 🔗 Integration Testing

### Module Integration Tests
```javascript
import { initializeProductsModule, initializeUsersModule } from '../../modules.js';

describe('Module Integration', () => {
  beforeEach(() => {
    document.body.innerHTML = `
      <div id="products-module">
        <form id="addProductForm"></form>
        <button class="btn-delete" data-product-id="1"></button>
      </div>
      <div id="users-module">
        <form id="addUserForm"></form>
        <button class="btn-delete" data-user-id="1"></button>
      </div>
    `;
  });

  test('should initialize products module correctly', () => {
    initializeProductsModule();
    
    const form = document.getElementById('addProductForm');
    const deleteBtn = document.querySelector('.btn-delete');
    
    expect(form).toBeInTheDocument();
    expect(deleteBtn).toBeInTheDocument();
  });

  test('should initialize users module correctly', () => {
    initializeUsersModule();
    
    const form = document.getElementById('addUserForm');
    const deleteBtn = document.querySelector('.btn-delete');
    
    expect(form).toBeInTheDocument();
    expect(deleteBtn).toBeInTheDocument();
  });
});
```

### API Integration Tests
```javascript
import { fetchProducts, createProduct, updateProduct, deleteProduct } from '../../api.js';

describe('API Integration', () => {
  beforeEach(() => {
    fetch.mockClear();
  });

  test('should fetch products successfully', async () => {
    const mockProducts = [
      { id: 1, name: 'Product 1', price: 29.99 },
      { id: 2, name: 'Product 2', price: 39.99 }
    ];

    fetch.mockResolvedValueOnce({
      ok: true,
      json: async () => mockProducts
    });

    const result = await fetchProducts();
    expect(result).toEqual(mockProducts);
    expect(fetch).toHaveBeenCalledWith('/api/products');
  });

  test('should handle API errors gracefully', async () => {
    fetch.mockRejectedValueOnce(new Error('Network error'));

    await expect(fetchProducts()).rejects.toThrow('Network error');
  });
});
```

## 🌐 End-to-End Testing

### Setup with Playwright
```bash
# Install Playwright
npm install --save-dev @playwright/test

# Install browsers
npx playwright install
```

### Configuration (playwright.config.js)
```javascript
module.exports = {
  testDir: './tests/e2e',
  timeout: 30000,
  expect: {
    timeout: 5000
  },
  use: {
    headless: false,
    viewport: { width: 1280, height: 720 },
    ignoreHTTPSErrors: true,
    video: 'on-first-retry',
    screenshot: 'only-on-failure'
  },
  projects: [
    {
      name: 'Chrome',
      use: { browserName: 'chromium' }
    },
    {
      name: 'Firefox',
      use: { browserName: 'firefox' }
    },
    {
      name: 'Safari',
      use: { browserName: 'webkit' }
    }
  ]
};
```

### E2E Test Examples

#### Products Workflow (tests/e2e/products.test.js)
```javascript
import { test, expect } from '@playwright/test';

test.describe('Products Module', () => {
  test.beforeEach(async ({ page }) => {
    await page.goto('/products/');
  });

  test('should display products list', async ({ page }) => {
    await expect(page.locator('h1')).toContainText('Products Management');
    await expect(page.locator('table')).toBeVisible();
  });

  test('should add new product', async ({ page }) => {
    // Click add product button
    await page.click('text=Add Product');
    
    // Fill form
    await page.fill('input[name="name"]', 'Test Product');
    await page.fill('input[name="price"]', '29.99');
    await page.selectOption('select[name="category"]', 'casual');
    
    // Submit form
    await page.click('button[type="submit"]');
    
    // Verify success message
    await expect(page.locator('.alert-success')).toContainText('Product saved successfully');
  });

  test('should edit existing product', async ({ page }) => {
    // Click edit button on first product
    await page.click('tr:first-child .btn-edit');
    
    // Verify form is pre-filled
    await expect(page.locator('input[name="name"]')).toHaveValue('Premium Cotton T-Shirt');
    
    // Update price
    await page.fill('input[name="price"]', '34.99');
    await page.click('button[type="submit"]');
    
    // Verify success message
    await expect(page.locator('.alert-success')).toContainText('Product updated successfully');
  });

  test('should delete product', async ({ page }) => {
    // Click delete button on first product
    await page.click('tr:first-child .btn-delete');
    
    // Confirm deletion
    await page.click('text=Delete Product');
    
    // Verify success message
    await expect(page.locator('.alert-success')).toContainText('Product deleted successfully');
  });
});
```

#### Users Workflow (tests/e2e/users.test.js)
```javascript
import { test, expect } from '@playwright/test';

test.describe('Users Module', () => {
  test.beforeEach(async ({ page }) => {
    await page.goto('/users/');
  });

  test('should display users list', async ({ page }) => {
    await expect(page.locator('h1')).toContainText('Users Management');
    await expect(page.locator('table')).toBeVisible();
  });

  test('should add new user', async ({ page }) => {
    await page.click('text=Add User');
    
    // Fill user form
    await page.fill('input[name="firstName"]', 'John');
    await page.fill('input[name="lastName"]', 'Doe');
    await page.fill('input[name="email"]', 'john.doe@example.com');
    await page.selectOption('select[name="role"]', 'staff');
    
    await page.click('button[type="submit"]');
    
    await expect(page.locator('.alert-success')).toContainText('User saved successfully');
  });

  test('should validate required fields', async ({ page }) => {
    await page.click('text=Add User');
    await page.click('button[type="submit"]');
    
    // Verify validation errors
    await expect(page.locator('.alert-danger')).toContainText('Please fill in all required fields');
  });
});
```

## 🎨 Visual Testing

### Setup with Playwright Visual
```bash
npm install --save-dev @playwright/test
```

### Visual Regression Tests
```javascript
import { test, expect } from '@playwright/test';

test.describe('Visual Regression', () => {
  test('main dashboard should match baseline', async ({ page }) => {
    await page.goto('/');
    await expect(page).toHaveScreenshot('dashboard-main.png');
  });

  test('products page should match baseline', async ({ page }) => {
    await page.goto('/products/');
    await expect(page).toHaveScreenshot('products-page.png');
  });

  test('users page should match baseline', async ({ page }) => {
    await page.goto('/users/');
    await expect(page).toHaveScreenshot('users-page.png');
  });

  test('orders page should match baseline', async ({ page }) => {
    await page.goto('/orders/');
    await expect(page).toHaveScreenshot('orders-page.png');
  });
});
```

## ⚡ Performance Testing

### Lighthouse CI Setup
```bash
npm install --save-dev @lhci/cli
```

### Configuration (.lighthouserc.js)
```javascript
module.exports = {
  ci: {
    collect: {
      url: ['http://localhost:3000/', 'http://localhost:3000/products/', 'http://localhost:3000/users/', 'http://localhost:3000/orders/'],
      startServerCommand: 'npm start',
      startServerReadyPattern: 'ready on',
      startServerReadyTimeout: 10000,
    },
    assert: {
      assertions: {
        'categories:performance': ['warn', { minScore: 0.8 }],
        'categories:accessibility': ['error', { minScore: 0.9 }],
        'categories:best-practices': ['warn', { minScore: 0.8 }],
        'categories:seo': ['warn', { minScore: 0.8 }],
      },
    },
    upload: {
      target: 'temporary-public-storage',
    },
  },
};
```

### Performance Test Script
```javascript
// tests/performance/performance.test.js
import { chromium } from 'playwright';

test('dashboard should load within performance budget', async () => {
  const browser = await chromium.launch();
  const page = await browser.newPage();
  
  const startTime = Date.now();
  await page.goto('http://localhost:3000/');
  await page.waitForLoadState('networkidle');
  const loadTime = Date.now() - startTime;
  
  expect(loadTime).toBeLessThan(3000); // 3 seconds budget
  
  await browser.close();
});
```

## ♿ Accessibility Testing

### Setup with axe-core
```bash
npm install --save-dev axe-core @axe-core/playwright
```

### Accessibility Tests
```javascript
import { test, expect } from '@playwright/test';
import AxeBuilder from '@axe-core/playwright';

test.describe('Accessibility', () => {
  test('main dashboard should be accessible', async ({ page }) => {
    await page.goto('/');
    
    const accessibilityScanResults = await new AxeBuilder({ page }).analyze();
    
    expect(accessibilityScanResults.violations).toEqual([]);
  });

  test('products page should be accessible', async ({ page }) => {
    await page.goto('/products/');
    
    const accessibilityScanResults = await new AxeBuilder({ page }).analyze();
    
    expect(accessibilityScanResults.violations).toEqual([]);
  });

  test('forms should have proper labels', async ({ page }) => {
    await page.goto('/products/add.html');
    
    const inputs = await page.locator('input, select, textarea').all();
    
    for (const input of inputs) {
      const id = await input.getAttribute('id');
      if (id) {
        const label = await page.locator(`label[for="${id}"]`).first();
        await expect(label).toBeVisible();
      }
    }
  });
});
```

## 🔒 Security Testing

### Security Headers Test
```javascript
test('should have proper security headers', async ({ page }) => {
  const response = await page.goto('/');
  
  const headers = response.headers();
  
  expect(headers['x-frame-options']).toBe('SAMEORIGIN');
  expect(headers['x-content-type-options']).toBe('nosniff');
  expect(headers['x-xss-protection']).toBe('1; mode=block');
});
```

### XSS Protection Test
```javascript
test('should prevent XSS attacks', async ({ page }) => {
  await page.goto('/products/add.html');
  
  // Try to inject script
  await page.fill('input[name="name"]', '<script>alert("xss")</script>');
  await page.click('button[type="submit"]');
  
  // Verify script is not executed
  const alertPromise = page.waitForEvent('dialog');
  await expect(alertPromise).rejects.toThrow();
});
```

## 📊 Test Coverage

### Coverage Configuration
```javascript
// jest.config.js
module.exports = {
  collectCoverageFrom: [
    '*.js',
    '!node_modules/**',
    '!tests/**',
    '!coverage/**'
  ],
  coverageThreshold: {
    global: {
      branches: 80,
      functions: 80,
      lines: 80,
      statements: 80
    }
  },
  coverageReporters: ['text', 'lcov', 'html']
};
```

### Coverage Report
```bash
# Generate coverage report
npm run test:coverage

# View HTML coverage report
open coverage/lcov-report/index.html
```

## 🚀 Continuous Integration

### GitHub Actions Workflow
```yaml
name: Test Dashboard
on: [push, pull_request]

jobs:
  test:
    runs-on: ubuntu-latest
    
    steps:
    - uses: actions/checkout@v2
    
    - name: Setup Node.js
      uses: actions/setup-node@v2
      with:
        node-version: '16'
        cache: 'npm'
    
    - name: Install dependencies
      run: npm ci
    
    - name: Run unit tests
      run: npm test
    
    - name: Run integration tests
      run: npm run test:integration
    
    - name: Run E2E tests
      run: npx playwright test
    
    - name: Run accessibility tests
      run: npm run test:accessibility
    
    - name: Run performance tests
      run: npm run test:performance
    
    - name: Upload coverage
      uses: codecov/codecov-action@v2
```

## 🐛 Debugging Tests

### Debug Mode
```bash
# Run tests in debug mode
npm run test:debug

# Run specific test with debug
npm test -- --verbose --detectOpenHandles
```

### Common Issues and Solutions

#### Test Timeouts
```javascript
// Increase timeout for specific test
test('slow operation', async ({ page }) => {
  test.setTimeout(60000); // 60 seconds
  // ... test code
});
```

#### Async Operations
```javascript
// Wait for async operations
await page.waitForLoadState('networkidle');
await page.waitForSelector('.loading', { state: 'hidden' });
```

#### Flaky Tests
```javascript
// Retry flaky tests
test.describe.configure({ retries: 2 });
```

## 📚 Best Practices

### Test Organization
- Group related tests using `describe` blocks
- Use descriptive test names
- Follow AAA pattern (Arrange, Act, Assert)
- Keep tests independent and isolated

### Test Data Management
- Use fixtures for consistent test data
- Clean up test data after each test
- Mock external dependencies
- Use factories for complex objects

### Performance Considerations
- Run tests in parallel when possible
- Use headless mode for CI/CD
- Minimize DOM manipulation in tests
- Use efficient selectors

## 🆘 Troubleshooting

### Common Problems

#### Tests Not Running
```bash
# Clear Jest cache
npm run test -- --clearCache

# Check Jest configuration
npm run test -- --showConfig
```

#### E2E Tests Failing
```bash
# Install browsers
npx playwright install

# Run with debug
npx playwright test --debug
```

#### Coverage Issues
```bash
# Check coverage configuration
npm run test:coverage -- --verbose

# Verify source files are included
npm run test:coverage -- --collectCoverageFrom="**/*.js"
```

## 📖 Additional Resources

- [Jest Documentation](https://jestjs.io/docs/getting-started)
- [Playwright Testing](https://playwright.dev/docs/intro)
- [Testing Library](https://testing-library.com/docs/)
- [Accessibility Testing](https://www.deque.com/axe/)
- [Performance Testing](https://web.dev/performance/)

---

**Note**: This testing guide is specific to the Medo Brand Dashboard v2.0.0. Always refer to the latest documentation for the most current testing procedures.
