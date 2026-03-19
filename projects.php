<?php include 'components/layouts/header.php' ?>

<main class="flex-grow pt-32 pb-12 bg-gray-50 dark:bg-gray-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center mb-16 reveal-on-scroll">
            <h1 class="text-4xl md:text-5xl font-extrabold text-gray-900 dark:text-white mb-4" data-i18n="projTitle">
                Sample <span class="text-blue-600 dark:text-blue-400">Projects</span>
            </h1>
            <p class="text-xl text-gray-600 dark:text-gray-400 max-w-2xl mx-auto" data-i18n="projSub">
                A visual tour of the platforms we've built.
            </p>
        </div>

        <div class="space-y-24">
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center reveal-on-scroll">
                <div>
                    <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-4" data-i18n="p1Title">Visitor Management System</h2>
                    <div class="flex flex-wrap gap-2 mb-6">
                        <span class="px-3 py-1 text-sm font-semibold bg-blue-100 text-blue-600 dark:bg-blue-900/30 dark:text-blue-400 rounded-full">TypeScript</span>
                        <span class="px-3 py-1 text-sm font-semibold bg-indigo-100 text-indigo-600 dark:bg-indigo-900/30 dark:text-indigo-400 rounded-full">React</span>
                        <span class="px-3 py-1 text-sm font-semibold bg-green-100 text-green-600 dark:bg-green-900/30 dark:text-green-400 rounded-full">Node.js</span>
                    </div>
                    <p class="text-gray-600 dark:text-gray-400 mb-6" data-i18n="p1Desc">A comprehensive facility tracking platform designed to secure and monitor building traffic. It streamlines the check-in process, handles hardware integrations, and provides live occupancy data.</p>
                    
                    <div class="space-y-4 mb-8">
                        <div class="flex items-start">
                            <svg class="w-6 h-6 text-green-500 mt-1 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            <p class="text-gray-700 dark:text-gray-300" data-i18n="p1B1"><strong>Live Dashboards & Analytics:</strong> Real-time monitoring of building occupancy, daily visitor trends, peak hours, and visit purpose breakdowns.</p>
                        </div>
                        <div class="flex items-start">
                            <svg class="w-6 h-6 text-green-500 mt-1 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            <p class="text-gray-700 dark:text-gray-300" data-i18n="p1B2"><strong>Kiosk Registration & RFID:</strong> A multi-step reception flow allowing guests to log destination details, capture ID photos, and scan assigned RFID cards.</p>
                        </div>
                        <div class="flex items-start">
                            <svg class="w-6 h-6 text-green-500 mt-1 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            <p class="text-gray-700 dark:text-gray-300" data-i18n="p1B3"><strong>Comprehensive Operations:</strong> Centralized visitor and employee galleries paired with date-filtered reporting logs to maintain a secure audit trail.</p>
                        </div>
                    </div>
                </div>

                <div class="bg-gray-900 rounded-xl shadow-2xl overflow-hidden border border-gray-700">
                    <div class="flex items-center justify-between px-4 py-3 border-b border-gray-700 bg-gray-800">
                        <div class="flex gap-2">
                            <div class="w-3 h-3 rounded-full bg-red-500"></div>
                            <div class="w-3 h-3 rounded-full bg-yellow-500"></div>
                            <div class="w-3 h-3 rounded-full bg-green-500"></div>
                        </div>
                        <div class="text-xs text-gray-400 font-mono">visitor-management-system</div>
                    </div>
                    
                    <div class="relative w-full h-80 group overflow-hidden bg-gray-100 dark:bg-gray-800">
                        <div id="slider-proj1" class="flex h-full w-full transition-transform duration-500 ease-in-out">
                            <div class="min-w-full h-full flex items-center justify-center bg-gray-200 dark:bg-gray-800 relative">
                                <img src="assets/images/VMS-snip/vms1.png" alt="Project Screenshot 1" class="min-w-full h-full object-contain bg-gray-200 dark:bg-gray-800">
                            </div>
                            <div class="min-w-full h-full flex items-center justify-center bg-gray-300 dark:bg-gray-700 relative">
                                <img src="assets/images/VMS-snip/vms2.png" alt="Project Screenshot 2" class="min-w-full h-full object-contain bg-gray-200 dark:bg-gray-800">
                            </div>
                            <div class="min-w-full h-full flex items-center justify-center bg-gray-200 dark:bg-gray-800 relative">
                                <img src="assets/images/VMS-snip/vms4.png" alt="Project Screenshot 3" class="min-w-full h-full object-contain bg-gray-200 dark:bg-gray-800">
                            </div>
                            <div class="min-w-full h-full flex items-center justify-center bg-gray-200 dark:bg-gray-800 relative">
                                <img src="assets/images/VMS-snip/vms5.png" alt="Project Screenshot 4" class="min-w-full h-full object-contain bg-gray-200 dark:bg-gray-800">
                            </div>   
                        </div>
                        
                        <button onclick="moveSlide('proj1', -1)" class="absolute left-2 top-1/2 transform -translate-y-1/2 p-2 bg-black/60 hover:bg-black/80 text-white rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-300 focus:outline-none">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                        </button>
                        <button onclick="moveSlide('proj1', 1)" class="absolute right-2 top-1/2 transform -translate-y-1/2 p-2 bg-black/60 hover:bg-black/80 text-white rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-300 focus:outline-none">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </button>

                        <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 flex space-x-2">
                            <button onclick="setSlide('proj1', 0)" class="dot-proj1 w-2.5 h-2.5 rounded-full bg-blue-500 transition-colors focus:outline-none"></button>
                            <button onclick="setSlide('proj1', 1)" class="dot-proj1 w-2.5 h-2.5 rounded-full bg-gray-400/50 hover:bg-gray-400 transition-colors focus:outline-none"></button>
                            <button onclick="setSlide('proj1', 2)" class="dot-proj1 w-2.5 h-2.5 rounded-full bg-gray-400/50 hover:bg-gray-400 transition-colors focus:outline-none"></button>
                            <button onclick="setSlide('proj1', 3)" class="dot-proj1 w-2.5 h-2.5 rounded-full bg-gray-400/50 hover:bg-gray-400 transition-colors focus:outline-none"></button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center reveal-on-scroll">
                <div class="order-2 lg:order-1 bg-gray-900 rounded-xl shadow-2xl overflow-hidden border border-gray-700">
                    <div class="flex items-center justify-between px-4 py-3 border-b border-gray-700 bg-gray-800">
                        <div class="flex gap-2">
                            <div class="w-3 h-3 rounded-full bg-red-500"></div>
                            <div class="w-3 h-3 rounded-full bg-yellow-500"></div>
                            <div class="w-3 h-3 rounded-full bg-green-500"></div>
                        </div>
                        <div class="text-xs text-gray-400 font-mono">petty-cash-management-system</div>
                    </div>
                    
                    <div class="relative w-full h-80 group overflow-hidden bg-gray-100 dark:bg-gray-800">
                        <div id="slider-proj2" class="flex h-full w-full transition-transform duration-500 ease-in-out">
                            <div class="min-w-full h-full flex items-center justify-center bg-gray-200 dark:bg-gray-800 relative">
                                <img src="assets/images/Petty-cash-snip/pc6.png" alt="Project Screenshot 1" class="min-w-full h-full object-contain bg-gray-200 dark:bg-gray-800">
                            </div>   
                            <div class="min-w-full h-full flex items-center justify-center bg-gray-200 dark:bg-gray-800 relative">
                                <img src="assets/images/Petty-cash-snip/pc7.png" alt="Project Screenshot 2" class="min-w-full h-full object-contain bg-gray-200 dark:bg-gray-800">
                            </div>   
                            <div class="min-w-full h-full flex items-center justify-center bg-gray-200 dark:bg-gray-800 relative">
                                <img src="assets/images/Petty-cash-snip/pc8.png" alt="Project Screenshot 3" class="min-w-full h-full object-contain bg-gray-200 dark:bg-gray-800">
                            </div>  
                            <div class="min-w-full h-full flex items-center justify-center bg-gray-200 dark:bg-gray-800 relative">
                                <img src="assets/images/Petty-cash-snip/pc12.png" alt="Project Screenshot 4" class="min-w-full h-full object-contain bg-gray-200 dark:bg-gray-800">
                            </div>   
                            <div class="min-w-full h-full flex items-center justify-center bg-gray-200 dark:bg-gray-800 relative">
                                <img src="assets/images/Petty-cash-snip/pc15.png" alt="Project Screenshot 5" class="min-w-full h-full object-contain bg-gray-200 dark:bg-gray-800">
                            </div>   
                        </div>
                        
                        <button onclick="moveSlide('proj2', -1)" class="absolute left-2 top-1/2 transform -translate-y-1/2 p-2 bg-black/60 hover:bg-black/80 text-white rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-300 focus:outline-none">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                        </button>
                        <button onclick="moveSlide('proj2', 1)" class="absolute right-2 top-1/2 transform -translate-y-1/2 p-2 bg-black/60 hover:bg-black/80 text-white rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-300 focus:outline-none">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </button>

                        <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 flex space-x-2">
                            <button onclick="setSlide('proj2', 0)" class="dot-proj2 w-2.5 h-2.5 rounded-full bg-blue-500 transition-colors focus:outline-none"></button>
                            <button onclick="setSlide('proj2', 1)" class="dot-proj2 w-2.5 h-2.5 rounded-full bg-gray-400/50 hover:bg-gray-400 transition-colors focus:outline-none"></button>
                            <button onclick="setSlide('proj2', 2)" class="dot-proj2 w-2.5 h-2.5 rounded-full bg-gray-400/50 hover:bg-gray-400 transition-colors focus:outline-none"></button>
                            <button onclick="setSlide('proj2', 3)" class="dot-proj2 w-2.5 h-2.5 rounded-full bg-gray-400/50 hover:bg-gray-400 transition-colors focus:outline-none"></button>
                            <button onclick="setSlide('proj2', 4)" class="dot-proj2 w-2.5 h-2.5 rounded-full bg-gray-400/50 hover:bg-gray-400 transition-colors focus:outline-none"></button>
                        </div>
                    </div>
                </div>

                <div class="order-1 lg:order-2">
                    <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-4" data-i18n="p2Title">Petty Cash Management System</h2>
                    <div class="flex flex-wrap gap-2 mb-6">
                        <span class="px-3 py-1 text-sm font-semibold bg-blue-100 text-blue-600 dark:bg-blue-900/30 dark:text-blue-400 rounded-full">TypeScript</span>
                        <span class="px-3 py-1 text-sm font-semibold bg-indigo-100 text-indigo-600 dark:bg-indigo-900/30 dark:text-indigo-400 rounded-full">React</span>
                        <span class="px-3 py-1 text-sm font-semibold bg-green-100 text-green-600 dark:bg-green-900/30 dark:text-green-400 rounded-full">Node.js</span>
                    </div>
                    <p class="text-gray-600 dark:text-gray-400 mb-6" data-i18n="p2Desc">A fully digital financial platform designed to replace manual petty cash processes. It streamlines voucher management, automates approval loops, and tracks budgets by account code in real-time.</p>
                    
                    <div class="space-y-4 mb-8">
                        <div class="flex items-start">
                            <svg class="w-6 h-6 text-green-500 mt-1 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            <p class="text-gray-700 dark:text-gray-300" data-i18n="p2B1"><strong>Real-Time Dashboard:</strong> Instantly monitor Current Balance, Imprest Amount, Total Disbursed, and Pending Approvals.</p>
                        </div>
                        <div class="flex items-start">
                            <svg class="w-6 h-6 text-green-500 mt-1 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            <p class="text-gray-700 dark:text-gray-300" data-i18n="p2B2"><strong>Digital Workflow:</strong> Create disbursements with high-res attachments and an automated sign-off loop that instantly notifies approvers.</p>
                        </div>
                        <div class="flex items-start">
                            <svg class="w-6 h-6 text-green-500 mt-1 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            <p class="text-gray-700 dark:text-gray-300" data-i18n="p2B3"><strong>Advanced Reporting:</strong> Generate replenishment summaries with automated VAT calculations, secured by a full system audit trail.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center reveal-on-scroll">
                <div>
                    <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-4" data-i18n="p3Title">Broker Management System</h2>
                    <div class="flex flex-wrap gap-2 mb-6">
                        <span class="px-3 py-1 text-sm font-semibold bg-blue-100 text-blue-600 dark:bg-blue-900/30 dark:text-blue-400 rounded-full">TypeScript</span>
                        <span class="px-3 py-1 text-sm font-semibold bg-black text-white dark:bg-gray-800 dark:text-white border border-gray-700 rounded-full">Next.js</span>
                        <span class="px-3 py-1 text-sm font-semibold bg-green-100 text-green-600 dark:bg-green-900/30 dark:text-green-400 rounded-full">Node.js</span>
                    </div>
                    <p class="text-gray-600 dark:text-gray-400 mb-6" data-i18n="p3Desc">A comprehensive dual-portal real estate platform that streamlines property operations. It empowers managers to track team performance while giving brokers the tools to manage client pipelines and unit inventory.</p>
                    
                    <div class="space-y-4 mb-8">
                        <div class="flex items-start">
                            <svg class="w-6 h-6 text-green-500 mt-1 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            <p class="text-gray-700 dark:text-gray-300" data-i18n="p3B1"><strong>Dual-Role Dashboards:</strong> Dedicated interfaces for Managers (to monitor agent stats and total occupancy) and Brokers (to manage personal leads and active deals).</p>
                        </div>
                        <div class="flex items-start">
                            <svg class="w-6 h-6 text-green-500 mt-1 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            <p class="text-gray-700 dark:text-gray-300" data-i18n="p3B2"><strong>Interactive Reservation Portal:</strong> A public-facing feature allowing clients to select floor levels, view unit specifications, and seamlessly reserve properties.</p>
                        </div>
                        <div class="flex items-start">
                            <svg class="w-6 h-6 text-green-500 mt-1 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            <p class="text-gray-700 dark:text-gray-300" data-i18n="p3B3"><strong>Advanced Analytics & Funnels:</strong> Real-time tracking of client sales funnels (Prospect to Success), unit status distributions, and monthly growth charts.</p>
                        </div>
                    </div>
                </div>

                <div class="bg-gray-900 rounded-xl shadow-2xl overflow-hidden border border-gray-700">
                    <div class="flex items-center justify-between px-4 py-3 border-b border-gray-700 bg-gray-800">
                        <div class="flex gap-2">
                            <div class="w-3 h-3 rounded-full bg-red-500"></div>
                            <div class="w-3 h-3 rounded-full bg-yellow-500"></div>
                            <div class="w-3 h-3 rounded-full bg-green-500"></div>
                        </div>
                        <div class="text-xs text-gray-400 font-mono">broker-management</div>
                    </div>
                    
                    <div class="relative w-full h-80 group overflow-hidden bg-gray-100 dark:bg-gray-800">
                        <div id="slider-proj3" class="flex h-full w-full transition-transform duration-500 ease-in-out">
                            <div class="min-w-full h-full flex items-center justify-center bg-gray-200 dark:bg-gray-800 relative">
                                <img src="assets/images/broker-system-snip/bs1.png" alt="Project Screenshot 2" class="min-w-full h-full object-contain bg-gray-200 dark:bg-gray-800">
                                </div>
                            <div class="min-w-full h-full flex items-center justify-center bg-gray-300 dark:bg-gray-700 relative">
                                <img src="assets/images/broker-system-snip/bs2.png" alt="Project Screenshot 2" class="min-w-full h-full object-contain bg-gray-200 dark:bg-gray-800">
                                </div>
                            <div class="min-w-full h-full flex items-center justify-center bg-gray-200 dark:bg-gray-800 relative">
                                <img src="assets/images/broker-system-snip/bs5.png" alt="Project Screenshot 2" class="min-w-full h-full object-contain bg-gray-200 dark:bg-gray-800">
                                </div>
                            <div class="min-w-full h-full flex items-center justify-center bg-gray-200 dark:bg-gray-800 relative">
                                <img src="assets/images/broker-system-snip/bs6.png" alt="Project Screenshot 2" class="min-w-full h-full object-contain bg-gray-200 dark:bg-gray-800">
                                </div>
                            <div class="min-w-full h-full flex items-center justify-center bg-gray-200 dark:bg-gray-800 relative">
                                <img src="assets/images/broker-system-snip/bs12.png" alt="Project Screenshot 2" class="min-w-full h-full object-contain bg-gray-200 dark:bg-gray-800">
                                </div>
                        </div>
                        
                        <button onclick="moveSlide('proj3', -1)" class="absolute left-2 top-1/2 transform -translate-y-1/2 p-2 bg-black/60 hover:bg-black/80 text-white rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-300 focus:outline-none">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                        </button>
                        <button onclick="moveSlide('proj3', 1)" class="absolute right-2 top-1/2 transform -translate-y-1/2 p-2 bg-black/60 hover:bg-black/80 text-white rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-300 focus:outline-none">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </button>

                        <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 flex space-x-2">
                            <button onclick="setSlide('proj3', 0)" class="dot-proj3 w-2.5 h-2.5 rounded-full bg-blue-500 transition-colors focus:outline-none"></button>
                            <button onclick="setSlide('proj3', 1)" class="dot-proj3 w-2.5 h-2.5 rounded-full bg-gray-400/50 hover:bg-gray-400 transition-colors focus:outline-none"></button>
                            <button onclick="setSlide('proj3', 2)" class="dot-proj3 w-2.5 h-2.5 rounded-full bg-gray-400/50 hover:bg-gray-400 transition-colors focus:outline-none"></button>
                            <button onclick="setSlide('proj3', 3)" class="dot-proj3 w-2.5 h-2.5 rounded-full bg-gray-400/50 hover:bg-gray-400 transition-colors focus:outline-none"></button>
                            <button onclick="setSlide('proj3', 4)" class="dot-proj3 w-2.5 h-2.5 rounded-full bg-gray-400/50 hover:bg-gray-400 transition-colors focus:outline-none"></button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center reveal-on-scroll">
                <div class="order-2 lg:order-1 bg-gray-900 rounded-xl shadow-2xl overflow-hidden border border-gray-700">
                    <div class="flex items-center justify-between px-4 py-3 border-b border-gray-700 bg-gray-800">
                        <div class="flex gap-2">
                            <div class="w-3 h-3 rounded-full bg-red-500"></div>
                            <div class="w-3 h-3 rounded-full bg-yellow-500"></div>
                            <div class="w-3 h-3 rounded-full bg-green-500"></div>
                        </div>
                        <div class="text-xs text-gray-400 font-mono">elite-croupier-training</div>
                    </div>
                    
                    <div class="relative w-full h-80 group overflow-hidden bg-gray-100 dark:bg-gray-800">
                        <div id="slider-proj4" class="flex h-full w-full transition-transform duration-500 ease-in-out">
                            <div class="min-w-full h-full flex items-center justify-center bg-gray-200 dark:bg-gray-800 relative">
                                 <img src="assets/images/Croupier/1.png" alt="Project Screenshot 2" class="min-w-full h-full object-contain bg-gray-200 dark:bg-gray-800">
                                </div>
                            <div class="min-w-full h-full flex items-center justify-center bg-gray-300 dark:bg-gray-700 relative">
                                <img src="assets/images/Croupier/5.png" alt="Project Screenshot 2" class="min-w-full h-full object-contain bg-gray-200 dark:bg-gray-800">
                                </div>
                            <div class="min-w-full h-full flex items-center justify-center bg-gray-200 dark:bg-gray-800 relative">
                                <img src="assets/images/Croupier/7.png" alt="Project Screenshot 2" class="min-w-full h-full object-contain bg-gray-200 dark:bg-gray-800">
                                </div>
                            <div class="min-w-full h-full flex items-center justify-center bg-gray-200 dark:bg-gray-800 relative">
                                <img src="assets/images/Croupier/8.png" alt="Project Screenshot 2" class="min-w-full h-full object-contain bg-gray-200 dark:bg-gray-800">
                                </div>
                            <div class="min-w-full h-full flex items-center justify-center bg-gray-200 dark:bg-gray-800 relative">
                                <img src="assets/images/Croupier/13.png" alt="Project Screenshot 2" class="min-w-full h-full object-contain bg-gray-200 dark:bg-gray-800">
                                </div>
                            <div class="min-w-full h-full flex items-center justify-center bg-gray-200 dark:bg-gray-800 relative">
                                <img src="assets/images/Croupier/14.png" alt="Project Screenshot 2" class="min-w-full h-full object-contain bg-gray-200 dark:bg-gray-800">
                                </div>
                        </div>
                        
                        <button onclick="moveSlide('proj4', -1)" class="absolute left-2 top-1/2 transform -translate-y-1/2 p-2 bg-black/60 hover:bg-black/80 text-white rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-300 focus:outline-none">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                        </button>
                        <button onclick="moveSlide('proj4', 1)" class="absolute right-2 top-1/2 transform -translate-y-1/2 p-2 bg-black/60 hover:bg-black/80 text-white rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-300 focus:outline-none">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </button>

                        <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 flex space-x-2">
                            <button onclick="setSlide('proj4', 0)" class="dot-proj4 w-2.5 h-2.5 rounded-full bg-blue-500 transition-colors focus:outline-none"></button>
                            <button onclick="setSlide('proj4', 1)" class="dot-proj4 w-2.5 h-2.5 rounded-full bg-gray-400/50 hover:bg-gray-400 transition-colors focus:outline-none"></button>
                            <button onclick="setSlide('proj4', 2)" class="dot-proj4 w-2.5 h-2.5 rounded-full bg-gray-400/50 hover:bg-gray-400 transition-colors focus:outline-none"></button>
                            <button onclick="setSlide('proj4', 3)" class="dot-proj4 w-2.5 h-2.5 rounded-full bg-gray-400/50 hover:bg-gray-400 transition-colors focus:outline-none"></button>
                            <button onclick="setSlide('proj4', 4)" class="dot-proj4 w-2.5 h-2.5 rounded-full bg-gray-400/50 hover:bg-gray-400 transition-colors focus:outline-none"></button>
                            <button onclick="setSlide('proj4', 5)" class="dot-proj4 w-2.5 h-2.5 rounded-full bg-gray-400/50 hover:bg-gray-400 transition-colors focus:outline-none"></button>
                        </div>
                    </div>
                </div>

                <div class="order-1 lg:order-2">
                    <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-4" data-i18n="p4Title">Elite Croupier Training Academy</h2>
                    <div class="flex flex-wrap gap-2 mb-6">
                        <span class="px-3 py-1 text-sm font-semibold bg-blue-100 text-blue-600 dark:bg-blue-900/30 dark:text-blue-400 rounded-full">React</span>
                        <span class="px-3 py-1 text-sm font-semibold bg-black text-white dark:bg-gray-800 dark:text-white border border-gray-700 rounded-full">Next.js</span>
                        <span class="px-3 py-1 text-sm font-semibold bg-green-100 text-green-600 dark:bg-green-900/30 dark:text-green-400 rounded-full">Node.js</span>
                    </div>
                    <p class="text-gray-600 dark:text-gray-400 mb-6" data-i18n="p4Desc">A world-class online learning platform founded by casino veterans. Designed to train the next generation of professionals for luxury land-based casinos and international cruise ships with accredited certification.</p>
                    
                    <div class="space-y-4 mb-8">
                        <div class="flex items-start">
                            <svg class="w-6 h-6 text-green-500 mt-1 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            <p class="text-gray-700 dark:text-gray-300" data-i18n="p4B1"><strong>Dealer Training Portal:</strong> Interactive modules covering Blackjack, Poker, Baccarat, and Roulette with step-by-step instructions and secure, anti-cheat assessments.</p>
                        </div>
                        <div class="flex items-start">
                            <svg class="w-6 h-6 text-green-500 mt-1 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            <p class="text-gray-700 dark:text-gray-300" data-i18n="p4B2"><strong>Instructor Control Panel:</strong> A centralized admin dashboard to manage course content, oversee student applications, and track payment types.</p>
                        </div>
                        <div class="flex items-start">
                            <svg class="w-6 h-6 text-green-500 mt-1 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            <p class="text-gray-700 dark:text-gray-300" data-i18n="p4B3"><strong>Student Profiling:</strong> Comprehensive data collection for trainee enrollment, ensuring graduates meet current rigorous casino hiring standards.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center reveal-on-scroll">
                <div>
                    <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-4" data-i18n="p5Title">LLAS Accounting System</h2>
                    <div class="flex flex-wrap gap-2 mb-6">
                        <span class="px-3 py-1 text-sm font-semibold bg-blue-100 text-blue-600 dark:bg-blue-900/30 dark:text-blue-400 rounded-full">TypeScript</span>
                        <span class="px-3 py-1 text-sm font-semibold bg-indigo-100 text-indigo-600 dark:bg-indigo-900/30 dark:text-indigo-400 rounded-full">React</span>
                        <span class="px-3 py-1 text-sm font-semibold bg-green-100 text-green-600 dark:bg-green-900/30 dark:text-green-400 rounded-full">Node.js</span>
                    </div>
                    <p class="text-gray-600 dark:text-gray-400 mb-6" data-i18n="p5Desc">A single-entry bookkeeping platform designed specifically for Filipino small businesses and professionals to maintain strict, BIR-compliant financial records.</p>
                    
                    <div class="space-y-4 mb-8">
                        <div class="flex items-start">
                            <svg class="w-6 h-6 text-green-500 mt-1 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            <p class="text-gray-700 dark:text-gray-300" data-i18n="p5B1"><strong>Financial Dashboard & Ledgers:</strong> Monitor monthly receipts, cash disbursements, and net cash flow with a dynamic Chart of Accounts.</p>
                        </div>
                        <div class="flex items-start">
                            <svg class="w-6 h-6 text-green-500 mt-1 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            <p class="text-gray-700 dark:text-gray-300" data-i18n="p5B2"><strong>BIR-Compliant Reporting:</strong> Automatically generate chronological Journal-Ledgers, VAT Books, Profit & Loss statements, and Excel-based records.</p>
                        </div>
                        <div class="flex items-start">
                            <svg class="w-6 h-6 text-green-500 mt-1 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            <p class="text-gray-700 dark:text-gray-300" data-i18n="p5B3"><strong>Granular User Management:</strong> Strict role-based access for General Managers, Comptrollers, Tax Officers, and Payroll Officers.</p>
                        </div>
                    </div>
                </div>

                <div class="bg-gray-900 rounded-xl shadow-2xl overflow-hidden border border-gray-700">
                    <div class="flex items-center justify-between px-4 py-3 border-b border-gray-700 bg-gray-800">
                        <div class="flex gap-2">
                            <div class="w-3 h-3 rounded-full bg-red-500"></div>
                            <div class="w-3 h-3 rounded-full bg-yellow-500"></div>
                            <div class="w-3 h-3 rounded-full bg-green-500"></div>
                        </div>
                        <div class="text-xs text-gray-400 font-mono">ll-accounting-system</div>
                    </div>
                    
                    <div class="relative w-full h-80 group overflow-hidden bg-gray-100 dark:bg-gray-800">
                        <div id="slider-proj5" class="flex h-full w-full transition-transform duration-500 ease-in-out">
                            <div class="min-w-full h-full flex items-center justify-center bg-gray-200 dark:bg-gray-800 relative">
                                 <img src="assets/images/LLAS/1.png" alt="Project Screenshot 2" class="min-w-full h-full object-contain bg-gray-200 dark:bg-gray-800">
                                </div>
                            <div class="min-w-full h-full flex items-center justify-center bg-gray-300 dark:bg-gray-700 relative">
                                 <img src="assets/images/LLAS/3.png" alt="Project Screenshot 2" class="min-w-full h-full object-contain bg-gray-200 dark:bg-gray-800">
                                </div>
                            <div class="min-w-full h-full flex items-center justify-center bg-gray-200 dark:bg-gray-800 relative">
                                 <img src="assets/images/LLAS/4.png" alt="Project Screenshot 2" class="min-w-full h-full object-contain bg-gray-200 dark:bg-gray-800">
                                </div>
                            <div class="min-w-full h-full flex items-center justify-center bg-gray-200 dark:bg-gray-800 relative">
                                 <img src="assets/images/LLAS/5.png" alt="Project Screenshot 2" class="min-w-full h-full object-contain bg-gray-200 dark:bg-gray-800">
                                </div>
                            <div class="min-w-full h-full flex items-center justify-center bg-gray-200 dark:bg-gray-800 relative">
                                 <img src="assets/images/LLAS/6.png" alt="Project Screenshot 2" class="min-w-full h-full object-contain bg-gray-200 dark:bg-gray-800">
                                </div>
                        </div>
                        
                        <button onclick="moveSlide('proj5', -1)" class="absolute left-2 top-1/2 transform -translate-y-1/2 p-2 bg-black/60 hover:bg-black/80 text-white rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-300 focus:outline-none">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                        </button>
                        <button onclick="moveSlide('proj5', 1)" class="absolute right-2 top-1/2 transform -translate-y-1/2 p-2 bg-black/60 hover:bg-black/80 text-white rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-300 focus:outline-none">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </button>

                        <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 flex space-x-2">
                            <button onclick="setSlide('proj5', 0)" class="dot-proj5 w-2.5 h-2.5 rounded-full bg-blue-500 transition-colors focus:outline-none"></button>
                            <button onclick="setSlide('proj5', 1)" class="dot-proj5 w-2.5 h-2.5 rounded-full bg-gray-400/50 hover:bg-gray-400 transition-colors focus:outline-none"></button>
                            <button onclick="setSlide('proj5', 2)" class="dot-proj5 w-2.5 h-2.5 rounded-full bg-gray-400/50 hover:bg-gray-400 transition-colors focus:outline-none"></button>
                            <button onclick="setSlide('proj5', 3)" class="dot-proj5 w-2.5 h-2.5 rounded-full bg-gray-400/50 hover:bg-gray-400 transition-colors focus:outline-none"></button>
                            <button onclick="setSlide('proj5', 4)" class="dot-proj5 w-2.5 h-2.5 rounded-full bg-gray-400/50 hover:bg-gray-400 transition-colors focus:outline-none"></button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center reveal-on-scroll">
                <div class="order-2 lg:order-1 bg-gray-900 rounded-xl shadow-2xl overflow-hidden border border-gray-700">
                    <div class="flex items-center justify-between px-4 py-3 border-b border-gray-700 bg-gray-800">
                        <div class="flex gap-2">
                            <div class="w-3 h-3 rounded-full bg-red-500"></div>
                            <div class="w-3 h-3 rounded-full bg-yellow-500"></div>
                            <div class="w-3 h-3 rounded-full bg-green-500"></div>
                        </div>
                        <div class="text-xs text-gray-400 font-mono">re-mentor-system</div>
                    </div>
                    
                    <div class="relative w-full h-80 group overflow-hidden bg-gray-100 dark:bg-gray-800">
                        <div id="slider-proj6" class="flex h-full w-full transition-transform duration-500 ease-in-out">
                            <div class="min-w-full h-full flex items-center justify-center bg-gray-200 dark:bg-gray-800 relative">
                                <img src="assets/images/re-mentor/1.png" alt="Project Screenshot 2" class="min-w-full h-full object-contain bg-gray-200 dark:bg-gray-800">
                                </div>
                            <div class="min-w-full h-full flex items-center justify-center bg-gray-300 dark:bg-gray-700 relative">
                                 <img src="assets/images/re-mentor/2.png" alt="Project Screenshot 2" class="min-w-full h-full object-contain bg-gray-200 dark:bg-gray-800">
                                </div>
                            <div class="min-w-full h-full flex items-center justify-center bg-gray-300 dark:bg-gray-700 relative">
                                 <img src="assets/images/re-mentor/6.png" alt="Project Screenshot 2" class="min-w-full h-full object-contain bg-gray-200 dark:bg-gray-800">
                                </div>
                            <div class="min-w-full h-full flex items-center justify-center bg-gray-300 dark:bg-gray-700 relative">
                                 <img src="assets/images/re-mentor/7.png" alt="Project Screenshot 2" class="min-w-full h-full object-contain bg-gray-200 dark:bg-gray-800">
                                </div>
                            <div class="min-w-full h-full flex items-center justify-center bg-gray-300 dark:bg-gray-700 relative">
                                 <img src="assets/images/re-mentor/8.png" alt="Project Screenshot 2" class="min-w-full h-full object-contain bg-gray-200 dark:bg-gray-800">
                                </div>
                            <div class="min-w-full h-full flex items-center justify-center bg-gray-300 dark:bg-gray-700 relative">
                                 <img src="assets/images/re-mentor/11.png" alt="Project Screenshot 2" class="min-w-full h-full object-contain bg-gray-200 dark:bg-gray-800">
                                </div>
                        </div>
                        
                        <button onclick="moveSlide('proj6', -1)" class="absolute left-2 top-1/2 transform -translate-y-1/2 p-2 bg-black/60 hover:bg-black/80 text-white rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-300 focus:outline-none">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                        </button>
                        <button onclick="moveSlide('proj6', 1)" class="absolute right-2 top-1/2 transform -translate-y-1/2 p-2 bg-black/60 hover:bg-black/80 text-white rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-300 focus:outline-none">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </button>

                        <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 flex space-x-2">
                            <button onclick="setSlide('proj6', 0)" class="dot-proj6 w-2.5 h-2.5 rounded-full bg-blue-500 transition-colors focus:outline-none"></button>
                            <button onclick="setSlide('proj6', 1)" class="dot-proj6 w-2.5 h-2.5 rounded-full bg-gray-400/50 hover:bg-gray-400 transition-colors focus:outline-none"></button>
                            <button onclick="setSlide('proj6', 2)" class="dot-proj6 w-2.5 h-2.5 rounded-full bg-gray-400/50 hover:bg-gray-400 transition-colors focus:outline-none"></button>
                             <button onclick="setSlide('proj6', 3)" class="dot-proj6 w-2.5 h-2.5 rounded-full bg-gray-400/50 hover:bg-gray-400 transition-colors focus:outline-none"></button>
                              <button onclick="setSlide('proj6', 4)" class="dot-proj6 w-2.5 h-2.5 rounded-full bg-gray-400/50 hover:bg-gray-400 transition-colors focus:outline-none"></button>
                               <button onclick="setSlide('proj6', 5)" class="dot-proj6 w-2.5 h-2.5 rounded-full bg-gray-400/50 hover:bg-gray-400 transition-colors focus:outline-none"></button>
                        </div>
                    </div>
                </div>

               <div class="order-1 lg:order-2">
                    <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-4" data-i18n="p6Title">RE Mentor System</h2>
                    <div class="flex flex-wrap gap-2 mb-6">
                        <span class="px-3 py-1 text-sm font-semibold bg-red-100 text-red-600 dark:bg-red-900/30 dark:text-red-400 rounded-full">Laravel</span>
                        <span class="px-3 py-1 text-sm font-semibold bg-blue-100 text-blue-600 dark:bg-blue-900/30 dark:text-blue-400 rounded-full">Tailwind</span>
                        <span class="px-3 py-1 text-sm font-semibold bg-green-100 text-green-600 dark:bg-green-900/30 dark:text-green-400 rounded-full">Google API</span>
                    </div>
                    <p class="text-gray-600 dark:text-gray-400 mb-6" data-i18n="p6Desc">An online enrollment and management portal designed for real estate board exam reviewers. It streamlines student onboarding, manual payment validation, and automated learning allocation.</p>
                    
                    <div class="space-y-4 mb-8">
                        <div class="flex items-start">
                            <svg class="w-6 h-6 text-green-500 mt-1 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            <p class="text-gray-700 dark:text-gray-300" data-i18n="p6B1"><strong>Automated Classroom Sync:</strong> Leverages Google API & OAuth to automatically trigger Google Classroom invitations the moment an admin validates a student's payment.</p>
                        </div>
                        <div class="flex items-start">
                            <svg class="w-6 h-6 text-green-500 mt-1 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            <p class="text-gray-700 dark:text-gray-300" data-i18n="p6B2"><strong>Multi-Step Enrollment:</strong> A seamless onboarding pipeline guiding users from account creation through GCASH QR code payment and reference submission.</p>
                        </div>
                        <div class="flex items-start">
                            <svg class="w-6 h-6 text-green-500 mt-1 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            <p class="text-gray-700 dark:text-gray-300" data-i18n="p6B3"><strong>Admin Management Portal:</strong> A centralized dashboard to monitor pending vs. active enrollees, track growth analytics over time, and manage "Full Access" plan statuses.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center reveal-on-scroll">
                <div>
                    <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-4" data-i18n="p7Title">SG Invoice System</h2>
                    <div class="flex gap-2 mb-6">
                        <span class="px-3 py-1 text-sm font-semibold bg-red-100 text-red-600 dark:bg-red-900/30 dark:text-red-400 rounded-full">Laravel</span>
                        <span class="px-3 py-1 text-sm font-semibold bg-orange-100 text-orange-600 dark:bg-orange-900/30 dark:text-orange-400 rounded-full">MySQL</span>
                    </div>
                    <p class="text-gray-600 dark:text-gray-400 mb-6" data-i18n="p7Desc">A proprietary internal tool built to automate billing, track client invoices, and send dynamic email reminders for pending payments.</p>
                    
                    <div class="space-y-4 mb-8">
                        <div class="flex items-start">
                            <svg class="w-6 h-6 text-green-500 mt-1 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            <p class="text-gray-700 dark:text-gray-300" data-i18n="p7B1">One-click PDF invoice generation.</p>
                        </div>
                        <div class="flex items-start">
                            <svg class="w-6 h-6 text-green-500 mt-1 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            <p class="text-gray-700 dark:text-gray-300" data-i18n="p7B2">Dashboard metrics for monthly recurring revenue.</p>
                        </div>
                    </div>
                </div>

                <div class="bg-gray-900 rounded-xl shadow-2xl overflow-hidden border border-gray-700">
                    <div class="flex items-center justify-between px-4 py-3 border-b border-gray-700 bg-gray-800">
                        <div class="flex gap-2">
                            <div class="w-3 h-3 rounded-full bg-red-500"></div>
                            <div class="w-3 h-3 rounded-full bg-yellow-500"></div>
                            <div class="w-3 h-3 rounded-full bg-green-500"></div>
                        </div>
                        <div class="text-xs text-gray-400 font-mono">sg-invoice-system</div>
                    </div>
                    
                    <div class="relative w-full h-80 group overflow-hidden bg-gray-100 dark:bg-gray-800">
                        <div id="slider-proj7" class="flex h-full w-full transition-transform duration-500 ease-in-out">
                            <div class="min-w-full h-full flex items-center justify-center bg-gray-200 dark:bg-gray-800 relative">
                                <img src="assets/images/sg-invoice/1.png" alt="Project Screenshot 2" class="min-w-full h-full object-contain bg-gray-200 dark:bg-gray-800">
                                </div>
                            <div class="min-w-full h-full flex items-center justify-center bg-gray-200 dark:bg-gray-800 relative">
                                <img src="assets/images/sg-invoice/3.png" alt="Project Screenshot 2" class="min-w-full h-full object-contain bg-gray-200 dark:bg-gray-800">
                                </div>
                            <div class="min-w-full h-full flex items-center justify-center bg-gray-200 dark:bg-gray-800 relative">
                                <img src="assets/images/sg-invoice/7.png" alt="Project Screenshot 2" class="min-w-full h-full object-contain bg-gray-200 dark:bg-gray-800">
                                </div>
                            <div class="min-w-full h-full flex items-center justify-center bg-gray-200 dark:bg-gray-800 relative">
                                <img src="assets/images/sg-invoice/6.png" alt="Project Screenshot 2" class="min-w-full h-full object-contain bg-gray-200 dark:bg-gray-800">
                                </div>
                        </div>
                        
                        <button onclick="moveSlide('proj7', -1)" class="absolute left-2 top-1/2 transform -translate-y-1/2 p-2 bg-black/60 hover:bg-black/80 text-white rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-300 focus:outline-none">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                        </button>
                        <button onclick="moveSlide('proj7', 1)" class="absolute right-2 top-1/2 transform -translate-y-1/2 p-2 bg-black/60 hover:bg-black/80 text-white rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-300 focus:outline-none">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </button>

                        <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 flex space-x-2">
                            <button onclick="setSlide('proj7', 0)" class="dot-proj7 w-2.5 h-2.5 rounded-full bg-blue-500 transition-colors focus:outline-none"></button>
                            <button onclick="setSlide('proj7', 1)" class="dot-proj7 w-2.5 h-2.5 rounded-full bg-gray-400/50 hover:bg-gray-400 transition-colors focus:outline-none"></button>
                            <button onclick="setSlide('proj7', 2)" class="dot-proj7 w-2.5 h-2.5 rounded-full bg-gray-400/50 hover:bg-gray-400 transition-colors focus:outline-none"></button>
                            <button onclick="setSlide('proj7', 3)" class="dot-proj7 w-2.5 h-2.5 rounded-full bg-gray-400/50 hover:bg-gray-400 transition-colors focus:outline-none"></button>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</main>

