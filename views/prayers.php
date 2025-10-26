<?php
/**
 * AIPCA St. Dominic Church - Request a Prayer
 *
 * @var string $title
 * @var array $publicPrayers
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($title ?? 'Request a Prayer - AIPCA St. Dominic Church') ?></title>
  <link rel="stylesheet" href="/css/tailwind.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
</head>
<body class="bg-gray-50 font-sans text-gray-800">

<!-- HERO -->
<section class="relative w-full h-[38vh] bg-cover bg-center" style="background-image: url('/assets/img/prayers-bg.jpg');">
  <div class="absolute inset-0 bg-black/60 flex flex-col items-center justify-center text-center text-white px-4">
    <h1 class="text-4xl md:text-5xl font-bold mb-3 tracking-tight">Request a Prayer</h1>
    <p class="text-lg md:text-xl max-w-2xl italic opacity-90">“Cast all your anxieties on Him, because He cares for you.” — 1 Peter 5:7</p>
  </div>
</section>

<!-- PRAYER FORM -->
<section class="py-5 px-6 bg-gradient-to-b from-gray-50 to-white">
  <div class="max-w-3xl mx-auto bg-white rounded-2xl shadow-lg border border-gray-200 p-8 md:p-10">
    <h2 class="text-3xl font-bold text-amber-700 mb-6 text-center">Submit Your Prayer Request</h2>
    <p class="text-gray-600 text-center mb-8">
      Your prayer request will be handled with care. Public requests are reviewed before being shared.
      Please include your church name so we can join you in prayer as one body.
    </p>
    <form id="prayerRequest" method="POST" class="space-y-6">
      <div class="grid sm:grid-cols-2 gap-4">
        <div>
          <label for="firstName" class="block text-sm font-medium text-gray-700 mb-1">First Name</label>
          <input type="text" id="firstName" name="first_name" required
            class="w-full border border-gray-300 rounded-md p-3 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition">
        </div>
        <div>
          <label for="lastName" class="block text-sm font-medium text-gray-700 mb-1">Last Name</label>
          <input type="text" id="lastName" name="last_name"
            class="w-full border border-gray-300 rounded-md p-3 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition">
        </div>
      </div>

      <div>
        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email (optional)</label>
        <input type="email" id="email" name="email" placeholder="you@example.com"
          class="w-full border border-gray-300 rounded-md p-3 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition">
      </div>

      <div>
        <label for="churchName" class="block text-sm font-medium text-gray-700 mb-1">Church / Parish Name</label>
        <input type="text" id="churchName" name="church_name" placeholder="e.g. AIPCA St. Dominic, Meru"
          class="w-full border border-gray-300 rounded-md p-3 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition">
      </div>

      <div>
        <label for="type" class="block text-sm font-medium text-gray-700 mb-1">Prayer Type</label>
        <select id="type" name="type" required
          class="w-full border border-gray-300 rounded-md p-3 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition">
          <option value="public">🙏 Public (visible to congregation)</option>
          <option value="private">🔒 Private (shared only with pastors)</option>
        </select>
      </div>

      <div>
        <label for="message" class="block text-sm font-medium text-gray-700 mb-1">Your Prayer Request</label>
        <textarea id="message" name="message" rows="5" required placeholder="Write your prayer here..."
          class="w-full border border-gray-300 rounded-md p-3 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition"></textarea>
      </div>

      <div class="text-center pt-4">
        <button type="submit"
          class="bg-amber-700 hover:bg-amber-800 text-white font-semibold py-3 px-10 rounded-md transition duration-200 shadow-md hover:shadow-lg">
          Submit Prayer
        </button>
      </div>
    </form>
  </div>
</section>

<!-- PUBLIC PRAYERS -->
<section class="py-5 px-2 bg-gray-100">
  <div class="max-w-4xl mx-auto">
    <h2 class="text-3xl font-bold text-gray-800 mb-5 text-center">🙏 Public Prayers from Our Community</h2>

    <div id="publicPrayers" class="space-y-6">
      <?php
      $emojiMap = ["pray_hands" => "🙏","heart" => "❤️","angel" => "😇","fire" => "🔥"];
      if (!empty($publicPrayers) && is_array($publicPrayers)):
        foreach ($publicPrayers as $prayer): ?>
          <div class="bg-white shadow-md border border-gray-200 rounded-2xl p-6 transition hover:shadow-lg" data-prayer-id="<?= htmlspecialchars($prayer->id) ?>">
            <div class="flex items-center gap-3 mb-2">
              <img src="/assets/img/aipca.webp" alt="avatar" class="w-10 h-10 rounded-full object-cover border border-gray-200">
              <div>
                <h3 class="font-semibold text-gray-800"><?= htmlspecialchars($prayer->first_name) ?> <?= htmlspecialchars($prayer->last_name ?? '') ?></h3>
                <?php if (!empty($prayer->church_name)): ?>
                  <p class="text-xs text-amber-700 italic"><?= htmlspecialchars($prayer->church_name) ?></p>
                <?php endif; ?>
                <p class="text-xs text-gray-500"><?= date('M d, Y H:i', strtotime($prayer->created_at)) ?></p>
              </div>
            </div>

            <p class="text-gray-700 mb-3 leading-relaxed whitespace-pre-line"><?= htmlspecialchars($prayer->message) ?></p>

            <div class="flex items-center justify-between text-gray-600 mb-2">
              <div class="flex items-center gap-5">
                <div class="flex gap-3 items-center reaction-group">
                  <?php foreach ($emojiMap as $alias => $emoji): ?>
                    <button class="reaction-btn text-xl flex items-center gap-1 hover:scale-125 transition" 
                      data-prayer-id="<?= htmlspecialchars($prayer->id) ?>" data-reaction="<?= $alias ?>">
                      <?= $emoji ?> <span class="reaction-count" data-type="<?= $alias ?>"><?= $prayer->reactions_by_type[$alias] ?? 0 ?></span>
                    </button>
                  <?php endforeach; ?>
                </div>
                <button class="comment-toggle-btn flex items-center gap-1 hover:text-amber-700 transition" data-id="<?= htmlspecialchars($prayer->id) ?>">
                  💬 <span class="comment-count"><?= $prayer->comments ?? 0 ?></span>
                </button>
              </div>
              <button class="share-btn flex items-center gap-1 hover:text-amber-700 transition" data-id="<?= htmlspecialchars($prayer->id) ?>">🔗 Share</button>
            </div>

            <!-- Comments Section -->
            <div class="comments mt-2">
              <div class="existing-comments mb-3 overflow-y-auto max-h-48 p-2 bg-gray-50 border border-gray-200 rounded-lg" id="comments-list-<?= htmlspecialchars($prayer->id) ?>">
                <!-- Comments loaded via JS -->
              </div>
              <div class="comment-form hidden bg-gray-50 border border-gray-200 rounded-xl p-4" id="comment-form-<?= htmlspecialchars($prayer->id) ?>">
                <div class="grid sm:grid-cols-2 gap-3 mb-3">
                  <input type="text" placeholder="Your Name" class="comment-name w-full border border-gray-300 rounded-md px-3 py-2 text-sm" data-id="<?= htmlspecialchars($prayer->id) ?>">
                  <input type="text" placeholder="Church / Parish (optional)" class="comment-church w-full border border-gray-300 rounded-md px-3 py-2 text-sm" data-id="<?= htmlspecialchars($prayer->id) ?>">
                </div>
                <div class="flex space-x-2">
                  <input type="text" placeholder="Write your comment..." class="comment-input w-full border border-gray-300 rounded-full px-4 py-2 text-sm" data-id="<?= htmlspecialchars($prayer->id) ?>">
                  <button class="post-comment bg-amber-600 hover:bg-amber-700 text-white px-5 py-2 rounded-full text-sm font-medium" data-id="<?= htmlspecialchars($prayer->id) ?>">Send</button>
                </div>
              </div>
            </div>

          </div>
        <?php endforeach;
      else: ?>
        <p class="text-center text-gray-500">No public prayers yet. Be the first to share one 🙏</p>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- SHARE MODAL -->
<div id="shareModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50">
  <div class="bg-white rounded-xl shadow-xl p-6 w-80 text-center relative">
    <button id="closeShareModal" class="absolute top-2 right-2 text-gray-400 hover:text-gray-600 text-xl">&times;</button>
    <h3 class="font-semibold text-lg mb-3 text-gray-800">Share Prayer</h3>
    <div class="space-y-2">
      <button id="copyLink" class="w-full py-2 bg-amber-600 hover:bg-amber-700 text-white rounded-md">📋 Copy Link</button>
      <button id="shareWhatsApp" class="w-full py-2 bg-green-500 hover:bg-green-600 text-white rounded-md">🟢 Share on WhatsApp</button>
      <button id="shareFacebook" class="w-full py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-md">🔵 Share on Facebook</button>
    </div>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
<script src="/scripts/prayers/request.js"></script>
</body>
</html>
