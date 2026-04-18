/******/ (() => { // webpackBootstrap
/******/ 	var __webpack_modules__ = ({

/***/ "./platform/themes/restoria/assets/js/theme.js"
/*!*****************************************************!*\
  !*** ./platform/themes/restoria/assets/js/theme.js ***!
  \*****************************************************/
() {

;
(function ($) {
  'use strict';

  var $window = $(window);
  var $document = $(document);
  var $body = $('body');
  var config = {
    scrollTopThreshold: 100,
    animationSpeed: 600,
    swiperSpeed: 1000,
    sliderDelay: 5000
  };
  $document.ready(function () {
    initializeTheme();
    initializeRestaurantFeatures();
    initializeMobileMenu();
    initializeScrollFeatures();
  });
  function initializeTheme() {
    var $preloader = $('.loader-wrap');
    if ($preloader.length) {
      $window.on('load', function () {
        $preloader.fadeOut('slow', function () {
          $preloader.remove();
        });
      });
    }
    var $infoBtn = $('.info-btn');
    var $infoBackdrop = $('.info-back-drop');
    if ($infoBtn.length) {
      $infoBtn.on('click', function (e) {
        e.preventDefault();
        $body.addClass('info-bar-visible');
        $(this).attr('aria-expanded', 'true');
      });
    }
    if ($infoBackdrop.length) {
      $infoBackdrop.on('click', function () {
        $body.removeClass('info-bar-visible');
        $infoBtn.attr('aria-expanded', 'false');
      });
    }
  }
  function initializeRestaurantFeatures() {
    initializeScrollingBanner();
    var $menuFilters = $('.menu-filter');
    var $menuItems = $('.menu-item');
    if ($menuFilters.length) {
      $menuFilters.on('click', function (e) {
        e.preventDefault();
        var filter = $(this).data('filter');
        $menuFilters.removeClass('active');
        $(this).addClass('active');
        if (filter === 'all') {
          $menuItems.fadeIn(300);
        } else {
          $menuItems.each(function () {
            var $item = $(this);
            if ($item.data('category') === filter) {
              $item.fadeIn(300);
            } else {
              $item.fadeOut(300);
            }
          });
        }
      });
    }
    var $datepicker = $(document).find('.datepicker');
    if ($datepicker.length && typeof $.fn.datepicker !== 'undefined') {
      var localeCurrent = $('html').attr('lang') || 'en';
      $.datepicker.setDefaults($.datepicker.regional[localeCurrent]);
      $datepicker.datepicker({
        dateFormat: 'dd-mm-yy',
        minDate: 0,
        maxDate: '+3M',
        // Limit to 3 months ahead
        changeMonth: true,
        changeYear: false,
        showAnim: 'fadeIn',
        beforeShowDay: function beforeShowDay(date) {
          var day = date.getDay();
          return [day !== 1, ''];
        }
      });
    }
    var hoverTimer;
    $('.dish-block').on('mouseenter', function () {
      var $this = $(this);
      clearTimeout(hoverTimer);
      hoverTimer = setTimeout(function () {
        $this.addClass('hovered');
      }, 50);
    }).on('mouseleave', function () {
      var $this = $(this);
      clearTimeout(hoverTimer);
      $this.removeClass('hovered');
    });
  }
  function initializeMobileMenu() {
    var $menuToggler = $('.hidden-bar-opener, .nav-toggler');
    var $menuCloser = $('.hidden-bar-closer, .menu-backdrop');
    var mobileMenuClass = 'mobile-menu-visible';
    $menuToggler.on('click', function (e) {
      e.preventDefault();
      $body.addClass(mobileMenuClass);
      $(this).attr('aria-expanded', 'true');
      $body.css('overflow', 'hidden');
    });
    $menuCloser.on('click', function (e) {
      e.preventDefault();
      $body.removeClass(mobileMenuClass);
      $menuToggler.attr('aria-expanded', 'false');
      $body.css('overflow', '');
    });
    $document.on('keydown', function (e) {
      if (e.key === 'Escape' && $body.hasClass(mobileMenuClass)) {
        $body.removeClass(mobileMenuClass);
        $menuToggler.attr('aria-expanded', 'false');
        $body.css('overflow', '');
      }
    });
  }
  function initializeScrollFeatures() {
    var $scrollTop = $('.scroll-to-top');
    if (!$scrollTop.length) return;
    var scrollTimer;
    var lastScrollTop = 0;
    function handleScroll() {
      clearTimeout(scrollTimer);
      scrollTimer = setTimeout(function () {
        var scrollTop = $window.scrollTop();
        if (scrollTop > config.scrollTopThreshold) {
          $scrollTop.addClass('visible');
        } else {
          $scrollTop.removeClass('visible');
        }
        lastScrollTop = scrollTop;
      }, 100);
    }
    $scrollTop.on('click', function (e) {
      e.preventDefault();
      $('html, body').animate({
        scrollTop: 0
      }, config.animationSpeed, 'swing');
    });
    $window.on('scroll', handleScroll);
    handleScroll();
  }
  function initializeScrollingBanner() {
    var $container = $('.rolling-gallery-container');
    if (!$container.length) return;
    var $outer = $container.find('.rolling-gallery-outer');
    var $images = $outer.find('.rolling-image');
    if (!$images.length) return;
    var imageWidth = $images.first().outerWidth(true);
    var totalImages = $images.length / 2;
    var totalWidth = imageWidth * totalImages;
    var baseSpeed = 20;
    var animationSpeed = totalImages / 6 * baseSpeed;
    $outer.css('animation-duration', animationSpeed + 's');
    var touchStartX = 0;
    var touchEndX = 0;
    var isPaused = false;
    $container.on('touchstart', function (e) {
      touchStartX = e.touches[0].clientX;
      $outer.css('animation-play-state', 'paused');
      isPaused = true;
    });
    $container.on('touchmove', function (e) {
      touchEndX = e.touches[0].clientX;
    });
    $container.on('touchend', function () {
      var swipeDistance = touchStartX - touchEndX;
      setTimeout(function () {
        if (isPaused) {
          $outer.css('animation-play-state', 'running');
          isPaused = false;
        }
      }, 300);
    });
    $container.on('mouseenter', function () {
      $(this).addClass('hovered');
    }).on('mouseleave', function () {
      $(this).removeClass('hovered');
    });
    var resizeTimer;
    $window.on('resize', function () {
      clearTimeout(resizeTimer);
      resizeTimer = setTimeout(function () {
        var newImageWidth = $images.first().outerWidth(true);
        var newTotalWidth = newImageWidth * totalImages;
        if (Math.abs(newTotalWidth - totalWidth) > 10) {
          // Could update animation keyframes here if needed
        }
      }, 250);
    });
    if ('IntersectionObserver' in window) {
      var observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            $outer.css('animation-play-state', 'running');
          } else {
            $outer.css('animation-play-state', 'paused');
          }
        });
      }, {
        threshold: 0.1
      });
      observer.observe($container[0]);
    }
    $images.find('img').each(function () {
      var img = new Image();
      img.src = $(this).attr('src');
    });
  }
})(jQuery);

/***/ },

/***/ "./platform/plugins/restaurant/resources/css/booking-calendar.scss"
/*!*************************************************************************!*\
  !*** ./platform/plugins/restaurant/resources/css/booking-calendar.scss ***!
  \*************************************************************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
// extracted by mini-css-extract-plugin


/***/ },

/***/ "./platform/plugins/newsletter/resources/sass/newsletter.scss"
/*!********************************************************************!*\
  !*** ./platform/plugins/newsletter/resources/sass/newsletter.scss ***!
  \********************************************************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
// extracted by mini-css-extract-plugin


/***/ },

/***/ "./platform/plugins/language/resources/sass/language.scss"
/*!****************************************************************!*\
  !*** ./platform/plugins/language/resources/sass/language.scss ***!
  \****************************************************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
// extracted by mini-css-extract-plugin


/***/ },

/***/ "./platform/plugins/language/resources/sass/language-public.scss"
/*!***********************************************************************!*\
  !*** ./platform/plugins/language/resources/sass/language-public.scss ***!
  \***********************************************************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
// extracted by mini-css-extract-plugin


/***/ },

/***/ "./platform/plugins/gallery/resources/sass/gallery.scss"
/*!**************************************************************!*\
  !*** ./platform/plugins/gallery/resources/sass/gallery.scss ***!
  \**************************************************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
// extracted by mini-css-extract-plugin


/***/ },

/***/ "./platform/plugins/gallery/resources/sass/object-gallery.scss"
/*!*********************************************************************!*\
  !*** ./platform/plugins/gallery/resources/sass/object-gallery.scss ***!
  \*********************************************************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
// extracted by mini-css-extract-plugin


/***/ },

/***/ "./platform/plugins/gallery/resources/sass/admin-gallery.scss"
/*!********************************************************************!*\
  !*** ./platform/plugins/gallery/resources/sass/admin-gallery.scss ***!
  \********************************************************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
// extracted by mini-css-extract-plugin


/***/ },

/***/ "./platform/plugins/fob-comment/resources/sass/comment.scss"
/*!******************************************************************!*\
  !*** ./platform/plugins/fob-comment/resources/sass/comment.scss ***!
  \******************************************************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
// extracted by mini-css-extract-plugin


/***/ },

/***/ "./platform/plugins/contact/resources/sass/contact.scss"
/*!**************************************************************!*\
  !*** ./platform/plugins/contact/resources/sass/contact.scss ***!
  \**************************************************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
// extracted by mini-css-extract-plugin


/***/ },

/***/ "./platform/plugins/contact/resources/sass/contact-public.scss"
/*!*********************************************************************!*\
  !*** ./platform/plugins/contact/resources/sass/contact-public.scss ***!
  \*********************************************************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
// extracted by mini-css-extract-plugin


/***/ },

/***/ "./platform/plugins/backup/resources/sass/backup.scss"
/*!************************************************************!*\
  !*** ./platform/plugins/backup/resources/sass/backup.scss ***!
  \************************************************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
// extracted by mini-css-extract-plugin


/***/ },

/***/ "./platform/packages/widget/resources/sass/widget.scss"
/*!*************************************************************!*\
  !*** ./platform/packages/widget/resources/sass/widget.scss ***!
  \*************************************************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
// extracted by mini-css-extract-plugin


/***/ },

/***/ "./platform/packages/theme/resources/sass/theme-options.scss"
/*!*******************************************************************!*\
  !*** ./platform/packages/theme/resources/sass/theme-options.scss ***!
  \*******************************************************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
// extracted by mini-css-extract-plugin


/***/ },

/***/ "./platform/packages/theme/resources/sass/admin-bar.scss"
/*!***************************************************************!*\
  !*** ./platform/packages/theme/resources/sass/admin-bar.scss ***!
  \***************************************************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
// extracted by mini-css-extract-plugin


/***/ },

/***/ "./platform/packages/theme/resources/sass/guideline.scss"
/*!***************************************************************!*\
  !*** ./platform/packages/theme/resources/sass/guideline.scss ***!
  \***************************************************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
// extracted by mini-css-extract-plugin


/***/ },

/***/ "./platform/packages/slug/resources/sass/slug.scss"
/*!*********************************************************!*\
  !*** ./platform/packages/slug/resources/sass/slug.scss ***!
  \*********************************************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
// extracted by mini-css-extract-plugin


/***/ },

/***/ "./platform/packages/shortcode/resources/sass/shortcode.scss"
/*!*******************************************************************!*\
  !*** ./platform/packages/shortcode/resources/sass/shortcode.scss ***!
  \*******************************************************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
// extracted by mini-css-extract-plugin


/***/ },

/***/ "./platform/packages/seo-helper/resources/sass/seo-helper.scss"
/*!*********************************************************************!*\
  !*** ./platform/packages/seo-helper/resources/sass/seo-helper.scss ***!
  \*********************************************************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
// extracted by mini-css-extract-plugin


/***/ },

