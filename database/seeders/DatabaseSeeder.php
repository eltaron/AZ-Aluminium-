<?php
namespace Database\Seeders;

use App\Models\User;
use App\Models\Customer;
use App\Models\ProductCategory;
use App\Models\Product;
use App\Models\Quote;
use App\Models\QuoteItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Appointment;
use App\Models\Project;
use App\Models\ProjectMilestone;
use App\Models\GalleryItem;
use App\Models\Faq;
use App\Models\ContactMessage;
use App\Models\WarrantyClaim;
use App\Models\Service;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Models\Page;
use App\Models\NewsletterSubscriber;
use App\Models\Coupon;
use App\Models\ProductReview;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ═══════════════════════════════════════════════════════════════
        // 1. PERMISSIONS & ROLES
        // ═══════════════════════════════════════════════════════════════
        $permissions = [
            'view-dashboard', 'view-customers', 'create-customers', 'edit-customers', 'delete-customers',
            'view-quotes', 'create-quotes', 'edit-quotes', 'delete-quotes',
            'view-orders', 'create-orders', 'edit-orders', 'delete-orders',
            'view-products', 'create-products', 'edit-products', 'delete-products',
            'view-appointments', 'create-appointments', 'edit-appointments', 'delete-appointments',
            'view-projects', 'create-projects', 'edit-projects', 'delete-projects',
            'view-warranty-claims', 'edit-warranty-claims',
            'view-contact-messages', 'reply-contact-messages',
            'view-gallery', 'manage-gallery',
            'view-faqs', 'manage-faqs',
            'view-settings', 'update-settings',
            'view-team', 'manage-team',
            'view-testimonials', 'manage-testimonials',
            'view-pages', 'manage-pages',
            'view-newsletter', 'manage-newsletter',
            'view-coupons', 'manage-coupons',
            'view-reviews', 'manage-reviews',
        ];
        foreach ($permissions as $perm) Permission::findOrCreate($perm);

        $superAdmin = Role::findOrCreate('super-admin');
        Role::findOrCreate('admin');
        Role::findOrCreate('manager');
        Role::findOrCreate('staff');
        Role::findOrCreate('technician');
        Role::findOrCreate('customer');
        Role::findOrCreate('vendor');

        $superAdmin->syncPermissions($permissions);
        Role::findByName('admin')->syncPermissions($permissions);

        $managerPerms = array_filter($permissions, fn($p) =>
            !str_starts_with($p, 'delete-') && $p !== 'view-settings' && $p !== 'update-settings'
            && $p !== 'manage-newsletter' && $p !== 'manage-coupons'
        );
        Role::findByName('manager')->syncPermissions($managerPerms);

        Role::findByName('staff')->syncPermissions([
            'view-dashboard', 'view-quotes', 'view-orders', 'view-customers',
            'view-appointments', 'view-projects', 'view-contact-messages',
        ]);

        // ═══════════════════════════════════════════════════════════════
        // 2. USERS
        // ═══════════════════════════════════════════════════════════════
        $admin = User::create([
            'name' => 'Ahmed Hassan', 'email' => 'admin@azaluminium.com',
            'password' => bcrypt('password'), 'phone' => '+31 6 12345678', 'is_active' => true,
        ]);
        $admin->assignRole('super-admin');

        $staffUsers = [
            ['name' => 'Lina de Vries', 'email' => 'lina@azaluminium.com', 'role' => 'admin'],
            ['name' => 'Marco Rossi', 'email' => 'marco@azaluminium.com', 'role' => 'manager'],
            ['name' => 'Sara Bakker', 'email' => 'sara@azaluminium.com', 'role' => 'staff'],
        ];
        foreach ($staffUsers as $u) {
            $user = User::create([
                'name' => $u['name'], 'email' => $u['email'],
                'password' => bcrypt('password'), 'phone' => '+31 6 ' . rand(10000000, 99999999),
                'is_active' => true,
            ]);
            $user->assignRole($u['role']);
        }

        // Technician user (for technician portal)
        $marco = User::create([
            'name' => 'Marco van Dijk', 'email' => 'marco.vandijk@azaluminium.com',
            'password' => bcrypt('password'), 'phone' => '+31 6 11998877', 'is_active' => true,
        ]);
        $marco->assignRole('technician');

        // ═══════════════════════════════════════════════════════════════
        // 3. CUSTOMERS
        // ═══════════════════════════════════════════════════════════════
        $customersData = [
            ['company_name' => 'Amsterdam Residence BV', 'contact_name' => 'Pieter van Dam', 'email' => 'pieter@amsterdamresidence.nl', 'phone' => '+31 20 5550101', 'city' => 'Amsterdam', 'country' => 'Netherlands'],
            ['company_name' => 'Berg Architects', 'contact_name' => 'Peter van den Berg', 'email' => 'peter@bergarchitects.nl', 'phone' => '+31 20 5550102', 'city' => 'Rotterdam', 'country' => 'Netherlands'],
            ['company_name' => 'The Hague Luxury Homes', 'contact_name' => 'Sophie de Wit', 'email' => 'sophie@hagueluxury.nl', 'phone' => '+31 70 5550103', 'city' => 'Den Haag', 'country' => 'Netherlands'],
            ['company_name' => 'Utrecht Design Studio', 'contact_name' => 'Jan Jansen', 'email' => 'jan@utrechtstudio.nl', 'phone' => '+31 30 5550104', 'city' => 'Utrecht', 'country' => 'Netherlands'],
            ['company_name' => 'Eindhoven Tech Park', 'contact_name' => 'Emma Philips', 'email' => 'emma@eindhovenpark.nl', 'phone' => '+31 40 5550105', 'city' => 'Eindhoven', 'country' => 'Netherlands'],
            ['company_name' => 'Maastricht Heritage Homes', 'contact_name' => 'Luc Dubois', 'email' => 'luc@maastrichthomes.nl', 'phone' => '+31 43 5550106', 'city' => 'Maastricht', 'country' => 'Netherlands'],
            ['company_name' => 'Groningen Modern Living', 'contact_name' => 'Anna de Jong', 'email' => 'anna@groningenmodern.nl', 'phone' => '+31 50 5550107', 'city' => 'Groningen', 'country' => 'Netherlands'],
        ];
        foreach ($customersData as $c) {
            Customer::create([
                'company_name' => $c['company_name'],
                'contact_name' => $c['contact_name'],
                'email' => $c['email'],
                'phone' => $c['phone'],
                'mobile' => '+31 6 ' . rand(10000000, 99999999),
                'address' => rand(1, 500) . ' ' . ['Keizersgracht', 'Herengracht', 'Prinsengracht', 'Damrak', 'Leidsestraat', 'Kalverstraat'][array_rand(['Keizersgracht', 'Herengracht', 'Prinsengracht', 'Damrak', 'Leidsestraat', 'Kalverstraat'])],
                'city' => $c['city'],
                'country' => $c['country'],
                'postal_code' => rand(1000, 9999) . ' ' . chr(rand(65, 90)) . chr(rand(65, 90)),
                'vat_number' => 'NL' . rand(1000000000, 9999999999) . 'B01',
                'currency' => 'EUR', 'language' => 'en', 'status' => 'active',
                'notes' => fake()->optional(0.3)->sentence(),
            ]);
        }

        // ═══════════════════════════════════════════════════════════════
        // 4. PRODUCT CATEGORIES
        // ═══════════════════════════════════════════════════════════════
        $catOrder = 0;
        $categories = [
            [
                'name' => ['en' => 'Doors & Windows', 'ar' => 'الأبواب والنوافذ'],
                'description' => ['en' => 'Premium aluminium doors and window systems for residential and commercial projects.', 'ar' => 'أنظمة أبواب ونوافذ ألومنيوم فاخرة للمشاريع السكنية والتجارية.'],
            ],
            [
                'name' => ['en' => 'Pergolas & Verandas', 'ar' => 'البرجولات والشرفات'],
                'description' => ['en' => 'Bioclimatic pergolas and veranda systems that adapt to every season.', 'ar' => 'برجولات مناخية حيوية وأنظمة شرفات تتكيف مع كل فصل.'],
            ],
            [
                'name' => ['en' => 'Glass Wall Systems', 'ar' => 'أنظمة الجدران الزجاجية'],
                'description' => ['en' => 'Sliding and folding glass wall systems for seamless indoor-outdoor living.', 'ar' => 'أنظمة جدران زجاجية منزلقة وقابلة للطي للمعيشة الداخلية والخارجية المثالية.'],
            ],
            [
                'name' => ['en' => 'Roller Shutters', 'ar' => 'الستائر الدوارة'],
                'description' => ['en' => 'Motorised and manual roller shutters for security and insulation.', 'ar' => 'ستائر دوارة آلية ويدوية للأمان والعزل.'],
            ],
            [
                'name' => ['en' => 'Winter Gardens', 'ar' => 'الحدائق الشتوية'],
                'description' => ['en' => 'Fully enclosed aluminium and glass structures for year-round garden enjoyment.', 'ar' => 'هياكل ألومنيوم وزجاج مغلقة بالكامل للاستمتاع بالحديقة طوال العام.'],
            ],
        ];
        foreach ($categories as $cat) {
            ProductCategory::create([
                'name' => $cat['name'],
                'slug' => Str::slug($cat['name']['en']),
                'description' => $cat['description'],
                'sort_order' => $catOrder++, 'is_active' => true,
            ]);
        }

        // ═══════════════════════════════════════════════════════════════
        // 5. PRODUCTS
        // ═══════════════════════════════════════════════════════════════
        $specs = [
            ['width' => '4000mm', 'height' => '3000mm', 'profile' => '70mm thermal break', 'max wind resistance' => 'C5', 'water tightness' => 'E1200', 'u-value' => '1.2 W/m²K'],
            ['width' => '2500mm', 'height' => '2000mm', 'profile' => '45mm', 'motor' => 'Somfy 40Nm', 'noise level' => '<45dB', 'insulation' => 'R=0.25 m²K/W'],
            ['width' => '6000mm', 'height' => '2500mm', 'profile' => '60mm thermal break', 'glass' => 'double glazing 44mm', 'weight capacity' => '400kg per panel', 'u-value' => '1.1 W/m²K'],
            ['width' => '1200mm', 'height' => '2800mm', 'profile' => '70mm thermal break', 'lock type' => 'multi-point 7-pin', 'hinges' => 'adjustable 3D', 'u-value' => '0.9 W/m²K'],
            ['width' => '5000mm', 'height' => '3500mm', 'profile' => '80mm structural', 'louvre pitch' => 'adjustable 0°-135°', 'max wind load' => '120 km/h', 'integrated gutter' => 'hidden drainage'],
            ['width' => '3000mm', 'height' => '2500mm', 'profile' => '50mm', 'glass' => 'tempered 8mm + 8mm', 'track type' => 'bottom roller with anti-derailment', 'max panels' => '6'],
        ];

        $productsData = [
            ['cat_idx' => 0, 'name' => ['en' => 'Bioclimatic Pergola 4×3m', 'ar' => 'برجولة مناخية 4×3 متر'], 'price' => 12500, 'warranty' => 10, 'specs_idx' => 4],
            ['cat_idx' => 0, 'name' => ['en' => 'Motorised Roller Shutter 2.5×2m', 'ar' => 'ستارة دوارة آلية 2.5×2 متر'], 'price' => 3800, 'warranty' => 5, 'specs_idx' => 1],
            ['cat_idx' => 2, 'name' => ['en' => 'Sliding Glass Wall 6m', 'ar' => 'جدار زجاجي منزلق 6 متر'], 'price' => 15800, 'warranty' => 8, 'specs_idx' => 2],
            ['cat_idx' => 0, 'name' => ['en' => 'Aluminium Entrance Door', 'ar' => 'باب مدخل ألومنيوم'], 'price' => 4200, 'warranty' => 10, 'specs_idx' => 3],
            ['cat_idx' => 0, 'name' => ['en' => 'Sliding Door System 5m', 'ar' => 'نظام باب منزلق 5 متر'], 'price' => 8900, 'warranty' => 10, 'specs_idx' => 0],
            ['cat_idx' => 1, 'name' => ['en' => 'Winter Garden 5×4m', 'ar' => 'حديقة شتوية 5×4 متر'], 'price' => 28000, 'warranty' => 10, 'specs_idx' => 4],
            ['cat_idx' => 3, 'name' => ['en' => 'Security Roller Shutter 3×2.5m', 'ar' => 'ستارة أمان دوارة 3×2.5 متر'], 'price' => 5200, 'warranty' => 5, 'specs_idx' => 1],
            ['cat_idx' => 2, 'name' => ['en' => 'Folding Glass Wall 8m', 'ar' => 'جدار زجاجي قابل للطي 8 متر'], 'price' => 22000, 'warranty' => 8, 'specs_idx' => 5],
            ['cat_idx' => 0, 'name' => ['en' => 'Aluminium Casement Window', 'ar' => 'نافذة ألومنيوم مفصلية'], 'price' => 1800, 'warranty' => 10, 'specs_idx' => 0],
            ['cat_idx' => 4, 'name' => ['en' => 'Winter Garden Compact 3×3m', 'ar' => 'حديقة شتوية صغيرة 3×3 متر'], 'price' => 18500, 'warranty' => 10, 'specs_idx' => 4],
            ['cat_idx' => 1, 'name' => ['en' => 'Pergola with LED System 4×5m', 'ar' => 'برجولة بنظام إضاءة LED 4×5 متر'], 'price' => 16500, 'warranty' => 10, 'specs_idx' => 4],
            ['cat_idx' => 3, 'name' => ['en' => 'Compact Roller Shutter 1.5×1.5m', 'ar' => 'ستارة دوارة صغيرة 1.5×1.5 متر'], 'price' => 2100, 'warranty' => 5, 'specs_idx' => 1],
        ];

        $cats = ProductCategory::all();
        foreach ($productsData as $i => $p) {
            Product::create([
                'category_id' => $cats[$p['cat_idx']]->id,
                'name' => $p['name'],
                'slug' => Str::slug($p['name']['en']),
                'short_description' => [
                    'en' => 'Premium quality ' . $p['name']['en'] . ' — engineered for durability and elegance.',
                    'ar' => $p['name']['ar'] . ' عالي الجودة — مصمم للمتانة والأناقة.',
                ],
                'description' => [
                    'en' => "Our {$p['name']['en']} represents the pinnacle of aluminium engineering. Crafted from high-grade aluminium alloys with precision manufacturing, this product delivers exceptional performance, thermal efficiency, and aesthetic appeal. Backed by our comprehensive {$p['warranty']}-year warranty and designed to meet European standards.",
                    'ar' => "{$p['name']['ar']} تمثل قمة هندسة الألومنيوم. مصنوعة من سبائك ألومنيوم عالية الجودة بتصنيع دقيق، يوفر هذا المنتج أداء استثنائي وكفاءة حرارية وجاذبية جمالية. مدعومة بضماننا الشامل لمدة {$p['warranty']} سنوات ومصممة لتلبية المعايير الأوروبية.",
                ],
                'technical_specs' => $specs[$p['specs_idx']],
                'options' => [
                    'colors' => ['Anthracite Grey', 'Matt Black', 'White', 'Silver', 'Bronze', 'Custom RAL'],
                    'finishes' => ['Powder Coating', 'Anodised', 'Wood-effect'],
                    'glass_types' => ['Double Glazing', 'Triple Glazing', 'Laminated Safety Glass', 'Solar Control Glass'],
                ],
                'base_price' => $p['price'],
                'warranty_years' => $p['warranty'],
                'is_active' => true,
                'sort_order' => $i,
            ]);
        }

        // ═══════════════════════════════════════════════════════════════
        // 6. FAQS
        // ═══════════════════════════════════════════════════════════════
        $faqs = [
            ['category' => 'installation', 'q' => ['en' => 'How long does installation typically take?', 'ar' => 'كم من الوقت يستغرق التركيب عادة؟'], 'a' => ['en' => 'Most standard installations (doors or windows) take 1-2 days. Larger projects like pergolas or winter gardens may take 3-7 days depending on complexity and site conditions.', 'ar' => 'معظم التركيبات القياسية (الأبواب أو النوافذ) تستغرق 1-2 يوم. المشاريع الأكبر مثل البرجولات أو الحدائق الشتوية قد تستغرق 3-7 أيام حسب التعقيد وظروف الموقع.']],
            ['category' => 'warranty', 'q' => ['en' => 'What is your warranty coverage?', 'ar' => 'ما هو تغطية الضمان؟'], 'a' => ['en' => 'We offer up to 10 years warranty on aluminium profiles and hardware against manufacturing defects. Installation workmanship is covered by a 2-year warranty. Glass and motorised components carry their own manufacturer warranties.', 'ar' => 'نقدم ضماناً يصل إلى 10 سنوات على مقاطع الألومنيوم والتجهيزات ضد عيوب التصنيع. أعمال التركيب مغطاة بضمان لمدة عامين. الزجاج والمكونات الآلية تحمل ضمانات الشركة المصنعة الخاصة بها.']],
            ['category' => 'maintenance', 'q' => ['en' => 'How do I clean my aluminium products?', 'ar' => 'كيف أنظف منتجات الألومنيوم الخاصة بي؟'], 'a' => ['en' => 'Use mild soap and warm water with a soft cloth. Avoid harsh chemicals, bleach, or abrasive cleaners. Rinse thoroughly and dry with a clean cloth. For glass surfaces, use standard glass cleaner.', 'ar' => 'استخدم صابون معتدل وماء دافئ مع قطعة قماش ناعمة. تجنب المواد الكيميائية القاسية والمبيضات والمنظفات الكاشفة. اشطف جيداً وجفف بقطعة قماش نظيفة. للأسطح الزجاجية، استخدم منظف زجاج عادي.']],
            ['category' => 'products', 'q' => ['en' => 'Can I customise the colour of my aluminium products?', 'ar' => 'هل يمكنني تخصيص لون منتجات الألومنيوم؟'], 'a' => ['en' => 'Yes! We offer a wide range of colours including standard RAL colours, anodised finishes, and wood-effect textures. Our powder coating facility can match virtually any colour you need.', 'ar' => 'نعم! نقدم مجموعة واسعة من الألوان بما في ذلك ألوان RAL القياسية والتشطيبات المؤكسدة وتأثيرات الخشب. يمكن لمنشأة الطلاء بالبودرة الخاصة بنا مطابقة أي لون تحتاجه تقريباً.']],
            ['category' => 'installation', 'q' => ['en' => 'Do I need to prepare anything before installation?', 'ar' => 'هل أحتاج لتجهيز أي شيء قبل التركيب؟'], 'a' => ['en' => 'We recommend clearing the work area of furniture and decorations. Ensure there is clear access to the installation site. Our team will advise on any specific preparations during the site survey.', 'ar' => 'نوصي بتفريغ منطقة العمل من الأثاث والديكورات. تأكد من وجود وصول واضح لموقع التركيب. سينصح فريقنا بأي تجهيزات محددة أثناء المسح الموقعي.']],
            ['category' => 'warranty', 'q' => ['en' => 'Is installation covered under warranty?', 'ar' => 'هل التركيب مغطى بالضمان؟'], 'a' => ['en' => 'Yes, all installations performed by AZ Aluminium certified teams come with a 2-year workmanship warranty. This covers fitting defects and ensures your products perform as intended.', 'ar' => 'نعم، جميع التركيبات التي تقوم بها فرق AZ Aluminium المعتمدة تأتي مع ضمان صنعة لمدة عامين. يغطي هذا عيوب التركيب ويضمن أداء منتجاتك كما هو مقصود.']],
            ['category' => 'products', 'q' => ['en' => 'What is a bioclimatic pergola?', 'ar' => 'ما هي البرجولة المناخية الحيوية؟'], 'a' => ['en' => 'A bioclimatic pergola features adjustable aluminium louvres that can be angled to control sunlight, ventilation, and temperature. It can include integrated LED lighting, rain sensors, and motorised operation for year-round comfort.', 'ar' => 'تتميز البرجولة المناخية الحيوية بشرائح ألومنيوم قابلة للتعديل يمكن زاويتها للتحكم في ضوء الشمس والتهوية ودرجة الحرارة. يمكن أن تشمل إضاءة LED مدمجة وأجهزة استشعار المطر وتشغيل آلي للراحة على مدار العام.']],
            ['category' => 'maintenance', 'q' => ['en' => 'How often should I lubricate moving parts?', 'ar' => 'كم مرة يجب تزييت الأجزاء المتحركة؟'], 'a' => ['en' => 'We recommend lubricating hinges, tracks, and locking mechanisms twice a year with a silicone-based lubricant. Avoid oil-based products that attract dust. Schedule professional servicing every 2 years for motorised systems.', 'ar' => 'نوصي بتزييت المفصلات والمسارات وآليات القفل مرتين في السنة باستخدام مادة تشحيم قائمة على السيليكون. تجنب المنتجات الزيتية التي تجذب الغبار. حدد موعد خدمة احترافية كل سنتين للأنظمة الآلية.']],
        ];
        foreach ($faqs as $i => $f) {
            Faq::create([
                'question' => $f['q'], 'answer' => $f['a'],
                'category' => $f['category'], 'sort_order' => $i, 'is_active' => true,
            ]);
        }

        // ═══════════════════════════════════════════════════════════════
        // 7. SERVICES
        // ═══════════════════════════════════════════════════════════════
        $icons = ['fa-building', 'fa-umbrella', 'fa-window-restore', 'fa-shield', 'fa-bolt', 'fa-ruler-combined', 'fa-paint-roller', 'fa-toolbox'];
        $services = [
            ['name' => ['en' => 'Door & Window Fitting', 'ar' => 'تركيب الأبواب والنوافذ'], 'desc' => ['en' => 'Precision installation of aluminium doors, sliding systems, and windows with airtight sealing and smooth operation.', 'ar' => 'تركيب دقيق للأبواب الألومنيوم والأنظمة المنزلقة والنوافذ مع إحكام غلق الهواء وتشغيل سلس.']],
            ['name' => ['en' => 'Pergola & Veranda Assembly', 'ar' => 'تجميع البرجولات والشرفات'], 'desc' => ['en' => 'Full assembly of bioclimatic pergolas, winter gardens, and verandas with electrical integration and smart home connectivity.', 'ar' => 'تجميع كامل للبرجولات المناخية والحدائق الشتوية والشرفات مع التكامل الكهربائي والاتصال بالمنزل الذكي.']],
            ['name' => ['en' => 'Glass Wall Systems', 'ar' => 'أنظمة الجدران الزجاجية'], 'desc' => ['en' => 'Expert installation of sliding and folding glass wall systems for seamless indoor-outdoor transitions in residential and commercial spaces.', 'ar' => 'تركيب خبير لأنظمة الجدران الزجاجية المنزلقة والقابلة للطي للانتقال السلس بين الداخل والخارج في المساحات السكنية والتجارية.']],
            ['name' => ['en' => 'Roller Shutter Mounting', 'ar' => 'تركيب الستائر الدوارة'], 'desc' => ['en' => 'Professional mounting of manual and motorised roller shutters with security testing, insulation verification, and remote control setup.', 'ar' => 'تركيب احترافي للستائر الدوارة اليدوية والآلية مع اختبار الأمان والتحقق من العزل وإعداد التحكم عن بعد.']],
            ['name' => ['en' => 'Electrical Integration', 'ar' => 'التكامل الكهربائي'], 'desc' => ['en' => 'Complete wiring and configuration of motorised systems, smart home integration (HomeKit, Alexa, Google Home), and centralized remote control.', 'ar' => 'أسلاك كاملة وتكوين للأنظمة الآلية والتكامل مع المنزل الذكي والتحكم المركزي عن بعد.']],
            ['name' => ['en' => 'Custom Modifications', 'ar' => 'التعديلات المخصصة'], 'desc' => ['en' => 'On-site adjustments, custom fitting solutions, and adaptations for non-standard openings to ensure perfect integration with your architecture.', 'ar' => 'تعديلات في الموقع وحلول تركيب مخصصة وتكييف للفتحات غير القياسية لضمان التكامل المثالي مع هندسة المباني الخاصة بك.']],
            ['name' => ['en' => 'Powder Coating Services', 'ar' => 'خدمات الطلاء بالبودرة'], 'desc' => ['en' => 'In-house powder coating facility offering a wide range of RAL colours, textured finishes, and wood-effect coatings with durability guarantees.', 'ar' => 'منشأة طلاء بودرة داخلية تقدم مجموعة واسعة من ألوان RAL والتشطيبات المحببة وطلاءات تأثير الخشب مع ضمانات المتانة.']],
            ['name' => ['en' => 'Maintenance & Repairs', 'ar' => 'الصيانة والإصلاحات'], 'desc' => ['en' => 'Scheduled maintenance programs and rapid repair services for all aluminium products, including motor diagnostics, seal replacement, and hardware adjustment.', 'ar' => 'برامج صيانة مجدولة وخدمات إصلاح سريعة لجميع منتجات الألومنيوم بما في ذلك تشخيص المحركات واستبدال الأختام وضبط التجهيزات.']],
        ];
        foreach ($services as $i => $s) {
            Service::create([
                'name' => $s['name'], 'slug' => Str::slug($s['name']['en']),
                'description' => $s['desc'], 'icon' => $icons[$i],
                'sort_order' => $i, 'is_active' => true,
            ]);
        }

        // ═══════════════════════════════════════════════════════════════
        // 8. TEAM MEMBERS
        // ═══════════════════════════════════════════════════════════════
        $team = [
            ['name' => 'Ahmed Hassan', 'pos' => ['en' => 'CEO & Founder', 'ar' => 'الرئيس التنفيذي والمؤسس'], 'bio' => ['en' => 'Over 25 years of experience in the aluminium and construction industry. Founded AZ Aluminium with a vision to bring European precision to every project.', 'ar' => 'أكثر من 25 عاماً من الخبرة في صناعة الألومنيوم والبناء. أسس AZ Aluminium برؤية لجلب الدقة الأوروبية لكل مشروع.']],
            ['name' => 'Lina de Vries', 'pos' => ['en' => 'Head of Design', 'ar' => 'رئيسة قسم التصميم'], 'bio' => ['en' => 'Award-winning architect with 15 years of experience specialising in aluminium facade systems and sustainable building envelopes.', 'ar' => 'مهندسة معمارية حاصلة على جوائز مع 15 عاماً من الخبرة متخصصة في أنظمة واجهات الألومنيوم وأغلفة المباني المستدامة.']],
            ['name' => 'Marco Rossi', 'pos' => ['en' => 'Operations Director', 'ar' => 'مدير العمليات'], 'bio' => ['en' => 'Expert in supply chain management and project logistics. Ensures every installation is delivered on time and within budget.', 'ar' => 'خبير في إدارة سلسلة التوريد ولوجستيات المشاريع. يضمن تسليم كل تركيب في الوقت المحدد وضمن الميزانية.']],
            ['name' => 'Sara Bakker', 'pos' => ['en' => 'Customer Relations Manager', 'ar' => 'مديرة علاقات العملاء'], 'bio' => ['en' => 'Dedicated to providing exceptional customer experiences from first contact to post-installation support.', 'ar' => 'مكرسة لتقديم تجارب استثنائية للعملاء من أول اتصال إلى دعم ما بعد التركيب.']],
            ['name' => 'Thomas de Groot', 'pos' => ['en' => 'Senior Installation Engineer', 'ar' => 'مهندس تركيب أول'], 'bio' => ['en' => 'Certified master installer with expertise in complex glass wall systems and large-scale commercial projects.', 'ar' => 'مركب رئيسي معتمد بخبرة في أنظمة الجدران الزجاجية المعقدة والمشاريع التجارية واسعة النطاق.']],
            ['name' => 'Fatima El-Amrani', 'pos' => ['en' => 'Quality Control Manager', 'ar' => 'مديرة مراقبة الجودة'], 'bio' => ['en' => 'Ensures every product meets our strict quality standards through rigorous testing and inspection protocols.', 'ar' => 'تضمن أن كل منتج يلبي معايير الجودة الصارمة من خلال بروتوكولات اختبار وتفتيش دقيقة.']],
        ];
        foreach ($team as $i => $t) {
            TeamMember::create([
                'name' => $t['name'], 'position' => $t['pos'], 'bio' => $t['bio'],
                'email' => Str::slug($t['name'], '.') . '@azaluminium.com',
                'phone' => '+31 6 ' . rand(10000000, 99999999),
                'sort_order' => $i, 'is_active' => true,
            ]);
        }

        // ═══════════════════════════════════════════════════════════════
        // 9. TESTIMONIALS
        // ═══════════════════════════════════════════════════════════════
        $testimonials = [
            ['name' => 'John & Maria S.', 'company' => 'Amsterdam Residence', 'content' => ['en' => 'AZ Aluminium transformed our home with their beautiful glass wall system. The quality and service exceeded our expectations. Our living room now opens completely to the garden — it is magical.', 'ar' => 'قامت AZ Aluminium بتحويل منزلنا بنظام الجدار الزجاجي الجميل. الجودة والخدمة تجاوزتا توقعاتنا. غرفة المعيشة لدينا تفتح الآن بالكامل على الحديقة - إنه ساحر.'], 'rating' => 5],
            ['name' => 'Peter van den Berg', 'company' => 'Berg Architects', 'content' => ['en' => 'We have specified AZ Aluminium products on multiple commercial projects. Their precision engineering, reliable delivery, and technical support are unmatched in the industry.', 'ar' => 'لقد حددنا منتجات AZ Aluminium في مشاريع تجارية متعددة. هندستهم الدقيقة والتسليم الموثوق به والدعم الفني لا مثيل لها في الصناعة.'], 'rating' => 5],
            ['name' => 'Sophie de Wit', 'company' => 'Haagse Luxury Development', 'content' => ['en' => 'The bioclimatic pergola we installed has been a game-changer for our outdoor space. The motorised louvres respond automatically to rain and sun. Highly recommended!', 'ar' => 'البرجولة المناخية الحيوية التي قمنا بتركيبها كانت بمثابة نقلة نوعية لمساحتنا الخارجية. تستجيب الشرائح الآلية تلقائياً للمطر والشمس. أوصي بها بشدة!'], 'rating' => 5],
            ['name' => 'Jan & Elise Jansen', 'company' => 'Utrecht Residence', 'content' => ['en' => 'From the initial consultation to the final installation, the team was professional and courteous. Our new aluminium windows have significantly improved our home\'s insulation and noise reduction.', 'ar' => 'من الاستشارة الأولية إلى التركيب النهائي، كان الفريق محترفاً ومهذباً. نوافذ الألومنيوم الجديدة لدينا حسنت بشكل كبير عزل المنزل وتقليل الضوضاء.'], 'rating' => 4],
            ['name' => 'Emma Philips', 'company' => 'Eindhoven Tech Campus', 'content' => ['en' => 'The glass wall installation for our office lobby created an impressive entrance. AZ Aluminium managed the entire project flawlessly. We are extremely satisfied.', 'ar' => 'تركيب الجدار الزجاجي لبهو مكتبنا خلق مدخلاً مثيراً للإعجاب. أدارت AZ Aluminium المشروع بأكمله بشكل لا تشوبه شائبة. نحن راضون للغاية.'], 'rating' => 5],
        ];
        foreach ($testimonials as $t) {
            Testimonial::create([
                'customer_name' => $t['name'], 'company' => $t['company'],
                'content' => $t['content'], 'rating' => $t['rating'], 'is_active' => true,
            ]);
        }

        // ═══════════════════════════════════════════════════════════════
        // 10. PAGES (CMS)
        // ═══════════════════════════════════════════════════════════════
        $pages = [
            [
                'slug' => 'about', 'template' => 'default',
                'title' => ['en' => 'About Us', 'ar' => 'من نحن'],
                'content' => ['en' => "<h2>Our Story</h2><p>Founded in 2008, AZ Aluminium has grown from a small workshop in Amsterdam to a leading provider of premium aluminium systems across Europe. Our commitment to precision engineering and architectural excellence drives everything we do.</p><h2>Our Mission</h2><p>To transform architectural visions into reality through innovative aluminium solutions that combine beauty, durability, and sustainability.</p><h2>Why Choose Us</h2><ul><li>25+ years of industry experience</li><li>European-certified manufacturing</li><li>Comprehensive 10-year warranty</li><li>Certified installation teams</li><li>End-to-end project management</li></ul>", 'ar' => "<h2>قصتنا</h2><p>تأسست AZ Aluminium في عام 2008، ونمت من ورشة عمل صغيرة في أمستردام إلى مزود رائد لأنظمة الألومنيوم الفاخرة في جميع أنحاء أوروبا. التزامنا بالهندسة الدقيقة والتميز المعماري يدفع كل ما نقوم به.</p><h2>مهمتنا</h2><p>تحويل الرؤى المعمارية إلى واقع من خلال حلول الألومنيوم المبتكرة التي تجمع بين الجمال والمتانة والاستدامة.</p><h2>لماذا تختارنا</h2><ul><li>أكثر من 25 عاماً من الخبرة الصناعية</li><li>تصنيع معتمد أوروبي</li><li>ضمان شامل لمدة 10 سنوات</li><li>فرق تركيب معتمدة</li><li>إدارة مشاريع شاملة</li></ul>"],
                'meta_title' => 'About AZ Aluminium | Precision Engineering & Architectural Elegance',
                'meta_description' => ['en' => 'Learn about AZ Aluminium\'s history, mission, and commitment to precision aluminium engineering.', 'ar' => 'تعرف على تاريخ AZ Aluminium ورسالتها والتزامها بهندسة الألومنيوم الدقيقة.'],
            ],
            [
                'slug' => 'privacy-policy', 'template' => 'default',
                'title' => ['en' => 'Privacy Policy', 'ar' => 'سياسة الخصوصية'],
                'content' => ['en' => "<h2>Information We Collect</h2><p>We collect information you provide directly, such as your name, email address, phone number, and project details when you request a quote or contact us.</p><h2>How We Use Your Data</h2><p>Your data is used to provide our services, communicate with you about your projects, and improve our products. We never sell your personal information to third parties.</p><h2>Data Protection</h2><p>We implement industry-standard security measures to protect your data. All information is stored securely and processed in compliance with GDPR regulations.</p><h2>Your Rights</h2><p>You have the right to access, correct, or delete your personal data at any time. Contact us at privacy@azaluminium.com for any data-related requests.</p>", 'ar' => "<h2>المعلومات التي نجمعها</h2><p>نجمع المعلومات التي تقدمها مباشرة، مثل اسمك وبريدك الإلكتروني ورقم هاتفك وتفاصيل المشروع عند طلب عرض سعر أو الاتصال بنا.</p><h2>كيف نستخدم بياناتك</h2><p>تُستخدم بياناتك لتقديم خدماتنا والتواصل معك بشأن مشاريعك وتحسين منتجاتنا. نحن لا نبيع معلوماتك الشخصية أبداً لأطراف ثالثة.</p><h2>حماية البيانات</h2><p>ننفذ إجراءات أمان على مستوى الصناعة لحماية بياناتك. جميع المعلومات مخزنة بشكل آمن ومعالجتها بما يتوافق مع لوائح GDPR.</p><h2>حقوقك</h2><p>لديك الحق في الوصول إلى بياناتك الشخصية أو تصحيحها أو حذفها في أي وقت. اتصل بنا على privacy@azaluminium.com لأي طلبات متعلقة بالبيانات.</p>"],
                'meta_title' => 'Privacy Policy | AZ Aluminium',
                'meta_description' => ['en' => 'AZ Aluminium privacy policy — how we collect, use, and protect your personal data.', 'ar' => 'سياسة الخصوصية لـ AZ Aluminium — كيف نجمع ونستخدم ونحمي بياناتك الشخصية.'],
            ],
            [
                'slug' => 'terms-of-service', 'template' => 'default',
                'title' => ['en' => 'Terms of Service', 'ar' => 'شروط الخدمة'],
                'content' => ['en' => "<h2>General Terms</h2><p>These terms govern the sale and installation of AZ Aluminium products. By purchasing our products, you agree to these terms and conditions.</p><h2>Orders & Quotations</h2><p>All quotes are valid for 30 days unless otherwise stated. Orders are confirmed upon receipt of deposit payment. Prices include standard installation but exclude VAT and applicable taxes.</p><h2>Installation</h2><p>Installation is carried out by our certified teams. Site access must be provided by the customer. Any structural modifications required are the responsibility of the customer unless agreed otherwise.</p><h2>Warranty</h2><p>Products are covered by our standard warranty as specified on the product page. Warranty claims must be submitted within 14 days of discovering a defect.</p>", 'ar' => "<h2>الشروط العامة</h2><p>تحكم هذه الشروط بيع وتركيب منتجات AZ Aluminium. بشرائك منتجاتنا، فإنك توافق على هذه الشروط والأحكام.</p><h2>الطلبات وعروض الأسعار</h2><p>جميع عروض الأسعار صالحة لمدة 30 يوماً ما لم ينص على خلاف ذلك. يتم تأكيد الطلبات عند استلام دفعة التأمين. الأسعار تشمل التركيب القياسي ولكنها تستثني ضريبة القيمة المضافة والضرائب المطبقة.</p><h2>التركيب</h2><p>يتم التركيب بواسطة فرقنا المعتمدة. يجب توفير الوصول إلى الموقع من قبل العميل. أي تعديلات هيكلية مطلوبة هي مسؤولية العميل ما لم يتم الاتفاق على خلاف ذلك.</p><h2>الضمان</h2><p>المنتجات مغطاة بضماننا القياسي كما هو محدد في صفحة المنتج. يجب تقديم مطالبات الضمان في غضون 14 يوماً من اكتشاف العيب.</p>"],
                'meta_title' => 'Terms of Service | AZ Aluminium',
                'meta_description' => ['en' => 'AZ Aluminium terms of service — terms and conditions for product sales and installation.', 'ar' => 'شروط خدمة AZ Aluminium — الشروط والأحكام لبيع المنتجات وتركيبها.'],
            ],
            [
                'slug' => 'maintenance-guide', 'template' => 'default',
                'title' => ['en' => 'Maintenance Guide', 'ar' => 'دليل الصيانة'],
                'content' => ['en' => "<h2>General Care</h2><p>Regular cleaning with mild soap and water will keep your aluminium products looking new. Avoid abrasive cleaners and pressure washers.</p><h2>Seasonal Checklist</h2><p>Spring: Clean tracks and test motors. Summer: Clean glass and check screens. Autumn: Clear drainage and check seals. Winter: Remove snow gently and avoid forcing frozen parts.</p><h2>Professional Servicing</h2><p>We recommend annual professional inspection for motorised systems and biennial servicing for all products. Contact our support team to schedule.</p>", 'ar' => "<h2>العناية العامة</h2><p>التنظيف المنتظم بصابون معتدل وماء سيحافظ على منتجات الألومنيوم جديدة. تجنب المنظفات الكاشطة ومكنسات الضغط.</p><h2>قائمة موسمية</h2><p>الربيع: نظف المسارات واختبر المحركات. الصيف: نظف الزجاج وتأكد من الشبكات. الخريف: نظف التصريف وتأكد من الأختام. الشتاء: أزل الثلج بلطف وتجنب إجبار الأجزاء المتجمدة.</p><h2>الصيانة الاحترافية</h2><p>نوصي بفحص احترافي سنوي للأنظمة الآلية وخدمة كل سنتين لجميع المنتجات. اتصل بفريق الدعم لدينا لتحديد موعد.</p>"],
                'meta_title' => 'Maintenance Guide | AZ Aluminium',
                'meta_description' => ['en' => 'Keep your AZ Aluminium products in peak condition with our expert maintenance guide.', 'ar' => 'حافظ على منتجات AZ Aluminium في أفضل حالة مع دليل الصيانة الخبير لدينا.'],
            ],
            [
                'slug' => 'installation-support', 'template' => 'default',
                'title' => ['en' => 'Installation Support', 'ar' => 'دعم التركيب'],
                'content' => ['en' => "<h2>Our Installation Process</h2><p>We follow a proven four-step approach: site survey, preparation, installation, and quality check. Each step is carried out by certified professionals.</p><h2>Site Survey</h2><p>Our engineer visits your property to take precise measurements, assess structural requirements, and discuss your design preferences.</p><h2>Quality Assurance</h2><p>Every installation is tested for smooth operation, water tightness, and thermal performance before handover. We walk you through all features and provide maintenance documentation.</p>", 'ar' => "<h2>عملية التركيب لدينا</h2><p>نتبع نهجاً مثبتاً من أربع خطوات: المسح الموقعي، التحضير، التركيب، وفحص الجودة. كل خطوة يقوم بها محترفون معتمدون.</p><h2>المسح الموقعي</h2><p>يزور مهندسنا ممتلكاتك لأخذ قياسات دقيقة وتقييم المتطلبات الهيكلية ومناقشة تفضيلات التصميم الخاصة بك.</p><h2>ضمان الجودة</h2><p>يتم اختبار كل تركيب للتشغيل السلس وإحكام الغلق المائي والأداء الحراري قبل التسليم. نشرح لك جميع الميزات ونقدم وثائق الصيانة.</p>"],
                'meta_title' => 'Installation Support | AZ Aluminium',
                'meta_description' => ['en' => 'Professional installation support from AZ Aluminium certified teams.', 'ar' => 'دعم تركيب احترافي من فرق AZ Aluminium المعتمدة.'],
            ],
        ];
        foreach ($pages as $p) {
            Page::create([
                'slug' => $p['slug'], 'title' => $p['title'],
                'content' => $p['content'], 'meta_title' => $p['meta_title'],
                'meta_description' => $p['meta_description'],
                'template' => $p['template'], 'is_active' => true,
            ]);
        }

        // ═══════════════════════════════════════════════════════════════
        // 11. QUOTES, ORDERS, APPOINTMENTS, PROJECTS
        // ═══════════════════════════════════════════════════════════════
        $customers = Customer::all();
        $products = Product::all();
        $statuses = ['draft', 'sent', 'viewed', 'accepted', 'rejected'];
        $quoteStatuses = ['draft', 'sent', 'sent', 'viewed', 'accepted'];
        $orderStatuses = ['pending', 'confirmed', 'in_production', 'shipped', 'installed', 'completed'];
        $apptTypes = ['survey', 'installation', 'inspection'];

        foreach ($customers as $ci => $customer) {
            $numQuotes = rand(1, 3);
            for ($q = 0; $q < $numQuotes; $q++) {
                $status = $quoteStatuses[array_rand($quoteStatuses)];
                $subtotal = 0;
                $numItems = rand(1, 4);
                $items = [];

                for ($i = 0; $i < $numItems; $i++) {
                    $product = $products->random();
                    $qty = rand(1, 3);
                    $price = $product->base_price * (0.8 + mt_rand() / mt_getrandmax() * 0.4);
                    $lineTotal = $price * $qty;
                    $subtotal += $lineTotal;
                    $items[] = [
                        'product_id' => $product->id,
                        'product_name' => $product->getTranslation('name', 'en'),
                        'quantity' => $qty,
                        'unit_price' => round($price, 2),
                        'subtotal' => round($lineTotal, 2),
                    ];
                }

                $discountPct = $subtotal > 18000 ? 5 : 0;
                $discountAmt = round($subtotal * $discountPct / 100, 2);
                $total = round($subtotal - $discountAmt, 2);

                $sentAt = $status !== 'draft' ? now()->subDays(rand(1, 30)) : null;
                $viewedAt = $sentAt && in_array($status, ['viewed', 'accepted']) ? (clone $sentAt)->addHours(rand(2, 48)) : null;
                $acceptedAt = $status === 'accepted' ? (clone $sentAt)->addDays(rand(1, 7)) : null;

                $quote = Quote::create([
                    'customer_id' => $customer->id,
                    'quote_number' => 'Q-' . now()->year . '-' . str_pad(Quote::count() + 1, 4, '0', STR_PAD_LEFT),
                    'status' => $status,
                    'subtotal' => round($subtotal, 2),
                    'discount_percent' => $discountPct,
                    'discount_amount' => $discountAmt,
                    'total' => $total,
                    'valid_until' => now()->addDays(30),
                    'currency' => 'EUR',
                    'notes' => fake()->optional(0.4)->sentence(),
                    'sent_at' => $sentAt,
                    'viewed_at' => $viewedAt,
                    'accepted_at' => $acceptedAt,
                    'created_by' => $admin->id,
                ]);

                foreach ($items as $item) {
                    QuoteItem::create([
                        'quote_id' => $quote->id,
                        'product_id' => $item['product_id'],
                        'product_name' => $item['product_name'],
                        'quantity' => $item['quantity'],
                        'unit_price' => $item['unit_price'],
                        'subtotal' => $item['subtotal'],
                    ]);
                }

                // Create order for accepted quotes
                if ($status === 'accepted') {
                    $orderStatus = $orderStatuses[array_rand($orderStatuses)];
                    $order = Order::create([
                        'quote_id' => $quote->id,
                        'customer_id' => $customer->id,
                        'order_number' => 'ORD-' . now()->year . '-' . str_pad(Order::count() + 1, 4, '0', STR_PAD_LEFT),
                        'status' => $orderStatus,
                        'subtotal' => $quote->subtotal,
                        'discount' => $quote->discount_amount,
                        'total' => $quote->total,
                        'paid_amount' => $orderStatus === 'completed' ? $quote->total : ($orderStatus !== 'pending' ? round($quote->total * 0.5, 2) : 0),
                        'payment_status' => $orderStatus === 'completed' ? 'paid' : ($orderStatus !== 'pending' ? 'partial' : 'unpaid'),
                        'shipping_address' => ['address' => $customer->address, 'city' => $customer->city, 'country' => $customer->country],
                        'billing_address' => ['address' => $customer->address, 'city' => $customer->city, 'country' => $customer->country],
                        'installation_date' => $orderStatus !== 'pending' ? now()->addDays(rand(14, 60)) : null,
                        'assigned_to' => $admin->id,
                    ]);

                    foreach ($quote->items as $qi) {
                        OrderItem::create([
                            'order_id' => $order->id,
                            'product_id' => $qi->product_id,
                            'quote_item_id' => $qi->id,
                            'product_name' => $qi->product_name,
                            'quantity' => $qi->quantity,
                            'unit_price' => $qi->unit_price,
                            'subtotal' => $qi->subtotal,
                            'status' => $orderStatus === 'completed' ? 'completed' : 'pending',
                        ]);
                    }

                    // Create appointment
                    if (in_array($orderStatus, ['confirmed', 'in_production', 'installed', 'completed'])) {
                        Appointment::create([
                            'customer_id' => $customer->id,
                            'order_id' => $order->id,
                            'type' => 'survey',
                            'status' => 'completed',
                            'scheduled_at' => now()->subDays(rand(5, 30))->addHours(rand(8, 16)),
                            'completed_at' => now()->subDays(rand(1, 4))->addHours(rand(10, 15)),
                            'location' => $customer->address . ', ' . $customer->city,
                            'notes' => 'Site survey completed. All measurements taken.',
                            'assigned_to' => $admin->id,
                        ]);

                        if (in_array($orderStatus, ['in_production', 'installed', 'completed'])) {
                            $installAppt = Appointment::create([
                                'customer_id' => $customer->id,
                                'order_id' => $order->id,
                                'type' => 'installation',
                                'status' => $orderStatus === 'completed' ? 'completed' : 'scheduled',
                                'scheduled_at' => $orderStatus === 'completed' ? now()->subDays(rand(1, 10)) : now()->addDays(rand(5, 20)),
                                'completed_at' => $orderStatus === 'completed' ? now()->subDays(rand(0, 5)) : null,
                                'location' => $customer->address . ', ' . $customer->city,
                                'notes' => $orderStatus === 'completed' ? 'Installation completed successfully.' : 'Installation scheduled.',
                                'assigned_to' => $admin->id,
                            ]);
                        }
                    }

                    // Create project for completed or in-progress orders
                    if (in_array($orderStatus, ['in_production', 'installed', 'completed'])) {
                        $projectStatus = $orderStatus === 'completed' ? 'completed' : ($orderStatus === 'installed' ? 'in_progress' : 'in_progress');
                        $project = Project::create([
                            'order_id' => $order->id,
                            'customer_id' => $customer->id,
                            'name' => ['en' => "Installation - {$customer->company_name}", 'ar' => "تركيب - {$customer->company_name}"],
                            'status' => $projectStatus,
                            'description' => ['en' => "Installation project for {$customer->company_name}. Scope includes " . $order->items->pluck('product_name')->join(', ') . '.', 'ar' => "مشروع تركيب لـ {$customer->company_name}. النطاق يشمل " . $order->items->pluck('product_name')->join(', ') . '.'],
                            'start_date' => now()->subDays(rand(10, 40)),
                            'end_date' => $projectStatus === 'completed' ? now()->subDays(rand(1, 5)) : now()->addDays(rand(10, 30)),
                            'assigned_to' => $admin->id,
                        ]);

                        ProjectMilestone::create(['project_id' => $project->id, 'title' => 'Site Survey Completed', 'status' => 'completed', 'due_date' => now()->subDays(30), 'completed_date' => now()->subDays(28), 'sort_order' => 1]);
                        ProjectMilestone::create(['project_id' => $project->id, 'title' => 'Materials Delivered', 'status' => 'completed', 'due_date' => now()->subDays(20), 'completed_date' => now()->subDays(18), 'sort_order' => 2]);
                        ProjectMilestone::create(['project_id' => $project->id, 'title' => 'Installation Started', 'status' => $projectStatus === 'completed' ? 'completed' : 'in_progress', 'due_date' => now()->subDays(15), 'completed_date' => $projectStatus === 'completed' ? now()->subDays(12) : null, 'sort_order' => 3]);
                        ProjectMilestone::create(['project_id' => $project->id, 'title' => 'Quality Inspection', 'status' => $projectStatus === 'completed' ? 'completed' : 'pending', 'due_date' => $projectStatus === 'completed' ? now()->subDays(5) : now()->addDays(10), 'completed_date' => $projectStatus === 'completed' ? now()->subDays(3) : null, 'sort_order' => 4]);
                        ProjectMilestone::create(['project_id' => $project->id, 'title' => 'Project Handover', 'status' => $projectStatus === 'completed' ? 'completed' : 'pending', 'due_date' => $projectStatus === 'completed' ? now()->subDays(2) : now()->addDays(15), 'completed_date' => $projectStatus === 'completed' ? now() : null, 'sort_order' => 5]);

                        // Gallery items from projects
                        GalleryItem::create([
                            'project_id' => $project->id,
                            'title' => ['en' => "{$customer->company_name} - After", 'ar' => "{$customer->company_name} - بعد"],
                            'description' => ['en' => "Completed installation at {$customer->company_name}, {$customer->city}.", 'ar' => "التركيب النهائي في {$customer->company_name}، {$customer->city}."],
                            'category' => 'residential', 'is_featured' => $ci < 3, 'is_active' => true,
                        ]);
                    }
                }
            }
        }

        // ═══════════════════════════════════════════════════════════════
        // 11b. SPECIFIC FRONTEND PROJECTS (matching public site + technician portal)
        // ═══════════════════════════════════════════════════════════════
        $frontendProjects = [
            [
                'name' => ['en' => 'Private Luxury Villa Pergola', 'ar' => 'فيلا خاصة فاخرة - برجولة'],
                'customer_idx' => 0, 'status' => 'in_progress', 'progress' => 65, 'priority' => 'high',
                'location' => 'Amsterdam', 'start_date' => '2026-03-01', 'end_date' => '2026-06-15',
                'milestones' => [
                    ['title' => 'Site Survey', 'due' => '2026-03-10', 'done' => true],
                    ['title' => 'Materials Ordered', 'due' => '2026-04-05', 'done' => true],
                    ['title' => 'Installation Start', 'due' => '2026-05-01', 'done' => true],
                    ['title' => 'Final Inspection', 'due' => '2026-06-15', 'done' => false],
                ],
            ],
            [
                'name' => ['en' => 'Modern Lakefront Winter Garden', 'ar' => 'حديقة شتوية حديثة على البحيرة'],
                'customer_idx' => 1, 'status' => 'in_progress', 'progress' => 40, 'priority' => 'high',
                'location' => 'Antwerp, BE', 'start_date' => '2026-02-15', 'end_date' => '2026-07-01',
                'milestones' => [
                    ['title' => 'Site Survey', 'due' => '2026-02-20', 'done' => true],
                    ['title' => 'Materials Ordered', 'due' => '2026-03-15', 'done' => true],
                    ['title' => 'Installation Start', 'due' => '2026-04-10', 'done' => false],
                    ['title' => 'Final Inspection', 'due' => '2026-07-01', 'done' => false],
                ],
            ],
            [
                'name' => ['en' => 'Corporate Executive Garden', 'ar' => 'حديقة تنفيذية للشركات'],
                'customer_idx' => 2, 'status' => 'completed', 'progress' => 100, 'priority' => 'low',
                'location' => 'Berlin, DE', 'start_date' => '2026-04-01', 'end_date' => '2026-05-15',
                'milestones' => [
                    ['title' => 'Site Survey', 'due' => '2026-04-05', 'done' => true],
                    ['title' => 'Materials Ordered', 'due' => '2026-04-15', 'done' => true],
                    ['title' => 'Installation Start', 'due' => '2026-04-25', 'done' => true],
                    ['title' => 'Final Inspection', 'due' => '2026-05-15', 'done' => true],
                ],
            ],
            [
                'name' => ['en' => 'Sustainable Home Garage Set', 'ar' => 'مجموعة جراج منزل مستدام'],
                'customer_idx' => 3, 'status' => 'on_hold', 'progress' => 15, 'priority' => 'medium',
                'location' => 'Rotterdam, NL', 'start_date' => '2026-05-01', 'end_date' => '2026-08-30',
                'milestones' => [
                    ['title' => 'Site Survey', 'due' => '2026-05-05', 'done' => true],
                    ['title' => 'Materials Ordered', 'due' => '2026-06-01', 'done' => false],
                    ['title' => 'Installation Start', 'due' => '2026-07-01', 'done' => false],
                    ['title' => 'Final Inspection', 'due' => '2026-08-30', 'done' => false],
                ],
            ],
            [
                'name' => ['en' => 'Smart Zonwering Pergola', 'ar' => 'برجولة ذكية للتظليل'],
                'customer_idx' => 4, 'status' => 'in_progress', 'progress' => 80, 'priority' => 'high',
                'location' => 'Utrecht, NL', 'start_date' => '2026-04-20', 'end_date' => '2026-06-01',
                'milestones' => [
                    ['title' => 'Site Survey', 'due' => '2026-04-22', 'done' => true],
                    ['title' => 'Materials Ordered', 'due' => '2026-04-28', 'done' => true],
                    ['title' => 'Installation Start', 'due' => '2026-05-05', 'done' => true],
                    ['title' => 'Final Inspection', 'due' => '2026-06-01', 'done' => false],
                ],
            ],
            [
                'name' => ['en' => 'Family Garden Veranda', 'ar' => 'فيرندا حديقة عائلية'],
                'customer_idx' => 5, 'status' => 'scheduled', 'progress' => 0, 'priority' => 'medium',
                'location' => 'Eindhoven, NL', 'start_date' => '2026-06-01', 'end_date' => '2026-07-15',
                'milestones' => [
                    ['title' => 'Site Survey', 'due' => '2026-06-01', 'done' => false],
                    ['title' => 'Materials Ordered', 'due' => '2026-06-10', 'done' => false],
                    ['title' => 'Installation Start', 'due' => '2026-06-20', 'done' => false],
                    ['title' => 'Final Inspection', 'due' => '2026-07-15', 'done' => false],
                ],
            ],
            [
                'name' => ['en' => 'Canal House Renovation', 'ar' => 'ترميم منزل على القناة'],
                'customer_idx' => 6, 'status' => 'on_hold', 'progress' => 15, 'priority' => 'medium',
                'location' => 'Amsterdam', 'start_date' => '2026-05-01', 'end_date' => '2026-08-30',
                'milestones' => [
                    ['title' => 'Site Survey', 'due' => '2026-05-05', 'done' => true],
                    ['title' => 'Permits Approved', 'due' => '2026-06-01', 'done' => false],
                    ['title' => 'Renovation Start', 'due' => '2026-07-01', 'done' => false],
                    ['title' => 'Final Handover', 'due' => '2026-08-30', 'done' => false],
                ],
            ],
            [
                'name' => ['en' => 'Shopfront Installation', 'ar' => 'تركيب واجهة محل'],
                'customer_idx' => 0, 'status' => 'in_progress', 'progress' => 80, 'priority' => 'high',
                'location' => 'Haarlem', 'start_date' => '2026-04-20', 'end_date' => '2026-06-01',
                'milestones' => [
                    ['title' => 'Site Survey', 'due' => '2026-04-22', 'done' => true],
                    ['title' => 'Materials Ordered', 'due' => '2026-04-28', 'done' => true],
                    ['title' => 'Framework Installed', 'due' => '2026-05-10', 'done' => true],
                    ['title' => 'Final Inspection', 'due' => '2026-06-01', 'done' => false],
                ],
            ],
            [
                'name' => ['en' => 'Glass Roof Repair', 'ar' => 'إصلاح سقف زجاجي'],
                'customer_idx' => 1, 'status' => 'scheduled', 'progress' => 0, 'priority' => 'medium',
                'location' => 'Amsterdam', 'start_date' => '2026-06-01', 'end_date' => '2026-07-15',
                'milestones' => [
                    ['title' => 'Site Inspection', 'due' => '2026-06-01', 'done' => false],
                    ['title' => 'Custom Glass Order', 'due' => '2026-06-10', 'done' => false],
                    ['title' => 'Repair Work', 'due' => '2026-06-25', 'done' => false],
                    ['title' => 'Quality Check', 'due' => '2026-07-15', 'done' => false],
                ],
            ],
        ];

        $allCustomers = Customer::all();
        foreach ($frontendProjects as $fp) {
            $project = Project::create([
                'name' => $fp['name'],
                'customer_id' => $allCustomers[$fp['customer_idx']]->id,
                'status' => $fp['status'],
                'progress' => $fp['progress'],
                'priority' => $fp['priority'],
                'location' => $fp['location'],
                'start_date' => $fp['start_date'],
                'end_date' => $fp['end_date'],
                'assigned_to' => $marco->id,
            ]);

            foreach ($fp['milestones'] as $i => $m) {
                ProjectMilestone::create([
                    'project_id' => $project->id,
                    'title' => $m['title'],
                    'due_date' => $m['due'],
                    'completed_date' => $m['done'] ? $m['due'] : null,
                    'status' => $m['done'] ? 'completed' : ($i === 2 && !$m['done'] ? 'in_progress' : 'pending'),
                    'sort_order' => $i + 1,
                ]);
            }
        }

        // ─── Technician Appointments (matching technician/appointments.html) ───
        $appointmentsData = [
            ['customer_idx' => 0, 'type' => 'installation', 'status' => 'in_progress', 'scheduled' => '2026-05-22 08:00:00', 'location' => 'Sloten', 'project_idx' => 0],
            ['customer_idx' => 1, 'type' => 'installation', 'status' => 'pending', 'scheduled' => '2026-05-22 10:30:00', 'location' => 'Antwerp, BE', 'project_idx' => 1],
            ['customer_idx' => 2, 'type' => 'inspection', 'status' => 'completed', 'scheduled' => '2026-05-22 14:00:00', 'location' => 'Berlin, DE', 'project_idx' => 2],
            ['customer_idx' => 3, 'type' => 'survey', 'status' => 'scheduled', 'scheduled' => '2026-05-25 09:00:00', 'location' => 'Rotterdam, NL', 'project_idx' => 3],
            ['customer_idx' => 4, 'type' => 'installation', 'status' => 'scheduled', 'scheduled' => '2026-05-27 13:00:00', 'location' => 'Haarlem', 'project_idx' => 4],
            ['customer_idx' => 5, 'type' => 'survey', 'status' => 'cancelled', 'scheduled' => '2026-05-30 08:00:00', 'location' => 'Amsterdam', 'project_idx' => 5],
        ];

        foreach ($appointmentsData as $a) {
            $scheduledAt = \Carbon\Carbon::parse($a['scheduled']);
            Appointment::create([
                'customer_id' => $allCustomers[$a['customer_idx']]->id,
                'type' => $a['type'],
                'status' => $a['status'],
                'scheduled_at' => $scheduledAt,
                'completed_at' => $a['status'] === 'completed' ? $scheduledAt->copy()->addHours(2) : null,
                'location' => $a['location'],
                'notes' => match($a['status']) {
                    'completed' => 'All work completed successfully. Client signed off.',
                    'cancelled' => 'Cancelled at client request.',
                    'in_progress' => 'Work in progress. Framework installation underway.',
                    default => 'Scheduled for site visit.',
                },
                'assigned_to' => $marco->id,
            ]);
        }

        // ═══════════════════════════════════════════════════════════════
        // 12. CONTACT MESSAGES
        // ═══════════════════════════════════════════════════════════════
        $msgs = [
            ['name' => 'Robert Klaassen', 'email' => 'robert@example.com', 'phone' => '+31 6 98765432', 'subject' => 'Pergola Installation Inquiry', 'message' => 'I am interested in a bioclimatic pergola for my garden in Haarlem. Could you provide a quote for a 5x4m structure with LED lighting and rain sensors?'],
            ['name' => 'Maria Fernandez', 'email' => 'maria@example.com', 'phone' => '+34 612 345 678', 'company' => 'Costa del Sol Properties', 'subject' => 'Commercial Project', 'message' => 'We are developing a luxury apartment complex in Marbella and need aluminium sliding glass walls for 24 units. Please send your commercial pricing and lead times.'],
            ['name' => 'Henk de Vries', 'email' => 'henk@example.com', 'phone' => '+31 6 54321098', 'company' => 'De Vries Renovations', 'subject' => 'Replacement Windows', 'message' => 'We need to replace 12 old windows in a historic building in Leiden with modern aluminium frames that match the original style. Is this something you can help with?'],
        ];
        foreach ($msgs as $m) {
            ContactMessage::create([
                'name' => $m['name'], 'email' => $m['email'],
                'phone' => $m['phone'] ?? null, 'company' => $m['company'] ?? null,
                'subject' => $m['subject'], 'message' => $m['message'],
                'is_read' => rand(0, 1), 'replied_at' => rand(0, 1) ? now()->subDays(rand(1, 10)) : null,
                'replied_by' => rand(0, 1) ? $admin->id : null, 'reply' => rand(0, 1) ? 'Thank you for your inquiry. Our team will contact you within 24 hours.' : null,
            ]);
        }

        // ═══════════════════════════════════════════════════════════════
        // 13. WARRANTY CLAIMS
        // ═══════════════════════════════════════════════════════════════
        $claimStatuses = ['submitted', 'reviewing', 'approved', 'resolved'];
        $warrantyProducts = ['Sliding Door System', 'Casement Window', 'Roller Shutter Motor', 'Pergola Louvre Mechanism'];
        foreach (range(1, 4) as $i) {
            WarrantyClaim::create([
                'customer_id' => $customers->random()->id,
                'order_id' => null,
                'product_id' => $products->random()->id,
                'claim_number' => 'WC-' . now()->year . '-' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'product_name' => $warrantyProducts[$i - 1],
                'defect_description' => fake()->sentence(rand(8, 15)),
                'defect_date' => now()->subDays(rand(10, 90)),
                'status' => $claimStatuses[$i - 1],
                'resolution_notes' => $i >= 3 ? 'Issue resolved. Component replaced under warranty.' : null,
                'resolved_date' => $i >= 4 ? now()->subDays(rand(1, 5)) : null,
                'reviewed_by' => $i >= 2 ? $admin->id : null,
            ]);
        }

        // ═══════════════════════════════════════════════════════════════
        // 14. NEWSLETTER SUBSCRIBERS
        // ═══════════════════════════════════════════════════════════════
        $subscribers = [
            ['email' => 'info@archdaily.com', 'name' => 'ArchDaily', 'locale' => 'en'],
            ['email' => 'contact@architectenweb.nl', 'name' => 'Architectenweb', 'locale' => 'nl'],
            ['email' => 'info@constructionweek.com', 'name' => 'Construction Week', 'locale' => 'en'],
            ['email' => 'info@byggindustrin.se', 'name' => 'Byggindustrin', 'locale' => 'sv'],
            ['email' => 'contact@batiment.fr', 'name' => 'Le Bâtiment', 'locale' => 'fr'],
        ];
        foreach ($subscribers as $s) {
            NewsletterSubscriber::create([
                'email' => $s['email'], 'name' => $s['name'],
                'locale' => $s['locale'], 'is_active' => true,
                'subscribed_at' => now()->subDays(rand(30, 365)),
            ]);
        }

        // ═══════════════════════════════════════════════════════════════
        // 15. COUPONS
        // ═══════════════════════════════════════════════════════════════
        $coupons = [
            ['code' => 'WELCOME10', 'type' => 'percentage', 'value' => 10, 'max_uses' => 50, 'description' => ['en' => '10% off for new customers', 'ar' => 'خصم 10% للعملاء الجدد']],
            ['code' => 'SUMMER2026', 'type' => 'percentage', 'value' => 15, 'max_uses' => 100, 'min_order_amount' => 5000, 'description' => ['en' => 'Summer sale - 15% off orders over €5,000', 'ar' => 'تخفيضات الصيف - خصم 15% على الطلبات فوق 5,000 يورو']],
            ['code' => 'FLAT500', 'type' => 'fixed', 'value' => 500, 'max_uses' => 20, 'min_order_amount' => 10000, 'description' => ['en' => '€500 off orders over €10,000', 'ar' => 'خصم 500 يورو على الطلبات فوق 10,000 يورو']],
            ['code' => 'PROJECT1000', 'type' => 'fixed', 'value' => 1000, 'max_uses' => 10, 'min_order_amount' => 25000, 'description' => ['en' => '€1,000 off large projects over €25,000', 'ar' => 'خصم 1,000 يورو على المشاريع الكبيرة فوق 25,000 يورو']],
        ];
        foreach ($coupons as $c) {
            Coupon::create([
                'code' => $c['code'], 'type' => $c['type'], 'value' => $c['value'],
                'description' => $c['description'], 'max_uses' => $c['max_uses'],
                'min_order_amount' => $c['min_order_amount'] ?? null,
                'starts_at' => now()->subDays(30), 'expires_at' => now()->addDays(rand(60, 180)),
                'is_active' => true,
            ]);
        }

        // ═══════════════════════════════════════════════════════════════
        // 16. PRODUCT REVIEWS
        // ═══════════════════════════════════════════════════════════════
        $reviewTexts = [
            ['en' => 'Excellent quality and finish. The installation team was very professional and completed the work on time.', 'ar' => 'جودة وتشطيب ممتازين. فريق التركيب كان محترفاً جداً وأكمل العمل في الوقت المحدد.'],
            ['en' => 'Beautiful product that exceeded our expectations. The thermal performance is outstanding.', 'ar' => 'منتج جميل تجاوز توقعاتنا. الأداء الحراري مذهل.'],
            ['en' => 'Very happy with our purchase. The sliding mechanism is smooth and quiet.', 'ar' => 'سعداء جداً بشرائنا. آلية الانزلاق سلسة وهادئة.'],
        ];
        foreach ($products->take(6) as $product) {
            ProductReview::create([
                'product_id' => $product->id,
                'customer_name' => fake()->name(),
                'email' => fake()->email(),
                'rating' => rand(4, 5),
                'review' => $reviewTexts[array_rand($reviewTexts)],
                'is_approved' => true,
            ]);
        }

        $this->call(ConfiguratorSeeder::class);
        $this->call(FormDefinitionSeeder::class);
    }
}
