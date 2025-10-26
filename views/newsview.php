<div class="max-w-3xl mx-auto px-4 pb-2 pt-6 sm:pt-8 sm:pb-0">

    <?php if (!empty($news['featured_image'])): ?>
        <div class="mb-6">
            <img src="/servefile?file=<?= urlencode($news['featured_image']) ?>&dir=news"
                 alt="<?= htmlspecialchars($news['title']) ?>"
                 class="w-full max-h-[500px] rounded-lg shadow-md object-cover" />
        </div>
    <?php endif; ?>

    <p class="text-gray-600 text-sm mb-3">
        Published on <?= date('M d, Y', strtotime($news['created_at'])) ?>
    </p>

    <h1 class="text-3xl sm:text-4xl font-extrabold mb-4 text-yellow-600 leading-snug">
        <?= htmlspecialchars($news['title']) ?>
    </h1>

    <?php if (!empty($news['subtitle'])): ?>
        <h2 class="text-lg sm:text-xl text-gray-700 italic mb-6">
            <?= htmlspecialchars($news['subtitle']) ?>
        </h2>
    <?php endif; ?>

    <div class="prose max-w-none text-gray-800 leading-relaxed">
        <?= $news['content'] ?>
    </div>

    <div class="mt-8">
        <a href="/news"
           class="inline-block bg-yellow-500 hover:bg-yellow-600 text-white font-semibold py-2 px-5 rounded-lg shadow transition">
            ← Back to Church News
        </a>
    </div>
</div>