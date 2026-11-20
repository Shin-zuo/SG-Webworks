<?php include 'components/layouts/header.php' ?>

<main class="flex-grow pt-32 pb-12 bg-gray-50 dark:bg-gray-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center mb-16 reveal-on-scroll">
            <h1 class="text-4xl md:text-5xl font-extrabold text-gray-900 dark:text-white mb-4" data-i18n="projTitle">
                Recent <span class="text-blue-600 dark:text-blue-400">Project</span>
            </h1>
        </div>

        <div class="space-y-24">
            
            <div id="visitor-management" class="mx-auto max-w-5xl flex flex-col gap-6 reveal-on-scroll">
                <div class="order-2 rounded-lg bg-gray-100 dark:bg-gray-800 p-6 sm:p-8">
                    <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-4" data-i18n="p1Title">Visitor Management System</h2>
                    <div class="mb-6">
                        <a href="https://vms-acp.sgws.tech/login" target="_blank" rel="noopener noreferrer" class="font-semibold text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300">https://vms-acp.sgws.tech/login</a>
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

                <div class="order-1 w-full max-w-xl mx-auto bg-gray-900 rounded-xl shadow-2xl overflow-hidden border border-gray-700">
                    <div class="flex items-center justify-between px-4 py-3 border-b border-gray-700 bg-gray-800">
                        <div class="flex gap-2">
                            <div class="w-3 h-3 rounded-full bg-red-500"></div>
                            <div class="w-3 h-3 rounded-full bg-yellow-500"></div>
                            <div class="w-3 h-3 rounded-full bg-green-500"></div>
                        </div>
                        <div class="text-xs text-gray-400 font-mono">visitor-management-system</div>
                    </div>
                    
                    <a href="visitor-management.php" title="Open Visitor Management System screenshot carousel" aria-label="Open Visitor Management System screenshot carousel">
                        <img src="assets/images/vms/vms-1.png" alt="Visitor Management System project preview" class="w-full h-80 object-contain bg-gray-100 dark:bg-gray-800">
                    </a>
                </div>
            </div>

            <div id="llas-accounting" class="mx-auto max-w-5xl flex flex-col gap-6 reveal-on-scroll">
                <div class="order-2 rounded-lg bg-gray-100 dark:bg-gray-800 p-6 sm:p-8">
                    <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-4" data-i18n="p5Title">LLAS Accounting System</h2>
                    <a href="https://llas.sgws.tech/" target="_blank" rel="noopener noreferrer" class="inline-flex mb-4 font-semibold text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300">https://llas.sgws.tech/</a>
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

                <div class="order-1 w-full max-w-xl mx-auto bg-gray-900 rounded-xl shadow-2xl overflow-hidden border border-gray-700">
                    <div class="flex items-center justify-between px-4 py-3 border-b border-gray-700 bg-gray-800">
                        <div class="flex gap-2">
                            <div class="w-3 h-3 rounded-full bg-red-500"></div>
                            <div class="w-3 h-3 rounded-full bg-yellow-500"></div>
                            <div class="w-3 h-3 rounded-full bg-green-500"></div>
                        </div>
                        <div class="text-xs text-gray-400 font-mono">ll-accounting-system</div>
                    </div>
                    
                    <a href="llas-accounting.php" title="Open LLAS Accounting System screenshot carousel" aria-label="Open LLAS Accounting System screenshot carousel">
                        <img src="assets/images/llas-accounting/llas-1.png" alt="LLAS Accounting System project preview" class="w-full h-80 object-contain bg-gray-100 dark:bg-gray-800">
                    </a>
                </div>
            </div>

            <div id="broker-space" class="mx-auto max-w-5xl flex flex-col gap-6 reveal-on-scroll">
                <div class="order-1 w-full max-w-xl mx-auto bg-gray-900 rounded-xl shadow-2xl overflow-hidden border border-gray-700">
                    <a href="broker-space.php" title="Open BrokerSpace workflow and screenshot gallery" aria-label="Open BrokerSpace workflow and screenshot gallery">
                        <img src="assets/images/broker-space/cover.png" alt="Broker Space project screenshot" class="w-full h-80 object-cover object-top transition-transform duration-300 hover:scale-105">
                    </a>
                </div>
                <div class="order-2 rounded-lg bg-gray-100 dark:bg-gray-800 p-6 sm:p-8">
                    <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-4">Broker Space</h2>
                    <a href="https://brokerspace.sgws.tech" target="_blank" rel="noopener noreferrer" class="font-semibold text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300">https://brokerspace.sgws.tech</a>
                    <p class="text-gray-600 dark:text-gray-400 mt-4">BrokerSpace is an online network for verified real estate brokers to co-broke, share off-market and public property listings, and negotiate deals directly.</p>
                    <ul class="space-y-4 mt-6 text-gray-700 dark:text-gray-300">
                        <li><strong>Verified Broker Community:</strong> A vetted community for licensed brokers, keeping deal outreach focused on serious professionals.</li>
                        <li><strong>Co-Broking & Listings:</strong> Discover co-broking partners, share listings—including off-market opportunities on paid tiers—and manage deal flow.</li>
                        <li><strong>Real-Time Direct Chat:</strong> Message brokers to clarify details and negotiate transactions directly within the platform.</li>
                        <li><strong>Personal Analytics:</strong> Track listing views and engagement to gauge interest and refine how properties are shared.</li>
                    </ul>
                </div>
            </div>

            <div id="edu-pilot" class="mx-auto max-w-5xl flex flex-col gap-6 reveal-on-scroll">
                <div class="order-1 w-full max-w-xl mx-auto bg-gray-900 rounded-xl shadow-2xl overflow-hidden border border-gray-700">
                    <a href="edu-pilot.php" title="Open EduPilot workflow and screenshot gallery" aria-label="Open EduPilot workflow and screenshot gallery">
                        <img src="assets/images/edu-pilot/cover.png" alt="Edu-Pilot project screenshot" class="w-full h-80 object-cover object-top transition-transform duration-300 hover:scale-105">
                    </a>
                </div>
                <div class="order-2 rounded-lg bg-gray-100 dark:bg-gray-800 p-6 sm:p-8">
                    <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-4">Edu-Pilot</h2>
                    <a href="https://edupilot.sgws.tech/" target="_blank" rel="noopener noreferrer" class="font-semibold text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300">https://edupilot.sgws.tech/</a>
                    <p class="text-gray-600 dark:text-gray-400 mt-4">EduPilot is an AI-powered lesson planning, quiz generation, and classroom presentation platform for Junior High School (Grades 7–10) and Senior High School (Grades 11–12) educators in the Philippines, aligned with the DepEd MATATAG and K-12 curricula.</p>
                    <ul class="space-y-4 mt-6 text-gray-700 dark:text-gray-300">
                        <li><strong>MATATAG Smart Cascade:</strong> A four-level Grade → Subject → Unit → Competency flow mapping lessons to DepEd learning competencies across JHS and SHS, including core, applied, and specialized subjects.</li>
                        <li><strong>AI Daily Lesson Logs & Lesson Plans:</strong> Generates structured plans and single-day or five-day weekly logs using 4A’s and ILAW frameworks, Bloom’s Taxonomy objectives, standards, and school/division header fields.</li>
                        <li><strong>Dual-Card Quiz Studio & Distractor Analysis:</strong> Creates paired question-and-answer/rationale slides that explain correct answers and common misconceptions for multiple-choice, true/false, and identification questions.</li>
                        <li><strong>In-Browser Classroom Cockpit:</strong> Presents quiz slides in the browser with a 10–120 second countdown timer and teacher-controlled answer reveals.</li>
                        <li><strong>Editable Exports & Document Ingestion:</strong> Exports 16:9 PowerPoint decks and print-ready PDF handouts, and parses existing DOCX and PDF materials.</li>
                    </ul>
                </div>
            </div>

            <div id="sgw-review" class="mx-auto max-w-5xl flex flex-col gap-6 reveal-on-scroll">
                <div class="order-1 w-full max-w-xl mx-auto bg-gray-900 rounded-xl shadow-2xl overflow-hidden border border-gray-700">
                    <a href="sgw-review.php" title="Open SGW Review guide and screenshot carousel" aria-label="Open SGW Review guide and screenshot carousel">
                        <img src="assets/images/sgw-review/img-1.png" alt="SGW Review project screenshot" class="w-full h-80 object-cover object-top transition-transform duration-300 hover:scale-105">
                    </a>
                </div>
                <div class="order-2 rounded-lg bg-gray-100 dark:bg-gray-800 p-6 sm:p-8">
                    <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-4">SGW Review</h2>
                    <a href="https://review.sgws.tech/" target="_blank" rel="noopener noreferrer" class="font-semibold text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300">https://review.sgws.tech/</a>
                    <p class="text-gray-600 dark:text-gray-400 mt-4">SGW Review (review.sgws.tech), operated by SGW Software Development Services, is a 100% online, self-paced digital review platform for Philippine licensure board exams, civil service exams, and entrance/career tests. It is positioned as a lower-cost, flexible alternative to traditional brick-and-mortar review centers.</p>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mt-6">23 Review Courses Across Four Pathways</h3>
                    <ul class="space-y-4 mt-4 text-gray-700 dark:text-gray-300">
                        <li><strong>Engineering &amp; Architecture (7):</strong> Civil (CELE), Architecture (ALE), Mechanical (MELE), Electrical (REELE), Electronics (ECELE), Geodetic (GELE), and Master Plumber (MPLE).</li>
                        <li><strong>Medical &amp; Allied Health (7):</strong> Physicians (PLE), Nurses (NLE), Pharmacists (PHLE), Medical Technologists (MTLE), Psychometricians (BLEPP), Pre-Med NMAT, and IELTS/OET.</li>
                        <li><strong>Law, Business &amp; Education (6):</strong> Certified Public Accountants (CPALE), Philippine Bar Exam (PBE), Teachers (LET), Criminologists (CLE), and Real Estate (REBLEX / REALEX).</li>
                        <li><strong>Civil Service &amp; Career (3):</strong> Civil Service Exam (CSE Professional &amp; SubProfessional), College Entrance Tests (UPCAT / DLSU / USTET / PUPCET), and AI Pilot for BPO.</li>
                    </ul>
                </div>
            </div>

            <div id="dormitory-management" class="mx-auto max-w-5xl flex flex-col gap-6 reveal-on-scroll">
                <div class="order-1 w-full max-w-xl mx-auto bg-gray-900 rounded-xl shadow-2xl overflow-hidden border border-gray-700">
                    <a href="dormitory-management.php" title="Open Dormitory Management guide and screenshot carousel" aria-label="Open Dormitory Management guide and screenshot carousel">
                        <img src="assets/images/heart-dorm/cover.png" alt="Dormitory Management project screenshot" class="w-full h-80 object-cover object-top">
                    </a>
                </div>
                <div class="order-2 rounded-lg bg-gray-100 dark:bg-gray-800 p-6 sm:p-8">
                    <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-4">Dormitory Management</h2>
                    <a href="https://heart-dormitory.sgws.tech/" target="_blank" rel="noopener noreferrer" class="font-semibold text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300">https://heart-dormitory.sgws.tech/</a>
                    <ul class="mt-6 space-y-4 text-gray-700 dark:text-gray-300">
                        <li><strong>Manage rooms and contracts:</strong> Use Tenant Files for resident documents and contracts, and Contract Monitoring to check upcoming expirations.</li>
                        <li><strong>Handle billing:</strong> Use Billing &amp; Payments to create and manage bills and payments. Review submitted tenant payments in Billing Payment and Payment Verification. Reservation and move-in acknowledgment receipts are separate from bill payments; they don’t reduce bill balances.</li>
                        <li><strong>Run daily operations:</strong> Check Repairs, Inventory, Housekeeping, Notifications, and Reports as needed.</li>
                        <li><strong>Important:</strong> Room Allocation is for viewing occupancy.</li>
                    </ul>
                </div>
            </div>

            <div id="high-school-tutor" class="mx-auto max-w-5xl flex flex-col gap-6 reveal-on-scroll">
                <div class="order-1 w-full max-w-xl mx-auto bg-gray-900 rounded-xl shadow-2xl overflow-hidden border border-gray-700">
                    <a href="high-school-tutor.php" title="Open High School Tutor screenshot carousel" aria-label="Open High School Tutor screenshot carousel">
                        <img src="assets/images/high-school/highschool-1.png" alt="High School Tutor project preview" class="w-full h-80 object-cover object-top">
                    </a>
                </div>
                <div class="order-2 rounded-lg bg-gray-100 dark:bg-gray-800 p-6 sm:p-8">
                    <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-4">High School Tutor</h2>
                    <a href="https://highschool-tutor.sgws.tech/" target="_blank" rel="noopener noreferrer" class="font-semibold text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300">https://highschool-tutor.sgws.tech/</a>
                    <p class="mt-4 text-gray-600 dark:text-gray-400">An AI-powered study and exam-prep web platform for Philippine Junior and Senior High School students in Grades 7-12, aligned with the DepEd K-12 / MATATAG curriculum and DepEd Order No. 015, s. 2026 grading guidelines.</p>
                </div>
            </div>

        </div>
    </div>
</main>



<?php include 'components/layouts/footer.php' ?>
