$(document).ready(function () {
    console.log("✅ Gallery JS initialized (hover + lightbox)");

    const lightbox = $("#lightbox");
    const lightboxImg = $("#lightbox-img");

    // 🟢 Toast notification helper (for smooth messages)
    function showToast(message, success = true) {
        Toastify({
            text: message,
            duration: 2000,
            close: true,
            gravity: "top",
            position: "center",
            stopOnFocus: true,
            style: {
                background: success ? "#22c55e" : "#ef4444",
                position: "fixed",
                top: "50%",
                left: "50%",
                transform: "translate(-50%, -50%)",
                zIndex: 9999
            }
        }).showToast();
    }

    // 🖼️ Smooth hover animation on gallery cards
    $(".grid .bg-white").hover(
        function () {
            $(this).addClass("scale-[1.02] shadow-lg transition-transform duration-300");
        },
        function () {
            $(this).removeClass("scale-[1.02] shadow-lg transition-transform duration-300");
        }
    );

    // 🪟 Open lightbox when a gallery item is clicked
    $(".grid .bg-white").on("click", function () {
        const imgSrc = $(this).find("img").attr("src");
        lightboxImg.attr("src", encodeURI(imgSrc)); // ✅ Ensures proper encoding for long filenames
        lightbox.removeClass("hidden").addClass("flex");
        showToast("Image Preview", true);
    });

    // ❌ Close lightbox when clicking outside the image or on close button
    lightbox.on("click", function (e) {
        if ($(e.target).is(lightbox) || $(e.target).is("button")) {
            lightbox.addClass("hidden").removeClass("flex");
            lightboxImg.attr("src", "");
        }
    });
});
