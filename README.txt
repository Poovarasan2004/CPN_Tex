CP N TEXTILE — EMPEROR EVERYWHERE
PHP + MySQL + Bootstrap starter: admin can add brands, brand logos, products and product photos.

SETUP WITH XAMPP
1. Copy the folder cp_n_textile_admin into C:\xampp\htdocs\
2. Start Apache and MySQL from XAMPP Control Panel.
3. Open http://localhost/phpmyadmin
4. Import database.sql (it creates database cp_n_textile).
5. If your MySQL username/password differs, edit config.php.
6. Open http://localhost/cp_n_textile_admin/setup_admin.php
7. Create your own admin username and a strong password (10+ characters).
8. IMPORTANT: Delete setup_admin.php after creating the admin.
9. Open http://localhost/cp_n_textile_admin/admin/login.php
10. Login, choose Manage Brands to add a brand/logo, then Manage Products to upload T-shirt photos.
11. Storefront: http://localhost/cp_n_textile_admin/

PHOTO UPLOAD
- Choose the photo from your phone/computer in the Product photo field.
- Only JPG, PNG and WEBP are accepted; max 3 MB.
- The image is saved under uploads/products and its relative path is stored in MySQL.
- Brand logos are saved under uploads/brands.

IMPORTANT
- This is a local development starter. Before publishing online, use HTTPS, configure secure session cookies, disable public setup scripts, set correct folder permissions, add CSRF protection, and configure backups.
- Online payment gateway, customer checkout/orders and inventory are not included in this starter yet. COD/order workflow can be added as the next module.
