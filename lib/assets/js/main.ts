import '../css/main.less';
import '../img/textile-logomark.svg?no-inline';
import hljs from 'highlight.js/lib/core';
import php from 'highlight.js/lib/languages/php';
import xml from 'highlight.js/lib/languages/xml';
import {searchForm} from './component/search';

/**
 * Code block syntax highlighting.
 */
const syntaxHighlighting = () => {
    const codes = [...document.querySelectorAll('pre[class^=language-] code')];

    if (codes.length) {
        hljs.registerLanguage('php', php);
        hljs.registerLanguage('xml', xml);
    }

    for (const code of codes) {
        const language = /(language-[a-z0-9]+)/.exec(code.parentElement?.className)?.[0];

        if (language) {
            code.parentElement?.classList.remove(language);
            code.classList.add(language);
            hljs.highlightElement(code);
        }
    }
};

/**
 * Pin top navigation bar by clicking hamburger.
 */
const pinNavigation = () => {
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

const init = () => {
    syntaxHighlighting();
    pinNavigation();
    searchForm();
};

init();
