/*
 * Kaushal Agro — Landing Motion v2
 * Progressive reveal based on original landing.blade.php selectors.
 * Does NOT alter navigation, links, map, images, forms or page layout.
 * No external animation library, no animation loops, no hidden SEO content
 * when JavaScript is unavailable.
 */
(() => {
  'use strict';

  if (!document.body.classList.contains('ka-site')) return;
  if (!('IntersectionObserver' in window) || !('matchMedia' in window)) return;

  const motionPreference = window.matchMedia('(prefers-reduced-motion: reduce)');
  if (motionPreference.matches) return;

  // Match original Kaushal landing page. Missing selectors are safe to ignore.
  const groups = [
    { selector: '.ka-products__intro', direction: 'up' },
    { selector: '.ka-products__card', direction: 'up', step: 160 },
    { selector: '.ka-about__content', direction: 'left' },
    { selector: '.ka-about__media', direction: 'right', delay: 90 },
    { selector: '.ka-strengths__intro', direction: 'up' },
    { selector: '.ka-strengths__item', direction: 'up', step: 120 },
    { selector: '.ka-location__content', direction: 'left' },
    { selector: '.ka-location__map-panel', direction: 'right', delay: 90 },
    { selector: '.ka-footer__company', direction: 'up' },
    { selector: '.ka-footer__links', direction: 'up', delay: 80 },
    { selector: '.ka-footer__location', direction: 'up', delay: 160 }
  ];

  const pending = new Set();
  const onScreen = (element) => {
    const box = element.getBoundingClientRect();
    return box.bottom > 0 && box.top < window.innerHeight * 0.96;
  };

  const complete = (element) => {
    element.classList.remove('ka-motion-pending', 'ka-motion-entering');
    element.removeAttribute('data-ka-motion-direction');
    element.style.removeProperty('--ka-motion-delay');
    pending.delete(element);
  };

  const start = (element) => {
    if (!pending.has(element)) return;
    const onEnd = (event) => {
      if (event.target !== element || event.propertyName !== 'opacity') return;
      element.removeEventListener('transitionend', onEnd);
      complete(element);
    };
    element.addEventListener('transitionend', onEnd);
    // Keep transition styling active while switching from hidden to visible.
    element.classList.add('ka-motion-entering');
    element.classList.remove('ka-motion-pending');
  };

  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (!entry.isIntersecting) return;
      observer.unobserve(entry.target);
      start(entry.target);
    });
  }, { threshold: 0.08, rootMargin: '0px 0px -6% 0px' });

  groups.forEach(({ selector, direction, step = 0, delay = 0 }) => {
    document.querySelectorAll(selector).forEach((element, index) => {
      // If the earlier animation patch is already installed, avoid a
      // second reveal on the same element.
      if (element.hasAttribute('data-ka-reveal')) return;
      if (onScreen(element)) return;

      const ms = Math.min(240, delay + step * index);
      element.style.setProperty('--ka-motion-delay', `${ms}ms`);
      element.setAttribute('data-ka-motion-direction', direction);
      element.classList.add('ka-motion-pending');
      pending.add(element);
      observer.observe(element);

      // Keyboard navigation must never focus invisible content.
      element.addEventListener('focusin', () => {
        if (pending.has(element)) {
          observer.unobserve(element);
          start(element);
        }
      }, { once: true });
    });
  });

  // Safely reveal everything if accessibility preference changes mid-visit.
  const showAll = () => {
    if (!motionPreference.matches) return;
    observer.disconnect();
    [...pending].forEach(complete);
  };
  if (typeof motionPreference.addEventListener === 'function') {
    motionPreference.addEventListener('change', showAll);
  }
  window.addEventListener('pageshow', (event) => {
    if (event.persisted) {
      observer.disconnect();
      [...pending].forEach(complete);
    }
  });
})();
