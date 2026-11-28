<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\ConfiguratorOption;
use App\Models\ContactMessage;
use App\Models\Customer;
use App\Models\Faq;
use App\Models\GalleryItem;
use App\Models\HeroSlider;
use App\Models\Invoice;
use App\Models\MaintenanceReport;
use App\Models\Measurement;
use App\Models\Order;
use App\Models\Page;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Project;
use App\Models\ProjectMilestone;
use App\Models\Quote;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Supplier;
use App\Models\SupplierQuote;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Models\Ticket;
use App\Models\TicketMessage;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Auth\Events\PasswordReset;

class PageController extends Controller
{
    // ─── Public Pages ─────────────────────────────────────────────
    public function home()
    {
        $products = Product::with('category')->where('is_active', true)->orderBy('sort_order')->take(8)->get();
        $services = Service::where('is_active', true)->orderBy('sort_order')->get();
        $testimonials = Testimonial::where('is_active', true)->get();
        $projects = Project::with(['galleryItems'])->where('show_on_homepage', true)->latest()->take(6)->get();
        $team = TeamMember::where('is_active', true)->orderBy('sort_order')->take(4)->get();
        $heroSlides = HeroSlider::where('is_active', true)->orderBy('sort_order')->get();

        $home = \App\Models\Setting::where('group', 'homepage')->get()
            ->mapWithKeys(fn($s) => [$s->name => $s->payload])
            ->toArray();

        $reviewsService = app(\App\Services\ExternalReviewsService::class);
        $googleReviews = $reviewsService->googleReviews();
        $trustpilot = $reviewsService->trustpilotConfig();
        $trustpilotReviews = $reviewsService->trustpilotReviews();

        $socialService = app(\App\Services\SocialFeedService::class);
        $facebookPosts = $socialService->facebookPosts();
        $instagramPosts = $socialService->instagramPosts();

        return view('pages.index', compact(
            'products',
            'services',
            'testimonials',
            'projects',
            'team',
            'heroSlides',
            'home',
            'googleReviews',
            'trustpilot',
            'trustpilotReviews',
            'facebookPosts',
            'instagramPosts',
        ));
    }

    public function about()
    {
        $team = TeamMember::where('is_active', true)->orderBy('sort_order')->get();
        $testimonials = Testimonial::where('is_active', true)->get();
        $stats = [
            'years' => now()->year - 2010,
            'projects' => Project::count(),
            'clients' => Customer::count(),
            'products' => Product::where('is_active', true)->count(),
        ];
        $services = Service::where('is_active', true)->orderBy('sort_order')->get();
        $page = Page::where('slug', 'about')->where('is_active', true)->first();
        return view('pages.about', compact('team', 'testimonials', 'stats', 'services', 'page'));
    }

    public function contact()
    {
        $settings = [
            'site_email' => Setting::get('general', 'site_email', 'info@azaluminium.com'),
            'site_phone' => Setting::get('general', 'site_phone', '+31 20 555 0100'),
            'site_address' => Setting::getLocale('general', 'site_address', '123 Industrial Zone, Amman, Jordan 11190'),
            'whatsapp_number' => Setting::get('whatsapp', 'business_number', ''),
            'social_facebook' => Setting::get('social', 'facebook', '#'),
            'social_instagram' => Setting::get('social', 'instagram', '#'),
            'social_linkedin' => Setting::get('social', 'linkedin', '#'),
            'social_youtube' => Setting::get('social', 'youtube', '#'),
            'working_hours' => Setting::getLocale('general', 'working_hours', 'Mon–Fri: 08:00–18:00, Sat: 09:00–15:00'),
        ];
        $page = Page::where('slug', 'contact')->where('is_active', true)->first();
        return view('pages.contact', compact('settings', 'page'));
    }

    public function faq()
    {
        $faqs = Faq::where('is_active', true)->orderBy('sort_order')->get()->groupBy('category');
        $page = Page::where('slug', 'faq')->where('is_active', true)->first();
        return view('pages.faq', compact('faqs', 'page'));
    }

