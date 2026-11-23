<?php
$pageTitle = 'EduPilot AI Lesson Planning for Teachers | SG Webworks';
$pageDescription = 'Explore EduPilot, an AI lesson planning and quiz platform for Philippine high school teachers, aligned with DepEd curricula.';
include 'components/layouts/header.php';
?>

<main class="flex-grow pt-32 pb-16 bg-gray-50 dark:bg-gray-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-10">
            <a href="project.php#edu-pilot" class="inline-flex items-center text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300 font-semibold">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Back to Projects
            </a>
            <h1 class="mt-6 text-4xl md:text-5xl font-extrabold text-gray-900 dark:text-white">EduPilot</h1>
            <p class="mt-4 max-w-4xl text-lg text-gray-600 dark:text-gray-300">An AI-powered lesson planning, quiz generation, and classroom presentation platform for Junior High School (Grades 7–10) and Senior High School (Grades 11–12) educators in the Philippines, aligned with the DepEd MATATAG and K-12 curricula.</p>
            <a href="https://edupilot.sgws.tech/" target="_blank" rel="noopener noreferrer" class="inline-flex mt-5 font-semibold text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300">Visit EduPilot <span aria-hidden="true" class="ml-2">↗</span></a>
        </div>

        <section aria-label="EduPilot screenshots" class="mb-16">
            <div class="relative overflow-hidden rounded-2xl border border-gray-200 dark:border-gray-700 bg-gray-900 shadow-2xl">
                <img id="edu-pilot-carousel-image" src="assets/images/edu-pilot/edupilot-1.png" alt="EduPilot screenshot 1 of 5" class="w-full h-64 sm:h-96 lg:h-[34rem] object-contain">
                <button type="button" id="edu-pilot-prev" aria-label="Previous screenshot" class="absolute left-4 top-1/2 -translate-y-1/2 rounded-full bg-black/60 p-3 text-white hover:bg-black/80 focus:outline-none focus:ring-2 focus:ring-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                </button>
                <button type="button" id="edu-pilot-next" aria-label="Next screenshot" class="absolute right-4 top-1/2 -translate-y-1/2 rounded-full bg-black/60 p-3 text-white hover:bg-black/80 focus:outline-none focus:ring-2 focus:ring-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </button>
                <div class="absolute bottom-4 left-1/2 -translate-x-1/2 rounded-full bg-black/60 px-4 py-2 text-sm text-white">
                    <span id="edu-pilot-carousel-count" aria-live="polite">1 / 5</span>
                </div>
            </div>
            <div id="edu-pilot-carousel-dots" class="mt-5 flex flex-wrap justify-center gap-3" aria-label="Choose a screenshot"></div>
        </section>

        <section class="mb-16">
            <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-8">Step-by-Step Workflow</h2>
            <div class="grid gap-8 lg:grid-cols-3">
                <article class="rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-6 shadow-lg">
                    <span class="text-sm font-bold uppercase tracking-wide text-blue-600 dark:text-blue-400">Step 1</span>
                    <h3 class="mt-2 text-xl font-bold text-gray-900 dark:text-white">Pick Your Curriculum or Upload Materials</h3>
                    <ul class="mt-5 space-y-4 text-gray-600 dark:text-gray-300">
                        <li><strong class="text-gray-900 dark:text-white">MATATAG Smart Cascade:</strong> Select Grade Level (Grades 7–12 / JHS & SHS), Subject or Learning Area, Unit Module, and DepEd Learning Competency, including MATATAG competency codes.</li>
                        <li><strong class="text-gray-900 dark:text-white">Upload Existing Documents:</strong> Pro and higher tiers can ingest existing Word (.docx) or PDF lesson modules and guides.</li>
                    </ul>
                </article>

                <article class="rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-6 shadow-lg">
                    <span class="text-sm font-bold uppercase tracking-wide text-blue-600 dark:text-blue-400">Step 2</span>
                    <h3 class="mt-2 text-xl font-bold text-gray-900 dark:text-white">Generate DLLs, Lesson Plans, or Quiz Decks</h3>
                    <ul class="mt-5 space-y-4 text-gray-600 dark:text-gray-300">
                        <li><strong class="text-gray-900 dark:text-white">Daily Lesson Logs & Lesson Plans:</strong> Choose 4A’s or ILAW and a single-day or five-day weekly DLL. Generate standards, Bloom’s Taxonomy objectives, instructional flow, and school/division header details.</li>
                        <li><strong class="text-gray-900 dark:text-white">Dual-Card Quiz Studio:</strong> Create 5, 10, 15, or 20-question quizzes, depending on tier, using multiple-choice, true/false, or identification formats. Each question has an answer and rationale card explaining the correct answer and why distractors are wrong.</li>
                        <li><strong class="text-gray-900 dark:text-white">Review & Refine:</strong> Adjust or regenerate sections in the curation workspace to fit learners’ wording, local context, and difficulty needs.</li>
                    </ul>
                </article>

                <article class="rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-6 shadow-lg">
                    <span class="text-sm font-bold uppercase tracking-wide text-blue-600 dark:text-blue-400">Step 3</span>
                    <h3 class="mt-2 text-xl font-bold text-gray-900 dark:text-white">Present Live in Class or Export Files</h3>
                    <ul class="mt-5 space-y-4 text-gray-600 dark:text-gray-300">
                        <li><strong class="text-gray-900 dark:text-white">In-Browser Classroom Cockpit:</strong> Present on a classroom TV or projector with an adjustable 10–120 second countdown timer and teacher-controlled answer/rationale reveals.</li>
                        <li><strong class="text-gray-900 dark:text-white">Editable & Printable Exports:</strong> Download editable 16:9 PowerPoint (.pptx) decks for PowerPoint, Google Slides, or Canva, or print-ready PDF handouts and worksheets. Free-tier exports include watermarks and lower monthly generation limits than Pro.</li>
                    </ul>
                </article>
            </div>
        </section>

        <section class="rounded-2xl border border-blue-100 dark:border-blue-900 bg-blue-50 dark:bg-blue-950/40 p-6 sm:p-8">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Practical Tips</h2>
            <ul class="mt-5 space-y-3 text-gray-700 dark:text-gray-300">
                <li><strong>Use a desktop or laptop:</strong> The curation workspace is best suited to larger screens when reviewing multi-part DLLs and paired quiz slides.</li>
                <li><strong>Verify DepEd and school specifics:</strong> Double-check competency codes, local examples, school/division signatories, and formatting rules before submitting DLLs or administering assessments.</li>
                <li><strong>Mind Free-tier caps:</strong> Save monthly quiz and lesson-plan generations for complete workflow tests before upgrading or starting a trial.</li>
            </ul>
            <p class="mt-6 text-gray-700 dark:text-gray-300">Want a walkthrough of a specific feature? Ask us about 4A’s vs. ILAW Daily Lesson Logs, the Dual-Card Quiz Studio, or the In-Browser Classroom Cockpit.</p>
            <a href="contact.php" class="inline-flex mt-5 items-center rounded-lg bg-blue-600 px-5 py-3 font-semibold text-white hover:bg-blue-700 transition-colors">Request a Walkthrough</a>
        </section>
    </div>
