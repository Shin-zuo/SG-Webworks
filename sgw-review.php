<?php
$pageTitle = 'SGW Review Online Exam Preparation | SG Webworks';
$pageDescription = 'Explore SGW Review, an online study platform for Philippine board, civil service, and entrance exams with review modules and mock tests.';
include 'components/layouts/header.php';
?>

<main class="flex-grow pt-32 pb-16 bg-gray-50 dark:bg-gray-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-10">
            <a href="project.php#sgw-review" class="inline-flex items-center text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300 font-semibold">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Back to Projects
            </a>
            <h1 class="mt-6 text-4xl md:text-5xl font-extrabold text-gray-900 dark:text-white">SGW Review</h1>
            <a href="https://review.sgws.tech/" target="_blank" rel="noopener noreferrer" class="inline-flex mt-5 font-semibold text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300">Visit SGW Review <span aria-hidden="true" class="ml-2">↗</span></a>
        </div>

        <section aria-label="SGW Review screenshots" class="mb-16">
            <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-6">SGW Review Screenshots</h2>
            <div class="relative overflow-hidden rounded-2xl border border-gray-200 dark:border-gray-700 bg-gray-900 shadow-2xl">
                <img id="sgw-review-carousel-image" src="assets/images/sgw-review/img-1.png" alt="SGW Review screenshot 1 of 5" class="w-full h-64 sm:h-96 lg:h-[34rem] object-contain">
                <button type="button" id="sgw-review-prev" aria-label="Previous screenshot" class="absolute left-4 top-1/2 -translate-y-1/2 rounded-full bg-black/60 p-3 text-white hover:bg-black/80 focus:outline-none focus:ring-2 focus:ring-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                </button>
                <button type="button" id="sgw-review-next" aria-label="Next screenshot" class="absolute right-4 top-1/2 -translate-y-1/2 rounded-full bg-black/60 p-3 text-white hover:bg-black/80 focus:outline-none focus:ring-2 focus:ring-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </button>
                <div class="absolute bottom-4 left-1/2 -translate-x-1/2 rounded-full bg-black/60 px-4 py-2 text-sm text-white">
                    <span id="sgw-review-carousel-count" aria-live="polite">1 / 5</span>
                </div>
            </div>
            <div id="sgw-review-carousel-dots" class="mt-5 flex flex-wrap justify-center gap-3" aria-label="Choose a screenshot"></div>
        </section>

        <section class="mb-16">
            <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-8">Step-by-Step Guide to Using SGW Review</h2>
            <div class="grid gap-8 lg:grid-cols-2">
                <article class="rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-6 shadow-lg">
                    <span class="text-sm font-bold uppercase tracking-wide text-blue-600 dark:text-blue-400">Step 1</span>
                    <h3 class="mt-2 text-xl font-bold text-gray-900 dark:text-white">Create an Account & Start Your 30-Day Free Trial</h3>
                    <p class="mt-5 text-gray-600 dark:text-gray-300">Visit <a href="https://review.sgws.tech/" target="_blank" rel="noopener noreferrer" class="text-blue-600 dark:text-blue-400 hover:underline">review.sgws.tech</a> and choose Start Free, Create Account, or 30-Day Trial. No credit card is required.</p>
                    <p class="mt-4 text-gray-600 dark:text-gray-300">Use the 30-day Starter Pass on your phone, tablet, or computer to access Module 1 lessons, foundational review guides, and a diagnostic practice quiz with answer keys.</p>
                </article>

                <article class="rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-6 shadow-lg">
                    <span class="text-sm font-bold uppercase tracking-wide text-blue-600 dark:text-blue-400">Step 2</span>
                    <h3 class="mt-2 text-xl font-bold text-gray-900 dark:text-white">Choose Your Exam Pathway & Course</h3>
                    <p class="mt-5 text-gray-600 dark:text-gray-300">Browse the 23 courses in Engineering & Architecture; Medical & Allied Health; Law, Business & Education; and Civil Service & Career. Examples include CELE, ALE, PLE, NLE, CPALE, LET, CSE, college entrance tests, and AI Pilot for BPO.</p>
                    <p class="mt-4 text-gray-600 dark:text-gray-300">Review the PRC Table of Specifications (TOS)-aligned syllabus for your target exam.</p>
                </article>

                <article class="rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-6 shadow-lg">
                    <span class="text-sm font-bold uppercase tracking-wide text-blue-600 dark:text-blue-400">Step 3</span>
                    <h3 class="mt-2 text-xl font-bold text-gray-900 dark:text-white">Study TOS-Aligned Modules & Refresher Guides</h3>
                    <p class="mt-5 text-gray-600 dark:text-gray-300">Work through structured 2,000–5,000-word refresher guides and handouts at your own pace, 24/7.</p>
                    <p class="mt-4 text-gray-600 dark:text-gray-300">For access beyond Module 1 and the diagnostic exam, upgrade to the one-year course pass: ₱500 for LET or ₱1,000 for other courses. It unlocks all modules for 365 days, even if PRC exam dates shift.</p>
                </article>

                <article class="rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-6 shadow-lg">
                    <span class="text-sm font-bold uppercase tracking-wide text-blue-600 dark:text-blue-400">Step 4</span>
                    <h3 class="mt-2 text-xl font-bold text-gray-900 dark:text-white">Drill with Interactive Quizzes & Distractor Rationales</h3>
                    <p class="mt-5 text-gray-600 dark:text-gray-300">Take topic-level multiple-choice quizzes to reinforce active recall. After answering, read the instant distractor rationales to understand why the correct choice is right and why the other options are traps or misconceptions.</p>
                </article>

                <article class="rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-6 shadow-lg lg:col-span-2">
                    <span class="text-sm font-bold uppercase tracking-wide text-blue-600 dark:text-blue-400">Step 5</span>
                    <h3 class="mt-2 text-xl font-bold text-gray-900 dark:text-white">Simulate Exam Conditions & Retake Until Mastery</h3>
                    <p class="mt-5 text-gray-600 dark:text-gray-300">Take 100–150-item timed mock board exams with countdown timers and automated GWA scoring benchmarked against the 70–75% PRC passing standard. Use unlimited retakes to revisit weak areas during your 365-day access period; your highest score is retained to track improvement.</p>
                </article>
            </div>
        </section>

        <section class="rounded-2xl border border-blue-100 dark:border-blue-900 bg-blue-50 dark:bg-blue-950/40 p-6 sm:p-8">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Practical Tips</h2>
            <ul class="mt-5 space-y-3 text-gray-700 dark:text-gray-300">
                <li><strong>Start with the diagnostic quiz:</strong> Identify which TOS subject weights need the most study time.</li>
                <li><strong>Review wrong answers carefully:</strong> Read the distractor explanations; understanding why incorrect choices fail can help improve your score.</li>
                <li><strong>Use each device for the right task:</strong> Use mobile for quick refresher reading and topic quizzes, and a quiet desktop or laptop session for full 100–150-item mock exams.</li>
            </ul>
            <p class="mt-6 text-gray-700 dark:text-gray-300">Preparing for a specific board or entrance exam? We can outline a sample weekly study routine using its modules and mock tests.</p>
            <a href="contact.php" class="inline-flex mt-5 items-center rounded-lg bg-blue-600 px-5 py-3 font-semibold text-white hover:bg-blue-700 transition-colors">Request a Study Routine</a>
        </section>
    </div>
