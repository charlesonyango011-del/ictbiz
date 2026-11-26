-- ICT LEVEL 6 UNITS + ONE SHORT TUTORIAL PER UNIT (17 units), linked to the course.
-- Run ONCE in phpMyAdmin (ictbiz_db > SQL tab, or Import tab). Running it twice will show an error on the ALTER line.
-- Unit titles follow the publicly listed modular ICT Technician Level 6 (TVET CDACC) units. Unit codes are left out
-- on purpose because they change between curriculum versions: add the codes from YOUR curriculum in Admin > Courses.
-- The tutorials are original short summaries, NOT the official curriculum or notes.
USE ictbiz_db;

-- 1) Let a post belong to a course and a unit
ALTER TABLE posts
  ADD COLUMN course_id INT NULL,
  ADD COLUMN unit_title VARCHAR(200) NULL,
  ADD CONSTRAINT fk_posts_course FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE SET NULL;

-- 2) The course (edit title, provider and details in Admin > Courses)
INSERT INTO courses (title, slug, description, objectives, entry_requirements, duration, fee, training_mode, provider_type, accrediting_body, is_active) VALUES
('ICT Technician Level 6 (Diploma in ICT)', 'ict-technician-level-6',
 'Practical ICT training covering computer essentials, repair, software installation, networking, databases, website and desktop application development, and ICT security. EDIT this text to match your real programme.',
 'Perform computer operations and basic repairs
Install and configure software
Set up and manage computer networks
Design and manage databases
Develop website and desktop applications
Apply ICT security practices
Communicate and work professionally',
 'EDIT: add the entry requirements of the curriculum you use (for example KCSE grade or a lower-level ICT certificate).
Basic computer literacy is helpful',
 NULL, NULL, 'Physical, online or weekend (edit)', 'own', NULL, 1);

SET @c = (SELECT id FROM courses WHERE slug='ict-technician-level-6');

-- 3) The 17 units
INSERT INTO course_units (course_id, unit_code, unit_title) VALUES
(@c, NULL, 'Apply Communication Skills'),
(@c, NULL, 'Apply Entrepreneurial Skills'),
(@c, NULL, 'Apply Work Ethics and Practices'),
(@c, NULL, 'Apply Basic Electronics'),
(@c, NULL, 'Apply Computer Programming Principles'),
(@c, NULL, 'Apply Discrete Mathematical Concepts'),
(@c, NULL, 'Perform System Analysis and Design'),
(@c, NULL, 'Perform Computer Essentials'),
(@c, NULL, 'Perform Computer Operations'),
(@c, NULL, 'Perform Computer Repair and Maintenance'),
(@c, NULL, 'Install Computer Software'),
(@c, NULL, 'Perform Computer Network Setup'),
(@c, NULL, 'Perform Network Design and Management'),
(@c, NULL, 'Manage Computerized Database Systems'),
(@c, NULL, 'Develop Website Application'),
(@c, NULL, 'Manage ICT Security'),
(@c, NULL, 'Develop Desktop Application');

-- 4) The 17 tutorials (plain text; a blank line starts a new paragraph)
INSERT INTO posts (title, slug, excerpt, body, course_id, unit_title) VALUES

('Unit Tutorial: Apply Communication Skills', 'unit-apply-communication-skills',
 'How to speak, listen and write clearly at work, handle customers and choose the right channel.',
 'OVERVIEW
This unit teaches you to share information clearly with colleagues, supervisors and customers.

KEY TOPICS
1. The communication process: sender, message, channel, receiver and feedback.
2. Verbal and non-verbal communication, and active listening (listen, do not interrupt, confirm what you heard).
3. Written communication: emails, memos, reports and minutes. Use a clear subject, short paragraphs and polite closing.
4. Choosing a channel: phone for urgent matters, email for records, chat for quick questions, meetings for decisions.
5. Customer care: greet, listen, solve, follow up. Stay calm with complaints.
6. Barriers: noise, jargon, language, attitude and poor technology. Remove them by simplifying and checking understanding.

KEY TERMS
Feedback, channel, jargon, tone, etiquette.

PRACTICE TASK
Write a five-line email to your supervisor reporting a faulty computer. Then role-play a phone call with an upset customer whose laptop is not ready.

SELF-CHECK
Name three communication barriers and one way to overcome each.',
 @c, 'Apply Communication Skills'),

