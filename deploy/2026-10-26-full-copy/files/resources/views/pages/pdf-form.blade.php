<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $pdfType['name'] }} - AZ Aluminium</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    <style>
        body { font-family: 'Figtree', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <div class="max-w-4xl mx-auto py-8 px-4">
        <div class="bg-white rounded-xl shadow-sm ring-1 ring-gray-950/5 p-6 md:p-8">
            <div class="flex items-center gap-3 mb-6">
                <a href="/" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                </a>
                <div>
                    <h1 class="text-xl font-semibold text-gray-900">{{ $pdfType['name'] }}</h1>
                    <p class="text-sm text-gray-500">{{ $pdfType['description'] }}</p>
                </div>
            </div>

            @if(session('success'))
                <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-lg text-green-700 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('warning'))
                <div class="mb-4 p-4 bg-yellow-50 border border-yellow-200 rounded-lg text-yellow-700 text-sm">
                    {{ session('warning') }}
                </div>
            @endif

            <div class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                <p class="text-sm text-blue-700">
                    <strong>PDF Reference:</strong> <a href="{{ $pdfType['file_url'] ?? asset('pdfs/' . $pdfType['file']) }}" target="_blank" class="underline hover:no-underline">{{ $pdfType['file'] }}</a>
                </p>
            </div>

            @if($existingSubmission)
                <div class="mb-6 p-4 bg-gray-50 border border-gray-200 rounded-lg">
                    <p class="text-sm text-gray-600 mb-2"><strong>Last submission:</strong> {{ $existingSubmission->created_at->format('M d, Y H:i') }}</p>
                    <details>
                        <summary class="text-sm text-blue-600 cursor-pointer hover:underline">View previous data</summary>
                        <pre class="mt-2 text-xs bg-white p-3 rounded border overflow-auto max-h-48">{{ json_encode($existingSubmission->form_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                    </details>
                </div>
            @endif

            <form action="{{ route('pdf-form.submit', $type) }}" method="POST" id="pdfForm">
                @csrf
                <div id="formFields" class="space-y-4">
                    <p class="text-gray-500 text-sm">{{ __('frontend.static.pages_pdf_form.loading_form_fields') }}</p>
                </div>

                <div class="mt-6 flex items-center gap-3 pt-4 border-t border-gray-100">
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-[#1b405e] text-white text-sm font-medium rounded-lg hover:bg-[#15334a] transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        {{ __('frontend.static.pages_pdf_form.submit_form') }}
                    </button>
                    <a href="/" class="inline-flex items-center px-4 py-2 bg-white text-gray-700 text-sm font-medium rounded-lg ring-1 ring-gray-950/10 hover:bg-gray-50 transition-colors">
                        {{ __('frontend.static.pages_pdf_form.cancel') }}
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        const PDF_TYPE = '{{ $type }}';
        const EXISTING_DATA = @json($existingSubmission?->form_data);

        const formConfigs = {
            bestelformulier: [
                { section: 'Customer Details', fields: [
                    { name: 'naam', label: 'Naam', type: 'text', required: true },
                    { name: 'telefoon', label: 'Telefoonnummer', type: 'text', required: true },
                    { name: 'email', label: 'E-mail', type: 'email', required: true },
                    { name: 'adres', label: 'Adres & Postcode', type: 'text', required: true },
                ]},
                { section: 'Dimensions', fields: [
                    { name: 'breedte', label: 'Breedte', type: 'text', required: true },
                    { name: 'diepte', label: 'Diepte', type: 'text', required: true },
                    { name: 'inclusief_paal', label: 'Inclusief paal', type: 'checkbox' },
                    { name: 'standaard', label: 'Standaard', type: 'checkbox' },
                    { name: 'muurplaat', label: 'Muurplaat hoogte', type: 'text' },
                    { name: 'doorloophoogte', label: 'Doorloophoogte', type: 'text' },
                ]},
                { section: 'Roof', fields: [
                    { name: 'dak_type', label: 'Dak type', type: 'select', options: ['Polycarbonaat', 'Glas'], required: true },
                    { name: 'dak_uitvoering', label: 'Uitvoering', type: 'select', options: ['Helder', 'Opaal', 'Getint'] },
                ]},
                { section: 'Profile & Extras', fields: [
                    { name: 'profiel_kleur', label: 'Profiel Kleur', type: 'select', options: ['Antraciet RAL 7016', 'Creme RAL 9001', 'Zwart RAL 9005'], required: true },
                    { name: 'leds_kleur', label: 'Leds Kleur', type: 'select', options: ['Koud', 'Warm'] },
                    { name: 'extras', label: "Extra's", type: 'textarea' },
                ]},
            ],
            plisseegordijn: [
                { section: 'Dimensions & Opening', fields: [
                    { name: 'breedte', label: 'Breedte', type: 'text', required: true },
                    { name: 'lengte', label: 'Lengte', type: 'text', required: true },
                    { name: 'openingsrichting', label: 'Openingsrichting', type: 'select', options: ['Horizontaal', 'Verticaal'], required: true },
                ]},
                { section: 'Profile', fields: [
                    { name: 'profiel_kleur', label: 'Kleur van het Profiel', type: 'select', options: ['Antraciet RAL 7016', 'Creme RAL 9001', 'Zwart RAL 9005'], required: true },
                    { name: 'profiel_breedte', label: 'Profiel breedte', type: 'select', options: ['Normaal', 'Smal'], required: true },
                ]},
                { section: 'Curtain', fields: [
                    { name: 'gordijn_kleur', label: 'Kleur van het gordijn', type: 'textarea', required: true },
                    { name: 'verduistering', label: 'Verduistering', type: 'select', options: ['Hoge drempel', 'Lage drempel'] },
                ]},
                { section: 'Extra', fields: [
                    { name: 'extras', label: "Extra's", type: 'textarea' },
                ]},
            ],
            plissehor: [
                { section: 'Dimensions', fields: [
                    { name: 'breedte', label: 'Breedte', type: 'text', required: true },
                    { name: 'lengte', label: 'Lengte', type: 'text', required: true },
                ]},
                { section: 'Type & Quality', fields: [
                    { name: 'kwaliteit', label: 'Kwaliteit', type: 'select', options: ['Standaard', 'Kedi'], required: true },
                    { name: 'type', label: 'Type', type: 'select', options: ['Enkel', 'Dubbel'], required: true },
                    { name: 'openingsrichting', label: 'Openingsrichting', type: 'select', options: ['Horizontaal', 'Verticaal'], required: true },
                ]},
                { section: 'Profile & Threshold', fields: [
                    { name: 'profiel_kleur', label: 'Kleur van het Profiel', type: 'select', options: ['Antraciet RAL 7016', 'Creme RAL 9001', 'Zwart RAL 9005'], required: true },
                    { name: 'drempeltype', label: 'Drempeltype', type: 'select', options: ['Met drempel', 'Zonder drempel'], required: true },
                    { name: 'drempel_kleur', label: 'Kleur van de Drempel', type: 'select', options: ['Creme RAL 9001', 'Zwart RAL 9005'] },
                    { name: 'profiel_breedte', label: 'Profiel breedte', type: 'select', options: ['Normaal', 'Smal'], required: true },
                ]},
                { section: 'Extra', fields: [
                    { name: 'extras', label: "Extra's", type: 'textarea' },
                ]},
            ],
            pvc: [
                { section: 'Position & Dimensions', fields: [
                    { name: 'poz', label: 'Poz', type: 'text', required: true },
                    { name: 'genislik', label: 'Genislik', type: 'text', required: true },
                    { name: 'yukseklik', label: 'Yukseklik', type: 'text', required: true },
                    { name: 'adet', label: 'Adet', type: 'text', required: true },
                ]},
                { section: 'Series & View', fields: [
                    { name: 'seri', label: 'Seri', type: 'select', options: ['70lik seri', 'Surme seri zenia', 'elegance', 'Klasik surme'], required: true },
                    { name: 'bakis', label: 'Bakis', type: 'select', options: ['icten'], required: true },
                    { name: 'acilma_sekli', label: 'Acilma Sekli', type: 'select', options: ['ice acilim', 'disa acilim'], required: true },
                ]},
                { section: 'Colors', fields: [
                    { name: 'renk_ic', label: 'Renk (ic)', type: 'select', options: ['Beyaz', 'Antrasit RAL7016', 'Altinmese'], required: true },
                    { name: 'renk_dis', label: 'Renk (dis)', type: 'select', options: ['Beyaz', 'Antrasit RAL7016', 'Altinmese'], required: true },
                ]},
                { section: 'Glass', fields: [
                    { name: 'cam_katmani', label: 'Cam katmani', type: 'select', options: ['Ikili', 'Uclu'], required: true },
                    { name: 'cam_turu', label: 'Cam turu', type: 'select', options: ['Klasik Argonlu isi cam', 'Temperli Argonlu isi cam'], required: true },
                ]},
                { section: 'Notes', fields: [
                    { name: 'notlar', label: 'Notlar / Ekstra istekler', type: 'textarea' },
                ]},
            ],
            'zip-perde': [
                { section: 'Type & Dimensions', fields: [
                    { name: 'perde_turu', label: 'Perde turu', type: 'select', options: ['Tavan perdes', 'Yan perde'], required: true },
                    { name: 'genislik', label: 'Genislik', type: 'text', required: true },
                    { name: 'yukseklik', label: 'Yukseklik / derinlik', type: 'text', required: true },
                    { name: 'adet', label: 'Adet', type: 'text', required: true },
                ]},
                { section: 'Aluminum & Fabric', fields: [
                    { name: 'aluminyum_rengi', label: 'Aluminyum rengi', type: 'select', options: ['Antrasit', 'Krem', 'Siyah'], required: true },
                    { name: 'kumas_turu', label: 'Kumas turu', type: 'select', options: ['Copaco', 'Serge Ferrari'], required: true },
                    { name: 'kumas_rengi', label: 'Kumas rengi', type: 'text', required: true },
                ]},
                { section: 'Motor', fields: [
                    { name: 'motor_tipi', label: 'Motor tipi', type: 'text', required: true },
                    { name: 'motor_yonu', label: 'Motor yonu', type: 'select', options: ['Sag', 'Sol'], required: true },
                ]},
                { section: 'Notes', fields: [
                    { name: 'notlar', label: 'Notlar / Ekstra istekler', type: 'textarea' },
                ]},
            ],
        };

        function renderForm() {
            const config = formConfigs[PDF_TYPE];
            if (!config) return;

            const container = document.getElementById('formFields');
            container.innerHTML = '';

            config.forEach(group => {
                const section = document.createElement('div');
                section.className = 'border border-gray-200 rounded-lg p-4';
                section.innerHTML = `<h3 class="text-sm font-semibold text-gray-700 mb-3">${group.section}</h3>`;

                const grid = document.createElement('div');
                grid.className = 'grid grid-cols-1 md:grid-cols-2 gap-4';

                group.fields.forEach(field => {
                    const wrapper = document.createElement('div');
                    const value = EXISTING_DATA?.[field.name] || '';

                    if (field.type === 'textarea') {
                        wrapper.innerHTML = `
                            <label class="block text-sm font-medium text-gray-700 mb-1">${field.label} ${field.required ? '<span class="text-red-500">*</span>' : ''}</label>
                            <textarea name="form_data[${field.name}]" rows="3" ${field.required ? 'required' : ''} class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-[#1b405e] focus:ring-1 focus:ring-[#1b405e] outline-none">${value}</textarea>
                        `;
                    } else if (field.type === 'checkbox') {
                        wrapper.innerHTML = `
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="form_data[${field.name}]" value="1" ${value ? 'checked' : ''} class="w-4 h-4 rounded border-gray-300 text-[#1b405e] focus:ring-[#1b405e]">
                                <span class="text-sm text-gray-700">${field.label}</span>
                            </label>
                        `;
                    } else if (field.type === 'select') {
                        const optionsHtml = field.options.map(opt => `<option value="${opt}" ${value === opt ? 'selected' : ''}>${opt}</option>`).join('');
                        wrapper.innerHTML = `
                            <label class="block text-sm font-medium text-gray-700 mb-1">${field.label} ${field.required ? '<span class="text-red-500">*</span>' : ''}</label>
                            <select name="form_data[${field.name}]" ${field.required ? 'required' : ''} class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-[#1b405e] focus:ring-1 focus:ring-[#1b405e] outline-none">
                                <option value="">Select...</option>
                                ${optionsHtml}
                            </select>
                        `;
                    } else {
                        wrapper.innerHTML = `
                            <label class="block text-sm font-medium text-gray-700 mb-1">${field.label} ${field.required ? '<span class="text-red-500">*</span>' : ''}</label>
                            <input type="${field.type}" name="form_data[${field.name}]" value="${value}" ${field.required ? 'required' : ''} class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-[#1b405e] focus:ring-1 focus:ring-[#1b405e] outline-none">
                        `;
                    }

                    grid.appendChild(wrapper);
                });

                section.appendChild(grid);
                container.appendChild(section);
            });
        }

        document.addEventListener('DOMContentLoaded', renderForm);
    </script>
</body>
</html>
