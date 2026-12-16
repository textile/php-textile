/**
 * Pin top navigation bar by clicking hamburger.
 */
export const pinNavigation = () => {
    const toggle = document.querySelector<HTMLElement>('.navigation-toggle a');
    const nav = document.querySelector<HTMLElement>('.navigation');
    const body = document.querySelector<HTMLElement>('body');

    if (toggle && nav && body) {
        toggle.parentElement?.classList.add('navigation-toggle--show');

        toggle.addEventListener('click', (e) => {
            e.preventDefault();

            if (body.classList.contains('navigation-opened')) {
                body.classList.remove('navigation-opened');
            } else {
                body.classList.add('navigation-opened');
            }
        });
    }
};
