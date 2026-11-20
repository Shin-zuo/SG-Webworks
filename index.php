<?php include 'components/layouts/header.php'; ?>

    <section id="home" class="aurora-hero min-h-screen flex items-center justify-center relative pt-20 pb-20">
        <div class="aurora-blob blob-1"></div>
        <div class="aurora-blob blob-2"></div>
        <div class="aurora-blob blob-3"></div>

        <div class="relative z-10 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid lg:grid-cols-2 gap-16 items-center">
            
            <div class="text-left reveal-on-scroll">
                
                <h1 class="text-5xl md:text-6xl lg:text-7xl font-extrabold text-white tracking-tight mb-6 leading-[1.1]">
                    We Engineer Digital Solutions That <br class="hidden lg:block">
                    <span class="text-gradient">Scale Your Business</span>
                </h1>
                
                <p class="text-lg md:text-xl text-gray-300 mb-10 leading-relaxed max-w-lg">
                    Stop settling for slow, off-the-shelf templates. We build high-performance, secure, and custom web platforms designed to turn visitors into revenue.
                </p>

                <div class="flex flex-col sm:flex-row gap-4 mb-12">
                    <a href="contact.php" class="px-8 py-4 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-lg transition-all shadow-lg hover:shadow-blue-500/30 flex items-center justify-center gap-2 transform hover:-translate-y-1">
                        Get a Free Consultation
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                    </a>
                    <a href="#solutions" class="px-8 py-4 bg-white/5 text-white border border-white/10 font-semibold rounded-lg hover:bg-white/10 transition-all backdrop-blur-sm flex items-center justify-center">
                        Explore Our Services
                    </a>
                </div>
            </div>

            <div class="hidden lg:block relative reveal-on-scroll delay-200">
                <div class="absolute -top-10 -right-10 w-64 h-64 bg-blue-600/20 rounded-full blur-3xl"></div>

                <div class="glass-panel relative w-full p-8 rounded-3xl z-10 transform transition-transform hover:scale-[1.01] duration-500">
                    <div class="flex justify-between items-center mb-8 border-b border-white/5 pb-4">
                        <div class="flex items-center gap-3">
                            <div class="w-3 h-3 rounded-full bg-red-500"></div>
                            <div class="w-3 h-3 rounded-full bg-yellow-500"></div>
                            <div class="w-3 h-3 rounded-full bg-green-500"></div>
                        </div>
                        <div class="text-xs text-gray-400 font-mono">sg-webworks-deploy.main</div>
                    </div>

                    <div class="grid grid-cols-2 gap-6">
                        <div class="bg-black/60 p-4 rounded-xl border border-white/5">
                            <p class="text-gray-400 text-xs uppercase tracking-wider mb-1">Performance Score</p>
                            <div class="flex items-end gap-2">
                                <span class="text-3xl font-bold text-white">98</span>
                                <span class="text-green-400 text-sm mb-1">/100</span>
                            </div>
                            <div class="w-full bg-gray-700 h-1 mt-2 rounded-full overflow-hidden">
                                <div class="bg-green-400 w-[98%] h-full"></div>
                            </div>
                        </div>
                        <div class="bg-black/60 p-4 rounded-xl border border-white/5">
                            <p class="text-gray-400 text-xs uppercase tracking-wider mb-1">Uptime Guarantee</p>
                            <div class="flex items-end gap-2">
                                <span class="text-3xl font-bold text-white">99.9%</span>
                            </div>
                            <div class="w-full bg-gray-700 h-1 mt-2 rounded-full overflow-hidden">
                                <div class="bg-blue-400 w-[99.9%] h-full"></div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 bg-black/80 p-4 rounded-xl font-mono text-xs text-gray-400 leading-relaxed border border-white/5">
                        <p><span class="text-purple-400">const</span> <span class="text-blue-300">growth</span> = <span class="text-yellow-300">await</span> SGWebworks.init({</p>
                        <p class="pl-4">security: <span class="text-green-400">'Enterprise'</span>,</p>
                        <p class="pl-4">speed: <span class="text-green-400">'Optimized'</span>,</p>
                        <p class="pl-4">scalability: <span class="text-blue-300">true</span></p>
                        <p>});</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="about" class="py-20 bg-white dark:bg-gray-800 transition-colors duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="lg:text-center mb-12 reveal-on-scroll">
                <h2 class="text-base text-blue-600 dark:text-blue-400 font-semibold tracking-wide uppercase" data-i18n="aboutHeaderPre">Who We Are</h2>
                <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-gray-900 dark:text-white sm:text-4xl" data-i18n="aboutHeaderMain">
                    Architecting the digital foundation for your sustained growth
                </p>
            </div>
            <div class="mt-4 max-w-3xl text-xl text-gray-500 dark:text-gray-400 lg:mx-auto text-center reveal-on-scroll delay-100">
                <p data-i18n="aboutBody">
                    At <span class="font-bold text-gray-900 dark:text-white">SG Webworks</span>, we specialize in crafting high-performance, scalable, and secure digital ecosystems. From managing complex global inventories to powering multi-tenant client portals, our mission is to make technology marketable, attractive, and **a strategic asset** for every client. We focus on innovation that delivers measurable ROI.
                </p>
            </div>
        </div>
    </section>

    <section id="differentiators" class="py-20 bg-gray-100 dark:bg-gray-950 transition-colors duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16 reveal-on-scroll">
                <h2 class="text-base text-blue-600 dark:text-blue-400 font-semibold tracking-wide uppercase" data-i18n="diffHeaderPre">Our Differentiators</h2>
                <p class="mt-2 text-3xl font-extrabold text-gray-900 dark:text-white sm:text-4xl" data-i18n="diffHeaderMain">
                    Why Partners Choose Us for Digital Transformation
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                <div class="bg-white dark:bg-gray-800 rounded-lg p-6 shadow-xl hover:shadow-2xl transition-all duration-300 border-t-4 border-brand-light reveal-on-scroll delay-100">
                    <div class="feature-icon mb-4 text-blue-600 dark:text-blue-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2" data-i18n="diffMobileTitle">Mobile-First Design</h3>
                    <p class="text-gray-600 dark:text-gray-400 text-sm" data-i18n="diffMobileBody">We ensure your website looks and works perfectly on all devices, from desktops to smartphones, maximizing your reach.</p>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-lg p-6 shadow-xl hover:shadow-2xl transition-all duration-300 border-t-4 border-brand-light reveal-on-scroll delay-200">
                    <div class="feature-icon mb-4 text-blue-600 dark:text-blue-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2" data-i18n="diffSecurityTitle">Reliable Security</h3>
                    <p class="text-gray-600 dark:text-gray-400 text-sm" data-i18n="diffSecurityBody">We implement industry-standard security practices to keep your data safe and protect your users from common threats.</p>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-lg p-6 shadow-xl hover:shadow-2xl transition-all duration-300 border-t-4 border-brand-light reveal-on-scroll delay-300">
                    <div class="feature-icon mb-4 text-blue-600 dark:text-blue-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2" data-i18n="diffUserTitle">User-Centric Design</h3>
                    <p class="text-gray-600 dark:text-gray-400 text-sm" data-i18n="diffUserBody">We focus on intuitive, clean interfaces that make it easy for your customers to find exactly what they need.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="solutions" class="py-20 bg-white dark:bg-gray-900 transition-colors duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16 reveal-on-scroll">
                <h2 class="text-base text-blue-600 dark:text-blue-400 font-semibold tracking-wide uppercase" data-i18n="solutionsHeaderPre">Our Products & Expertise</h2>
                <p class="mt-2 text-3xl font-extrabold text-gray-900 dark:text-white sm:text-4xl" data-i18n="solutionsHeaderMain">
                    Bespoke Digital Ecosystems & Custom Software
                </p>
            </div>

            <div class="flex flex-wrap justify-center gap-2 sm:gap-4 mb-10 reveal-on-scroll delay-100" id="solutions-filter">
                <span class="bg-blue-600 text-white px-5 py-2.5 rounded-full text-sm font-medium cursor-pointer transition-colors duration-200 shadow-md hover:bg-blue-700" data-filter="all" data-i18n="filterAll">Leading Solutions</span>
                <span class="bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-blue-600 hover:text-white px-5 py-2.5 rounded-full text-sm font-medium cursor-pointer transition-colors duration-200" data-filter="local" data-i18n="filterLocal">Para sa Local na Business</span>
                <span class="bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-blue-600 hover:text-white px-5 py-2.5 rounded-full text-sm font-medium cursor-pointer transition-colors duration-200" data-filter="customer" data-i18n="filterCustomer">Para sa Customers Mo</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 reveal-on-scroll delay-200" id="solutions-grid">
                
                <div class="bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl p-6 shadow-sm hover:shadow-xl hover:border-blue-500 transition-all duration-300 group" data-tags="all local">
                    <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900/30 rounded-lg flex items-center justify-center text-blue-600 dark:text-blue-400 mb-4 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2" data-i18n="sol1Title">Inventory System (IMS) – Stock Management</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed" data-i18n="sol1Body">Para sa retail, stock-in/stock-out, monitoring ng produkto, expiration tracking, at real-time inventory updates.</p>
                </div>

                <div class="bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl p-6 shadow-sm hover:shadow-xl hover:border-purple-500 transition-all duration-300 group" data-tags="all customer">
                    <div class="w-12 h-12 bg-purple-100 dark:bg-purple-900/30 rounded-lg flex items-center justify-center text-purple-600 dark:text-purple-400 mb-4 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2" data-i18n="sol2Title">Portal for Clients & Partners</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed" data-i18n="sol2Body">A secure platform for clients. They can view project status, upload files, request changes, and communicate.</p>
                </div>

                <div class="bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl p-6 shadow-sm hover:shadow-xl hover:border-red-500 transition-all duration-300 group" data-tags="local">
                    <div class="w-12 h-12 bg-red-100 dark:bg-red-900/30 rounded-lg flex items-center justify-center text-red-600 dark:text-red-400 mb-4 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2" data-i18n="sol4Title">HR App for New Hires & Compliance</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed" data-i18n="sol4Body">A digital onboarding system—ID uploads, contracts, training checklists, compliance records, and approvals.</p>
                </div>

                <div class="bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl p-6 shadow-sm hover:shadow-xl hover:border-indigo-500 transition-all duration-300 group" data-tags="customer local">
                    <div class="w-12 h-12 bg-indigo-100 dark:bg-indigo-900/30 rounded-lg flex items-center justify-center text-indigo-600 dark:text-indigo-400 mb-4 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2" data-i18n="sol5Title">E-commerce Configurator</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed" data-i18n="sol5Body">The customer can customize the product (size, features, colors), generate a quote, and place an order.</p>
                </div>

                <div class="bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl p-6 shadow-sm hover:shadow-xl hover:border-orange-500 transition-all duration-300 group" data-tags="local">
                    <div class="w-12 h-12 bg-orange-100 dark:bg-orange-900/30 rounded-lg flex items-center justify-center text-orange-600 dark:text-orange-400 mb-4 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2" data-i18n="sol7Title">Real Estate Marketing App</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed" data-i18n="sol7Body">Mobile-first app for property listing, viewing booking, CRM integration, and tracking leads and inquiries.</p>
                </div>

                <div class="bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl p-6 shadow-sm hover:shadow-xl hover:border-amber-500 transition-all duration-300 group" data-tags="local">
                    <div class="w-12 h-12 bg-amber-100 dark:bg-amber-900/30 rounded-lg flex items-center justify-center text-amber-600 dark:text-amber-400 mb-4 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 15.546c-.523 0-1.046.151-1.5.454a2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.704 2.704 0 01-3 0 2.701 2.701 0 00-1.5-.454M9 6v2m3-2v2m3-2v2M9 3h.01M12 3h.01M15 3h.01M21 21v-7a2 2 0 00-2-2H5a2 2 0 00-2 2v7h18zm-3-9v-2a2 2 0 00-2-2H8a2 2 0 00-2 2v2h12z"></path></svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2" data-i18n="sol8Title">Restaurant Management App</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed" data-i18n="sol8Body">Can be used for order taking, kitchen display system, ingredient inventory, sales reports, and staff management.</p>
                </div>

                <div class="bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl p-6 shadow-sm hover:shadow-xl hover:border-emerald-500 transition-all duration-300 group" data-tags="local">
                    <div class="w-12 h-12 bg-emerald-100 dark:bg-emerald-900/30 rounded-lg flex items-center justify-center text-emerald-600 dark:text-emerald-400 mb-4 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2-2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2" data-i18n="sol9Title">Store Management App</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed" data-i18n="sol9Body">Centralized system for daily sales monitoring, inventory, cashier tracking, and branch performance analytics.</p>
                </div>

                <div class="bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl p-6 shadow-sm hover:shadow-xl hover:border-yellow-500 transition-all duration-300 group" data-tags="local">
                    <div class="w-12 h-12 bg-yellow-100 dark:bg-yellow-900/30 rounded-lg flex items-center justify-center text-yellow-600 dark:text-yellow-400 mb-4 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 14l9-5-9-5-9 5 9 5z"></path><path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"></path></svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2" data-i18n="sol10Title">School Management System (SMS)</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed" data-i18n="sol10Body">A centralized system for enrollment, student records, class scheduling, grading, and parent portal access.</p>
                </div>

                <div class="bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl p-6 shadow-sm hover:shadow-xl hover:border-cyan-500 transition-all duration-300 group" data-tags="local">
                    <div class="w-12 h-12 bg-cyan-100 dark:bg-cyan-900/30 rounded-lg flex items-center justify-center text-cyan-600 dark:text-cyan-400 mb-4 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path></svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2" data-i18n="sol11Title">Building Visitor Control App</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed" data-i18n="sol11Body">Digital visitor registration with QR code check-in/out, visitor logs, and security monitoring.</p>
                </div>

                <div class="bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl p-6 shadow-sm hover:shadow-xl hover:border-lime-500 transition-all duration-300 group" data-tags="local">
                    <div class="w-12 h-12 bg-lime-100 dark:bg-lime-900/30 rounded-lg flex items-center justify-center text-lime-600 dark:text-lime-400 mb-4 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2" data-i18n="sol12Title">Customized Accounting System</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed" data-i18n="sol12Body">Financial system customized based on the business—invoice, expense tracking, reports, and tax-ready summaries.</p>
                </div>

                <div class="bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl p-6 shadow-sm hover:shadow-xl hover:border-emerald-500 transition-all duration-300 group" data-tags="local">
                    <div class="w-12 h-12 bg-emerald-100 dark:bg-emerald-900/30 rounded-lg flex items-center justify-center text-emerald-600 dark:text-emerald-400 mb-4 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2" data-i18n="sol13Title">Integrated Payroll System</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed" data-i18n="sol13Body">Custom payroll solution for salary computation, attendance sync, payslip generation, and employee portal.</p>
                </div>

            </div>
        </div>
    </section>

    <section id="process" class="py-20 bg-gray-50 dark:bg-gray-900 transition-colors duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16 reveal-on-scroll">
                <h2 class="text-base text-blue-600 dark:text-blue-400 font-semibold tracking-wide uppercase" data-i18n="processHeaderPre">Our Structured Approach</h2>
                <p class="mt-2 text-3xl font-extrabold tracking-tight text-gray-900 dark:text-white sm:text-4xl" data-i18n="processHeaderMain">
                    From Concept to Code: The SG Webworks Method
                </p>
            </div>

            <section class="sdlc-wiz-wrapper reveal-on-scroll delay-100">
                <div class="sdlc-wiz-steps">
                    <div class="sdlc-wiz-step active" onclick="goToStep(1)">
                        <div class="sdlc-wiz-circle">1</div>
                        <div class="sdlc-wiz-label" data-i18n="wStep1">Planning</div>
                    </div>
                    <div class="sdlc-wiz-step" onclick="goToStep(2)">
                        <div class="sdlc-wiz-circle">2</div>
                        <div class="sdlc-wiz-label" data-i18n="wStep2">Design</div>
                    </div>
                    <div class="sdlc-wiz-step" onclick="goToStep(3)">
                        <div class="sdlc-wiz-circle">3</div>
                        <div class="sdlc-wiz-label" data-i18n="wStep3">Build</div>
                    </div>
                    <div class="sdlc-wiz-step" onclick="goToStep(4)">
                        <div class="sdlc-wiz-circle">4</div>
                        <div class="sdlc-wiz-label" data-i18n="wStep4">Test</div>
                    </div>
                    <div class="sdlc-wiz-step" onclick="goToStep(5)">
                        <div class="sdlc-wiz-circle">5</div>
                        <div class="sdlc-wiz-label" data-i18n="wStep5">Deploy</div>
                    </div>
                    <div class="sdlc-wiz-step" onclick="goToStep(6)">
                        <div class="sdlc-wiz-circle">6</div>
                        <div class="sdlc-wiz-label" data-i18n="wStep6">Support</div>
                    </div>
                </div>

                <div class="sdlc-wiz-content-container">
                    <article id="wiz-panel-1" class="sdlc-wiz-panel active">
                        <h2 class="sdlc-wiz-title"><i class="fas fa-clipboard-list mr-2"></i> <span data-i18n="wPanel1Title">Planning & Analysis</span></h2>
                        <p class="sdlc-wiz-desc" data-i18n="wPanel1Desc">Define goals, scope, and technical requirements. This foundational stage ensures that the roadmap is clear and resources are allocated correctly.</p>
                        <ul class="sdlc-wiz-list">
                            <li data-i18n="wPanel1Li1">Detailed Requirement Gathering</li>
                            <li data-i18n="wPanel1Li2">Feasibility Study & Risk Analysis</li>
                            <li data-i18n="wPanel1Li3">Resource & Timeline Estimation</li>
                            <li data-i18n="wPanel1Li4">Technical Specification Docs</li>
                        </ul>
                    </article>
                    <article id="wiz-panel-2" class="sdlc-wiz-panel">
                        <h2 class="sdlc-wiz-title"><i class="fas fa-pencil-ruler mr-2"></i> <span data-i18n="wPanel2Title">Design & Prototyping</span></h2>
                        <p class="sdlc-wiz-desc" data-i18n="wPanel2Desc">Wireframes, UI/UX mockups, and client approval. We visualize the final product before writing a single line of code.</p>
                        <ul class="sdlc-wiz-list">
                            <li data-i18n="wPanel2Li1">UI/UX Mockups & Wireframes</li>
                            <li data-i18n="wPanel2Li2">Interactive Clickable Prototypes</li>
                            <li data-i18n="wPanel2Li3">Database Schema Design</li>
                            <li data-i18n="wPanel2Li4">System Architecture Planning</li>
                        </ul>
                    </article>
                    <article id="wiz-panel-3" class="sdlc-wiz-panel">
                        <h2 class="sdlc-wiz-title"><i class="fas fa-code mr-2"></i> <span data-i18n="wPanel3Title">Implementation</span></h2>
                        <p class="sdlc-wiz-desc" data-i18n="wPanel3Desc">Writing the actual code and building the system. We use modern frameworks to ensure scalability and security.</p>
                        <ul class="sdlc-wiz-list">
                            <li data-i18n="wPanel3Li1">Frontend & Backend Development</li>
                            <li data-i18n="wPanel3Li2">API Integration</li>
                            <li data-i18n="wPanel3Li3">Database Setup & Optimization</li>
                            <li data-i18n="wPanel3Li4">Code Reviews & Version Control</li>
                        </ul>
                    </article>
                    <article id="wiz-panel-4" class="sdlc-wiz-panel">
                        <h2 class="sdlc-wiz-title"><i class="fas fa-bug mr-2"></i> <span data-i18n="wPanel4Title">Testing & QA</span></h2>
                        <p class="sdlc-wiz-desc" data-i18n="wPanel4Desc">Rigorous testing to ensure bug-free delivery. We perform multiple testing cycles to identify and fix defects.</p>
                        <ul class="sdlc-wiz-list">
                            <li data-i18n="wPanel4Li1">Unit & Integration Testing</li>
                            <li data-i18n="wPanel4Li2">User Acceptance Testing (UAT)</li>
                            <li data-i18n="wPanel4Li3">Performance & Load Testing</li>
                            <li data-i18n="wPanel4Li4">Security Audits</li>
                        </ul>
                    </article>
                    <article id="wiz-panel-5" class="sdlc-wiz-panel">
                        <h2 class="sdlc-wiz-title"><i class="fas fa-rocket mr-2"></i> <span data-i18n="wPanel5Title">Deployment</span></h2>
                        <p class="sdlc-wiz-desc" data-i18n="wPanel5Desc">Launching the application to the live server. We ensure a smooth transition with zero downtime strategies.</p>
                        <ul class="sdlc-wiz-list">
                            <li data-i18n="wPanel5Li1">Cloud Environment Setup (AWS/Azure)</li>
                            <li data-i18n="wPanel5Li2">CI/CD Pipeline Configuration</li>
                            <li data-i18n="wPanel5Li3">Data Migration</li>
                            <li data-i18n="wPanel5Li4">Live Launch Execution</li>
                        </ul>
                    </article>
                    <article id="wiz-panel-6" class="sdlc-wiz-panel">
                        <h2 class="sdlc-wiz-title"><i class="fas fa-tools mr-2"></i> <span data-i18n="wPanel6Title">Maintenance</span></h2>
                        <p class="sdlc-wiz-desc" data-i18n="wPanel6Desc">Ongoing support, monitoring, and updates. Software is never truly finished; we help it grow with your business.</p>
                        <ul class="sdlc-wiz-list">
                            <li data-i18n="wPanel6Li1">24/7 System Monitoring (AIOps)</li>
                            <li data-i18n="wPanel6Li2">Bug Fixes & Security Patches</li>
                            <li data-i18n="wPanel6Li3">Server Scaling & Optimization</li>
                            <li data-i18n="wPanel6Li4">New Feature Rollouts</li>
                        </ul>
                    </article>
                </div>
                
                <div class="sdlc-wiz-footer">
                    <button class="sdlc-btn sdlc-btn-prev" onclick="changeStep(-1)">Back</button>
                    <button class="sdlc-btn sdlc-btn-next" onclick="changeStep(1)">Next Step</button>
                </div>
            </section>
        </div>
    </section>

    <section id="featured-projects" class="sdlc-wiz-wrapper reveal-on-scroll delay-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-end mb-12 reveal-on-scroll">
                <div>
                    <h2 class="text-base text-blue-600 dark:text-blue-400 font-semibold tracking-wide uppercase" data-i18n="featPre">Proof of Work</h2>
                    <p class="mt-2 text-3xl font-extrabold text-gray-900 dark:text-white sm:text-4xl" data-i18n="featMain">
                        Recent Systems Built
                    </p>
                </div>
                <a href="project.php" class="hidden md:inline-flex items-center text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300 font-semibold transition-colors">
                    <span data-i18n="featViewAll">View All Projects</span>
                    <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="bg-white dark:bg-gray-800 rounded-xl overflow-hidden shadow-lg border border-gray-100 dark:border-gray-700 group reveal-on-scroll delay-100">
                    <div class="bg-gray-200 dark:bg-gray-700 p-3 flex gap-2 items-center">
                        <div class="w-3 h-3 rounded-full bg-red-400"></div>
                        <div class="w-3 h-3 rounded-full bg-yellow-400"></div>
                        <div class="w-3 h-3 rounded-full bg-green-400"></div>
                    </div>
                    <div class="h-48 bg-gray-800 relative overflow-hidden border-b border-gray-200 dark:border-gray-700">
                        <a href="visitor-management.php" title="Open Visitor Management System screenshot carousel" aria-label="Open Visitor Management System screenshot carousel">
                            <img src="assets/images/vms/vms-1.png" alt="Visitor Management System project preview" class="w-full h-full object-cover object-top">
                        </a>
