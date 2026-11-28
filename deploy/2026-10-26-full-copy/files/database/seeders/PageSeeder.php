<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            // ─── About ────────────────────────────────────────────
            [
                'slug' => 'about',
                'title' => ['en' => 'About Us', 'ar' => 'من نحن'],
                'meta_title' => 'About AZ Aluminium | Precision Engineering & Architectural Elegance',
                'meta_description' => ['en' => 'Learn about AZ Aluminium\'s history, mission, and commitment to precision aluminium engineering.', 'ar' => 'تعرف على تاريخ AZ Aluminium ورسالتها والتزامها بهندسة الألومنيوم الدقيقة.'],
                'content' => ['en' => '<h2>Our Story</h2><p>Founded in 2008, AZ Aluminium has grown from a small workshop in Amsterdam to a leading provider of premium aluminium systems across Europe. Our commitment to precision engineering and architectural excellence drives everything we do.</p><h2>Our Mission</h2><p>To transform architectural visions into reality through innovative aluminium solutions that combine beauty, durability, and sustainability.</p><h2>Why Choose Us</h2><ul><li>25+ years of industry experience</li><li>European-certified manufacturing</li><li>Comprehensive 10-year warranty</li><li>Certified installation teams</li><li>End-to-end project management</li></ul>', 'ar' => '<h2>قصتنا</h2><p>تأسست AZ Aluminium في عام 2008، ونمت من ورشة عمل صغيرة في أمستردام إلى مزود رائد لأنظمة الألومنيوم الفاخرة في جميع أنحاء أوروبا. التزامنا بالهندسة الدقيقة والتميز المعماري يدفع كل ما نقوم به.</p><h2>مهمتنا</h2><p>تحويل الرؤى المعمارية إلى واقع من خلال حلول الألومنيوم المبتكرة التي تجمع بين الجمال والمتانة والاستدامة.</p><h2>لماذا تختارنا</h2><ul><li>أكثر من 25 عاماً من الخبرة الصناعية</li><li>تصنيع معتمد أوروبي</li><li>ضمان شامل لمدة 10 سنوات</li><li>فرق تركيب معتمدة</li><li>إدارة مشاريع شاملة</li></ul>'],
            ],
            // ─── Privacy Policy ────────────────────────────────────
            [
                'slug' => 'privacy-policy',
                'title' => ['en' => 'Privacy Policy', 'ar' => 'سياسة الخصوصية'],
                'meta_title' => 'Privacy Policy | AZ Aluminium',
                'meta_description' => ['en' => 'AZ Aluminium privacy policy — how we collect, use, and protect your personal data.', 'ar' => 'سياسة الخصوصية لـ AZ Aluminium — كيف نجمع ونستخدم ونحمي بياناتك الشخصية.'],
                'content' => ['en' => '<h2>Information We Collect</h2><p>We collect information you provide directly, such as your name, email address, phone number, and project details when you request a quote or contact us.</p><h2>How We Use Your Data</h2><p>Your data is used to provide our services, communicate with you about your projects, and improve our products. We never sell your personal information to third parties.</p><h2>Data Protection</h2><p>We implement industry-standard security measures to protect your data. All information is stored securely and processed in compliance with GDPR regulations.</p><h2>Your Rights</h2><p>You have the right to access, correct, or delete your personal data at any time. Contact us at privacy@azaluminium.com for any data-related requests.</p>', 'ar' => '<h2>المعلومات التي نجمعها</h2><p>نجمع المعلومات التي تقدمها مباشرة، مثل اسمك وبريدك الإلكتروني ورقم هاتفك وتفاصيل المشروع عند طلب عرض سعر أو الاتصال بنا.</p><h2>كيف نستخدم بياناتك</h2><p>تُستخدم بياناتك لتقديم خدماتنا والتواصل معك بشأن مشاريعك وتحسين منتجاتنا. نحن لا نبيع معلوماتك الشخصية أبداً لأطراف ثالثة.</p><h2>حماية البيانات</h2><p>ننفذ إجراءات أمان على مستوى الصناعة لحماية بياناتك. جميع المعلومات مخزنة بشكل آمن ومعالجتها بما يتوافق مع لوائح GDPR.</p><h2>حقوقك</h2><p>لديك الحق في الوصول إلى بياناتك الشخصية أو تصحيحها أو حذفها في أي وقت. اتصل بنا على privacy@azaluminium.com لأي طلبات متعلقة بالبيانات.</p>'],
            ],
            // ─── Terms of Service ──────────────────────────────────
            [
                'slug' => 'terms-of-service',
                'title' => ['en' => 'Terms of Service', 'ar' => 'شروط الخدمة'],
                'meta_title' => 'Terms of Service | AZ Aluminium',
                'meta_description' => ['en' => 'AZ Aluminium terms of service — terms and conditions for product sales and installation.', 'ar' => 'شروط خدمة AZ Aluminium — الشروط والأحكام لبيع المنتجات وتركيبها.'],
                'content' => ['en' => '<h2>General Terms</h2><p>These terms govern the sale and installation of AZ Aluminium products. By purchasing our products, you agree to these terms and conditions.</p><h2>Orders & Quotations</h2><p>All quotes are valid for 30 days unless otherwise stated. Orders are confirmed upon receipt of deposit payment. Prices include standard installation but exclude VAT and applicable taxes.</p><h2>Installation</h2><p>Installation is carried out by our certified teams. Site access must be provided by the customer. Any structural modifications required are the responsibility of the customer unless agreed otherwise.</p><h2>Warranty</h2><p>Products are covered by our standard warranty as specified on the product page. Warranty claims must be submitted within 14 days of discovering a defect.</p>', 'ar' => '<h2>الشروط العامة</h2><p>تحكم هذه الشروط بيع وتركيب منتجات AZ Aluminium. بشرائك منتجاتنا، فإنك توافق على هذه الشروط والأحكام.</p><h2>الطلبات وعروض الأسعار</h2><p>جميع عروض الأسعار صالحة لمدة 30 يوماً ما لم ينص على خلاف ذلك. يتم تأكيد الطلبات عند استلام دفعة التأمين. الأسعار تشمل التركيب القياسي ولكنها تستثني ضريبة القيمة المضافة والضرائب المطبقة.</p><h2>التركيب</h2><p>يتم التركيب بواسطة فرقنا المعتمدة. يجب توفير الوصول إلى الموقع من قبل العميل. أي تعديلات هيكلية مطلوبة هي مسؤولية العميل ما لم يتم الاتفاق على خلاف ذلك.</p><h2>الضمان</h2><p>المنتجات مغطاة بضماننا القياسي كما هو محدد في صفحة المنتج. يجب تقديم مطالبات الضمان في غضون 14 يوماً من اكتشاف العيب.</p>'],
            ],
            // ─── Warranty ──────────────────────────────────────────
            [
                'slug' => 'warranty',
                'title' => ['en' => 'Warranty', 'ar' => 'الضمان'],
                'meta_title' => 'Warranty | AZ Aluminium',
                'meta_description' => ['en' => 'Built to last — backed by our comprehensive warranty coverage for complete peace of mind.', 'ar' => 'مبني ليدوم — مدعوم بتغطية الضمان الشامل لدينا لراحة البال الكاملة.'],
                'content' => '',
            ],
            // ─── Maintenance Guide ─────────────────────────────────
            [
                'slug' => 'maintenance-guide',
                'title' => ['en' => 'Maintenance Guide', 'ar' => 'دليل الصيانة'],
                'meta_title' => 'Maintenance Guide | AZ Aluminium',
                'meta_description' => ['en' => 'Expert care instructions to keep your aluminium systems looking pristine and performing at their best for decades.', 'ar' => 'تعليمات العناية الخبيرة للحفاظ على أنظمة الألومنيوم الخاصة بك نقية وأدائها بأفضل شكل لعقود.'],
                'content' => ['en' => '<h2>General Care</h2><p>Regular cleaning with mild soap and water will keep your aluminium products looking new. Avoid abrasive cleaners and pressure washers.</p><h2>Seasonal Checklist</h2><p>Spring: Clean tracks and test motors. Summer: Clean glass and check screens. Autumn: Clear drainage and check seals. Winter: Remove snow gently and avoid forcing frozen parts.</p><h2>Professional Servicing</h2><p>We recommend annual professional inspection for motorised systems and biennial servicing for all products. Contact our support team to schedule.</p>', 'ar' => '<h2>العناية العامة</h2><p>التنظيف المنتظم بصابون معتدل وماء سيحافظ على منتجات الألومنيوم جديدة. تجنب المنظفات الكاشطة ومكنسات الضغط.</p><h2>قائمة موسمية</h2><p>الربيع: نظف المسارات واختبر المحركات. الصيف: نظف الزجاج وتأكد من الشبكات. الخريف: نظف التصريف وتأكد من الأختام. الشتاء: أزل الثلج بلطف وتجنب إجبار الأجزاء المتجمدة.</p><h2>الصيانة الاحترافية</h2><p>نوصي بفحص احترافي سنوي للأنظمة الآلية وخدمة كل سنتين لجميع المنتجات. اتصل بفريق الدعم لدينا لتحديد موعد.</p>'],
            ],
            // ─── Installation Support ──────────────────────────────
            [
                'slug' => 'installation-support',
                'title' => ['en' => 'Professional Installation Support', 'ar' => 'دعم التركيب الاحترافي'],
                'meta_title' => 'Installation Support | AZ Aluminium',
                'meta_description' => ['en' => 'From precision measurement to final handover — our certified installers ensure every product fits perfectly and performs flawlessly.', 'ar' => 'من القياس الدقيق إلى التسليم النهائي — يضمن القائمون بالتركيب المعتمدون لدينا أن كل منتج يناسب تماماً ويعمل بشكل لا تشوبه شائبة.'],
                'content' => ['en' => '<h2>Our Installation Process</h2><p>We follow a proven four-step approach: site survey, preparation, installation, and quality check. Each step is carried out by certified professionals.</p><h2>Site Survey</h2><p>Our engineer visits your property to take precise measurements, assess structural requirements, and discuss your design preferences.</p><h2>Quality Assurance</h2><p>Every installation is tested for smooth operation, water tightness, and thermal performance before handover. We walk you through all features and provide maintenance documentation.</p>', 'ar' => '<h2>عملية التركيب لدينا</h2><p>نتبع نهجاً مثبتاً من أربع خطوات: المسح الموقعي، التحضير، التركيب، وفحص الجودة. كل خطوة يقوم بها محترفون معتمدون.</p><h2>المسح الموقعي</h2><p>يزور مهندسنا ممتلكاتك لأخذ قياسات دقيقة وتقييم المتطلبات الهيكلية ومناقشة تفضيلات التصميم الخاصة بك.</p><h2>ضمان الجودة</h2><p>يتم اختبار كل تركيب للتشغيل السلس وإحكام الغلق المائي والأداء الحراري قبل التسليم. نشرح لك جميع الميزات ونقدم وثائق الصيانة.</p>'],
            ],
            // ─── Technical Specifications ──────────────────────────
            [
                'slug' => 'tech-specs',
                'title' => ['en' => 'Technical Specifications', 'ar' => 'المواصفات الفنية'],
                'meta_title' => 'Technical Specifications | AZ Aluminium',
                'meta_description' => ['en' => 'Detailed technical specifications for AZ Aluminium systems. Engineering data, dimensions, materials, and certifications for pergolas, verandas, doors, and glass walls.', 'ar' => 'المواصفات الفنية التفصيلية لأنظمة AZ Aluminium. البيانات الهندسية والأبعاد والمواد والشهادات للبرجولات والفيراندات والأبواب والجدران الزجاجية.'],
                'content' => ['en' => '<h2>Materials & Standards</h2><p>All AZ Aluminium products are manufactured from EN AW-6060 T6 aluminium alloy, meeting European standards EN 12020-2 and EN 755-9. Surface finishing options include anodising (AA15/AA20) and powder coating (Qualicoat Class 1).</p><h2>Thermal Performance</h2><p>Our thermally broken systems achieve U-values as low as 1.1 W/m²K, depending on configuration and glazing specifications. All systems are tested in accordance with EN ISO 10077-1.</p><h2>Wind Load Resistance</h2><p>Systems are tested to withstand wind loads up to Class C5 (EN 12210) for residential and light commercial applications, with custom reinforcement available for high-rise installations.</p><h2>Acoustic Performance</h2><p>Depending on glazing and configuration, our systems achieve sound reduction values (Rw) from 32 dB up to 45 dB for enhanced acoustic insulation.</p><h2>Fire Safety</h2><p>Aluminium is naturally non-combustible (Euroclass A1). Our systems comply with local fire safety regulations and can be integrated with fire-rated glazing solutions.</p>', 'ar' => '<h2>المواد والمعايير</h2><p>جميع منتجات AZ Aluminium مصنوعة من سبائك الألومنيوم EN AW-6060 T6، وتلبي المعايير الأوروبية EN 12020-2 و EN 755-9. تشمل خيارات التشطيب السطحي الأنودة (AA15/AA20) والطلاء المسحوق (Qualicoat Class 1).</p><h2>الأداء الحراري</h2><p>تحقق أنظمتنا المكسورة حرارياً قيم U تصل إلى 1.1 واط/م²ك، اعتماداً على التكوين ومواصفات الزجاج. جميع الأنظمة مختبرة وفقاً لـ EN ISO 10077-1.</p><h2>مقاومة حمل الرياح</h2><p>تم اختبار الأنظمة لتحمل أحمال الرياح حتى الفئة C5 (EN 12210) للتطبيقات السكنية والتجارية الخفيفة، مع توفر تعزيزات مخصصة لتركيبات المباني الشاهقة.</p><h2>الأداء الصوتي</h2><p>اعتماداً على الزجاج والتكوين، تحقق أنظمتنا قيم تقليل الصوت (Rw) من 32 ديسيبل حتى 45 ديسيبل لعزل صوتي محسّن.</p><h2>السلامة من الحرائق</h2><p>الألومنيوم غير قابل للاشتعال طبيعياً (الفئة الأوروبية A1). تتوافق أنظمتنا مع لوائح السلامة من الحرائق المحلية ويمكن دمجها مع حلول الزجاج المقاوم للحريق.</p>'],
            ],
            // ─── Contact ───────────────────────────────────────────
            [
                'slug' => 'contact',
                'title' => ['en' => 'Contact Us', 'ar' => 'اتصل بنا'],
                'meta_title' => 'Contact Us | AZ Aluminium',
                'meta_description' => ['en' => 'Get in touch with AZ Aluminium for quotes, technical consultation, or support.', 'ar' => 'تواصل مع AZ Aluminium للحصول على عروض الأسعار أو الاستشارة الفنية أو الدعم.'],
                'content' => '',
            ],
            // ─── FAQ ───────────────────────────────────────────────
            [
                'slug' => 'faq',
                'title' => ['en' => 'Frequently Asked Questions', 'ar' => 'الأسئلة الشائعة'],
                'meta_title' => 'FAQ | AZ Aluminium',
                'meta_description' => ['en' => 'Frequently asked questions about AZ Aluminium products, services, quotes, installation, and warranties.', 'ar' => 'الأسئلة المتداولة حول منتجات AZ Aluminium وخدماتها وعروض الأسعار والتركيب والضمانات.'],
                'content' => ['en' => '<h2>How do I request a quote?</h2><p>You can request a quote through our online quote builder, by email, or by phone. Our team typically responds within 24 hours with a detailed quotation.</p><h2>What is the typical lead time?</h2><p>Standard lead times range from 4 to 8 weeks depending on the product complexity and current production schedule. Custom projects may require additional time.</p><h2>Do you offer installation services?</h2><p>Yes, all our products can be installed by our certified installation teams. We provide professional fitting with a 2-year workmanship warranty.</p><h2>What warranty do you offer?</h2><p>We offer up to 10 years warranty on aluminium profiles and hardware against manufacturing defects. Terms and conditions apply depending on the product type.</p><h2>Can I get a custom size or finish?</h2><p>Absolutely. We specialise in custom-made solutions. Our technical team will work with you to design and manufacture products to your exact specifications.</p><h2>What payment methods do you accept?</h2><p>We accept bank transfers, credit cards, and financing options for qualified customers. Payment terms are discussed during the quotation process.</p>', 'ar' => '<h2>كيف يمكنني طلب عرض سعر؟</h2><p>يمكنك طلب عرض سعر من خلال أداة إنشاء عروض الأسعار عبر الإنترنت، أو عن طريق البريد الإلكتروني، أو الهاتف. يستجيب فريقنا عادةً في غضون 24 ساعة بعرض سعر مفصل.</p><h2>ما هي المهلة الزمنية النموذجية؟</h2><p>تتراوح المهل الزمنية القياسية من 4 إلى 8 أسابيع اعتماداً على تعقيد المنتج وجدول الإنتاج الحالي. قد تتطلب المشاريع المخصصة وقتاً إضافياً.</p><h2>هل تقدمون خدمات التركيب؟</h2><p>نعم، يمكن تركيب جميع منتجاتنا بواسطة فرق التركيب المعتمدة لدينا. نقدم تركيباً احترافياً مع ضمان لمدة سنتين على الصنعة.</p><h2>ما هو الضمان الذي تقدمونه؟</h2><p>نقدم ضماناً يصل إلى 10 سنوات على مقاطع الألومنيوم والأجهزة ضد عيوب التصنيع. تنطبق الشروط والأحكام حسب نوع المنتج.</p><h2>هل يمكنني الحصول على حجم أو تشطيب مخصص؟</h2><p>بالتأكيد. نحن متخصصون في الحلول المخصصة. سيعمل فريقنا الفني معك لتصميم وتصنيع منتجات وفقاً لمواصفاتك الدقيقة.</p><h2>ما هي طرق الدفع التي تقبلونها؟</h2><p>نقبل التحويلات المصرفية وبطاقات الائتمان وخيارات التمويل للعملاء المؤهلين. تتم مناقشة شروط الدفع أثناء عملية عرض السعر.</p>'],
            ],
        ];

        foreach ($pages as $data) {
            Page::updateOrCreate(
                ['slug' => $data['slug']],
                array_merge($data, ['is_active' => true, 'sort_order' => 0])
            );
        }

        // Delete the old 'terms' duplicate if it exists
        $oldTerms = Page::where('slug', 'terms')->first();
        if ($oldTerms) {
            $oldTerms->delete();
        }

        $this->command->info('Seeded ' . count($pages) . ' pages.');
    }
}
