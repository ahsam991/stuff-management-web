# Staff & Workforce Management System — Feature Sheet

**One system for your whole workforce.** Employees, attendance, shifts, leave, payroll records, recruitment and documents — self-hosted on your own hosting, under your own brand.

A PHP 8+ custom MVC web application for MySQL / MariaDB. Installs on standard shared hosting such as Hostinger with a guided web installer. No Composer. No Node.js. Full source code included.

---

## Built for growing businesses

- **Multi-company** — run several companies from one installation
- **Multi-branch** — each company can have multiple locations / branches
- **Role-based access** — super admin, company admin, manager and employee logins, so people only see what they should
- **White-label** — your organisation name, logo and brand colours on the login page and dashboard
- **Responsive** — admin dashboard and staff pages work in a phone browser, no app install needed

## People management

- Employee records with department, job title, branch and employment details
- Individual staff logins linked to each employee record
- Private document storage for contracts, ID and certificates — never in a public folder
- Leavers marked inactive with logins disabled, history kept for reports

## Attendance & shifts

- Staff clock in / clock out from their own login
- Manager review of late arrivals, missed clock-outs and absences
- Shift planning / rota by branch, published for staff to view
- See who is working, where, and whether cover is complete

## Leave

- Staff request leave online; managers approve or reject
- Leave types and balances where configured
- Sickness and absence recorded against the employee

## Payroll records

- Pay periods with hours, rates, overtime and totals per employee
- Clear **Paid / Unpaid** tracking — always know who is still owed
- CSV export for your accountant or payroll provider

*Payroll records are for internal tracking. This is not statutory HMRC PAYE / National Insurance payroll software — see the admin guide for details.*

## Recruitment

- Vacancies and applicant tracking per company / branch
- Public apply / invite link where enabled, so applications land in the system
- Move successful applicants into employee records

## Reports

- Attendance, hours, overtime, leave, headcount and payroll reports
- Filter by company, branch and date range
- One-click **CSV export** for spreadsheets and accountants

## Easy to own

- **Guided installer** at `/install` — creates tables, organisation and super admin
- **Simple configuration** — one `.env` file; edit only the database lines
- **Installer locks itself** after setup; forced admin password change on first login
- **Optional demo data** to explore first, removable before going live
- **Your data, your hosting** — runs on your Hostinger account, backed up by you
- **Full source code** — PHP 8+ custom MVC, MySQL / MariaDB, no build step

## Requirements

PHP 8.0+ · MySQL / MariaDB · Shared hosting with `.htaccess` support (e.g. Hostinger) · HTTPS recommended

---

*Pricing, licence terms and support arrangements are provided by the seller at purchase. See `LICENSE-NOTE.md`.*

## New in v1.1.0

- **Geofenced clock in/out** — staff can only clock in/out within a set distance of their branch (e.g. 120 m), with live distance check on their phone and distances recorded for managers
- **Manager-approved breaks** — break starts only after manager approval, or instantly with a manager code; managers see a live board of who's in, who's on break, and pending requests
- Clear mobile attendance card with live timer, today's shift and worked/break totals
