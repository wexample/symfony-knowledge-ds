<script>
import SearchInput from '@wexample/symfony-design-system/components/search-input/search-input.vue';
import Tree from '@wexample/symfony-design-system/components/tree/tree.vue';

const DOMAIN = 'WexampleSymfonyKnowledgeDsBundle.components.knowledge-tree.knowledge-tree::';

// What is typed is searched once it pauses, not at each letter.
const SEARCH_DELAY = 200;

const ICON_FOLDER = 'ph:bold/folder';
const ICON_PAGE = 'ph:bold/file-text';

// The pages written on something, in the folders their paths name, and a
// search over them narrowing the tree to what it found. It is handed the pages
// and reads nothing itself: where one opens and how they are searched are the
// application's to say.
export default {
  template: '#vue-template-wexample-symfony-knowledge-ds-bundle-components-knowledge-tree-knowledge-tree',

  components: {
    SearchInput,
    Tree
  },

  props: {
    // [{ path, title }], by path.
    pages: {
      type: Array,
      default: () => []
    },
    // The path of the one read.
    current: {
      type: String,
      default: null
    },
    // Where a page is read, from its path.
    href: {
      type: Function,
      required: true
    },
    // The paths of the pages holding what was typed; left out, no search.
    search: {
      type: Function,
      default: null
    }
  },

  data() {
    return {
      query: '',
      // The paths found, null while nothing is searched.
      found: null
    };
  },

  computed: {
    items() {
      const roots = [];
      const folders = { '': roots };

      const childrenOf = (folder) => {
        if (!folders[folder]) {
          const cut = folder.lastIndexOf('/');

          folders[folder] = [];
          childrenOf(folder.slice(0, Math.max(cut, 0))).push({
            key: `${folder}/`,
            label: this.folderLabel(folder.slice(cut + 1)),
            icon: ICON_FOLDER,
            open: true,
            children: folders[folder]
          });
        }

        return folders[folder];
      };

      this.pages
        .filter((page) => !this.found || this.found.includes(page.path))
        .forEach((page) => childrenOf(page.path.slice(0, Math.max(page.path.lastIndexOf('/'), 0))).push({
          key: page.path,
          label: page.title,
          icon: ICON_PAGE,
          href: this.href(page.path),
          selected: page.path === this.current
        }));

      return roots;
    },

    // A node keeps the children it was mounted with: another set of pages is
    // another tree.
    treeKey() {
      return JSON.stringify([this.pages.map((page) => page.path), this.found]);
    }
  },

  watch: {
    query() {
      clearTimeout(this.searchTimer);
      this.searchTimer = setTimeout(this.runSearch, SEARCH_DELAY);
    }
  },

  beforeUnmount() {
    clearTimeout(this.searchTimer);
  },

  methods: {
    word(key) {
      return this.trans(DOMAIN + key);
    },

    // As a page is called after its path (KnowledgePage::getTitle).
    folderLabel(name) {
      const words = name.replace(/[-_]/g, ' ');

      return words.charAt(0).toUpperCase() + words.slice(1);
    },

    async runSearch() {
      const query = this.query.trim();
      const found = query ? await this.search(query) : null;

      // Typed on meanwhile: the search that follows answers.
      if (query === this.query.trim()) {
        this.found = found;
      }
    }
  }
};
</script>
