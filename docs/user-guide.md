# User Guide

## 1. Purpose

This guide explains how to run and demonstrate the PulseFit Gym Management System. It is written for beginner users, markers, or team members who need clear step-by-step instructions.

## 2. What you need

Before starting, make sure you have:

- XAMPP installed on your computer
- a web browser such as Chrome, Edge, or Firefox
- the project files downloaded or cloned

## 3. How to run the system

### XAMPP method

1. Copy the project folder into:

```text
C:\xampp\htdocs\adv_web-assmnt
```

2. Open the **XAMPP Control Panel**.
3. Start **Apache** and **MySQL**.
4. Open **phpMyAdmin**:

```text
http://localhost/phpmyadmin
```

5. Create a database named:

```text
pulsefit_gym
```

6. Import:

```text
database/schema.sql
```

7. Open the website:

```text
http://localhost/adv_web-assmnt/
```

### What happens on first run?

If you imported `database/schema.sql` into MySQL/phpMyAdmin, all tables and sample data will already be ready. The application will then use the configured MySQL connection in `includes/bootstrap.php`.

## 4. Default staff login

Use one of the seeded staff accounts on the **Staff Login** page.

Default password for all seeded staff users:

```text
Admin123!
```

Example staff emails:

- `admin@pulsefit.local`
- `manager@pulsefit.local`
- `frontdesk@pulsefit.local`

## 5. Main navigation

### Public pages

- **Home** - landing page with feature overview, plans, and class showcase
- **Create Account** - member sign-up form that also generates an invoice
- **Staff Login** - secure access for staff

### Staff pages

- **Dashboard** - summary information, charts, overdue invoices, and attendance overview
- **Members** - add, search, and update member profiles
- **Memberships** - create plans and assign memberships
- **Trainers** - manage trainer records
- **Classes** - publish the weekly class schedule
- **Bookings** - reserve members into classes
- **Attendance** - record gym check-ins and class participation
- **Payments** - record invoices, payments, and receipts
- **Reports** - management analytics with advanced SQL queries
- **Staff** - create staff accounts and assign access roles
- **Settings** - update gym branding, receipt prefix, and announcement banner

## 6. Common tasks

### Create a member from the public website

1. Open **Create Account**.
2. Fill in the member details.
3. Choose a membership plan.
4. Set the preferred start date.
5. Click **Create member account**.

Result:

- a member profile is created
- a membership is assigned
- a pending invoice is generated automatically

### Add a new member as staff

1. Sign in as staff.
2. Open **Members**.
3. Complete the form on the left.
4. Click **Add member**.
5. Confirm the new member appears in the table.

### Edit member details

1. Go to **Members**.
2. Click **Edit** beside the selected member.
3. Change contact information, image path, or status.
4. Click **Save changes**.

### Create a membership plan

1. Open **Memberships**.
2. Complete the **Create plan** form.
3. Enter the plan name, duration, price, access level, perks, and description.
4. Click **Create plan**.

### Assign a plan to a member

1. Stay on the **Memberships** page.
2. Use the **Assign membership** form.
3. Select a member and a plan.
4. Choose the start date and status.
5. Click **Assign membership**.

The system calculates the end date automatically.

### Add a trainer

1. Open **Trainers**.
2. Fill in the trainer form.
3. Add an optional image path.
4. Click **Add trainer**.

### Schedule a class

1. Open **Classes**.
2. Enter the class title, date, time, duration, room, capacity, level, and trainer.
3. Add an optional image path and description.
4. Click **Schedule class**.

### Create a booking

1. Open **Bookings**.
2. Select a member with an active membership.
3. Select a future class.
4. Add optional notes.
5. Click **Create booking**.

The system will stop the booking if:

- the class is full
- the member already booked the class
- the member does not have an active membership
- the class is already in the past

### Record attendance

1. Open **Attendance**.
2. Select a member.
3. Optionally select a class.
4. Set the attendance date, type, and status.
5. Add notes if needed.
6. Click **Record attendance**.

### Record a payment

1. Open **Payments**.
2. Choose the member.
3. Optionally link the payment to a membership.
4. Enter the amount, method, payment date, due date, and status.
5. Leave reference, invoice, or receipt fields blank if you want the system to generate them automatically.
6. Click **Record payment**.

### Print a receipt

1. Open **Payments**.
2. Find a completed payment with a receipt number.
3. Click **Open receipt**.
4. On the receipt page, click **Print receipt**.

## 7. Roles and access

### Admin

- full access to all pages
- can create staff accounts
- can change settings

### Manager

- can manage trainers, memberships, classes, payments, reports, and members
- cannot open admin-only staff and settings pages

### Front Desk

- can manage members, bookings, attendance, payments, and view the dashboard
- can view classes but cannot publish new classes

## 8. Search and filters

Several pages include:

- search fields
- in-browser instant filters
- status badges
- sorted tables

These tools make it easier to find records quickly during daily operations.

## 9. Reports explained

The **Reports** page includes:

- top spending members
- members without bookings
- classes above average utilisation
- memberships ending soon
- plan distribution charts

These reports support better retention, pricing, scheduling, and financial decisions.

## 10. Troubleshooting

### The page does not open

- make sure Apache is running in XAMPP
- check that you opened `http://localhost/adv_web-assmnt/`

### The database is not created

- make sure MySQL is running in XAMPP
- make sure the database `pulsefit_gym` exists
- make sure you imported `database/schema.sql`
- if your MySQL username/password is different, update `DB_USER` and `DB_PASS` in `includes/bootstrap.php`

### A booking cannot be added

Possible reasons:

- the member does not have an active membership
- the class is already full
- the booking already exists
- the class time has already passed

### A login fails

- check the staff email address
- confirm the password is `Admin123!` for seeded accounts
- make sure the account role is active

### A form shows a validation message

Read the message shown at the top of the page. The application uses these messages to explain what needs to be fixed.

## 11. Suggested demonstration flow for assessment

If you need to present the project:

1. open **Home** and explain the business need
2. show **Create Account** to demonstrate public member registration
3. open **Staff Login** and sign in as admin
4. show the **Dashboard** analytics
5. add or edit a member on **Members**
6. assign a plan on **Memberships**
7. show timetable publishing on **Classes**
8. create a booking on **Bookings**
9. record attendance on **Attendance**
10. record a payment and open a receipt on **Payments**
11. finish with **Reports**, **Staff**, and **Settings**

## 12. Final note

This project was built to be easy to run, demonstrate, and explain. For technical details, see `docs/product-documentation.md`.
