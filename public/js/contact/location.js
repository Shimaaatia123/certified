(() => {
    const clock = document.getElementById('cl-clock');
    const button = document.querySelector('.cl__map button');
    if (!clock || !button) return;

    const tick = () => clock.textContent = new Date().toLocaleTimeString('en-US', {
        timeZone: 'Africa/Cairo', hour: '2-digit', minute: '2-digit', timeZoneName: 'short'
    });
    tick();
    setInterval(tick, 30000);

    button.addEventListener('click', () => {
        const map = document.createElement('iframe');
        map.src = button.dataset.src;
        map.title = button.dataset.title;
        button.replaceWith(map);
    });
})();