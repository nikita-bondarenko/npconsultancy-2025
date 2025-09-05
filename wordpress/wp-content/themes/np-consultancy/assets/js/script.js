"use strict";

const MAX_MEDIA_1200 = window.matchMedia('(max-width: 1200px)').matches;

const initWhyUaeSlider = () => {
    const whyUaeSection = document.querySelector('.why-uae');

    if (!whyUaeSection) return;

    const whyUaeSliderPrev = whyUaeSection.querySelector('.arrow--prev');
    const whyUaeSliderNext = whyUaeSection.querySelector('.arrow--next');
    const whyUaeSlider = whyUaeSection.querySelector('.why-uae__slider');
    const options = {
        slidesPerView: 'auto',
        spaceBetween: 8,
        grabCursor: true,
        navigation: {
            prevEl: whyUaeSliderPrev,
            nextEl: whyUaeSliderNext,
        },
        pagination: {
            el: '.swiper-pagination',
            clickable: true
        },
        breakpoints: {
            576: {
                spaceBetween: 24
            }
        }
    }

    if (!whyUaeSlider) return;

    const whyUaeSliderSwiper = new Swiper(whyUaeSlider, options);
}

const initLozad = () => {
    const lozadElements = document.querySelectorAll('[data-lozad]');

    if (!lozadElements) return;

    lozadElements.forEach(element => {
        const lozadObserver = lozad(element);

        lozadObserver.observe();
    })
}

const initHeader = () => {
    const header = document.querySelector('.site-header');

    if (!header) return;


    let lastScrollTop;

    window.addEventListener('scroll', toggleScrollingClass);
    window.addEventListener('scroll', animateHeader);

    function animateHeader() {
        const scrollTop = document.documentElement.scrollTop;

        if (scrollTop > lastScrollTop && scrollTop > 48) {
            header.classList.add('is-scrolling-down');
        } else {
            header.classList.remove('is-scrolling-down');
        }

        lastScrollTop = scrollTop;
    }

    function toggleScrollingClass() {
        const scrollTop = document.documentElement.scrollTop;

        if (scrollTop > 0) {
            header.classList.add('is-scrolling');
        } else {
            header.classList.remove('is-scrolling');
        }
    }
}

const initBurgerMenu = () => {
    const menu = document.querySelector(".site-header__panel");
    const burger = document.querySelector(".burger");

    if (!menu || !burger) return;

    const menuOverlay = document.querySelector(".site-header__overlay");
    const menuClose = menu.querySelector(".site-header__panel-close");
    const menuAnchors = menu.querySelectorAll('[data-anchor]');

    if (menuClose) menuClose.addEventListener("click", closeBurgerMenu);
    if (menuOverlay) menuOverlay.addEventListener("click", closeBurgerMenu);
    if (menuAnchors) initMenuAnchors();

    burger.addEventListener("click", openBurgerMenu);

    function initMenuAnchors() {
        menuAnchors.forEach(anchor => anchor.addEventListener('click', closeBurgerMenu));
    }

    function closeBurgerMenu() {
        menu.classList.remove("is-open");
        menuOverlay.classList.remove('is-visible');
        document.body.classList.remove('is-lock');
    }

    function openBurgerMenu() {
        menu.classList.add("is-open");
        menuOverlay.classList.add('is-visible');
        document.body.classList.add('is-lock');
    }
};

const initFoldedElements = () => {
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
}

