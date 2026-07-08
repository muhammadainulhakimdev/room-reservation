# Room Reservation System

A web-based Room Reservation System built using CodeIgniter 4 that allows customers to reserve rooms while enabling managers to manage room availability and reservation requests efficiently.

---

## 📌 Overview

This project was developed as part of a college assignment to demonstrate the implementation of a room reservation management system using the MVC architecture provided by CodeIgniter 4.

The application supports authentication, room management, reservation processing, and role-based access control for customers and managers.

---

## ✨ Features

### Authentication

- User Login
- User Registration
- Session Authentication
- Logout

### Customer

- View available rooms
- Create room reservations
- View reservation history
- Check reservation status

### Manager

- Manage room data
- View reservation requests
- Approve or reject reservations
- Manage customer reservations

### System

- Role-based Access Control
- Database Migration
- Database Seeder
- MVC Architecture
- Session Management

---

## 🛠 Tech Stack

| Technology | Description |
|------------|-------------|
| PHP | Backend Programming Language |
| CodeIgniter 4 | PHP Framework |
| MySQL | Database |
| Bootstrap | User Interface |
| HTML5 | Markup |
| CSS3 | Styling |
| JavaScript | Client-side Interaction |

---

## 📂 Project Structure

```
app/
├── Controllers/
├── Models/
├── Views/
├── Config/
├── Database/
│   ├── Migrations/
│   └── Seeders/
├── Filters/

public/

writable/
```

---

## 🗄 Database

The application uses CodeIgniter 4 Migration and Seeder features for database management.

Main entities include:

- Manager
- Customer
- Room
- Reservation

---

## 🚀 Installation

### Clone Repository

```bash
git clone https://github.com/yourusername/reservation_room.git
```

### Enter Project Directory

```bash
cd reservation_room
```

### Install Dependencies

```bash
composer install
```

### Copy Environment File

```bash
cp env .env
```

### Configure Database

Open `.env` and update:

```env
database.default.hostname = localhost
database.default.database = your_database
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
```

### Run Migration

```bash
php spark migrate
```

### Run Seeder

```bash
php spark db:seed DatabaseSeeder
```

### Start Development Server

```bash
php spark serve
```

Visit

```
http://localhost:8080
```

---

## 📸 Screenshots

### Login Page

(Add Screenshot)

### Dashboard

(Add Screenshot)

### Room Management

(Add Screenshot)

### Reservation Management

(Add Screenshot)

---

## 🎯 Learning Objectives

During this project, I learned how to:

- Implement MVC Architecture
- Build CRUD operations
- Design relational databases
- Implement authentication and authorization
- Use CodeIgniter 4 Migration & Seeder
- Manage sessions securely
- Develop role-based web applications

---

## 📖 Future Improvements

- Search functionality
- Pagination
- Dashboard statistics
- Email notification
- Responsive UI improvements
- Reservation calendar
- Room availability checking

---

## 👨‍💻 Author


Muhammad Ainul Hakim

GitHub:
https://github.com/muhammadainulhakimdev
