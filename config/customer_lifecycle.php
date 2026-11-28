<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Customer lifecycle stages (Kanban board columns)
    |--------------------------------------------------------------------------
    | Keys must match the values stored in customers.lifecycle_stage.
    | Colors are hex swatches used for the column header dots.
    */

    'stages' => [
        'lead' => [
            'label' => [
                'en' => 'New Lead',
                'ar' => 'عميل جديد',
                'nl' => 'Nieuwe lead',
                'de' => 'Neuer Lead',
                'fr' => 'Nouveau prospect',
                'tr' => 'Yeni Müşteri Adayı',
            ],
            'color' => '#9ca3af',
        ],
        'contacted' => [
            'label' => [
                'en' => 'In Contact',
                'ar' => 'قيد التواصل',
                'nl' => 'In contact',
                'de' => 'In Kontakt',
                'fr' => 'En contact',
                'tr' => 'İletişimde',
            ],
            'color' => '#60a5fa',
        ],
        'qualified' => [
            'label' => [
                'en' => 'Qualified',
                'ar' => 'مؤهل',
                'nl' => 'Gekwalificeerd',
                'de' => 'Qualifiziert',
                'fr' => 'Qualifié',
                'tr' => 'Nitelikli',
            ],
            'color' => '#8b5cf6',
        ],
        'quoted' => [
            'label' => [
                'en' => 'Quoted',
                'ar' => 'عرض سعر',
                'nl' => 'Offerte uitgebracht',
                'de' => 'Angebot',
                'fr' => 'Devis envoyé',
                'tr' => 'Teklif Verildi',
            ],
            'color' => '#f59e0b',
        ],
        'negotiating' => [
            'label' => [
                'en' => 'Negotiating',
                'ar' => 'تفاوض',
                'nl' => 'Onderhandelen',
                'de' => 'Verhandlung',
                'fr' => 'Négociation',
                'tr' => 'Pazarlık',
            ],
            'color' => '#f97316',
        ],
        'won' => [
            'label' => [
                'en' => 'Won',
                'ar' => 'صفقة مغلقة',
                'nl' => 'Gewonnen',
                'de' => 'Gewonnen',
                'fr' => 'Gagné',
                'tr' => 'Kazanıldı',
            ],
            'color' => '#10b981',
        ],
        'lost' => [
            'label' => [
                'en' => 'Lost',
                'ar' => 'خاسر',
                'nl' => 'Verloren',
                'de' => 'Verloren',
                'fr' => 'Perdu',
                'tr' => 'Kaybedildi',
            ],
            'color' => '#ef4444',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Customer priorities (card status tags)
    |--------------------------------------------------------------------------
    | Stored in customers.priority.
    */

    'priorities' => [
        'high' => [
            'label' => [
                'en' => 'High priority',
                'ar' => 'أولوية عالية',
                'nl' => 'Hoge prioriteit',
                'de' => 'Hohe Priorität',
                'fr' => 'Priorité haute',
                'tr' => 'Yüksek öncelik',
            ],
            'color' => '#2563eb',
        ],
        'medium' => [
            'label' => [
                'en' => 'Medium priority',
                'ar' => 'أولوية متوسطة',
                'nl' => 'Gemiddelde prioriteit',
                'de' => 'Mittlere Priorität',
                'fr' => 'Priorité moyenne',
                'tr' => 'Orta öncelik',
            ],
            'color' => '#f59e0b',
        ],
        'low' => [
            'label' => [
                'en' => 'Low priority',
                'ar' => 'أولوية منخفضة',
                'nl' => 'Lage prioriteit',
                'de' => 'Niedrige Priorität',
                'fr' => 'Priorité basse',
                'tr' => 'Düşük öncelik',
            ],
            'color' => '#6b7280',
        ],
    ],
];
