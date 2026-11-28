# نسخة كاملة 2026-10-26 — بيانات السيرفر + كل التعديلات

النسخة دي مبنية على بيانات السيرفر (`u697617541_azaluminum.sql` + فولدر `storage` من 26-10 الساعة 2:09 بعد الضهر)، ومتطبق عليها:
- الـ 4 migrations اللي كانوا ناقصين على السيرفر (إصلاح ترجمات الاختيارات، `warranty_years`، معاينة الـ 3D).
- منتجات التجربة 3D (`3d-test-veranda`, `3d-test-pergola`) وربط منتجات عرض السعر بالموديل.
- كل ملفات الكود الحالية (مش الملفات المتغيرة بس)، عشان أي ملف قديم ناقص على السيرفر يتحدّث.

## المحتوى
- `files/` : الكود كامل (`app`, `bootstrap`, `config`, `database`, `lang`, `public`, `resources`, `routes`, `artisan`, `composer.json`, `composer.lock`) + `storage/app` (كل الصور والملفات).
  - **مش موجود فيه** (متتلمسش على السيرفر): `.env`, `vendor`, `node_modules`, `storage/framework`, `storage/logs`.
- `database.sql` : قاعدة البيانات كاملة (75 جدول) — جربت استيرادها في قاعدة فاضية ونجحت.

## خطوات الرفع
1. **خد نسخة احتياطية من السيرفر الأول** (Export للداتابيز من phpMyAdmin + فولدر `storage`).
2. ارفع محتويات `files/` فوق المشروع على السيرفر (نفس المسارات).
3. phpMyAdmin ← اختار الداتابيز ← Import ← `database.sql`.
   ⚠ الملف بيمسح الجداول ويعيد إنشائها: أي حاجة اتضافت على السيرفر **بعد 26-10 الساعة 2:09** هتضيع.
   مش محتاج `php artisan migrate` (الـ migrations متطبقة في الملف).
4. شغّل:
   - `php artisan optimize:clear`
   - `php artisan storage:link` (لو الصور مش ظاهرة)
   - `composer install --no-dev` **بس لو** `composer.lock` اللي على السيرفر مختلف عن اللي في النسخة.

## بعد الرفع جرّب
- `/products/3d-test-veranda/quote` و `/products/3d-test-pergola/quote`
- لوحة التحكم ← منتجات عرض السعر ← افتح أي منتج وعدّل اختيار (ده اللي كان بيطلع error `normalizeLocaleMap`) — اتجرب على كل الـ 34 اختيار في بيانات السيرفر ومفيش أخطاء.