/***/ "./platform/packages/revision/resources/sass/revision.scss"
/*!*****************************************************************!*\
  !*** ./platform/packages/revision/resources/sass/revision.scss ***!
  \*****************************************************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
// extracted by mini-css-extract-plugin


/***/ },

/***/ "./platform/packages/page/resources/sass/visual-builder.scss"
/*!*******************************************************************!*\
  !*** ./platform/packages/page/resources/sass/visual-builder.scss ***!
  \*******************************************************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
// extracted by mini-css-extract-plugin


/***/ },

/***/ "./platform/packages/menu/resources/sass/menu.scss"
/*!*********************************************************!*\
  !*** ./platform/packages/menu/resources/sass/menu.scss ***!
  \*********************************************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
// extracted by mini-css-extract-plugin


/***/ },

/***/ "./platform/packages/installer/resources/sass/style.scss"
/*!***************************************************************!*\
  !*** ./platform/packages/installer/resources/sass/style.scss ***!
  \***************************************************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
// extracted by mini-css-extract-plugin


/***/ },

/***/ "./platform/packages/get-started/resources/sass/get-started.scss"
/*!***********************************************************************!*\
  !*** ./platform/packages/get-started/resources/sass/get-started.scss ***!
  \***********************************************************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
// extracted by mini-css-extract-plugin


/***/ },

/***/ "./platform/core/table/resources/sass/table.scss"
/*!*******************************************************!*\
  !*** ./platform/core/table/resources/sass/table.scss ***!
  \*******************************************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
// extracted by mini-css-extract-plugin


/***/ },

/***/ "./platform/core/setting/resources/sass/admin-email.scss"
/*!***************************************************************!*\
  !*** ./platform/core/setting/resources/sass/admin-email.scss ***!
  \***************************************************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
// extracted by mini-css-extract-plugin


/***/ },

/***/ "./platform/core/media/resources/sass/media.scss"
/*!*******************************************************!*\
  !*** ./platform/core/media/resources/sass/media.scss ***!
  \*******************************************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
// extracted by mini-css-extract-plugin


/***/ },

/***/ "./platform/core/base/resources/sass/core.scss"
/*!*****************************************************!*\
  !*** ./platform/core/base/resources/sass/core.scss ***!
  \*****************************************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
// extracted by mini-css-extract-plugin


/***/ },

/***/ "./platform/core/base/resources/sass/libraries/select2/select2.scss"
/*!**************************************************************************!*\
  !*** ./platform/core/base/resources/sass/libraries/select2/select2.scss ***!
  \**************************************************************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
// extracted by mini-css-extract-plugin


/***/ },

/***/ "./platform/core/base/resources/sass/components/error-pages.scss"
/*!***********************************************************************!*\
  !*** ./platform/core/base/resources/sass/components/error-pages.scss ***!
  \***********************************************************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
// extracted by mini-css-extract-plugin


/***/ },

/***/ "./platform/core/base/resources/sass/components/tree-category.scss"
/*!*************************************************************************!*\
  !*** ./platform/core/base/resources/sass/components/tree-category.scss ***!
  \*************************************************************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
// extracted by mini-css-extract-plugin


/***/ },

/***/ "./platform/core/base/resources/sass/components/crop-image.scss"
/*!**********************************************************************!*\
  !*** ./platform/core/base/resources/sass/components/crop-image.scss ***!
  \**********************************************************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
// extracted by mini-css-extract-plugin


/***/ },

/***/ "./public/vendor/core/core/base/css/core.css"
/*!***************************************************!*\
  !*** ./public/vendor/core/core/base/css/core.css ***!
  \***************************************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
// extracted by mini-css-extract-plugin


/***/ },

/***/ "./public/vendor/core/core/base/css/libraries/select2.css"
/*!****************************************************************!*\
  !*** ./public/vendor/core/core/base/css/libraries/select2.css ***!
  \****************************************************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
// extracted by mini-css-extract-plugin


/***/ },

/***/ "./platform/themes/restoria/assets/sass/main.scss"
/*!********************************************************!*\
  !*** ./platform/themes/restoria/assets/sass/main.scss ***!
  \********************************************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
// extracted by mini-css-extract-plugin


/***/ },

/***/ "./platform/themes/restoria/assets/sass/rtl.scss"
/*!*******************************************************!*\
  !*** ./platform/themes/restoria/assets/sass/rtl.scss ***!
  \*******************************************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
// extracted by mini-css-extract-plugin


/***/ },

/***/ "./platform/plugins/translation/resources/sass/translation.scss"
/*!**********************************************************************!*\
  !*** ./platform/plugins/translation/resources/sass/translation.scss ***!
  \**********************************************************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
// extracted by mini-css-extract-plugin


/***/ },

/***/ "./platform/plugins/restaurant/resources/css/currencies.scss"
/*!*******************************************************************!*\
  !*** ./platform/plugins/restaurant/resources/css/currencies.scss ***!
  \*******************************************************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
// extracted by mini-css-extract-plugin


/***/ }

