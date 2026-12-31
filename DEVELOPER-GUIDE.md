# Real Victory Groups: naya design live karne ki guide

Yeh update aapke bheje hue Laravel 12 project (RVG-C.zip) par bana hai. PHP 8.3 aur MariaDB par us project ko chalakar test kiya gaya hai. Live server, asli SMTP aur Razorpay par test nahi hua.

## Yeh poora project hai

RVG-C.zip ka saara code, saare badlaav pehle se jude hue. Alag se koi file merge nahi karni.

Zip mein yeh jaan-boojhkar nahi hai:

| Kya | Kyun |
|---|---|
| `.env` | Aapki RVG-C.zip mein bhi nahi thi. Server wali `.env` hi rakhiye |
| `vendor` | RVG-C.zip mein bhi nahi tha. Server wala chalega, koi naya package nahi juda. Naye server par `composer install` |
| Purane logs, sessions aur cache | Code nahi hai, server khud banata hai |

`public/storage` mein RVG-C.zip banne tak ke uploads hain. **Live server ke `public/storage` aur `storage/app` ko isse mat badliye**, wahan uske baad ki photos aur resumes ho sakte hain.

### Live par lagane ka sabse chhota tareeka

1. Poore project aur database ka backup.
2. Live ki `.env`, `vendor`, `storage` aur `public/storage` chhodkar baaki files is zip se upar likh dijiye.
3. `.env` mein `RVG_ENQUIRY_EMAIL=realvictorygroups@gmail.com` aur `RVG_NEW_DESIGN=true` jodiye.
4. ```bash
   composer dump-autoload
   php artisan migrate --force
   php artisan optimize:clear
   php artisan view:cache
   ```
5. Neeche ki jaanch list poori kariye.

### Apne computer par chalana

```bash
composer install
cp .env.example .env      # phir database ka naam, user aur password bhariye
php artisan key:generate  # sirf naye setup par, live par kabhi nahi
php artisan migrate
php artisan serve
```

Suraksha aaj hi live karni ho aur poora design baad mein, to iske liye alag `RVG-LIVE-UPDATE.zip` ka `1-urgent-security-fix` folder hai.

---

## Bhaag 1: suraksha (is code mein lag chuki hai)

**Dikkat:** `routes/web.php` mein kai admin routes par login check nahi tha. Test copy par yeh hua:

- Bina login ke koi bhi enquiry delete kar saka, package ki kimat ₹1 kar saka, aur 99% chhoot wala payment link bana saka.
- Khud se register karne wala naya customer saari enquiries, payments, job applications aur leads dekh saka.
- `user/store`, `user/update`, `role/update` aur `user/permissions/{user}` par bhi permission check nahi tha, yaani koi login customer khud ko Super Admin bana sakta tha.

**Jaanch:** live karne ke baad incognito mein `/admin/purchases` kholiye. Login page aana chahiye.

**Uske baad zaroor dekhiye:**

- [ ] Users list mein koi anjaan Super Admin ya Admin to nahi.
- [ ] Packages ki kimatein sahi hain.
- [ ] Payment Links mein koi aisa link to nahi jo aapne nahi banaya.
- [ ] `super@admin.com` account live par hai to uska password badliye. `database/seeders/DatabaseSeeder.php` mein iska password `password` likha hai.
- [ ] `.env` mein `APP_ENV=production` aur `APP_DEBUG=false`.

**Staff ke liye:** ab har admin page wahi permission maangta hai jo menu mein us link ke liye thi. Kisi staff ko 403 dikhe to Super Admin se use woh permission dilwaiye. Permission ke naam `app/Http/Middleware/ProtectAdminArea.php` mein hain. Applications page ab `view careers` maangta hai.

---

## Bhaag 2: naya design

### 1. Pehle test subdomain par
Jaise `test.realvictorygroups.com`, alag database copy ke saath. Test subdomain par Google ke liye `noindex` apne aap lagta hai.

### 2. Backup
Poora project folder aur database, dono.

### 3. Files
Upar wala "sabse chhota tareeka" dekhiye. Hosting par `public` ka naam `public_html` ho to `public` ki files wahan jayengi.

Badli hui files (14):
`app/Http/Controllers/ContactController.php`, `app/Http/Controllers/HomeController.php`, `app/Mail/Contact.php`, `app/Providers/AppServiceProvider.php`, `bootstrap/app.php`, `config/services.php`, `public/.htaccess`, `routes/web.php`, `resources/views/component/{header,footer,main}.blade.php`, `resources/views/contact/{email,index}.blade.php`, `resources/views/layouts/navigation.blade.php`

Agar live server par in files mein RVG-C.zip ke baad koi badlaav hua hai to seedha replace mat kariye, pehle milaiye.

