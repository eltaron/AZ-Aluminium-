<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Project Lifecycle Stages
    |--------------------------------------------------------------------------
    |
    | The ordered lifecycle a project follows from quote request to execution
    | completion. Every new project gets these stages seeded automatically.
    |
    */

    'stages' => [
        [
            'key' => 'quote_requested',
            'color' => 'gray',
            'label' => [
                'en' => 'Quote Requested',
                'ar' => 'طلب عرض السعر',
                'nl' => 'Offerte Aangevraagd',
                'de' => 'Angebot Angefragt',
                'fr' => 'Demande de Devis',
                'tr' => 'Teklif Talebi',
            ],
        ],
        [
            'key' => 'quote_sent',
            'color' => 'info',
            'label' => [
                'en' => 'Quote Sent',
                'ar' => 'إرسال العرض',
                'nl' => 'Offerte Verzonden',
                'de' => 'Angebot Gesendet',
                'fr' => 'Devis Envoyé',
                'tr' => 'Teklif Gönderildi',
            ],
        ],
        [
            'key' => 'quote_accepted',
            'color' => 'success',
            'label' => [
                'en' => 'Quote Accepted',
                'ar' => 'قبول العرض',
                'nl' => 'Offerte Geaccepteerd',
                'de' => 'Angebot Akzeptiert',
                'fr' => 'Devis Accepté',
                'tr' => 'Teklif Kabul Edildi',
            ],
        ],
        [
            'key' => 'order_placed',
            'color' => 'success',
            'label' => [
                'en' => 'Order Placed',
                'ar' => 'التعاقد / الطلب',
                'nl' => 'Order Geplaatst',
                'de' => 'Auftrag Erteilt',
                'fr' => 'Commande Passée',
                'tr' => 'Sipariş Verildi',
            ],
        ],
        [
            'key' => 'site_survey',
            'color' => 'info',
            'label' => [
                'en' => 'Site Survey',
                'ar' => 'معاينة الموقع',
                'nl' => 'Locatie Opmeting',
                'de' => 'Standortbesichtigung',
                'fr' => 'Visite du Site',
                'tr' => 'Saha Ziyareti',
            ],
        ],
        [
            'key' => 'measurement',
            'color' => 'info',
            'label' => [
                'en' => 'Measurement',
                'ar' => 'القياس',
                'nl' => 'Opmeting',
                'de' => 'Ausmessung',
                'fr' => 'Prise de Mesures',
                'tr' => 'Ölçü Alma',
            ],
        ],
        [
            'key' => 'material_procurement',
            'color' => 'warning',
            'label' => [
                'en' => 'Material Procurement',
                'ar' => 'توريد المواد',
                'nl' => 'Materialinkoop',
                'de' => 'Materialbeschaffung',
                'fr' => 'Approvisionnement Matériaux',
                'tr' => 'Malzeme Tedariki',
            ],
        ],
        [
            'key' => 'manufacturing',
            'color' => 'warning',
            'label' => [
                'en' => 'Manufacturing',
                'ar' => 'التصنيع',
                'nl' => 'Productie',
                'de' => 'Fertigung',
                'fr' => 'Fabrication',
                'tr' => 'Üretim',
            ],
        ],
        [
            'key' => 'quality_inspection',
            'color' => 'info',
            'label' => [
                'en' => 'Quality Inspection',
                'ar' => 'الفحص / الجودة',
                'nl' => 'Kwaliteitscontrole',
                'de' => 'Qualitätskontrolle',
                'fr' => 'Contrôle Qualité',
                'tr' => 'Kalite Kontrolü',
            ],
        ],
        [
            'key' => 'installation',
            'color' => 'warning',
            'label' => [
                'en' => 'Installation',
                'ar' => 'التركيب',
                'nl' => 'Installatie',
                'de' => 'Montage',
                'fr' => 'Installation',
                'tr' => 'Montaj',
            ],
        ],
        [
            'key' => 'handover',
            'color' => 'success',
            'label' => [
                'en' => 'Handover',
                'ar' => 'التسليم / الاستلام',
                'nl' => 'Oplevering',
                'de' => 'Übergabe',
                'fr' => 'Remise des Clés',
                'tr' => 'Teslim',
            ],
        ],
        [
            'key' => 'warranty',
            'color' => 'info',
            'label' => [
                'en' => 'Warranty Period',
                'ar' => 'الضمان',
                'nl' => 'Garantieperiode',
                'de' => 'Garantiezeit',
                'fr' => 'Période de Garantie',
                'tr' => 'Garanti Süresi',
            ],
        ],
        [
            'key' => 'completed',
            'color' => 'success',
            'label' => [
                'en' => 'Execution Completed',
                'ar' => 'اكتمال التنفيذ',
                'nl' => 'Uitvoering Voltooid',
                'de' => 'Ausführung Abgeschlossen',
                'fr' => 'Exécution Terminée',
                'tr' => 'Uygulama Tamamlandı',
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Stage Statuses
    |--------------------------------------------------------------------------
    */

    'statuses' => [
        'pending',
        'in_progress',
        'completed',
        'skipped',
    ],
];
