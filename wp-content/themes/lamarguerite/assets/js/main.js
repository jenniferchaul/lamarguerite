document.addEventListener('DOMContentLoaded', () => {

  // ============================
  // HEADER: devient fixe après la top-bar
  // (solution robuste sur toutes les sections)
  // ============================
  const topBar = document.querySelector('.top-bar');

  const setHeaderFixed = () => {
    const topH = topBar ? topBar.offsetHeight : 0;
    if (window.scrollY >= topH) {
      document.body.classList.add('header-fixed');
    } else {
      document.body.classList.remove('header-fixed');
    }
  };

  setHeaderFixed();
  window.addEventListener('scroll', setHeaderFixed, { passive: true });
  window.addEventListener('resize', setHeaderFixed);

  // ============================
  // MENU BURGER
  // ============================
  const burger = document.getElementById('burger');
  const menu = document.getElementById('menu');

  if (burger && menu) {
    const openMenu = () => {
      document.body.classList.add('menu-open', 'noscroll');
      burger.classList.add('opened');
      burger.setAttribute('aria-expanded', 'true');
    };

    const closeMenu = () => {
      document.body.classList.remove('menu-open', 'noscroll');
      burger.classList.remove('opened');
      burger.setAttribute('aria-expanded', 'false');
    };

    burger.addEventListener('click', () => {
      if (document.body.classList.contains('menu-open')) closeMenu();
      else openMenu();
    });

    menu.querySelectorAll('a').forEach(a => a.addEventListener('click', closeMenu));

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && document.body.classList.contains('menu-open')) closeMenu();
    });
  }

  // ============================
  // MARQUEE: smooth + no seam
  // ============================
  const track = document.querySelector('.marquee__track');

  if (track) {
    const setDuration = () => {
      const rows = track.querySelectorAll('.marquee__row');
      if (!rows.length) return;

      const one = rows[0].getBoundingClientRect().width;
      const speed = (window.innerWidth >= 980) ? 95 : 75;
      const duration = Math.max(8, one / speed);

      track.style.setProperty('--marquee-duration', `${duration}s`);
    };

    setDuration();

    let rAF;
    window.addEventListener('resize', () => {
      cancelAnimationFrame(rAF);
      rAF = requestAnimationFrame(setDuration);
    });
  }

  // ============================
  // BACK TO TOP (floating)
  // ============================
  const backToTop = document.getElementById('backToTop');
  if (backToTop) {
    const onScroll = () => {
      if (window.scrollY > 10) backToTop.classList.add('is-visible');
      else backToTop.classList.remove('is-visible');
    };

    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    backToTop.addEventListener('click', (e) => {
      e.preventDefault();
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }
});