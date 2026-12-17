# Deploy on Hostinger — Step by Step

Install the Staff & Workforce Management System on Hostinger shared hosting using hPanel. No Composer, no Node.js, no command line needed.

**You will need:**

- A Hostinger hosting plan with PHP 8+ and MySQL / MariaDB.
- A domain or subdomain pointed at that hosting account.
- The product ZIP file supplied by the seller.
- About 15–30 minutes.

Replace `your-domain.example` below with your own domain. Do not use anyone else's domain, database name or password.

> **Keep secrets private.** Never send your database password, `.env` file or admin password to anyone, and never post them in chat or screenshots. You will type the database password in two places only: hPanel (when you create the database user) and your own `.env` file in File Manager.

---

## Step 1 — Choose where the system will live

Decide one of these before you upload:

- **Main domain:** `https://your-domain.example/` — files go in `public_html`.
- **Subdomain (recommended if your main website already exists):** e.g. `https://staff.your-domain.example/` — files go in that subdomain's folder.

To create a subdomain: hPanel → **Domains → Subdomains** → enter the subdomain name (e.g. `staff`) → **Create**. Hostinger creates a folder for it (shown on that screen — note the exact folder name, as you will upload there in Step 3).

Wait a few minutes for a new subdomain to become active before installing.

## Step 2 — Create the database and database user

1. In hPanel, go to **Databases → Management** (MySQL Databases).
2. Under **Create a New MySQL Database**, enter:
   - **Database name** — a short name, e.g. `staff_system`. Hostinger adds a prefix; the full name will look like `u123456789_staff_system`. **Copy the full name exactly.**
   - **Username** — e.g. `staff_user`. Hostinger adds the same prefix; copy the full username exactly.
   - **Password** — generate a strong password and store it in your password manager. You will paste it into `.env` in Step 4.
3. Click **Create**.
4. Confirm the new database user is assigned to the new database with full privileges (Hostinger normally does this automatically when you create them together; if asked, grant **All Privileges**).
5. Note the database host. On Hostinger shared hosting this is normally `localhost`. If hPanel shows a different host for your account, use the value hPanel shows.

You now have four values for Step 4: `DB_HOST`, `DB_NAME` (full, with prefix), `DB_USER` (full, with prefix), `DB_PASS`.

## Step 3 — Upload and extract the ZIP

1. In hPanel, open **Files → File Manager**.
2. Open the target folder:
   - Main domain: `public_html`
   - Subdomain: the subdomain folder created in Step 1
3. If the folder contains a default Hostinger placeholder page (e.g. `default.php` or a placeholder `index.html`) and nothing of yours, delete that placeholder so it does not clash with the system. **Do not delete files belonging to an existing website** — use a subdomain instead.
4. Click **Upload**, select the product ZIP, and wait for the upload to finish.
5. Right-click the uploaded ZIP → **Extract** → extract into the current folder.
6. Check the result: you should see the application files (including `.env`, `.htaccess` and the `public` / application folders as supplied) directly in the target folder — **not** nested inside an extra folder with the ZIP's name. If everything landed inside an extra subfolder, move its contents up one level into the target folder.
7. Delete the ZIP file from the server after extraction, so it cannot be downloaded by anyone.

> If File Manager hides dotfiles, enable **Show hidden files** in File Manager settings so you can see `.env` and `.htaccess`.

## Step 4 — Edit only the database lines in `.env`

1. In File Manager, right-click `.env` → **Edit**.
2. Change **only** these lines, using the values from Step 2 and your own domain:

```env
APP_NAME="Your Organisation Name"
APP_URL=https://your-domain.example

DB_HOST=localhost
DB_NAME=u123456789_staff_system
DB_USER=u123456789_staff_user
DB_PASS=the-strong-password-you-created
```

   - `APP_URL` must be the exact address where the system will run, with `https://` and **no trailing slash**. For a subdomain: `APP_URL=https://staff.your-domain.example`.
   - `DB_NAME` and `DB_USER` must include the Hostinger prefix exactly as shown in hPanel.
   - If your password contains spaces or a `#` character, wrap it in double quotes: `DB_PASS="my password"`.
3. Do not change any other lines unless the seller's release notes for your version tell you to.
4. **Save** the file.

## Step 5 — Set the PHP version

1. In hPanel, go to **Advanced → PHP Configuration** (or **Websites → Dashboard → PHP Configuration**, depending on your hPanel layout).
2. Select **PHP 8.0 or higher** (the newest PHP 8.x version your plan offers is fine).
3. If there is an extensions tab, make sure `pdo_mysql`, `mbstring`, `json`, `fileinfo` and `openssl` are enabled. They normally are by default.

## Step 6 — Run the installer at `/install`

1. Open your browser and go to:

   - Main domain: `https://your-domain.example/install`
   - Subdomain: `https://staff.your-domain.example/install`

2. The installer checks the PHP version, extensions and database connection. If it reports a database connection error, re-check Step 4 — the usual causes are a missing prefix on `DB_NAME` / `DB_USER`, a wrong password, or an `APP_URL` that does not match the address in your browser.
3. Enter your **organisation name** and the details for the first **super admin** account (name, email / user ID and a strong password). This account has full control — use a password you do not use anywhere else, and store it in your password manager.
4. Choose whether to load **optional demo data**:
   - **Exploring first?** Install the demo data, look around, then remove it before adding real staff (see Step 9).
   - **Going straight to production?** Skip demo data for a clean start.
