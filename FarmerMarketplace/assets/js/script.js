// ==========================================
// FARMER MARKETPLACE - INTERACTIVE EFFECTS
// ==========================================

document.addEventListener("DOMContentLoaded", function () {

    // Reveal elements when they enter the screen
    const revealElements = document.querySelectorAll(
        ".product-card, .feature-card, .step, .stat-card"
    );

    const observer = new IntersectionObserver(
        function (entries) {

            entries.forEach(function (entry) {

                if (entry.isIntersecting) {
                    entry.target.classList.add("show");
                }

            });

        },
        {
            threshold: 0.15
        }
    );

    revealElements.forEach(function (element) {
        element.classList.add("reveal");
        observer.observe(element);
    });


    // Smooth button interaction
    const buttons = document.querySelectorAll(".btn");

    buttons.forEach(function (button) {

        button.addEventListener("mouseenter", function () {
            button.style.transform = "translateY(-3px)";
        });

        button.addEventListener("mouseleave", function () {
            button.style.transform = "";
        });

    });


    // AI typing animation
    const aiInput = document.querySelector(".ai-input");

    if (aiInput) {

        const messages = [
            "Ask AI about your produce...",
            "Try: What price for tomatoes?",
            "Try: Is demand high for onions?",
            "Try: Suggest a selling price..."
        ];

        let index = 0;

        setInterval(function () {

            index++;

            if (index >= messages.length) {
                index = 0;
            }

            const button = aiInput.querySelector("button");

            aiInput.childNodes[0].textContent =
                messages[index] + " ";

        }, 2500);
    }

});