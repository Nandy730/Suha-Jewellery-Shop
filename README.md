# Suha Jewellery Shop - Ecommerce Website

A beautiful and modern ecommerce website for Suha Jewellery Shop built with PHP and MySQL.

## Features

- 🏠 **Homepage** with banner and featured products
- 📦 **Product Catalog** with categories and search functionality
- 🔍 **Product Details** page with full information
- 🛒 **Shopping Cart** functionality
- 📱 **Responsive Design** for all devices
- 🎨 **Modern UI** with beautiful styling
- 🖼️ **High-Quality Images** from Unsplash

## Installation

### Prerequisites
- XAMPP (or WAMP/LAMP) installed
- PHP 7.4 or higher
- MySQL 5.7 or higher

### Setup Steps

1. **Place files in XAMPP htdocs**
   - Copy the entire `ecommerce` folder to `C:\xampp\htdocs\` (or your XAMPP installation directory)

2. **Create Database**
   - Open phpMyAdmin (http://localhost/phpmyadmin)
   - Import the `database.sql` file to create the database and tables
   - Or run the SQL commands manually

3. **Configure Database Connection**
   - Edit `config/database.php` if your MySQL credentials are different:
     ```php
     define('DB_USER', 'root');  // Your MySQL username
     define('DB_PASS', '');      // Your MySQL password
     ```

4. **Start XAMPP Services**
   - Start Apache and MySQL from XAMPP Control Panel

5. **Access the Website**
   - Open your browser and go to: `http://localhost/ecommerce/`

## Default Admin Credentials

- **Username:** admin
- **Password:** admin123

⚠️ **Important:** Change the admin password after first login!

## File Structure

```
ecommerce/
├── admin/              # Admin panel (to be implemented)
├── assets/
│   ├── css/
│   │   └── style.css   # Main stylesheet
│   ├── images/         # Product images folder
│   └── js/
│       └── main.js     # JavaScript functionality
├── config/
│   └── database.php    # Database configuration
├── includes/
│   ├── header.php      # Site header
│   └── footer.php      # Site footer
├── index.php           # Homepage
├── products.php        # Products listing page
├── product-detail.php  # Product details page
├── categories.php      # Categories page
├── cart.php            # Shopping cart
├── contact.php         # Contact page
├── database.sql        # Database schema
└── README.md           # This file
```

## Features Overview

### Homepage
- Beautiful banner with hero image
- Category showcase
- Featured products grid

### Products Page
- Search functionality
- Category filtering
- Product grid with images

### Product Details
- Large product image
- Detailed description
- Price and stock information
- Add to cart functionality

### Shopping Cart
- View cart items
- Update quantities
- Remove items
- Order summary

## Images

All product images are loaded from Unsplash, a free image service. The images are:
- High quality
- Free to use
- Automatically loaded via URLs

## Customization

### Adding Products
You can add products directly through the database or create an admin panel. For now, use phpMyAdmin to add products to the `products` table.

### Changing Colors
Edit `assets/css/style.css` to customize colors:
- Primary color (gold): `#ffd700`
- Dark background: `#1a1a2e`
- Adjust as needed

### Adding More Categories
Insert new categories into the `categories` table in the database.

## Support

For issues or questions, please contact the development team.

## License

This project is for educational purposes.

