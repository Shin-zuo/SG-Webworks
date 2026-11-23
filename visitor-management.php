<?php
$pageTitle = 'Visitor Management and Facility Access System | SG Webworks';
$pageDescription = 'Explore SGW visitor management software for visitor check-ins, pre-registration, branded portals, and facility access operations.';
include 'components/layouts/header.php';
?>

<main class="flex-grow pt-32 pb-16 bg-gray-50 dark:bg-gray-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-10">
            <a href="project.php#visitor-management" class="inline-flex items-center text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300 font-semibold">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Back to Projects
            </a>
            <h1 class="mt-6 text-4xl md:text-5xl font-extrabold text-gray-900 dark:text-white">Visitor Management System</h1>
            <a href="https://vms-acp.sgws.tech/login" target="_blank" rel="noopener noreferrer" class="inline-flex mt-5 font-semibold text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300">Visit Visitor Management System <span aria-hidden="true" class="ml-2">↗</span></a>
        </div>

        <section aria-labelledby="visitor-management-overview" class="mb-16">
            <h2 id="visitor-management-overview" class="text-3xl font-bold text-gray-900 dark:text-white mb-6">Project Overview: SGW Visitor &amp; Facility Access Management System (SGW-VMS)</h2>
            <p class="text-gray-600 dark:text-gray-300"><strong>Service Role:</strong> Custom and modular software system development for enterprise visitor check-ins, branded booking/pre-registration portals, and facility access operations.</p>
            <div class="grid gap-6 md:grid-cols-2 mt-6">
                <article class="rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-6 shadow-lg">
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white">Tech Stack &amp; Architecture</h3>
                    <p class="mt-3 text-gray-600 dark:text-gray-300">Built on a modern Next.js web application architecture featuring modular operational workflows, interactive live-style telemetry/simulator views, and custom domain portal support with SSL verification.</p>
                </article>
                <article class="rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-6 shadow-lg">
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white">Target Verticals</h3>
                    <p class="mt-3 text-gray-600 dark:text-gray-300">Corporate offices, sports clubs and recreational venues, residential facilities, and commercial or multi-level parking operations.</p>
                </article>
            </div>
        </section>

        <section aria-label="Visitor Management System screenshots" class="mb-16">
            <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-6">Visitor Management System Screenshots</h2>
            <div class="relative overflow-hidden rounded-2xl border border-gray-200 dark:border-gray-700 bg-gray-900 shadow-2xl">
                <img id="visitor-management-carousel-image" src="assets/images/vms/vms-1.png" alt="Visitor Management System screenshot 1 of 6" class="w-full h-64 sm:h-96 lg:h-[34rem] object-contain">
                <button type="button" id="visitor-management-prev" aria-label="Previous screenshot" class="absolute left-4 top-1/2 -translate-y-1/2 rounded-full bg-black/60 p-3 text-white hover:bg-black/80 focus:outline-none focus:ring-2 focus:ring-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                </button>
                <button type="button" id="visitor-management-next" aria-label="Next screenshot" class="absolute right-4 top-1/2 -translate-y-1/2 rounded-full bg-black/60 p-3 text-white hover:bg-black/80 focus:outline-none focus:ring-2 focus:ring-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </button>
                <div class="absolute bottom-4 left-1/2 -translate-x-1/2 rounded-full bg-black/60 px-4 py-2 text-sm text-white">
                    <span id="visitor-management-carousel-count" aria-live="polite">1 / 6</span>
                </div>
            </div>
            <div id="visitor-management-carousel-dots" class="mt-5 flex flex-wrap justify-center gap-3" aria-label="Choose a screenshot"></div>
        </section>

        <section aria-labelledby="visitor-management-capabilities" class="mb-16">
            <h2 id="visitor-management-capabilities" class="text-3xl font-bold text-gray-900 dark:text-white mb-6">Core System Modules &amp; Capabilities</h2>
            <div class="overflow-x-auto rounded-2xl border border-gray-200 dark:border-gray-700 shadow-lg">
                <table class="w-full min-w-[720px] border-collapse text-left">
                    <thead class="bg-gray-100 dark:bg-gray-800">
                        <tr>
                            <th scope="col" class="px-6 py-4 font-bold text-gray-900 dark:text-white">Module / Area</th>
                            <th scope="col" class="px-6 py-4 font-bold text-gray-900 dark:text-white">Key Functional Scope</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700 bg-white dark:bg-gray-800">
                        <tr>
                            <th scope="row" class="px-6 py-4 align-top font-semibold text-gray-900 dark:text-white">Visitor &amp; Kiosk Check-In</th>
                            <td class="px-6 py-4 text-gray-600 dark:text-gray-300">Self-service check-in flows, digital QR pass generation and verification, staff login portal (/login), and guest/booking demo workflows (/portal/demo, /book/demo).</td>
                        </tr>
                        <tr>
                            <th scope="row" class="px-6 py-4 align-top font-semibold text-gray-900 dark:text-white">Identity &amp; OCR Processing</th>
                            <td class="px-6 py-4 text-gray-600 dark:text-gray-300">Browser-side Tesseract WASM OCR for extracting ID details locally inside the client sandbox without transmitting raw ID images to cloud servers.</td>
                        </tr>
                        <tr>
                            <th scope="row" class="px-6 py-4 align-top font-semibold text-gray-900 dark:text-white">Branded Portals &amp; Booking</th>
                            <td class="px-6 py-4 text-gray-600 dark:text-gray-300">White-label/custom-domain public portals (visit.yourbrand.com and venue/court booking templates) with slot reservations, guest pre-registration, and rules/guidelines.</td>
                        </tr>
                        <tr>
                            <th scope="row" class="px-6 py-4 align-top font-semibold text-gray-900 dark:text-white">Badge, Hardware &amp; Gate Ops</th>
                            <td class="px-6 py-4 text-gray-600 dark:text-gray-300">Tracking for physical RFID badges (MIFARE/HID), USB keystroke listeners, kiosk status monitoring, and parking/barrier gate entry and bay allocation logs.</td>
                        </tr>
                        <tr>
                            <th scope="row" class="px-6 py-4 align-top font-semibold text-gray-900 dark:text-white">Memberships &amp; Local Payments</th>
                            <td class="px-6 py-4 text-gray-600 dark:text-gray-300">Member tier/dependent pass tracking alongside local payment settlement references such as PayMongo QR Ph, GCash, Maya, and PHP pricing.</td>
                        </tr>
                        <tr>
                            <th scope="row" class="px-6 py-4 align-top font-semibold text-gray-900 dark:text-white">Security &amp; Compliance</th>
                            <td class="px-6 py-4 text-gray-600 dark:text-gray-300">Audit log framing and alignment with RA 10173 (Philippine Data Privacy Act) and GDPR principles such as data minimization and retention/purge policies.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <section aria-labelledby="visitor-management-deliverables" class="rounded-2xl border border-blue-100 dark:border-blue-900 bg-blue-50 dark:bg-blue-950/40 p-6 sm:p-8">
            <h2 id="visitor-management-deliverables" class="text-3xl font-bold text-gray-900 dark:text-white">Key Deliverables &amp; Implementation Scope</h2>
            <ul class="mt-5 space-y-4 text-gray-700 dark:text-gray-300">
                <li><strong>Public Landing &amp; Portal Templates:</strong> Industry-tailored web portals for pre-registration, venue/court reservations, and arrival pass delivery.</li>
                <li><strong>Staff &amp; Operations Console:</strong> Role-based staff access (/login), visitor/badge/gate monitoring views, and configuration workflows.</li>
                <li><strong>Client-Side ID Extraction Pipeline:</strong> In-browser WASM OCR integration to reduce server-side raw image exposure.</li>
                <li><strong>Hardware &amp; Payment Hooks:</strong> Integration points for RFID readers, kiosks/gates, and local digital payment channels.</li>
                <li><strong>Privacy &amp; Audit Controls:</strong> Logging structures and retention/purge rules aligned with local data privacy expectations.</li>
            </ul>
        </section>
    </div>
