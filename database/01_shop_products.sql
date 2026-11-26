-- MORE SHOP PRODUCTS: laptops, desktops, monitors, storage, accessories, printers, power, networking, CCTV.
-- PLACEHOLDER prices and stock: edit them in Admin > Products. Run once in phpMyAdmin (ictbiz_db > SQL tab, or Import tab).
USE ictbiz_db;

INSERT INTO categories (name, slug, type) VALUES
 ('Desktops','desktops','product'),
 ('Monitors','monitors','product'),
 ('Storage Devices','storage-devices','product'),
 ('Printers & Scanners','printers-scanners','product'),
 ('Power & UPS','power-ups','product'),
 ('CCTV & Security','cctv-security','product'),
 ('Keyboards & Mice','keyboards-mice','product'),
 ('Cables & Adapters','cables-adapters','product'),
 ('Audio & Webcams','audio-webcams','product');

SET @laptops  = (SELECT id FROM categories WHERE slug='laptops');
SET @desktops = (SELECT id FROM categories WHERE slug='desktops');
SET @monitors = (SELECT id FROM categories WHERE slug='monitors');
SET @storage  = (SELECT id FROM categories WHERE slug='storage-devices');
SET @print    = (SELECT id FROM categories WHERE slug='printers-scanners');
SET @power    = (SELECT id FROM categories WHERE slug='power-ups');
SET @cctv     = (SELECT id FROM categories WHERE slug='cctv-security');
SET @kbm      = (SELECT id FROM categories WHERE slug='keyboards-mice');
SET @cables   = (SELECT id FROM categories WHERE slug='cables-adapters');
SET @audio    = (SELECT id FROM categories WHERE slug='audio-webcams');
SET @net      = (SELECT id FROM categories WHERE slug='networking');

