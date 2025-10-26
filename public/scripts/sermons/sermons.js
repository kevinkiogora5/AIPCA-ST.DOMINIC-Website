$(document).ready(function () {
    console.log("✅ Sermons JS initialized.");

    // Function to show Toast notifications (like your news page)
    function showToast(message, success = true) {
        Toastify({
            text: message,
            duration: 3000,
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

    // Check if any sermon cards exist
    if ($(".grid .bg-white").length > 0) {
        console.log("✅ Sermons loaded successfully.");
    } else {
        showToast("No sermons available at the moment.", false);
    }

    // Hover animation effect (exactly like News page)
    $(".grid .bg-white").hover(
        function () {
            $(this).addClass("scale-[1.02] shadow-lg transition-transform duration-300");
        },
        function () {
            $(this).removeClass("scale-[1.02]");
        }
    );

    // Click animation before opening YouTube link (exactly like News page)
    $(".grid .bg-white").on("click", function (e) {
        const link = $(this).find("a").attr("href");
        if (link) {
            showToast("Opening sermon...", true);
            setTimeout(() => {
                window.open(link, "_blank");
            }, 500); // same short delay as News page
        }
        e.preventDefault();
    });
});
