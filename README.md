# 🏭 بوابة الخدمة الذاتية للموظفين — مصفاة حمص

نظام ويب متكامل يتيح لموظفي المصفاة الاطلاع على رواتبهم وإجازاتهم وتقديم طلباتهم إلكترونياً، مع لوحة تحكم كاملة لإدارة الموارد البشرية.

---

## 📋 متطلبات السيرفر

| المتطلب | الإصدار المطلوب |
|---|---|
| PHP | 8.2 أو أحدث |
| Laravel | 11.x |
| MySQL | 8.0+ (أو SQL Server / Oracle) |
| Composer | 2.x |
| Web Server | Apache أو Nginx |

---

## 🚀 خطوات التثبيت

### الخطوة 1: رفع الملفات
```bash
# انسخ مجلد المشروع كاملاً إلى السيرفر
cp -r homs-refinery-portal /var/www/html/
cd /var/www/html/homs-refinery-portal
```

### الخطوة 2: تثبيت المكتبات
```bash
composer install --optimize-autoloader --no-dev
```

### الخطوة 3: إعداد ملف البيئة
```bash
cp .env.example .env
php artisan key:generate
```

ثم عدّل ملف `.env` وأدخل بيانات قاعدة البيانات:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=homs_portal
DB_USERNAME=portal_user
DB_PASSWORD=كلمة_المرور_هنا
```

### الخطوة 4: إنشاء قاعدة البيانات
```bash
# في MySQL
mysql -u root -p
CREATE DATABASE homs_portal CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'portal_user'@'localhost' IDENTIFIED BY 'كلمة_المرور';
GRANT ALL PRIVILEGES ON homs_portal.* TO 'portal_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

### الخطوة 5: تشغيل الـ Migrations والـ Seeders
```bash
php artisan migrate --seed
```

سيتم إنشاء:
- 5 جداول في قاعدة البيانات
- 10 موظفين تجريبيين مع بيانات كاملة

### الخطوة 6: الصلاحيات
```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

### الخطوة 7: إعداد Apache (Virtual Host)
```apache
<VirtualHost *:80>
    ServerName portal.homs-refinery.sy
    DocumentRoot /var/www/html/homs-refinery-portal/public

    <Directory /var/www/html/homs-refinery-portal/public>
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

```bash
a2enmod rewrite
a2ensite homs-portal
systemctl restart apache2
```

---

## 🔑 بيانات الدخول التجريبية

| الدور | الرقم الوظيفي | كلمة المرور |
|---|---|---|
| مدير النظام | ADM001 | Admin@2024 |
| موارد بشرية | HR001 | HR@2024 |
| موظف | EMP001 | Pass@2024 |

> ⚠️ **غيّر كلمات المرور فوراً بعد التثبيت**

---

## 📱 الميزات الرئيسية

### لوحة الموظف
- ✅ تسجيل دخول آمن (قفل بعد 5 محاولات)
- ✅ عرض كشف الراتب الشهري وتحميله PDF
- ✅ رصيد الإجازات (سنوية، صحية، طارئة)
- ✅ تقديم طلب إجازة مع تتبع الحالة
- ✅ تقديم طلب سلفة مع حساب القسط التلقائي

### لوحة الموارد البشرية
- ✅ إدارة الموظفين (إضافة، تعديل، تفعيل/تعطيل)
- ✅ رفع ملف Excel للرواتب الشهرية
- ✅ الموافقة/الرفض على الطلبات بنقرة
- ✅ تقارير وتصدير CSV

---

## 🔗 ربط قاعدة البيانات الحالية

### إذا كان النظام الحالي MySQL/SQL Server:
عدّل `DB_CONNECTION` في `.env` وأضف الجداول الموجودة كـ Views في Laravel.

### إذا كان النظام Oracle:
```bash
composer require yajra/laravel-oci8
```
ثم عدّل `DB_CONNECTION=oracle` في `.env`.

### إذا كان كل شيء Excel:
استخدم ميزة "رفع ملف الرواتب" في لوحة HR — تدعم CSV وXLSX.

---

## 🔒 الأمان

- كلمات المرور مشفرة بـ bcrypt
- حماية CSRF على جميع النماذج
- Middleware للصلاحيات (employee/hr/admin)
- قفل الحساب بعد 5 محاولات فاشلة
- جلسة تنتهي بعد 30 دقيقة من عدم النشاط
- HTTPS مطلوب في الإنتاج

---

## 📞 الدعم التقني

للمساعدة في التثبيت أو الربط بالأنظمة الحالية، تواصل مع قسم تقنية المعلومات.

---

*النظام مبني بـ Laravel 11 + Tailwind CSS — مصفاة حمص 2024*
