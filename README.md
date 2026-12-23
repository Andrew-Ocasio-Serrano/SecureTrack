# SecureTrack: Security Incident Tracker

A web application for security analysts to log, track, and manage security incidents (phishing, malware, unauthorized access, policy violations). Built with PHP and MySQL, with a focus on secure server-side development practices.

This was a final project for CS301 Server-Side Web Programming and I wanted to take this opportunity to build something useful in a real SOC.

---

## Screenshots

| Login | Incident list |
|---|---|
| ![Login](screenshots/login.png) | ![Incidents](screenshots/incidents.png) |

| Add incident (with validation) | Edit incident |
|---|---|
| ![Add](screenshots/add.png) | ![Edit](screenshots/evidence.png) |

---

## Features

- Authentication with login/logout using PHP sessions
- Full CRUD on incidents - add, view, edit, delete
- Filter incidents by status (Open / Investigating / Resolved)
- Category dropdown populated from the database
- Evidence image upload (optional), shown as a thumbnail in the list
- Server-side validation on every form
- Consistent navigation bar and user-friendly error pages

---

## Security Highlights

This project was built with secure coding as a priority, not an afterthought:

| Protection | How it's implemented |
|---|---|
| **SQL injection** | PDO prepared statements with bound parameters on every query |
| **Password storage** | `password_hash()` / `password_verify()` - plaintext passwords are never stored |
| **Session fixation** | `session_regenerate_id()` issues a new session ID on successful login |
| **Cross-site scripting (XSS)** | All dynamic output escaped with `htmlspecialchars()` |
| **Username enumeration** | Login returns the same generic error for a wrong username or password |
| **Input trust** | Server-side validation never trusts the client: dropdown values (category, severity) are re-checked against allowed values on the server |
| **Malicious file upload** | Uploads are checked by extension whitelist, size limit (2 MB), and `getimagesize()` to confirm the file is a real image |
| **Access control** | Protected pages include an auth guard (`check_login.php`) that redirects unauthenticated visitors |
| **Cross-site request forgery (CSRF)** | State-changing forms (add/edit/delete) carry a per-session random token (`random_bytes`), validated on every POST with `hash_equals()` for a timing-safe comparison |

Access control prevents that someone can bypass the login page by simply going to another subdirectory of the page. In the pages of the website it requires `check_login.php` to be completed. Also, is important to secure the file uploads because if not malicious file can be uploaded. By giving it a max size of 2MB and `getimagesize()` we confirm that is a real image and not a large malicious file.

---

## Tech Stack

- **Backend:** PHP 8.x
- **Database:** MySQL / MariaDB (accessed via PDO)
- **Frontend:** HTML5, CSS3
- **Environment:** XAMPP (Apache + MySQL)

---

## Database Design

Three tables in a one-to-many relationship:

- **users** - analyst accounts; passwords stored as a hash (`password_hash`)
- **categories** - incident types (Phishing, Malware, Unauthorized Access, Policy Violation)
- **incidents** - the records; each belongs to one category and one user (foreign keys), with severity, status, timestamp, and optional evidence image

Each category and each user can have many incidents (one-to-many). Full schema and sample data in `database.sql`.

---

## Running Locally (XAMPP)

1. Install XAMPP, open the Control Panel, and start Apache and MySQL.
2. Copy the `securetrack` folder into `C:\xampp\htdocs\` (make sure it contains an empty `uploads/` folder).
3. Open `http://localhost/phpmyadmin`, go to Import, choose `database.sql`, and import it. This creates the `security_incidents_db` database, tables, and sample records.
4. Open `http://localhost/securetrack/index.php`.

**Demo login (local only):**

- Username: `andrewsito`
- Password: `SecureTrack123!`

> **Important:** These are local demo credentials for a sample database only. The default `database.php` uses XAMPP's default MySQL account (`root`, no password) for local development. In a real deployment, database credentials should be stored in environment variables, not in source code, and a strong DB password should be set.

---

## Known Limitations / Future Work

Being transparent about what a production version would need:

- **Database credentials** - currently in `database.php`; should move to environment variables.
- **Login rate limiting / lockout** - no brute-force protection on the login form yet.
- **Role-based access** - all authenticated users have the same permissions; a real system would separate analyst vs. admin roles.

---

## Design Decisions & Challenges

The biggest problem was server-side validation. While the form uses dropdown lists, any value could be sent to the server so I could not trust the category or severity value. I trim the title value and ensure it is not empty. For the category value, I loop through the categories retrieved from the database, comparing each category id to the submitted category id. I added the category not found error after the loop completes since putting it in the loop caused the error to display incorrectly. For the severity, I check with the `in_array()` against the allowed severity values I have defined. If any validation fails, the form shows error messages and saves no data.

---

## Author

**Andrew Ocasio Serrano** - BS Information Technology Specialized in Cybersecurity, AI, and a minor in Digital Forensics · Fisher College
[LinkedIn](https://linkedin.com/in/andrew-ocasio-serrano-a49354439) · [GitHub](https://github.com/Andrew-Ocasio-Serrano)