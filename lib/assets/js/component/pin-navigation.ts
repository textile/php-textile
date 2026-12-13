/**
 * Pin top navigation bar by clicking hamburger.
 */
export const pinNavigation = () => {
    const toggle = document.querySelector('.menu-toggle a');
    const nav = document.querySelector('.navigation nav');
    const body = document.querySelector('body');

    if (toggle && nav && body) {
        toggle.parentElement?.classList.add('show');

        toggle.addEventListener('click', (e) => {
            e.preventDefault();

            if (body.classList.contains('menu-opened')) {
                body.classList.remove('menu-opened');
            } else {
                body.classList.add('menu-opened');
            }
        });
    }
};
