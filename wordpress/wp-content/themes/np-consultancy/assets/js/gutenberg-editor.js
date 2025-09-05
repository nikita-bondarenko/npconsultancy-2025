class GetCryptoGutenbergEditor {
    constructor() {
        this.lozadObserver = null;
        this.isUpdating = false;
        this.lastUpdateTime = 0;
        this.init();
    }

    init() {
        this.initMarqueeTabs();
        this.initTabs();
        this.initFoldedElements();
        this.initAccordions();
        this.initHeaderDropdowns();

        // Инициализируем lozad с задержкой
        this.initLozadWithRetry();
        
        // Добавляем обработчик для событий фокуса на блоках
        this.initBlockFocusHandler();
        
        // Добавляем обработчик для событий ACF
        this.initACFHandler();
    }
    
    initACFHandler() {
        // Обработчик для событий ACF блоков
        if (window.acf) {
            // Слушаем события загрузки ACF блоков
            window.acf.addAction('block_preview_loaded', () => {
                console.log('ACF block preview loaded');
                setTimeout(() => {
                    this.initLozadWithRetry();
                }, 200);
            });
            
            window.acf.addAction('block_form_loaded', () => {
                console.log('ACF block form loaded');
                setTimeout(() => {
                    this.initLozadWithRetry();
                }, 200);
            });
        }
        
        // Альтернативный способ - слушаем изменения в DOM
        const acfObserver = new MutationObserver((mutations) => {
            let acfContentAdded = false;
            
            mutations.forEach((mutation) => {
                if (mutation.type === 'childList') {
                    mutation.addedNodes.forEach(node => {
                        if (node.nodeType === 1) {
                            // Проверяем, есть ли ACF контент
                            if (node.classList && (
                                node.classList.contains('acf-block-preview') ||
                                node.classList.contains('acf-block-fields') ||
                                node.querySelector('.acf-block-preview') ||
                                node.querySelector('.acf-block-fields')
                            )) {
                                acfContentAdded = true;
                            }
                            
                            // Проверяем, есть ли элементы с data-lozad
                            if (node.hasAttribute('data-lozad') || node.querySelector('[data-lozad]')) {
                                acfContentAdded = true;
                            }
                        }
                    });
                }
            });
            
            if (acfContentAdded && isInitialized) {
                console.log('ACF content detected in DOM changes');
                setTimeout(() => {
                    this.initLozadWithRetry();
                }, 300);
            }
        });
        
        // Наблюдаем за всем документом для ACF контента
        acfObserver.observe(document.body, {
            childList: true,
            subtree: true
        });
    }
    
    initBlockFocusHandler() {
        // Обработчик для обновления lozad при фокусе на блоках
        document.addEventListener('click', (e) => {
            const blockElement = e.target.closest('.wp-block');
            if (blockElement && isInitialized) {
                console.log('Block focus detected:', blockElement);
                // Проверяем, не слишком ли часто обновляемся
                const now = Date.now();
                if (now - this.lastUpdateTime > 500) {
                    console.log('Updating lozad after block focus');
                    setTimeout(() => {
                        this.initLozadWithRetry();
                    }, 100);
                } else {
                    console.log('Skipping lozad update - too frequent');
                }
            }
        });
        
        // Обработчик для обновления lozad при изменении режима блока
        const observer = new MutationObserver((mutations) => {
            let shouldUpdate = false;
            let modeChangeDetected = false;
            
            mutations.forEach((mutation) => {
                if (mutation.type === 'attributes' && mutation.attributeName === 'class') {
                    const target = mutation.target;
                    if (target.classList.contains('wp-block')) {
                        // Проверяем изменение режима (просмотр/редактирование)
                        const wasPreview = target.classList.contains('is-preview');
                        const isPreview = target.classList.contains('is-preview');
                        
                        if (wasPreview !== isPreview) {
                            console.log('Block mode change detected:', {
                                block: target,
                                isPreview: isPreview,
                                timestamp: new Date().toISOString()
                            });
                            modeChangeDetected = true;
                        }
                        
                        shouldUpdate = true;
                    }
                } else if (mutation.type === 'childList') {
                    // Проверяем, есть ли новые элементы с data-lozad
                    mutation.addedNodes.forEach(node => {
                        if (node.nodeType === 1 && (node.hasAttribute('data-lozad') || node.querySelector('[data-lozad]'))) {
                            console.log('New lozad element added:', node);
                            shouldUpdate = true;
                        }
                    });
                }
            });
            
            if (shouldUpdate && isInitialized) {
                // Проверяем, не слишком ли часто обновляемся
                const now = Date.now();
                if (now - this.lastUpdateTime > 1000) {
                    console.log('Updating lozad after DOM changes', {
                        modeChange: modeChangeDetected,
                        mutationsCount: mutations.length,
                        timestamp: new Date().toISOString()
                    });
                    setTimeout(() => {
                        this.initLozadWithRetry();
                    }, 200);
                } else {
                    console.log('Skipping lozad update - too frequent', {
                        timeSinceLastUpdate: now - this.lastUpdateTime,
                        modeChange: modeChangeDetected
                    });
                }
            }
        });
        
        // Наблюдаем за изменениями в редакторе
        const editorContent = document.querySelector('.block-editor-block-list__layout');
        if (editorContent) {
            console.log('Setting up MutationObserver for editor content');
            observer.observe(editorContent, {
                attributes: true,
                childList: true,
                subtree: true,
                attributeFilter: ['class']
            });
        } else {
            console.warn('Editor content not found for MutationObserver');
        }
    }

    initHeaderDropdowns() {
        // Инициализация dropdown меню в редакторе
        document.addEventListener('click', (e) => {
            // Находим все dropdown кнопки
            const dropdownBtns = document.querySelectorAll('[data-fold-btn]');
            
            dropdownBtns.forEach(btn => {
                const parent = btn.closest('[data-fold]');
                const content = parent?.querySelector('[data-fold-content]');
                
                if (!content) return;
                
                if (btn.contains(e.target) || e.target === btn) {
                    // Переключаем dropdown
                    e.preventDefault();
                    const isOpen = content.style.display === 'block';
                    content.style.display = isOpen ? 'none' : 'block';
                    parent.classList.toggle('is-open', !isOpen);
                } else if (!parent.contains(e.target)) {
                    // Закрываем dropdown если клик вне его
                    content.style.display = 'none';
                    parent.classList.remove('is-open');
                }
            });
        });

        // Закрываем все dropdown при скролле в редакторе
        const editorCanvas = document.querySelector('.interface-interface-skeleton__content');
        if (editorCanvas) {
            editorCanvas.addEventListener('scroll', () => {
                document.querySelectorAll('[data-fold-content]').forEach(content => {
                    content.style.display = 'none';
                    content.closest('[data-fold]')?.classList.remove('is-open');
                });
            });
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

    initTabs() {
        const tabsContainers = document.querySelectorAll('[data-tabs]');
        console.log(tabsContainers);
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

                activeTab.classList.remove('is-active');
                activeTabcontent.classList.remove('is-active');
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

            this.heightToggleElement(foldedElementBtn, foldedElementContent);
        })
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

    initLozadWithRetry() {
        // Защита от слишком частых обновлений
        const now = Date.now();
        if (this.isUpdating || (now - this.lastUpdateTime) < 1000) {
            console.log('Skipping initLozadWithRetry:', {
                isUpdating: this.isUpdating,
                timeSinceLastUpdate: now - this.lastUpdateTime,
                timestamp: new Date().toISOString()
            });
            return;
        }
        
        console.log('Starting initLozadWithRetry:', {
            timestamp: new Date().toISOString(),
            timeSinceLastUpdate: now - this.lastUpdateTime
        });
        
        this.isUpdating = true;
        this.lastUpdateTime = now;

        // Очищаем предыдущий observer если есть
        if (this.lozadObserver) {
            console.log('Disconnecting previous lozad observer');
            this.lozadObserver.disconnect();
        }

        // Ждем загрузки ACF блоков и DOM
        this.waitForACFBlocks().then(() => {
            console.log('ACF blocks loaded, executing initLozad');
            this.initLozad();
            this.isUpdating = false;
        }).catch(() => {
            console.log('ACF blocks timeout, executing initLozad anyway');
            this.initLozad();
            this.isUpdating = false;
        });
    }

    waitForACFBlocks() {
        return new Promise((resolve, reject) => {
            let attempts = 0;
            const maxAttempts = 20; // 2 секунды максимум
            
            const checkACFBlocks = () => {
                attempts++;
                
                // Проверяем, есть ли элементы с data-lozad
                const lozadElements = document.querySelectorAll('[data-lozad]');
                const acfBlocks = document.querySelectorAll('.acf-block-preview, .acf-block-fields');
                
                console.log('Checking ACF blocks:', {
                    attempts: attempts,
                    lozadElements: lozadElements.length,
                    acfBlocks: acfBlocks.length,
                    timestamp: new Date().toISOString()
                });
                
                // Если есть элементы lozad или ACF блоки загружены
                if (lozadElements.length > 0 || acfBlocks.length > 0) {
                    console.log('ACF blocks found, resolving');
                    resolve();
                    return;
                }
                
                // Если превышено количество попыток
                if (attempts >= maxAttempts) {
                    console.log('ACF blocks timeout, rejecting');
                    reject();
                    return;
                }
                
                // Продолжаем проверку
                setTimeout(checkACFBlocks, 100);
            };
            
            checkACFBlocks();
        });
    }

    initLozad() {
        // Ищем элементы lozad во всем документе, включая динамически загруженный контент
        const lozadElements = document.querySelectorAll('[data-lozad]');

        // Также ищем в ACF блоках
        const acfBlocks = document.querySelectorAll('.acf-block-preview, .acf-block-fields');
        let acfLozadElements = [];
        
        acfBlocks.forEach(block => {
            const elements = block.querySelectorAll('[data-lozad]');
            acfLozadElements = acfLozadElements.concat(Array.from(elements));
        });
        
        // Ищем элементы с классом lozad (альтернативный способ)
        const lozadClassElements = document.querySelectorAll('.lozad');
        
        // Ищем элементы с различными атрибутами для lazy loading
        const dataSrcElements = document.querySelectorAll('[data-src]');
        const dataOriginalElements = document.querySelectorAll('[data-original]');
        const dataImageElements = document.querySelectorAll('[data-image]');
        const lazyElements = document.querySelectorAll('[data-lazy]');
        const loadingElements = document.querySelectorAll('[data-loading]');
        
        // Проверяем HTML-контент ACF блоков на наличие data-lozad
        let htmlLozadElements = [];
        acfBlocks.forEach(block => {
            const html = block.innerHTML;
            if (html && html.includes('data-lozad')) {
                console.log('Found data-lozad in HTML:', {
                    block: block,
                    html: html.substring(0, 200) + '...'
                });
                
                // Создаем временный элемент для парсинга HTML
                const tempDiv = document.createElement('div');
                tempDiv.innerHTML = html;
                const tempElements = tempDiv.querySelectorAll('[data-lozad]');
                htmlLozadElements = htmlLozadElements.concat(Array.from(tempElements));
            }
        });
        
        // Ищем в iframe, если ACF использует их
        const iframes = document.querySelectorAll('iframe');
        let iframeLozadElements = [];
        iframes.forEach(iframe => {
            try {
                const iframeDoc = iframe.contentDocument || iframe.contentWindow.document;
                if (iframeDoc) {
                    const elements = iframeDoc.querySelectorAll('[data-lozad]');
                    iframeLozadElements = iframeLozadElements.concat(Array.from(elements));
                }
            } catch (e) {
                // Игнорируем ошибки доступа к iframe
            }
        });
        
        // Объединяем все найденные элементы
        const allLozadElements = [
            ...lozadElements, 
            ...acfLozadElements, 
            ...lozadClassElements, 
            ...dataSrcElements, 
            ...dataOriginalElements,
            ...dataImageElements,
            ...lazyElements,
            ...loadingElements,
            ...htmlLozadElements, 
            ...iframeLozadElements
        ];
        
        // Убираем дубликаты
        const uniqueLozadElements = Array.from(new Set(allLozadElements));

        console.log('Lozad search results:', {
            documentElements: lozadElements.length,
            acfElements: acfLozadElements.length,
            lozadClassElements: lozadClassElements.length,
            dataSrcElements: dataSrcElements.length,
            dataOriginalElements: dataOriginalElements.length,
            dataImageElements: dataImageElements.length,
            lazyElements: lazyElements.length,
            loadingElements: loadingElements.length,
            htmlLozadElements: htmlLozadElements.length,
            iframeElements: iframeLozadElements.length,
            uniqueElements: uniqueLozadElements.length,
            acfBlocksCount: acfBlocks.length,
            iframesCount: iframes.length
        });

        if (!uniqueLozadElements || uniqueLozadElements.length === 0) {
            console.log('No lozad elements found in document or ACF blocks');
            
            // Дополнительная диагностика
            console.log('ACF blocks content sample:', Array.from(acfBlocks).slice(0, 2).map(block => ({
                className: block.className,
                innerHTML: block.innerHTML.substring(0, 300) + '...'
            })));
            return;
        }

        // Создаем новый IntersectionObserver для всех элементов
        this.lozadObserver = new IntersectionObserver((entries) => {
            console.log('IntersectionObserver triggered:', entries.length, 'entries');
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const element = entry.target;
                    console.log('Loading lozad element:', element);
                    this.loadLozadElement(element);
                }
            });
        }, {
            rootMargin: '50px 0px',
            threshold: 0.1
        });

        // Наблюдаем за всеми элементами
        let observedCount = 0;
        let alreadyLoadedCount = 0;
        
        uniqueLozadElements.forEach(element => {
            if (!element.classList.contains('lozad-loaded')) {
                // Проверяем, может изображение уже загружено
                if (element.tagName === 'IMG' && element.src && element.src !== element.getAttribute('data-lozad')) {
                    console.log('Element already loaded:', element);
                    element.classList.add('lozad-loaded');
                    element.classList.remove('lozad');
                    alreadyLoadedCount++;
                } else {
                    console.log('Observing element:', element);
                    this.lozadObserver.observe(element);
                    observedCount++;
                }
            } else {
                console.log('Element already processed:', element);
            }
        });
        
        console.log('Lozad initialization complete:', {
            total: uniqueLozadElements.length,
            observed: observedCount,
            alreadyLoaded: alreadyLoadedCount
        });
    }

    loadLozadElement(element) {
        if (element.classList.contains('lozad-loaded')) {
            console.log('Element already loaded, skipping:', element);
            return;
        }

        try {
            const src = element.getAttribute('data-lozad');
            console.log('Loading lozad element:', {
                element: element,
                src: src,
                tagName: element.tagName,
                timestamp: new Date().toISOString()
            });
            
            if (src) {
                if (element.tagName === 'IMG') {
                    // Для изображений добавляем обработчики событий
                    element.onload = () => {
                        console.log('Image loaded successfully:', src);
                        element.classList.add('lozad-loaded');
                        element.classList.remove('lozad');
                        this.lozadObserver.unobserve(element);
                    };
                    element.onerror = () => {
                        console.warn('Failed to load image:', src);
                        element.classList.add('lozad-loaded'); // Все равно помечаем как загруженное
                        element.classList.remove('lozad');
                        this.lozadObserver.unobserve(element);
                    };
                    element.src = src;
                } else {
                    // Для элементов с background-image
                    console.log('Setting background image:', src);
                    element.style.backgroundImage = `url(${src})`;
                    element.classList.add('lozad-loaded');
                    element.classList.remove('lozad');
                    this.lozadObserver.unobserve(element);
                }
            } else {
                console.warn('No src attribute found for lozad element:', element);
            }
        } catch (error) {
            console.warn('Error loading lozad element:', element, error);
        }
    }

    heightToggleElement(toggler, blocks) {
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

let isInitialized = false;
let editorInstance = null;

// Функция для инициализации редактора
function initializeEditor() {
    if (!isInitialized) {
        const blocks = wp.data.select('core/block-editor').getBlocks();
        if (blocks.length > 0) {
            console.log('Initializing Gutenberg Editor...');
            editorInstance = new GetCryptoGutenbergEditor();
            isInitialized = true;
        }
    }
}

// Функция для обновления lozad с защитой от частых вызовов
let updateTimeout = null;
function updateLozad() {
    if (editorInstance && isInitialized) {
        // Проверяем, не слишком ли часто обновляемся
        const now = Date.now();
        if (now - editorInstance.lastUpdateTime > 2000) {
            // Отменяем предыдущий таймаут
            if (updateTimeout) {
                clearTimeout(updateTimeout);
            }
            
            updateTimeout = setTimeout(() => {
                editorInstance.initLozadWithRetry();
                updateTimeout = null;
            }, 300);
        }
    }
}

// Основной обработчик событий Gutenberg
wp.data.subscribe(() => {
    const blocks = wp.data.select('core/block-editor').getBlocks();
    
    // Инициализируем редактор при первом загрузке блоков
    if (!isInitialized && blocks.length > 0) {
        setTimeout(initializeEditor, 1000);
    }
});

// Дополнительная инициализация при загрузке страницы
document.addEventListener('DOMContentLoaded', () => {
    setTimeout(initializeEditor, 500);
});

// Глобальная функция для обновления lozad (для совместимости)
window.updateLozad = updateLozad;