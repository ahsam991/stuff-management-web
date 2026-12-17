# Staff & Workforce Management System

A sellable, self-hosted staff and workforce management system for businesses that need to organise employees, attendance, shifts, leave, payroll records, recruitment and documents in one place.

Built as a **PHP 8+ custom MVC** web application for **MySQL / MariaDB** on standard shared hosting such as **Hostinger**. No Composer and no Node.js are required to install or run it.

> This is a generic commercial product. It is not branded for any single restaurant or business. The buyer can set their own organisation name, logo and colours using the white-label settings (see `ADMIN-GUIDE.md`).

---

## What it does

- **Multi-company structure** — one installation can hold an organisation with multiple companies, and each company can have multiple branches / locations.
- **Employees** — employee records, departments, job titles, employment details and status.
- **Attendance** — clock-in / clock-out records and attendance review.
- **Shifts / rota** — create and assign shifts, view who is working when.
- **Leave** — leave requests, approval / rejection and leave balances where configured.
- **Payroll records** — pay periods, hours, rates and payslip-style records. See the important payroll warning in `ADMIN-GUIDE.md`: this is **not** a statutory HMRC PAYE / National Insurance payroll system.
- **Recruitment** — vacancies / applicants and a public apply / invite flow where enabled.
- **Documents** — employee documents stored in private storage, not in a public web folder.
- **Reports & CSV export** — operational reports with CSV download for use in a spreadsheet.
- **Roles & permissions** — super admin, company admin, manager and employee access levels.
- **White-label settings** — organisation name, logo and basic branding.

For a one-page buyer summary, see `SALES-FEATURE-SHEET.md`.

---

## Requirements

| Item | Requirement |
|---|---|
| PHP | PHP 8.0 or higher |
| Database | MySQL or MariaDB |
| Hosting | Shared hosting with PHP + MySQL, e.g. Hostinger (hPanel) |
| Web server | Apache / LiteSpeed with `.htaccess` support (as provided on Hostinger) |
| Composer | **Not required** |
| Node.js | **Not required** |
| HTTPS | Strongly recommended — enable the free SSL certificate in hPanel |

Recommended PHP extensions (normally already enabled on Hostinger): `pdo_mysql`, `mbstring`, `json`, `fileinfo`, `openssl`. If the installer reports a missing extension, enable it in hPanel → PHP Configuration, or ask your host.

---

## Quick start

1. Create a MySQL database and database user in hPanel.
2. Upload and extract the product ZIP into `public_html` (or a subdomain folder).
3. Edit only the database lines in `.env` (`DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`, plus `APP_URL` and `APP_NAME`).
4. Open `https://your-domain.example/install` in your browser and follow the installer. It creates the tables, your organisation and the first super admin account.
5. Log in, complete the forced admin password change, and confirm the installer is locked.
6. Enable HTTPS, set up backups, then add your companies, branches and employees.

Full step-by-step instructions: **`DEPLOY-HOSTINGER.md`**
Day-to-day use for admins and managers: **`ADMIN-GUIDE.md`**
Licence terms placeholder for the product owner to complete: **`LICENSE-NOTE.md`**

Replace `your-domain.example` with your own domain everywhere. No live demo URL is provided in this documentation.

---

## Configuration (`.env`)

The application reads its settings from a single `.env` file in the project root. The file supplied in the ZIP contains placeholders only:

```env
APP_NAME="Staff & Workforce Management System"
APP_URL=https://your-domain.example

DB_HOST=localhost
DB_NAME=your_database_name
DB_USER=your_database_user
DB_PASS=your_database_password
```

- Edit **only** these lines unless the deploy guide tells you otherwise.
- Never share your real `.env` file, database password or admin password with anyone, and never post them in chat, email or screenshots.
- Keep `.env` out of any public download or backup you share. The supplied `.htaccess` blocks direct web access to dotfiles such as `.env`, but you should still treat the file as private.

---

## Demo data

The installer may offer optional demo / seed data so you can explore the screens before entering real employees.

- Demo data is optional — you can skip it for a clean production install.
- If you install demo data, remove it before going live with real staff (see `DEPLOY-HOSTINGER.md` and `ADMIN-GUIDE.md`).
- Never leave demo accounts active on a live site. Change or delete every demo login.

---

## Project layout (overview)

The exact file list ships inside the product ZIP. In general terms the custom MVC structure separates:

