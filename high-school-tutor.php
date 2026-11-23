<?php
$pageTitle = 'High School Tutor AI Learning Platform | SG Webworks';
$pageDescription = 'Explore High School Tutor, an AI-powered study and exam preparation platform for Philippine students in Grades 7 to 12.';
include 'components/layouts/header.php';
?>

<main class="flex-grow pt-32 pb-16 bg-gray-50 dark:bg-gray-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-10">
            <a href="project.php" class="inline-flex items-center text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300 font-semibold">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Back to Projects
            </a>
            <h1 class="mt-6 text-4xl md:text-5xl font-extrabold text-gray-900 dark:text-white">High School Tutor</h1>
            <a href="https://highschool-tutor.sgws.tech/" target="_blank" rel="noopener noreferrer" class="inline-flex mt-5 font-semibold text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300">Visit High School Tutor <span aria-hidden="true" class="ml-2">↗</span></a>
        </div>

        <section aria-label="High School Tutor screenshots" class="mb-16">
            <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-6">High School Tutor Screenshots</h2>
            <div class="relative overflow-hidden rounded-2xl border border-gray-200 dark:border-gray-700 bg-gray-900 shadow-2xl">
                <img id="high-school-tutor-carousel-image" src="assets/images/high-school/highschool-1.png" alt="High School Tutor screenshot 1 of 4" class="w-full h-64 sm:h-96 lg:h-[34rem] object-contain">
                <button type="button" id="high-school-tutor-prev" aria-label="Previous screenshot" class="absolute left-4 top-1/2 -translate-y-1/2 rounded-full bg-black/60 p-3 text-white hover:bg-black/80 focus:outline-none focus:ring-2 focus:ring-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                </button>
                <button type="button" id="high-school-tutor-next" aria-label="Next screenshot" class="absolute right-4 top-1/2 -translate-y-1/2 rounded-full bg-black/60 p-3 text-white hover:bg-black/80 focus:outline-none focus:ring-2 focus:ring-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </button>
                <div class="absolute bottom-4 left-1/2 -translate-x-1/2 rounded-full bg-black/60 px-4 py-2 text-sm text-white">
                    <span id="high-school-tutor-carousel-count" aria-live="polite">1 / 4</span>
                </div>
            </div>
            <div id="high-school-tutor-carousel-dots" class="mt-5 flex flex-wrap justify-center gap-3" aria-label="Choose a screenshot"></div>
        </section>

        <section aria-labelledby="high-school-tutor-overview" class="mb-16">
            <h2 id="high-school-tutor-overview" class="text-3xl font-bold text-gray-900 dark:text-white mb-6">1. Overview &amp; Objective</h2>
            <p class="text-gray-600 dark:text-gray-300">HighSchool Tutor is an AI-powered learning and exam-preparation web platform for Philippine Junior and Senior High School learners in Grades 7-12. It aligns study content and practice assessments with the DepEd K-12 / MATATAG curriculum and DepEd Order No. 015, s. 2026 grading guidelines, combining structured subject modules, interactive practice drills, Socratic AI tutoring in multiple Philippine languages and dialects, and subscription management.</p>
        </section>

        <section aria-labelledby="high-school-tutor-roles" class="mb-16">
            <h2 id="high-school-tutor-roles" class="text-3xl font-bold text-gray-900 dark:text-white mb-6">2. User Roles &amp; Access Scope</h2>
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
                            <th scope="row" class="px-6 py-4 align-top font-semibold text-gray-900 dark:text-white">Guest / Prospective Student</th>
                            <td class="px-6 py-4 text-gray-600 dark:text-gray-300">Explores public landing pages and the curriculum catalog, tries the interactive AI quiz demo, and registers for a 30-day free trial.</td>
                        </tr>
                        <tr>
                            <th scope="row" class="px-6 py-4 align-top font-semibold text-gray-900 dark:text-white">Student (Trial / Subscriber)</th>
                            <td class="px-6 py-4 text-gray-600 dark:text-gray-300">Uses the Student Dashboard to select a grade or track, study structured lesson modules, complete practice drills with Socratic AI tutoring, review DepEd Order No. 015, s. 2026 transmuted-grade analytics, track the trial countdown, and manage subscriptions.</td>
                        </tr>
                        <tr>
                            <th scope="row" class="px-6 py-4 align-top font-semibold text-gray-900 dark:text-white">Administrator</th>
                            <td class="px-6 py-4 text-gray-600 dark:text-gray-300">Uses the Admin Portal to manage curriculum subjects, lesson modules, practice drills, user accounts, subscriptions, and platform analytics.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <section aria-labelledby="high-school-tutor-modules" class="mb-16">
            <h2 id="high-school-tutor-modules" class="text-3xl font-bold text-gray-900 dark:text-white mb-6">3. Core Functional Modules &amp; Deliverables</h2>
            <div class="grid gap-6 lg:grid-cols-2">
                <article class="rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-6 shadow-lg">
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white">3.1 Public Marketing &amp; Interactive Demo Portal</h3>
                    <ul class="mt-4 space-y-3 text-gray-600 dark:text-gray-300">
                        <li><strong class="text-gray-900 dark:text-white">Landing &amp; Information:</strong> Responsive pages describe features, curriculum tracks, pricing and trial terms, a Privacy Policy aligned with RA 10173, Terms of Service, and Academic Integrity Guidelines.</li>
                        <li><strong class="text-gray-900 dark:text-white">Interactive Learning Demo:</strong> Visitors can try sample DepEd multiple-choice questions, request Socratic AI explanations, and preview DepEd Order No. 015, s. 2026 score transmutation.</li>
                        <li><strong class="text-gray-900 dark:text-white">Responsive UI:</strong> Light and dark themes with a mobile-first layout for phones, tablets, and desktops.</li>
                    </ul>
                </article>

                <article class="rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-6 shadow-lg">
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white">3.2 Curriculum Catalog &amp; Academic Track Mapping</h3>
                    <ul class="mt-4 space-y-3 text-gray-600 dark:text-gray-300">
                        <li><strong class="text-gray-900 dark:text-white">Junior High School (Grades 7-10):</strong> Four-quarter curriculum (Q1-Q4) covering English, Math, Science, Araling Panlipunan, Filipino, MAPEH, TLE, and EsP.</li>
                        <li><strong class="text-gray-900 dark:text-white">Senior High School (Grades 11-12):</strong> Two-semester curriculum covering SHS core subjects and STEM, ABM, HUMSS, GAS, and TVL tracks or strands.</li>
                        <li><strong class="text-gray-900 dark:text-white">Standardized Subjects:</strong> Structured lessons cover concepts, formulas, historical context, and DepEd competencies, paired with verified subject practice drills.</li>
                    </ul>
                </article>

                <article class="rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-6 shadow-lg">
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white">3.3 Socratic AI Tutoring &amp; Practice Drill Engine</h3>
                    <ul class="mt-4 space-y-3 text-gray-600 dark:text-gray-300">
                        <li><strong class="text-gray-900 dark:text-white">Practice Drills:</strong> Automated grading provides instant feedback and verified answer keys by subject.</li>
                        <li><strong class="text-gray-900 dark:text-white">Socratic AI Assistant:</strong> Google Gemini AI provides guided, step-by-step reasoning and “Bakit Mali Ito?” hints without immediately revealing final answers.</li>
                        <li><strong class="text-gray-900 dark:text-white">Language Support:</strong> AI hints and explanations support English, Filipino, Taglish, Cebuano, and Ilocano.</li>
                    </ul>
                </article>

                <article class="rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-6 shadow-lg">
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white">3.4 Student Dashboard &amp; DepEd Order No. 015, s. 2026 Analytics</h3>
                    <ul class="mt-4 space-y-3 text-gray-600 dark:text-gray-300">
                        <li><strong class="text-gray-900 dark:text-white">Grade Transmutation:</strong> Converts raw practice quiz scores to the DepEd Order No. 015, s. 2026 transmutation scale (60-100) for student self-assessment.</li>
                        <li><strong class="text-gray-900 dark:text-white">Mastery &amp; Diagnostics:</strong> Tracks subject completion and mastery, provides upcoming assessment reminders, and alerts students to weak-point competencies.</li>
                    </ul>
                </article>

                <article class="rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-6 shadow-lg">
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white">3.5 Authentication, Free Trial &amp; Subscription Billing</h3>
                    <ul class="mt-4 space-y-3 text-gray-600 dark:text-gray-300">
                        <li><strong class="text-gray-900 dark:text-white">Account Onboarding:</strong> Sign-up and sign-in activate a 30-day all-access free trial with no upfront payment method.</li>
                        <li><strong class="text-gray-900 dark:text-white">Trial &amp; Upgrade:</strong> The Student Dashboard shows a real-time 30-day countdown and upgrade options, including ₱299 per month through local Philippine payment gateways such as GCash and Maya.</li>
                    </ul>
                </article>

                <article class="rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-6 shadow-lg">
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white">3.6 Admin Portal</h3>
                    <ul class="mt-4 space-y-3 text-gray-600 dark:text-gray-300">
                        <li><strong class="text-gray-900 dark:text-white">Content &amp; Curriculum:</strong> Organizes subjects, lesson modules, drill questions, and DepEd competency tags.</li>
                        <li><strong class="text-gray-900 dark:text-white">User &amp; Subscription Oversight:</strong> Monitors student enrollments, trial statuses, and active subscriptions.</li>
                    </ul>
                </article>
            </div>
        </section>

        <section aria-labelledby="high-school-tutor-rules" class="mb-16">
            <h2 id="high-school-tutor-rules" class="text-3xl font-bold text-gray-900 dark:text-white mb-6">4. Key Business Rules &amp; Constraints</h2>
            <ol class="list-decimal space-y-4 pl-6 text-gray-700 dark:text-gray-300">
                <li><strong>Supplementary Educational Scope:</strong> Platform content and transmuted scores are supplementary study and self-assessment tools; they do not replace official DepEd school instruction or formal teacher grading.</li>
                <li><strong>Data Privacy Compliance:</strong> User data handling and storage must comply with the Philippine Data Privacy Act of 2012 (RA 10173).</li>
                <li><strong>Zero-Upfront Trial Access:</strong> Newly registered students receive unrestricted access to all subjects, lesson modules, and AI drills during the initial 30-day trial.</li>
            </ol>
        </section>

        <section aria-labelledby="high-school-tutor-acceptance" class="rounded-2xl border border-blue-100 dark:border-blue-900 bg-blue-50 dark:bg-blue-950/40 p-6 sm:p-8">
            <h2 id="high-school-tutor-acceptance" class="text-3xl font-bold text-gray-900 dark:text-white mb-6">5. Acceptance Criteria &amp; Completion</h2>
            <p class="text-gray-700 dark:text-gray-300">The project is considered complete when verification confirms that:</p>
            <ul class="mt-5 list-disc space-y-3 pl-6 text-gray-700 dark:text-gray-300">
                <li>Students can register, select their Junior or Senior High School grade and strand, and access the corresponding lessons and drills.</li>
                <li>Practice drills accurately grade responses, provide Socratic AI hints in supported languages and dialects, and compute DepEd Order No. 015, s. 2026 transmuted scores.</li>
                <li>The 30-day trial countdown, Student Dashboard analytics, and Admin Portal functions operate reliably on mobile and desktop browsers.</li>
            </ul>
        </section>
    </div>
