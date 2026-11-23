<?php
$pageTitle = 'LLAS Accounting and Bookkeeping System | SG Webworks';
$pageDescription = 'Explore LLAS, a bookkeeping platform for Filipino businesses and professionals with VAT calculations, financial reports, and Excel exports.';
include 'components/layouts/header.php';
?>

<main class="flex-grow pt-32 pb-16 bg-gray-50 dark:bg-gray-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-10">
            <a href="project.php#llas-accounting" class="inline-flex items-center text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300 font-semibold">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Back to Projects
            </a>
            <h1 class="mt-6 text-4xl md:text-5xl font-extrabold text-gray-900 dark:text-white">LLAS Accounting System</h1>
            <p class="mt-4 max-w-4xl text-lg text-gray-600 dark:text-gray-300">A single-entry bookkeeping platform designed for Filipino small businesses and professionals to maintain BIR-compliant financial records.</p>
            <a href="https://llas.sgws.tech/" target="_blank" rel="noopener noreferrer" class="inline-flex mt-5 font-semibold text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300">Visit LLAS Accounting System <span aria-hidden="true" class="ml-2">↗</span></a>
        </div>

        <section aria-labelledby="llas-purpose" class="mb-16">
            <h2 id="llas-purpose" class="text-3xl font-bold text-gray-900 dark:text-white mb-4">1. Project Overview &amp; Purpose</h2>
            <p class="max-w-5xl text-gray-600 dark:text-gray-300">The objective of this project is to deliver, operate, and maintain LLAS (LLAccounting System), a web-based accounting and single-entry bookkeeping platform tailored specifically for Filipino small-to-medium enterprises (SMEs), organizations, and independent professionals. The platform simplifies day-to-day financial record-keeping, automates tax and VAT computations, and generates Bureau of Internal Revenue (BIR)-compliant Excel workbooks and financial statements.</p>
        </section>

        <section aria-labelledby="llas-scope" class="mb-16">
            <h2 id="llas-scope" class="text-3xl font-bold text-gray-900 dark:text-white mb-8">2. Scope of Work &amp; Functional Modules</h2>
            <p class="mb-8 text-gray-600 dark:text-gray-300">The system covers five core operational areas across public onboarding, bookkeeping entries, financial reporting, and system administration.</p>
            <div class="grid gap-6 lg:grid-cols-2">
                <article class="rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-6 shadow-lg">
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white">2.1 Public Landing Page &amp; Subscription Onboarding</h3>
                    <ul class="mt-4 space-y-3 text-gray-600 dark:text-gray-300">
                        <li><strong>Product Showcase:</strong> Responsive landing page presenting single-entry bookkeeping, automated VAT computation, Excel workbook exports, and financial reporting.</li>
                        <li><strong>User Onboarding &amp; Authentication:</strong> Self-service “Get Started Free” registration, “Learn More” informational views, and secure user login portal.</li>
                        <li><strong>Subscription Tiers &amp; Quotations:</strong> Annual subscription plans starting at ₱2,000 per month (billed annually), alongside custom enterprise quotation pathways.</li>
                    </ul>
                </article>
                <article class="rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-6 shadow-lg">
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white">2.2 Dashboard &amp; Operational Overview</h3>
                    <ul class="mt-4 space-y-3 text-gray-600 dark:text-gray-300">
                        <li><strong>Executive Summary Cards:</strong> Real-time Monthly Receipts, Monthly Disbursements, Net Cash Flow, and Pending Approvals.</li>
                        <li><strong>Recent Vouchers Tracker:</strong> Chronological activity list with voucher numbers, payees/vendors, transaction dates, and Approved or Pending statuses.</li>
                        <li><strong>Quick Actions Panel:</strong> Shortcuts to record a cash receipt, create a cash disbursement, download complete Excel workbooks, and manage the Chart of Accounts.</li>
                    </ul>
                </article>
                <article class="rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-6 shadow-lg lg:col-span-2">
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white">2.3 Core Bookkeeping &amp; Voucher Management</h3>
                    <ul class="mt-4 space-y-3 text-gray-600 dark:text-gray-300">
                        <li><strong>Cash Receipts Module:</strong> Structured voucher form for incoming cash transactions with automatic VAT calculation.</li>
                        <li><strong>Cash Disbursements Module:</strong> Voucher interface supporting payee names, check numbers, invoice dates, particulars, gross amounts, Expanded Withholding Tax (EWT) percentages and deductions, Input VAT tracking, net cash payment calculations, and debit/credit entry lines.</li>
                        <li><strong>Voucher Controls &amp; Exports:</strong> Voucher search, Approved/Pending status workflows, print formatting, and single-voucher Excel (.xlsx) exports.</li>
                        <li><strong>Chart of Accounts:</strong> Centralized account-code and title management, including examples such as 5100 Purchases, 6300 Transportation Expense, 6400 Office Supplies Expense, 6700, Cash in Bank, Input VAT, and EWT Payable.</li>
                    </ul>
                </article>
                <article class="rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-6 shadow-lg">
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white">2.4 Ledgers, Financial Statements &amp; BIR Reporting</h3>
                    <ul class="mt-4 space-y-3 text-gray-600 dark:text-gray-300">
                        <li><strong>Consolidated Journal-Ledger:</strong> Chronological transaction register with monthly and quarterly (Q1–Q4) debit, credit, and net rollups plus Excel export.</li>
                        <li><strong>VAT Books &amp; BIR Reports:</strong> Reporting views for Input/Output VAT tracking and BIR-compliant tax schedules.</li>
                        <li><strong>Financial Reports Suite:</strong> Profit &amp; Loss Statement, Balance Sheet, and Tax Computation tabs with monthly (Jan–Dec), quarterly (Q1–Q4), and annual summaries.</li>
                        <li><strong>7-Sheet Excel Workbook Export:</strong> One-click .xlsx download with seven standardized sheets formatted for BIR compliance and offline audit.</li>
                    </ul>
                </article>
                <article class="rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-6 shadow-lg">
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white">2.5 System Administration</h3>
                    <ul class="mt-4 space-y-3 text-gray-600 dark:text-gray-300">
                        <li><strong>Payroll Module:</strong> Internal payroll processing and expense integration.</li>
                        <li><strong>User Management &amp; Role Access:</strong> User profiles, credentials, and organizational roles such as General Manager.</li>
                        <li><strong>Settings &amp; Subscription Management:</strong> Company profile configuration, accounting preferences, and active plan/billing management.</li>
                    </ul>
                </article>
            </div>
        </section>

        <section aria-label="LLAS Accounting System screenshots" class="mb-16">
            <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-6">LLAS Accounting System Screenshots</h2>
            <div class="relative overflow-hidden rounded-2xl border border-gray-200 dark:border-gray-700 bg-gray-900 shadow-2xl">
                <img id="llas-accounting-carousel-image" src="assets/images/llas-accounting/llas-1.png" alt="LLAS Accounting System screenshot 1 of 5" class="w-full h-64 sm:h-96 lg:h-[34rem] object-contain">
                <button type="button" id="llas-accounting-prev" aria-label="Previous screenshot" class="absolute left-4 top-1/2 -translate-y-1/2 rounded-full bg-black/60 p-3 text-white hover:bg-black/80 focus:outline-none focus:ring-2 focus:ring-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                </button>
                <button type="button" id="llas-accounting-next" aria-label="Next screenshot" class="absolute right-4 top-1/2 -translate-y-1/2 rounded-full bg-black/60 p-3 text-white hover:bg-black/80 focus:outline-none focus:ring-2 focus:ring-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </button>
                <div class="absolute bottom-4 left-1/2 -translate-x-1/2 rounded-full bg-black/60 px-4 py-2 text-sm text-white">
                    <span id="llas-accounting-carousel-count" aria-live="polite">1 / 5</span>
                </div>
            </div>
            <div id="llas-accounting-carousel-dots" class="mt-5 flex flex-wrap justify-center gap-3" aria-label="Choose a screenshot"></div>
        </section>

        <section aria-labelledby="llas-deliverables" class="mb-16">
            <h2 id="llas-deliverables" class="text-3xl font-bold text-gray-900 dark:text-white mb-6">3. Summary of Key Deliverables</h2>
            <div class="overflow-x-auto rounded-2xl border border-gray-200 dark:border-gray-700 shadow-lg">
                <table class="w-full min-w-[720px] border-collapse text-left">
                    <thead class="bg-gray-100 dark:bg-gray-800">
                        <tr>
                            <th scope="col" class="px-6 py-4 font-bold text-gray-900 dark:text-white">#</th>
                            <th scope="col" class="px-6 py-4 font-bold text-gray-900 dark:text-white">Deliverable</th>
                            <th scope="col" class="px-6 py-4 font-bold text-gray-900 dark:text-white">Description &amp; Verification Output</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700 bg-white dark:bg-gray-800">
                        <tr><th scope="row" class="px-6 py-4 align-top text-gray-900 dark:text-white">1</th><td class="px-6 py-4 align-top font-semibold text-gray-900 dark:text-white">Deployed Web Platform</td><td class="px-6 py-4 text-gray-600 dark:text-gray-300">Live, responsive web application accessible at llas.sgws.tech with public landing page and authenticated workspace.</td></tr>
                        <tr><th scope="row" class="px-6 py-4 align-top text-gray-900 dark:text-white">2</th><td class="px-6 py-4 align-top font-semibold text-gray-900 dark:text-white">Voucher &amp; Ledger Engine</td><td class="px-6 py-4 text-gray-600 dark:text-gray-300">Operational Cash Receipts, Cash Disbursements (with EWT &amp; VAT computation), and Consolidated Journal-Ledger modules.</td></tr>
                        <tr><th scope="row" class="px-6 py-4 align-top text-gray-900 dark:text-white">3</th><td class="px-6 py-4 align-top font-semibold text-gray-900 dark:text-white">Financial &amp; Tax Reports</td><td class="px-6 py-4 text-gray-600 dark:text-gray-300">Automated Profit &amp; Loss, Balance Sheet, Tax Computation, VAT Books, and BIR Reports with monthly, quarterly, and annual views.</td></tr>
                        <tr><th scope="row" class="px-6 py-4 align-top text-gray-900 dark:text-white">4</th><td class="px-6 py-4 align-top font-semibold text-gray-900 dark:text-white">Excel Export Package</td><td class="px-6 py-4 text-gray-600 dark:text-gray-300">Individual voucher .xlsx downloads and full seven-sheet BIR-compliant Excel workbook export functionality.</td></tr>
                        <tr><th scope="row" class="px-6 py-4 align-top text-gray-900 dark:text-white">5</th><td class="px-6 py-4 align-top font-semibold text-gray-900 dark:text-white">Admin &amp; Security Controls</td><td class="px-6 py-4 text-gray-600 dark:text-gray-300">Chart of Accounts setup, Payroll module, User Management, role permissions, and subscription controls.</td></tr>
                    </tbody>
                </table>
            </div>
        </section>

        <section aria-labelledby="llas-acceptance" class="rounded-2xl border border-blue-100 dark:border-blue-900 bg-blue-50 dark:bg-blue-950/40 p-6 sm:p-8">
            <h2 id="llas-acceptance" class="text-3xl font-bold text-gray-900 dark:text-white">4. Acceptance Criteria &amp; Quality Assurance</h2>
            <ul class="mt-5 space-y-4 text-gray-700 dark:text-gray-300">
                <li><strong>Tax &amp; Arithmetic Accuracy:</strong> Gross amounts, EWT deductions (for example, 5.00% on professional fees), Input/Output VAT, and net cash disbursements calculate accurately across vouchers and ledgers.</li>
                <li><strong>Chart of Accounts Mapping:</strong> Debit and credit entry lines resolve to valid account codes and titles without unmapped or “Unknown Account” placeholders.</li>
                <li><strong>Cross-Module Reconciliation:</strong> Dashboard summary metrics, Consolidated Journal-Ledger totals, and Financial Report figures reconcile consistently with approved vouchers.</li>
                <li><strong>BIR Excel Compliance:</strong> Exported .xlsx files open cleanly in Microsoft Excel with all seven sheets intact, properly formatted, and accurately populated.</li>
            </ul>
        </section>
    </div>
