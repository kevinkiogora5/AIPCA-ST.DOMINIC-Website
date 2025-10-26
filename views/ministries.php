<section class="bg-gray-50 py-16">
  <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-screen-xl">
    <!-- Page Title -->
    <div class="text-center mb-12">
      <h2 class="text-3xl sm:text-4xl font-bold text-indigo-900 mb-3">Church Ministries & Groups</h2>
      <p class="text-gray-600 max-w-2xl mx-auto text-base sm:text-lg">
        Discover our ministries and the various groups that help nurture faith, fellowship, and community service within our church.
      </p>
    </div>

    <!-- Filter Buttons -->
    <div class="flex flex-wrap justify-center gap-3 mb-10">
      <button class="filter-btn active bg-indigo-600 text-white px-5 py-2.5 rounded-full shadow hover:bg-indigo-700 transition" data-ministry="all">All</button>
      <button class="filter-btn bg-gray-200 text-gray-800 px-5 py-2.5 rounded-full hover:bg-indigo-600 hover:text-white transition" data-ministry="youth">Youth Ministry</button>
      <button class="filter-btn bg-gray-200 text-gray-800 px-5 py-2.5 rounded-full hover:bg-indigo-600 hover:text-white transition" data-ministry="women">Women Ministry</button>
      <button class="filter-btn bg-gray-200 text-gray-800 px-5 py-2.5 rounded-full hover:bg-indigo-600 hover:text-white transition" data-ministry="men">Men Ministry</button>
      <button class="filter-btn bg-gray-200 text-gray-800 px-5 py-2.5 rounded-full hover:bg-indigo-600 hover:text-white transition" data-ministry="choir">Choir Ministry</button>
    </div>

    <!-- Groups Grid -->
    <div id="groups-grid" class="grid gap-8 sm:grid-cols-2 lg:grid-cols-3">

      <!-- Youth Ministry Groups -->
      <div class="group-card youth bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-lg transition transform hover:-translate-y-1" data-ministry="youth">
        <img src="/images/groups/youth_fellowship.jpg" alt="Youth Fellowship" class="w-full h-56 object-cover">
        <div class="p-5">
          <h3 class="text-lg font-semibold text-indigo-700 mb-2">Youth Fellowship</h3>
          <p class="text-gray-600 text-sm">A vibrant group empowering young believers through mentorship, worship, and community service.</p>
        </div>
      </div>

      <div class="group-card youth bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-lg transition transform hover:-translate-y-1" data-ministry="youth">
        <img src="/images/groups/youth_choir.jpg" alt="Youth Choir" class="w-full h-56 object-cover">
        <div class="p-5">
          <h3 class="text-lg font-semibold text-indigo-700 mb-2">Youth Choir</h3>
          <p class="text-gray-600 text-sm">A musical group nurturing talent and leading praise sessions during youth services and events.</p>
        </div>
      </div>

      <!-- Women Ministry Groups -->
      <div class="group-card women bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-lg transition transform hover:-translate-y-1" data-ministry="women">
        <img src="/images/groups/mothers_union.jpg" alt="Mothers Union" class="w-full h-56 object-cover">
        <div class="p-5">
          <h3 class="text-lg font-semibold text-indigo-700 mb-2">Mothers’ Union</h3>
          <p class="text-gray-600 text-sm">A supportive community of Christian women committed to nurturing families and faith growth.</p>
        </div>
      </div>

      <div class="group-card women bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-lg transition transform hover:-translate-y-1" data-ministry="women">
        <img src="/images/groups/women_prayer_group.jpg" alt="Women Prayer Group" class="w-full h-56 object-cover">
        <div class="p-5">
          <h3 class="text-lg font-semibold text-indigo-700 mb-2">Women Prayer Group</h3>
          <p class="text-gray-600 text-sm">A fellowship of women dedicated to intercession, worship, and community outreach.</p>
        </div>
      </div>

      <!-- Men Ministry Groups -->
      <div class="group-card men bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-lg transition transform hover:-translate-y-1" data-ministry="men">
        <img src="/images/groups/men_fellowship.jpg" alt="Men Fellowship" class="w-full h-56 object-cover">
        <div class="p-5">
          <h3 class="text-lg font-semibold text-indigo-700 mb-2">Men Fellowship</h3>
          <p class="text-gray-600 text-sm">A group focusing on spiritual growth and leadership development among men in the church.</p>
        </div>
      </div>

      <!-- Choir Ministry Groups -->
      <div class="group-card choir bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-lg transition transform hover:-translate-y-1" data-ministry="choir">
        <img src="/images/groups/main_choir.jpg" alt="Main Choir" class="w-full h-56 object-cover">
        <div class="p-5">
          <h3 class="text-lg font-semibold text-indigo-700 mb-2">Main Choir</h3>
          <p class="text-gray-600 text-sm">The main worship team leading the congregation in praise and worship during Sunday services.</p>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- JavaScript for Filtering with Smooth Animation -->
<script>
  document.addEventListener("DOMContentLoaded", () => {
    const filterButtons = document.querySelectorAll(".filter-btn");
    const groupCards = document.querySelectorAll(".group-card");

    filterButtons.forEach((btn) => {
      btn.addEventListener("click", () => {
        const selected = btn.getAttribute("data-ministry");

        // Update button styles
        filterButtons.forEach((b) =>
          b.classList.remove("bg-indigo-600", "text-white", "active")
        );
        btn.classList.add("bg-indigo-600", "text-white");

        // Filter with fade effect
        groupCards.forEach((card) => {
          if (selected === "all" || card.dataset.ministry === selected) {
            card.style.display = "block";
            card.style.opacity = 0;
            setTimeout(() => {
              card.style.transition = "opacity 0.5s ease-in";
              card.style.opacity = 1;
            }, 100);
          } else {
            card.style.transition = "opacity 0.3s ease-out";
            card.style.opacity = 0;
            setTimeout(() => (card.style.display = "none"), 300);
          }
        });
      });
    });
  });
</script>
