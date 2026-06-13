document.addEventListener("livewire:navigated", () => {
    // Small timeout ensures the DOM is fully rendered
    setTimeout(() => {
        if (window.location.hash) {
            const element = document.querySelector(window.location.hash);
            if (element) {
                element.scrollIntoView({ behavior: "smooth" });
            }
        }
    }, 300);
});
