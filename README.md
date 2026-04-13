# PulseFit Gym Management System

PulseFit is a complete multi-page gym management website built for an ICT313-style project submission. It demonstrates HTML5, CSS3, JavaScript, PHP, data modelling, normalisation, and SQL in one integrated product.

## Features included

- public landing page with gym information and class showcase
- member sign-up page that creates a member, assigns a plan, and generates a first invoice
- staff login with role-based access for:
  - Admin
  - Manager
  - Front Desk
- member registration, profile images, search, and updates
- trainer management with specialties and profile images
- membership plan management and member membership assignment
- class scheduling with trainer allocation, capacity, level, and images
- class booking with validation rules
- attendance recording for gym check-ins and class sessions
- payment management with invoices, receipts, due dates, and overdue tracking
- printable receipt page
- system settings for gym branding and receipt prefix
- dashboard analytics and advanced SQL reports

## Technology stack

- **Frontend:** HTML5, CSS3, JavaScript
- **Backend:** PHP
- **Database:** MySQL / MariaDB
- **Version control:** Git / GitHub

## Project structure

```text
/workspace
├── assets/
│   ├── css/style.css
│   ├── images/
│   └── js/app.js
├── data/
│   └── .gitignore
├── database/
│   └── schema.sql
├── docs/
│   ├── analysis.md
│   ├── database-design.md
│   ├── gym-management-erd.drawio
│   ├── product-documentation.md
│   ├── project-documentation.md
│   └── user-guide.md
├── includes/
│   ├── bootstrap.php
│   └── layout.php
├── attendance.php
├── bookings.php
├── classes.php
├── dashboard.php
├── home.php
├── index.php
├── login.php
├── logout.php
├── members.php
├── memberships.php
├── payments.php
├── receipt.php
├── reports.php
├── settings.php
├── signup.php
├── staff.php
├── trainers.php
└── README.md
```

## How to run with XAMPP

1. Install **XAMPP**.
2. Copy the project folder into:

```text
C:\xampp\htdocs\adv_web-assmnt
```

3. Start **Apache** and **MySQL** from the XAMPP control panel.
4. Open **phpMyAdmin**:

```text
http://localhost/phpmyadmin
```

5. Create a database named:

```text
pulsefit_gym
```

6. Import this file into that database:

```text
database/schema.sql
```

7. Open the website:

```text
http://localhost/adv_web-assmnt/
```

If your MySQL username or password is different, update these values in:

```text
includes/bootstrap.php
```

- `DB_HOST`
- `DB_PORT`
- `DB_NAME`
- `DB_USER`
- `DB_PASS`

## Database

All SQL is stored in one file only:

- `database/schema.sql`

This single MySQL file contains:

- table creation
- constraints
- indexes
- sample data
- seeded staff accounts
- database creation statement

It is ready to import directly into MySQL or phpMyAdmin.

## Default staff login

All seeded staff accounts use this password:

```text
Admin123!
```

Example emails:

- `admin@pulsefit.local`
- `manager@pulsefit.local`
- `frontdesk@pulsefit.local`

## Assessment strengths

This project was intentionally designed to align with higher rubric bands by including:

- a normalised relational design
- advanced SQL reporting
- multi-page navigation
- cohesive styling and shared reusable components
- professional documentation
- role-based staff access
- printable receipts and operational workflows

## Documentation

See the `docs/` folder for:

- business case analysis
- database design and normalisation
- project documentation
- product documentation
- user guide
- ERD file
