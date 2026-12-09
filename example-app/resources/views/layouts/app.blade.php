<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- MANDATORY: Declare support for both light and dark themes (from visual-design/dark-mode.md) -->
    <meta name="color-scheme" content="light dark">
    <title>@yield('title', 'Dashboard') - {{ \App\Models\Setting::get('shop_name', 'Laundry man') }}</title>

    <!-- Bootstrap 5 CSS (Base reset & grid) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        /* ==========================================================================
           MODERN WEB GUIDANCE THEME & DESIGN TOKENS
           Compliant with: visual-design/dark-mode.md, visual-design/typography.md,
           forms/forms.md, ui-components/dialog.md, visual-design/customize-scrollbar.md
           ========================================================================== */

        :root {
            /* MANDATORY: Apply color-scheme to :root for viewport-wide theming */
            color-scheme: light dark;

            /* Monochrome Black & White Palette (Light Mode) */
            --bg-canvas-light: #fafafa;
            --bg-surface-light: #ffffff;
            --bg-surface-elevated-light: #f4f4f5;
            --border-subtle-light: #e4e4e7;
            --border-strong-light: #a1a1aa;
            --text-main-light: #09090b;
            --text-muted-light: #52525b;

            /* Primary CTA: Ink Black on Light */
            --brand-primary-light: #09090b;
            --brand-primary-text-light: #ffffff;
            --brand-primary-hover-light: #27272a;

            /* Reversed Monochrome Palette (Dark Mode) */
            --bg-canvas-dark: #09090b;
            --bg-surface-dark: #111114;
            --bg-surface-elevated-dark: #1c1c21;
            --border-subtle-dark: #27272a;
            --border-strong-dark: #52525b;
            --text-main-dark: #fafafa;
            --text-muted-dark: #a1a1aa;

            /* Primary CTA: Crisp White on Dark (Reversed) */
            --brand-primary-dark: #fafafa;
            --brand-primary-text-dark: #09090b;
            --brand-primary-hover-dark: #e4e4e7;

            /* Subtle Hints of Color (Accents & Semantic States) */
            --accent-hint-light: #0284c7;
            --accent-hint-dark: #38bdf8;

            --color-success-light: #16a34a;
            --color-success-dark: #4ade80;
            --color-warning-light: #d97706;
            --color-warning-dark: #fbbf24;
            --color-danger-light: #dc2626;
            --color-danger-dark: #f87171;

            /* Dynamic Tokens with fallback */
            --bg-canvas: var(--bg-canvas-light);
            --bg-surface: var(--bg-surface-light);
            --bg-surface-elevated: var(--bg-surface-elevated-light);
            --border-subtle: var(--border-subtle-light);
            --border-strong: var(--border-strong-light);
            --text-main: var(--text-main-light);
            --text-muted: var(--text-muted-light);
            --brand-primary: var(--brand-primary-light);
            --brand-primary-text: var(--brand-primary-text-light);
            --brand-primary-hover: var(--brand-primary-hover-light);
            --accent-hint: var(--accent-hint-light);
            --color-success: var(--color-success-light);
            --color-warning: var(--color-warning-light);
            --color-danger: var(--color-danger-light);

            /* Modern light-dark() CSS function where supported */
            @supports (color: light-dark(black, white)) {
                --bg-canvas: light-dark(var(--bg-canvas-light), var(--bg-canvas-dark));
                --bg-surface: light-dark(var(--bg-surface-light), var(--bg-surface-dark));
                --bg-surface-elevated: light-dark(var(--bg-surface-elevated-light), var(--bg-surface-elevated-dark));
                --border-subtle: light-dark(var(--border-subtle-light), var(--border-subtle-dark));
                --border-strong: light-dark(var(--border-strong-light), var(--border-strong-dark));
                --text-main: light-dark(var(--text-main-light), var(--text-main-dark));
                --text-muted: light-dark(var(--text-muted-light), var(--text-muted-dark));
                --brand-primary: light-dark(var(--brand-primary-light), var(--brand-primary-dark));
                --brand-primary-text: light-dark(var(--brand-primary-text-light), var(--brand-primary-text-dark));
                --brand-primary-hover: light-dark(var(--brand-primary-hover-light), var(--brand-primary-hover-dark));
                --accent-hint: light-dark(var(--accent-hint-light), var(--accent-hint-dark));
                --color-success: light-dark(var(--color-success-light), var(--color-success-dark));
                --color-warning: light-dark(var(--color-warning-light), var(--color-warning-dark));
                --color-danger: light-dark(var(--color-danger-light), var(--color-danger-dark));
            }

            /* Native Form Controls Accent & Scrollbars */
            accent-color: var(--accent-hint);
            --scrollbar-thumb: light-dark(#a1a1aa, #3f3f46);
            --scrollbar-track: light-dark(#f4f4f5, #09090b);
            scrollbar-color: var(--scrollbar-thumb) var(--scrollbar-track);
            scrollbar-width: thin;
        }

        /* Fallback for system dark mode without light-dark support */
        @media (prefers-color-scheme: dark) {
            :root:not([data-theme="light"]) {
                --bg-canvas: var(--bg-canvas-dark);
                --bg-surface: var(--bg-surface-dark);
                --bg-surface-elevated: var(--bg-surface-elevated-dark);
                --border-subtle: var(--border-subtle-dark);
                --border-strong: var(--border-strong-dark);
                --text-main: var(--text-main-dark);
                --text-muted: var(--text-muted-dark);
                --brand-primary: var(--brand-primary-dark);
                --brand-primary-text: var(--brand-primary-text-dark);
                --brand-primary-hover: var(--brand-primary-hover-dark);
                --accent-hint: var(--accent-hint-dark);
                --color-success: var(--color-success-dark);
                --color-warning: var(--color-warning-dark);
                --color-danger: var(--color-danger-dark);
            }
        }

        /* Manual Theme Overrides */
        [data-theme="light"] {
            color-scheme: light;
            --bg-canvas: var(--bg-canvas-light);
            --bg-surface: var(--bg-surface-light);
            --bg-surface-elevated: var(--bg-surface-elevated-light);
            --border-subtle: var(--border-subtle-light);
            --border-strong: var(--border-strong-light);
            --text-main: var(--text-main-light);
            --text-muted: var(--text-muted-light);
            --brand-primary: var(--brand-primary-light);
            --brand-primary-text: var(--brand-primary-text-light);
            --brand-primary-hover: var(--brand-primary-hover-light);
            --accent-hint: var(--accent-hint-light);
            --color-success: var(--color-success-light);
            --color-warning: var(--color-warning-light);
            --color-danger: var(--color-danger-light);
        }

        [data-theme="dark"] {
            color-scheme: dark;
            --bg-canvas: var(--bg-canvas-dark);
            --bg-surface: var(--bg-surface-dark);
            --bg-surface-elevated: var(--bg-surface-elevated-dark);
            --border-subtle: var(--border-subtle-dark);
            --border-strong: var(--border-strong-dark);
            --text-main: var(--text-main-dark);
            --text-muted: var(--text-muted-dark);
            --brand-primary: var(--brand-primary-dark);
            --brand-primary-text: var(--brand-primary-text-dark);
            --brand-primary-hover: var(--brand-primary-hover-dark);
            --accent-hint: var(--accent-hint-dark);
            --color-success: var(--color-success-dark);
            --color-warning: var(--color-warning-dark);
            --color-danger: var(--color-danger-dark);
        }

        /* Forced Colors Mode Support (visual-design/color.md) */
        @media (forced-colors: active) {
            :root, [data-theme="light"], [data-theme="dark"] {
                --bg-canvas: Canvas;
                --bg-surface: Canvas;
                --bg-surface-elevated: Canvas;
                --border-subtle: ButtonBorder;
                --border-strong: ButtonBorder;
                --text-main: CanvasText;
                --text-muted: GrayText;
                --brand-primary: Highlight;
                --brand-primary-text: HighlightText;
                --accent-hint: Highlight;
            }
        }

        /* Bootstrap Monochrome Theme Alignments (Reduces default Bootstrap blue) */
        .text-muted {
            color: var(--text-muted) !important;
        }
        .text-primary {
            color: var(--text-main) !important;
        }
        .bg-primary {
            background-color: var(--brand-primary) !important;
            color: var(--brand-primary-text) !important;
        }
        .bg-primary-subtle {
            background-color: var(--bg-surface-elevated) !important;
            color: var(--text-main) !important;
        }
        .border-primary {
            border-color: var(--border-strong) !important;
        }
        .nav-pills .nav-link.active {
            background-color: var(--brand-primary) !important;
            color: var(--brand-primary-text) !important;
            box-shadow: none;
        }
        .btn-link {
            color: var(--text-main);
        }
        .btn-link:hover {
            color: var(--accent-hint);
        }
        .bg-light {
            background-color: var(--bg-surface-elevated) !important;
            color: var(--text-main) !important;
        }
        .bg-surface {
            background-color: var(--bg-surface) !important;
            color: var(--text-main) !important;
        }
        .bg-surface-elevated {
            background-color: var(--bg-surface-elevated) !important;
            color: var(--text-main) !important;
        }
        .border, .border-top, .border-bottom, .border-start, .border-end {
            border-color: var(--border-subtle) !important;
        }
        /* Monochrome Pagination */
        .pagination .page-link {
            background-color: var(--bg-surface);
            border-color: var(--border-subtle);
            color: var(--text-main);
        }
        .pagination .page-link:hover {
            background-color: var(--bg-surface-elevated);
            border-color: var(--border-strong);
            color: var(--text-main);
        }
        .pagination .page-item.active .page-link {
            background-color: var(--brand-primary);
            border-color: var(--brand-primary);
            color: var(--brand-primary-text);
        }
        .pagination .page-item.disabled .page-link {
            background-color: var(--bg-canvas);
            border-color: var(--border-subtle);
            color: var(--text-muted);
        }

        /* Typography (visual-design/typography.md) */
        body {
            background-color: var(--bg-canvas);
            background-image:
                radial-gradient(ellipse 80% 50% at 50% -10%, rgba(9, 9, 11, 0.05), transparent),
                radial-gradient(rgba(9, 9, 11, 0.085) 1px, transparent 1px);
            background-size: 100% 100%, 24px 24px;
            background-attachment: fixed;
            color: var(--text-main);
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            line-height: 1.5; /* Unitless line-height */
            text-align: start;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: background-color 0.2s ease, color 0.2s ease;
            overflow-wrap: break-word;
        }

        [data-bs-theme="dark"] body,
        [data-theme="dark"] body {
            background-image:
                radial-gradient(ellipse 80% 50% at 50% -10%, rgba(255, 255, 255, 0.045), transparent),
                radial-gradient(rgba(250, 250, 250, 0.09) 1px, transparent 1px);
        }

        .app-bg-decor {
            position: fixed;
            inset: 0;
            pointer-events: none;
            overflow: hidden;
            z-index: 0;
        }
        .app-bg-decor::before,
        .app-bg-decor::after {
            content: "";
            position: absolute;
            border-radius: 50%;
            border: 1.5px dashed var(--border-strong);
            opacity: 0.22;
        }
        .app-bg-decor::before {
            width: 460px;
            height: 460px;
            right: -160px;
            bottom: -160px;
        }
        .app-bg-decor::after {
            width: 340px;
            height: 340px;
            left: -140px;
            top: 90px;
        }
        /* Desktop Left Sidebar Navigation */
        .app-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            height: 100vh;
            z-index: 1020;
            background-color: var(--bg-surface);
            border-right: 1px solid var(--border-subtle);
            box-shadow: 1px 0 6px rgba(0, 0, 0, 0.04);
        }
        .app-sidebar .navbar-brand {
            display: block;
            width: 100%;
            max-width: 100%;
            font-size: clamp(1.02rem, 1.3vw, 1.45rem);
            line-height: 1.2;
            white-space: normal;
            overflow-wrap: break-word;
            word-break: break-word;
        }
        .app-navbar .navbar-brand {
            max-width: 100%;
            font-size: clamp(1rem, 4.5vw, 1.35rem);
            white-space: normal;
            text-align: center;
        }
        .sidebar-scroll {
            overflow-y: auto;
            flex: 1 1 auto;
        }
        .sidebar-nav-link {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            padding: 0.55rem 0.85rem;
            border-radius: 0.55rem;
            color: var(--text-muted);
            font-weight: 500;
            font-size: 0.92rem;
            text-decoration: none;
            transition: background-color 0.15s ease, color 0.15s ease;
        }
        .sidebar-nav-link:hover {
            background-color: var(--bg-surface-elevated);
            color: var(--text-main);
        }
        .sidebar-nav-link.active {
            background-color: var(--bg-surface-elevated);
            color: var(--text-main);
            font-weight: 700;
            border-left: 3px solid var(--brand-primary);
        }
        .sidebar-sub-link {
            display: flex;
            align-items: center;
            gap: 0.55rem;
            padding: 0.42rem 0.85rem 0.42rem 2.15rem;
            border-radius: 0.45rem;
            color: var(--text-muted);
            font-size: 0.85rem;
            text-decoration: none;
            transition: background-color 0.15s ease, color 0.15s ease;
        }
        .sidebar-sub-link:hover,
        .sidebar-sub-link.active {
            background-color: var(--bg-surface-elevated);
            color: var(--text-main);
            font-weight: 600;
        }
        @media (min-width: 992px) {
            body.has-sidebar main,
            body.has-sidebar .footer {
                margin-left: 250px;
                width: calc(100% - 250px);
            }
        }
        /* Page Transitions & Dashboard Micro-Animations */
        @view-transition {
            navigation: auto;
        }
        ::view-transition-old(root) {
            animation: vtFadeOut 160ms ease-out forwards;
        }
        ::view-transition-new(root) {
            animation: vtFadeIn 240ms cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }
        @keyframes vtFadeOut {
            from { opacity: 1; transform: translateY(0); }
            to   { opacity: 0; transform: translateY(-6px); }
        }
        @keyframes vtFadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        @keyframes pageEnter {
            from { opacity: 0; transform: translateY(12px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes cardRise {
            from { opacity: 0; transform: translateY(10px) scale(0.99); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }

        main {
            position: relative;
            z-index: 1;
            animation: pageEnter 280ms cubic-bezier(0.22, 1, 0.36, 1) both;
            transition: opacity 150ms ease, transform 150ms ease;
        }
        main.page-leaving {
            opacity: 0;
            transform: translateY(-6px);
        }

        main .card {
            animation: cardRise 320ms cubic-bezier(0.22, 1, 0.36, 1) both;
            transition: transform 0.22s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.22s ease, border-color 0.2s ease;
        }
        main .row > *:nth-child(1) .card { animation-delay: 25ms; }
        main .row > *:nth-child(2) .card { animation-delay: 55ms; }
        main .row > *:nth-child(3) .card { animation-delay: 85ms; }
        main .row > *:nth-child(4) .card { animation-delay: 115ms; }
        main .row > *:nth-child(5) .card { animation-delay: 145ms; }
        main .row > *:nth-child(6) .card { animation-delay: 175ms; }

        main .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 26px -6px rgba(0, 0, 0, 0.12), 0 4px 10px -4px rgba(0, 0, 0, 0.06) !important;
        }
        main .list-group-item {
            transition: padding-left 0.18s ease, background-color 0.18s ease;
        }
        main .list-group-item:hover {
            padding-left: 1.25rem !important;
        }
        .sidebar-nav-link:hover {
            padding-left: 1.05rem;
        }
        .sidebar-sub-link:hover {
            padding-left: 2.35rem;
        }

        @media (prefers-reduced-motion: reduce) {
            main, main .card {
                animation: none !important;
                transition: none !important;
            }
            main .card:hover, main .list-group-item:hover {
                transform: none !important;
                padding-left: initial !important;
            }
        }
        @media print {
            body {
                background-image: none !important;
            }
            body.has-sidebar main,
            body.has-sidebar .footer {
                margin-left: 0 !important;
                width: 100% !important;
            }
            .app-bg-decor,
            .app-sidebar {
                display: none !important;
            }
        }

        /* Mobile Responsiveness Improvements */
        @media (max-width: 991.98px) {
            html, body {
                width: 100% !important;
                max-width: 100vw !important;
                overflow-x: clip !important;
            }
            .app-navbar, main, .footer {
                width: 100% !important;
                max-width: 100vw !important;
                min-width: 0 !important;
            }
            main {
                overflow-x: hidden !important;
                padding-bottom: 5.25rem !important; /* Space for mobile bottom nav */
            }
            .container-fluid {
                max-width: 100% !important;
                overflow-x: hidden !important;
            }
            .row {
                margin-left: 0 !important;
                margin-right: 0 !important;
            }
            .row > * {
                min-width: 0 !important;
                max-width: 100% !important;
            }
            .card {
                min-width: 0 !important;
                max-width: 100% !important;
            }
        }
        @media (max-width: 767.98px) {
            .navbar-brand {
                font-size: 1.2rem;
            }
            main {
                padding-top: 1rem !important;
            }
            .app-bg-decor::before {
                width: 240px;
                height: 240px;
                right: -90px;
                bottom: -90px;
            }
            .app-bg-decor::after {
                width: 180px;
                height: 180px;
                left: -80px;
                top: 70px;
            }
            .table-responsive {
                -webkit-overflow-scrolling: touch;
            }
            .mobile-scroll-pills {
                flex-wrap: nowrap !important;
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
                scrollbar-width: none;
            }
            .mobile-scroll-pills::-webkit-scrollbar {
                display: none;
            }
            .mobile-scroll-pills .nav-link {
                white-space: nowrap;
            }
        }

        /* Mobile Bottom Navigation Bar */
        .mobile-bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            z-index: 1030;
            background-color: var(--bg-surface);
            border-top: 1px solid var(--border-subtle);
            box-shadow: 0 -4px 16px rgba(0, 0, 0, 0.08);
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            padding: 0.35rem 0.25rem calc(0.35rem + env(safe-area-inset-bottom, 0px));
        }
        .mobile-bottom-nav a,
        .mobile-bottom-nav button {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 0.15rem;
            padding: 0.35rem 0.2rem;
            min-block-size: 46px;
            font-size: 0.68rem;
            font-weight: 600;
            color: var(--text-muted);
            text-decoration: none;
            background: transparent;
            border: 0;
            border-radius: 0.5rem;
        }
        .mobile-bottom-nav a.active {
            color: var(--text-main);
            background-color: var(--bg-surface-elevated);
        }
        .mobile-bottom-nav a.mobile-nav-cta {
            background-color: var(--brand-primary);
            color: var(--brand-primary-text);
            border-radius: 0.65rem;
            margin: 0 0.15rem;
        }
        .mobile-bottom-nav i {
            font-size: 1.15rem;
            line-height: 1;
        }

        h1, h2, h3, h4, h5, h6, th, .h1, .h2, .h3, .h4, .h5, .h6 {
            color: var(--text-main);
            text-wrap: balance; /* Balanced headlines */
            font-weight: 700;
            letter-spacing: -0.02em;
        }

        p, .lead {
            text-wrap: pretty; /* Prevents typographic orphans */
        }

        /* Modern Navigation Bar */
        .app-navbar {
            background-color: var(--bg-surface);
            border-bottom: 1px solid var(--border-subtle);
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.04);
            position: sticky;
            top: 0;
            z-index: 1020;
            backdrop-filter: blur(8px);
        }

        .navbar-brand {
            color: var(--text-main) !important;
            font-weight: 900;
            font-size: 1.55rem;
            letter-spacing: -0.03em;
            line-height: 1.1;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        .navbar-brand i {
            color: var(--accent-hint);
        }

        .nav-link {
            color: var(--text-muted) !important;
            font-weight: 500;
            padding: 0.5rem 0.85rem !important;
            border-radius: 0.5rem;
            transition: all 0.15s ease;
        }
        .nav-link:hover {
            color: var(--text-main) !important;
            background-color: var(--bg-surface-elevated);
        }
        .nav-link.active {
            color: var(--text-main) !important;
            background-color: var(--bg-surface-elevated);
            font-weight: 600;
            box-shadow: inset 0 -2px 0 var(--accent-hint);
        }

        /* Cards (ui-components/card.md) */
        article.card, .card {
            background-color: var(--bg-surface);
            border: 1px solid var(--border-subtle);
            border-radius: 0.75rem;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05);
            color: var(--text-main);
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .card-header {
            background-color: transparent;
            border-bottom: 1px solid var(--border-subtle);
            color: var(--text-main);
            font-weight: 600;
            padding: 1rem 1.25rem;
        }

        .card-footer {
            background-color: transparent;
            border-top: 1px solid var(--border-subtle);
        }

        /* Modern Form Styling & Validation (forms/forms.md) */
        label {
            color: var(--text-main);
            font-weight: 600;
            margin-block-end: 0.35rem;
            font-size: 0.9rem;
        }

        .form-control, .form-select {
            background-color: var(--bg-surface);
            color: var(--text-main);
            border: 1px solid var(--border-strong);
            border-radius: 0.5rem;
            min-height: 48px; /* 48px touch target */
            font-size: max(1rem, 1em); /* Prevents iOS auto-zoom */
            padding: 0.65rem 0.85rem;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .form-control:focus, .form-select:focus {
            background-color: var(--bg-surface);
            color: var(--text-main);
            border-color: var(--accent-hint);
            box-shadow: 0 0 0 3px color-mix(in oklab, var(--accent-hint) 22%, transparent);
            outline: none;
        }

        /* Non-intrusive validation using :user-invalid */
        .form-control:user-invalid {
            border-color: var(--color-danger);
            box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.2);
        }

        .input-group-text {
            background-color: var(--bg-surface-elevated);
            border-color: var(--border-strong);
            color: var(--text-muted);
        }

        /* Tables */
        .table {
            color: var(--text-main);
            border-color: var(--border-subtle);
        }
        .table > :not(caption) > * > * {
            background-color: transparent;
            color: var(--text-main);
            border-bottom-color: var(--border-subtle);
            padding: 0.85rem 1rem;
        }
        .table-hover tbody tr:hover td {
            background-color: var(--bg-surface-elevated);
        }
        .table-light, thead.table-light th {
            background-color: var(--bg-surface-elevated) !important;
            color: var(--text-muted) !important;
            border-bottom-color: var(--border-subtle) !important;
            font-size: 0.825rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        /* Native HTML5 <dialog> Styling (ui-components/dialog.md) */
        dialog:modal {
            background: var(--bg-surface);
            color: var(--text-main);
            border: 1px solid var(--border-subtle);
            border-radius: 0.875rem;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.2), 0 10px 10px -5px rgba(0, 0, 0, 0.1);
            padding: 1.5rem;
            max-width: min(90vw, 540px);
            width: 100%;
            overscroll-behavior: contain; /* MANDATORY: stops scroll chaining to page */
        }

        dialog::backdrop {
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(4px);
            overflow: hidden; /* MANDATORY: prevents scroll leakage */
            overscroll-behavior: contain;
        }

        /* Badges */
        .badge {
            font-weight: 600;
            letter-spacing: 0.02em;
            padding: 0.4em 0.7em;
            border-radius: 0.375rem;
        }

        /* Search Element wrapper */
        search {
            display: block;
        }

        /* Dark mode dropdown menu */
        .dropdown-menu {
            background-color: var(--bg-surface);
            border-color: var(--border-subtle);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.15);
        }
        .dropdown-item {
            color: var(--text-main);
        }
        .dropdown-item:hover {
            background-color: var(--bg-surface-elevated);
            color: var(--brand-primary);
        }

        /* ==========================================================================
           LAWS OF UX & MODERN INTERACTION SYSTEM
           - Snappy Timing: 110ms transitions with spring physics easing
           - Exaggerated Feedback: Noticeable hover lift, bloom shadow, scale 0.93 active, icon scale & tilt
           - Overall Appeal: Polished borders, glowing shadows, modern geometry
           - Fitts's Law: Generous touch targets (min 42px desktop, 48px touch), extended hit areas
           - Hick's Law: Distinct primary vs secondary visual hierarchy to prevent decision fatigue
           - Miller's Law: Visual chunking in button groups, action bars, and status tabs
           - Doherty Threshold: Instant sub-50ms sensory response + form submission feedback state
           - Postel's Law: Forgiving hit areas, accessible focus-visible rings for keyboard/touch
           - Jakob's Law: Standardized action locations, familiar icons and dismissal patterns
           - Frequency of Use: Prominent high-contrast styling for primary repetitive tasks (New Order)
           ========================================================================== */

        :root {
            --btn-timing-snappy: 110ms;
            --btn-ease-spring: cubic-bezier(0.34, 1.56, 0.64, 1);
            --touch-target-min: 42px;
        }

        @media (pointer: coarse) {
            :root {
                --touch-target-min: 48px; /* Fitts's Law: Minimum 48px touch target on coarse pointers */
            }
        }

        /* Base Button: Snappy, Tactile, Generous (Fitts's Law, Postel's Law) */
        :where(.btn, button:not(.btn-close):not(.navbar-toggler)) {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            min-block-size: var(--touch-target-min);
            padding: 0.55rem 1.15rem;
            font-weight: 600;
            letter-spacing: -0.01em;
            border-radius: 0.55rem;
            cursor: pointer;
            overflow: hidden;
            user-select: none;
            -webkit-user-select: none;
            touch-action: manipulation;
            transition: 
                box-shadow var(--btn-timing-snappy) var(--btn-ease-spring), 
                scale var(--btn-timing-snappy) var(--btn-ease-spring), 
                background-color var(--btn-timing-snappy) ease-out, 
                border-color var(--btn-timing-snappy) ease-out, 
                color var(--btn-timing-snappy) ease-out,
                transform var(--btn-timing-snappy) var(--btn-ease-spring);
        }

        /* Postel's Law & Fitts's Law: Forgiving extended hit target for compact buttons */
        .btn-sm, .icon-btn {
            position: relative;
            min-block-size: 36px;
            padding: 0.35rem 0.8rem;
            font-size: 0.875rem;
        }
        .btn-sm::before {
            content: "";
            position: absolute;
            inset: -6px;
            pointer-events: auto;
        }

        /* Exaggerated Feedback: Hover elevation and vibrant bloom shadow */
        :where(.btn, button:not(.btn-close):not(.navbar-toggler)):hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px -3px rgba(0, 0, 0, 0.16), 0 3px 6px -1px rgba(0, 0, 0, 0.08);
        }

        /* Exaggerated Feedback & Doherty Threshold: Immediate tactile depression on press */
        :where(.btn, button:not(.btn-close):not(.navbar-toggler)):active {
            scale: 0.93;
            transform: translateY(1px);
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.15) !important;
            transition-duration: 50ms !important; /* Sub-50ms instantaneous sensory feedback */
        }

        /* Accessible Focus Outline (Jakob's Law & WCAG) */
        :where(.btn, button, a.btn):focus-visible {
            outline: 2px solid var(--accent-hint);
            outline-offset: 3px;
        }

        /* Hick's Law: PRIMARY ACTIONS (Monochrome Ink/Paper with subtle accent hint) */
        .btn-primary {
            background-color: var(--brand-primary);
            border-color: var(--brand-primary);
            color: var(--brand-primary-text);
            box-shadow: 0 2px 8px -1px rgba(0, 0, 0, 0.18);
        }
        .btn-primary:hover {
            background-color: var(--brand-primary-hover);
            border-color: var(--brand-primary-hover);
            color: var(--brand-primary-text);
            box-shadow: 0 8px 20px -4px rgba(0, 0, 0, 0.25);
        }

        /* Hick's Law: SECONDARY ACTIONS (Clearly Differentiated, Calmer, Subtle) */
        .btn-outline-secondary, .btn-secondary {
            border-color: var(--border-strong);
            color: var(--text-main);
            background-color: var(--bg-surface);
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
        }
        .btn-outline-secondary:hover, .btn-outline-secondary:focus-visible {
            background-color: var(--bg-surface-elevated);
            border-color: var(--text-main);
            color: var(--text-main);
            box-shadow: 0 6px 16px -3px rgba(0, 0, 0, 0.12);
        }
        .btn-outline-secondary:active, .btn-secondary:active {
            background-color: var(--bg-surface-elevated);
            border-color: var(--text-main);
            color: var(--text-main);
        }

        /* Secondary Outline Actions (Primary, Danger, Success) */
        .btn-outline-primary {
            border-color: var(--border-strong);
            color: var(--text-main);
            background-color: transparent;
        }
        .btn-outline-primary:hover, .btn-outline-primary:focus-visible {
            background-color: var(--brand-primary);
            border-color: var(--brand-primary);
            color: var(--brand-primary-text);
            box-shadow: 0 6px 18px -3px rgba(0, 0, 0, 0.2);
        }

        .btn-outline-danger {
            border-color: var(--color-danger);
            color: var(--color-danger);
            background-color: transparent;
        }
        .btn-outline-danger:hover {
            background-color: var(--color-danger);
            border-color: var(--color-danger);
            color: #ffffff;
            box-shadow: 0 8px 22px -3px rgba(220, 38, 38, 0.4);
        }

        .btn-outline-success {
            border-color: var(--color-success);
            color: var(--color-success);
            background-color: transparent;
        }
        .btn-outline-success:hover {
            background-color: var(--color-success);
            border-color: var(--color-success);
            color: #ffffff;
            box-shadow: 0 8px 22px -3px rgba(22, 163, 74, 0.4);
        }

        .btn-light {
            background-color: var(--bg-surface-elevated);
            border-color: var(--border-subtle);
            color: var(--text-main);
        }
        .btn-light:hover {
            background-color: var(--border-subtle);
            border-color: var(--border-strong);
            color: var(--text-main);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        /* Exaggerated Feedback: Icon Scale & Rotation on Hover */
        .btn i {
            display: inline-block;
            transition: transform var(--btn-timing-snappy) var(--btn-ease-spring);
        }
        .btn:hover i {
            transform: scale(1.22) rotate(-4deg);
        }
        .btn:active i {
            transform: scale(0.9) rotate(0deg);
        }

        /* Miller's Law: Visual Chunking in Button Groups & Navbars */
        .btn-group {
            display: inline-flex;
            border-radius: 0.55rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }
        .btn-group > .btn:not(:first-child) {
            border-top-left-radius: 0;
            border-bottom-left-radius: 0;
            margin-left: -1px;
        }
        .btn-group > .btn:not(:last-child) {
            border-top-right-radius: 0;
            border-bottom-right-radius: 0;
        }

        /* Frequency of Use: High-frequency "New Order" Navbar CTA */
        .nav-cta-btn {
            background: var(--brand-primary);
            color: var(--brand-primary-text) !important;
            font-weight: 700 !important;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.16);
            border: 1px solid var(--brand-primary);
            padding: 0.42rem 1rem !important;
            border-radius: 0.5rem;
        }
        .nav-cta-btn:hover {
            background: var(--brand-primary-hover);
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.22);
            color: var(--brand-primary-text) !important;
            transform: translateY(-2px);
        }

        /* Snappy Ripple Action Wave */
        .btn-ripple {
            position: absolute;
            border-radius: 50%;
            background: color-mix(in oklab, currentColor 22%, transparent);
            transform: scale(0);
            animation: btn-ripple-anim 280ms ease-out forwards;
            pointer-events: none;
        }
        .btn-outline-secondary .btn-ripple, 
        .btn-outline-primary .btn-ripple,
        .btn-light .btn-ripple {
            background: color-mix(in oklab, var(--text-main) 16%, transparent);
        }
        .btn-outline-danger .btn-ripple {
            background: rgba(220, 38, 38, 0.25);
        }
        .btn-outline-success .btn-ripple {
            background: rgba(22, 163, 74, 0.25);
        }

        @keyframes btn-ripple-anim {
            to {
                transform: scale(2.8);
                opacity: 0;
            }
        }

        /* Accessibility: Respect Reduced Motion */
        @media (prefers-reduced-motion: reduce) {
            :where(.btn, button:not(.btn-close):not(.navbar-toggler)) {
                transition: none !important;
                transform: none !important;
                scale: 1 !important;
            }
            .btn i {
                transition: none !important;
                transform: none !important;
            }
            .btn-ripple {
                display: none !important;
            }
        }

        @media print {
            .no-print {
                display: none !important;
            }
            body {
                background: #ffffff !important;
                color: #000000 !important;
            }
        }
    </style>
    @stack('styles')