</div>
                    <div class="p-6">
                        <div class="flex flex-wrap gap-2 mb-3">
                            <span class="px-2 py-1 text-xs font-semibold bg-blue-100 text-blue-600 dark:bg-blue-900/30 dark:text-blue-400 rounded">TypeScript</span>
                            <span class="px-2 py-1 text-xs font-semibold bg-indigo-100 text-indigo-600 dark:bg-indigo-900/30 dark:text-indigo-400 rounded">React</span>
                            <span class="px-2 py-1 text-xs font-semibold bg-green-100 text-green-600 dark:bg-green-900/30 dark:text-green-400 rounded">Node.js</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Visitor Management System</h3>
                        <p class="text-gray-600 dark:text-gray-400 text-sm mb-4">A comprehensive facility tracking platform designed to secure and monitor building traffic. It streamlines the check-in process, handles hardware integrations, and provides live occupancy data.</p>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-xl overflow-hidden shadow-lg border border-gray-100 dark:border-gray-700 group reveal-on-scroll delay-200">
                    <div class="bg-gray-200 dark:bg-gray-700 p-3 flex gap-2 items-center">
                        <div class="w-3 h-3 rounded-full bg-red-400"></div>
                        <div class="w-3 h-3 rounded-full bg-yellow-400"></div>
                        <div class="w-3 h-3 rounded-full bg-green-400"></div>
                    </div>
                    <div class="h-48 bg-gray-800 relative overflow-hidden border-b border-gray-200 dark:border-gray-700">
                       <a href="llas-accounting.php" title="Open LLAS Accounting System screenshot carousel" aria-label="Open LLAS Accounting System screenshot carousel">
                           <img src="assets/images/llas-accounting/llas-1.png" alt="LLAS Accounting System project preview" class="w-full h-full object-cover object-top">
                       </a>
