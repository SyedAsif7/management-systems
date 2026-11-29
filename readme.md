# 🕌 AL-TAQWA INSTITUTE OF ISLAMIC STUDIES
### *Enterprise Islamic Learning Management System (LMS) & School Information System (SIS)*

<p align="center">
  <img src="public/assets/images/altaqwa-logo.png" alt="AL-TAQWA Institute Emblem" width="160" />
</p>

<p align="center">
  <b>Taleem (Sacred Knowledge) &bull; Tarbiyah (Character Mentorship) &bull; Tazkiyah (Spiritual Purification)</b><br>
  Official Portal: <a href="https://joinaltaqwa.com">https://joinaltaqwa.com</a> &bull; Admissions WhatsApp: <b>+91 90769 99639</b>
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-8.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel 8" />
  <img src="https://img.shields.io/badge/PHP-8.4-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.4" />
  <img src="https://img.shields.io/badge/MySQL-TiDB%20Cloud-00758F?style=for-the-badge&logo=mysql&logoColor=white" alt="TiDB Cloud MySQL" />
  <img src="https://img.shields.io/badge/Payments-Razorpay-02042B?style=for-the-badge&logo=razorpay&logoColor=white" alt="Razorpay" />
  <img src="https://img.shields.io/badge/PWA-Ready-5A0FC8?style=for-the-badge&logo=pwa&logoColor=white" alt="PWA Ready" />
</p>

---

## 📖 About AL-TAQWA

**AL-TAQWA Institute of Islamic Studies** is a full-featured, enterprise-grade Islamic educational platform and digital academy. Built on Laravel 8 and modern web technologies, the platform unites academic Islamic learning, spiritual habit cultivation, live interactive virtual classrooms, student retention tracking (Hifz & Tajweed), digital commerce (course enrollments & bookshop), and comprehensive institutional administration (SIS & CRM).

---

## 📸 Website & Platform Screenshots

### 1. Public Storefront & Homepage
*Dynamic hero banner, live Salah prayer times widget, Islamic ethos badges, value propositions, and global navigation.*
![AL-TAQWA Homepage Hero](docs/screenshots/01_homepage_hero.png)

---

### 2. Meet Our Scholars & Ustadhs (Unified Faculty Directory)
*Complete profiles of our scholars with qualifications, teaching experience, assigned programs, interactive bio modals, and 1-click WhatsApp batch enquiries.*
![Meet Our Scholars & Ustadhs](docs/screenshots/02_faculty_scholars.png)

---

### 3. Featured Academic Programs & Courses
*Catalog of 12 structured academic pathways ranging from beginner Noorani Qaida to 4-year Advanced Alima and Hifz diplomas.*
![Academic Courses](docs/screenshots/03_featured_courses.png)

---

### 4. Community Zikr & Durood Sharif Sanctuary
*Interactive digital Tasbeeh counter with live cloud persistence, audio haptics, daily milestone goals, and Taqwa Coins spiritual reward engine.*
![Zikr & Durood Sanctuary](docs/screenshots/04_zikr_sanctuary.png)

---

### 5. Multi-Role Authentication Portal
*Secure, fast sign-in with quick role-selection switches for Students, Teachers, and Institute Administrators.*
![Login Portal](docs/screenshots/05_login_portal.png)

---

### 6. Institutional Admin & SIS Dashboard
*Complete academic administration: student registers, course catalog, batch scheduling, marksheet generation, fee tracking, and Learner 360 CRM.*
![Admin Dashboard](docs/screenshots/06_admin_dashboard.png)

---

## ✨ Core Features & Modules

### 🎓 1. Academic & Student LMS
- **12 Islamic Academic Pathways:** Covering Tafseer, Tajweed, Noorani Qaida, Urdu reading, Arabic language, Tawheed & Aqeedah, Sunnah lifestyle, Hifz-ul-Qur'an, and the 4-year Alima course.
- **Instant 1-Click Enrollment:** Students can register in-modal without leaving the page and immediately enroll into subsidized programs.
- **Virtual Classrooms:** Direct integration for Google Meet and Zoom live lecture links with interactive timetables.
- **Sanad & Certificate Verification:** Public online certificate verification engine (`/verify-certificate`) for authentic student credentials.

### 📿 2. Spiritual Habit Engine & Taqwa Coins
- **Digital Zikr Tasbeeh:** Real-time counter for SubhanAllah, Alhamdulillah, Allahu Akbar, Astaghfirullah, and Durood Sharif.
- **Taqwa Coins System:** Students earn virtual reward coins for Zikr completions and course progress, which can be redeemed for course fee discounts (up to 20%).

