const reel = document.querySelector('.cover-reel');
const slides = [...reel.querySelectorAll('img')];
const controls = reel.querySelector('.reel-controls');
const reducedMotion = matchMedia('(prefers-reduced-motion: reduce)');
let active = 0;
let timer;

function advance(step) {
    slides[active].hidden = true;
    active = (active + step + slides.length) % slides.length;
    slides[active].hidden = false;
}

function schedule() {
    clearInterval(timer);
    if (!reducedMotion.matches && !document.hidden) timer = setInterval(() => advance(1), 6000);
}

controls.hidden = false;
controls.querySelectorAll('[data-step]').forEach(button => {
    button.addEventListener('click', () => {
        advance(Number(button.dataset.step));
        schedule();
    });
});
reducedMotion.addEventListener('change', schedule);
document.addEventListener('visibilitychange', schedule);
schedule();

// Reveal each craft and story detail when it enters the viewport.
if ('IntersectionObserver' in window && !reducedMotion.matches) {
    const observer = new IntersectionObserver(entries => {
        const visible = entries.filter(entry => entry.isIntersecting);
        visible.forEach((entry, index) => {
            entry.target.style.setProperty('--rise-delay', Math.min(index, 3) * 100 + 'ms');
            entry.target.classList.add('rise-into-view');
            observer.unobserve(entry.target);
        });
    }, {threshold: 0.16});
    document.querySelectorAll('#craft-title, .craft-tiles a, .market-story img, #story-title, .market-story p, .story-points li, .market-story a').forEach(item => observer.observe(item));
}
