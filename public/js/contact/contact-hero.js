(() => {
    const path = document.querySelector('.ch__wave path');
    const ball = document.querySelector('.ch__ball');
    if (!path || !ball || matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    const length = path.getTotalLength();
    const move = (time) => {
        const t = 0.01 + 0.98 * (1 - Math.cos(time / 1600)) / 2;
        const point = path.getPointAtLength(length * t);
        ball.style.left = `${point.x / 12}%`;
        ball.style.top = `${point.y}px`;
        requestAnimationFrame(move);
    };
    requestAnimationFrame(move);
})();