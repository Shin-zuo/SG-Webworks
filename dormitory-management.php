<?php
$pageTitle = 'Dormitory Management System | SG Webworks';
$pageDescription = 'Explore a dormitory management system for room allocation, resident records, billing, maintenance, and resident self-service.';
include 'components/layouts/header.php';
?>

<main class="flex-grow pt-32 pb-16 bg-gray-50 dark:bg-gray-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-10">
            <a href="project.php#dormitory-management" class="inline-flex items-center text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300 font-semibold">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Back to Projects
            </a>
            <h1 class="mt-6 text-4xl md:text-5xl font-extrabold text-gray-900 dark:text-white">Dormitory Management</h1>
            <a href="https://heart-dormitory.sgws.tech/" target="_blank" rel="noopener noreferrer" class="inline-flex mt-5 font-semibold text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300">Visit Dormitory Management <span aria-hidden="true" class="ml-2">↗</span></a>
        </div>

        <section aria-label="Dormitory Management screenshots" class="mb-16">
            <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-6">Dormitory Management Screenshots</h2>
            <div class="relative overflow-hidden rounded-2xl border border-gray-200 dark:border-gray-700 bg-gray-900 shadow-2xl">
                <img id="dormitory-carousel-image" src="assets/images/heart-dorm/Screenshot%202026-11-19%20135356.png" alt="Dormitory Management screenshot 1 of 3" class="w-full h-64 sm:h-96 lg:h-[34rem] object-contain">
                <button type="button" id="dormitory-prev" aria-label="Previous screenshot" class="absolute left-4 top-1/2 -translate-y-1/2 rounded-full bg-black/60 p-3 text-white hover:bg-black/80 focus:outline-none focus:ring-2 focus:ring-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                </button>
                <button type="button" id="dormitory-next" aria-label="Next screenshot" class="absolute right-4 top-1/2 -translate-y-1/2 rounded-full bg-black/60 p-3 text-white hover:bg-black/80 focus:outline-none focus:ring-2 focus:ring-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </button>
                <div class="absolute bottom-4 left-1/2 -translate-x-1/2 rounded-full bg-black/60 px-4 py-2 text-sm text-white">
                    <span id="dormitory-carousel-count" aria-live="polite">1 / 3</span>
                </div>
            </div>
            <div id="dormitory-carousel-dots" class="mt-5 flex flex-wrap justify-center gap-3" aria-label="Choose a screenshot"></div>
        </section>

        <section aria-labelledby="dormitory-overview" class="mb-12">
            <h2 id="dormitory-overview" class="text-3xl font-bold text-gray-900 dark:text-white mb-4">Dorm Management System</h2>
            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3">1. Overview &amp; Objective</h3>
            <p class="max-w-5xl text-gray-600 dark:text-gray-300">The objective of this project is to design, develop, and deploy a centralized, role-based Dorm Management System (DMS). The platform streamlines dormitory administration, room and bed allocation, contract tracking, billing verification, daily facility maintenance, and resident self-service through a unified web portal with tailored dashboards and navigation menus for four distinct user roles.</p>
        </section>

        <section aria-labelledby="dormitory-roles" class="mb-12">
            <h2 id="dormitory-roles" class="text-3xl font-bold text-gray-900 dark:text-white mb-6">2. User Roles &amp; Access Scope</h2>
            <div class="overflow-x-auto rounded-2xl border border-gray-200 dark:border-gray-700 shadow-lg">
                <table class="w-full min-w-[720px] border-collapse text-left">
                    <thead class="bg-gray-100 dark:bg-gray-800">
                        <tr>
                            <th scope="col" class="px-6 py-4 font-bold text-gray-900 dark:text-white">Role</th>
                            <th scope="col" class="px-6 py-4 font-bold text-gray-900 dark:text-white">Access Level &amp; Primary Responsibilities</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700 bg-white dark:bg-gray-800">
                        <tr>
                            <th scope="row" class="px-6 py-4 align-top font-semibold text-gray-900 dark:text-white">Super Admin</th>
                            <td class="px-6 py-4 text-gray-600 dark:text-gray-300">Full system access, including system settings, user/staff account creation, role permissions, room/bed configuration, and complete administrative oversight.</td>
                        </tr>
                        <tr>
                            <th scope="row" class="px-6 py-4 align-top font-semibold text-gray-900 dark:text-white">Admin Staff</th>
                            <td class="px-6 py-4 text-gray-600 dark:text-gray-300">Operational administrative access with a restricted menu that excludes system settings and user management. Manages tenant onboarding, reservations, billing, contracts, and daily operations.</td>
                        </tr>
                        <tr>
                            <th scope="row" class="px-6 py-4 align-top font-semibold text-gray-900 dark:text-white">Housekeeping</th>
                            <td class="px-6 py-4 text-gray-600 dark:text-gray-300">Operational maintenance access focused on room cleanliness, facility upkeep, inventory tracking, and resolving assigned repair/maintenance tickets.</td>
                        </tr>
                        <tr>
                            <th scope="row" class="px-6 py-4 align-top font-semibold text-gray-900 dark:text-white">Resident Tenant</th>
                            <td class="px-6 py-4 text-gray-600 dark:text-gray-300">Self-service access to personal housing details, contracts, billing statements, payment submissions, violation logs, announcements, and issue reporting.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <section aria-labelledby="dormitory-modules" class="mb-12">
            <h2 id="dormitory-modules" class="text-3xl font-bold text-gray-900 dark:text-white mb-8">3. Core Functional Modules &amp; Deliverables</h2>
            <div class="grid gap-6 lg:grid-cols-2">
                <article class="rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-6 shadow-lg">
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white">3.1 Authentication &amp; Role-Based Dashboard</h3>
                    <ul class="mt-4 space-y-3 text-gray-600 dark:text-gray-300">
                        <li><strong>Account Access:</strong> Secure login using administrator-provisioned credentials, with password reset/update capabilities.</li>
                        <li><strong>Role-Specific Dashboards:</strong> Dynamic landing pages with key metrics and actionable alerts tailored to the logged-in user's role.</li>
                        <li><strong>Dynamic Navigation Menu:</strong> Menu items rendered strictly according to user role permissions.</li>
                    </ul>
                </article>
                <article class="rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-6 shadow-lg">
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white">3.2 Dormitory Setup &amp; Room Allocation</h3>
                    <ul class="mt-4 space-y-3 text-gray-600 dark:text-gray-300">
                        <li><strong>Room &amp; Bed Configuration (Super Admin):</strong> Define buildings/floors, rooms, bed capacities, and room statuses.</li>
                        <li><strong>Room Allocation View:</strong> Visual and tabular occupancy tracker showing occupied, available, and reserved beds. This is view-only; resident assignments and moves are handled through Tenant Profiles and Reservations.</li>
                    </ul>
                </article>
                <article class="rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-6 shadow-lg">
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white">3.3 Resident Lifecycle &amp; Reservations</h3>
                    <ul class="mt-4 space-y-3 text-gray-600 dark:text-gray-300">
                        <li><strong>Reservations:</strong> Log bed reservations and initial reservation payments. Recording a reservation or move-in acknowledgment receipt does not generate or offset a regular bill payment.</li>
                        <li><strong>Tenant Profiles:</strong> Centralized resident directory for creating resident accounts, assigning beds, and processing room/bed transfers.</li>
                        <li><strong>Tenant Files &amp; Contract Monitoring:</strong> Digital repository for resident documents and lease agreements, with automated tracking and alerts for upcoming contract expirations.</li>
                    </ul>
                </article>
                <article class="rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-6 shadow-lg">
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white">3.4 Billing, Payments &amp; Verification</h3>
                    <ul class="mt-4 space-y-3 text-gray-600 dark:text-gray-300">
                        <li><strong>Billing &amp; Payments:</strong> Generate and manage recurring or one-time resident bills and ledger balances.</li>
                        <li><strong>Payment Verification:</strong> Dedicated Billing Payment and Payment Verification workflow for administrators to review, approve, or reject payment proofs submitted by residents.</li>
                        <li><strong>Receipt Separation:</strong> Handle reservation/move-in acknowledgment receipts separately from official bill payments so pre-move-in fees do not reduce recurring bill balances.</li>
                    </ul>
                </article>
                <article class="rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-6 shadow-lg">
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white">3.5 Daily Operations &amp; Reporting</h3>
                    <ul class="mt-4 space-y-3 text-gray-600 dark:text-gray-300">
                        <li><strong>Repairs &amp; Housekeeping:</strong> Ticketing and scheduling for room cleaning, routine maintenance, and resident-submitted repair requests.</li>
                        <li><strong>Inventory:</strong> Track dormitory supplies, room furnishings, and maintenance stock.</li>
                        <li><strong>Notifications &amp; Announcements:</strong> System-wide broadcasts and targeted alerts for billing, contract renewals, and operational updates.</li>
                        <li><strong>Reports:</strong> View or export administrative reports for occupancy, financial collections, contract statuses, and maintenance logs.</li>
                    </ul>
                </article>
                <article class="rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-6 shadow-lg">
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white">3.6 Resident Self-Service Portal</h3>
                    <ul class="mt-4 space-y-3 text-gray-600 dark:text-gray-300">
                        <li><strong>My Room &amp; My Contract:</strong> Read-only access to assigned bed details, roommate/unit information, and active lease terms.</li>
                        <li><strong>My Billing:</strong> Itemized statements, payment history, payment receipt submission, and billing correction requests.</li>
                        <li><strong>My Violations:</strong> Transparent log of recorded dormitory policy violations.</li>
                        <li><strong>My Reports &amp; Profile:</strong> Submit maintenance/repair requests, view announcements/notifications, and update contact details or account passwords.</li>
                    </ul>
                </article>
            </div>
        </section>

        <section aria-labelledby="dormitory-rules" class="mb-12 rounded-2xl border border-blue-100 dark:border-blue-900 bg-blue-50 dark:bg-blue-950/40 p-6 sm:p-8">
            <h2 id="dormitory-rules" class="text-3xl font-bold text-gray-900 dark:text-white">4. Key Business Rules &amp; Constraints</h2>
            <ul class="mt-5 space-y-4 text-gray-700 dark:text-gray-300">
                <li><strong>Strict Separation of Allocation Workflows:</strong> Room Allocation is strictly an occupancy overview; resident additions and transfers happen in Tenant Profiles, and pre-occupancy bookings happen in Reservations.</li>
                <li><strong>Financial Ledger Integrity:</strong> Reservation fees and move-in acknowledgment receipts are tracked independently and must not deduct from standard monthly/periodic billing balances.</li>
                <li><strong>Provisioned Onboarding:</strong> Public self-registration is disabled; all user accounts are provisioned by a Super Admin.</li>
            </ul>
        </section>

        <section aria-labelledby="dormitory-acceptance" class="rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-6 sm:p-8 shadow-lg">
            <h2 id="dormitory-acceptance" class="text-3xl font-bold text-gray-900 dark:text-white">5. Acceptance Criteria &amp; Completion</h2>
            <p class="mt-3 text-gray-600 dark:text-gray-300">The system is considered complete upon successful User Acceptance Testing (UAT) verifying that:</p>
            <ul class="mt-5 space-y-4 text-gray-700 dark:text-gray-300">
                <li>All four roles can log in to their respective dashboards and are restricted from unauthorized menus.</li>
                <li>End-to-end resident workflows (Reservation → Tenant Profile Creation → Contract Upload → Billing → Payment Verification) function without ledger discrepancies.</li>
                <li>Resident issue submissions appear accurately in the administrative/housekeeping operations queues.</li>
            </ul>
        </section>
    </div>
