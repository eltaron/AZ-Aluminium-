@include('pdf.partials.selections', [
    'selections' => \App\Support\ConfiguratorData::normalizeSelections($configuratorData['selections'] ?? []),
    'heading' => $heading ?? 'Configuration',
])
