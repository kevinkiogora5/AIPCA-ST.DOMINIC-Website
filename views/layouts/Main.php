<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= htmlspecialchars($data['title'] ?? 'AIPCA St. Dominic Church') ?></title>

  <!-- Favicon -->
  <link rel="icon" href="/assets/logo/logo2.png" type="image/x-icon" />
  <link rel="icon" type="image/png" sizes="32x32" href="/assets/logo/logo2.png" />
  <link rel="icon" type="image/png" sizes="16x16" href="/assets/logo/logo2.png" />
  <link rel="apple-touch-icon" sizes="180x180" href="/assets/logo/logo2.png" />
  <meta name="theme-color" content="#ffffff" />

  <!-- Fonts & Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet" />

  <style>
    body {
      font-family: 'Montserrat', sans-serif;
      padding-top: 150px; /* adjust automatically with JS */
      overflow-x: hidden;
    }

    .nav-link::after {
      content: '';
      position: absolute;
      width: 0;
      height: 2px;
      bottom: -5px;
      left: 0;
      background-color: #4f46e5;
      transition: width 0.3s ease;
    }

    .nav-link:hover::after {
      width: 100%;
    }

    .font-montserrat {
      font-family: 'Montserrat', sans-serif;
    }
  </style>
</head>

<body class="bg-gray-100 m-0">
  <header class="bg-gradient-to-r from-indigo-50 to-white text-indigo-800 shadow-lg fixed top-0 left-0 w-full z-50">

    <!-- 🔹 Top Ribbon -->
    <div class="w-full bg-indigo-900 text-gray-200 text-sm px-1 py-1">
      <div class="flex flex-col md:flex-row justify-between items-center gap-2">
        <div class="flex flex-wrap items-center gap-6">
          <span><i class="fas fa-map-marker-alt mr-2 text-indigo-200"></i>Meru, Kenya</span>
          <span><i class="fas fa-envelope mr-2 text-indigo-200"></i><a href="mailto:info@aipcastdominic.org"
              class="underline hover:text-white">info@aipcastdominic.org</a></span>
          <span><i class="fas fa-phone mr-2 text-indigo-200"></i><a href="tel:0710901376"
              class="underline hover:text-white">0710 901376</a></span>
        </div>
        <div class="flex gap-4">
          <a href="#"><i class="fab fa-facebook-f hover:text-white"></i></a>
          <a href="#"><i class="fab fa-twitter hover:text-white"></i></a>
          <a href="#"><i class="fab fa-youtube hover:text-white"></i></a>
        </div>
      </div>
    </div>

    <!-- 🔹 Logo + Nav -->
    <div class="container mx-auto p-4">
      <div class="flex items-center justify-between">
        <!-- Logo -->
        <div class="flex items-center space-x-2">
          <img src="/assets/logo/logo2.png" alt="Logo" class="h-12 w-auto" />
          <div class="leading-tight">
            <h1 class="text-xl md:text-2xl font-bold font-montserrat">AIPCA ST. DOMINIC</h1>
            <p class="text-xs md:text-sm font-montserrat">Faith • Unity • Service</p>
          </div>
        </div>

        <!-- Mobile Menu Button -->
        <div class="md:hidden">
          <button id="menuToggle" class="text-indigo-800 text-2xl focus:outline-none">
            <i class="fas fa-bars"></i>
          </button>
        </div>

        <!-- Desktop Nav -->
<nav class="hidden md:flex space-x-6 items-center" id="desktopNav">
  <?php
  $pages = [
    'Home' => '/home',
    'About Us' => [
      'url' => '/about-us',
      'subpages' => [
        'Pastors' => '/about-us/pastors',
        'Leaders' => '/about-us/leaders',
      ]
    ],
    'Ministries' => '/ministries',
    'Sermons and Media' => [
      'url' => '/sermons-and-media',
      'subpages' => [
        'Gallery' => '/sermons-and-media/media-gallery',
      ]
    ],
    'Projects' => '/projects',
    'News' => '/news',
    'Request Prayers' => '/prayers',
    'Contact' => '/contact-us'
  ];
  $currentPage = strtok($_SERVER['REQUEST_URI'], '?');

  foreach ($pages as $label => $link) {
    if (is_array($link)) {
      $isActive = ($currentPage === $link['url']) ? "text-indigo-600 font-bold" : "text-slate-700 hover:text-indigo-600";
      echo "<div class='relative group'>
              <a href=\"{$link['url']}\" class=\"$isActive font-medium relative nav-link font-montserrat\">$label</a>
              <div class='absolute left-0 mt-2 w-40 bg-white shadow-lg rounded hidden group-hover:block'>
                <ul class='py-2 text-sm text-slate-700'>
                  ";
      foreach ($link['subpages'] as $sublabel => $sublink) {
        $subActive = ($currentPage === $sublink) ? "bg-indigo-100 text-indigo-700" : "hover:bg-indigo-50";
        echo "<li><a href=\"$sublink\" class=\"block px-4 py-2 $subActive\">$sublabel</a></li>";
      }
      echo "      </ul>
              </div>
            </div>";
    } else {
      $isActive = ($currentPage === $link) ? "text-indigo-600 font-bold" : "text-slate-700 hover:text-indigo-600";
      echo "<a href=\"$link\" class=\"$isActive font-medium relative nav-link font-montserrat\">$label</a>";
    }
  }
  ?>

  <!-- 🔍 Search Toggle -->
  <div class="relative">
    <button id="toggleSearch" class="text-indigo-600 hover:text-indigo-800">
      <i class="fas fa-search text-lg"></i>
    </button>
    <div id="searchForm"
      class="absolute top-full mt-4 right-0 bg-white border border-indigo-300 rounded shadow-lg p-4 hidden w-64 z-50">
      <form action="/search" method="GET" class="flex items-center space-x-2">
        <input type="text" name="query" placeholder="Search sermons, news..."
          class="border px-3 py-2 w-full rounded focus:ring-2 focus:ring-indigo-400" />
        <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Go</button>
      </form>
    </div>
  </div>