const initAccordions = () => {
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

const initAnchors = () => {
    const anchors = document.querySelectorAll('[data-anchor]');

    if (!anchors) return;

    const header = document.querySelector('.site-header');
    const headerHeight = header.offsetHeight;

    anchors.forEach(link => {

        link.addEventListener('click', function (e) {
            e.preventDefault();

            const href = this.getAttribute('href');
            const scrollTarget = document.querySelector(href);
            const topOffset = headerHeight;
            const elementPosition = scrollTarget.getBoundingClientRect().top;
            const offsetPosition = elementPosition - topOffset;

            window.scrollBy({
                top: offsetPosition,
                behavior: 'smooth'
            });
        });
    });

}

const initAnimations = () => {
    if (!gsap || MAX_MEDIA_1200) return;

    gsap.registerPlugin(ScrollTrigger);

    animateHero();
    animateCards();
    animateWeWorkFor();
    animateWhyUae();
    animateFaqs();
    animateWantUse();
    animateHasRequest();

    function animateHero() {
        const tl = gsap.timeline({
            onComplete: function () {
                const header = document.querySelector('.site-header');

                header.style.transform = '';
                header.style.transition = 'all 0.3s ease-in-out';
            }
        });

        tl
            .from('.hero__image', { opacity: 0, duration: 1, delay: 0.5 })
            .from('.hero__title', { opacity: 0, duration: 1 }, "-=1")
            .from('.site-header', { yPercent: -100, duration: 1 }, "-=0.5")
            .from('.hero__text', { opacity: 0, duration: 1 })
            .from('.hero__button', { opacity: 0, duration: 1 })
    }

    function animateCards() {
        const blocksWithCards = document.querySelectorAll('.block-with-cards');

        if (!blocksWithCards) return;

        blocksWithCards.forEach(block => {
            const blockSection = block.closest('section');
            const blockCardsWrapper = block.querySelector('.block-with-cards__list');
            const blockImages = block.querySelectorAll('.block-with-cards__image');
            const blockCards = block.querySelectorAll('.animation-card');
            const tl = gsap.timeline({
                defaults: {
                    ease: "none",
                },
                scrollTrigger: {
                    trigger: blockSection,
                    start: "top top",
                    end: `+=${blockCards.length - 1}000`,
                    scrub: 1,
                    pin: true,
                    invalidateOnRefresh: true,
                }
            });

            setLastCardHeight();

            blockCards.forEach((card, i) => {
                if (i !== 0) {
                    const cardHeight = card.scrollHeight;

                    tl
                        .to(card, { opacity: 1, top: i * 28 })
                        .to(blockCards[i + 1], { opacity: 0.5 }, '<')
                        .to(blockImages[i], { opacity: 1 }, '<')
                        .to(blockImages[i - 1], { opacity: 0 }, '<')
                        .to(blockCardsWrapper, { height: cardHeight + i * 28, duration: 0 })
                } else {
                    tl.to({}, 0.1, {})
                }
            })

            function setLastCardHeight() {
                const blockImagesWrapper = block.querySelector('.block-with-cards__images');
                const lastCard = blockCards[blockCards.length - 1];
                const lastCardHeight = lastCard.scrollHeight;
                const cardsGaps = (blockCards.length - 1) * 28;
                const blockImagesWrapperHeight = blockImagesWrapper.scrollHeight;
                const allCardsHeight = cardsGaps + lastCardHeight;

                if (allCardsHeight < blockImagesWrapperHeight) {
                    const needleHeight = blockImagesWrapperHeight - cardsGaps;

                    lastCard.style.height = needleHeight + "px";
                }
            }
        })
    }

    function animateWhyUae() {
        const whyUae = document.querySelector('.why-uae');

        if (!whyUae) return;

        const tl = gsap.timeline(
            {
                scrollTrigger: {
                    trigger: whyUae,
                    start: "top center",
                    end: `bottom bottom`
                }
            }
        );

        tl.from(whyUae, { opacity: 0, duration: 1 })

    }

    function animateWeWorkFor() {
        const weWorkFor = document.querySelector('.we-work-for');

        if (!weWorkFor) return;

        const tl = gsap.timeline({
            scrollTrigger: {
                trigger: weWorkFor,
                start: "top center",
                end: `bottom bottom`
            }
        })
        const weWorkForTitle = weWorkFor.querySelector('.we-work-for__title');
        const weWorkForOddItems = weWorkFor.querySelectorAll('.we-work-for__item:nth-child(odd)');
        const weWorkForEvenItems = weWorkFor.querySelectorAll('.we-work-for__item:nth-child(even)');

        tl.from(weWorkForTitle, { opacity: 0, duration: 1 })

        weWorkForOddItems.forEach((item, i) => {
            if (i === 0) {
                tl.from(item, { opacity: 0, duration: 1 }, "-=0.5")
            } else {
                tl.from(item, { opacity: 0, duration: 1 }, "-=1")
            }
        })

        weWorkForEvenItems.forEach((item, i) => {
            if (i === 0) {
                tl.from(item, { opacity: 0, duration: 1 })
            } else {
                tl.from(item, { opacity: 0, duration: 1 }, "-=1")
            }
        })
    }

    function animateWantUse() {
        const wantUse = document.querySelector('.want-use');

        if (!wantUse) return;

        const wantUseTitle = wantUse.querySelector('.want-use__title');
        const wantUseText = wantUse.querySelector('.want-use__text');
        const wantUseButton = wantUse.querySelector('.want-use__button');
        const tl = gsap.timeline({
            scrollTrigger: {
                trigger: wantUse,
                start: "top center",
                end: `bottom bottom`
            }
        })

        tl
            .from(wantUseTitle, { opacity: 0, duration: 0.5 })
            .from(wantUseText, { opacity: 0, duration: 0.5 })
            .from(wantUseButton, { opacity: 0, duration: 0.5 })
    }

    function animateFaqs() {
        const faqs = document.querySelector('.faqs');

        if (!faqs) return;

        const faqsTitle = faqs.querySelector('.faqs__title');

        gsap.from(faqsTitle, {
            scrollTrigger: {
                trigger: faqs,
                start: "top center",
                end: `bottom bottom`
            }, opacity: 0, duration: 1
        })

    }

    function animateHasRequest() {
        const hasRequest = document.querySelector('.has-request');

        if (!hasRequest) return;

        const hasRequestTitle = hasRequest.querySelector('.has-request__title');
        const hasRequestText = hasRequest.querySelector('.has-request__text');
        const hasRequestButton = hasRequest.querySelector('.has-request__button');
        const hasRequestImage = hasRequest.querySelector('.has-request__image');
        const tl = gsap.timeline({
            scrollTrigger: {
                trigger: hasRequest,
                start: "top center",
                end: `bottom bottom`
            }
        })

        tl
            .from(hasRequestImage, { opacity: 0, duration: 0.5 })
            .from(hasRequestTitle, { opacity: 0, duration: 0.5 }, '<')
            .from(hasRequestText, { opacity: 0, duration: 0.5 })
            .from(hasRequestButton, { opacity: 0, duration: 0.5 })
    }
}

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
        if (block.style.height === "0px" || !block.style.height) {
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

// ===== Merged from about.js =====
// Простая анимация счетчиков в секции .about
const initAboutSectionAnimation = () => {
    const counters = document.querySelectorAll('.about__subtitle');
    if (!counters || counters.length === 0) return;
    let animated = false;

    function animateNumber(element, target, duration = 2000) {
        const start = 0;
        const startTime = performance.now();

        function update(currentTime) {
            const elapsed = currentTime - startTime;
            const progress = Math.min(elapsed / duration, 1);
            const easeOut = 1 - Math.pow(1 - progress, 3);
            const current = Math.floor(start + (target - start) * easeOut);
            element.textContent = element.textContent.replace(/^\d+/, current);
            if (progress < 1) {
                requestAnimationFrame(update);
            }
        }

        requestAnimationFrame(update);
    }

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting && !animated) {
                animated = true;
                counters.forEach((counter, index) => {
                    const text = counter.textContent || '';
                    const numberMatch = text.match(/\d+/);
                    const number = numberMatch ? parseInt(numberMatch[0]) : 0;
                    setTimeout(() => {
                        animateNumber(counter, number);
                    }, index * 200);
                });
            }
        });
    }, { threshold: 0.5 });

    const section = document.querySelector('.about');
    if (section) {
        observer.observe(section);
    }
}

