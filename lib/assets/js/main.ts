import $ from 'jquery';
import '../css/main.less';
import '../img/textile-logomark.svg?no-inline';

/**
 * Code block syntax highlighting.
 */
const syntaxHighlighting = () => {
    const code = $('pre[class^=language-] code');

    if (code.length) {
        code.parent().addClass('prettyprint');
        // TODO initialize highlight.js
    }
};

/**
 * Pin top navigation bar by clicking hamburger.
 */
const pinNavigation = () => {
    const toggle = $('<div class="menu-toggle"><a href="#"><i class="fa fa-bars"></i></a></div>'),
        nav = $('nav'),
        body = $('body');

    body.append(toggle);

    toggle.show().find('a').on('click', function (e) {
        e.preventDefault();
        body.toggleClass('menu-opened');
    });

    nav.find('a').click(function () {
        body.removeClass('menu-opened');
    });
};

/**
 * Select by clicking.
 */
const selectByClicking = () => {
    $('.selectable, pre').on('click', function (e) {
        e.preventDefault();

        let copy,
            range,
            selection,
            $this = $(this),
            region = $this.find('.selectable-region, code');

        if (!region.length) {
            region = $this;
        }

        copy = region.get(0);

        if (typeof document.selection !== 'undefined') {
            range = document.body.createTextRange();
            range.moveToElementText(copy);
            range.select();
            return;
        }

        if (typeof window.getSelection !== 'undefined') {
            selection = window.getSelection();
            range = document.createRange();
            range.selectNode(copy);
            selection.removeAllRanges();
            selection.addRange(range);
        }
    });
};

syntaxHighlighting();
pinNavigation();
selectByClicking();
