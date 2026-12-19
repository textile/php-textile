/**
 * Basic Textile syntax highlighting.
 * 
 * Only supports small subset of the syntax, and is intended for the small
 * example snippets used on the website.
 */
export const textile = () => {
  return {
    name: 'Textile',
    contains: [
      {
        className: 'name',
        variants: [
          {
            begin: /[_*%@]{1,2}/,
          },
          {
            begin: /^(h[1-6]|p|bq|bc)[^.]*\./,
          },
          {
            begin: /":?/,
          },
          {
            begin: /^[*#]+/,
          },
        ]
      },
      {
        begin: /<\/?[A-Za-z_]/,
        end: '>',
        subLanguage: 'xml',
        relevance: 0,
      },
    ],
  };
};