// ===== Merged from advantages.js (generic accordion for .accordion-item) =====
const initAccordionFunction = () => {
    const accordionItems = document.querySelectorAll('.accordion-item');
    if (!accordionItems || accordionItems.length === 0) return;

    function toggleAccordion(item) {
        const wrapper = item.querySelector('.accordion-item__wrapper');
        const content = item.querySelector('.accordion-item__content');
        const isActive = item.classList.contains('active');

        if (isActive) {
            item.classList.remove('active');
            if (wrapper) wrapper.style.height = '0px';
        } else {
            accordionItems.forEach(otherItem => {
                if (otherItem !== item) {
                    otherItem.classList.remove('active');
                    const otherWrapper = otherItem.querySelector('.accordion-item__wrapper');
                    if (otherWrapper) {
                        otherWrapper.style.height = '0px';
                    }
                }
            });
            item.classList.add('active');
            if (wrapper && content) {
                const contentHeight = content.scrollHeight;
                wrapper.style.height = contentHeight + 'px';
            }
        }
    }

    accordionItems.forEach(item => {
        const heading = item.querySelector('.accordion-item__heading');
        const wrapper = item.querySelector('.accordion-item__wrapper');
        if (heading && wrapper) {
            wrapper.style.height = '0px';
            wrapper.style.overflow = 'hidden';
            wrapper.style.transition = 'height 0.3s ease-in-out';
            item.addEventListener('click', function () {
                toggleAccordion(item);
            });
            item.style.cursor = 'pointer';
        }
    });
}

