# ICT Business Hub - complete project
1. Copy this folder to C:\xampp\htdocs\ictbiz
2. phpMyAdmin > ictbiz_db > Import (or SQL tab), run IN THIS ORDER:
   database/schema.sql, seed_extra.sql, mpesa.sql,
   01_shop_products.sql, 02_software.sql, 03_tutorials_units.sql, 04_course_ideas.sql
3. Edit config/config.php (business details) and config/mpesa.php (M-Pesa, optional)
4. Create the admin at /admin/create_admin.php, then log in at /admin/login.php
