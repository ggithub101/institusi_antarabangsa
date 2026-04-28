document.querySelectorAll('.box-number h1').forEach(function(el) {
    const target = parseInt(el.textContent);
    let current = 0;
    const step = target / 60;

    const timer = setInterval(() => {
        current += step;
        if (current >= target) {
            el.textContent = target;
            clearInterval(timer);
        } else {
            el.textContent = Math.floor(current);
        }
    }, 16);
});