('Unit Tutorial: Apply Entrepreneurial Skills', 'unit-apply-entrepreneurial-skills',
 'From business idea to simple business plan: opportunities, marketing, costs and registration.',
 'OVERVIEW
This unit prepares you to start and run a small ICT business such as a repair shop, cyber cafe or web design service.

KEY TOPICS
1. Entrepreneurship: qualities such as initiative, risk-taking, creativity and persistence.
2. Spotting opportunities: unmet needs, problems customers complain about, new technology.
3. Business ideas: test with a few real customers before spending money.
4. Business plan: description, market, marketing, operations, people and finances.
5. Marketing mix (4Ps): product, price, place, promotion. Use WhatsApp, social media and referrals.
6. Basic finance: start-up capital, costs, selling price, profit = revenue minus costs, and simple record keeping.
7. Legal basics in Kenya: business name registration, county licences and tax registration. Check current requirements before you start.
8. Risk management and customer service.

KEY TERMS
Market, capital, profit, break-even, business plan.

PRACTICE TASK
Write a one-page plan for a computer repair business: services, customers, prices, monthly costs and expected profit.

SELF-CHECK
If monthly costs are KES 30,000 and each repair earns KES 1,500 profit before rent, how many repairs cover the costs?',
 @c, 'Apply Entrepreneurial Skills'),

('Unit Tutorial: Apply Work Ethics and Practices', 'unit-apply-work-ethics-and-practices',
 'Professional conduct, teamwork, workplace rules and ICT ethics including privacy and software licences.',
 'OVERVIEW
This unit covers how a professional behaves at work and handles other peoples data and property responsibly.

KEY TOPICS
1. Values and ethics: honesty, integrity, respect, accountability, confidentiality, punctuality.
2. Professional conduct: dress, language, time management and meeting deadlines.
3. Teamwork and conflict resolution: listen, find the cause, agree a solution.
4. Workplace policies: code of conduct, acceptable use of computers, reporting channels.
5. ICT ethics: respect privacy, never access accounts without permission, avoid pirated software, respect copyright.
6. Kenyan laws to know about: the Data Protection Act 2019 and the Computer Misuse and Cybercrimes Act 2018.
7. Integrity issues: bribery, conflict of interest, whistle-blowing.

KEY TERMS
Confidentiality, conflict of interest, copyright, licence, accountability.

PRACTICE TASK
A customer leaves a laptop for repair and you notice private photos on it. Write what you should and should not do.

SELF-CHECK
Why is installing cracked software unethical and risky?',
 @c, 'Apply Work Ethics and Practices'),

('Unit Tutorial: Apply Basic Electronics', 'unit-apply-basic-electronics',
 'Voltage, current, resistance, Ohm law, common components, power supplies, logic gates and safe soldering.',
 'OVERVIEW
Electronics explains how computer hardware works. This unit covers circuits, components and test tools.

KEY TOPICS
1. Electrical quantities: voltage (V), current (A), resistance (ohms), power (W).
2. Ohm law: V = I x R. Power: P = V x I.
3. Series and parallel circuits: in series the same current flows through all parts; in parallel the voltage is the same across each branch.
4. Components: resistor, capacitor, inductor, diode, LED, transistor. Learn their circuit symbols.
5. AC and DC. A power supply converts AC to DC using a transformer, rectifier, filter and regulator.
6. Test tools: use a multimeter to measure voltage, current, resistance and continuity.
7. Soldering and safety: ventilate, use safe temperatures, avoid touching live parts, use anti-static care.
8. Digital basics: binary, and logic gates AND, OR, NOT, NAND, NOR, XOR with truth tables.

KEY TERMS
Circuit, polarity, rectifier, truth table.

PRACTICE TASK
Build a simple LED circuit on a breadboard with a resistor and measure the voltage across each part.

SELF-CHECK
A 5V supply drives a 220 ohm resistor. What is the current? (5 / 220 = about 0.023 A, or 23 mA.)',
 @c, 'Apply Basic Electronics'),

