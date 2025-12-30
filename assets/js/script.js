document.addEventListener('DOMContentLoaded', () => {
    // Slider Logic
    const slides = document.querySelectorAll('.slide');
    const prevBtn = document.querySelector('.prev-btn');
    const nextBtn = document.querySelector('.next-btn');
    let currentSlide = 0;

    function showSlide(index) {
        // Wrap around
        if (index >= slides.length) currentSlide = 0;
        else if (index < 0) currentSlide = slides.length - 1;
        else currentSlide = index;

        // Hide all
        slides.forEach(slide => {
            slide.style.display = 'none';
        });

        // Show current
        slides[currentSlide].style.display = 'flex';
    }

    // Initial show
    showSlide(currentSlide);

    // Event Listeners
    if (nextBtn) {
        nextBtn.addEventListener('click', () => {
            showSlide(currentSlide + 1);
        });
    }

    if (prevBtn) {
        prevBtn.addEventListener('click', () => {
            showSlide(currentSlide - 1);
        });
    }

    // Auto Slide
    setInterval(() => {
        showSlide(currentSlide + 1);
    }, 5000);
});
