const menuToggle = document.querySelector('#menu-toggle');
const mainNav = document.querySelector('#main-nav');
const searchToggle = document.querySelector('#search-mobile-toggle');
const mobileSearch = document.querySelector('#mobile-search');

menuToggle?.addEventListener('click', () => {
  const open = menuToggle.getAttribute('aria-expanded') === 'true';
  menuToggle.setAttribute('aria-expanded', String(!open));
  menuToggle.setAttribute('aria-label', open ? 'Abrir menú' : 'Cerrar menú');
  mainNav?.classList.toggle('is-open', !open);
});

mainNav?.querySelectorAll('a').forEach((link) => link.addEventListener('click', () => {
  mainNav.classList.remove('is-open');
  menuToggle?.setAttribute('aria-expanded', 'false');
  menuToggle?.setAttribute('aria-label', 'Abrir menú');
}));

searchToggle?.addEventListener('click', () => {
  if (!mobileSearch) return;
  const open = mobileSearch.hidden;
  mobileSearch.hidden = !open;
  searchToggle.setAttribute('aria-expanded', String(open));
  if (open) mobileSearch.querySelector('input')?.focus();
});

document.addEventListener('keydown', (event) => {
  if (event.key !== 'Escape') return;
  mainNav?.classList.remove('is-open');
  menuToggle?.setAttribute('aria-expanded', 'false');
  menuToggle?.setAttribute('aria-label', 'Abrir menú');
  if (mobileSearch && !mobileSearch.hidden) {
    mobileSearch.hidden = true;
    searchToggle?.setAttribute('aria-expanded', 'false');
  }
});

