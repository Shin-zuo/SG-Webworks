<?php
$pageTitle = 'BrokerSpace Real Estate Broker Network | SG Webworks';
$pageDescription = 'Explore BrokerSpace, a platform for verified real estate brokers to share property listings, find co-broking partners, and coordinate deals.';
include 'components/layouts/header.php';
?>

<main class="flex-grow pt-32 pb-16 bg-gray-50 dark:bg-gray-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-10">
            <a href="project.php#broker-space" class="inline-flex items-center text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300 font-semibold">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Back to Projects
            </a>
            <h1 class="mt-6 text-4xl md:text-5xl font-extrabold text-gray-900 dark:text-white">BrokerSpace</h1>
            <p class="mt-4 max-w-4xl text-lg text-gray-600 dark:text-gray-300">Using BrokerSpace centers on joining the verified broker network, posting and browsing listings, and coordinating deals through direct chat. Start with the 30-Day Free Trial; the paid plans (₱499/month and ₱4,999/year) are currently marked Coming Soon.</p>
            <a href="https://brokerspace.sgws.tech" target="_blank" rel="noopener noreferrer" class="inline-flex mt-5 font-semibold text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300">Visit BrokerSpace <span aria-hidden="true" class="ml-2">↗</span></a>
        </div>

        <section aria-label="BrokerSpace screenshots" class="mb-16">
            <div class="relative overflow-hidden rounded-2xl border border-gray-200 dark:border-gray-700 bg-gray-900 shadow-2xl">
                <img id="broker-space-carousel-image" src="assets/images/broker-space/Screenshot%20(14).png" alt="BrokerSpace screenshot 1 of 6" class="w-full h-64 sm:h-96 lg:h-[34rem] object-contain">
                <button type="button" id="broker-space-prev" aria-label="Previous screenshot" class="absolute left-4 top-1/2 -translate-y-1/2 rounded-full bg-black/60 p-3 text-white hover:bg-black/80 focus:outline-none focus:ring-2 focus:ring-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                </button>
                <button type="button" id="broker-space-next" aria-label="Next screenshot" class="absolute right-4 top-1/2 -translate-y-1/2 rounded-full bg-black/60 p-3 text-white hover:bg-black/80 focus:outline-none focus:ring-2 focus:ring-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </button>
                <div class="absolute bottom-4 left-1/2 -translate-x-1/2 rounded-full bg-black/60 px-4 py-2 text-sm text-white">
                    <span id="broker-space-carousel-count" aria-live="polite">1 / 6</span>
                </div>
            </div>
            <div id="broker-space-carousel-dots" class="mt-5 flex flex-wrap justify-center gap-3" aria-label="Choose a screenshot"></div>
        </section>

        <section class="mb-16">
            <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-8">Step-by-Step Guide to Using BrokerSpace</h2>
            <div class="grid gap-8 lg:grid-cols-2">
                <article class="rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-6 shadow-lg">
                    <span class="text-sm font-bold uppercase tracking-wide text-blue-600 dark:text-blue-400">Step 1</span>
                    <h3 class="mt-2 text-xl font-bold text-gray-900 dark:text-white">Start Your Trial or Sign In</h3>
                    <ul class="mt-5 space-y-4 text-gray-600 dark:text-gray-300">
                        <li>Visit <a href="https://brokerspace.sgws.tech" target="_blank" rel="noopener noreferrer" class="text-blue-600 dark:text-blue-400 hover:underline">brokerspace.sgws.tech</a> and choose <strong class="text-gray-900 dark:text-white">Start Free Trial</strong> or <strong class="text-gray-900 dark:text-white">Start Free 30-Day Trial</strong>.</li>
                        <li>The free trial signup links to <a href="https://brokerspace.sgws.tech/signup?plan=free_trial" target="_blank" rel="noopener noreferrer" class="text-blue-600 dark:text-blue-400 hover:underline">/signup?plan=free_trial</a> and provides a ₱0, 30-day complimentary tier without upfront payment or a credit card.</li>
                        <li>Already have an account? Use <a href="https://brokerspace.sgws.tech/login" target="_blank" rel="noopener noreferrer" class="text-blue-600 dark:text-blue-400 hover:underline">Log in / Sign in</a>.</li>
                    </ul>
                </article>

                <article class="rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-6 shadow-lg">
                    <span class="text-sm font-bold uppercase tracking-wide text-blue-600 dark:text-blue-400">Step 2</span>
                    <h3 class="mt-2 text-xl font-bold text-gray-900 dark:text-white">Complete Broker Verification & Profile Setup</h3>
                    <p class="mt-5 text-gray-600 dark:text-gray-300">Complete broker or credential verification and set up your profile so other members can identify you as a licensed, legitimate real estate broker. The platform is designed for verified professionals.</p>
                </article>

                <article class="rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-6 shadow-lg">
                    <span class="text-sm font-bold uppercase tracking-wide text-blue-600 dark:text-blue-400">Step 3</span>
                    <h3 class="mt-2 text-xl font-bold text-gray-900 dark:text-white">Post & Browse Property Listings</h3>
                    <ul class="mt-5 space-y-4 text-gray-600 dark:text-gray-300">
                        <li>During the 30-Day Free Trial, publish up to <strong class="text-gray-900 dark:text-white">5 active property listings</strong> and explore listings shared across the private broker network.</li>
                        <li>Keep track of the five-listing cap. Unlimited off-market and public listings are listed under the upcoming Monthly and Annual tiers.</li>
                    </ul>
                </article>

                <article class="rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-6 shadow-lg">
                    <span class="text-sm font-bold uppercase tracking-wide text-blue-600 dark:text-blue-400">Step 4</span>
                    <h3 class="mt-2 text-xl font-bold text-gray-900 dark:text-white">Find Co-Broking Partners & Negotiate</h3>
                    <ul class="mt-5 space-y-4 text-gray-600 dark:text-gray-300">
                        <li>Search for and connect with verified brokers for co-broking opportunities.</li>
                        <li>Use Real-Time Direct Chat to ask property questions, align on co-broking terms, and negotiate deals in one place.</li>
                    </ul>
                </article>

                <article class="rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-6 shadow-lg lg:col-span-2">
                    <span class="text-sm font-bold uppercase tracking-wide text-blue-600 dark:text-blue-400">Step 5</span>
                    <h3 class="mt-2 text-xl font-bold text-gray-900 dark:text-white">Track Engagement & Plan Your Tier</h3>
                    <p class="mt-5 text-gray-600 dark:text-gray-300">Use Personal Analytics to see how brokers interact with your listings and which properties attract attention. Before your 30-day trial ends, check the Pricing section to see whether Monthly Flexible (₱499/month) or Annual Membership (₱4,999/year) has moved from Coming Soon to active billing.</p>
                </article>
            </div>
        </section>

        <section class="rounded-2xl border border-blue-100 dark:border-blue-900 bg-blue-50 dark:bg-blue-950/40 p-6 sm:p-8">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Practical Tips</h2>
            <ul class="mt-5 space-y-3 text-gray-700 dark:text-gray-300">
                <li><strong>Curate your five trial slots:</strong> Prioritize high-potential or well-documented properties, and rotate out inactive listings if needed.</li>
                <li><strong>Verify deal details offline and officially:</strong> Use in-app chat for coordination and negotiation, while maintaining brokerage documents, authority-to-sell/co-broke agreements, and regulatory/licensing compliance.</li>
            </ul>
            <p class="mt-6 text-gray-700 dark:text-gray-300">Want to focus on a specific part of the workflow, such as co-broking etiquette, trial limits, or features to look for when paid plans launch?</p>
            <a href="contact.php" class="inline-flex mt-5 items-center rounded-lg bg-blue-600 px-5 py-3 font-semibold text-white hover:bg-blue-700 transition-colors">Request a Walkthrough</a>
        </section>
    </div>
