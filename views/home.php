<head>
    <title><?= htmlspecialchars($data['title'] ?? 'Home - AIPCA St. Dominic Church') ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Montserrat', sans-serif;
            overflow-x: hidden;
        }
        .hero-slide {
            opacity: 0;
            transition: opacity 1s ease-in-out;
            background-size: contain;
            background-position: center;
        }
        .hero-slide.active {
            opacity: 1;
            z-index: 1;
        }
    </style>
</head>

<?php
// Default church stats if not passed
if (empty($stats)) {
    $stats = [
        (object) ['label' => 'Active Members', 'value' => 1200],
        (object) ['label' => 'Choir Groups', 'value' => 4],
        (object) ['label' => 'Sunday School Kids', 'value' => 300],
        (object) ['label' => 'Years of Ministry', 'value' => 25],
    ];
}
?>

<!-- Hero Section -->
<section class="relative w-full min-h-[38vh] sm:min-h-[83vh] overflow-hidden bg-gray-100">
    <div class="absolute inset-0 w-full h-full" id="hero-carousel">
        <div class="hero-slide active absolute inset-0"
            style="background-image: url('/assets/img/church1.jpeg');"></div>
        <div class="hero-slide absolute inset-0"
            style="background-image: url('/assets/img/church2.jpeg');"></div>
        <div class="hero-slide absolute inset-0"
            style="background-image: url('/assets/img/church3.jpeg');"></div>
    </div>

    <!-- Prev/Next buttons -->
    <button id="prev-slide" class="absolute top-1/2 left-2 sm:left-6 transform -translate-y-1/2 bg-gradient-to-r from-blue-600 to-indigo-600 text-white p-2 sm:p-4 rounded-full z-10">
        <i class="fas fa-chevron-left"></i>
    </button>
    <button id="next-slide" class="absolute top-1/2 right-2 sm:right-6 transform -translate-y-1/2 bg-gradient-to-r from-blue-600 to-indigo-600 text-white p-2 sm:p-4 rounded-full z-10">
        <i class="fas fa-chevron-right"></i>
    </button>
</section>

<!-- About Us -->
<div class="w-full px-4 py-8 bg-white">
    <h2 class="text-3xl md:text-4xl font-bold text-center text-indigo-800 mb-6">About Us</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-center">
        <div>
            <p class="text-gray-600 mb-4">
                AIPCA St. Dominic Church is a community of faith rooted in Christ and dedicated to worship,
                fellowship, and service. Our mission is to spread the gospel, nurture spiritual growth,
                and support the community through prayer and action.
            </p>
            <a href="/about" class="inline-block text-indigo-800 hover:text-blue-800 font-semibold">Learn More →</a>
        </div>
        <div class="w-full sm:w-3/4 mx-auto">
            <img src="/assets/logo/church.png" alt="AIPCA St. Dominic"
                class="object-contain w-full h-64 rounded-lg shadow-md">
        </div>
    </div>
</div>

<!-- Ministries -->
<section class="pt-8 pb-12 bg-gradient-to-b from-white to-gray-50">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl md:text-4xl font-bold text-center text-indigo-800 mb-10">Our Ministries</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php
            $ministries = [
                ['title' => 'Sunday School', 'description' => 'Nurturing children in the Word of God through teaching and fun activities.', 'link' => '/ministries/sunday-school'],
                ['title' => 'Youth Fellowship', 'description' => 'Empowering the youth to grow in faith, leadership, and service.', 'link' => '/ministries/youth'],
                ['title' => 'Choir & Music', 'description' => 'Leading the congregation in worship through praise and music.', 'link' => '/ministries/choir'],
                ['title' => 'Women & Men Fellowship', 'description' => 'Strengthening families and individuals through prayer, teaching, and support.', 'link' => '/ministries/fellowship'],
            ];
            foreach ($ministries as $ministry): ?>
                <div class="bg-white shadow-lg p-6 rounded-xl hover:scale-105 hover:shadow-lg transition-all">
                    <h3 class="font-semibold text-xl text-indigo-800 mb-2"><?= $ministry['title'] ?></h3>
                    <p class="text-gray-600 mb-4"><?= $ministry['description'] ?></p>
                    <a href="<?= $ministry['link'] ?>" class="text-blue-800 font-semibold">Learn More →</a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Latest Sermons & Announcements -->
