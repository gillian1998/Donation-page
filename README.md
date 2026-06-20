# DonateForMe — Personal Fundraising Platform

A full-stack web application for personal fundraising campaigns. Visitors can browse campaigns and make donations. Admins can create, edit, and delete campaigns, and view all donations.

**Assignment:** WebDev2 Retake (Inholland University)  
**Built with:** Vue 3, Pinia, Tailwind CSS, PHP, MySQL, Docker

---

## 📦 Prerequisites

You need to have installed on your machine:

- **Docker** (https://www.docker.com/products/docker-desktop)
- **Docker Compose** (usually included with Docker Desktop)
- **Node.js** v20.19.0 or >=22.12.0 (for frontend)
- **Git**

---

## 🚀 Quick Start (Docker - Recommended)

### 1. Clone the Repository
```bash
git clone <repository-url>
cd Donation-page
```

### 2. Start the Backend (Docker)
```bash
cd backend
docker-compose up
```

This starts:
- **PHP-FPM** (backend API)
- **Nginx** (web server on http://localhost)
- **MariaDB** (database on localhost:3306)
- **phpMyAdmin** (database UI on http://localhost:8080)

### 3. Initialize the Database (in another terminal)
```bash
cd backend
docker-compose exec php php setup-db.php
```

Expected output:
```
✓ Database 'developmentdb' exists or created
✓ Tables created and sample data inserted
✓ Database setup completed successfully!
```

### 4. Start the Frontend (in another terminal)
```bash
cd frontend
npm install
npm run dev
```

The frontend will start on **http://localhost:5173**

### 5. Open the Application
- **Frontend:** http://localhost:5173
- **Backend API:** http://localhost
- **phpMyAdmin:** http://localhost:8080 (optional)

---

## 🔑 Default Login Credentials

**Admin Account:**
- Email: `admin@donation.com`
- Password: `admin123`

**Test as Donor:**
- No login needed
- Click "Campaigns" to browse and make donations
- Use any email to submit a donation

---

## 📋 Environment Variables

Backend environment variables are set in `backend/docker-compose.yml`:

```yaml
DB_HOST: mysql
DB_NAME: developmentdb
DB_USER: root
DB_PASSWORD: secret123
DB_PORT: 3306
SECRET_KEY: your-secret-key-change-this-in-production
TOKEN_EXPIRATION_HOURS: 24
```

Frontend configuration is in `frontend/src/config.js`:
- `apiDomain: http://localhost` (points to backend)

---

## 🏗️ Project Structure

```
Donation-page/
├── backend/
│   ├── app/
│   │   ├── public/
│   │   │   └── index.php           # API entry point (FastRoute dispatcher)
│   │   └── src/
│   │       ├── Controllers/        # Request handlers (Auth, Campaign, Donation)
│   │       ├── Services/           # Business logic (Auth, Campaign, Donation)
│   │       ├── Repositories/       # Data access layer
│   │       ├── Models/             # Data models
│   │       ├── Framework/          # Base Controller class
│   │       ├── database.sql        # Database schema + sample data
│   │       └── config.php          # Environment config
│   ├── docker-compose.yml
│   ├── nginx.conf
│   ├── PHP.Dockerfile
│   └── setup-db.php                # Database initialization script
│
└── frontend/
    ├── src/
    │   ├── pages/                  # Vue page components
    │   │   ├── AdminPage.vue       # Admin dashboard (campaigns + donations)
    │   │   ├── LoginPage.vue
    │   │   ├── CampaignPage.vue
    │   │   ├── CampaignDetailPage.vue
    │   │   ├── MyDonationsPage.vue
    │   │   └── LandingPage.vue
    │   ├── components/
    │   │   └── Navbar.vue
    │   ├── stores/
    │   │   └── auth.js             # Pinia auth store (JWT token + user)
    │   ├── router/
    │   │   └── index.js            # Vue Router with auth guard
    │   ├── utils/
    │   │   └── axios.js            # Axios instance (auto-adds Bearer token)
    │   ├── config.js               # API configuration
    │   └── main.js
    ├── package.json
    ├── vite.config.js
    └── tailwind.config.js
```

---

## 🔌 API Endpoints

All endpoints return JSON. Authentication endpoints use JWT tokens.

### Campaigns
```
GET    /campaigns              List all campaigns (public)
GET    /campaigns/{id}         Get campaign details (public)
POST   /campaigns              Create campaign (admin only)
PUT    /campaigns/{id}         Update campaign (admin only)
DELETE /campaigns/{id}         Delete campaign (admin only)
```

### Donations
```
GET    /campaigns/{id}/donations    Get donations for a campaign (public)
POST   /campaigns/{id}/donations    Create donation (public)
GET    /donations                   Get all donations (admin only)
GET    /donations/my                Get user's own donations (requires token + email match)
DELETE /donations/{id}              Delete donation (admin only)
```

### Authentication
```
POST /auth/login                Login with email + password
POST /auth/register             Register new user (role: "user")
GET  /auth/me                   Get current user from token
```

**Example: Create a Campaign (admin only)**
```bash
curl -X POST http://localhost/campaigns \
  -H "Authorization: Bearer <JWT_TOKEN>" \
  -H "Content-Type: application/json" \
  -d '{
    "title": "My Campaign",
    "description": "Help me with...",
    "goal_amount": 1000.00,
    "is_active": true
  }'
```

---

## 📱 Features

### Public (No Login Required)
- ✅ Browse all active campaigns
- ✅ View campaign details and progress
- ✅ See donations for each campaign
- ✅ Submit a donation with name, email, amount, and message

### Admin (Login Required)
- ✅ **Campaigns Management:**
  - Create new campaigns
  - Edit campaign details (title, description, goal, status)
  - Delete campaigns
  - View all campaigns with current funding progress

- ✅ **Donations Management:**
  - View all donations
  - Filter donations by campaign
  - Paginate through donations (10 per page)
  - Delete donations

### User (After Registration)
- ✅ View your own donations
- ✅ Login/Logout

---

## 🔐 Security Features

- **JWT Authentication:** All admin endpoints verify JWT token
- **Role-Based Access Control:** Backend enforces admin role for protected endpoints
- **Password Hashing:** Bcrypt (PHP password_hash/verify)
- **Frontend Auth Guard:** Vue Router prevents access to `/admin` for non-admins
- **CORS:** Only accepts requests from localhost:5173
- **Error Messages:** Generic error messages (don't leak sensitive info)

---

## 🧪 Testing Flows

### Test 1: Public Donation Flow
1. Open http://localhost:5173
2. Click "Campaigns"
3. Click on a campaign
4. Fill the donation form (any email)
5. Submit
6. Check that donation appears in the donations list below

### Test 2: Admin Campaigns Management
1. Open http://localhost:5173/login
2. Login with `admin@donation.com` / `admin123`
3. Click "Admin" in navbar
4. Click "Manage Campaigns" tab
5. Click "+ Add Campaign"
6. Fill the form and create
7. Click "Edit" to modify
8. Click "Delete" to remove (with confirmation)

### Test 3: Admin Donations Management
1. In Admin Dashboard, click "Manage Donations" tab
2. View all donations
3. Use the dropdown to filter by campaign
4. Click "Previous/Next" to test pagination
5. Click "Delete" to remove a donation

### Test 4: Logout & Redirect
1. Click "Logout" in navbar
2. Try accessing http://localhost:5173/admin
3. Should redirect to home page

---

## 🐛 Troubleshooting

### Docker containers won't start
```bash
# Remove all containers and volumes
docker-compose down -v

# Start fresh
docker-compose up
```

### Database setup fails
```bash
# Check if MySQL is ready (wait ~10 seconds after starting containers)
docker-compose exec php php setup-db.php

# If still fails, check logs
docker-compose logs mysql
```

### Frontend can't connect to backend
- Ensure backend is running: `http://localhost` should respond
- Check that `frontend/src/config.js` has correct API domain
- Check browser console for CORS errors

### Port already in use
```bash
# Find what's using port 80, 3306, 5173
lsof -i :80
lsof -i :3306
lsof -i :5173

# Change ports in docker-compose.yml or kill the process
```

### phpMyAdmin access
- URL: http://localhost:8080
- Server: `mysql`
- Username: `root`
- Password: `secret123`

---

## 📚 Database Schema

### `users` table
```
id (INT, PK, AUTO_INCREMENT)
email (VARCHAR, UNIQUE)
password_hash (VARCHAR, bcrypt)
role (ENUM: 'admin', 'user')
created_at (TIMESTAMP)
```

### `campaigns` table
```
id (INT, PK, AUTO_INCREMENT)
title (VARCHAR)
description (TEXT)
goal_amount (DECIMAL)
current_amount (DECIMAL, default 0)
is_active (TINYINT, default 1)
created_at (TIMESTAMP)
```

### `donations` table
```
id (INT, PK, AUTO_INCREMENT)
campaign_id (INT, FK → campaigns.id)
donor_name (VARCHAR)
donor_email (VARCHAR)
amount (DECIMAL)
message (TEXT)
status (ENUM: 'pending', 'paid', 'failed', default 'paid')
created_at (TIMESTAMP)
```

---

## 🛑 Stopping the Application

### Stop Backend
```bash
cd backend
docker-compose down
```

### Stop Frontend
In the frontend terminal, press `Ctrl+C`

### Clean Up Everything
```bash
# Remove containers, volumes, and images
docker-compose down -v
```

---

## 📝 Sample Data

The database is seeded with:

**Admin User:**
- Email: `admin@donation.com`
- Password: `admin123`

**Sample Campaigns:**
1. "Help Me Graduate" - Goal: €2000, Raised: €350
2. "New Laptop Fund" - Goal: €800, Raised: €120
3. "Study Abroad Trip" - Goal: €3500, Raised: €0

**Sample Donations:**
- Sophie van den Berg donated €100 to "Help Me Graduate"
- Liam de Vries donated €250 to "Help Me Graduate"
- Emma Jansen donated €120 to "New Laptop Fund"
- Baddie donated €10 to the platform

---

## 🚀 Deployment Notes

This setup is for **local development only**. For production:

1. Change `SECRET_KEY` in docker-compose.yml
2. Update database credentials
3. Set `DOMAIN` to actual domain
4. Build frontend: `npm run build`
5. Use proper web server (nginx/Apache) with SSL
6. Move database to managed service (AWS RDS, etc.)
7. Use environment file (.env) instead of hardcoded credentials

---

## 📖 Learn More

- **Vue 3:** https://vuejs.org
- **Pinia:** https://pinia.vuejs.org
- **Vue Router:** https://router.vuejs.org
- **Tailwind CSS:** https://tailwindcss.com
- **PHP:** https://www.php.net
- **FastRoute:** https://github.com/nikic/FastRoute
- **Firebase JWT:** https://github.com/firebase/php-jwt

---

## 📄 License

This project is for educational purposes (WebDev2 Assignment at Inholland University).

---

## ❓ Questions?

Check the `/backend/README.md` for API-specific documentation.

For assignment-related questions, contact your instructor.

---

**Last Updated:** June 2026  
**Assignment Status:** Submitted
