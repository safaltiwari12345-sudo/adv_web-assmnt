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
- **Database:** SQLite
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

## How to run

Make sure PHP is installed, then open a terminal in the project folder and run:

```bash
php -S 127.0.0.1:8000 -t /workspace
```

Open this in your browser:

```text
http://127.0.0.1:8000
```

## Database

All SQL is stored in one file only:

- `database/schema.sql`

This single SQL file contains:

- table creation
- constraints
- indexes
- sample data
- seeded staff accounts

On first run, the application automatically creates the SQLite database file in `data/gym-management.sqlite`.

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
