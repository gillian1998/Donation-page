# DonateForMe — Donation Platform (Demonstration)

A full-stack donation app where visitors browse campaigns and donate, and admins manage campaigns and donations.

**Tech:** Vue 3 · Pinia · Tailwind · PHP · MySQL · Docker  
**Assignment:** WebDev2 Retake (Inholland)

> **Scope:** This is a demonstration project built for the WebDev2 assignment. Donations are
> recorded but not actually charged, in a fully finished version the donation flow would integrate
> the **Mollie** payment API (create a payment, then confirm the donation via Mollie's webhook).
> The database already includes a `mollie_payment_id` field for this purpose.

---

## 🔑 Login Credentials

**Admin Account:**
- Email: `admin@donation.com`
- Password: `admin123`

**User Account:**
- Email: `user@donation.com`
- Password: `user123`

---

## 🚀 Quick Start

**Requirements:** Docker, Node.js 20+

**Step 1: Start Backend (Terminal 1)**
```bash
cd backend
docker-compose up
```
Wait for "Listening on port 80" message (takes ~30 seconds).

**Step 2: Start Frontend (Terminal 2)**
```bash
cd frontend
npm install
npm run dev
```

**Step 3: Open in Browser**
- Frontend: http://localhost:5173
- Admin panel: http://localhost:5173/login
- Backend API: http://localhost
- Database UI: http://localhost:8080 (phpMyAdmin)

---

## ✨ Features

**Public (no login):**
- Browse campaigns
- View campaign progress
- Donate with name, email, amount, message

**Public (with login):**
- Browse campaigns
- View campaign progress
- View campaigns you donated to
- Donate user info

**Admin (login required):**
- Create, edit, delete campaigns
- View all donations
- Filter & paginate donations

---

## 🔌 API Endpoints

```
GET    /campaigns              List campaigns (public)
POST   /campaigns              Create (admin)
PUT    /campaigns/{id}         Update (admin)
DELETE /campaigns/{id}         Delete (admin)

POST   /campaigns/{id}/donations    Donate (public)
GET    /donations              List (admin)

POST   /auth/login             Login
```

---

## 🏗️ Project Structure

```
backend/        PHP API, MySQL, Docker
frontend/       Vue 3, Pinia, Router, Tailwind
```

**Backend:** Controllers, Services, Repositories, Models  
**Frontend:** Pages, Components, Stores, Router

---

## 🔐 Security

- JWT authentication for admin endpoints
- Role-based access control (admin/user)
- Bcrypt password hashing
- CORS configured for localhost:5173

---

## 📚 Database

- **campaigns:** id, title, description, goal_amount, current_amount, image_url
- **donations:** id, campaign_id, donor_name, donor_email, amount, message, status
- **users:** id, email, password_hash, role

Database auto-initializes with sample data on first docker-compose up.

---

