<?php

namespace Database\Seeders;

use App\Models\ConfiguratorGroup;
use App\Models\ConfiguratorOption;
use App\Models\ConfiguratorPricing;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Complete, multilingual example for the public configurator (/quote): every step with
 * options, images, prices, sub-options and translated characteristics. Everything stays
 * editable in the admin under Products → Quote products / Price lists / Configurator settings.
 *
 * Safe to run again: records are matched by slug / reference and updated in place.
 *   php artisan db:seed --class=ConfiguratorDemoSeeder
 */
class ConfiguratorDemoSeeder extends Seeder
{
    private const IMG = 'front/images/configurator/';

    /** [en, nl, ar, de, fr, tr] → translation map */
    private function t(string $en, string $nl, string $ar, string $de, string $fr, string $tr): array
    {
        return compact('en', 'nl', 'ar', 'de', 'fr', 'tr');
    }

    public function run(): void
    {
        DB::transaction(function () {
            foreach ($this->groups() as $group) {
                $this->upsertGroup($group);
            }
            $this->systemPriceList();
            $this->quoteProductPriceLists();
        });
    }

    /** Example size-based prices: front glass walls per metre of width (the wider the veranda, the more glass). */
    private function quoteProductPriceLists(): void
    {
        $front = ConfiguratorGroup::where('slug', 'front')->first();
        if (! $front) {
            return;
        }
        \App\Models\ConfiguratorPricing::where('group_id', $front->id)->delete();
        $rates = ['Half glass wall' => [250, 260], 'Fixed glass wall' => [300, 390], 'Glass sliding wall' => [400, 480]];
        foreach (ConfiguratorOption::where('group_id', $front->id)->whereNull('parent_id')->get() as $option) {
            [$base, $perMetre] = $rates[$option->getTranslation('name', 'en')] ?? [null, null];
            if ($base === null) {
                continue;
            }
            foreach ([[0, 4, 1.0], [4.01, 8, 0.95]] as [$min, $max, $factor]) {
                \App\Models\ConfiguratorPricing::create([
                    'group_id' => $front->id, 'option_id' => $option->id,
                    'min_width' => $min, 'max_width' => $max, 'min_depth' => 0, 'max_depth' => 99,
                    'base_price' => $base, 'price_per_m2' => round($perMetre * $factor, 2), 'price_unit' => 'width',
                ]);
            }
        }
    }

    private function upsertGroup(array $data): void
    {
        $options = $data['options'];
        $retire = $data['retire'] ?? [];
        unset($data['options'], $data['retire']);

        // The existing "Kleur van het aluminium" group becomes the colour step (its options are kept).
        $group = ConfiguratorGroup::where('slug', $data['slug'])->first()
            ?? ($data['slug'] === 'colour' ? ConfiguratorGroup::where('slug', 'Kleur van het aluminium')->first() : null)
            ?? new ConfiguratorGroup();
        $group->fill($data + ['is_active' => true, 'can_be_sold' => true, 'can_be_purchased' => false, 'min_selections' => 1, 'max_selections' => 1, 'sale_unit' => 'piece', 'purchase_unit' => 'piece', 'tax_rate' => 21]);
        $group->save();

        // options replaced by a new structure (e.g. roof materials that became sub-options)
        ConfiguratorOption::where('group_id', $group->id)->whereNull('parent_id')->get()
            ->filter(fn ($x) => in_array($x->getTranslation('name', 'en'), $retire, true))
            ->each(function ($x) { ConfiguratorOption::where('parent_id', $x->id)->delete(); $x->delete(); });

        foreach ($options as $i => $o) {
            $subOptions = $o['sub'] ?? [];
            unset($o['sub']);
            $option = $this->findOption($group, $o) ?? new ConfiguratorOption(['group_id' => $group->id]);
            unset($o['legacy']);
            $option->fill($o + ['group_id' => $group->id, 'sort_order' => $i + 1, 'is_active' => true, 'is_default' => $i === 0, 'technical_specs' => $o['technical_specs'] ?? []]);
            $option->save();

            foreach ($subOptions as $j => $s) {
                $sub = ConfiguratorOption::where('parent_id', $option->id)->get()->first(fn ($x) => $x->getTranslation('name', 'en') === $s['name']['en'])
                    ?? new ConfiguratorOption();
                $sub->fill($s + ['group_id' => $group->id, 'parent_id' => $option->id, 'sort_order' => $j + 1, 'is_active' => true, 'is_default' => $j === 0, 'technical_specs' => []]);
                $sub->save();
            }
        }
    }