// ===== Merged from cases.js =====
const initServiceCasesSwiper = () => {
    const serviceCasesSections = document.querySelectorAll('.service-cases');
    if (!serviceCasesSections || serviceCasesSections.length === 0) return;
    Array.from(serviceCasesSections).forEach(serviceCasesSection => {
        const serviceCasesSliderPrev = serviceCasesSection.querySelector('.arrow--prev');
        const serviceCasesSliderNext = serviceCasesSection.querySelector('.arrow--next');
        const serviceCasesSlider = serviceCasesSection.querySelector('.service-cases__swiper');
        const options = {
            slidesPerView: 'auto',
            spaceBetween: 8,
            grabCursor: true,
            navigation: {
                prevEl: serviceCasesSliderPrev,
                nextEl: serviceCasesSliderNext,
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true
            },
            breakpoints: {
                576: {
                    spaceBetween: 24
                }
            }
        }
        if (!serviceCasesSlider) return;
        new Swiper(serviceCasesSlider, options);
    })
}

const initPutServiceCaseContentToModal = () => {
    const casesItems = document.querySelectorAll('.service-case');
    if (!casesItems || casesItems.length === 0) return;
    const modalContentElement = document.querySelector('#modal-text .modal__text');
    Array.from(casesItems).forEach((caseItem) => {
        const content = caseItem.querySelector('.service-case__content')
        const button = caseItem.querySelector('.np-button')
        if (content && modalContentElement && button) {
            button.addEventListener('click', () => {
                modalContentElement.innerHTML = content.innerHTML
            })
        }
    })
}

// ===== Merged from feedbacks.js =====
const initFeedbacksSwiper = () => {
    const feedbacksSections = document.querySelectorAll('.feedbacks');
    if (!feedbacksSections || feedbacksSections.length === 0) return;
    Array.from(feedbacksSections).forEach(feedbacksSection => {
        const feedbacksSliderPrev = feedbacksSection.querySelector('.arrow--prev');
        const feedbacksSliderNext = feedbacksSection.querySelector('.arrow--next');
        const feedbacksSlider = feedbacksSection.querySelector('.feedbacks__swiper');
        const options = {
            slidesPerView: 'auto',
            spaceBetween: 8,
            grabCursor: true,
            navigation: {
                prevEl: feedbacksSliderPrev,
                nextEl: feedbacksSliderNext,
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true
            },
            breakpoints: {
                576: {
                    spaceBetween: 24
                }
            }
        }
        if (!feedbacksSlider) return;
        new Swiper(feedbacksSlider, options);
    })
}

// ===== Merged from modal.js =====
const openModal = (modal) => {
    document.body.style.overflow = 'hidden'
    modal.classList.add('open')
}

const closeModal = (modal) => {
    modal.classList.remove('open')
    document.body.style.overflow = ''
}

let openOfferModalTimeout = ''

const initOpenOfferModal = () => {
    openOfferModalTimeout = setTimeout(() => {
        const offerModal = document.querySelector('#modal-offer')
        if (offerModal) {
            offerModal.classList.add('open')
        }
    },30000)
}

const initModalFunction = () => {
    const openButtons = document.querySelectorAll('.open-modal-button')
    const modals = document.querySelectorAll('.modal')

    Array.from(openButtons).forEach(button => button.addEventListener('click', (e) => {
        clearTimeout(openOfferModalTimeout)
        e.preventDefault();
        const modalId = button.dataset.openModalWithId
        Array.from(modals).forEach(modal => {
            if (modal.id !== modalId) {
                closeModal(modal)
            }
        })
        Array.from(modals).forEach(modal => {
            if (modal.id == modalId) {
                openModal(modal)
            }
        })
    }))

    Array.from(modals).forEach(modal => {
        modal.addEventListener('click', () => {
            closeModal(modal)
        })
        const modalWindow = modal.querySelector('.modal__window')
        if (modalWindow) {
            modalWindow.addEventListener("click", (e) => {
                e.stopPropagation()
            })
        }
        const closeButtons = modal.querySelectorAll('.modal__close')
        Array.from(closeButtons).forEach(button => button.addEventListener('click', (e) => {
            e.preventDefault()
            closeModal(modal)
        }))
    })
}

