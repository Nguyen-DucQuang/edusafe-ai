<?php require_once __DIR__ . "/functions.php"; ?>
<!DOCTYPE html><html class="light" lang="vi"><head>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<title>EduSafe AI | Xây dựng Trường học An toàn và Khỏe mạnh hơn</title>
<!-- Favicon and theme color -->
<link rel="icon" href="<?php echo h(app_url('img/logoedusafe.png')); ?>" sizes="32x32">
<link rel="shortcut icon" href="<?php echo h(app_url('img/logoedusafe.png')); ?>">
<link rel="apple-touch-icon" href="<?php echo h(app_url('img/logoedusafe.png')); ?>">
<meta name="theme-color" content="#004ac6">
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;family=Inter:wght@400;500;600&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
<script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "surface-container-high": "#dee9fc",
                        "on-primary-fixed-variant": "#003ea8",
                        "secondary-fixed": "#acedff",
                        "surface-variant": "#d9e3f6",
                        "surface-container-highest": "#d9e3f6",
                        "outline-variant": "#c3c6d7",
                        "secondary-container": "#57dffe",
                        "on-secondary-container": "#006172",
                        "on-secondary": "#ffffff",
                        "on-surface": "#121c2a",
                        "primary-fixed": "#dbe1ff",
                        "on-tertiary-fixed-variant": "#005236",
                        "secondary-fixed-dim": "#4cd7f6",
                        "tertiary-container": "#007d55",
                        "surface": "#f8f9ff",
                        "primary-container": "#2563eb",
                        "tertiary": "#006242",
                        "on-tertiary": "#ffffff",
                        "surface-bright": "#f8f9ff",
                        "surface-dim": "#d0dbed",
                        "on-error": "#ffffff",
                        "surface-tint": "#0053db",
                        "on-tertiary-container": "#bdffdb",
                        "inverse-on-surface": "#eaf1ff",
                        "surface-container-low": "#eff4ff",
                        "tertiary-fixed-dim": "#4edea3",
                        "on-primary-container": "#eeefff",
                        "on-error-container": "#93000a",
                        "background": "#f8f9ff",
                        "primary": "#004ac6",
                        "outline": "#737686",
                        "on-primary-fixed": "#00174b",
                        "inverse-surface": "#27313f",
                        "inverse-primary": "#b4c5ff",
                        "primary-fixed-dim": "#b4c5ff",
                        "on-secondary-fixed": "#001f26",
                        "on-primary": "#ffffff",
                        "on-background": "#121c2a",
                        "error-container": "#ffdad6",
                        "on-tertiary-fixed": "#002113",
                        "secondary": "#00687a",
                        "error": "#ba1a1a",
                        "on-secondary-fixed-variant": "#004e5c",
                        "on-surface-variant": "#434655",
                        "surface-container-lowest": "#ffffff",
                        "surface-container": "#e6eeff",
                        "tertiary-fixed": "#6ffbbe"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "container-max": "1280px",
                        "stack-md": "16px",
                        "margin-desktop": "40px",
                        "unit": "4px",
                        "margin-mobile": "16px",
                        "stack-lg": "24px",
                        "stack-xl": "48px",
                        "stack-sm": "8px",
                        "stack-xs": "4px",
                        "gutter": "24px"
                    },
                    "fontFamily": {
                        "label-md": ["Inter"],
                        "headline-xl": ["Inter"],
                        "display-lg": ["Inter"],
                        "headline-md": ["Inter"],
                        "label-sm": ["Inter"],
                        "body-md": ["Inter"],
                        "body-sm": ["Inter"],
                        "body-lg": ["Inter"]
                    },
                    "fontSize": {
                        "label-md": ["14px", {"lineHeight": "1", "letterSpacing": "0.02em", "fontWeight": "600"}],
                        "headline-xl": ["32px", {"lineHeight": "1.3", "letterSpacing": "-0.01em", "fontWeight": "600"}],
                        "display-lg": ["48px", {"lineHeight": "1.2", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                        "headline-md": ["20px", {"lineHeight": "1.4", "fontWeight": "600"}],
                        "label-sm": ["12px", {"lineHeight": "1", "fontWeight": "500"}],
                        "body-md": ["16px", {"lineHeight": "1.5", "fontWeight": "400"}],
                        "body-sm": ["14px", {"lineHeight": "1.5", "fontWeight": "400"}],
                        "body-lg": ["18px", {"lineHeight": "1.6", "fontWeight": "400"}]
                    }
                },
            },
        }
    </script>
