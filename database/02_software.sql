-- MORE SOFTWARE: databases, programming, web development, networking, design.
-- OFFICIAL vendor pages only. Vendors change pages: after importing, click each link once to confirm.
-- Run AFTER seed_extra.sql (it creates the software categories used here).
USE ictbiz_db;

SET @db   = (SELECT id FROM categories WHERE slug='databases');
SET @prog = (SELECT id FROM categories WHERE slug='programming');
SET @web  = (SELECT id FROM categories WHERE slug='web-development');
SET @net  = (SELECT id FROM categories WHERE slug='networking-software');
SET @gfx  = (SELECT id FROM categories WHERE slug='graphic-design');

INSERT INTO software (category_id, name, description, purpose, system_requirements, official_url, is_free) VALUES
-- DATABASES
(@db,'MariaDB Server','Open-source relational database, closely compatible with MySQL. XAMPP uses MariaDB.
Install tip: choose the installer for your operating system, set a root password and keep the default port 3306.','SQL practice and website back-ends','Windows, Linux or macOS; 2GB RAM or more','https://mariadb.org/download/',1),
(@db,'MySQL Workbench','Visual tool for designing databases (ER diagrams), writing SQL and managing MySQL servers.
Install tip: install MySQL Server first, then Workbench, and connect to localhost.','Designing and querying MySQL databases','Windows, macOS or Linux; 4GB RAM recommended','https://dev.mysql.com/downloads/workbench/',1),
(@db,'PostgreSQL','Advanced open-source relational database used in many large systems.
Install tip: the installer also offers pgAdmin, a management tool. Note down the password you set.','Learning advanced SQL and enterprise databases','Windows, macOS or Linux; 4GB RAM recommended','https://www.postgresql.org/download/',1),
(@db,'SQLite','Small file-based database with no server to install. Used in mobile apps and desktop apps.
Install tip: download the command-line tools bundle and extract it to a folder.','Desktop and mobile app data; quick SQL practice','Windows, macOS or Linux; very light','https://www.sqlite.org/download.html',1),
(@db,'MongoDB Community Server','Popular NoSQL document database that stores data as JSON-like documents.
Install tip: also install MongoDB Compass (the visual tool) when the installer offers it.','Learning NoSQL databases','64-bit Windows, macOS or Linux; 4GB RAM recommended','https://www.mongodb.com/try/download/community',1),
(@db,'phpMyAdmin','Web-based tool for managing MySQL and MariaDB databases.
Install tip: it is already included in XAMPP. Open http://localhost/phpmyadmin.','Creating tables and running SQL in a browser','Needs PHP and MySQL/MariaDB (XAMPP includes all)','https://www.phpmyadmin.net/downloads/',1),
(@db,'DBeaver Community','One database client for MySQL, PostgreSQL, SQLite and many others.
Install tip: it downloads the needed database drivers the first time you connect.','Browsing and querying many database types','Windows, macOS or Linux; 4GB RAM recommended','https://dbeaver.io/download/',1),
(@db,'HeidiSQL','Lightweight Windows client for MySQL and MariaDB.
Install tip: use the Installer version and connect to localhost with user root.','Quick database editing on Windows','Windows','https://www.heidisql.com/download.php',1),
(@db,'Microsoft SQL Server Express','Free edition of Microsoft SQL Server for learning and small applications.
Install tip: choose the Express edition and install SQL Server Management Studio separately.','Learning Microsoft SQL Server and T-SQL','Windows; 4GB RAM recommended','https://www.microsoft.com/sql-server/sql-server-downloads',1),
-- PROGRAMMING
(@prog,'Java Development Kit (Eclipse Temurin)','Free build of the Java JDK for compiling and running Java programs.
Install tip: choose the latest long-term-support (LTS) version and tick the option to set JAVA_HOME.','Java programming and desktop/Android apps','Windows, macOS or Linux','https://adoptium.net',1),
(@prog,'PHP','Server-side language used for dynamic websites. XAMPP already includes PHP.
Install tip: for learning, install XAMPP instead of installing PHP on its own.','Back-end web development','Windows, macOS or Linux','https://www.php.net/downloads',1),
(@prog,'.NET SDK','Microsoft platform for building C# desktop, web and mobile apps.
Install tip: install the SDK, then run dotnet --version in a terminal to confirm.','C# programming','Windows, macOS or Linux','https://dotnet.microsoft.com/download',1),
(@prog,'Visual Studio Community','Full IDE for C#, C++ and desktop applications on Windows.
Install tip: choose the .NET desktop development workload. Check the licence terms for your use (students and individuals are generally covered).','Developing desktop applications','Windows 10/11; 8GB RAM recommended','https://visualstudio.microsoft.com/vs/community/',1),
(@prog,'Eclipse IDE','Free IDE popular for Java development.
Install tip: choose Eclipse IDE for Java Developers. Install a JDK first.','Java programming','Windows, macOS or Linux; 4GB RAM recommended','https://www.eclipse.org/downloads/',1),
(@prog,'Thonny','Very simple Python editor made for beginners. Includes Python.
Install tip: the installer includes its own Python, so nothing else is needed.','Learning Python','Windows, macOS or Linux; very light','https://thonny.org',1),
(@prog,'Code::Blocks','Free IDE for C and C++ programming.
Install tip: download the version that includes the MinGW compiler.','Learning C and C++','Windows or Linux','https://www.codeblocks.org',1),
(@prog,'Android Studio','Official tool for building Android apps.
Install tip: needs a lot of disk space; allow time for the first SDK download.','Mobile application development','Windows, macOS or Linux; 8GB RAM or more recommended','https://developer.android.com/studio',1),
(@prog,'GitHub Desktop','Simple app for Git and GitHub. Good if you prefer not to use the command line.
Install tip: sign in with your free GitHub account.','Version control and backups of your code','Windows or macOS','https://desktop.github.com',1),
-- WEB DEVELOPMENT
(@web,'Node.js','JavaScript runtime that lets you run JavaScript outside the browser and use npm packages.
Install tip: choose the LTS version.','JavaScript tooling and back-end development','Windows, macOS or Linux','https://nodejs.org',1),
(@web,'Laragon','Fast local server for Windows (Apache, PHP, MySQL) with quick project setup.
Install tip: an alternative to XAMPP, so you only need one of them.','Local web development on Windows','Windows','https://laragon.org',1),
(@web,'Notepad++','Light and fast text editor for HTML, CSS, JavaScript and PHP.
Install tip: enable the plugin manager for extras such as auto-complete.','Quick code editing on Windows','Windows','https://notepad-plus-plus.org',1),
(@web,'Postman','Tool for testing APIs by sending requests and viewing responses.
Install tip: a free plan is available; paid plans also exist.','Testing web APIs','Windows, macOS or Linux','https://www.postman.com/downloads/',1),
(@web,'FileZilla Client','FTP client for uploading your website files to hosting.
Install tip: download from the official site only and decline any bundled extras.','Uploading websites to a server','Windows, macOS or Linux','https://filezilla-project.org',1),
(@web,'Composer','Dependency manager for PHP projects.
Install tip: needs PHP installed and available in your PATH.','Managing PHP libraries','Windows, macOS or Linux; PHP required','https://getcomposer.org',1),
(@web,'WordPress','Popular content management system for building websites without coding every page.
Install tip: download from wordpress.org (not wordpress.com) and run it on XAMPP to practise.','Building blogs and business sites','Needs PHP and MySQL (XAMPP includes both)','https://wordpress.org/download/',1),
(@web,'Firefox Developer Edition','Browser with developer tools made for web developers.
Install tip: use it with Chrome to test your site in more than one browser.','Testing and debugging websites','Windows, macOS or Linux','https://www.mozilla.org/firefox/developer/',1),
(@web,'Bootstrap','Popular CSS framework for building responsive pages quickly.
Install tip: use the CDN links from the official documentation, or download the compiled files.','Responsive website layouts','Any modern browser','https://getbootstrap.com',1),
(@web,'Figma','Online design tool for website and app layouts.
Install tip: it has a free plan; paid plans exist. Works in the browser.','Designing website mockups','Modern web browser','https://www.figma.com',0),
-- NETWORKING AND VIRTUALISATION
(@net,'Cisco Packet Tracer','Network simulator for practising routers, switches and cabling without real equipment.
Install tip: you need a free Cisco Networking Academy account to download it.','Networking practice','Windows, macOS or Linux; 4GB RAM recommended','https://www.netacad.com',1),
(@net,'Oracle VirtualBox','Runs other operating systems (Linux, Windows) as virtual machines on your computer.
Install tip: enable virtualization (VT-x/AMD-V) in the BIOS if virtual machines will not start.','Practising operating systems and servers safely','Windows, macOS or Linux; 8GB RAM recommended','https://www.virtualbox.org',1),
-- GRAPHIC DESIGN
(@gfx,'Inkscape','Free vector graphics editor for logos, icons and posters.
Install tip: save work as SVG, and export to PNG for websites.','Logo and vector design','Windows, macOS or Linux; 4GB RAM recommended','https://inkscape.org',1);
