<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-3 max-w-full">

    <h2 class="text-xl sm:text-2xl font-bold mb-6 text-center sm:text-left">
        Church News & Updates
    </h2>

    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        <?php foreach ($NEWS as $index => $news): ?>
            <div 
  onclick="window.location.href='/news/<?= $news['id'] ?>'" 
  class="bg-white rounded-lg shadow hover:shadow-lg transition duration-300 flex flex-col h-full cursor-pointer hover:-translate-y-1 hover:scale-[1.01]"
>
    <!-- News Image -->
    <div class="w-full h-[250px] flex items-center justify-center bg-gray-100 rounded-t-lg overflow-hidden">
        <img src="/servefile?file=<?= urlencode($news['featured_image']) ?>&dir=news"
             alt="<?= htmlspecialchars($news['title']) ?>"
             class="w-full h-full object-cover" />
    </div>

    <!-- News Content -->
    <div class="p-4 flex flex-col justify-between flex-grow">
        <div>
            <h3 class="text-lg sm:text-xl font-semibold text-yellow-600 mb-1">
                <?= htmlspecialchars($news['title']) ?>
            </h3>

            <p class="text-xs text-gray-500 mb-2">
                Posted on <?= date('M d, Y', strtotime($news['created_at'])) ?>
            </p>

            <p class="text-sm text-gray-700 line-clamp-3">
                <?= htmlspecialchars(substr($news['subtitle'] ?? '', 0, 120)) ?>...
            </p>
        </div>
    </div>
</div>

        <?php endforeach; ?>
    </div>

    <?php if (empty($NEWS)): ?>
        <div class="text-center text-gray-500 mt-8">No church news available at the moment.</div>
    <?php endif; ?>
</div>
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
<script src="/scripts/news/news.js"></script>
