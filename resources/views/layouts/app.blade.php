<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'KS Oficina')</title>
    <meta name="description" content="@yield('description', 'KS Oficina - Especialistas em manutenção exclusiva para Land Rover e Jaguar e serviços automotivos em CURITIBA.')">
    <meta name="keywords" content="@yield('keywords', 'Land Rover, Jaguar, oficina mecânica, manutenção automotiva, serviço especializado Land Rover Jaguar, CURITIBA')">
    <meta property="og:title" content="@yield('title', 'KS Oficina')">
    <meta property="og:description" content="@yield('description', 'KS Oficina - Especialistas em manutenção exclusiva para Land Rover e Jaguar.')">
    <meta property="og:type" content="website">
    <link rel="canonical" href="{{ request()->url() }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Michroma&family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Schema.org Structured Data -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Organization",
        "name": "KS Oficina",
        "description": "Especialistas em manutenção exclusiva de Land Rover e Jaguar em CURITIBA",
        "image": "{{ asset('logo-ks.png') }}",
        "url": "{{ config('app.url') }}",
        "telephone": "+5541998955302",
        "address": {
            "@type": "PostalAddress",
            "streetAddress": "CURITIBA",
            "addressRegion": "PR",
            "addressCountry": "BR"
        },
        "sameAs": [
            "https://www.instagram.com/ksoficinalandrover?igsh=NWN2enAzamp2cncz"
        ],
        "areaServed": [
            "CURITIBA",
            "PR"
        ]
    }
    </script>

    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "LocalBusiness",
        "name": "KS Oficina - Especialistas em Land Rover & Jaguar",
        "image": "{{ asset('logo-ks.png') }}",
        "description": "Manutenção especializada, diagnóstico avançado e reparo exclusivo de Land Rover e Jaguar",
        "address": {
            "@type": "PostalAddress",
            "addressRegion": "PR",
            "addressCountry": "BR"
        },
        "telephone": "+5541998955302",
        "priceRange": "R$ R$ R$",
        "openingHoursSpecification": [
            {
                "@type": "OpeningHoursSpecification",
                "dayOfWeek": ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday"],
                "opens": "08:00",
                "closes": "18:00"
            },
            {
                "@type": "OpeningHoursSpecification",
                "dayOfWeek": "Saturday",
                "opens": "08:00",
                "closes": "13:00"
            }
        ]
    }
    </script>
    @yield('schema')
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* ===== COLOR SYSTEM ===== */
        :root {
            /* Primary - Green (Actions only) */
            --cta-green: #2ecf4f;
            --cta-green-hover: #2ecf4f;
            --cta-green-shadow: rgba(46, 207, 79, 0.15);
            
            /* Premium Brand Colors */
            --brand-navy: #1a3a52;
            --brand-gold: #d4af37;
            --brand-gold-warm: #e8a000;
            
            /* Backgrounds - Warmer, more premium */
            --bg-primary: #f9f9f9;
            --bg-secondary: #f2f2f2;
            --bg-tertiary: #ececec;
            --bg-white: #FFFFFF;
            
            /* Section Backgrounds - Alternating for rhythm */
            --section-bg-normal: #f9f9f9;
            --section-bg-alt: #FFFFFF;
            
            /* Text */
            --text-primary: #1a1a1a;
            --text-secondary: #3a3a3a;
            --text-tertiary: #555555;
            --text-light: #888888;
            --text-white: #FFFFFF;
            
            /* Accents */
            --border-light: #d0d0d0;
            --border-dark: #a8a8a8;
            --border-gold: #d4af37;
            --shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.08);
            --shadow-md: 0 8px 20px rgba(0, 0, 0, 0.12);
            --shadow-lg: 0 16px 40px rgba(46, 207, 79, 0.12);
            
            /* Spacing Scale (8px base unit) */
            --space-xs: 8px;
            --space-sm: 16px;
            --space-md: 24px;
            --space-lg: 32px;
            --space-xl: 40px;
            --space-2xl: 48px;
            --space-3xl: 56px;
            --space-4xl: 64px;
            --space-5xl: 80px;
            --space-6xl: 96px;
            
            /* Section Spacing - Optimized Density */
            --section-padding-top: 60px;
            --section-padding-bottom: 60px;
            --section-margin-bottom: 0;
            --section-gap: 40px;
            --grid-gap: 24px;
            
            /* Card Spacing - Slightly Tighter */
            --card-padding: 32px 28px;
            --card-padding-mobile: 28px 22px;
            --card-border-radius: 12px;
            --card-gap: 16px;
            
            /* Container - Optimized for density */
            --container-padding-x: 36px;
            --container-padding-mobile: 20px;
            --container-max-width: 1300px;
        }

        html {
            scroll-behavior: smooth;
            overflow-x: hidden;
        }

        @media (prefers-reduced-motion: reduce) {
            html {
                scroll-behavior: auto;
            }
        }

        body {
            font-family: 'Prompt', sans-serif;
            color: var(--text-secondary);
            line-height: 1.6;
            background-color: var(--bg-primary);
            overflow-x: hidden;
            width: 100%;
        }

        img,
        svg,
        video,
        canvas {
            max-width: 100%;
            height: auto;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Michroma', sans-serif;
            color: #1a1a1a;
            font-weight: 700;
        }

        /* ===== TYPOGRAPHY SCALE (1.2:1 ratio) ===== */
        h1 {
            font-size: 42px;
            line-height: 1.3;
            letter-spacing: 0.4px;
            margin: 40px 0 20px 0;
            font-weight: 580;
        }

        h2 {
            font-size: 34px;
            line-height: 1.35;
            letter-spacing: 0.3px;
            margin: 35px 0 18px 0;
            font-weight: 560;
        }

        h3 {
            font-size: 26px;
            line-height: 1.4;
            letter-spacing: 0.2px;
            margin: 28px 0 14px 0;
            font-weight: 540;
        }

        h4 {
            font-size: 20px;
            line-height: 1.42;
            letter-spacing: 0.25px;
            margin: 20px 0 10px 0;
            font-weight: 520;
        }

        h5 {
            font-size: 17px;
            line-height: 1.45;
            letter-spacing: 0.35px;
            margin: 16px 0 8px 0;
            font-weight: 520;
        }

        h6 {
            font-size: 14px;
            line-height: 1.5;
            letter-spacing: 0.45px;
            margin: 12px 0 6px 0;
            text-transform: uppercase;
            font-weight: 520;
        }

        .subtitle,
        [class*="subtitle"] {
            font-family: 'Prompt', sans-serif;
        }

        [class*="title"]:not([class*="subtitle"]),
        .title {
            font-family: 'Michroma', sans-serif;
        }

        /* ===== PARAGRAPH STYLES ===== */
        p {
            font-size: 15px;
            line-height: 1.7;
            letter-spacing: 0.4px;
            margin-bottom: 16px;
            color: var(--text-secondary);
        }

        /* ===== SMALL TEXT ===== */
        small, .small-text {
            font-size: 12px;
            line-height: 1.5;
            letter-spacing: 0.3px;
            color: var(--text-tertiary);
        }

        /* ===== LINKS ===== */
        a {
            color: var(--cta-green);
            text-decoration: none;
            transition: opacity 0.3s ease;
        }

        a:hover {
            opacity: 0.85;
        }

        a:focus {
            outline: 3px solid var(--cta-green);
            outline-offset: 2px;
            border-radius: 2px;
        }

        /* ===== SKIP NAVIGATION LINK ===== */
        .skip-to-main {
            position: absolute;
            top: -50px;
            left: 0;
            background: var(--cta-green);
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            z-index: 100;
            border-radius: 0 0 4px 0;
            font-weight: 600;
        }

        .skip-to-main:focus {
            top: 0;
        }

        /* ===== CTA BUTTON STYLES ===== */
        .btn-cta-primary {
            background: linear-gradient(135deg, var(--cta-green) 0%, var(--cta-green) 100%);
            color: white;
            padding: 16px 50px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            border: none;
            box-shadow: 0 8px 25px rgba(46, 207, 79, 0.35);
            cursor: pointer;
            font-size: 16px;
            letter-spacing: 0.8px;
            white-space: nowrap;
        }

        .btn-cta-primary:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 35px rgba(46, 207, 79, 0.5);
        }

        .btn-cta-primary:focus {
            outline: 3px solid var(--cta-green);
            outline-offset: 2px;
        }

        .btn-cta-primary:active {
            transform: translateY(-2px);
        }

        .btn-cta-secondary {
            background-color: var(--bg-primary);
            color: var(--cta-green);
            border: 2px solid var(--cta-green);
            padding: 14px 42px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.3s ease;
            cursor: pointer;
            font-size: 14px;
            letter-spacing: 0.5px;
        }

        .btn-cta-secondary:hover {
            background-color: var(--cta-green);
            color: white;
        }

        /* ===== LISTS ===== */
        ul, ol {
            margin-bottom: 16px;
            padding-left: 20px;
        }

        ul li, ol li {
            margin-bottom: 8px;
            line-height: 1.6;
        }

        /* ===== REPRONSIVE TYPOGRAPHY ===== */
        @media (max-width: 768px) {
            h1 {
                font-size: 34px;
            }

            h2 {
                font-size: 28px;
            }

            h3 {
                font-size: 22px;
            }

            h4 {
                font-size: 18px;
            }

            h5 {
                font-size: 16px;
            }

            h6 {
                font-size: 13px;
            }

            p {
                font-size: 14px;
            }
        }

        @media (max-width: 480px) {
            h1 {
                font-size: 26px;
            }

            h2 {
                font-size: 22px;
            }

            h3 {
                font-size: 18px;
            }

            p {
                font-size: 13px;
            }
        }

        /* ===== SECTION STRUCTURE ===== */
        /* Standardized section container for cohesive layout */
        .section {
            padding: var(--section-padding-top) var(--container-padding-x) var(--section-padding-bottom);
            margin-bottom: var(--section-margin-bottom);
            position: relative;
        }

        /* Alternating section backgrounds */
        .section:nth-child(odd) {
            background-color: var(--section-bg-normal);
        }

        .section:nth-child(even) {
            background-color: var(--section-bg-alt);
        }

        /* Hero section excluded from alternation */
        .hero-premium {
            margin-bottom: 0 !important;
        }

        /* Premium section header - standardized layout */
        .section-header {
            text-align: center;
            margin-bottom: var(--space-5xl);
        }

        .section-header h1,
        .section-header h2 {
            margin-bottom: var(--space-md);
            position: relative;
            padding-bottom: var(--space-lg);
            border-bottom: 3px solid var(--brand-gold);
        }

        /* Decorative element under titles */
        .section-header h1::after,
        .section-header h2::after {
            content: '';
            position: absolute;
            bottom: -3px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background: linear-gradient(90deg, transparent 0%, var(--brand-gold) 50%, transparent 100%);
            border-radius: 2px;
            box-shadow: 0 2px 8px rgba(212, 175, 55, 0.2);
        }

        .section-header p {
            color: var(--text-secondary);
            font-size: 15px;
            font-weight: 400;
            max-width: 650px;
            margin: var(--space-md) auto 0;
            line-height: 1.7;
        }

        /* Unified grid container */
        .grid-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: var(--grid-gap);
            margin-top: var(--space-4xl);
        }

        /* Card styling unified */
        .card {
            background: var(--bg-white);
            border-radius: var(--card-border-radius);
            padding: var(--card-padding);
            box-shadow: var(--shadow-sm), var(--shadow-md);
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            border: 1px solid var(--border-light);
            display: flex;
            flex-direction: column;
            gap: var(--card-gap);
        }

        .card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-sm), var(--shadow-lg);
            border-color: var(--cta-green);
        }

        /* CTA Container - unified Spacing */
        .cta-container {
            text-align: center;
            margin-top: var(--space-5xl);
            padding-top: var(--space-4xl);
            border-top: 2px solid var(--brand-gold);
        }

        /* Mobile Responsive Improvements */
        @media (max-width: 768px) {
            :root {
                --container-padding-x: 20px;
                --section-padding-top: 50px;
                --section-padding-bottom: 50px;
                --grid-gap: 20px;
            }

            .section {
                padding: 50px var(--container-padding-mobile) 50px;
            }

            .section-header {
                margin-bottom: var(--space-4xl);
            }
            
            .section-header h1::after,
            .section-header h2::after {
                width: 60px;
                height: 2px;
            }

            .grid-container {
                grid-template-columns: 1fr;
                gap: 20px;
                margin-top: var(--space-3xl);
            }

            .card {
                padding: var(--card-padding-mobile);
            }

            .cta-container {
                margin-top: var(--space-4xl);
                padding-top: var(--space-3xl);
            }

            .footer-content {
                grid-template-columns: 1fr;
                gap: 20px;
            }
        }

        @media (max-width: 480px) {
            .section {
                padding: 50px var(--container-padding-mobile) 50px;
            }

            .section-header {
                margin-bottom: var(--space-3xl);
            }

            .section-header h1::after,
            .section-header h2::after {
                width: 50px;
                height: 2px;
            }

            .grid-container {
                gap: 20px;
                margin-top: var(--space-3xl);
            }
        }

        /* ===== HEADER ===== */
        .header {
            background-color: var(--bg-primary);
            color: var(--text-primary);
            padding: 0;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            border-bottom: 1px solid var(--border-light);
            position: fixed;
            left: 0;
            width: 100%;
            top: 0;
            z-index: 1200;
        }

        .header-top {
            background-color: var(--bg-secondary);
            padding: 10px 0;
            font-size: 13px;
            color: var(--text-tertiary);
            font-family: 'Segoe UI', 'Helvetica Neue', Arial, sans-serif;
        }

        .header-top .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header-top a {
            color: var(--cta-green);
            text-decoration: none;
            font-weight: 500;
            transition: opacity 0.3s ease;
        }

        .header-top a:hover {
            opacity: 0.8;
        }

        .container {
            max-width: var(--container-max-width, 1300px);
            margin: 0 auto;
            padding: 0 var(--container-padding-x);
            width: 100%;
        }

        .header-main {
            padding: 18px 0;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 40px;
        }

        .logo {
            display: flex;
            align-items: center;
            text-decoration: none;
            transition: opacity 0.3s ease;
            flex-shrink: 0;
        }

        .logo:hover {
            opacity: 0.85;
        }

        .logo img {
            height: 55px;
            width: auto;
            display: block;
        }

        /* ===== NAVIGATION ===== */
        .nav {
            display: flex;
            gap: 35px;
            align-items: center;
            flex: 1;
            justify-content: flex-end;
        }

        .nav a {
            color: var(--text-primary);
            text-decoration: none;
            font-weight: 500;
            font-size: 14px;
            letter-spacing: 0.5px;
            font-family: 'Segoe UI', 'Helvetica Neue', Arial, sans-serif;
            transition: all 0.3s ease;
            position: relative;
        }

        .nav a:not(.instagram-link):not(.cart-icon)::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--cta-green);
            transition: width 0.3s ease;
        }

        .nav a:not(.instagram-link):not(.cart-icon):hover::after {
            width: 100%;
        }

        /* ===== ACTIVE LINK STATE ===== */
        .nav a:not(.instagram-link):not(.cart-icon).active {
            color: var(--cta-green);
            font-weight: 600;
        }

        .nav a:not(.instagram-link):not(.cart-icon).active::after {
            width: 100%;
        }

        .nav a.instagram-link {
            color: var(--text-primary);
            font-size: 18px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
        }

        .nav a.instagram-link:hover {
            color: #E4405F;
            transform: scale(1.15);
        }

        .cart-icon {
            position: relative;
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--text-primary);
            text-decoration: none;
            font-weight: 500;
            font-size: 14px;
            letter-spacing: 0.5px;
            font-family: 'Segoe UI', 'Helvetica Neue', Arial, sans-serif;
            transition: opacity 0.3s ease;
        }

        .cart-icon:hover {
            opacity: 0.8;
        }
        .cart-icon.active {
            color: var(--cta-green);
            font-weight: 700;
        }
        .cart-count {
            background-color: var(--cta-green);
            color: white;
            border-radius: 50%;
            padding: 3px 7px;
            font-size: 11px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 22px;
            height: 22px;
        }

        /* ===== MAIN CONTENT ===== */
        .main-content {
            min-height: calc(100vh - 300px);
            padding: 126px 0 0;
            background-color: var(--bg-primary);
        }

        .main-content .container {
            position: relative;
            width: 100%;
            max-width: 1300px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* ===== FOOTER ===== */
        .footer {
            background-color: #1f1f1f;
            color: var(--text-light);
            padding: var(--section-padding-top) 0 var(--space-lg);
            margin-top: var(--space-5xl);
            border-top: 2px solid var(--brand-gold);
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: var(--grid-gap);
            margin-bottom: var(--space-lg);
        }

        .footer h3 {
            color: var(--text-white);
            margin-bottom: var(--space-md);
            font-size: 16px;
            letter-spacing: 0.35px;
            font-weight: 600;
        }

        .footer p {
            color: var(--text-light);
            margin-bottom: var(--space-sm);
            font-size: 14px;
            line-height: 1.6;
        }

        .footer a {
            color: var(--text-light);
            text-decoration: none;
            display: inline-block;
            margin-bottom: var(--space-sm);
            font-size: 14px;
            transition: color 0.3s ease;
        }

        .footer a:hover {
            color: var(--cta-green);
        }

        .footer-bottom {
            text-align: center;
            padding-top: var(--space-lg);
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: #777;
            font-size: 13px;
        }

        /* ===== ALERTS ===== */
        .alert {
            padding: 15px 20px;
            margin-bottom: 20px;
            border-radius: 8px;
            border-left: 4px solid;
            font-weight: 500;
        }

        .alert-success {
            background-color: #f0f8f4;
            color: #1e5631;
            border-color: var(--cta-green);
        }

        .alert-error {
            background-color: #fef5f5;
            color: #c5192d;
            border-color: #ff6b6b;
        }

        /* ===== MOBILE MENU ===== */
        .mobile-menu-toggle {
            display: none;
            background-color: var(--bg-white);
            border: 1px solid var(--border-light);
            color: var(--text-primary);
            cursor: pointer;
            width: 44px;
            height: 44px;
            border-radius: 8px;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            gap: 5px;
            padding: 0;
        }

        .mobile-menu-toggle .bar {
            width: 22px;
            height: 2px;
            background-color: var(--text-primary);
            border-radius: 2px;
            transition: all 0.25s ease;
        }

        .mobile-menu-toggle[aria-expanded="true"] .bar:nth-child(1) {
            transform: translateY(7px) rotate(45deg);
        }

        .mobile-menu-toggle[aria-expanded="true"] .bar:nth-child(2) {
            opacity: 0;
        }

        .mobile-menu-toggle[aria-expanded="true"] .bar:nth-child(3) {
            transform: translateY(-7px) rotate(-45deg);
        }

        /* ===== FLOATING WHATSAPP ===== */
        .floating-whatsapp {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 65px;
            height: 65px;
            background-color: var(--cta-green);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            box-shadow: 0 6px 24px rgba(46, 207, 79, 0.35);
            z-index: 999;
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
            border: none;
            cursor: pointer;
            text-decoration: none;
        }

        .floating-whatsapp:hover {
            transform: scale(1.12) translateY(-5px);
            box-shadow: 0 8px 32px rgba(46, 207, 79, 0.45);
        }

        .floating-whatsapp:active {
            transform: scale(1.05);
        }

        .floating-whatsapp svg {
            filter: drop-shadow(0 1px 2px rgba(0, 0, 0, 0.15));
        }

        /* ===== REPRONSIVE ===== */
        @media (max-width: 912px) {
            .header-content {
                gap: 20px;
            }

            .nav {
                gap: 20px;
                flex-wrap: wrap;
            }
        }

        @media (max-width: 768px) {
            .header-main {
                padding: 12px 0;
            }

            .header-content {
                flex-direction: row;
                gap: 12px;
                flex-wrap: wrap;
            }

            .nav {
                display: none;
                flex-direction: column;
                width: 100%;
                gap: 15px;
                justify-content: center;
                align-items: center;
                padding: 16px 0 6px;
            }

            .nav.is-open {
                display: flex;
            }

            .footer-content {
                grid-template-columns: 1fr;
                gap: 30px;
            }

            .mobile-menu-toggle {
                display: flex;
            }

            .floating-whatsapp {
                bottom: 20px;
                right: 20px;
                width: 55px;
                height: 55px;
            }

            .floating-whatsapp svg {
                width: 28px;
                height: 28px;
            }

            .main-content {
                padding-top: 72px;
            }
        }

        @media (max-width: 430px) {
            .container {
                padding: 0 14px;
            }

            .header-top {
                padding: 8px 0;
            }

            .logo img {
                height: 46px;
            }

            .nav a {
                font-size: 13px;
            }

            .cart-icon {
                font-size: 13px;
                gap: 6px;
            }

            .floating-whatsapp {
                width: 50px;
                height: 50px;
                right: 14px;
                bottom: 14px;
            }

            .floating-whatsapp svg {
                width: 24px;
                height: 24px;
            }

            .main-content {
                padding-top: 68px;
            }
        }

        @media (max-width: 991px) {
            .container {
                padding: 0 20px;
            }

            .header-content {
                gap: 12px;
            }
        }

        @media (max-width: 767px) {
            body.menu-open {
                overflow: hidden;
            }

            .header-top {
                display: none;
            }

            .header-main {
                padding: 10px 0;
            }

            .header-content {
                position: relative;
                flex-wrap: nowrap;
                align-items: center;
            }

            .logo img {
                height: 48px;
            }

            .nav {
                position: absolute;
                top: calc(100% + 8px);
                left: 0;
                right: 0;
                border-top: 1px solid var(--border-light);
                margin-top: 0;
                padding: 12px 14px;
                background: var(--bg-white);
                border: 1px solid var(--border-light);
                border-radius: 12px;
                box-shadow: 0 12px 24px rgba(0, 0, 0, 0.12);
                max-height: calc(100dvh - 92px);
                overflow-y: auto;
                z-index: 1250;
            }

            .nav a {
                width: 100%;
                text-align: left;
                padding: 10px 0;
                font-size: 14px;
            }

            .cart-icon {
                justify-content: space-between;
                width: 100%;
            }

            .nav a.instagram-link {
                justify-content: flex-start;
            }

            .main-content {
                overflow-x: clip;
            }

            .floating-whatsapp {
                right: max(14px, env(safe-area-inset-right));
                bottom: calc(14px + env(safe-area-inset-bottom));
            }
        }

        @media (max-width: 575px) {
            .container {
                padding: 0 16px;
            }

            .logo img {
                height: 44px;
            }

            .mobile-menu-toggle {
                width: 40px;
                height: 40px;
            }

            .mobile-menu-toggle .bar {
                width: 20px;
            }

            .nav {
                top: calc(100% + 6px);
                max-height: calc(100dvh - 84px);
                padding: 10px 12px;
                border-radius: 10px;
            }

            .floating-whatsapp {
                width: 48px;
                height: 48px;
            }

            .floating-whatsapp svg {
                width: 22px;
                height: 22px;
            }
        }
    </style>
    @yield('styles')
</head>
<body>
    <a href="#main-content" class="skip-to-main">Ir para conteúdo principal</a>
    
    <!-- Header -->
    <header class="header">
        <div class="header-top">
            <div class="container">
                <div>
                    @auth
                        @if(auth()->user() && auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" style="color: white;">Área Admin</a>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
        <div class="header-main">
            <div class="container">
                <div class="header-content">
                    <a href="{{ route('home') }}" class="logo" aria-label="KS Oficina - Voltar à página inicial">
                        <img src="{{ asset('logo-ks.png') }}" alt="KS Oficina - Especialistas em Land Rover e Jaguar">
                    </a>

                    <button type="button" class="mobile-menu-toggle" aria-label="Abrir menu de navegação" aria-controls="primary-navigation" aria-expanded="false">
                        <span class="bar"></span>
                        <span class="bar"></span>
                        <span class="bar"></span>
                    </button>
                    
                    <nav id="primary-navigation" class="nav">
                        <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">HOME</a>
                        <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">SOBRE NÓS</a>
                        <a href="{{ route('services') }}" class="{{ request()->routeIs('services') ? 'active' : '' }}">SERVIÇOS</a>
                        <a href="{{ route('products.index') }}" class="{{ request()->routeIs('products.index', 'products.show') ? 'active' : '' }}">PRODUTOS</a>
                        <a href="{{ route('cart.index') }}" class="cart-icon {{ request()->routeIs('cart.index') ? 'active' : '' }}">
                            🛒 CARRINHO
                            @php
                                $cart = session('cart', []);
                                $count = array_sum(array_column($cart, 'quantity'));
                            @endphp
                            @if($count > 0)
                                <span class="cart-count">{{ $count }}</span>
                            @endif
                        </a>
                        <a href="https://www.instagram.com/ksoficinalandrover?igsh=NWN2enAzamp2cncz" target="_blank" class="instagram-link" title="Siga-nos no Instagram">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="18" height="18">
                                <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zM5.838 12a6.162 6.162 0 1 1 12.324 0 6.162 6.162 0 0 1-12.324 0zM12 16a4 4 0 1 1 0-8 4 4 0 0 1 0 8zm4.965-10.322a1.44 1.44 0 1 1 2.881.001 1.44 1.44 0 0 1-2.881-.001z"/>
                            </svg>
                        </a>
                    </nav>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main id="main-content" class="main-content">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div>
                    <h3>KS OFICINA</h3>
                    <p>Especialistas em manutenção e serviço exclusivos para Land Rover e Jaguar em CURITIBA. Qualidade, confiança e excelência técnica em cada trabalho.</p>
                </div>
                <nav>
                    <h3>Fale Conosco</h3>
                    <p><a href="tel:+5541998955302">📞 (41) 99895-5302</a></p>
                    <p><a href="mailto:contato@ksoficina.com">📧 contato@ksoficina.com</a></p>
                    <p>📍 CURITIBA - PR</p>
                </nav>
                <nav>
                    <h3>Navegação</h3>
                    <a href="{{ route('home') }}">Página Inicial</a>
                    <a href="{{ route('about') }}">Sobre Nós - Especialistas em Land Rover & Jaguar</a>
                    <a href="{{ route('services') }}">Serviços Especializados</a>
                    <a href="{{ route('products.index') }}">Produtos</a>
                </nav>
                <div>
                    <h3>Horário de Atendimento</h3>
                    <p>Segunda a Sexta: 8h às 18h</p>
                    <p>Sábado: Fechado</p>
                    <p>Domingo: Fechado</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; {{ date('Y') }} KS Oficina. Todos os direitos reservados. Especialistas em Land Rover e Jaguar.</p>
            </div>
        </div>
    </footer>

    @include('layouts.partials.confirm-dialog')
    @include('layouts.partials.notification')

    @yield('scripts')

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const toggleButton = document.querySelector('.mobile-menu-toggle');
            const navigation = document.getElementById('primary-navigation');

            if (!toggleButton || !navigation) {
                return;
            }

            const closeMenu = function () {
                navigation.classList.remove('is-open');
                toggleButton.setAttribute('aria-expanded', 'false');
                document.body.classList.remove('menu-open');
            };

            toggleButton.addEventListener('click', function () {
                const isExpanded = toggleButton.getAttribute('aria-expanded') === 'true';
                toggleButton.setAttribute('aria-expanded', isExpanded ? 'false' : 'true');
                navigation.classList.toggle('is-open', !isExpanded);
                document.body.classList.toggle('menu-open', !isExpanded);
            });

            document.addEventListener('click', function (event) {
                const isOpen = navigation.classList.contains('is-open');
                if (!isOpen || window.innerWidth > 768) {
                    return;
                }

                const insideHeader = event.target.closest('.header-content');
                if (!insideHeader) {
                    closeMenu();
                }
            });

            window.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    closeMenu();
                }
            });

            navigation.querySelectorAll('a').forEach(function (link) {
                link.addEventListener('click', function () {
                    if (window.innerWidth <= 768) {
                        closeMenu();
                    }
                });
            });

            window.addEventListener('resize', function () {
                if (window.innerWidth > 768) {
                    closeMenu();
                }
            });
        });
    </script>

    <!-- Floating WhatsApp Button -->
    <a href="https://wa.me/5541998955302?text=Olá!%20Gostaria%20de%20agendar%20uma%20revisão%20para%20meu%20veículo" target="_blank" class="floating-whatsapp" title="Enviar mensagem no WhatsApp">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="white" width="32" height="32">
            <path d="M20.52 3.48C18.25 1.23 15.17 0 11.99 0 5.43 0 .13 5.3.13 11.86c0 2.09.55 4.13 1.6 5.91L.01 24l6.31-1.59c1.73.94 3.68 1.43 5.67 1.43 6.56 0 11.86-5.3 11.86-11.86 0-3.17-1.23-6.25-3.47-8.55zM11.99 21.85c-1.77 0-3.5-.47-5.02-1.35l-.36-.21-3.72.94.96-3.61-.23-.37c-1.06-1.68-1.62-3.61-1.62-5.58 0-5.45 4.43-9.88 9.88-9.88 2.64 0 5.13 1.03 7 2.9 1.88 1.88 2.9 4.36 2.9 7.01 0 5.45-4.43 9.88-9.88 9.88zm5.4-7.4c-.29-.15-1.74-.86-2.01-.96-.26-.1-.46-.15-.65.15-.19.3-.76.96-.93 1.16-.16.2-.35.22-.64.07-.29-.15-1.24-.46-2.36-1.46-.87-.78-1.46-1.74-1.63-2.04-.17-.29-.02-.45.13-.6.13-.13.29-.34.44-.52.15-.18.2-.29.29-.49.1-.2.05-.36-.02-.52s-.65-1.56-.89-2.13c-.24-.56-.48-.48-.65-.48h-.56c-.19 0-.51.07-.78.35-.26.29-1.02 1-1.02 2.44 0 1.44 1.05 2.83 1.19 3.03.15.2 2.07 3.17 5.02 4.45.7.3 1.25.48 1.68.62.7.22 1.34.19 1.85.12.56-.08 1.73-.71 1.97-1.4.25-.69.25-1.28.17-1.4-.07-.12-.27-.19-.56-.34z"/>
        </svg>
    </a>
</body>
</html>