# FlowDesk — Mini CRM & Activity Feed

FlowDesk is a Customer Relationship Management (CRM) application with a live activity feed, note-taking timeline, contact management, and token-based authentication built using Laravel 12, MySQL, and Tailwind CSS.

---

## 🛠 Tech Stack

- **Backend:** PHP 8.2+ / Laravel 12 (REST API via Laravel Sanctum)
- **Database:** MySQL
- **Frontend:** Single-page Blade View (HTML5, Tailwind CSS CDN, Lucide Icons, Vanilla JavaScript Fetch API)
- **Authentication:** Bearer Token (Sanctum)

---

## 🚀 Features

- **Authentication:** User registration, login, logout, and protected API routes (`/auth/register`, `/auth/login`, `/auth/logout`, `/auth/me`).
- **Contact Management:** Full CRUD operations on contacts with name, email, company, and pipeline statuses (`lead`, `active`, `churned`).
- **Live Search & Filter:** Instant search by name or email with status filtering.
- **Notes Timeline:** Chronological timeline of contact-specific notes with inline creation and deletion.
- **Tagging System:** Many-to-many relationship allowing tags (e.g., `high-value`, `follow-up`) to be attached or detached from contacts.
- **Live Activity Feed:** Automatic real-time tracking of system events (contact updates, notes, tags) using Laravel Model Observers.

---

## 📋 Prerequisites

Ensure you have the following installed on your local environment:

- [PHP >= 8.2](https://www.php.net/)
- [Composer](https://getcomposer.org/)
- [MySQL](https://www.mysql.com/) (or XAMPP / MariaDB)

---

## ⚙️ Installation & Setup

### 1. Clone or Extract the Project
```bash
git clone <your-repository-url>
cd flowdesk
