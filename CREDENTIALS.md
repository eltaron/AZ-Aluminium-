# دليل إعداد الـ Credentials — AZ Aluminium

هذا الملف يشرح **خطوة بخطوة** كيفية الحصول على كل Credentials مستخدمة في المشروع، وأين تُوضع في `.env`.

> **قاعدة مهمة**: كل ما نضيف أي Credentials جديدة للمشروع في المستقبل، نضيف شرحها في هذا الملف فورًا.

---

## قواعد عامة (اقرأها أولًا)

1. **`.env` سري** — لا تُرفعه على GitHub أبدًا. يوجد نسخة فارغة آمنة في `.env.example`.
2. **`APP_URL` مهم جدًا** — كل روابط إعادة التوجيه (Redirect URIs) تُبنى من `APP_URL`، فيجب أن تساوي تمامًا اسم الدومين المستخدم.
   - محليًا: `APP_URL=http://127.0.0.1:8000`
   - في الإنتاج: `APP_URL=https://www.azaluminium.com` (بدون `/` في الآخر)
3. **الـ Webhooks محتاجة HTTPS** — موقع ميتا (واتساب/فيسبوك) يرفض روابط webhook غير مؤمّنة.
   - في التطوير: استخدم **ngrok** للحصول على رابط `https://xxxx.ngrok.io` مؤقت.
   - في الإنتاج: دومين حقيقي بشهادة SSL.
4. **Verify Token** — أي قيمة تكتبها في لوحة ميتا يجب أن تطابق بالضبط القيمة في `.env`.
5. بعد إضافة أي Credentials شغّل:
   ```
   php artisan config:clear
   ```
6. **وقت الشحن للموقع الحقيقي**: بعض الخدمات (Apple, Google OAuth, Facebook) تحتاج تغيير Redirect URI في لوحة كل خدمة لتشمل دومين الإنتاج.

---

## 1) تسجيل الدخول بـ Google (Gmail)

| متغير في `.env` | المصدر |
|---|---|
| `GOOGLE_CLIENT_ID` | Google Cloud Console |
| `GOOGLE_CLIENT_SECRET` | Google Cloud Console |
| `GOOGLE_REDIRECT_URI` | تلقائي من `APP_URL` |

