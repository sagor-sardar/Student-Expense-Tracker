# Student Expense Tracker

A web-based expense management application designed to help students manage their personal finances, track income and expenses, set monthly budgets, and monitor financial activities.

This project was developed as part of the Web Technologies course at American International University-Bangladesh (AIUB), following the Model-View-Controller (MVC) architecture.

## Project Information

| Information | Details |
|-------------|---------|
| University | American International University-Bangladesh |
| Course | Web Technologies |
| Course Code | CSC 3215 |
| Semester | Fall 2026-2027 |
| Architecture | MVC |
| Application Type | Web Application |

## Features

### Authentication and User Management

- Student registration and login
- Admin login
- Client-side and server-side validation
- Password hashing for new registrations
- AJAX-based email availability checking
- Session management
- Logout functionality

### Dashboard

- Total income calculation
- Total expense calculation
- Current balance calculation
- Recent transaction history
- Monthly budget overview
- Budget progress indicator
- Dynamic dashboard updates
- Theme switching
- Live search functionality

### Transaction Management

- Add income and expenses
- Edit existing transactions
- Delete transactions
- Search transactions
- Category-based transaction management
- Payment method tracking

### Budget Management

- Set monthly budgets
- Category-based budget allocation
- Update and delete budgets
- Monitor budget limits
- Track remaining budget

### Financial Reports

- Monthly financial reports
- Income and expense summaries
- Financial activity tracking

## Technologies Used

| Technology | Purpose |
|------------|---------|
| HTML5 | Web page structure |
| CSS3 | Styling and responsive design |
| JavaScript | Client-side validation and interactivity |
| PHP | Server-side application logic |
| MySQL / MariaDB | Database management |
| AJAX | Asynchronous communication |
| JSON | Data exchange |
| Session | User authentication |
| Cookie | Browser-side preferences |
| XAMPP | Local development environment |
| Git and GitHub | Version control and collaboration |

## Project Structure

```text
Student-Expense-Tracker/
│
├── Controller/
│   ├── adminLoginValidation.php
│   ├── budget_check.php
│   ├── budget_delete.php
│   ├── budget_save.php
│   ├── check_email.php
│   ├── dashboardAPI.php
│   ├── dashboardController.php
│   ├── deleteExpense.php
│   ├── expenseValidation.php
│   ├── loginValidation.php
│   ├── logout.php
│   ├── search.php
│   ├── theme.php
│   ├── transaction_add.php
│   ├── transaction_delete.php
│   ├── transaction_search.php
│   ├── transaction_update.php
│   └── validate.php
│
├── Model/
│   ├── Budget.php
│   ├── Dashboard.php
│   ├── Database.php
│   ├── Transaction.php
│   └── User.php
│
├── View/
│   ├── budget.php
│   ├── dashboard.php
│   ├── footer.php
│   ├── header.php
│   ├── login.php
│   ├── register.php
│   ├── report.php
│   ├── transaction_edit.php
│   └── transactions.php
│
├── assets/
│   ├── css/
│   │   ├── dashboard.css
│   │   └── index.css
│   ├── images/
│   │   ├── Sagor.jpg
│   │   └── Shafiqur.jpeg
│   ├── js/
│   │   ├── dashboard.js
│   │   └── index.js
│   ├── login.css
│   ├── login.js
│   ├── register.css
│   ├── register.js
│   ├── style.css
│   └── validation.js
│
├── auth.php
├── database.sql
├── index.php
└── README.md
```

## MVC Architecture

The application follows the Model-View-Controller design pattern to separate application responsibilities.

### Model

Handles database connections, data retrieval, data insertion, updates, and deletion operations.

### View

Provides the user interface and displays application data.

### Controller

Processes user requests, performs validation, communicates with models, and manages application flow.

## Database Design

Database Name — `student_expense_tracker`

| Table | Description |
|-------|-------------|
| users | Stores user accounts and authentication information |
| transactions | Stores income and expense records |
| budgets | Stores monthly category-based budgets |

### Database Relationships

- One user can have multiple transactions.
- One user can have multiple budgets.
- Each transaction belongs to a user.
- Each budget belongs to a user.
- Each user can have one budget per category for a given budget month.

## Installation and Setup

### Prerequisites

- XAMPP
- PHP
- MySQL or MariaDB
- Web browser
- Visual Studio Code (optional)

### Step 1 — Download the Project

Clone the repository using Git.

```bash
git clone https://github.com/sagor-sardar/Student-Expense-Tracker.git
```

Alternatively, download the repository as a ZIP file and extract it.

### Step 2 — Configure the Project Directory

Rename the project folder to `StudentExpenseTracker` and place it inside the XAMPP htdocs directory.

```text
xampp/htdocs/StudentExpenseTracker/
```

### Step 3 — Start XAMPP

Start the following services from the XAMPP Control Panel.

- Apache
- MySQL

### Step 4 — Import the Database

1. Open phpMyAdmin.
2. Select the Import option.
3. Choose the database.sql file.
4. Review the included records and remove sensitive sample data before use.
5. Click Import using a fresh local database environment.

```text
http://localhost/phpmyadmin/
```

### Step 5 — Configure Database Connection

Open the following file.

```text
Model/Database.php
```

Configure the database connection according to your local environment.

| Configuration | Value |
|---------------|-------|
| Host | 127.0.0.1 |
| Database | student_expense_tracker |
| Port | 3307 or your configured MySQL port |
| Username | Your local database username |
| Password | Your local database password |

### Step 6 — Run the Application

Open the following URL in your browser.

```text
http://localhost/StudentExpenseTracker/
```

Students can create an account through the registration page and log in to manage their financial activities.

## Team Members and Contributions

| Team Member | Responsibilities | GitHub Branch |
|-------------|------------------|---------------|
| Md. Shafiqur Rahman | Homepage, Dashboard, Admin Login, Dashboard API, Authentication Integration and Database Integration | Shafiqur |
| Shimanto | Student Login, Registration, Email Validation, Session Management and Logout | Shimanto |
| Tahmid | Transaction Management, Budget Management and Financial Reports | Tahmid-1 |

## GitHub Branch Management

| Branch | Purpose |
|--------|---------|
| main | Integrated project |
| Shafiqur | Homepage and dashboard development |
| Shimanto | Authentication and registration development |
| Tahmid-1 | Transaction, budget and report development |

The project was developed using separate branches for individual contributions and integrated into the main branch through pull requests.

## Development Tools

- Visual Studio Code
- XAMPP
- phpMyAdmin
- GitHub
- Google Chrome

## Security and Validation

- Server-side input validation
- Client-side form validation
- Password hashing during registration
- Session-based authentication
- Role-based access checks
- AJAX-based email verification
- User-specific financial records

## Future Improvements

- Interactive financial charts
- PDF and CSV report export
- Email-based password recovery
- Savings goal management
- Budget notifications
- Multi-currency support

## Academic Purpose

This project was developed for academic purposes as part of the Web Technologies course at American International University-Bangladesh (AIUB).

The application demonstrates practical implementation of MVC architecture, PHP, MySQL, JavaScript, AJAX, JSON, CRUD operations, session management, and collaborative software development using GitHub.
