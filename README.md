# 🩸 BloodBridge — Donor Network

Dynamic website built with **HTML, PHP, CSS, JavaScript, MySQL**.

## Setup (XAMPP)

1. Copy the `bloodbridge` folder into `C:\xampp\htdocs\`
2. Start **Apache** and **MySQL** in XAMPP Control Panel
3. Open phpMyAdmin → **Import** → select `database.sql` → Go
4. Visit `http://localhost/bloodbridge/`

**Admin login:** `admin@bloodbridge.pk` / `admin123` (change after first login)

## Pages

| File | Purpose |
|---|---|
| `index.php` | Home — live stats, urgent requests, how-it-works |
| `register.php` | Donor registration (server + JS validation) |
| `login.php` / `logout.php` | Donor + admin login (password hashing) |
| `search.php` | Find donors by blood group + city, eligibility badges |
| `request-blood.php` | Post blood request, instant donor-match count |
| `dashboard.php` | Eligibility widget (90-day rule), log donations, badges, matching requests, camp volunteering, history |
| `camps.php` | Upcoming blood camps |
| `admin.php` | Analytics (donors per group, monthly trend, shortage alerts), manage requests & donors |

## Features

- Donor registration with eligibility rules (18–65 yrs, 50+ kg)
- 90-day donation gap enforcement + next-eligible-date calculator
- Donor badges (Bronze → Silver → Gold → Platinum)
- Urgent/Critical request highlighting with pulse animation
- Instant matching-donor count when a request is posted
- Availability toggle, donation history log
- Blood camp listing + volunteer registration
- Admin analytics: shortage alerts, monthly donation trends
- Prepared statements + password hashing (security)
- Dark theme: red shades, black, blue, grey
