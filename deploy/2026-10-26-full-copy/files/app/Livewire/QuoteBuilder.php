<?php

namespace App\Livewire;

use App\Models\ConfiguratorGroup;
use App\Models\ConfiguratorOption;
use App\Models\ConfiguratorPricing;
use App\Models\ConfiguratorSetting;
use App\Models\Customer;
use App\Models\Quote;
use App\Models\QuoteItem;
use App\Models\User;
use App\Mail\QuoteConfirmationMail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;

class QuoteBuilder extends Component
{
    public int $currentStep = 1;
    public int $totalSteps = 11;

    public $groups;
    public array $selections = [];
    public array $subSelections = [];

    public ?int $submittedQuoteId = null;

    public bool $showAccountStep = false;
    public bool $accountHasUser = false;
    public string $accountPassword = '';
    public string $accountPasswordConfirmation = '';

    public float $width = 4;
    public float $depth = 3;
    public float $minWidth = 2;
    public float $maxWidth = 12;
    public float $minDepth = 2;
    public float $maxDepth = 6;
    public float $widthStep = 0.5;
    public float $depthStep = 0.5;

    public string $name = '';
    public string $company = '';
    public string $email = '';
    public string $phone = '';
    public string $address = '';
    public string $city = '';
    public string $postalCode = '';
    public string $country = 'NL';
    public string $language = 'nl';
    public string $notes = '';
    public string $contactMethod = 'email';

    public bool $showMobileOverview = false;
    public bool $showPricingTable = false;

    /** System (website product) being quoted, e.g. from a product page; null = general configurator. */
    public ?int $productId = null;

    /** Options already loaded in this request (avoids one query per group on every render). */
    protected array $optionCache = [];

    protected function rules(): array
    {
        return [
            'width' => 'required|numeric|min:' . $this->minWidth . '|max:' . $this->maxWidth,
            'depth' => 'required|numeric|min:' . $this->minDepth . '|max:' . $this->maxDepth,
            'name' => 'required|min:2|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|max:50',
            'address' => 'required|max:500',
            'city' => 'required|max:255',
        ];
    }

    public function checkAccountEmail(): void
    {
        $this->accountHasUser = User::where('email', $this->email)->exists();
    }

    protected function accountRules(): array
    {
        $this->accountHasUser = User::where('email', $this->email)->exists();
        return [
            'email' => 'required|email|max:255',
            'accountPassword' => $this->accountHasUser
                ? 'required|string'
                : 'required|string|min:8|same:accountPasswordConfirmation',
            'accountPasswordConfirmation' => $this->accountHasUser ? 'nullable|string' : 'required|string',
        ];
    }

    protected function messages(): array
    {
        return [
            'name.required' => __('frontend.quote_builder.valid_name'),
            'email.required' => __('frontend.quote_builder.valid_email'),
            'email.email' => __('frontend.quote_builder.valid_email_format'),
            'phone.required' => __('frontend.quote_builder.valid_phone'),
            'address.required' => __('frontend.quote_builder.valid_address'),
            'city.required' => __('frontend.quote_builder.valid_city'),
            'accountPassword.required' => __('frontend.quote_account.password_required'),
            'accountPassword.min' => __('frontend.quote_account.password_min'),
            'accountPassword.same' => __('frontend.quote_account.password_mismatch'),
            'accountPasswordConfirmation.required' => __('frontend.quote_account.password_confirmation_required'),
        ];
    }

