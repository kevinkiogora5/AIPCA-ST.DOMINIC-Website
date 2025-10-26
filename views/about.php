<!-- Hero / About Banner -->
<section class="relative min-h-[530px] bg-cover bg-center w-full" 
  style="background-image: url('/assets/img/church-bg.jpg');">
  <div class="absolute inset-0 bg-black/50"></div> <!-- Dark overlay -->
  
  <div class="relative z-10 flex items-center justify-center h-full px-4">
    <div class="bg-white/10 backdrop-blur-md p-6 sm:p-10 rounded-2xl shadow-2xl max-w-4xl text-center w-full border border-white/20 text-white animate-fade-in">

      <h3 class="text-3xl sm:text-5xl font-bold text-indigo-200 mb-6">
        About AIPCA St. Dominic Church
      </h3>
      <p class="text-gray-100 text-sm sm:text-base leading-relaxed mb-6">
        AIPCA St. Dominic is a vibrant community of faith committed to spreading the 
        gospel of Jesus Christ, nurturing spiritual growth, and serving our members 
        and the larger community with love and compassion. <br><br>
        Since its foundation, the church has been a place of worship, fellowship, and 
        service — where families gather to grow in faith and impact society positively.
      </p>

      <!-- Vision & Mission -->
      <div class="grid sm:grid-cols-2 gap-6 mt-6">
        <!-- Vision -->
        <div class="p-4 bg-white/20 rounded-xl shadow-md animate-slide-up" style="--index: 1;">
          <h4 class="flex items-center justify-center text-lg sm:text-xl font-semibold text-indigo-200 mb-2">
            <svg class="w-6 h-6 mr-2 text-indigo-200" fill="none" stroke="currentColor" 
              viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
            </svg>
            Our Vision
          </h4>
          <p class="text-gray-100 text-sm sm:text-base">
            To be a Christ-centered church that transforms lives through worship, 
            discipleship, and service to the community.
          </p>
        </div>

        <!-- Mission -->
        <div class="p-4 bg-white/20 rounded-xl shadow-md animate-slide-up" style="--index: 2;">
          <h4 class="flex items-center justify-center text-lg sm:text-xl font-semibold text-indigo-200 mb-2">
            <svg class="w-6 h-6 mr-2 text-indigo-200" fill="none" stroke="currentColor" 
              viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            Our Mission
          </h4>
          <p class="text-gray-100 text-sm sm:text-base">
            To proclaim the gospel of Jesus Christ, nurture spiritual growth, and 
            serve our members and community with love and compassion.
          </p>
        </div>
      </div>
    </div>
  </div>
</section>


<!-- Timeline Section -->
<section class="py-12 bg-white relative">
  <div class="container mx-auto px-4 relative">

    <!-- Vertical Timeline Line -->
    <div class="timeline-vertical-axis hidden md:block"></div>

    <!-- Section Title -->
    <div class="text-center mb-10">
      <h2 class="text-4xl font-bold text-indigo-900">Our Journey of Faith</h2>
      <p class="text-gray-600 mt-2">A timeline of God’s faithfulness in building our church</p>
    </div>

    <!-- Timeline Items -->
    <div class="space-y-12 relative">

      <!-- Timeline Item 1 -->
      <div class="timeline-milestone md:flex md:items-center relative animate-slide-up" style="--index: 1;">
        <div class="md:w-1/2 md:pr-8 text-right">
          <h2 class="text-2xl font-bold text-indigo-800">2000</h2>
        </div>
        <div class="md:w-1/2 bg-gray-50 p-6 rounded-xl shadow-lg mt-6 md:mt-0">
          <img src="/assets/img/foundation.jpg" alt="Church foundation" class="w-full h-64 object-cover rounded-lg mb-4">
          <h3 class="text-xl font-semibold mb-2 text-gray-900">The Foundation</h3>
          <p class="text-gray-700">The church was founded as a small fellowship of believers with a shared vision to 
          establish a place of worship and community for the faithful.</p>
        </div>
      </div>

      <!-- Timeline Item 2 -->
      <div class="timeline-milestone md:flex md:flex-row-reverse md:items-center relative animate-slide-up" style="--index: 2;">
        <div class="md:w-1/2 md:pl-8 text-left">
          <h2 class="text-2xl font-bold text-indigo-800">2010</h2>
        </div>
        <div class="md:w-1/2 bg-gray-50 p-6 rounded-xl shadow-lg mt-6 md:mt-0">
          <img src="/assets/img/construction.jpg" alt="Church construction" class="w-full h-64 object-cover rounded-lg mb-4">
          <h3 class="text-xl font-semibold mb-2 text-gray-900">Growth and Construction</h3>
          <p class="text-gray-700">With growing membership, the church began construction of a permanent sanctuary 
          to serve as a home for worship, fellowship, and ministry.</p>
        </div>
      </div>

      <!-- Timeline Item 3 -->
      <div class="timeline-milestone md:flex md:items-center relative animate-slide-up" style="--index: 3;">
        <div class="md:w-1/2 md:pr-8 text-right">
          <h2 class="text-2xl font-bold text-indigo-800">2025</h2>
        </div>
        <div class="md:w-1/2 bg-gray-50 p-6 rounded-xl shadow-lg mt-6 md:mt-0">
          <img src="/assets/img/current.jpg" alt="Church today" class="w-full h-64 object-cover rounded-lg mb-4">
          <h3 class="text-xl font-semibold mb-2 text-gray-900">Today</h3>
          <p class="text-gray-700">Today, AIPCA St. Dominic Church is a thriving community of believers — worshiping, 
          serving, and impacting lives through the power of Christ’s love.</p>
        </div>
      </div>

    </div>
  </div>
</section>


<!-- Fonts & Animations -->
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
<style>
  body { font-family: 'Montserrat', sans-serif; }

  /* Animations */
  @keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
  }
  @keyframes slideUp {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
  }
  .animate-fade-in { animation: fadeIn 1s ease-out forwards; }
  .animate-slide-up { animation: slideUp 0.8s ease-out forwards; animation-delay: calc(var(--index) * 0.2s); }

  /* Timeline line */
  .timeline-vertical-axis {
    position: absolute;
    left: 50%;
    top: 0;
    width: 4px;
    height: 100%;
    background: linear-gradient(to bottom, #1e3a8a, #6366f1);
    transform: translateX(-50%);
    z-index: 0;
    border-radius: 2px;
  }
</style>