document.querySelectorAll('[data-carousel]').forEach((carousel) => {
  const slides = [...carousel.querySelectorAll('[data-carousel-item]')];
  const dots = [...carousel.querySelectorAll('[data-carousel-to]')];
  const previous = carousel.querySelector('[data-carousel-prev]');
  const next = carousel.querySelector('[data-carousel-next]');
  const toggle = carousel.querySelector('[data-carousel-toggle]');
  if (slides.length < 2 || !toggle) return;

  let activeIndex = Math.max(0, slides.findIndex((slide) => !slide.hidden));
  let timer = 0;
  let paused = false;

  const showSlide = (index) => {
    activeIndex = (index + slides.length) % slides.length;
    slides.forEach((slide, slideIndex) => {
      const active = slideIndex === activeIndex;
      slide.hidden = !active;
      slide.setAttribute('aria-hidden', String(!active));
    });
    dots.forEach((dot, dotIndex) => dot.setAttribute('aria-current', String(dotIndex === activeIndex)));
  };

  const stop = () => {
    window.clearInterval(timer);
    timer = 0;
  };

  const start = () => {
    stop();
    if (paused || document.hidden || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    timer = window.setInterval(() => showSlide(activeIndex + 1), 4500);
  };

  previous?.addEventListener('click', () => {
    showSlide(activeIndex - 1);
    start();
  });
  next?.addEventListener('click', () => {
    showSlide(activeIndex + 1);
    start();
  });
  dots.forEach((dot) => dot.addEventListener('click', () => {
    showSlide(Number(dot.dataset.carouselTo));
    start();
  }));
  toggle.addEventListener('click', () => {
    paused = !paused;
    toggle.setAttribute('aria-pressed', String(paused));
    toggle.setAttribute('aria-label', paused ? 'Reanudar carrusel' : 'Pausar carrusel');
    toggle.textContent = paused ? '▶' : 'Ⅱ';
    start();
  });
  document.addEventListener('visibilitychange', start);
  start();
});

const careerMap = document.querySelector('[data-career-map]');
if (careerMap) {
  const mapPins = [...careerMap.querySelectorAll('[data-map-kind]')];
  const mapModes = [...careerMap.querySelectorAll('[data-map-mode]')];
  const mapNote = careerMap.querySelector('[data-map-note]');
  const mapTitle = careerMap.querySelector('[data-map-title]');
  const homeArea = document.querySelector('#work-home-area');
  const branch = document.querySelector('#work-branch');
  const branchNames = {
    'san-isidro': 'LaptopPro San Isidro',
    boulogne: 'LaptopPro Boulogne',
    martinez: 'LaptopPro Martínez',
    palermo: 'LaptopPro Palermo',
  };
  let mapMode = 'home';

  const syncMapSelection = (kind, value) => {
    mapPins.forEach((pin) => {
      if (pin.dataset.mapKind === kind) {
        pin.classList.toggle('is-selected', pin.dataset.mapValue === value);
        pin.setAttribute('aria-pressed', String(pin.dataset.mapValue === value));
      }
    });
    if (mapNote && value) {
      mapNote.textContent = kind === 'home'
        ? `Zona seleccionada: ${value}.`
        : `Sucursal de referencia: ${branchNames[value]}.`;
    }
  };

  const setMapMode = (mode) => {
    mapMode = mode;
    mapModes.forEach((button) => {
      const active = button.dataset.mapMode === mode;
      button.setAttribute('aria-pressed', String(active));
    });
    mapPins.forEach((pin) => {
      const visible = pin.dataset.mapKind === mode;
      pin.hidden = !visible;
      pin.setAttribute('aria-hidden', String(!visible));
    });
    if (mapTitle) {
      mapTitle.textContent = mode === 'home' ? 'Tu zona de residencia' : 'Sucursales de ejemplo';
    }
    const select = mode === 'home' ? homeArea : branch;
    syncMapSelection(mode, select?.value ?? '');
  };

  mapModes.forEach((button) => {
    button.addEventListener('click', () => setMapMode(button.dataset.mapMode));
  });
  mapPins.forEach((pin) => {
    pin.setAttribute('aria-pressed', 'false');
    pin.addEventListener('click', () => {
      const select = pin.dataset.mapKind === 'home' ? homeArea : branch;
      if (!select) return;
      select.value = pin.dataset.mapValue ?? '';
      select.dispatchEvent(new Event('change', { bubbles: true }));
      syncMapSelection(pin.dataset.mapKind, select.value);
    });
  });
  homeArea?.addEventListener('change', () => syncMapSelection('home', homeArea.value));
  branch?.addEventListener('change', () => syncMapSelection('branch', branch.value));
  setMapMode(mapMode);
}

const careerInterest = document.querySelector('#work-interest');
const careerRoleField = document.querySelector('[data-role-field]');
const careerRole = document.querySelector('#work-role');
const syncCareerRole = () => {
  if (!careerInterest || !careerRoleField || !careerRole) return;
  const employment = careerInterest.value === 'Trabajar en una sucursal';
  careerRoleField.hidden = !employment;
  careerRole.required = employment;
  if (!employment) careerRole.value = '';
};
careerInterest?.addEventListener('change', syncCareerRole);
syncCareerRole();

document.querySelectorAll('[data-wishlist-form]').forEach((form) => {
  form.addEventListener('submit', async (event) => {
    event.preventDefault();
    const button = form.querySelector('[data-wishlist-button]');
    if (!button || button.disabled) return;

    button.disabled = true;
    try {
      const response = await fetch(form.action, {
        method: 'POST',
        body: new FormData(form),
        credentials: 'same-origin',
        headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
      });
      const result = await response.json();
      if (!response.ok || !result.success) throw new Error(result.message || 'No se pudo actualizar la lista.');

      const productName = form.elements.product_name?.value || 'este producto';
      button.classList.toggle('is-saved', result.saved);
      button.setAttribute('aria-pressed', String(result.saved));
      button.setAttribute('aria-label', result.saved
        ? `Quitar ${productName} de la lista de deseos`
        : `Guardar ${productName} en la lista de deseos`);
      const feedback = form.querySelector('[data-wishlist-feedback]');
      if (feedback) feedback.textContent = result.message;

      document.querySelectorAll('[data-wishlist-count]').forEach((badge) => {
        badge.textContent = String(result.count);
        badge.hidden = result.count === 0;
      });
      document.querySelectorAll('[data-wishlist-total]').forEach((total) => {
        total.textContent = String(result.count);
      });

      const wishlistGrid = form.closest('.wishlist-products');
      if (!result.saved && wishlistGrid) {
        form.closest('.product-card')?.remove();
        if (!wishlistGrid.querySelector('.product-card')) {
          wishlistGrid.hidden = true;
          const emptyState = document.querySelector('[data-wishlist-empty]');
          if (emptyState) emptyState.hidden = false;
        }
      }
    } catch {
      form.submit();
    } finally {
      button.disabled = false;
    }
  });
});

const authSwitcher = document.querySelector('[data-auth-switcher]');
if (authSwitcher) {
  const setAuthMode = (mode, updateHistory = false, focusHeading = false) => {
    if (mode !== 'login' && mode !== 'register') return;
    const registerActive = mode === 'register';
    authSwitcher.dataset.authMode = mode;
    authSwitcher.classList.toggle('auth-switcher--register', registerActive);
    document.title = `${registerActive ? 'Crear cuenta' : 'Ingresar'} | LaptopPro`;
    document.querySelector('link[rel="canonical"]')?.setAttribute('href', `${window.location.origin}${window.location.pathname}`);
    document.querySelector('meta[name="description"]')?.setAttribute(
      'content',
      registerActive
        ? 'Registrate en LaptopPro para guardar direcciones y consultar tus pedidos de demostración.'
        : 'Ingresá a tu cuenta LaptopPro para consultar direcciones y pedidos.',
    );

    authSwitcher.querySelectorAll('[data-auth-panel]').forEach((panel) => {
      const active = panel.dataset.authPanel === mode;
      panel.inert = !active;
      panel.setAttribute('aria-hidden', String(!active));
    });
    authSwitcher.querySelectorAll('.auth-toggle-copy').forEach((copy) => {
      const active = copy.classList.contains(`auth-toggle-copy--${mode}`);
      copy.classList.toggle('is-active', active);
      copy.inert = !active;
      copy.setAttribute('aria-hidden', String(!active));
    });

    if (updateHistory) {
      const target = authSwitcher.querySelector(`[data-auth-mode="${mode}"]`);
      if (target && target.href !== window.location.href) {
        window.history.pushState({ authMode: mode }, '', target.href);
      }
    }

    if (focusHeading) {
      authSwitcher.querySelector(`[data-auth-panel="${mode}"] h1`)?.focus({ preventScroll: true });
    }
  };

  const modeFromLocation = () => window.location.pathname.endsWith('/registro.php') ? 'register' : 'login';
  authSwitcher.addEventListener('click', (event) => {
    const trigger = event.target.closest('[data-auth-mode]');
    if (!trigger || trigger.dataset.authMode === authSwitcher.dataset.authMode) return;
    event.preventDefault();
    setAuthMode(trigger.dataset.authMode, true, true);
  });
  window.addEventListener('popstate', () => setAuthMode(modeFromLocation()));
  setAuthMode(authSwitcher.dataset.authMode);
}
