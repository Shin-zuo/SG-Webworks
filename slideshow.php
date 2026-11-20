<?php include 'components/layouts/header.php'; ?>

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    .slideshow-container {
        position: relative;
        width: 100%;
        height: 100vh;
        background: #000;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .slides-wrapper {
        position: relative;
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .slide {
        display: none;
        position: absolute;
        width: 100%;
        height: 100%;
        top: 0;
        left: 0;
        animation: fadeInOut 0.5s ease-in-out;
    }

    .slide.active {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .slide img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
    }

    @keyframes fadeInOut {
        0% { opacity: 0; }
        100% { opacity: 1; }
    }

    .slide-info {
        position: absolute;
        bottom: 40px;
        left: 50%;
        transform: translateX(-50%);
        text-align: center;
        color: white;
        z-index: 100;
        background: rgba(0, 0, 0, 0.6);
        padding: 20px 40px;
        border-radius: 10px;
        backdrop-filter: blur(10px);
    }

    .slide-info h3 {
        font-size: 24px;
        margin-bottom: 10px;
    }

    .slide-counter {
        font-size: 16px;
        opacity: 0.8;
    }

    .prev, .next {
        cursor: pointer;
        position: absolute;
        top: 50%;
        width: auto;
        margin-top: -22px;
        padding: 16px;
        color: white;
        background-color: rgba(0, 0, 0, 0.5);
        font-weight: bold;
        font-size: 18px;
        transition: 0.6s ease;
        border-radius: 3px;
        user-select: none;
        z-index: 50;
        border: 2px solid rgba(255, 255, 255, 0.3);
    }

    .prev:hover, .next:hover {
        background-color: rgba(0, 0, 0, 0.8);
        border: 2px solid white;
    }

    .prev {
        left: 20px;
    }

    .next {
        right: 20px;
    }

    .dots-container {
        position: absolute;
        bottom: 200px;
        left: 50%;
        transform: translateX(-50%);
        display: flex;
        gap: 15px;
        z-index: 50;
    }

    .dot {
        cursor: pointer;
        height: 12px;
        width: 12px;
        margin: 0 5px;
        background-color: rgba(255, 255, 255, 0.5);
        border-radius: 50%;
        display: inline-block;
        transition: background-color 0.6s ease;
        border: 2px solid rgba(255, 255, 255, 0.3);
    }

    .dot.active {
        background-color: #2a5298;
        border: 2px solid white;
    }

    .dot:hover {
        background-color: rgba(255, 255, 255, 0.8);
    }

    .controls {
        position: absolute;
        top: 20px;
        right: 20px;
        z-index: 50;
        display: flex;
        gap: 10px;
    }

    .btn-control {
        padding: 10px 20px;
        background-color: rgba(0, 0, 0, 0.6);
        color: white;
        border: 2px solid rgba(255, 255, 255, 0.3);
        border-radius: 5px;
        cursor: pointer;
        font-size: 14px;
        font-weight: bold;
        transition: 0.3s ease;
        backdrop-filter: blur(10px);
    }

    .btn-control:hover {
        background-color: rgba(0, 0, 0, 0.8);
        border: 2px solid white;
    }

    .btn-control.active {
        background-color: #2a5298;
        border: 2px solid #2a5298;
    }

    .title-banner {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        background: linear-gradient(to bottom, rgba(0, 0, 0, 0.7), transparent);
        color: white;
        padding: 40px;
        text-align: center;
        z-index: 50;
    }

    .title-banner h1 {
        font-size: 48px;
        margin-bottom: 10px;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
    }

    .title-banner p {
        font-size: 18px;
        opacity: 0.9;
    }

    @media (max-width: 768px) {
        .prev, .next {
            padding: 12px;
            font-size: 16px;
        }

        .prev { left: 10px; }
        .next { right: 10px; }

        .title-banner h1 {
            font-size: 32px;
        }

        .title-banner p {
            font-size: 14px;
        }

        .slide-info {
            bottom: 100px;
            padding: 15px 25px;
        }

        .slide-info h3 {
            font-size: 18px;
        }

        .dots-container {
            bottom: 150px;
        }
    }
</style>

<div class="slideshow-container">
    <div class="title-banner">
        <h1>College Tutor Platform</h1>
        <p>AI-Assisted Online Study Platform for College Students</p>
    </div>

    <div class="slides-wrapper">
        <div class="slide active">
            <img src="assets/images/college-tutor/Screenshot (14).png" alt="College Tutor Slide 1">
        </div>
        <div class="slide">
            <img src="assets/images/college-tutor/Screenshot (15).png" alt="College Tutor Slide 2">
        </div>
        <div class="slide">
            <img src="assets/images/college-tutor/Screenshot (16).png" alt="College Tutor Slide 3">
        </div>
        <div class="slide">
            <img src="assets/images/college-tutor/Screenshot (17).png" alt="College Tutor Slide 4">
        </div>
        <div class="slide">
            <img src="assets/images/college-tutor/Screenshot (18).png" alt="College Tutor Slide 5">
        </div>
        <div class="slide">
            <img src="assets/images/college-tutor/Screenshot (19).png" alt="College Tutor Slide 6">
        </div>
    </div>

    <a class="prev" onclick="changeSlide(-1)">&#10094;</a>
    <a class="next" onclick="changeSlide(1)">&#10095;</a>

    <div class="dots-container">
        <span class="dot active" onclick="currentSlide(1)"></span>
        <span class="dot" onclick="currentSlide(2)"></span>
        <span class="dot" onclick="currentSlide(3)"></span>
        <span class="dot" onclick="currentSlide(4)"></span>
        <span class="dot" onclick="currentSlide(5)"></span>
        <span class="dot" onclick="currentSlide(6)"></span>
    </div>

    <div class="controls">
        <button class="btn-control active" id="playBtn" onclick="toggleAutoPlay()">
            <span id="playText">⏸ Pause</span>
        </button>
        <a href="project.php" class="btn-control">← Back to Projects</a>
    </div>

    <div class="slide-info">
        <h3 id="slideTitle">College Tutor</h3>
        <p class="slide-counter"><span id="slideNumber">1</span> / 6</p>
    </div>
</div>

<script>
    let currentSlideIndex = 1;
    let autoPlayInterval = null;
    let isAutoPlaying = true;

    function changeSlide(n) {
        showSlide(currentSlideIndex += n);
        resetAutoPlay();
    }

    function currentSlide(n) {
        showSlide(currentSlideIndex = n);
        resetAutoPlay();
    }

    function showSlide(n) {
        let slides = document.getElementsByClassName('slide');
        let dots = document.getElementsByClassName('dot');

        if (n > slides.length) {
            currentSlideIndex = 1;
        }
        if (n < 1) {
            currentSlideIndex = slides.length;
        }

        for (let i = 0; i < slides.length; i++) {
            slides[i].classList.remove('active');
        }
        for (let i = 0; i < dots.length; i++) {
            dots[i].classList.remove('active');
        }

        slides[currentSlideIndex - 1].classList.add('active');
        dots[currentSlideIndex - 1].classList.add('active');
        document.getElementById('slideNumber').textContent = currentSlideIndex;
    }

    function autoPlaySlides() {
        currentSlideIndex++;
        showSlide(currentSlideIndex);
    }

    function toggleAutoPlay() {
        const playBtn = document.getElementById('playBtn');
        const playText = document.getElementById('playText');

        if (isAutoPlaying) {
            clearInterval(autoPlayInterval);
            playText.textContent = '▶ Play';
            playBtn.classList.remove('active');
            isAutoPlaying = false;
        } else {
            autoPlayInterval = setInterval(autoPlaySlides, 4000);
            playText.textContent = '⏸ Pause';
            playBtn.classList.add('active');
            isAutoPlaying = true;
        }
    }

    function resetAutoPlay() {
        if (isAutoPlaying) {
            clearInterval(autoPlayInterval);
            autoPlayInterval = setInterval(autoPlaySlides, 4000);
        }
    }

    // Start auto-play on page load
    autoPlayInterval = setInterval(autoPlaySlides, 4000);

    // Keyboard navigation
    document.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowLeft') changeSlide(-1);
        if (e.key === 'ArrowRight') changeSlide(1);
        if (e.key === ' ') {
            e.preventDefault();
            toggleAutoPlay();
        }
    });
</script>

<?php include 'components/layouts/footer.php'; ?>
