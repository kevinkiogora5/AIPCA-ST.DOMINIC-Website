$(document).ready(function () {
    // Function to show nice Toast notifications (same style as contact page)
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

    // Optional: Display info toast when page loads
    if ($(".grid .bg-white").length > 0) {
        console.log("✅ Church news loaded successfully.");
    } else {
        showToast("No church news available at the moment.", false);
    }

    // Add hover animation effect using JS (extra smoothness)
    $(".grid .bg-white").hover(
        function () {
            $(this).addClass("scale-[1.02] shadow-lg transition-transform duration-300");
        },
        function () {
            $(this).removeClass("scale-[1.02]");
        }
    );

    // Optional: When a user clicks a news title, show loading indicator before redirect
    $(".grid a").on("click", function (e) {
        const link = $(this);
        showToast("Opening article...", true);
        setTimeout(() => {
            window.location.href = link.attr("href");
        }, 500); // short delay for smooth feel
        e.preventDefault();
    });
});
