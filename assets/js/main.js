(function () {
  function init() {
    var page = document.querySelector('.jr-page');
    if (!page || page.dataset.jrReady) return;
    page.dataset.jrReady = '1';

    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches || !('IntersectionObserver' in window)) return;
    page.classList.add('jr-anim');

    var observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) return;
        var el = entry.target;
        observer.unobserve(el);
        el.classList.add('jr-in');
        // clean up after reveal, so hover effects work normally
        setTimeout(function () {
          el.classList.remove('jr-r', 'jr-r-up', 'jr-r-left', 'jr-r-right', 'jr-r-pop', 'jr-in');
          el.style.transitionDelay = '';
        }, 1100 + (parseInt(el.style.transitionDelay, 10) || 0));
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

    function reveal(selector, type, step, start) {
      page.querySelectorAll(selector).forEach(function (el, i) {
        el.classList.add('jr-r', 'jr-r-' + type);
        el.style.transitionDelay = ((start || 0) + i * (step || 0)) + 'ms';
        observer.observe(el);
      });
    }

    // Hero
    reveal('.jr-hero-text > *', 'up', 130);
    reveal('.jr-group', 'up', 0, 200);
    reveal('.jr-plane, .jr-bulb', 'pop', 200, 600);
    // Exploration
    reveal('.jr-ex-head h2, .jr-ex-head p', 'up', 120);
    reveal('.jr-ex-row > div', 'up', 150);
    // Early growth
    reveal('.jr-gr-head h2, .jr-gr-head p', 'up', 120);
    reveal('.jr-gr-photo', 'up');
    reveal('.jr-gr-l', 'left', 150);
    reveal('.jr-gr-r', 'right', 150);
    reveal('.jr-gr-pencil, .jr-gr-globe', 'pop', 200);
    // Teaching
    reveal('.jr-teach-intro > *', 'up', 120);
    reveal('.jr-teach-photo', 'left');
    reveal('.jr-teach-quote', 'right', 0, 250);
    reveal('.jr-teach-star, .jr-teach-arrow', 'pop', 200, 450);
    reveal('.jr-teach-list li', 'up', 120);
    // Banner + FAQ
    reveal('.jr-cta2-content > h2, .jr-cta2-content > p, .jr-cta2-content > a', 'left', 130);
    reveal('.jr-cta2-photo', 'right');
    reveal('.jr-cta2-content > img, .jr-faq-star', 'pop', 150);
    reveal('.jr-faq h2, .jr-faq-photo', 'left', 150);
    reveal('.accordion-item', 'up', 90);

    // Sun rotates with scroll
    var sun = page.querySelector('.jr-ex-head img');
    if (sun) {
      var waiting = false;
      var spin = function () {
        sun.style.rotate = (window.scrollY * 0.25) + 'deg';
        waiting = false;
      };
      window.addEventListener('scroll', function () {
        if (!waiting) {
          waiting = true;
          requestAnimationFrame(spin);
        }
      }, { passive: true });
      spin();
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();