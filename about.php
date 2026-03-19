<?php include 'components/layouts/header.php' ?>
    <style>
        /* SCROLL REVEAL ANIMATIONS */
        .reveal-on-scroll {
            opacity: 0;
            transition: opacity 0.6s ease-out, transform 0.6s ease-out;
            transform: translateY(20px);
        }
        .reveal-on-scroll.is-visible {
            opacity: 1;
            transform: translateY(0);
        }
        .delay-100 { transition-delay: 0.1s; }
        .delay-200 { transition-delay: 0.2s; }
        .delay-300 { transition-delay: 0.3s; }

        /* --- AURORA ANIMATION (DIMMED) --- */
        .aurora-hero {
            background-color: #020617;
            position: relative;
            overflow: hidden;
            isolation: isolate;
        }
        .aurora-blob {
            position: absolute;
            filter: blur(80px);
            opacity: 0.3; /* CHANGED: Reduced opacity for darker look */
            animation: auroraMove 15s infinite alternate;
            z-index: -1;
            border-radius: 50%;
        }
        .blob-1 { top: -20%; right: 0%; width: 50vw; height: 50vw; background: #3b82f6; animation-duration: 20s; }
        .blob-2 { bottom: -10%; left: -10%; width: 40vw; height: 40vw; background: #8b5cf6; animation-duration: 15s; }
        
        @keyframes auroraMove {
            0% { transform: translate(0, 0) scale(1); }
            100% { transform: translate(-30px, 30px) scale(1.1); }
        }

        /* --- GLASSMORPHISM UI (DARKER) --- */
        .glass-panel { 
            background: rgba(5, 5, 10, 0.9); /* CHANGED: Very dark background */
            backdrop-filter: blur(20px); 
            -webkit-backdrop-filter: blur(20px); 
            border: 1px solid rgba(255, 255, 255, 0.05); 
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.7); 
        }
        
        /* Text Gradient */
        .text-gradient {
            background: linear-gradient(to right, #60a5fa, #c084fc);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Floating Animation */
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
        }
        .animate-float { animation: float 6s ease-in-out infinite; }
    </style>


    <section class="aurora-hero min-h-[60vh] flex items-center justify-center relative pt-32 pb-16">
        <div class="aurora-blob blob-1"></div>
        <div class="aurora-blob blob-2"></div>
        
        <div class="relative z-10 w-full max-w-4xl mx-auto px-4 text-center reveal-on-scroll">
            <span class="inline-block py-1 px-3 rounded-full bg-blue-600/20 border border-blue-400/30 text-blue-100 text-xs font-bold tracking-widest uppercase mb-6 backdrop-blur-md shadow-lg">
                Driven By Innovation
            </span>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold text-white tracking-tight mb-6">
                We Are The Architects of the <br class="hidden md:block">
                <span class="text-gradient">Digital Future</span>
            </h1>
            <p class="text-lg text-gray-300 max-w-2xl mx-auto leading-relaxed">
                SGW Software Development Services isn't just a development agency. We are your strategic technology partner, turning complex problems into elegant, scalable solutions.
            </p>
        </div>
    </section>

    <section class="py-20 bg-white dark:bg-gray-900 transition-colors duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                
                <div class="reveal-on-scroll">
                    <h2 class="text-3xl font-extrabold text-gray-900 dark:text-white mb-6">More Than Just Code</h2>
                    <div class="w-20 h-1.5 bg-blue-600 rounded-full mb-8"></div>
                    
                    <div class="space-y-6 text-lg text-gray-600 dark:text-gray-400">
                        <p data-i18n="storyP1">
                            At <span class="font-bold text-gray-900 dark:text-white">SGW Software Development Services</span>, we believe that technology should be an asset, not a hurdle. Founded with a vision to bridge the gap between complex technical requirements and user-friendly experiences, we have grown into a premier digital solutions partner.
                        </p>
                        <p data-i18n="storyP2">
                            From managing complex global inventories to powering multi-tenant client portals, our mission is to make technology marketable, attractive, and **a strategic asset**. We don't just deliver software; we deliver measurable ROI and long-term peace of mind.
                        </p>
                    </div>
                </div>

                <div class="relative reveal-on-scroll delay-200 h-[400px]">
                    <div class="absolute inset-0 bg-gradient-to-br from-blue-50 to-white dark:from-gray-800 dark:to-gray-900 rounded-3xl transform rotate-3 transition-transform duration-500 border border-gray-100 dark:border-gray-700"></div>
                    
                    <div class="glass-panel absolute inset-0 rounded-3xl flex items-center justify-center overflow-hidden transform transition-transform hover:-rotate-1 duration-500">
                        <div class="absolute inset-0 opacity-20" style="background-image: radial-gradient(#60a5fa 1px, transparent 1px); background-size: 30px 30px;"></div>
                        
                        <div class="relative w-full h-full animate-float">
                            <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-24 h-24 bg-blue-600 rounded-full flex items-center justify-center shadow-lg shadow-blue-500/50 z-20">
                                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                            </div>
                            
                            <div class="absolute top-1/2 left-1/2 w-[200px] h-[2px] bg-gradient-to-r from-blue-500 to-transparent transform -translate-x-1/2 -translate-y-1/2 rotate-45"></div>
                            <div class="absolute top-1/2 left-1/2 w-[200px] h-[2px] bg-gradient-to-r from-blue-500 to-transparent transform -translate-x-1/2 -translate-y-1/2 -rotate-45"></div>

                            <div class="absolute top-1/4 left-1/4 w-12 h-12 glass-panel rounded-full flex items-center justify-center animate-bounce" style="animation-duration: 3s">
                                <i class="fas fa-mobile-alt text-blue-400"></i>
                            </div>
                            <div class="absolute bottom-1/4 right-1/4 w-14 h-14 glass-panel rounded-full flex items-center justify-center animate-bounce" style="animation-duration: 4s">
                                <i class="fas fa-cloud text-purple-400"></i>
                            </div>
                            <div class="absolute top-1/3 right-1/4 w-10 h-10 glass-panel rounded-full flex items-center justify-center animate-bounce" style="animation-duration: 5s">
                                <i class="fas fa-code text-green-400"></i>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section class="py-10 bg-gray-900 border-y border-gray-800 relative overflow-hidden">
        <div class="absolute top-0 left-0 w-full h-full opacity-20 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAiIGhlaWdodD0iMjAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGNpcmNsZSBjeD0iMSIgY3k9IjEiIGZpbGw9InJnYmEoMjU1LDI1NSwyNTUsMC4yKSIvPjwvc3ZnPg==')]"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center divide-y md:divide-y-0 md:divide-x divide-gray-700/50">
                <div class="reveal-on-scroll delay-100 pt-4 md:pt-0">
                    <div class="text-3xl md:text-4xl font-bold text-white mb-1">100%</div>
                    <div class="text-xs uppercase tracking-widest text-gray-400">Client Satisfaction</div>
                </div>
                <div class="reveal-on-scroll delay-200 pt-4 md:pt-0">
                    <div class="text-3xl md:text-4xl font-bold text-white mb-1">24/7</div>
                    <div class="text-xs uppercase tracking-widest text-gray-400">System Support</div>
                </div>
                <div class="reveal-on-scroll delay-300 pt-4 md:pt-0">
                    <div class="text-3xl md:text-4xl font-bold text-white mb-1">Global</div>
                    <div class="text-xs uppercase tracking-widest text-gray-400">Client Reach</div>
                </div>
            </div>
        </div>
    </section>

    <section id="values" class="py-20 bg-gray-50 dark:bg-gray-950 transition-colors duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16 reveal-on-scroll">
                <h2 class="text-base text-blue-600 dark:text-blue-400 font-semibold tracking-wide uppercase" data-i18n="valuesHeaderPre">Our Philosophy</h2>
                <p class="mt-2 text-3xl font-extrabold text-gray-900 dark:text-white sm:text-4xl" data-i18n="valuesHeaderMain">
                    Core Values That Drive Us
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-white dark:bg-gray-800 rounded-xl p-8 shadow-lg border-t-4 border-blue-500 hover:-translate-y-2 transition-transform duration-300 reveal-on-scroll delay-100">
                    <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900/30 rounded-lg flex items-center justify-center text-blue-600 dark:text-blue-400 mb-6">
                        <i class="fas fa-lightbulb text-xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3" data-i18n="val1Title">Innovation</h3>
                    <p class="text-gray-600 dark:text-gray-400 text-sm leading-relaxed" data-i18n="val1Text">We constantly challenge the status quo to find smarter, faster ways to solve problems.</p>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-xl p-8 shadow-lg border-t-4 border-purple-500 hover:-translate-y-2 transition-transform duration-300 reveal-on-scroll delay-200">
                    <div class="w-12 h-12 bg-purple-100 dark:bg-purple-900/30 rounded-lg flex items-center justify-center text-purple-600 dark:text-purple-400 mb-6">
                        <i class="fas fa-handshake text-xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3" data-i18n="val2Title">Integrity</h3>
                    <p class="text-gray-600 dark:text-gray-400 text-sm leading-relaxed" data-i18n="val2Text">Transparent communication and honest pricing. We treat your business like our own.</p>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-xl p-8 shadow-lg border-t-4 border-green-500 hover:-translate-y-2 transition-transform duration-300 reveal-on-scroll delay-300">
                    <div class="w-12 h-12 bg-green-100 dark:bg-green-900/30 rounded-lg flex items-center justify-center text-green-600 dark:text-green-400 mb-6">
                        <i class="fas fa-tachometer-alt text-xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3" data-i18n="val3Title">Agility</h3>
                    <p class="text-gray-600 dark:text-gray-400 text-sm leading-relaxed" data-i18n="val3Text">We adapt quickly to changing market needs, ensuring you are never left behind.</p>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-xl p-8 shadow-lg border-t-4 border-yellow-500 hover:-translate-y-2 transition-transform duration-300 reveal-on-scroll delay-100">
                    <div class="w-12 h-12 bg-yellow-100 dark:bg-yellow-900/30 rounded-lg flex items-center justify-center text-yellow-600 dark:text-yellow-400 mb-6">
                        <i class="fas fa-chart-line text-xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3" data-i18n="val4Title">Growth</h3>
                    <p class="text-gray-600 dark:text-gray-400 text-sm leading-relaxed" data-i18n="val4Text">Your success is our metric. We build systems designed to scale as your revenue grows.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-20 bg-gray-100 dark:bg-gray-900 transition-colors duration-300">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center reveal-on-scroll">
            <h2 class="text-3xl font-extrabold text-gray-900 dark:text-white sm:text-4xl mb-6" data-i18n="ctaTitle">
                Ready to Transform Your Business?
            </h2>
            <p class="text-xl text-gray-500 dark:text-gray-400 mb-10" data-i18n="ctaText">
                Let's discuss how we can build the perfect digital ecosystem for your needs.
            </p>
            <a href="contact" class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 px-10 rounded-full shadow-lg transition-all duration-300 transform hover:scale-105" data-i18n="ctaBtn">
                Start a Conversation
            </a>
        </div>
    </section>

    <!-- <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Organization",
      "name": "SG Webworks",
      "url": "https://www.sgwebworks.com",
      "logo": "https://www.sgwebworks.com/sg-logo.jpg",
      "contactPoint": {
        "@type": "ContactPoint",
        "telephone": "+63-922-839-4411",
        "contactType": "customer service"
      },
      "sameAs": [
        "https://www.facebook.com/sgwebworks"
      ]
    }
    </script> -->
<?php include 'components/layouts/footer.php'; ?>