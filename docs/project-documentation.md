# Project Documentation

## 1. Project title

**PulseFit Gym Management System**

## 2. Project scope

This project delivers a web-based gym management platform for a gym. The scope includes:

- public landing page and member sign-up workflow
- staff login and role-based access control
- member registration and profile management
- trainer profile management
- membership plan creation
- membership assignment and renewal tracking
- class scheduling
- class booking management
- attendance recording and history
- payment recording, invoice tracking, and receipt printing
- settings management
- operational reporting
- technical and project documentation

### Out of scope

- real-time payment gateway integration
- SMS or email notifications
- full member self-service editing after sign-up
- online hosting and production deployment

Defining scope boundaries helps keep the system realistic for a student project while still demonstrating core full-stack skills.

## 3. Project objectives

1. Create a working gym management web application using PHP, HTML5, CSS3, JavaScript, and SQL.
2. Design a normalised relational database that reflects the business case accurately.
3. Show business-rule validation in code, not only in documentation.
4. Produce reporting features that demonstrate more advanced SQL capability.
5. Deliver professional documentation so the system can be explained, demonstrated, and maintained.

## 4. Deliverables

| Deliverable | Description |
| --- | --- |
| Web application | The working PulseFit management system |
| Database SQL file | One SQL file containing schema, constraints, indexes, and sample records |
| Analysis document | Business case analysis and requirements |
| Database design document | Entity design, relationships, and normalisation |
| Product documentation | Architecture and maintenance information |
| User guide | Instructions for installation and usage |
| ER diagram | Draw.io file showing entity relationships |

## 5. Agile approach

The project uses a lightweight agile workflow. Instead of treating the system as one large delivery, it is broken into small increments.

### Iteration sequence

1. **Discovery iteration**
   - analyse the business case
   - identify core entities and workflows

2. **Database iteration**
   - design the schema
   - apply constraints, indexes, and sample data in one SQL file

3. **Core application iteration**
   - build the public landing page and shared layout
   - implement login, members, trainers, and memberships

4. **Operations iteration**
   - add classes, bookings, attendance, and payments
   - enforce business rules and role-based access

5. **Reporting and polish iteration**
   - add analytical SQL reports
   - improve the user interface and user experience
   - finalise documentation

This shows good application of agile thinking because the system grows through value-focused increments.

## 6. Product backlog

| Priority | Backlog item | Outcome |
| --- | --- | --- |
| High | Create public sign-up and staff login | Members can register and staff can access role-based pages |
| High | Create member management | Staff can register and track members |
| High | Create membership plans and assignments | Gym products are reusable and normalised |
| High | Schedule classes | Timetable can be maintained |
| High | Create bookings | Members can reserve class places |
| High | Record attendance | Daily gym and class participation can be tracked |
| High | Record payments | Revenue can be tracked |
| High | Generate printable receipts | Staff can provide transaction proof |
| Medium | Build dashboard | Managers can see quick performance indicators |
| Medium | Build settings page | Gym branding and receipt configuration can be updated |
| Medium | Build reports | Managers can analyse operations |
| Medium | Add project documentation | Submission becomes assessment-ready |
| Low | Add future enhancements list | Provides maintenance direction |

## 7. Milestone plan

| Milestone | Focus | Completion evidence |
| --- | --- | --- |
| M1 | Analysis and modelling | Requirements, entities, and ERD documented |
| M2 | Database implementation | One SQL file creates schema, constraints, indexes, and sample data |
| M3 | Front-end structure | Shared layout, public pages, and responsive interface available |
| M4 | Operational workflows | Members, memberships, classes, bookings, attendance, and payments working |
| M5 | Reporting and access control | Advanced SQL and role-based staff access visible in the system |
| M6 | Final handover | Documentation, setup instructions, and receipt output complete |

## 8. Resources used

- PHP with PDO for application logic and database access
- MySQL / MariaDB for relational data storage
- HTML5 and CSS3 for structure and presentation
- Vanilla JavaScript for interaction and data visualisation
- Draw.io-compatible ERD file for data modelling artefact
- Git and GitHub workflow for version control and collaboration readiness

## 9. Risk management

| Risk | Impact | Mitigation |
| --- | --- | --- |
| Data duplication | Inconsistent records | Use normalised tables and unique constraints |
| Invalid bookings | Overbooked or unauthorised classes | Validate membership status, class date, and capacity before insert |
| Incorrect access level | Staff can access wrong page | Use role checks in shared PHP logic and page-level protection |
| Incomplete documentation | Lower assessment quality | Produce separate analysis, project, product, and user docs |
| Setup complexity | Difficult demonstration | Use one MySQL SQL file and documented XAMPP/phpMyAdmin setup |
| Inconsistent coding style | Reduced cohesion | Use shared layout, common helper functions, and consistent naming |

## 10. Quality strategy

Quality was improved by:

- separating reusable logic into common PHP includes
- using database constraints to reinforce business rules
- applying consistent UI patterns across all pages
- seeding realistic data for demonstration and testing
- adding inline validation and helpful feedback messages
- using local SVG images so the project still looks complete offline
- creating documentation that matches the implemented system

## 11. Group integration strategy

Even if the project is demonstrated by one person, the structure is intentionally group-friendly and cohesive:

- shared naming conventions are used across code and documentation
- all pages follow the same layout and design language
- the database naming matches the application vocabulary
- documentation uses the same system terminology as the interface
- files are organised so another team member could quickly contribute without restructuring the whole project

This makes the final submission read as one integrated product rather than disconnected pieces.

## 12. Definition of done

The project is considered complete when:

- the application runs successfully through PHP
- the database creates itself automatically from one SQL file
- public and staff workflows can both be demonstrated
- each major operational workflow can be demonstrated
- reporting queries return useful output
- documentation explains how the system was analysed, built, and used

## 13. Future improvements

- allow editing and deleting records
- add member self-service dashboards
- send automated renewal reminders
- add data export and printable reports
- integrate charts with a richer front-end dashboard

## 14. Conclusion

The project plan shows clear scope control, agile breakdown, risk management, and cohesive delivery strategy. This supports the coding work and helps the system meet both the technical and documentation expectations of the assessment rubric.