    public function mount(?string $productSlug = null): void
    {
        if ($slug = $productSlug ?: request('product')) {
            $this->productId = \App\Models\Product::where('slug', $slug)->where('is_active', true)->value('id');
        }

        $this->groups = ConfiguratorGroup::where('is_active', true)
            ->forProduct($this->productId)
            ->with(['activeOptions' => fn($q) => $q->orderBy('sort_order')->with('activeSubOptions')])
            ->orderBy('step_number')
            ->get();

        $this->minWidth = (float) ConfiguratorSetting::getValue('min_width', 2);
        $this->maxWidth = (float) ConfiguratorSetting::getValue('max_width', 12);
        $this->minDepth = (float) ConfiguratorSetting::getValue('min_depth', 2);
        $this->maxDepth = (float) ConfiguratorSetting::getValue('max_depth', 6);
        $this->widthStep = (float) ConfiguratorSetting::getValue('width_step', 0.5);
        $this->depthStep = (float) ConfiguratorSetting::getValue('depth_step', 0.5);
        $this->width = (float) ConfiguratorSetting::getValue('default_width', 4);
        $this->depth = (float) ConfiguratorSetting::getValue('default_depth', 3);
        // size chosen in the quick estimate on a product page
        if (is_numeric(request('width'))) {
            $this->width = min(max((float) request('width'), $this->minWidth), $this->maxWidth);
        }
        if (is_numeric(request('depth'))) {
            $this->depth = min(max((float) request('depth'), $this->minDepth), $this->maxDepth);
        }

        $this->totalSteps = $this->stepGroups()->count() + 3;

        foreach ($this->groups as $group) {
            if ($group->activeOptions->isNotEmpty()) {
                $default = $group->activeOptions->firstWhere('is_default', true);
                $this->selections[$group->id] = $default ? $default->id : $group->activeOptions->first()->id;
                $selectedOption = $group->activeOptions->firstWhere('id', $this->selections[$group->id]);
                if ($selectedOption && $selectedOption->activeSubOptions->isNotEmpty()) {
                    $subDefault = $selectedOption->activeSubOptions->firstWhere('is_default', true)
                        ?? $selectedOption->activeSubOptions->first();
                    $this->subSelections[$group->id] = $subDefault->id;
                }
            } else {
                $this->selections[$group->id] = null;
            }
        }

        if (session('customer_id')) {
            $customer = Customer::find(session('customer_id'));
            if ($customer) {
                $this->name = $customer->contact_name ?? '';
                $this->company = $customer->company_name ?? '';
                $this->email = $customer->email ?? '';
                $this->phone = $customer->phone ?? $customer->mobile ?? '';
                $this->address = $customer->address ?? '';
                $this->city = $customer->city ?? '';
                $this->postalCode = $customer->postal_code ?? '';
                $this->country = $customer->country ?? 'NL';
            }
        }
    }

    /**
     * Steps: 1 = size (prices follow it), then one step per quote product with choices
     * (in the order of their step number), then the overview and the contact details.
     */
    public function stepGroups()
    {
        return $this->groups->filter(fn ($group) => $group->activeOptions->isNotEmpty())->values();
    }

    public function getGroupByStep(int $step)
    {
        return $step >= 2 ? $this->stepGroups()->get($step - 2) : null;
    }

    public function overviewStep(): int
    {
        return $this->totalSteps - 1;
    }

    protected function option(?int $id): ?ConfiguratorOption
    {
        if (! $id) {
            return null;
        }

        return $this->optionCache[$id] ??= ConfiguratorOption::with('group')->find($id);
    }

    public function getSelectedOptionProperty(int $groupId): ?ConfiguratorOption
    {
        $optionId = $this->selections[$groupId] ?? null;
        return $optionId ? $this->option($optionId) : null;
    }

    public function getSelectedSubOptionProperty(int $groupId): ?ConfiguratorOption
    {
        $subOptionId = $this->subSelections[$groupId] ?? null;
        return $subOptionId ? $this->option($subOptionId) : null;
    }

    public function getAreaProperty(): float
    {
        return round($this->width * $this->depth, 2);
    }

    public function getPricingProperty(): ?ConfiguratorPricing
    {
        return ConfiguratorPricing::getPriceForDimensions($this->width, $this->depth, $this->productId);
    }

    /** Veranda price for the chosen size: base price + price per m² (or per metre) of the price list row. */
    public function getBasePriceProperty(): float
    {
        return $this->pricing?->priceFor((float) $this->width, (float) $this->depth) ?? 0.0;
    }

