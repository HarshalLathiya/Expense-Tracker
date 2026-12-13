# 💰 Expense Tracker – Personal Finance Management System

<p align="center">  <strong>Track your money. Manage your expenses. Take control of your finances.</strong> </p>

<p align="center">   A responsive personal finance management web application built with PHP, MySQL, HTML, CSS, and JavaScript. </p>

---
## 📸 Screenshots

| ![Dashboard ](SS.png) |
---
## 📌 About the Project

**Expense Tracker** is a web-based personal finance management application designed to help users record, organize, and monitor their daily financial activities.

The application allows users to manage income and expenses, track their available balance, search and filter financial records, and visualize spending patterns through an interactive reports dashboard.

It provides a simple and user-friendly interface for understanding where money comes from and where it goes.

## ✨ Key Features

### 🔐 User Authentication

- User registration and login.
- Secure password hashing.
- Session-based authentication.
- Protected application pages.
- User-specific financial records.

### 📊 Dashboard

- Total balance overview.
- Total income summary.
- Total expenses summary.
- Total transaction count.
- Recent transaction history.

### 💳 Transaction Management

- Add income and expense records.
- Edit existing transactions.
- Delete transactions.
- Categorize financial activities.
- Store transaction dates and descriptions.

### 🔎 Search & Filtering

- Search by transaction title or description.
- Filter by income or expense.
- Filter by transaction category.
- Filter by date range.
- Reset filters to view all records.

### 📈 Financial Reports

- Monthly income and expense overview.
- Expense breakdown by category.
- Total income and expense summaries.
- Net balance calculation.
- Visual charts for understanding spending patterns.

### 🎨 User Interface

- Clean and modern dashboard.
- Responsive layout.
- Sidebar navigation.
- Organized transaction tables.
- User-friendly forms and feedback messages.

## 🛠️ Technology Stack

| Technology | Purpose                                       |
| ---------- | --------------------------------------------- |
| PHP        | Server-side development and application logic |
| MySQL      | Relational database management                |
| HTML5      | Application structure                         |
| CSS3       | Styling and responsive interface              |
| JavaScript | Client-side interactions and charts           |
| PDO        | Secure database connectivity                  |
| XAMPP      | Local development environment                 |

## 📂 Project Structure

```text
php-mysql-expense-tracker/
│
├── assets/
│   ├── css/
│   │   └── style.css
│   └── js/
│       ├── app.js
│       └── reports.js
│
├── config/
│   ├── app.php
│   └── database.php
│
├── database/
│   └── expense_tracker.sql
│
├── includes/
│   ├── auth.php
│   ├── functions.php
│   ├── header.php
│   ├── sidebar.php
│   └── footer.php
│
├── transactions/
│   ├── create.php
│   ├── delete.php
│   ├── edit.php
│   ├── form-fields.php
│   └── index.php
│
├── dashboard.php
├── index.php
├── login.php
├── logout.php
├── register.php
├── reports.php
├── .htaccess
└── README.md
```

## ⚙️ Installation & Setup

Follow these steps to run the project locally.

### Prerequisites

Install the following:

