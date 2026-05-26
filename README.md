# Event Registration System (ERS)

A full-stack mini web application built for the **CSE 471 – Web and Internet Programming** group project. The Event Registration System allows users to securely register, log in, and manage their own events, as well as browse public events created by other users.

## 🚀 Features

- **User Authentication:** Secure registration and login system with password hashing (`password_hash`).
- **Dashboard:** A personalized dashboard for users to manage their events.
- **CRUD Operations:** Users can Create, Read, Update, and Delete their own events.
- **Browse & Search:** A public page to explore all upcoming events, complete with search and filtering by title or location.
- **Security:** Protection against SQL injection using PDO Prepared Statements and prevention of XSS using output escaping (`htmlspecialchars`).
- **Responsive Design:** Premium, modern "Vanilla CSS" UI with glassmorphism elements, custom modals, and mobile-responsive layouts.

## 🛠️ Technology Stack

- **Frontend:** HTML5, CSS3 (Vanilla), JavaScript (Vanilla)
- **Backend:** PHP
- **Database:** MySQL
- **Environment:** XAMPP (Apache + MariaDB/MySQL)

## ⚙️ Setup Instructions

Follow these instructions to run the project locally on your machine:

1. **Install XAMPP:**
   Download and install [XAMPP](https://www.apachefriends.org/index.html).

2. **Clone the Repository:**
   Clone this project inside your XAMPP `htdocs` folder (typically `C:\xampp\htdocs\` or `D:\XAMPP\htdocs\`).
   ```bash
   cd path/to/xampp/htdocs
   git clone <https://github.com/mdredoyislam/ers> EventRegistrationSystem
   ```

3. **Database Configuration:**
   The application uses a smart initialization script. 
   - Open `db.php` in your code editor.
   - Ensure the database credentials match your local MySQL configuration:
     - **Host:** `127.0.0.1` (or `localhost`)
     - **Port:** `3306` (or `3307` depending on your XAMPP setup)
     - **User:** `root` (Default for XAMPP)
     - **Password:** `""` (Empty string by default)

4. **Run the Application:**
   - Open the **XAMPP Control Panel**.
   - Start **Apache** and **MySQL**.
   - Open your web browser and navigate to: `http://localhost/EventRegistrationSystem/index.php`

> **Note:** The application will **automatically create** the `ers` database and the required tables (`users`, `events`) upon the first connection! If for some reason it doesn't, you can manually import the provided `setup.sql` file via phpMyAdmin.

## 👥 Group Members

| Name | Student ID | Contribution |
| :--- | :--- | :--- |
| [Student Name 1] | [ID 1] | Frontend, Documentation |
| [Student Name 2] | [ID 2] | Backend, Database |
| [Student Name 3] | [ID 3] | Authentication, Testing |
| [Student Name 4] | [ID 4] | Security, Styling |

*(Please update the table above with your actual group members and tasks prior to submission.)*

## 📜 License & Academic Integrity

This project is submitted as part of the coursework for Southeast University, Department of Computer Science & Engineering. Plagiarism or unauthorized copying is strictly prohibited.