</div>
                    <div class="p-6">
                        <div class="flex flex-wrap gap-2 mb-3">
                            <span class="px-2 py-1 text-xs font-semibold bg-blue-100 text-blue-600 dark:bg-blue-900/30 dark:text-blue-400 rounded">TypeScript</span>
                            <span class="px-2 py-1 text-xs font-semibold bg-indigo-100 text-indigo-600 dark:bg-indigo-900/30 dark:text-indigo-400 rounded">React</span>
                            <span class="px-2 py-1 text-xs font-semibold bg-green-100 text-green-600 dark:bg-green-900/30 dark:text-green-400 rounded">Node.js</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">LLAS Accounting System</h3>
                        <p class="text-gray-600 dark:text-gray-400 text-sm mb-4">A single-entry bookkeeping platform designed specifically for Filipino small businesses and professionals to maintain strict, BIR-compliant financial records.</p>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-xl overflow-hidden shadow-lg border border-gray-100 dark:border-gray-700 group reveal-on-scroll delay-300">
                    <div class="bg-gray-200 dark:bg-gray-700 p-3 flex gap-2 items-center">
                        <div class="w-3 h-3 rounded-full bg-red-400"></div>
                        <div class="w-3 h-3 rounded-full bg-yellow-400"></div>
                        <div class="w-3 h-3 rounded-full bg-green-400"></div>
                    </div>
                    <div class="h-48 bg-gray-800 relative overflow-hidden border-b border-gray-200 dark:border-gray-700">
   <img src="assets/images/college-tutor/Screenshot (14).png" alt="Project Screenshot 4" class="w-full h-full object-cover object-top">
