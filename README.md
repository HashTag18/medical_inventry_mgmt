# Advanced Medicine Inventory Management System

An advanced, secure, and feature-rich web application for managing pharmacy or clinic inventory, built with PHP and MySQL. This project uses a modern, batch-based tracking system, provides detailed reporting, and is protected by a full user authentication system.

![Screenshot of the application dashboard](https://i.imgur.com/G4fBqfH.png)

## ✨ Core Features

* **Secure User Authentication**: A complete login/logout system with securely hashed passwords to protect application access.
* **Dynamic Dashboard**: An at-a-glance homepage showing vital statistics, including counts for low-stock items, expiring batches, and total products.
* **Batch-Based Stock Management**: Accurately track individual stock purchases as batches, each with its own supplier, quantity, expiry date, and purchase price.
* **Point of Sale (POS) Interface**: A user-friendly interface to process sales, automatically deducting from the correct stock batch using a First-to-Expire logic.
* **Supplier & Product Management**: Full CRUD (Create, Read, Update, Delete) functionality for managing suppliers and medicine product types.
* **Sales & Profit Reporting**: A powerful reporting tool to generate sales, cost of goods sold, and total profit summaries for any selected date range.
* **Advanced Search & Filtering**: All data tables include real-time search and one-click filtering for expired, expiring, or low-stock items.

## 🛠️ Technology Stack

* **Backend**: PHP
* **Database**: MySQL
* **Frontend**: HTML5, CSS3 (with Flexbox for modern layouts)
* **Server**: Apache (typically via XAMPP or WAMP)

## 🚀 Setup and Installation

Follow these steps to get the application running on a local development server.

### Prerequisites
* A local web server environment (e.g., [XAMPP](https://www.apachefriends.org/index.html), WAMP, MAMP).
* [Git](https://git-scm.com/) for cloning the repository.

---
### Step 1: Clone the Repository
Open your terminal or command prompt, navigate to your web server's root directory (e.g., `C:/xampp/htdocs`), and run the following command:
```bash
git clone [Your-GitHub-Repository-URL]
```

---
### Step 2: Database Setup
1.  Start your Apache and MySQL services from your XAMPP/WAMP control panel.
2.  Open your browser and navigate to `http://localhost/phpmyadmin`.
3.  Create a new database and name it `medicine_inventory`.
4.  Select the new `medicine_inventory` database and click on the "Import" tab.
5.  Click "Choose File" and select the `database.sql` file included in this project.
6.  Click "Go" to import the database structure and default admin user.

---
### Step 3: Configure Database Connection
The application is configured to use default MySQL credentials. If your setup is different, you may need to edit the connection file:
* Open the file: `includes/db.php`.
* Update the `$username` and `$password` variables to match your MySQL setup.

---
### Step 4: Run the Application
Open your web browser and navigate to the project directory.
* **URL**: `http://localhost/[your-project-folder-name]/`

You will be redirected to the login page.

## 🔑 Default Login Credentials
A default admin user is created when you import the database:
* **Username**: `admin`
* **Password**: `admin123`

## 📄 License
This project is licensed under the MIT License. See the `LICENSE` file for details.