<section class="pt-10 pb-12 bg-white">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl md:text-4xl font-bold text-center text-blue-800 mb-12">Latest Sermons & Announcements</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 text-center">
            <?php foreach (array_slice($BLOGS, 0, 3) as $article): ?>
                <div>
                    <img src="/servefile?file=<?= urlencode($article['featured_image']) ?>&dir=sermons" class="w-full h-56 mb-4" />
                    <h3 class="text-xl font-semibold text-blue-800"><?= htmlspecialchars($article['title']) ?></h3>
                    <p class="text-sm text-gray-600"><?= substr(strip_tags($article['content']), 0, 100) ?>...</p>
                    <a href="/sermon/<?= $article['id'] ?>" class="inline-block mt-4 text-blue-600 hover:text-blue-800">Read More →</a>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-10">
            <a href="/sermons" class="bg-blue-600 text-white px-8 py-3 rounded-full hover:bg-blue-700 transition">View All Sermons</a>
        </div>
    </div>
</section>

<!-- Impact -->
<section id="stats-section" class="py-10 bg-blue-800 text-white">
    <div class="container mx-auto px-4">
        <h2 class="text-4xl font-bold text-center mb-12">Our Impact</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 text-center">
            <?php foreach ($stats as $stat): ?>
                <div class="stat-card bg-blue-900 bg-opacity-30 p-6 rounded-lg">
                    <div class="stat-counter text-4xl font-bold mb-2" data-target="<?= $stat->value ?>">0</div>
                    <p class="text-lg"><?= htmlspecialchars($stat->label) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Testimonials -->
<section class="bg-white py-12">
    <div class="container mx-auto px-4">
        <h2 class="text-2xl font-bold text-indigo-800 text-center mb-10">What Members Are Saying</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-gray-50 p-6 rounded-lg shadow-md">
                <p class="text-sm text-gray-600 italic">"St. Dominic has strengthened my faith and given me a loving community to belong to."</p>
                <p class="mt-4 text-right font-semibold text-indigo-600">— Mary A.</p>
            </div>
            <div class="bg-gray-50 p-6 rounded-lg shadow-md">
                <p class="text-sm text-gray-600 italic">"The choir and youth fellowship have been such a blessing to me."</p>
                <p class="mt-4 text-right font-semibold text-indigo-600">— Peter K.</p>
            </div>
            <div class="bg-gray-50 p-6 rounded-lg shadow-md">
                <p class="text-sm text-gray-600 italic">"This church is not just a place of worship, it’s my family."</p>
                <p class="mt-4 text-right font-semibold text-indigo-600">— James N.</p>
            </div>
        </div>
    </div>
</section>

<!-- Scripts -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    // Hero Carousel
    const slides = document.querySelectorAll('.hero-slide');
    const prevSlideBtn = document.getElementById('prev-slide');
    const nextSlideBtn = document.getElementById('next-slide');
    let currentSlide = 0;
    let autoSlideInterval;

    function showSlide(index) {
        slides.forEach((slide, i) => {
            slide.classList.toggle('active', i === index);
        });
        currentSlide = index;
    }

    function nextSlide() {
        const nextIndex = (currentSlide + 1) % slides.length;
        showSlide(nextIndex);
    }

    function prevSlide() {
        const prevIndex = (currentSlide - 1 + slides.length) % slides.length;
        showSlide(prevIndex);
    }

    function startAutoSlide() {
        autoSlideInterval = setInterval(nextSlide, 5000);
    }

    function stopAutoSlide() {
        clearInterval(autoSlideInterval);
    }

    if (slides.length > 0) {
        showSlide(currentSlide);
        startAutoSlide();
        prevSlideBtn.addEventListener('click', () => {
            stopAutoSlide(); prevSlide(); startAutoSlide();
        });
        nextSlideBtn.addEventListener('click', () => {
            stopAutoSlide(); nextSlide(); startAutoSlide();
        });
    }

    // Stats Counter with IntersectionObserver
    const counters = document.querySelectorAll('.stat-counter');
    counters.forEach(counter => {
        counter.dataset.originalTarget = counter.getAttribute('data-target');
    });

    function animateCounters() {
        counters.forEach(counter => {
            const target = +counter.dataset.originalTarget;
            let count = 0;
            const duration = 2000;
            const increment = target / (duration / 16);

            function updateCounter() {
                count += increment;
                if (count < target) {
                    counter.textContent = Math.floor(count).toLocaleString();
                    requestAnimationFrame(updateCounter);
                } else {
                    counter.textContent = target.toLocaleString();
                }
            }
            updateCounter();
        });
    }

    function resetCounters() {
        counters.forEach(counter => { counter.textContent = '0'; });
    }

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) { animateCounters(); }
            else { resetCounters(); }
        });
    }, { threshold: 0.5 });

    const statsSection = document.getElementById('stats-section');
    if (statsSection) observer.observe(statsSection);
});
</script>
