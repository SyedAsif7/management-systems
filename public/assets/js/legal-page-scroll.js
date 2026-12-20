(function () {
    var documentContent = document.querySelector('.legal-page__document');

    if (documentContent && 'IntersectionObserver' in window) {
        var observer = new IntersectionObserver(function (entries, currentObserver) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    currentObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.08 });

        document.documentElement.classList.add('legal-page-animations');

        Array.prototype.forEach.call(documentContent.children, function (block) {
            observer.observe(block);
        });
    }

    var navigation = document.querySelector('.legal-page__navigation');

    if (!navigation || typeof window.matchMedia !== 'function') {
        return;
    }

    var mobileViewport = window.matchMedia('(max-width: 767.98px)');

    if (mobileViewport.matches) {
        navigation.open = false;
    }

    Array.prototype.forEach.call(navigation.querySelectorAll('a[href^="#"]'), function (link) {
        link.addEventListener('click', function (event) {
            var target = document.getElementById(link.hash.slice(1));

            if (!target) {
                return;
            }

            event.preventDefault();
            navigation.open = false;
            window.history.pushState(null, '', link.hash);

            window.requestAnimationFrame(function () {
                target.scrollIntoView({
                    behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth',
                    block: 'start'
                });
            });
        });
    });
}());