</main>

<script>
    const sgwReviewSlides = [
        'assets/images/sgw-review/img-1.png',
        'assets/images/sgw-review/img-2.png',
        'assets/images/sgw-review/img-3.png',
        'assets/images/sgw-review/img-4.png',
        'assets/images/sgw-review/img-5.png'
    ];
    let sgwReviewSlideIndex = 0;
    const sgwReviewImage = document.getElementById('sgw-review-carousel-image');
    const sgwReviewCount = document.getElementById('sgw-review-carousel-count');
    const sgwReviewDots = document.getElementById('sgw-review-carousel-dots');

    function showSgwReviewSlide(index) {
        sgwReviewSlideIndex = (index + sgwReviewSlides.length) % sgwReviewSlides.length;
        sgwReviewImage.src = sgwReviewSlides[sgwReviewSlideIndex];
        sgwReviewImage.alt = `SGW Review screenshot ${sgwReviewSlideIndex + 1} of ${sgwReviewSlides.length}`;
        sgwReviewCount.textContent = `${sgwReviewSlideIndex + 1} / ${sgwReviewSlides.length}`;

        Array.from(sgwReviewDots.children).forEach((dot, dotIndex) => {
            dot.classList.toggle('bg-blue-600', dotIndex === sgwReviewSlideIndex);
            dot.classList.toggle('bg-gray-300', dotIndex !== sgwReviewSlideIndex);
            dot.setAttribute('aria-current', dotIndex === sgwReviewSlideIndex ? 'true' : 'false');
        });
    }

    sgwReviewSlides.forEach((_, index) => {
        const dot = document.createElement('button');
        dot.type = 'button';
        dot.className = 'h-3 w-3 rounded-full transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2';
        dot.setAttribute('aria-label', `Show screenshot ${index + 1}`);
        dot.addEventListener('click', () => showSgwReviewSlide(index));
        sgwReviewDots.appendChild(dot);
    });

    document.getElementById('sgw-review-prev').addEventListener('click', () => showSgwReviewSlide(sgwReviewSlideIndex - 1));
    document.getElementById('sgw-review-next').addEventListener('click', () => showSgwReviewSlide(sgwReviewSlideIndex + 1));
    showSgwReviewSlide(0);
</script>

<?php include 'components/layouts/footer.php'; ?>