</main>

<script>
    const dormitorySlides = [
        'assets/images/heart-dorm/Screenshot%202026-11-19%20135356.png',
        'assets/images/heart-dorm/Screenshot%202026-11-19%20135423.png',
        'assets/images/heart-dorm/Screenshot%202026-11-19%20135524.png'
    ];
    let dormitorySlideIndex = 0;
    const dormitoryImage = document.getElementById('dormitory-carousel-image');
    const dormitoryCount = document.getElementById('dormitory-carousel-count');
    const dormitoryDots = document.getElementById('dormitory-carousel-dots');

    function showDormitorySlide(index) {
        dormitorySlideIndex = (index + dormitorySlides.length) % dormitorySlides.length;
        dormitoryImage.src = dormitorySlides[dormitorySlideIndex];
        dormitoryImage.alt = `Dormitory Management screenshot ${dormitorySlideIndex + 1} of ${dormitorySlides.length}`;
        dormitoryCount.textContent = `${dormitorySlideIndex + 1} / ${dormitorySlides.length}`;

        Array.from(dormitoryDots.children).forEach((dot, dotIndex) => {
            dot.classList.toggle('bg-blue-600', dotIndex === dormitorySlideIndex);
            dot.classList.toggle('bg-gray-300', dotIndex !== dormitorySlideIndex);
            dot.setAttribute('aria-current', dotIndex === dormitorySlideIndex ? 'true' : 'false');
        });
    }

    dormitorySlides.forEach((_, index) => {
        const dot = document.createElement('button');
        dot.type = 'button';
        dot.className = 'h-3 w-3 rounded-full transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2';
        dot.setAttribute('aria-label', `Show screenshot ${index + 1}`);
        dot.addEventListener('click', () => showDormitorySlide(index));
        dormitoryDots.appendChild(dot);
    });

    document.getElementById('dormitory-prev').addEventListener('click', () => showDormitorySlide(dormitorySlideIndex - 1));
    document.getElementById('dormitory-next').addEventListener('click', () => showDormitorySlide(dormitorySlideIndex + 1));
    showDormitorySlide(0);
</script>

<?php include 'components/layouts/footer.php'; ?>
