<?php

use App\Http\Controllers\Frontend\PageController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\App;

// Language switch (6 languages)
Route::get('/lang/{locale}', function ($locale) {
    if (in_array($locale, ['en', 'ar', 'nl', 'de', 'fr', 'tr'])) {
        session(['locale' => $locale]);
        app()->setLocale($locale);
        // remember it for the user, so notifications and e-mails use the same language
        if (auth()->check() && \Illuminate\Support\Facades\Schema::hasColumn('users', 'locale')) {
            auth()->user()->forceFill(['locale' => $locale])->saveQuietly();
        }
    }
    return redirect()->back();
})->name('switch-lang');

// Public pages
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/faq', [PageController::class, 'faq'])->name('faq');
Route::get('/gallery', [PageController::class, 'gallery'])->name('gallery');
Route::get('/products', [PageController::class, 'products'])->name('products');
Route::get('/products/{slug}', [PageController::class, 'productDetail'])->name('product-detail');
Route::get('/products/{slug}/quote', [PageController::class, 'productQuote'])->name('product.quote');
Route::get('/projects', [PageController::class, 'projects'])->name('projects');
Route::get('/projects/{id}', [PageController::class, 'projectDetail'])->name('project-detail');
Route::get('/quote', [PageController::class, 'quote'])->name('quote');
Route::get('/quote-status', [PageController::class, 'quoteStatus'])->name('quote-status');
Route::get('/track-order', [PageController::class, 'trackOrder'])->name('track-order');
Route::get('/warranty', [PageController::class, 'warranty'])->name('warranty');
Route::get('/maintenance-guide', [PageController::class, 'maintenanceGuide'])->name('maintenance-guide');
Route::get('/installation-support', [PageController::class, 'installationSupport'])->name('installation-support');
Route::get('/support-ticket', [PageController::class, 'supportTicket'])->name('support-ticket');
Route::get('/privacy-policy', [PageController::class, 'privacyPolicy'])->name('privacy-policy');
Route::get('/terms', [PageController::class, 'terms'])->name('terms');

// Auth pages
Route::get('/login', [PageController::class, 'login'])->name('login');
Route::get('/register', [PageController::class, 'register'])->name('register');
Route::get('/forgot-password', [PageController::class, 'forgotPassword'])->name('forgot-password');

// Google OAuth
Route::get('/auth/google', [\App\Http\Controllers\Auth\SocialiteController::class, 'redirect'])->name('google.redirect');
Route::get('/auth/google/callback', [\App\Http\Controllers\Auth\SocialiteController::class, 'callback'])->name('google.callback');

// Apple OAuth (temporarily disabled)
// Route::get('/auth/apple', [\App\Http\Controllers\Auth\SocialiteController::class, 'appleRedirect'])->name('apple.redirect');
// Route::match(['get', 'post'], '/auth/apple/callback', [\App\Http\Controllers\Auth\SocialiteController::class, 'appleCallback'])->name('apple.callback');

// Auth actions (stubs)
Route::post('/login', [PageController::class, 'loginSubmit'])->name('login.post');
Route::post('/register', [PageController::class, 'registerSubmit'])->name('register.post');
Route::post('/logout', [PageController::class, 'logout'])->name('logout');

