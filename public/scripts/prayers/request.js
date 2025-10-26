$(document).ready(function () {
    const form = $("#prayerRequest");
    const submitBtn = form.find("button[type=submit]");
    const shareModal = $("#shareModal");
    const closeShareModal = $("#closeShareModal");
    const copyLinkBtn = $("#copyLink");
    const shareWhatsApp = $("#shareWhatsApp");
    const shareFacebook = $("#shareFacebook");
    let currentShareLink = "";

    // ---------------------------------
    // 🌟 Emoji mapping (alias ↔ emoji)
    // ---------------------------------
    const emojiMap = {
        "pray_hands": "🙏",
        "heart": "❤️",
        "angel": "😇",
        "fire": "🔥"
    };

    // -----------------------------
    // 🌟 Toast Utility
    // -----------------------------
    function showToast(message, success = true) {
        Toastify({
            text: message,
            duration: 3000,
            close: true,
            gravity: "top",
            position: "center",
            style: {
                background: success
                    ? "linear-gradient(135deg, #16a34a, #22c55e)"
                    : "linear-gradient(135deg, #ef4444, #dc2626)",
            },
        }).showToast();
    }

    // -----------------------------
    // 🕊️ Submit Prayer Request
    // -----------------------------
    form.on("submit", function (e) {
        e.preventDefault();
        submitBtn.prop("disabled", true).html(`<span class="animate-pulse">Submitting...</span>`);

        const data = {
            first_name: $("#firstName").val().trim(),
            last_name: $("#lastName").val().trim(),
            email: $("#email").val().trim(),
            church_name: $("#churchName").val().trim(),
            type: $("#type").val(),
            message: $("#message").val().trim(),
        };

        $.ajax({
            url: "/prayers/submit",
            method: "POST",
            data: data,
            success: function (res) {
                showToast(res.message || "🙏 Your prayer has been submitted!");
                form[0].reset();
                loadPrayersInitial(); // Updated to initial load function
            },
            error: function (xhr) {
                const msg = xhr.responseJSON?.message || "Something went wrong while submitting.";
                showToast(msg, false);
            },
            complete: function () {
                submitBtn.prop("disabled", false).text("Submit Prayer");
            },
        });
    });

    // -----------------------------
    // 🙏 Load Public Prayers (Initial Load - Renders HTML)
    // -----------------------------
    function loadPrayersInitial() {
        $.get("/prayers/public", function (data) {
            const container = $("#publicPrayers");
            container.empty();

            if (!data.length) {
                container.html(`<p class="text-center text-gray-500">No public prayers yet. Be the first 🙏</p>`);
                return;
            }

            data.forEach((prayer) => {
                // CRITICAL CHANGE: Added 'hidden' class here to hide the comments section by default.
                const prayerHtml = `
                    <div class="bg-white shadow-md border border-gray-200 rounded-2xl p-6 transition hover:shadow-lg" data-prayer-id="${prayer.id}">
                        <div class="flex items-center gap-3 mb-2">
                            <img src="/assets/img/aipca.webp" alt="avatar" class="w-10 h-10 rounded-full object-cover border border-gray-200">
                            <div>
                                <h3 class="font-semibold text-gray-800">
                                    ${escapeHtml(prayer.first_name)} ${escapeHtml(prayer.last_name || "")}
                                </h3>
                                ${prayer.church_name ? `<p class="text-xs text-amber-700 italic">${escapeHtml(prayer.church_name)}</p>` : ""}
                                <p class="text-xs text-gray-500">${formatDate(prayer.created_at)}</p>
                            </div>
                        </div>

                        <p class="text-gray-700 mb-3 leading-relaxed whitespace-pre-line">${escapeHtml(prayer.message)}</p>

                        <div class="flex items-center justify-between text-gray-600">
                            <div class="flex items-center gap-5">
                                <!-- Reactions -->
                                <div class="flex gap-3 items-center reaction-group">
                                    ${Object.entries(emojiMap).map(([alias, emoji]) => `
                                        <button class="reaction-btn text-xl flex items-center gap-1 hover:scale-125 transition"
                                            data-prayer-id="${prayer.id}" data-reaction="${alias}">
                                            ${emoji} <span class="reaction-count" data-type="${alias}">${prayer.reactions_by_type?.[alias] ?? 0}</span>
                                        </button>
                                    `).join("")}
                                </div>

                                <!-- Comments -->
                                <button class="comment-toggle-btn flex items-center gap-1 hover:text-amber-700 transition" data-id="${prayer.id}">
                                    💬 <span class="comment-count">${prayer.comments || 0}</span>
                                </button>
                            </div>

                            <!-- Share -->
                            <button class="share-btn flex items-center gap-1 hover:text-amber-700 transition" data-id="${prayer.id}">
                                🔗 Share
                            </button>
                        </div>

                        <!-- Comments Section - Now has the 'hidden' class. -->
                        <div class="comments mt-2 hidden" id="comments-${prayer.id}" data-loaded="false"> 
                            <div class="existing-comments space-y-2 mb-3" id="comments-list-${prayer.id}"></div>
                            <div class="bg-gray-50 border border-gray-200 rounded-xl p-4">
                                <div class="grid sm:grid-cols-2 gap-3 mb-3">
                                    <input type="text" placeholder="Your Name"
                                        class="comment-name w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition"
                                        data-id="${prayer.id}">
                                    <input type="text" placeholder="Church / Parish (optional)"
                                        class="comment-church w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition"
                                        data-id="${prayer.id}">
                                </div>
                                <div class="flex space-x-2">
                                    <input type="text" placeholder="Write a comment..."
                                        class="comment-input w-full border border-gray-300 rounded-full px-4 py-2 text-sm focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition"
                                        data-id="${prayer.id}">
                                    <button class="post-comment bg-amber-600 hover:bg-amber-700 text-white px-5 py-2 rounded-full text-sm font-medium transition"
                                        data-id="${prayer.id}">Send</button>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
                container.append(prayerHtml);
                
                // Removed the loadComments(prayer.id) call here. It will now be loaded on click.
                
                // We use fetchAndDisplayInitialReactions to ensure the client-side state is accurate on load
                fetchAndDisplayInitialReactions(prayer.id); 
            });
            // After initial load, start polling for updates
            startPolling();
        });
    }

    // 🔄 REAL-TIME SIMULATION: Function to refresh only the counts and comments
    function refreshWallData() {
        // Iterate over every currently displayed prayer
        $('#publicPrayers > div[data-prayer-id]').each(function() {
            const prayerId = $(this).data('prayer-id');
            // Update reactions
            fetchAndDisplayInitialReactions(prayerId);
            
            // CRITICAL CHANGE: Only load comments during polling if the section is currently visible
            const commentsSection = $(`#comments-${prayerId}`);
            if (!commentsSection.hasClass("hidden")) {
                loadComments(prayerId); 
            }
        });
    }

    // ⏱️ Start Polling
    let pollInterval;
    function startPolling() {
        if (pollInterval) clearInterval(pollInterval);
        // Poll every 10 seconds (10000 ms) for updates from other users
        pollInterval = setInterval(refreshWallData, 10000); 
    }
    
    // -----------------------------
    // 💖 Reactions System
    // -----------------------------

    /**
     * Updates the reaction count display on the UI for a specific prayer.
     * This is used for both real-time updates and initial loading.
     * @param {number} prayerId The ID of the prayer.
     * @param {Object<string, number>} reactions A map of reaction alias to count.
     */
    function updateReactionCounts(prayerId, reactions) {
        if (reactions) {
            Object.entries(reactions).forEach(([alias, count]) => {
                const $target = $(`[data-prayer-id='${prayerId}'] .reaction-count[data-type='${alias}']`);
                $target.text(count);
            });
        } else {
            console.log(`[Reactions Debug] Warning: Reactions data was null or undefined for Prayer ID ${prayerId}.`);
        }
    }

    /**
     * Fetches reaction data from the dedicated endpoint and updates the UI.
     * Used specifically for initial page load and polling to ensure counts are correct.
     * @param {number} prayerId The ID of the prayer.
     */
    function fetchAndDisplayInitialReactions(prayerId) {
        $.get(`/prayers/${prayerId}/reactions`, function (res) {
            if (res.success && res.reactions) {
                // This is used for polling and initial load
                updateReactionCounts(prayerId, res.reactions);
            }
        });
    }

    $(document).on("click", ".reaction-btn", function () {
        const btn = $(this);
        const prayerId = btn.data("prayer-id");
        const reactionAlias = btn.data("reaction"); // send string alias (not emoji)
        const emoji = emojiMap[reactionAlias];

        // Disable all reaction buttons for this prayer briefly to prevent rapid clicking
        $(`[data-prayer-id='${prayerId}'] .reaction-btn`).prop("disabled", true); 

        $.ajax({
            url: `/prayers/${prayerId}/react`,
            method: "POST",
            contentType: "application/json",
            data: JSON.stringify({ reaction: reactionAlias }),
            success: function (res) {
                if (res.success) {
                    showReactionBurst(emoji, btn);
                    // Instant update using the fresh data returned from the POST request
                    updateReactionCounts(prayerId, res.reactions);
                } else {
                    showToast(res.message || "Failed to react", false); // Use res.message
                }
            },
            error: function () {
                showToast("Error adding reaction", false);
            },
            complete: function () {
                // Re-enable all reaction buttons
                $(`[data-prayer-id='${prayerId}'] .reaction-btn`).prop("disabled", false); 
            },
        });
    });

    // 🎆 Small visual burst
    function showReactionBurst(emoji, target) {
        const el = $(`<span class="absolute text-2xl">${emoji}</span>`);
        $("body").append(el);
        const offset = target.offset();
        el.css({ top: offset.top - 10, left: offset.left, position: "absolute", opacity: 1 });
        el.animate({ top: offset.top - 80, opacity: 0 }, 800, () => el.remove());
    }

    // -----------------------------
    // 💬 Comments System
    // -----------------------------
    
    // UPDATED: Only load comments if the section is being revealed for the first time.
    $(document).on("click", ".comment-toggle-btn", function () {
        const prayerId = $(this).data("id");
        const commentsSection = $(`#comments-${prayerId}`);
        const isLoaded = commentsSection.data("loaded");

        // If the section is currently hidden AND we haven't loaded the comments yet, load them.
        if (commentsSection.hasClass("hidden") && !isLoaded) {
            loadComments(prayerId);
            // Mark as loaded so we don't fetch it again during subsequent toggles (unless polling refreshes it)
            commentsSection.data("loaded", true); 
        }
        
        // This toggles the 'hidden' class, showing or hiding the section.
        commentsSection.toggleClass("hidden"); 
    });

    $(document).on("click", ".post-comment", function () {
        const prayerId = $(this).data("id");
        const nameInput = $(`.comment-name[data-id='${prayerId}']`);
        const churchInput = $(`.comment-church[data-id='${prayerId}']`);
        const textInput = $(`.comment-input[data-id='${prayerId}']`);

        const name = nameInput.val().trim() || "Anonymous";
        const church = churchInput.val().trim();
        const text = textInput.val().trim();
        const container = $(`#comments-list-${prayerId}`);

        if (!text) {
            showToast("Comment cannot be empty.", false);
            return;
        }

        const sendButton = $(this);
        sendButton.prop('disabled', true).text('Sending...');

        $.ajax({
            url: `/prayers/${prayerId}/comment`,
            method: "POST",
            // The controller expects user_name and church_name as keys, not commenter_name
            data: { user_name: name, church_name: church, comment: text },
            success: function (res) {
                if (res.success) {
                    const c = res.comment;
                    // Use the keys returned by the service/controller
                    const churchDisplay = c.church_name ? ` — ${escapeHtml(c.church_name)}` : ""; 
                    
                    // Prepend new comment to the list
                    // NOTE: Since the section is already open, the comment is immediately visible.
                    container.prepend(
                        `<div class="text-gray-700 text-sm animate-fadeIn">
                            <span class="font-semibold">${escapeHtml(c.user_name)}${churchDisplay}</span>: ${escapeHtml(c.comment)}
                        </div>`
                    );
                    textInput.val(""); // Clear input as requested
                    showToast("Comment posted!");
                    
                    // Update comment count
                    const countEl = $(`.comment-toggle-btn[data-id='${prayerId}'] .comment-count`);
                    countEl.text(parseInt(countEl.text()) + 1);
                } else showToast(res.message || "Failed to post comment", false); // Corrected to use res.message
            },
            error: function () {
                showToast("Error posting comment!", false);
            },
            complete: function() {
                sendButton.prop('disabled', false).text('Send');
            }
        });
    });

    function loadComments(prayerId) {
        $.get(`/prayers/${prayerId}/comments`, function (res) {
            if (!res.success) {
                console.error("Failed to load comments:", res.message);
                return;
            }
            const comments = res.comments;
            const container = $(`#comments-list-${prayerId}`);
            container.empty();

            if (comments.length === 0) {
                 container.html(`<p class="text-xs text-gray-500 italic">No one has commented yet. Be the first!</p>`);
            } else {
                comments.forEach((c) => {
                    // Note: The structure of the comment object returned by the service/model needs to be checked.
                    // Assuming the data fetched directly from the database (via service/controller) uses model properties like 'commenter_name' and 'comment'.
                    const commenterName = c.commenter_name || c.user_name || 'Anonymous';
                    const commentText = c.comment;
                    const churchDisplay = c.church_name ? ` — ${escapeHtml(c.church_name)}` : "";
                    container.append(
                        `<div class="text-gray-700 text-sm">
                            <span class="font-semibold">${escapeHtml(commenterName)}${churchDisplay}</span>: ${escapeHtml(commentText)}
                        </div>`
                    );
                });
            }
            // CRITICAL FIX: Ensure comment count is accurate after loading 
            $(`.comment-toggle-btn[data-id='${prayerId}'] .comment-count`).text(comments.length);
        });
    }

    // -----------------------------
    // 🔗 Share Modal
    // -----------------------------
    $(document).on("click", ".share-btn", function () {
        const prayerId = $(this).data("id");
        currentShareLink = `${window.location.origin}/prayers/${prayerId}`;
        shareModal.removeClass("hidden").hide().fadeIn(200);
    });

    closeShareModal.on("click", () => shareModal.fadeOut(200, () => shareModal.addClass("hidden")));
    $(document).on("click", (e) => {
        if ($(e.target).is("#shareModal")) closeShareModal.click();
    });

    copyLinkBtn.on("click", () => {
        // Use document.execCommand('copy') for better compatibility in iFrames
        const textarea = document.createElement('textarea');
        textarea.value = currentShareLink;
        document.body.appendChild(textarea);
        textarea.select();
        document.execCommand('copy');
        document.body.removeChild(textarea);
        showToast("Link copied!", true);
    });

    shareWhatsApp.on("click", () => {
        window.open(`https://wa.me/?text=${encodeURIComponent(currentShareLink)}`, "_blank");
    });

    shareFacebook.on("click", () => {
        window.open(`https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(currentShareLink)}`, "_blank");
    });

    // -----------------------------
    // Helpers
    // -----------------------------
    function escapeHtml(text) {
        return text ? text.replace(/[&<>"']/g, (m) => ({
            "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#039;"
        }[m])) : "";
    }

    function formatDate(dateStr) {
        const date = new Date(dateStr);
        return date.toLocaleString(undefined, { dateStyle: "medium", timeStyle: "short" });
    }

    // Initial load
    loadPrayersInitial();
});
