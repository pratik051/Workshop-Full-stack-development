# BrainBridge – Week 4: Connect and CRUD

**Project:** Student Learning Resource Platform  
**Workshop:** Week 4 – Database Connection and CRUD Operations  
**Course:** Full Stack Development  
**College:** British International College (BIC Nepal)

## Overview

This project focuses on connecting a PHP application to a MySQL database and implementing CRUD operations (Create, Read, Update, Delete).

## Requirements

- PHP
- MySQL
- SSH access to the college server
- Git
- Terminal or PowerShell

## 1. Configure Database Connection

Open `config.php` and enter your database credentials:

```php
<?php
$host = "127.0.0.1";
$port = 3307;
$username = "YOUR_DATABASE_USERNAME";
$password = "YOUR_DATABASE_PASSWORD";
$database = "YOUR_DATABASE_NAME";
?>
```

Use the actual connection variables and database name required by your project.

## 2. Start SSH Tunnel

Open **Terminal 1** and run:

```bash
ssh -p 50222 -N -L 3307:127.0.0.1:3306 YOUR_USERNAME@fullstack.bicnepal.edu.np
```

Keep this terminal running while using the application.

## 3. Start the PHP Development Server

Open **Terminal 2** in the project folder and run:

```bash
php -S localhost:8000
```

Open the application in your browser:

http://localhost:8000

## 4. Deploy to the College Server

Run this command from your project folder:

```bash
scp -P 50222 -r . YOUR_USERNAME@fullstack.heraldcollege.edu.np:~/workshops/week4/
```

Replace `YOUR_USERNAME` with your assigned server username.

## 5. CRUD Operations

The workshop focuses on the four fundamental database operations:

| Operation | Description |
|---|---|
| Create | Insert new records into the database |
| Read | Retrieve and display records |
| Update | Modify existing records |
| Delete | Remove records from the database |

## 6. Important Notes

- Keep the SSH tunnel open while running the application locally.
- Make sure your database credentials are correct.
- Do not upload passwords or sensitive database credentials to GitHub.
- Confirm that the deployment directory exists before uploading.
- Use prepared statements to protect database queries against SQL injection.

## Learning Outcomes

After completing this workshop, you should be able to:

- Connect PHP applications to MySQL.
- Configure database connections.
- Execute CRUD operations.
- Run a local PHP development server.
- Transfer project files to a remote college server using SCP.

---

**Project:** BrainBridge – Student Learning Resource Platform  
**Workshop:** Week 4 – Connect and CRUD  
**Developer:** Kailash Prasad Shah