</head>
<body class="@auth has-sidebar @endauth">
    @auth
    <div class="app-bg-decor no-print" aria-hidden="true"></div>

    <!-- Desktop Left Sidebar Navigation -->
    <aside class="app-sidebar d-none d-lg-flex flex-column p-3 no-print" aria-label="Main Sidebar Navigation">
        <div class="pb-3 mb-3 border-bottom">
            <a class="navbar-brand text-decoration-none" href="{{ route('dashboard') }}">
                <span>{{ \App\Models\Setting::get('shop_name', 'Laundry man') }}</span>
            </a>
        </div>

        <a class="btn nav-cta-btn w-100 mb-3 justify-content-center" href="{{ route('orders.create') }}">
            <i class="bi bi-plus-circle-fill"></i> New Order
        </a>

        <div class="sidebar-scroll d-flex flex-column gap-1 pe-1">
            <a class="sidebar-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a id="navOrdersLink" class="sidebar-nav-link {{ request()->routeIs('orders.*') && !request()->routeIs('orders.create') ? 'active' : '' }}" href="{{ route('orders.index') }}">
                <i class="bi bi-receipt"></i> Orders
            </a>
            <a id="navCustomersLink" class="sidebar-nav-link {{ request()->routeIs('customers.*') ? 'active' : '' }}" href="{{ route('customers.index') }}">
                <i class="bi bi-people"></i> Customers
            </a>
            <a id="navSmsLink" class="sidebar-nav-link {{ request()->routeIs('sms.*') ? 'active' : '' }}" href="{{ route('sms.index') }}">
                <i class="bi bi-chat-dots"></i> SMS Logs
            </a>

            <!-- Reports Submenu -->
            <a id="navReportsLink" class="sidebar-nav-link justify-content-between {{ request()->routeIs('reports.*') ? 'active' : '' }}" data-bs-toggle="collapse" href="#sidebarReports" role="button" aria-expanded="{{ request()->routeIs('reports.*') ? 'true' : 'false' }}" aria-controls="sidebarReports">
                <span class="d-flex align-items-center gap-2"><i class="bi bi-graph-up"></i> Reports</span>
                <i class="bi bi-chevron-down small"></i>
            </a>
            <div class="collapse {{ request()->routeIs('reports.*') ? 'show' : '' }}" id="sidebarReports">
                <a class="sidebar-sub-link {{ request()->routeIs('reports.daily') ? 'active' : '' }}" href="{{ route('reports.daily') }}"><i class="bi bi-calendar-day"></i> Daily Sales</a>
                <a class="sidebar-sub-link {{ request()->routeIs('reports.monthly') ? 'active' : '' }}" href="{{ route('reports.monthly') }}"><i class="bi bi-calendar-month"></i> Monthly Sales</a>
                <a class="sidebar-sub-link {{ request()->routeIs('reports.service-mix') ? 'active' : '' }}" href="{{ route('reports.service-mix') }}"><i class="bi bi-pie-chart"></i> Service Mix</a>
                <a class="sidebar-sub-link {{ request()->routeIs('reports.unpaid') ? 'active' : '' }}" href="{{ route('reports.unpaid') }}"><i class="bi bi-exclamation-triangle text-danger"></i> Unpaid Balances</a>
                <a class="sidebar-sub-link {{ request()->routeIs('reports.sms-usage') ? 'active' : '' }}" href="{{ route('reports.sms-usage') }}"><i class="bi bi-phone"></i> SMS Usage</a>
            </div>

            @if(auth()->user()->isOwner())
            <!-- Admin Submenu -->
            <a id="navAdminLink" class="sidebar-nav-link justify-content-between {{ request()->routeIs('services.*', 'staff.*', 'settings.*') ? 'active' : '' }}" data-bs-toggle="collapse" href="#sidebarAdmin" role="button" aria-expanded="{{ request()->routeIs('services.*', 'staff.*', 'settings.*') ? 'true' : 'false' }}" aria-controls="sidebarAdmin">
                <span class="d-flex align-items-center gap-2"><i class="bi bi-gear"></i> Admin</span>
                <i class="bi bi-chevron-down small"></i>
            </a>
            <div class="collapse {{ request()->routeIs('services.*', 'staff.*', 'settings.*') ? 'show' : '' }}" id="sidebarAdmin">
                <a class="sidebar-sub-link {{ request()->routeIs('services.*') ? 'active' : '' }}" href="{{ route('services.index') }}"><i class="bi bi-tags"></i> Services &amp; Prices</a>
                <a class="sidebar-sub-link {{ request()->routeIs('staff.*') ? 'active' : '' }}" href="{{ route('staff.index') }}"><i class="bi bi-person-badge"></i> Staff Accounts</a>
                <a class="sidebar-sub-link {{ request()->routeIs('settings.index') ? 'active' : '' }}" href="{{ route('settings.index') }}"><i class="bi bi-sliders"></i> Shop &amp; SMS Settings</a>
                <a class="sidebar-sub-link {{ request()->routeIs('settings.activity-logs') ? 'active' : '' }}" href="{{ route('settings.activity-logs') }}"><i class="bi bi-clock-history"></i> Activity Logs</a>
            </div>
            @endif
        </div>

        <div class="mt-auto pt-3 border-top d-flex flex-column gap-2">
            <a id="navTrackerBtn" href="{{ route('track.index') }}" target="_blank" class="btn btn-sm btn-outline-primary w-100 justify-content-center">
                <i class="bi bi-qr-code-scan"></i> Customer Tracker
            </a>

            <div class="d-flex gap-2">
                <div class="dropdown flex-grow-1">
                    <button class="btn btn-sm btn-outline-secondary w-100" id="themeToggleBtn" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Switch Theme">
                        <i class="bi bi-sun-fill" id="themeIcon"></i> Theme
                    </button>
                    <ul class="dropdown-menu shadow-sm">
                        <li><button class="dropdown-item d-flex align-items-center gap-2" type="button" onclick="setAppTheme('light')"><i class="bi bi-sun-fill text-warning"></i> Light</button></li>
                        <li><button class="dropdown-item d-flex align-items-center gap-2" type="button" onclick="setAppTheme('dark')"><i class="bi bi-moon-stars-fill text-info"></i> Dark</button></li>
                        <li><button class="dropdown-item d-flex align-items-center gap-2" type="button" onclick="setAppTheme('system')"><i class="bi bi-laptop"></i> System Match</button></li>
                    </ul>
                </div>
                <button type="button" class="btn btn-sm btn-outline-secondary flex-grow-1" onclick="startSystemTutorial()" title="Start System Tutorial">
                    <i class="bi bi-question-circle"></i> Tutorial
                </button>
            </div>

            <div class="bg-surface-elevated rounded p-2 border">
                <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                    <div class="text-truncate">
                        <div class="fw-semibold small text-truncate">{{ auth()->user()->name }}</div>
                        <div class="text-muted text-truncate" style="font-size: 0.72rem;">{{ auth()->user()->email }}</div>
                    </div>
                    <span class="badge {{ auth()->user()->isOwner() ? 'bg-danger' : 'bg-secondary' }}">{{ ucfirst(auth()->user()->role) }}</span>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-danger w-100">
                        <i class="bi bi-box-arrow-right"></i> Sign Out
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Mobile Top Header (Phone/Tablet Only) -->
    <header class="app-navbar d-lg-none no-print">
        <nav class="navbar px-3 py-2">
            <div class="container-fluid px-0">
                <a class="navbar-brand mx-auto" href="{{ route('dashboard') }}">
                    <span>{{ \App\Models\Setting::get('shop_name', 'Laundry man') }}</span>
                </a>
            </div>
        </nav>
    </header>
    @endauth

    <main class="flex-grow-1 py-4">
        <div class="container-fluid px-lg-4">
            <!-- Flash Notifications with Accessible Semantics -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm no-print mb-4 border-0 border-start border-success border-4" role="status" data-auto-dismiss="5000">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-check-circle-fill fs-5 text-success me-2"></i>
                        <div>{{ session('success') }}</div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show shadow-sm no-print mb-4 border-0 border-start border-danger border-4" role="alert">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-exclamation-triangle-fill fs-5 text-danger me-2"></i>
                        <div>{{ session('error') }}</div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('warning'))
                <div class="alert alert-warning alert-dismissible fade show shadow-sm no-print mb-4 border-0 border-start border-warning border-4" role="alert">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-exclamation-circle-fill fs-5 text-warning me-2"></i>
                        <div>{{ session('warning') }}</div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('info'))
                <div class="alert alert-info alert-dismissible fade show shadow-sm no-print mb-4 border-0 border-start border-info border-4" role="status" data-auto-dismiss="5000">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-info-circle-fill fs-5 text-info me-2"></i>
                        <div>{{ session('info') }}</div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show shadow-sm no-print mb-4 border-0 border-start border-danger border-4" role="alert">
                    <div class="fw-bold mb-1"><i class="bi bi-x-circle-fill text-danger me-2"></i> Please correct the highlighted errors:</div>
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <footer class="footer bg-surface border-top py-1 text-center text-muted no-print mt-auto" style="font-size: 0.78rem; line-height: 1.3;">
        <div class="container-fluid px-lg-4 d-flex flex-column flex-sm-row justify-content-between align-items-center gap-1">
            <span>&copy; {{ date('Y') }} {{ \App\Models\Setting::get('shop_name', 'Laundry man') }} — Management System</span>
            <span>
                <a href="{{ route('privacy') }}" class="text-muted text-decoration-underline">Privacy Policy</a>
                &bull; Automated SMS &bull; Live Tracker
            </span>
        </div>
    </footer>

    <!-- Bootstrap 5 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Theme Switcher Script (visual-design/dark-mode.md) -->
    <script>
        function setAppTheme(theme) {
            const html = document.documentElement;
            if (theme === 'system') {
                localStorage.removeItem('app_theme');
                html.removeAttribute('data-theme');
                const sysDark = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
                html.setAttribute('data-bs-theme', sysDark);
                updateThemeIcon(sysDark);
            } else {
                localStorage.setItem('app_theme', theme);
                html.setAttribute('data-theme', theme);
                html.setAttribute('data-bs-theme', theme);
                updateThemeIcon(theme);
            }
        }

        function updateThemeIcon(active) {
            const icon = document.getElementById('themeIcon');
            if (!icon) return;
            if (active === 'dark') {
                icon.className = 'bi bi-moon-stars-fill text-info';
            } else {
                icon.className = 'bi bi-sun-fill text-warning';
            }
        }

        // Init Theme
        (function() {
            const html = document.documentElement;
            const saved = localStorage.getItem('app_theme');
            if (saved) {
                html.setAttribute('data-theme', saved);
                html.setAttribute('data-bs-theme', saved);
                updateThemeIcon(saved);
            } else {
                const sysTheme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
                html.setAttribute('data-bs-theme', sysTheme);
                updateThemeIcon(sysTheme);
            }

            // Listen for OS system theme changes (visual-design/dark-mode.md)
            window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', e => {
                if (!localStorage.getItem('app_theme')) {
                    const sysTheme = e.matches ? 'dark' : 'light';
                    html.setAttribute('data-bs-theme', sysTheme);
                    updateThemeIcon(sysTheme);
                }
            });
        })();

        // Button Action & Micro-Interaction Ripple Effect
        document.addEventListener('pointerdown', function(e) {
            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
            const btn = e.target.closest('.btn, button:not(.btn-close):not(.navbar-toggler)');
            if (!btn || btn.disabled || btn.classList.contains('disabled')) return;

            const rect = btn.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height) * 2;
            const x = e.clientX - rect.left - size / 2;
            const y = e.clientY - rect.top - size / 2;

            const ripple = document.createElement('span');
            ripple.className = 'btn-ripple';
            ripple.style.width = `${size}px`;
            ripple.style.height = `${size}px`;
            ripple.style.left = `${x}px`;
            ripple.style.top = `${y}px`;

            btn.appendChild(ripple);
            setTimeout(() => {
                if (ripple.parentNode) {
                    ripple.parentNode.removeChild(ripple);
                }
            }, 300);
        });

        // Doherty Threshold: Instant visual acknowledgment (<50ms) on form submission
        document.addEventListener('submit', function(e) {
            const form = e.target;
            const submitBtn = form.querySelector('button[type="submit"]:not([data-no-feedback]), input[type="submit"]');
            if (submitBtn && !submitBtn.disabled) {
                // Set aria-busy for accessibility
                submitBtn.setAttribute('aria-busy', 'true');
                if (!submitBtn.querySelector('.spinner-border')) {
                    const spinner = document.createElement('span');
                    spinner.className = 'spinner-border spinner-border-sm me-1';
                    spinner.setAttribute('role', 'status');
                    spinner.setAttribute('aria-hidden', 'true');
                    submitBtn.prepend(spinner);
                }
            }
        });

        // Auto-adjust store name font size to fit container width cleanly
        document.querySelectorAll('.app-sidebar .navbar-brand, .app-navbar .navbar-brand').forEach(function(brand) {
            const maxPx = brand.closest('.app-sidebar') ? 22 : 20;
            const minPx = 13;
            let size = maxPx;
            brand.style.fontSize = size + 'px';
            brand.style.whiteSpace = 'nowrap';
            while (brand.scrollWidth > brand.clientWidth && size > minPx) {
                size -= 0.5;
                brand.style.fontSize = size + 'px';
            }
            if (brand.scrollWidth > brand.clientWidth) {
                brand.style.whiteSpace = 'normal';
            }
        });

        // Auto-dismiss transient success/info notifications (e.g. logout message)
        document.querySelectorAll('.alert[data-auto-dismiss]').forEach(function(alertEl) {
            const delay = parseInt(alertEl.getAttribute('data-auto-dismiss'), 10) || 5000;
            setTimeout(function() {
                if (typeof bootstrap !== 'undefined' && bootstrap.Alert) {
                    bootstrap.Alert.getOrCreateInstance(alertEl).close();
                } else {
                    alertEl.remove();
                }
            }, delay);
        });

        // Preserve horizontal scroll position on mobile filter pills across page loads
        document.querySelectorAll('.mobile-scroll-pills').forEach(function(pillBar, idx) {
            const key = 'pill_scroll_' + window.location.pathname + '_' + idx;
            const savedScroll = sessionStorage.getItem(key);
            if (savedScroll !== null) {
                pillBar.scrollLeft = parseInt(savedScroll, 10) || 0;
            } else {
                const activeLink = pillBar.querySelector('.nav-link.active');
                if (activeLink) {
                    activeLink.scrollIntoView({ behavior: 'instant', inline: 'center', block: 'nearest' });
                }
            }
            pillBar.querySelectorAll('.nav-link').forEach(function(link) {
                link.addEventListener('click', function() {
                    sessionStorage.setItem(key, String(pillBar.scrollLeft));
                });
            });
        });

        // Smooth page transition when navigating to next page / internal links
        (function() {
            const mainEl = document.querySelector('main');
            if (!mainEl) return;

            window.addEventListener('pageshow', function() {
                mainEl.classList.remove('page-leaving');
            });

            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

            document.addEventListener('click', function(e) {
                if (e.defaultPrevented || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey || e.button !== 0) return;
                const link = e.target.closest('a[href]');
                if (!link) return;
                if (link.hasAttribute('download') || link.getAttribute('target') === '_blank') return;
                if (link.hasAttribute('data-bs-toggle')) return;

                const href = link.getAttribute('href') || '';
                if (!href || href.startsWith('#') || href.startsWith('javascript:') || href.startsWith('tel:') || href.startsWith('mailto:')) return;

                try {
                    const url = new URL(link.href, window.location.origin);
                    if (url.origin !== window.location.origin) return;
                } catch (_) {
                    return;
                }

                // If native CSS View Transitions are supported, let the browser handle it natively
                if ('onpagereveal' in window) return;

                e.preventDefault();
                mainEl.classList.add('page-leaving');
                setTimeout(function() {
                    window.location.href = link.href;
                }, 130);
            });
        })();
    </script>

    @auth
        <!-- Mobile Bottom Navigation Bar -->
        <nav class="mobile-bottom-nav d-lg-none no-print" aria-label="Mobile Navigation">
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i>
                <span>Home</span>
            </a>
            <a href="{{ route('orders.index') }}" class="{{ request()->routeIs('orders.*') && !request()->routeIs('orders.create') ? 'active' : '' }}">
                <i class="bi bi-receipt"></i>
                <span>Orders</span>
            </a>
            <a href="{{ route('orders.create') }}" class="mobile-nav-cta">
                <i class="bi bi-plus-circle-fill"></i>
                <span>New Order</span>
            </a>
            <a href="{{ route('customers.index') }}" class="{{ request()->routeIs('customers.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i>
                <span>Customers</span>
            </a>
            <button type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMoreDrawer" aria-controls="mobileMoreDrawer" aria-label="Open menu">
                <i class="bi bi-grid"></i>
                <span>Menu</span>
            </button>
        </nav>

        <!-- Mobile Side-Sliding Navigation Drawer -->
        <div class="offcanvas offcanvas-start no-print d-lg-none" tabindex="-1" id="mobileMoreDrawer" aria-labelledby="mobileMoreDrawerLabel" style="width: min(85vw, 320px);">
            <div class="offcanvas-header border-bottom py-3">
                <div>
                    <div class="fw-bold fs-5">{{ \App\Models\Setting::get('shop_name', 'Laundry man') }}</div>
                    <small class="text-muted">{{ auth()->user()->name }} &bull; {{ ucfirst(auth()->user()->role) }}</small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body d-flex flex-column py-3">
                <div class="d-grid gap-2 mb-3">
                    <a href="{{ route('orders.create') }}" class="btn btn-primary fw-semibold justify-content-start">
                        <i class="bi bi-plus-circle-fill"></i> New Order
                    </a>
                </div>

                <div class="small text-muted fw-semibold text-uppercase mb-2" id="mobileMoreDrawerLabel">Navigation</div>
                <div class="list-group list-group-flush mb-3">
                    <a href="{{ route('dashboard') }}" class="list-group-item list-group-item-action border-0 rounded d-flex align-items-center gap-2 {{ request()->routeIs('dashboard') ? 'active fw-semibold' : '' }}">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                    <a href="{{ route('orders.index') }}" class="list-group-item list-group-item-action border-0 rounded d-flex align-items-center gap-2 {{ request()->routeIs('orders.*') && !request()->routeIs('orders.create') ? 'active fw-semibold' : '' }}">
                        <i class="bi bi-receipt"></i> Orders
                    </a>
                    <a href="{{ route('customers.index') }}" class="list-group-item list-group-item-action border-0 rounded d-flex align-items-center gap-2 {{ request()->routeIs('customers.*') ? 'active fw-semibold' : '' }}">
                        <i class="bi bi-people"></i> Customers
                    </a>
                    <a href="{{ route('sms.index') }}" class="list-group-item list-group-item-action border-0 rounded d-flex align-items-center gap-2 {{ request()->routeIs('sms.*') ? 'active fw-semibold' : '' }}">
                        <i class="bi bi-chat-dots"></i> SMS Logs
                    </a>
                    <a href="{{ route('track.index') }}" target="_blank" class="list-group-item list-group-item-action border-0 rounded d-flex align-items-center gap-2">
                        <i class="bi bi-qr-code-scan"></i> Customer Tracker
                    </a>
                </div>

                <div class="small text-muted fw-semibold text-uppercase mb-2">Reports</div>
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <a href="{{ route('reports.daily') }}" class="btn btn-sm btn-outline-secondary w-100 justify-content-start">
                            <i class="bi bi-calendar-day"></i> Daily
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('reports.monthly') }}" class="btn btn-sm btn-outline-secondary w-100 justify-content-start">
                            <i class="bi bi-calendar-month"></i> Monthly
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('reports.unpaid') }}" class="btn btn-sm btn-outline-secondary w-100 justify-content-start">
                            <i class="bi bi-exclamation-triangle text-danger"></i> Unpaid
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('reports.service-mix') }}" class="btn btn-sm btn-outline-secondary w-100 justify-content-start">
                            <i class="bi bi-pie-chart"></i> Services
                        </a>
                    </div>
                </div>

                @if(auth()->user()->isOwner())
                <div class="small text-muted fw-semibold text-uppercase mb-2">Admin</div>
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <a href="{{ route('services.index') }}" class="btn btn-sm btn-outline-secondary w-100 justify-content-start">
                            <i class="bi bi-tags"></i> Prices
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('staff.index') }}" class="btn btn-sm btn-outline-secondary w-100 justify-content-start">
                            <i class="bi bi-person-badge"></i> Staff
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('settings.index') }}" class="btn btn-sm btn-outline-secondary w-100 justify-content-start">
                            <i class="bi bi-sliders"></i> Settings
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('settings.activity-logs') }}" class="btn btn-sm btn-outline-secondary w-100 justify-content-start">
                            <i class="bi bi-clock-history"></i> Logs
                        </a>
                    </div>
                </div>
                @endif

                <div class="mt-auto pt-3 border-top d-flex flex-wrap gap-2">
                    <button type="button" class="btn btn-sm btn-outline-secondary flex-grow-1" data-bs-dismiss="offcanvas" onclick="startSystemTutorial()">
                        <i class="bi bi-question-circle"></i> Tutorial
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-secondary flex-grow-1" onclick="setAppTheme(document.documentElement.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark')">
                        <i class="bi bi-circle-half"></i> Theme
                    </button>
                    <form action="{{ route('logout') }}" method="POST" class="w-100">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-danger w-100">
                            <i class="bi bi-box-arrow-right"></i> Sign Out
                        </button>
                    </form>
                </div>
            </div>
        </div>

        @include('partials.tutorial')
    @endauth

    @stack('scripts')
</body>
</html>