const initSelectFunction = () => {
    const selects = document.querySelectorAll('.select')
    Array.from(selects).forEach(select => {
        const input = select.querySelector('input')
        const options = select.querySelectorAll('.select__option')
        const value = select.querySelector('.select__value')
        select.addEventListener('click', (e) => {
            e.preventDefault()
            e.stopPropagation()
            select.classList.toggle('open')
            select.focus()
        })
        Array.from(options).forEach(option => option.addEventListener('click', (e) => {
            e.preventDefault()
            e.stopPropagation()
            if (input) input.value = option.dataset.value || ''
            if (value) value.textContent = option.textContent
            Array.from(options).forEach(opt => opt.classList.remove('selected'))
            option.classList.add('selected')
            select.focus()
            select.classList.remove('open')
        }))
        select.addEventListener('focusout', (e) => {
            if (!select.contains(e.relatedTarget)) {
                select.classList.remove('open')
            }
        })
    })
}

const initCheckboxFunction = () => {
    const checkboxes = document.querySelectorAll('.checkbox')
    Array.from(checkboxes).forEach(checkbox => {
        const button = checkbox.querySelector('.checkbox__button')
        const input = checkbox.querySelector('input')
        if (!button || !input) return;
        button.addEventListener('click', (e) => {
            e.preventDefault()
            const checked = input.checked
            input.checked = !checked
            button.classList.toggle('checked', !checked)
        })
    })
}

const initFormFunction = () => {
    initSelectFunction()
    initCheckboxFunction()
    const forms = document.querySelectorAll('.form')
    Array.from(forms).forEach(form => {
        const nameInput = form.elements.name
        const wayInput = form.elements.way
        const phoneInput = form.elements.phone
        const telegramInput = form.elements.telegram
        const emailInput = form.elements.email
        const agreementInput = form.elements.agreement
        const submitButton = form.querySelector('.submit')
        const timeoutsIds = { name: '', phone: '', telegram: '', email: '', agreement: '' }

        const setError = ({ key }) => {
            const element = form.querySelector(`.${key}`)
            if (!element) return
            clearTimeout(timeoutsIds[key])
            element.classList.add('error')
            const timeoutId = setTimeout(() => {
                element.classList.remove('error')
            }, 3000)
            timeoutsIds[key] = timeoutId
        }

        const validate = () => {
            const requiredFieldValidationObject = {
                name: false,
                agreement: false,
                ...(wayInput.value === 'phone' ? { phone: false } : wayInput.value === 'telegram' ? { telegram: false } : { email: false })
            }
            Object.entries(form.elements).forEach(([key, element]) => {
                const value = element.value
                if (key === 'name') {
                    if (value.trim().length > 0) requiredFieldValidationObject.name = true
                }
                if (key === 'agreement') {
                    if (element.checked) requiredFieldValidationObject.agreement = true
                }
                if (key === 'phone' && requiredFieldValidationObject.hasOwnProperty('phone')) {
                    if (value.split('').filter(symbol => Number.isInteger(Number(symbol))).length === 11) {
                        requiredFieldValidationObject.phone = true
                    }
                }
                if (key === 'telegram' && requiredFieldValidationObject.hasOwnProperty('telegram')) {
                    if (value.trim().length > 0) requiredFieldValidationObject.telegram = true
                }
                if (key === 'email' && requiredFieldValidationObject.hasOwnProperty('email')) {
                    const lastAtIndex = value.lastIndexOf('@')
                    const lastDoteIndex = value.lastIndexOf('.')
                    if (lastAtIndex > 2 && lastDoteIndex - lastAtIndex > 2 && value.length > lastDoteIndex - 1) {
                        requiredFieldValidationObject.email = true
                    }
                }
            })
            return requiredFieldValidationObject
        }

        nameInput?.addEventListener('keydown', (e) => {
            if (Number.isInteger(Number(e.key))) e.preventDefault()
        })
        phoneInput?.addEventListener('keydown', (e) => {
            if (!Number.isInteger(Number(e.key))) e.preventDefault()
        })

        const putFieldInHtml = ({ label, value }) => {
            return value && value?.trim().length > 0 ? `<p><strong>${label}:</strong>${value}</p>` : ''
        }

        submitButton.addEventListener('click', async (e) => {
            e.preventDefault()
            const validationResult = validate()
            if (Object.values(validationResult).every(Boolean)) {
                const wayValue = form.querySelector('.way .select__value')?.textContent

                // Подготавливаем данные для отправки в Telegram
                const formData = {
                    name: nameInput.value.trim(),
                    'preferred_contact': wayValue ? wayValue.replace(/\s+/g, ' ').trim() : '',
                    phone: phoneInput.value.trim(),
                    telegram: telegramInput.value.trim(),
                    email: emailInput.value.trim()
                }

                // Проверяем, что плагин Telegram Notifications доступен
                if (typeof window.telegramFormNonce === 'undefined') {
                    console.error('Telegram Notifications plugin not available')
                    return
                }

                // Отправляем данные через Telegram Notifications плагин
                try {
                    submitButton.classList.add('pending')

                    const response = await fetch(GET_NP_THEME.ajaxUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                        },
                        body: new URLSearchParams({
                            action: 'send_telegram_form_notification',
                            nonce: window.telegramFormNonce || '',
                            form_data: JSON.stringify(formData),
                            page_url: window.location.href,
                            page_title: document.title
                        })
                    })

                    const result = await response.json()

                    if (result.success) {
                        console.log('Telegram notification sent successfully')
                    } else {
                        console.error('Failed to send Telegram notification:', result.data)
                        // Можно добавить уведомление пользователю об ошибке
                        return
                    }
                } catch (error) {
                    console.error('Error sending Telegram notification:', error)
                    return
                } finally {
                    // Очищаем форму и показываем модальное окно
                    if (nameInput) nameInput.value = ''
                    if (phoneInput) phoneInput.value = ''
                    if (telegramInput) telegramInput.value = ''
                    if (emailInput) emailInput.value = ''
                    submitButton.classList.remove('pending')

                    const modals = document.querySelectorAll('.modal')
                    Array.from(modals).forEach(modal => {
                        if (modal.id !== 'modal-success') {
                            closeModal(modal)
                        } else {
                            openModal(modal)
                            setTimeout(() => {
                                closeModal(modal)
                            }, 3000)
                        }
                    })
                }
            } else {
                Object.entries(validationResult).forEach(([key, ok]) => {
                    if (!ok) setError({ key })
                })
            }
        })
    })
}

