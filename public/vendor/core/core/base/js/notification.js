/******/ (() => { // webpackBootstrap
/*!*********************************************************!*\
  !*** ./platform/core/base/resources/js/notification.js ***!
  \*********************************************************/
$(function () {
  var $notification = $(document).find('#notification-sidebar');
  var setNotificationsBadge = function setNotificationsBadge(count) {
    var $badges = $(document).find('.badge.notification-count');
    if (count > 0) {
      $badges.text(count).show();
    } else {
      $badges.text('0').hide();
    }
  };
  var updateNotificationsCount = function updateNotificationsCount() {
    $httpClient.make().get($notification.data('count-url')).then(function (_ref) {
      var data = _ref.data;
      setNotificationsBadge(data.data);
    });
  };
  var updateNotificationsContent = function updateNotificationsContent(url) {
    $httpClient.make().get(url || $notification.data('url')).then(function (_ref2) {
      var data = _ref2.data;
      $notification.find('.notification-content').html(data.data);
    });
  };
  var closeNotification = function closeNotification() {
    $notification.offcanvas('hide');
  };
  $notification.on('hide.bs.offcanvas', function () {
    $('.offcanvas-backdrop').remove();
  });
  $(document).on('click', '.offcanvas-backdrop', function () {
    $(this).remove();
    closeNotification();
  });
  $notification.on('show.bs.offcanvas', function () {
    updateNotificationsContent();
    updateNotificationsCount();
    $('body').after("<div class=\"offcanvas-backdrop\"></div>");
  }).on('click', '.mark-all-notifications-as-read', function (e) {
    e.preventDefault();
    setNotificationsBadge(0);
    $httpClient.make().put($(this).data('url')).then(function () {
      updateNotificationsContent();
    });
  }).on('click', '.clear-notifications', function () {
    setNotificationsBadge(0);
    $httpClient.make()["delete"]($(this).data('url')).then(function () {
      closeNotification();
    });
  }).on('click', '.list-group-item .btn-delete-notification', function () {
    var $item = $(this).closest('.list-group-item');
    var isUnread = $item.hasClass('active');
    $httpClient.make()["delete"]($(this).data('url')).then(function () {
      $item.hide('slow', function () {
        $item.remove();
        updateNotificationsContent();
      });
      if (isUnread) {
        var currentCount = parseInt($(document).find('.badge.notification-count').first().text(), 10) || 0;
        setNotificationsBadge(Math.max(0, currentCount - 1));
      }
    });
  }).on('click', 'nav .btn-previous', function () {
    updateNotificationsContent($(this).data('url'));
  }).on('click', 'nav .btn-next', function () {
    updateNotificationsContent($(this).data('url'));
  });
});
/******/ })()
;