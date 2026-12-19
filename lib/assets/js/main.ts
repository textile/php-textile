import '../css/main.less';
import '../img/logo.svg?no-inline';
import '../img/og-image.png?no-inline';
import { searchForm } from './component/search';
import { syntaxHighlighting } from './component/syntax-highlighting';
import { pinNavigation } from './component/pin-navigation';

const init = async () => {
    searchForm();
    syntaxHighlighting();
    pinNavigation();
};

init()
    .then(() => {
        // success.
    })
    .catch(() => {
        // failure.
    });
