/**
 * Pin top navigation bar by clicking hamburger.
 */
export const pinNavigation = () => {
    const toggles = [...document.querySelectorAll<HTMLElement>('.js-navigation-toggle')];
    const nav = document.querySelector<HTMLElement>('.navigation');
    const body = document.querySelector<HTMLElement>('body');

    if (toggles.length && nav && body) {
        for (const toggle of toggles) {
            toggle.parentElement?.classList.add('show');

            toggle.addEventListener('click', (e) => {
                e.preventDefault();

                if (body.classList.contains('navigation-opened')) {
                    body.classList.remove('navigation-opened');
                } else {
                    body.classList.add('navigation-opened');
                }
            });
        }
    }
};
