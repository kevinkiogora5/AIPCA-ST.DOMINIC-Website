// contact.js

$(document).ready(function () {
    const form = $("#contactForm");
    const submitBtn = $("#submitBtn");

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

    form.on("submit", function (e) {
        e.preventDefault(); // ✅ prevent page reload

        submitBtn.prop("disabled", true).text("Sending...");

        const data = {
            first_name: $("#first_name").val().trim(),
            last_name: $("#last_name").val().trim(),
            email: $("#email").val().trim(),
            inquiry_type: $("#inquiry_type").val().trim(),
            message: $("#message").val().trim(),
        };

        $.ajax({
            url: "/contact/submit", // Your backend endpoint
            method: "POST",
            data: data,
            success: function (response) {
                showToast(response.message || "Message sent successfully!");
                form[0].reset();
            },
            error: function (xhr) {
                let msg = "Something went wrong. Please try again.";
                if (xhr.responseJSON && xhr.responseJSON.error) {
                    msg = xhr.responseJSON.error;
                }
                showToast(msg, false);
            },
            complete: function () {
                submitBtn.prop("disabled", false).text("Send Message");
            },
        });
    });
});