    public function gallery()
    {
        $items = GalleryItem::with('project')->where('is_active', true)->orderBy('sort_order')->get();
        $categories = $items->pluck('category')->unique()->filter();
        return view('pages.gallery', compact('items', 'categories'));
    }

    public function products()
    {
        $categories = ProductCategory::with(['products' => function ($q) {
            $q->where('is_active', true)->orderBy('sort_order');
        }])->where('is_active', true)->orderBy('sort_order')->get();
        return view('pages.products', compact('categories'));
    }

    public function productDetail($slug = null)
    {
        $product = Product::with(['category', 'formDefinition', 'reviews' => function ($q) {
            $q->where('is_approved', true);
        }])->where('slug', $slug)->where('is_active', true)->firstOrFail();
        // "Request Quote" opens this product's own quote page (its quote products and price list)
        $quoteUrl = route('product.quote', $product->slug);
        $related = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)->where('is_active', true)->take(4)->get();
        $galleryItems = GalleryItem::with('project')
            ->where('product_id', $product->id)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();
        $priceTiers = \App\Models\ConfiguratorPricing::listFor($product->id)
            ->get(['min_width', 'max_width', 'min_depth', 'max_depth', 'min_height', 'max_height', 'base_price', 'price_per_m2', 'price_unit'])
            ->map(fn ($t) => array_map(fn ($v) => is_numeric($v) ? (float) $v : $v, $t->only(['min_width', 'max_width', 'min_depth', 'max_depth', 'min_height', 'max_height', 'base_price', 'price_per_m2', 'price_unit'])))
            ->values();
        $configuratorUrl = $quoteUrl;
        // the quick estimate asks for the dimensions of this system only
        $dimConfig = \App\Support\Dimensions::config($product);

