const header = document.querySelector('[data-site-header]');
const menuToggle = header?.querySelector('[data-menu-toggle]');

if (menuToggle) {
    const setMenuOpen = (open) => menuToggle.setAttribute('aria-expanded', String(open));

    header.dataset.menuReady = '';
    menuToggle.hidden = false;
    menuToggle.addEventListener('click', () => setMenuOpen(menuToggle.getAttribute('aria-expanded') === 'false'));
    header.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && menuToggle.getAttribute('aria-expanded') === 'true') {
            setMenuOpen(false);
            menuToggle.focus();
        }
    });
}

const carousel = document.querySelector('[data-carousel]');

if (carousel) {
    const slides = [...carousel.querySelectorAll('[data-slide]')];
    const controls = carousel.querySelector('[data-carousel-controls]');
    const dots = [...controls.querySelectorAll('[data-slide-target]')];
    const status = controls.querySelector('[data-slide-status]');
    let active = 0;

    const showSlide = (index) => {
        const next = (index + slides.length) % slides.length;
        if (next === active) return;

        slides[active].hidden = true;
        dots[active].removeAttribute('aria-current');

        const image = slides[next].querySelector('[data-slide-image]');
        if (image) image.replaceWith(image.content);
        slides[next].hidden = false;
        dots[next].setAttribute('aria-current', 'true');
        status.textContent = `Slide ${next + 1} of ${slides.length}: ${dots[next].getAttribute('aria-label')}`;
        active = next;
    };

    controls.hidden = false;
    controls.querySelector('[data-slide-prev]').addEventListener('click', () => showSlide(active - 1));
    controls.querySelector('[data-slide-next]').addEventListener('click', () => showSlide(active + 1));
    dots.forEach((dot, index) => dot.addEventListener('click', () => showSlide(index)));
    controls.addEventListener('keydown', (event) => {
        if (event.key !== 'ArrowLeft' && event.key !== 'ArrowRight') return;

        event.preventDefault();
        showSlide(active + (event.key === 'ArrowRight' ? 1 : -1));
        if (event.target.matches('[data-slide-target]')) dots[active].focus();
    });
}

const loginForm = document.querySelector('.login-form');

if (loginForm) {
    const passwordToggle = loginForm.querySelector('[data-password-toggle]');
    const password = loginForm.elements.password;
    const setPasswordVisible = (visible) => {
        password.type = visible ? 'text' : 'password';
        passwordToggle.textContent = visible ? 'Hide' : 'Show';
        passwordToggle.setAttribute('aria-label', visible ? 'Hide password' : 'Show password');
    };

    setPasswordVisible(false);
    passwordToggle.hidden = false;
    passwordToggle.addEventListener('click', () => setPasswordVisible(password.type === 'password'));

    const demoAccounts = loginForm.querySelector('[data-demo-accounts]');
    if (demoAccounts) {
        const email = loginForm.elements.email;
        const clearSelection = () => demoAccounts.querySelector('[aria-pressed="true"]')?.setAttribute('aria-pressed', 'false');

        demoAccounts.hidden = false;
        for (const account of demoAccounts.querySelectorAll('[data-demo-email]')) {
            account.addEventListener('click', () => {
                clearSelection();
                account.setAttribute('aria-pressed', 'true');
                email.value = account.dataset.demoEmail;
                password.value = account.dataset.demoPassword;
                setPasswordVisible(false);
            });
        }
        email.addEventListener('input', clearSelection);
        password.addEventListener('input', clearSelection);
    }
}
