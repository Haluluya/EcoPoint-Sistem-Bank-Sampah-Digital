<div align="center">

# 🌱 EcoPoint

### *Digital Waste Bank Management System*

<img src="docs/images/ecopoint-logo.png" alt="EcoPoint" width="120" height="120">

**Transforming waste management through digital innovation**

<br>

[![Laravel](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=flat-square&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=flat-square&logo=php&logoColor=white)](https://php.net)
[![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=flat-square&logo=mysql&logoColor=white)](https://mysql.com)
[![Tailwind](https://img.shields.io/badge/Tailwind-3.0-06B6D4?style=flat-square&logo=tailwind-css&logoColor=white)](https://tailwindcss.com)

<br>

[🚀 **Live Demo**](https://ecopoint-demo.herokuapp.com) · [📖 **Documentation**](docs/) · [🐛 **Report Bug**](issues) · [💡 **Request Feature**](issues)

</div>

## � Problem → Solution

<table>
<tr>
<td width="50%" valign="top">

### 🔴 **Current Challenges**
```
❌ Manual record keeping
❌ No transaction transparency  
❌ Difficult balance tracking
❌ Inefficient reward system
❌ Limited real-time access
```

</td>
<td width="50%" valign="top">

### 🟢 **EcoPoint Solution**
```
✅ Automated digital transactions
✅ Transparent reward tracking
✅ Real-time balance monitoring  
✅ Smart reward marketplace
✅ Multi-device accessibility
```

</td>
</tr>
</table>

## ⚡ Key Features

<div align="center">

| 🔐 **Authentication** | 👨‍💼 **Admin Portal** | 👥 **User Experience** | 🎁 **Rewards** |
|:---:|:---:|:---:|:---:|
| Secure login system | User management | Real-time dashboard | Smart marketplace |
| Multi-role access | Transaction monitoring | Balance tracking | Point redemption |
| Email verification | Bank registration | Mobile responsive | Reward catalog |

</div>

### 🎯 **Core Modules**

```
🔹 Authentication & Authorization    🔹 Transaction Management
🔹 User & Bank Management           🔹 Real-time Analytics  
🔹 Waste Category System            🔹 Reward Marketplace
🔹 Point & Balance Tracking         🔹 Mobile Optimization
```
- **Sistem Reward** - Kelola hadiah dan approve penukaran poin
- **Analytics & Reports** - Dashboard dengan chart dan statistik
- **User Verification** - Approval dan verifikasi akun nasabah

### 🏠 **Dashboard Nasabah**
- **Profil Management** - Update data personal dan rekening bank
- **Setoran Sampah** - Input berat sampah per kategori
- **Riwayat Transaksi** - History lengkap dengan filter dan search
- **Saldo & Poin** - Monitoring real-time dengan notifikasi
- **Tukar Reward** - Katalog hadiah yang tersedia
- **Transfer Saldo** - Kirim saldo ke sesama nasabah
- **Withdrawal** - Penarikan saldo ke rekening bank

### 💰 **Sistem Transaksi**
- Input multiple kategori sampah dalam satu transaksi
- Kalkulasi otomatis berdasarkan berat × harga per kg
- System poin reward (1 kg = 1 poin)
- Status tracking (Pending → Approved → Completed)
- Notification system untuk setiap perubahan status

### 🎁 **Reward System**
- Katalog reward dengan poin cost
- Stock management untuk setiap reward
- Approval system untuk penukaran
- History redemption dengan status tracking
- Reward categories (Voucher, Product, Cash)

---

## 🏗️ Arsitektur Sistem

```
┌─────────────────┐    ┌─────────────────┐    ┌─────────────────┐
│   Frontend      │    │    Backend      │    │    Database     │
│                 │    │                 │    │                 │
│ • Blade Engine  │◄──►│ • Laravel 12    │◄──►│ • MySQL 8.0     │
│ • Tailwind CSS  │    │ • MVC Pattern   │    │ • Eloquent ORM  │
│ • Chart.js      │    │ • Middleware    │    │ • Migrations    │
│ • Alpine.js     │    │ • Validation    │    │ • Seeders       │
│ • Responsive UI │    │ • Authentication│    │ • Relationships │
└─────────────────┘    └─────────────────┘    └─────────────────┘
        │                       │                       │
        └───────────────────────┼───────────────────────┘
                                │
                        ┌─────────────────┐
                        │   Application   │
                        │                 │
                        │ • Route Handler │
                        │ • Controllers   │
                        │ • Services      │
                        │ • Policies      │
                        │ • Events        │
                        └─────────────────┘
```

### 🗄️ Entity Relationship Diagram (ERD)

```
┌─────────────────┐     ┌──────────────────────┐     ┌─────────────────────┐
│      Users      │     │     Transactions     │     │  TransactionDetails │
├─────────────────┤     ├──────────────────────┤     ├─────────────────────┤
│ id (PK)         │────►│ id (PK)              │────►│ id (PK)             │
│ name            │     │ user_id (FK)         │     │ transaction_id (FK) │
│ email (unique)  │     │ waste_bank_id (FK)   │     │ category_id (FK)    │
│ password        │     │ total_amount         │     │ weight              │
│ role (enum)     │     │ total_points         │     │ price_per_kg        │
│ phone           │     │ transaction_date     │     │ subtotal            │
│ address         │     │ status (enum)        │     │ created_at          │
│ bank_account    │     │ notes                │     │ updated_at          │
│ points          │     │ created_at           │     └─────────────────────┘
│ balance         │     │ updated_at           │              │
│ email_verified  │     └──────────────────────┘              │
│ created_at      │              │                           │
│ updated_at      │              │                           ▼
└─────────────────┘              │                ┌─────────────────────┐
        │                        │                │   WasteCategories   │
        │                        │                ├─────────────────────┤
        ▼                        ▼                │ id (PK)             │
┌─────────────────────┐   ┌─────────────────┐     │ name                │
│  RewardRedemptions  │   │   WasteBanks    │     │ price_per_kg        │
├─────────────────────┤   ├─────────────────┤     │ description         │
│ id (PK)             │   │ id (PK)         │     │ is_active           │
│ user_id (FK)        │   │ name            │     │ created_at          │
│ reward_id (FK)      │   │ address         │     │ updated_at          │
│ points_used         │   │ phone           │     └─────────────────────┘
│ status (enum)       │   │ email           │              │
│ redemption_date     │   │ owner_name      │              │
│ approval_date       │   │ is_active       │              │
│ approved_by (FK)    │   │ verified_at     │              │
│ notes               │   │ created_at      │              │
│ created_at          │   │ updated_at      │              │
│ updated_at          │   └─────────────────┘              │
└─────────────────────┘            │                       │
        │                          │                       │
        ▼                          │                       │
┌─────────────────┐                │                       │
│    Rewards      │                │                       │
├─────────────────┤                │                       │
│ id (PK)         │◄───────────────┴───────────────────────┘
│ name            │
│ description     │
│ points_cost     │
│ stock           │
│ category        │
│ image_path      │
│ is_active       │
│ created_at      │
│ updated_at      │
└─────────────────┘
```

---

## 🚀 Cara Menjalankan Lokal

### 📋 Prerequisites
Pastikan sistem Anda memiliki:
- **PHP 8.2+** dengan extensions (bcmath, ctype, fileinfo, json, mbstring, openssl, pdo, tokenizer, xml)
- **Composer** (Dependency Manager untuk PHP)
- **Node.js 18+** dan **NPM**
- **MySQL 8.0+** atau **MariaDB 10.3+**
- **Git** untuk version control

### 🔧 Langkah Instalasi

#### 1. **Clone Repository**
```bash
git clone https://github.com/yourusername/EcoPoint_Sistem_Bank_Sampah_Digital.git
cd EcoPoint_Sistem_Bank_Sampah_Digital
```

#### 2. **Install Dependencies Backend**
```bash
# Install PHP dependencies via Composer
composer install

# Verify installation
composer --version
```

#### 3. **Install Dependencies Frontend**
```bash
# Install Node.js dependencies
npm install

# Verify installation
npm --version
```

#### 4. **Environment Configuration**
```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

#### 5. **Database Setup**
Edit file `.env` dengan konfigurasi database Anda:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ecopoint_db
DB_USERNAME=root
DB_PASSWORD=your_password

# Email Configuration (Optional)
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
```

#### 6. **Create Database**
```bash
# Via MySQL CLI
mysql -u root -p
CREATE DATABASE ecopoint_db;
exit;

# Atau via phpMyAdmin/Adminer
```

#### 7. **Database Migration & Seeding**
```bash
# Run migrations
php artisan migrate

# Seed with sample data
php artisan db:seed

# Or run both together
php artisan migrate:fresh --seed
```

#### 8. **Storage Link & Permissions**
```bash
# Create storage symbolic link
php artisan storage:link

# Set proper permissions (Linux/Mac)
chmod -R 775 storage bootstrap/cache
```

#### 9. **Build Frontend Assets**
```bash
# For development (hot reload)
npm run dev

# For production (optimized)
npm run build
```

#### 10. **Start Development Server**
```bash
# Start Laravel development server
php artisan serve

# Or specify port
php artisan serve --port=8001
```

#### 11. **Access Application**
Buka browser dan akses: **http://127.0.0.1:8000**

### 👤 Akun Demo

Setelah seeding database, gunakan akun berikut untuk testing:

| Role | Email | Password | Deskripsi |
|------|-------|----------|-----------|
| **Admin** | admin@ecopoint.com | password | Akses penuh ke sistem administrasi |
| **Nasabah** | nasabah@ecopoint.com | password | Akses dashboard nasabah |
| **Nasabah 2** | john@ecopoint.com | password | Akun nasabah alternatif untuk testing |

### 🔧 Development Commands

```bash
# Clear all caches
php artisan optimize:clear

# Run tests
php artisan test

# Database refresh
php artisan migrate:refresh --seed

# Generate IDE helper (optional)
php artisan ide-helper:generate

# Check routes
php artisan route:list
```

---

## 📸 Screenshot & Demo

> **Note:** Screenshot berikut menampilkan interface actual dari sistem EcoPoint dengan data demo yang realistis.

### 🏠 Landing Page & Welcome
![Landing Page](docs/images/landing-page.png)
*Halaman utama EcoPoint dengan hero section, fitur overview, dan call-to-action yang menarik*

<details>
<summary>� Detail Fitur Landing Page</summary>

- **Hero Section:** Penjelasan singkat misi EcoPoint
- **Feature Highlights:** 3 fitur utama dengan icon menarik
- **Statistics Counter:** Real-time data pengguna dan sampah terkumpul
- **CTA Buttons:** Register untuk nasabah dan login untuk admin
- **Footer:** Link bantuan, kontak, dan media sosial
</details>

---

### 🔐 Authentication System
![Login Page](docs/images/login-page.png)
*Interface login yang clean dan user-friendly dengan validasi form real-time*

![Register Page](docs/images/register-page.png)
*Form registrasi lengkap dengan validasi email dan password strength*

<details>
<summary>🔍 Detail Fitur Authentication</summary>

**Login Features:**
- Email/password authentication
- Remember me checkbox
- Forgot password link
- Role-based redirect (admin → admin dashboard, nasabah → nasabah dashboard)
- Real-time validation dengan error messages
- CSRF protection

**Register Features:**
- Complete user information form
- Email verification sistem
- Password confirmation matching
- Phone number validation
- Address input dengan dropdown wilayah
- Terms & conditions checkbox
</details>

---

### 📊 Admin Dashboard - Overview
![Admin Dashboard](docs/images/admin-dashboard.png)
*Dashboard admin dengan statistik real-time, chart analytics, dan quick actions untuk mengelola sistem*

![Admin Analytics](docs/images/admin-analytics.png)
*Detailed analytics dengan interactive charts dan export functionality*

<details>
<summary>🔍 Detail Fitur Admin Dashboard</summary>

**Statistics Cards:**
- Total Users (dengan growth percentage)
- Total Transactions (monthly comparison)
- Total Waste Processed (dalam kg)
- Pending Approvals (notifications)

**Interactive Charts:**
- Monthly Transaction Trends (Line Chart)
- Waste Category Distribution (Doughnut Chart)
- Top Performing Banks (Bar Chart)
- User Registration Growth (Area Chart)

**Quick Actions:**
- Approve Pending Transactions
- Manage Reward Redemptions
- Add New Waste Categories
- Export Monthly Reports
- System Settings Access
</details>

---

### 🏠 Nasabah Dashboard - Personal Hub
![Nasabah Dashboard](docs/images/nasabah-dashboard.png)
*Dashboard nasabah dengan informasi saldo, poin, riwayat transaksi, dan akses ke fitur-fitur utama*

![Nasabah Mobile View](docs/images/nasabah-mobile.png)
*Responsive design untuk mobile dengan navigation yang mudah digunakan*

<details>
<summary>� Detail Fitur Nasabah Dashboard</summary>

**Personal Info Cards:**
- Current Balance (dalam Rupiah)
- Reward Points (dengan badge level)
- Total Transactions (bulan ini vs bulan lalu)
- Ranking Position (leaderboard)

**Quick Actions:**
- Input Transaksi Baru
- Tukar Reward Points
- Transfer Saldo
- Withdraw to Bank
- Update Profile

**Recent Activity:**
- 5 transaksi terakhir dengan status
- Reward redemption history
- Achievement badges earned
- Environmental impact metrics
</details>

---

### 💰 Transaction Management System
![Transaction Form](docs/images/transaction-form.png)
*Form input transaksi sampah dengan multiple kategori dan kalkulasi otomatis*

![Transaction Detail](docs/images/transaction-detail.png)
*Detail view transaksi dengan breakdown per kategori dan status tracking*

![Transaction History](docs/images/transaction-history.png)
*History transaksi lengkap dengan filter, search, dan export functionality*

<details>
<summary>🔍 Detail Fitur Transaction System</summary>

**Transaction Form:**
- Multi-category waste input dalam satu form
- Real-time price calculation (berat × harga per kg)
- Automatic points calculation (1kg = 1 point)
- Photo upload untuk bukti sampah
- Bank sampah selection dengan autocomplete
- Notes field untuk catatan khusus

**Transaction Tracking:**
- Status flow: Pending → Approved → Completed
- Admin approval dengan notes
- Email notifications setiap perubahan status
- Photo verification oleh admin
- Digital receipt dengan QR code

**History & Reporting:**
- Advanced filtering (date range, status, category)
- Search by transaction ID atau notes
- Export ke Excel/PDF
- Monthly/yearly summary reports
- Environmental impact calculator
</details>

---

### 🎁 Reward System & Marketplace
![Reward Catalog](docs/images/reward-catalog.png)
*Katalog reward dengan sistem poin dan stock management yang real-time*

![Reward Detail](docs/images/reward-detail.png)
*Detail reward dengan preview, terms & conditions, dan delivery options*

![Redemption History](docs/images/redemption-history.png)
*History penukaran reward dengan tracking status pengiriman*

<details>
<summary>� Detail Fitur Reward System</summary>

**Reward Catalog:**
- Multiple categories (Voucher, Products, Cash)
- Real-time stock updates
- Point cost calculation dengan discount events
- Product images dengan zoom functionality
- Rating & review system dari users
- Wishlist feature untuk save rewards

**Redemption Process:**
- Point balance verification
- Delivery address confirmation
- Multiple payment methods untuk shipping
- Order tracking dengan courier integration
- Digital voucher instant delivery
- Physical product shipping tracking

**Admin Management:**
- Add/edit reward items dengan bulk upload
- Stock management dengan low-stock alerts
- Approval system untuk redemption requests
- Analytics untuk popular rewards
- Vendor management untuk product sourcing
</details>

---

### 👥 User Management System (Admin)
![User Management](docs/images/user-management.png)
*Interface admin untuk mengelola users dengan fitur CRUD lengkap dan verification system*

![User Profile Detail](docs/images/user-profile-detail.png)
*Detail profile user dengan transaction history dan activity logs*

<details>
<summary>🔍 Detail Fitur User Management</summary>

**User List & Search:**
- Advanced filtering (role, status, registration date)
- Bulk operations (approve, suspend, delete)
- Export user data dengan privacy compliance
- Search dengan multiple parameters
- Pagination dengan configurable page size

**User Profile Management:**
- Complete profile information editing
- Email verification status management
- Role assignment dengan permission matrix
- Account status control (active, suspended, banned)
- Password reset functionality
- Activity logs tracking
</details>

---

### 🏢 Bank Sampah Management
![Waste Bank Management](docs/images/waste-bank-management.png)
*Kelola bank sampah dengan verifikasi dan status tracking comprehensive*

![Bank Detail View](docs/images/bank-detail.png)
*Detail view bank sampah dengan performance metrics dan location mapping*

<details>
<summary>🔍 Detail Fitur Bank Management</summary>

**Bank Registration:**
- Complete information form dengan document upload
- Location mapping dengan Google Maps integration
- Verification process dengan photo documentation
- Certificate upload (business license, etc.)
- Contact person management

**Performance Tracking:**
- Total waste processed (monthly/yearly)
- Transaction volume metrics
- User satisfaction ratings
- Revenue sharing calculations
- Performance ranking system
</details>

---

### 📱 Mobile Responsive Design
![Mobile Dashboard](docs/images/mobile-dashboard.png)
*Dashboard mobile dengan navigation yang intuitif dan touch-optimized*

![Mobile Transaction](docs/images/mobile-transaction.png)
*Form transaksi mobile dengan camera integration untuk foto sampah*

<details>
<summary>📱 Mobile Features</summary>

**Responsive Design:**
- Touch-optimized interface dengan large tap targets
- Swipe gestures untuk navigation
- Mobile-first design approach
- Progressive Web App (PWA) capabilities
- Offline functionality untuk basic features

**Mobile-Specific Features:**
- Camera integration untuk foto sampah
- GPS location untuk nearby banks
- Push notifications untuk updates
- Biometric authentication support
- Quick actions dengan floating buttons
</details>

---

### 🎬 GIF Demo Showcase

#### 💫 User Registration Flow
![Registration Demo](docs/gifs/registration-flow.gif)
*Complete user registration process from landing page hingga email verification*

#### 📊 Dashboard Interaction
![Dashboard Demo](docs/gifs/dashboard-interaction.gif)
*Interactive dashboard dengan hover effects, chart animations, dan quick actions*

#### 💰 Transaction Creation
![Transaction Demo](docs/gifs/transaction-creation.gif)
*End-to-end transaction creation dari input sampah hingga confirmation*

#### 🎁 Reward Redemption
![Reward Demo](docs/gifs/reward-redemption.gif)
*Reward selection, point deduction, dan confirmation process*

<details>
<summary>🎬 GIF Technical Details</summary>

**GIF Specifications:**
- Duration: 10-15 seconds per GIF
- Resolution: 1280x720 (HD)
- Frame rate: 10-15 FPS untuk optimal size
- File size: <2MB per GIF untuk fast loading
- Format: Optimized GIF dengan compression

**Creation Tools:**
- **Screen Recording:** OBS Studio, LICEcap
- **GIF Optimization:** GIMP, Photoshop, online tools
- **Mobile Recording:** QuickTime (iOS), ADB (Android)
</details>

---

### 🖼️ UI/UX Design Highlights

#### 🎨 Design System
![Design System](docs/images/design-system.png)
*Color palette, typography, dan component library yang consistent*

#### 🌙 Dark Mode Support
![Dark Mode](docs/images/dark-mode.png)
*Complete dark mode implementation dengan automatic switching*

#### ♿ Accessibility Features
![Accessibility](docs/images/accessibility.png)
*WCAG compliance dengan screen reader support dan keyboard navigation*

<details>
<summary>🎨 Design & Accessibility Details</summary>

**Design System:**
- Consistent color palette dengan semantic naming
- Typography scale dengan readability optimization
- Component library dengan reusable elements
- Icon system dengan SVG sprites
- Spacing system dengan 8px grid

**Accessibility:**
- WCAG 2.1 AA compliance
- Screen reader support dengan ARIA labels
- Keyboard navigation untuk all interactions
- High contrast mode support
- Font size adjustment capabilities
- Color blind friendly palette
</details>

---

## 🎯 Demo Environment

### 🌐 Live Demo
- **URL:** [https://demo.ecopoint.com](https://demo.ecopoint.com)
- **Admin Login:** demo-admin@ecopoint.com / demo123
- **Nasabah Login:** demo-user@ecopoint.com / demo123

### 🔧 Local Demo Setup
```bash
# Quick demo setup dengan sample data
php artisan demo:setup

# Reset demo data (hourly automated)
php artisan demo:reset
```

### 📱 Mobile Testing
- **iOS Simulator:** Available di development environment
- **Android Emulator:** Configured dengan Android Studio
- **Browser Testing:** Chrome DevTools mobile simulation

---

## 🛠️ Keputusan Teknis & Alasan

### 🚀 **Backend Framework**
**Laravel 12**
- **Alasan Pemilihan:**
  - Ecosystem PHP yang matang dan well-documented
  - Eloquent ORM yang powerful untuk database relationships
  - Built-in authentication dan authorization
  - Artisan CLI untuk development efficiency
  - Migration system untuk database version control
  - Blade templating engine yang flexible
  - Middleware support untuk request filtering
  - Strong security features (CSRF, XSS protection)

### 🎨 **Frontend Technology**
**Blade Templates + Tailwind CSS**
- **Alasan Pemilihan:**
  - **Blade:** Server-side rendering untuk SEO optimization
  - **Tailwind:** Utility-first CSS untuk rapid development
  - Responsive design yang mobile-first
  - Custom component system dengan @component
  - Dark mode support ready
  - Small bundle size dengan PurgeCSS

**Chart.js**
- **Alasan Pemilihan:**
  - Library yang ringan dan performant
  - Interactive charts dengan animation
  - Multiple chart types (bar, line, pie, doughnut)
  - Responsive design out-of-the-box
  - Good documentation dan community support

### 🗄️ **Database**
**MySQL 8.0**
- **Alasan Pemilihan:**
  - Relational database dengan ACID compliance
  - Strong consistency untuk financial transactions
  - JSON column support untuk flexible data
  - Excellent performance dengan proper indexing
  - Wide hosting support dan mature ecosystem
  - Built-in security features
  - Backup dan recovery tools yang robust

### 🔐 **Authentication**
**Laravel Sanctum**
- **Alasan Pemilihan:**
  - Official Laravel package untuk API authentication
  - Simple token-based authentication
  - SPA (Single Page Application) ready
  - Mobile application support
  - CSRF protection included
  - Easy integration dengan existing Laravel auth

### 📦 **Package Management**
**Composer (PHP) & NPM (JavaScript)**
- **Alasan Pemilihan:**
  - **Composer:** Standard untuk PHP dependency management
  - **NPM:** Largest JavaScript package registry
  - Semantic versioning support
  - Lock files untuk consistent environments
  - Security vulnerability scanning
  - Easy automation dengan CI/CD

### 🎯 **Development Tools**
- **Laravel Pint:** Code styling dengan PHP CS Fixer
- **Laravel Sail:** Docker development environment
- **Vite:** Modern build tool untuk asset bundling
- **Laravel Telescope:** Debugging dan monitoring (development)

---

## 📡 Sumber Data & API

### 🏢 **Internal REST API Endpoints**

#### Authentication
```http
POST /api/login          # User login
POST /api/logout         # User logout
POST /api/register       # User registration
```

#### User Management
```http
GET    /api/users        # List all users (admin)
POST   /api/users        # Create new user
PUT    /api/users/{id}   # Update user
DELETE /api/users/{id}   # Delete user
```

#### Transactions
```http
GET  /api/transactions           # List user transactions
POST /api/transactions           # Create new transaction
GET  /api/transactions/{id}      # Get transaction detail
PUT  /api/transactions/{id}      # Update transaction status
```

#### Waste Management
```http
GET  /api/waste-categories       # List waste categories
POST /api/waste-categories       # Create category (admin)
GET  /api/waste-banks           # List waste banks
POST /api/waste-banks           # Create waste bank (admin)
```

#### Rewards
```http
GET  /api/rewards               # List available rewards
POST /api/rewards               # Create reward (admin)
POST /api/redeem               # Redeem reward with points
GET  /api/redemptions          # List user redemptions
```

### 📊 **Data Sources**

#### 1. **Referensi Harga Sampah**
- **Sumber:** Asosiasi Bank Sampah Indonesia
- **Data:** Harga standar per kilogram setiap kategori sampah
- **Update:** Bulanan sesuai fluktuasi pasar komoditas
- **Kategori:** Plastik, Kertas, Logam, Kaca, Elektronik

#### 2. **Klasifikasi Sampah**
- **Sumber:** Kementerian Lingkungan Hidup dan Kehutanan RI
- **Referensi:** Peraturan Menteri LHK tentang pengelolaan sampah
- **Standard:** SNI 19-3964-1994 tentang klasifikasi sampah

#### 3. **Sistem Poin Reward**
- **Base Formula:** 1 kg sampah = 1 poin reward
- **Bonus Multiplier:** Konsistensi bulanan (+10%), kategori premium (+20%)
- **Conversion Rate:** 100 poin = Rp 10,000 equivalent value

#### 4. **Data Demografi**
- **API Wilayah:** Integrasi dengan API wilayah Indonesia
- **Bank Data:** Referensi kode bank dari BI (Bank Indonesia)

### 🔗 **External API Integration (Future)**

#### Planned Integrations
- **Payment Gateway:** Midtrans untuk withdrawal processing
- **Notification:** Firebase untuk push notifications
- **Maps:** Google Maps API untuk lokasi bank sampah
- **Email Service:** SendGrid untuk transactional emails
- **SMS Gateway:** Twilio untuk SMS notifications

### 📈 **Analytics & Reporting**
- **Google Analytics:** Website traffic dan user behavior
- **Custom Metrics:** Waste collection trends, user engagement
- **Environmental Impact:** CO2 reduction calculation
- **Financial Reports:** Transaction summary, revenue tracking

---

## 🚀 Roadmap Pengembangan

### 📱 **Phase 2: Mobile Application**
- React Native atau Flutter app
- Offline transaction capability
- QR code scanning untuk quick deposit
- Push notifications

### 🤖 **Phase 3: AI Integration**
- Computer vision untuk automatic waste classification
- Predictive analytics untuk demand forecasting
- Chatbot untuk customer support

### 🌐 **Phase 4: Ecosystem Expansion**
- Marketplace untuk produk daur ulang
- Corporate partnership program
- Blockchain untuk transparency
- Multi-language support

---

## 🤝 Contributing

Kami menyambut kontribusi dari community! Silakan baca [Contributing Guidelines](CONTRIBUTING.md) untuk detail cara berkontribusi.

### Quick Start Contributing:
1. Fork repository ini
2. Create feature branch (`git checkout -b feature/amazing-feature`)
3. Commit changes (`git commit -m 'Add some amazing feature'`)
4. Push to branch (`git push origin feature/amazing-feature`)
5. Open Pull Request

---

## 📄 License

Proyek ini dilisensikan di bawah [MIT License](LICENSE) - lihat file LICENSE untuk detail lengkap.

---

## 📞 Support & Contact

- **Email:** support@ecopoint.com
- **Documentation:** [Wiki](https://github.com/yourusername/ecopoint/wiki)
- **Issues:** [GitHub Issues](https://github.com/yourusername/ecopoint/issues)
- **Discussions:** [GitHub Discussions](https://github.com/yourusername/ecopoint/discussions)

---

<div align="center">

**🌱 Mari bersama-sama menjaga lingkungan melalui teknologi! 🌱**

*"Technology in service of sustainability"*

**Made with ❤️ by EcoPoint Team**

</div>
