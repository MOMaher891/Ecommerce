<div class="flex items-center gap-2 px-2">
    {{-- View Storefront Link --}}
    <a href="{{ route('home') }}"
       target="_blank"
       title="{{ app()->getLocale() === 'ar' ? 'عرض المتجر الإلكتروني' : 'View Storefront' }}"
       class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium rounded-lg text-gray-700 bg-gray-100 hover:bg-gray-200 dark:text-gray-300 dark:bg-gray-800 dark:hover:bg-gray-700 transition">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
        </svg>
        <span class="hidden sm:inline">{{ app()->getLocale() === 'ar' ? 'المتجر' : 'Storefront' }}</span>
    </a>

    {{-- Language Toggle Switcher --}}
    @if(app()->getLocale() === 'ar')
        <a href="{{ route('language.switch', 'en') }}"
           title="Switch interface language to English"
           class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold rounded-lg bg-amber-500/10 text-amber-700 dark:text-amber-300 hover:bg-amber-500/20 border border-amber-500/30 transition">
            <span class="text-sm">🇬🇧</span>
            <span>English</span>
        </a>
    @else
        <a href="{{ route('language.switch', 'ar') }}"
           title="تغيير لغة لوحة التحكم إلى العربية"
           class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold rounded-lg bg-amber-500/10 text-amber-700 dark:text-amber-300 hover:bg-amber-500/20 border border-amber-500/30 transition">
            <span class="text-sm">🇪🇬</span>
            <span>العربية</span>
        </a>
    @endif
</div>

