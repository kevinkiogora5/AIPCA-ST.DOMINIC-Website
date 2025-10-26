<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-10 max-w-screen-xl">
    <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold mb-8 sm:mb-12 text-center sm:text-left">
        Church Gallery
    </h2>

    <p class="text-base sm:text-lg md:text-xl text-gray-600 mb-12 text-center sm:text-left max-w-3xl">
        Capturing moments of faith, fellowship, and joy in our church community.
    </p>

    <!-- Weekly Photos Section -->
    <div class="bg-gradient-to-r from-indigo-50 to-purple-50 rounded-lg shadow-md p-6 mb-12">
        <div class="flex flex-col md:flex-row items-center justify-between gap-4">
            <div>
                <h3 class="text-xl sm:text-2xl font-bold text-indigo-700 mb-2">
                    Weekly Photos
                </h3>
                <p class="text-gray-600">
                    Check out the latest photos from this week's services and events
                </p>
            </div>
            <a href="<?= htmlspecialchars($weeklyPhotosUrl ?? '#') ?>" target="_blank"
               class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white font-semibold rounded-lg shadow hover:bg-indigo-700 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 3h7m0 0v7m0-7L10 14m-4 7h7m0 0v-7m0 7L21 10" />
                </svg>
                View Album
            </a>
        </div>
    </div>

    <!-- Past Events Section -->
    <div class="mb-8">
        <h3 class="text-2xl font-bold text-gray-800 mb-6">Past Events</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            <?php foreach ($gallery as $image): ?>
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition cursor-pointer"
                     onclick="openLightbox('/servefile?file=<?= rawurlencode($image['file']) ?>&dir=gallery')">
                    <div class="relative aspect-square overflow-hidden">
                        <img src="/servefile?file=<?= rawurlencode($image['file']) ?>&dir=gallery"
                             alt="<?= htmlspecialchars($image['alt'] ?? 'Gallery Image') ?>"
                             class="w-full h-full object-cover hover:scale-110 transition-transform duration-300" />
                        <div class="absolute inset-0 bg-black/0 hover:bg-black/20 transition"></div>
                    </div>
                    <div class="p-3 text-center">
                        <p class="text-sm font-medium text-gray-700">
                            <?= htmlspecialchars($image['event']) ?>
                        </p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if (empty($gallery)): ?>
            <div class="text-center text-gray-500 mt-12">No gallery images available.</div>
        <?php endif; ?>
    </div>
</div>

<!-- Lightbox Overlay -->
<div id="lightbox" class="fixed inset-0 bg-black bg-opacity-75 hidden items-center justify-center z-50">
    <div class="relative max-w-4xl mx-auto p-4">
        <button class="absolute top-2 right-2 text-white text-3xl font-bold hover:text-gray-300">&times;</button>
        <img id="lightbox-img" src="" alt="Gallery Image" class="max-h-[80vh] mx-auto rounded-lg shadow-lg" />
    </div>
</div>

<!-- Link to external JS -->
<script src="/scripts/gallery/gallery.js"></script>