    public function getOptionsAdjustmentProperty(): float
    {
        $total = 0;
        foreach ($this->groups as $group) {
            $optionId = $this->selections[$group->id] ?? null;
            if ($optionId) {
                $option = $this->option($optionId);
                if ($option) {
                    $total += $this->optionPrice($option);
                }
            }
            $subOptionId = $this->subSelections[$group->id] ?? null;
            if ($subOptionId) {
                $subOption = $this->option($subOptionId);
                if ($subOption) {
                    $total += $this->optionPrice($subOption);
                }
            }
        }
        return round($total, 2);
    }

    /** Price of a choice for the current size (its quote product's price list, else its fixed price). */
    public function optionPrice(?ConfiguratorOption $option): float
    {
        return $option ? ConfiguratorPricing::optionPrice($option, (float) $this->width, (float) $this->depth, $this->basePrice) : 0.0;
    }

    public function getSubtotalProperty(): float
    {
        return round($this->basePrice + $this->optionsAdjustment, 2);
    }

    public function getVatProperty(): float
    {
        $vatRate = (float) ConfiguratorSetting::getValue('vat_rate', 21);
        return round($this->subtotal * $vatRate / 100, 2);
    }

    public function getTotalProperty(): float
    {
        return round($this->subtotal + $this->vat, 2);
    }

    public function getSummaryItemsProperty(): array
    {
        $items = [];

        $items[] = [
            'label' => __('frontend.quote_builder.dimensions_label'),
            'value' => "{$this->width}m × {$this->depth}m",
            'area' => "{$this->area} m²",
            'is_dimensions' => true,
        ];

        foreach ($this->groups as $group) {
            $optionId = $this->selections[$group->id] ?? null;
            if ($optionId) {
                $option = $this->option($optionId);
                if ($option) {
                    $value = $option->name;
                    $subOption = null; // never reuse the previous group's sub-option
                    $price = $this->optionPrice($option) > 0 ? $this->optionPrice($option) : null;

                    $subOptionId = $this->subSelections[$group->id] ?? null;
                    if ($subOptionId) {
                        $subOption = $this->option($subOptionId);
                        if ($subOption) {
                            $value .= ' — ' . $subOption->name;
                            $price = ($this->optionPrice($option) + $this->optionPrice($subOption));
                            if ($price <= 0) $price = null;
                        }
                    }

                    $items[] = [
                        'label' => $group->name,
                        'value' => $value,
                        'price' => $price,
                        'color_code' => ($subOption ?? null)?->color_code ?: $option->color_code,
                        'image' => ($subOption ?? null)?->image ? $subOption->image_url : $option->image_url,
                    ];
                }
            }
        }

        return $items;
    }

    public function getBaseImageUrlProperty(): string
    {
        $image = ConfiguratorSetting::getValue('base_image');

        if (!$image) {
            return asset('front/images/configurator/base-veranda.svg');
        }

        if (file_exists(public_path('storage/' . $image))) {
            return asset('storage/' . $image);
        }

        if (file_exists(public_path($image))) {
            return asset($image);
        }

        return asset('storage/' . $image);
    }

    /** The 3D scene of this quote page: the first quote product (by step) whose preview is 3D. */
    public function getSceneUrlProperty(): ?string
    {
        return $this->groups->first(fn ($group) => $group->model_url)?->model_url;
    }

    /**
     * What the 3D scene shows for the current choices: parts of the selected choices are shown,
     * parts of the other choices hidden (parts linked to no choice stay as they are), and a
     * chosen colour paints its material.
     *
     * @return array{show: list<string>, hide: list<string>, colors: array<string, string>}
     */
    public function getSceneStateProperty(): array
    {
        return $this->sceneStateFor($this->selections, $this->subSelections);
    }

