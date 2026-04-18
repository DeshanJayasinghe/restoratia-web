;(function ($) {
    'use strict'

    const $window = $(window)
    const $document = $(document)
    const $htmlBody = $('html, body')

    const config = {
        animationDuration: 800,
        headerOffset: 80,
        sliderDelay: 5000,
        debounceDelay: 250,
    }

    $document.ready(function () {
        initializeComponents()
    })

    function initializeComponents() {
        initializeSliders()
        initializeAnimations()
        initializeForms()
        initializeResponsive()
        initializeLanguageSwitcher()
        initializeGallery()
        initializeSmoothScroll()
    }

    function initializeSliders() {
        const $bannerSlider = $('.banner-slider')
        if ($bannerSlider.length && typeof Swiper !== 'undefined') {
            new Swiper('.banner-slider', {
                loop: true,
                autoplay: {
                    delay: config.sliderDelay,
                    disableOnInteraction: false,
                    pauseOnMouseEnter: true,
                },
                navigation: {
                    nextEl: '.swiper-button-next',
                    prevEl: '.swiper-button-prev',
                },
                effect: 'fade',
                fadeEffect: {
                    crossFade: true,
                },
                lazy: {
                    loadPrevNext: true,
                },
                preloadImages: false,
                speed: 1000,
            })
        }

        const $testimonialSlider = $('.testimonial-slider')
        if ($testimonialSlider.length && typeof $.fn.owlCarousel !== 'undefined') {
            $testimonialSlider.owlCarousel({
                loop: true,
                margin: 30,
                nav: true,
                dots: true,
                autoplay: true,
                autoplayTimeout: config.sliderDelay,
                autoplayHoverPause: true,
                smartSpeed: 1000,
                responsive: {
                    0: {items: 1},
                    768: {items: 2},
                    992: {items: 3},
                },
            })
        }
    }

    function initializeAnimations() {
        if (typeof WOW !== 'undefined') {
            new WOW({
                boxClass: 'wow',
                animateClass: 'animated',
                offset: 100,
                mobile: true,
                live: true,
            }).init()
        }

        if (typeof $.fn.parallax !== 'undefined') {
            const parallaxElements = [
                {selector: '.parallax-scene-1', speed: 0.5},
                {selector: '.parallax-scene-2', speed: 0.3},
                {selector: '.parallax-scene-3', speed: 0.7},
            ]

            parallaxElements.forEach((element) => {
                const $el = $(element.selector)
                if ($el.length) {
                    $el.parallax('50%', element.speed)
                }
            })
        }
    }

    function initializeForms() {
        const formConfigs = [
            {
                selector: '.newsletter-form form, form.newsletter-form, .subscribe-form',
            },
            {
                selector: '.booking-form form, form.booking-form, .reservation-form',
            },
        ]

        formConfigs.forEach((config) => {
            $document.on('submit', config.selector, function (e) {
                const $form = $(this)
                const action = $form.attr('action')

                if (!action) return

                e.preventDefault()
                handleFormSubmit($form)
            })
        })
    }

    function handleFormSubmit($form) {
        const $submitBtn = $form.find('button[type="submit"]')
        const formData = $form.serialize()

        $.ajax({
            url: $form.attr('action'),
            type: $form.attr('method') || 'POST',
            data: formData,
            dataType: 'json',
            beforeSend: () => {
                $submitBtn.prop('disabled', true).addClass('loading')
            },
            success: (response) => {
                if (response.error === false || response.success === true) {
                    const message = response.message
                    showMessage(message, 'success')
                    $form[0].reset()
                } else {
                    const errorMessage = response.message || 'An error occurred. Please try again.'
                    showMessage(errorMessage, 'error')
                }
            },
            error: (xhr) => {
                const errorMessage = xhr.responseJSON?.message || 'An error occurred. Please try again.'
                showMessage(errorMessage, 'error')
            },
            complete: () => {
                $submitBtn.prop('disabled', false).removeClass('loading')
            },
        })
    }

    function showMessage(message, type) {
        if (typeof Theme !== 'undefined') {
            if (type === 'success' && Theme.showSuccess) {
                Theme.showSuccess(message)
            } else if (type === 'error' && Theme.showError) {
                Theme.showError(message)
            }
        } else {
            console[type === 'error' ? 'error' : 'log'](message)
        }
    }

    function initializeResponsive() {
        let resizeTimer
        const $navigation = $('.navigation')

        function handleResize() {
            clearTimeout(resizeTimer)
            resizeTimer = setTimeout(() => {
                const windowWidth = $window.width()
                const windowHeight = $window.height()

                if (windowWidth <= 768) {
                    $navigation.css('max-height', windowHeight - 100)
                } else {
                    $navigation.css('max-height', '')
                }
            }, config.debounceDelay)
        }

        $window.on('resize orientationchange', handleResize)
        handleResize()
    }

    function initializeLanguageSwitcher() {
        const $languageDropdown = $('.language-dropdown')
        if (!$languageDropdown.length) return

        const $languageToggle = $('#language-switcher-dropdown')
        const $languageMenu = $languageToggle.siblings('.language-menu')
        let hoverTimeout

        function toggleDropdown(show) {
            $languageToggle.attr('aria-expanded', show)
            $languageMenu.toggleClass('show', show)
        }

        $languageDropdown
            .on('mouseenter', () => {
                clearTimeout(hoverTimeout)
                toggleDropdown(true)
            })
            .on('mouseleave', () => {
                hoverTimeout = setTimeout(() => toggleDropdown(false), 100)
            })

        $languageToggle.on('click', (e) => {
            e.preventDefault()
            e.stopPropagation()
            const isExpanded = $languageToggle.attr('aria-expanded') === 'true'
            toggleDropdown(!isExpanded)
        })

        $document
            .on('click', (e) => {
                if (!$(e.target).closest('.language-dropdown').length) {
                    toggleDropdown(false)
                }
            })
            .on('keydown', (e) => {
                if (e.key === 'Escape') {
                    toggleDropdown(false)
                }
            })
    }

    function initializeGallery() {
        const $galleryItems = $('[data-fancybox="gallery"]')

        if ($galleryItems.length && typeof Fancybox !== 'undefined') {
            Fancybox.bind('[data-fancybox="gallery"]', {
                Thumbs: {
                    autoStart: true,
                },
                Toolbar: {
                    display: {
                        left: ['infobar'],
                        middle: ['zoomIn', 'zoomOut', 'toggle1to1', 'rotateCCW', 'rotateCW', 'flipX', 'flipY'],
                        right: ['slideshow', 'thumbs', 'close'],
                    },
                },
                animated: true,
                showClass: 'fancybox-fadeIn',
                hideClass: 'fancybox-fadeOut',
                idle: 3000,
                Hash: false,
                Carousel: {
                    infinite: true,
                },
            })
        }

        if ($('.image-gallery-slider').length) {
            $('.image-gallery-slider').owlCarousel({
                loop: true,
                margin: 30,
                nav: true,
                navText: ['<span class="flaticon-left-arrow"></span>', '<span class="flaticon-right-arrow"></span>'],
                smartSpeed: 500,
                autoplay: true,
                autoplayTimeout: 6000,
                responsive: {
                    0: {
                        items: 1
                    },
                    600: {
                        items: 2
                    },
                    768: {
                        items: 3
                    },
                    1024: {
                        items: 4
                    },
                    1200: {
                        items: 5
                    }
                }
            });
        }

        if ($('.dish-gallery-slider-style-1').length) {
            $('.dish-gallery-slider-style-1').owlCarousel({
                loop: true,
                margin: 45,
                nav: true,
                smartSpeed: 700,
                autoplay: true,
                autoplayTimeout: 7000,
                navText: ['<span class="icon fa-light fa-angle-left"></span>', '<span class="icon fa-light fa-angle-right"></span>'],
                responsive: {
                    0: {
                        items: 1
                    },
                    600: {
                        items: 2
                    },
                    768: {
                        items: 2,
                        margin: 30
                    },
                    992: {
                        items: 3,
                        margin: 30
                    },
                    1200: {
                        items: 3
                    }
                }
            });
        }

        if ($('.dish-gallery-slider-style-2').length) {
            $('.dish-gallery-slider-style-2').owlCarousel({
                loop: true,
                margin: 45,
                nav: false,
                smartSpeed: 700,
                autoplay: true,
                autoplayTimeout: 7000,
                center: true,
                dots: true,
                responsive: {
                    0: {
                        items: 1
                    },
                    600: {
                        items: 1
                    },
                    768: {
                        items: 1,
                        margin: 30
                    },
                    992: {
                        items: 1,
                        margin: 30
                    },
                    1200: {
                        items: 1
                    }
                }
            });
        }

        if ($('.masonry').length) {
            if (typeof Masonry === 'undefined' && typeof $.fn.masonry === 'undefined') {
                $.getScript('https://unpkg.com/masonry-layout@4/dist/masonry.pkgd.min.js', function () {
                    initializeMasonryLayout();
                });
            } else {
                initializeMasonryLayout();
            }
        }

        function initializeMasonryLayout() {
            let $grid = $('.masonry').masonry({
                itemSelector: '.masonry-item',
                columnWidth: '.masonry-item-small',
                percentPosition: true,
                gutter: 30
            });

            if (typeof imagesLoaded !== 'undefined') {
                $grid.imagesLoaded().progress(function () {
                    $grid.masonry('layout');
                });
            } else if ($.fn.imagesLoaded) {
                $grid.imagesLoaded().progress(function () {
                    $grid.masonry('layout');
                });
            } else {
                $window.on('load', function () {
                    $grid.masonry('layout');
                });
            }
        }
    }

    function initializeSmoothScroll() {
        $document.on('click', 'a[href^="#"]:not([href="#"])', function (e) {
            const targetId = $(this).attr('href')
            const $target = $(targetId)

            if ($target.length) {
                e.preventDefault()
                const targetOffset = $target.offset().top - config.headerOffset

                $htmlBody.animate(
                    {
                        scrollTop: targetOffset,
                    },
                    config.animationDuration,
                    'swing',
                    () => {
                        if (history.pushState) {
                            history.pushState(null, null, targetId)
                        }
                    }
                )
            }
        })
    }
})(jQuery)
