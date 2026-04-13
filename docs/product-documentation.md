# Product Documentation

## 1. Technical overview

PulseFit Gym Management System is a lightweight PHP web application backed by MySQL/MariaDB. It is intentionally designed without external frameworks so the core web technologies required by the assessment remain visible and easy to explain.

### Technology stack

- **HTML5** for semantic page structure
- **CSS3** for layout, responsiveness, and visual design
- **JavaScript** for interactive navigation, filtering, and charts
- **PHP** for server-side logic, form handling, validation, and SQL execution
- **MySQL / MariaDB** for the relational database

## 2. Application architecture

The project uses a simple modular structure rather than a full MVC framework. This keeps the project readable for students while still showing separation of concerns.

### Core layers

1. **Presentation layer**
   - `home.php`
   - `login.php`
   - `signup.php`
   - operational pages such as `dashboard.php`, `members.php`, and `payments.php`
   - `assets/css/style.css`
   - `assets/js/app.js`

2. **Application logic**
   - `includes/bootstrap.php`
   - `includes/layout.php`

3. **Data layer**
   - `database/schema.sql`

4. **Documentation layer**
   - files in `docs/`

## 3. File structure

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

## 4. Key design decisions

### Why MySQL / MariaDB?

MySQL-compatible SQL was chosen because:

- it aligns well with XAMPP and phpMyAdmin, which are common in student environments
- it still demonstrates real SQL, relational design, and normalisation clearly
- it makes the project easier to show to markers who expect a MySQL-based submission

### Why one SQL file?

The full database is stored in one SQL file: `database/schema.sql`. That file contains database creation, tables, constraints, indexes, and sample data. This keeps the submission easier to assess and easier to import through phpMyAdmin.

### Why separate plans from memberships?

Plans describe reusable products. Memberships describe a specific member holding a specific plan during a specific date range. Separating them avoids redundancy and supports historical records.

### Why use separate PHP pages with shared includes?

For an academic project, separate PHP pages make the system easier to mark and easier to explain because each section has a clear responsibility. Shared includes still keep the code cohesive and reusable without introducing a heavy routing framework.

## 5. Page-by-page breakdown

### Home, sign-up, and login

- public landing page introduces the system and showcases features
- sign-up page creates a member, membership, and first invoice
- login page authenticates staff accounts by role

### Dashboard

- shows high-level KPIs
- renders charts using JavaScript
- lists upcoming classes, overdue invoices, and recent attendance

### Members

- adds new members
- updates members
- searches and filters members
- displays profile images and current membership information through SQL subqueries

### Trainers

- adds trainer records
- displays trainer specialties, profile images, and workload

### Memberships

- creates reusable membership plans
- assigns plans to members
- calculates end dates from plan duration
- displays plan catalogue and membership history

### Classes

- schedules classes with date, time, room, level, and trainer
- shows occupancy using booking counts

### Bookings

- creates member-to-class bookings
- blocks invalid bookings when the class is full
- blocks bookings if the member has no current active membership

### Attendance

- records gym floor visits and class attendance
- links class attendance back to booking status
- keeps attendance history by member and date

### Payments

- records transactions
- tracks payment method, date, due date, invoice number, and status
- supports optional links to membership records
- generates printable receipts for completed payments

### Staff

- creates staff accounts
- stores role-based permissions for admin, manager, and front desk access

### Settings

- updates gym branding, receipt prefix, support details, and dashboard announcement

### Reports

- demonstrates nested SQL queries
- uses `NOT EXISTS`
- uses a common table expression
- visualises plan distribution

## 6. Validation and business rules

Important validation happens in `includes/bootstrap.php`.

Examples:

- email format checking
- unique records enforced by the database
- positive numeric validation
- automatic membership end-date calculation
- future-only class booking rule
- active-membership requirement before booking
- capacity rule before inserting a booking
- role-based access checks before protected actions
- automatic invoice, reference, and receipt code generation

This approach demonstrates that the project handles data quality at both application and database level.

## 7. JavaScript behaviour

The application uses small focused JavaScript functions:

- responsive mobile navigation
- in-browser table filtering
- simple chart rendering from server-generated JSON data

The choice to use vanilla JavaScript makes the code easier to study and defend in an academic setting.

## 8. Maintenance guidance

If the system needs to be extended later, a developer should:

1. update the SQL schema if new entities are required
2. update the sample records in the same SQL file if demonstration content is needed
3. extend helper functions in `bootstrap.php`
4. add or extend individual PHP pages
5. update documentation so design decisions remain consistent

## 9. Suggested future enhancements

- add update and delete actions
- add member self-service access
- add recurring class templates
- add export to CSV or PDF
- add better analytics dashboards

## 10. Conclusion

The product architecture is intentionally simple, readable, and cohesive. This makes the project suitable for teaching, assessment, and future extension while still demonstrating competent full-stack web development skills with a MySQL-backed implementation that fits XAMPP well.