    /** The scene with one choice changed (with the given or its default sub-option), drawn as that choice's card image. */
    public function sceneStateWith(ConfiguratorGroup $group, ConfiguratorOption $option, ?ConfiguratorOption $sub = null): array
    {
        $sub ??= $option->activeSubOptions->firstWhere('is_default', true) ?? $option->activeSubOptions->first();

        return $this->sceneStateFor(
            array_replace($this->selections, [$group->id => $option->id]),
            array_replace($this->subSelections, [$group->id => $sub?->id]),
        );
    }

    /** Parts the choices of a step switch: the card images of that step zoom in on them. */
    public function focusParts(ConfiguratorGroup $group): array
    {
        return $group->activeOptions
            ->flatMap(fn ($option) => [...($option->model_parts ?? []), ...$option->activeSubOptions->flatMap(fn ($sub) => $sub->model_parts ?? [])])
            ->unique()->values()->all();
    }

    protected function sceneStateFor(array $selections, array $subSelections): array
    {
        $show = [];
        $all = [];
        $colors = [];

        foreach ($this->groups as $group) {
            $chosen = array_filter([$this->option($selections[$group->id] ?? null), $this->option($subSelections[$group->id] ?? null)]);
            foreach ($group->activeOptions as $option) {
                $all = array_merge($all, $option->model_parts ?? [], ...$option->activeSubOptions->map(fn ($sub) => $sub->model_parts ?? [])->all());
            }
            foreach ($chosen as $option) {
                $show = array_merge($show, $option->model_parts ?? []);
                if ($option->model_material && $option->color_code) {
                    $colors[$option->model_material] = $option->color_code;
                }
            }
        }

        $show = array_values(array_unique($show));

        return ['show' => $show, 'hide' => array_values(array_diff(array_unique($all), $show)), 'colors' => $colors];
    }

    public function getOverlayImagesProperty(): array
    {
        $overlays = [];

        foreach ($this->groups as $group) {
            $optionId = $this->selections[$group->id] ?? null;
            if (!$optionId) continue;

            $option = $this->option($optionId);
            if (!$option) continue;

            // A chosen sub-option with its own image/colour (e.g. "Polycarbonate — Bronze") drives the preview.
            $sub = $this->option($this->subSelections[$group->id] ?? null);
            $visual = ($sub && ($sub->image || $sub->color_code)) ? $sub : $option;
            $slug = $group->slug;

            if ($slug === 'colour') {
                if ($color = $visual->color_code ?: $option->color_code) {
                    $overlays[] = [
                        'color' => $color,
                        'layer' => 'colour',
                    ];
                }
                continue;
            }

            if (!$visual->image) continue;
            $filename = basename($visual->image);

            $overlayMap = [
                'gutter'       => 'overlay/',
                'roof'         => 'overlay/',
                'left_side'    => 'overlay/',
                'right_side'   => 'overlay/',
                'front'        => 'overlay/',
                'sun_protection'=> 'overlay/',
                'lighting'     => 'overlay/',
            ];

            $prefix = $overlayMap[$slug] ?? '';
            $path = 'front/images/configurator/' . $prefix . $filename;

            $layer = $slug;
            if ($slug === 'right_side') {
                $path = 'front/images/configurator/overlay/side-right-' . str_replace('side-', '', $filename);
            }

            if (!file_exists(public_path($path))) {
                continue;
            }

            $overlays[] = [
                'path'  => $path,
                'layer' => $layer,
            ];
        }

        return $overlays;
    }

    public function nextStep(): void
    {
        if ($this->currentStep < $this->totalSteps) {
            $this->currentStep++;
        }
    }

    public function prevStep(): void
    {
        if ($this->currentStep > 1) {
            $this->currentStep--;
        }
    }

    public function goToStep(int $step): void
    {
        if ($step >= 1 && $step <= $this->totalSteps) {
            $this->currentStep = $step;
        }
    }

    public function selectOption(int $groupId, int $optionId): void
    {
        $this->selections[$groupId] = $optionId;

        $subDefault = ConfiguratorOption::where('parent_id', $optionId)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->first();

        if ($subDefault) {
            foreach (ConfiguratorOption::where('parent_id', $optionId)->where('is_active', true)->get() as $sub) {
                if ($sub->is_default) {
                    $subDefault = $sub;
                    break;
                }
            }
        }

        $this->subSelections[$groupId] = $subDefault?->id;
    }

