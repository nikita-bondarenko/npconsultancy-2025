class GetCrypto {
    constructor() {
        this.init();
    }

    init() {
        this.initLozad();
        this.initHeader();
        this.initAnchors();
        this.initBurgerMenu();
        this.initMarqueeTabs();
        this.initTabs();
        this.initFoldedElements();
        this.initAccordions();
        this.initScrollTop();
        this.initFaq();
        this.initBlog();
        this.initTrackArticleViews();
    }

    initBlog() {
        const self = this;
        const blog = document.querySelector('.blog');

        if (!blog) return;

        let searchParams = new URLSearchParams(window.location.search);
        let currentSearch = searchParams.get('search') || "";
        let currentSort = searchParams.get('sort') || 'new';
        const blogArticles = blog.querySelector('.blog__articles');
        const blogNotFound = blog.querySelector('.blog__not-found');
        const blogCategories = document.querySelectorAll('.categories__category');
        const blogSearch = blog.querySelector('.blog__search');

        initBlogSort();

        if (blogSearch && GET_CRYPTO_THEME) initBlogSearch();

        function initBlogSearch() {
            const blogSearchInput = blogSearch.querySelector('.search__input');
            const updateSearchParams = self.debounce(() => {
                if (currentSearch) {
                    searchParams.set('search', currentSearch);
                } else {
                    searchParams.delete('search');
                }

                window.history.replaceState(null, "", "?" + searchParams.toString());
                addSearchParamToCategoriesLinks();
                addSearchParamToPagination();
                searchArticles();
            }, 2000);

            blogSearchInput.addEventListener('input', handleSearchInput);

            async function searchArticles() {
                try {
                    const queryBody = new FormData();

                    queryBody.set('action', 'search_articles');
                    queryBody.set('sort', currentSort);
                    queryBody.set('search', currentSearch);
                    queryBody.set('nonce', GET_CRYPTO_THEME.nonce);
                    queryBody.set('current_category', GET_CRYPTO_THEME.currentCategory);
                    queryBody.set('best_article_id', GET_CRYPTO_THEME.bestArticleId);

                    const response = await fetch(GET_CRYPTO_THEME.ajaxUrl, {
                        method: 'POST',
                        body: queryBody
                    });
                    const searchedArticles = await response.text();

                    showSearchedArtcles(searchedArticles);
                } catch (error) {
                    console.log('Ошибка', error);
                }
            }

            function showSearchedArtcles(searchedArticles) {
                const blogList = blog.querySelector('.blog__list');
                const blogPagination = blog.querySelector('.blog__pagination');

                blogNotFound.classList.add('blog__not-found--is-hidden');

                if (blogList) blogList.remove();
                if (blogPagination) blogList.remove();

                if (searchedArticles) {
                    blogArticles.innerHTML = searchedArticles;
                } else if (currentSearch) {
                    blogNotFound.classList.remove('blog__not-found--is-hidden');
                }

            }

            function handleSearchInput(e) {
                const { target } = e;
                const searchValue = target.value.trim();

                currentSearch = searchValue;
                updateSearchParams();
            }

            function addSearchParamToCategoriesLinks() {
                blogCategories.forEach(category => {
                    const categoryUrl = new URL(category.href);

                    categoryUrl.searchParams.set('search', currentSearch);
                    category.href = categoryUrl.href;
                })
            }

            function addSearchParamToPagination() {
                const paginationLinks = document.querySelectorAll('.pagination__link');

                paginationLinks.forEach(link => {
                    if (!link.href) return;

                    const linkUrl = new URL(link.href);

                    linkUrl.searchParams.set('search', currentSearch);
                    link.href = linkUrl.href;
                })
            }
        }

        function initBlogSort() {
            const blogSort = blog.querySelector('.blog__sort');

            if (!blogSort) return;

            const blogSortButton = blogSort.querySelector('.sort__button');
            const blogSortList = blogSort.querySelector('.sort__list');
            const blogSortVariants = blogSort.querySelectorAll('.sort__item');

            window.addEventListener('click', handleClickOutside);
            blogSortButton.addEventListener('click', handleSortButtonClick);

            blogSortVariants.forEach(variant => {
                variant.addEventListener('click', handleSortVariantClick);
            })

            async function sortArticles() {
                if (!GET_CRYPTO_THEME) return;

                try {
                    const queryBody = new FormData();

                    queryBody.set('action', 'get_sorted_articles');
                    queryBody.set('sort', currentSort);
                    queryBody.set('nonce', GET_CRYPTO_THEME.nonce);
                    queryBody.set('current_category', GET_CRYPTO_THEME.currentCategory);
                    queryBody.set('best_article_id', GET_CRYPTO_THEME.bestArticleId);
                    queryBody.set('current_page', GET_CRYPTO_THEME.currentPage);

                    const response = await fetch(GET_CRYPTO_THEME.ajaxUrl, {
                        method: 'POST',
                        body: queryBody
                    });
                    const sortedArticles = await response.text();

                    showSortedArtcles(sortedArticles);
                } catch (error) {
                    console.log('Ошибка', error);
                }
            }

            function showSortedArtcles(sortedArticles) {
                const blogList = blog.querySelector('.blog__list');

                if (blogList) {
                    blogList.innerHTML = sortedArticles;
                }
            }

            function updateSortParam() {
                searchParams.set('sort', currentSort);
                window.history.replaceState(null, null, `?${searchParams.toString()}`);
            }

            function addSortParamToCategoriesLinks() {
                blogCategories.forEach(category => {
                    const categoryUrl = new URL(category.href);

                    categoryUrl.searchParams.set('sort', currentSort);
                    category.href = categoryUrl.href;
                })
            }

            function addSortParamToPagination() {
                const paginationLinks = document.querySelectorAll('.pagination__link');

                paginationLinks.forEach(link => {
                    if (!link.href) return;

                    const linkUrl = new URL(link.href);

                    linkUrl.searchParams.set('sort', currentSort);
                    link.href = linkUrl.href;
                })
            }

            function handleSortVariantClick(e) {
                const { target } = e;
                const variantSort = target.dataset.sort;
                const activeVariant = [...blogSortVariants].find(variant => variant.classList.contains("is-active"));

                target.classList.add('is-active');
                activeVariant.classList.remove('is-active');
                blogSortList.classList.remove('is-open');
                currentSort = variantSort;

                updateSortParam();
                addSortParamToCategoriesLinks();
                addSortParamToPagination();
                sortArticles();
            }

            function handleSortButtonClick() {
                blogSortList.classList.toggle('is-open');
            }

            function handleClickOutside(e) {
                const { target } = e;
                const isInsideSort = target.closest('.blog__sort');

                if (!isInsideSort) {
                    blogSortList.classList.remove('is-open');
                }
            }
        }
    }

    initFaq() {
        const self = this;
        const faq = document.querySelector('.faqs');

        if (!faq) return;

        initCategoriesDropdown();
        initFaqSearch();

        function initFaqSearch() {
            const faqAllTab = faq.querySelector('[data-tab="all"]');
            const faqNotFound = faq.querySelector('.faqs__not-found');
            const faqSearch = faq.querySelector('.search__input');
            const listWithAllFaq = faq.querySelector('[data-tabcontent="all"] .faqs__list');

            if (!faqSearch || !listWithAllFaq) return;

            let currentSearch;
            let searchParams = new URLSearchParams(window.location.search);
            const updateSearchParams = self.debounce(() => {
                if (currentSearch) {
                    searchParams.set('search', currentSearch);
                } else {
                    searchParams.delete('search');
                }

                window.history.replaceState(null, "", "?" + searchParams.toString());
                searchFaq();
            }, 2000);

            faqSearch.addEventListener('input', handleSearchInput);

            async function searchFaq() {
                try {
                    const queryBody = new FormData();

                    queryBody.set('action', 'search_faq');
                    queryBody.set('search', currentSearch);
                    queryBody.set('nonce', GET_CRYPTO_THEME.nonce);

                    const response = await fetch(GET_CRYPTO_THEME.ajaxUrl, {
                        method: 'POST',
                        body: queryBody
                    });
                    const searchedFaq = await response.text();

                    showSearchedFaq(searchedFaq);
                } catch (error) {
                    console.log('Ошибка', error);
                }
            }

            function showSearchedFaq(searchedFaq) {
                faqNotFound.classList.add('faqs__not-found--is-hidden');

                if (searchedFaq) {
                    listWithAllFaq.classList.add('is-active');
                    listWithAllFaq.innerHTML = searchedFaq;
                    self.initFoldedElements();
                } else {
                    faqNotFound.classList.remove('faqs__not-found--is-hidden');
                    listWithAllFaq.classList.remove('is-active');
                }

                if (!faqAllTab.classList.contains('is-active')) faqAllTab.click();
            }

            function handleSearchInput(e) {
                const { target } = e;
                const searchValue = target.value.trim();

                currentSearch = searchValue;
                updateSearchParams();
            }
        }

        function initCategoriesDropdown() {
            const dropdownButton = faq.querySelector('.faqs__categories-button');
            const faqCategoriesList = faq.querySelector('.faqs__categories-list');

            window.addEventListener('click', handleClickOutside);
            dropdownButton.addEventListener('click', handleDropdownButtonClick);

            function handleDropdownButtonClick() {
                dropdownButton.classList.toggle('is-active');
                faqCategoriesList.classList.toggle('is-open');
            }

            function closeDropdown() {
                dropdownButton.classList.remove('is-active');
                faqCategoriesList.classList.remove('is-open');
            }

            function handleClickOutside(e) {
                const { target } = e;
                const isInsideCategories = target.closest('.faqs__categories');

                if (!isInsideCategories) {
                    closeDropdown();
                }
            }
        }
    }

    initScrollTop() {
        const scrollTop = document.querySelector('.scroll-top');

        if (!scrollTop) return;

        scrollTop.addEventListener('click', handleScrollTop);

        function handleScrollTop() {
            window.scrollTo({ top: 0, behavior: "smooth" })
        }
    }

    initMarqueeTabs() {
        const marqueeTabs = document.querySelector('.marquee-tabs');

        if (!marqueeTabs) return;

        const marqueeTabsContent = marqueeTabs.querySelector('.marquee-tabs__content');
        const marqueeTabsItems = [...marqueeTabsContent.children];

        updateMarquee();
        window.addEventListener("resize", updateMarquee);

        function updateMarquee() {
            marqueeTabsContent.innerHTML = "";

            let counter = 1;
            let totalWidth = 0;
            let duration = 0;
            const tabsGap = parseInt(window.getComputedStyle(marqueeTabsContent).gap);

            while ((totalWidth < window.innerWidth * 2) || counter <= 2) {
                marqueeTabsItems.forEach((item) => {
                    const itemClone = item.cloneNode(true);

                    marqueeTabsContent.appendChild(itemClone);
                    duration += 3;
                    totalWidth += itemClone.offsetWidth + tabsGap;
                    marqueeTabsContent.style.animationDuration = `${duration}s`;
                });

                counter++;
            }
        }
    }


    initHeader() {
        const siteHeader = document.querySelector('.site-header');

        if (!siteHeader) return;

        animateHeader();

        function animateHeader() {
            let lastScrollTop;

            window.addEventListener('scroll', handleWindowScroll);

            function handleWindowScroll() {
                const isOpenBurger = siteHeader.querySelector('.burger.is-active');
                const scrollTop = document.documentElement.scrollTop;

                if (scrollTop > 0) {
                    siteHeader.classList.add('is-scrolling');
                } else {
                    siteHeader.classList.remove('is-scrolling');
                }

                if (scrollTop > lastScrollTop && scrollTop > 100 && !isOpenBurger) {
                    siteHeader.classList.add('is-scrolling-down');
                } else {
                    siteHeader.classList.remove('is-scrolling-down');
                }


                lastScrollTop = scrollTop;
            }
        }
    }

    initTabs() {
        const tabsContainers = document.querySelectorAll('[data-tabs]');

        if (!tabsContainers) return;

        tabsContainers.forEach(container => {
            const tabs = container.querySelectorAll('[data-tab]');
            const tabsContents = container.querySelectorAll('[data-tabcontent]');

            tabs.forEach(tab => {
                tab.addEventListener('click', handleTabClick);
            })

            function handleTabClick(e) {
                const { target } = e;
                const tabValue = target.dataset.tab;
                const tabContent = [...tabsContents].find(content => content.dataset.tabcontent === tabValue);

                if (!tabContent) return;

                setActiveTab(target, tabContent);
            }

            function setActiveTab(tab, tabcontent) {
                const activeTab = [...tabs].find(tab => tab.classList.contains('is-active'));
                const activeTabcontent = [...tabsContents].find(tabsContents => tabsContents.classList.contains('is-active'));

                if (activeTab) activeTab.classList.remove('is-active');
                if (activeTabcontent) activeTabcontent.classList.remove('is-active');

                tab.classList.add('is-active');
                tabcontent.classList.add('is-active');
            }
        })
    }

    initFoldedElements() {
        const foldedElements = document.querySelectorAll('[data-fold]');

        if (!foldedElements) return;

        foldedElements.forEach(foldedElement => {
            let foldedElementContent;
            const foldedElementBtn = foldedElement.querySelector('[data-fold-btn]');
            foldedElementContent = foldedElement.querySelectorAll('[data-fold-content]')

            if (foldedElement.classList.contains('is-dropdown')) {
                foldedElementContent = foldedElement.querySelector('[data-fold-content]')
            }

            heightToggleElement(foldedElementBtn, foldedElementContent);
        })

        function heightToggleElement(toggler, blocks) {
            toggler.addEventListener("click", (e) => {
                e.preventDefault();

                if (blocks instanceof NodeList) {
                    blocks.forEach(function (block) {
                        addFunctionality(toggler, block);
                    });
                } else {
                    addFunctionality(toggler, blocks);
                }
            });

            function addFunctionality(toggler, block) {
                if (block.style.height === "0px" || !block.style.height && !block.classList.contains('is-expanded')) {
                    block.style.height = `${block.scrollHeight}px`;
                    toggler.classList.add("is-active");
                    block.classList.add("is-expanded");
                } else {
                    block.style.height = `${block.scrollHeight}px`;
                    window.getComputedStyle(block, null).getPropertyValue("height");
                    block.style.height = "0";
                    toggler.classList.remove("is-active");
                    block.classList.remove("is-expanded");
                }

                block.addEventListener("transitionend", () => {
                    if (block.style.height !== "0px") {
                        block.style.height = "auto";
                    }
                });
            }
        }
    }

    initAccordions() {
        const accordions = document.querySelectorAll('[data-accordion]');

        if (!accordions) return;

        accordions.forEach(accordion => {
            const accordionFoldedElements = accordion.querySelectorAll('[data-fold]');

            accordionFoldedElements.forEach((foldedElement, i) => {
                const foldedElementBtn = foldedElement.querySelector('[data-fold-btn]');
                const foldedElementsWithoutCurrent = Array.from(accordionFoldedElements).filter((element, j) => i !== j);

                foldedElementBtn.addEventListener('click', () => closeOtherFoldedElements(foldedElementsWithoutCurrent));
            })

        })

        function closeOtherFoldedElements(foldedElements) {
            foldedElements.forEach(element => {
                const foldedElementBtn = element.querySelector('[data-fold-btn]');
                const foldedElementContent = element.querySelector('[data-fold-content]');

                foldedElementContent.style.height = `${foldedElementContent.scrollHeight}px`;
                window.getComputedStyle(foldedElementContent, null).getPropertyValue("height");
                foldedElementContent.style.height = "0";
                foldedElementBtn.classList.remove("is-active");
                foldedElementContent.classList.remove("is-expanded");

                foldedElementContent.addEventListener("transitionend", () => {
                    if (foldedElementContent.style.height !== "0px") {
                        foldedElementContent.style.height = "auto";
                    }
                });
            })
        }
    }

    initBurgerMenu() {
        let isOpen;
        const burger = document.querySelector('.burger');
        const burgerMenu = document.querySelector('.menu');

        if (!burger || !burgerMenu) return;

        burger.addEventListener('click', toggleMenu);
        window.addEventListener('click', handleClickOutside);

        function handleClickOutside(e) {
            const { target } = e;
            const isInsideHeader = target.closest('.site-header');
            const isBurger = target.classList.contains('burger');

            if (!isInsideHeader && !isBurger && isOpen) {
                toggleMenu();
            }
        }

        function toggleMenu() {
            isOpen = !isOpen;
            burger.classList.toggle('is-active');
            burgerMenu.classList.toggle('is-open');
        }
    }

    initAnchors() {
        const anchors = document.querySelectorAll('[data-anchor]');

        if (!anchors) return;

        anchors.forEach(link => {
            const href = link.getAttribute('href').slice(1);
            const scrollTarget = document.getElementById(href);

            if (!scrollTarget) {
                return;
            }

            link.addEventListener('click', function (e) {
                e.preventDefault();

                scrollTarget.scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
    }

    initLozad() {
        const lozadElements = document.querySelectorAll('[data-lozad]');

        if (!lozadElements) return;

        lozadElements.forEach(element => {
            const lozadObserver = lozad(element);

            lozadObserver.observe()
        });
    }

    async initTrackArticleViews() {
        try {
            const body = new URLSearchParams({
                'action': 'track_article_views',
                'post_id': GET_CRYPTO_THEME['ID'],
            })
            const response = await fetch(GET_CRYPTO_THEME.ajaxUrl, {
                method: "POST",
                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                body: body,
            });
            const data = await response.json();
        } catch (error) {
            console.log('Ошибка', error);
        }
    }

    debounce(func, delay) {
        let timeout;

        return (...args) => {
            clearTimeout(timeout);

            timeout = setTimeout(() => func(...args), delay);
        }
    }
}

window.addEventListener('DOMContentLoaded', new GetCrypto());