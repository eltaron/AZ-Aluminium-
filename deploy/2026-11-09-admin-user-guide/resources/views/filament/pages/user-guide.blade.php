@php
    use App\Filament\Resources as R;

    $a = fn (string $resource, string $page = 'index', array $params = []) => $this->adminUrl($resource, $page, $params);
    $s = fn (string $route, array $params = []) => $this->siteUrl($route, $params);

    /*
     * The guide: tab => [title, icon, intro, sections]; a section = [title, steps (list of HTML-safe text), links (label => url)].
     * Texts are Arabic; links point to the real pages so the guide stays a shortcut too.
     */
    $tabs = [
        'site' => [
            'title' => 'الموقع (للزائر)', 'icon' => 'heroicon-o-globe-alt',
            'intro' => 'الموقع هو الواجهة اللي العميل بيشوفها: الأنظمة، المشاريع، طلب عرض السعر ومتابعته.',
            'sections' => [
                ['title' => 'تصفّح الأنظمة', 'steps' => [
                    'صفحة "المنتجات" بتعرض الأنظمة مقسّمة حسب الفئة.',
                    'صفحة النظام فيها الصور والمواصفات والأسئلة الشائعة، وتقدير سريع للسعر حسب المقاسات اللي النظام بيستخدمها (لو النظام مخلّي الأسعار ظاهرة).',
                    'زرار "طلب عرض سعر" في صفحة النظام بيفتح صفحة عرض السعر الخاصة بالنظام ده مباشرة.',
                ], 'links' => ['صفحة المنتجات' => $s('products')]],
                ['title' => 'طلب عرض سعر', 'steps' => [
                    'زرار "طلب عرض سعر" في الهيدر بيفتح صفحة فيها كل الأنظمة؛ العميل بيختار النظام وبعدها بيدخل صفحة العرض بتاعته.',
                    'الصفحة فيها معاينة كبيرة للمنتج (صورة 2D أو مجسّم 3D) بتتغير مع كل اختيار، والخطوات على الجنب.',
                    'الخطوة الأولى هي المقاسات: بتظهر بس المقاسات اللي النظام بيستخدمها (العرض / العمق / الارتفاع)، ولو النظام من غير مقاسات الخطوة دي بتختفي.',
                    'بعدها خطوة لكل منتج من منتجات عرض السعر، ثم الملخص، ثم بيانات التواصل والإرسال.',
                    'لو النظام مقفول فيه "إظهار الأسعار" العميل بيختار من غير ما يشوف أي سعر، وبيوصله السعر في العرض بعد المراجعة.',
                ], 'links' => ['صفحة اختيار النظام' => $s('quote')]],
                ['title' => 'متابعة الطلب والدعم', 'steps' => [
                    '"حالة عرض السعر": العميل بيكتب رقم العرض وبريده الإلكتروني ويشوف الحالة.',
                    '"تتبع الطلب" و"تذكرة دعم" و"الضمان" متاحين من الموقع من غير تسجيل دخول.',
                ], 'links' => ['حالة عرض السعر' => $s('quote-status'), 'تتبع الطلب' => $s('track-order'), 'تذكرة دعم' => $s('support-ticket')]],
            ],
        ],
        'customer' => [
            'title' => 'لوحة تحكم العميل', 'icon' => 'heroicon-o-user-circle',
            'intro' => 'كل عميل له حساب (بيتعمل تلقائياً مع أول طلب عرض سعر) يتابع منه كل حاجة تخصه.',
            'sections' => [
                ['title' => 'الدخول', 'steps' => [
                    'الدخول من صفحة دخول العملاء بالبريد الإلكتروني وكلمة المرور.',
                    'بعد إرسال طلب عرض السعر العميل بيقدر يعمل كلمة مرور ويدخل على طول.',
                ], 'links' => ['دخول العملاء' => $s('customer.login')]],
                ['title' => 'عروض الأسعار', 'steps' => [
                    'صفحة "عروض الأسعار" بتعرض كل العروض بحالتها وتفاصيلها.',
                    'العميل يقدر يقبل العرض أو يرفضه أو يطلب تفاوض على السعر؛ والإدارة بتتنبّه بالرد.',
                ], 'links' => []],
                ['title' => 'الطلبات والمشاريع والفواتير', 'steps' => [
                    '"الطلبات": متابعة الطلبات وتقييمها بعد التسليم.',
                    '"المشاريع": مراحل التنفيذ والصور، والعميل يقدر يرفع صور.',
                    '"الفواتير": عرض الفاتورة وتحميلها PDF والدفع أونلاين.',
                    '"المواعيد": مواعيد القياس والتركيب.',
                ], 'links' => []],
                ['title' => 'الدعم والإشعارات والملف الشخصي', 'steps' => [
                    '"التذاكر": فتح تذكرة دعم والرد عليها وإغلاقها.',
                    '"الإشعارات": كل التحديثات، مع "تعليم الكل كمقروء".',
                    '"الملف الشخصي": البيانات، الصورة، كلمة المرور، تفضيلات الإشعارات، وحذف الحساب.',
                ], 'links' => []],
            ],
        ],
        'vendor' => [
            'title' => 'بوابة المورّد', 'icon' => 'heroicon-o-truck',
            'intro' => 'المورّدين بيدخلوا بوابتهم يسعّروا الطلبات ويحدّثوا أوامر الشراء.',
            'sections' => [
                ['title' => 'طلبات التسعير', 'steps' => [
                    'في "عروض الأسعار" المورّد بيشوف الطلبات المبعوتة له ويدخل سعره (يقدر يحفظه كمسودة الأول).',
                    'العرض اللي اتبعت يقدر يعيد فتحه لو لسه متاح.',
                ], 'links' => []],
                ['title' => 'أوامر الشراء والدعم', 'steps' => [
                    '"الطلبات": تحديث حالة أمر الشراء (قيد التجهيز / تم الشحن ...).',
                    '"التذاكر" و"الإشعارات" و"الملف الشخصي" زي بوابة العميل، مع تصدير البيانات وطلب حذف الحساب.',
                ], 'links' => ['لوحة المورّد' => $s('vendor.dashboard')]],
                ['title' => 'من الإدارة', 'steps' => [
                    'المورّدين بيتضافوا من "المورّدين" في لوحة الأدمن، وبيتعمل لهم مستخدم للدخول.',
                ], 'links' => ['المورّدين' => $a(R\SupplierResource::class)]],
            ],
        ],
        'technician' => [
            'title' => 'بوابة الفني', 'icon' => 'heroicon-o-wrench-screwdriver',
            'intro' => 'الفنيين بيتابعوا مواعيدهم ومشاريعهم من الموبايل.',
            'sections' => [
                ['title' => 'المواعيد', 'steps' => [
                    'في "المواعيد" الفني بيبدأ الموعد، ويقفله لما يخلص، أو يبلّغ عن مشكلة.',
                ], 'links' => ['لوحة الفني' => $s('technician.dashboard')]],
                ['title' => 'المشاريع', 'steps' => [
                    'تحديث نسبة التقدم، إضافة ملاحظات ومهام وتعليمها كمنتهية، ورفع صور من الموقع.',
                    '"الرسائل": التواصل مع الإدارة. و"الإشعارات" و"الملف الشخصي" متاحين كمان.',
                ], 'links' => ['الفنيين (من الإدارة)' => $a(R\TechnicianResource::class)]],
            ],
        ],
        'admin' => [
            'title' => 'لوحة تحكم الأدمن', 'icon' => 'heroicon-o-cog-6-tooth',
            'intro' => 'هنا بتدار كل حاجة: الأنظمة وصفحات عرض السعر، المبيعات، العملاء، المحتوى والإعدادات.',
            'sections' => [
                ['title' => '1. الأنظمة (المنتجات)', 'steps' => [
                    'من "الأنظمة": الاسم والوصف والصور والمواصفات والفئة، و"نشط" لإظهاره في الموقع.',
                    '<b>إظهار الأسعار في طلب عرض السعر</b>: لو اتقفل العميل مش هيشوف أي سعر في صفحة العرض ولا في رسالة التأكيد.',
                    '<b>المقاسات في صفحة طلب عرض السعر</b>: علّم المقاسات اللي النظام بيستخدمها (عرض / عمق / ارتفاع، أي تركيبة أو ولا واحدة) وحدد لكل مقاس الحد الأدنى والأقصى والزيادة والقيمة الافتراضية. الخانات الفاضية بتاخد قيم "إعدادات الصفحة".',
                    'تبويب "قائمة الأسعار" في النظام: سعر النظام حسب المقاس (صفوف بمدى عرض / عمق / ارتفاع + سعر أساسي + سعر للوحدة). ممكن استيراد وتصدير Excel.',
                ], 'links' => ['الأنظمة' => $a(R\ProductResource::class), 'فئات المنتجات' => $a(R\ProductCategoryResource::class)]],
                ['title' => '2. منتجات عرض السعر (خطوات الصفحة)', 'steps' => [
                    'كل منتج عرض سعر = خطوة في صفحة العرض، ليه اختيارات (متغيرات) واختيارات فرعية.',
                    'الصفحة بتعرض "الخطوات لكل نظام" جنب بعض بالترتيب اللي العميل بيشوفه؛ وفيه زرار "البطاقات والبحث" للبحث والفلترة.',
                    '<b>الفئة / النظام</b>: اختار نظام أو أكتر؛ لو سبتها فاضية المنتج "عام" ويظهر في كل الأنظمة.',
                    '<b>يظهر في طلب عرض السعر للعميل</b>: لو اتقفل المنتج مش هيظهر في صفحة العميل، لكن الموظفين يقدروا يضيفوه في عرض السعر من الإدارة.',
                    '<b>قواعد السعر</b>: زوّد (أو قلّل بالسالب) سعر المنتج بنسبة مئوية لما العميل يختار اختيار معين في خطوة تانية. القواعد اللي بتتحقق نسبها بتتجمع.',
                    'سعر الاختيار: ثابت، أو لكل م² / م³، أو لكل متر عرض / عمق / ارتفاع، أو % من سعر النظام؛ وقائمة أسعار المنتج (لو موجودة) ليها الأولوية.',
                    'المعاينة: صورة 2D أو ملف 3D (‎.glb) والاختيارات بتشغّل وتطفّي أجزاء المجسّم.',
                ], 'links' => ['منتجات عرض السعر' => $a(R\ConfiguratorGroupResource::class), 'قوائم الأسعار' => $a(R\ConfiguratorPricingResource::class)]],
                ['title' => '3. إعدادات صفحة عرض السعر', 'steps' => [
                    'مفاتيح وقيم: <code>enabled_dimensions</code> (مثلاً <code>width,depth</code>) لمقاسات الصفحة العامة والقيم الافتراضية للأنظمة، و<code>min_/max_/default_</code> + <code>_step</code> لكل مقاس، و<code>vat_rate</code> و<code>base_image</code>.',
                ], 'links' => ['إعدادات الصفحة' => $a(R\ConfiguratorSettingResource::class)]],
                ['title' => '4. المبيعات', 'steps' => [
                    '"عروض الأسعار": كل طلب من الموقع بيوصل هنا. راجع البنود، عدّل الأسعار، ضيف منتجات عرض السعر (السعر بيتحسب من المقاسات وقوائم الأسعار)، وابعت العرض للعميل كـ PDF.',
                    'حالة العرض بتتغير لما العميل يقبل / يرفض / يطلب تفاوض.',
                    '"الطلبات" و"الفواتير" و"مطالبات الضمان" و"التقارير" (PDF / Excel).',
                ], 'links' => ['عروض الأسعار' => $a(R\QuoteResource::class), 'الطلبات' => $a(R\OrderResource::class), 'الفواتير' => $a(R\InvoiceResource::class)]],
                ['title' => '5. العملاء والتواصل', 'steps' => [
                    '"العملاء": بيانات العميل ولوحة كاملة بعروضه وطلباته ومشاريعه.',
                    '"صندوق الوارد": محادثات واتساب / فيسبوك / رسائل الموقع في مكان واحد. و"رسائل التواصل" و"المشتركين في النشرة".',
                ], 'links' => ['العملاء' => $a(R\CustomerResource::class), 'صندوق الوارد' => $a(R\ConversationResource::class)]],
                ['title' => '6. المشاريع والدعم', 'steps' => [
                    '"المشاريع" و"المواعيد" و"القياسات": تنظيم التنفيذ وتوزيع الفنيين.',
                    '"التذاكر" و"تقارير الصيانة" لمتابعة الدعم.',
                ], 'links' => ['المشاريع' => $a(R\ProjectResource::class), 'التذاكر' => $a(R\TicketResource::class)]],
                ['title' => '7. المحتوى', 'steps' => [
                    'الصفحة الرئيسية (محرّر الصفحة الرئيسية والسلايدر)، الصفحات، الخدمات، المعرض، آراء العملاء، الأسئلة الشائعة، فريق العمل، والنماذج.',
                ], 'links' => ['الصفحات' => $a(R\PageResource::class), 'الأسئلة الشائعة' => $a(R\FaqResource::class)]],
                ['title' => '8. النظام والإعدادات', 'steps' => [
                    '"المستخدمين" و"الأدوار": مين يدخل وصلاحياته إيه.',
                    '"الإعدادات" و"قوالب البريد": بيانات الشركة والرسائل اللي بتتبعت للعملاء بكل اللغات.',
                ], 'links' => ['المستخدمين' => $a(R\UserResource::class), 'الأدوار' => $a(R\RoleResource::class)]],
            ],
        ],
    ];

    $flow = [
        ['heroicon-o-rectangle-group', 'جهّز النظام', 'المقاسات، إظهار الأسعار، وقائمة الأسعار'],
        ['heroicon-o-queue-list', 'ضيف الخطوات', 'منتجات عرض السعر واختياراتها وقواعد السعر'],
        ['heroicon-o-cursor-arrow-rays', 'العميل يطلب', 'يختار النظام والمقاس والاختيارات ويبعت'],
        ['heroicon-o-document-check', 'راجع وابعت', 'عدّل العرض في "عروض الأسعار" وابعته PDF'],
        ['heroicon-o-hand-thumb-up', 'العميل يرد', 'قبول / رفض / تفاوض من لوحة العميل'],
        ['heroicon-o-wrench-screwdriver', 'التنفيذ', 'طلب، مشروع، مواعيد الفنيين، فاتورة'],
    ];
