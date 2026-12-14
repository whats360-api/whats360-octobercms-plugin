# التركيب على استضافة PHP مشتركة

October CMS 4.x محتاج PHP 8.2 أو أحدث مع الإضافات `mbstring`, `gd`, `zip`,
`curl`, `openssl`, `pdo`, `tokenizer`, `xml`, `fileinfo`، و`pdo_mysql` أو
`pdo_sqlite`. على الاستضافة المشتركة بتاخد PHP وMySQL من اللوحة، وغالبًا مفيش SSH،
فالخطوات تحت بتستخدم مدير الملفات وصفحة الكرون.

## 1. ارفع الملفات

1. على جهاز فيه composer، شغّل `composer create-project october/october october`
   (أو ارفع مشروع جاهز عندك).
2. اضغط الفولدر ZIP وارفعه من مدير ملفات الاستضافة في جذر الدومين وفك الضغط.
3. انسخ مجلدات البلجنز من المستودع ده جوه المشروع:
   `plugins/whats360/orderalerts` و`plugins/whats360/shopaholic`.

## 2. اعمل قاعدة البيانات

من اللوحة اعمل قاعدة MySQL ويوزر بصلاحيات كاملة عليها، وسجّل: الهوست، اسم القاعدة،
اليوزر، الباسورد.

## 3. وصّل October بيها

عدّل `.env` في جذر المشروع:

```
APP_ENV=production
APP_URL=https://your-domain.example
APP_KEY=            # بيتولد في الخطوة 4
DB_CONNECTION=mysql
DB_HOST=localhost
DB_DATABASE=اسم_القاعدة
DB_USERNAME=يوزر_القاعدة
DB_PASSWORD=باسورد_القاعدة
```

## 4. ولّد المفتاح وشغّل الميجريشن

لو فيه SSH:

```
php artisan key:generate
php artisan october:migrate
```

من غير SSH: استخدم التيرمنال في اللوحة، أو ملف PHP مؤقت بينفّذ الأمرين من خلال
console kernel، وبعدها امسحه.

## 5. شغّل الجدولة

October محتاج كرون واحد كل دقيقة. من صفحة الكرون في اللوحة:

```
* * * * * php /path/to/october/artisan schedule:run >> /dev/null 2>&1
```

الكرون الواحد ده بيشغّل أمر الطابور بتاع البلجن كل دقيقة.

## 6. ادخل واضبط البلجن

افتح `/backend`، سجّل الدخول، وبعدها **Settings → Whats360** واملأ تبويب الاتصال:
توكن الـAPI، والجهاز (`instance_id`)، وكود الدولة. بعدها اختار الأحداث واكتب
الرسائل. التفاصيل في `docs/ar/screens.md`.

## 7. اتأكد

اعمل أوردر تجريبي على المتجر واتابع **Settings → Whats360 Message Log**. الصف
المفروض يبقى `sent` وكود HTTP 200.
