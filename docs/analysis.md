# Business Case Analysis

## 1. Problem statement

Small and medium-sized gyms often manage memberships, trainers, classes, and payments using a mix of spreadsheets, paper forms, and messaging apps. This creates duplicated records, missed renewals, overbooked classes, and inconsistent reporting. PulseFit Gym Management System addresses that problem by centralising operational data into one web-based application backed by a structured relational database.

## 2. Project aim

The aim of this project is to design and develop a web application that helps a gym:

- register and manage members
- create public sign-up workflows for new members
- define membership plans with different prices and durations
- assign memberships to members and monitor renewals
- schedule trainers and classes
- manage class bookings
- record attendance for both gym check-ins and classes
- record payments, invoices, due dates, and printable receipts
- manage staff accounts with different access levels
- produce management reports and dashboard analytics

The solution demonstrates HTML5, CSS3, JavaScript, PHP, data modelling, normalisation, and SQL in one integrated system.

## 3. Stakeholders

| Stakeholder | Interest in the system | Key needs |
| --- | --- | --- |
| Gym owner / manager | Oversees the business | Revenue visibility, renewals, operational reporting |
| Front desk staff | Daily data entry | Fast member lookup, accurate bookings, simple forms |
| Trainers | Deliver classes and coaching | Clear schedule, accurate participant lists |
| Members | Receive the service | Reliable bookings, accurate membership status, smooth sign-up |
| Future developers | Maintain and extend the system | Clean structure, readable code, strong documentation |

## 4. Functional requirements

1. The system must allow staff to create and store member records.
2. The system must allow staff to create trainer profiles.
3. The system must support multiple membership plans with different durations and prices.
4. The system must assign a membership plan to a member and calculate the end date automatically.
5. The system must allow staff to schedule gym classes with trainer, room, time, level, and capacity.
6. The system must allow members to be booked into classes.
7. The system must prevent duplicate bookings for the same member and class.
8. The system must stop bookings when class capacity has been reached.
9. The system must only allow bookings for members with an active membership.
10. The system must allow staff to record payments with a method, date, due date, status, invoice number, and receipt number.
11. The system must allow staff to record daily attendance for both class participation and gym check-ins.
12. The system must provide role-based staff accounts such as Admin, Manager, and Front Desk.
13. The system must provide settings for gym branding and receipt details.
14. The system must provide reports that summarise performance and support decision making.

## 5. Non-functional requirements

- **Usability:** Staff should be able to use the interface with minimal training and members should be able to complete sign-up easily.
- **Maintainability:** The codebase should be structured and documented for future updates.
- **Reliability:** Database rules should reduce invalid or duplicated data.
- **Performance:** The app should load quickly without external dependencies.
- **Portability:** The project should run on a standard PHP installation using MySQL or MariaDB, such as XAMPP.

## 6. Business rules

The following rules were derived from the problem domain:

- Every member must have one unique email address.
- Every trainer must have one unique email address.
- Every staff account must have one unique email address.
- Every membership must belong to exactly one member and one plan.
- Every class must be assigned to one trainer.
- A booking must link one member to one class.
- A member cannot book the same class twice.
- A booking should only be created when the member has a currently valid membership.
- A class cannot be booked beyond its capacity.
- Payment records should retain a unique reference code.
- Receipt numbers and invoice numbers should be unique.
- Only authorised staff roles should be able to create trainers, classes, staff accounts, and system settings.

## 7. Entity identification

The main entities identified from the business case are:

- **Members** - people who join the gym
- **Trainers** - staff who run classes and provide coaching
- **Membership plans** - reusable products such as Starter or Premium
- **Memberships** - the actual plan assigned to a member for a date range
- **Class sessions** - scheduled classes at a particular date and time
- **Bookings** - the attendance reservation connecting a member to a class
- **Attendance records** - daily check-ins and class participation history
- **Payments** - financial transactions recorded against members and optionally memberships
- **Staff accounts** - administrator, manager, and front desk access accounts
- **System settings** - gym identity details used across receipts and the dashboard

This separation avoids storing repeated plan details directly inside member records and supports normalisation.

## 8. Analysis of processing needs

The gym requires both operational processing and analytical processing.

### Operational processing

- register new members quickly at the front desk
- allow public sign-up for a new member before their first visit
- book members into scheduled classes
- create or update gym products such as membership plans
- record payments at the point of sale
- print a receipt or show an invoice during payment follow-up
- record who attended classes and who checked in to the gym floor

### Analytical processing

- identify members whose plans are close to expiry
- identify the most profitable members
- view class utilisation trends
- identify members who are not engaging with classes
- identify overdue invoices that require follow-up

## 9. Methodology used

The project follows a lightweight agile methodology:

1. analyse the gym business case
2. identify entities, attributes, and business rules
3. design a normalised relational schema
4. build a minimum viable system with core CRUD workflows
5. add business-rule validation
6. add management reports and polished user experience
7. document the solution for technical and non-technical readers

This iterative approach suits a student project because it shows traceability from analysis to design to implementation.

## 10. Assumptions

- The project includes a limited public sign-up page but the full operational system is still staff-controlled.
- Authentication and role-based permissions are included to make the system more realistic and professional.
- MySQL or MariaDB is appropriate for the project because it matches common classroom tools such as XAMPP and phpMyAdmin while still demonstrating relational design and SQL.
- Payment data represents recording of transactions, not live integration with a payment gateway.

## 11. Success criteria

The project is considered successful when:

- all core gym operations can be demonstrated in the web interface
- database relationships reflect the business case correctly
- SQL queries support meaningful reports
- documentation explains both the project process and the technical solution
- the full submission reads as one cohesive product

## 12. Conclusion

The analysis shows that a gym management system is a strong fit for a relational web application because the business depends on related operational data: people, plans, schedules, bookings, and payments. The final solution was therefore designed around a normalised database and a PHP-based web interface that demonstrates both functional requirements and discipline-specific technical skills.
