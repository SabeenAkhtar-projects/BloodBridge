# BloodBridge — Code Explanation Guide (Viva ke liye)
Har file kia karti hai, simple alfaz me. Sir jo bhi file khulwaye, ye parh ke bata sakti ho.

---

## 1. database.sql — Database banana
- `CREATE TABLE` se tables bante hain: **donors** (donor ki info), **blood_requests** (patients ki requests), **camps** (blood camps), **donations** (donation history), **camp_volunteers** (camp registrations), **admins** (admin login).
- `PRIMARY KEY` = har row ki unique pehchan (id). `FOREIGN KEY` = do tables ko jorna (jaise donation kis donor ki hai).

## 2. includes/config.php — Sab se pehle chalne wali file
- `session_start()` — login yaad rakhne ke liye session shuru karta hai.
- `new mysqli(...)` — PHP ko MySQL database se connect karta hai.
- `is_logged_in()` — check karta hai ke donor login hai ya nahi.
- `esc()` — user ki likhi cheez ko safe karke page pe dikhata hai (security).
- `is_eligible()` — batata hai ke donor donate kar sakta hai ya nahi (last donation ko 90 din hue?).

## 3. includes/header.php / footer.php
- Har page ke upar (navbar) aur neeche (footer) wala hissa — ek hi jagah likha hai taake har page pe dobara na likhna pare. `require_once` se har page me shamil ho jata hai.

## 4. index.php — Home page
- Database se ginati (COUNT) nikal ke stats dikhata hai: kitne donors, kitni donations, kitni open requests.
- Urgent/Critical requests alag se dikhata hai.
- Upar wala search form `search.php` ko blood group aur city bhejta hai.

## 5. register.php — Donor registration
- Form se data leta hai, check karta hai: email sahi hai? age 18–65 hai? weight 50 kg se zyada hai?
- `password_hash()` — password ko secret code me badal ke save karta hai (asli password database me nahi jata).
- `INSERT INTO donors` — naya donor database me daalta hai.

## 6. login.php — Login
- Email se donor dhoondhta hai, `password_verify()` se password match karta hai.
- Sahi ho to `$_SESSION['donor_id']` me id save kar deta hai — yehi **authentication** hai.
- Wohi form admin ko bhi check karta hai (admins table).

## 7. logout.php
- `session_destroy()` — session khatam, user logout.

## 8. search.php — Donor search
- `SELECT ... WHERE blood_group = ? AND city LIKE ?` — sirf matching donors lata hai.
- Har donor pe "Eligible now" ya "Donated recently" badge lagta hai (90-din wala rule).
- **AJAX mode:** jab JavaScript `search.php?ajax=1` mangta hai to ye file header/footer ke baghair sirf results wala hissa bhejti hai — isi se live search baghair page reload ke chalti hai.

## 9. request-blood.php — Blood request
- Form se request `blood_requests` table me save hoti hai.
- Save hote hi matching donors gin ke batata hai: "itne donors is city me mojood hain".
- Neeche saari open requests cards ki surat me dikhti hain.

## 10. dashboard.php — Donor ka personal page
- Baghair login ke khulta hi nahi (login page pe bhej deta hai).
- Eligibility box: agli donation ki date khud calculate hoti hai (last date + 90 din).
- "Log Donation" — nayi donation save hoti hai, total count +1 ho jata hai.
- Badges: donations ki tadad pe Bronze/Silver/Gold/Platinum milta hai.
- Availability on/off aur camp volunteering bhi yahin se hota hai.

## 11. camps.php — Blood camps ki list (database se).

## 12. admin.php — Admin panel
- Sirf admin login se khulta hai.
- Charts ki jagah tables me analytics: kis blood group ke kitne donors, kis mahine kitni donations.
- Kisi group ke donors 3 se kam hon to "shortage alert" ata hai.
- Admin request ko "Fulfilled" mark kar sakta hai aur donor remove kar sakta hai.

## 13. css/style.css — Poora design (colors, layout, animations).

## 14. js/main.js — JavaScript
- Register form ki live checking (galat email/age pe foran error).
- Home page ke numbers 0 se gin ke barhte hain (count-up animation).
- Scroll karne pe cards ahista se zahir hote hain (reveal animation).
- Search me city likhne pe mashhoor shehron ke naam suggest hote hain.
- **jQuery AJAX live search:** blood group badalne ya city likhne par jQuery ka `$.ajax()` server se results mangwa ke `$('#searchResults').html(...)` se page ke sirf results wale hisse me daal deta hai (asynchronous communication — page reload nahi hota). jQuery library `js/jquery.min.js` me local rakhi hai, baghair internet ke bhi chalti hai.

---

## Sir ke aam sawal — tayyar jawab

**Q: Prepared statements kia hain?** (`prepare` + `bind_param`)
A: Database ko sawal bhejhne ka safe tareeqa. Pehle sawal ka dhacha bhejhte hain, phir data alag se — is se koi user ghalat input daal ke database ko nuqsan (SQL injection) nahi pohncha sakta.

**Q: Password database me kese save hota hai?**
A: Asli password save nahi hota. `password_hash()` usay ek lambe secret code (hash) me badal deta hai. Login pe `password_verify()` check karta hai ke diya gaya password usi hash se bana tha ya nahi.

**Q: Session kia hai?**
A: Server pe rakhi ek temporary yaad-dasht. Login ke baad user ki id session me save ho jati hai, taake har page pe dobara login na karna pare.

**Q: Database se data kese ata hai?**
A: `SELECT` query chalti hai → result rows me milta hai → PHP ka loop (`while`) har row ko HTML card/table me badal ke dikha deta hai.

**Q: Form ka data PHP tak kese pohnchta hai?**
A: Form `method="POST"` se data bhejta hai, PHP me `$_POST['fieldname']` se milta hai. Address bar me data bhejna ho (search) to `GET` aur `$_GET` use hota hai.