</main>

<script>
    const eduPilotSlides = [
        'assets/images/edu-pilot/edupilot-1.png',
        'assets/images/edu-pilot/edupilot-2.png',
        'assets/images/edu-pilot/edupilot-3.png',
        'assets/images/edu-pilot/edupilot-4.png',
        'assets/images/edu-pilot/edupilot-5.png'
    ];
    let eduPilotSlideIndex = 0;
    const eduPilotImage = document.getElementById('edu-pilot-carousel-image');
    const eduPilotCount = document.getElementById('edu-pilot-carousel-count');
    const eduPilotDots = document.getElementById('edu-pilot-carousel-dots');

    function showEduPilotSlide(index) {
        eduPilotSlideIndex = (index + eduPilotSlides.length) % eduPilotSlides.length;
        eduPilotImage.src = eduPilotSlides[eduPilotSlideIndex];
        eduPilotImage.alt = `EduPilot screenshot ${eduPilotSlideIndex + 1} of ${eduPilotSlides.length}`;
        eduPilotCount.textContent = `${eduPilotSlideIndex + 1} / ${eduPilotSlides.length}`;

        Array.from(eduPilotDots.children).forEach((dot, dotIndex) => {
            dot.classList.toggle('bg-blue-600', dotIndex === eduPilotSlideIndex);
            dot.classList.toggle('bg-gray-300', dotIndex !== eduPilotSlideIndex);
            dot.setAttribute('aria-current', dotIndex === eduPilotSlideIndex ? 'true' : 'false');
        });
    }

    eduPilotSlides.forEach((_, index) => {
        const dot = document.createElement('button');
        dot.type = 'button';
        dot.className = 'h-3 w-3 rounded-full transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2';
        dot.setAttribute('aria-label', `Show screenshot ${index + 1}`);
        dot.addEventListener('click', () => showEduPilotSlide(index));
        eduPilotDots.appendChild(dot);
    });

    document.getElementById('edu-pilot-prev').addEventListener('click', () => showEduPilotSlide(eduPilotSlideIndex - 1));
    document.getElementById('edu-pilot-next').addEventListener('click', () => showEduPilotSlide(eduPilotSlideIndex + 1));
    showEduPilotSlide(0);
</script>

<?php include 'components/layouts/footer.php'; ?>
