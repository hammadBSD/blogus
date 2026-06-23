(function () {
    function firstCategoryIndex() {
        return Number(window.bdusMegamenu?.firstCategoryWithChildren ?? 0);
    }

    function initMenuDesktop() {
        return {
            categoriesOpen: false,
            activeCategory: null,
            init() {
                this.activeCategory = firstCategoryIndex();
            },
            toggleCategories() {
                this.categoriesOpen = !this.categoriesOpen;
                if (this.categoriesOpen) {
                    this.activeCategory = firstCategoryIndex();
                }
            },
            closeCategories() {
                this.categoriesOpen = false;
            },
            setActiveCategory(index) {
                this.activeCategory = Number(index);
            },
            eventListeners: {
                ['@pageshow.window'](event) {
                    if (event.persisted) {
                        this.closeCategories();
                    }
                },
            },
        };
    }

    document.addEventListener('alpine:init', () => {
        Alpine.data('initMenuDesktop', initMenuDesktop);
    }, { once: true });
})();