('Unit Tutorial: Apply Computer Programming Principles', 'unit-apply-computer-programming-principles',
 'Algorithms, flowcharts, variables, control structures, functions, arrays, debugging and testing.',
 'OVERVIEW
This unit teaches how to think like a programmer before choosing any language.

KEY TOPICS
1. Problem solving: understand the problem, plan, write, test, improve.
2. Algorithms, pseudocode and flowcharts.
3. Program development life cycle.
4. Data types, variables, constants and operators.
5. Control structures: sequence, selection (if/else) and iteration (loops).
6. Functions: write small reusable blocks of code.
7. Arrays and lists to store many values.
8. Errors: syntax errors, runtime errors and logic errors. Debug by reading messages and testing small parts.
9. Testing with sample data and documenting your code with comments.
10. Introduction to paradigms: procedural and object-oriented.

KEY TERMS
Algorithm, variable, loop, function, debugging.

PRACTICE TASK
Write pseudocode, then Python code, that reads five marks, calculates the average and prints a grade.

SELF-CHECK
What is the difference between a syntax error and a logic error?

FREE TOOLS
Thonny or Visual Studio Code with Python (see the Software page).',
 @c, 'Apply Computer Programming Principles'),

('Unit Tutorial: Apply Discrete Mathematical Concepts', 'unit-apply-discrete-mathematical-concepts',
 'Sets, logic, Boolean algebra, number systems, counting, relations and graphs for computing.',
 'OVERVIEW
Discrete mathematics is the maths behind computers, databases and networks.

KEY TOPICS
1. Sets: union, intersection, difference, complement and Venn diagrams.
2. Relations and functions.
3. Logic: propositions, AND, OR, NOT, implication and truth tables.
4. Boolean algebra: simplify logic expressions used in circuits and conditions.
5. Number systems: binary, octal, decimal, hexadecimal, and conversion between them.
6. Counting: permutations and combinations.
7. Graphs and trees: nodes, edges, paths. Used in networks and data structures.
8. Sequences and simple proofs.

KEY TERMS
Set, proposition, truth table, base, permutation.

PRACTICE TASK
Convert 45 to binary and to hexadecimal. Draw a truth table for A AND (NOT B).

SELF-CHECK
Answers: 45 = 101101 in binary = 2D in hexadecimal. A AND (NOT B) is true only when A is true and B is false.',
 @c, 'Apply Discrete Mathematical Concepts'),

('Unit Tutorial: Perform System Analysis and Design', 'unit-perform-system-analysis-and-design',
 'The system development life cycle, gathering requirements, DFDs, ERDs and implementation approaches.',
 'OVERVIEW
This unit shows how to study a problem and design a computer system to solve it.

KEY TOPICS
1. System development life cycle: planning, analysis, design, implementation, testing, maintenance.
2. Fact-finding: interviews, questionnaires, observation and reviewing documents.
3. Requirements: functional (what the system does) and non-functional (speed, security, ease of use).
4. Feasibility: technical, economic, operational and schedule.
5. Modelling tools: data flow diagrams (DFD), entity relationship diagrams (ERD), use cases and flowcharts.
6. Design: inputs, outputs, database, user interface and security.
7. Implementation methods: direct, parallel, phased and pilot changeover.
8. Testing, training, documentation and maintenance.

KEY TERMS
Requirement, stakeholder, DFD, entity, changeover.

PRACTICE TASK
Draw a level 0 data flow diagram for a school fees system with the entities Parent, Bursar and Student.

SELF-CHECK
Why is parallel changeover safer than direct changeover?',
 @c, 'Perform System Analysis and Design'),