/******/ 	});
/************************************************************************/
/******/ 	// The module cache
/******/ 	var __webpack_module_cache__ = {};
/******/ 	
/******/ 	// The require function
/******/ 	function __webpack_require__(moduleId) {
/******/ 		// Check if module is in cache
/******/ 		var cachedModule = __webpack_module_cache__[moduleId];
/******/ 		if (cachedModule !== undefined) {
/******/ 			return cachedModule.exports;
/******/ 		}
/******/ 		// Check if module exists (development only)
/******/ 		if (__webpack_modules__[moduleId] === undefined) {
/******/ 			var e = new Error("Cannot find module '" + moduleId + "'");
/******/ 			e.code = 'MODULE_NOT_FOUND';
/******/ 			throw e;
/******/ 		}
/******/ 		// Create a new module (and put it into the cache)
/******/ 		var module = __webpack_module_cache__[moduleId] = {
/******/ 			// no module.id needed
/******/ 			// no module.loaded needed
/******/ 			exports: {}
/******/ 		};
/******/ 	
/******/ 		// Execute the module function
/******/ 		__webpack_modules__[moduleId](module, module.exports, __webpack_require__);
/******/ 	
/******/ 		// Return the exports of the module
/******/ 		return module.exports;
/******/ 	}
/******/ 	
/******/ 	// expose the modules object (__webpack_modules__)
/******/ 	__webpack_require__.m = __webpack_modules__;
/******/ 	
/************************************************************************/
/******/ 	/* webpack/runtime/chunk loaded */
/******/ 	(() => {
/******/ 		var deferred = [];
/******/ 		__webpack_require__.O = (result, chunkIds, fn, priority) => {
/******/ 			if(chunkIds) {
/******/ 				priority = priority || 0;
/******/ 				for(var i = deferred.length; i > 0 && deferred[i - 1][2] > priority; i--) deferred[i] = deferred[i - 1];
/******/ 				deferred[i] = [chunkIds, fn, priority];
/******/ 				return;
/******/ 			}
/******/ 			var notFulfilled = Infinity;
/******/ 			for (var i = 0; i < deferred.length; i++) {
/******/ 				var [chunkIds, fn, priority] = deferred[i];
/******/ 				var fulfilled = true;
/******/ 				for (var j = 0; j < chunkIds.length; j++) {
/******/ 					if ((priority & 1 === 0 || notFulfilled >= priority) && Object.keys(__webpack_require__.O).every((key) => (__webpack_require__.O[key](chunkIds[j])))) {
/******/ 						chunkIds.splice(j--, 1);
/******/ 					} else {
/******/ 						fulfilled = false;
/******/ 						if(priority < notFulfilled) notFulfilled = priority;
/******/ 					}
/******/ 				}
/******/ 				if(fulfilled) {
/******/ 					deferred.splice(i--, 1)
/******/ 					var r = fn();
/******/ 					if (r !== undefined) result = r;
/******/ 				}
/******/ 			}
/******/ 			return result;
/******/ 		};
/******/ 	})();
/******/ 	
/******/ 	/* webpack/runtime/hasOwnProperty shorthand */
/******/ 	(() => {
/******/ 		__webpack_require__.o = (obj, prop) => (Object.prototype.hasOwnProperty.call(obj, prop))
/******/ 	})();
/******/ 	
/******/ 	/* webpack/runtime/make namespace object */
/******/ 	(() => {
/******/ 		// define __esModule on exports
/******/ 		__webpack_require__.r = (exports) => {
/******/ 			if(typeof Symbol !== 'undefined' && Symbol.toStringTag) {
/******/ 				Object.defineProperty(exports, Symbol.toStringTag, { value: 'Module' });
/******/ 			}
/******/ 			Object.defineProperty(exports, '__esModule', { value: true });
/******/ 		};
/******/ 	})();
/******/ 	
/******/ 	/* webpack/runtime/jsonp chunk loading */
/******/ 	(() => {
/******/ 		// no baseURI
/******/ 		
/******/ 		// object to store loaded and loading chunks
/******/ 		// undefined = chunk not loaded, null = chunk preloaded/prefetched
/******/ 		// [resolve, reject, Promise] = chunk loading, 0 = chunk loaded
/******/ 		var installedChunks = {
/******/ 			"/themes/restoria/js/theme": 0,
/******/ 			"vendor/core/plugins/restaurant/css/currencies": 0,
/******/ 			"vendor/core/plugins/translation/css/translation": 0,
/******/ 			"themes/restoria/css/rtl": 0,
/******/ 			"themes/restoria/css/main": 0,
/******/ 			"vendor/core/core/base/css/libraries/select2.rtl": 0,
/******/ 			"vendor/core/core/base/css/core.rtl": 0,
/******/ 			"vendor/core/core/base/css/crop-image": 0,
/******/ 			"vendor/core/core/base/css/tree-category": 0,
/******/ 			"vendor/core/core/base/css/error-pages": 0,
/******/ 			"vendor/core/core/base/css/libraries/select2": 0,
/******/ 			"vendor/core/core/base/css/core": 0,
/******/ 			"vendor/core/core/media/css/media": 0,
/******/ 			"vendor/core/core/setting/css/admin-email": 0,
/******/ 			"vendor/core/core/table/css/table": 0,
/******/ 			"vendor/core/packages/get-started/css/get-started": 0,
/******/ 			"vendor/core/packages/installer/css/style": 0,
/******/ 			"vendor/core/packages/menu/css/menu": 0,
/******/ 			"vendor/core/packages/page/css/visual-builder": 0,
/******/ 			"vendor/core/packages/revision/css/revision": 0,
/******/ 			"vendor/core/packages/seo-helper/css/seo-helper": 0,
/******/ 			"vendor/core/packages/shortcode/css/shortcode": 0,
/******/ 			"vendor/core/packages/slug/css/slug": 0,
/******/ 			"vendor/core/packages/theme/css/guideline": 0,
/******/ 			"vendor/core/packages/theme/css/admin-bar": 0,
/******/ 			"vendor/core/packages/theme/css/theme-options": 0,
/******/ 			"vendor/core/packages/widget/css/widget": 0,
/******/ 			"vendor/core/plugins/backup/css/backup": 0,
/******/ 			"vendor/core/plugins/contact/css/contact-public": 0,
/******/ 			"vendor/core/plugins/contact/css/contact": 0,
/******/ 			"vendor/core/plugins/fob-comment/css/comment": 0,
/******/ 			"vendor/core/plugins/gallery/css/admin-gallery": 0,
/******/ 			"vendor/core/plugins/gallery/css/object-gallery": 0,
/******/ 			"vendor/core/plugins/gallery/css/gallery": 0,
/******/ 			"vendor/core/plugins/language/css/language-public": 0,
/******/ 			"vendor/core/plugins/language/css/language": 0,
/******/ 			"vendor/core/plugins/newsletter/css/newsletter": 0,
/******/ 			"vendor/core/plugins/restaurant/css/booking-calendar": 0
/******/ 		};
/******/ 		
/******/ 		// no chunk on demand loading
/******/ 		
/******/ 		// no prefetching
/******/ 		
/******/ 		// no preloaded
/******/ 		
/******/ 		// no HMR
/******/ 		
/******/ 		// no HMR manifest
/******/ 		
/******/ 		__webpack_require__.O.j = (chunkId) => (installedChunks[chunkId] === 0);
/******/ 		
/******/ 		// install a JSONP callback for chunk loading
/******/ 		var webpackJsonpCallback = (parentChunkLoadingFunction, data) => {
/******/ 			var [chunkIds, moreModules, runtime] = data;
/******/ 			// add "moreModules" to the modules object,
/******/ 			// then flag all "chunkIds" as loaded and fire callback
/******/ 			var moduleId, chunkId, i = 0;
/******/ 			if(chunkIds.some((id) => (installedChunks[id] !== 0))) {
/******/ 				for(moduleId in moreModules) {
/******/ 					if(__webpack_require__.o(moreModules, moduleId)) {
/******/ 						__webpack_require__.m[moduleId] = moreModules[moduleId];
/******/ 					}
/******/ 				}
/******/ 				if(runtime) var result = runtime(__webpack_require__);
/******/ 			}
/******/ 			if(parentChunkLoadingFunction) parentChunkLoadingFunction(data);
/******/ 			for(;i < chunkIds.length; i++) {
/******/ 				chunkId = chunkIds[i];
/******/ 				if(__webpack_require__.o(installedChunks, chunkId) && installedChunks[chunkId]) {
/******/ 					installedChunks[chunkId][0]();
/******/ 				}
/******/ 				installedChunks[chunkId] = 0;
/******/ 			}
/******/ 			return __webpack_require__.O(result);
/******/ 		}
/******/ 		
/******/ 		var chunkLoadingGlobal = self["webpackChunk"] = self["webpackChunk"] || [];
/******/ 		chunkLoadingGlobal.forEach(webpackJsonpCallback.bind(null, 0));
/******/ 		chunkLoadingGlobal.push = webpackJsonpCallback.bind(null, chunkLoadingGlobal.push.bind(chunkLoadingGlobal));
/******/ 	})();
/******/ 	
/************************************************************************/
/******/ 	
/******/ 	// startup
/******/ 	// Load entry module and return exports
/******/ 	// This entry module depends on other loaded chunks and execution need to be delayed
/******/ 	__webpack_require__.O(undefined, ["vendor/core/plugins/restaurant/css/currencies","vendor/core/plugins/translation/css/translation","themes/restoria/css/rtl","themes/restoria/css/main","vendor/core/core/base/css/libraries/select2.rtl","vendor/core/core/base/css/core.rtl","vendor/core/core/base/css/crop-image","vendor/core/core/base/css/tree-category","vendor/core/core/base/css/error-pages","vendor/core/core/base/css/libraries/select2","vendor/core/core/base/css/core","vendor/core/core/media/css/media","vendor/core/core/setting/css/admin-email","vendor/core/core/table/css/table","vendor/core/packages/get-started/css/get-started","vendor/core/packages/installer/css/style","vendor/core/packages/menu/css/menu","vendor/core/packages/page/css/visual-builder","vendor/core/packages/revision/css/revision","vendor/core/packages/seo-helper/css/seo-helper","vendor/core/packages/shortcode/css/shortcode","vendor/core/packages/slug/css/slug","vendor/core/packages/theme/css/guideline","vendor/core/packages/theme/css/admin-bar","vendor/core/packages/theme/css/theme-options","vendor/core/packages/widget/css/widget","vendor/core/plugins/backup/css/backup","vendor/core/plugins/contact/css/contact-public","vendor/core/plugins/contact/css/contact","vendor/core/plugins/fob-comment/css/comment","vendor/core/plugins/gallery/css/admin-gallery","vendor/core/plugins/gallery/css/object-gallery","vendor/core/plugins/gallery/css/gallery","vendor/core/plugins/language/css/language-public","vendor/core/plugins/language/css/language","vendor/core/plugins/newsletter/css/newsletter","vendor/core/plugins/restaurant/css/booking-calendar"], () => (__webpack_require__("./platform/themes/restoria/assets/js/theme.js")))
/******/ 	__webpack_require__.O(undefined, ["vendor/core/plugins/restaurant/css/currencies","vendor/core/plugins/translation/css/translation","themes/restoria/css/rtl","themes/restoria/css/main","vendor/core/core/base/css/libraries/select2.rtl","vendor/core/core/base/css/core.rtl","vendor/core/core/base/css/crop-image","vendor/core/core/base/css/tree-category","vendor/core/core/base/css/error-pages","vendor/core/core/base/css/libraries/select2","vendor/core/core/base/css/core","vendor/core/core/media/css/media","vendor/core/core/setting/css/admin-email","vendor/core/core/table/css/table","vendor/core/packages/get-started/css/get-started","vendor/core/packages/installer/css/style","vendor/core/packages/menu/css/menu","vendor/core/packages/page/css/visual-builder","vendor/core/packages/revision/css/revision","vendor/core/packages/seo-helper/css/seo-helper","vendor/core/packages/shortcode/css/shortcode","vendor/core/packages/slug/css/slug","vendor/core/packages/theme/css/guideline","vendor/core/packages/theme/css/admin-bar","vendor/core/packages/theme/css/theme-options","vendor/core/packages/widget/css/widget","vendor/core/plugins/backup/css/backup","vendor/core/plugins/contact/css/contact-public","vendor/core/plugins/contact/css/contact","vendor/core/plugins/fob-comment/css/comment","vendor/core/plugins/gallery/css/admin-gallery","vendor/core/plugins/gallery/css/object-gallery","vendor/core/plugins/gallery/css/gallery","vendor/core/plugins/language/css/language-public","vendor/core/plugins/language/css/language","vendor/core/plugins/newsletter/css/newsletter","vendor/core/plugins/restaurant/css/booking-calendar"], () => (__webpack_require__("./platform/themes/restoria/assets/sass/main.scss")))
/******/ 	__webpack_require__.O(undefined, ["vendor/core/plugins/restaurant/css/currencies","vendor/core/plugins/translation/css/translation","themes/restoria/css/rtl","themes/restoria/css/main","vendor/core/core/base/css/libraries/select2.rtl","vendor/core/core/base/css/core.rtl","vendor/core/core/base/css/crop-image","vendor/core/core/base/css/tree-category","vendor/core/core/base/css/error-pages","vendor/core/core/base/css/libraries/select2","vendor/core/core/base/css/core","vendor/core/core/media/css/media","vendor/core/core/setting/css/admin-email","vendor/core/core/table/css/table","vendor/core/packages/get-started/css/get-started","vendor/core/packages/installer/css/style","vendor/core/packages/menu/css/menu","vendor/core/packages/page/css/visual-builder","vendor/core/packages/revision/css/revision","vendor/core/packages/seo-helper/css/seo-helper","vendor/core/packages/shortcode/css/shortcode","vendor/core/packages/slug/css/slug","vendor/core/packages/theme/css/guideline","vendor/core/packages/theme/css/admin-bar","vendor/core/packages/theme/css/theme-options","vendor/core/packages/widget/css/widget","vendor/core/plugins/backup/css/backup","vendor/core/plugins/contact/css/contact-public","vendor/core/plugins/contact/css/contact","vendor/core/plugins/fob-comment/css/comment","vendor/core/plugins/gallery/css/admin-gallery","vendor/core/plugins/gallery/css/object-gallery","vendor/core/plugins/gallery/css/gallery","vendor/core/plugins/language/css/language-public","vendor/core/plugins/language/css/language","vendor/core/plugins/newsletter/css/newsletter","vendor/core/plugins/restaurant/css/booking-calendar"], () => (__webpack_require__("./platform/themes/restoria/assets/sass/rtl.scss")))
/******/ 	__webpack_require__.O(undefined, ["vendor/core/plugins/restaurant/css/currencies","vendor/core/plugins/translation/css/translation","themes/restoria/css/rtl","themes/restoria/css/main","vendor/core/core/base/css/libraries/select2.rtl","vendor/core/core/base/css/core.rtl","vendor/core/core/base/css/crop-image","vendor/core/core/base/css/tree-category","vendor/core/core/base/css/error-pages","vendor/core/core/base/css/libraries/select2","vendor/core/core/base/css/core","vendor/core/core/media/css/media","vendor/core/core/setting/css/admin-email","vendor/core/core/table/css/table","vendor/core/packages/get-started/css/get-started","vendor/core/packages/installer/css/style","vendor/core/packages/menu/css/menu","vendor/core/packages/page/css/visual-builder","vendor/core/packages/revision/css/revision","vendor/core/packages/seo-helper/css/seo-helper","vendor/core/packages/shortcode/css/shortcode","vendor/core/packages/slug/css/slug","vendor/core/packages/theme/css/guideline","vendor/core/packages/theme/css/admin-bar","vendor/core/packages/theme/css/theme-options","vendor/core/packages/widget/css/widget","vendor/core/plugins/backup/css/backup","vendor/core/plugins/contact/css/contact-public","vendor/core/plugins/contact/css/contact","vendor/core/plugins/fob-comment/css/comment","vendor/core/plugins/gallery/css/admin-gallery","vendor/core/plugins/gallery/css/object-gallery","vendor/core/plugins/gallery/css/gallery","vendor/core/plugins/language/css/language-public","vendor/core/plugins/language/css/language","vendor/core/plugins/newsletter/css/newsletter","vendor/core/plugins/restaurant/css/booking-calendar"], () => (__webpack_require__("./platform/plugins/translation/resources/sass/translation.scss")))
/******/ 	__webpack_require__.O(undefined, ["vendor/core/plugins/restaurant/css/currencies","vendor/core/plugins/translation/css/translation","themes/restoria/css/rtl","themes/restoria/css/main","vendor/core/core/base/css/libraries/select2.rtl","vendor/core/core/base/css/core.rtl","vendor/core/core/base/css/crop-image","vendor/core/core/base/css/tree-category","vendor/core/core/base/css/error-pages","vendor/core/core/base/css/libraries/select2","vendor/core/core/base/css/core","vendor/core/core/media/css/media","vendor/core/core/setting/css/admin-email","vendor/core/core/table/css/table","vendor/core/packages/get-started/css/get-started","vendor/core/packages/installer/css/style","vendor/core/packages/menu/css/menu","vendor/core/packages/page/css/visual-builder","vendor/core/packages/revision/css/revision","vendor/core/packages/seo-helper/css/seo-helper","vendor/core/packages/shortcode/css/shortcode","vendor/core/packages/slug/css/slug","vendor/core/packages/theme/css/guideline","vendor/core/packages/theme/css/admin-bar","vendor/core/packages/theme/css/theme-options","vendor/core/packages/widget/css/widget","vendor/core/plugins/backup/css/backup","vendor/core/plugins/contact/css/contact-public","vendor/core/plugins/contact/css/contact","vendor/core/plugins/fob-comment/css/comment","vendor/core/plugins/gallery/css/admin-gallery","vendor/core/plugins/gallery/css/object-gallery","vendor/core/plugins/gallery/css/gallery","vendor/core/plugins/language/css/language-public","vendor/core/plugins/language/css/language","vendor/core/plugins/newsletter/css/newsletter","vendor/core/plugins/restaurant/css/booking-calendar"], () => (__webpack_require__("./platform/plugins/restaurant/resources/css/currencies.scss")))
/******/ 	__webpack_require__.O(undefined, ["vendor/core/plugins/restaurant/css/currencies","vendor/core/plugins/translation/css/translation","themes/restoria/css/rtl","themes/restoria/css/main","vendor/core/core/base/css/libraries/select2.rtl","vendor/core/core/base/css/core.rtl","vendor/core/core/base/css/crop-image","vendor/core/core/base/css/tree-category","vendor/core/core/base/css/error-pages","vendor/core/core/base/css/libraries/select2","vendor/core/core/base/css/core","vendor/core/core/media/css/media","vendor/core/core/setting/css/admin-email","vendor/core/core/table/css/table","vendor/core/packages/get-started/css/get-started","vendor/core/packages/installer/css/style","vendor/core/packages/menu/css/menu","vendor/core/packages/page/css/visual-builder","vendor/core/packages/revision/css/revision","vendor/core/packages/seo-helper/css/seo-helper","vendor/core/packages/shortcode/css/shortcode","vendor/core/packages/slug/css/slug","vendor/core/packages/theme/css/guideline","vendor/core/packages/theme/css/admin-bar","vendor/core/packages/theme/css/theme-options","vendor/core/packages/widget/css/widget","vendor/core/plugins/backup/css/backup","vendor/core/plugins/contact/css/contact-public","vendor/core/plugins/contact/css/contact","vendor/core/plugins/fob-comment/css/comment","vendor/core/plugins/gallery/css/admin-gallery","vendor/core/plugins/gallery/css/object-gallery","vendor/core/plugins/gallery/css/gallery","vendor/core/plugins/language/css/language-public","vendor/core/plugins/language/css/language","vendor/core/plugins/newsletter/css/newsletter","vendor/core/plugins/restaurant/css/booking-calendar"], () => (__webpack_require__("./platform/plugins/restaurant/resources/css/booking-calendar.scss")))
/******/ 	__webpack_require__.O(undefined, ["vendor/core/plugins/restaurant/css/currencies","vendor/core/plugins/translation/css/translation","themes/restoria/css/rtl","themes/restoria/css/main","vendor/core/core/base/css/libraries/select2.rtl","vendor/core/core/base/css/core.rtl","vendor/core/core/base/css/crop-image","vendor/core/core/base/css/tree-category","vendor/core/core/base/css/error-pages","vendor/core/core/base/css/libraries/select2","vendor/core/core/base/css/core","vendor/core/core/media/css/media","vendor/core/core/setting/css/admin-email","vendor/core/core/table/css/table","vendor/core/packages/get-started/css/get-started","vendor/core/packages/installer/css/style","vendor/core/packages/menu/css/menu","vendor/core/packages/page/css/visual-builder","vendor/core/packages/revision/css/revision","vendor/core/packages/seo-helper/css/seo-helper","vendor/core/packages/shortcode/css/shortcode","vendor/core/packages/slug/css/slug","vendor/core/packages/theme/css/guideline","vendor/core/packages/theme/css/admin-bar","vendor/core/packages/theme/css/theme-options","vendor/core/packages/widget/css/widget","vendor/core/plugins/backup/css/backup","vendor/core/plugins/contact/css/contact-public","vendor/core/plugins/contact/css/contact","vendor/core/plugins/fob-comment/css/comment","vendor/core/plugins/gallery/css/admin-gallery","vendor/core/plugins/gallery/css/object-gallery","vendor/core/plugins/gallery/css/gallery","vendor/core/plugins/language/css/language-public","vendor/core/plugins/language/css/language","vendor/core/plugins/newsletter/css/newsletter","vendor/core/plugins/restaurant/css/booking-calendar"], () => (__webpack_require__("./platform/plugins/newsletter/resources/sass/newsletter.scss")))
/******/ 	__webpack_require__.O(undefined, ["vendor/core/plugins/restaurant/css/currencies","vendor/core/plugins/translation/css/translation","themes/restoria/css/rtl","themes/restoria/css/main","vendor/core/core/base/css/libraries/select2.rtl","vendor/core/core/base/css/core.rtl","vendor/core/core/base/css/crop-image","vendor/core/core/base/css/tree-category","vendor/core/core/base/css/error-pages","vendor/core/core/base/css/libraries/select2","vendor/core/core/base/css/core","vendor/core/core/media/css/media","vendor/core/core/setting/css/admin-email","vendor/core/core/table/css/table","vendor/core/packages/get-started/css/get-started","vendor/core/packages/installer/css/style","vendor/core/packages/menu/css/menu","vendor/core/packages/page/css/visual-builder","vendor/core/packages/revision/css/revision","vendor/core/packages/seo-helper/css/seo-helper","vendor/core/packages/shortcode/css/shortcode","vendor/core/packages/slug/css/slug","vendor/core/packages/theme/css/guideline","vendor/core/packages/theme/css/admin-bar","vendor/core/packages/theme/css/theme-options","vendor/core/packages/widget/css/widget","vendor/core/plugins/backup/css/backup","vendor/core/plugins/contact/css/contact-public","vendor/core/plugins/contact/css/contact","vendor/core/plugins/fob-comment/css/comment","vendor/core/plugins/gallery/css/admin-gallery","vendor/core/plugins/gallery/css/object-gallery","vendor/core/plugins/gallery/css/gallery","vendor/core/plugins/language/css/language-public","vendor/core/plugins/language/css/language","vendor/core/plugins/newsletter/css/newsletter","vendor/core/plugins/restaurant/css/booking-calendar"], () => (__webpack_require__("./platform/plugins/language/resources/sass/language.scss")))
/******/ 	__webpack_require__.O(undefined, ["vendor/core/plugins/restaurant/css/currencies","vendor/core/plugins/translation/css/translation","themes/restoria/css/rtl","themes/restoria/css/main","vendor/core/core/base/css/libraries/select2.rtl","vendor/core/core/base/css/core.rtl","vendor/core/core/base/css/crop-image","vendor/core/core/base/css/tree-category","vendor/core/core/base/css/error-pages","vendor/core/core/base/css/libraries/select2","vendor/core/core/base/css/core","vendor/core/core/media/css/media","vendor/core/core/setting/css/admin-email","vendor/core/core/table/css/table","vendor/core/packages/get-started/css/get-started","vendor/core/packages/installer/css/style","vendor/core/packages/menu/css/menu","vendor/core/packages/page/css/visual-builder","vendor/core/packages/revision/css/revision","vendor/core/packages/seo-helper/css/seo-helper","vendor/core/packages/shortcode/css/shortcode","vendor/core/packages/slug/css/slug","vendor/core/packages/theme/css/guideline","vendor/core/packages/theme/css/admin-bar","vendor/core/packages/theme/css/theme-options","vendor/core/packages/widget/css/widget","vendor/core/plugins/backup/css/backup","vendor/core/plugins/contact/css/contact-public","vendor/core/plugins/contact/css/contact","vendor/core/plugins/fob-comment/css/comment","vendor/core/plugins/gallery/css/admin-gallery","vendor/core/plugins/gallery/css/object-gallery","vendor/core/plugins/gallery/css/gallery","vendor/core/plugins/language/css/language-public","vendor/core/plugins/language/css/language","vendor/core/plugins/newsletter/css/newsletter","vendor/core/plugins/restaurant/css/booking-calendar"], () => (__webpack_require__("./platform/plugins/language/resources/sass/language-public.scss")))
/******/ 	__webpack_require__.O(undefined, ["vendor/core/plugins/restaurant/css/currencies","vendor/core/plugins/translation/css/translation","themes/restoria/css/rtl","themes/restoria/css/main","vendor/core/core/base/css/libraries/select2.rtl","vendor/core/core/base/css/core.rtl","vendor/core/core/base/css/crop-image","vendor/core/core/base/css/tree-category","vendor/core/core/base/css/error-pages","vendor/core/core/base/css/libraries/select2","vendor/core/core/base/css/core","vendor/core/core/media/css/media","vendor/core/core/setting/css/admin-email","vendor/core/core/table/css/table","vendor/core/packages/get-started/css/get-started","vendor/core/packages/installer/css/style","vendor/core/packages/menu/css/menu","vendor/core/packages/page/css/visual-builder","vendor/core/packages/revision/css/revision","vendor/core/packages/seo-helper/css/seo-helper","vendor/core/packages/shortcode/css/shortcode","vendor/core/packages/slug/css/slug","vendor/core/packages/theme/css/guideline","vendor/core/packages/theme/css/admin-bar","vendor/core/packages/theme/css/theme-options","vendor/core/packages/widget/css/widget","vendor/core/plugins/backup/css/backup","vendor/core/plugins/contact/css/contact-public","vendor/core/plugins/contact/css/contact","vendor/core/plugins/fob-comment/css/comment","vendor/core/plugins/gallery/css/admin-gallery","vendor/core/plugins/gallery/css/object-gallery","vendor/core/plugins/gallery/css/gallery","vendor/core/plugins/language/css/language-public","vendor/core/plugins/language/css/language","vendor/core/plugins/newsletter/css/newsletter","vendor/core/plugins/restaurant/css/booking-calendar"], () => (__webpack_require__("./platform/plugins/gallery/resources/sass/gallery.scss")))
/******/ 	__webpack_require__.O(undefined, ["vendor/core/plugins/restaurant/css/currencies","vendor/core/plugins/translation/css/translation","themes/restoria/css/rtl","themes/restoria/css/main","vendor/core/core/base/css/libraries/select2.rtl","vendor/core/core/base/css/core.rtl","vendor/core/core/base/css/crop-image","vendor/core/core/base/css/tree-category","vendor/core/core/base/css/error-pages","vendor/core/core/base/css/libraries/select2","vendor/core/core/base/css/core","vendor/core/core/media/css/media","vendor/core/core/setting/css/admin-email","vendor/core/core/table/css/table","vendor/core/packages/get-started/css/get-started","vendor/core/packages/installer/css/style","vendor/core/packages/menu/css/menu","vendor/core/packages/page/css/visual-builder","vendor/core/packages/revision/css/revision","vendor/core/packages/seo-helper/css/seo-helper","vendor/core/packages/shortcode/css/shortcode","vendor/core/packages/slug/css/slug","vendor/core/packages/theme/css/guideline","vendor/core/packages/theme/css/admin-bar","vendor/core/packages/theme/css/theme-options","vendor/core/packages/widget/css/widget","vendor/core/plugins/backup/css/backup","vendor/core/plugins/contact/css/contact-public","vendor/core/plugins/contact/css/contact","vendor/core/plugins/fob-comment/css/comment","vendor/core/plugins/gallery/css/admin-gallery","vendor/core/plugins/gallery/css/object-gallery","vendor/core/plugins/gallery/css/gallery","vendor/core/plugins/language/css/language-public","vendor/core/plugins/language/css/language","vendor/core/plugins/newsletter/css/newsletter","vendor/core/plugins/restaurant/css/booking-calendar"], () => (__webpack_require__("./platform/plugins/gallery/resources/sass/object-gallery.scss")))
/******/ 	__webpack_require__.O(undefined, ["vendor/core/plugins/restaurant/css/currencies","vendor/core/plugins/translation/css/translation","themes/restoria/css/rtl","themes/restoria/css/main","vendor/core/core/base/css/libraries/select2.rtl","vendor/core/core/base/css/core.rtl","vendor/core/core/base/css/crop-image","vendor/core/core/base/css/tree-category","vendor/core/core/base/css/error-pages","vendor/core/core/base/css/libraries/select2","vendor/core/core/base/css/core","vendor/core/core/media/css/media","vendor/core/core/setting/css/admin-email","vendor/core/core/table/css/table","vendor/core/packages/get-started/css/get-started","vendor/core/packages/installer/css/style","vendor/core/packages/menu/css/menu","vendor/core/packages/page/css/visual-builder","vendor/core/packages/revision/css/revision","vendor/core/packages/seo-helper/css/seo-helper","vendor/core/packages/shortcode/css/shortcode","vendor/core/packages/slug/css/slug","vendor/core/packages/theme/css/guideline","vendor/core/packages/theme/css/admin-bar","vendor/core/packages/theme/css/theme-options","vendor/core/packages/widget/css/widget","vendor/core/plugins/backup/css/backup","vendor/core/plugins/contact/css/contact-public","vendor/core/plugins/contact/css/contact","vendor/core/plugins/fob-comment/css/comment","vendor/core/plugins/gallery/css/admin-gallery","vendor/core/plugins/gallery/css/object-gallery","vendor/core/plugins/gallery/css/gallery","vendor/core/plugins/language/css/language-public","vendor/core/plugins/language/css/language","vendor/core/plugins/newsletter/css/newsletter","vendor/core/plugins/restaurant/css/booking-calendar"], () => (__webpack_require__("./platform/plugins/gallery/resources/sass/admin-gallery.scss")))
/******/ 	__webpack_require__.O(undefined, ["vendor/core/plugins/restaurant/css/currencies","vendor/core/plugins/translation/css/translation","themes/restoria/css/rtl","themes/restoria/css/main","vendor/core/core/base/css/libraries/select2.rtl","vendor/core/core/base/css/core.rtl","vendor/core/core/base/css/crop-image","vendor/core/core/base/css/tree-category","vendor/core/core/base/css/error-pages","vendor/core/core/base/css/libraries/select2","vendor/core/core/base/css/core","vendor/core/core/media/css/media","vendor/core/core/setting/css/admin-email","vendor/core/core/table/css/table","vendor/core/packages/get-started/css/get-started","vendor/core/packages/installer/css/style","vendor/core/packages/menu/css/menu","vendor/core/packages/page/css/visual-builder","vendor/core/packages/revision/css/revision","vendor/core/packages/seo-helper/css/seo-helper","vendor/core/packages/shortcode/css/shortcode","vendor/core/packages/slug/css/slug","vendor/core/packages/theme/css/guideline","vendor/core/packages/theme/css/admin-bar","vendor/core/packages/theme/css/theme-options","vendor/core/packages/widget/css/widget","vendor/core/plugins/backup/css/backup","vendor/core/plugins/contact/css/contact-public","vendor/core/plugins/contact/css/contact","vendor/core/plugins/fob-comment/css/comment","vendor/core/plugins/gallery/css/admin-gallery","vendor/core/plugins/gallery/css/object-gallery","vendor/core/plugins/gallery/css/gallery","vendor/core/plugins/language/css/language-public","vendor/core/plugins/language/css/language","vendor/core/plugins/newsletter/css/newsletter","vendor/core/plugins/restaurant/css/booking-calendar"], () => (__webpack_require__("./platform/plugins/fob-comment/resources/sass/comment.scss")))
/******/ 	__webpack_require__.O(undefined, ["vendor/core/plugins/restaurant/css/currencies","vendor/core/plugins/translation/css/translation","themes/restoria/css/rtl","themes/restoria/css/main","vendor/core/core/base/css/libraries/select2.rtl","vendor/core/core/base/css/core.rtl","vendor/core/core/base/css/crop-image","vendor/core/core/base/css/tree-category","vendor/core/core/base/css/error-pages","vendor/core/core/base/css/libraries/select2","vendor/core/core/base/css/core","vendor/core/core/media/css/media","vendor/core/core/setting/css/admin-email","vendor/core/core/table/css/table","vendor/core/packages/get-started/css/get-started","vendor/core/packages/installer/css/style","vendor/core/packages/menu/css/menu","vendor/core/packages/page/css/visual-builder","vendor/core/packages/revision/css/revision","vendor/core/packages/seo-helper/css/seo-helper","vendor/core/packages/shortcode/css/shortcode","vendor/core/packages/slug/css/slug","vendor/core/packages/theme/css/guideline","vendor/core/packages/theme/css/admin-bar","vendor/core/packages/theme/css/theme-options","vendor/core/packages/widget/css/widget","vendor/core/plugins/backup/css/backup","vendor/core/plugins/contact/css/contact-public","vendor/core/plugins/contact/css/contact","vendor/core/plugins/fob-comment/css/comment","vendor/core/plugins/gallery/css/admin-gallery","vendor/core/plugins/gallery/css/object-gallery","vendor/core/plugins/gallery/css/gallery","vendor/core/plugins/language/css/language-public","vendor/core/plugins/language/css/language","vendor/core/plugins/newsletter/css/newsletter","vendor/core/plugins/restaurant/css/booking-calendar"], () => (__webpack_require__("./platform/plugins/contact/resources/sass/contact.scss")))
/******/ 	__webpack_require__.O(undefined, ["vendor/core/plugins/restaurant/css/currencies","vendor/core/plugins/translation/css/translation","themes/restoria/css/rtl","themes/restoria/css/main","vendor/core/core/base/css/libraries/select2.rtl","vendor/core/core/base/css/core.rtl","vendor/core/core/base/css/crop-image","vendor/core/core/base/css/tree-category","vendor/core/core/base/css/error-pages","vendor/core/core/base/css/libraries/select2","vendor/core/core/base/css/core","vendor/core/core/media/css/media","vendor/core/core/setting/css/admin-email","vendor/core/core/table/css/table","vendor/core/packages/get-started/css/get-started","vendor/core/packages/installer/css/style","vendor/core/packages/menu/css/menu","vendor/core/packages/page/css/visual-builder","vendor/core/packages/revision/css/revision","vendor/core/packages/seo-helper/css/seo-helper","vendor/core/packages/shortcode/css/shortcode","vendor/core/packages/slug/css/slug","vendor/core/packages/theme/css/guideline","vendor/core/packages/theme/css/admin-bar","vendor/core/packages/theme/css/theme-options","vendor/core/packages/widget/css/widget","vendor/core/plugins/backup/css/backup","vendor/core/plugins/contact/css/contact-public","vendor/core/plugins/contact/css/contact","vendor/core/plugins/fob-comment/css/comment","vendor/core/plugins/gallery/css/admin-gallery","vendor/core/plugins/gallery/css/object-gallery","vendor/core/plugins/gallery/css/gallery","vendor/core/plugins/language/css/language-public","vendor/core/plugins/language/css/language","vendor/core/plugins/newsletter/css/newsletter","vendor/core/plugins/restaurant/css/booking-calendar"], () => (__webpack_require__("./platform/plugins/contact/resources/sass/contact-public.scss")))
/******/ 	__webpack_require__.O(undefined, ["vendor/core/plugins/restaurant/css/currencies","vendor/core/plugins/translation/css/translation","themes/restoria/css/rtl","themes/restoria/css/main","vendor/core/core/base/css/libraries/select2.rtl","vendor/core/core/base/css/core.rtl","vendor/core/core/base/css/crop-image","vendor/core/core/base/css/tree-category","vendor/core/core/base/css/error-pages","vendor/core/core/base/css/libraries/select2","vendor/core/core/base/css/core","vendor/core/core/media/css/media","vendor/core/core/setting/css/admin-email","vendor/core/core/table/css/table","vendor/core/packages/get-started/css/get-started","vendor/core/packages/installer/css/style","vendor/core/packages/menu/css/menu","vendor/core/packages/page/css/visual-builder","vendor/core/packages/revision/css/revision","vendor/core/packages/seo-helper/css/seo-helper","vendor/core/packages/shortcode/css/shortcode","vendor/core/packages/slug/css/slug","vendor/core/packages/theme/css/guideline","vendor/core/packages/theme/css/admin-bar","vendor/core/packages/theme/css/theme-options","vendor/core/packages/widget/css/widget","vendor/core/plugins/backup/css/backup","vendor/core/plugins/contact/css/contact-public","vendor/core/plugins/contact/css/contact","vendor/core/plugins/fob-comment/css/comment","vendor/core/plugins/gallery/css/admin-gallery","vendor/core/plugins/gallery/css/object-gallery","vendor/core/plugins/gallery/css/gallery","vendor/core/plugins/language/css/language-public","vendor/core/plugins/language/css/language","vendor/core/plugins/newsletter/css/newsletter","vendor/core/plugins/restaurant/css/booking-calendar"], () => (__webpack_require__("./platform/plugins/backup/resources/sass/backup.scss")))
/******/ 	__webpack_require__.O(undefined, ["vendor/core/plugins/restaurant/css/currencies","vendor/core/plugins/translation/css/translation","themes/restoria/css/rtl","themes/restoria/css/main","vendor/core/core/base/css/libraries/select2.rtl","vendor/core/core/base/css/core.rtl","vendor/core/core/base/css/crop-image","vendor/core/core/base/css/tree-category","vendor/core/core/base/css/error-pages","vendor/core/core/base/css/libraries/select2","vendor/core/core/base/css/core","vendor/core/core/media/css/media","vendor/core/core/setting/css/admin-email","vendor/core/core/table/css/table","vendor/core/packages/get-started/css/get-started","vendor/core/packages/installer/css/style","vendor/core/packages/menu/css/menu","vendor/core/packages/page/css/visual-builder","vendor/core/packages/revision/css/revision","vendor/core/packages/seo-helper/css/seo-helper","vendor/core/packages/shortcode/css/shortcode","vendor/core/packages/slug/css/slug","vendor/core/packages/theme/css/guideline","vendor/core/packages/theme/css/admin-bar","vendor/core/packages/theme/css/theme-options","vendor/core/packages/widget/css/widget","vendor/core/plugins/backup/css/backup","vendor/core/plugins/contact/css/contact-public","vendor/core/plugins/contact/css/contact","vendor/core/plugins/fob-comment/css/comment","vendor/core/plugins/gallery/css/admin-gallery","vendor/core/plugins/gallery/css/object-gallery","vendor/core/plugins/gallery/css/gallery","vendor/core/plugins/language/css/language-public","vendor/core/plugins/language/css/language","vendor/core/plugins/newsletter/css/newsletter","vendor/core/plugins/restaurant/css/booking-calendar"], () => (__webpack_require__("./platform/packages/widget/resources/sass/widget.scss")))
/******/ 	__webpack_require__.O(undefined, ["vendor/core/plugins/restaurant/css/currencies","vendor/core/plugins/translation/css/translation","themes/restoria/css/rtl","themes/restoria/css/main","vendor/core/core/base/css/libraries/select2.rtl","vendor/core/core/base/css/core.rtl","vendor/core/core/base/css/crop-image","vendor/core/core/base/css/tree-category","vendor/core/core/base/css/error-pages","vendor/core/core/base/css/libraries/select2","vendor/core/core/base/css/core","vendor/core/core/media/css/media","vendor/core/core/setting/css/admin-email","vendor/core/core/table/css/table","vendor/core/packages/get-started/css/get-started","vendor/core/packages/installer/css/style","vendor/core/packages/menu/css/menu","vendor/core/packages/page/css/visual-builder","vendor/core/packages/revision/css/revision","vendor/core/packages/seo-helper/css/seo-helper","vendor/core/packages/shortcode/css/shortcode","vendor/core/packages/slug/css/slug","vendor/core/packages/theme/css/guideline","vendor/core/packages/theme/css/admin-bar","vendor/core/packages/theme/css/theme-options","vendor/core/packages/widget/css/widget","vendor/core/plugins/backup/css/backup","vendor/core/plugins/contact/css/contact-public","vendor/core/plugins/contact/css/contact","vendor/core/plugins/fob-comment/css/comment","vendor/core/plugins/gallery/css/admin-gallery","vendor/core/plugins/gallery/css/object-gallery","vendor/core/plugins/gallery/css/gallery","vendor/core/plugins/language/css/language-public","vendor/core/plugins/language/css/language","vendor/core/plugins/newsletter/css/newsletter","vendor/core/plugins/restaurant/css/booking-calendar"], () => (__webpack_require__("./platform/packages/theme/resources/sass/theme-options.scss")))
/******/ 	__webpack_require__.O(undefined, ["vendor/core/plugins/restaurant/css/currencies","vendor/core/plugins/translation/css/translation","themes/restoria/css/rtl","themes/restoria/css/main","vendor/core/core/base/css/libraries/select2.rtl","vendor/core/core/base/css/core.rtl","vendor/core/core/base/css/crop-image","vendor/core/core/base/css/tree-category","vendor/core/core/base/css/error-pages","vendor/core/core/base/css/libraries/select2","vendor/core/core/base/css/core","vendor/core/core/media/css/media","vendor/core/core/setting/css/admin-email","vendor/core/core/table/css/table","vendor/core/packages/get-started/css/get-started","vendor/core/packages/installer/css/style","vendor/core/packages/menu/css/menu","vendor/core/packages/page/css/visual-builder","vendor/core/packages/revision/css/revision","vendor/core/packages/seo-helper/css/seo-helper","vendor/core/packages/shortcode/css/shortcode","vendor/core/packages/slug/css/slug","vendor/core/packages/theme/css/guideline","vendor/core/packages/theme/css/admin-bar","vendor/core/packages/theme/css/theme-options","vendor/core/packages/widget/css/widget","vendor/core/plugins/backup/css/backup","vendor/core/plugins/contact/css/contact-public","vendor/core/plugins/contact/css/contact","vendor/core/plugins/fob-comment/css/comment","vendor/core/plugins/gallery/css/admin-gallery","vendor/core/plugins/gallery/css/object-gallery","vendor/core/plugins/gallery/css/gallery","vendor/core/plugins/language/css/language-public","vendor/core/plugins/language/css/language","vendor/core/plugins/newsletter/css/newsletter","vendor/core/plugins/restaurant/css/booking-calendar"], () => (__webpack_require__("./platform/packages/theme/resources/sass/admin-bar.scss")))
/******/ 	__webpack_require__.O(undefined, ["vendor/core/plugins/restaurant/css/currencies","vendor/core/plugins/translation/css/translation","themes/restoria/css/rtl","themes/restoria/css/main","vendor/core/core/base/css/libraries/select2.rtl","vendor/core/core/base/css/core.rtl","vendor/core/core/base/css/crop-image","vendor/core/core/base/css/tree-category","vendor/core/core/base/css/error-pages","vendor/core/core/base/css/libraries/select2","vendor/core/core/base/css/core","vendor/core/core/media/css/media","vendor/core/core/setting/css/admin-email","vendor/core/core/table/css/table","vendor/core/packages/get-started/css/get-started","vendor/core/packages/installer/css/style","vendor/core/packages/menu/css/menu","vendor/core/packages/page/css/visual-builder","vendor/core/packages/revision/css/revision","vendor/core/packages/seo-helper/css/seo-helper","vendor/core/packages/shortcode/css/shortcode","vendor/core/packages/slug/css/slug","vendor/core/packages/theme/css/guideline","vendor/core/packages/theme/css/admin-bar","vendor/core/packages/theme/css/theme-options","vendor/core/packages/widget/css/widget","vendor/core/plugins/backup/css/backup","vendor/core/plugins/contact/css/contact-public","vendor/core/plugins/contact/css/contact","vendor/core/plugins/fob-comment/css/comment","vendor/core/plugins/gallery/css/admin-gallery","vendor/core/plugins/gallery/css/object-gallery","vendor/core/plugins/gallery/css/gallery","vendor/core/plugins/language/css/language-public","vendor/core/plugins/language/css/language","vendor/core/plugins/newsletter/css/newsletter","vendor/core/plugins/restaurant/css/booking-calendar"], () => (__webpack_require__("./platform/packages/theme/resources/sass/guideline.scss")))
/******/ 	__webpack_require__.O(undefined, ["vendor/core/plugins/restaurant/css/currencies","vendor/core/plugins/translation/css/translation","themes/restoria/css/rtl","themes/restoria/css/main","vendor/core/core/base/css/libraries/select2.rtl","vendor/core/core/base/css/core.rtl","vendor/core/core/base/css/crop-image","vendor/core/core/base/css/tree-category","vendor/core/core/base/css/error-pages","vendor/core/core/base/css/libraries/select2","vendor/core/core/base/css/core","vendor/core/core/media/css/media","vendor/core/core/setting/css/admin-email","vendor/core/core/table/css/table","vendor/core/packages/get-started/css/get-started","vendor/core/packages/installer/css/style","vendor/core/packages/menu/css/menu","vendor/core/packages/page/css/visual-builder","vendor/core/packages/revision/css/revision","vendor/core/packages/seo-helper/css/seo-helper","vendor/core/packages/shortcode/css/shortcode","vendor/core/packages/slug/css/slug","vendor/core/packages/theme/css/guideline","vendor/core/packages/theme/css/admin-bar","vendor/core/packages/theme/css/theme-options","vendor/core/packages/widget/css/widget","vendor/core/plugins/backup/css/backup","vendor/core/plugins/contact/css/contact-public","vendor/core/plugins/contact/css/contact","vendor/core/plugins/fob-comment/css/comment","vendor/core/plugins/gallery/css/admin-gallery","vendor/core/plugins/gallery/css/object-gallery","vendor/core/plugins/gallery/css/gallery","vendor/core/plugins/language/css/language-public","vendor/core/plugins/language/css/language","vendor/core/plugins/newsletter/css/newsletter","vendor/core/plugins/restaurant/css/booking-calendar"], () => (__webpack_require__("./platform/packages/slug/resources/sass/slug.scss")))
/******/ 	__webpack_require__.O(undefined, ["vendor/core/plugins/restaurant/css/currencies","vendor/core/plugins/translation/css/translation","themes/restoria/css/rtl","themes/restoria/css/main","vendor/core/core/base/css/libraries/select2.rtl","vendor/core/core/base/css/core.rtl","vendor/core/core/base/css/crop-image","vendor/core/core/base/css/tree-category","vendor/core/core/base/css/error-pages","vendor/core/core/base/css/libraries/select2","vendor/core/core/base/css/core","vendor/core/core/media/css/media","vendor/core/core/setting/css/admin-email","vendor/core/core/table/css/table","vendor/core/packages/get-started/css/get-started","vendor/core/packages/installer/css/style","vendor/core/packages/menu/css/menu","vendor/core/packages/page/css/visual-builder","vendor/core/packages/revision/css/revision","vendor/core/packages/seo-helper/css/seo-helper","vendor/core/packages/shortcode/css/shortcode","vendor/core/packages/slug/css/slug","vendor/core/packages/theme/css/guideline","vendor/core/packages/theme/css/admin-bar","vendor/core/packages/theme/css/theme-options","vendor/core/packages/widget/css/widget","vendor/core/plugins/backup/css/backup","vendor/core/plugins/contact/css/contact-public","vendor/core/plugins/contact/css/contact","vendor/core/plugins/fob-comment/css/comment","vendor/core/plugins/gallery/css/admin-gallery","vendor/core/plugins/gallery/css/object-gallery","vendor/core/plugins/gallery/css/gallery","vendor/core/plugins/language/css/language-public","vendor/core/plugins/language/css/language","vendor/core/plugins/newsletter/css/newsletter","vendor/core/plugins/restaurant/css/booking-calendar"], () => (__webpack_require__("./platform/packages/shortcode/resources/sass/shortcode.scss")))
/******/ 	__webpack_require__.O(undefined, ["vendor/core/plugins/restaurant/css/currencies","vendor/core/plugins/translation/css/translation","themes/restoria/css/rtl","themes/restoria/css/main","vendor/core/core/base/css/libraries/select2.rtl","vendor/core/core/base/css/core.rtl","vendor/core/core/base/css/crop-image","vendor/core/core/base/css/tree-category","vendor/core/core/base/css/error-pages","vendor/core/core/base/css/libraries/select2","vendor/core/core/base/css/core","vendor/core/core/media/css/media","vendor/core/core/setting/css/admin-email","vendor/core/core/table/css/table","vendor/core/packages/get-started/css/get-started","vendor/core/packages/installer/css/style","vendor/core/packages/menu/css/menu","vendor/core/packages/page/css/visual-builder","vendor/core/packages/revision/css/revision","vendor/core/packages/seo-helper/css/seo-helper","vendor/core/packages/shortcode/css/shortcode","vendor/core/packages/slug/css/slug","vendor/core/packages/theme/css/guideline","vendor/core/packages/theme/css/admin-bar","vendor/core/packages/theme/css/theme-options","vendor/core/packages/widget/css/widget","vendor/core/plugins/backup/css/backup","vendor/core/plugins/contact/css/contact-public","vendor/core/plugins/contact/css/contact","vendor/core/plugins/fob-comment/css/comment","vendor/core/plugins/gallery/css/admin-gallery","vendor/core/plugins/gallery/css/object-gallery","vendor/core/plugins/gallery/css/gallery","vendor/core/plugins/language/css/language-public","vendor/core/plugins/language/css/language","vendor/core/plugins/newsletter/css/newsletter","vendor/core/plugins/restaurant/css/booking-calendar"], () => (__webpack_require__("./platform/packages/seo-helper/resources/sass/seo-helper.scss")))
/******/ 	__webpack_require__.O(undefined, ["vendor/core/plugins/restaurant/css/currencies","vendor/core/plugins/translation/css/translation","themes/restoria/css/rtl","themes/restoria/css/main","vendor/core/core/base/css/libraries/select2.rtl","vendor/core/core/base/css/core.rtl","vendor/core/core/base/css/crop-image","vendor/core/core/base/css/tree-category","vendor/core/core/base/css/error-pages","vendor/core/core/base/css/libraries/select2","vendor/core/core/base/css/core","vendor/core/core/media/css/media","vendor/core/core/setting/css/admin-email","vendor/core/core/table/css/table","vendor/core/packages/get-started/css/get-started","vendor/core/packages/installer/css/style","vendor/core/packages/menu/css/menu","vendor/core/packages/page/css/visual-builder","vendor/core/packages/revision/css/revision","vendor/core/packages/seo-helper/css/seo-helper","vendor/core/packages/shortcode/css/shortcode","vendor/core/packages/slug/css/slug","vendor/core/packages/theme/css/guideline","vendor/core/packages/theme/css/admin-bar","vendor/core/packages/theme/css/theme-options","vendor/core/packages/widget/css/widget","vendor/core/plugins/backup/css/backup","vendor/core/plugins/contact/css/contact-public","vendor/core/plugins/contact/css/contact","vendor/core/plugins/fob-comment/css/comment","vendor/core/plugins/gallery/css/admin-gallery","vendor/core/plugins/gallery/css/object-gallery","vendor/core/plugins/gallery/css/gallery","vendor/core/plugins/language/css/language-public","vendor/core/plugins/language/css/language","vendor/core/plugins/newsletter/css/newsletter","vendor/core/plugins/restaurant/css/booking-calendar"], () => (__webpack_require__("./platform/packages/revision/resources/sass/revision.scss")))
/******/ 	__webpack_require__.O(undefined, ["vendor/core/plugins/restaurant/css/currencies","vendor/core/plugins/translation/css/translation","themes/restoria/css/rtl","themes/restoria/css/main","vendor/core/core/base/css/libraries/select2.rtl","vendor/core/core/base/css/core.rtl","vendor/core/core/base/css/crop-image","vendor/core/core/base/css/tree-category","vendor/core/core/base/css/error-pages","vendor/core/core/base/css/libraries/select2","vendor/core/core/base/css/core","vendor/core/core/media/css/media","vendor/core/core/setting/css/admin-email","vendor/core/core/table/css/table","vendor/core/packages/get-started/css/get-started","vendor/core/packages/installer/css/style","vendor/core/packages/menu/css/menu","vendor/core/packages/page/css/visual-builder","vendor/core/packages/revision/css/revision","vendor/core/packages/seo-helper/css/seo-helper","vendor/core/packages/shortcode/css/shortcode","vendor/core/packages/slug/css/slug","vendor/core/packages/theme/css/guideline","vendor/core/packages/theme/css/admin-bar","vendor/core/packages/theme/css/theme-options","vendor/core/packages/widget/css/widget","vendor/core/plugins/backup/css/backup","vendor/core/plugins/contact/css/contact-public","vendor/core/plugins/contact/css/contact","vendor/core/plugins/fob-comment/css/comment","vendor/core/plugins/gallery/css/admin-gallery","vendor/core/plugins/gallery/css/object-gallery","vendor/core/plugins/gallery/css/gallery","vendor/core/plugins/language/css/language-public","vendor/core/plugins/language/css/language","vendor/core/plugins/newsletter/css/newsletter","vendor/core/plugins/restaurant/css/booking-calendar"], () => (__webpack_require__("./platform/packages/page/resources/sass/visual-builder.scss")))
/******/ 	__webpack_require__.O(undefined, ["vendor/core/plugins/restaurant/css/currencies","vendor/core/plugins/translation/css/translation","themes/restoria/css/rtl","themes/restoria/css/main","vendor/core/core/base/css/libraries/select2.rtl","vendor/core/core/base/css/core.rtl","vendor/core/core/base/css/crop-image","vendor/core/core/base/css/tree-category","vendor/core/core/base/css/error-pages","vendor/core/core/base/css/libraries/select2","vendor/core/core/base/css/core","vendor/core/core/media/css/media","vendor/core/core/setting/css/admin-email","vendor/core/core/table/css/table","vendor/core/packages/get-started/css/get-started","vendor/core/packages/installer/css/style","vendor/core/packages/menu/css/menu","vendor/core/packages/page/css/visual-builder","vendor/core/packages/revision/css/revision","vendor/core/packages/seo-helper/css/seo-helper","vendor/core/packages/shortcode/css/shortcode","vendor/core/packages/slug/css/slug","vendor/core/packages/theme/css/guideline","vendor/core/packages/theme/css/admin-bar","vendor/core/packages/theme/css/theme-options","vendor/core/packages/widget/css/widget","vendor/core/plugins/backup/css/backup","vendor/core/plugins/contact/css/contact-public","vendor/core/plugins/contact/css/contact","vendor/core/plugins/fob-comment/css/comment","vendor/core/plugins/gallery/css/admin-gallery","vendor/core/plugins/gallery/css/object-gallery","vendor/core/plugins/gallery/css/gallery","vendor/core/plugins/language/css/language-public","vendor/core/plugins/language/css/language","vendor/core/plugins/newsletter/css/newsletter","vendor/core/plugins/restaurant/css/booking-calendar"], () => (__webpack_require__("./platform/packages/menu/resources/sass/menu.scss")))
/******/ 	__webpack_require__.O(undefined, ["vendor/core/plugins/restaurant/css/currencies","vendor/core/plugins/translation/css/translation","themes/restoria/css/rtl","themes/restoria/css/main","vendor/core/core/base/css/libraries/select2.rtl","vendor/core/core/base/css/core.rtl","vendor/core/core/base/css/crop-image","vendor/core/core/base/css/tree-category","vendor/core/core/base/css/error-pages","vendor/core/core/base/css/libraries/select2","vendor/core/core/base/css/core","vendor/core/core/media/css/media","vendor/core/core/setting/css/admin-email","vendor/core/core/table/css/table","vendor/core/packages/get-started/css/get-started","vendor/core/packages/installer/css/style","vendor/core/packages/menu/css/menu","vendor/core/packages/page/css/visual-builder","vendor/core/packages/revision/css/revision","vendor/core/packages/seo-helper/css/seo-helper","vendor/core/packages/shortcode/css/shortcode","vendor/core/packages/slug/css/slug","vendor/core/packages/theme/css/guideline","vendor/core/packages/theme/css/admin-bar","vendor/core/packages/theme/css/theme-options","vendor/core/packages/widget/css/widget","vendor/core/plugins/backup/css/backup","vendor/core/plugins/contact/css/contact-public","vendor/core/plugins/contact/css/contact","vendor/core/plugins/fob-comment/css/comment","vendor/core/plugins/gallery/css/admin-gallery","vendor/core/plugins/gallery/css/object-gallery","vendor/core/plugins/gallery/css/gallery","vendor/core/plugins/language/css/language-public","vendor/core/plugins/language/css/language","vendor/core/plugins/newsletter/css/newsletter","vendor/core/plugins/restaurant/css/booking-calendar"], () => (__webpack_require__("./platform/packages/installer/resources/sass/style.scss")))
/******/ 	__webpack_require__.O(undefined, ["vendor/core/plugins/restaurant/css/currencies","vendor/core/plugins/translation/css/translation","themes/restoria/css/rtl","themes/restoria/css/main","vendor/core/core/base/css/libraries/select2.rtl","vendor/core/core/base/css/core.rtl","vendor/core/core/base/css/crop-image","vendor/core/core/base/css/tree-category","vendor/core/core/base/css/error-pages","vendor/core/core/base/css/libraries/select2","vendor/core/core/base/css/core","vendor/core/core/media/css/media","vendor/core/core/setting/css/admin-email","vendor/core/core/table/css/table","vendor/core/packages/get-started/css/get-started","vendor/core/packages/installer/css/style","vendor/core/packages/menu/css/menu","vendor/core/packages/page/css/visual-builder","vendor/core/packages/revision/css/revision","vendor/core/packages/seo-helper/css/seo-helper","vendor/core/packages/shortcode/css/shortcode","vendor/core/packages/slug/css/slug","vendor/core/packages/theme/css/guideline","vendor/core/packages/theme/css/admin-bar","vendor/core/packages/theme/css/theme-options","vendor/core/packages/widget/css/widget","vendor/core/plugins/backup/css/backup","vendor/core/plugins/contact/css/contact-public","vendor/core/plugins/contact/css/contact","vendor/core/plugins/fob-comment/css/comment","vendor/core/plugins/gallery/css/admin-gallery","vendor/core/plugins/gallery/css/object-gallery","vendor/core/plugins/gallery/css/gallery","vendor/core/plugins/language/css/language-public","vendor/core/plugins/language/css/language","vendor/core/plugins/newsletter/css/newsletter","vendor/core/plugins/restaurant/css/booking-calendar"], () => (__webpack_require__("./platform/packages/get-started/resources/sass/get-started.scss")))
/******/ 	__webpack_require__.O(undefined, ["vendor/core/plugins/restaurant/css/currencies","vendor/core/plugins/translation/css/translation","themes/restoria/css/rtl","themes/restoria/css/main","vendor/core/core/base/css/libraries/select2.rtl","vendor/core/core/base/css/core.rtl","vendor/core/core/base/css/crop-image","vendor/core/core/base/css/tree-category","vendor/core/core/base/css/error-pages","vendor/core/core/base/css/libraries/select2","vendor/core/core/base/css/core","vendor/core/core/media/css/media","vendor/core/core/setting/css/admin-email","vendor/core/core/table/css/table","vendor/core/packages/get-started/css/get-started","vendor/core/packages/installer/css/style","vendor/core/packages/menu/css/menu","vendor/core/packages/page/css/visual-builder","vendor/core/packages/revision/css/revision","vendor/core/packages/seo-helper/css/seo-helper","vendor/core/packages/shortcode/css/shortcode","vendor/core/packages/slug/css/slug","vendor/core/packages/theme/css/guideline","vendor/core/packages/theme/css/admin-bar","vendor/core/packages/theme/css/theme-options","vendor/core/packages/widget/css/widget","vendor/core/plugins/backup/css/backup","vendor/core/plugins/contact/css/contact-public","vendor/core/plugins/contact/css/contact","vendor/core/plugins/fob-comment/css/comment","vendor/core/plugins/gallery/css/admin-gallery","vendor/core/plugins/gallery/css/object-gallery","vendor/core/plugins/gallery/css/gallery","vendor/core/plugins/language/css/language-public","vendor/core/plugins/language/css/language","vendor/core/plugins/newsletter/css/newsletter","vendor/core/plugins/restaurant/css/booking-calendar"], () => (__webpack_require__("./platform/core/table/resources/sass/table.scss")))
/******/ 	__webpack_require__.O(undefined, ["vendor/core/plugins/restaurant/css/currencies","vendor/core/plugins/translation/css/translation","themes/restoria/css/rtl","themes/restoria/css/main","vendor/core/core/base/css/libraries/select2.rtl","vendor/core/core/base/css/core.rtl","vendor/core/core/base/css/crop-image","vendor/core/core/base/css/tree-category","vendor/core/core/base/css/error-pages","vendor/core/core/base/css/libraries/select2","vendor/core/core/base/css/core","vendor/core/core/media/css/media","vendor/core/core/setting/css/admin-email","vendor/core/core/table/css/table","vendor/core/packages/get-started/css/get-started","vendor/core/packages/installer/css/style","vendor/core/packages/menu/css/menu","vendor/core/packages/page/css/visual-builder","vendor/core/packages/revision/css/revision","vendor/core/packages/seo-helper/css/seo-helper","vendor/core/packages/shortcode/css/shortcode","vendor/core/packages/slug/css/slug","vendor/core/packages/theme/css/guideline","vendor/core/packages/theme/css/admin-bar","vendor/core/packages/theme/css/theme-options","vendor/core/packages/widget/css/widget","vendor/core/plugins/backup/css/backup","vendor/core/plugins/contact/css/contact-public","vendor/core/plugins/contact/css/contact","vendor/core/plugins/fob-comment/css/comment","vendor/core/plugins/gallery/css/admin-gallery","vendor/core/plugins/gallery/css/object-gallery","vendor/core/plugins/gallery/css/gallery","vendor/core/plugins/language/css/language-public","vendor/core/plugins/language/css/language","vendor/core/plugins/newsletter/css/newsletter","vendor/core/plugins/restaurant/css/booking-calendar"], () => (__webpack_require__("./platform/core/setting/resources/sass/admin-email.scss")))
/******/ 	__webpack_require__.O(undefined, ["vendor/core/plugins/restaurant/css/currencies","vendor/core/plugins/translation/css/translation","themes/restoria/css/rtl","themes/restoria/css/main","vendor/core/core/base/css/libraries/select2.rtl","vendor/core/core/base/css/core.rtl","vendor/core/core/base/css/crop-image","vendor/core/core/base/css/tree-category","vendor/core/core/base/css/error-pages","vendor/core/core/base/css/libraries/select2","vendor/core/core/base/css/core","vendor/core/core/media/css/media","vendor/core/core/setting/css/admin-email","vendor/core/core/table/css/table","vendor/core/packages/get-started/css/get-started","vendor/core/packages/installer/css/style","vendor/core/packages/menu/css/menu","vendor/core/packages/page/css/visual-builder","vendor/core/packages/revision/css/revision","vendor/core/packages/seo-helper/css/seo-helper","vendor/core/packages/shortcode/css/shortcode","vendor/core/packages/slug/css/slug","vendor/core/packages/theme/css/guideline","vendor/core/packages/theme/css/admin-bar","vendor/core/packages/theme/css/theme-options","vendor/core/packages/widget/css/widget","vendor/core/plugins/backup/css/backup","vendor/core/plugins/contact/css/contact-public","vendor/core/plugins/contact/css/contact","vendor/core/plugins/fob-comment/css/comment","vendor/core/plugins/gallery/css/admin-gallery","vendor/core/plugins/gallery/css/object-gallery","vendor/core/plugins/gallery/css/gallery","vendor/core/plugins/language/css/language-public","vendor/core/plugins/language/css/language","vendor/core/plugins/newsletter/css/newsletter","vendor/core/plugins/restaurant/css/booking-calendar"], () => (__webpack_require__("./platform/core/media/resources/sass/media.scss")))
/******/ 	__webpack_require__.O(undefined, ["vendor/core/plugins/restaurant/css/currencies","vendor/core/plugins/translation/css/translation","themes/restoria/css/rtl","themes/restoria/css/main","vendor/core/core/base/css/libraries/select2.rtl","vendor/core/core/base/css/core.rtl","vendor/core/core/base/css/crop-image","vendor/core/core/base/css/tree-category","vendor/core/core/base/css/error-pages","vendor/core/core/base/css/libraries/select2","vendor/core/core/base/css/core","vendor/core/core/media/css/media","vendor/core/core/setting/css/admin-email","vendor/core/core/table/css/table","vendor/core/packages/get-started/css/get-started","vendor/core/packages/installer/css/style","vendor/core/packages/menu/css/menu","vendor/core/packages/page/css/visual-builder","vendor/core/packages/revision/css/revision","vendor/core/packages/seo-helper/css/seo-helper","vendor/core/packages/shortcode/css/shortcode","vendor/core/packages/slug/css/slug","vendor/core/packages/theme/css/guideline","vendor/core/packages/theme/css/admin-bar","vendor/core/packages/theme/css/theme-options","vendor/core/packages/widget/css/widget","vendor/core/plugins/backup/css/backup","vendor/core/plugins/contact/css/contact-public","vendor/core/plugins/contact/css/contact","vendor/core/plugins/fob-comment/css/comment","vendor/core/plugins/gallery/css/admin-gallery","vendor/core/plugins/gallery/css/object-gallery","vendor/core/plugins/gallery/css/gallery","vendor/core/plugins/language/css/language-public","vendor/core/plugins/language/css/language","vendor/core/plugins/newsletter/css/newsletter","vendor/core/plugins/restaurant/css/booking-calendar"], () => (__webpack_require__("./platform/core/base/resources/sass/core.scss")))
/******/ 	__webpack_require__.O(undefined, ["vendor/core/plugins/restaurant/css/currencies","vendor/core/plugins/translation/css/translation","themes/restoria/css/rtl","themes/restoria/css/main","vendor/core/core/base/css/libraries/select2.rtl","vendor/core/core/base/css/core.rtl","vendor/core/core/base/css/crop-image","vendor/core/core/base/css/tree-category","vendor/core/core/base/css/error-pages","vendor/core/core/base/css/libraries/select2","vendor/core/core/base/css/core","vendor/core/core/media/css/media","vendor/core/core/setting/css/admin-email","vendor/core/core/table/css/table","vendor/core/packages/get-started/css/get-started","vendor/core/packages/installer/css/style","vendor/core/packages/menu/css/menu","vendor/core/packages/page/css/visual-builder","vendor/core/packages/revision/css/revision","vendor/core/packages/seo-helper/css/seo-helper","vendor/core/packages/shortcode/css/shortcode","vendor/core/packages/slug/css/slug","vendor/core/packages/theme/css/guideline","vendor/core/packages/theme/css/admin-bar","vendor/core/packages/theme/css/theme-options","vendor/core/packages/widget/css/widget","vendor/core/plugins/backup/css/backup","vendor/core/plugins/contact/css/contact-public","vendor/core/plugins/contact/css/contact","vendor/core/plugins/fob-comment/css/comment","vendor/core/plugins/gallery/css/admin-gallery","vendor/core/plugins/gallery/css/object-gallery","vendor/core/plugins/gallery/css/gallery","vendor/core/plugins/language/css/language-public","vendor/core/plugins/language/css/language","vendor/core/plugins/newsletter/css/newsletter","vendor/core/plugins/restaurant/css/booking-calendar"], () => (__webpack_require__("./platform/core/base/resources/sass/libraries/select2/select2.scss")))
/******/ 	__webpack_require__.O(undefined, ["vendor/core/plugins/restaurant/css/currencies","vendor/core/plugins/translation/css/translation","themes/restoria/css/rtl","themes/restoria/css/main","vendor/core/core/base/css/libraries/select2.rtl","vendor/core/core/base/css/core.rtl","vendor/core/core/base/css/crop-image","vendor/core/core/base/css/tree-category","vendor/core/core/base/css/error-pages","vendor/core/core/base/css/libraries/select2","vendor/core/core/base/css/core","vendor/core/core/media/css/media","vendor/core/core/setting/css/admin-email","vendor/core/core/table/css/table","vendor/core/packages/get-started/css/get-started","vendor/core/packages/installer/css/style","vendor/core/packages/menu/css/menu","vendor/core/packages/page/css/visual-builder","vendor/core/packages/revision/css/revision","vendor/core/packages/seo-helper/css/seo-helper","vendor/core/packages/shortcode/css/shortcode","vendor/core/packages/slug/css/slug","vendor/core/packages/theme/css/guideline","vendor/core/packages/theme/css/admin-bar","vendor/core/packages/theme/css/theme-options","vendor/core/packages/widget/css/widget","vendor/core/plugins/backup/css/backup","vendor/core/plugins/contact/css/contact-public","vendor/core/plugins/contact/css/contact","vendor/core/plugins/fob-comment/css/comment","vendor/core/plugins/gallery/css/admin-gallery","vendor/core/plugins/gallery/css/object-gallery","vendor/core/plugins/gallery/css/gallery","vendor/core/plugins/language/css/language-public","vendor/core/plugins/language/css/language","vendor/core/plugins/newsletter/css/newsletter","vendor/core/plugins/restaurant/css/booking-calendar"], () => (__webpack_require__("./platform/core/base/resources/sass/components/error-pages.scss")))
/******/ 	__webpack_require__.O(undefined, ["vendor/core/plugins/restaurant/css/currencies","vendor/core/plugins/translation/css/translation","themes/restoria/css/rtl","themes/restoria/css/main","vendor/core/core/base/css/libraries/select2.rtl","vendor/core/core/base/css/core.rtl","vendor/core/core/base/css/crop-image","vendor/core/core/base/css/tree-category","vendor/core/core/base/css/error-pages","vendor/core/core/base/css/libraries/select2","vendor/core/core/base/css/core","vendor/core/core/media/css/media","vendor/core/core/setting/css/admin-email","vendor/core/core/table/css/table","vendor/core/packages/get-started/css/get-started","vendor/core/packages/installer/css/style","vendor/core/packages/menu/css/menu","vendor/core/packages/page/css/visual-builder","vendor/core/packages/revision/css/revision","vendor/core/packages/seo-helper/css/seo-helper","vendor/core/packages/shortcode/css/shortcode","vendor/core/packages/slug/css/slug","vendor/core/packages/theme/css/guideline","vendor/core/packages/theme/css/admin-bar","vendor/core/packages/theme/css/theme-options","vendor/core/packages/widget/css/widget","vendor/core/plugins/backup/css/backup","vendor/core/plugins/contact/css/contact-public","vendor/core/plugins/contact/css/contact","vendor/core/plugins/fob-comment/css/comment","vendor/core/plugins/gallery/css/admin-gallery","vendor/core/plugins/gallery/css/object-gallery","vendor/core/plugins/gallery/css/gallery","vendor/core/plugins/language/css/language-public","vendor/core/plugins/language/css/language","vendor/core/plugins/newsletter/css/newsletter","vendor/core/plugins/restaurant/css/booking-calendar"], () => (__webpack_require__("./platform/core/base/resources/sass/components/tree-category.scss")))
/******/ 	__webpack_require__.O(undefined, ["vendor/core/plugins/restaurant/css/currencies","vendor/core/plugins/translation/css/translation","themes/restoria/css/rtl","themes/restoria/css/main","vendor/core/core/base/css/libraries/select2.rtl","vendor/core/core/base/css/core.rtl","vendor/core/core/base/css/crop-image","vendor/core/core/base/css/tree-category","vendor/core/core/base/css/error-pages","vendor/core/core/base/css/libraries/select2","vendor/core/core/base/css/core","vendor/core/core/media/css/media","vendor/core/core/setting/css/admin-email","vendor/core/core/table/css/table","vendor/core/packages/get-started/css/get-started","vendor/core/packages/installer/css/style","vendor/core/packages/menu/css/menu","vendor/core/packages/page/css/visual-builder","vendor/core/packages/revision/css/revision","vendor/core/packages/seo-helper/css/seo-helper","vendor/core/packages/shortcode/css/shortcode","vendor/core/packages/slug/css/slug","vendor/core/packages/theme/css/guideline","vendor/core/packages/theme/css/admin-bar","vendor/core/packages/theme/css/theme-options","vendor/core/packages/widget/css/widget","vendor/core/plugins/backup/css/backup","vendor/core/plugins/contact/css/contact-public","vendor/core/plugins/contact/css/contact","vendor/core/plugins/fob-comment/css/comment","vendor/core/plugins/gallery/css/admin-gallery","vendor/core/plugins/gallery/css/object-gallery","vendor/core/plugins/gallery/css/gallery","vendor/core/plugins/language/css/language-public","vendor/core/plugins/language/css/language","vendor/core/plugins/newsletter/css/newsletter","vendor/core/plugins/restaurant/css/booking-calendar"], () => (__webpack_require__("./platform/core/base/resources/sass/components/crop-image.scss")))
/******/ 	__webpack_require__.O(undefined, ["vendor/core/plugins/restaurant/css/currencies","vendor/core/plugins/translation/css/translation","themes/restoria/css/rtl","themes/restoria/css/main","vendor/core/core/base/css/libraries/select2.rtl","vendor/core/core/base/css/core.rtl","vendor/core/core/base/css/crop-image","vendor/core/core/base/css/tree-category","vendor/core/core/base/css/error-pages","vendor/core/core/base/css/libraries/select2","vendor/core/core/base/css/core","vendor/core/core/media/css/media","vendor/core/core/setting/css/admin-email","vendor/core/core/table/css/table","vendor/core/packages/get-started/css/get-started","vendor/core/packages/installer/css/style","vendor/core/packages/menu/css/menu","vendor/core/packages/page/css/visual-builder","vendor/core/packages/revision/css/revision","vendor/core/packages/seo-helper/css/seo-helper","vendor/core/packages/shortcode/css/shortcode","vendor/core/packages/slug/css/slug","vendor/core/packages/theme/css/guideline","vendor/core/packages/theme/css/admin-bar","vendor/core/packages/theme/css/theme-options","vendor/core/packages/widget/css/widget","vendor/core/plugins/backup/css/backup","vendor/core/plugins/contact/css/contact-public","vendor/core/plugins/contact/css/contact","vendor/core/plugins/fob-comment/css/comment","vendor/core/plugins/gallery/css/admin-gallery","vendor/core/plugins/gallery/css/object-gallery","vendor/core/plugins/gallery/css/gallery","vendor/core/plugins/language/css/language-public","vendor/core/plugins/language/css/language","vendor/core/plugins/newsletter/css/newsletter","vendor/core/plugins/restaurant/css/booking-calendar"], () => (__webpack_require__("./public/vendor/core/core/base/css/core.css")))
/******/ 	var __webpack_exports__ = __webpack_require__.O(undefined, ["vendor/core/plugins/restaurant/css/currencies","vendor/core/plugins/translation/css/translation","themes/restoria/css/rtl","themes/restoria/css/main","vendor/core/core/base/css/libraries/select2.rtl","vendor/core/core/base/css/core.rtl","vendor/core/core/base/css/crop-image","vendor/core/core/base/css/tree-category","vendor/core/core/base/css/error-pages","vendor/core/core/base/css/libraries/select2","vendor/core/core/base/css/core","vendor/core/core/media/css/media","vendor/core/core/setting/css/admin-email","vendor/core/core/table/css/table","vendor/core/packages/get-started/css/get-started","vendor/core/packages/installer/css/style","vendor/core/packages/menu/css/menu","vendor/core/packages/page/css/visual-builder","vendor/core/packages/revision/css/revision","vendor/core/packages/seo-helper/css/seo-helper","vendor/core/packages/shortcode/css/shortcode","vendor/core/packages/slug/css/slug","vendor/core/packages/theme/css/guideline","vendor/core/packages/theme/css/admin-bar","vendor/core/packages/theme/css/theme-options","vendor/core/packages/widget/css/widget","vendor/core/plugins/backup/css/backup","vendor/core/plugins/contact/css/contact-public","vendor/core/plugins/contact/css/contact","vendor/core/plugins/fob-comment/css/comment","vendor/core/plugins/gallery/css/admin-gallery","vendor/core/plugins/gallery/css/object-gallery","vendor/core/plugins/gallery/css/gallery","vendor/core/plugins/language/css/language-public","vendor/core/plugins/language/css/language","vendor/core/plugins/newsletter/css/newsletter","vendor/core/plugins/restaurant/css/booking-calendar"], () => (__webpack_require__("./public/vendor/core/core/base/css/libraries/select2.css")))
/******/ 	__webpack_exports__ = __webpack_require__.O(__webpack_exports__);
/******/ 	
/******/ })()
;