5. Click **Install**. The installer creates the database tables, your organisation and the super admin account.
6. When it finishes, the installer **locks itself**. Visiting `/install` again should show that installation is already complete / locked, and must not allow a second install over your data.

> If `/install` does not load at all (404), check that `.htaccess` was extracted (Step 3, hidden files) and that the files are in the correct folder for the domain/subdomain you are visiting.

## Step 7 — First login and forced password change

1. Go to your site address and log in with the super admin account you created in Step 6.
2. Complete the **forced admin password change** when prompted: set a new strong password and log in again if asked. Do not skip this step.
3. Confirm you can see the admin dashboard.
4. Re-visit `/install` once to confirm it is locked. If it ever offers to install again on a live site, stop and contact the seller — do not run it over live data.

## Step 8 — Enable HTTPS

1. In hPanel, go to **Security → SSL** and make sure a free SSL certificate is installed and active for your domain/subdomain. If not, install the free certificate and wait for it to activate.
2. In hPanel, enable **Force HTTPS** if the option is offered for your site.
3. Make sure `APP_URL` in `.env` starts with `https://` and matches the address you actually use.
4. Open the site over `https://` and confirm the browser shows a padlock with no certificate warning. Staff should only ever log in over HTTPS.

## Step 9 — Before adding real staff

1. **Remove demo data** if you installed it: use the demo-data removal option in the admin area / installer completion screen as supplied with your version, then confirm demo employees and demo logins no longer exist. If you cannot find the removal option, ask the seller before entering real data — do not leave demo accounts active.
2. Set your organisation name, logo and branding (white-label settings — see `ADMIN-GUIDE.md`).
3. Create your company / companies and branches.
4. Create manager and employee accounts with the lowest role each person needs. Everyone gets their own login.
5. Test with one real employee account: log in, view the dashboard, and check the phone-browser layout.

## Step 10 — Backups

Back up **both** parts — files alone or database alone is not a full backup:

1. **Database:** hPanel → **Databases → phpMyAdmin** → select your database → **Export** (SQL). Or use hPanel → **Files → Backups** if your plan includes automatic backups, and confirm the database is included.
2. **Files:** in File Manager, compress the site folder (including uploaded documents in private storage) and download the archive — or confirm your Hostinger backup plan covers the files.
3. Store backups somewhere other than the same hosting account (e.g. your own computer or cloud storage).
4. Back up before every update, and on a regular schedule once staff data is live. Test restoring a backup once, before you depend on it.

> Keep backup files private: a database export contains employee personal data and password hashes, and a file backup may contain `.env` with your database password.

## Updating later

1. Take a full backup first (Step 10).
2. Follow the seller's update notes for the new version exactly. In general: upload the new files over the old ones **without overwriting your `.env`** or your uploaded documents, then visit the site and complete any update step the new version presents.
3. Log in as super admin and check the dashboard, one employee record and one report after updating.

## Troubleshooting

| Problem | Check |
|---|---|
| Database connection error in installer | `DB_NAME` / `DB_USER` include the Hostinger prefix; password matches Step 2; `DB_HOST` is `localhost` unless hPanel shows otherwise |
| 404 on `/install` or other pages | `.htaccess` extracted (show hidden files); files in the correct `public_html` / subdomain folder, not nested in an extra folder |
| Blank page / 500 error | PHP version is 8.0+ (Step 5); check hPanel error logs; confirm `.env` has no broken quotes |
| Site loads but links / login redirect to the wrong address | `APP_URL` in `.env` exactly matches your `https://` domain or subdomain, no trailing slash |
| Certificate warning | SSL active in hPanel → Security → SSL; Force HTTPS on; `APP_URL` uses `https://` |
| Installer offers to run again after install | Do not run it. Confirm the lock, and contact the seller |

## Done

Your system is installed when: `/install` is locked, you have logged in and changed the admin password, the site runs over HTTPS, demo data is removed (or was never installed), and you have taken your first backup. Next, read **`ADMIN-GUIDE.md`** to set up companies, branches, roles and employees.

## v1.1.0 notes — geofence, breaks, upgrade

- **HTTPS is required for GPS clock in/out.** In hPanel, enable the free SSL certificate for your domain/subdomain and make sure `APP_URL` in `.env` starts with `https://`. Without HTTPS, phones will refuse location access and geofenced clock in/out will block with a clear message.
- After install, set each branch's location: **Branches → Edit** (address, latitude, longitude, radius — 120 m recommended indoors — geofence on). Set the manager break code on the branch page. Demo Company A is preset to 21 Frith Street, London W1D 4RN with demo break code `2468` — change/disable before live use, and remove demo data.
- **Upgrading an existing v1.0.0 site:** 1) Back up database + files. 2) phpMyAdmin → SQL → run `database/upgrade-1.0.0-to-1.1.0.sql` once. 3) Upload the v1.1.0 ZIP and extract over the old files, **keeping your existing `.env`** (do not overwrite it with the placeholder). 4) Log in and set branch geofences/break codes.