</main>

<script>
    const brokerSpaceSlides = [
        'assets/images/broker-space/Screenshot%20(14).png',
        'assets/images/broker-space/Screenshot%20(15).png',
        'assets/images/broker-space/Screenshot%20(16).png',
        'assets/images/broker-space/Screenshot%20(17).png',
        'assets/images/broker-space/Screenshot%20(18).png',
        'assets/images/broker-space/Screenshot%20(19).png'
    ];
    let brokerSpaceSlideIndex = 0;
    const brokerSpaceImage = document.getElementById('broker-space-carousel-image');
    const brokerSpaceCount = document.getElementById('broker-space-carousel-count');
    const brokerSpaceDots = document.getElementById('broker-space-carousel-dots');

    function showBrokerSpaceSlide(index) {
        brokerSpaceSlideIndex = (index + brokerSpaceSlides.length) % brokerSpaceSlides.length;
        brokerSpaceImage.src = brokerSpaceSlides[brokerSpaceSlideIndex];
        brokerSpaceImage.alt = `BrokerSpace screenshot ${brokerSpaceSlideIndex + 1} of ${brokerSpaceSlides.length}`;
        brokerSpaceCount.textContent = `${brokerSpaceSlideIndex + 1} / ${brokerSpaceSlides.length}`;

        Array.from(brokerSpaceDots.children).forEach((dot, dotIndex) => {
            dot.classList.toggle('bg-blue-600', dotIndex === brokerSpaceSlideIndex);
            dot.classList.toggle('bg-gray-300', dotIndex !== brokerSpaceSlideIndex);
            dot.setAttribute('aria-current', dotIndex === brokerSpaceSlideIndex ? 'true' : 'false');
        });
    }

    brokerSpaceSlides.forEach((_, index) => {
        const dot = document.createElement('button');
        dot.type = 'button';
        dot.className = 'h-3 w-3 rounded-full transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2';
        dot.setAttribute('aria-label', `Show screenshot ${index + 1}`);
        dot.addEventListener('click', () => showBrokerSpaceSlide(index));
        brokerSpaceDots.appendChild(dot);
    });

    document.getElementById('broker-space-prev').addEventListener('click', () => showBrokerSpaceSlide(brokerSpaceSlideIndex - 1));
    document.getElementById('broker-space-next').addEventListener('click', () => showBrokerSpaceSlide(brokerSpaceSlideIndex + 1));
    showBrokerSpaceSlide(0);
</script>

<?php include 'components/layouts/footer.php'; ?>
