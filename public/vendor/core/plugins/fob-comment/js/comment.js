/******/ (() => { // webpackBootstrap
/*!**************************************************************!*\
  !*** ./platform/plugins/fob-comment/resources/js/comment.js ***!
  \**************************************************************/
document.addEventListener('DOMContentLoaded', function () {
  // Wait for jQuery to be available
  if (typeof $ === 'undefined' && typeof jQuery === 'undefined') {
    console.error('fob-comment: jQuery is required');
    return;
  }
  var $ = window.jQuery || window.$;
  var isReplying = false;
  var originalForm = '';
  var setCookie = function setCookie(name, value, expiresDate) {
    var currentDate = new Date();
    currentDate.setDate(currentDate.getDate() + expiresDate);
    value = encodeURIComponent(value) + (expiresDate == null ? '' : '; expires=' + currentDate.toUTCString());
    document.cookie = "fob-comment-".concat(name, "=").concat(value, "; path=/");
  };
  var getCookie = function getCookie(name) {
    var arr = document.cookie.match(new RegExp("(^| )fob-comment-".concat(name, "=([^;]*)(;|$)")));
    if (arr != null) {
      return decodeURIComponent(arr[2]);
    }
    return null;
  };
  var deleteCookie = function deleteCookie(name) {
    document.cookie = "fob-comment-".concat(name, "=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/");
  };
  $(document).find('.fob-comment-form input').each(function (index, input) {
    var name = $(input).prop('name');
    var cookieValue = getCookie(name);
    if (cookieValue && cookieValue !== 'null') {
      if (name === 'cookie_consent') {
        $(input).prop('checked', true);
      } else {
        $(input).val($(input).val() || cookieValue);
      }
    }
  });
  var fetchComments = function fetchComments() {
    var url = arguments.length > 0 && arguments[0] !== undefined ? arguments[0] : fobComment.listUrl;
    var $commentListSection = $(document).find('.fob-comment-list-section');
    var $loading = $commentListSection.find('.fob-comment-list-loading');
    var $content = $commentListSection.find('.fob-comment-list-content');
    $loading.show();
    $content.hide();
    $.ajax({
      url: url,
      type: 'GET',
      dataType: 'json',
      success: function success(_ref) {
        var _window;
        var error = _ref.error,
          data = _ref.data,
          message = _ref.message;
        $loading.hide();
        if (((_window = window) === null || _window === void 0 ? void 0 : _window.Theme) !== undefined && error) {
          Theme.showError(message);
          $commentListSection.hide();
          return;
        }
        var title = data.title,
          html = data.html,
          comments = data.comments;
        if (comments.total < 1) {
          $commentListSection.hide();
        } else {
          $commentListSection.show();
          $content.show();
          $(document).find('.fob-comment-list-title').text(title);
          $(document).find('.fob-comment-list-wrapper').html(html);
        }
      },
      error: function error() {
        $loading.hide();
        $commentListSection.hide();
      }
    });
  };
  $(document).on('submit', '.fob-comment-form', function (e) {
    e.stopPropagation();
    e.preventDefault();
    var form = $(e.currentTarget);
    var submitButton = form.find('button[type="submit"], input[type="submit"]');

    // Prevent double submission
    if (form.data('submitting')) {
      return;
    }
    if (typeof $.fn.validate !== 'undefined') {
      if (!$('.fob-comment-form').valid()) {
        return;
      }
    }
    var formData = new FormData(form[0]);
    var cookieConsentsCheckbox = form.find('input[type="checkbox"][name="cookie_consent"]');
    var saveToCookie = cookieConsentsCheckbox.length > 0 && cookieConsentsCheckbox.is(':checked');

    // Set loading state
    form.data('submitting', true);
    var originalButtonText = submitButton.text() || submitButton.val();
    submitButton.prop('disabled', true).addClass('fob-btn-loading');
    if (submitButton.is('button')) {
      submitButton.html('<svg class="fob-spinner" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle style="opacity: 0.25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path style="opacity: 0.75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>' + originalButtonText);
    }
    var resetButton = function resetButton() {
      form.data('submitting', false);
      submitButton.prop('disabled', false).removeClass('fob-btn-loading');
      if (submitButton.is('button')) {
        submitButton.text(originalButtonText);
      }
    };
    $.ajax({
      url: form.prop('action'),
      type: 'POST',
      data: formData,
      processData: false,
      contentType: false,
      dataType: 'json',
      success: function success(_ref2) {
        var _window2;
        var error = _ref2.error,
          message = _ref2.message;
        resetButton();
        if (((_window2 = window) === null || _window2 === void 0 ? void 0 : _window2.Theme) !== undefined) {
          if (error) {
            Theme.showError(message);
            return;
          }
          Theme.showSuccess(message);
        }
        if (saveToCookie) {
          setCookie('name', formData.get('name'), 365);
          setCookie('email', formData.get('email'), 365);
          setCookie('website', formData.get('website'), 365);
          setCookie('cookie_consent', 1, 365);
          form.find('textarea[name="content"]').val('');
        } else {
          form[0].reset();
          deleteCookie('name');
          deleteCookie('email');
          deleteCookie('website');
          deleteCookie('cookie_consent');
        }
        fetchComments();
        if (isReplying) {
          isReplying = false;
          $(document).find('.fob-comment-form-section').remove(originalForm);
          $(document).find('.fob-comment-list-section').after(originalForm);
        }
      },
      error: function error(_error) {
        var _window3;
        resetButton();
        if (((_window3 = window) === null || _window3 === void 0 ? void 0 : _window3.Theme) !== undefined) {
          Theme.handleError(_error);
        }
      }
    });
  }).on('click', '.fob-comment-pagination a', function (e) {
    e.preventDefault();
    var url = e.currentTarget.href;
    if (url) {
      fetchComments(url);
      $('html, body').animate({
        scrollTop: $('.fob-comment-list-section').offset().top
      });
    }
  }).on('click', '.fob-comment-item-reply', function (e) {
    e.preventDefault();
    var currentTarget = $(e.currentTarget);
    var form = $(document).find('.fob-comment-form-section');
    if (form) {
      form.remove();
    }
    if (!isReplying) {
      originalForm = form.clone();
    }
    currentTarget.closest('.fob-comment-item').after(form);
    form.find('.fob-comment-form-title span').text(currentTarget.data('reply-to'));
    form.find('.fob-comment-form-title .cancel-comment-reply-link').remove();
    form.find('.fob-comment-form-title').append("<a href=\"#\" class=\"cancel-comment-reply-link\" rel=\"nofollow\">".concat(currentTarget.data('cancel-reply'), "</a"));
    form.find('form').prop('action', currentTarget.prop('href'));
    isReplying = true;
  }).on('click', '.cancel-comment-reply-link', function (e) {
    e.preventDefault();
    isReplying = false;
    var form = $(document).find('.fob-comment-form-section');
    if (form) {
      form.remove();
    }
    $(document).find('.fob-comment-list-section').after(originalForm);
  }).on('click', '.fob-comment-item-delete', function (e) {
    e.preventDefault();
    var currentTarget = $(e.currentTarget);
    var confirmMessage = currentTarget.data('confirm');
    if (!confirm(confirmMessage)) {
      return;
    }
    $.ajax({
      url: currentTarget.attr('href'),
      type: 'DELETE',
      headers: {
        'X-CSRF-TOKEN': fobComment.csrfToken
      },
      dataType: 'json',
      success: function success(_ref3) {
        var _window4;
        var error = _ref3.error,
          message = _ref3.message;
        if (((_window4 = window) === null || _window4 === void 0 ? void 0 : _window4.Theme) !== undefined) {
          if (error) {
            Theme.showError(message);
            return;
          }
          Theme.showSuccess(message);
        }
        fetchComments();
      },
      error: function error(_error2) {
        var _window5;
        if (((_window5 = window) === null || _window5 === void 0 ? void 0 : _window5.Theme) !== undefined) {
          Theme.handleError(_error2);
        }
      }
    });
  });
  fetchComments();
});
/******/ })()
;