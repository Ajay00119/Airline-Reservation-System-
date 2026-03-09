# ✈️ Fly Ease – Simplified Airline Reservation System

Fly Ease is a web-based Airline Reservation System designed to simplify airline ticket booking for modern travelers.  
The system allows users to search flights, book tickets, complete payment, and generate ticket confirmations.  
It also includes an Emergency Ticket Booking feature for urgent travel situations. :contentReference[oaicite:0]{index=0}

---

## 📌 Features

- Search flights by source, destination, and date  
- Book airline tickets with passenger details  
- Integrated payment system  
- Automatic ticket generation with unique Ticket ID  
- Emergency ticket booking support  
- Real-time flight availability  
- Booking data stored securely in PostgreSQL  
- Downloadable ticket after successful booking  

---

## 🛠️ Technologies Used

### Frontend
- HTML  
- CSS  
- JavaScript  

### Backend
- PHP  

### Database
- PostgreSQL  

### Server Environment
- XAMPP / Apache Server  :contentReference[oaicite:1]{index=1}

---

## 🏗️ Project Architecture

The project follows Three-Tier Architecture:

- **Presentation Layer** → HTML, CSS, JavaScript  
- **Application Layer** → PHP Backend  
- **Data Layer** → PostgreSQL Database  

This architecture improves scalability and maintainability. :contentReference[oaicite:2]{index=2}

---

## 📂 Modules

### 1. Homepage
Users can:
- Select departure location  
- Select destination  
- Choose travel date  
- Select ticket type  

### 2. Flight Booking
Users enter:
- Passenger Name  
- Passport ID  
- Mobile Number  
- Email  

### 3. Payment Module
Integrated payment fields:
- Card Type  
- Card Number  
- Expiry Date  
- CVV  
- Billing Address  

### 4. Booking Success Page
Displays:
- Ticket ID  
- Flight ID  
- Download Ticket Option  :contentReference[oaicite:3]{index=3}

---

## ⚙️ Installation Guide

### Step 1: Clone Repository

```bash
git clone https://github.com/yourusername/fly-ease-airline-reservation-system.git
```

### Step 2: Move Project to XAMPP htdocs

```bash
C:\xampp\htdocs\fly-ease
```

### Step 3: Start XAMPP Services

Start:
- Apache  
- PostgreSQL  

### Step 4: Create Database

Database Name:

```sql
airline
```

### Step 5: Configure Database Connection

Update database credentials in PHP file:

```php
$host = "localhost";
$port = "5432";
$dbname = "airline";
$user = "postgres";
$password = "your_password";
```

### Step 6: Run Project

Open browser:

```bash
http://localhost/fly-ease
```

---

## 📊 Database Tables

### Flight Details Table
Stores:
- Flight ID  
- Source  
- Destination  
- Travel Date  
- Ticket Type  
- Price  

### Booking Table
Stores:
- Passenger Details  
- Payment Details  
- Ticket ID  
- Booking Status  :contentReference[oaicite:4]{index=4}

---

## 🔒 Security Features

- Input validation  
- Prepared SQL queries  
- Secure payment handling  
- Transaction safety  

---

## 🚀 Future Enhancements

- AI-based flight recommendations  
- Dynamic pricing  
- Mobile application  
- Blockchain-based ticket verification  
- Real-time baggage tracking  :contentReference[oaicite:5]{index=5}

---
