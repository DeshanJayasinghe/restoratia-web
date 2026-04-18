/******/ (() => { // webpackBootstrap
/*!*********************************************************!*\
  !*** ./platform/packages/widget/resources/js/widget.js ***!
  \*********************************************************/
function _typeof(o) { "@babel/helpers - typeof"; return _typeof = "function" == typeof Symbol && "symbol" == typeof Symbol.iterator ? function (o) { return typeof o; } : function (o) { return o && "function" == typeof Symbol && o.constructor === Symbol && o !== Symbol.prototype ? "symbol" : typeof o; }, _typeof(o); }
function _classCallCheck(a, n) { if (!(a instanceof n)) throw new TypeError("Cannot call a class as a function"); }
function _defineProperties(e, r) { for (var t = 0; t < r.length; t++) { var o = r[t]; o.enumerable = o.enumerable || !1, o.configurable = !0, "value" in o && (o.writable = !0), Object.defineProperty(e, _toPropertyKey(o.key), o); } }
function _createClass(e, r, t) { return r && _defineProperties(e.prototype, r), t && _defineProperties(e, t), Object.defineProperty(e, "prototype", { writable: !1 }), e; }
function _toPropertyKey(t) { var i = _toPrimitive(t, "string"); return "symbol" == _typeof(i) ? i : i + ""; }
function _toPrimitive(t, r) { if ("object" != _typeof(t) || !t) return t; var e = t[Symbol.toPrimitive]; if (void 0 !== e) { var i = e.call(t, r || "default"); if ("object" != _typeof(i)) return i; throw new TypeError("@@toPrimitive must return a primitive value."); } return ("string" === r ? String : Number)(t); }
var WidgetManagement = /*#__PURE__*/function () {
  function WidgetManagement() {
    _classCallCheck(this, WidgetManagement);
    this.modal = null;
    this.selectedWidgetId = null;
    this.selectedSidebarId = null;
    this.isDragging = false;
  }
  return _createClass(WidgetManagement, [{
    key: "saveWidget",
    value: function saveWidget(parentElement) {
      var _this = this;
      if (parentElement.length > 0) {
        var items = [];
        $.each(parentElement.find('li[data-id]'), function (index, widget) {
          items.push($(widget).find('form').serialize());
        });
        $httpClient.make().post(BWidget.routes.save_widgets_sidebar, {
          items: items,
          sidebar_id: parentElement.data('id')
        }).then(function (_ref) {
          var data = _ref.data;
          parentElement.find('ul').html(data.data);
          _this.updateWidgetCount(parentElement);
          Botble.callScroll($('.list-page-select-widget'));
          Botble.initResources();
          Botble.initMediaIntegrate();
          Botble.initTreeCheckboxes();
          if (window.Botble) {
            window.Botble.initCoreIcon();
          }
          $(document).trigger('widgets:reloaded');
          Botble.showSuccess(data.message);
        })["finally"](function () {
          parentElement.find('.widget-save i').remove();
        });
      }
    }
  }, {
    key: "updateWidgetCount",
    value: function updateWidgetCount(sidebarElement) {
      var count = sidebarElement.find('.widget-item').length;
      var badge = sidebarElement.find('.widget-area-count');
      if (badge.length) {
        badge.text(count);
      }
    }
  }, {
    key: "updateAllWidgetCounts",
    value: function updateAllWidgetCounts() {
      var _this2 = this;
      $('.sidebar-item').each(function (index, element) {
        _this2.updateWidgetCount($(element));
      });
    }
  }, {
    key: "showStep1",
    value: function showStep1() {
      $('#widget-add-step-1').show();
      $('#widget-add-step-2').hide();
      $('#widget-add-form-container').html('<div class="widget-add-loading"><div class="spinner-border spinner-border-sm text-primary" role="status"></div><span class="ms-2 text-muted">Loading...</span></div>');
    }
  }, {
    key: "showStep2",
    value: function showStep2(sidebarName) {
      $('#widget-add-step-1').hide();
      $('#widget-add-step-2').show();
      $('#widget-add-sidebar-name').text(sidebarName);
    }
  }, {
    key: "loadWidgetForm",
    value: function loadWidgetForm(widgetId, sidebarId) {
      $httpClient.make().get(BWidget.routes.get_widget_form, {
        widget_id: widgetId,
        sidebar_id: sidebarId
      }).then(function (_ref2) {
        var data = _ref2.data;
        $('#widget-add-form-container').html(data.data.form);
        Botble.initResources();
        Botble.initMediaIntegrate();
        Botble.initTreeCheckboxes();
        if (window.Botble) {
          window.Botble.initCoreIcon();
        }
      })["catch"](function () {
        $('#widget-add-form-container').html('<div class="alert alert-danger mb-0"><div class="d-flex"><svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" /><path d="M12 8v4" /><path d="M12 16h.01" /></svg><div>Failed to load widget form. Please try again.</div></div></div>');
      });
    }
  }, {
    key: "addWidgetToSidebar",
    value: function addWidgetToSidebar() {
      var sidebarId = $('#widget-add-modal-sidebar-id').val();
      var widgetId = $('#widget-add-modal-widget-id').val();
      if (!widgetId || !sidebarId) {
        return;
      }
      var sidebarItem = $(".sidebar-item[data-id=\"".concat(sidebarId, "\"]"));
      if (sidebarItem.length === 0) {
        return;
      }
      var formData = $('#widget-add-form').serialize();
      var sourceWidget = $('#wrap-widget-1 li').filter(function () {
        return $(this).data('id') === widgetId;
      });
      if (sourceWidget.length === 0) {
        return;
      }
      var clonedWidget = sourceWidget.clone();
      var formParams = new URLSearchParams(formData);
      formParams.forEach(function (value, key) {
        var input = clonedWidget.find("[name=\"".concat(key, "\"]"));
        if (input.length) {
          if (input.is(':checkbox') || input.is(':radio')) {
            input.prop('checked', value === '1' || value === 'on' || value === input.val());
          } else {
            input.val(value);
          }
        } else {
          clonedWidget.find('form').append("<input type=\"hidden\" name=\"".concat(key, "\" value=\"").concat(value, "\">"));
        }
      });
      var targetList = sidebarItem.find('ul');
      targetList.find('.widget-dropzone').remove();
      targetList.append(clonedWidget);
      this.saveWidget(sidebarItem);
      this.modal.hide();
      this.showStep1();
    }
  }, {
    key: "initWidgetSearch",
    value: function initWidgetSearch() {
      var searchInput = $('#widget-search');
      var widgetList = $('#wrap-widget-1');
      var emptyState = $('#widget-search-empty');
      if (!searchInput.length) return;
      searchInput.on('input', function () {
        var query = $(this).val().toLowerCase().trim();
        var visibleCount = 0;
        widgetList.find('.widget-source-item').each(function () {
          var name = $(this).data('name') || '';
          var matches = name.includes(query);
          $(this).toggle(matches);
          if (matches) visibleCount++;
        });
        if (visibleCount === 0 && query.length > 0) {
          widgetList.hide();
          emptyState.show();
        } else {
          widgetList.show();
          emptyState.hide();
        }
      });
      searchInput.on('keydown', function (e) {
        if (e.key === 'Escape') {
          $(this).val('').trigger('input');
        }
      });
    }
  }, {
    key: "initDragIndicator",
    value: function initDragIndicator() {
      var self = this;
      $(document).on('sortstart', function () {
        self.isDragging = true;
        $('#wrap-widgets').addClass('dragging-active');
      }).on('sortstop', function () {
        self.isDragging = false;
        $('#wrap-widgets').removeClass('dragging-active');
      });
    }
  }, {
    key: "init",
    value: function init() {
      var _this3 = this;
      var listWidgets = [{
        name: 'wrap-widgets',
        pull: 'clone',
        put: false
      }];
      $.each($('.sidebar-item'), function () {
        listWidgets.push({
          name: 'wrap-widgets',
          pull: true,
          put: true
        });
      });
      listWidgets.forEach(function (groupOpts, i) {
        var element = document.getElementById('wrap-widget-' + (i + 1));
        if (!element) return;
        Sortable.create(element, {
          sort: i !== 0,
          group: groupOpts,
          delay: 0,
          disabled: false,
          store: null,
          animation: 200,
          easing: 'cubic-bezier(0.25, 1, 0.5, 1)',
          handle: '.widget-draggable-handler',
          ghostClass: 'sortable-ghost',
          chosenClass: 'sortable-chosen',
          dragClass: 'sortable-drag',
          dataIdAttr: 'data-id',
          forceFallback: false,
          fallbackClass: 'sortable-fallback',
          fallbackOnBody: false,
          scroll: true,
          scrollSensitivity: 50,
          scrollSpeed: 10,
          onStart: function onStart() {
            _this3.isDragging = true;
            $('#wrap-widgets').addClass('dragging-active');
          },
          onEnd: function onEnd() {
            _this3.isDragging = false;
            $('#wrap-widgets').removeClass('dragging-active');
          },
          onUpdate: function onUpdate(evt) {
            if (evt.from !== evt.to) {
              _this3.saveWidget($(evt.from).closest('.sidebar-item'));
            }
            _this3.saveWidget($(evt.item).closest('.sidebar-item'));
          },
          onAdd: function onAdd(evt) {
            if (evt.from !== evt.to) {
              _this3.saveWidget($(evt.from).closest('.sidebar-item'));
            }
            _this3.saveWidget($(evt.item).closest('.sidebar-item'));
          }
        });
      });
      $('#wrap-widgets').on('click', '.widget-control-delete', function (event) {
        event.preventDefault();
        var _self = $(event.currentTarget);
        var widget = _self.closest('li');
        Botble.showButtonLoading(_self);
        $httpClient.make()["delete"](BWidget.routes["delete"], {
          widget_id: widget.data('id'),
          position: widget.data('position'),
          sidebar_id: _self.closest('.sidebar-item').data('id')
        }).then(function (_ref3) {
          var data = _ref3.data;
          Botble.showSuccess(data.message);
          var sidebarItem = _self.closest('.sidebar-item');
          sidebarItem.find('ul').html(data.data);
          _this3.updateWidgetCount(sidebarItem);
          if (window.Botble) {
            window.Botble.initResources();
            window.Botble.initMediaIntegrate();
            window.Botble.initCoreIcon();
          }
          $(document).trigger('widgets:reloaded');
        })["finally"](function () {
          Botble.showButtonLoading(widget.find('.widget-control-delete'));
        });
      }).on('click', '.widget-item .widget-item-header', function (event) {
        if (_this3.isDragging) return;
        var target = $(event.target);
        if (target.closest('.widget-item-toggle').length || target.is('.widget-item-toggle')) {
          return;
        }
        var _self = $(event.currentTarget);
        _this3.toggleWidgetContent(_self);
      }).on('click', '.widget-item-toggle', function (event) {
        event.preventDefault();
        event.stopPropagation();
        if (_this3.isDragging) return;
        var _self = $(event.currentTarget).closest('.widget-item-header');
        _this3.toggleWidgetContent(_self);
      }).on('click', '.widget-save', function (event) {
        event.preventDefault();
        var _self = $(event.currentTarget);
        Botble.showButtonLoading(_self);
        _this3.saveWidget(_self.closest('.sidebar-item'));
      }).on('click', '.widget-add-btn', function (event) {
        event.preventDefault();
        event.stopPropagation();
        var button = $(event.currentTarget);
        _this3.selectedWidgetId = button.data('widget-id');
        $('#widget-add-modal-widget-id').val(_this3.selectedWidgetId);
        _this3.showStep1();
        if (!_this3.modal) {
          _this3.modal = new bootstrap.Modal(document.getElementById('widget-add-modal'));
        }
        _this3.modal.show();
      });
      $(document).on('click', '.widget-sidebar-option', function (event) {
        event.preventDefault();
        var button = $(event.currentTarget);
        var sidebarId = button.data('sidebar-id');
        var sidebarName = button.data('sidebar-name');
        var widgetId = $('#widget-add-modal-widget-id').val();
        if (!widgetId || !sidebarId) {
          return;
        }
        _this3.selectedSidebarId = sidebarId;
        $('#widget-add-modal-sidebar-id').val(sidebarId);
        _this3.showStep2(sidebarName);
        _this3.loadWidgetForm(widgetId, sidebarId);
      });
      $(document).on('click', '#widget-add-back', function (event) {
        event.preventDefault();
        _this3.showStep1();
      });
      $(document).on('click', '#widget-add-submit', function (event) {
        event.preventDefault();
        _this3.addWidgetToSidebar();
      });
      $('#widget-add-modal').on('hidden.bs.modal', function () {
        _this3.showStep1();
      });
      this.initWidgetSearch();
      this.updateAllWidgetCounts();
    }
  }, {
    key: "toggleWidgetContent",
    value: function toggleWidgetContent(headerElement) {
      var widgetItem = headerElement.closest('.widget-item');
      var content = widgetItem.find('.widget-item-content');
      widgetItem.toggleClass('is-expanded');
      content.slideToggle(250, function () {
        $(this).toggleClass('show');
      });
    }
  }]);
}();
$(function () {
  new WidgetManagement().init();
});
/******/ })()
;