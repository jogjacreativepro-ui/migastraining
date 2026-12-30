(() => {
  const homePath = '/';
  const storageKey = `migas:home-view:${homePath}`;
  const url = new URL(window.location.href);
  const navigation = performance.getEntriesByType('navigation')[0];
  const returning = url.searchParams.get('return') === 'home';
  const restoring = (returning && !url.hash) || ['back_forward', 'reload'].includes(navigation?.type);
  let saved = null;
  try {
    saved = JSON.parse(sessionStorage.getItem(storageKey));
  } catch (_) {}

  if (returning) {
    url.searchParams.delete('return');
    history.replaceState(history.state, '', url.pathname + url.search + url.hash);
  }

  const hasPosition = restoring && Number.isFinite(saved?.y) && saved.y >= 0;
  const reveal = () => document.documentElement.removeAttribute('data-home-restoring');
  let finishRestore = reveal;
  let revealTimeout;
  if (hasPosition) {
    document.documentElement.setAttribute('data-home-restoring', '');
    revealTimeout = window.setTimeout(() => finishRestore(), 8000);
  }

  document.addEventListener('DOMContentLoaded', () => {
    const home = document.querySelector('#home');
    if (!home) {
      clearTimeout(revealTimeout);
      reveal();
      return;
    }

    const carousel = document.querySelector('[data-program-carousel]');
    if (restoring && typeof saved?.program === 'string' && carousel) {
      carousel.dataset.restoreProgram = saved.program;
    }

    let clickedProgram = null;
    const savePosition = () => {
      const sections = [...document.querySelectorAll('main > section[id], footer[id]')];
      const section = sections.filter((item) => item.getBoundingClientRect().top <= 100).pop() || home;
      const activeProgram = carousel?.querySelector('.is-active .program-slide-link');
      try {
        sessionStorage.setItem(storageKey, JSON.stringify({
          y: window.scrollY,
          section: section.id,
          offset: -section.getBoundingClientRect().top,
          program: clickedProgram || activeProgram?.getAttribute('href') || null,
        }));
      } catch (_) {}
    };

    document.addEventListener('click', (event) => {
      const link = event.target.closest('a[href]');
      if (!link || event.defaultPrevented) return;
      const destination = new URL(link.href, window.location.href);
      if (destination.origin !== location.origin) return;
      if (destination.pathname === homePath) return;
      clickedProgram = link.matches('.program-slide-link') ? link.getAttribute('href') : null;
      savePosition();
    });
    window.addEventListener('pagehide', savePosition);
    window.addEventListener('pageshow', () => { clickedProgram = null; });

    if (!hasPosition) return;

    let cancelled = false;
    const restorePosition = () => {
      if (cancelled) return;
      const section = typeof saved.section === 'string' ? document.getElementById(saved.section) : null;
      const y = section && Number.isFinite(saved.offset)
        ? window.scrollY + section.getBoundingClientRect().top + saved.offset
        : saved.y;
      window.scrollTo({ top: Math.max(0, y), behavior: 'instant' });
    };
    const cancelRestore = () => {
      restorePosition();
      cancelled = true;
      observer.disconnect();
      clearTimeout(revealTimeout);
      reveal();
      ['wheel', 'touchstart', 'pointerdown', 'keydown'].forEach((type) => {
        window.removeEventListener(type, cancelRestore);
      });
      window.removeEventListener('hashchange', cancelRestore);
    };

    const observer = new ResizeObserver(restorePosition);
    finishRestore = cancelRestore;
    observer.observe(document.querySelector('main'));
    ['wheel', 'touchstart', 'pointerdown', 'keydown'].forEach((type) => {
      window.addEventListener(type, cancelRestore, { passive: true });
    });
    window.addEventListener('hashchange', cancelRestore);
    requestAnimationFrame(() => {
      restorePosition();
      document.fonts.ready.then(() => {
        requestAnimationFrame(() => requestAnimationFrame(() => {
          restorePosition();
          cancelRestore();
        }));
      });
    });
  });
})();
