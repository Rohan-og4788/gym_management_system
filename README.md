# 🏋️ Gym Management System

A modern and efficient Gym Management System designed to simplify gym operations, member management, trainer management, and membership tracking. This web application helps gym owners and administrators manage daily activities seamlessly through an intuitive dashboard.

---

## 🚀 Features

### 👥 Member Management

* Add new members
* Update member details
* View member records
* Delete member accounts
* Search and filter members

### 💳 Membership Management

* Create membership plans
* Track membership status
* Membership renewal reminders
* Payment tracking

### 🏋️ Trainer Management

* Add and manage trainers
* Assign trainers to members
* Track trainer information

### 📅 Attendance Tracking

* Member check-in/check-out
* Attendance history
* Daily attendance reports

### 💰 Payment Management

* Record member payments
* Payment history
* Due payment tracking
* Revenue monitoring

### 📊 Dashboard & Reports

* Total Members
* Active Memberships
* Monthly Revenue
* Attendance Statistics
* Gym Performance Overview

### 🔐 Authentication & Security

* Secure Login System
* Role-Based Access Control
* Protected Routes
* Password Encryption

---

## 🛠️ Tech Stack

### Frontend

* React.js
* TypeScript
* Tailwind CSS
* Vite
* Axios

### Backend

* Node.js
* Express.js
* TypeScript

### Database

* MongoDB / PostgreSQL

### Authentication

* JWT (JSON Web Tokens)
* bcrypt

### Tools

* Git & GitHub
* Postman
* VS Code

---

## 📂 Project Structure

```bash
gym-management-system/
│
├── frontend/
│   ├── src/
│   │   ├── components/
│   │   ├── pages/
│   │   ├── hooks/
│   │   ├── services/
│   │   └── assets/
│   │
│   └── package.json
│
├── backend/
│   ├── src/
│   │   ├── controllers/
│   │   ├── routes/
│   │   ├── models/
│   │   ├── middleware/
│   │   └── config/
│   │
│   └── package.json
│
├── screenshots/
├── README.md
└── .gitignore
```

---

## 🌐 Live Demo

🔗 Live Website: https://your-live-demo-link.com

---

## 🎥 Demo Video

▶️ Watch Project Demo:

https://your-demo-video-link.com

---

## 📸 Screenshots

### 🏠 Dashboard

![Dashboard](./screenshots/dashboard.png)

### 👥 Member Management

![Members](./screenshots/members.png)

### 💳 Membership Plans

![Membership](./screenshots/membership.png)

### 🏋️ Trainer Management

![Trainers](./screenshots/trainers.png)

### 📊 Reports & Analytics

![Reports](./screenshots/reports.png)

---

## ⚙️ Installation

### Clone Repository

```bash
git clone https://github.com/your-username/gym-management-system.git
```

### Navigate to Project

```bash
cd gym-management-system
```

### Install Frontend Dependencies

```bash
cd frontend
npm install
```

### Install Backend Dependencies

```bash
cd ../backend
npm install
```

### Configure Environment Variables

Create a `.env` file inside the backend folder:

```env
PORT=5000

MONGO_URI=your_database_connection_string

JWT_SECRET=your_secret_key

CLIENT_URL=http://localhost:5173
```

### Start Backend Server

```bash
npm run dev
```

### Start Frontend Server

```bash
cd ../frontend
npm run dev
```

---

## 📡 API Endpoints

### Authentication

```http
POST /api/auth/register
POST /api/auth/login
```

### Members

```http
GET    /api/members
POST   /api/members
PUT    /api/members/:id
DELETE /api/members/:id
```

### Trainers

```http
GET    /api/trainers
POST   /api/trainers
PUT    /api/trainers/:id
DELETE /api/trainers/:id
```

### Memberships

```http
GET    /api/memberships
POST   /api/memberships
PUT    /api/memberships/:id
DELETE /api/memberships/:id
```

---

## 🎯 Future Enhancements

* 📱 Mobile Application
* 🔔 SMS & Email Notifications
* 💳 Online Payment Gateway
* 🤖 AI-Based Fitness Recommendations
* 📈 Advanced Analytics Dashboard
* 📅 Workout Scheduling
* 🍎 Diet Plan Management
* 🏆 Fitness Progress Tracking

---

## 🤝 Contributing

Contributions are welcome!

1. Fork the repository
2. Create a new branch

```bash
git checkout -b feature/new-feature
```

3. Commit your changes

```bash
git commit -m "Added new feature"
```

4. Push your branch

```bash
git push origin feature/new-feature
```

5. Open a Pull Request

---

## 👨‍💻 Author

**Rohan Vyavahare**

* GitHub: https://github.com/Rohan-og4788

---

## 📜 License

This project is licensed under the MIT License.

---

## ⭐ Support

If you found this project helpful, please consider giving it a ⭐ on GitHub.

It motivates future development and helps others discover the project.
