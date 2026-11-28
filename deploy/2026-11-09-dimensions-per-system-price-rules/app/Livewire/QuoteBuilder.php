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
    public float $height = 2.5;
    public float $minHeight = 1;
    public float $maxHeight = 4;
    public float $heightStep = 0.1;

    /** Dimensions this system asks for (width / depth / height), set per system in the admin. */
    public array $dimensions = ['width', 'depth'];

    /** 1 = the size step; 2 when the system asks for no dimensions at all. */
    public int $firstStep = 1;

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

    /** Whether the customer sees prices while configuring (set per system in the admin). */
    public bool $showPrices = true;

    /** Options already loaded in this request (avoids one query per group on every render). */
    protected array $optionCache = [];

    protected function rules(): array
    {
        return [
            'width' => $this->usesDimension('width') ? 'required|numeric|min:' . $this->minWidth . '|max:' . $this->maxWidth : 'nullable',
            'depth' => $this->usesDimension('depth') ? 'required|numeric|min:' . $this->minDepth . '|max:' . $this->maxDepth : 'nullable',
            'height' => $this->usesDimension('height') ? 'required|numeric|min:' . $this->minHeight . '|max:' . $this->maxHeight : 'nullable',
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
            $system = \App\Models\Product::where('slug', $slug)->where('is_active', true)->first(['id', 'show_quote_prices', 'dimensions']);
            $this->productId = $system?->id;
            $this->showPrices = $system?->show_quote_prices ?? true;
        }

        $this->groups = ConfiguratorGroup::where('is_active', true)
            ->visibleToCustomer()
            ->forProduct($this->productId)
            ->with(['activeOptions' => fn($q) => $q->orderBy('sort_order')->with('activeSubOptions')])
            ->orderBy('step_number')
            ->get();

        // the size: only the dimensions this system uses, with its own ranges
        $config = \App\Support\Dimensions::config($system ?? null);
        $this->dimensions = $config['enabled'];
        foreach (\App\Support\Dimensions::KEYS as $key) {
            $c = $config[$key];
            $this->{'min' . ucfirst($key)} = $c['min'];
            $this->{'max' . ucfirst($key)} = $c['max'];
            $this->{$key . 'Step'} = $c['step'];
            // size chosen in the quick estimate on a product page
            $value = is_numeric(request($key)) ? (float) request($key) : $c['default'];
            $this->{$key} = min(max($value, $c['min']), $c['max']);
        }

        $this->totalSteps = $this->stepGroups()->count() + 3;
        $this->firstStep = $this->dimensions ? 1 : 2;
        $this->currentStep = $this->firstStep;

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

    public function usesDimension(string $key): bool
    {
        return in_array($key, $this->dimensions, true);
    }

    /** Value of a dimension, null when this system does not use it. */
    public function dim(string $key): ?float
    {
        return $this->usesDimension($key) ? (float) $this->{$key} : null;
    }

    public function getAreaProperty(): float
    {
        return round(\App\Support\Dimensions::area($this->dim('width'), $this->dim('depth'), $this->dim('height')), 2);
    }

    /** "4 m × 3 m" of the dimensions used. */
    public function getSizeLabelProperty(): string
    {
        return \App\Support\Dimensions::label($this->dim('width'), $this->dim('depth'), $this->dim('height'));
    }

    /** The area means something only with two or more dimensions. */
    public function getShowAreaProperty(): bool
    {
        return count($this->dimensions) >= 2;
    }

    public function getPricingProperty(): ?ConfiguratorPricing
    {
        return ConfiguratorPricing::getPriceForDimensions($this->dim('width'), $this->dim('depth'), $this->productId, $this->dim('height'));
    }

    /** System price for the chosen size: base price + price per unit of the price list row. */
    public function getBasePriceProperty(): float
    {
        return $this->pricing?->priceFor($this->dim('width'), $this->dim('depth'), $this->dim('height')) ?? 0.0;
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
        if (! $option) {
            return 0.0;
        }
        $price = ConfiguratorPricing::optionPrice($option, $this->dim('width'), $this->dim('depth'), $this->basePrice, $this->dim('height'));
        // price rules of its quote product: + x % when a choice of an earlier step is selected
        $percent = $this->ruleMarkup((int) $option->group_id);

        return $percent ? round($price * (1 + $percent / 100), 2) : $price;
    }

    /** Total markup (%) of a quote product from its price rules and the choices made so far. */
    public function ruleMarkup(int $groupId): float
    {
        $group = $this->groups->firstWhere('id', $groupId);
        $rules = (array) ($group?->price_rules ?? []);
        if (! $rules) {
            return 0.0;
        }
        $chosen = array_map('intval', array_filter(array_merge(array_values($this->selections), array_values($this->subSelections))));
        $percent = 0.0;
        foreach ($rules as $rule) {
            if (in_array((int) ($rule['option_id'] ?? 0), $chosen, true)) {
                $percent += (float) ($rule['percent'] ?? 0);
            }
        }

        return $percent;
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
            'value' => $this->sizeLabel,
            'area' => $this->showArea ? "{$this->area} m²" : null,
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
        if ($this->currentStep > $this->firstStep) {
            $this->currentStep--;
        }
    }

    public function goToStep(int $step): void
    {
        if ($step >= $this->firstStep && $step <= $this->totalSteps) {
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
        if (! $this->showPrices) {
            $this->showPricingTable = false;

            return;
        }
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
                'width' => $this->dim('width'),
                'depth' => $this->dim('depth'),
                'height' => $this->dim('height'),
                'dimensions' => $this->dimensions,
                'area' => $this->showArea ? $this->area : null,
                'selections' => [],
                'base_price' => $this->basePrice,
                'options_adjustment' => $this->optionsAdjustment,
                'subtotal' => $this->subtotal,
                'vat' => $this->vat,
                'total' => $this->total,
                // the system hides prices from the customer: the confirmation page and e-mail do too
                'show_prices' => $this->showPrices,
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
                'notes' => "Veranda Configurator\nDimensions: {$this->sizeLabel}" . ($this->showArea ? " ({$this->area} m²)" : '') . "\n" . implode("\n", $selectionNames) . "\nAddress: {$this->address}, {$this->city} {$this->postalCode}\nCountry: {$this->country}\nNotes: {$this->notes}",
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

            // the team's bell notification first: a failing e-mail below must not swallow it
            \App\Models\CustomerEvent::record('quote_requested', $customer, ['ref' => $quote->quote_number, 'total' => \App\Support\EmailTemplates::money($quote->total)], \App\Support\EmailTemplates::adminUrl(\App\Filament\Resources\QuoteResource::class, $quote));

            if (\App\Support\EmailTemplates::isActive('quote_received')) {
                try {
                    Mail::to($this->email)->locale($customer->language)->send(new QuoteConfirmationMail($quote));
                } catch (\Throwable $mailError) {
                    // the quote is saved: log the mail problem instead of showing the customer an error
                    \Log::warning('Quote confirmation mail failed for ' . $quote->quote_number . ': ' . $mailError->getMessage());
                }
            }

        } catch (\Exception $e) {
            \Log::error('Quote request failed: ' . $e->getMessage());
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
