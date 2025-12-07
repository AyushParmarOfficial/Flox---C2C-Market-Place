# FLOX – C2C Marketplace

FLOX is a **Customer-to-Customer (C2C) marketplace platform** that enables users to **buy and sell old or used products** securely.  
The platform focuses on **direct user interaction, secure real-time communication, and a token-based selling model**.

> ⚠️ **Important Note**  
> This project is part of a **college group project** and also my **first major full-stack project**.  
> The project may not follow perfect file structure or industry-level architecture, but it provided deep hands-on learning in **full-stack development, real-time communication, and system security**.

---

## 🚀 Project Objective

- Build a C2C platform for used-product trading  
- Enable safe and private buyer–seller communication  
- Implement a token-based product listing system  
- Learn and apply full-stack development concepts  

---

## ✨ Features Overview

 ✅ Buy and sell old/used products  
 ✅ User authentication system  
 ✅ Add and manage own products  
 ✅ Category-based product display  
 ✅ Real-time chat system between users  
 ✅ End-to-end encrypted messaging  
 ✅ Free product listing (first 2 products)  
 ✅ Token-based selling system  
 ✅ Admin panel for platform management  
 ✅ Revenue generation via tokens and advertisements  

---

## 🔍 Detailed Feature Explanation

### 🛒 Buy & Sell Products

FLOX allows users to list and browse used products directly on the platform.

- Sellers can upload products with:
  - Product name
  - Description
  - Price
  - Category
  - Product images
- Buyers can view all available products and contact sellers directly.
- This removes middlemen and supports a **true C2C ecosystem**.

---

### 👤 User Authentication (Login & Registration)

- Users must register to access key features.
- Login system ensures:
  - Secure access
  - Genuine user participation
  - Controlled product posting
- Implemented using PHP session-based authentication.

---

### 📦 Add & Manage Own Products

- Each user can:
  - Add new products
  - Edit or delete their listings
  - Track listed product count

#### 🆓 Free & Token-Based Product System
- First **2 products are free to sell**.
- After that, sellers must purchase tokens.
- Tokens are based on **number of products**, not time duration:
  - 1 product token
  - 5 product tokens
  - 10 product tokens
- Each product listing consumes one token.

This model ensures controlled listing and platform monetization.

---

### 🗂️ Category-Wise Product Display

- Products are categorized for better discoverability:
  - Electronics
  - Furniture
  - Fashion
  - Books
  - Others
- Category filters use optimized database queries.
- Improves user experience and navigation.

---

### 💬 Real-Time Chat System (Core Feature)

The chat system is the **most important feature of FLOX** and the area where I invested the most effort.

#### 🎯 Purpose
- Allow buyers and sellers to communicate directly
- Avoid sharing personal contact details
- Ensure privacy and data security

---

#### 🔐 End-to-End Encrypted Messaging

- Messages are encrypted before being stored in the database.
- Only sender and receiver can decrypt messages.
- Admins cannot read plain text messages.
- Encryption ensures:
  - Message privacy
  - Secure storage
  - Protection against data leaks

The logic is inspired by **WhatsApp-style secure messaging**.

---

#### ⚡ Real-Time Communication Flow

- Messages appear instantly without page refresh.
- Implemented using:
  - AJAX
  - jQuery polling techniques
- Ensures smooth and continuous chat experience.

---

#### 🧠 Chat Architecture

- Each chat session is linked with:
  - Buyer ID
  - Seller ID
- Chat starts only when a buyer shows interest in a product.
- Prevents random or spam messages.

---

#### 🛡️ Chat Security Measures

- Input sanitization to prevent:
  - SQL Injection
  - XSS attacks
- Users can chat only with involved parties.
- Chat history stored securely in MySQL.

---

#### 📱 Chat UI / Modal Design

- Chat opens in a modern modal interface.
- UI includes:
  - Sender/receiver aligned messages
  - Timestamps
- Built using HTML, CSS, and jQuery.

---

### 🧑‍💼 Admin Panel

The Admin Panel allows platform administrators to:

- Manage users (view, block, remove)
- Manage product listings
- Monitor token purchases
- Maintain platform safety and revenue flow

---

### 💰 Revenue Generation Model

FLOX generates revenue in two main ways:

#### 1️⃣ Token Sales
- Sellers purchase tokens to list products.
- One token equals one product listing.

---

## 🧑‍💻 My Role in the Project

I worked as a **Full-Stack Developer**, handling major responsibilities of the project.

### Responsibilities:
- Frontend UI/UX design  
- Backend logic and database handling  
- Admin panel design  
- Real-time chat system implementation  
- End-to-end encrypted messaging  
- Full-stack feature integration  

---

## 🛠️ Tech Stack

**Frontend**
- HTML  
- CSS  
- JavaScript  
- jQuery  

**Backend**
- PHP  

**Database**
- MySQL  

**Tools**
- XAMPP  
- Visual Studio Code  

---

## 📘 Learning Outcome

- Practical understanding of full-stack development  
- Implementation of real-time systems  
- Knowledge of secure message encryption  
- Experience with marketplace logic  
- Improved problem-solving and system design skills  

---

## 📌 Final Note

This project represents my **learning journey** in web development.  
While it may not be perfect, it demonstrates my ability to **design, develop, and integrate complex features**, especially **secure real-time chat systems**.

⭐ If you find this project useful, feel free to star the repository!
