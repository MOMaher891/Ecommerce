<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&family=Cinzel:wght@500;700&display=swap" rel="stylesheet">
<style>
    @if(app()->getLocale() === 'ar')
    :root, body, html, .fi-body, .fi-sidebar, .fi-topbar, .fi-main, button, input, select, textarea, .fi-header-heading, .fi-section-header-heading {
        font-family: 'Cairo', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
    }
    @endif
    .fi-logo {
        font-family: 'Cinzel', serif !important;
        letter-spacing: 0.1em;
        font-weight: 700;
    }
</style>

