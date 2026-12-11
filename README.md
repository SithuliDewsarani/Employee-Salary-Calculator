# Employee Salary Calculator – HR Department

## 📌 Project Description

The Employee Salary Calculator is a web-based application developed for the HR Department to calculate monthly employee salaries accurately and efficiently.

This system allows HR staff to enter salary details for five employees and automatically calculates overtime payments, gross salary, EPF contributions, ETF contributions, and net salary.

The system uses AJAX to send employee details to the PHP backend and displays the calculated results without reloading the webpage.

## 🚀 Features

- Manage salary calculations for 5 employees.
- Enter Employee Name and Employee ID.
- Enter Basic Salary.
- Enter Overtime Rate and Overtime Hours.
- Enter Employee Allowances.
- Automatically calculate Overtime Payment.
- Calculate Gross Salary.
- Calculate Employee EPF (8%).
- Calculate Employer EPF (12%).
- Calculate Employer ETF (3%).
- Calculate Net Salary.
- Display individual employee salary reports.
- Display total salary summary for all employees.
- Input validation to prevent invalid data.
- AJAX-based calculations without page reload.

## 🛠️ Technologies Used

- HTML5 – Webpage structure.
- CSS3 – Styling.
- Bootstrap 5 – Responsive user interface.
- JavaScript – Client-side functionality.
- jQuery – Event handling and AJAX requests.
- AJAX – Asynchronous communication with PHP.
- PHP – Backend salary calculations.

## 🧮 Salary Calculation Formulas

| Description | Formula |
|---|---|
| OT Amount | OT Rate × OT Hours |
| Gross Salary | Basic Salary + OT Amount + Allowance |
| Employee EPF | Eligible Earnings × 8% |
| Employer EPF | Eligible Earnings × 12% |
| Employer ETF | Eligible Earnings × 3% |
| Net Salary | Gross Salary − Employee EPF |

**Note:** This project uses Basic Salary + Allowance as the assumed EPF/ETF eligible earnings and excludes overtime from that calculation. Actual payroll calculations should follow applicable statutory rules.

## 📂 Project Structure

```text
EmployeeSalary/
│
└── index.php
```

## ⚙️ Installation and Setup

1. Install XAMPP on your computer.
2. Start the Apache server.
3. Copy the EmployeeSalary project folder into:

   `C:\xampp\htdocs\`

4. Open the project using VS Code.
5. Open your web browser.
6. Enter the following URL:

   `http://localhost/EmployeeSalary/`

## 💻 How to Use

1. Open the Employee Salary Calculator.
2. Enter the details of five employees.
3. Enter their basic salaries, OT rates, OT hours, and allowances.
4. Click the **Calculate Salary** button.
5. The system sends employee details to the PHP backend using AJAX.
6. View the calculated salary details and summary without reloading the page.

## 👩‍💻 Project Purpose

This project was developed to demonstrate the use of PHP, JavaScript, jQuery, and AJAX in building a dynamic employee salary calculation system for an HR department.
