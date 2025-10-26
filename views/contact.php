<?php
/**
 * AIPCA St. Dominic Church - Contact Us Page
 * 
 * @var string $title
 * @var array $formData
 * @var array $errors
 */
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($title ?? 'Contact Us - AIPCA St. Dominic Church') ?></title>
  <link rel="stylesheet" href="/css/tailwind.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
</head>

<body class="bg-gray-50 font-sans text-gray-800">

  <!-- HERO SECTION -->
  <section class="relative w-full h-[60vh] bg-cover bg-center"
    style="background-image: url('/assets/img/contact.jpg');">
    <div class="absolute inset-0 bg-black/50 flex flex-col items-center justify-center text-center text-white px-4">
      <h1 class="text-4xl md:text-5xl font-bold mb-3">Contact Us</h1>
      <p class="text-lg md:text-xl max-w-2xl">
        We’d love to hear from you. Reach out with your questions, suggestions, or messages.
      </p>
    </div>
  </section>

  <!-- CONTACT DETAILS -->
  <section class="py-10 px-6 max-w-6xl mx-auto">
    <div class="grid md:grid-cols-3 gap-6 text-center">
      <div class="bg-white p-6 rounded-xl shadow border-t-4 border-blue-600">
        <div class="text-blue-600 text-4xl mb-2">📍</div>
        <h3 class="text-lg font-semibold">Visit Us</h3>
        <p class="text-gray-600 mt-2">AIPCA St. Dominic Church<br>Kariene, Meru, Kenya</p>
      </div>

      <div class="bg-white p-6 rounded-xl shadow border-t-4 border-blue-600">
        <div class="text-blue-600 text-4xl mb-2">📞</div>
        <h3 class="text-lg font-semibold">Call Us</h3>
        <p class="text-gray-600 mt-2">+254 700 123 456</p>
        <p class="text-sm text-gray-500 mt-1">Mon–Fri: 8am – 6pm</p>
      </div>

      <div class="bg-white p-6 rounded-xl shadow border-t-4 border-blue-600">
        <div class="text-blue-600 text-4xl mb-2">📧</div>
        <h3 class="text-lg font-semibold">Email Us</h3>
        <p class="text-gray-600 mt-2">info@aipcadominic.org</p>
        <p class="text-sm text-gray-500 mt-1">We reply within 24 hours</p>
      </div>
    </div>
  </section>

  <!-- FORM + MAP -->
  <section class="py-12 px-6 max-w-6xl mx-auto grid lg:grid-cols-2 gap-10">

    <!-- Contact Form -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-200 p-8">
      <h2 class="text-2xl font-bold text-blue-700 mb-4">Send Us a Message</h2>

      <form id="contactForm" method="POST" class="space-y-5">
        <div class="grid sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium">First Name</label>
            <input id="first_name" type="text" name="first_name" required
              value="<?= htmlspecialchars($formData['first_name'] ?? '') ?>"
              class="w-full border border-gray-300 rounded-md p-2 focus:ring-2 focus:ring-blue-500">
          </div>
          <div>
            <label class="block text-sm font-medium">Last Name</label>
            <input id="last_name" type="text" name="last_name" required
              value="<?= htmlspecialchars($formData['last_name'] ?? '') ?>"
              class="w-full border border-gray-300 rounded-md p-2 focus:ring-2 focus:ring-blue-500">
          </div>
        </div>

        <div>
          <label class="block text-sm font-medium">Email</label>
          <input id="email" type="email" name="email" required
            value="<?= htmlspecialchars($formData['email'] ?? '') ?>"
            class="w-full border border-gray-300 rounded-md p-2 focus:ring-2 focus:ring-blue-500">
        </div>

        <div>
          <label class="block text-sm font-medium">Subject</label>
          <input id="inquiry_type" type="text" name="inquiry_type" required
            value="<?= htmlspecialchars($formData['inquiry_type'] ?? '') ?>"
            class="w-full border border-gray-300 rounded-md p-2 focus:ring-2 focus:ring-blue-500">
        </div>

        <div>
          <label class="block text-sm font-medium">Message</label>
          <textarea id="message" name="message" rows="5" required
            class="w-full border border-gray-300 rounded-md p-2 focus:ring-2 focus:ring-blue-500"><?= htmlspecialchars($formData['message'] ?? '') ?></textarea>
        </div>

        <button id="submitBtn" type="submit"
          class="w-full bg-blue-700 text-white font-semibold py-2 rounded-md hover:bg-blue-800 transition">
          Send Message
        </button>
      </form>
    </div>

    <!-- Google Map -->
    <div class="rounded-xl overflow-hidden shadow-lg border border-gray-200">
      <iframe
        src="https://www.google.com/maps?q=AIPCA+St+Dominic+Church,+Kariene,+Kenya&output=embed"
        width="100%" height="450" allowfullscreen loading="lazy"
        referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
  </section>

  <!-- SOCIAL LINKS -->
  <footer class="py-8 bg-gray-100 text-center">
    <h3 class="text-lg font-semibold mb-4 text-gray-700">Follow Us</h3>
    <div class="flex justify-center gap-4 text-2xl text-blue-700">
      <a href="#" class="hover:text-blue-900">🌐</a>
      <a href="#" class="hover:text-blue-900">📘</a>
      <a href="#" class="hover:text-blue-900">📸</a>
    </div>
  </footer>

  <!-- Scripts -->
  <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
  <script src="/scripts/contacts/contact.js"></script>

</body>
</html>