</main>

<script>
    const highSchoolTutorSlides = [
        'assets/images/high-school/highschool-1.png',
        'assets/images/high-school/highschool-2.png',
        'assets/images/high-school/highschool-3.png',
        'assets/images/high-school/highschool-4.png'
    ];
    let highSchoolTutorSlideIndex = 0;
    const highSchoolTutorImage = document.getElementById('high-school-tutor-carousel-image');
    const highSchoolTutorCount = document.getElementById('high-school-tutor-carousel-count');
    const highSchoolTutorDots = document.getElementById('high-school-tutor-carousel-dots');

    function showHighSchoolTutorSlide(index) {
        highSchoolTutorSlideIndex = (index + highSchoolTutorSlides.length) % highSchoolTutorSlides.length;
        highSchoolTutorImage.src = highSchoolTutorSlides[highSchoolTutorSlideIndex];
        highSchoolTutorImage.alt = `High School Tutor screenshot ${highSchoolTutorSlideIndex + 1} of ${highSchoolTutorSlides.length}`;
        highSchoolTutorCount.textContent = `${highSchoolTutorSlideIndex + 1} / ${highSchoolTutorSlides.length}`;

        Array.from(highSchoolTutorDots.children).forEach((dot, dotIndex) => {
            dot.classList.toggle('bg-blue-600', dotIndex === highSchoolTutorSlideIndex);
            dot.classList.toggle('bg-gray-300', dotIndex !== highSchoolTutorSlideIndex);
            dot.setAttribute('aria-current', dotIndex === highSchoolTutorSlideIndex ? 'true' : 'false');
        });
    }

    highSchoolTutorSlides.forEach((_, index) => {
        const dot = document.createElement('button');
        dot.type = 'button';
        dot.className = 'h-3 w-3 rounded-full transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2';
        dot.setAttribute('aria-label', `Show screenshot ${index + 1}`);
        dot.addEventListener('click', () => showHighSchoolTutorSlide(index));
        highSchoolTutorDots.appendChild(dot);
    });

    document.getElementById('high-school-tutor-prev').addEventListener('click', () => showHighSchoolTutorSlide(highSchoolTutorSlideIndex - 1));
    document.getElementById('high-school-tutor-next').addEventListener('click', () => showHighSchoolTutorSlide(highSchoolTutorSlideIndex + 1));
    showHighSchoolTutorSlide(0);
</script>

<?php include 'components/layouts/footer.php'; ?>
