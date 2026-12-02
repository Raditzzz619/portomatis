(() => {
    const root = document.documentElement;
    const loader = document.querySelector('[data-intro-loader]');
    if (!loader) {
        root.classList.remove('intro-loading');
        return;
    }

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const startedAt = Number(root.dataset.introStartedAt) || performance.now();
    const minimumDuration = reducedMotion ? 0 : 620;
    const finishLoading = () => {
        const delay = Math.max(0, minimumDuration - (performance.now() - startedAt));
        window.setTimeout(() => {
            root.classList.add('intro-entered');
            if (!reducedMotion) root.classList.add('intro-exiting');
            window.setTimeout(() => {
                loader.remove();
                root.classList.remove('intro-loading', 'intro-exiting');
                delete root.dataset.introStartedAt;
            }, reducedMotion ? 0 : 450);
        }, delay);
    };

    if (document.readyState === 'complete') finishLoading();
    else window.addEventListener('load', finishLoading, { once: true });
})();
