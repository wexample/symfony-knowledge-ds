# Pages in a tree

The pages an application keeps on what it holds (`KnowledgePage`, symfony-knowledge) are read as a tree beside the one opened. The package brings the two parts and no route: whose pages they are, and where one is read, is the application's to say.

## The tree

The `knowledge-tree` component puts the pages in the folders their paths name, marks the one read, and narrows to what a search finds. It is handed everything and reads nothing itself:

```twig
<knowledge-tree :pages="pages" :current="current" :href="href" :search="search"></knowledge-tree>
```

- `pages`: `[{ path, title }]`, by path (`findBySubject()`);
- `href(path)`: the address of a page;
- `search(query)`: a promise of the paths holding what was typed (`searchPathsOfSubject()`). Left out, there is no search field.

It fills the region it stands in, the search still while the tree scrolls. The page's stylesheet takes `@use '@wexample/symfony-knowledge-ds/components/knowledge-tree/knowledge-tree'`.

## One page

`partials/knowledge-page.html.twig` draws `knowledge_page` whole, under a title the page writes unless the text has one (`hasTitleInBody()`); its stylesheet is `partials/knowledge-page`.

Pages link to each other as files do — `[Architecture](../contributing/architecture.md)`. An address ending as the file does, `…/knowledge/usage/overview.md`, makes those links lead to the right page with nothing to rewrite.
