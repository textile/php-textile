import Fuse from 'fuse.js'

/**
 * Stores search index data.
 */
let searchIndex: Fuse|null = null;

/**
 * Returns fuse index.
 */
const getFuseIndex = async (): Promise<Fuse> => {
    if (searchIndex === null) {
        const index = document.querySelector('.search-form')?.dataset.url;
        let data = [];

        if (index) {
            const response = await fetch(index);
            data = await response.json();
        }

        searchIndex = new Fuse(data, {
            keys: ['title', 'description', 'keywords'],
        });
    }

    return searchIndex;
};

/**
 * Gets search results for the specified term.
 */
const getSearchResults = async (term: string) => {
    const fuse = await getFuseIndex();

    if (term) {
        return fuse.search(term);
    }

    return [];
};

/**
 * Render results.
 */
const render = async (term: string) => {
    const resultsContainer = document.querySelector('.search-results');
    const results = await getSearchResults(term);

    if (resultsContainer) {
        resultsContainer.innerHTML = '';

        for (const result of results) {
            const item = document.createElement('article');
            item.classList.add('search-results__item');
            item.innerHTML = `<h1 class="search-results__item-title"><a></a></h1>
                <p class="search-results__item-description"></p>`;

            const title = item.querySelector('.search-results__item-title a');

            if (title) {
                title.innerText = result.item.title;
                title.setAttribute('href', result.item.url);
            }

            const description = item.querySelector('.search-results__item-description');

            if (description) {
                description.innerText = result.item.description;
            }

            resultsContainer.append(item);
        }

        if (!results.length) {
            if (term === '') {
                document.querySelector('.message--no-results')?.classList.remove('show');
                document.querySelector('.message--search-hint')?.classList.add('show');
            } else {
                document.querySelector('.message--no-results')?.classList.add('show');
                document.querySelector('.message--search-hint')?.classList.remove('show');
            }
        } else {
            document.querySelector('.message--no-results')?.classList.remove('show');
            document.querySelector('.message--search-hint')?.classList.remove('show');
        }
    }
};

/**
 * Search form.
 */
export const searchForm = () => {
    const forms = [...document.querySelectorAll('.search-form')];

    for (const form of forms) {
        const input = form.querySelector('input[name=q]');

        input.addEventListener('input', async (e) => {
            render(input?.value || '');
        });

        form.addEventListener('reset', async (e) => {
            render('');
        });

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            render(input?.value || '');
        });
    }
};
