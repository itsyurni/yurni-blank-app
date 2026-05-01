# Yurni MVC Starter Template 🚀

**Yurni Starter** هو قالب البداية الرسمي والنظيف لإطار عمل **Yurni MVC**. صُمم ليوفر للمطورين بيئة عمل احترافية، سريعة، ومنظمة للبدء في بناء تطبيقات الويب باستخدام معماريّة Model-View-Controller.

---

## ✨ المميزات
- **هيكل MVC منظم**: فصل تام بين منطق العمل، قواعد البيانات، وواجهات العرض.
- **تصميم عصري**: واجهة ترحيبية احترافية تدعم الـ Dark Mode و RTL.
- **نظام قوالب متطور**: دعم كامل لوراثة القوالب (Template Inheritance).
- **حماية مدمجة**: دعم Middleware للحماية من ثغرات CSRF وغيرها.
- **خفيف وسريع**: لا يوجد حشو زائد، فقط ما تحتاجه للبدء.

---

## 🛠 المتطلبات التقنية
- **PHP**: إصدار 8.0 أو أحدث.
- **Composer**: لإدارة الحزم والاعتماديات.
- **قاعدة بيانات**: MySQL أو أي محرك يدعمه PDO.

---

## 📥 طريقة التنصيب

### 1. تحميل المشروع
يمكنك تحميل المشروع مباشرة أو عبر Git:
```bash
git clone https://github.com/your-username/yurni-starter.git
cd yurni-starter
```

### 2. تثبيت الاعتماديات
استخدم Composer لتثبيت إطار عمل Yurni والمكتبات اللازمة:
```bash
composer install
```

### 3. إعداد البيئة
قم بإنشاء ملف `.env` وقم بضبط إعدادات قاعدة البيانات الخاصة بك:
```bash
cp .env.example .env
```

### 4. تشغيل السيرفر المحلي
يمكنك البدء فوراً باستخدام سيرفر PHP المدمج:
```bash
php -S localhost:8000 -t public
```
قم بزيارة `http://localhost:8000` في متصفحك.

---

## 📂 هيكل المجلدات
```text
├── app/
│   ├── Controllers/  # المتحكمات (منطق الطلبات)
│   ├── Models/       # النماذج (قواعد البيانات)
│   ├── Middlewares/  # البرمجيات الوسيطة (الحماية والتحقق)
│   └── Views/        # الواجهات وقوالب العرض
├── public/           # المجلد العام (نقطة الدخول والملفات الساكنة)
└── vendor/           # مكتبات Composer وإطار عمل Yurni
```

---

## 🚀 ابدأ البرمجة

### إنشاء متحكم جديد (Controller)
```php
namespace App\Controllers;

use yurni\Controller;

class MyController extends Controller {
    public function index($request, $response) {
        return $this->render('my-view');
    }
}
```

### تعريف المسارات (Routes)
في ملف `public/index.php`:
```php
$app->get('/welcome', [MyController::class, 'index']);
```

---

## 📄 الترخيص
هذا المشروع مفتوح المصدر ومتاح تحت ترخيص [MIT](LICENSE).

---

<p align="center">تم التطوير بكل ❤️ لمجتمع المطورين العربي.</p>
