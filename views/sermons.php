<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-3 max-w-full">

    <h2 class="text-xl sm:text-2xl font-bold mb-6 text-center sm:text-left text-indigo-900">
        Sermons & Media
    </h2>

    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        <?php foreach ($SERMONS as $index => $sermon): ?>
            <?php 
                // Decode the cover_image JSON and get the first image
                $coverImage = $sermon['cover_image'];
                if (is_string($coverImage)) {
                    $decoded = json_decode($coverImage, true);
                    if (is_array($decoded) && count($decoded) > 0) {
                        $coverImage = $decoded[0];
                    }
                }
            ?>

            <div 
                onclick="window.open('<?= htmlspecialchars($sermon['youtube_link']) ?>', '_blank')" 
                class="bg-white rounded-lg shadow hover:shadow-lg transition duration-300 flex flex-col h-full cursor-pointer hover:-translate-y-1 hover:scale-[1.01]"
            >
                <!-- Sermon Cover Image -->
                <div class="w-full h-[250px] flex items-center justify-center bg-gray-100 rounded-t-lg overflow-hidden">
                    <?php if (!empty($coverImage)): ?>
                        <img src="/servefile?file=<?= urlencode($coverImage) ?>&dir=sermons"
                             alt="<?= htmlspecialchars($sermon['title']) ?>"
                             class="w-full h-full object-cover" />
                    <?php else: ?>
                        <div class="flex items-center justify-center w-full h-full text-gray-400 text-sm">
                            No Image Available
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Sermon Content -->
                <div class="p-4 flex flex-col justify-between flex-grow">
                    <div>
                        <h3 class="text-lg sm:text-xl font-semibold text-red-600 mb-1">
                            <?= htmlspecialchars($sermon['title']) ?>
                        </h3>

                        <p class="text-xs text-gray-500 mb-2">
                            <?= htmlspecialchars($sermon['preacher'] ?? 'Guest Speaker') ?> •
                            <?= date('M d, Y', strtotime($sermon['date'])) ?>
                        </p>

                        <p class="text-sm text-gray-700 line-clamp-3">
                            <?= htmlspecialchars(substr($sermon['description'] ?? '', 0, 120)) ?>...
                        </p>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <?php if (empty($SERMONS)): ?>
        <div class="text-center text-gray-500 mt-8">No sermons available at the moment.</div>
    <?php endif; ?>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
<script src="/scripts/sermons/sermons.js"></script>