</nav>

      </div>

      <!-- Mobile Menu -->
<div id="mobileMenu" class="md:hidden hidden mt-4 bg-white border-t border-indigo-200 p-4 shadow-md">
  <div class="flex flex-col space-y-3">
    <?php
    foreach ($pages as $label => $link) {
      if (is_array($link)) {
        $isActive = ($currentPage === $link['url']) ? "text-indigo-900 font-bold" : "text-indigo-700 hover:text-indigo-900";
        echo "<div>
                <a href=\"{$link['url']}\" class=\"$isActive font-semibold\">$label</a>
                <div class='ml-4 mt-2 space-y-2'>";
        foreach ($link['subpages'] as $sublabel => $sublink) {
          echo "<a href=\"$sublink\" class='block text-sm text-indigo-600 hover:underline'>$sublabel</a>";
        }
        echo "  </div>
              </div>";
      } else {
        $isActive = ($currentPage === $link) ? "text-indigo-900 font-bold" : "text-indigo-700 hover:text-indigo-900";
        echo "<a href=\"$link\" class=\"$isActive font-semibold\">$label</a>";
      }
    }
    ?>
    <!-- Mobile Search -->
    <form action="/search" method="GET" class="flex mt-3">
      <input type="text" name="query" placeholder="Search sermons, news..."
        class="border px-3 py-2 w-full rounded-l focus:ring-2 focus:ring-indigo-400" />
      <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-r hover:bg-indigo-700">Go</button>
    </form>
  </div>
</div>

    </div>
  </header>

  <!-- Main Content -->
  <main class="min-h-screen">
    {{content}}
  </main>

  <!-- Footer -->
  <footer class="text-white pt-8 pb-6 mt-12 bg-indigo-900">
    <div class="container mx-auto px-4 grid grid-cols-1 md:grid-cols-3 gap-8">
      <div>
        <h3 class="text-xl font-bold mb-4">About Us</h3>
        <p class="text-gray-300">AIPCA St. Dominic Church is a place of worship, community, and spiritual growth. Join us as we walk in faith together.</p>
      </div>
      <div>
        <h3 class="text-xl font-bold mb-4">Quick Links</h3>
        <ul class="space-y-2">
          <?php foreach ($pages as $label => $link): ?>
            <li><a href="<?= $link ?>" class="text-gray-300 hover:text-white"><?= $label ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <div>
        <h3 class="text-xl font-bold mb-4">Contact</h3>
        <ul class="space-y-2 text-gray-300">
          <li><i class="fas fa-map-marker-alt mr-2"></i> P.O. Box 2919 Meru-Kenya</li>
          <li><i class="fas fa-phone mr-2"></i> 0710 901376</li>
          <li><i class="fas fa-envelope mr-2"></i> info@aipcastdominic.org</li>
        </ul>
      </div>
    </div>
    <div class="text-center text-gray-400 mt-8 border-t border-gray-700 pt-4">
      &copy; <?= date('Y') ?> AIPCA St. Dominic Church. All rights reserved.
    </div>
  </footer>

  <!-- Scripts -->
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const toggleBtn = document.getElementById('toggleSearch');
      const searchForm = document.getElementById('searchForm');
      const menuToggle = document.getElementById('menuToggle');
      const mobileMenu = document.getElementById('mobileMenu');

      function adjustBodyPadding() {
        const header = document.querySelector('header');
        if (header) {
          document.body.style.paddingTop = `${header.offsetHeight}px`;
        }
      }

      adjustBodyPadding();
      window.addEventListener('resize', adjustBodyPadding);

      // Toggle search dropdown
      toggleBtn?.addEventListener('click', (e) => {
        e.stopPropagation();
        searchForm.classList.toggle('hidden');
      });

      // Close search on outside click
      document.addEventListener('click', (e) => {
        if (!toggleBtn.contains(e.target) && !searchForm.contains(e.target)) {
          searchForm.classList.add('hidden');
        }
      });

      // Toggle mobile menu
      menuToggle?.addEventListener('click', () => {
        mobileMenu.classList.toggle('hidden');
      });
    });
  </script>
</body>
</html>
