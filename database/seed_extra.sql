-- Run AFTER schema.sql (phpMyAdmin > ictbiz_db > SQL tab). SAMPLE data: edit or delete it in the admin panel.
USE ictbiz_db;

INSERT INTO categories (name, slug, type) VALUES
 ('Networking','networking-software','software'),
 ('Graphic Design','graphic-design','software'),
 ('Office Applications','office-applications','software');

INSERT INTO courses (title, slug, description, objectives, entry_requirements, duration, fee, training_mode, provider_type, accrediting_body) VALUES
('ICT Level 6 Programme (SAMPLE - replace with your real course)', 'ict-level-6-sample',
 'Sample description. Replace this with your real course description in the admin panel.',
 'Install and configure computer systems\nDevelop simple web applications\nDesign and manage a basic database\nSet up and troubleshoot a small network',
 'Sample requirement - replace with the real entry requirements.\nBasic computer literacy',
 '12 months', 45000, 'Physical and online', 'own', NULL);

INSERT INTO course_units (course_id, unit_code, unit_title) VALUES
 (1, 'U1', 'Computer systems and troubleshooting (sample unit)'),
 (1, 'U2', 'Web development (sample unit)'),
 (1, 'U3', 'Database management (sample unit)'),
 (1, 'U4', 'Computer networking (sample unit)');

INSERT INTO software (category_id, name, description, purpose, system_requirements, official_url, is_free) VALUES
((SELECT id FROM categories WHERE slug='web-development'), 'Visual Studio Code', 'Free, lightweight code editor.', 'Writing HTML, CSS, JavaScript and PHP', 'Windows, macOS or Linux; 4GB RAM recommended', 'https://code.visualstudio.com', 1),
((SELECT id FROM categories WHERE slug='web-development'), 'XAMPP', 'Local Apache, PHP and MySQL server.', 'Testing PHP websites on your own computer', 'Windows, macOS or Linux; 2GB RAM', 'https://www.apachefriends.org', 1),
((SELECT id FROM categories WHERE slug='programming'), 'Python', 'General-purpose programming language.', 'Learning programming, scripting, data work', 'Windows, macOS or Linux', 'https://www.python.org', 1),
((SELECT id FROM categories WHERE slug='programming'), 'Git', 'Version control system.', 'Tracking code changes and backups', 'Windows, macOS or Linux', 'https://git-scm.com', 1),
((SELECT id FROM categories WHERE slug='databases'), 'MySQL Community Server', 'Popular open-source relational database.', 'Storing website and business data', 'Windows, macOS or Linux; 4GB RAM', 'https://dev.mysql.com/downloads/', 1),
((SELECT id FROM categories WHERE slug='networking-software'), 'Wireshark', 'Network protocol analyser.', 'Learning and troubleshooting networks', 'Windows, macOS or Linux', 'https://www.wireshark.org', 1),
((SELECT id FROM categories WHERE slug='graphic-design'), 'GIMP', 'Free image editor.', 'Photo editing and graphics', 'Windows, macOS or Linux; 4GB RAM', 'https://www.gimp.org', 1),
((SELECT id FROM categories WHERE slug='office-applications'), 'LibreOffice', 'Free office suite.', 'Documents, spreadsheets, presentations', 'Windows, macOS or Linux', 'https://www.libreoffice.org', 1);

INSERT INTO posts (title, slug, excerpt, body) VALUES
('Welcome to our tutorials', 'welcome-to-our-tutorials', 'We will share practical ICT tips here.', 'Welcome!\n\nThis is a sample post. Delete or edit it in the admin panel under Posts.');
