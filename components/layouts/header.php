<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <?php if (isset($pageTitle, $pageDescription)): ?>
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <meta name="title" content="<?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?>">
    <meta name="description" content="<?= htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8') ?>">
    <?php else: ?>
    <title data-i18n="pageTitle">SG Web Software Development Services</title>
    
    <meta name="title" content="SG Web Software Development Services">
    <meta name="description" content="We specialize in crafting high-performance custom software, enterprise POS systems, real estate broker management platforms, and secure digital ecosystems using modern technologies like React, Next.js, Node.js, and Laravel.">
    <?php endif; ?>
    <meta name="keywords" content="Custom Software Development, Web Applications, POS Systems, Inventory Management, Real Estate Software, Accounting Systems, Laravel, React, Node.js, Next.js, API Integration">
    <meta name="author" content="SG Web Software Development Services">
    <meta name="robots" content="index, follow">
    <meta name="theme-color" content="#1E40AF"> <meta property="og:type" content="website">
    <?php if (isset($pageTitle, $pageDescription)): ?>
    <meta property="og:title" content="<?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:description" content="<?= htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8') ?>">
    <?php else: ?>
    <meta property="og:url" content="https://www.yourdomain.com/"> <meta property="og:title" content="SG Web Software Development Services">
    <meta property="og:description" content="We specialize in crafting high-performance custom software, enterprise POS systems, and secure digital ecosystems.">
    <?php endif; ?>

    
    <link rel="icon" type="image/png" href="sg-logo.jpg" sizes="32x32">  
    <link rel="shortcut icon" href="sg-logo.jpg" type="image/x-icon">
    <link rel="apple-touch-icon" href="sg-logo.jpg" sizes="180x180">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: { brand: { light: '#3B82F6', dark: '#1E40AF' } },
                    fontFamily: { sans: ['Inter', 'sans-serif'] }
                }
            }
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/top-navbar.css">
    
    <style>
        /* SCROLL REVEAL ANIMATIONS */
        .reveal-on-scroll { opacity: 0; transition: opacity 0.6s ease-out, transform 0.6s ease-out; transform: translateY(20px); }
        .reveal-on-scroll.is-visible { opacity: 1; transform: translateY(0); }
        .delay-100 { transition-delay: 0.1s; }
        .delay-200 { transition-delay: 0.2s; }
        .delay-300 { transition-delay: 0.3s; }

        /* AURORA ANIMATION */
        .aurora-hero { background-color: #020617; position: relative; overflow: hidden; isolation: isolate; }
        .aurora-blob { 
            position: absolute; 
            filter: blur(90px); 
            opacity: 0.3; 
            animation: auroraMove 10s infinite alternate; 
            z-index: -1; 
            border-radius: 50%; 
        }
        .blob-1 { top: -10%; left: -10%; width: 50vw; height: 50vw; background: #2563eb; animation-duration: 12s; }
        .blob-2 { bottom: -10%; right: -10%; width: 40vw; height: 40vw; background: #4f46e5; animation-duration: 8s; animation-direction: alternate-reverse; }
        .blob-3 { top: 30%; left: 40%; width: 30vw; height: 30vw; background: #0891b2; animation-duration: 15s; }
        @keyframes auroraMove { 0% { transform: translate(0, 0) scale(1); } 100% { transform: translate(20px, -20px) scale(1.1); } }

        /* GLASSMORPHISM - DARKER TINT */
        .glass-panel { 
            background: rgba(5, 5, 10, 0.9); 
            backdrop-filter: blur(16px); 
            -webkit-backdrop-filter: blur(16px); 
            border: 1px solid rgba(255, 255, 255, 0.05); 
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5); 
        }
        .text-gradient { background: linear-gradient(to right, #60a5fa, #c084fc); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }

        /* SDLC WIZARD STYLES */
        .sdlc-wiz-wrapper { --wiz-primary: #545af9; --wiz-primary-light: #eef0ff; --wiz-text-main: #2d3748; --wiz-text-muted: #718096; --wiz-bg: #ffffff; max-width: 1100px; margin: 50px auto; background: var(--wiz-bg); border-radius: 16px; box-shadow: 0 10px 40px rgba(0,0,0,0.08); padding: 40px; position: relative; overflow: hidden; }
        .sdlc-wiz-steps { display: flex; justify-content: space-between; position: relative; margin-bottom: 40px; }
        .sdlc-wiz-steps::before { content: ""; position: absolute; top: 25px; left: 0; right: 0; height: 4px; background: #e2e8f0; z-index: 0; transform: translateY(-50%); }
        .sdlc-wiz-step { position: relative; z-index: 1; text-align: center; width: 100%; cursor: pointer; }
        .sdlc-wiz-circle { width: 50px; height: 50px; background: white; border: 3px solid #e2e8f0; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 10px auto; font-weight: 700; font-size: 18px; color: var(--wiz-text-muted); transition: all 0.3s ease; }
        .sdlc-wiz-label { font-size: 14px; font-weight: 600; color: var(--wiz-text-muted); transition: color 0.3s ease; }
        .sdlc-wiz-step.active .sdlc-wiz-circle, .sdlc-wiz-step.completed .sdlc-wiz-circle { border-color: var(--wiz-primary); background: var(--wiz-primary); color: white; box-shadow: 0 0 0 5px var(--wiz-primary-light); }
        .sdlc-wiz-step.active .sdlc-wiz-label { color: var(--wiz-primary); }
        .sdlc-wiz-content-container { min-height: 350px; border: 1px solid #edf2f7; border-radius: 12px; padding: 30px; background: #fcfdff; }
        .sdlc-wiz-panel { display: none; animation: fadeIn 0.5s ease; }
        .sdlc-wiz-panel.active { display: block; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        .sdlc-wiz-title { font-size: 26px; color: var(--wiz-primary); margin-bottom: 15px; display: flex; align-items: center; gap: 10px; }
        .sdlc-wiz-desc { font-size: 16px; line-height: 1.7; color: var(--wiz-text-main); margin-bottom: 25px; }
        .sdlc-wiz-list { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; list-style: none; padding: 0; }
        .sdlc-wiz-list li { position: relative; padding-left: 25px; color: var(--wiz-text-muted); }
        .sdlc-wiz-list li::before { content: "✔"; position: absolute; left: 0; color: var(--wiz-primary); font-weight: bold; }
        .sdlc-wiz-footer { display: none; justify-content: space-between; margin-top: 30px; border-top: 1px solid #edf2f7; padding-top: 20px; }
        .sdlc-btn { padding: 12px 25px; border-radius: 8px; border: none; cursor: pointer; font-weight: 600; font-size: 14px; transition: all 0.3s; }
        .sdlc-btn-prev { background: #edf2f7; color: var(--wiz-text-muted); }
        .sdlc-btn-prev:hover { background: #e2e8f0; }
        .sdlc-btn-next { background: var(--wiz-primary); color: white; }
        .sdlc-btn-next:hover { background: #4347d9; }
        
        .dark .sdlc-wiz-wrapper { --wiz-bg: #1f2937; --wiz-text-main: #f3f4f6; --wiz-text-muted: #9ca3af; box-shadow: 0 10px 40px rgba(0,0,0,0.4); }
        .dark .sdlc-wiz-content-container { background: #111827; border-color: #374151; }
        .dark .sdlc-wiz-steps::before { background: #374151; }
        .dark .sdlc-wiz-circle { background: #1f2937; border-color: #374151; }
        .dark .sdlc-btn-prev { background: #374151; color: #e5e7eb; }
        .dark .sdlc-btn-prev:hover { background: #4b5563; }
        @media (max-width: 768px) { .sdlc-wiz-wrapper { padding: 20px; } .sdlc-wiz-steps { display: none; } .sdlc-wiz-footer { display: flex; } .sdlc-wiz-list { grid-template-columns: 1fr; } }
    </style>
</head>
<body class="bg-gray-50 text-gray-900 dark:bg-gray-900 dark:text-gray-100 font-sans transition-colors duration-300">

    <nav id="main-nav" class="fixed w-full z-50 transition-all duration-300 bg-transparent py-2">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex-shrink-0 flex items-center space-x-2">
                    <img src="sg-logo.jpg" alt="SG Webworks Logo" class="h-8 w-auto">
                    <a id="nav-logo-text" href="./" class="font-bold text-2xl tracking-tighter text-white transition-colors duration-300">
                        SGW Software Development Services
                    </a>
                </div>

                <div class="hidden md:block">
                    <div class="ml-10 flex items-baseline space-x-4">
                        <a href="./" class="nav-link px-3 py-2 rounded-md text-sm transition-colors" data-i18n="navHome">Home</a>
                        <a href="about" class="nav-link px-3 py-2 rounded-md text-sm transition-colors" data-i18n="navAbout">About</a>
                        <a href="contact" class="nav-link px-3 py-2 rounded-md text-sm transition-colors" data-i18n="navContact">Contact Us</a>
                        <a href="project.php" class="nav-link px-3 py-2 rounded-md text-sm transition-colors" data-i18n="navProjects">Projects</a>
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <button id="theme-toggle" class="p-2 rounded-full bg-white/20 text-white hover:bg-white/40 backdrop-blur-md focus:outline-none transition-all">
                        <svg id="theme-toggle-light-icon" class="hidden w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" fill-rule="evenodd" clip-rule="evenodd"></path></svg>
                        <svg id="theme-toggle-dark-icon" class="hidden w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path></svg>
                    </button>

                    <div class="-mr-2 flex md:hidden">
                        <button type="button" id="mobile-menu-button" class="inline-flex items-center justify-center p-2 rounded-md text-white hover:bg-white/20 focus:outline-none transition-all">
                            <span class="sr-only">Open main menu</span>
                            <svg class="block h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="hidden md:hidden bg-white/95 dark:bg-gray-900/95 backdrop-blur-xl border-t border-gray-200 dark:border-gray-800 shadow-xl transition-all" id="mobile-menu">
            <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3 text-center">
                <a href="./" class="block px-3 py-2 rounded-md text-base font-medium text-gray-900 dark:text-gray-100 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors" data-i18n="navHome">Home</a>
                <a href="about" class="block px-3 py-2 rounded-md text-base font-medium text-gray-900 dark:text-gray-100 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors" data-i18n="navAbout">About</a>
                <a href="contact" class="block px-3 py-2 rounded-md text-base font-medium text-gray-900 dark:text-gray-100 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors" data-i18n="navContact">Contact Us</a>
                <a href="project.php" class="block px-3 py-2 rounded-md text-base font-medium text-gray-900 dark:text-gray-100 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors" data-i18n="navProjects">Projects</a>
            </div>
        </div>
    </nav>