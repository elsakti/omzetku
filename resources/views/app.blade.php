<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description"
        content="Platform pencatatan omset dan manajemen program Sekolah Pencetak Wirausaha (SPW). Monitoring real-time untuk sekolah, guru, dan siswa.">
    <meta name="theme-color" content="#FFCD43">
    {{-- Inline script to detect system dark mode preference and apply it immediately --}}
    {{-- Inline script to detect system dark mode preference and apply it immediately --}}
    {{-- 
    <script>
        (function() {
            const appearance = '{{ $appearance ?? 'system' }}';

            if (appearance === 'system') {
                const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

                if (prefersDark) {
                    document.documentElement.classList.add('dark');
                }
            }
        })();
    </script> 
    --}}

    {{-- Inline style to set the HTML background color based on our theme in app.css --}}

    <title inertia>{{ config('app.name', 'Laravel') }}</title>

    <link rel="icon" href="{{ asset('mini-omzetku-icon.webp') }}" sizes="any">
    <link rel="icon" href="{{ asset('mini-omzetku-icon.webp') }}" type="image/webp">
    <link rel="apple-touch-icon" href="{{ asset('mini-omzetku-icon.webp') }}">

    <!-- Preconnect to Font Origins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <!-- Optimized Font Loading (Non-blocking) -->
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@500;600;700;800&display=swap"
        rel="stylesheet" media="print" onload="this.media='all'">
    <noscript>
        <link
            href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@500;600;700;800&display=swap"
            rel="stylesheet">
    </noscript>

    <!-- Critical CSS (Inlined & Minified) -->
    <!-- Critical CSS (Inlined & Minified) -->
    {{-- 
        <style>
        :root{--primary:#FFCD43;--primary-hover:#E6B93D;--primary-light:#FFF3D1;--secondary:#1D65A6;--secondary-hover:#16528A;--secondary-light:#E8F4FC;--background:#F4F4F4;--surface:#FFFFFF;--text-primary:#1A1A2E;--text-secondary:#4A4A68;--text-muted:#646478;--border:#E0E0E8;--success:#22C55E;--warning:#F59E0B;--font-heading:'Poppins',sans-serif;--font-body:'Inter',-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif;--container-max:1200px;--header-height:70px;--border-radius:8px;--border-radius-lg:16px;--shadow-sm:0 1px 2px rgba(0,0,0,0.05);--shadow-md:0 4px 6px rgba(0,0,0,0.07);--shadow-lg:0 10px 25px rgba(0,0,0,0.1);--shadow-xl:0 20px 40px rgba(0,0,0,0.12);--transition-base:250ms ease;--transition-bounce:500ms cubic-bezier(0.68,-0.55,0.265,1.55)}*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}html{scroll-behavior:smooth;font-size:100%}body{font-family:var(--font-body);background-color:var(--background);color:var(--text-primary);line-height:1.6;overflow-x:hidden}img,svg{max-width:100%;display:block}a{text-decoration:none;color:inherit;transition:color var(--transition-base)}ul{list-style:none}.container{width:100%;max-width:var(--container-max);margin:0 auto;padding:0 1.5rem}.text-center{text-align:center}.text-white{color:white}.sr-only{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border-width:0}h1,h2,h3,h4{font-family:var(--font-heading);color:var(--text-primary);font-weight:700;line-height:1.2}p{color:var(--text-secondary)}.highlight-text{color:var(--secondary);position:relative;z-index:1}.highlight-text::after{content:'';position:absolute;bottom:2px;left:0;width:100%;height:12px;background-color:var(--primary-light);z-index:-1;opacity:.7}.btn{display:inline-flex;align-items:center;justify-content:center;padding:.75rem 1.5rem;border-radius:var(--border-radius);font-weight:600;font-size:1rem;cursor:pointer;transition:transform var(--transition-base),box-shadow var(--transition-base),background-color var(--transition-base);border:none;font-family:var(--font-heading)}.btn:active{transform:scale(.98)}.btn-primary{background-color:var(--primary);color:var(--text-primary)}.btn-primary:hover{background-color:var(--primary-hover);box-shadow:0 4px 12px rgba(255,205,67,.4);transform:translateY(-2px)}.btn-secondary{background-color:transparent;color:var(--text-primary);border:1px solid var(--border)}.btn-secondary:hover{border-color:var(--text-primary);background-color:rgba(0,0,0,.02)}.btn-lg{padding:1rem 2rem;font-size:1.125rem}.navbar{position:fixed;top:0;left:0;width:100%;height:var(--header-height);background-color:var(--surface);z-index:1000;transition:box-shadow var(--transition-base)}.navbar.scrolled{box-shadow:var(--shadow-sm)}.navbar-container{height:100%;display:flex;align-items:center;justify-content:space-between}.logo{display:flex;align-items:center;gap:.5rem;font-weight:800;font-size:1.25rem;font-family:var(--font-heading)}.logo-icon{display:flex;align-items:center;justify-content:center;width:36px;height:36px;background-color:var(--primary);border-radius:8px;color:var(--text-primary)}.nav-links{display:flex;align-items:center;gap:2rem}.nav-link{font-weight:500;color:var(--text-secondary);font-size:.95rem}.nav-link:hover{color:var(--text-primary)}.mobile-menu-btn{display:none;background:none;border:none;cursor:pointer;padding:.5rem}.hamburger{display:block;width:24px;height:2px;background-color:var(--text-primary);position:relative;transition:background-color var(--transition-base)}.hamburger::before,.hamburger::after{content:'';position:absolute;width:24px;height:2px;background-color:var(--text-primary);transition:transform var(--transition-base),top var(--transition-base)}.hamburger::before{top:-8px}.hamburger::after{top:8px}.hero-section{padding-top:calc(var(--header-height) + 4rem);padding-bottom:4rem;overflow:hidden}.hero-container{display:grid;grid-template-columns:1fr;gap:3rem;align-items:center}.hero-headline{font-size:2.5rem;margin-bottom:1.5rem;letter-spacing:-.02em}.hero-subheadline{font-size:1.125rem;margin-bottom:2.5rem;max-width:500px}.hero-actions{display:flex;gap:1rem;flex-wrap:wrap}.hero-visual{position:relative;display:flex;justify-content:center}.hero-card{background:var(--surface);border-radius:var(--border-radius-lg);box-shadow:var(--shadow-xl);padding:1.5rem;width:100%;max-width:400px;position:relative;z-index:2;border:1px solid var(--border)}.card-header{display:flex;gap:6px;margin-bottom:1.5rem}.dot{width:10px;height:10px;border-radius:50%}.red{background-color:#FF5F56}.yellow{background-color:#FFBD2E}.green{background-color:#27C93F}.card-body-visual{display:flex;flex-direction:column;gap:1.5rem}.chart-mockup{display:flex;align-items:flex-end;gap:12px;height:100px;padding-bottom:10px;border-bottom:2px solid var(--background)}.bar{width:20%;background-color:var(--secondary-light);border-radius:4px 4px 0 0}.bar-1{height:40%}.bar-2{height:60%}.bar-3{height:50%}.bar-4{height:80%;background-color:var(--secondary)}.stats-mockup{display:flex;flex-direction:column;gap:8px}.stat-line{height:10px;background-color:var(--background);border-radius:4px;width:100%}.w-70{width:70%}.abstract-shape{position:absolute;border-radius:50%;z-index:1}.shape-1{width:200px;height:200px;background-color:var(--primary-light);top:-40px;right:-40px;opacity:.5}.shape-2{width:150px;height:150px;background-color:var(--secondary-light);bottom:-30px;left:-30px;opacity:.6}.floating-badge{position:absolute;background:var(--surface);padding:.75rem 1.25rem;border-radius:50px;box-shadow:var(--shadow-lg);display:flex;align-items:center;gap:.5rem;font-weight:700;font-size:.875rem;bottom:20px;right:-20px;z-index:3;border:1px solid var(--border);font-family:var(--font-heading)}.fade-in-up{opacity:0;transform:translateY(30px);transition:opacity .8s ease-out,transform .8s ease-out}.fade-in-up.visible{opacity:1;transform:translateY(0)}.delay-100{transition-delay:100ms}.delay-200{transition-delay:200ms}.delay-300{transition-delay:300ms}@media (min-width:768px){.hero-container{grid-template-columns:1.2fr 1fr}.hero-headline{font-size:3.5rem}}@media (min-width:992px){.mobile-menu-btn{display:none}.nav-links{position:static;flex-direction:row;background:none;padding:0;width:auto;height:auto;box-shadow:none;transform:none;opacity:1;visibility:visible}}@media (max-width:991px){.nav-links{position:absolute;top:var(--header-height);left:0;width:100%;background-color:var(--surface);flex-direction:column;padding:2rem;box-shadow:var(--shadow-lg);transform:translateY(-20px);opacity:0;visibility:hidden;transition:all var(--transition-base)}.nav-links.active{transform:translateY(0);opacity:1;visibility:visible}.mobile-menu-btn{display:block}.mobile-menu-btn.active .hamburger{background-color:transparent}.mobile-menu-btn.active .hamburger::before{transform:rotate(45deg);top:0}.mobile-menu-btn.active .hamburger::after{transform:rotate(-45deg);top:0}.nav-cta{width:100%;text-align:center}}
        </style> 
        --}}
    <!-- Load Remaining CSS Asynchronously -->
    {{-- 
        <link rel="preload" href="/style.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
        <noscript>
            <link rel="stylesheet" href="/style.css">
        </noscript> 
        --}}

    @vite(['resources/js/app.ts', "resources/js/pages/{$page['component']}.vue"])
    @inertiaHead
</head>

<body class="font-sans antialiased">
    @inertia
</body>

</html>