**الخطوات:**
1. ادخل [console.cloud.google.com](https://console.cloud.google.com/) بحساب جيميل.
2. اضغط أعلى الصفحة لعمل **New Project** (أو اختيار مشروع موجود) وسمّه مثلًا `AZ Aluminium`.
3. من القائمة الجانبية: **APIs & Services ← OAuth consent screen**.
   - اختر نوع **External** ثم املأ بيانات التطبيق.
   - (في بداية التطوير يكفي إضافة إيميلك في **Test users**؛ لكن قبل الإطلاق اضغط **Publish App**).
4. ثم **APIs & Services ← Credentials ← Create Credentials ← OAuth client ID**.
   - Application type: **Web application**.
   - **Authorized redirect URIs** أضف بالظبط:
     - محليًا: `http://127.0.0.1:8000/auth/google/callback`
     - الإنتاج: `https://www.azaluminium.com/auth/google/callback`
5. اضغط Create، ستظهر نافذة فيها **Client ID** و **Client Secret**.
6. انسخهما إلى `.env`:
   ```
   GOOGLE_CLIENT_ID=xxxx.apps.googleusercontent.com
   GOOGLE_CLIENT_SECRET=xxxx
   ```
7. جرّب من `http://127.0.0.1:8000/auth/google`.

---

## 2) تسجيل الدخول بـ Apple (Sign in with Apple)

| متغير في `.env` | المصدر |
|---|---|
| `APPLE_CLIENT_ID` | Apple Developer — Services ID |
| `APPLE_TEAM_ID` | Apple Developer — عضوية الفريق |
| `APPLE_KEY_ID` | Apple Developer — المفتاح |
| `APPLE_PRIVATE_KEY` | محتوى ملف `.p8` (أو `APPLE_PRIVATE_KEY_PATH`) |
| `APPLE_REDIRECT_URI` | تلقائي من `APP_URL` |

> ⚠️ يتطلب حساب مطوّر Apple مدفوع ($99/سنة). وبدون الدفع لا يمكن تفعيل Sign in with Apple.

**الخطوات:**
1. ادخل [developer.apple.com/account](https://developer.apple.com/account) وسجّل دخول بحساب المطوّر.
2. من القائمة: **Certificates, Identifiers & Profiles ← Identifiers**.
3. اضغط **+** لعمل جديد، اختر **Services IDs** (مش App IDs).
   - مثلاً: `com.azaluminium.web`.
   - فعّل خيار **Sign in with Apple** ثم اضغط **Configure**.
   - في صفحة الإعدادات اختر **Web Authentication Configuration** → **Authorize callback URL** اكتب:
     - محليًا: `http://127.0.0.1:8000/auth/apple/callback`
     - الإنتاج: `https://www.azaluminium.com/auth/apple/callback`
     > ملاحظة: Apple يتطلب HTTPS؛ محليًا قد لا يعمل إلا مع ngrok أو دومين SSL.
   - اضغط Save مرتين.
   - **`APPLE_CLIENT_ID`** = الـ Services ID نفسه (مثال `com.azaluminium.web`).
4. خذ **`APPLE_TEAM_ID`** من صفحة العضوية (Membership Details) — رقم من 10 خانات.
5. اذهب لـ **Keys ← + (Register a new key)**:
   - الاسم أي شيء، فعّل **Sign in with Apple** → **Configure** (اختر نفس Services ID).
   - اضغط **Register** ثم **تحميل ملف `.p8`**.
     > ⚠️ ملف `.p8` يُنزّل **مرة واحدة فقط** — لا يمكن تحميله مجددًا.
   - **`APPLE_KEY_ID`** = الرقم الظاهر بجانب المفتاح الذي أنشأته.
6. ضع محتوى ملف `.p8` في `.env` — اختر إحدى الطريقتين:
   ```
   # الطريقة 1: لصق محتوى الملف كاملًا (يبدأ بـ -----BEGIN PRIVATE KEY-----)
   APPLE_PRIVATE_KEY="-----BEGIN PRIVATE KEY-----\nMIIEvgIB...\n-----END PRIVATE KEY-----\n"

   # الطريقة 2 (الأفضل): مسار الملف، والملف نفسه لا يُرفع مع الكود
   APPLE_PRIVATE_KEY_PATH="C:\path\to\AuthKey_XXXX.p8"
   ```
7. جرّب من `http://127.0.0.1:8000/auth/apple`.

---

## 3) WhatsApp Business Cloud API (Meta)

| متغير في `.env` | المصدر |
|---|---|
| `WHATSAPP_BUSINESS_PHONE_NUMBER_ID` | Meta — إعدادات تطبيق WhatsApp |
| `WHATSAPP_API_TOKEN` | Meta — System User Token دائم |
| `WHATSAPP_WEBHOOK_VERIFY_TOKEN` | أي كلمة تحقق تختارها أنت |
| `WHATSAPP_DEFAULT_COUNTRY_CODE` | كود الدولة (مصر = `20`) |

**الخطوات:**
1. سجّل/أكّد **حساب فيسبوك** واعمل **Business Portfolio** على [business.facebook.com](https://business.facebook.com/).
2. أضف رقم هاتف واتساب **غير مسجّل في واتساب من قبل** (SIM جديدة أو رقم مبني):
   - Meta Business Suite ← Settings ← WhatsApp Accounts ← Add.
3. ادخل [developers.facebook.com/apps](https://developers.facebook.com/apps/) ← **Create App**.
   - Use case: **Business** ← Continue.
   - اربط التطبيق بالـ Business Portfolio.
4. من تبويب المنتجات اضغط **+ Add Product** ← اختار **WhatsApp**.
5. من قسم **WhatsApp ← API Setup**:
   - ستجد **Phone number ID** و **WABA ID** → انسخ **Phone number ID** إلى `WHATSAPP_BUSINESS_PHONE_NUMBER_ID`.
   - جرّب إرسال رسالة تجريبية (التطبيق يعمل مباشرة في وضع التجربة).
6. **الحصول على Token دائم (للموقع الحقيقي)**:
   - اذهب إلى Meta Business Suite ← **Settings ← Users ← System Users ← Add**.
   - فعّل للـ System User الأذونات: `whatsapp_business_messaging` + `whatsapp_business_management`.
   - اضغط **Generate Token** ← اختار التطبيق والأذونات ← انسخ الـ Token → ضعه في `WHATSAPP_API_TOKEN`.
7. **إعداد الـ Webhook** (لاستقبال الرسائل في الأدمن):
   - من تطبيقك في Meta Developers: **WhatsApp ← Configuration**.
   - **Callback URL**: `https://www.azaluminium.com/webhooks/whatsapp` (أو ngrok محليًا).
   - **Verify token**: ضع نفس قيمة `WHATSAPP_WEBHOOK_VERIFY_TOKEN` في `.env` (الافتراضي `azaluminium_verify`).
   - اضغط **Verify and Save**، ثم اشترك في الحقل **messages** من القائمة.
8. في `.env`:
   ```
   WHATSAPP_BUSINESS_PHONE_NUMBER_ID=10xxxxxxxxx
   WHATSAPP_API_TOKEN=EAAGxxxx...
   WHATSAPP_WEBHOOK_VERIFY_TOKEN=azaluminium_verify
   WHATSAPP_DEFAULT_COUNTRY_CODE=20
   ```
   > ملاحظة: الرقم الذي يظهر للعملاء هو رقم الواتساب المرتبط بالحساب، ورسائلك تخرج باسم الـ Business Portfolio.

---

## 4) Facebook Messenger

| متغير في `.env` | المصدر |
|---|---|
| `FACEBOOK_PAGE_ID` | صفحة الفيسبوك — تبويب About |
| `FACEBOOK_ACCESS_TOKEN` | Meta — Page Access Token |
| `FACEBOOK_VERIFY_TOKEN` | أي كلمة تحقق تختارها أنت |

**الخطوات:**
1. اعمل صفحة فيسبوك لشركتك (أو استخدم الموجودة).
2. من [developers.facebook.com/apps](https://developers.facebook.com/apps/) اعمل **Create App** (استخدم نفس التطبيق أو تطبيق جديد بـ **Business**).
3. **+ Add Product ← Messenger**.
4. من **Messenger ← Settings**:
   - **Access Tokens** ← اضغط **Connect** على صفحة الفيسبوك → اضغط **Generate Token**.
   - انسخ الـ **Page Access Token** إلى `FACEBOOK_ACCESS_TOKEN`.
     > ⚠️ هذا التوكن عادة صالح ~60 يوم. للتوكن الطويل استخدم الـ **Long-lived token** (مدة أطول) من نفس الصفحة، أو جدّده دوريًا.
5. **`FACEBOOK_PAGE_ID`**:
   - من صفحة الفيسبوك: **About ← Page ID**، أو من قائمة **Pages** في التطبيق.
6. **إعداد الـ Webhook** (لاستقبال رسائل الماسنجر):
   - من تطبيقك: **Messenger ← Configuration ← Webhooks**.
   - **Callback URL**: `https://www.azaluminium.com/webhooks/facebook`.
   - **Verify token**: ضع نفس قيمة `FACEBOOK_VERIFY_TOKEN` في `.env` (الافتراضي `azaluminium_fb_verify`).
   - اشترك في حقل **messages**.
7. في `.env`:
   ```
   FACEBOOK_PAGE_ID=1xxxxxxxxxx
   FACEBOOK_ACCESS_TOKEN=EAAGxxxx...
   FACEBOOK_VERIFY_TOKEN=azaluminium_fb_verify
   ```

---

## 5) الإيميل — استقبال (IMAP) + إرسال (SMTP)

| متغير في `.env` | الاستخدام |
|---|---|
| `MAIL_HOST` / `MAIL_PORT` | خادم SMTP للإرسال |
| `MAIL_USERNAME` / `MAIL_PASSWORD` | بيانات صندوق البريد |
| `MAIL_FROM_ADDRESS` | الإيميل الذي تظهر منه الرسائل |
| `MAIL_IMAP_HOST` / `MAIL_IMAP_PORT` | خادم IMAP للاستقبال |
| `MAIL_IMAP_USERNAME` / `MAIL_IMAP_PASSWORD` | بيانات صندوق البريد |

**من أين تحصل عليها:**
- **صندوق بريد من الاستضافة (cPanel/Hosting)**: من لوحة الاستضافة → **Email Accounts** → ابحث عن:
  - **Incoming (IMAP) Server**: مثل `mail.azaluminium.com` — منفذ `993` (SSL) أو `143` (بدون).
  - **Outgoing (SMTP) Server**: مثل `mail.azaluminium.com` أو `smtp.azaluminium.com` — منفذ `465` (SSL) أو `587` (TLS).
  - **Username** = الإيميل الكامل (مثل `info@azaluminium.com`)، **Password** = كلمة مرور الصندوق.
- **Gmail**: من [myaccount.google.com/apppasswords](https://myaccount.google.com/apppasswords):
  1. فعّل **Two-Step Verification** أولًا.
  2. اعمل **App Password** → اختار Mail + Other → خذ **16 حرفًا** وضعه في كلمة المرور.
  3. الـ Host: `imap.gmail.com` (استقبال) و `smtp.gmail.com` (إرسال)، الـ Username = الإيميل الكامل.
- **Outlook/Office 365**: `outlook.office365.com` (IMAP) و `smtp.office365.com` (SMTP) + App Password.
- **Zoho**: `imap.zoho.com` و `smtp.zoho.com`.

**مثال في `.env`**:
```
MAIL_MAILER=smtp
MAIL_HOST=smtp.azaluminium.com
MAIL_PORT=465
MAIL_USERNAME=info@azaluminium.com
MAIL_PASSWORD=xxxx
MAIL_FROM_ADDRESS="info@azaluminium.com"
MAIL_FROM_NAME="${APP_NAME}"

MAIL_IMAP_HOST=mail.azaluminium.com
MAIL_IMAP_PORT=993
MAIL_IMAP_USERNAME=info@azaluminium.com
MAIL_IMAP_PASSWORD=xxxx
```

> ملاحظة: الجلب يحدث تلقائيًا كل 5 دقائق عبر `app:fetch-emails`. للاختبار اليدوي:
> ```
> php artisan app:fetch-emails
> ```

---

## 6) التقييمات — Trustpilot + Google Reviews

> ملاحظة مهمة: هذه الكريدنشال لا تُحفظ في `.env`، بل في قاعدة البيانات من صفحة
> **Admin ← System ← Settings ← تبويب Google / تبويب Trustpilot** (جدول `settings`).

### Google Reviews (تقييمات جوجل)
| المتغير (في الإعدادات) | المصدر |
|---|---|
| `Google Place ID` | جوجل مابس — من رابط المكان |
| `Google Places API Key` | Google Cloud Console ← API Keys |

- كيف تجد **Place ID**:
  1. افتح مكانك على [google.com/maps](https://google.com/maps).
  2. من شريط البحث انسخ رابط المكان، وابحث عن `0x...:0x...` (المعرّف الذي بعد `!4d` / `!3d` ليس هو).
  3. أو استخدم أداة [Find Place ID](https://developers.google.com/maps/documentation/places/web-service/place-id) التابعة لجوجل: ابحث باسم المكان وانسخ `place_id`.
- كيف تعمل **API Key**:
  1. من [console.cloud.google.com](https://console.cloud.google.com/) أنشئ مشروعًا.
  2. فعّل **Places API (New / Places API)** من المكتبة.
  3. من **APIs & Services ← Credentials ← Create credentials ← API key**.
  4. (مُستحسن) قيّد المفتاح بقيود التطبيق والموقع لاستخدامات `maps.googleapis.com`.
- الموقع يعرض آخر 6 تقييمات + التقييم الإجمالي، ويُخزّن مؤقتًا 6 ساعات.

### Trustpilot (التقييمات + الويدجت)
| المتغير (في الإعدادات) | المصدر |
|---|---|
| `Trustpilot Business Unit ID` | من رابط ملفك على Trustpilot بعد `/review/` |
| `Trustpilot Public API Key` | Trustpilot Business ← Administration ← API |
| `Template ID` (اختياري) | لوحة Trustpilot ← Generate widget (يُستخدم للويدجت الرسمي) |
| `Profile URL` | رابط ملفك: `https://www.trustpilot.com/review/azaluminium.com` |

- **Business Unit ID**: افتح صفحة شركتك على Trustpilot، وانسخ ما بعد `/review/` من الرابط (مثل `azaluminium.com`). هذا المعرّف يُستخدم أيضًا في كود الويدجت الرسمي.
- **Public API Key**:
  1. سجّل/سجّل الدخول إلى [trustpilot.com](https://www.trustpilot.com).
  2. من اللوحة: **Business ← Administration ← API** (قد يحتاج تفعيل حساب Business).
  3. انسخ الـ **Public API key** وضعه في حقل `trustpilot_api_key`.
- بوجود الـ Key، الموقع **يسحب التقييمات مباشرة** (آخر 6 تقييمات + TrustScore) ويعرضها كبطاقات مثل جوجل.
- بدون الـ Key يعرض فقط **الويدجت الرسمي** إذا وُضعت Business Unit ID و Template ID.
- الـ API متاح للملفات العامة؛ لأغراض العرض العام لا تحتاج API Secret.

---

## 7) خدمات أخرى (اختيارية / مستقبلًا)

### Google Calendar (للمواعيد)
| متغير | المصدر |
|---|---|
| `GOOGLE_CALENDAR_ID` | إعدادات التقويم في Google Calendar |
| `GOOGLE_API_KEY` | Google Cloud Console ← API Keys |

- من Google Cloud Console: فعّل **Google Calendar API** ثم اعمل **API Key**.
- `GOOGLE_CALENDAR_ID` تجده في إعدادات أي تقويم على [calendar.google.com](https://calendar.google.com) تحت **Settings and sharing ← Calendar ID** (غالبًا إيميل مثل `xxx@group.calendar.google.com`).

### AWS (S3 للملفات / SES للإيميل)
| متغير | المصدر |
|---|---|
| `AWS_ACCESS_KEY_ID` / `AWS_SECRET_ACCESS_KEY` | IAM User — مفاتيح الوصول |
| `AWS_DEFAULT_REGION` / `AWS_BUCKET` | منطقة S3 واسم الـ Bucket |

- من [console.aws.amazon.com](https://console.aws.amazon.com/): **IAM ← Users ← Create user** → اعمل **Access keys**.
- فعّل أذونات S3 للبكت. المفاتيح تظهر **مرة واحدة فقط** عند الإنشاء.

### Realtime (Pusher / Laravel Reverb) — للإشعارات المباشرة
| متغير | المصدر |
|---|---|
| `PUSHER_APP_ID` / `PUSHER_APP_KEY` / `PUSHER_APP_SECRET` / `PUSHER_APP_CLUSTER` | لوحة [pusher.com](https://pusher.com/) بعد إنشاء Channel App |

- المشروع يستخدم **Reverb** محليًا (مجاني) بقيم موجودة بالفعل — لا تحتاجها إلا إذا ربطت بحساب Pusher خارجي.

### Mailgun / Postmark / SES — مزوّد إيميل تابع
- تُستخدم بدل `smtp` في `MAIL_MAILER` إن أردت. المفاتيح من لوحة كل خدمة.
- `POSTMARK_API_KEY`, `RESEND_API_KEY`, `MAILGUN_DOMAIN/MAILGUN_SECRET`... غير مستخدمة حاليًا في الكود لكنها جاهزة في `config/services.php`.

### Slack (إشعارات للتيم)
- `SLACK_BOT_USER_OAUTH_TOKEN` + `SLACK_BOT_USER_DEFAULT_CHANNEL` — من لوحة [api.slack.com](https://api.slack.com/apps).

---

## إضافة Credentials جديدة مستقبلًا؟

عند إضافة أي خدمة جديدة في المشروع (كريدنشال جديدة في `.env` أو `config/services.php`):

1. أضف شرح "من أين تحصل عليها" في قسم جديد هنا.
2. أضف جدول المتغيرات + الخطوات + مثال `.env`.
3. حدث `.env.example` بنسخة فارغة من المتغيرات الجديدة.

> هذا الملف مصدر الحقيقة لجميع الـ Credentials — لا تترك أي خدمة بدون توثيق.
