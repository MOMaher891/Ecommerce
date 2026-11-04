<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\Tabs\Tab;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class ManageSiteSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?string $slug = 'settings';

    protected static ?int $navigationSort = 10;

    protected static string $view = 'filament.pages.manage-site-settings';

    public ?array $data = [];

    public static function getNavigationLabel(): string
    {
        return __('Store Settings');
    }

    public static function getNavigationGroup(): ?string
    {
        return __('Shop Management');
    }

    public function getTitle(): string
    {
        return __('Store Settings & Brand Identity');
    }

    public function mount(): void
    {
        $settings = Setting::all()->pluck('value', 'key')->toArray();

        $this->form->fill([
            'site_name' => $settings['site_name'] ?? 'Minimalist Atelier',
            'site_tagline' => $settings['site_tagline'] ?? 'Luxury Ready-To-Wear • أزياء راقية وأنيقة',
            'site_logo' => $settings['site_logo'] ?? null,
            'site_favicon' => $settings['site_favicon'] ?? null,
            'currency_symbol' => $settings['currency_symbol'] ?? 'ج.م',

            'contact_email' => $settings['contact_email'] ?? 'mobamedmaher213@gmail.com',
            'contact_phone' => $settings['contact_phone'] ?? '01012345678',
            'contact_address' => $settings['contact_address'] ?? '15 شارع الجزيرة، الزمالك، القاهرة',
            'working_hours' => $settings['working_hours'] ?? 'السبت - الخميس: 10:00 ص - 10:00 م',

            'shipping_fee' => $settings['shipping_fee'] ?? '65',
            'free_shipping_threshold' => $settings['free_shipping_threshold'] ?? '1000',
            'return_window_days' => $settings['return_window_days'] ?? '14',

            'announcement_enabled' => ($settings['announcement_enabled'] ?? '1') === '1' || ($settings['announcement_enabled'] ?? true) === true,
            'announcement_text' => $settings['announcement_text'] ?? 'شحن سريع مجاني لجميع المحافظات على الطلبات أكثر من 1,000 ج.م • استخدم كود ATELIER10',
            'announcement_link' => $settings['announcement_link'] ?? '/shop',

            'instagram_url' => $settings['instagram_url'] ?? 'https://instagram.com',
            'facebook_url' => $settings['facebook_url'] ?? 'https://facebook.com',
            'tiktok_url' => $settings['tiktok_url'] ?? 'https://tiktok.com',
            'footer_copyright' => $settings['footer_copyright'] ?? 'جميع الحقوق محفوظة © Minimalist Atelier 2026',
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Tabs::make('SettingsTabs')
                    ->tabs([
                        Tab::make(__('Identity & Brand'))
                            ->icon('heroicon-o-sparkles')
                            ->schema([
                                Grid::make(2)->schema([
                                    TextInput::make('site_name')
                                        ->label(__('Store Name / Brand Name'))
                                        ->required()
                                        ->maxLength(255)
                                        ->helperText(__('This name appears in the browser title, header, and invoice emails.')),

                                    TextInput::make('site_tagline')
                                        ->label(__('Brand Tagline / Slogan'))
                                        ->maxLength(255)
                                        ->helperText(__('Short description displayed in search results and meta tags.')),
                                ]),

                                Grid::make(2)->schema([
                                    FileUpload::make('site_logo')
                                        ->label(__('Store Logo (Header)'))
                                        ->image()
                                        ->disk('public')
                                        ->directory('branding')
                                        ->visibility('public')
                                        ->openable()
                                        ->downloadable()
                                        ->helperText(__('Upload transparent PNG/SVG or high-res logo.')),

                                    FileUpload::make('site_favicon')
                                        ->label(__('Browser Favicon'))
                                        ->image()
                                        ->disk('public')
                                        ->directory('branding')
                                        ->visibility('public')
                                        ->openable()
                                        ->helperText(__('Square icon (32x32 or 64x64 px).')),
                                ]),

                                TextInput::make('currency_symbol')
                                    ->label(__('Displayed Currency Symbol'))
                                    ->default('ج.م')
                                    ->required()
                                    ->maxLength(10),
                            ]),

                        Tab::make(__('Contact & Support'))
                            ->icon('heroicon-o-phone')
                            ->schema([
                                Grid::make(2)->schema([
                                    TextInput::make('contact_email')
                                        ->label(__('Official Support Email'))
                                        ->email()
                                        ->required()
                                        ->helperText(__('Inquiries and transactional communications.')),

                                    TextInput::make('contact_phone')
                                        ->label(__('Support Phone / WhatsApp'))
                                        ->tel()
                                        ->required()
                                        ->helperText(__('Primary contact line for client service.')),
                                ]),

                                Grid::make(2)->schema([
                                    TextInput::make('contact_address')
                                        ->label(__('Atelier Physical Address / Headquarters'))
                                        ->required()
                                        ->helperText(__('Displayed in the footer and order receipts.')),

                                    TextInput::make('working_hours')
                                        ->label(__('Working Hours & Availability'))
                                        ->helperText(__('e.g. Sat - Thu: 10:00 AM - 10:00 PM')),
                                ]),
                            ]),

                        Tab::make(__('Shipping & Policies'))
                            ->icon('heroicon-o-truck')
                            ->schema([
                                Grid::make(3)->schema([
                                    TextInput::make('shipping_fee')
                                        ->label(__('Standard Courier Delivery Fee'))
                                        ->numeric()
                                        ->prefix('ج.م ')
                                        ->required()
                                        ->helperText(__('Applied to orders below the free threshold.')),

                                    TextInput::make('free_shipping_threshold')
                                        ->label(__('Free Delivery Minimum Threshold'))
                                        ->numeric()
                                        ->prefix('ج.م ')
                                        ->required()
                                        ->helperText(__('Orders above this subtotal qualify for complimentary courier delivery.')),

                                    TextInput::make('return_window_days')
                                        ->label(__('Complimentary Return Window'))
                                        ->numeric()
                                        ->suffix(__('Days'))
                                        ->required()
                                        ->helperText(__('Number of days clients can request garment exchange/return.')),
                                ]),
                            ]),

                        Tab::make(__('Announcement Bar'))
                            ->icon('heroicon-o-megaphone')
                            ->schema([
                                Toggle::make('announcement_enabled')
                                    ->label(__('Enable Announcement Bar at Top of Website'))
                                    ->default(true),

                                TextInput::make('announcement_text')
                                    ->label(__('Announcement Message'))
                                    ->maxLength(500)
                                    ->helperText(__('Promotional message visible across all public storefront pages.')),

                                TextInput::make('announcement_link')
                                    ->label(__('Announcement Click Destination URL'))
                                    ->default('/shop')
                                    ->helperText(__('Page clients land on when clicking the banner.')),
                            ]),

                        Tab::make(__('Social Media & Footer'))
                            ->icon('heroicon-o-globe-alt')
                            ->schema([
                                Grid::make(3)->schema([
                                    TextInput::make('instagram_url')
                                        ->label(__('Instagram Profile Link'))
                                        ->url(),

                                    TextInput::make('facebook_url')
                                        ->label(__('Facebook Page Link'))
                                        ->url(),

                                    TextInput::make('tiktok_url')
                                        ->label(__('TikTok Profile Link'))
                                        ->url(),
                                ]),

                                TextInput::make('footer_copyright')
                                    ->label(__('Footer Legal Copyright Text'))
                                    ->required()
                                    ->helperText(__('Displayed at the very bottom of every page.')),
                            ]),
                    ]),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $state = $this->form->getState();

        Setting::setMany($state);

        Notification::make()
            ->title(__('Site Settings Updated Successfully'))
            ->body(__('All brand details, contact information, and shipping thresholds have been saved and applied across the storefront.'))
            ->success()
            ->send();
    }
}
