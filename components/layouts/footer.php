<footer class="bg-gray-100 dark:bg-gray-950 py-10 transition-colors duration-300 border-t dark:border-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div style="display: flex; justify-content:center; margin-bottom:8px;">
            <img src="sg-logo.jpg" width="40" alt="SG Logo" style="justify-content:center;">
        </div>
            <div class="flex flex-col sm:flex-row justify-center items-center space-y-2 sm:space-y-0 sm:space-x-8">
                <button id="tagalog-toggle" class="flex items-center space-x-2 text-sm text-gray-500 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 018.66 15M17 5v8L10 9l4 4m2 2l2 2m-2-2l2 2"></path>
                    </svg>
                    <span id="lang-label">Tagalog / English</span>
                </button>
                
                <p class="text-sm text-gray-500 dark:text-gray-600">
                    © 2025 SGW Software Development Services. All rights reserved.
                </p>
            </div>
        </div>
        <button id="backToTop" class="fixed bottom-6 right-6 z-50 p-3 rounded-full bg-blue-600 text-white shadow-lg transition-all duration-300 transform translate-y-20 opacity-0 hover:bg-blue-700 hover:shadow-blue-500/50 focus:outline-none group">
            <svg class="w-6 h-6 group-hover:-translate-y-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
            </svg>
        </button>
    </footer>

    <script>
        // --- Back to Top Logic ---
        const backToTopBtn = document.getElementById('backToTop');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 300) {
                backToTopBtn.classList.remove('translate-y-20', 'opacity-0');
            } else {
                backToTopBtn.classList.add('translate-y-20', 'opacity-0');
            }
        });
        backToTopBtn.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });

        // --- Navbar Elements ---
        const mainNav = document.getElementById('main-nav');
        const navLogoText = document.getElementById('nav-logo-text');
        const navLinks = document.querySelectorAll('.nav-link');
        const themeBtn = document.getElementById('theme-toggle');
        const mobileMenuBtn = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');

        // --- UNIFIED NAVBAR SCROLL LOGIC ---
        function updateNavbar() {
            if (!mainNav) return;
            
            const isScrolled = window.scrollY > 50;
            
            // SMART DETECTION
            const darkHeroElement = document.querySelector('.aurora-hero');
            const hasDarkHero = darkHeroElement !== null;

            // 1. Background Opaque vs Transparent
            if (isScrolled) {
                mainNav.classList.remove('bg-transparent', 'py-2');
                mainNav.classList.add('bg-white/95', 'dark:bg-gray-900/95', 'shadow-md', 'backdrop-blur-md', 'py-0');
            } else {
                mainNav.classList.add('bg-transparent', 'py-2');
                mainNav.classList.remove('bg-white/95', 'dark:bg-gray-900/95', 'shadow-md', 'backdrop-blur-md', 'py-0');
            }

            // 2. Logo Text Color
            if (navLogoText) {
                navLogoText.classList.remove('text-white', 'text-blue-600', 'dark:text-blue-400'); 
                if (isScrolled || !hasDarkHero) {
                    navLogoText.classList.add('text-blue-600', 'dark:text-blue-400');
                } else {
                    navLogoText.classList.add('text-white'); 
                }
            }

            // 3. Navigation Links Logic
            let currentPath = window.location.pathname.split("/").pop() || 'index';
            if (currentPath === '' || currentPath === '/') currentPath = 'index';

            navLinks.forEach(link => {
                const linkHref = link.getAttribute('href') || '';
                let isActive = false;
                
                if (currentPath.includes('index') && linkHref === './') isActive = true;
                else if (linkHref !== './' && currentPath.includes(linkHref)) isActive = true;

                link.className = 'nav-link px-3 py-2 rounded-md text-sm transition-colors duration-200'; 
                
                if (isActive) {
                    link.classList.add('font-bold');
                    if (isScrolled || !hasDarkHero) {
                        link.classList.add('text-blue-600', 'dark:text-blue-400');
                    } else {
                        link.classList.add('text-blue-400'); 
                    }
                } else {
                    link.classList.add('font-medium');
                    if (isScrolled || !hasDarkHero) {
                        link.classList.add('text-gray-700', 'hover:text-blue-600', 'dark:text-gray-300', 'dark:hover:text-blue-400');
                    } else {
                        link.classList.add('text-white/90', 'hover:text-white');
                    }
                }
            });

            // 4. Buttons (Theme / Mobile Menu Toggle)
            [themeBtn, mobileMenuBtn].forEach(btn => {
                if(btn) {
                    // Safely remove only the color classes, preserving structure
                    btn.classList.remove('bg-white/20', 'text-white', 'hover:bg-white/40', 'text-gray-700', 'hover:bg-gray-100', 'dark:text-gray-200', 'dark:hover:bg-gray-800', 'bg-white/10', 'hover:bg-white/20');
                    
                    if (isScrolled || !hasDarkHero) {
                        btn.classList.add('text-gray-700', 'hover:bg-gray-100', 'dark:text-gray-200', 'dark:hover:bg-gray-800');
                    } else {
                        btn.classList.add('bg-white/20', 'text-white', 'hover:bg-white/40');
                    }
                }
            });
        }

        window.addEventListener('scroll', updateNavbar);
        updateNavbar(); 

        if (mobileMenuBtn && mobileMenu) {
            mobileMenuBtn.addEventListener('click', () => {
                mobileMenu.classList.toggle('hidden');
            });
        }

        // --- Dark Mode Logic ---
        const darkIcon = document.getElementById('theme-toggle-dark-icon');
        const lightIcon = document.getElementById('theme-toggle-light-icon');
        const currentTheme = localStorage.getItem('color-theme') || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
        if (currentTheme === 'dark') {
            document.documentElement.classList.add('dark');
            lightIcon.classList.remove('hidden');
        } else {
            document.documentElement.classList.remove('dark');
            darkIcon.classList.remove('hidden');
        }
        themeBtn.addEventListener('click', function() {
            darkIcon.classList.toggle('hidden');
            lightIcon.classList.toggle('hidden');
            if (document.documentElement.classList.contains('dark')) {
                document.documentElement.classList.remove('dark');
                localStorage.setItem('color-theme', 'light');
            } else {
                document.documentElement.classList.add('dark');
                localStorage.setItem('color-theme', 'dark');
            }
            updateNavbar(); 
        });

        // --- MASTER TRANSLATION LOGIC ---
        const translations = {
            en: {
                // Global / Nav
                langLabel: 'Tagalog / English',
                navHome: 'Home', navAbout: 'About', navContact: 'Contact Us', navProjects: 'Projects',
                
                // Homepage
                pageTitle: 'SG Web - Innovative Digital Solutions',
                heroSubtitle: 'Digital Excellence for Modern Businesses. **Build the future, scale your success.**',
                btnQuote: 'Contact Us',
                aboutHeaderPre: 'Who We Are',
                aboutHeaderMain: 'Architecting the digital foundation for your sustained growth',
                aboutBody: 'At SGW Software Development Services, we specialize in crafting high-performance, scalable, and secure digital ecosystems. From managing complex global inventories to powering multi-tenant client portals, our mission is to make technology marketable, attractive, and **a strategic asset** for every client. We focus on innovation that delivers measurable ROI.',
                diffHeaderPre: 'Our Differentiators',
                diffHeaderMain: 'Why Partners Choose Us for Digital Transformation',
                diffMobileTitle: 'Mobile-First Design',
                diffMobileBody: 'We ensure your website looks and works perfectly on all devices, from desktops to smartphones, maximizing your reach.',
                diffSecurityTitle: 'Reliable Security',
                diffSecurityBody: 'We implement industry-standard security practices to keep your data safe and protect your users from common threats.',
                diffUserTitle: 'User-Centric Design',
                diffUserBody: 'We focus on intuitive, clean interfaces that make it easy for your customers to find exactly what they need.',
                solutionsHeaderPre: 'Our Products & Expertise',
                solutionsHeaderMain: 'Bespoke Digital Ecosystems & Custom Software',
                filterAll: 'Leading Solutions', filterLocal: 'For Local Business', filterCustomer: 'For Your Customers', filterAI: 'AI & Data Power Apps',
                sol1Title: 'Inventory System (IMS) – Stock Management', sol1Body: 'For retail, stock-in/stock-out, product monitoring, expiration tracking, and real-time inventory updates.',
                sol2Title: 'Portal for Clients & Partners', sol2Body: 'A secure platform for clients. They can view project status, upload files, request changes, and communicate.',
                sol3Title: 'Dashboard for Machine Maintenance', sol3Body: 'A monitoring dashboard for machine usage, scheduled maintenance, breakdown alerts, and performance analytics.',
                sol4Title: 'HR App for New Hires & Compliance', sol4Body: 'A digital onboarding system—ID uploads, contracts, training checklists, compliance records, and approvals.',
                sol5Title: 'E-commerce Configurator', sol5Body: 'The customer can customize the product (size, features, colors), generate a quote, and place an order.',
                sol6Title: 'AI Chatbot for Customer Service', sol6Body: 'An AI knowledge base for faster answers to FAQs, order tracking, basic troubleshooting, and lead capture.',
                sol7Title: 'Real Estate Marketing App', sol7Body: 'Mobile-first app for property listing, viewing booking, CRM integration, and tracking leads and inquiries.',
                sol8Title: 'Restaurant Management App', sol8Body: 'Can be used for order taking, kitchen display system, ingredient inventory, sales reports, and staff management.',
                sol9Title: 'Store Management App', sol9Body: 'Centralized system for daily sales monitoring, inventory, cashier tracking, and branch performance analytics.',
                sol10Title: 'School Management System (SMS)', sol10Body: 'A centralized system for enrollment, student records, class scheduling, grading, and parent portal access.',
                sol11Title: 'Building Visitor Control App', sol11Body: 'Digital visitor registration with QR code check-in/out, visitor logs, and security monitoring.',
                sol12Title: 'Customized Accounting System', sol12Body: 'Financial system customized based on the business—invoice, expense tracking, reports, and tax-ready summaries.',
                sol13Title: 'Integrated Payroll System', sol13Body: 'Custom payroll solution for salary computation, attendance sync, payslip generation, and employee portal.',
                processHeaderPre: 'Our Structured Approach',
                processHeaderMain: 'From Concept to Code: The SGW Software Development Services Method',
                wStep1: 'Planning', wStep2: 'Design', wStep3: 'Build', wStep4: 'Test', wStep5: 'Deploy', wStep6: 'Support',
                wPanel1Title: 'Planning & Analysis', wPanel1Desc: 'Define goals, scope, and technical requirements. This foundational stage ensures that the roadmap is clear and resources are allocated correctly.',
                wPanel1Li1: 'Detailed Requirement Gathering', wPanel1Li2: 'Feasibility Study & Risk Analysis', wPanel1Li3: 'Resource & Timeline Estimation', wPanel1Li4: 'Technical Specification Docs',
                wPanel2Title: 'Design & Prototyping', wPanel2Desc: 'Wireframes, UI/UX mockups, and client approval. We visualize the final product before writing a single line of code.',
                wPanel2Li1: 'UI/UX Mockups & Wireframes', wPanel2Li2: 'Interactive Clickable Prototypes', wPanel2Li3: 'Database Schema Design', wPanel2Li4: 'System Architecture Planning',
                wPanel3Title: 'Implementation', wPanel3Desc: 'Writing the actual code and building the system. We use modern frameworks to ensure scalability and security.',
                wPanel3Li1: 'Frontend & Backend Development', wPanel3Li2: 'API Integration', wPanel3Li3: 'Database Setup & Optimization', wPanel3Li4: 'Code Reviews & Version Control',
                wPanel4Title: 'Testing & QA', wPanel4Desc: 'Rigorous testing to ensure bug-free delivery. We perform multiple testing cycles to identify and fix defects.',
                wPanel4Li1: 'Unit & Integration Testing', wPanel4Li2: 'User Acceptance Testing (UAT)', wPanel4Li3: 'Performance & Load Testing', wPanel4Li4: 'Security Audits',
                wPanel5Title: 'Deployment', wPanel5Desc: 'Launching the application to the live server. We ensure a smooth transition with zero downtime strategies.',
                wPanel5Li1: 'Cloud Environment Setup (AWS/Azure)', wPanel5Li2: 'CI/CD Pipeline Configuration', wPanel5Li3: 'Data Migration', wPanel5Li4: 'Live Launch Execution',
                wPanel6Title: 'Maintenance', wPanel6Desc: 'Ongoing support, monitoring, and updates. Software is never truly finished; we help it grow with your business.',
                wPanel6Li1: '24/7 System Monitoring (AIOps)', wPanel6Li2: 'Bug Fixes & Security Patches', wPanel6Li3: 'Server Scaling & Optimization', wPanel6Li4: 'New Feature Rollouts',
                contactHeaderMain: "Let's Build Something Exceptional",
                contactHeaderSub: 'Get in touch with us for a strategic consultation.',
                
                // Projects Section (Home & Projects Page)
                featPre: "Proof of Work",
                featMain: "Recent Systems Built",
                featViewAll: "View All Projects",
                projTitle: "Sample <span class='text-blue-600 dark:text-blue-400'>Projects</span>",
                projSub: "A visual tour of the platforms we've built.",
                
                // P1: Visitor Management
                p1Title: "Visitor Management System",
                p1Desc: "A comprehensive facility tracking platform designed to secure and monitor building traffic. It streamlines the check-in process, handles hardware integrations, and provides live occupancy data.",
                p1B1: "<strong>Live Dashboards & Analytics:</strong> Real-time monitoring of building occupancy, daily visitor trends, peak hours, and visit purpose breakdowns.",
                p1B2: "<strong>Kiosk Registration & RFID:</strong> A multi-step reception flow allowing guests to log destination details, capture ID photos, and scan assigned RFID cards.",
                p1B3: "<strong>Comprehensive Operations:</strong> Centralized visitor and employee galleries paired with date-filtered reporting logs to maintain a secure audit trail.",

                // P2: Petty Cash
                p2Title: "Petty Cash Management System",
                p2Desc: "A fully digital financial platform designed to replace manual petty cash processes. It streamlines voucher management, automates approval loops, and tracks budgets by account code in real-time.",
                p2B1: "<strong>Real-Time Dashboard:</strong> Instantly monitor Current Balance, Imprest Amount, Total Disbursed, and Pending Approvals.",
                p2B2: "<strong>Digital Workflow:</strong> Create disbursements with high-res attachments and an automated sign-off loop that instantly notifies approvers.",
                p2B3: "<strong>Advanced Reporting:</strong> Generate replenishment summaries with automated VAT calculations, secured by a full system audit trail.",

                // P3: Broker Management
                p3Title: "Broker Management System",
                p3Desc: "A comprehensive dual-portal real estate platform that streamlines property operations. It empowers managers to track team performance while giving brokers the tools to manage client pipelines and unit inventory.",
                p3B1: "<strong>Dual-Role Dashboards:</strong> Dedicated interfaces for Managers (to monitor agent stats and total occupancy) and Brokers (to manage personal leads and active deals).",
                p3B2: "<strong>Interactive Reservation Portal:</strong> A public-facing feature allowing clients to select floor levels, view unit specifications, and seamlessly reserve properties.",
                p3B3: "<strong>Advanced Analytics & Funnels:</strong> Real-time tracking of client sales funnels (Prospect to Success), unit status distributions, and monthly growth charts.",

                // P4: Elite Croupier
                p4Title: "Elite Croupier Training Academy",
                p4Desc: "A world-class online learning platform founded by casino veterans. Designed to train the next generation of professionals for luxury land-based casinos and international cruise ships with accredited certification.",
                p4B1: "<strong>Dealer Training Portal:</strong> Interactive modules covering Blackjack, Poker, Baccarat, and Roulette with step-by-step instructions and secure, anti-cheat assessments.",
                p4B2: "<strong>Instructor Control Panel:</strong> A centralized admin dashboard to manage course content, oversee student applications, and track payment types.",
                p4B3: "<strong>Student Profiling:</strong> Comprehensive data collection for trainee enrollment, ensuring graduates meet current rigorous casino hiring standards.",

                // P5: LLAS
                p5Title: "LLAS Accounting System",
                p5Desc: "A single-entry bookkeeping platform designed specifically for Filipino small businesses and professionals to maintain strict, BIR-compliant financial records.",
                p5B1: "<strong>Financial Dashboard & Ledgers:</strong> Monitor monthly receipts, cash disbursements, and net cash flow with a dynamic Chart of Accounts.",
                p5B2: "<strong>BIR-Compliant Reporting:</strong> Automatically generate chronological Journal-Ledgers, VAT Books, Profit & Loss statements, and Excel-based records.",
                p5B3: "<strong>Granular User Management:</strong> Strict role-based access for General Managers, Comptrollers, Tax Officers, and Payroll Officers.",

                // P6: RE Mentor
                p6Title: "RE Mentor System",
                p6Desc: "An online enrollment and management portal designed for real estate board exam reviewers. It streamlines student onboarding, manual payment validation, and automated learning allocation.",
                p6B1: "<strong>Automated Classroom Sync:</strong> Leverages Google API & OAuth to automatically trigger Google Classroom invitations the moment an admin validates a student's payment.",
                p6B2: "<strong>Multi-Step Enrollment:</strong> A seamless onboarding pipeline guiding users from account creation through GCASH QR code payment and reference submission.",
                p6B3: "<strong>Admin Management Portal:</strong> A centralized dashboard to monitor pending vs. active enrollees, track growth analytics over time, and manage \"Full Access\" plan statuses.",

                // P7: SG Invoice
                p7Title: "SG Invoice System",
                p7Desc: "A proprietary internal tool built to automate billing, track client invoices, and send dynamic email reminders for pending payments.",
                p7B1: "One-click PDF invoice generation.",
                p7B2: "Dashboard metrics for monthly recurring revenue.",

                // About Page
                pageTitleAbout: 'About Us | SG Webworks',
                storyP1: 'At <span class="font-bold text-gray-900 dark:text-white">SGW</span>, we believe that technology should be an asset, not a hurdle. Founded with a vision to bridge the gap between complex technical requirements and user-friendly experiences, we have grown into a premier digital solutions partner.',
                storyP2: 'From managing complex global inventories to powering multi-tenant client portals, our mission is to make technology marketable, attractive, and **a strategic asset**. We don\'t just deliver software; we deliver measurable ROI and long-term peace of mind.',
                valuesHeaderPre: 'Our Philosophy',
                valuesHeaderMain: 'Core Values That Drive Us',
                val1Title: 'Innovation', val1Text: 'We constantly challenge the status quo to find smarter, faster ways to solve problems.',
                val2Title: 'Integrity', val2Text: 'Transparent communication and honest pricing. We treat your business like our own.',
                val3Title: 'Agility', val3Text: 'We adapt quickly to changing market needs, ensuring you are never left behind.',
                val4Title: 'Growth', val4Text: 'Your success is our metric. We build systems designed to scale as your revenue grows.',
                ctaTitle: "Ready to Transform Your Business?",
                ctaText: "Let's discuss how we can build the perfect digital ecosystem for your needs.",
                ctaBtn: "Start a Conversation",

                // Contact Page
                pageTitleContact: "Contact Us | SG Webworks",
                contactTitle: "Let's Build Something <span class='text-blue-600 dark:text-blue-400'>Exceptional</span>",
                contactSub: "Whether you need a custom enterprise platform or a digital transformation strategy, our team is ready to help.",
                contactInfoTitle: "Get in Touch",
                contactInfoSub: "We are a digital-first team ready to support you anywhere.",
                lblPhone: "Call Us",
                lblEmail: "Email Us",
                lblResponse: "We reply within 24 hours",
                lblHours: "Mon-Fri, 9:00 AM - 6:00 PM",
                lblConnect: "Connect with us",
                whyPartner: "Why Partner With Us?",
                why1: "Enterprise-grade security & scalability",
                why2: "Transparent pricing, no hidden fees",
                why3: "Direct access to lead developers",
                formHeader: "Send us a Message",
                formName: "Full Name",
                formEmail: "Email Address",
                formSubject: "Subject (Optional)",
                formMessage: "How can we help?",
                formSend: "Send Message",
                faqTitle: "Frequently Asked Questions",
                faq1Q: "What services does SG Webworks provide?",
                faq1A: "We specialize in full-stack web development, custom enterprise software, mobile app development, and digital transformation consulting using technologies like React, PHP, Node.js, and Cloud Infrastructure.",
                faq2Q: "How long does a typical project take?",
                faq2A: "Timelines vary based on complexity. A standard business website may take 2-4 weeks, while complex custom software can take 3-6 months. We provide detailed timelines during our Discovery phase.",
                faq3Q: "Do you offer post-launch support?",
                faq3A: "Yes, we offer comprehensive maintenance packages including security updates, server monitoring, and feature enhancements to ensure your digital asset grows with your business."
            },
            tl: {
                // Global / Nav
                langLabel: 'English / Tagalog',
                navHome: 'Home', navAbout: 'Tungkol', navContact: 'Kontakin Kami', navProjects: 'Mga Proyekto',
                
                // Homepage
                pageTitle: 'SG Webworks - Mga Solusyon sa Digital',
                heroSubtitle: 'Digital na Kahusayan para sa Modernong Negosyo. **Itayo ang kinabukasan, palakihin ang tagumpay.**',
                btnQuote: 'Makipag-ugnayan',
                aboutHeaderPre: 'Sino Kami',
                aboutHeaderMain: 'Pag-aarkitekto ng digital na pundasyon para sa iyong patuloy na paglago',
                aboutBody: 'Sa <span class="font-bold text-gray-900 dark:text-white">SGW Software Development Services</span>, kami ay dalubhasa sa paglikha ng mataas na pagganap, nasusukat, at secure na digital ecosystems. Mula sa pamamahala ng kumplikadong imbentaryo hanggang sa pagpapagana ng multi-tenant client portals, ang aming misyon ay gawing marketable, kaakit-akit, at **isang estratehikong asset** ang teknolohiya para sa bawat kliyente. Nakatuon kami sa inobasyon na nagdudulot ng nasusukat na ROI.',
                diffHeaderPre: 'Mga Pagkakaiba Namin',
                diffHeaderMain: 'Bakit Kami Pinipili ng mga Kasosyo para sa Digital Transformation',
                diffMobileTitle: 'Disenyong Mobile-First',
                diffMobileBody: 'Sinisiguro namin na ang iyong website ay maganda at gumagana nang maayos sa lahat ng device, mula sa desktop hanggang sa smartphone.',
                diffSecurityTitle: 'Maaasahang Seguridad',
                diffSecurityBody: 'Nagpapatupad kami ng industry-standard na seguridad para panatilihing ligtas ang iyong data at protektahan ang iyong mga user.',
                diffUserTitle: 'Disenyong User-Centric',
                diffUserBody: 'Nakatuon kami sa mga interface na madaling gamitin at malinis, para mabilis mahanap ng iyong mga customer ang kailangan nila.',
                solutionsHeaderPre: 'Aming Mga Produkto at Kadalubhasaan',
                solutionsHeaderMain: 'Mga Pasadyang Digital Ecosystems at Custom Software',
                filterAll: 'Nangungunang Solusyon', filterLocal: 'Para sa Lokal na Negosyo', filterCustomer: 'Para sa Iyong mga Kliyente', filterAI: 'Apps na May AI & Data Power',
                sol1Title: 'Inventory System (IMS) – Stock Management', sol1Body: 'Para sa retail, stock-in/stock-out, monitoring ng produkto, expiration tracking, at real-time inventory updates.',
                sol2Title: 'Portal for Clients & Partners', sol2Body: 'Isang secure na platform para sa clients. Pwede nilang i-view ang project status, mag-upload ng files, mag-request ng changes, at makipag-communicate.',
                sol3Title: 'Dashboard for Machine Maintenance', sol3Body: 'Isang monitoring dashboard para sa machine usage, scheduled maintenance, breakdown alerts, at performance analytics.',
                sol4Title: 'HR App for New Hires & Compliance', sol4Body: 'Isang digital onboarding system—pag-upload ng IDs, contracts, training checklists, compliance records, at approvals.',
                sol5Title: 'E-commerce Configurator', sol5Body: 'Ang customer ay pwedeng mag-customize ng produkto (size, features, colors), mag-generate ng quote, at mag-place ng order.',
                sol6Title: 'AI Chatbot for Customer Service', sol6Body: 'Isang AI knowledge base para mas mabilis ang sagot sa FAQs, order tracking, basic troubleshooting, at lead capture.',
                sol7Title: 'Real Estate Marketing App', sol7Body: 'Mobile-first app para sa property listing, booking ng viewing, CRM integration, at pag-track ng leads at inquiries.',
                sol8Title: 'Restaurant Management App', sol8Body: 'Pwedeng gamitin sa order taking, kitchen display system, inventory ng ingredients, sales reports, at staff management.',
                sol9Title: 'Store Management App', sol9Body: 'Centralized system para sa daily sales monitoring, inventory, cashier tracking, at branch performance analytics.',
                sol10Title: 'School Management System (SMS)', sol10Body: 'Isang centralized system para sa enrollment, student records, class scheduling, grading, at parent portal access.',
                sol11Title: 'Building Visitor Control App', sol11Body: 'Digital visitor registration na may QR code check-in/out, visitor logs, at security monitoring.',
                sol12Title: 'Customized Accounting System', sol12Body: 'Financial system na naka-custom base sa negosyo—invoice, expense tracking, reports, at tax-ready summaries.',
                sol13Title: 'Integrated Payroll System', sol13Body: 'Custom payroll solution para sa salary computation, attendance sync, payslip generation, at employee portal.',
                processHeaderPre: 'Ang Ating Nakabalangkas na Paraan',
                processHeaderMain: 'Mula Konsepto hanggang Code: Ang Paraan ng SGW Software Development Services',
                wStep1: 'Pagpaplano', wStep2: 'Disenyo', wStep3: 'Pagbuo', wStep4: 'Pagsubok', wStep5: 'Pag-deploy', wStep6: 'Suporta',
                wPanel1Title: 'Pagpaplano at Pagsusuri', wPanel1Desc: 'Tukuyin ang mga layunin, saklaw, at teknikal na pangangailangan. Tinitiyak nito na malinaw ang roadmap at tama ang alokasyon ng resources.',
                wPanel1Li1: 'Detalyadong Pagkalap ng Requirements', wPanel1Li2: 'Pag-aaral ng Posibilidad at Pagsusuri ng Panganib', wPanel1Li3: 'Pagtataya ng Resource at Timeline', wPanel1Li4: 'Dokumentasyon ng Teknikal na Pagtutukoy',
                wPanel2Title: 'Disenyo at Prototyping', wPanel2Desc: 'Wireframes, UI/UX mockups, at pag-apruba ng kliyente. Vi-visualize namin ang huling produkto bago magsulat ng kahit isang linya ng code.',
                wPanel2Li1: 'UI/UX Mockups at Wireframes', wPanel2Li2: 'Interactive na Clickable Prototypes', wPanel2Li3: 'Disenyo ng Database Schema', wPanel2Li4: 'Pagpaplano ng Arkitektura ng Sistema',
                wPanel3Title: 'Implementasyon (Coding)', wPanel3Desc: 'Ang yugto ng coding ay nagpapalit ng disenyo sa gumaganang software. Gumagamit kami ng modernong frameworks para sa scalability at seguridad.',
                wPanel3Li1: 'Frontend at Backend Development', wPanel3Li2: 'Integrasyon ng API', wPanel3Li3: 'Setup at Optimization ng Database', wPanel3Li4: 'Code Reviews at Version Control',
                wPanel4Title: 'Pagsubok at QA', wPanel4Desc: 'Mahalaga ang Quality Assurance. Nagsasagawa kami ng mahigpit na testing cycles upang matukoy at ayusin ang mga depekto.',
                wPanel4Li1: 'Unit at Integration Testing', wPanel4Li2: 'User Acceptance Testing (UAT)', wPanel4Li3: 'Performance at Load Testing', wPanel4Li4: 'Security Audits',
                wPanel5Title: 'Pag-deploy', wPanel5Desc: 'Paglulunsad ng aplikasyon sa live server. Tinitiyak namin ang maayos na transisyon na may zero downtime strategies.',
                wPanel5Li1: 'Setup ng Cloud Environment (AWS/Azure)', wPanel5Li2: 'Konpigurasyon ng CI/CD Pipeline', wPanel5Li3: 'Migrasyon ng Data', wPanel5Li4: 'Pagsasagawa ng Live Launch',
                wPanel6Title: 'Pagpapanatili', wPanel6Desc: 'Patuloy na suporta, pagsubaybay, at mga update. Ang software ay hindi kailanman tunay na tapos; tinutulungan namin itong lumago kasama ng iyong negosyo.',
                wPanel6Li1: '24/7 System Monitoring (AIOps)', wPanel6Li2: 'Pag-aayos ng Bug at Security Patches', wPanel6Li3: 'Server Scaling at Optimization', wPanel6Li4: 'Paglulunsad ng Bagong Feature',
                contactHeaderMain: "Bumuo Tayo ng Katangi-tangi",
                contactHeaderSub: 'Makipag-ugnayan sa amin para sa isang estratehikong konsultasyon.',
                
                // Projects Section (Home & Projects Page)
                featPre: "Mga Halimbawa ng Gawa",
                featMain: "Mga Kamakailang Sistema",
                featViewAll: "Tingnan Lahat ng Proyekto",
                projTitle: "Sample na mga <span class='text-blue-600 dark:text-blue-400'>Proyekto</span>",
                projSub: "Biswal na pagtingin sa mga sistemang binuo namin.",
                
                // P1: Visitor Management
                p1Title: "Visitor Management System",
                p1Desc: "Isang komprehensibong platform para sa pag-track at pag-secure ng mga bumibisita sa building. Pinapabilis nito ang check-in process, may hardware integrations, at nagbibigay ng live data kung gaano karami ang tao sa loob.",
                p1B1: "<strong>Live Dashboards & Analytics:</strong> Real-time monitoring ng building occupancy, daily visitor trends, peak hours, at kung ano ang purpose ng pagbisita.",
                p1B2: "<strong>Kiosk Registration & RFID:</strong> Isang mabilis na reception flow kung saan pwede mag-log ng destination details, kumuha ng ID photos, at mag-scan ng naka-assign na RFID cards.",
                p1B3: "<strong>Comprehensive Operations:</strong> Centralized gallery ng mga visitors at employees na may kasamang date-filtered reports para sa mas secure na audit trail.",

                // P2: Petty Cash
                p2Title: "Petty Cash Management System",
                p2Desc: "Isang fully digital financial platform na ginawa para palitan ang manual na petty cash process. Pinapadali nito ang voucher management, automated na ang approval loops, at naba-budget track per account code in real-time.",
                p2B1: "<strong>Real-Time Dashboard:</strong> Agad na ma-monitor ang Current Balance, Imprest Amount, Total Disbursed, at mga Pending Approvals.",
                p2B2: "<strong>Digital Workflow:</strong> Gumawa ng disbursements na may high-res attachments at automated na sign-off loop na agad nagno-notify sa mga approvers.",
                p2B3: "<strong>Advanced Reporting:</strong> Madaling mag-generate ng replenishment summaries na may automated VAT calculations, at secured ng buong system audit trail.",

                // P3: Broker Management
                p3Title: "Broker Management System",
                p3Desc: "Isang dual-portal real estate platform na nagpapaayos ng property operations. Binibigyan nito ng kapangyarihan ang managers na ma-track ang team performance habang binibigyan ang brokers ng tools para i-manage ang kanilang client pipelines at unit inventory.",
                p3B1: "<strong>Dual-Role Dashboards:</strong> May nakalaang interface para sa Managers (para i-monitor ang agent stats at total occupancy) at para sa Brokers (para i-manage ang mga personal leads at active deals).",
                p3B2: "<strong>Interactive Reservation Portal:</strong> Isang public-facing na feature kung saan pwedeng pumili ang clients ng floor levels, makita ang unit specs, at madaling mag-reserve ng properties.",
                p3B3: "<strong>Advanced Analytics & Funnels:</strong> Real-time tracking ng client sales funnels (mula Prospect hanggang Success), unit status distributions, at monthly growth charts.",

                // P4: Elite Croupier
                p4Title: "Elite Croupier Training Academy",
                p4Desc: "Isang world-class online learning platform na itinatag ng mga casino veterans. Ginawa para i-train ang susunod na henerasyon ng professionals para sa mga luxury land-based casinos at international cruise ships na may accredited certification.",
                p4B1: "<strong>Dealer Training Portal:</strong> Interactive modules na nagco-cover ng Blackjack, Poker, Baccarat, at Roulette na may step-by-step instructions at secure, anti-cheat assessments.",
                p4B2: "<strong>Instructor Control Panel:</strong> Isang centralized admin dashboard para i-manage ang course content, bantayan ang student applications, at i-track ang mga payment types.",
                p4B3: "<strong>Student Profiling:</strong> Kumpletong pagkuha ng data para sa trainee enrollment, para masiguro na papasa ang mga graduates sa mahigpit na casino hiring standards ngayon.",

                // P5: LLAS
                p5Title: "LLAS Accounting System",
                p5Desc: "Isang single-entry bookkeeping platform na idinisenyo para sa mga Pilipinong small businesses at professionals para mapanatili ang tama at BIR-compliant na financial records.",
                p5B1: "<strong>Financial Dashboard & Ledgers:</strong> I-monitor ang monthly receipts, cash disbursements, at net cash flow gamit ang isang dynamic na Chart of Accounts.",
                p5B2: "<strong>BIR-Compliant Reporting:</strong> Awtomatikong mag-generate ng chronological na Journal-Ledgers, VAT Books, Profit & Loss statements, at mga Excel-based na records.",
                p5B3: "<strong>Granular User Management:</strong> Mahigpit at role-based na access para sa mga General Managers, Comptrollers, Tax Officers, at Payroll Officers.",

                // P6: RE Mentor
                p6Title: "RE Mentor System",
                p6Desc: "Isang online enrollment at management portal para sa mga nagre-review sa real estate board exam. Pinapabilis nito ang student onboarding, manual payment validation, at automated learning allocation.",
                p6B1: "<strong>Automated Classroom Sync:</strong> Gumagamit ng Google API & OAuth para awtomatikong mag-trigger ng Google Classroom invitations pagka-validate ng admin sa payment ng estudyante.",
                p6B2: "<strong>Multi-Step Enrollment:</strong> Isang madaling proseso ng enrollment na gumagabay sa users mula sa account creation hanggang sa GCASH QR code payment at pag-submit ng reference.",
                p6B3: "<strong>Admin Management Portal:</strong> Isang centralized dashboard para i-monitor ang mga pending at active enrollees, i-track ang growth analytics, at i-manage ang \"Full Access\" plan statuses.",

                // P7: SG Invoice
                p7Title: "SG Invoice System",
                p7Desc: "Isang internal tool na ginawa para i-automate ang billing, i-track ang client invoices, at magpadala ng dynamic na email reminders para sa mga pending payments.",
                p7B1: "One-click na pag-generate ng PDF invoice.",
                p7B2: "Dashboard metrics para sa pag-monitor ng monthly recurring revenue.",

                // About Page
                pageTitleAbout: 'Tungkol sa Amin | SG Webworks',
                storyP1: 'Sa <span class="font-bold text-gray-900 dark:text-white">SGW</span>, naniniwala kami na ang teknolohiya ay dapat maging yaman, hindi hadlang. Itinatag na may layuning pag-ugnayin ang mga kumplikadong teknikal na pangangailangan at user-friendly na karanasan.',
                storyP2: 'Mula sa pamamahala ng imbentaryo hanggang sa client portals, ang misyon namin ay gawing kaakit-akit at **estratehikong asset** ang teknolohiya. Hindi lang software ang hatid namin, kundi kapayapaan ng isip at paglago.',
                valuesHeaderPre: 'Aming Pilosopiya',
                valuesHeaderMain: 'Mga Prinsipyong Gumagabay',
                val1Title: 'Inobasyon', val1Text: 'Patuloy kaming naghahanap ng mas matalino at mas mabilis na paraan para lutasin ang mga problema.',
                val2Title: 'Integridad', val2Text: 'Tapat na komunikasyon at presyo. Itinuturing namin ang inyong negosyo na parang sa amin.',
                val3Title: 'Liksi', val3Text: 'Mabilis kaming umaangkop sa pagbabago ng merkado para hindi kayo mapag-iwanan.',
                val4Title: 'Paglago', val4Text: 'Ang inyong tagumpay ay tagumpay namin. Gumagawa kami ng sistema na lumalaki kasabay niyo.',
                ctaTitle: "Handa na bang Baguhin ang Negosyo?",
                ctaText: "Pag-usapan natin kung paano namin mabubuo ang perpektong digital ecosystem para sa inyo.",
                ctaBtn: "Magsimula ng Usapan",

                // Contact Page
                pageTitleContact: "Makipag-ugnayan | SG Webworks",
                contactTitle: "Bumuo Tayo ng <span class='text-blue-600 dark:text-blue-400'>Katangi-tangi</span>",
                contactSub: "Kailangan mo man ng custom enterprise platform o estratehiya sa digital transformation, handang tumulong ang aming team.",
                contactInfoTitle: "Makipag-ugnayan",
                contactInfoSub: "Kami ay isang digital-first team na handang tumulong nasaan ka man.",
                lblPhone: "Tumawag sa Amin",
                lblEmail: "Mag-email sa Amin",
                lblResponse: "Sumasagot kami sa loob ng 24 oras",
                lblHours: "Lun-Biy, 9:00 NU - 6:00 NG",
                lblConnect: "Kumonekta sa amin",
                whyPartner: "Bakit Kami ang Piliin?",
                why1: "Seguridad at scalability na pang-enterprise",
                why2: "Malinaw na presyo, walang nakatagong bayad",
                why3: "Direktang access sa lead developers",
                formHeader: "Magpadala ng Mensahe",
                formName: "Buong Pangalan",
                formEmail: "Email Address",
                formSubject: "Paksa (Opsyonal)",
                formMessage: "Paano kami makakatulong?",
                formSend: "Ipadala ang Mensahe",
                faqTitle: "Mga Madalas Itanong",
                faq1Q: "Anong mga serbisyo ang ibinibigay ng SG Webworks?",
                faq1A: "Dalubhasa kami sa full-stack web development, custom software, mobile app development, at digital transformation gamit ang React, PHP, Node.js, at Cloud Infrastructure.",
                faq2Q: "Gaano katagal ang isang proyekto?",
                faq2A: "Nag-iiba ang tagal depende sa pagkakumplikado. Ang karaniwang website ay inaabot ng 2-4 linggo, habang ang complex software ay 3-6 buwan.",
                faq3Q: "Nag-aalok ba kayo ng suporta pagkatapos ng launch?",
                faq3A: "Oo, nag-aalok kami ng maintenance packages kasama ang security updates at server monitoring para masiguro ang tuloy-tuloy na paglago."
            }
        };

        let currentLang = localStorage.getItem('siteLang') || 'en';
        function applyTranslations(lang) {
            const elements = document.querySelectorAll('[data-i18n]');
            elements.forEach(el => {
                const key = el.getAttribute('data-i18n');
                let translation = translations[lang][key] || translations['en'][key];
                
                if (!translation) return;

                // Handle ANY key that contains HTML elements (like strong tags in bullets) or specific spans
                if (translation.includes('<') || translation.includes('**')) {
                    translation = translation.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');
                    el.innerHTML = translation;
                } else if (el.tagName === 'TITLE') {
                    document.title = translation;
                } else {
                    el.textContent = translation;
                }
            });
            document.getElementById('lang-label').textContent = translations['en'].langLabel; 
            currentLang = lang;
            localStorage.setItem('siteLang', lang);
        }
        
        document.addEventListener('DOMContentLoaded', () => { applyTranslations(currentLang); });
        
        document.getElementById('tagalog-toggle').addEventListener('click', function() {
            const newLang = currentLang === 'en' ? 'tl' : 'en';
            applyTranslations(newLang);
        });

        // --- GLOBAL SCROLL ANIMATION ---
        const scrollObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    if (!entry.target.classList.contains('solutions-grid-item')) { 
                        observer.unobserve(entry.target); 
                    }
                }
            });
        }, { root: null, rootMargin: '0px', threshold: 0.1 });
        
        document.querySelectorAll('.reveal-on-scroll').forEach((el) => scrollObserver.observe(el));
    </script>
</body>
</html>