('Unit Tutorial: Perform Computer Essentials', 'unit-perform-computer-essentials',
 'Computer hardware and software basics, data representation, operating systems, files, internet and safe use.',
 'OVERVIEW
This unit is the foundation: what a computer is and how to use one confidently.

KEY TOPICS
1. Types of computers: desktop, laptop, tablet, server, smartphone.
2. Hardware: input, processing (CPU), memory (RAM), storage and output devices.
3. Software: system software (operating system) and application software.
4. Data representation: bits, bytes and units (KB, MB, GB, TB).
5. Operating system basics: desktop, windows, settings, user accounts.
6. Files and folders: create, name, copy, move, delete, search and back up.
7. Internet and email: browsing safely, searching, sending attachments.
8. Safe computing: ergonomics, passwords and avoiding malware.

KEY TERMS
CPU, RAM, storage, operating system, file extension.

PRACTICE TASK
Label the parts of a desktop PC, create a folder structure for a project, and email a file attachment.

SELF-CHECK
What is the difference between RAM and storage?',
 @c, 'Perform Computer Essentials'),

('Unit Tutorial: Perform Computer Operations', 'unit-perform-computer-operations',
 'Everyday productivity: operating system tasks, word processing, spreadsheets, presentations and online collaboration.',
 'OVERVIEW
This unit builds practical skills with the programs used in almost every office.

KEY TOPICS
1. Operating system tasks: settings, user accounts, shortcuts, installing printers.
2. Word processing: formatting, styles, tables, headers and footers, mail merge.
3. Spreadsheets: cells, formulas (SUM, AVERAGE, IF), absolute references, sorting, filtering and charts.
4. Presentations: clear slides, layout, images and speaker notes.
5. Database basics: tables, records and simple queries.
6. Internet research and online collaboration using shared documents and video meetings.
7. Printing, scanning and file backup.

KEY TERMS
Formula, cell reference, template, mail merge.

PRACTICE TASK
Create a class marks spreadsheet that calculates the total, average and grade, then add a bar chart.

SELF-CHECK
What does the formula =IF(B2>=50,"Pass","Fail") do?

FREE TOOLS
LibreOffice (see the Software page).',
 @c, 'Perform Computer Operations'),

('Unit Tutorial: Perform Computer Repair and Maintenance', 'unit-perform-computer-repair-and-maintenance',
 'Safety, tools, PC components, assembly, a step-by-step troubleshooting method and preventive maintenance.',
 'OVERVIEW
This unit teaches you to find and fix common computer hardware and software faults safely.

KEY TOPICS
1. Safety: switch off and unplug, avoid static electricity (wrist strap), handle components by the edges.
2. Tools: screwdrivers, anti-static wrist strap, multimeter, thermal paste, blower brush.
3. Components: motherboard, CPU, RAM, power supply, storage, graphics card, cooling.
4. Assembly and disassembly in the correct order.
5. Start-up: POST, beep codes and BIOS/UEFI settings.
6. Troubleshooting method: identify the problem, guess the cause, test, fix, confirm it works, document.
7. Common faults: no power, no display, slow performance, overheating, noisy fan, failing disk.
8. Preventive maintenance: dust cleaning, updates, antivirus, backups and temperature checks.
9. Laptop basics: battery, keyboard, screen and hinges. Printer basics: paper jams and drivers.

KEY TERMS
POST, BIOS, thermal paste, ESD, diagnostics.

PRACTICE TASK
Assemble a PC from parts, then diagnose a planted fault such as loose RAM that gives no display.

SELF-CHECK
List the six steps of the troubleshooting method in order.',
 @c, 'Perform Computer Repair and Maintenance'),

('Unit Tutorial: Install Computer Software', 'unit-install-computer-software',
 'Software licensing, system requirements, installing an operating system and applications, updates and virtual machines.',
 'OVERVIEW
This unit covers installing and maintaining operating systems and applications legally and correctly.

KEY TOPICS
1. Software types and licences: proprietary, open source, freeware, trial. Never use pirated software.
2. System requirements: check RAM, storage, processor and operating system version before installing.
3. Preparing: back up data, make a bootable USB drive, note product keys.
4. Installing an operating system: boot from USB, partition the disk, install, then install drivers.
5. Installing and removing applications properly, and choosing custom install options.
6. Updates and patches: keep the system and programs up to date.
7. Security software: antivirus and firewall.
8. Virtualisation: practise safely in a virtual machine.
9. Troubleshooting failed installs and documenting what you did.

KEY TERMS
Licence, driver, partition, bootable media, patch.

PRACTICE TASK
Install Ubuntu or Windows in a virtual machine, then install two applications and update the system.

SELF-CHECK
Why should you back up data before installing an operating system?

FREE TOOLS
Oracle VirtualBox (see the Software page).',
 @c, 'Install Computer Software'),

