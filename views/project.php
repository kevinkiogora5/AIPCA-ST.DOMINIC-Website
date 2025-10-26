<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-12 max-w-screen-xl">
    <!-- Section Heading -->
    <div class="text-center mb-12">
        <h2 class="text-3xl sm:text-4xl md:text-5xl font-bold text-gray-800 mb-4">
            Church Ongoing Projects
        </h2>
        <p class="text-gray-600 text-base sm:text-lg max-w-2xl mx-auto">
            Stay updated on our current missions and development projects. 
            We invite you to follow the progress and see how your support is making a difference.
        </p>
    </div>

    <?php foreach ($projects as $index => $project): ?>
        <div class="relative mb-20 bg-white rounded-2xl shadow-xl overflow-hidden hover:shadow-2xl transition duration-300">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-0">
                <!-- Left: Image Gallery -->
                <?php 
                $images = is_string($project['images']) ? json_decode($project['images'], true) : ($project['images'] ?? []);
                $mainImage = !empty($images[0]) ? $images[0] : 'default-project.jpg';
                ?>
                <div class="relative group">
                    <!-- Main Image -->
                    <div class="h-64 sm:h-80 md:h-full overflow-hidden">
                        <img src="/servefile?file=<?= urlencode($mainImage) ?>&dir=projects"
                             alt="<?= htmlspecialchars($project['title']) ?>"
                             class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                    </div>

                    <!-- Small Thumbnails -->
                    <?php if (count($images) > 1): ?>
                        <div class="absolute bottom-3 left-1/2 -translate-x-1/2 flex space-x-2 bg-white/70 p-2 rounded-full backdrop-blur-sm shadow-md">
                            <?php foreach (array_slice($images, 1, 4) as $img): ?>
                                <img src="/servefile?file=<?= urlencode($img) ?>&dir=projects"
                                     alt="<?= htmlspecialchars($project['title']) ?>"
                                     class="w-10 h-10 sm:w-12 sm:h-12 object-cover rounded-full border-2 border-white hover:scale-105 transition-transform">
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Right: Project Details -->
                <div class="p-6 sm:p-8 flex flex-col justify-between">
                    <div>
                        <h3 class="text-2xl font-bold text-indigo-700 mb-3">
                            <?= htmlspecialchars($project['title']) ?>
                        </h3>
                        <p class="text-gray-600 text-base sm:text-lg mb-5 leading-relaxed">
                            <?= htmlspecialchars($project['subtitle'] ?? '') ?>
                        </p>

                        <!-- Progress Bar -->
                        <?php if (!empty($project['progress'])): ?>
                            <div class="mb-6">
                                <div class="flex justify-between text-sm text-gray-600 mb-1">
                                    <span>Progress</span>
                                    <span><?= intval($project['progress']) ?>%</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-3 overflow-hidden">
                                    <div class="bg-indigo-600 h-3 rounded-full" style="width: <?= intval($project['progress']) ?>%;"></div>
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- Dates -->
                        <div class="flex flex-wrap gap-4 text-sm text-gray-500 mb-6">
                            <?php if (!empty($project['start_date'])): ?>
                                <span>🗓️ Started: <?= htmlspecialchars(date('M d, Y', strtotime($project['start_date']))) ?></span>
                            <?php endif; ?>
                            <?php if (!empty($project['expected_end_date'])): ?>
                                <span>📅 Expected End: <?= htmlspecialchars(date('M d, Y', strtotime($project['expected_end_date']))) ?></span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
    <a href="/projects/track/<?= urlencode($project['id']) ?>"
       class="inline-block bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-6 rounded-lg transition duration-200 text-center">
        Track Progress
    </a>
    <p class="text-gray-500 text-sm italic">
        “Let all that you do be done in love.” – 1 Corinthians 16:14
    </p>
</div>

                </div>
            </div>
        </div>
    <?php endforeach; ?>

    <?php if (empty($projects)): ?>
        <div class="text-center text-gray-500 mt-12 text-lg">
            No ongoing projects found at the moment. Please check back later.
        </div>
    <?php endif; ?>
</div>

<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
<script src="/scripts/project/project.js"></script>
