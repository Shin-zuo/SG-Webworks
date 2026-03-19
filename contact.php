<?php include 'components/layouts/header.php' ?>

    <style>
        body { font-family: 'Inter', sans-serif; }
        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in-down {
            animation: fadeInDown 0.5s ease-out forwards;
        }
    </style>

    <main class="flex-grow pt-24 pb-12">
        <section class="text-center px-4 mb-16 max-w-4xl mx-auto reveal-on-scroll">
            <h1 class="text-4xl md:text-5xl font-extrabold text-gray-900 dark:text-white mb-4" data-i18n="contactTitle">
                Let's Build Something <span class="text-blue-600 dark:text-blue-400">Exceptional</span>
            </h1>
            <p class="text-xl text-gray-600 dark:text-gray-400" data-i18n="contactSub">
                Whether you need a custom enterprise platform or a digital transformation strategy, our team is ready to help.
            </p>
        </section>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                
                <div class="space-y-6 reveal-on-scroll delay-100">
                    <div class="mb-6">
                        <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-2" data-i18n="contactInfoTitle">Get in Touch</h2>
                        <p class="text-gray-600 dark:text-gray-400" data-i18n="contactInfoSub">We are a digital-first team ready to support you anywhere.</p>
                    </div>

                    <a href="tel:+639228394411" class="block group bg-white dark:bg-gray-800 p-6 rounded-2xl shadow-md border border-gray-100 dark:border-gray-700 hover:shadow-xl hover:border-blue-500 dark:hover:border-blue-500 transition-all transform hover:-translate-y-1">
                        <div class="flex items-center space-x-4">
                            <div class="flex-shrink-0 w-12 h-12 rounded-full bg-green-100 dark:bg-green-900/30 flex items-center justify-center text-green-600 dark:text-green-400">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            </div>
                            <div>
                                <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide" data-i18n="lblPhone">Call Us</h3>
                                <p class="text-xl font-bold text-gray-900 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors">+63 922 839 4411</p>
                                <p class="text-xs text-gray-400 mt-1" data-i18n="lblHours">Mon-Fri, 9:00 AM - 6:00 PM</p>
                            </div>
                        </div>
                    </a>
                    <a href="tel:+6388964293" class="block group bg-white dark:bg-gray-800 p-6 rounded-2xl shadow-md border border-gray-100 dark:border-gray-700 hover:shadow-xl hover:border-blue-500 dark:hover:border-blue-500 transition-all transform hover:-translate-y-1 mt-4">
                        <div class="flex items-center space-x-4">
                            <div class="flex-shrink-0 w-12 h-12 rounded-full bg-purple-100 dark:bg-purple-900/30 flex items-center justify-center text-purple-600 dark:text-purple-400">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2-2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                            </div>
                            <div>
                                <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Company Number</h3>
                                <p class="text-xl font-bold text-gray-900 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors">+63 8896 4293</p>
                                <p class="text-xs text-gray-400 mt-1">Landline / Office</p>
                            </div>
                        </div>
                    </a>

                   <a href="mailto:sgwebworks2025@gmail.com" class="block group bg-white dark:bg-gray-800 p-6 rounded-2xl shadow-md border border-gray-100 dark:border-gray-700 hover:shadow-xl hover:border-blue-500 dark:hover:border-blue-500 transition-all transform hover:-translate-y-1 overflow-hidden">
                        <div class="flex items-center space-x-4">
                            <div class="flex-shrink-0 w-12 h-12 rounded-full bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center text-blue-600 dark:text-blue-400">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            </div>
                            
                            <div class="min-w-0 flex-1">
                                <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide" data-i18n="lblEmail">Email Us</h3>
                                
                                <p class="text-xl font-bold text-gray-900 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors break-all">
                                    sgwebworks2025@gmail.com
                                </p>
                                
                                <p class="text-xs text-gray-400 mt-1" data-i18n="lblResponse">We reply within 24 hours</p>
                            </div>
                        </div>
                    </a>

                    <div class="bg-gray-100 dark:bg-gray-800/30 p-6 rounded-2xl border border-dashed border-gray-300 dark:border-gray-700">
                        <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-4 uppercase tracking-wider" data-i18n="whyPartner">Why Partner With Us?</h3>
                        <ul class="space-y-3">
                            <li class="flex items-start text-sm text-gray-600 dark:text-gray-300">
                                <svg class="w-5 h-5 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                <span data-i18n="why1">Enterprise-grade security & scalability</span>
                            </li>
                            <li class="flex items-start text-sm text-gray-600 dark:text-gray-300">
                                <svg class="w-5 h-5 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                <span data-i18n="why2">Transparent pricing, no hidden fees</span>
                            </li>
                            <li class="flex items-start text-sm text-gray-600 dark:text-gray-300">
                                <svg class="w-5 h-5 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                <span data-i18n="why3">Direct access to lead developers</span>
                            </li>
                        </ul>
                    </div>

                </div>

                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-8 lg:p-10 border border-gray-100 dark:border-gray-700 reveal-on-scroll delay-200">
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6" data-i18n="formHeader">Send us a Message</h2>
                    
                    <?php if (isset($_GET['status'])): ?>
                        <div id="alert-box" class="mb-6 p-4 rounded-xl border flex flex-col items-center text-center animate-fade-in-down <?php echo $_GET['status'] == 'success' ? 'bg-green-50 dark:bg-green-900/20 border-green-200 dark:border-green-800 text-green-700 dark:text-green-300' : 'bg-red-50 dark:bg-red-900/20 border-red-200 dark:border-red-800 text-red-700 dark:text-red-300'; ?>">
                            
                            <?php if ($_GET['status'] == 'success'): ?>
                                <svg class="w-10 h-10 mb-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <h3 class="font-bold text-lg">Message Sent Successfully!</h3>
                                <p class="text-sm opacity-90">Thank you for contacting us. We will reply within 24 hours.</p>
                            <?php else: ?>
                                <svg class="w-10 h-10 mb-2 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <h3 class="font-bold text-lg">Failed to Send</h3>
                                <p class="text-sm opacity-90">Something went wrong. Please check your connection and try again.</p>
                            <?php endif; ?>

                            <script>
                                // Auto-clean URL and hide message after 8 seconds
                                if (window.history.replaceState) {
                                    const url = new URL(window.location.href);
                                    url.searchParams.delete('status');
                                    window.history.replaceState(null, null, url);
                                }
                                setTimeout(function() {
                                    const box = document.getElementById('alert-box');
                                    if(box) { 
                                        box.style.transition = "opacity 0.5s ease";
                                        box.style.opacity = "0";
                                        setTimeout(() => box.remove(), 500);
                                    }
                                }, 8000);
                            </script>
                        </div>
                    <?php endif; ?>
                    <form action="send-mail.php" method="POST" class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300" data-i18n="formName">Full Name</label>
                                <input type="text" name="name" id="name" required class="mt-2 block w-full px-4 py-3 rounded-lg border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white shadow-sm focus:ring-blue-500 focus:border-blue-500 transition-colors" placeholder="John Doe">
                            </div>
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300" data-i18n="formEmail">Email Address</label>
                                <input type="email" name="email" id="email" required class="mt-2 block w-full px-4 py-3 rounded-lg border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white shadow-sm focus:ring-blue-500 focus:border-blue-500 transition-colors" placeholder="john@company.com">
                            </div>
                        </div>

                        <div>
                            <label for="subject" class="block text-sm font-medium text-gray-700 dark:text-gray-300" data-i18n="formSubject">Subject (Optional)</label>
                            <input type="text" name="subject" id="subject" class="mt-2 block w-full px-4 py-3 rounded-lg border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white shadow-sm focus:ring-blue-500 focus:border-blue-500 transition-colors" placeholder="Project Inquiry">
                        </div>

                        <div>
                            <label for="message" class="block text-sm font-medium text-gray-700 dark:text-gray-300" data-i18n="formMessage">How can we help?</label>
                            <textarea id="message" name="message" rows="5" required class="mt-2 block w-full px-4 py-3 rounded-lg border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white shadow-sm focus:ring-blue-500 focus:border-blue-500 transition-colors" placeholder="Tell us about your project timeline, goals, and requirements..."></textarea>
                        </div>

                        <button type="submit" class="w-full flex justify-center items-center py-4 px-6 border border-transparent rounded-lg shadow-md text-base font-bold text-white bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all transform hover:scale-[1.01]">
                            <span data-i18n="formSend">Send Message</span>
                            <svg class="ml-2 -mr-1 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </button>
                        
                        <div class="text-xs text-center text-gray-500 dark:text-gray-400 mt-4 space-y-1">
                            <p>🔒 Your data is secure. We never share info.</p>
                            <p class="italic">What happens next? You'll receive a personal reply from a developer within 24 hours.</p>
                        </div>
                    </form>
                </div>
            </div>
            
            <div class="mt-24 max-w-3xl mx-auto reveal-on-scroll">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white text-center mb-8" data-i18n="faqTitle">Frequently Asked Questions</h2>
                
                <div class="space-y-4">
                    <details class="group bg-white dark:bg-gray-800 rounded-lg shadow-sm p-4 cursor-pointer">
                        <summary class="flex justify-between items-center font-medium cursor-pointer list-none text-gray-900 dark:text-white">
                            <span data-i18n="faq1Q">What services does SG Webworks provide?</span>
                            <span class="transition group-open:rotate-180">
                                <svg fill="none" height="24" shape-rendering="geometricPrecision" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" viewBox="0 0 24 24" width="24"><path d="M6 9l6 6 6-6"></path></svg>
                            </span>
                        </summary>
                        <p class="text-gray-600 dark:text-gray-400 mt-3 group-open:animate-fadeIn" data-i18n="faq1A">
                            We specialize in full-stack web development, custom enterprise software, mobile app development, and digital transformation consulting using technologies like React, PHP, Node.js, and Cloud Infrastructure.
                        </p>
                    </details>

                    <details class="group bg-white dark:bg-gray-800 rounded-lg shadow-sm p-4 cursor-pointer">
                        <summary class="flex justify-between items-center font-medium cursor-pointer list-none text-gray-900 dark:text-white">
                            <span data-i18n="faq2Q">How long does a typical project take?</span>
                            <span class="transition group-open:rotate-180">
                                <svg fill="none" height="24" shape-rendering="geometricPrecision" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" viewBox="0 0 24 24" width="24"><path d="M6 9l6 6 6-6"></path></svg>
                            </span>
                        </summary>
                        <p class="text-gray-600 dark:text-gray-400 mt-3 group-open:animate-fadeIn" data-i18n="faq2A">
                            Timelines vary based on complexity. A standard business website may take 2-4 weeks, while complex custom software can take 3-6 months. We provide detailed timelines during our Discovery phase.
                        </p>
                    </details>
                    
                    <details class="group bg-white dark:bg-gray-800 rounded-lg shadow-sm p-4 cursor-pointer">
                        <summary class="flex justify-between items-center font-medium cursor-pointer list-none text-gray-900 dark:text-white">
                            <span data-i18n="faq3Q">Do you offer post-launch support?</span>
                            <span class="transition group-open:rotate-180">
                                <svg fill="none" height="24" shape-rendering="geometricPrecision" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" viewBox="0 0 24 24" width="24"><path d="M6 9l6 6 6-6"></path></svg>
                            </span>
                        </summary>
                        <p class="text-gray-600 dark:text-gray-400 mt-3 group-open:animate-fadeIn" data-i18n="faq3A">
                            Yes, we offer comprehensive maintenance packages including security updates, server monitoring, and feature enhancements to ensure your digital asset grows with your business.
                        </p>
                    </details>
                </div>
            </div>
        </div>
    </main>

    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "WebPage",
      "name": "Contact SG Webworks",
      "description": "Contact page for SG Webworks.",
      "mainEntity": {
        "@type": "Organization",
        "name": "SG Webworks",
        "image": "https://www.sgwebworks.com/sg-logo.jpg",
        "email": "contact@sgwebworks.com",
        "telephone": "+639171234567",
        "contactPoint": {
          "@type": "ContactPoint",
          "contactType": "customer service",
          "email": "contact@sgwebworks.com",
          "telephone": "+639171234567",
          "areaServed": "Global"
        }
      }
    }
    </script>

<?php include 'components/layouts/footer.php' ?>