('Unit Tutorial: Perform Computer Network Setup', 'unit-perform-computer-network-setup',
 'Network types, devices, cabling, IP addressing, Wi-Fi setup and basic troubleshooting.',
 'OVERVIEW
This unit teaches you to connect computers into a working network.

KEY TOPICS
1. Network types: LAN, WLAN, WAN. Topologies: bus, star, ring, mesh (star is the most common).
2. Devices: network card, switch, router, access point, modem.
3. Media: twisted pair (Cat5e/Cat6), fibre and wireless.
4. Cabling: wiring standards T568A and T568B, crimping RJ45 connectors, straight-through and crossover cables.
5. IP addressing basics: IPv4 address, subnet mask, default gateway, DNS and DHCP.
6. Configuring a computer: automatic (DHCP) or static IP settings.
7. Wi-Fi setup: SSID, WPA2 or WPA3 security and a strong password.
8. Testing: ping, ipconfig (Windows) or ip a (Linux).
9. Troubleshooting: check cable, link lights, IP settings, then the router.

KEY TERMS
Switch, router, IP address, subnet mask, gateway.

PRACTICE TASK
Crimp a cable and test it with a LAN tester. Set a static IP on two computers and ping each other.

SELF-CHECK
Which device connects your LAN to the internet?',
 @c, 'Perform Computer Network Setup'),

('Unit Tutorial: Perform Network Design and Management', 'unit-perform-network-design-and-management',
 'Planning networks, OSI and TCP/IP models, subnetting, VLANs, routing, services, monitoring and troubleshooting.',
 'OVERVIEW
This unit goes beyond setup: you plan, build and look after a network for an organisation.

KEY TOPICS
1. Requirements: users, locations, applications, budget, growth.
2. Logical and physical design, and network documentation.
3. Models: OSI (7 layers) and TCP/IP (4 layers).
4. Subnetting: dividing one network into smaller ones. A /24 has 254 usable hosts; a /26 has 62.
5. VLANs to separate departments.
6. Routing: static and dynamic basics.
7. Network services: DHCP, DNS, file and print servers.
8. Management: user accounts, monitoring, backups, updates and change records.
9. Security: firewalls and access control lists. VPNs for remote access.
10. Troubleshooting tools: ping, traceroute, nslookup and Wireshark.

KEY TERMS
Subnet, VLAN, gateway, DHCP, firewall.

PRACTICE TASK
Design a network for a 50-user office. Split 192.168.10.0/24 into four /26 subnets (starting at .0, .64, .128 and .192).

SELF-CHECK
Why do we use VLANs?

FREE TOOLS
Cisco Packet Tracer and Wireshark (see the Software page).',
 @c, 'Perform Network Design and Management'),

('Unit Tutorial: Manage Computerized Database Systems', 'unit-manage-computerized-database-systems',
 'Relational databases, ER modelling, normalisation, SQL commands, joins, security and backups.',
 'OVERVIEW
This unit teaches you to design, build, query and protect a database.

KEY TOPICS
1. Data and information, and what a DBMS does.
2. Relational model: tables, rows, columns, primary keys and foreign keys.
3. Entity relationship modelling: one-to-one, one-to-many, many-to-many.
4. Normalisation: 1NF, 2NF and 3NF to remove repeated data.
5. SQL: CREATE TABLE, ALTER, DROP; INSERT, UPDATE, DELETE; SELECT with WHERE, ORDER BY and GROUP BY.
6. Joins: combine tables, for example SELECT students.name, courses.title FROM students JOIN enrolments ON students.id = enrolments.student_id JOIN courses ON courses.id = enrolments.course_id;
7. Constraints, views and indexes.
8. Users and privileges: give each user only the access they need.
9. Backup and restore, and basic data security.

KEY TERMS
Primary key, foreign key, normalisation, query, join.

PRACTICE TASK
Design tables for students, courses and enrolments. Insert sample data and write a query that lists students with marks above 50.

SELF-CHECK
Why do we use a foreign key?

FREE TOOLS
XAMPP with phpMyAdmin, MySQL Workbench, DBeaver (see the Software page).',
 @c, 'Manage Computerized Database Systems'),

