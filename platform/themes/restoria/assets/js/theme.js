;(function ($) {
    'use strict'

    const $window = $(window)
    const $document = $(document)
    const $body = $('body')

    const config = {
        scrollTopThreshold: 100,
        animationSpeed: 600,
        swiperSpeed: 1000,
        sliderDelay: 5000,
    }

    $document.ready(function () {
        initializeTheme()
        initializeRestaurantFeatures()
        initializeMobileMenu()
        initializeScrollFeatures()
    })

    function initializeTheme() {
        const $preloader = $('.loader-wrap')
        if ($preloader.length) {
            $window.on('load', () => {
                $preloader.fadeOut('slow', () => {
                    $preloader.remove()
                })
            })
        }

        const $infoBtn = $('.info-btn')
        const $infoBackdrop = $('.info-back-drop')

        if ($infoBtn.length) {
            $infoBtn.on('click', function (e) {
                e.preventDefault()
                $body.addClass('info-bar-visible')
                $(this).attr('aria-expanded', 'true')
            })
        }

        if ($infoBackdrop.length) {
            $infoBackdrop.on('click', function () {
                $body.removeClass('info-bar-visible')
                $infoBtn.attr('aria-expanded', 'false')
            })
        }
    }

    function initializeRestaurantFeatures() {
        initializeScrollingBanner()

        const $menuFilters = $('.menu-filter')
        const $menuItems = $('.menu-item')

        if ($menuFilters.length) {
            $menuFilters.on('click', function (e) {
                e.preventDefault()
                const filter = $(this).data('filter')

                $menuFilters.removeClass('active')
                $(this).addClass('active')

                if (filter === 'all') {
                    $menuItems.fadeIn(300)
                } else {
                    $menuItems.each(function () {
                        const $item = $(this)
                        if ($item.data('category') === filter) {
                            $item.fadeIn(300)
                        } else {
                            $item.fadeOut(300)
                        }
                    })
                }
            })
        }

        const $datepicker = $(document).find('.datepicker')
        if ($datepicker.length && typeof $.fn.datepicker !== 'undefined') {
            const localeCurrent = $('html').attr('lang') || 'en'
            $.datepicker.setDefaults($.datepicker.regional[localeCurrent]);

            $datepicker.datepicker({
                dateFormat: 'dd-mm-yy',
                minDate: 0,
                maxDate: '+3M', // Limit to 3 months ahead
                changeMonth: true,
                changeYear: false,
                showAnim: 'fadeIn',
                beforeShowDay: function (date) {
                    const day = date.getDay()
                    return [day !== 1, '']
                },
            })
        }

        let hoverTimer
        $('.dish-block')
            .on('mouseenter', function () {
                const $this = $(this)
                clearTimeout(hoverTimer)
                hoverTimer = setTimeout(() => {
                    $this.addClass('hovered')
                }, 50)
            })
            .on('mouseleave', function () {
                const $this = $(this)
                clearTimeout(hoverTimer)
                $this.removeClass('hovered')
            })
    }

    function initializeMobileMenu() {
        const $menuToggler = $('.hidden-bar-opener, .nav-toggler')
        const $menuCloser = $('.hidden-bar-closer, .menu-backdrop')
        const mobileMenuClass = 'mobile-menu-visible'

        $menuToggler.on('click', function (e) {
            e.preventDefault()
            $body.addClass(mobileMenuClass)
            $(this).attr('aria-expanded', 'true')

            $body.css('overflow', 'hidden')
        })

        $menuCloser.on('click', function (e) {
            e.preventDefault()
            $body.removeClass(mobileMenuClass)
            $menuToggler.attr('aria-expanded', 'false')

            $body.css('overflow', '')
        })

        $document.on('keydown', function (e) {
            if (e.key === 'Escape' && $body.hasClass(mobileMenuClass)) {
                $body.removeClass(mobileMenuClass)
                $menuToggler.attr('aria-expanded', 'false')
                $body.css('overflow', '')
            }
        })
    }

    function initializeScrollFeatures() {
        const $scrollTop = $('.scroll-to-top')
        if (!$scrollTop.length) return

        let scrollTimer
        let lastScrollTop = 0

        function handleScroll() {
            clearTimeout(scrollTimer)
            scrollTimer = setTimeout(() => {
                const scrollTop = $window.scrollTop()

                if (scrollTop > config.scrollTopThreshold) {
                    $scrollTop.addClass('visible')
                } else {
                    $scrollTop.removeClass('visible')
                }

                lastScrollTop = scrollTop
            }, 100)
        }

        $scrollTop.on('click', function (e) {
            e.preventDefault()
            $('html, body').animate(
                {
                    scrollTop: 0,
                },
                config.animationSpeed,
                'swing'
            )
        })

        $window.on('scroll', handleScroll)
        handleScroll()
    }

    function initializeScrollingBanner() {
        const $container = $('.rolling-gallery-container')
        if (!$container.length) return

        const $outer = $container.find('.rolling-gallery-outer')
        const $images = $outer.find('.rolling-image')

        if (!$images.length) return

        const imageWidth = $images.first().outerWidth(true)
        const totalImages = $images.length / 2
        const totalWidth = imageWidth * totalImages

        const baseSpeed = 20
        const animationSpeed = (totalImages / 6) * baseSpeed

        $outer.css('animation-duration', animationSpeed + 's')

        let touchStartX = 0
        let touchEndX = 0
        let isPaused = false

        $container.on('touchstart', function(e) {
            touchStartX = e.touches[0].clientX
            $outer.css('animation-play-state', 'paused')
            isPaused = true
        })

        $container.on('touchmove', function(e) {
            touchEndX = e.touches[0].clientX
        })

        $container.on('touchend', function() {
            const swipeDistance = touchStartX - touchEndX

            setTimeout(() => {
                if (isPaused) {
                    $outer.css('animation-play-state', 'running')
                    isPaused = false
                }
            }, 300)
        })

        $container.on('mouseenter', function() {
            $(this).addClass('hovered')
        }).on('mouseleave', function() {
            $(this).removeClass('hovered')
        })

        let resizeTimer
        $window.on('resize', function() {
            clearTimeout(resizeTimer)
            resizeTimer = setTimeout(() => {
                const newImageWidth = $images.first().outerWidth(true)
                const newTotalWidth = newImageWidth * totalImages

                if (Math.abs(newTotalWidth - totalWidth) > 10) {
                    // Could update animation keyframes here if needed
                }
            }, 250)
        })

        if ('IntersectionObserver' in window) {
            const observer = new IntersectionObserver(
                (entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            $outer.css('animation-play-state', 'running')
                        } else {
                            $outer.css('animation-play-state', 'paused')
                        }
                    })
                },
                { threshold: 0.1 }
            )

            observer.observe($container[0])
        }

        $images.find('img').each(function() {
            const img = new Image()
            img.src = $(this).attr('src')
        })
    }
})(jQuery)
