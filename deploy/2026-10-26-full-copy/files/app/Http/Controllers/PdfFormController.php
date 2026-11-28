<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\FormDefinition;
use App\Models\PdfSubmission;
use App\Models\Product;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\App;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class PdfFormController extends Controller
{
    protected array $viewMap = [
        'bestelformulier' => 'pages.pdf-forms.bestelformulier',
        'plisseegordijn' => 'pages.pdf-forms.plisseegordijn',
        'plissehor' => 'pages.pdf-forms.plissehor',
        'pvc' => 'pages.pdf-forms.pvc',
        'zip-perde' => 'pages.pdf-forms.zip-perde',
    ];

    public function show(string $type)
    {
        $types = PdfSubmission::pdfTypes();

        if (!isset($types[$type])) {
            abort(404);
        }

        if (!Auth::check()) {
            // guest() remembers this URL so the user lands back on the form after logging in.
            return redirect()->guest(route('login'))->with('warning', __('frontend.messages.please_login_to_access_this_form'));
        }

        $definition = FormDefinition::where('slug', $type)->where('is_active', true)->first();
        $product = $this->productFromRequest();

        if ($definition) {
            $lang = request('lang', session('pdf_form_lang', app()->getLocale()));
            session(['pdf_form_lang' => $lang]);
            App::setLocale($lang);

            [$customers, $selectedCustomer] = $this->customerOptions(request('customer_id'));

            $pdfType = PdfSubmission::pdfTypes()[$type] ?? $types[$type]; // re-read: name in the form language
            $fields = $definition->fieldsTree();
            $existingSubmission = PdfSubmission::where('user_id', Auth::id())
                ->where('pdf_type', $type)
                ->draft()
                ->latest()
                ->first();
            $readOnly = false;

            return view('pages.pdf-forms.dynamic', compact('type', 'pdfType', 'fields', 'existingSubmission', 'readOnly', 'customers', 'selectedCustomer', 'lang', 'product'));
        }

        $lang = request('lang', session('pdf_form_lang', app()->getLocale()));
        session(['pdf_form_lang' => $lang]);
        App::setLocale($lang);

        [$customers, $selectedCustomer] = $this->customerOptions(request('customer_id'));

        $pdfType = PdfSubmission::pdfTypes()[$type] ?? $types[$type]; // re-read: name in the form language
        $existingSubmission = null;
        $readOnly = false;

        return view($this->viewMap[$type], compact('type', 'pdfType', 'existingSubmission', 'readOnly', 'customers', 'selectedCustomer', 'lang', 'product'));
    }

    public function viewSubmission(PdfSubmission $submission)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        $isOwner = $submission->user_id === $user->id;
        $isAdmin = $user->hasRole(['admin', 'super-admin']);

        if (!$isOwner && !$isAdmin) {
            abort(403);
        }

        $types = PdfSubmission::pdfTypes();
        $type = $submission->pdf_type;
        $pdfType = $types[$type] ?? ['name' => $type, 'description' => ''];
        $customers = Customer::orderBy('company_name')->get();
        $selectedCustomer = $submission->customer;
        $lang = $submission->language ?? 'en';
        $readOnly = true;
        $existingSubmission = $submission;

        $definition = FormDefinition::where('slug', $type)->first();

        if ($definition) {
            $fields = $definition->fieldsTree();

            return view('pages.pdf-forms.dynamic', compact('type', 'pdfType', 'fields', 'existingSubmission', 'readOnly', 'customers', 'selectedCustomer', 'lang'));
        }

        return view($this->viewMap[$type], compact('type', 'pdfType', 'existingSubmission', 'readOnly', 'customers', 'selectedCustomer', 'lang'));
    }

    public function submit(Request $request, string $type)
    {
        $types = PdfSubmission::pdfTypes();

        if (!isset($types[$type])) {
            abort(404);
        }

        if (!Auth::check()) {
            return redirect()->route('login')->with('warning', __('frontend.messages.please_login_to_access_this_form'));
        }

        $this->enforceOwnCustomer($request);

        $request->validate([
            'form_data' => 'required|array',
            'customer_id' => 'required|exists:customers,id',
            'lang' => 'required|string|in:en,ar,nl,de,fr,tr',
        ]);

        $draft = PdfSubmission::where('user_id', Auth::id())
            ->where('pdf_type', $type)
            ->draft()
            ->latest()
            ->first();

        if ($draft) {
            $draft->update([
                'customer_id' => $request->input('customer_id'),
                'form_data' => $request->input('form_data'),
                'language' => $request->input('lang'),
                'status' => 'submitted',
            ]);
            $submission = $draft;
        } else {
            $submission = PdfSubmission::create([
                'user_id' => Auth::id(),
                'customer_id' => $request->input('customer_id'),
                'pdf_type' => $type,
                'form_data' => $request->input('form_data'),
                'language' => $request->input('lang'),
                'status' => 'submitted',
            ]);
        }

        app(NotificationService::class)->sendPdfSubmissionNotification($submission);
        \App\Models\CustomerEvent::record('form_submitted', $submission->customer ?? \App\Models\Customer::where('email', auth()->user()?->email)->first(), ['form' => \App\Models\PdfSubmission::pdfTypes()[$submission->pdf_type]['name'] ?? $submission->pdf_type], \App\Support\EmailTemplates::adminUrl(\App\Filament\Resources\PdfSubmissionResource::class, $submission), notify: false);

        return redirect()->route('pdf-form.show', ['type' => $type, 'lang' => $request->input('lang'), 'customer_id' => $request->input('customer_id')])
            ->with('success', __('frontend.messages.form_submitted_successfully'));
    }

    public function saveDraft(Request $request, string $type)
    {
        $types = PdfSubmission::pdfTypes();

        if (!isset($types[$type])) {
            abort(404);
        }

        if (!Auth::check()) {
            return response()->json(['ok' => false, 'message' => __('frontend.messages.unauthenticated')], 401);
        }

        $submission = PdfSubmission::where('user_id', Auth::id())
            ->where('pdf_type', $type)
            ->draft()
            ->latest()
            ->first();

        if (!$submission) {
            $submission = PdfSubmission::create([
                'user_id' => Auth::id(),
                'pdf_type' => $type,
                'form_data' => [],
                'status' => 'draft',
            ]);
        }

        $this->enforceOwnCustomer($request);

        $formData = $request->input('form_data', []);
        if (is_array($formData)) {
            $submission->form_data = $formData;
        }
        if ($request->has('customer_id')) {
            $submission->customer_id = $request->input('customer_id') ?: null;
        }
        if ($request->has('lang')) {
            $submission->language = $request->input('lang') ?: 'en';
        }
        $submission->save();

        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                if ($photo && $photo->isValid()) {
                    $submission->addMedia($photo)->toMediaCollection('submission_photos');
                }
            }
        }

        return response()->json([
            'ok' => true,
            'id' => $submission->id,
            'message' => __('frontend.pdf_forms.common.saved'),
        ]);
    }

    public function deletePhoto(PdfSubmission $submission, Media $media)
    {
        if (!Auth::check()) {
            return response()->json(['ok' => false, 'message' => __('frontend.messages.unauthenticated')], 401);
        }

        $user = Auth::user();
        $isOwner = $submission->user_id === $user->id;
        $isAdmin = $user->hasRole(['admin', 'super-admin']);

        if (!$isOwner && !$isAdmin) {
            abort(403);
        }

        if ((int) $media->model_id !== (int) $submission->id || $media->collection_name !== 'submission_photos') {
            abort(404);
        }

        $media->delete();

        return response()->json(['ok' => true]);
    }

    protected function isStaff(): bool
    {
        return (bool) Auth::user()?->hasRole(['super-admin', 'admin', 'manager', 'staff', 'technician']);
    }

    protected function ownCustomer(): ?Customer
    {
        return Customer::find(session('customer_id'))
            ?? Customer::where('email', Auth::user()?->email)->first();
    }

    /**
     * Staff may fill a form on behalf of any customer; everyone else only for
     * themselves, so the customer list is never exposed to customers.
     */
    protected function customerOptions($selectedId): array
    {
        if ($this->isStaff()) {
            return [Customer::orderBy('company_name')->get(), $selectedId ? Customer::find($selectedId) : null];
        }

        $own = $this->ownCustomer();

        return [collect($own ? [$own] : []), $own];
    }

    protected function enforceOwnCustomer(Request $request): void
    {
        if (!$this->isStaff()) {
            $request->merge(['customer_id' => $this->ownCustomer()?->id]);
        }
    }

    /** Product the form was opened from ("Request Quote" on a product page). */
    protected function productFromRequest(): ?Product
    {
        $slug = request('product');

        return $slug ? Product::where('slug', $slug)->where('is_active', true)->first() : null;
    }
}
