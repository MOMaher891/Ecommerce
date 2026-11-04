<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            // General & Identity
            'site_name' => 'Minimalist Atelier',
            'site_tagline' => 'Luxury Ready-To-Wear • أزياء راقية وأنيقة',
            'site_logo' => null,
            'site_favicon' => null,
            'currency_symbol' => 'ج.م',

            // Contact & Support
            'contact_email' => 'mobamedmaher213@gmail.com',
            'contact_phone' => '01012345678',
            'contact_address' => '15 شارع الجزيرة، الزمالك، القاهرة',
            'working_hours' => 'السبت - الخميس: 10:00 ص - 10:00 م',

            // Shipping & Commerce
            'shipping_fee' => '65',
            'free_shipping_threshold' => '1000',
            'return_window_days' => '14',

            // Announcement Bar
            'announcement_enabled' => '1',
            'announcement_text' => 'شحن سريع مجاني لجميع المحافظات على الطلبات أكثر من 1,000 ج.م • استخدم كود ATELIER10',
            'announcement_link' => '/shop',

            // Social & Legal
            'instagram_url' => 'https://instagram.com',
            'facebook_url' => 'https://facebook.com',
            'tiktok_url' => 'https://tiktok.com',
            'footer_copyright' => 'جميع الحقوق محفوظة © Minimalist Atelier 2026',
        ];

        Setting::setMany($defaults);
    }
}