- **Controllers** — handle requests and permissions.
- **Models** — database access for employees, attendance, shifts, leave, payroll, recruitment and documents.
- **Views** — admin dashboard and staff-facing pages (responsive, usable on a phone browser).
- **Private storage** — uploaded documents are kept outside the public web root / behind access checks, so a document is only served to a logged-in user who is allowed to see it.

No build step is needed: upload the files, configure `.env`, run `/install`.

---

## Security basics for the buyer

- Use HTTPS for the whole site.
- Use a strong, unique super admin password and complete the forced password change after install.
- Confirm `/install` is locked after installation and cannot be run again.
- Give each person their own login; do not share admin accounts.
- Only give admin / manager roles to people who need them.
- Back up both the database and uploaded documents regularly, and test that a backup can be restored.
- Keep PHP updated on your hosting account (hPanel → PHP Configuration) within the supported PHP 8+ range.

---

## Support & licence

Support arrangements, update policy and licence terms are set by the product owner. See `LICENSE-NOTE.md` — that file is a placeholder for the owner to complete before sale and is not legal advice.

## Documentation in this package

| File | Audience | Purpose |
|---|---|---|
| `README.md` | Buyer / installer | Product overview and requirements (this file) |
| `DEPLOY-HOSTINGER.md` | Buyer / installer | Step-by-step Hostinger (hPanel) installation |
| `ADMIN-GUIDE.md` | Super admin / company admin / manager | Roles, setup and day-to-day administration |
| `SALES-FEATURE-SHEET.md` | Prospective buyer | One-page feature list |
| `LICENSE-NOTE.md` | Product owner | Licence terms placeholder to complete before sale |

## v1.1 exact notes

- Demo data (only if ticked in `/install`): Demo Company A + Demo Company B, logins `manager@demo.example`, `manager-b@demo.example`, `employee@demo.example`, password `DemoPass123!` with forced password change. Remove via **Branding & Settings → Remove demo data** before going live.
- Payroll: generates draft payroll/payslips from approved attendance hours × salary/overtime rates; bonus, commission, holiday pay, tax, NI and deductions are manual fields. **Not a statutory HMRC PAYE/NI/pension engine; no RTI submission.**
- Email password reset: set `MAIL_ENABLED=1` and `MAIL_FROM` in `.env` to use PHP `mail()`; otherwise reset links are written to private `storage/logs/password-reset.log` and admins can generate a one-time reset link from a user's page. SMS/WhatsApp notifications are not included in v1.1 (in-app notifications are).
- Private documents are stored in `storage/documents/` (outside `public/`) and served only through an authorised download controller.

## What's new in v1.1.0

- **Geofenced clock in/out (per branch):** set each branch's address, latitude, longitude, radius (default 120 m, 25–1000 m) and turn the geofence on in **Branches → Edit**. Staff tap **Check my location** on their dashboard, see their distance and Inside/Outside, and the server blocks clock in/out outside the radius (distance is recorded). **GPS requires HTTPS** on Hostinger — enable the free SSL certificate. Demo Company A's branch is preset to **21 Frith Street, London W1D 4RN (51.51354, -0.13114), 120 m, geofence on** so you can demo it; every buyer sets their own branch locations.
- **Breaks need manager approval:** employee taps **Request Break** → manager approves/rejects from the dashboard live board, Break Requests list, or notification → only then can the employee start the break. Break time counts from the actual start and is deducted from worked time.
- **Manager break code alternative:** manager sets a 4–8 digit code per branch (**Branches → open branch → Manager break code**; stored hashed, never shown). Employee enters the code to start a break immediately; wrong codes are audit-logged and lock after 5 failed attempts for 10 minutes. **Demo code for Demo Company A branch: `2468`** — change or disable it before any live use.
- **Clear attendance card:** status, live timer, today's shift, clock in/out times with distance, worked/break totals, big buttons. Managers get a **live board**: who's working, who's on break, pending break requests, clock-in distances.
- Design polish: correct page titles, human-readable labels, collapsed mobile filters, readable scrolling tables, mobile menu close button, tighter employee menu (no payroll admin), globally unique payslip numbers.
- **Upgrading from v1.0.0:** back up, run `database/upgrade-1.0.0-to-1.1.0.sql` in phpMyAdmin, then upload v1.1.0 files over the old ones keeping your `.env`.
