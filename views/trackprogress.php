<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-12 max-w-screen-xl">

  <!-- Project Header -->
  <div class="text-center mb-10">
    <h2 class="text-3xl sm:text-4xl md:text-5xl font-bold text-gray-800 mb-3">
      <?= htmlspecialchars($project['title']) ?>
    </h2>
    <p class="text-gray-600 text-base sm:text-lg max-w-2xl mx-auto">
      <?= htmlspecialchars($project['subtitle'] ?? '') ?>
    </p>

    <!-- Overall Progress -->
    <?php if (!empty($project['progress'])): ?>
      <div class="mt-6 max-w-lg mx-auto">
        <div class="flex justify-between text-sm text-gray-600 mb-1">
          <span>Overall Progress</span>
          <span><?= intval($project['progress']) ?>%</span>
        </div>
        <div class="w-full bg-gray-200 rounded-full h-3 overflow-hidden">
          <div class="bg-indigo-600 h-3 rounded-full" style="width: <?= intval($project['progress']) ?>%;"></div>
        </div>
      </div>
    <?php endif; ?>

    <!-- Dates -->
    <div class="flex justify-center flex-wrap gap-4 text-sm text-gray-500 mt-4">
      <?php if (!empty($project['start_date'])): ?>
        <span>🗓️ Started: <?= htmlspecialchars(date('M d, Y', strtotime($project['start_date']))) ?></span>
      <?php endif; ?>
      <?php if (!empty($project['expected_end_date'])): ?>
        <span>📅 Expected End: <?= htmlspecialchars(date('M d, Y', strtotime($project['expected_end_date']))) ?></span>
      <?php endif; ?>
    </div>
  </div>

  <!-- Main Project Image -->
  <?php 
    $images = is_string($project['images']) ? json_decode($project['images'], true) : ($project['images'] ?? []);
    $mainImage = !empty($images[0]) ? $images[0] : 'default-project.jpg';
  ?>
  <div class="max-w-4xl mx-auto mb-16">
    <img src="/servefile?file=<?= urlencode($mainImage) ?>&dir=projects"
         alt="<?= htmlspecialchars($project['title']) ?>"
         class="w-full h-80 sm:h-96 object-cover rounded-2xl shadow-lg">
  </div>

  <!-- Progress Updates -->
  <div>
    <h3 class="text-2xl font-semibold text-indigo-700 mb-8 text-center">
      Project Progress Updates
    </h3>

    <?php if (!empty($progress_updates)): ?>
      <div class="space-y-10">
        <?php foreach ($progress_updates as $update): ?>
          <div class="bg-white shadow-md rounded-2xl p-6 sm:p-8 transition duration-300 hover:shadow-lg">
            
            <!-- Header -->
            <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-4">
              <h4 class="text-xl font-bold text-gray-800 mb-2 md:mb-0">
                Progress Update (<?= htmlspecialchars(date('M d, Y', strtotime($update['created_at']))) ?>)
              </h4>
              <div class="flex items-center space-x-2">
                <span class="text-sm font-medium text-gray-600">Progress:</span>
                <div class="w-40 bg-gray-200 rounded-full h-2 overflow-hidden">
                  <div class="bg-green-500 h-2 rounded-full" style="width: <?= intval($update['progress_percent']) ?>%;"></div>
                </div>
                <span class="text-sm text-gray-700"><?= intval($update['progress_percent']) ?>%</span>
              </div>
            </div>

            <!-- Description -->
            <p class="text-gray-600 leading-relaxed mb-6">
              <?= nl2br(htmlspecialchars($update['description'])) ?>
            </p>

            <!-- Media Gallery -->
            <?php if (!empty($update['media'])): ?>
              <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
                <?php foreach ($update['media'] as $media): ?>
                  <?php 
                    $file = $media['file_path'] ?? '';
                    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                    $isVideo = in_array($ext, ['mp4', 'mov', 'avi', 'webm']);
                  ?>

                  <?php if ($isVideo): ?>
                    <video controls muted class="rounded-lg w-full h-48 object-cover shadow-md">
                      <source src="/servefile?file=<?= urlencode($file) ?>&dir=project_progress" 
                              type="video/<?= htmlspecialchars($ext) ?>">
                      Your browser does not support the video tag.
                    </video>
                  <?php else: ?>
                    <img src="/servefile?file=<?= urlencode($file) ?>&dir=project_progress"
                         alt="Progress Media"
                         class="w-full h-48 object-cover rounded-lg shadow-md hover:scale-105 transition-transform">
                  <?php endif; ?>
                <?php endforeach; ?>
              </div>
            <?php else: ?>
              <p class="text-sm text-gray-500 italic">No media uploaded for this progress update.</p>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="text-center text-gray-500 mt-12 text-lg">
        No progress updates available yet for this project.
      </div>
    <?php endif; ?>
  </div>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>