### 👥 3. Unified Faculty System
- **Scholars & Ustadhs:** Single unified section featuring 7 certified scholars with biographies, assigned academic cohorts, and direct admission inquiries via WhatsApp (+91 90769 99639).

### 👨‍🏫 4. Teacher Portal
- **Attendance Register:** Daily session attendance taking with automated student records.
- **Academic Grading:** Tajweed oral recitation scores, written examination marks, and report card generation.
- **Study Materials & Homework:** Upload and assign lesson notes, audio homework recordings, and syllabus PDFs.

### ⚙️ 5. Institute Administration & SIS (School Information System)
- **Learners 360 CRM:** Centralized student database with lead status, batch enrollments, and payment history.
- **Fee & Payment Management:** Integrated support for Razorpay payment gateways, offline cash/UPI receipts, and accountant refund queue management.
- **Multi-Role Security:** Granular role-based access control (Super Admin, Admin, Teacher, Student, Parent, Accountant).
- **Progressive Web App (PWA):** Installable on Android, iOS, and desktop with service worker offline caching and quick launcher shortcuts.

---

## 🛠️ Technology Stack

| Layer | Technologies |
| :--- | :--- |
| **Backend Framework** | Laravel 8.x, PHP 8.2 / 8.4 |
| **Database** | MySQL 8.0 / TiDB Cloud Serverless Distributed SQL |
| **Frontend UI** | Blade Templating, Bootstrap 4, FontAwesome 5, Custom Gold/Emerald Islamic UI |
| **Payment Gateway** | Razorpay SDK (Cards, UPI, Netbanking, Wallets) |
| **Caching & Queue** | Database / Redis drivers |
| **Mobile & PWA** | Web App Manifest, Service Workers, Responsive Viewports |

---

## 🚀 Getting Started & Local Setup

### Prerequisites
- **PHP** >= 8.2 with PDO, OpenSSL, Mbstring, Tokenizer, XML, and cURL extensions.
- **Composer** >= 2.0
- **MySQL** >= 5.7 or **MariaDB** / **TiDB Cloud**

### Installation Steps

1. **Clone the repository:**
   ```bash
   git clone https://github.com/SyedAsif7/management-systems.git
   cd management-systems
   ```

2. **Install Composer dependencies:**
   ```bash
   composer install
   ```

3. **Configure Environment:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Update `.env` with database and app settings:**
   ```env
   APP_NAME="AL-TAQWA Institute"
   APP_ENV=local
   APP_DEBUG=true
   APP_URL=http://127.0.0.1:8000

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=altaqwa
   DB_USERNAME=root
   DB_PASSWORD=your_password

   # Razorpay Payment Gateway (Optional for paid enrollments)
   RAZORPAY_KEY=rzp_test_xxxxxxxxxxxx
   RAZORPAY_SECRET=xxxxxxxxxxxxxxxxxxxx
   ```

5. **Run Migrations & Seeders:**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

6. **Create Storage Symlink:**
   ```bash
   php artisan storage:link
   ```

7. **Start the Development Server:**
   ```bash
   php artisan serve --port=8080
   ```
   Open your browser at `http://127.0.0.1:8080`.

---

## 🔑 Default User Accounts (Post-Seed)

| Role | Username / Identity | Default Password | Permissions & Scope |
| :--- | :--- | :--- | :--- |
| **Super Admin** | `admin` / `admin@altaqwa.com` | `admin123` | Full root institutional control, system settings, staff management |
| **Teacher / Scholar**| `teacher` / `teacher@altaqwa.com` | `teacher123` | Assigned batch roster, lesson uploads, attendance, exam grading |
| **Talib (Student)** | `student` / `student@altaqwa.com` | `student123` | My Courses LMS, virtual classroom, digital tasbeeh, exams, certificates |
| **Accountant** | `accountant` | `secret` | Payment verification, manual receipts, fee refunds queue |

---

## 📞 Official Contact & Institutional Support

- **Academy Name:** AL-TAQWA Institute of Islamic Studies
- **Official Website:** [https://joinaltaqwa.com](https://joinaltaqwa.com) &bull; [altaqwauniversity.com](https://altaqwauniversity.com)
- **Admissions WhatsApp & Helpline:** **+91 90769 99639**
- **Official Email:** [officialaltaqwa@gmail.com](mailto:officialaltaqwa@gmail.com)
- **Motto:** *Centered around Taleem, Tarbiyah, and Tazkiyah.*

---

<p align="center">
  &copy; 2026 AL-TAQWA Institute of Islamic Studies. All Rights Reserved.
</p>
