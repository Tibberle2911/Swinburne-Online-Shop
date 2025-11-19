# 🛍️ Swinburne Online Shop

A modern, full-stack e-commerce web application built with Vue 3 and PHP. This project provides a seamless shopping experience with user authentication, product browsing, commenting, and like functionality.

## 📋 Table of Contents

- [Features](#features)
- [Tech Stack](#tech-stack)
- [Project Structure](#project-structure)
- [Prerequisites](#prerequisites)
- [Installation](#installation)
- [Configuration](#configuration)
- [Running the Application](#running-the-application)
- [Building for Production](#building-for-production)
- [Database Setup](#database-setup)
- [Deployment](#deployment)
- [Usage](#usage)
- [API Endpoints](#api-endpoints)
- [Contributing](#contributing)
- [License](#license)
- [Author](#author)

## ✨ Features

- **User Authentication**: Secure login and registration system
- **Product Catalog**: Browse products with detailed information, images, and pricing
- **Advanced Filtering**: Search by keywords, filter by price range and category
- **Interactive Features**: 
  - Like/Unlike products
  - Add, edit, and delete comments on products
  - Real-time comment updates
- **Responsive Design**: Mobile-friendly interface using Bootstrap 5
- **Pagination**: Easy navigation through product listings
- **User Dashboard**: Personalized experience for logged-in users
- **News Section**: Stay updated with latest news
- **About Page**: Learn more about the shop

## 🛠️ Tech Stack

### Frontend
- **Vue 3** - Progressive JavaScript framework
- **Vite** - Next-generation frontend build tool
- **Vue Router** - Official router for Vue.js
- **Vuetify 3** - Material Design component framework
- **Bootstrap 5** - CSS framework for responsive design

### Backend
- **PHP** - Server-side scripting
- **MySQL/MariaDB** - Relational database
- **REST API** - For frontend-backend communication

### External APIs
- [Escuela JS Products API](https://api.escuelajs.co/api/v1/products) - Product data source

## 📁 Project Structure

```
Swinburne online shop/
├── app/                          # Frontend application
│   ├── public/
│   │   └── 404.html             # Custom 404 page
│   ├── src/
│   │   ├── assets/
│   │   │   └── news.json        # News data
│   │   ├── plugins/
│   │   │   ├── auth.js          # Authentication state management
│   │   │   └── vuetify.js       # Vuetify configuration
│   │   ├── router/
│   │   │   └── index.js         # Vue Router configuration
│   │   ├── views/
│   │   │   ├── Home.vue         # Homepage
│   │   │   ├── ContentList.vue  # Products listing
│   │   │   ├── News.vue         # News page
│   │   │   ├── About.vue        # About page
│   │   │   ├── Login.vue        # Login page
│   │   │   └── Register.vue     # Registration page
│   │   ├── App.vue              # Root component
│   │   └── main.js              # Application entry point
│   ├── index.html
│   ├── package.json
│   ├── vite.config.js           # Vite configuration
│   └── README.md
└── backend/                      # Backend PHP scripts
    ├── db_connect.php           # Database connection
    ├── create_tables.php        # Database initialization
    ├── login.php                # User login endpoint
    ├── register.php             # User registration endpoint
    ├── check_username.php       # Username availability check
    ├── fetch_likes.php          # Retrieve likes for products
    ├── save_like.php            # Add like to product
    ├── remove_like.php          # Remove like from product
    ├── fetch_comments.php       # Retrieve product comments
    ├── save_comment.php         # Add new comment
    ├── edit_comment.php         # Edit existing comment
    └── delete_comment.php       # Delete comment
```

## 📦 Prerequisites

Before you begin, ensure you have the following installed:

- **Node.js** (v16 or higher) - [Download](https://nodejs.org/)
- **npm** or **yarn** - Package manager
- **PHP** (v7.4 or higher)
- **MySQL** or **MariaDB** database
- **Web Server** (Apache/Nginx) or PHP built-in server
- **Git** - [Download](https://git-scm.com/)

## 🚀 Installation

### 1. Clone the Repository

```bash
git clone https://github.com/yourusername/swinburne-online-shop.git
cd swinburne-online-shop
```

### 2. Install Frontend Dependencies

```bash
cd app
npm install
```

### 3. Database Setup

Configure your database connection in `backend/db_connect.php`:

```php
<?php
$host = "your_database_host";      // e.g., localhost
$user = "your_database_user";      // e.g., root
$pswd = "your_database_password";
$dbname = "your_database_name";

// Connection code...
?>
```

### 4. Create Database Tables

Run the database initialization script:

```bash
php backend/create_tables.php
```

Or access it via browser:
```
http://localhost/backend/create_tables.php
```

This will create three tables:
- `users` - User accounts
- `likes` - Product likes
- `comments` - Product comments

## ⚙️ Configuration

### Frontend Configuration

Update `app/vite.config.js` for your deployment path:

```javascript
export default defineConfig({
  plugins: [vue()],
  base: "/your-deployment-path/",  // Update this for your hosting
})
```

Update `app/src/router/index.js`:

```javascript
const router = createRouter({
  history: createWebHashHistory('/your-deployment-path/'), 
  routes
})
```

### Backend Configuration

Update API endpoints in `app/src/views/ContentList.vue` if deploying to a different server:

```javascript
// Change all backend URLs from:
'https://mercury.swin.edu.au/cos30043/s104763860/Project/backend/...'

// To your server:
'https://your-domain.com/backend/...'
```

## 🏃 Running the Application

### Development Mode

1. **Start Frontend Development Server:**

```bash
cd app
npm run dev
```

The application will be available at `http://localhost:5173`

2. **Start Backend Server:**

```bash
cd backend
php -S localhost:8000
```

Backend APIs will be available at `http://localhost:8000`

### Production Mode

See [Building for Production](#building-for-production) section below.

## 🏗️ Building for Production

### Build Frontend

```bash
cd app
npm run build
```

This creates an optimized production build in the `app/dist` directory.

### Preview Production Build

```bash
npm run preview
```

## 📊 Database Setup

The application uses three main tables:

### `users` Table
- `id` (INT, PRIMARY KEY, AUTO_INCREMENT)
- `username` (VARCHAR(50), UNIQUE)
- `password` (VARCHAR(255)) - Hashed using PHP password_hash()

### `likes` Table
- `id` (INT, PRIMARY KEY, AUTO_INCREMENT)
- `content_id` (INT) - Product ID
- `user_id` (INT) - User ID who liked
- `created_at` (TIMESTAMP)

### `comments` Table
- `id` (INT, PRIMARY KEY, AUTO_INCREMENT)
- `content_id` (INT) - Product ID
- `user_id` (INT) - Comment author ID
- `username` (VARCHAR(255)) - Comment author name
- `text` (TEXT) - Comment content
- `created_at` (TIMESTAMP)

## 🌐 Deployment

### Deploy to GitHub Pages (Frontend Only)

1. **Update `vite.config.js`:**

```javascript
export default defineConfig({
  plugins: [vue()],
  base: "/swinburne-online-shop/",  // Your repo name
})
```

2. **Build and deploy:**

```bash
npm run build
```

3. **Push to gh-pages branch** or use GitHub Actions

### Deploy to Web Server (Full Stack)

1. Upload `app/dist` contents to your web server's public directory
2. Upload `backend` folder to your server
3. Configure database connection in `db_connect.php`
4. Ensure PHP and MySQL are properly configured
5. Set proper file permissions for PHP scripts

### Deploy to Shared Hosting

1. Upload files via FTP/SFTP
2. Create database via cPanel or hosting control panel
3. Import database schema using `create_tables.php`
4. Update configuration files with correct paths and database credentials

## 💻 Usage

### User Registration
1. Navigate to the Register page
2. Enter a unique username and password
3. Submit to create an account

### User Login
1. Go to the Login page
2. Enter credentials
3. Access protected features (likes, comments)

### Browse Products
1. Visit the Products page
2. Use search, price filters, and category filters
3. Click on any product for detailed view

### Interact with Products
1. Like/unlike products (requires login)
2. Add comments (requires login)
3. Edit or delete your own comments

## 🔌 API Endpoints

### Authentication
- `POST /backend/register.php` - Register new user
- `POST /backend/login.php` - Login user
- `GET /backend/check_username.php` - Check username availability

### Likes
- `GET /backend/fetch_likes.php` - Get likes for a product
- `POST /backend/save_like.php` - Add like
- `POST /backend/remove_like.php` - Remove like

### Comments
- `GET /backend/fetch_comments.php` - Get comments for a product
- `POST /backend/save_comment.php` - Add comment
- `POST /backend/edit_comment.php` - Edit comment
- `POST /backend/delete_comment.php` - Delete comment

## 🤝 Contributing

Contributions are welcome! Please follow these steps:

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## 👤 Author

**Tylor Le**

- Portfolio: [tibsigner.com](https://tibsigner.com)
- Student ID: s104763860
- Institution: Swinburne University

## 🙏 Acknowledgments

- [Escuela JS API](https://api.escuelajs.co/) for product data
- Vue.js community for excellent documentation
- Bootstrap and Vuetify teams for UI components

---

Made with ❤️ by Tylor Le
