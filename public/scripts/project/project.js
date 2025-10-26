$(document).ready(function () {
    // ✅ Toast notification function
    function showToast(message, success = true) {
        Toastify({
            text: message,
            duration: 3000,
            close: true,
            gravity: "top",
            position: "center",
            stopOnFocus: true,
            style: {
                background: success ? "#16a34a" : "#dc2626",
                position: "fixed",
                top: "50%",
                left: "50%",
                transform: "translate(-50%, -50%)",
                zIndex: 9999
            }
        }).showToast();
    }

    // ✅ Log or notify when projects load
    if ($(".container .bg-white").length > 0) {
        console.log("✅ Church projects loaded successfully.");
    } else {
        showToast("No ongoing church projects available at the moment.", false);
    }

    // ✅ Add smooth hover animations to project cards
    $(".bg-white").hover(
        function () {
            $(this)
                .addClass("scale-[1.01] shadow-2xl transition-transform duration-300 ease-in-out")
                .css("transform", "scale(1.01)");
        },
        function () {
            $(this)
                .removeClass("scale-[1.01] shadow-2xl")
                .css("transform", "scale(1)");
        }
    );

    // ✅ Thumbnail hover - highlight image
    $(".group img").on("mouseenter", function () {
        $(this).addClass("ring-2 ring-indigo-500 transition duration-300");
    }).on("mouseleave", function () {
        $(this).removeClass("ring-2 ring-indigo-500");
    });

    // ✅ Click on "View Project Details" - show loading message before redirect
    $(".bg-white a").on("click", function (e) {
        e.preventDefault();
        const link = $(this);
        showToast("Loading project details...", true);

        setTimeout(() => {
            window.location.href = link.attr("href");
        }, 600);
    });

    // ✅ Optional: Smooth scroll animation on load
    $("html, body").hide().fadeIn(600);

    // ✅ Optional: Animate progress bar filling
    $(".bg-indigo-600").each(function () {
        const bar = $(this);
        const width = bar.css("width");
        bar.css("width", "0");
        setTimeout(() => {
            bar.animate({ width: width }, 1000);
        }, 300);
    });
});