    public function selectSubOption(int $groupId, int $subOptionId): void
    {
        $this->subSelections[$groupId] = $subOptionId;
    }

    public function toggleMobileOverview(): void
    {
        $this->showMobileOverview = !$this->showMobileOverview;
    }

    public function togglePricingTable(): void
    {
        $this->showPricingTable = !$this->showPricingTable;
    }

    public function getPricingTableDataProperty(): array
    {
        $data = [];
        foreach ($this->groups as $group) {
            $options = $group->activeOptions->map(fn($opt) => [
                'id' => $opt->id,
                'name' => $opt->name,
                'description' => $opt->description,
                'image' => $opt->image_url,
                'color_code' => $opt->color_code,
                'price_adjustment' => $this->optionPrice($opt),
                'is_default' => $opt->is_default,
                'is_selected' => ($this->selections[$group->id] ?? null) == $opt->id,
            ])->toArray();

            $data[] = [
                'group' => $group,
                'options' => $options,
            ];
        }
        return $data;
    }

    public function getPricingTiersProperty(): array
    {
        return ConfiguratorPricing::listFor($this->productId)->orderBy('min_width')->orderBy('min_depth')->get()->toArray();
    }

    public function submit(): void
    {
        $this->validate();

        try {
            DB::beginTransaction();

            $customer = Customer::findOrCreateWithDedup([
                'email' => $this->email,
                'contact_name' => $this->name,
                'company_name' => $this->company ?: $this->name,
                'phone' => $this->phone,
                'address' => $this->address,
                'city' => $this->city,
                'postal_code' => $this->postalCode,
                'country' => $this->country,
                'language' => $this->language,
            ]);

            $configuratorData = [
                'width' => $this->width,
                'depth' => $this->depth,
                'area' => $this->area,
                'selections' => [],
                'base_price' => $this->basePrice,
                'options_adjustment' => $this->optionsAdjustment,
                'subtotal' => $this->subtotal,
                'vat' => $this->vat,
                'total' => $this->total,
            ];

            $selectionNames = [];
            foreach ($this->groups as $group) {
                $optionId = $this->selections[$group->id] ?? null;
                if ($optionId) {
                    $option = $this->option($optionId);
                    if ($option) {
                        $subOptionId = $this->subSelections[$group->id] ?? null;
                        $subOption = $subOptionId ? $this->option($subOptionId) : null;

                        $totalAdjustment = $this->optionPrice($option);
                        if ($subOption) {
                            $totalAdjustment += $this->optionPrice($subOption);
                        }

                        $configuratorData['selections'][$group->slug] = [
                            'group_name' => $group->name,
                            'group_description' => $group->description,
                            // characteristics of the option, refined by the chosen sub-option
                            'attributes' => collect($option->attributeList())->keyBy('label')
                                ->merge(collect($subOption?->attributeList() ?? [])->keyBy('label'))->values()->all(),
                            'option_id' => $option->id,
                            'option_name' => $option->name,
                            'price_adjustment' => $totalAdjustment,
                            'color_code' => $option->color_code,
                            'technical_specs' => $option->getVisibleTechnicalSpecsAttribute(),
                            'sub_option_id' => $subOption?->id,
                            'sub_option_name' => $subOption?->name,
                            'sub_option_price_adjustment' => $subOption ? $this->optionPrice($subOption) : null,
                            'sub_technical_specs' => $subOption?->getVisibleTechnicalSpecsAttribute() ?? [],
                        ];

                        $selectionNames[] = $subOption
                            ? "{$group->name}: {$option->name} ({$subOption->name})"
                            : "{$group->name}: {$option->name}";
                    }
                }
            }

            $quote = Quote::create([
                'customer_id' => $customer->id,
                'status' => 'pending',
                'configurator_data' => $configuratorData,
                'subtotal' => $this->subtotal,
                'total' => $this->total,
                'notes' => "Veranda Configurator\nDimensions: {$this->width}m × {$this->depth}m ({$this->area} m²)\n" . implode("\n", $selectionNames) . "\nAddress: {$this->address}, {$this->city} {$this->postalCode}\nCountry: {$this->country}\nNotes: {$this->notes}",
                'valid_until' => now()->addDays(30),
            ]);

            // the veranda line, then one line per chosen product with its details
            \App\Support\ConfiguratorQuoteLines::create(
                $quote,
                $configuratorData,
                $this->productId ? (\App\Models\Product::find($this->productId)?->name ?: null) : null,
                $customer->language ?: app()->getLocale(),
                (float) ConfiguratorSetting::getValue('vat_rate', 21),
            );

            DB::commit();

            $this->submittedQuoteId = $quote->id;

            $this->accountHasUser = User::where('email', $this->email)->exists();

            // Returning / logged-in customer already has an account: skip the email/password step.
            $this->showAccountStep = !(Auth::check() || session('customer_id'));

            if (\App\Support\EmailTemplates::isActive('quote_received')) {
                Mail::to($this->email)->locale($customer->language)->send(new QuoteConfirmationMail($quote));
            }

            \App\Models\CustomerEvent::record('quote_requested', $customer, ['ref' => $quote->quote_number, 'total' => \App\Support\EmailTemplates::money($quote->total)], \App\Support\EmailTemplates::adminUrl(\App\Filament\Resources\QuoteResource::class, $quote));

        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', __('frontend.quote_builder.error_flash'));
        }
    }