    /** Match an option by its English name, or by the Dutch name of the original data. */
    private function findOption(ConfiguratorGroup $group, array $o): ?ConfiguratorOption
    {
        return ConfiguratorOption::where('group_id', $group->id)->whereNull('parent_id')->get()
            ->first(fn ($x) => in_array($x->getTranslation('name', 'en'), [$o['name']['en']], true)
                || ($x->getRawOriginal('name') === $o['name']['nl'])
                || ($x->getTranslation('name', 'nl') === $o['name']['nl'])
                || (isset($o['legacy']) && $x->getRawOriginal('name') === $o['legacy']));
    }

    /** Own price list for the "Terrasoverkapping" system (+8% on the general list). */
    private function systemPriceList(): void
    {
        $system = Product::where('slug', 'terrasoverkapping')->first();
        if (! $system || ConfiguratorPricing::where('product_id', $system->id)->exists()) {
            return;
        }
        foreach (ConfiguratorPricing::whereNull('product_id')->get() as $tier) {
            ConfiguratorPricing::create([
                'product_id' => $system->id,
                'min_width' => $tier->min_width, 'max_width' => $tier->max_width,
                'min_depth' => $tier->min_depth, 'max_depth' => $tier->max_depth,
                'base_price' => round((float) $tier->base_price * 1.08, 2),
                'price_per_m2' => round((float) $tier->price_per_m2 * 1.08, 2),
            ]);
        }
    }

