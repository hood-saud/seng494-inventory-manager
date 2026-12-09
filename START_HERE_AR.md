# ابدأ من هنا — مشروع إدارة المخزون

| اسم الطالب | الرقم الجامعي | الدور |
| --- | --- | --- |
| HOUD SAUD ALSHAMMRI | 202206724 | قائد الفريق |
| Mohammed Husain Alhumaid | 202101485 | عضو |
| Saud Abdulaziz Al Subhan | 202205498 | عضو |
| Faisal Al Subhan | 202206519 | عضو |

## مكان المشروع

فك ضغط الحزمة. انقل مجلد المشروع إلى هذا المسار:

```text
C:\xampp\htdocs\seng494-inventory
```

شغّل قاعدة البيانات من لوحة زامب. المنفذ الموجود في أمثلة الإعداد هو 3307، مثل إعداد جهازك السابق.
سنشغّل التطبيقين من نافذتين منفصلتين؛ اتركهما مفتوحتين أثناء التجربة.
كلمة مرور قاعدة البيانات تختلف عن كلمة مرور حساب الدخول للموقع؛ أنت تختار كل واحدة في خطوتها.

## أولًا: قاعدة البيانات

افتح إدارة قواعد البيانات، ثم استورد ملف المرحلة الأولى:

```text
phase1-mvc\database\schema.sql
```

من تبويب تنفيذ الاستعلامات، نفّذ النص الآتي بعد استبدال كلمة المرور التجريبية بكلمة خاصة بك:

```sql
CREATE DATABASE IF NOT EXISTS inventory_laravel
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'inventory_app'@'127.0.0.1'
  IDENTIFIED BY 'REPLACE_WITH_YOUR_OWN_PASSWORD';
GRANT SELECT, INSERT, UPDATE, DELETE ON inventory_mvc.*
  TO 'inventory_app'@'127.0.0.1';
GRANT ALL PRIVILEGES ON inventory_laravel.*
  TO 'inventory_app'@'127.0.0.1';
```

الصلاحيات الواسعة هنا محصورة بقاعدة لارافيل المحلية لإنشاء الجداول. عند النشر افصل حساب الترحيلات عن حساب تشغيل التطبيق؛ التفاصيل في دليل الأمان.
إذا كان الحساب موجودًا، لا تحذفه؛ استخدم بياناته الصحيحة واضبط صلاحياته.

## ثانيًا: النسخة الأولى

افتح نافذة الأوامر والصق:

```powershell
cd C:\xampp\htdocs\seng494-inventory\phase1-mvc
if (!(Test-Path config\database.php)) { Copy-Item config\database.example.php config\database.php }
notepad config\database.php
```

اكتب كلمة مرور قاعدة البيانات في الملف، وتأكد من المنفذ واسم القاعدة. احفظ ثم أغلق المفكرة.
أنشئ حساب المدير؛ كلمة المرور من 12 إلى 72 بايت. الإدخال ظاهر في هذه الأداة البسيطة، فاستخدم نافذة خاصة.

```powershell
& 'C:\xampp\php\php.exe' scripts\create_user.php
```

اختر دور المدير عند السؤال:

```text
admin
```

شغّل النسخة الأولى:

```powershell
& 'C:\xampp\php\php.exe' -S 127.0.0.1:8001 router.php
```

افتح:

http://127.0.0.1:8001

سجّل دخولك، أضف مورّدًا ثم منتجًا. الحسابات والبيانات في هذه النسخة مستقلة عن النسخة الثانية.

## ثالثًا: نسخة لارافيل

تحتاج أداة إدارة حزم بي إتش بي مثبتة. للتحقق منها افتح نافذة أوامر جديدة ونفّذ:

```powershell
composer --version
```

إذا لم يظهر رقم الإصدار، ثبّت أداة كومبوزر من موقعها الرسمي، واختر ملف بي إتش بي الموجود في زامب أثناء التثبيت، ثم افتح نافذة أوامر جديدة:

https://getcomposer.org/download/

```text
C:\xampp\php\php.exe
```

إذا ظهر أثناء التثبيت خطأ بأن إضافة فك الضغط غير متوفرة، افتح ملف إعداد بي إتش بي واحذف الفاصلة المنقوطة من بداية السطر التالي، ثم احفظ وأعد التثبيت:

```ini
extension=zip
```

ملف الإعداد في تثبيت زامب المعتاد:

```text
C:\xampp\php\php.ini
```

أوامر التثبيت:

```powershell
$env:Path = 'C:\xampp\php;' + $env:Path
cd C:\xampp\htdocs\seng494-inventory\phase2-laravel
composer install
if (!(Test-Path .env)) { Copy-Item .env.example .env }
notepad .env
```

عدّل كلمة مرور قاعدة البيانات، واترك اسم قاعدة هذه النسخة كما في المثال:

```text
DB_HOST=127.0.0.1
DB_PORT=3307
DB_DATABASE=inventory_laravel
DB_USERNAME=inventory_app
DB_PASSWORD="YOUR_DATABASE_PASSWORD"
```

احفظ الملف. وللتثبيت الأول فقط نفّذ:

```powershell
php artisan key:generate
php artisan migrate --seed
php artisan inventory:create-admin admin@example.com
php artisan serve --host=127.0.0.1 --port=8002
```

الأمر الثالث يطلب اسم المدير وكلمة مروره التي تختارها، ولا يضع حسابًا جاهزًا. استخدم بريدًا تختاره بدل المثال إذا رغبت.

افتح:

http://127.0.0.1:8002

حساب جديد من صفحة التسجيل يكون مستخدمًا عاديًا. الصور تُحفظ داخل مساحة تخزين خاصة وتُعرض عبر التطبيق؛ لا تحتاج رابط تخزين رمزي أو بناء ملفات واجهة إضافية.

## قبل التسليم

سجّلوا المساهمات البرمجية الحقيقية في المرحلتين، ومراجعات طلبات الدمج، وتقييمات الزملاء. كل عضو يشرح جزئيته.
أضف الدكتور للمستودع المشترك. قدّموا تسجيلًا للفريق أو رابط نشر لنسخة لارافيل.
ملفات الإعداد الخاصة وكلمات المرور لا ترفع للمستودع ولا تُضمّن في ملف التسليم.
