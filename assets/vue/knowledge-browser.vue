<script>
import Disclosure from '@wexample/symfony-design-system/components/disclosure/disclosure.vue';
import SearchInput from '@wexample/symfony-design-system/components/search-input/search-input.vue';
import Tab from '@wexample/symfony-design-system/components/tab/tab.vue';
import {markdownRender} from '@wexample/symfony-design-system/js/Helper/MarkdownHelper';

const T = 'WexampleSymfonyKnowledgeDsBundle.vue.knowledge-browser::';

// The knowledge base as the dock shows it, in two tabs: what explains the
// page the reader is on, whole — open first when there is some —; then all
// of it, by group, each group folded, each entry by its title and summary,
// opened in place. Above them, staying while the rest scrolls, a search
// through the whole of it, by title, summary and text, as typed: what it
// finds is read under « All ».
//
// An entry's text is markdown, drawn without letting html through
// (MarkdownHelper): it is written by the application, read as text.
export default {
  template: '#vue-template-wexample-symfony-knowledge-ds-bundle-vue-knowledge-browser',

  components: {
    Disclosure,
    SearchInput,
    Tab
  },

  props: {
    // [{ key, title, summary, body, group, url }]: what explains the page open.
    here: {
      type: Array,
      default: () => []
    },
    // { group: [{ key, title, summary, body, group, url }] }
    groups: {
      type: Object,
      default: () => ({})
    },
    groupLabels: {
      type: Object,
      default: () => ({})
    }
  },

  data() {
    return {
      query: '',
      shown: this.here.length ? 'here' : 'all',
      // The entries opened in place, by key.
      opened: {}
    };
  },

  computed: {
    tabs() {
      return [
        { key: 'here', label: this.t('here'), count: this.here.length },
        { key: 'all', label: this.t('all'), count: this.everyEntry.length }
      ];
    },

    everyEntry() {
      return Object.values(this.groups).flat();
    },

    // What the search finds, every group together: those holding it in
    // their title first, then in their summary, then in their text.
    found() {
      const needle = this.query.trim().toLowerCase();

      if (!needle) {
        return null;
      }

      const scoreOf = (entry) => {
        if (`${entry.title} ${entry.key}`.toLowerCase().includes(needle)) {
          return 3;
        }

        if ((entry.summary ?? '').toLowerCase().includes(needle)) {
          return 2;
        }

        return (entry.body ?? '').toLowerCase().includes(needle) ? 1 : 0;
      };

      return this.everyEntry
        .map((entry) => ({ entry, score: scoreOf(entry) }))
        .filter(({ score }) => score > 0)
        .sort((a, b) => b.score - a.score)
        .map(({ entry }) => entry);
    }
  },

  watch: {
    // Searched: what is found is read under « All ».
    query(query) {
      if (query.trim()) {
        this.shown = 'all';
      }
    }
  },

  methods: {
    t(key) {
      return this.trans(`${T}${key}`);
    },

    labelOf(group) {
      return this.groupLabels[group] || group;
    },

    isOpened(entry) {
      return Boolean(this.opened[entry.key]);
    },

    toggle(entry) {
      this.opened = { ...this.opened, [entry.key]: !this.opened[entry.key] };
    },

    // Its text, markdown drawn.
    bodyHtml(entry) {
      return markdownRender(entry.body ?? '');
    }
  }
};
</script>
