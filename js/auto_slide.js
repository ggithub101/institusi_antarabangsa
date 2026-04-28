document.addEventListener('DOMContentLoaded', () => {
    let current = 0;

    function goToSlide(index) {
        document.querySelectorAll('.img-slider')[current].classList.remove('active');
        document.querySelectorAll('.dot')[current].classList.remove('active');

        current = index;
        document.querySelectorAll('.img-slider')[current].classList.add('active');
        document.querySelectorAll('.dot')[current].classList.add('active');
    }

    setInterval(() => {
        goToSlide((current + 1) % 5);
    }, 5000);

    // Make goToSlide accessible to onclick in HTML
    window.goToSlide = goToSlide;
});