    private function groups(): array
    {
        $none = $this->t('None', 'Geen', 'بدون', 'Keine', 'Aucun', 'Yok');

        return [
            [
                'slug' => 'roof', 'step_number' => 1, 'sort_order' => 1, 'reference' => 'CFG-ROOF',
                'image' => self::IMG . 'roof-poly-opal.svg',
                'name' => $this->t('Roof covering', 'Dakbedekking', 'تغطية السقف', 'Dacheindeckung', 'Couverture de toit', 'Çatı kaplaması'),
                'description' => $this->t(
                    'Choose the roof material: polycarbonate for a light, affordable roof or laminated safety glass for maximum daylight.',
                    'Kies het dakmateriaal: polycarbonaat voor een licht, voordelig dak of gelaagd veiligheidsglas voor maximaal daglicht.',
                    'اختر مادة السقف: بولي كربونات لسقف خفيف واقتصادي أو زجاج أمان مزدوج لأقصى إضاءة طبيعية.',
                    'Wählen Sie das Dachmaterial: Polycarbonat für ein leichtes, günstiges Dach oder Verbundsicherheitsglas für maximales Tageslicht.',
                    'Choisissez le matériau du toit : polycarbonate pour un toit léger et abordable ou verre feuilleté pour un maximum de lumière.',
                    'Çatı malzemesini seçin: hafif ve uygun fiyatlı polikarbonat ya da maksimum gün ışığı için lamine güvenlik camı.'),
                'product_attributes' => [
                    ['key' => 'thickness', 'name' => $this->t('Thickness', 'Dikte', 'السماكة', 'Stärke', 'Épaisseur', 'Kalınlık')],
                    ['key' => 'light', 'name' => $this->t('Light transmission', 'Lichtdoorlatendheid', 'نفاذية الضوء', 'Lichtdurchlässigkeit', 'Transmission lumineuse', 'Işık geçirgenliği')],
                ],
                'retire' => ['Polycarbonate opal', 'Polycarbonate clear', 'Polycarbonate bronze', 'Laminated glass clear', 'Laminated glass tinted'],
                'options' => [
                    ['name' => $this->t('Polycarbonate', 'Polycarbonaat', 'بولي كربونات', 'Polycarbonat', 'Polycarbonate', 'Polikarbonat'),
                        'description' => $this->t('16 mm multi-wall sheets: light and affordable', '16 mm kanaalplaten: licht en voordelig', 'ألواح 16 مم متعددة الجدران: خفيفة واقتصادية', '16 mm Stegplatten: leicht und preiswert', 'Plaques alvéolaires 16 mm : légères et abordables', '16 mm çok duvarlı levhalar: hafif ve uygun fiyatlı'),
                        'image' => self::IMG . 'roof-poly-opal.svg', 'price_adjustment' => 0,
                        'attribute_values' => ['thickness' => $this->t('16 mm', '16 mm', '16 مم', '16 mm', '16 mm', '16 mm')],
                        'sub' => [
                            ['name' => $this->t('Opal', 'Opaal', 'أوبال', 'Opal', 'Opale', 'Opal'),
                                'description' => $this->t('Diffuses sunlight, keeps heat out', 'Verspreidt zonlicht, houdt warmte buiten', 'ينشر ضوء الشمس ويقلل الحرارة', 'Streut das Sonnenlicht, hält Wärme ab', 'Diffuse la lumière, limite la chaleur', 'Güneş ışığını dağıtır, ısıyı azaltır'),
                                'image' => self::IMG . 'roof-poly-opal.svg', 'price_adjustment' => 0,
                                'attribute_values' => ['light' => $this->t('45%', '45%', '45%', '45%', '45%', '%45')]],
                            ['name' => $this->t('Clear', 'Helder', 'شفاف', 'Klar', 'Clair', 'Şeffaf'),
                                'description' => $this->t('Bright and budget-friendly', 'Licht en voordelig', 'مشرق واقتصادي', 'Hell und preiswert', 'Lumineux et économique', 'Aydınlık ve ekonomik'),
                                'image' => self::IMG . 'roof-poly-clear.svg', 'price_adjustment' => 0,
                                'attribute_values' => ['light' => $this->t('80%', '80%', '80%', '80%', '80%', '%80')]],
                            ['name' => $this->t('Bronze', 'Brons', 'برونزي', 'Bronze', 'Bronze', 'Bronz'),
                                'description' => $this->t('Warm tint, extra sun protection', 'Warme tint, extra zonwering', 'لون دافئ وحماية إضافية من الشمس', 'Warme Tönung, zusätzlicher Sonnenschutz', 'Teinte chaude, protection solaire accrue', 'Sıcak ton, ekstra güneş koruması'),
                                'image' => self::IMG . 'roof-poly-bronze.svg', 'price_adjustment' => 150,
                                'attribute_values' => ['light' => $this->t('35%', '35%', '35%', '35%', '35%', '%35')]],
                        ]],
                    ['name' => $this->t('Laminated glass', 'Gelaagd glas', 'زجاج مزدوج', 'Verbundglas', 'Verre feuilleté', 'Lamine cam'),
                        'description' => $this->t('44.2 safety glass for maximum daylight', '44.2 veiligheidsglas voor maximaal daglicht', 'زجاج أمان 44.2 لأقصى إضاءة طبيعية', '44.2 Sicherheitsglas für maximales Tageslicht', 'Verre de sécurité 44.2 pour un maximum de lumière', 'Maksimum gün ışığı için 44.2 güvenlik camı'),
                        'image' => self::IMG . 'roof-glass-clear.svg', 'price_adjustment' => 950,
                        'attribute_values' => ['thickness' => $this->t('8.76 mm (44.2)', '8,76 mm (44.2)', '8.76 مم (44.2)', '8,76 mm (44.2)', '8,76 mm (44.2)', '8,76 mm (44.2)')],
                        'sub' => [
                            ['name' => $this->t('Clear', 'Helder', 'شفاف', 'Klar', 'Clair', 'Şeffaf'),
                                'description' => $this->t('Maximum daylight and view', 'Maximaal daglicht en uitzicht', 'أقصى إضاءة وإطلالة', 'Maximales Tageslicht und Aussicht', 'Lumière et vue maximales', 'Maksimum gün ışığı ve manzara'),
                                'image' => self::IMG . 'roof-glass-clear.svg', 'price_adjustment' => 0,
                                'attribute_values' => ['light' => $this->t('90%', '90%', '90%', '90%', '90%', '%90')]],
                            ['name' => $this->t('Tinted', 'Getint', 'ملوّن', 'Getönt', 'Teinté', 'Füme'),
                                'description' => $this->t('Less glare and heat, elegant look', 'Minder schittering en warmte, elegante uitstraling', 'وهج وحرارة أقل بمظهر أنيق', 'Weniger Blendung und Wärme, elegante Optik', 'Moins d’éblouissement et de chaleur, look élégant', 'Daha az parlama ve ısı, şık görünüm'),
                                'image' => self::IMG . 'roof-glass-tinted.svg', 'price_adjustment' => 300,
                                'attribute_values' => ['light' => $this->t('50%', '50%', '50%', '50%', '50%', '%50')]],
                        ]],
                ],
            ],
            [
                'slug' => 'colour', 'step_number' => 3, 'sort_order' => 3, 'reference' => 'CFG-COLOUR',
                'name' => $this->t('Aluminium colour', 'Kleur van het aluminium', 'لون الألومنيوم', 'Aluminiumfarbe', 'Couleur de l’aluminium', 'Alüminyum rengi'),
                'description' => $this->t(
                    'All profiles are powder coated in the RAL colour of your choice.',
                    'Alle profielen worden gepoedercoat in de RAL-kleur van uw keuze.',
                    'جميع القطاعات مطلية بالبودرة بلون RAL الذي تختاره.',
                    'Alle Profile werden in der RAL-Farbe Ihrer Wahl pulverbeschichtet.',
                    'Tous les profilés sont thermolaqués dans la couleur RAL de votre choix.',
                    'Tüm profiller seçtiğiniz RAL renginde toz boyalıdır.'),
                'options' => [
                    ['name' => $this->t('Anthracite RAL 7016', 'Antraciet RAL 7016', 'أنثراسايت RAL 7016', 'Anthrazit RAL 7016', 'Anthracite RAL 7016', 'Antrasit RAL 7016'), 'legacy' => 'Antraciet',
                        'description' => $this->t('Our most popular colour', 'Onze populairste kleur', 'اللون الأكثر طلباً', 'Unsere beliebteste Farbe', 'Notre couleur la plus demandée', 'En popüler rengimiz'),
                        'color_code' => '#383E42', 'price_adjustment' => 0],
                    ['name' => $this->t('Black RAL 9005', 'Zwart RAL 9005', 'أسود RAL 9005', 'Schwarz RAL 9005', 'Noir RAL 9005', 'Siyah RAL 9005'), 'legacy' => 'Zwart',
                        'description' => $this->t('Deep matt black', 'Diep mat zwart', 'أسود مطفي عميق', 'Tiefes Mattschwarz', 'Noir mat profond', 'Derin mat siyah'),
                        'color_code' => '#0A0A0A', 'price_adjustment' => 100],
                    ['name' => $this->t('Cream white RAL 9001', 'Crèmewit RAL 9001', 'أبيض كريمي RAL 9001', 'Cremeweiß RAL 9001', 'Blanc crème RAL 9001', 'Krem beyaz RAL 9001'),
                        'description' => $this->t('Warm, classic look', 'Warme, klassieke uitstraling', 'مظهر دافئ وكلاسيكي', 'Warme, klassische Optik', 'Aspect chaleureux et classique', 'Sıcak, klasik görünüm'),
                        'color_code' => '#F4E8C8', 'price_adjustment' => 200],
                    ['name' => $this->t('Traffic white RAL 9016', 'Verkeerswit RAL 9016', 'أبيض ناصع RAL 9016', 'Verkehrsweiß RAL 9016', 'Blanc signalisation RAL 9016', 'Trafik beyazı RAL 9016'),
                        'description' => $this->t('Fresh and bright', 'Fris en helder', 'منعش ومشرق', 'Frisch und hell', 'Frais et lumineux', 'Ferah ve parlak'),
                        'color_code' => '#F1F0EA', 'price_adjustment' => 200],
                    ['name' => $this->t('Anodised silver', 'Geanodiseerd zilver', 'فضي مؤكسد', 'Silber eloxiert', 'Argent anodisé', 'Eloksal gümüş'),
                        'description' => $this->t('Modern metallic finish', 'Moderne metallic afwerking', 'لمسة معدنية عصرية', 'Moderne Metallic-Optik', 'Finition métallisée moderne', 'Modern metalik yüzey'),
                        'color_code' => '#A8A9AD', 'price_adjustment' => 400],
                ],
            ],
            [
                'slug' => 'front', 'step_number' => 4, 'sort_order' => 4, 'reference' => 'CFG-FRONT',
                'image' => self::IMG . 'front-sliding.svg',
                'name' => $this->t('Front side', 'Voorzijde', 'الواجهة الأمامية', 'Vorderseite', 'Façade avant', 'Ön cephe'),
                'description' => $this->t(
                    'Leave the front open or close it with glass for a winter garden.',
                    'Laat de voorzijde open of sluit hem af met glas voor een tuinkamer.',
                    'اترك الواجهة مفتوحة أو أغلقها بالزجاج لتحصل على حديقة شتوية.',
                    'Lassen Sie die Front offen oder schließen Sie sie mit Glas zu einem Wintergarten.',
                    'Laissez l’avant ouvert ou fermez-le avec du verre pour un jardin d’hiver.',
                    'Ön tarafı açık bırakın veya kış bahçesi için camla kapatın.'),
                'options' => $this->wallOptions('front'),
            ],
            [
                'slug' => 'left_side', 'step_number' => 5, 'sort_order' => 5, 'reference' => 'CFG-LEFT',
                'image' => self::IMG . 'side-glass.svg',
                'name' => $this->t('Left side', 'Linkerzijde', 'الجانب الأيسر', 'Linke Seite', 'Côté gauche', 'Sol taraf'),
                'description' => $this->t('Protect the left side against wind and rain.', 'Bescherm de linkerzijde tegen wind en regen.', 'احمِ الجانب الأيسر من الرياح والمطر.', 'Schützen Sie die linke Seite vor Wind und Regen.', 'Protégez le côté gauche du vent et de la pluie.', 'Sol tarafı rüzgar ve yağmura karşı koruyun.'),
                'options' => $this->wallOptions('side'),
            ],
            [
                'slug' => 'right_side', 'step_number' => 6, 'sort_order' => 6, 'reference' => 'CFG-RIGHT',
                'image' => self::IMG . 'side-glass.svg',
                'name' => $this->t('Right side', 'Rechterzijde', 'الجانب الأيمن', 'Rechte Seite', 'Côté droit', 'Sağ taraf'),
                'description' => $this->t('Protect the right side against wind and rain.', 'Bescherm de rechterzijde tegen wind en regen.', 'احمِ الجانب الأيمن من الرياح والمطر.', 'Schützen Sie die rechte Seite vor Wind und Regen.', 'Protégez le côté droit du vent et de la pluie.', 'Sağ tarafı rüzgar ve yağmura karşı koruyun.'),
                'options' => $this->wallOptions('side'),
            ],
            [
                'slug' => 'gutter', 'step_number' => 7, 'sort_order' => 7, 'reference' => 'CFG-GUTTER',
                'image' => self::IMG . 'gutter-premium.svg',
                'name' => $this->t('Gutter', 'Goot', 'المزراب', 'Dachrinne', 'Gouttière', 'Oluk'),
                'description' => $this->t('Rainwater is drained through the gutter and the columns.', 'Regenwater wordt afgevoerd via de goot en de staanders.', 'يتم تصريف مياه الأمطار عبر المزراب والأعمدة.', 'Regenwasser wird über die Rinne und die Pfosten abgeleitet.', 'L’eau de pluie est évacuée par la gouttière et les poteaux.', 'Yağmur suyu oluk ve kolonlardan tahliye edilir.'),
                'options' => [
                    ['name' => $this->t('Standard gutter', 'Standaard goot', 'مزراب قياسي', 'Standardrinne', 'Gouttière standard', 'Standart oluk'),
                        'description' => $this->t('Aluminium, 3 mm wall thickness', 'Aluminium, 3 mm wanddikte', 'ألومنيوم بسماكة 3 مم', 'Aluminium, 3 mm Wandstärke', 'Aluminium, épaisseur 3 mm', 'Alüminyum, 3 mm et kalınlığı'),
                        'image' => self::IMG . 'gutter-standard.svg', 'price_adjustment' => 0],
                    ['name' => $this->t('Premium gutter', 'Premium goot', 'مزراب فاخر', 'Premium-Rinne', 'Gouttière premium', 'Premium oluk'),
                        'description' => $this->t('Ornamental profile with concealed drainage', 'Sierprofiel met verborgen afvoer', 'قطاع زخرفي مع تصريف مخفي', 'Zierprofil mit verdeckter Entwässerung', 'Profil décoratif avec évacuation dissimulée', 'Gizli tahliyeli dekoratif profil'),
                        'image' => self::IMG . 'gutter-premium.svg', 'price_adjustment' => 350,
                        'sub' => [
                            ['name' => $this->t('Downpipe on one side', 'Afvoer aan één zijde', 'ماسورة تصريف من جهة واحدة', 'Fallrohr auf einer Seite', 'Descente d’un côté', 'Tek taraflı iniş borusu'), 'price_adjustment' => 0],
                            ['name' => $this->t('With rain chain', 'Met regenketting', 'مع سلسلة مطر', 'Mit Regenkette', 'Avec chaîne de pluie', 'Yağmur zinciri ile'), 'price_adjustment' => 45],
                            ['name' => $this->t('Downpipes on both sides', 'Afvoer aan beide zijden', 'مواسير تصريف من الجهتين', 'Fallrohre auf beiden Seiten', 'Descentes des deux côtés', 'Çift taraflı iniş boruları'), 'price_adjustment' => 90],
                        ]],
                    ['name' => $this->t('Hidden gutter', 'Verborgen goot', 'مزراب مخفي', 'Verdeckte Rinne', 'Gouttière intégrée', 'Gizli oluk'),
                        'description' => $this->t('Fully integrated in the beam, minimalist look', 'Volledig geïntegreerd in de ligger, minimalistisch', 'مدمج بالكامل في العارضة بمظهر بسيط', 'Vollständig im Träger integriert, minimalistisch', 'Entièrement intégrée à la poutre, look épuré', 'Kirişe tamamen entegre, minimalist görünüm'),
                        'image' => self::IMG . 'gutter-hidden.svg', 'price_adjustment' => 600],
                ],
            ],
            [
                'slug' => 'sun_protection', 'step_number' => 8, 'sort_order' => 8, 'reference' => 'CFG-SUN',
                'image' => self::IMG . 'sun-awning.svg',
                'name' => $this->t('Sun protection', 'Zonwering', 'الحماية من الشمس', 'Sonnenschutz', 'Protection solaire', 'Güneş koruması'),
                'description' => $this->t('Keep your veranda cool on sunny days.', 'Houd uw veranda koel op zonnige dagen.', 'حافظ على برودة الفيراندا في الأيام المشمسة.', 'Halten Sie Ihre Veranda an sonnigen Tagen kühl.', 'Gardez votre véranda au frais les jours ensoleillés.', 'Güneşli günlerde verandanızı serin tutun.'),
                'options' => [
                    ['name' => $none, 'description' => $this->t('No sun protection', 'Geen zonwering', 'بدون حماية من الشمس', 'Kein Sonnenschutz', 'Sans protection solaire', 'Güneş koruması yok'),
                        'image' => self::IMG . 'sun-none.svg', 'price_adjustment' => 0],
                    ['name' => $this->t('Roof awning', 'Dakzonwering', 'مظلة سقف', 'Dachmarkise', 'Store de toiture', 'Çatı tentesi'),
                        'description' => $this->t('Motorised, with remote control', 'Gemotoriseerd, met afstandsbediening', 'كهربائية مع جهاز تحكم عن بعد', 'Motorisiert, mit Fernbedienung', 'Motorisé, avec télécommande', 'Motorlu, uzaktan kumandalı'),
                        'image' => self::IMG . 'sun-awning.svg', 'price_adjustment' => 1450],
                    ['name' => $this->t('Zip screen', 'Zip screen', 'ستارة زيب', 'Zip-Screen', 'Store zip', 'Zip perde'),
                        'description' => $this->t('Vertical screen with side guides, windproof', 'Verticaal screen met zijgeleiding, windvast', 'ستارة عمودية بسحاب جانبي مقاومة للرياح', 'Senkrechter Screen mit Seitenführung, windstabil', 'Store vertical à guidage latéral, résistant au vent', 'Yan kılavuzlu dikey perde, rüzgara dayanıklı'),
                        'image' => self::IMG . 'sun-blind.svg', 'price_adjustment' => 1100],
                ],
            ],
            [
                'slug' => 'lighting', 'step_number' => 9, 'sort_order' => 9, 'reference' => 'CFG-LIGHT',
                'image' => self::IMG . 'light-strip.svg',
                'name' => $this->t('Lighting', 'Verlichting', 'الإضاءة', 'Beleuchtung', 'Éclairage', 'Aydınlatma'),
                'description' => $this->t('Enjoy your veranda in the evening too.', 'Geniet ook ’s avonds van uw veranda.', 'استمتع بالفيراندا في المساء أيضاً.', 'Genießen Sie Ihre Veranda auch am Abend.', 'Profitez de votre véranda aussi le soir.', 'Verandanızın akşamları da keyfini çıkarın.'),
                'product_attributes' => [
                    ['key' => 'power', 'name' => $this->t('Power', 'Vermogen', 'القدرة', 'Leistung', 'Puissance', 'Güç')],
                ],
                'options' => [
                    ['name' => $none, 'description' => $this->t('No lighting', 'Geen verlichting', 'بدون إضاءة', 'Keine Beleuchtung', 'Sans éclairage', 'Aydınlatma yok'),
                        'image' => self::IMG . 'light-none.svg', 'price_adjustment' => 0],
                    ['name' => $this->t('LED spots', 'LED-spots', 'سبوتات LED', 'LED-Spots', 'Spots LED', 'LED spotlar'),
                        'description' => $this->t('6 dimmable spots in the rafters', '6 dimbare spots in de liggers', '6 سبوتات قابلة للتعتيم في العوارض', '6 dimmbare Spots in den Sparren', '6 spots dimmables dans les chevrons', 'Kirişlerde 6 kısılabilir spot'),
                        'image' => self::IMG . 'light-spots.svg', 'price_adjustment' => 350,
                        'attribute_values' => ['power' => $this->t('6 × 3 W', '6 × 3 W', '6 × 3 واط', '6 × 3 W', '6 × 3 W', '6 × 3 W')]],
                    ['name' => $this->t('LED strip', 'LED-strip', 'شريط LED', 'LED-Streifen', 'Ruban LED', 'LED şerit'),
                        'description' => $this->t('Indirect light along the gutter', 'Indirect licht langs de goot', 'إضاءة غير مباشرة على طول المزراب', 'Indirektes Licht entlang der Rinne', 'Lumière indirecte le long de la gouttière', 'Oluk boyunca dolaylı ışık'),
                        'image' => self::IMG . 'light-strip.svg', 'price_adjustment' => 480,
                        'attribute_values' => ['power' => $this->t('12 W/m', '12 W/m', '12 واط/م', '12 W/m', '12 W/m', '12 W/m')],
                        'sub' => [
                            ['name' => $this->t('Warm white', 'Warm wit', 'أبيض دافئ', 'Warmweiß', 'Blanc chaud', 'Sıcak beyaz'), 'price_adjustment' => 0],
                            ['name' => $this->t('RGB colours with app', 'RGB-kleuren met app', 'ألوان RGB مع تطبيق', 'RGB-Farben mit App', 'Couleurs RGB avec appli', 'Uygulamalı RGB renkler'), 'price_adjustment' => 150],
                        ]],
                    ['name' => $this->t('Premium lighting', 'Premium verlichting', 'إضاءة فاخرة', 'Premium-Beleuchtung', 'Éclairage premium', 'Premium aydınlatma'),
                        'description' => $this->t('Spots + LED strip with smart control', 'Spots + LED-strip met slimme bediening', 'سبوتات + شريط LED مع تحكم ذكي', 'Spots + LED-Streifen mit smarter Steuerung', 'Spots + ruban LED avec commande connectée', 'Spot + LED şerit, akıllı kontrol'),
                        'image' => self::IMG . 'light-premium.svg', 'price_adjustment' => 890,
                        'attribute_values' => ['power' => $this->t('6 × 3 W + 12 W/m', '6 × 3 W + 12 W/m', '6 × 3 واط + 12 واط/م', '6 × 3 W + 12 W/m', '6 × 3 W + 12 W/m', '6 × 3 W + 12 W/m')]],
                ],
            ],
        ];
    }