window.addEventListener("DOMContentLoaded", (e) => {
    initLozad();
    initFoldedElements();
    initAccordions();
    initWhyUaeSlider();
    initHeader();
    initAnchors();
    initBurgerMenu();
    initAnimations();
    initScrollRevealAnimations();
    initAboutSectionAnimation();
    initAccordionFunction();
    initServiceCasesSwiper();
    initPutServiceCaseContentToModal();
    initFeedbacksSwiper();
    initModalFunction();
    initOpenOfferModal();
    initFormFunction();
});

// Reveal on scroll for multiple sections without changing markup
function initScrollRevealAnimations() {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.15, rootMargin: '0px 0px -10% 0px' });

    // Helper to apply .reveal with optional stagger inside a container
    function revealChildren(container, selector) {
        const nodes = container.querySelectorAll(selector);
        if (!nodes || nodes.length === 0) return;
        nodes.forEach((node, index) => {
            node.classList.add('reveal');
            node.style.setProperty('--reveal-delay', `${index * 200}ms`);
            observer.observe(node);
        });
    }

    // About
    document.querySelectorAll('.about').forEach(section => {
        revealChildren(section, '.about__title, .about__body, .about__item');
    });

    // Services (homepage)
    document.querySelectorAll('.services').forEach(section => {
        revealChildren(section, '.services__title, .services__item');
    });

    // Team
    document.querySelectorAll('.team').forEach(section => {
        revealChildren(section, '.team__title, .team__content, .team__image');
    });

    document.querySelectorAll('.advantages').forEach(section => {
        revealChildren(section, '.advantages__title, .advantages__list, .advantages__item');
    });


    // Service cases
    document.querySelectorAll('.service-cases').forEach(section => {
        revealChildren(section, '.service-cases__title, .service-cases__arrows, .service-cases__card');
    });

    // Feedbacks
    document.querySelectorAll('.feedbacks').forEach(section => {
        revealChildren(section, '.feedbacks__title, .feedbacks__arrows, .feedbacks__card');
    });

    // Steps (service)
    document.querySelectorAll('.service-steps').forEach(section => {
        revealChildren(section, '.service-steps__title, .service-steps__item, .service-steps__image');
    });

    document.querySelectorAll('.service-components').forEach(section => {
        revealChildren(section, '.service-components__title, .service-components__item, .service-component__content');
    });
}
