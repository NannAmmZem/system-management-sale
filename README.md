# ☕ Nann's Coffee - Sales Management System

<div align="center">

![Project Status](https://img.shields.io/badge/status-active-success.svg)
![Laravel](https://img.shields.io/badge/Laravel-12.0-red.svg)
![Vue.js](https://img.shields.io/badge/Vue.js-3.4-green.svg)
![License](https://img.shields.io/badge/license-MIT-blue.svg)

**A complete, modern sales management system with innovative Telegram bot integration**

[Features](#-features) • [Demo](#-demo) • [Installation](#-installation) • [Usage](#-usage) • [Documentation](#-documentation)

</div>

---

## 📋 Table of Contents

- [About](#-about-the-project)
- [Features](#-features)
- [Technology Stack](#-technology-stack)
- [Screenshots](#-screenshots)
- [Getting Started](#-getting-started)
- [Installation](#-installation)
- [Usage](#-usage)
- [Telegram Bot](#-telegram-bot)
- [API Documentation](#-api-documentation)
- [Deployment](#-deployment)
- [Contributing](#-contributing)
- [License](#-license)
- [Contact](#-contact)

---

## 🎯 About The Project

**Nann's Coffee Sales Management System** is a comprehensive, full-stack business solution designed for retail and coffee shops. It combines a modern Point of Sale (POS) system, e-commerce platform, inventory management, and real-time analytics into one powerful application.

### What Makes It Special?

🤖 **Telegram Bot Integration** - Monitor your business from anywhere with instant notifications and interactive reports  
🏪 **Dual System** - One platform for both online and in-store sales  
📊 **Real-Time Analytics** - Make data-driven decisions with live dashboards  
⚡ **Fast POS** - Process sales in under 30 seconds  
📱 **Mobile Responsive** - Works on any device  

---

## ✨ Features

### 🛒 Point of Sale (POS)
- Fast checkout process with barcode support
- Multiple payment methods (Cash, Card, E-Wallet, Mobile Payment)
- Instant receipt generation (PDF/Print)
- Real-time inventory updates
- Customer management
- Sales history tracking

### 🌐 E-Commerce Website
- Beautiful, modern storefront (Starbucks-inspired design)
- Product catalog with categories
- Shopping cart and wishlist
- Online checkout and payment
- Order tracking
- Customer accounts

### 📦 Inventory Management
- Real-time stock tracking
- Low stock alerts (via Telegram!)
- Product management (CRUD)
- Category organization
- Supplier management
- Barcode generation

### 📊 Analytics & Reporting
- Interactive dashboard with charts
- Sales trends and insights
- Top-selling products
- Payment method analysis
- Employee performance tracking
- Custom date range reports

### 👥 User Management
- **3 Role System:** Admin, Staff, Customer
- Role-based access control (Spatie Permission)
- Employee attendance tracking
- Activity logging
- Secure authentication

### 🤖 Telegram Bot (UNIQUE FEATURE!)
- **Interactive Commands:**
  - `/total` - Interactive menu with buttons
  - `/daily` - Today's sales summary
  - `/monthly` - Monthly performance report
  - `/yearly` - Annual statistics
  - `/help` - Command help

- **Automated Reports:**
  - Daily summary at 9:00 PM
  - Monthly report (last day of month)
  - Yearly report (December 31st)

- **Real-Time Notifications:**
  - New sale alerts
  - Low stock warnings
  - Instant report generation

### 🌍 Multi-Language Support
- English
- Khmer (ខ្មែរ)
- Easy to add more languages

---

## 🛠️ Technology Stack

### Backend
- **Framework:** Laravel 12
- **Language:** PHP 8.2+
- **Database:** MySQL 8.0
- **Authentication:** Laravel Sanctum
- **Permissions:** Spatie Laravel Permission
- **PDF Generation:** DomPDF
- **Telegram:** Telegram Bot SDK

### Frontend
- **Framework:** Vue.js 3.4
- **UI Library:** Vuetify 3.11
- **State Management:** Pinia
- **Build Tool:** Vite 6.0
- **Routing:** Inertia.js 2.0
- **Charts:** Chart.js 4.5

### DevOps
- **Containerization:** Docker
- **Web Server:** Nginx
- **Process Manager:** Supervisor
- **Deployment:** Docker Compose
- **CI/CD:** GitHub Actions (optional)

### Bot Integration
- **Language:** Python 3.13
- **Library:** pyTelegramBotAPI
- **Polling:** Long polling for instant responses

---

## 📸 Screenshots

### Dashboard
![Dashboard](docs/screenshots/dashboard.png)
*Real-time analytics with interactive charts*

### POS System
![POS](docs/screenshots/pos.png)
*Fast checkout with barcode support*

### Telegram Bot
![Telegram Bot](docs/screenshots/telegram-bot.png)
*Interactive reports with buttons*

### E-Commerce
![Website](docs/screenshots/website.png)
*Modern storefront design*

---

## 🚀 Getting Started

### Prerequisites

Before you begin, ensure you have:
- PHP >= 8.2
- Composer
- Node.js >= 18.x
- MySQL >= 8.0
- Python 3.13 (for Telegram bot)
- Git

### Quick Start

```bash
# Clone the repository
git clone https://github.com/NannAmmZem/system-management-sale.git
cd system-management-sale

# Install dependencies
composer install
npm install

# Configure environment
cp .env.example .env
php artisan key:generate

# Setup database
php artisan migrate --seed

# Build assets
npm run build

# Start development server
php artisan serve
```

Visit: `http://127.0.0.1:8000`

---

## 📥 Installation

### Method 1: Local Development (Windows/Laragon)

#### Step 1: Install Dependencies
```bash
composer install
npm install
pip install -r requirements.txt
```

#### Step 2: Environment Configuration
```bash
cp .env.example .env
```

Edit `.env` and configure:
```env
APP_NAME="Nann's Coffee"
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sms_db
DB_USERNAME=root
DB_PASSWORD=

TELEGRAM_BOT_TOKEN=your_bot_token_here
TELEGRAM_ADMIN_CHAT_ID=your_chat_id_here
```

#### Step 3: Database Setup
```bash
# Generate application key
php artisan key:generate

# Run migrations and seeders
php artisan migrate:fresh --seed

# Create storage link
php artisan storage:link
```

#### Step 4: Build Frontend
```bash
npm run build
```

#### Step 5: Start Services
```bash
# Terminal 1: Laravel server
php artisan serve

# Terminal 2: Vite dev server (for development)
npm run dev

# Terminal 3: Telegram bot
python telegram_bot.py
```

**Or use the quick start script:**
```bash
composer dev
```

---

### Method 2: Docker Deployment

```bash
# Build and start containers
docker-compose up -d

# Run migrations
docker-compose exec app php artisan migrate --seed

# Access application
http://localhost:8000
```

See [DOCKER_DEPLOYMENT.md](DOCKER_DEPLOYMENT.md) for details.

---

## 💻 Usage

### Default Login Credentials

**Admin Account:**
- Email: `admin@gmail.com`
- Password: `password`

**Staff Account:**
- Email: `staff@gmail.com`
- Password: `password`

**⚠️ Important:** Change these passwords in production!

### Creating Additional Users

```bash
# Create admin user
php artisan admin:create --email=your@email.com --password=yourpassword

# Or via dashboard (Admin only)
Login → Users → Create New User
```

---

## 🤖 Telegram Bot

### Setup Telegram Bot

#### Step 1: Create Bot with BotFather
1. Open Telegram and search for `@BotFather`
2. Send `/newbot`
3. Follow instructions to get your bot token

#### Step 2: Get Your Chat ID
```bash
php artisan telegram:get-chat-id
# Send a message to your bot, then run this command
```

#### Step 3: Configure Bot
Add to `.env`:
```env
TELEGRAM_BOT_TOKEN=123456789:ABCdefGHIjklMNOpqrsTUVwxyz
TELEGRAM_ADMIN_CHAT_ID=987654321
```

#### Step 4: Start Bot
```bash
# Method 1: Quick start (Windows)
double-click START-BOT-HERE.bat

# Method 2: Manual start
python telegram_bot.py

# Method 3: Background service
python telegram_bot.py &
```

### Bot Commands

| Command | Description |
|---------|-------------|
| `/start` | Welcome message and help |
| `/total` | Interactive menu with report buttons ⭐ |
| `/daily` | Get today's sales summary |
| `/monthly` | Get monthly performance report |
| `/yearly` | Get yearly statistics |
| `/help` | Show all available commands |
| `/chatid` | Get your Telegram chat ID |

### Automated Reports

The bot automatically sends:
- **Daily:** Every day at 21:00 (9 PM)
- **Monthly:** Last day of month at 23:00 (11 PM)
- **Yearly:** December 31st at 23:59 (11:59 PM)

To enable automatic reports, ensure Laravel scheduler is running:
```bash
# Windows (Task Scheduler)
# Add task: php artisan schedule:run

# Linux (Crontab)
* * * * * cd /path-to-project && php artisan schedule:run >> /dev/null 2>&1
```

See [TELEGRAM_BOT_COMMANDS.md](TELEGRAM_BOT_COMMANDS.md) for complete documentation.

---

## 📡 API Documentation

### Authentication
```bash
POST /api/login
POST /api/register
POST /api/logout
```

### Products
```bash
GET    /api/products           # List all products
GET    /api/products/{id}      # Get single product
POST   /api/products           # Create product (Admin)
PUT    /api/products/{id}      # Update product (Admin)
DELETE /api/products/{id}      # Delete product (Admin)
```

### Sales
```bash
GET    /api/sales              # List sales
POST   /api/sales              # Create sale
GET    /api/sales/{id}         # Get sale details
```

### Reports
```bash
GET /api/reports/daily         # Daily report
GET /api/reports/monthly       # Monthly report
GET /api/reports/yearly        # Yearly report
GET /api/reports/custom        # Custom date range
```

**Authentication:** All API requests require Bearer token (Laravel Sanctum)

Example:
```bash
curl -X GET http://127.0.0.1:8000/api/products \
  -H "Authorization: Bearer your-token-here" \
  -H "Accept: application/json"
```

---

## 🚢 Deployment

### Production Checklist

Before deploying to production:

- [ ] Change all default passwords
- [ ] Set `APP_ENV=production` in `.env`
- [ ] Set `APP_DEBUG=false` in `.env`
- [ ] Configure proper database credentials
- [ ] Set up SSL certificate (HTTPS)
- [ ] Configure email settings (SMTP)
- [ ] Set up backup system
- [ ] Configure cron jobs for scheduler
- [ ] Enable error logging
- [ ] Set up monitoring (optional)

### Quick Deploy Scripts

```bash
# Deploy to production server
./deploy-to-debian.sh

# Deploy with Docker
./docker-deploy.sh

# Setup Cloudflare Tunnel (optional)
./cloudflare-tunnel-setup.sh
```

See deployment guides:
- [DEPLOYMENT_GUIDE.md](DEPLOYMENT_GUIDE.md) - General deployment
- [DOCKER_DEPLOYMENT.md](DOCKER_DEPLOYMENT.md) - Docker deployment
- [CLOUDFLARE_TUNNEL_GUIDE.md](CLOUDFLARE_TUNNEL_GUIDE.md) - Cloudflare setup

---

## 🔧 Development

### Project Structure

```
├── app/
│   ├── Console/Commands/      # Artisan commands
│   ├── Http/Controllers/      # API & Web controllers
│   ├── Models/                # Eloquent models
│   └── Services/              # Business logic
├── resources/
│   ├── js/                    # Vue.js components
│   │   ├── Pages/             # Inertia pages
│   │   ├── Layouts/           # Layout components
│   │   └── Stores/            # Pinia stores
│   └── views/                 # Blade templates
├── routes/
│   ├── web.php                # Web routes
│   ├── api.php                # API routes
│   └── console.php            # Console routes & scheduler
├── database/
│   ├── migrations/            # Database migrations
│   └── seeders/               # Database seeders
├── telegram_bot.py            # Python Telegram bot
└── docker/                    # Docker configuration
```

### Running Tests

```bash
# Run all tests
php artisan test

# Run specific test
php artisan test --filter=ExampleTest

# Generate coverage report
php artisan test --coverage
```

### Code Style

```bash
# Format code with Laravel Pint
./vendor/bin/pint

# Check code style
./vendor/bin/pint --test
```

---

## 🔄 Git Workflow

### Auto-Update System

#### Pull Latest Changes
```bash
# Quick update
double-click quick-update.bat

# Or manual
git pull origin main
composer install
npm install && npm run build
php artisan migrate
php artisan config:clear
```

#### Push Your Changes
```bash
# Quick push
double-click quick-push.bat

# Or manual
git add .
git commit -m "Your message"
git push origin main
```

See [GIT_AUTO_UPDATE_GUIDE.md](GIT_AUTO_UPDATE_GUIDE.md) for complete guide.

---

## 🤝 Contributing

Contributions are welcome! Here's how you can help:

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

### Contribution Guidelines
- Follow PSR-12 coding standards
- Write clear commit messages
- Add tests for new features
- Update documentation
- Ensure all tests pass

---

## 📚 Documentation

Complete documentation available:

| Document | Description |
|----------|-------------|
| [TELEGRAM_GUIDE.md](TELEGRAM_GUIDE.md) | Complete Telegram bot setup |
| [TELEGRAM_BOT_COMMANDS.md](TELEGRAM_BOT_COMMANDS.md) | Bot commands reference |
| [PRESENTATION_GUIDE.md](PRESENTATION_GUIDE.md) | Project presentation guide |
| [DEPLOYMENT_GUIDE.md](DEPLOYMENT_GUIDE.md) | Production deployment |
| [DOCKER_DEPLOYMENT.md](DOCKER_DEPLOYMENT.md) | Docker setup |
| [GIT_AUTO_UPDATE_GUIDE.md](GIT_AUTO_UPDATE_GUIDE.md) | Git workflow guide |
| [TRANSFER_DATABASE_GUIDE.md](TRANSFER_DATABASE_GUIDE.md) | Database migration |

---

## 🐛 Troubleshooting

### Common Issues

**Issue:** Bot not responding to commands
```bash
# Solution: Check if bot is running
double-click CHECK-BOT-STATUS.bat

# Restart bot
double-click START-BOT-HERE.bat
```

**Issue:** Permission denied errors
```bash
# Solution: Fix file permissions
chmod -R 775 storage bootstrap/cache
```

**Issue:** Database connection failed
```bash
# Solution: Check .env configuration
# Verify database exists
php artisan config:clear
```

**Issue:** Assets not loading
```bash
# Solution: Rebuild assets
npm run build
php artisan storage:link
```

For more issues, check [GitHub Issues](https://github.com/NannAmmZem/system-management-sale/issues)

---

## 📊 Project Statistics

- **Lines of Code:** 6,000+
- **Files:** 100+
- **Features:** 10+ major modules
- **Languages:** English, Khmer
- **Supported Payments:** 4 methods
- **User Roles:** 3 levels
- **API Endpoints:** 30+
- **Database Tables:** 15+

---

## 🎓 Use Cases

This system is perfect for:

✅ Coffee shops  
✅ Retail stores  
✅ Restaurants  
✅ Small businesses  
✅ Pop-up shops  
✅ Online stores  
✅ Franchise operations  

---

## 🌟 Special Features Highlight

### 1. Telegram Bot Integration
Monitor your business from anywhere with instant notifications and interactive reports. Click buttons to get detailed sales data in seconds!

### 2. Dual System Architecture
One unified platform for both online e-commerce and in-store POS, with real-time inventory synchronization.

### 3. Modern Tech Stack
Built with the latest versions of Laravel 12 and Vue.js 3, ensuring performance, security, and maintainability.

### 4. Production Ready
Complete with Docker deployment, automated backups, error logging, and monitoring capabilities.

---

## 📝 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

---

## 👨‍💻 Author

**Nann AmmZem**

- GitHub: [@NannAmmZem](https://github.com/NannAmmZem)
- Project Link: [https://github.com/NannAmmZem/system-management-sale](https://github.com/NannAmmZem/system-management-sale)

---

## 🙏 Acknowledgments

- [Laravel](https://laravel.com) - The PHP Framework
- [Vue.js](https://vuejs.org) - The Progressive JavaScript Framework
- [Vuetify](https://vuetifyjs.com) - Material Design Component Framework
- [Telegram Bot API](https://core.telegram.org/bots/api) - Bot Platform
- [Chart.js](https://www.chartjs.org) - Data Visualization
- [DomPDF](https://github.com/dompdf/dompdf) - PDF Generation

---

## 💡 Support

If you like this project, please consider:
- ⭐ Starring the repository
- 🐛 Reporting bugs
- 💡 Suggesting new features
- 🤝 Contributing code

---

## 📞 Contact

For questions, support, or collaboration:
- Open an [Issue](https://github.com/NannAmmZem/system-management-sale/issues)
- Email: [your-email@example.com]
- Telegram: [@your_telegram]

---

<div align="center">

**Made with ❤️ by Nann AmmZem**

⭐ Star this repository if you find it helpful!

[Report Bug](https://github.com/NannAmmZem/system-management-sale/issues) • [Request Feature](https://github.com/NannAmmZem/system-management-sale/issues)

</div>
