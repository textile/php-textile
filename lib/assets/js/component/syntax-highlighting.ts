import hljs from 'highlight.js/lib/core';
import php from 'highlight.js/lib/languages/php';
import shell from 'highlight.js/lib/languages/shell';
import xml from 'highlight.js/lib/languages/xml';
import { textile } from './syntax-highlighting/language/textile';

/**
 * Apply code block syntax highlighting.
 */
export const syntaxHighlighting = () => {
    const wrapped = [...document.querySelectorAll<HTMLElement>('pre[class^=language-] code')];
    const codes = [...document.querySelectorAll<HTMLElement>('code[class^=language-]')];

    // Register languages if the page contains any code blocks.
    if (wrapped.length || codes.length) {
        hljs.registerLanguage('php', php);
        hljs.registerLanguage('shell', shell);
        hljs.registerLanguage('textile', textile);
        hljs.registerLanguage('xml', xml);
    }

    // Highlight code elements that have a language class.
    for (const code of codes) {
        hljs.highlightElement(code);
    }

    // Move language class from parent pre to the code element, where hightlight.js is expecting it.
    for (const code of wrapped) {
        if (code.parentElement?.className) {
            const language = /(language-[a-z0-9]+)/.exec(code.parentElement.className)?.[0];

            if (language) {
                code.parentElement?.classList.remove(language);
                code.classList.add(language);
                hljs.highlightElement(code);
            }
        }
    }
};