@endphp

<x-filament-panels::page>
    <style>
        .ug-flow { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 10px; }
        .ug-flow-item { position: relative; padding: 14px; border-radius: 12px; background: #fff; box-shadow: 0 0 0 1px rgba(15, 23, 42, .07); }
        .dark .ug-flow-item { background: rgba(255, 255, 255, .03); box-shadow: 0 0 0 1px rgba(255, 255, 255, .08); }
        .ug-flow-num { position: absolute; top: 10px; inset-inline-end: 12px; font-size: 22px; font-weight: 800; color: rgba(15, 23, 42, .08); }
        .dark .ug-flow-num { color: rgba(255, 255, 255, .08); }
        .ug-flow-title { font-weight: 700; font-size: 14px; margin-top: 8px; }
        .ug-flow-text { font-size: 12px; color: rgb(100 116 139); margin-top: 2px; }
        .ug-tabs { display: flex; flex-wrap: wrap; gap: 6px; }
        .ug-tab { display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; border-radius: 10px; font-size: 13px; font-weight: 600; color: rgb(71 85 105); box-shadow: 0 0 0 1px rgba(15, 23, 42, .1); }
        .dark .ug-tab { color: rgb(203 213 225); box-shadow: 0 0 0 1px rgba(255, 255, 255, .12); }
        .ug-tab.is-on { background: rgb(var(--primary-600)); color: #fff; box-shadow: none; }
        .ug-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 14px; }
        .ug-card { padding: 16px 18px; border-radius: 14px; background: #fff; box-shadow: 0 0 0 1px rgba(15, 23, 42, .07); }
        .dark .ug-card { background: rgba(255, 255, 255, .03); box-shadow: 0 0 0 1px rgba(255, 255, 255, .08); }
        .ug-card h3 { font-size: 15px; font-weight: 700; margin: 0 0 10px; }
        .ug-card ol { margin: 0; padding-inline-start: 18px; list-style: decimal; display: flex; flex-direction: column; gap: 6px; font-size: 13.5px; line-height: 1.7; }
        .ug-card code { font-size: 12px; padding: 1px 5px; border-radius: 5px; background: rgba(15, 23, 42, .06); }
        .dark .ug-card code { background: rgba(255, 255, 255, .08); }
        .ug-links { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 12px; }
        .ug-link { display: inline-flex; align-items: center; gap: 4px; font-size: 12px; font-weight: 600; padding: 4px 10px; border-radius: 999px; color: rgb(var(--primary-600)); background: rgba(var(--primary-500), .1); }
        .ug-intro { font-size: 14px; color: rgb(100 116 139); }
        .ug-search { width: 100%; max-width: 360px; }
    </style>

    <div x-data="{ tab: (location.hash || '#admin').slice(1), q: '' }" x-init="$watch('tab', t => history.replaceState(null, '', '#' + t))" class="flex flex-col gap-6" dir="rtl">

        <section>
            <h2 class="text-base font-bold mb-3">رحلة عرض السعر من البداية للنهاية</h2>
            <div class="ug-flow">
                @foreach ($flow as $i => [$icon, $title, $text])
                    <div class="ug-flow-item">
                        <span class="ug-flow-num">{{ $i + 1 }}</span>
                        <x-filament::icon :icon="$icon" class="h-6 w-6 text-primary-600" />
                        <div class="ug-flow-title">{{ $title }}</div>
                        <div class="ug-flow-text">{{ $text }}</div>
                    </div>
                @endforeach
            </div>
        </section>

        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="ug-tabs" role="tablist">
                @foreach ($tabs as $key => $tab)
                    <button type="button" class="ug-tab" :class="{ 'is-on': tab === '{{ $key }}' }" @click="tab = '{{ $key }}'">
                        <x-filament::icon :icon="$tab['icon']" class="h-4 w-4" /> {{ $tab['title'] }}
                    </button>
                @endforeach
            </div>
            <x-filament::input.wrapper class="ug-search" prefix-icon="heroicon-m-magnifying-glass">
                <x-filament::input type="search" x-model="q" placeholder="ابحث في الدليل..." />
            </x-filament::input.wrapper>
        </div>

        @foreach ($tabs as $key => $tab)
            <section x-show="q ? true : tab === '{{ $key }}'" x-cloak class="flex flex-col gap-3">
                <div>
                    <h2 class="text-lg font-bold">{{ $tab['title'] }}</h2>
                    <p class="ug-intro">{{ $tab['intro'] }}</p>
                </div>
                <div class="ug-grid">
                    @foreach ($tab['sections'] as $section)
                        @php $haystack = mb_strtolower(strip_tags($section['title'] . ' ' . implode(' ', $section['steps']))); @endphp
                        <article class="ug-card" x-show="!q || @js($haystack).includes(q.toLowerCase())">
                            <h3>{{ $section['title'] }}</h3>
                            <ol>
                                @foreach ($section['steps'] as $step)
                                    <li>{!! $step !!}</li>
                                @endforeach
                            </ol>
                            @php $links = array_filter($section['links']); @endphp
                            @if ($links)
                                <div class="ug-links">
                                    @foreach ($links as $label => $url)
                                        <a class="ug-link" href="{{ $url }}" @if (! str_contains($url, '/admin')) target="_blank" rel="noopener" @endif>
                                            {{ $label }} <x-filament::icon icon="heroicon-m-arrow-up-left" class="h-3 w-3" />
                                        </a>
                                    @endforeach
                                </div>
                            @endif
                        </article>
                    @endforeach
                </div>
            </section>
        @endforeach
    </div>
</x-filament-panels::page>
