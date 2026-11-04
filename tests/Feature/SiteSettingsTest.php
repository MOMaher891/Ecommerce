<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiteSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_setting_model_and_helper_work_with_cache(): void
    {
        Setting::set('test_brand', 'Antigravity Couture');

        $this->assertEquals('Antigravity Couture', setting('test_brand'));
        $this->assertEquals('default_val', setting('non_existent', 'default_val'));
    }

    public function test_admin_can_access_settings_page_in_arabic_and_english(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin_settings@gmail.com',
            'role' => 'admin',
        ]);

        // Arabic check
        $responseAr = $this->actingAs($admin)
            ->withSession(['locale' => 'ar'])
            ->get('/admin/settings');

        $responseAr->assertStatus(200);
        $responseAr->assertSee('إعدادات المتجر');

        // English check
        $responseEn = $this->actingAs($admin)
            ->withSession(['locale' => 'en'])
            ->get('/admin/settings');

        $responseEn->assertStatus(200);
        $responseEn->assertSee('Store Settings');
    }

    public function test_storefront_reflects_custom_site_name_and_announcement(): void
    {
        Setting::set('site_name', 'Maison Royale');
        Setting::set('announcement_text', 'Exclusive Winter Gala Discount 20%');
        Setting::set('announcement_enabled', true);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Maison Royale');
        $response->assertSee('Exclusive Winter Gala Discount 20%');
    }
}
