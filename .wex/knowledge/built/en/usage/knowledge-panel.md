# The knowledge panel

`knowledge/` (`knowledge_index`, `KnowledgeController`) is a screen made to be held in the dock: what explains the page the reader is on first — its route handed over as `?route=` —, then all of the knowledge base (symfony-knowledge) by group, searched as it is typed. Entries are read by title and summary and opened in place; their markdown is drawn without letting html through (`MarkdownHelper`, design system).

An application imports the routes and puts the screen in its dock:

```yaml
# config/routes/symfony_knowledge.yaml
symfony_knowledge_ds:
    resource: '@WexampleSymfonyKnowledgeDsBundle/Controller/'
    type: attribute
```

```twig
{%- set layout_dock_tools = layout_dock_tools|merge([{
    name: 'knowledge',
    label: 'Knowledge',
    icon: 'ph:bold/book-open-text',
    url: path('knowledge_index', { route: app.request.attributes.get('_route') }),
    overlay: true,
}]) -%}
```

The page extends the application's `@front/layouts/private/layout.html.twig`, as the other dock screens do.

The bundle also replaces symfony-knowledge's page access with the design system's (`DesignSystemKnowledgeRouteAccess`): register it after symfony-knowledge.