Nayi: `resources/views/rvg/`, `public/img/`, `public/face/`, `public/js/`, `public/css/`, `config/rvg.php`, `app/Support/PageSeo.php`, `app/Http/Middleware/`, `SiteController.php`, `MunshiController.php`, ek migration.

### 4. `.env` mein jodiye
```dotenv
RVG_ENQUIRY_EMAIL=realvictorygroups@gmail.com
RVG_NEW_DESIGN=true
```
Ek se zyada email chahiye to comma lagaiye. AI munshi baad mein chalu karna ho to `ANTHROPIC_API_KEY=` bhi. Key na ho to munshi saadharan jawab deta hai.

### 5. Email
Live `.env` ki purani SMTP setting hi chalegi. Pehle se email nahi aata to `MAIL_MAILER`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS` bhariye. `MAIL_MAILER=log` ho to email nahi jata. Gmail ho to App Password chahiye. Queue worker ki zaroorat nahi.

### 6. Commands
```bash
composer dump-autoload
php artisan migrate --force
php artisan optimize:clear
php artisan view:cache
```
Is migrate mein `website_trades` table banega. `2026_10_29_000001_allow_repeat_contact_enquiries` pehle nahi chala tha to woh bhi chalega. Woh zaroori hai, warna bina email wali enquiry save nahi hogi.

### 7. Nginx ho to
`.htaccess` kaam nahi karega. Bina www wale domain ka redirect server config mein lagaiye. Cloudflare mein yeh redirect pehle se ho to `.htaccess` wala hata dijiye.

---

## Jaanch ki list

- [ ] `/`, `/about`, `/service`, `/contact`, `/services/graphic-design`, `/free-tools` khulte hain
- [ ] `/packages`, `/project`, `/software`, `/blogs`, `/career` aur policy pages ka content pehle jaisa hai
- [ ] Contact aur homepage, dono form se test enquiry. Admin > Contact Messages mein dikhe aur email aaye (Spam bhi dekhiye)
- [ ] Admin mein package ki kimat badliye, homepage par "Jeweller" chunkar dekhiye ki badli
- [ ] Razorpay test mode mein ek payment
- [ ] `/jewellery-try-on` ka camera phone par (HTTPS zaroori)
- [ ] `/sitemap.xml` khulta hai
- [ ] `realvictorygroups.com` kholne par `www` wala khulta hai

## Kuch gadbad ho to

- **Sirf design wapas chahiye:** `.env` mein `RVG_NEW_DESIGN=false`, phir `php artisan optimize:clear`. Homepage, About, Services aur Contact turant purane ho jaate hain. Enquiry email aur suraksha bani rehti hai.
- **Poora wapas:** backup files wapas rakhiye aur `php artisan optimize:clear`. `website_trades` table rehne dijiye, koi nuksaan nahi.
- **Enquiry email nahi aaya:** `storage/logs/laravel.log` mein `Enquiry email failed` dhoondhiye. Enquiry admin panel mein phir bhi milegi.

---

## Kaun si cheez kahan se badalti hai

| Kya | Kahan |
|---|---|
| Packages ke naam, kimat, chalu/band | Admin > Packages (homepage par bhi badalta hai) |
| Blogs, projects, software, careers | Admin panel, pehle jaisa |
| SEO title aur description | Admin > SEO. 31-12-2026 ke baad save kiya record naye pages par lagta hai. `page_type`: `home`, `about`, `service`, `contact`, ya page ka pata jaise `gst-bill-maker` |
| Nayi service | Admin > Service Categories. Uska page purane design mein khulta hai |
| Naye pages ka text | `resources/views/rvg/<page>.blade.php`. English text aur usi tag ka `data-hi` (Hindi) dono badliye |
| Enquiry ka email | `.env` > `RVG_ENQUIRY_EMAIL` |
| Google Analytics ID | `public/js/rvg.js` aur `resources/views/component/main.blade.php` |

Dhyan rakhiye:

- Blade files mein `@verbatim`, `@endverbatim` aur `<?php ... ?>` mat hataiye.
- `/qr-menu-maker` ka pata kabhi mat badaliye. Chhape hue QR menu isi par khulte hain.
- Jewellery page ke sawaal-jawab mein package ki kimat likhi hui hai (`rvg/jewellery-marketing.blade.php`). Kimat badle to yahan bhi badliye.
- Festival ki tareekhein har saal: `rvg/festival-poster-maker.blade.php` mein `const FEST`.
- In pages ko full-page cache mat kariye.

## Aage ke liye sujhaav

- Admin ke delete abhi GET link se hote hain. Inhe POST/DELETE form banaiye.
- Resume `public/storage/resumes` mein save hote hain. Inhe private storage mein rakhiye.
- Privacy policy mein likhiye ki form se naam, phone aur email save hota hai aur Google Analytics use hota hai.