    /** Front and side walls share the same choices (front has a folding wall, sides an aluminium wall). */
    private function wallOptions(string $kind): array
    {
        $front = $kind === 'front';
        $options = [
            ['name' => $this->t('Open', 'Open', 'مفتوح', 'Offen', 'Ouvert', 'Açık'),
                'description' => $this->t('No wall, maximum openness', 'Geen wand, maximale openheid', 'بدون جدار لأقصى انفتاح', 'Keine Wand, maximale Offenheit', 'Sans paroi, ouverture maximale', 'Duvar yok, maksimum açıklık'),
                'image' => self::IMG . ($front ? 'front-open.svg' : 'side-open.svg'), 'price_adjustment' => 0],
            ['name' => $this->t('Half glass wall', 'Halfhoge glaswand', 'جدار زجاجي نصفي', 'Halbhohe Glaswand', 'Paroi mi-vitrée', 'Yarım cam duvar'),
                'description' => $this->t('Wind protection, keeps the view', 'Windbescherming, behoudt het uitzicht', 'حماية من الرياح مع الحفاظ على الإطلالة', 'Windschutz, erhält die Aussicht', 'Coupe-vent, préserve la vue', 'Rüzgar koruması, manzarayı korur'),
                'image' => self::IMG . ($front ? 'front-half-glass.svg' : 'side-half-glass.svg'), 'price_adjustment' => $front ? 1200 : 850],
            ['name' => $this->t('Fixed glass wall', 'Vaste glaswand', 'جدار زجاجي ثابت', 'Feste Glaswand', 'Paroi vitrée fixe', 'Sabit cam duvar'),
                'description' => $this->t('Full height tempered glass', 'Gehard glas over de volle hoogte', 'زجاج مقسى بالارتفاع الكامل', 'Gehärtetes Glas in voller Höhe', 'Verre trempé pleine hauteur', 'Tam boy temperli cam'),
                'image' => self::IMG . ($front ? 'front-glass.svg' : 'side-glass.svg'), 'price_adjustment' => $front ? 1800 : 1400],
            ['name' => $this->t('Glass sliding wall', 'Glazen schuifwand', 'جدار زجاجي منزلق', 'Glasschiebewand', 'Paroi coulissante en verre', 'Sürgülü cam duvar'),
                'description' => $this->t('Panels slide open on a smooth rail', 'Panelen schuiven soepel open over een rail', 'ألواح تنزلق بسلاسة على مسار', 'Paneele gleiten leicht auf einer Schiene', 'Panneaux coulissant sur un rail fluide', 'Paneller ray üzerinde kolayca kayar'),
                'image' => self::IMG . ($front ? 'front-sliding.svg' : 'side-sliding.svg'), 'price_adjustment' => $front ? 2200 : 1650],
        ];
        $options[] = $front
            ? ['name' => $this->t('Folding glass wall', 'Glazen vouwwand', 'جدار زجاجي قابل للطي', 'Glasfaltwand', 'Paroi pliante en verre', 'Katlanır cam duvar'),
                'description' => $this->t('Opens completely, panels fold to the side', 'Volledig te openen, panelen vouwen opzij', 'يفتح بالكامل وتنطوي الألواح جانباً', 'Komplett zu öffnen, Paneele falten zur Seite', 'S’ouvre entièrement, panneaux repliés sur le côté', 'Tamamen açılır, paneller yana katlanır'),
                'image' => self::IMG . 'front-folding.svg', 'price_adjustment' => 2900]
            : ['name' => $this->t('Aluminium wall', 'Aluminium wand', 'جدار ألومنيوم', 'Aluminiumwand', 'Paroi en aluminium', 'Alüminyum duvar'),
                'description' => $this->t('Closed wall, privacy and wind protection', 'Dichte wand, privacy en windbescherming', 'جدار مغلق للخصوصية والحماية من الرياح', 'Geschlossene Wand, Sichtschutz und Windschutz', 'Paroi fermée, intimité et coupe-vent', 'Kapalı duvar, mahremiyet ve rüzgar koruması'),
                'image' => self::IMG . 'side-aluminium.svg', 'price_adjustment' => 1100];

        return $options;
    }
}