('Unit Tutorial: Develop Website Application', 'unit-develop-website-application',
 'How the web works, HTML, CSS, JavaScript, PHP with MySQL, security basics, testing and deployment.',
 'OVERVIEW
This unit takes you from a static page to a working database-driven website.

KEY TOPICS
1. How the web works: browser, server, HTTP, DNS, hosting and domain names.
2. HTML: headings, links, images, lists, tables and forms.
3. CSS: selectors, box model, colours, Flexbox, Grid and responsive design with media queries.
4. JavaScript: variables, functions, events and changing the page (DOM).
5. PHP: forms with $_POST, sessions, includes and functions.
6. MySQL with PHP using PDO prepared statements; CRUD (create, read, update, delete).
7. Security: validate input, escape output, use password_hash for passwords, use CSRF tokens and prepared statements.
8. Testing in different browsers and on a phone.
9. Version control with Git, then deployment to hosting with SSL.

KEY TERMS
Client, server, responsive, session, prepared statement.

PRACTICE TASK
Build a contact form that validates input and saves messages to a MySQL table, then shows them on a protected admin page.

SELF-CHECK
How do prepared statements help stop SQL injection?

FREE TOOLS
Visual Studio Code, XAMPP, Git, Postman (see the Software page).',
 @c, 'Develop Website Application'),

('Unit Tutorial: Manage ICT Security', 'unit-manage-ict-security',
 'Threats, risk assessment, passwords, backups, encryption, network security and incident response.',
 'OVERVIEW
This unit teaches you to protect information and ICT systems.

KEY TOPICS
1. The CIA triad: confidentiality, integrity and availability.
2. Threats: malware, ransomware, phishing, social engineering, insider misuse, theft and power problems.
3. Risk assessment: list assets, threats and weaknesses, then rate the likelihood and impact.
4. Controls: strong passwords and two-step verification, antivirus, firewalls, updates, least-privilege access.
5. Backups: the 3-2-1 rule (3 copies, 2 types of media, 1 stored off-site).
6. Encryption of laptops, flash drives and communications (HTTPS, VPN).
7. Network security: secure Wi-Fi (WPA2/WPA3), disable unused services, separate guest Wi-Fi.
8. Physical security: locks, access control, CCTV and cable security.
9. Policies and training: acceptable use, password and backup policies.
10. Incident response: identify, contain, remove, recover and learn.
11. Laws: Data Protection Act 2019 and Computer Misuse and Cybercrimes Act 2018 (Kenya).

KEY TERMS
Phishing, ransomware, encryption, firewall, risk.

PRACTICE TASK
Make a security checklist and risk table for a small office with 10 computers.

SELF-CHECK
What is the 3-2-1 backup rule?',
 @c, 'Manage ICT Security'),

('Unit Tutorial: Develop Desktop Application', 'unit-develop-desktop-application',
 'Planning and building a desktop app: GUI design, events, object-oriented programming, databases, testing and packaging.',
 'OVERVIEW
This unit teaches you to build programs that run on a computer, such as a records or point-of-sale system.

KEY TOPICS
1. Desktop, web and mobile applications: when to use each.
2. Choosing a language and IDE, for example Java, C# or Python.
3. GUI design: forms, buttons, text boxes, lists, menus. Keep screens simple and consistent.
4. Event-driven programming: code runs when the user clicks, types or selects.
5. Object-oriented programming: classes, objects, inheritance, encapsulation and polymorphism.
6. File handling and database connection (for example SQLite or MySQL).
7. Input validation and error handling with try/catch.
8. Testing and debugging, including testing with wrong inputs.
9. Packaging an installer, writing a user manual and planning maintenance.

KEY TERMS
GUI, event, class, object, exception.

PRACTICE TASK
Build a student records app that adds, searches and deletes records stored in a database, with input checks and friendly error messages.

SELF-CHECK
What is an event handler?

FREE TOOLS
Visual Studio Community, Eclipse, Thonny, SQLite (see the Software page).',
 @c, 'Develop Desktop Application');