INSERT INTO products (category_id, name, description, price, stock_qty, is_featured) VALUES
-- LAPTOPS
(@laptops,'Business Laptop 15.6" Core i5 8GB RAM 256GB SSD','Reliable office laptop with full keyboard, HD webcam and long battery life. Good for work and study.',62000,6,0),
(@laptops,'Refurbished Laptop Core i7 16GB RAM 512GB SSD','Tested and cleaned refurbished laptop. Strong performance for programming and multitasking.',48000,4,0),
(@laptops,'Student Laptop 14" Core i3 8GB RAM 256GB SSD','Light and affordable laptop for lectures, assignments and online classes.',42000,8,0),
(@laptops,'Budget Laptop 11.6" 4GB RAM 128GB Storage','Compact entry-level laptop for browsing, typing and basic office tasks.',22000,10,0),
(@laptops,'2-in-1 Touchscreen Laptop 13.3" Core i5 8GB 256GB SSD','Convertible touchscreen laptop that works as a tablet. Ideal for presentations and note-taking.',68000,3,0),
(@laptops,'Programming and Design Laptop Ryzen 7 16GB RAM 512GB SSD','High-performance laptop for coding, virtual machines, graphic design and video editing.',95000,3,0),
-- DESKTOPS
(@desktops,'Desktop Computer Core i5 8GB RAM 256GB SSD (Tower)','Fast office desktop tower. Add a monitor, keyboard and mouse to complete the setup.',38000,7,0),
(@desktops,'Budget Desktop Core i3 4GB RAM 500GB HDD','Entry-level desktop for schools, cyber cafes and basic office work.',24000,9,0),
(@desktops,'All-in-One PC 21.5" Core i5 8GB RAM 256GB SSD','Space-saving all-in-one computer with built-in screen. Neat for reception and small offices.',58000,4,0),
(@desktops,'Mini PC Core i5 8GB RAM 256GB SSD','Tiny desktop that mounts behind a monitor. Quiet and energy efficient.',36000,5,0),
(@desktops,'Workstation Desktop Core i7 16GB RAM 512GB SSD','Powerful desktop for development, CAD, graphics and virtual machines.',85000,2,0),
(@desktops,'Cyber Cafe Desktop Bundle (PC + 19.5" Monitor + Keyboard + Mouse)','Complete ready-to-use computer set. Bulk discounts available for cyber cafes and labs.',32000,12,0),
-- MONITORS
(@monitors,'Monitor 19.5" LED HD','Basic LED monitor with VGA and HDMI inputs.',9500,15,0),
(@monitors,'Monitor 22" Full HD','Full HD monitor for office and study use.',14000,12,0),
(@monitors,'Monitor 24" Full HD IPS','IPS panel with wide viewing angles and good colours.',18500,10,0),
(@monitors,'Monitor 27" Full HD IPS','Large screen for design, spreadsheets and multitasking.',29000,5,0),
-- STORAGE
(@storage,'32GB USB Flash Drive','USB 3.0 flash drive for documents and backups.',1500,40,0),
(@storage,'64GB USB Flash Drive','USB 3.0 high-capacity flash drive.',2200,35,0),
(@storage,'1TB Portable External Hard Disk','USB 3.0 portable hard disk for large backups.',7500,14,0),
(@storage,'500GB SATA SSD','Upgrade an old laptop or desktop for much faster start-up and loading.',5500,18,0),
(@storage,'1TB Portable External SSD','Very fast, shock-resistant pocket-size external drive.',13500,8,0),
(@storage,'128GB microSD Memory Card','Memory card for phones, cameras and CCTV cameras.',2200,30,0),
-- KEYBOARDS AND MICE
(@kbm,'USB Keyboard (Standard)','Full-size wired keyboard with numeric keypad.',900,40,0),
(@kbm,'Wireless Keyboard and Mouse Combo','2.4GHz wireless set with one USB receiver.',2200,22,0),
(@kbm,'RGB Gaming Mouse','Adjustable DPI optical mouse with programmable buttons.',1800,16,0),
(@kbm,'Mouse Pad (Large)','Non-slip fabric mouse pad.',400,50,0),
-- CABLES AND ADAPTERS
(@cables,'HDMI Cable 1.5m','High-speed HDMI cable for monitors, TVs and projectors.',600,60,0),
(@cables,'VGA Cable 1.5m','Standard VGA cable for older monitors and projectors.',450,40,0),
(@cables,'USB-C 5-in-1 Hub','USB-C hub with HDMI, USB 3.0 ports and card reader for laptops.',3200,14,0),
(@cables,'HDMI to VGA Adapter','Connect a modern laptop to an older VGA projector or monitor.',900,25,0),
(@cables,'Universal Laptop Charger 90W','Adjustable-voltage charger with multiple tips for most laptops.',2800,12,0),
(@cables,'USB Extension Cable 5m','Extend the reach of USB devices such as webcams and printers.',700,30,0),
-- AUDIO AND WEBCAMS
(@audio,'USB Headset with Microphone','Comfortable headset for online classes and video calls.',1800,20,0),
(@audio,'1080p Full HD Webcam','USB webcam with built-in microphone for meetings and lessons.',3200,15,0),
(@audio,'Bluetooth Speaker','Portable wireless speaker with rechargeable battery.',3500,15,0),
(@audio,'Wired Earphones with Microphone','3.5mm earphones with in-line microphone.',600,60,0),
-- PRINTERS AND SCANNERS
(@print,'Inkjet All-in-One Printer (Print, Scan, Copy)','Colour inkjet printer for home, school and small office.',14500,6,0),
(@print,'Mono Laser Printer A4','Fast black-and-white laser printer for documents and receipts.',22000,5,0),
(@print,'80mm Thermal Receipt Printer','USB receipt printer for shops and POS systems.',13000,7,0),
(@print,'Flatbed Scanner A4','Scan documents and photos to PDF and image files.',12000,4,0),
-- POWER AND UPS
(@power,'UPS 650VA','Protects a desktop PC from power cuts and surges.',5500,15,0),
(@power,'UPS 1000VA','Longer backup time for a PC and monitor.',9500,10,0),
(@power,'5-Way Surge Protector Extension','Surge-protected socket extension with switch.',1200,40,0),
-- NETWORKING
(@net,'8-Port Gigabit Ethernet Switch','Unmanaged desktop switch for small offices and labs.',2800,18,0),
(@net,'16-Port Gigabit Ethernet Switch','Rack or desktop switch for larger offices.',6500,8,0),
(@net,'WiFi Range Extender','Boosts WiFi coverage into dead spots.',2000,20,0),
(@net,'Ceiling Access Point (PoE)','Ceiling-mount WiFi access point for offices, hotels and schools.',8500,6,0),
(@net,'Cat6 Patch Cable 2m','Ready-made Ethernet cable.',350,100,0),
(@net,'Cat6 UTP Network Cable 305m Box','Bulk cable for office and building cabling projects.',16000,4,0),
(@net,'RJ45 Connectors Pack of 100','Connectors for terminating network cables.',1200,25,0),
(@net,'RJ45 Crimping Tool','Crimper for RJ45 and RJ11 connectors.',1800,12,0),
(@net,'LAN Cable Tester','Checks continuity and wiring faults in network cables.',1500,12,0),
(@net,'USB WiFi Adapter','Adds WiFi to a desktop or older laptop.',1300,25,0),
(@net,'4G LTE WiFi Router (SIM)','Insert a SIM card to share mobile internet by WiFi.',6500,9,0),
-- CCTV
(@cctv,'CCTV Kit 4-Channel DVR with 4 Cameras','Complete kit with cameras, DVR and power supply. Installation available.',24000,5,0),
(@cctv,'2MP IP Camera','Network camera for indoor or outdoor monitoring.',4500,14,0),
(@cctv,'1TB Surveillance Hard Disk','Hard disk designed for continuous CCTV recording.',6500,8,0);
