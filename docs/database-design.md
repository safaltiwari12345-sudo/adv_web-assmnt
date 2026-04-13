# Database Design and Normalisation

## 1. Overview

The PulseFit database was designed to support real gym operations while avoiding duplication and preserving data quality. The system uses MySQL/MariaDB and is fully defined in one SQL file only:

- `database/schema.sql`

That single script contains:

- table creation
- primary keys and foreign keys
- check constraints
- indexes
- seeded demonstration data
- default staff accounts

The ERD source file is stored in:

- `docs/gym-management-erd.drawio`

## 2. Main entities

### System settings

Stores gym-level configuration used by the application and printable receipts.

- `settings_id` (PK)
- `gym_name`
- `support_email`
- `support_phone`
- `address`
- `receipt_prefix`
- `announcement`
- `currency_symbol`

### Staff accounts

Stores internal users who log in to the management system.

- `staff_id` (PK)
- `full_name`
- `email`
- `phone`
- `role`
- `password_hash`
- `is_active`
- `created_at`
- `last_login_at`

### Members

Stores core member profile information.

- `member_id` (PK)
- `first_name`
- `last_name`
- `email`
- `phone`
- `gender`
- `date_of_birth`
- `emergency_contact`
- `profile_image`
- `join_date`
- `status`
- `notes`

### Trainers

Stores trainer details used in class scheduling.

- `trainer_id` (PK)
- `full_name`
- `specialty`
- `email`
- `phone`
- `profile_image`
- `status`

### Membership plans

Stores reusable products such as monthly, quarterly, and annual packages.

- `plan_id` (PK)
- `plan_name`
- `duration_weeks`
- `price`
- `access_level`
- `perks`
- `description`

### Memberships

Stores a dated assignment of a plan to a member.

- `membership_id` (PK)
- `member_id` (FK)
- `plan_id` (FK)
- `start_date`
- `end_date`
- `status`

### Class sessions

Stores the weekly timetable.

- `class_id` (PK)
- `title`
- `class_date`
- `start_time`
- `duration_minutes`
- `room_name`
- `capacity`
- `level`
- `trainer_id` (FK)
- `image_url`
- `description`

### Bookings

Represents the many-to-many relationship between members and class sessions.

- `booking_id` (PK)
- `member_id` (FK)
- `class_id` (FK)
- `booking_date`
- `attendance_status`
- `notes`

### Attendance records

Stores both gym check-ins and class attendance history.

- `attendance_id` (PK)
- `member_id` (FK)
- `class_id` (FK, optional)
- `attendance_date`
- `attendance_type`
- `status`
- `recorded_by` (FK to staff account)
- `notes`

### Payments

Stores financial transactions, invoice details, receipt numbers, and due dates.

- `payment_id` (PK)
- `member_id` (FK)
- `membership_id` (FK, optional)
- `amount`
- `payment_method`
- `payment_date`
- `due_date`
- `reference_code`
- `status`
- `receipt_number`
- `invoice_number`
- `notes`

## 3. Relationship summary

| Relationship | Cardinality | Reason |
| --- | --- | --- |
| Member to Membership | One-to-many | A member may hold multiple plans over time |
| Membership plan to Membership | One-to-many | One plan can be assigned to many members |
| Trainer to Class session | One-to-many | A trainer can run many classes |
| Member to Booking | One-to-many | A member can reserve many classes |
| Class session to Booking | One-to-many | A class can have many bookings |
| Member to Attendance record | One-to-many | A member can have many attendance entries |
| Staff account to Attendance record | One-to-many | One staff member may record many attendance entries |
| Member to Payment | One-to-many | A member may make many payments |
| Membership to Payment | One-to-many or optional | Some payments are directly linked to a membership |

## 4. Normalisation

### First Normal Form (1NF)

The schema satisfies 1NF because:

- every table has a primary key
- every column holds atomic data
- there are no repeating groups in a single row

### Second Normal Form (2NF)

The schema satisfies 2NF because:

- tables use surrogate primary keys
- non-key attributes depend on the whole key

Example: `attendance_status` belongs to a booking record, not just the member or class separately.

### Third Normal Form (3NF)

The schema satisfies 3NF because:

- non-key fields depend only on the key
- transitive dependencies have been separated into their own entities

Examples:

- plan price and plan perks are stored in `membership_plans`, not repeated in `members`
- trainer specialty is stored in `trainers`, not inside `class_sessions`
- receipt numbering and invoice metadata are stored in `payments`, not in `memberships`
- system-wide branding is stored in `system_settings`, not duplicated across receipts or staff records

This structure reduces update anomalies and keeps the data model scalable.

## 5. Integrity controls

The database uses multiple controls to protect data quality:

- unique constraints on member email, trainer email, staff email, plan name, payment reference, invoice number, and receipt number
- foreign keys on linking tables
- check constraints for roles, statuses, payment methods, levels, attendance types, and attendance status values
- unique `(member_id, class_id)` booking pair to prevent duplicate bookings
- membership date check so `end_date` cannot be earlier than `start_date`
- numeric checks for price, amount, capacity, and duration

## 6. Indexing decisions

Indexes were added to support realistic application queries:

- member status searches
- staff role lookups
- membership lookups by member and status
- class schedule lookups by date and time
- booking lookups by class
- payment lookups by status, due date, and member/date
- attendance history lookups by member and date

These choices support dashboard metrics, overdue-payment checks, member searches, and timetable views.

## 7. SQL techniques demonstrated

The project intentionally goes beyond simple CRUD.

### Joins

Used throughout the application to combine members, staff, plans, memberships, classes, bookings, attendance, and payments.

### Aggregate functions

Examples include:

- `COUNT(*)` for dashboard totals
- `SUM(amount)` for revenue
- `AVG(occupancy_rate)` in reports

### Nested subqueries

Used to rank top-spending members.

### `NOT EXISTS`

Used to find members with no bookings.

### Common table expression (CTE)

Used to calculate class occupancy and compare each class against the average utilisation level.

## 8. Example advanced queries

### Top spending members

```sql
SELECT *
FROM (
    SELECT m.member_id,
           CONCAT(m.first_name, ' ', m.last_name) AS member_name,
           (
               SELECT COALESCE(SUM(p.amount), 0)
               FROM payments p
               WHERE p.member_id = m.member_id
                 AND p.status = 'Completed'
           ) AS total_spent
    FROM members m
) ranked_members
ORDER BY total_spent DESC, member_name ASC
LIMIT 5;
```

### Members without bookings

```sql
SELECT m.member_id,
       CONCAT(m.first_name, ' ', m.last_name) AS member_name,
       m.status
FROM members m
WHERE NOT EXISTS (
    SELECT 1
    FROM bookings b
    WHERE b.member_id = m.member_id
);
```

### Above-average class utilisation

```sql
WITH class_utilisation AS (
    SELECT cs.class_id,
           cs.title,
           cs.capacity,
           COUNT(b.booking_id) AS booked_places,
           ROUND(COUNT(b.booking_id) * 100.0 / cs.capacity, 1) AS occupancy_rate
    FROM class_sessions cs
    LEFT JOIN bookings b ON b.class_id = cs.class_id
    GROUP BY cs.class_id
)
SELECT *
FROM class_utilisation
WHERE occupancy_rate > (
    SELECT AVG(occupancy_rate)
    FROM class_utilisation
);
```

## 9. Conclusion

The final database design supports the full PulseFit application: public sign-up, staff login, memberships, bookings, attendance, receipts, settings, and reporting. It demonstrates correct entity identification, strong normalisation, integrity constraints, and advanced SQL suitable for a high-mark ICT313 project submission.
