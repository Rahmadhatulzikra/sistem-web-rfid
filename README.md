# PHP Login System

## Overview
This project is a simple PHP login system that allows users to authenticate and access a protected area of the application. It includes an admin user role and provides a basic structure for user management.

## Project Structure
```
php-login-system
├── inc
│   └── koneksi.php          # Database connection file
├── public
│   ├── index.php           # Entry point for the login system
|   ├── get_data.php        # Entry Data Realtime for Tabel
│   ├── home.php            # Landing page for authenticated users
│   ├── logout.php          # Handles user logout
│   └── proses_login.php    # Processes login form submissions
├── src
│   ├── Auth.php            # Manages user authentication
│   └── User.php            # Represents a user in the system
├── sql
│   ├── users.sql           # SQL script for creating the users table
|   └── data.sql            # SQL script for creating the data table
├── .gitignore              # Specifies files to ignore in Git
└── README.md               # Documentation for the project
```

## Setup Instructions
1. **Clone the Repository**
   ```
   git clone <repository-url>
   cd php-login-system
   ```

2. **Database Configuration**
   - Open `inc/koneksi.php` and update the database credentials if necessary.
   - Create a MySQL database named `multiuser`.

3. **Create Users Table**
   - Run the SQL script located in `sql/users_table.sql` to create the necessary users table in your database.

4. **Run the Application**
   - Start a local server (e.g., XAMPP, WAMP).
   - Access the application via `http://localhost/system/public/index.php`.

## Usage
- Navigate to the login page and enter your credentials.
- Upon successful login, you will be redirected to the home page.
- You can log out by clicking the logout link.

## Features
- User authentication with session management.
- Role-based access control for admin users.
- Simple and clean user interface.

## Contributing
Feel free to fork the repository and submit pull requests for any improvements or features you would like to add.

## link untuk akses
http://localhost/system/public/index.php