    public function accountLogin(): void
    {
        $this->validate($this->accountRules());

        if (Auth::attempt(['email' => $this->email, 'password' => $this->accountPassword])) {
            $customer = $this->resolveAccountCustomer();
            if ($customer) session(['customer_id' => $customer->id]);
            $this->redirect('/customer/dashboard', navigate: false);
            return;
        }

        $this->addError('accountPassword', __('frontend.quote_account.invalid_password'));
    }

    protected function resolveAccountCustomer(): ?Customer
    {
        $customer = Customer::where('email', $this->email)->first();

        if ($this->submittedQuoteId) {
            $quote = Quote::with('customer')->find($this->submittedQuoteId);
            $original = $quote?->customer;

            if ($customer && $original && $customer->id !== $original->id) {
                // Email maps to a different existing customer — re-link the quote.
                $quote->customer_id = $customer->id;
                $quote->save();
            } elseif (!$customer && $original) {
                // No customer for the (edited) email yet — reuse and update the original.
                $original->email = $this->email;
                $original->save();
                $customer = $original;
            }
        }

        return $customer;
    }

    public function accountRegister(): void
    {
        $this->validate($this->accountRules());

        if (User::where('email', $this->email)->exists()) {
            $this->addError('accountPassword', __('frontend.quote_account.email_taken'));
            return;
        }

        try {
            DB::beginTransaction();

            $user = User::create([
                'name' => $this->name,
                'email' => $this->email,
                'password' => bcrypt($this->accountPassword),
            ]);
            $user->assignRole('customer');

            $customer = $this->resolveAccountCustomer();

            DB::commit();

            if ($customer) session(['customer_id' => $customer->id]);
            Auth::login($user);
            \App\Models\CustomerEvent::record('registered', $customer);

            $this->redirect('/customer/dashboard', navigate: false);

        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', __('frontend.quote_account.register_error'));
        }
    }

    public function goToDashboard(): void
    {
        $this->redirect('/customer/dashboard', navigate: false);
    }

    public function render()
    {
        if ($this->showAccountStep) {
            return view('livewire.quote-account', [
                'quote' => Quote::with('customer')->find($this->submittedQuoteId),
            ]);
        }

        if ($this->submittedQuoteId) {
            $quote = Quote::with('customer')->find($this->submittedQuoteId);
            return view('livewire.quote-success', ['quote' => $quote]);
        }

        return view('livewire.quote-builder');
    }
}
