<?php

namespace App\Services;

class EgyptianLocations
{
    /**
     * Complete list of Egyptian governorates and their major cities/districts in Arabic & English.
     *
     * @var array<string, array{name_ar: string, name_en: string, cities: array<int, array{name_ar: string, name_en: string}>}>
     */
    protected static array $locations = [
        'cairo' => [
            'name_ar' => 'القاهرة',
            'name_en' => 'Cairo',
            'cities' => [
                ['name_ar' => 'التجمع الخامس والقاهرة الجديدة', 'name_en' => 'New Cairo / 5th Settlement'],
                ['name_ar' => 'مدينة نصر', 'name_en' => 'Nasr City'],
                ['name_ar' => 'مصر الجديدة', 'name_en' => 'Heliopolis'],
                ['name_ar' => 'المعادي', 'name_en' => 'Maadi'],
                ['name_ar' => 'الزمالك', 'name_en' => 'Zamalek'],
                ['name_ar' => 'وسط البلد', 'name_en' => 'Downtown'],
                ['name_ar' => 'الشروق', 'name_en' => 'El Shorouk'],
                ['name_ar' => 'مدينتي', 'name_en' => 'Madinaty'],
                ['name_ar' => 'الرحاب', 'name_en' => 'Rehab City'],
                ['name_ar' => 'العاصمة الإدارية الجديدة', 'name_en' => 'New Administrative Capital'],
                ['name_ar' => 'المقطم', 'name_en' => 'Mokattam'],
                ['name_ar' => 'شبرا', 'name_en' => 'Shubra'],
                ['name_ar' => 'حلوان', 'name_en' => 'Helwan'],
                ['name_ar' => 'بدر', 'name_en' => 'Badr City'],
                ['name_ar' => 'عين شمس', 'name_en' => 'Ain Shams'],
                ['name_ar' => 'الزيتون', 'name_en' => 'Zaitoun'],
            ],
        ],
        'giza' => [
            'name_ar' => 'الجيزة',
            'name_en' => 'Giza',
            'cities' => [
                ['name_ar' => 'الشيخ زايد', 'name_en' => 'Sheikh Zayed'],
                ['name_ar' => '6 أكتوبر', 'name_en' => '6th of October'],
                ['name_ar' => 'الدقي', 'name_en' => 'Dokki'],
                ['name_ar' => 'المهندسين', 'name_en' => 'Mohandessin'],
                ['name_ar' => 'العجوزة', 'name_en' => 'Agouza'],
                ['name_ar' => 'الهرم', 'name_en' => 'Haram'],
                ['name_ar' => 'فيصل', 'name_en' => 'Faisal'],
                ['name_ar' => 'حدائق الأهرام', 'name_en' => 'Haram Gardens'],
                ['name_ar' => 'العمرانية', 'name_en' => 'Omrania'],
                ['name_ar' => 'الحوامدية', 'name_en' => 'Hawamdia'],
                ['name_ar' => 'البدرشين', 'name_en' => 'Badrasheen'],
            ],
        ],
        'alexandria' => [
            'name_ar' => 'الإسكندرية',
            'name_en' => 'Alexandria',
            'cities' => [
                ['name_ar' => 'سموحة', 'name_en' => 'Smouha'],
                ['name_ar' => 'سيدي جابر', 'name_en' => 'Sidi Gaber'],
                ['name_ar' => 'رشدي وكفر عبده', 'name_en' => 'Roushdy / Kafr Abdo'],
                ['name_ar' => 'ستانلي وجليم', 'name_en' => 'Stanley / Gleem'],
                ['name_ar' => 'لوران وجناكليس', 'name_en' => 'Loran / Gianaclis'],
                ['name_ar' => 'ميامي وسيدي بشر', 'name_en' => 'Miami / Sidi Bishr'],
                ['name_ar' => 'المندرة والمعمورة', 'name_en' => 'Mandara / Mamoura'],
                ['name_ar' => 'المنتزه والعصافرة', 'name_en' => 'Montaza / Asafra'],
                ['name_ar' => 'العجمي والهانوفيل', 'name_en' => 'Agami / Hanoville'],
                ['name_ar' => 'محرم بك', 'name_en' => 'Moharam Bek'],
                ['name_ar' => 'المنشية وبحري', 'name_en' => 'Mansheya / Bahary'],
                ['name_ar' => 'برج العرب', 'name_en' => 'Borg El Arab'],
            ],
        ],
        'dakahlia' => [
            'name_ar' => 'الدقهلية',
            'name_en' => 'Dakahlia',
            'cities' => [
                ['name_ar' => 'المنصورة', 'name_en' => 'Mansoura'],
                ['name_ar' => 'طلخا', 'name_en' => 'Talkha'],
                ['name_ar' => 'ميت غمر', 'name_en' => 'Mit Ghamr'],
                ['name_ar' => 'السنبلاوين', 'name_en' => 'Sinbillawin'],
                ['name_ar' => 'دكرنس', 'name_en' => 'Dikirnis'],
                ['name_ar' => 'بلقاس', 'name_en' => 'Belqas'],
                ['name_ar' => 'شربين', 'name_en' => 'Sherbin'],
                ['name_ar' => 'المنزلة', 'name_en' => 'Manzala'],
                ['name_ar' => 'أجا', 'name_en' => 'Aga'],
            ],
        ],
        'sharkia' => [
            'name_ar' => 'الشرقية',
            'name_en' => 'Sharkia',
            'cities' => [
                ['name_ar' => 'الزقازيق', 'name_en' => 'Zagazig'],
                ['name_ar' => 'العاشر من رمضان', 'name_en' => '10th of Ramadan'],
                ['name_ar' => 'بلبيس', 'name_en' => 'Belbeis'],
                ['name_ar' => 'منيا القمح', 'name_en' => 'Minya El Qamh'],
                ['name_ar' => 'فاقوس', 'name_en' => 'Faqous'],
                ['name_ar' => 'أبو حماد', 'name_en' => 'Abu Hammad'],
                ['name_ar' => 'ديرب نجم', 'name_en' => 'Diyarb Negm'],
                ['name_ar' => 'ههيا', 'name_en' => 'Hehya'],
            ],
        ],
        'qaliubiya' => [
            'name_ar' => 'القليوبية',
            'name_en' => 'Qaliubiya',
            'cities' => [
                ['name_ar' => 'بنها', 'name_en' => 'Banha'],
                ['name_ar' => 'شبرا الخيمة', 'name_en' => 'Shubra El Kheima'],
                ['name_ar' => 'مدينة العبور', 'name_en' => 'Obour City'],
                ['name_ar' => 'قليوب', 'name_en' => 'Qalyub'],
                ['name_ar' => 'طوخ', 'name_en' => 'Toukh'],
                ['name_ar' => 'قها', 'name_en' => 'Qaha'],
                ['name_ar' => 'القناطر الخيرية', 'name_en' => 'El Qanater El Khayreya'],
                ['name_ar' => 'الخانكة', 'name_en' => 'El Khanka'],
            ],
        ],
        'gharbiya' => [
            'name_ar' => 'الغربية',
            'name_en' => 'Gharbiya',
            'cities' => [
                ['name_ar' => 'طنطا', 'name_en' => 'Tanta'],
                ['name_ar' => 'المحلة الكبرى', 'name_en' => 'El Mahalla El Kubra'],
                ['name_ar' => 'زفتى', 'name_en' => 'Zefta'],
                ['name_ar' => 'كفر الزيات', 'name_en' => 'Kafr El Zayat'],
                ['name_ar' => 'سمنود', 'name_en' => 'Samanoud'],
                ['name_ar' => 'قطور', 'name_en' => 'Qutour'],
                ['name_ar' => 'بسيون', 'name_en' => 'Basyoun'],
            ],
        ],
        'menofia' => [
            'name_ar' => 'المنوفية',
            'name_en' => 'Menofia',
            'cities' => [
                ['name_ar' => 'شبين الكوم', 'name_en' => 'Shibin El Kom'],
                ['name_ar' => 'قويسنا', 'name_en' => 'Qwesna'],
                ['name_ar' => 'مدينة السادات', 'name_en' => 'Sadat City'],
                ['name_ar' => 'منوف', 'name_en' => 'Menouf'],
                ['name_ar' => 'أشمون', 'name_en' => 'Ashmoun'],
                ['name_ar' => 'بركة السبع', 'name_en' => 'Berket El Sabaa'],
                ['name_ar' => 'تلا', 'name_en' => 'Tala'],
            ],
        ],
        'beheira' => [
            'name_ar' => 'البحيرة',
            'name_en' => 'Beheira',
            'cities' => [
                ['name_ar' => 'دمنهور', 'name_en' => 'Damanhour'],
                ['name_ar' => 'كفر الدوار', 'name_en' => 'Kafr El Dawar'],
                ['name_ar' => 'إيتاي البارود', 'name_en' => 'Itay El Baroud'],
                ['name_ar' => 'كوم حمادة', 'name_en' => 'Kom Hamada'],
                ['name_ar' => 'رشيد', 'name_en' => 'Rashid (Rosetta)'],
                ['name_ar' => 'أبو المطامير', 'name_en' => 'Abu El Matamir'],
                ['name_ar' => 'حوش عيسى', 'name_en' => 'Housh Eissa'],
            ],
        ],
        'damietta' => [
            'name_ar' => 'دمياط',
            'name_en' => 'Damietta',
            'cities' => [
                ['name_ar' => 'مدينة دمياط', 'name_en' => 'Damietta City'],
                ['name_ar' => 'دمياط الجديدة', 'name_en' => 'New Damietta'],
                ['name_ar' => 'رأس البر', 'name_en' => 'Ras El Bar'],
                ['name_ar' => 'فارسكور', 'name_en' => 'Faraskour'],
                ['name_ar' => 'الزرقا', 'name_en' => 'El Zarqa'],
                ['name_ar' => 'كفر سعد', 'name_en' => 'Kafr Saad'],
            ],
        ],
        'port_said' => [
            'name_ar' => 'بورسعيد',
            'name_en' => 'Port Said',
            'cities' => [
                ['name_ar' => 'حي الشرق', 'name_en' => 'El Sharq'],
                ['name_ar' => 'حي العرب', 'name_en' => 'El Arab'],
                ['name_ar' => 'حي المناخ', 'name_en' => 'El Manakh'],
                ['name_ar' => 'حي الضواحي', 'name_en' => 'El Dawahi'],
                ['name_ar' => 'حي الزهور', 'name_en' => 'El Zohour'],
                ['name_ar' => 'مدينة بورفؤاد', 'name_en' => 'Port Fouad'],
            ],
        ],
        'ismailia' => [
            'name_ar' => 'الإسماعيلية',
            'name_en' => 'Ismailia',
            'cities' => [
                ['name_ar' => 'مدينة الإسماعيلية', 'name_en' => 'Ismailia City'],
                ['name_ar' => 'فايد', 'name_en' => 'Fayed'],
                ['name_ar' => 'التل الكبير', 'name_en' => 'El Tal El Kebir'],
                ['name_ar' => 'القنطرة غرب', 'name_en' => 'Qantara West'],
                ['name_ar' => 'القنطرة شرق', 'name_en' => 'Qantara East'],
                ['name_ar' => 'أبو صوير', 'name_en' => 'Abu Swir'],
            ],
        ],
        'suez' => [
            'name_ar' => 'السويس',
            'name_en' => 'Suez',
            'cities' => [
                ['name_ar' => 'حي السويس', 'name_en' => 'Suez District'],
                ['name_ar' => 'حي الأربعين', 'name_en' => 'El Arbaeen'],
                ['name_ar' => 'حي عتاقة', 'name_en' => 'Attaka'],
                ['name_ar' => 'حي فيصل', 'name_en' => 'Faisal District'],
                ['name_ar' => 'حي الجناين', 'name_en' => 'El Ganayen'],
            ],
        ],
        'kafr_el_sheikh' => [
            'name_ar' => 'كفر الشيخ',
            'name_en' => 'Kafr El Sheikh',
            'cities' => [
                ['name_ar' => 'كفر الشيخ', 'name_en' => 'Kafr El Sheikh City'],
                ['name_ar' => 'دسوق', 'name_en' => 'Desouk'],
                ['name_ar' => 'فوه', 'name_en' => 'Fouh'],
                ['name_ar' => 'بلطيم', 'name_en' => 'Baltim'],
                ['name_ar' => 'سيدي سالم', 'name_en' => 'Sidi Salem'],
                ['name_ar' => 'الحامول', 'name_en' => 'El Hamool'],
                ['name_ar' => 'بيلا', 'name_en' => 'Bila'],
            ],
        ],
        'fayoum' => [
            'name_ar' => 'الفيوم',
            'name_en' => 'Fayoum',
            'cities' => [
                ['name_ar' => 'مدينة الفيوم', 'name_en' => 'Fayoum City'],
                ['name_ar' => 'سنورس', 'name_en' => 'Sinnuris'],
                ['name_ar' => 'طامية', 'name_en' => 'Tamiya'],
                ['name_ar' => 'إطسا', 'name_en' => 'Itsa'],
                ['name_ar' => 'أبشواي', 'name_en' => 'Ibshaway'],
                ['name_ar' => 'يوسف الصديق', 'name_en' => 'Youssef El Seddik'],
            ],
        ],
        'beni_suef' => [
            'name_ar' => 'بني سويف',
            'name_en' => 'Beni Suef',
            'cities' => [
                ['name_ar' => 'بني سويف', 'name_en' => 'Beni Suef City'],
                ['name_ar' => 'بني سويف الجديدة', 'name_en' => 'New Beni Suef'],
                ['name_ar' => 'الواسطى', 'name_en' => 'El Wasty'],
                ['name_ar' => 'ناصر', 'name_en' => 'Nasser'],
                ['name_ar' => 'ببا', 'name_en' => 'Biba'],
                ['name_ar' => 'الفشن', 'name_en' => 'El Fashn'],
                ['name_ar' => 'سمسطا', 'name_en' => 'Sumusta'],
            ],
        ],
        'minya' => [
            'name_ar' => 'المنيا',
            'name_en' => 'Minya',
            'cities' => [
                ['name_ar' => 'مدينة المنيا', 'name_en' => 'Minya City'],
                ['name_ar' => 'المنيا الجديدة', 'name_en' => 'New Minya'],
                ['name_ar' => 'ملوي', 'name_en' => 'Mallawi'],
                ['name_ar' => 'بني مزار', 'name_en' => 'Beni Mazar'],
                ['name_ar' => 'مغاغة', 'name_en' => 'Maghagha'],
                ['name_ar' => 'سمالوط', 'name_en' => 'Samalut'],
                ['name_ar' => 'أبو قرقاص', 'name_en' => 'Abu Qurqas'],
                ['name_ar' => 'مطاي', 'name_en' => 'Matay'],
            ],
        ],
        'assiut' => [
            'name_ar' => 'أسيوط',
            'name_en' => 'Assiut',
            'cities' => [
                ['name_ar' => 'مدينة أسيوط', 'name_en' => 'Assiut City'],
                ['name_ar' => 'أسيوط الجديدة', 'name_en' => 'New Assiut'],
                ['name_ar' => 'ديروط', 'name_en' => 'Dairut'],
                ['name_ar' => 'منفلوط', 'name_en' => 'Manfalut'],
                ['name_ar' => 'القوصية', 'name_en' => 'El Qusiya'],
                ['name_ar' => 'أبنوب', 'name_en' => 'Abnoub'],
                ['name_ar' => 'الفتح', 'name_en' => 'El Fateh'],
                ['name_ar' => 'صدفا', 'name_en' => 'Sidfa'],
            ],
        ],
        'sohag' => [
            'name_ar' => 'سوهاج',
            'name_en' => 'Sohag',
            'cities' => [
                ['name_ar' => 'مدينة سوهاج', 'name_en' => 'Sohag City'],
                ['name_ar' => 'سوهاج الجديدة', 'name_en' => 'New Sohag'],
                ['name_ar' => 'أخميم', 'name_en' => 'Akhmim'],
                ['name_ar' => 'طهطا', 'name_en' => 'Tahta'],
                ['name_ar' => 'جرجا', 'name_en' => 'Girga'],
                ['name_ar' => 'المراغة', 'name_en' => 'Maragha'],
                ['name_ar' => 'البلينا', 'name_en' => 'Balyana'],
                ['name_ar' => 'المنشاة', 'name_en' => 'Monsha\'a'],
            ],
        ],
        'qena' => [
            'name_ar' => 'قنا',
            'name_en' => 'Qena',
            'cities' => [
                ['name_ar' => 'مدينة قنا', 'name_en' => 'Qena City'],
                ['name_ar' => 'نجع حمادي', 'name_en' => 'Nag Hammadi'],
                ['name_ar' => 'دشنا', 'name_en' => 'Dishna'],
                ['name_ar' => 'قوص', 'name_en' => 'Qus'],
                ['name_ar' => 'فرشوط', 'name_en' => 'Farshoot'],
                ['name_ar' => 'أبو تشت', 'name_en' => 'Abu Tisht'],
                ['name_ar' => 'نقادة', 'name_en' => 'Naqada'],
            ],
        ],
        'luxor' => [
            'name_ar' => 'الأقصر',
            'name_en' => 'Luxor',
            'cities' => [
                ['name_ar' => 'مدينة الأقصر', 'name_en' => 'Luxor City'],
                ['name_ar' => 'إسنا', 'name_en' => 'Esna'],
                ['name_ar' => 'أرمنت', 'name_en' => 'Armant'],
                ['name_ar' => 'الطود', 'name_en' => 'El Tod'],
                ['name_ar' => 'القرنة', 'name_en' => 'El Qarna'],
                ['name_ar' => 'الزينية', 'name_en' => 'El Zayniya'],
            ],
        ],
        'aswan' => [
            'name_ar' => 'أسوان',
            'name_en' => 'Aswan',
            'cities' => [
                ['name_ar' => 'مدينة أسوان', 'name_en' => 'Aswan City'],
                ['name_ar' => 'كوم أمبو', 'name_en' => 'Kom Ombo'],
                ['name_ar' => 'إدفو', 'name_en' => 'Edfu'],
                ['name_ar' => 'نصر النوبة', 'name_en' => 'Nasr El Nuba'],
                ['name_ar' => 'دراو', 'name_en' => 'Daraw'],
            ],
        ],
        'red_sea' => [
            'name_ar' => 'البحر الأحمر',
            'name_en' => 'Red Sea',
            'cities' => [
                ['name_ar' => 'الغردقة', 'name_en' => 'Hurghada'],
                ['name_ar' => 'الجونة', 'name_en' => 'El Gouna'],
                ['name_ar' => 'سفاجا', 'name_en' => 'Safaga'],
                ['name_ar' => 'مرسى علم', 'name_en' => 'Marsa Alam'],
                ['name_ar' => 'القصير', 'name_en' => 'El Quseir'],
                ['name_ar' => 'رأس غارب', 'name_en' => 'Ras Gharib'],
                ['name_ar' => 'سهل حشيش ومكادي', 'name_en' => 'Sahl Hasheesh / Makadi'],
            ],
        ],
        'south_sinai' => [
            'name_ar' => 'جنوب سيناء',
            'name_en' => 'South Sinai',
            'cities' => [
                ['name_ar' => 'شرم الشيخ', 'name_en' => 'Sharm El Sheikh'],
                ['name_ar' => 'دهب', 'name_en' => 'Dahab'],
                ['name_ar' => 'نويبع', 'name_en' => 'Nuweiba'],
                ['name_ar' => 'طابا', 'name_en' => 'Taba'],
                ['name_ar' => 'رأس سدر', 'name_en' => 'Ras Sedr'],
                ['name_ar' => 'طور سيناء', 'name_en' => 'El Tor'],
                ['name_ar' => 'سانت كاترين', 'name_en' => 'Saint Catherine'],
            ],
        ],
        'north_sinai' => [
            'name_ar' => 'شمال سيناء',
            'name_en' => 'North Sinai',
            'cities' => [
                ['name_ar' => 'العريش', 'name_en' => 'Arish'],
                ['name_ar' => 'بئر العبد', 'name_en' => 'Bir El Abd'],
                ['name_ar' => 'الشيخ زويد', 'name_en' => 'Sheikh Zuweid'],
                ['name_ar' => 'رفح', 'name_en' => 'Rafah'],
            ],
        ],
        'matrouh' => [
            'name_ar' => 'مطروح',
            'name_en' => 'Matrouh',
            'cities' => [
                ['name_ar' => 'مرسى مطروح', 'name_en' => 'Marsa Matrouh'],
                ['name_ar' => 'العلمين الجديدة', 'name_en' => 'New Alamein'],
                ['name_ar' => 'الساحل الشمالي', 'name_en' => 'North Coast'],
                ['name_ar' => 'الحمام', 'name_en' => 'El Hamam'],
                ['name_ar' => 'الضبعة', 'name_en' => 'El Dabaa'],
                ['name_ar' => 'سيوة', 'name_en' => 'Siwa'],
            ],
        ],
        'new_valley' => [
            'name_ar' => 'الوادي الجديد',
            'name_en' => 'New Valley',
            'cities' => [
                ['name_ar' => 'الخارجة', 'name_en' => 'El Kharga'],
                ['name_ar' => 'الداخلة', 'name_en' => 'El Dakhla'],
                ['name_ar' => 'الفرافرة', 'name_en' => 'Farafra'],
                ['name_ar' => 'باريس', 'name_en' => 'Baris'],
                ['name_ar' => 'بلاط', 'name_en' => 'Balat'],
            ],
        ],
    ];

