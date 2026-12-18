# 🩸 BloodBridge — Blood Donor Network

A dynamic web application that connects blood donors with patients in need.
Donors register with their blood group and city; anyone can search for
available donors, post emergency blood requests, and join blood donation
camps — with the system automatically tracking who is eligible to donate
(90-day rule).

**Web Technologies Term Project** · BSCS 5th Semester · University of Sargodha

**Developed by:** Sabeen Akhtar (BSCS51F24S038)

---

## ✨ Features

- **Donor registration & authentication** — session-based login, passwords
  hashed with `password_hash()` (bcrypt), full client + server validation
- **Find donors** — search by blood group and city with **jQuery AJAX live
  search** (results update without page reload) and "Eligible Now" badges
- **Emergency blood requests** — post requests with urgency levels
  (Normal / Urgent / Critical), instant matching-donor count
- **Donor dashboard** — eligibility countdown (last donation + 90 days),
  log donations, Bronze → Platinum badges, availability toggle, matching
  urgent requests, camp volunteering, donation history
- **Blood camps** — upcoming camps with volunteer registration
- **Admin panel** — analytics (donors per blood group, monthly donations),
  low-stock shortage alerts, request fulfilment, donor management
- **Security** — prepared statements everywhere (SQL-injection safe),
  output escaping, protected pages

## 🛠 Tech Stack

| Layer | Technology |
|---|---|
| Frontend | HTML5, CSS3 (responsive, animations), JavaScript, jQuery (AJAX) |
| Backend | PHP (MySQLi, sessions) |
| Database | MySQL — 6 normalized tables with foreign-key relationships |
| Server | Apache (XAMPP / WAMP) |

## 🚀 How to Run (XAMPP)

1. Extract the project and copy the `BloodBridge` folder into `C:\xampp\htdocs\`
2. Start **Apache** and **MySQL** from the XAMPP Control Panel
3. Open `localhost/phpmyadmin` → **Import** → select `database.sql` → **Go**
   (creates the database, tables, and sample data: 10 donors, 4 requests, 2 camps)
4. Open **`localhost/BloodBridge`** in your browser

## 🔑 Demo Accounts

| Role | Email | Password |
|---|---|---|
| Donor (Gold badge) | ahmed@test.com | password |
| Donor (Platinum badge) | zainab@test.com | password |
| Admin | admin@bloodbridge.pk | admin123 |

## 📁 Project Structure

```
BloodBridge/
├── index.php            Home page — live stats, urgent requests
├── register.php         Donor registration
├── login.php            Donor + admin login
├── search.php           Find donors (jQuery AJAX live search)
├── request-blood.php    Post & view blood requests
├── dashboard.php        Donor dashboard
├── camps.php            Blood camps
├── admin.php            Admin panel & analytics
├── database.sql         Database schema + sample data
├── includes/            config.php · header.php · footer.php
├── css/style.css        Design system
└── js/                  main.js · jquery.min.js
```

See `CODE_GUIDE.md` for a plain-language explanation of every file.

## 📄 License

This project is licensed under the [MIT License](LICENSE).