- [XAMPP](https://www.apachefriends.org/)
- [Visual Studio Code](https://code.visualstudio.com/)
- A modern web browser

### Step 1: Clone the Repository

Open your terminal and execute:

```bash
git clone https://github.com/YOUR-USERNAME/php-mysql-expense-tracker.git
```

### Step 2: Move the Project into XAMPP

Move or extract the project folder into:

```text
C:\xampp\htdocs\
```

Your project path should look like:

```text
C:\xampp\htdocs\php-mysql-expense-tracker\
```

### Step 3: Start XAMPP

Open XAMPP Control Panel and start:

- Apache
- MySQL

### Step 4: Create the Database

1. Open `http://localhost/phpmyadmin/`.
2. Select the **Import** option.
3. Choose `database/expense_tracker.sql`.
4. Click **Import** or **Go** to execute the SQL file.

The database and required tables will be created automatically.

### Step 5: Configure Database Connection

Open:

```text
config/database.php
```

Update the database credentials according to your MySQL configuration.

```php
$host = '127.0.0.1';
$dbname = 'expense_tracker';
$username = 'root';
$password = '';
```

### Step 6: Configure Application URL

Open:

```text
config/app.php
```

Set the project base URL:

```php
define('BASE_URL', '/php-mysql-expense-tracker');
```

Make sure this matches your actual project folder name inside `htdocs`.

### Step 7: Run the Application

Open your browser and visit:

```text
http://localhost/php-mysql-expense-tracker/
```

Register a new account, log in, and start managing your finances!

## 🗄️ Database Design

The application uses a MySQL relational database with two primary tables.

### 1. Users Table

Stores user account information.

| Column     | Description                |
| ---------- | -------------------------- |
| id         | Primary key                |
| name       | User's full name           |
| email      | Unique email address       |
| password   | Hashed password            |
| created_at | Account creation timestamp |

### 2. Transactions Table

Stores users' income and expense records.

| Column           | Description                   |
| ---------------- | ----------------------------- |
| id               | Primary key                   |
| user_id          | Foreign key referencing users |
| title            | Transaction title             |
| amount           | Transaction amount            |
| type             | Income or expense             |
| category         | Transaction category          |
| description      | Optional transaction details  |
| transaction_date | Transaction date              |
| created_at       | Record creation timestamp     |

**Relationship:** One user can have multiple transactions.

### Balance Calculation

The application calculates the available balance using:

```text
Balance = Total Income - Total Expenses
```

## 📋 Available Transaction Categories

The application supports the following categories:

- Food
- Transportation
- Shopping
- Entertainment
- Healthcare
- Education
- Salary
- Freelance
- Other

## 🔒 Security Implementation

Security practices implemented in the application include:

- Password hashing using PHP `password_hash()`.
- Password verification using `password_verify()`.
- PDO prepared statements to reduce SQL injection risks.
- Session-based authentication.
- User ownership checks for transaction operations.
- CSRF token validation for state-changing forms.
- Server-side input validation.
- HTML output escaping using `htmlspecialchars()`.

> This project is intended for local learning and demonstration. A production deployment would require additional security review, HTTPS, rate limiting, operational logging, and other deployment safeguards.

## 🧪 Testing the Application

Recommended functionality tests:

| Test Case             | Expected Result                             |
| --------------------- | ------------------------------------------- |
| User registration     | Account created successfully                |
| User login            | Dashboard opens                             |
| Add income            | Income record is saved                      |
| Add expense           | Expense record is saved                     |
| Edit transaction      | Existing record is updated                  |
| Delete transaction    | Selected record is deleted                  |
| Search transaction    | Matching records are displayed              |
| Filter transactions   | Records match selected filters              |
| Dashboard calculation | Correct income, expense and balance         |
| Reports               | Summary and charts reflect database records |
| Logout                | User session ends                           |
| User isolation        | Users cannot access each other's records    |

## 🚀 Future Enhancements

Potential improvements for future versions:

- Budget planning and spending limits.
- Monthly financial comparisons.
- Export transactions to CSV or PDF.
- Downloadable financial statements.
- Advanced analytics and visualizations.
- Recurring transactions.
- Savings goals and financial planning.
- Dark mode.
- Password reset and email verification.

## 🎯 Project Objectives

This project demonstrates practical implementation of:

- Full-stack web development.
- PHP backend programming.
- MySQL database integration.
- CRUD operations.
- User authentication and authorization.
- SQL queries and data aggregation.
- Responsive frontend development.
- Basic web application security.

## 👨‍💻 Author

**Harshal Lathiya**

MCA Student | Full Stack Developer | Software Engineering Enthusiast

- GitHub: [HarshalLathiya](https://github.com/HarshalLathiya)

## ⭐ Support

If you find this project useful for learning PHP, MySQL, and full-stack web development, consider giving the repository a **Star ⭐**.

Your support is appreciated!

---

\<p align="center">
&#x20; \<strong>Built with ❤️ by Harshal Lathiya\</strong>
\</p>

\<p align="center">
&#x20; \<em>Track smarter. Spend wiser. Save better.\</em>
\</p>
