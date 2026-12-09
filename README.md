# 🎓 COC Management System

A web-based **Competency-Based Occupational Certificate (COC) Exam Management System** built for Kombolcha TVET College. It manages the full exam lifecycle — from candidate registration and payment verification, through exam scheduling and delivery, to result grading and certificate printing — across six distinct user roles.

---

## 📸 Screenshots

> Landing page, login, candidate dashboard, and exam interface.

| Landing Page | Registration | Admin Dashboard |
|---|---|---|
| `index.php` | `signup.php` | `admin.php` |

---

## ✨ Features

### 👤 Candidate
- Self-registration with receipt number verification (payment must be confirmed first)
- Multi-step animated registration form with password strength meter
- View personal exam schedule, results, and certificate
- Take online exams (multiple choice, true/false, fill-in-the-blank)
- Track application status (pending / approved / rejected)

### 💰 Cashier
- Record and manage candidate payments
- Issue receipt numbers linked to candidate names
- View pending, used, and all payments

### 🛡️ Admin
- Full user management (add / edit / delete candidates, cashiers, managers, evaluators, providers)
- Approve or reject candidate registrations
- Manage exam schedules
- Generate and print candidate reports and certificates
- Change any user's role

### 📋 Manager
- Oversee candidates, cashiers, evaluators, and exam providers within their scope
- View approved / rejected / pending users
- Manage payments and schedules

### 📝 Exam Provider
- Create and manage exam questions (multiple choice, true/false, fill-in-the-blank)
- Activate / deactivate questions
- View approved and rejected questions

### ✅ Exam Evaluator
- Evaluate and grade submitted exams
- Mark candidates as competent or not yet competent
- Add review comments

---

## 🛠️ Tech Stack

| Layer | Technology |
|---|---|
| Backend | PHP 7+ |
| Database | MySQL (via MySQLi) |
| Frontend | HTML5, CSS3, JavaScript |
| UI Framework | Bootstrap 4 (SB Admin 2) |
| Icons | Font Awesome 5 |
| Fonts | Google Fonts — Poppins, Nunito |
| PDF Reports | Custom PHP PDF generator |
| Server | Apache (XAMPP) |

---

## 📋 Requirements

- [XAMPP](https://www.apachefriends.org/) (or any stack with **Apache + PHP 7.4+ + MySQL 5.7+**)
- A modern web browser
- No Composer dependencies required beyond what is already in `/vendor`

---

## 🚀 Installation

### 1. Clone the repository

```bash
git clone https://github.com/your-username/coc-management-system.git
```

### 2. Move to your web server root

Place the project folder inside XAMPP's `htdocs` directory:

```
C:\xampp\htdocs\COC Management System\
```

### 3. Start XAMPP services

Open the XAMPP Control Panel and start:
- ✅ **Apache**
- ✅ **MySQL**

### 4. Import the database

1. Open your browser and go to `http://localhost/phpmyadmin`
2. Click **New** and create a database named `coc`
3. Select the `coc` database, click the **Import** tab
4. Choose the SQL file from the project:
   ```
   database/coc (3).sql
   ```
5. Click **Go**

### 5. Configure the database connection (if needed)

The default connection settings are in `connection.php`:

```php
private $host     = 'localhost';
private $username = 'root';
private $password = '';        // change if your MySQL has a password
private $database = 'coc';
```

Update these values if your setup differs.

### 6. Open the application

```
http://localhost/COC%20Management%20System/
```

or if you renamed the folder:

```
http://localhost/coc-management-system/
```

---

## 👥 Default User Roles & Login

After importing the database, use the seeded accounts or create new ones through the admin panel.

| Role | Entry Point |
|---|---|
| Admin | `login.php` → redirects to `admin.php` |
| Manager | `login.php` → redirects to `manager.php` |
| Cashier | `login.php` → redirects to `cashier.php` |
| Exam Provider | `login.php` → redirects to `provider.php` |
| Exam Evaluator | `login.php` → redirects to `evaluator.php` |
| Candidate | `signup.php` to register, then `login.php` |

> **Note:** Candidates must have a valid receipt number (issued by the Cashier) before they can register.

---

## 📁 Project Structure

```
COC Management System/
│
├── index.php                   # Public landing page
├── login.php                   # Unified login for all roles
├── signup.php                  # Candidate registration (multi-step)
├── logout.php
├── connection.php              # Database connection class
│
├── admin.php                   # Admin dashboard
├── manager.php                 # Manager dashboard
├── cashier.php                 # Cashier dashboard
├── provider.php                # Exam Provider dashboard
├── evaluator.php               # Exam Evaluator dashboard
├── candidate.php               # Candidate dashboard
│
├── add_*.php                   # Create records (users, questions, payments…)
├── edit_*.php                  # Edit existing records
├── delete_*.php                # Delete records
├── all_*.php                   # List/view records
│
├── take_exam.php               # Candidate exam interface
├── result_calculator.php       # Auto-grading logic
├── my_result.php               # Candidate result view
├── print_certificate.php       # Certificate PDF generator
├── prepare_*_report.php        # Various report generators
│
├── database/
│   └── coc (3).sql             # Full database dump
│
├── assets/                     # CSS, JS, vendor libraries
├── images/                     # Uploaded profile photos
├── pdf/                        # Generated PDF files
└── vendor/                     # Third-party libraries
```

---

## 🔐 Security Notes

- Passwords are stored as plain text in the current version — consider hashing with `password_hash()` before deploying to production.
- All user input is escaped with `$conn->real_escape_string()`. For stronger protection, migrate queries to **prepared statements**.
- Role-based access control is enforced on every dashboard page via `$_SESSION['role']`.

---

## 📄 License

This project was developed as a final academic project. Feel free to use and adapt it for educational purposes.

---

## 🙋 Contributing

1. Fork the repository
2. Create a feature branch: `git checkout -b feature/my-feature`
3. Commit your changes: `git commit -m "Add my feature"`
4. Push to the branch: `git push origin feature/my-feature`
5. Open a Pull Request

---

## 📬 Contact

For questions or issues, open a [GitHub Issue](https://github.com/your-username/coc-management-system/issues).