// Password Reset
Route::post('/password/email', [PageController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/password/reset/{token}', [PageController::class, 'showResetForm'])->name('password.reset');
Route::post('/password/reset', [PageController::class, 'resetPassword'])->name('password.update');
Route::post('/contact/submit', function (\Illuminate\Http\Request $request) {
    $data = $request->validate([
        'name' => 'required|max:255',
        'email' => 'required|email',
        'phone' => 'nullable|max:50',
        'subject' => 'nullable|string|max:255',
        'message' => 'required|string|max:5000',
    ]);
    $message = \App\Models\ContactMessage::create($data + ['status' => 'new']);
    app(\App\Services\NotificationService::class)->sendContactMessageNotification($message);
    \App\Models\CustomerEvent::record('contact_message', \App\Models\Customer::where('email', $message->email)->first(), ['name' => $message->name, 'subject' => $message->subject ?: \Illuminate\Support\Str::limit($message->message, 60)], \App\Support\EmailTemplates::adminUrl(\App\Filament\Resources\ContactMessageResource::class, $message), notify: false);
    return back()->with('success', __('frontend.contact.sent'));
})->name('contact.submit');
Route::post('/newsletter/subscribe', function (\Illuminate\Http\Request $request) {
    $validator = \Illuminate\Support\Facades\Validator::make($request->all(), ['email' => 'required|email|max:255']);
    if ($validator->fails()) {
        return back()->withErrors($validator, 'newsletter')->withFragment('footer');
    }
    $subscriber = \App\Models\NewsletterSubscriber::firstOrNew(['email' => strtolower(trim($request->input('email')))]);
    $isNew = ! $subscriber->exists || ! $subscriber->is_active;
    $subscriber->fill(['locale' => app()->getLocale(), 'is_active' => true, 'subscribed_at' => $subscriber->subscribed_at ?? now(), 'unsubscribed_at' => null])->save();
    if ($isNew) {
        \App\Models\CustomerEvent::record('newsletter', \App\Models\Customer::where('email', $subscriber->email)->first(), ['email' => $subscriber->email], \App\Support\EmailTemplates::adminUrl(\App\Filament\Resources\NewsletterSubscriberResource::class));
    }

    return back()->with('newsletter_status', __('frontend.footer.newsletter_thanks'));
})->middleware('throttle:10,1')->name('newsletter.subscribe');
Route::post('/quote/submit', [\App\Http\Controllers\QuoteSubmitController::class, 'submit'])->name('quote.submit');
Route::post('/support-ticket/submit', [PageController::class, 'ticketSubmit'])->name('ticket.submit');
Route::post('/track-order/lookup', [PageController::class, 'trackOrderLookup'])->name('track-order.lookup');

// Admin actions
Route::prefix('admin')->middleware(['auth'])->group(function () {
    Route::post('/quotes/{quote}/send', [\App\Http\Controllers\Admin\QuoteActionsController::class, 'sendQuote'])->name('admin.quote.send');
    Route::get('/quotes/{quote}/pdf', [\App\Http\Controllers\Admin\QuoteActionsController::class, 'downloadPdf'])->name('admin.quote.pdf');
    Route::get('/quote-template/preview', [\App\Http\Controllers\Admin\QuoteActionsController::class, 'previewTemplate'])->name('admin.quote-template.preview');
    Route::get('/invoices/{invoice}/pdf', [\App\Http\Controllers\Admin\InvoiceActionsController::class, 'downloadPdf'])->name('admin.invoice.pdf');
    Route::get('/invoices/{invoice}/preview', [\App\Http\Controllers\Admin\InvoiceActionsController::class, 'preview'])->name('admin.invoice.preview');
    Route::get('/orders/{order}/pdf', [\App\Http\Controllers\Admin\DocumentPdfController::class, 'order'])->name('admin.order.pdf');
    Route::get('/invoices/{invoice}/print', [\App\Http\Controllers\Admin\DocumentPdfController::class, 'invoice'])->name('admin.invoice.print');
    Route::get('/orders/{order}/print', function (\App\Models\Order $order) {
        $order->load(['items.product', 'customer']);
        return view('admin.orders.print', ['order' => $order]);
    })->name('admin.orders.print');
});

// Quote public view
Route::get('/quote/{token}', function ($token) {
    try {
        $id = decrypt($token);
    } catch (\Exception $e) {
        abort(404);
    }
    $quote = \App\Models\Quote::with(['items', 'customer'])->findOrFail($id);
    // first time the customer opens the link: tell the team
    if (! $quote->viewed_at) {
        \App\Models\CustomerEvent::record('quote_viewed', $quote->customer, ['ref' => $quote->quote_number], \App\Support\EmailTemplates::adminUrl(\App\Filament\Resources\QuoteResource::class, $quote));
    }
    $quote->update(['viewed_at' => now()]);
    if ($quote->status === 'sent') {
        $quote->update(['status' => 'viewed']);
    }
    return view('public.quote', compact('quote'));
})->name('quote.view');

// PDF Forms
Route::get('/pdf-form/{type}', [\App\Http\Controllers\PdfFormController::class, 'show'])->name('pdf-form.show');
Route::post('/pdf-form/{type}/submit', [\App\Http\Controllers\PdfFormController::class, 'submit'])->name('pdf-form.submit');
Route::post('/pdf-form/{type}/draft', [\App\Http\Controllers\PdfFormController::class, 'saveDraft'])->name('pdf-form.draft');
Route::get('/pdf-form/submission/{submission}', [\App\Http\Controllers\PdfFormController::class, 'viewSubmission'])->name('pdf-form.view-submission');
Route::delete('/pdf-form/photos/{submission}/{media}', [\App\Http\Controllers\PdfFormController::class, 'deletePhoto'])->name('pdf-form.photo-destroy');

// Quote actions
Route::post('/quote/{token}/accept', [\App\Http\Controllers\Api\QuoteController::class, 'accept'])->name('quote.accept');
Route::post('/quote/{token}/reject', [\App\Http\Controllers\Api\QuoteController::class, 'reject'])->name('quote.reject');
Route::post('/quote/{token}/negotiate', [\App\Http\Controllers\Api\QuoteController::class, 'negotiate'])->name('quote.negotiate');

// Calendar API
Route::prefix('api')->name('api.')->middleware(['auth', 'has.role:super-admin,admin,manager,staff'])->group(function () {
    Route::get('/appointments', [\App\Http\Controllers\Api\AppointmentController::class, 'index']);
    Route::post('/appointments', [\App\Http\Controllers\Api\AppointmentController::class, 'store']);
    Route::put('/appointments/{appointment}', [\App\Http\Controllers\Api\AppointmentController::class, 'update']);
    Route::delete('/appointments/{appointment}', [\App\Http\Controllers\Api\AppointmentController::class, 'destroy']);
    Route::patch('/appointments/{appointment}/reschedule', [\App\Http\Controllers\Api\AppointmentController::class, 'reschedule']);
});

// ─── Payment Gateway ────────────────────────────────────────────
Route::get('/payment/callback', [\App\Http\Controllers\Customer\PaymentController::class, 'callback'])->name('payment.callback');
Route::post('/payment/callback', [\App\Http\Controllers\Customer\PaymentController::class, 'callback'])->name('payment.callback.post');

// ─── Customer Portal ────────────────────────────────────────────
Route::get('/customer/login', [PageController::class, 'customerLogin'])->name('customer.login');

Route::prefix('customer')->name('customer.')->group(function () {
    Route::get('/dashboard', [PageController::class, 'customerDashboard'])->name('dashboard');
    Route::get('/profile', [PageController::class, 'customerProfile'])->name('profile');
    Route::get('/orders', [PageController::class, 'customerOrders'])->name('orders');
    Route::get('/quotes', [PageController::class, 'customerQuotes'])->name('quotes');
    Route::get('/projects', [PageController::class, 'customerProjects'])->name('projects');
    Route::get('/projects/{id}', [PageController::class, 'customerProjectDetail'])->name('project-detail');
    Route::post('/projects/{project}/photos', [\App\Http\Controllers\Customer\CustomerController::class, 'uploadProjectPhoto'])->name('project.upload-photo');
    Route::get('/invoices', [PageController::class, 'customerInvoices'])->name('invoices');
    Route::get('/invoices/{invoice}/pdf', [\App\Http\Controllers\Customer\CustomerController::class, 'downloadInvoicePdf'])->name('invoices.pdf');
    Route::get('/invoices/{invoice}/pay', [\App\Http\Controllers\Customer\PaymentController::class, 'start'])->name('invoices.pay');
    Route::get('/notifications', [PageController::class, 'customerNotifications'])->name('notifications');
    Route::get('/tickets', [PageController::class, 'customerTickets'])->name('tickets');
    Route::get('/appointments', [PageController::class, 'customerAppointments'])->name('appointments');

    // Customer action routes
    Route::put('/profile', [\App\Http\Controllers\Customer\CustomerController::class, 'updateProfile'])->name('profile.update');
    Route::post('/orders/{order}/review', [\App\Http\Controllers\Customer\CustomerController::class, 'leaveReview'])->name('orders.review');
    Route::post('/profile/avatar', [\App\Http\Controllers\Customer\CustomerController::class, 'uploadAvatar'])->name('profile.avatar');
    Route::post('/profile/password', [\App\Http\Controllers\Customer\CustomerController::class, 'changePassword'])->name('profile.password');
    Route::post('/profile/notifications', [\App\Http\Controllers\Customer\CustomerController::class, 'updateNotifications'])->name('profile.notifications');
    Route::delete('/profile/account', [\App\Http\Controllers\Customer\CustomerController::class, 'deleteAccount'])->name('profile.delete-account');

    Route::post('/tickets', [\App\Http\Controllers\Customer\CustomerController::class, 'createTicket'])->name('tickets.create');
    Route::post('/tickets/{ticket}/reply', [\App\Http\Controllers\Customer\CustomerController::class, 'replyTicket'])->name('tickets.reply');
    Route::post('/tickets/{ticket}/close', [\App\Http\Controllers\Customer\CustomerController::class, 'closeTicket'])->name('tickets.close');
    Route::post('/notifications/read-all', [\App\Http\Controllers\Customer\CustomerController::class, 'markAllNotificationsRead'])->name('notifications.read-all');
    Route::post('/notifications/{id}/read', [\App\Http\Controllers\Customer\CustomerController::class, 'markNotificationRead'])->name('notifications.read');
    Route::post('/quotes/{quote}/accept', [\App\Http\Controllers\Customer\CustomerController::class, 'acceptQuote'])->name('quotes.accept');
    Route::post('/quotes/{quote}/reject', [\App\Http\Controllers\Customer\CustomerController::class, 'rejectQuote'])->name('quotes.reject');
    Route::post('/quotes/{quote}/negotiate', [\App\Http\Controllers\Customer\CustomerController::class, 'negotiateQuote'])->name('quotes.negotiate');
});

// ─── Vendor Portal ──────────────────────────────────────────────
Route::prefix('vendor')->name('vendor.')->middleware(['auth'])->group(function () {
    Route::get('/dashboard', [PageController::class, 'vendorDashboard'])->name('dashboard');
    Route::get('/quotes', [PageController::class, 'vendorQuotes'])->name('quotes');
    Route::get('/orders', [PageController::class, 'vendorOrders'])->name('orders');
    Route::get('/tickets', [PageController::class, 'vendorTickets'])->name('tickets');
    Route::get('/notifications', [PageController::class, 'vendorNotifications'])->name('notifications');
    Route::get('/profile', [PageController::class, 'vendorProfile'])->name('profile');

    // Vendor actions
    Route::post('/quotes/{supplierQuote}/price', [\App\Http\Controllers\Vendor\VendorController::class, 'priceQuote'])->name('quotes.price');
    Route::patch('/orders/{purchaseOrder}/status', [\App\Http\Controllers\Vendor\VendorController::class, 'updateOrderStatus'])->name('orders.status');
    Route::post('/tickets/{ticket}/reply', [\App\Http\Controllers\Vendor\VendorController::class, 'replyTicket'])->name('tickets.reply');
    Route::post('/tickets', [\App\Http\Controllers\Vendor\VendorController::class, 'createTicket'])->name('tickets.create');
    Route::put('/profile', [\App\Http\Controllers\Vendor\VendorController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profile/password', [\App\Http\Controllers\Vendor\VendorController::class, 'updatePassword'])->name('profile.password');
    Route::put('/profile/preferences', [\App\Http\Controllers\Vendor\VendorController::class, 'updatePreferences'])->name('profile.preferences');
    Route::get('/profile/export', [\App\Http\Controllers\Vendor\VendorController::class, 'exportData'])->name('profile.export');
    Route::post('/profile/delete-request', [\App\Http\Controllers\Vendor\VendorController::class, 'requestDeletion'])->name('profile.delete-request');
    Route::post('/quotes/{supplierQuote}/draft', [\App\Http\Controllers\Vendor\VendorController::class, 'saveDraft'])->name('quotes.draft');
    Route::post('/quotes/{supplierQuote}/reopen', [\App\Http\Controllers\Vendor\VendorController::class, 'reopenQuote'])->name('quotes.reopen');
    Route::post('/tickets/{ticket}/close', [\App\Http\Controllers\Vendor\VendorController::class, 'closeTicket'])->name('tickets.close');
    Route::post('/notifications/read', [\App\Http\Controllers\Vendor\VendorController::class, 'markNotificationsRead'])->name('notifications.read');
});

// ─── Technician Portal ──────────────────────────────────────────
Route::prefix('technician')->name('technician.')->middleware(['auth', 'has.role:technician,super-admin,admin,manager'])->group(function () {
    Route::get('/dashboard', [PageController::class, 'technicianDashboard'])->name('dashboard');
    Route::get('/appointments', [PageController::class, 'technicianAppointments'])->name('appointments');
    Route::get('/projects', [PageController::class, 'technicianProjects'])->name('projects');
    Route::get('/projects/{id}', [PageController::class, 'technicianProjectDetail'])->name('project-detail');
    Route::get('/messages', [PageController::class, 'technicianMessages'])->name('messages');
    Route::get('/notifications', [PageController::class, 'technicianNotifications'])->name('notifications');
    Route::get('/profile', [PageController::class, 'technicianProfile'])->name('profile');

    // Technician actions
    Route::post('/appointments/{appointment}/start', [\App\Http\Controllers\Technician\TechnicianController::class, 'startAppointment'])->name('appointments.start');
    Route::post('/appointments/{appointment}/complete', [\App\Http\Controllers\Technician\TechnicianController::class, 'completeAppointment'])->name('appointments.complete');
    Route::post('/appointments/{appointment}/issue', [\App\Http\Controllers\Technician\TechnicianController::class, 'reportIssue'])->name('appointments.issue');
    Route::patch('/projects/{project}/progress', [\App\Http\Controllers\Technician\TechnicianController::class, 'updateProjectProgress'])->name('projects.progress');
    Route::post('/projects/{project}/notes', [\App\Http\Controllers\Technician\TechnicianController::class, 'addProjectNote'])->name('projects.notes');
    Route::post('/projects/{project}/tasks/toggle', [\App\Http\Controllers\Technician\TechnicianController::class, 'toggleTask'])->name('projects.tasks.toggle');
    Route::post('/projects/{project}/tasks', [\App\Http\Controllers\Technician\TechnicianController::class, 'addTask'])->name('projects.tasks.add');
    Route::post('/projects/{project}/photos', [\App\Http\Controllers\Technician\TechnicianController::class, 'uploadPhoto'])->name('projects.photos.upload');
    Route::post('/tickets/{ticket}/reply', [\App\Http\Controllers\Technician\TechnicianController::class, 'replyTicket'])->name('tickets.reply');
    Route::post('/messages/contact-admin', [\App\Http\Controllers\Technician\TechnicianController::class, 'contactAdmin'])->name('messages.contact-admin');
    Route::post('/notifications/{id}/read', [\App\Http\Controllers\Technician\TechnicianController::class, 'markNotificationRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [\App\Http\Controllers\Technician\TechnicianController::class, 'markAllNotificationsRead'])->name('notifications.read-all');
    Route::put('/profile', [\App\Http\Controllers\Technician\TechnicianController::class, 'updateProfile'])->name('profile.update');
    Route::post('/profile/password', [\App\Http\Controllers\Technician\TechnicianController::class, 'changePassword'])->name('profile.password');
    Route::post('/profile/notifications', [\App\Http\Controllers\Technician\TechnicianController::class, 'updateNotifications'])->name('profile.notifications');
    Route::post('/profile/token', [\App\Http\Controllers\Technician\TechnicianController::class, 'regenerateToken'])->name('profile.token');
});

// ─── Channel Webhooks (WhatsApp / Messenger) ───────────────────
Route::prefix('webhooks')->name('webhooks.')->group(function () {
    Route::get('/whatsapp', [\App\Http\Controllers\WebhookController::class, 'verifyWhatsApp']);
    Route::post('/whatsapp', [\App\Http\Controllers\WebhookController::class, 'handleWhatsApp']);
    Route::get('/facebook', [\App\Http\Controllers\WebhookController::class, 'verifyFacebook']);
    Route::post('/facebook', [\App\Http\Controllers\WebhookController::class, 'handleFacebook']);
});
