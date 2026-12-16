import Fuse from 'fuse.js'

/**
 * Search result.
 */
interface SearchResult {
    /**
     * Result title.
     */
    title: string

    /**
     * Result page URL.
     */
    url: string

    /**
     * Description.
     */
    description?: string

    /**
     * An array of keywords.
     */
    keywords?: string[]
}

/**
 * Stores search index data.
 */
let searchIndex: Fuse<SearchResult> | null = null;

/**
 * Returns fuse index.
 */
const getFuseIndex = async (): Promise<Fuse<SearchResult>> => {
    if (searchIndex === null) {
        const index = document.querySelector<HTMLFormElement>('.search-form')?.dataset.url;
        let data = [];

        if (index) {
            const response = await fetch(index);
            data = await response.json();
        }

        searchIndex = new Fuse(data, {
            keys: [
                {
                    name: 'title',
                    weight: 3,
                },
                {
                    name: 'description',
                    weight: 1,
                },
            ],
            includeScore: true,
            useTokenSearch: true,
            tokenMatch: 'all',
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
            item.classList.add('index-list__item');
            item.innerHTML = `<h1 class="index-list__item-title"><a></a></h1>
                <p class="index-list__item-description"></p>`;

            const title = item.querySelector<HTMLAnchorElement>('.index-list__item-title a');

            if (title) {
                title.innerText = result.item.title;
                title.setAttribute('href', result.item.url);
            }

            const description = item.querySelector<HTMLElement>('.index-list__item-description');

            if (description && result.item.description) {
                description.innerText = result.item.description;
            }

            resultsContainer.append(item);
        }

        if (!results.length) {
            document.querySelector('.search-results-summary')?.classList.remove('show');
            resultsContainer.classList.remove('show');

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
            document.querySelector('.search-results-summary')?.classList.add('show');
            resultsContainer.classList.add('show');

            const count = document.querySelector<HTMLElement>('.search-results-summary__count');

            if (count) {
                count.innerText = String(results.length);
            }

            const query = document.querySelector<HTMLElement>('.search-results-summary__query');

            if (query) {
                query.innerText = term;
            }
        }
    }
};

/**
 * Gets search term.
 */
const getSearchTerm = (): string | null => {
    const search = document.location.search;

    if (search) {
        const params = new URLSearchParams(search);
        return params.get('q');
    }

    return null;
};

/**
 * Sets search term.
 */
const setSearchTerm = (term: string): void => {
    const url = new URL(window.location.href);

    if (term === '') {
        url.searchParams.delete('q');
    } else {
        url.searchParams.set('q', term);
    }

    window.history.pushState(null, '', url.toString());
};

/**
 * Search form.
 */
export const searchForm = async () => {
    const forms = [...document.querySelectorAll('.search-form')];
    const term = getSearchTerm();

    if (term !== null) {
        render(term);
    }

    for (const form of forms) {
        const input = form.querySelector<HTMLInputElement>('input[name=q]');

        if (input) {
            if (term !== null && input.value === '') {
                input.value = term;
            }

            input.addEventListener('input', async (e) => {
                render(input?.value || '');
            });

            input.addEventListener('change', async (e) => {
                render(input?.value || '');
                setSearchTerm(input?.value || '');
            });

            form.addEventListener('reset', async (e) => {
                render('');
                setSearchTerm('');
            });

            form.addEventListener('submit', async (e) => {
                e.preventDefault();
                render(input?.value || '');
                setSearchTerm(input?.value || '');
            });
        }
    }
};