</main>

<script>
    const llasAccountingSlides = [
        'assets/images/llas-accounting/llas-1.png',
        'assets/images/llas-accounting/3.png',
        'assets/images/llas-accounting/4.png',
        'assets/images/llas-accounting/5.png',
        'assets/images/llas-accounting/6.png'
    ];
    let llasAccountingSlideIndex = 0;
    const llasAccountingImage = document.getElementById('llas-accounting-carousel-image');
    const llasAccountingCount = document.getElementById('llas-accounting-carousel-count');
    const llasAccountingDots = document.getElementById('llas-accounting-carousel-dots');

    function showLlasAccountingSlide(index) {
        llasAccountingSlideIndex = (index + llasAccountingSlides.length) % llasAccountingSlides.length;
        llasAccountingImage.src = llasAccountingSlides[llasAccountingSlideIndex];
        llasAccountingImage.alt = `LLAS Accounting System screenshot ${llasAccountingSlideIndex + 1} of ${llasAccountingSlides.length}`;
        llasAccountingCount.textContent = `${llasAccountingSlideIndex + 1} / ${llasAccountingSlides.length}`;

        Array.from(llasAccountingDots.children).forEach((dot, dotIndex) => {
            dot.classList.toggle('bg-blue-600', dotIndex === llasAccountingSlideIndex);
            dot.classList.toggle('bg-gray-300', dotIndex !== llasAccountingSlideIndex);
            dot.setAttribute('aria-current', dotIndex === llasAccountingSlideIndex ? 'true' : 'false');
        });
    }

    llasAccountingSlides.forEach((_, index) => {
        const dot = document.createElement('button');
        dot.type = 'button';
        dot.className = 'h-3 w-3 rounded-full transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2';
        dot.setAttribute('aria-label', `Show screenshot ${index + 1}`);
        dot.addEventListener('click', () => showLlasAccountingSlide(index));
        llasAccountingDots.appendChild(dot);
    });

    document.getElementById('llas-accounting-prev').addEventListener('click', () => showLlasAccountingSlide(llasAccountingSlideIndex - 1));
    document.getElementById('llas-accounting-next').addEventListener('click', () => showLlasAccountingSlide(llasAccountingSlideIndex + 1));
    showLlasAccountingSlide(0);
</script>

<?php include 'components/layouts/footer.php'; ?>
