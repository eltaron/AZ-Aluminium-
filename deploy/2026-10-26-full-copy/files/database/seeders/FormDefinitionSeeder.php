<?php

namespace Database\Seeders;

use App\Models\FormDefinition;
use App\Models\FormField;
use Illuminate\Database\Seeder;

class FormDefinitionSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedBestelformulier();
        $this->seedPlisseegordijn();
        $this->seedPlissehor();
        $this->seedPvc();
        $this->seedZipPerde();
    }

    private function seedBestelformulier(): void
    {
        $def = $this->definition('bestelformulier', 'Overkapping Bestelformulier', 'Bestelformulier.html',
            'Canopy order form with customer details, dimensions, roof, profile color, LED, sides configuration.', 1);

        $this->fields($def, [
            $this->f('klantgegevens', 'section', 'frontend.pdf_forms.bestelformulier.section_klantgegevens', ['children' => [
                $this->f('datum', 'date', 'frontend.pdf_forms.bestelformulier.field_datum', ['sort_order' => 1]),
                $this->f('naam', 'text', 'frontend.pdf_forms.bestelformulier.field_naam', ['sort_order' => 2]),
                $this->f('telefoon', 'text', 'frontend.pdf_forms.bestelformulier.field_telefoon', ['sort_order' => 3]),
                $this->f('email', 'text', 'frontend.pdf_forms.bestelformulier.field_email', ['sort_order' => 4]),
                $this->f('adres', 'text', 'frontend.pdf_forms.bestelformulier.field_adres', ['sort_order' => 5]),
            ]]),
            $this->f('breedte', 'number', 'frontend.pdf_forms.bestelformulier.field_1_breedte', [
                'unit' => 'cm',
                'attributes' => ['min' => 0, 'step' => 1],
                'sort_order' => 2,
            ]),
            $this->f('diepte', 'number', 'frontend.pdf_forms.bestelformulier.field_2_diepte', [
                'unit' => 'cm',
                'attributes' => ['min' => 0, 'step' => 1],
                'sort_order' => 3,
                'children' => [
                    $this->f('inclusief_paal', 'radio', 'frontend.pdf_forms.bestelformulier.opt_inclusief_paal', [
                        'options' => [$this->o('Ja'), $this->o('Nee')],
                        'depends_on' => ['key' => 'diepte', 'value' => '*'],
                        'sort_order' => 1,
                    ]),
                    $this->f('standaard', 'radio', 'frontend.pdf_forms.bestelformulier.opt_standaard', [
                        'options' => [$this->o('Ja'), $this->o('Nee')],
                        'depends_on' => ['key' => 'diepte', 'value' => '*'],
                        'sort_order' => 2,
                    ]),
                ],
            ]),
            $this->f('hoogte', 'section', 'frontend.pdf_forms.bestelformulier.field_3_hoogte', [
                'sort_order' => 4,
                'children' => [
                    $this->f('muurplaat', 'number', 'frontend.pdf_forms.bestelformulier.subfield_muurplaat', [
                        'unit' => 'cm',
                        'attributes' => ['min' => 0, 'step' => 1],
                        'sort_order' => 1,
                    ]),
                    $this->f('doorloophoogte', 'number', 'frontend.pdf_forms.bestelformulier.subfield_doorloophoogte', [
                        'unit' => 'cm',
                        'attributes' => ['min' => 0, 'step' => 1],
                        'sort_order' => 2,
                    ]),
                ],
            ]),
            $this->f('dak', 'radio', 'frontend.pdf_forms.bestelformulier.field_4_dak', [
                'options' => [
                    $this->o('Polycarbonaat', 'frontend.pdf_forms.bestelformulier.opt_polycarbonaat'),
                    $this->o('Glas', 'frontend.pdf_forms.bestelformulier.opt_glas'),
                ],
                'sort_order' => 5,
                'children' => [
                    $this->f('dak_poly', 'radio', null, [
                        'labels' => ['en' => 'Polycarbonate colour', 'nl' => 'Polycarbonaat kleur', 'de' => 'Polycarbonat-Farbe', 'fr' => 'Couleur du polycarbonate', 'tr' => 'Polikarbonat rengi', 'ar' => 'لون البولي كربونات'],
                        'options' => [
                            $this->o('Helder', 'frontend.pdf_forms.bestelformulier.opt_helder'),
                            $this->o('Opaal', 'frontend.pdf_forms.bestelformulier.opt_opaal'),
                            $this->o('Antraciet', null, ['labels' => ['en' => 'Anthracite', 'nl' => 'Antraciet', 'de' => 'Anthrazit', 'fr' => 'Anthracite', 'tr' => 'Antrasit', 'ar' => 'أنثراسيت']]),
                            $this->o('Anders', null, ['labels' => ['en' => 'Other', 'nl' => 'Anders', 'de' => 'Anders', 'fr' => 'Autre', 'tr' => 'Diğer', 'ar' => 'آخر']]),
                        ],
                        'depends_on' => ['key' => 'dak', 'value' => 'Polycarbonaat'],
                        'sort_order' => 1,
                    ]),
                    $this->f('dak_glas', 'radio', null, [
                        'labels' => ['en' => 'Glass colour', 'nl' => 'Glas kleur', 'de' => 'Glasfarbe', 'fr' => 'Couleur du verre', 'tr' => 'Cam rengi', 'ar' => 'لون الزجاج'],
                        'options' => [
                            $this->o('Helder', 'frontend.pdf_forms.bestelformulier.opt_helder'),
                            $this->o('Opaal', 'frontend.pdf_forms.bestelformulier.opt_opaal'),
                            $this->o('Rookzwart', null, ['labels' => ['en' => 'Black smoked', 'nl' => 'Rookzwart', 'de' => 'Schwarzrauch', 'fr' => 'Fumé noir', 'tr' => 'Siyah füme', 'ar' => 'أسود مدخن']]),
                            $this->o('Anders', null, ['labels' => ['en' => 'Other', 'nl' => 'Anders', 'de' => 'Anders', 'fr' => 'Autre', 'tr' => 'Diğer', 'ar' => 'آخر']]),
                        ],
                        'depends_on' => ['key' => 'dak', 'value' => 'Glas'],
                        'sort_order' => 2,
                    ]),
                ],
            ]),
            $this->f('voorkant', 'radio', null, [
                'labels' => ['en' => 'Front appearance', 'nl' => 'Voorkant', 'de' => 'Vorderseite', 'fr' => 'Face avant', 'tr' => 'Ön görünüm', 'ar' => 'الواجهة الأمامية'],
                'options' => [
                    $this->o('Modern Strak', null, ['labels' => ['en' => 'Modern sleek', 'nl' => 'Modern Strak', 'de' => 'Modern schlicht', 'fr' => 'Moderne épurée', 'tr' => 'Modern şık', 'ar' => 'عصري أنيق']]),
                    $this->o('Klassiek', null, ['labels' => ['en' => 'Classic', 'nl' => 'Klassiek', 'de' => 'Klassisch', 'fr' => 'Classique', 'tr' => 'Klasik', 'ar' => 'كلاسيكي']]),
                    $this->o('Glazen schuifwanden', 'frontend.pdf_forms.bestelformulier.opt_glazen_schuifwanden'),
                    $this->o('Schuifpui', 'frontend.pdf_forms.bestelformulier.opt_schuifpui'),
                ],
                'sort_order' => 6,
                'children' => [
                    $this->f('voorkant_glas', 'radio', null, [
                        'labels' => ['en' => 'Glass', 'nl' => 'Glas', 'de' => 'Glas', 'fr' => 'Verre', 'tr' => 'Cam', 'ar' => 'الزجاج'],
                        'options' => [
                            $this->o('Helder', 'frontend.pdf_forms.bestelformulier.opt_helder'),
                            $this->o('Getint', 'frontend.pdf_forms.bestelformulier.opt_getint'),
                        ],
                        'depends_on' => ['key' => 'voorkant', 'value' => 'Glazen schuifwanden'],
                        'sort_order' => 1,
                    ]),
                ],
            ]),
            $this->f('profiel_kleur', 'checkbox', 'frontend.pdf_forms.bestelformulier.field_6_profiel_kleur', [
                'options' => [
                    $this->o('Antraciet', 'frontend.pdf_forms.bestelformulier.opt_antraciet', ['sub' => 'RAL 7016', 'swatch' => 'anthracite']),
                    $this->o('Creme', 'frontend.pdf_forms.bestelformulier.opt_creme', ['sub' => 'RAL 9001', 'swatch' => 'creme']),
                    $this->o('Zwart', 'frontend.pdf_forms.bestelformulier.opt_zwart', ['sub' => 'RAL 9005', 'swatch' => 'black']),
                ],
                'is_multiple' => true,
                'sort_order' => 7,
            ]),
            $this->f('leds', 'checkbox', 'frontend.pdf_forms.bestelformulier.field_7_leds_kleur', [
                'options' => [
                    $this->o('Koud', 'frontend.pdf_forms.bestelformulier.opt_koud', ['swatch' => 'blue']),
                    $this->o('Warm', 'frontend.pdf_forms.bestelformulier.opt_warm', ['swatch' => 'orange']),
                ],
                'is_multiple' => true,
                'sort_order' => 8,
            ]),
            $this->f('extras', 'textarea', 'frontend.pdf_forms.bestelformulier.section_extras', [
                'attributes' => ['rows' => 4],
                'sort_order' => 9,
            ]),
            $this->f('werkfotos', 'photo', null, [
                'labels' => ['en' => 'Worksite photos', 'nl' => 'Werkfoto\'s', 'de' => 'Arbeitsfotos', 'fr' => 'Photos de chantier', 'tr' => 'Şantiye fotoğrafları', 'ar' => 'صور موقع العمل'],
                'helper' => 'frontend.pdf_forms.common.photos_helper',
                'sort_order' => 10,
            ]),
        ]);
    }

    private function seedPlisseegordijn(): void
    {
        $def = $this->definition('plisseegordijn', 'Plisségordijn Bestelformulier', 'Plisségordijn.html',
            'Pleated curtain order form with dimensions, opening direction, profile, curtain color, and blackout options.', 2);

        $cols = [];
        foreach (['kolom_1' => 'Kolom 1', 'kolom_2' => 'Kolom 2', 'kolom_3' => 'Kolom 3'] as $prefix => $colLabel) {
            $cols[] = $this->f($prefix, 'section', $colLabel, ['children' => $this->pleatColumn($prefix)]);
        }
        $cols[] = $this->f('extras', 'textarea', 'frontend.pdf_forms.plisseegordijn.section_extras', [
            'placeholder' => 'frontend.pdf_forms.plisseegordijn.placeholder_extras',
            'attributes' => ['rows' => 4],
            'sort_order' => 4,
        ]);

        $this->fields($def, $cols);
    }

    private function pleatColumn(string $prefix): array
    {
        return [
            $this->f($prefix . '_afmetingen', 'section', 'frontend.pdf_forms.plisseegordijn.section_afmetingen', [
                'sort_order' => 1,
                'children' => [
                    $this->f($prefix . '_breedte', 'text', 'frontend.pdf_forms.plisseegordijn.field_breedte', ['unit' => 'cm', 'sort_order' => 1]),
                    $this->f($prefix . '_lengte', 'text', 'frontend.pdf_forms.plisseegordijn.field_lengte', ['unit' => 'cm', 'sort_order' => 2]),
                ],
            ]),
            $this->f($prefix . '_opening', 'checkbox', 'frontend.pdf_forms.plisseegordijn.section_openingsrichting', [
                'options' => [
                    $this->o('Horizontaal', 'frontend.pdf_forms.plisseegordijn.opt_horizontaal', ['arrow' => '→']),
                    $this->o('Verticaal', 'frontend.pdf_forms.plisseegordijn.opt_verticaal', ['arrow' => '↓']),
                ],
                'is_multiple' => true,
                'sort_order' => 2,
            ]),
            $this->f($prefix . '_profiel_kleur', 'checkbox', 'frontend.pdf_forms.plisseegordijn.section_kleur_profiel', [
                'options' => [
                    $this->o('Antraciet', null, ['sub' => 'RAL 7016', 'swatch' => 'anthracite']),
                    $this->o('Creme', null, ['sub' => 'RAL 9001', 'swatch' => 'creme']),
                    $this->o('Zwart', null, ['sub' => 'RAL 9005', 'swatch' => 'black']),
                ],
                'is_multiple' => true,
                'sort_order' => 3,
            ]),
            $this->f($prefix . '_profiel_breedte', 'checkbox', 'frontend.pdf_forms.plisseegordijn.section_profiel_breedte', [
                'options' => [
                    $this->o('Normaal', 'frontend.pdf_forms.plisseegordijn.opt_normaal'),
                    $this->o('Smal', 'frontend.pdf_forms.plisseegordijn.opt_smal'),
                ],
                'is_multiple' => true,
                'sort_order' => 4,
            ]),
            $this->f($prefix . '_gordijn_kleur', 'textarea', 'frontend.pdf_forms.plisseegordijn.section_kleur_gordijn', [
                'placeholder' => 'frontend.pdf_forms.plisseegordijn.placeholder_schrijf',
                'attributes' => ['rows' => 2],
                'sort_order' => 5,
            ]),
            $this->f($prefix . '_verduistering', 'checkbox', 'frontend.pdf_forms.plisseegordijn.section_verduistering', [
                'options' => [
                    $this->o('Hoge drempel', 'frontend.pdf_forms.plisseegordijn.opt_hoge_drempel', ['swatch' => 'gray']),
                    $this->o('Lage drempel', 'frontend.pdf_forms.plisseegordijn.opt_lage_drempel', ['swatch' => 'black']),
                ],
                'is_multiple' => true,
                'sort_order' => 6,
            ]),
        ];
    }

    private function seedPlissehor(): void
    {
        $def = $this->definition('plissehor', 'Plissé hor Bestelformulier', 'Plisséhor.html',
            'Pleated insect screen order form with dimensions, quality, type, opening direction, profile, and threshold options.', 3);

        $cols = [];
        foreach (['kolom_1' => 'Kolom 1', 'kolom_2' => 'Kolom 2', 'kolom_3' => 'Kolom 3'] as $prefix => $colLabel) {
            $cols[] = $this->f($prefix, 'section', $colLabel, ['children' => $this->plissehorColumn($prefix)]);
        }
        $cols[] = $this->f('extras', 'textarea', 'frontend.pdf_forms.plissehor.section_extras', [
            'attributes' => ['rows' => 4],
            'sort_order' => 4,
        ]);

        $this->fields($def, $cols);
    }

    private function plissehorColumn(string $prefix): array
    {
        return [
            $this->f($prefix . '_afmetingen', 'section', 'frontend.pdf_forms.plissehor.section_afmetingen', [
                'sort_order' => 1,
                'children' => [
                    $this->f($prefix . '_breedte', 'text', 'frontend.pdf_forms.plissehor.field_breedte', ['unit' => 'cm', 'sort_order' => 1]),
                    $this->f($prefix . '_lengte', 'text', 'frontend.pdf_forms.plissehor.field_lengte', ['unit' => 'cm', 'sort_order' => 2]),
                ],
            ]),
            $this->f($prefix . '_kwaliteit', 'checkbox', 'frontend.pdf_forms.plissehor.section_kwaliteit', [
                'options' => [
                    $this->o('Standaard', 'frontend.pdf_forms.plissehor.opt_standaard'),
                    $this->o('Kedi', 'frontend.pdf_forms.plissehor.opt_kedi'),
                ],
                'is_multiple' => true,
                'sort_order' => 2,
            ]),
            $this->f($prefix . '_type', 'checkbox', 'frontend.pdf_forms.plissehor.section_type', [
                'options' => [
                    $this->o('Enkel', 'frontend.pdf_forms.plissehor.opt_enkel'),
                    $this->o('Dubbel', 'frontend.pdf_forms.plissehor.opt_dubbel'),
                ],
                'is_multiple' => true,
                'sort_order' => 3,
            ]),
            $this->f($prefix . '_opening', 'checkbox', 'frontend.pdf_forms.plissehor.section_openingsrichting', [
                'options' => [
                    $this->o('Horizontaal', 'frontend.pdf_forms.plissehor.opt_horizontaal', ['arrow' => '→']),
                    $this->o('Verticaal', 'frontend.pdf_forms.plissehor.opt_verticaal', ['arrow' => '↓']),
                ],
                'is_multiple' => true,
                'sort_order' => 4,
            ]),
            $this->f($prefix . '_profiel_kleur', 'checkbox', 'frontend.pdf_forms.plissehor.section_kleur_profiel', [
                'options' => [
                    $this->o('Antraciet', null, ['sub' => 'RAL 7016', 'swatch' => 'anthracite']),
                    $this->o('Creme', null, ['sub' => 'RAL 9001', 'swatch' => 'creme']),
                    $this->o('Zwart', null, ['sub' => 'RAL 9005', 'swatch' => 'black']),
                ],
                'is_multiple' => true,
                'sort_order' => 5,
            ]),
            $this->f($prefix . '_drempeltype', 'checkbox', 'frontend.pdf_forms.plissehor.section_drempeltype', [
                'options' => [
                    $this->o('Met drempel', 'frontend.pdf_forms.plissehor.opt_met_drempel'),
                    $this->o('Zonder drempel', 'frontend.pdf_forms.plissehor.opt_zonder_drempel'),
                ],
                'is_multiple' => true,
                'sort_order' => 6,
            ]),
            $this->f($prefix . '_drempel_kleur', 'checkbox', 'frontend.pdf_forms.plissehor.section_kleur_drempel', [
                'options' => [
                    $this->o('Creme', null, ['sub' => 'RAL 9001', 'swatch' => 'creme']),
                    $this->o('Zwart', null, ['sub' => 'RAL 9005', 'swatch' => 'black']),
                ],
                'is_multiple' => true,
                'sort_order' => 7,
            ]),
            $this->f($prefix . '_profiel_breedte', 'checkbox', 'frontend.pdf_forms.plissehor.section_profiel_breedte', [
                'options' => [
                    $this->o('Normaal', 'frontend.pdf_forms.plissehor.opt_normaal'),
                    $this->o('Smal', 'frontend.pdf_forms.plissehor.opt_smal'),
                ],
                'is_multiple' => true,
                'sort_order' => 8,
            ]),
        ];
    }

    private function seedPvc(): void
    {
        $def = $this->definition('pvc', 'PVC Fiyat Teklifi Talebi', 'PVC.html',
            'PVC price quote request form with position, dimensions, series, color, glass layer, and glass type.', 4);

        $cols = [];
        foreach (['kolom_1' => 'Kolom 1', 'kolom_2' => 'Kolom 2'] as $prefix => $colLabel) {
            $cols[] = $this->f($prefix, 'section', $colLabel, ['children' => $this->pvcColumn($prefix)]);
        }
        $cols[] = $this->f('notlar', 'textarea', null, [
            'placeholder' => 'frontend.pdf_forms.pvc.placeholder_notlar',
            'attributes' => ['rows' => 4],
            'sort_order' => 3,
        ]);

        $this->fields($def, $cols);
    }

    private function pvcColumn(string $prefix): array
    {
        return [
            $this->f($prefix . '_poz', 'text', 'frontend.pdf_forms.pvc.field_poz', ['sort_order' => 1]),
            $this->f($prefix . '_genislik', 'number', 'frontend.pdf_forms.pvc.field_1_genislik', ['unit' => 'cm', 'attributes' => ['min' => 0, 'step' => 1], 'sort_order' => 2]),
            $this->f($prefix . '_yukseklik', 'number', 'frontend.pdf_forms.pvc.field_2_yukseklik', ['unit' => 'cm', 'attributes' => ['min' => 0, 'step' => 1], 'sort_order' => 3]),
            $this->f($prefix . '_adet', 'number', 'frontend.pdf_forms.pvc.field_3_adet', ['attributes' => ['min' => 0, 'step' => 1], 'sort_order' => 4]),
            $this->f($prefix . '_seri', 'checkbox', 'frontend.pdf_forms.pvc.section_4_seri', [
                'options' => [
                    $this->o('70lik seri', 'frontend.pdf_forms.pvc.opt_70lik_seri'),
                    $this->o('Surme seri zenia', 'frontend.pdf_forms.pvc.opt_surme_seri_zenia'),
                    $this->o('elegance', 'frontend.pdf_forms.pvc.opt_elegance'),
                    $this->o('Klasik surme', 'frontend.pdf_forms.pvc.opt_klasik_surme'),
                ],
                'is_multiple' => true,
                'sort_order' => 5,
            ]),
            $this->f($prefix . '_bakis', 'checkbox', 'frontend.pdf_forms.pvc.section_5_bakis', [
                'options' => [$this->o('icten', 'frontend.pdf_forms.pvc.opt_iceten')],
                'is_multiple' => true,
                'sort_order' => 6,
            ]),
            $this->f($prefix . '_acilma', 'checkbox', 'frontend.pdf_forms.pvc.section_6_acilma', [
                'options' => [
                    $this->o('ice acilim', 'frontend.pdf_forms.pvc.opt_ice_acilim'),
                    $this->o('disa acilim', 'frontend.pdf_forms.pvc.opt_disa_acilim'),
                ],
                'is_multiple' => true,
                'sort_order' => 7,
            ]),
            $this->f($prefix . '_renk', 'section', 'frontend.pdf_forms.pvc.section_7_renk', [
                'sort_order' => 8,
                'children' => [
                    $this->f($prefix . '_renk_ic', 'checkbox', 'frontend.pdf_forms.pvc.subsection_renk_ic', [
                        'options' => $this->pvcColorOptions(),
                        'is_multiple' => true,
                        'sort_order' => 1,
                    ]),
                    $this->f($prefix . '_renk_dis', 'checkbox', 'frontend.pdf_forms.pvc.subsection_renk_dis', [
                        'options' => $this->pvcColorOptions(),
                        'is_multiple' => true,
                        'sort_order' => 2,
                    ]),
                ],
            ]),
            $this->f($prefix . '_cam_katmani', 'checkbox', 'frontend.pdf_forms.pvc.section_8_cam_katmani', [
                'options' => [
                    $this->o('Ikili', 'frontend.pdf_forms.pvc.opt_ikili'),
                    $this->o('Uclu', 'frontend.pdf_forms.pvc.opt_uclu'),
                ],
                'is_multiple' => true,
                'sort_order' => 9,
            ]),
            $this->f($prefix . '_cam_turu', 'checkbox', 'frontend.pdf_forms.pvc.section_9_cam_turu', [
                'options' => [
                    $this->o('Klasik Argonlu isi cam', 'frontend.pdf_forms.pvc.opt_klasik_argonlu'),
                    $this->o('Temperli Argonlu isi cam', 'frontend.pdf_forms.pvc.opt_temperli_argonlu'),
                ],
                'is_multiple' => true,
                'sort_order' => 10,
            ]),
        ];
    }

    private function pvcColorOptions(): array
    {
        return [
            $this->o('Beyaz', 'frontend.pdf_forms.pvc.opt_beyaz'),
            $this->o('Antrasit RAL7016', 'frontend.pdf_forms.pvc.opt_antrasit_ral'),
            $this->o('Altinmese', 'frontend.pdf_forms.pvc.opt_altinmese'),
        ];
    }

    private function seedZipPerde(): void
    {
        $def = $this->definition('zip-perde', 'Zip-perde Fiyat Teklifi Talebi', 'Zip-perde.html',
            'Zip screen price quote request form with curtain type, dimensions, aluminum color, fabric, and motor options.', 5);

        $cols = [];
        foreach (['kolom_1' => 'Kolom 1', 'kolom_2' => 'Kolom 2'] as $prefix => $colLabel) {
            $cols[] = $this->f($prefix, 'section', $colLabel, ['children' => $this->zipPerdeColumn($prefix)]);
        }
        $cols[] = $this->f('notlar', 'textarea', null, [
            'placeholder' => 'frontend.pdf_forms.zip_perde.placeholder_notlar',
            'attributes' => ['rows' => 4],
            'sort_order' => 3,
        ]);

        $this->fields($def, $cols);
    }

    private function zipPerdeColumn(string $prefix): array
    {
        return [
            $this->f($prefix . '_perde_turu', 'checkbox', 'frontend.pdf_forms.zip_perde.section_1_perde_turu', [
                'options' => [
                    $this->o('Tavan perdes', 'frontend.pdf_forms.zip_perde.opt_tavan_perdes'),
                    $this->o('Yan perde', 'frontend.pdf_forms.zip_perde.opt_yan_perde'),
                ],
                'is_multiple' => true,
                'sort_order' => 1,
            ]),
            $this->f($prefix . '_genislik', 'number', 'frontend.pdf_forms.zip_perde.section_2_genislik', [
                'unit' => 'cm',
                'attributes' => ['min' => 0, 'step' => 1],
                'sort_order' => 2,
            ]),
            $this->f($prefix . '_yukseklik', 'number', 'frontend.pdf_forms.zip_perde.section_3_yukseklik', [
                'unit' => 'cm',
                'attributes' => ['min' => 0, 'step' => 1],
                'sort_order' => 3,
            ]),
            $this->f($prefix . '_adet', 'number', 'frontend.pdf_forms.zip_perde.section_4_adet', [
                'attributes' => ['min' => 0, 'step' => 1],
                'sort_order' => 4,
            ]),
            $this->f($prefix . '_aluminyum', 'checkbox', 'frontend.pdf_forms.zip_perde.section_5_aluminyum', [
                'options' => [
                    $this->o('Antrasit', 'frontend.pdf_forms.zip_perde.opt_antrasit', ['swatch' => 'anthracite']),
                    $this->o('Krem', 'frontend.pdf_forms.zip_perde.opt_krem', ['swatch' => 'creme']),
                    $this->o('Siyah', 'frontend.pdf_forms.zip_perde.opt_siyah', ['swatch' => 'black']),
                ],
                'is_multiple' => true,
                'sort_order' => 5,
                'children' => [
                    $this->f($prefix . '_aluminyum_other', 'text', null, [
                        'labels' => ['en' => 'Other colour', 'nl' => 'Andere kleur', 'de' => 'Andere Farbe', 'fr' => 'Autre couleur', 'tr' => 'Başka renk', 'ar' => 'لون آخر'],
                        'sort_order' => 1,
                    ]),
                ],
            ]),
            $this->f($prefix . '_kumas_turu', 'checkbox', 'frontend.pdf_forms.zip_perde.section_6_kumas_turu', [
                'options' => [
                    $this->o('Copaco', 'frontend.pdf_forms.zip_perde.opt_copaco'),
                    $this->o('Serge Ferrari', 'frontend.pdf_forms.zip_perde.opt_serge_ferrari'),
                ],
                'is_multiple' => true,
                'sort_order' => 6,
            ]),
            $this->f($prefix . '_kumas_rengi', 'text', 'frontend.pdf_forms.zip_perde.section_7_kumas_rengi', ['sort_order' => 7]),
            $this->f($prefix . '_motor_tipi', 'text', 'frontend.pdf_forms.zip_perde.section_8_motor_tipi', ['sort_order' => 8]),
            $this->f($prefix . '_motor_yonu', 'checkbox', 'frontend.pdf_forms.zip_perde.section_9_motor_yonu', [
                'options' => [
                    $this->o('Sag', 'frontend.pdf_forms.zip_perde.opt_sag'),
                    $this->o('Sol', 'frontend.pdf_forms.zip_perde.opt_sol'),
                ],
                'is_multiple' => true,
                'sort_order' => 9,
            ]),
        ];
    }

    private function definition(string $slug, string $name, ?string $file, string $description, int $sort): FormDefinition
    {
        return FormDefinition::updateOrCreate(['slug' => $slug], [
            'name' => $name,
            'file' => $file,
            'description' => $description,
            'is_active' => true,
            'sort_order' => $sort,
        ]);
    }

    private function fields(FormDefinition $def, array $fields, ?int $parentId = null): void
    {
        foreach ($fields as $index => $field) {
            $children = $field['children'] ?? [];
            $data = $field;
            unset($data['children']);

            $data['form_definition_id'] = $def->id;
            $data['parent_id'] = $parentId;
            $data['sort_order'] = $data['sort_order'] ?? ($index + 1);

            $model = FormField::create($data);

            if ($children) {
                $this->fields($def, $children, $model->id);
            }
        }
    }

    private function f(string $key, string $type, ?string $label, array $extra = []): array
    {
        return array_merge([
            'key' => $key,
            'field_type' => $type,
            'label' => $label,
        ], $extra);
    }

    private function o(string $value, ?string $label = null, array $extra = []): array
    {
        return array_merge([
            'value' => $value,
            'label' => $label ?? $value,
        ], $extra);
    }
}
