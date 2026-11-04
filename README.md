# Minimalist Atelier • أتيليه مينيماليست
### Luxury Fashion E-Commerce Platform • متجر أزياء إلكتروني متكامل

[![Laravel 11](https://img.shields.io/badge/Laravel-11.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP 8.3](https://img.shields.io/badge/PHP-8.3-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![Filament v3](https://img.shields.io/badge/Filament-3.x-F59E0B?style=for-the-badge&logo=filament&logoColor=white)](https://filamentphp.com)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-3.x-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)](https://tailwindcss.com)
[![Tests Passing](https://img.shields.io/badge/Tests-22%20Passed-10B981?style=for-the-badge&logo=githubactions&logoColor=white)](#testing--quality)

---

## 📖 نظرة عامة • Overview

**أتيليه مينيماليست (Minimalist Atelier)** هو متجر إلكتروني فاخر وعصري مبني بأحدث تقنيات **Laravel 11** و **Filament v3** و **Livewire 3** و **Tailwind CSS**. 
تم تصميم المنصة خصيصاً لتناسب السوق المصري والدولي مع دعم كامل للغة العربية (RTL) والإنجليزية (LTR)، والتعامل بالجنيه المصري (EGP / ج.م)، وقاعدة بيانات متكاملة لجميع محافظات ومراكز مصر، وتجربة شراء سلسة وسريعة.

**Minimalist Atelier** is an executive luxury fashion e-commerce storefront and administration suite engineered on **Laravel 11**, **Filament v3**, **Livewire 3**, and **Tailwind CSS**. Tailored for high-end fashion ateliers with seamless Arabic (RTL) & English (LTR) localization, Egyptian Pound (EGP) currency, and a native Egyptian geographical routing engine.

---

## ✨ المميزات الرئيسية • Key Features

### 🛍️ المتجر وتجربة العميل (Storefront & Customer Experience)
- **واجهة مستخدم ثنائية اللغة (Bilingual UI)**:
  - اللغة الأساسية العربية بخط **Cairo** الفاخر ودعم اتجاه اليمين لليسار (RTL).
  - إمكانية التبديل الفوري للغة الإنجليزية بخط **Cinzel / Inter** بضغطة زر واحدة.
- **العملة الموحدة (EGP / ج.م)**:
  - جميع أسعار المنتجات، السلة، الخصومات، والشحن معروضة بالجنيه المصري ومحسوبة بدقة.
- **كتالوج المنتجات والأقسام**:
  - تصنيف القطع، تصفية حسب الأقسام، وبحث فوري.
  - دعم المقاسات (S, M, L, XL, ...) والألوان برمز Hex ومعاينة مباشرة.
  - معرض صور متعدد لكل منتج (Multi-image Gallery) مع تحديد الصورة الرئيسية وترتيب العرض.
- **إتمام الشراء السريع (Express Accordion Checkout)**:
  - **حفظ وتعبئة البيانات تلقائياً**: يتعرف النظام على العميل ويقوم بملء بياناته وعنوانه السابق تلقائياً لتسريع عملية الشراء.
  - **حرية التعديل**: إمكانية تعديل أي بيان بالشارع أو الهاتف مباشرة في الخانات أو إضافة عنوان شحن جديد بمرونة.
  - **محافظات ومدن مصر**: قائمة منسدلة ذكية لجميع محافظات مصر وأحيائها ومراكزها (القاهرة، الجيزة، الإسكندرية، الدلتا، الصعيد، القناة) مع خيار كتابة منطقة مخصصة.
- **خيارات الدفع والتوصيل**:
  - الدفع عند الاستلام (Cash on Delivery).
  - محاكي الدفع بالبطاقات البنكية (Visa, Mastercard, Meeza).
  - تتبع الشحن المجاني التلقائي عند تجاوز حد معين (Free Shipping Threshold).
- **كوبونات الخصم (Promo Vouchers)**:
  - دعم الخصم بالنسبة المئوية أو القيمة الثابتة، والحد الأدنى للطلب، وعدد مرات الاستخدام.

---

### 🔐 نظام الحسابات والمصادقة (Authentication & Security)
- **تسجيل الدخول والتسجيل بالبريد**:
  - تأكيد وتفعيل الحساب بكود سري مكون من 6 أرقام (6-Digit OTP) يُرسل إلى البريد الإلكتروني مع صلاحية مؤقتة.
- **تسجيل الدخول السريع عبر حساب جوجل (Google OAuth 2.0)**:
  - تسجيل ودخول فوري وآمن بحسابات Gmail بضغطة واحدة (`Socialite`).
- **استعادة كلمة المرور (Forgot Password)**:
  - استعادة الحساب عبر كود تحقق (6-digit recovery code) يُرسل للبريد دون روابط معقدة.

---

### 🎛️ لوحة تحكم الأدمن التنفيذية (Filament v3 Admin Panel)
- **لوحة متابعة تفاعلية وبيانات حية 100%**:
  - مؤشرات أداء رئيسية (KPI Cards): إجمالي المبيعات، متوسط قيمة الطلب، إجمالي الطلبات، العملاء الجدد، وتنبيهات نواقص المخزون.
  - رسم بياني يومي تفاعلي لحركة الإيرادات لآخر 7 أيام (Daily Sales Chart).
  - رسم بياني دائري (Donut Chart) يوضح نسب توزيع حالات الطلبات.
  - جدول حي لأحدث الطلبات مع شارات ملونة للحالة وإمكانية الفتح والتعديل الفوري.
  - تم إلغاء أي شاشات تجريبية أو أرقام وهمية، وتحميل الواجهات فورياً (`isLazy = false`).
- **إدارة المتجر**:
  - **المنتجات**: إمكانية رفع الصور مباشرة من الجهاز (File Upload) أو إدخال روابط خارجية طويلة (Text URLs)، وتعديل الأسعار والخصومات والمقاسات.
  - **الأقسام**: تنظيم الأقسام الرئيسية والفرعية مع الأيقونات والصور.
  - **الطلبات**: متابعة وتحديث مراحل الطلب (قيد المراجعة ⬅️ تم التأكيد والتجهيز ⬅️ خرج للشحن ⬅️ تم التسليم ⬅️ ملغي ومسترجع).
  - **بيانات العميل وعنوان التوصيل**: عرض مجمد لكامل بيانات العميل (اسم الحساب، هاتف الحساب، بريد الجيميل، اسم المستلم، هاتف التوصيل، المحافظة، الحي، الشارع، والعمارة).
  - **إعدادات الموقع (Site Settings)**: صفحة مخصصة للتحكم باسم المتجر، الشعار، بيانات التواصل، أسعار الشحن، وحد الشحن المجاني دون الحاجة لتعديل الكود.

---

## 🛠️ التقنيات المستخدمة • Tech Stack

- **Backend**: Laravel 11 (PHP 8.3)
- **Admin Dashboard**: Filament v3 (Panels, Forms, Tables, Widgets)
- **Frontend**: Blade, Livewire 3, Alpine.js, Tailwind CSS v3
- **Asset Bundling**: Vite
- **Database**: MySQL / MariaDB
- **Authentication**: Laravel Sanctum, Laravel Socialite (Google OAuth), OTP Engine
- **Code Formatter**: Laravel Pint
- **Testing**: PHPUnit (22 Feature Tests)

---

## 🚀 التثبيت والتشغيل المحلي • Installation Guide

### 1. المتطلبات الأساسية (Prerequisites)
- **PHP >= 8.3** (مع تفعيل extensions: `pdo_mysql`, `curl`, `openssl`, `mbstring`, `fileinfo`)
- **Composer >= 2.x**
- **Node.js >= 18.x** & **NPM**
- **MySQL / MariaDB** (عبر Laragon أو XAMPP)

---

### 2. خطوات التثبيت (Setup Steps)

#### أ) استنساخ المستودع (Clone Repository)
```bash
git clone <repository-url> e-commerce
cd e-commerce
```

#### ب) تثبيت حزم PHP و JavaScript
```bash
composer install
npm install
```

#### ج) إعداد ملف البيئة (.env)
انسخ ملف الإعدادات وقم بتوليد مفتاح التطبيق:
```bash
cp .env.example .env
php artisan key:generate
```

قم بضبط بيانات الاتصال بقاعدة البيانات في ملف `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ecommerce
DB_USERNAME=root
DB_PASSWORD=
```

إذا رغبت بتفعيل تسجيل الدخول بجوجل، أضف مفاتيح Google OAuth:
```env
GOOGLE_CLIENT_ID=your-google-client-id.apps.googleusercontent.com
GOOGLE_CLIENT_SECRET=your-google-client-secret
GOOGLE_REDIRECT_URI="${APP_URL}/auth/google/callback"
```

لإرسال إيميلات أكواد التفعيل في بيئة التطوير، يمكنك استخدام `log` لمعاينتها في `storage/logs/laravel.log`:
```env
MAIL_MAILER=log
```

#### د) تشغيل الميجريشن والبيانات الأولية (Database Migration & Seeding)
```bash
php artisan migrate --seed
```

#### هـ) ربط مساحة التخزين (Storage Link)
```bash
php artisan storage:link
```

#### و) بناء ملفات الواجهة (Build Assets)
```bash
npm run build
```

#### ز) تشغيل السيرفر (Start Development Server)
```bash
php artisan serve
```
أو عبر **Laragon**: توجه مباشرة إلى `http://e-commerce.test` أو `http://localhost/e-commerce`.

---

## 🔑 الحسابات الافتراضية للتجربة • Demo Accounts

| الدور (Role) | البريد الإلكتروني (Email) | كلمة المرور (Password) | الرابط (URL) |
| :--- | :--- | :--- | :--- |
| **المدير (Admin)** | `admin@gmail.com` | `password` | `http://localhost:8000/admin` |
| **عميل تجريبي (Customer)** | `customer@gmail.com` | `password` | `http://localhost:8000/login` |

---

## 🌐 ملفات الخادم (.htaccess Configuration)

المشروع مزود بملفي `.htaccess` لتحقيق أعلى معايير الحماية والتوافق مع خوادم Apache و Laragon والاستضافات المشتركة (cPanel):

1. **[`/.htaccess`](.htaccess) (Root)**:
   - إعادة توجيه كافة الطلبات الواردة إلى مجلد `public/` تلقائياً.
   - حظر الوصول المباشر لملفات النظام الحساسة (`.env`, `.git`, `composer.json`, `package.json`, `artisan`).
   - تمرير ترويسة المصادقة `Authorization` للـ API.
   - تعطيل تصفح المجلدات (`Options -Indexes`).
2. **[`/public/.htaccess`](public/.htaccess)**:
   - معالجة الروابط النظيفة (Clean URLs) وتوجيهها إلى `index.php`.
   - إدارة رموز الحماية `X-XSRF-Token`.

---

## 🧪 الاختبارات والجودة • Testing & Quality

المشروع مغطى باختبارات مؤتمتة متكاملة (Feature Tests) تغطي المصادقة، السلة، إتمام الشراء، التوطين العربي، وتحديث الطلبات:

```bash
# تشغيل جميع الاختبارات
php artisan test --compact

# فحص وتنسيق الأكواد وفقاً لمعايير Laravel Pint
vendor/bin/pint --format agent

# مسح الكاش المؤقت للإعدادات والواجهات
php artisan optimize:clear
```

**نتائج الاختبارات الحالية**:
`Tests: 22 passed (127 assertions)` ✅

---

## 📁 هيكلية المجلدات الرئيسية • Project Structure

```text
├── app/
│   ├── Filament/               # لوحة تحكم الأدمن (Filament Resources, Pages, Widgets)
│   │   ├── Pages/              # صفحات مخصصة مثل ManageSiteSettings
│   │   ├── Resources/          # إدارة المنتجات، الأقسام، الطلبات، الكوبونات
│   │   └── Widgets/            # ودجات لوحة التحكم (StatsOverview, OrdersChart, LatestOrders)
│   ├── Http/Controllers/       # المتحكمات للواجهة والـ API
│   │   ├── Auth/               # تسجيل الدخول، التسجيل، كود OTP، جوجل
│   │   ├── Web/                # سلة الشراء وإتمام الطلب (WebCheckoutController)
│   │   └── Api/V1/             # واجهات برمجة التطبيقات (RESTful API)
│   ├── Models/                 # نماذج قواعد البيانات (Product, Order, Address, User, ...)
│   └── Services/               # الخدمات (EgyptianLocations لمدن ومحافظات مصر)
├── database/
│   ├── migrations/             # ترحيلات جداول قاعدة البيانات
│   └── seeders/                # البيانات الأولية للمتجر
├── lang/
│   ├── ar.json                 # ملف التعريب الكامل للمتجر ولوحة التحكم
│   └── en/                     # الملفات الإنجليزية
├── public/                     # الملفات العامة و .htaccess
├── resources/
│   └── views/                  # قوالب Blade وتصميم المتجر
├── routes/
│   ├── web.php                 # مسارات المتجر والتوثيق واللغات
│   └── api.php                 # مسارات الـ API
├── tests/
│   └── Feature/                # الاختبارات المؤتمتة
├── .htaccess                   # حماية وإعادة توجيه Apache الرئيسي
└── README.md                   # دليل المشروع
```

---

## 📄 الترخيص • License

هذا المشروع مطور ومخصص لـ **Minimalist Atelier**. مرخص للاستخدام والتطوير الداخلي تحت رخصة [MIT](LICENSE).