</main>

<script>
    const visitorManagementSlides = [
        'assets/images/vms/vms-1.png',
        'assets/images/vms/vms-2.png',
        'assets/images/vms/vms-3.png',
        'assets/images/vms/vms-4.png',
        'assets/images/vms/vms-5.png',
        'assets/images/vms/vms-6.png'
    ];
    let visitorManagementSlideIndex = 0;
    const visitorManagementImage = document.getElementById('visitor-management-carousel-image');
    const visitorManagementCount = document.getElementById('visitor-management-carousel-count');
    const visitorManagementDots = document.getElementById('visitor-management-carousel-dots');

    function showVisitorManagementSlide(index) {
        visitorManagementSlideIndex = (index + visitorManagementSlides.length) % visitorManagementSlides.length;
        visitorManagementImage.src = visitorManagementSlides[visitorManagementSlideIndex];
        visitorManagementImage.alt = `Visitor Management System screenshot ${visitorManagementSlideIndex + 1} of ${visitorManagementSlides.length}`;
        visitorManagementCount.textContent = `${visitorManagementSlideIndex + 1} / ${visitorManagementSlides.length}`;

        Array.from(visitorManagementDots.children).forEach((dot, dotIndex) => {
            dot.classList.toggle('bg-blue-600', dotIndex === visitorManagementSlideIndex);
            dot.classList.toggle('bg-gray-300', dotIndex !== visitorManagementSlideIndex);
            dot.setAttribute('aria-current', dotIndex === visitorManagementSlideIndex ? 'true' : 'false');
        });
    }

    visitorManagementSlides.forEach((_, index) => {
        const dot = document.createElement('button');
        dot.type = 'button';
        dot.className = 'h-3 w-3 rounded-full transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2';
        dot.setAttribute('aria-label', `Show screenshot ${index + 1}`);
        dot.addEventListener('click', () => showVisitorManagementSlide(index));
        visitorManagementDots.appendChild(dot);
    });

    document.getElementById('visitor-management-prev').addEventListener('click', () => showVisitorManagementSlide(visitorManagementSlideIndex - 1));
    document.getElementById('visitor-management-next').addEventListener('click', () => showVisitorManagementSlide(visitorManagementSlideIndex + 1));
    showVisitorManagementSlide(0);
</script>

<?php include 'components/layouts/footer.php'; ?>
