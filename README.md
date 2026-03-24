# Cămine UNITBV - Dormitory Management System

A full-stack web application built with **PHP** and **MySQL** to digitize and manage university dormitory services. The platform serves two primary user roles—Students and Administrators—providing secure tools for accommodation requests, laundry scheduling, and transport reimbursements.

## 🚀 Key Features
* **Role-Based Access Control (RBAC):** Secure login system using `password_hash()` and PHP Sessions. Separates regular student features from the protected Admin Dashboard.
* **Laundry Scheduling System:** Interactive form with cascading JavaScript dropdowns that dynamically populate dormitory options based on the selected campus complex (Memo vs. Colina).
* **Accommodation Requests:** Students can apply for dorms with auto-filled, read-only session data to prevent spoofing. Admins have full CRUD (Create, Read, Update, Delete) control over the requests.
* **Transport Reimbursement:** A digital registry for students to log their bus/train passes for university reimbursement.
* **Responsive Design:** Custom CSS and JavaScript event listeners that dynamically swap heavy assets (like background videos/images) for mobile-optimized versions based on screen width.
* **Security First:** All database queries utilize **Prepared Statements** (`bind_param`) to completely prevent SQL injection attacks.

## 🛠️ Tech Stack
* **Frontend:** HTML5, CSS3, Vanilla JavaScript (DOM Manipulation, Fetch API)
* **Backend:** PHP (Session Management, Routing)
* **Database:** MySQL (Relational architecture)
* **API:** Web3Forms (Contact form email routing)

## 📂 Project Structure
* `index.php` / `about.php` / `contact.php`: Public-facing informational pages.
* `login.php` / `register.php`: Authentication handling.
* `admin.php`: The protected dashboard gateway for administrators.
* `cereriCazari.php` / `program.php` / `decontare.php`: Student data-entry modules.
* `cazari.php` / `programari.php` / `inregistrariDecontare.php`: Admin data-management tables.
* `db1.example.php`: Template database connection string.

## ⚙️ Local Setup
To run this project locally, you will need a local server environment like **XAMPP** or **WAMP**.

1. **Clone the repository:**
   ```bash
   git clone [https://github.com/eneovidiu29/Camine-UNITBV.git](https://github.com/eneovidiu29/Camine-UNITBV.git)
   ```
2. **Move to Web Root:** Place the folder inside your `htdocs` (XAMPP) or `www` (WAMP) directory.
3. **Database Setup:**
   * Open `phpMyAdmin`.
   * Create a new database named `camine_db`.
   * Import the `camine_db.sql` schema to create the `users`, `cereri_pre_cazare`, `programari`, and `decontari` tables.
   * Rename `db1.example.php` to `db1.php` and add your local MySQL credentials.
4. **Enable Contact Form:** Open `selectorCamin.js` and `contact.php` and replace `"YOUR_WEB3FORMS_KEY_HERE"` with your own free access keys from Web3Forms.
5. **View in Browser:** Navigate to `http://localhost/Camine-UNITBV/index.php`.