        return view('pages.product-detail', compact('product', 'related', 'galleryItems', 'quoteUrl', 'priceTiers', 'configuratorUrl', 'dimConfig'));
    }

    public function projects()
    {
        $category = request('category', 'all');
        $query = Project::with('galleryItems')->where('show_on_homepage', true)->latest();

        if ($category !== 'all') {
            $keywords = match ($category) {
                'pergola' => ['pergola'],
                'veranda' => ['veranda', 'winter garden', 'garden'],
                'glass' => ['glass', 'wall', 'slider'],
                'doors' => ['door', 'garage', 'entrance'],
                'shutters' => ['shutter', 'blind'],
                default => [],
            };
            if ($keywords) {
                $query->where(function ($q) use ($keywords) {
                    foreach ($keywords as $keyword) {
                        $q->orWhere('name', 'like', "%{$keyword}%");
                    }
                });
            }
        }

        $projects = $query->paginate(12)->withQueryString();
        return view('pages.projects', compact('projects'));
    }

    public function projectDetail($id = null)
    {
        $project = Project::with(['milestones', 'galleryItems.product'])
            ->where('show_on_homepage', true)
            ->findOrFail($id);
        return view('pages.project-detail', compact('project'));
    }

    public function quote()
    {
        // older links: /quote?product=slug
        if (filled(request('product')) && Product::where('slug', request('product'))->where('is_active', true)->exists()) {
            return redirect()->route('product.quote', array_merge(['slug' => request('product')], request()->except('product')));
        }

        // the header button: first choose a system, then configure it on its own quote page
        if (! request()->boolean('general')) {
            $categories = ProductCategory::with(['products' => fn ($q) => $q->where('is_active', true)->orderBy('sort_order')])
                ->where('is_active', true)->orderBy('sort_order')->get()
                ->filter(fn ($c) => $c->products->isNotEmpty())
                ->values();

            return view('pages.quote-systems', compact('categories'));
        }

        return view('pages.quote', ['product' => null]);
    }

    /** Quote page of one product: its own quote products and price list (set on the product in the admin). */
    public function productQuote(string $slug)
    {
        $product = Product::where('slug', $slug)->where('is_active', true)->firstOrFail();

        return view('pages.quote', compact('product'));
    }

    public function quoteStatus()
    {
        $number = request('number');
        $quote = null;
        if ($number) {
            // reference + e-mail of the customer, so numbers cannot be guessed to read other quotes
            $email = trim((string) request('email'));
            $quote = $email === '' ? null : Quote::with('items')->where('quote_number', trim($number))
                ->whereHas('customer', fn ($q) => $q->where('email', $email))->first();
        }
        return view('pages.quote-status', compact('quote', 'number'));
    }

    public function trackOrder()
    {
        $reference = request('reference');
        $order = null;
        if ($reference) {
            $email = trim((string) request('email'));
            $order = $email === '' ? null : Order::with(['items', 'customer'])->where('order_number', trim($reference))
                ->whereHas('customer', fn ($q) => $q->where('email', $email))->first();
        }
        return view('pages.track-order', compact('order', 'reference'));
    }

    public function warranty()
    {
        $page = Page::where('slug', 'warranty')->where('is_active', true)->first();
        return view('pages.warranty', compact('page'));
    }

    public function maintenanceGuide()
    {
        $page = Page::where('slug', 'maintenance-guide')->where('is_active', true)->first();
        return view('pages.maintenance-guide', compact('page'));
    }

    public function installationSupport()
    {
        $page = Page::where('slug', 'installation-support')->where('is_active', true)->first();
        return view('pages.installation-support', compact('page'));
    }

    public function supportTicket()
    {
        return view('pages.support-ticket');
    }

    /** Public support form: creates (or reuses) the customer and opens a ticket for the team. */
    public function ticketSubmit(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'reference' => 'nullable|string|max:100',
            'subject' => 'required|string|max:50',
            'priority' => 'nullable|in:low,medium,high,urgent',
            'message' => 'required|string|max:5000',
        ]);

        $customer = Customer::findOrCreateWithDedup([
            'email' => $data['email'],
            'contact_name' => $data['name'],
            'phone' => $data['phone'] ?? null,
            'language' => app()->getLocale(),
        ]);

        $reference = trim((string) ($data['reference'] ?? ''));
        $order = $reference !== '' ? Order::where('order_number', $reference)->where('customer_id', $customer->id)->first() : null;
        $subjectKey = 'frontend.support_ticket.subject_' . $data['subject'];
        $subject = __($subjectKey) !== $subjectKey ? __($subjectKey) : ucfirst(str_replace('_', ' ', $data['subject']));

        $ticket = \App\Models\Ticket::create([
            'subject' => $subject,
            'description' => $data['message'] . ($reference !== '' ? "\n\n" . __('frontend.support_ticket.reference') . ': ' . $reference : ''),
            'customer_id' => $customer->id,
            'order_id' => $order?->id,
            'priority' => $data['priority'] ?? 'low',
            'status' => 'open',
        ]);

        try {
            \App\Models\CustomerEvent::record('ticket_created', $customer, ['ref' => $ticket->ticket_number, 'subject' => $subject], \App\Support\EmailTemplates::adminUrl(\App\Filament\Resources\TicketResource::class, $ticket));
        } catch (\Throwable $e) {
            \Log::warning('Ticket notification failed: ' . $e->getMessage());
        }

        return redirect()->route('support-ticket')->with('ticket_number', $ticket->ticket_number);
    }

    /** Old form target: show the order on the tracking page. */
    public function trackOrderLookup(Request $request)
    {
        return redirect()->route('track-order', ['reference' => trim((string) $request->input('reference', $request->input('order_number', ''))), 'email' => $request->input('email')]);
    }

    public function privacyPolicy()
    {
        $page = Page::whereIn('slug', ['privacy-policy', 'privacy'])->where('is_active', true)->first();
        return view('pages.privacy-policy', compact('page'));
    }

    public function terms()
    {
        $page = Page::whereIn('slug', ['terms', 'terms-of-service'])->where('is_active', true)->first();
        return view('pages.terms', compact('page'));
    }

    // ─── Auth Pages ───────────────────────────────────────────────
    public function login()
    {
        return view('auth.login');
    }

    public function customerLogin()
    {
        return view('auth.customer-login');
    }

    public function register()
    {
        return view('auth.register');
    }

    public function forgotPassword()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLinkEmail(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $status = Password::sendResetLink(
            $request->only('email')
        );

        return $status === Password::RESET_LINK_SENT
            ? back()->with('success', __($status))
            : back()->withErrors(['email' => __($status)]);
    }

    public function showResetForm(Request $request, string $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->email,
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => bcrypt($password),
                ])->save();
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('success', __($status))
            : back()->withErrors(['email' => [__($status)]]);
    }

    // ─── Customer Portal ──────────────────────────────────────────
    public function customerDashboard()
    {
        $customer = Customer::find(session('customer_id'));
        if (!$customer) return redirect()->route('login');
        $orders = Order::where('customer_id', $customer->id)->latest()->take(5)->get();
        $quotes = Quote::where('customer_id', $customer->id)->latest()->take(5)->get();
        $projects = Project::where('customer_id', $customer->id)->latest()->take(5)->get();
        $appointments = Appointment::where('customer_id', $customer->id)->latest()->take(5)->get();
        $user = \App\Models\User::where('email', $customer->email)->first();
        $notifCount = $user ? $user->unreadNotifications->count() : 0;
        return view('customer.dashboard', compact('customer', 'orders', 'quotes', 'projects', 'appointments', 'notifCount'));
    }

    public function customerProfile()
    {
        $customer = Customer::find(session('customer_id'));
        if (!$customer) return redirect()->route('login');
        return view('customer.profile', compact('customer'));
    }

    public function customerOrders()
    {
        $customer = Customer::find(session('customer_id'));
        if (!$customer) return redirect()->route('login');
        $orders = Order::with('items')->where('customer_id', $customer->id)->latest()->paginate(10);
        return view('customer.orders', compact('customer', 'orders'));
    }

    public function customerQuotes()
    {
        $customer = Customer::find(session('customer_id'));
        if (!$customer) return redirect()->route('login');

        $now = now();

        // All quotes for this customer (except drafted ones)
        $allQuotes = Quote::with('items')
            ->where('customer_id', $customer->id)
            ->whereNotIn('status', ['draft'])
            ->latest()
            ->get();

        // Separate into Active and Expired
        $activeQuotes = collect();
        $expiredQuotes = collect();

        foreach ($allQuotes as $q) {
            $isExpired = $q->valid_until && $q->valid_until->isPast() && !in_array($q->status, ['completed', 'accepted', 'rejected']);
            $canAccept = in_array($q->status, ['active']) && !$isExpired;
            $showPrice = !$isExpired || in_array($q->status, ['completed', 'accepted']);

            $statusMap = [
                'pending' => ['badge' => __('frontend.quote_status.status_pending'), 'class' => 'pending', 'label' => __('frontend.quote_status.status_pending')],
                'active' => ['badge' => __('frontend.quote_status.status_active'), 'class' => 'sent', 'label' => __('frontend.quote_status.status_active')],
                'under_review' => ['badge' => __('frontend.quote_status.status_under_review'), 'class' => 'under-review', 'label' => __('frontend.quote_status.status_under_review')],
                'in_execution' => ['badge' => __('frontend.quote_status.status_in_execution'), 'class' => 'in-execution', 'label' => __('frontend.quote_status.status_in_execution')],
                'sent' => ['badge' => __('frontend.quote_status.status_sent'), 'class' => 'sent', 'label' => __('frontend.quote_status.status_sent')],
                'viewed' => ['badge' => __('frontend.quote_status.status_viewed'), 'class' => 'viewed', 'label' => __('frontend.quote_status.status_viewed')],
                'accepted' => ['badge' => __('frontend.quote_status.status_accepted'), 'class' => 'accepted', 'label' => __('frontend.quote_status.status_accepted')],
                'completed' => ['badge' => __('frontend.quote_status.status_active'), 'class' => 'active', 'label' => __('frontend.quote_status.status_active')],
                'rejected' => ['badge' => __('frontend.quote_status.status_rejected'), 'class' => 'rejected', 'label' => __('frontend.quote_status.status_rejected')],
            ];
            $s = $statusMap[$q->status] ?? ['badge' => ucfirst($q->status), 'class' => $q->status, 'label' => ucfirst($q->status)];

            $items = $q->items->map(fn($i) => [
                'name' => $i->product_name,
                'sku' => $i->sku,
                'description' => $i->description,
                'qty' => $i->quantity,
                'price' => '€' . number_format($i->subtotal ?? ($i->unit_price * $i->quantity), 2),
                'unit_price' => (float)($i->unit_price ?? 0),
                'unit_price_formatted' => '€' . number_format((float)($i->unit_price ?? 0), 2),
                'subtotal' => (float)($i->subtotal ?? 0),
                'image' => $i->product?->getFirstMediaUrl('product_images') ?: null,
                'selections' => $i->normalizedSelections(),
            ])->toArray();

            $cd = $q->configurator_data ?? [];
            $config = null;
            $selections = [];
            if (!empty($cd)) {
                $selections = [];
                foreach (($cd['selections'] ?? []) as $slug => $sel) {
                    if (!is_array($sel)) continue;
                    $option = isset($sel['option_id']) ? ConfiguratorOption::find($sel['option_id']) : null;
                    $selections[] = [
                        'slug' => $slug,
                        'group_name' => $sel['group_name'] ?? str_replace('_', ' ', ucfirst($slug)),
                        'option_name' => $sel['option_name'] ?? '',
                        'price_adjustment' => (float)($sel['price_adjustment'] ?? 0),
                        'color_code' => $sel['color_code'] ?? null,
                        'image' => $option?->image_url ?? ($sel['image'] ?? null),
                        'sub_option_name' => $sel['sub_option_name'] ?? null,
                        'sub_option_price_adjustment' => (float)($sel['sub_option_price_adjustment'] ?? 0),
                        'technical_specs' => $sel['technical_specs'] ?? [],
                        'sub_technical_specs' => $sel['sub_technical_specs'] ?? [],
                    ];
                }
                $config = [
                    'width' => $cd['width'] ?? null,
                    'depth' => $cd['depth'] ?? null,
                    'area' => $cd['area'] ?? null,
                    'selections' => $selections,
                    'base_price' => (float)($cd['base_price'] ?? 0),
                    'options_adjustment' => (float)($cd['options_adjustment'] ?? 0),
                    'subtotal' => (float)($cd['subtotal'] ?? 0),
                    'vat' => (float)($cd['vat'] ?? 0),
                    'total' => (float)($cd['total'] ?? 0),
                ];
            }

            $quoteData = [
                'id' => $q->id,
                'ref' => $q->quote_number,
                'date' => $q->created_at->format('d M Y'),
                'validUntil' => $q->valid_until ? $q->valid_until->format('d M Y') : 'N/A',
                'status' => $q->status,
                'badge' => $s['badge'],
                'badgeClass' => $s['class'],
                'statusLabel' => $s['label'],
                'items' => $items,
                'config' => $config,
                'subtotal' => (float)$q->subtotal,
                'discount' => (float)($q->discount_amount ?? 0),
                'total' => (float)$q->total,
                'totalFormatted' => '€' . number_format($q->total, 2),
                'image' => $selections[array_key_first($selections)]['image'] ?? ($items[0]['image'] ?? null),
                'isExpired' => $isExpired,
                'canAccept' => $canAccept,
                'showPrice' => $showPrice,
                'showAcceptButton' => $canAccept,
                'showViewButton' => true,
                'showSimilarButton' => $isExpired,
            ];

            if ($isExpired) {
                $expiredQuotes->push($quoteData);
            } else {
                $activeQuotes->push($quoteData);
            }
        }

        $quotesJson = [
            'active' => $activeQuotes->values()->toArray(),
            'expired' => $expiredQuotes->values()->toArray(),
        ];

        return view('customer.quotes', compact('customer', 'quotesJson'));
    }

    public function customerProjects()
    {
        $customer = Customer::find(session('customer_id'));
        if (!$customer) return redirect()->route('login');
        $projects = Project::with('milestones')->where('customer_id', $customer->id)->latest()->paginate(10);
        return view('customer.projects', compact('customer', 'projects'));
    }

    public function customerProjectDetail($id = null)
    {
        $customer = Customer::find(session('customer_id'));
        if (!$customer) return redirect()->route('login');
        $project = Project::with(['milestones', 'stages', 'order.items', 'order.appointments', 'quote.items', 'customer'])->where('customer_id', $customer->id)->findOrFail($id);

        $appointments = $project->order?->appointments
            ?? \App\Models\Appointment::where('customer_id', $customer->id)->latest()->get();

        return view('customer.project-detail', compact('customer', 'project', 'appointments'));
    }

    public function customerInvoices()
    {
        $customer = Customer::find(session('customer_id'));
        if (!$customer) return redirect()->route('login');
        $invoices = Invoice::with('items')->where('customer_id', $customer->id)->latest()->paginate(10);
        return view('customer.invoices', compact('customer', 'invoices'));
    }

    public function customerNotifications()
    {
        $customer = Customer::find(session('customer_id'));
        if (!$customer) return redirect()->route('login');
        $notifications = $customer->notifications()->latest()->get();
        return view('customer.notifications', compact('customer', 'notifications'));
    }

    public function customerTickets()
    {
        $customer = Customer::find(session('customer_id'));
        if (!$customer) return redirect()->route('login');
        $tickets = Ticket::with('messages', 'order', 'assignedTo')->where('customer_id', $customer->id)->latest()->paginate(10);
        return view('customer.tickets', compact('customer', 'tickets'));
    }

    public function customerAppointments()
    {
        $customer = Customer::find(session('customer_id'));
        if (!$customer) return redirect()->route('login');
        $appointments = Appointment::with('assignedTo')->where('customer_id', $customer->id)->latest()->paginate(10);
        return view('customer.appointments', compact('customer', 'appointments'));
    }

    // ─── Vendor Portal ────────────────────────────────────────────
    public function vendorDashboard()
    {
        $supplier = Supplier::find(session('supplier_id'));
        if (!$supplier) return redirect()->route('login');
        $pendingQuotes = SupplierQuote::where('supplier_id', $supplier->id)->where('status', 'pending')->count();
        $totalQuotes = SupplierQuote::where('supplier_id', $supplier->id)->count();
        $recentQuotes = SupplierQuote::with('quote.customer', 'quote.items')->where('supplier_id', $supplier->id)->latest()->take(5)->get();
        $recentOrders = \App\Models\SupplierPurchaseOrder::with('order.customer', 'order.items')->where('supplier_id', $supplier->id)->latest()->take(5)->get();
        $activeOrders = \App\Models\SupplierPurchaseOrder::where('supplier_id', $supplier->id)->whereIn('status', ['pending', 'processing', 'shipped'])->count();
        $completedOrders = \App\Models\SupplierPurchaseOrder::where('supplier_id', $supplier->id)->where('status', 'completed')->count();
        $tickets = Ticket::where('assigned_to', User::where('email', $supplier->email)->first()?->id)->count();
        return view('vendor.dashboard', compact(
            'supplier',
            'pendingQuotes',
            'totalQuotes',
            'recentQuotes',
            'recentOrders',
            'activeOrders',
            'completedOrders',
            'tickets'
        ));
    }

    public function vendorQuotes()
    {
        $supplier = Supplier::find(session('supplier_id'));
        if (!$supplier) return redirect()->route('login');
        $quotes = SupplierQuote::with('quote.customer', 'quote.items')->where('supplier_id', $supplier->id)->latest()->paginate(12);
        return view('vendor.quotes', compact('supplier', 'quotes'));
    }

    public function vendorOrders()
    {
        $supplier = Supplier::find(session('supplier_id'));
        if (!$supplier) return redirect()->route('login');
        $orders = \App\Models\SupplierPurchaseOrder::with('order.customer', 'order.items')
            ->where('supplier_id', $supplier->id)->latest()->paginate(12);
        return view('vendor.orders', compact('supplier', 'orders'));
    }

    public function vendorTickets()
    {
        $supplier = Supplier::find(session('supplier_id'));
        if (!$supplier) return redirect()->route('login');
        $user = User::where('email', $supplier->email)->first();
        $tickets = Ticket::with('customer', 'messages')
            ->where(function ($q) use ($user, $supplier) {
                if ($user) $q->where('assigned_to', $user->id);
                $cid = Customer::where('email', $supplier->email)->first()?->id;
                if ($cid) $q->orWhere('customer_id', $cid);
                if (!$user && !$cid) $q->whereNull('id');
            })
            ->latest()->paginate(10);
        return view('vendor.tickets', compact('supplier', 'tickets'));
    }

    public function vendorNotifications()
    {
        $supplier = Supplier::find(session('supplier_id'));
        if (!$supplier) return redirect()->route('login');
        $user = User::where('email', $supplier->email)->first();
        $notifications = $user?->notifications ?? collect();
        return view('vendor.notifications', compact('supplier', 'notifications'));
    }

    public function vendorProfile()
    {
        $supplier = Supplier::find(session('supplier_id'));
        if (!$supplier) return redirect()->route('login');
        return view('vendor.profile', compact('supplier'));
    }

    // ─── Technician Portal ────────────────────────────────────────
    public function technicianDashboard()
    {
        $user = Auth::user();
        if (!$user) return redirect()->route('login');
        $todayAppointments = Appointment::where('assigned_to', $user->id)
            ->whereDate('scheduled_at', today())->get();
        $activeProjects = Project::where('assigned_to', $user->id)
            ->whereIn('status', ['in_progress', 'pending'])->get();
        $unreadMessages = TicketMessage::whereHas('ticket', function ($q) use ($user) {
            $q->where('assigned_to', $user->id);
        })->count();
        $pendingTasks = $activeProjects->sum(function ($p) {
            $tasks = $p->tasks ?? $p->checklist ?? [];
            return collect($tasks)->where('done', false)->where('completed', false)->count();
        });
        $notifCount = $user->notifications->count();
        return view('technician.dashboard', compact('user', 'todayAppointments', 'activeProjects', 'unreadMessages', 'pendingTasks', 'notifCount'));
    }

    public function technicianAppointments()
    {
        $user = Auth::user();
        if (!$user) return redirect()->route('login');
        $appointments = Appointment::with('customer', 'order', 'assignedTo')
            ->where('assigned_to', $user->id)->latest()->paginate(15);
        return view('technician.appointments', compact('user', 'appointments'));
    }

    public function technicianProjects()
    {
        $user = Auth::user();
        if (!$user) return redirect()->route('login');
        $projects = Project::with('customer', 'milestones')
            ->where('assigned_to', $user->id)->latest()->paginate(10);
        return view('technician.projects', compact('user', 'projects'));
    }

    public function technicianProjectDetail($id = null)
    {
        $user = Auth::user();
        if (!$user) return redirect()->route('login');
        $project = Project::with([
            'customer',
            'milestones',
            'stages',
            'galleryItems',
            'activities.user',
            'assignedTo',
            'order.items',
            'order.appointments',
            'order.quote.items',
            'quote.items',
        ])->where('assigned_to', $user->id)->findOrFail($id);
        return view('technician.project-detail', compact('user', 'project'));
    }

    public function technicianMessages()
    {
        $user = Auth::user();
        if (!$user) return redirect()->route('login');
        $tickets = Ticket::with('customer', 'messages')
            ->where('assigned_to', $user->id)->latest()->paginate(10);
        return view('technician.messages', compact('user', 'tickets'));
    }

    public function technicianNotifications()
    {
        $user = Auth::user();
        if (!$user) return redirect()->route('login');
        $notifications = $user->notifications;
        return view('technician.notifications', compact('user', 'notifications'));
    }

    public function technicianProfile()
    {
        $user = Auth::user();
        if (!$user) return redirect()->route('login');

        $projectsCount = Project::where('assigned_to', $user->id)->count();
        $completedAppts = Appointment::where('assigned_to', $user->id)->where('status', 'completed')->count();
        $totalAppts = Appointment::where('assigned_to', $user->id)->count();
        $satisfaction = $totalAppts > 0 ? round(($completedAppts / $totalAppts) * 100) . '%' : '100%';

        $stats = [
            'projects' => $projectsCount,
            'satisfaction' => $satisfaction,
            'certs' => $user->certifications_count ?? 1,
        ];
        return view('technician.profile', compact('user', 'stats'));
    }

    // ─── Auth stubs ───────────────────────────────────────────────
    public function loginSubmit()
    {
        $credentials = request()->only(['email', 'password']);
        if (Auth::attempt($credentials, request()->boolean('remember'))) {
            $user = Auth::user();
            $customer = Customer::where('email', $user->email)->first();
            if ($customer) session(['customer_id' => $customer->id]);
            $supplier = Supplier::where('email', $user->email)->first();
            if ($supplier) session(['supplier_id' => $supplier->id]);
            // Return to the quote form the user was sent to login from (e.g. "Request Quote" on a product).
            if (str_contains((string) parse_url((string) session('url.intended'), PHP_URL_PATH), '/pdf-form/')) {
                return redirect()->to(session()->pull('url.intended'))->with('success', __('frontend.auth.welcome_back'));
            }
            $welcome = __('frontend.auth.welcome_back');
            if ($user->hasRole('technician')) return redirect()->route('technician.dashboard')->with('success', $welcome);
            if ($user->hasRole('vendor') || ($supplier && ! $customer)) return redirect()->route('vendor.dashboard')->with('success', $welcome);
            // team members without a customer account belong in the admin panel
            if (! $customer && $user->canAccessPanel(\Filament\Facades\Filament::getPanel('admin'))) return redirect('/admin');
            return redirect()->route('customer.dashboard')->with('success', $welcome);
        }
        return back()->with('error', __('frontend.auth.invalid_credentials'))->withInput();
    }

    public function registerSubmit()
    {
        $data = request()->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|max:255|unique:users',
            'password' => 'required|min:8|confirmed',
            'role' => 'required|in:customer,vendor',
        ]);
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => bcrypt($data['password']),
        ]);
        $user->assignRole($data['role']);

        if ($data['role'] === 'vendor') {
            Supplier::create([
                'company_name' => $data['name'],
                'contact_name' => $data['name'],
                'email' => $data['email'],
                'status' => 'active',
            ]);
        } else {
            Customer::create([
                'contact_name' => $data['name'],
                'email' => $data['email'],
                'status' => 'active',
            ]);
        }

        Auth::login($user);

        if ($data['role'] === 'vendor') {
            $supplier = Supplier::where('email', $data['email'])->first();
            if ($supplier) session(['supplier_id' => $supplier->id]);
            return redirect()->route('vendor.dashboard')->with('success', 'Vendor account created!');
        }

        $customer = Customer::where('email', $data['email'])->first();
        if ($customer) session(['customer_id' => $customer->id]);
        \App\Models\CustomerEvent::record('registered', $customer);
        return redirect()->route('customer.dashboard')->with('success', __('frontend.auth.account_created'));
    }

    public function logout()
    {
        session()->forget('customer_id');
        session()->forget('supplier_id');
        Auth::logout();
        return redirect('/');
    }
}