<style>
        /* Force fonts on landing pages to avoid mismatch */
        body {
            font-family: "Plus Jakarta Sans", "Inter", "Segoe UI", sans-serif !important;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        h1, h2, h3 {
            font-family: "Inter", "Plus Jakarta Sans", "Segoe UI", sans-serif !important;
        }

        .glass-nav {
            background: rgba(248, 249, 255, 0.8);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        .hero-gradient {
            background: radial-gradient(circle at top right, #dbe1ff 0%, #f8f9ff 100%);
        }
        .floating {
            animation: floating 3s ease-in-out infinite;
        }
        @keyframes floating {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }
        .bento-card {
            transition: all 0.3s ease;
        }
        .bento-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        /* Prominent login button in header */
        .login-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 40px;
            padding: 0 18px;
            background: rgba(255, 255, 255, 0.72);
            color: #004ac6;
            border: 1px solid rgba(0, 74, 198, 0.22);
            border-radius: 8px;
            box-shadow: 0 8px 22px rgba(18, 28, 42, 0.06);
            text-decoration: none;
            font-weight: 800;
            transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease, border-color 0.2s ease;
        }
        .login-btn:hover {
            transform: translateY(-2px);
            background: #ffffff;
            border-color: rgba(0, 74, 198, 0.42);
            box-shadow: 0 12px 28px rgba(18, 28, 42, 0.1);
        }
        @media (max-width: 900px) {
            /* Hide the header login button on small screens; use mobile menu link instead */
            .login-btn {
                display: none !important;
            }
        }
        /* CTA primary button: ensure centered label on landing pages */
        .cta-primary {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            height: 48px !important;
            padding: 0 18px !important;
            line-height: 1 !important;
            font-weight: 700 !important;
            min-width: 140px !important;
        }
        .cta-secondary {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            height: 48px !important;
            padding: 0 22px !important;
            line-height: 1 !important;
            font-weight: 700 !important;
            min-width: 220px !important;
        }
        .cta-primary .material-symbols-outlined,
        .cta-secondary .material-symbols-outlined { margin-right: 6px; display:inline-flex; align-items:center; }
        body > section:first-of-type {
            padding-top: 112px !important;
        }
        body > section:last-of-type {
            margin-bottom: 64px;
        }
        .landing-tech-stack {
            padding: 64px 24px;
            background: #ffffff;
        }
        .landing-tech-stack:nth-of-type(even) {
            background: #f8f9ff;
        }
        .tech-stack-heading,
        .tech-stack-grid {
            max-width: 1180px;
            margin-left: auto;
            margin-right: auto;
        }
        .tech-stack-heading {
            margin-bottom: 24px;
        }
        .tech-stack-heading h2 {
            margin: 8px 0 10px;
            color: #121c2a;
            font-size: 32px;
            line-height: 1.25;
            font-weight: 700;
        }
        .tech-stack-heading p {
            max-width: 760px;
            color: #434655;
            line-height: 1.6;
        }
        .tech-stack-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }
        .tech-card {
            display: flex;
            flex-direction: column;
            min-height: 164px;
            padding: 20px;
            background: #ffffff;
            border: 1px solid #c3c6d7;
            border-radius: 8px;
            box-shadow: 0 10px 24px rgba(18, 28, 42, 0.05);
        }
        .tech-card h3 {
            margin-bottom: 10px;
            color: #004ac6;
            font-size: 18px;
            line-height: 1.35;
            font-weight: 700;
        }
        .tech-card p {
            margin-bottom: 14px;
            color: #434655;
            line-height: 1.55;
        }
        .tech-card code {
            display: block;
            margin-top: auto;
            padding: 8px 10px;
            overflow-wrap: anywhere;
            color: #006242;
            background: #eff4ff;
            border: 1px solid #d9e3f6;
            border-radius: 6px;
            font-size: 12px;
        }
        @media (max-width: 900px) {
            .tech-stack-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body class="bg-background text-on-surface font-body-md overflow-x-hidden">
<?php
$landing_page = $landing_page ?? "home";
function landing_nav_class($page, $current) {
    $base = "font-label-md text-label-md transition-colors";
    if ($page === $current) {
        return $base . " text-primary font-bold border-b-2 border-primary";
    }
    return $base . " text-on-surface-variant hover:text-primary";
}
?>
<!-- Navbar -->
<nav class="fixed top-0 left-0 right-0 w-full z-50 glass-nav shadow-sm h-16 flex items-center px-margin-desktop relative">
<div class="flex items-center justify-between w-full">
<div class="flex items-center gap-stack-sm">
<img class="h-10 w-10 rounded-full object-cover bg-white" src="<?php echo h(app_url('img/logoedusafe.png')); ?>" alt="EduSafe AI">
<span class="font-headline-md text-headline-md font-bold text-primary">EduSafe AI</span>
</div>
<div class="hidden md:flex items-center gap-gutter">
<a class="<?php echo landing_nav_class('home', $landing_page); ?>" href="index.php">Trang ch&#7911;</a>
<a class="<?php echo landing_nav_class('features', $landing_page); ?>" href="features.php">T&iacute;nh n&#259;ng</a>
<a class="<?php echo landing_nav_class('solution', $landing_page); ?>" href="solution.php">Gi&#7843;i ph&aacute;p</a>
<a class="<?php echo landing_nav_class('pricing', $landing_page); ?>" href="pricing.php">B&#7843;ng gi&aacute;</a>
<a class="<?php echo landing_nav_class('about', $landing_page); ?>" href="about.php">V&#7873; ch&uacute;ng t&ocirc;i</a>
<a class="<?php echo landing_nav_class('contact', $landing_page); ?>" href="contact.php">Li&ecirc;n h&#7879;</a>
</div>
<div class="flex items-center gap-stack-sm md:gap-stack-md">
<button class="md:hidden inline-flex items-center justify-center h-11 w-11 rounded-xl border border-outline-variant bg-surface-container-lowest text-on-surface" type="button" aria-expanded="false" aria-controls="landingMobileMenu" data-landing-menu-toggle>
<span class="material-symbols-outlined">menu</span>
</button>
<a class="login-btn font-label-md text-label-md" href="auth/login.php">&#272;&#259;ng nh&#7853;p</a>
</div>
</div>
<div id="landingMobileMenu" class="hidden md:hidden absolute left-0 right-0 top-full border-t border-outline-variant bg-surface-container-lowest shadow-lg px-margin-mobile py-stack-md">
<div class="flex flex-col gap-2">
<a class="px-3 py-3 rounded-lg hover:bg-surface-container-low transition-colors <?php echo landing_nav_class('home', $landing_page); ?>" href="index.php">Trang ch&#7911;</a>
<a class="px-3 py-3 rounded-lg hover:bg-surface-container-low transition-colors <?php echo landing_nav_class('features', $landing_page); ?>" href="features.php">T&iacute;nh n&#259;ng</a>
<a class="px-3 py-3 rounded-lg hover:bg-surface-container-low transition-colors <?php echo landing_nav_class('solution', $landing_page); ?>" href="solution.php">Gi&#7843;i ph&aacute;p</a>
<a class="px-3 py-3 rounded-lg hover:bg-surface-container-low transition-colors <?php echo landing_nav_class('pricing', $landing_page); ?>" href="pricing.php">B&#7843;ng gi&aacute;</a>
<a class="px-3 py-3 rounded-lg hover:bg-surface-container-low transition-colors <?php echo landing_nav_class('about', $landing_page); ?>" href="about.php">V&#7873; ch&uacute;ng t&ocirc;i</a>
<a class="px-3 py-3 rounded-lg hover:bg-surface-container-low transition-colors <?php echo landing_nav_class('contact', $landing_page); ?>" href="contact.php">Li&ecirc;n h&#7879;</a>
<a class="px-3 py-3 rounded-lg bg-primary text-on-primary font-semibold" href="auth/login.php">&#272;&#259;ng nh&#7853;p</a>
</div>
</div>
</nav>