</div>
                    <div class="p-6">
                        <div class="flex flex-wrap gap-2 mb-3">
                            <span class="px-2 py-1 text-xs font-semibold bg-blue-100 text-blue-600 dark:bg-blue-900/30 dark:text-blue-400 rounded">React</span>
                            <span class="px-2 py-1 text-xs font-semibold bg-indigo-100 text-indigo-600 dark:bg-indigo-900/30 dark:text-indigo-400 rounded">AI/ML</span>
                            <span class="px-2 py-1 text-xs font-semibold bg-green-100 text-green-600 dark:bg-green-900/30 dark:text-green-400 rounded">PWA</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">College Tutor</h3>
                        <p class="text-gray-600 dark:text-gray-400 text-sm mb-4">An AI-assisted online study platform designed for college students, offering structured lessons, practice quizzes, and 24/7 AI tutoring across 42+ degree programs with offline access and Progressive Web App capabilities.</p>
                        <a href="slideshow.php" class="inline-flex items-center text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300 font-semibold transition-colors">
                            View Slideshow
                            <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="mt-8 text-center md:hidden reveal-on-scroll">
                <a href="project.php" class="inline-flex items-center justify-center px-6 py-3 border border-gray-300 dark:border-gray-600 rounded-md text-base font-medium text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                    <span data-i18n="featViewAll">View All Projects</span>
                </a>
            </div>
        </div>
    </section>

    <section id="contact" class="py-20 bg-gray-100 dark:bg-gray-950 transition-colors duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16 reveal-on-scroll">
                <h2 class="text-3xl font-extrabold text-gray-900 dark:text-white sm:text-4xl" data-i18n="contactHeaderMain">
                    Let's Build Something Exceptional
                </h2>
                <p class="mt-4 text-xl text-gray-500 dark:text-gray-400" data-i18n="contactHeaderSub">
                    Get in touch with SG Webworks for a strategic consultation.
                </p>
                <div class="mt-8">
                    <a href="contact.php" class="inline-flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 md:py-4 md:text-lg md:px-10 transition-all duration-300 shadow-lg hover:shadow-xl" data-i18n="btnQuote">
                        Contact Us
                    </a>
                </div>
            </div>
        </div>
    </section>

   <script>
        // --- Wizard Logic ---
        let currentStep = 1;
        const totalSteps = 6;
        function goToStep(stepNum) {
            currentStep = stepNum;
            updateWizard();
        }
        function changeStep(direction) {
            const newStep = currentStep + direction;
            if (newStep >= 1 && newStep <= totalSteps) {
                currentStep = newStep;
                updateWizard();
                if (direction === 1) { 
                    const section = document.getElementById('process');
                    if (section) {
                        const headerOffset = 100; 
                        const elementPosition = section.getBoundingClientRect().top;
                        const offsetPosition = elementPosition + window.scrollY - headerOffset;
                        window.scrollTo({ top: offsetPosition, behavior: "smooth" });
                    }
                }
            }
        }
        function updateWizard() {
            for (let i = 1; i <= totalSteps; i++) {
                const stepEl = document.querySelector(`.sdlc-wiz-step:nth-child(${i})`);
                stepEl.classList.remove('active', 'completed');
                if (i === currentStep) {
                    stepEl.classList.add('active');
                } else if (i < currentStep) {
                    stepEl.classList.add('completed');
                }
            }
            const panels = document.querySelectorAll('.sdlc-wiz-panel');
            panels.forEach(panel => panel.classList.remove('active'));
            document.getElementById(`wiz-panel-${currentStep}`).classList.add('active');
        }

        // --- Solutions Filter Logic ---
        const solutionsFilter = document.getElementById('solutions-filter');
        const solutionCards = document.querySelectorAll('#solutions-grid > div');
        const filterSpans = document.querySelectorAll('#solutions-filter > span');
        if (solutionsFilter) {
            solutionsFilter.addEventListener('click', (e) => {
                if (e.target.tagName === 'SPAN') {
                    const filter = e.target.getAttribute('data-filter');
                    filterSpans.forEach(span => {
                        span.classList.remove('bg-blue-600', 'text-white', 'shadow-md');
                        span.classList.add('bg-gray-100', 'dark:bg-gray-800', 'text-gray-700', 'dark:text-gray-300');
                    });
                    e.target.classList.remove('bg-gray-100', 'dark:bg-gray-800', 'text-gray-700', 'dark:text-gray-300');
                    e.target.classList.add('bg-blue-600', 'text-white', 'shadow-md');
                    solutionCards.forEach(card => {
                        const tags = card.getAttribute('data-tags').split(' ');
                        card.style.display = (filter === 'all' || tags.includes(filter)) ? 'block' : 'none';
                    });
                }
            });
        }
    </script>

<?php include 'components/layouts/footer.php'; ?>