<script>
    // --- Image Carousel Logic ---
    const carousels = {
        'proj1': { currentIndex: 0, total: 4 }, // Visitor Management
        'proj2': { currentIndex: 0, total: 5 }, // Petty Cash
        'proj3': { currentIndex: 0, total: 5 }, // Broker Management
        'proj4': { currentIndex: 0, total: 6 }, // Elite Croupier
        'proj5': { currentIndex: 0, total: 5 }, // LL Accounting
        'proj6': { currentIndex: 0, total: 6 }, // RE Mentor
        'proj7': { currentIndex: 0, total: 4 }  // SG Invoice
    };

    function moveSlide(projectId, direction) {
        const data = carousels[projectId];
        data.currentIndex += direction;
        
        // Loop around
        if (data.currentIndex < 0) data.currentIndex = data.total - 1;
        if (data.currentIndex >= data.total) data.currentIndex = 0;
        
        updateCarouselView(projectId);
    }

    function setSlide(projectId, index) {
        carousels[projectId].currentIndex = index;
        updateCarouselView(projectId);
    }

    function updateCarouselView(projectId) {
        const data = carousels[projectId];
        const slider = document.getElementById(`slider-${projectId}`);
        const dots = document.querySelectorAll(`.dot-${projectId}`);
        
        // Slide the track
        const offset = -(data.currentIndex * 100);
        slider.style.transform = `translateX(${offset}%)`;
        
        // Update dot colors
        dots.forEach((dot, idx) => {
            if (idx === data.currentIndex) {
                dot.classList.add('bg-blue-500');
                dot.classList.remove('bg-gray-400/50');
            } else {
                dot.classList.add('bg-gray-400/50');
                dot.classList.remove('bg-blue-500');
            }
        });
    }
</script>

<?php include 'components/layouts/footer.php' ?>