-- SUGGESTED COURSES. They are inserted HIDDEN (is_active = 0) with no fee.
-- In Admin > Courses: edit the details, set your real fee, then tick "Active" to publish each one.
USE ictbiz_db;

INSERT INTO courses (title, slug, description, objectives, entry_requirements, duration, fee, training_mode, provider_type, accrediting_body, is_active) VALUES
('Computer Packages (Digital Literacy)','computer-packages','Word processing, spreadsheets, presentations, email and the internet for school, work and business.','Create professional documents
Use formulas and charts in spreadsheets
Design clear presentations
Use email and online tools safely','No prior computer experience needed','4 weeks',NULL,'Physical, weekend','own',NULL,0),
('Web Design (HTML, CSS and JavaScript)','web-design-html-css-js','Build modern, mobile-friendly websites from scratch.','Write HTML and CSS pages
Create responsive layouts
Add interactivity with JavaScript
Publish a website online','Basic computer skills','8 weeks',NULL,'Physical, online','own',NULL,0),
('PHP and MySQL Web Application Development','php-mysql-development','Build database-driven websites such as shops, booking systems and school portals.','Write PHP with PDO and MySQL
Build login and admin pages
Apply basic web security
Deploy to hosting','HTML and CSS knowledge','10 weeks',NULL,'Physical, online','own',NULL,0),
('Python Programming for Beginners','python-programming','Learn programming logic and Python from the very beginning.','Understand variables, loops and functions
Work with files and lists
Build small projects
Debug code','Basic computer skills','6 weeks',NULL,'Physical, online','own',NULL,0),
('Database Design and SQL','database-design-sql','Design tables and write SQL queries for real business data.','Design with ER diagrams and normalisation
Write SELECT, INSERT, UPDATE and DELETE
Use joins and grouping
Back up and secure a database','Basic computer skills','5 weeks',NULL,'Physical, online','own',NULL,0),
('Computer Networking Fundamentals','networking-fundamentals','Cabling, IP addressing, switches, routers and Wi-Fi for offices and homes.','Crimp and test network cables
Configure IP addresses
Set up a small office network
Troubleshoot connectivity','Basic computer skills','6 weeks',NULL,'Physical','own',NULL,0),
('Cybersecurity Basics','cybersecurity-basics','Protect yourself, your business and your data from common online threats.','Recognise phishing and scams
Set strong passwords and two-step verification
Back up and recover data
Secure Wi-Fi and devices','Basic computer skills','3 weeks',NULL,'Physical, online','own',NULL,0),
('Computer Hardware Repair and Maintenance','hardware-repair-maintenance','Diagnose and repair desktops and laptops, and install operating systems.','Identify and replace components
Troubleshoot hardware faults
Install operating systems and drivers
Do preventive maintenance','None','8 weeks',NULL,'Physical','own',NULL,0),
('Graphic Design (GIMP and Inkscape)','graphic-design-basics','Create logos, posters and social media graphics using free software.','Edit photos
Design logos as vector graphics
Prepare print and web files
Build a portfolio','Basic computer skills','6 weeks',NULL,'Physical','own',NULL,0),
('Digital Marketing and Social Media','digital-marketing','Promote a business using social media, WhatsApp, Google and email.','Plan a social media calendar
Create simple adverts
Use analytics to measure results
Handle online customer care','Basic computer skills','4 weeks',NULL,'Physical, online','own',NULL,0),
('CCTV and Security Systems Installation','cctv-installation','Plan, install and maintain CCTV and basic alarm systems.','Choose cameras and recorders
Run cables and mount cameras
Configure remote viewing
Maintain and troubleshoot systems','Basic technical aptitude','4 weeks',NULL,'Physical','own',NULL,0),
('Data Analysis with Excel','data-analysis-excel','Clean, analyse and present data with spreadsheets.','Use advanced formulas
Build pivot tables
Create dashboards and charts
Present findings clearly','Basic Excel knowledge','5 weeks',NULL,'Physical, online','own',NULL,0),
('Holiday Coding Camp for Teens','holiday-coding-camp','A fun, hands-on introduction to coding and computers for teenagers during school holidays.','Learn programming logic
Build simple games and web pages
Work in teams
Present a final project','Age 12 to 17 (edit)','2 weeks',NULL,'Physical','own',NULL,0);