    /**
     * Get all governorates with their cities.
     *
     * @return array<string, array{name_ar: string, name_en: string, cities: array<int, array{name_ar: string, name_en: string}>}>
     */
    public static function all(): array
    {
        return self::$locations;
    }

    /**
     * Get simplified governorates list for selects.
     *
     * @return array<string, string> Key => Display Name
     */
    public static function governoratesList(string $locale = 'ar'): array
    {
        $list = [];
        foreach (self::$locations as $key => $gov) {
            $displayName = $locale === 'ar' ? $gov['name_ar'] : $gov['name_en'];
            $list[$gov['name_ar']] = $displayName;
        }

        return $list;
    }

    /**
     * Get cities list for a given governorate (accepts either Arabic or English name or key).
     *
     * @return array<int, string>
     */
    public static function citiesFor(string $governorate, string $locale = 'ar'): array
    {
        $normalized = trim(mb_strtolower($governorate));

        foreach (self::$locations as $key => $data) {
            if (
                mb_strtolower($key) === $normalized ||
                mb_strtolower($data['name_ar']) === $normalized ||
                mb_strtolower($data['name_en']) === $normalized
            ) {
                return array_map(
                    fn ($city) => $locale === 'ar' ? $city['name_ar'] : $city['name_en'],
                    $data['cities']
                );
            }
        }

        return [];
    }

    /**
     * Check if a governorate is valid (Arabic or English).
     */
    public static function isValid(string $governorate): bool
    {
        $normalized = trim(mb_strtolower($governorate));

        foreach (self::$locations as $key => $data) {
            if (
                mb_strtolower($key) === $normalized ||
                mb_strtolower($data['name_ar']) === $normalized ||
                mb_strtolower($data['name_en']) === $normalized
            ) {
                return true;
            }
        }

        return false;
    }

    /**
     * Format an amount in Egyptian Pounds according to current or specified locale.
     */
    public static function currency(float|int|string|null $amount, ?string $locale = null): string
    {
        $num = (float) ($amount ?? 0);
        $locale = $locale ?? app()->getLocale();
        $formatted = number_format($num, fmod($num, 1.0) !== 0.0 ? 2 : 0);

        return $locale === 'ar' ? "{$formatted} ج.م" : "EGP {$formatted}";
    }

    /**
     * Get flattened list of all valid governorate names (Arabic + English).
     *
     * @return array<int, string>
     */
    public static function allNames(): array
    {
        $names = [];
        foreach (self::$locations as $data) {
            $names[] = $data['name_ar'];
            $names[] = $data['name_en'];
        }

        return $names;
    }
}
