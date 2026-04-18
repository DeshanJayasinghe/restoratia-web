/******/ (() => { // webpackBootstrap
/******/ 	var __webpack_modules__ = ({

/***/ "./platform/packages/page/resources/js/visual-builder/add-modal.js"
/*!*************************************************************************!*\
  !*** ./platform/packages/page/resources/js/visual-builder/add-modal.js ***!
  \*************************************************************************/
() {

function _typeof(o) { "@babel/helpers - typeof"; return _typeof = "function" == typeof Symbol && "symbol" == typeof Symbol.iterator ? function (o) { return typeof o; } : function (o) { return o && "function" == typeof Symbol && o.constructor === Symbol && o !== Symbol.prototype ? "symbol" : typeof o; }, _typeof(o); }
function ownKeys(e, r) { var t = Object.keys(e); if (Object.getOwnPropertySymbols) { var o = Object.getOwnPropertySymbols(e); r && (o = o.filter(function (r) { return Object.getOwnPropertyDescriptor(e, r).enumerable; })), t.push.apply(t, o); } return t; }
function _objectSpread(e) { for (var r = 1; r < arguments.length; r++) { var t = null != arguments[r] ? arguments[r] : {}; r % 2 ? ownKeys(Object(t), !0).forEach(function (r) { _defineProperty(e, r, t[r]); }) : Object.getOwnPropertyDescriptors ? Object.defineProperties(e, Object.getOwnPropertyDescriptors(t)) : ownKeys(Object(t)).forEach(function (r) { Object.defineProperty(e, r, Object.getOwnPropertyDescriptor(t, r)); }); } return e; }
function _defineProperty(e, r, t) { return (r = _toPropertyKey(r)) in e ? Object.defineProperty(e, r, { value: t, enumerable: !0, configurable: !0, writable: !0 }) : e[r] = t, e; }
function _toPropertyKey(t) { var i = _toPrimitive(t, "string"); return "symbol" == _typeof(i) ? i : i + ""; }
function _toPrimitive(t, r) { if ("object" != _typeof(t) || !t) return t; var e = t[Symbol.toPrimitive]; if (void 0 !== e) { var i = e.call(t, r || "default"); if ("object" != _typeof(i)) return i; throw new TypeError("@@toPrimitive must return a primitive value."); } return ("string" === r ? String : Number)(t); }
var AddShortcodeModal = {
  $listModal: null,
  $formModal: null,
  listModalInstance: null,
  formModalInstance: null,
  selectedShortcode: null,
  init: function init() {
    this.$listModal = $('#vb-shortcode-list-modal');
    this.$formModal = $('#vb-shortcode-modal');
    if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
      this.listModalInstance = new bootstrap.Modal(this.$listModal[0]);
      this.formModalInstance = new bootstrap.Modal(this.$formModal[0]);
    }
    this.attachEvents();
  },
  attachEvents: function attachEvents() {
    var self = this;
    $(document).on('change', '[data-bb-toggle="shortcode-item-radio"]', function () {
      $('[data-bb-toggle="vb-shortcode-use"]').prop('disabled', false).removeClass('disabled');
    });
    $(document).on('dblclick', '[data-bb-toggle="vb-shortcode-select"]', function (event) {
      var $currentTarget = $(event.currentTarget);
      self.triggerShortcode($currentTarget);
    });
    $('[data-bb-toggle="vb-shortcode-use"]').on('click', function () {
      var $shortcodeSelected = self.$listModal.find('.shortcode-item-input:checked').closest('.shortcode-item-wrapper');
      self.triggerShortcode($shortcodeSelected);
      $('[data-bb-toggle="shortcode-item-radio"]').prop('checked', false);
      $('[data-bb-toggle="vb-shortcode-use"]').prop('disabled', true).addClass('disabled');
    });
    $(document).on('click', '[data-bb-toggle="vb-shortcode-button-use"]', function (event) {
      event.stopPropagation();
      var $shortcodeSelected = $(event.currentTarget).closest('.shortcode-item-wrapper');
      self.triggerShortcode($shortcodeSelected);
    });
    $('[data-bb-toggle="vb-shortcode-add-single"]').on('click', function (event) {
      event.preventDefault();
      self.insertShortcode();
    });
    this.$formModal.on('show.bs.modal', function () {
      if (self.listModalInstance) {
        self.listModalInstance.hide();
      }
      $('[data-bb-toggle="shortcode-item-radio"]').prop('checked', false);
      $('[data-bb-toggle="vb-shortcode-use"]').prop('disabled', true).addClass('disabled');
    });
    $('[data-bb-toggle="shortcode-clear-search"]').on('click', function () {
      var $searchInput = self.$listModal.find('input[name="search"]');
      $searchInput.val('');
      self.filterShortcodes('');
    });
    self.$listModal.find('input[name="search"]').on('input', function () {
      self.filterShortcodes($(this).val());
    });
  },
  show: function show() {
    if (this.listModalInstance) {
      this.listModalInstance.show();
    } else {
      this.$listModal.modal('show');
    }
  },
  triggerShortcode: function triggerShortcode($element) {
    this.loadShortcodeConfig({
      href: $element.data('url'),
      key: $element.data('key'),
      name: $element.data('name'),
      description: $element.data('description')
    });
  },
  loadShortcodeConfig: function loadShortcodeConfig() {
    var params = arguments.length > 0 && arguments[0] !== undefined ? arguments[0] : {};
    var href = params.href,
      key = params.key,
      name = params.name,
      _params$description = params.description,
      description = _params$description === void 0 ? null : _params$description,
      _params$data = params.data,
      data = _params$data === void 0 ? {} : _params$data,
      _params$update = params.update,
      update = _params$update === void 0 ? false : _params$update;
    this.selectedShortcode = {
      key: key,
      name: name,
      description: description
    };
    $('.shortcode-admin-config').html('');
    var $addButton = $('.shortcode-modal button[data-bb-toggle="vb-shortcode-add-single"]');
    $addButton.text($addButton.data(update ? 'update-text' : 'add-text'));
    $('.shortcode-modal .modal-title').text(name);
    if (this.formModalInstance) {
      this.formModalInstance.show();
    } else {
      this.$formModal.modal('show');
    }
    var $modalContent = this.$formModal.find('.modal-content');
    if (typeof Botble !== 'undefined' && Botble.showLoading) {
      Botble.showLoading($modalContent);
    }
    $.ajax({
      url: href,
      method: 'POST',
      dataType: 'json',
      data: _objectSpread({
        _token: (window.visualBuilderData || {}).csrfToken
      }, data),
      success: function success(response) {
        $('.shortcode-data-form').trigger('reset');
        $('.shortcode-input-key').val(key);
        $('.shortcode-admin-config').html(response.data);
        if (typeof Botble !== 'undefined') {
          Botble.hideLoading($modalContent);
          Botble.initResources();
          Botble.initMediaIntegrate();
          Botble.initFieldCollapse();
        }
      },
      error: function error() {
        if (typeof Botble !== 'undefined') {
          Botble.hideLoading($modalContent);
          Botble.showError('Failed to load shortcode configuration');
        }
      }
    });
  },
  insertShortcode: function insertShortcode() {
    if (!this.selectedShortcode) return;
    var $form = $('.shortcode-modal').find('.shortcode-data-form');
    var formData = $form.serializeObject();
    var attributes = {};
    var content = '';
    $.each(formData, function (name, value) {
      var $element = $form.find('*[name="' + name + '"]');
      var shortcodeAttribute = $element.data('shortcode-attribute');
      if (shortcodeAttribute === 'content') {
        content = value;
      } else if (value) {
        name = name.replace('[]', '');
        attributes[name] = value;
      }
    });
    var newShortcode = {
      name: this.selectedShortcode.key,
      attributes: attributes,
      content: content || '',
      isSelfClosing: !content
    };
    VisualBuilderState.addShortcode(newShortcode);
    if (typeof PreviewIframe !== 'undefined') {
      PreviewIframe.reload();
    }
    if (this.formModalInstance) {
      this.formModalInstance.hide();
    } else {
      this.$formModal.modal('hide');
    }
  },
  filterShortcodes: function filterShortcodes(searchTerm) {
    var term = searchTerm.toLowerCase();
    var $items = this.$listModal.find('.shortcode-item-wrapper');
    var visibleCount = 0;
    $items.each(function () {
      var $item = $(this);
      var name = $item.data('name').toLowerCase();
      var description = ($item.data('description') || '').toLowerCase();
      if (name.includes(term) || description.includes(term)) {
        $item.closest('.col-xl-3').show();
        visibleCount++;
      } else {
        $item.closest('.col-xl-3').hide();
      }
    });
    if (visibleCount === 0) {
      this.$listModal.find('.shortcode-empty').show();
      this.$listModal.find('.shortcode-list').hide();
    } else {
      this.$listModal.find('.shortcode-empty').hide();
      this.$listModal.find('.shortcode-list').show();
    }
  }
};
$.fn.serializeObject = function () {
  var o = {};
  var a = this.serializeArray();
  $.each(a, function () {
    if (o[this.name]) {
      if (!o[this.name].push) {
        o[this.name] = [o[this.name]];
      }
      o[this.name].push(this.value || '');
    } else {
      o[this.name] = this.value || '';
    }
  });
  return o;
};
window.AddShortcodeModal = AddShortcodeModal;

/***/ },

/***/ "./platform/packages/page/resources/js/visual-builder/app.js"
/*!*******************************************************************!*\
  !*** ./platform/packages/page/resources/js/visual-builder/app.js ***!
  \*******************************************************************/
() {

;
(function ($) {
  'use strict';

  var VisualBuilderApp = {
    config: {},
    modules: {},
    draftCheckPerformed: false,
    init: function init() {
      this.config = window.visualBuilderData || {};
      VisualBuilderState.init(this.config.shortcodes);
      this.initHeader();
      this.initUndoRedo();
      this.initSidebar();
      this.initPreview();
      this.initAutoSave();
      this.initUnsavedWarning();
      if (typeof ContextMenu !== 'undefined') {
        ContextMenu.init();
      }
    },
    initHeader: function initHeader() {
      var self = this;
      $('#vb-save-btn').on('click', function () {
        self.save();
      });
      $('#vb-close-btn').on('click', function (e) {
        if (VisualBuilderState.hasChanges) {
          var confirmed = confirm(self.config.translations.unsavedChanges);
          if (confirmed) {
            VisualBuilderState.clearChanges();
          } else {
            e.preventDefault();
            return false;
          }
        }
      });
      $('#vb-device-modes input[type="radio"]').on('change', function () {
        if (this.checked) {
          var device = $(this).data('device');
          VisualBuilderState.setDeviceMode(device);
        }
      });
      VisualBuilderState.on('has-changes', function (hasChanges) {
        if (hasChanges) {
          $('#vb-unsaved-indicator').show();
        } else {
          $('#vb-unsaved-indicator').hide();
        }
      });
      VisualBuilderState.on('saving-changed', function (isSaving) {
        var $btn = $('#vb-save-btn');
        var saveIcon = '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icon-tabler-device-floppy"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M6 4h10l4 4v10a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2" /><path d="M12 14m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" /><path d="M14 4l0 4l-6 0l0 -4" /></svg>';
        if (isSaving) {
          $btn.prop('disabled', true);
          $btn.html('<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icon-tabler-loader animate-spin"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 6l0 -3" /><path d="M16.25 7.75l2.15 -2.15" /><path d="M18 12l3 0" /><path d="M16.25 16.25l2.15 2.15" /><path d="M12 18l0 3" /><path d="M7.75 16.25l-2.15 2.15" /><path d="M6 12l-3 0" /><path d="M7.75 7.75l-2.15 -2.15" /></svg> <span class="d-none d-sm-inline">' + self.config.translations.saving + '</span>');
        } else {
          $btn.prop('disabled', false);
          $btn.html(saveIcon + ' <span class="d-none d-sm-inline">' + self.config.translations.saved + '</span>');
          setTimeout(function () {
            if (!VisualBuilderState.isSaving) {
              $btn.html(saveIcon + ' <span class="d-none d-sm-inline">' + (self.config.translations.save || 'Save') + '</span>');
            }
          }, 2000);
        }
      });
    },
    initUndoRedo: function initUndoRedo() {
      $('#vb-undo-btn').on('click', function () {
        VisualBuilderState.undo();
      });
      $('#vb-redo-btn').on('click', function () {
        VisualBuilderState.redo();
      });
      VisualBuilderState.on('history-changed', function (data) {
        $('#vb-undo-btn').prop('disabled', !data.canUndo);
        $('#vb-redo-btn').prop('disabled', !data.canRedo);
      });
      VisualBuilderState.on('state-restored', function () {
        if (typeof ShortcodeList !== 'undefined') {
          ShortcodeList.render();
        }
        if (typeof PreviewIframe !== 'undefined') {
          PreviewIframe.reload();
        }
        VisualBuilderState.clearActive();
        $('#vb-edit-panel').addClass('d-none').hide();
      });
      $(document).on('keydown', function (e) {
        var isCmdOrCtrl = e.metaKey || e.ctrlKey;
        if (isCmdOrCtrl) {
          if (e.key === 'z') {
            e.preventDefault();
            if (e.shiftKey) {
              VisualBuilderState.redo();
            } else {
              VisualBuilderState.undo();
            }
          } else if (e.key === 'y') {
            e.preventDefault();
            VisualBuilderState.redo();
          }
        }
      });
    },
    initSidebar: function initSidebar() {
      if (typeof ShortcodeList !== 'undefined') {
        ShortcodeList.init();
      }
      if (typeof ShortcodeEditPanel !== 'undefined') {
        ShortcodeEditPanel.init();
      }
      if (typeof AddShortcodeModal !== 'undefined') {
        AddShortcodeModal.init();
      }
      $('#vb-back-btn, #vb-close-panel-btn').on('click', function () {
        $('#vb-edit-panel').addClass('d-none').hide();
        VisualBuilderState.clearActive();
      });
      $('#vb-add-shortcode-btn').on('click', function () {
        if (typeof AddShortcodeModal !== 'undefined') {
          AddShortcodeModal.show();
        }
      });
      VisualBuilderState.on('active-changed', function (id) {
        if (id) {
          $('#vb-edit-panel').removeClass('d-none').show();
          if (typeof ShortcodeEditPanel !== 'undefined') {
            ShortcodeEditPanel.render(id);
          }
        } else {
          $('#vb-edit-panel').addClass('d-none').hide();
        }
      });
    },
    initPreview: function initPreview() {
      if (typeof PreviewIframe !== 'undefined') {
        PreviewIframe.init();
        PreviewIframe.reload();
      }
      $('#vb-reload-preview-btn').on('click', function () {
        if (typeof PreviewIframe !== 'undefined') {
          PreviewIframe.reload();
        }
      });
      VisualBuilderState.on('device-mode-changed', function (mode) {
        if (typeof PreviewIframe !== 'undefined') {
          PreviewIframe.setDeviceMode(mode);
        }
      });
    },
    save: function save() {
      var self = this;
      VisualBuilderState.setSaving(true);
      var content = '';
      if (typeof ShortcodeSerializer !== 'undefined') {
        content = ShortcodeSerializer.serialize(VisualBuilderState.getAllShortcodes());
      }
      $.ajax({
        url: this.config.saveUrl,
        method: 'POST',
        data: {
          _token: this.config.csrfToken,
          content: content
        },
        success: function success(response) {
          VisualBuilderState.setSaving(false);
          VisualBuilderState.clearChanges();
          localStorage.removeItem('vb_draft_' + self.config.pageId);
          if (typeof Botble !== 'undefined' && Botble.showSuccess) {
            Botble.showSuccess(self.config.translations.saved);
          } else {
            alert(self.config.translations.saved);
          }
        },
        error: function error(xhr) {
          VisualBuilderState.setSaving(false);
          var errorMsg = self.config.translations.error;
          if (xhr.responseJSON && xhr.responseJSON.message) {
            errorMsg = xhr.responseJSON.message;
          }
          if (typeof Botble !== 'undefined' && Botble.showError) {
            Botble.showError(errorMsg);
          } else {
            alert(errorMsg);
          }
        }
      });
    },
    initAutoSave: function initAutoSave() {
      var self = this;
      var autoSaveInterval = null;
      VisualBuilderState.on('has-changes', function (hasChanges) {
        if (hasChanges && !autoSaveInterval) {
          autoSaveInterval = setInterval(function () {
            self.autoSave();
          }, 30000);
        } else if (!hasChanges && autoSaveInterval) {
          clearInterval(autoSaveInterval);
          autoSaveInterval = null;
        }
      });
      this.checkDraft();
    },
    autoSave: function autoSave() {
      var draft = {
        timestamp: Date.now(),
        shortcodes: VisualBuilderState.getAllShortcodes()
      };
      try {
        localStorage.setItem('vb_draft_' + this.config.pageId, JSON.stringify(draft));
      } catch (e) {}
    },
    checkDraft: function checkDraft() {
      if (this.draftCheckPerformed) {
        return;
      }
      this.draftCheckPerformed = true;
      var self = this;
      var draftKey = 'vb_draft_' + this.config.pageId;
      var draftStr = localStorage.getItem(draftKey);
      if (draftStr) {
        try {
          var draft = JSON.parse(draftStr);
          var draftDate = new Date(draft.timestamp);
          if (confirm('Restore unsaved changes from ' + draftDate.toLocaleString() + '?')) {
            VisualBuilderState.init(draft.shortcodes);
            VisualBuilderState.markChanged();
            if (typeof ShortcodeList !== 'undefined') {
              ShortcodeList.render();
            }
            if (typeof PreviewIframe !== 'undefined') {
              PreviewIframe.reload();
            }
          } else {
            localStorage.removeItem(draftKey);
          }
        } catch (e) {
          localStorage.removeItem(draftKey);
        }
      }
    },
    initUnsavedWarning: function initUnsavedWarning() {
      window.addEventListener('beforeunload', function (e) {
        if (VisualBuilderState.hasChanges) {
          e.preventDefault();
          e.returnValue = '';
          return '';
        }
      });
    }
  };
  window.VisualBuilderApp = VisualBuilderApp;
})(jQuery);

/***/ },

/***/ "./platform/packages/page/resources/js/visual-builder/context-menu.js"
/*!****************************************************************************!*\
  !*** ./platform/packages/page/resources/js/visual-builder/context-menu.js ***!
  \****************************************************************************/
() {

function _typeof(o) { "@babel/helpers - typeof"; return _typeof = "function" == typeof Symbol && "symbol" == typeof Symbol.iterator ? function (o) { return typeof o; } : function (o) { return o && "function" == typeof Symbol && o.constructor === Symbol && o !== Symbol.prototype ? "symbol" : typeof o; }, _typeof(o); }
function _toConsumableArray(r) { return _arrayWithoutHoles(r) || _iterableToArray(r) || _unsupportedIterableToArray(r) || _nonIterableSpread(); }
function _nonIterableSpread() { throw new TypeError("Invalid attempt to spread non-iterable instance.\nIn order to be iterable, non-array objects must have a [Symbol.iterator]() method."); }
function _unsupportedIterableToArray(r, a) { if (r) { if ("string" == typeof r) return _arrayLikeToArray(r, a); var t = {}.toString.call(r).slice(8, -1); return "Object" === t && r.constructor && (t = r.constructor.name), "Map" === t || "Set" === t ? Array.from(r) : "Arguments" === t || /^(?:Ui|I)nt(?:8|16|32)(?:Clamped)?Array$/.test(t) ? _arrayLikeToArray(r, a) : void 0; } }
function _iterableToArray(r) { if ("undefined" != typeof Symbol && null != r[Symbol.iterator] || null != r["@@iterator"]) return Array.from(r); }
function _arrayWithoutHoles(r) { if (Array.isArray(r)) return _arrayLikeToArray(r); }
function _arrayLikeToArray(r, a) { (null == a || a > r.length) && (a = r.length); for (var e = 0, n = Array(a); e < a; e++) n[e] = r[e]; return n; }
function ownKeys(e, r) { var t = Object.keys(e); if (Object.getOwnPropertySymbols) { var o = Object.getOwnPropertySymbols(e); r && (o = o.filter(function (r) { return Object.getOwnPropertyDescriptor(e, r).enumerable; })), t.push.apply(t, o); } return t; }
function _objectSpread(e) { for (var r = 1; r < arguments.length; r++) { var t = null != arguments[r] ? arguments[r] : {}; r % 2 ? ownKeys(Object(t), !0).forEach(function (r) { _defineProperty(e, r, t[r]); }) : Object.getOwnPropertyDescriptors ? Object.defineProperties(e, Object.getOwnPropertyDescriptors(t)) : ownKeys(Object(t)).forEach(function (r) { Object.defineProperty(e, r, Object.getOwnPropertyDescriptor(t, r)); }); } return e; }
function _defineProperty(e, r, t) { return (r = _toPropertyKey(r)) in e ? Object.defineProperty(e, r, { value: t, enumerable: !0, configurable: !0, writable: !0 }) : e[r] = t, e; }
function _classCallCheck(a, n) { if (!(a instanceof n)) throw new TypeError("Cannot call a class as a function"); }
function _defineProperties(e, r) { for (var t = 0; t < r.length; t++) { var o = r[t]; o.enumerable = o.enumerable || !1, o.configurable = !0, "value" in o && (o.writable = !0), Object.defineProperty(e, _toPropertyKey(o.key), o); } }
function _createClass(e, r, t) { return r && _defineProperties(e.prototype, r), t && _defineProperties(e, t), Object.defineProperty(e, "prototype", { writable: !1 }), e; }
function _toPropertyKey(t) { var i = _toPrimitive(t, "string"); return "symbol" == _typeof(i) ? i : i + ""; }
function _toPrimitive(t, r) { if ("object" != _typeof(t) || !t) return t; var e = t[Symbol.toPrimitive]; if (void 0 !== e) { var i = e.call(t, r || "default"); if ("object" != _typeof(i)) return i; throw new TypeError("@@toPrimitive must return a primitive value."); } return ("string" === r ? String : Number)(t); }
var ContextMenu = /*#__PURE__*/function () {
  function ContextMenu() {
    _classCallCheck(this, ContextMenu);
    this.$menu = null;
    this.iframe = null;
    this.targetId = null;
  }
  return _createClass(ContextMenu, [{
    key: "init",
    value: function init() {
      var _this = this;
      this.createMenu();
      this.iframe = document.getElementById('vb-preview-iframe');
      if (this.iframe) {
        this.iframe.addEventListener('load', function () {
          _this.attachListener();
        });
        if (this.iframe.contentDocument && this.iframe.contentDocument.readyState === 'complete') {
          this.attachListener();
        }
      }
      $(document).on('click', function () {
        return _this.hide();
      });
      this.$menu.on('click', '.dropdown-item', function (e) {
        e.preventDefault();
        var action = $(e.currentTarget).data('action');
        _this.handleAction(action);
        _this.hide();
      });
    }
  }, {
    key: "createMenu",
    value: function createMenu() {
      var menuHtml = "\n            <div id=\"vb-context-menu\" class=\"dropdown-menu dropdown-menu-end position-fixed\" style=\"z-index: 9999; display: none;\">\n                <a class=\"dropdown-item\" href=\"#\" data-action=\"edit\">\n                    <svg xmlns=\"http://www.w3.org/2000/svg\" class=\"icon icon-tabler icon-tabler-pencil me-2\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" stroke-width=\"2\" stroke=\"currentColor\" fill=\"none\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path stroke=\"none\" d=\"M0 0h24v24H0z\" fill=\"none\"/><path d=\"M4 20h4l10.5 -10.5a1.5 1.5 0 0 0 -4 -4l-10.5 10.5v4\" /><line x1=\"13.5\" y1=\"6.5\" x2=\"17.5\" y2=\"10.5\" /></svg>\n                    Edit\n                </a>\n                <a class=\"dropdown-item\" href=\"#\" data-action=\"duplicate\">\n                    <svg xmlns=\"http://www.w3.org/2000/svg\" class=\"icon icon-tabler icon-tabler-copy me-2\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" stroke-width=\"2\" stroke=\"currentColor\" fill=\"none\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path stroke=\"none\" d=\"M0 0h24v24H0z\" fill=\"none\"/><rect x=\"8\" y=\"8\" width=\"12\" height=\"12\" rx=\"2\" /><path d=\"M16 8v-2a2 2 0 0 0 -2 -2h-8a2 2 0 0 0 -2 2v8a2 2 0 0 0 2 2h2\" /></svg>\n                    Duplicate\n                </a>\n                <div class=\"dropdown-divider\"></div>\n                <a class=\"dropdown-item\" href=\"#\" data-action=\"copy-style\">\n                    <svg xmlns=\"http://www.w3.org/2000/svg\" class=\"icon icon-tabler icon-tabler-brush me-2\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" stroke-width=\"2\" stroke=\"currentColor\" fill=\"none\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path stroke=\"none\" d=\"M0 0h24v24H0z\" fill=\"none\"/><path d=\"M3 21v-4a4 4 0 1 1 4 4h-4\" /><path d=\"M21 3a16 16 0 0 0 -12.8 10.2\" /><path d=\"M21 3a16 16 0 0 1 -10.2 12.8\" /><path d=\"M10.6 9a9 9 0 0 1 4.4 4.4\" /></svg>\n                    Copy Style\n                </a>\n                <a class=\"dropdown-item\" href=\"#\" data-action=\"paste-style\" id=\"vb-ctx-paste-style\" style=\"display:none\">\n                    <svg xmlns=\"http://www.w3.org/2000/svg\" class=\"icon icon-tabler icon-tabler-bucket me-2\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" stroke-width=\"2\" stroke=\"currentColor\" fill=\"none\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path stroke=\"none\" d=\"M0 0h24v24H0z\" fill=\"none\"/><path d=\"M19 11v-2a2 2 0 0 0 -2 -2h-8a2 2 0 0 0 -2 2v8a2 2 0 0 0 2 2h2\" /><path d=\"M13 13l9 -9\" /><path d=\"M13 13l-9 9\" /><path d=\"M13 13l9 9\" /><path d=\"M13 13l-9 -9\" /></svg>\n                    Paste Style\n                </a>\n                <div class=\"dropdown-divider\"></div>\n                <a class=\"dropdown-item\" href=\"#\" data-action=\"move-up\">\n                    <svg xmlns=\"http://www.w3.org/2000/svg\" class=\"icon icon-tabler icon-tabler-arrow-up me-2\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" stroke-width=\"2\" stroke=\"currentColor\" fill=\"none\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path stroke=\"none\" d=\"M0 0h24v24H0z\" fill=\"none\"/><line x1=\"12\" y1=\"5\" x2=\"12\" y2=\"19\" /><line x1=\"18\" y1=\"11\" x2=\"12\" y2=\"5\" /><line x1=\"6\" y1=\"11\" x2=\"12\" y2=\"5\" /></svg>\n                    Move Up\n                </a>\n                <a class=\"dropdown-item\" href=\"#\" data-action=\"move-down\">\n                    <svg xmlns=\"http://www.w3.org/2000/svg\" class=\"icon icon-tabler icon-tabler-arrow-down me-2\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" stroke-width=\"2\" stroke=\"currentColor\" fill=\"none\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path stroke=\"none\" d=\"M0 0h24v24H0z\" fill=\"none\"/><line x1=\"12\" y1=\"5\" x2=\"12\" y2=\"19\" /><line x1=\"18\" y1=\"13\" x2=\"12\" y2=\"19\" /><line x1=\"6\" y1=\"13\" x2=\"12\" y2=\"19\" /></svg>\n                    Move Down\n                </a>\n                <div class=\"dropdown-divider\"></div>\n                <a class=\"dropdown-item text-danger\" href=\"#\" data-action=\"delete\">\n                    <svg xmlns=\"http://www.w3.org/2000/svg\" class=\"icon icon-tabler icon-tabler-trash me-2\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" stroke-width=\"2\" stroke=\"currentColor\" fill=\"none\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path stroke=\"none\" d=\"M0 0h24v24H0z\" fill=\"none\"/><line x1=\"4\" y1=\"7\" x2=\"20\" y2=\"7\" /><line x1=\"10\" y1=\"11\" x2=\"10\" y2=\"17\" /><line x1=\"14\" y1=\"11\" x2=\"14\" y2=\"17\" /><path d=\"M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12\" /><path d=\"M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3\" /></svg>\n                    Delete\n                </a>\n            </div>\n        ";
      $('body').append(menuHtml);
      this.$menu = $('#vb-context-menu');
    }
  }, {
    key: "attachListener",
    value: function attachListener() {
      var _this2 = this;
      var doc = this.iframe.contentDocument;
      if (!doc) return;
      doc.body.addEventListener('contextmenu', function (e) {
        var target = e.target.closest('[data-shortcode-id]');
        if (target) {
          e.preventDefault();
          _this2.targetId = target.getAttribute('data-shortcode-id');
          var $pasteBtn = _this2.$menu.find('#vb-ctx-paste-style');
          if (window.vbClipboard && window.vbClipboard.type === 'style') {
            var current = VisualBuilderState.getShortcode(_this2.targetId);
            if (current && current.name === window.vbClipboard.shortcodeName) {
              $pasteBtn.show();
            } else {
              $pasteBtn.hide();
            }
          } else {
            $pasteBtn.hide();
          }
          var rect = _this2.iframe.getBoundingClientRect();
          var x = rect.left + e.clientX;
          var y = rect.top + e.clientY;
          _this2.show(x, y);
        } else {
          _this2.hide();
        }
      });
      doc.body.addEventListener('click', function (e) {
        _this2.hide();
      });
    }
  }, {
    key: "show",
    value: function show(x, y) {
      this.$menu.css({
        top: y + 'px',
        left: x + 'px',
        display: 'block'
      });
      var menuWidth = this.$menu.outerWidth();
      var menuHeight = this.$menu.outerHeight();
      var viewportWidth = $(window).width();
      var viewportHeight = $(window).height();
      var finalX = x;
      if (x + menuWidth > viewportWidth) {
        finalX = viewportWidth - menuWidth - 10;
      }
      var finalY = y;
      if (y + menuHeight > viewportHeight) {
        finalY = viewportHeight - menuHeight - 10;
      }
      this.$menu.css({
        top: finalY + 'px',
        left: finalX + 'px'
      });
    }
  }, {
    key: "hide",
    value: function hide() {
      this.$menu.hide();
    }
  }, {
    key: "handleAction",
    value: function handleAction(action) {
      var id = this.targetId;
      if (!id) return;
      var shortcodes = VisualBuilderState.getAllShortcodes();
      var index = shortcodes.findIndex(function (s) {
        return s.id === id;
      });
      if (index === -1) return;
      switch (action) {
        case 'edit':
          VisualBuilderState.setActive(id);
          if (typeof ShortcodeEditPanel !== 'undefined') {}
          break;
        case 'duplicate':
          var clone = JSON.parse(JSON.stringify(shortcodes[index]));
          clone.id = VisualBuilderState.generateId();
          VisualBuilderState.addShortcode(clone, index + 1);
          break;
        case 'copy-style':
          window.vbClipboard = {
            type: 'style',
            shortcodeName: shortcodes[index].name,
            attributes: JSON.parse(JSON.stringify(shortcodes[index].attributes || {}))
          };
          if (typeof Botble !== 'undefined' && Botble.showSuccess) {
            Botble.showSuccess('Style copied!');
          }
          break;
        case 'paste-style':
          if (window.vbClipboard && window.vbClipboard.type === 'style') {
            var newAttributes = _objectSpread(_objectSpread({}, shortcodes[index].attributes), window.vbClipboard.attributes);
            VisualBuilderState.updateShortcode(id, {
              attributes: newAttributes
            });
            if (typeof PreviewIframe !== 'undefined') {
              PreviewIframe.updateShortcode(id, {
                attributes: newAttributes
              });
            }
            if (typeof Botble !== 'undefined' && Botble.showSuccess) {
              Botble.showSuccess('Style pasted!');
            }
          }
          break;
        case 'delete':
          if (confirm(window.visualBuilderData.translations.confirmDelete)) {
            VisualBuilderState.deleteShortcode(id);
          }
          break;
        case 'move-up':
          if (index > 0) {
            var newOrder = _toConsumableArray(shortcodes);
            var temp = newOrder[index];
            newOrder[index] = newOrder[index - 1];
            newOrder[index - 1] = temp;
            VisualBuilderState.reorderShortcodes(newOrder);
          }
          break;
        case 'move-down':
          if (index < shortcodes.length - 1) {
            var _newOrder = _toConsumableArray(shortcodes);
            var _temp = _newOrder[index];
            _newOrder[index] = _newOrder[index + 1];
            _newOrder[index + 1] = _temp;
            VisualBuilderState.reorderShortcodes(_newOrder);
          }
          break;
      }
      if (['duplicate', 'delete', 'move-up', 'move-down'].includes(action)) {
        if (typeof PreviewIframe !== 'undefined') {
          setTimeout(function () {
            return PreviewIframe.reload();
          }, 50);
        }
        if (typeof ShortcodeList !== 'undefined') {
          ShortcodeList.render();
        }
      }
    }
  }]);
}();
window.ContextMenu = new ContextMenu();

/***/ },

/***/ "./platform/packages/page/resources/js/visual-builder/edit-panel.js"
/*!**************************************************************************!*\
  !*** ./platform/packages/page/resources/js/visual-builder/edit-panel.js ***!
  \**************************************************************************/
() {

function _typeof(o) { "@babel/helpers - typeof"; return _typeof = "function" == typeof Symbol && "symbol" == typeof Symbol.iterator ? function (o) { return typeof o; } : function (o) { return o && "function" == typeof Symbol && o.constructor === Symbol && o !== Symbol.prototype ? "symbol" : typeof o; }, _typeof(o); }
function _slicedToArray(r, e) { return _arrayWithHoles(r) || _iterableToArrayLimit(r, e) || _unsupportedIterableToArray(r, e) || _nonIterableRest(); }
function _nonIterableRest() { throw new TypeError("Invalid attempt to destructure non-iterable instance.\nIn order to be iterable, non-array objects must have a [Symbol.iterator]() method."); }
function _unsupportedIterableToArray(r, a) { if (r) { if ("string" == typeof r) return _arrayLikeToArray(r, a); var t = {}.toString.call(r).slice(8, -1); return "Object" === t && r.constructor && (t = r.constructor.name), "Map" === t || "Set" === t ? Array.from(r) : "Arguments" === t || /^(?:Ui|I)nt(?:8|16|32)(?:Clamped)?Array$/.test(t) ? _arrayLikeToArray(r, a) : void 0; } }
function _arrayLikeToArray(r, a) { (null == a || a > r.length) && (a = r.length); for (var e = 0, n = Array(a); e < a; e++) n[e] = r[e]; return n; }
function _iterableToArrayLimit(r, l) { var t = null == r ? null : "undefined" != typeof Symbol && r[Symbol.iterator] || r["@@iterator"]; if (null != t) { var e, n, i, u, a = [], f = !0, o = !1; try { if (i = (t = t.call(r)).next, 0 === l) { if (Object(t) !== t) return; f = !1; } else for (; !(f = (e = i.call(t)).done) && (a.push(e.value), a.length !== l); f = !0); } catch (r) { o = !0, n = r; } finally { try { if (!f && null != t["return"] && (u = t["return"](), Object(u) !== u)) return; } finally { if (o) throw n; } } return a; } }
function _arrayWithHoles(r) { if (Array.isArray(r)) return r; }
function ownKeys(e, r) { var t = Object.keys(e); if (Object.getOwnPropertySymbols) { var o = Object.getOwnPropertySymbols(e); r && (o = o.filter(function (r) { return Object.getOwnPropertyDescriptor(e, r).enumerable; })), t.push.apply(t, o); } return t; }
function _objectSpread(e) { for (var r = 1; r < arguments.length; r++) { var t = null != arguments[r] ? arguments[r] : {}; r % 2 ? ownKeys(Object(t), !0).forEach(function (r) { _defineProperty(e, r, t[r]); }) : Object.getOwnPropertyDescriptors ? Object.defineProperties(e, Object.getOwnPropertyDescriptors(t)) : ownKeys(Object(t)).forEach(function (r) { Object.defineProperty(e, r, Object.getOwnPropertyDescriptor(t, r)); }); } return e; }
function _defineProperty(e, r, t) { return (r = _toPropertyKey(r)) in e ? Object.defineProperty(e, r, { value: t, enumerable: !0, configurable: !0, writable: !0 }) : e[r] = t, e; }
function _toPropertyKey(t) { var i = _toPrimitive(t, "string"); return "symbol" == _typeof(i) ? i : i + ""; }
function _toPrimitive(t, r) { if ("object" != _typeof(t) || !t) return t; var e = t[Symbol.toPrimitive]; if (void 0 !== e) { var i = e.call(t, r || "default"); if ("object" != _typeof(i)) return i; throw new TypeError("@@toPrimitive must return a primitive value."); } return ("string" === r ? String : Number)(t); }
var ShortcodeEditPanel = {
  $container: null,
  $content: null,
  $title: null,
  currentShortcode: null,
  updateTimeout: null,
  currentRequest: null,
  init: function init() {
    this.$container = $('#vb-edit-panel');
    this.$content = $('#vb-panel-content');
    this.$title = $('#vb-panel-title');
  },
  render: function render(shortcodeId) {
    var shortcode = VisualBuilderState.getShortcode(shortcodeId);
    if (!shortcode) {
      this.$content.html('<p class="text-danger">Shortcode not found. ID mismatch between preview and state.</p>');
      return;
    }
    this.currentShortcode = shortcode;
    this.$title.text("Edit: ".concat(shortcode.name));
    this.loadShortcodeForm(shortcode);
  },
  loadShortcodeForm: function loadShortcodeForm(shortcode) {
    var _this = this;
    if (this.currentRequest) {
      this.currentRequest.abort();
      this.currentRequest = null;
    }
    if (!this.$content || this.$content.length === 0) {
      this.$content = $('#vb-panel-content');
    }
    if (this.$content.length === 0) {
      return;
    }
    var config = window.visualBuilderData || {};
    var available = config.availableShortcodes || [];
    var schema = available.find(function (sc) {
      return sc.key === shortcode.name;
    });
    if (!schema || !schema.url) {
      this.$content.html('<p class="text-danger">Shortcode configuration not found.</p>');
      return;
    }
    var url = schema.url;
    if (typeof Botble !== 'undefined' && Botble.showLoading) {
      Botble.showLoading(this.$content);
    }
    var formData = {};
    if (shortcode.attributes) {
      Object.assign(formData, shortcode.attributes);
    }
    if (shortcode.content) {
      formData.content = shortcode.content;
    }
    this.currentRequest = $.ajax({
      url: url,
      method: 'POST',
      dataType: 'json',
      data: _objectSpread({
        _token: config.csrfToken
      }, formData),
      timeout: 30000,
      success: function success(response) {
        _this.currentRequest = null;
        if (typeof Botble !== 'undefined') {
          Botble.hideLoading(_this.$content);
        }
        if (!_this.$content || _this.$content.length === 0) {
          _this.$content = $('#vb-panel-content');
        }
        if (response && response.data) {
          _this.$content.html('<form id="vb-edit-form">' + response.data + '</form>');
          var $container = _this.$content;
          setTimeout(function () {
            if (typeof Botble !== 'undefined') {
              Botble.initResources();
              Botble.initMediaIntegrate();
              Botble.initFieldCollapse();
              if (typeof Botble.initCoreIcon === 'function') {
                Botble.initCoreIcon();
              }
              if (typeof Botble.initColorPicker === 'function') {
                Botble.initColorPicker();
              }
            }
            document.dispatchEvent(new CustomEvent('visual-builder-form-loaded', {
              detail: {
                container: $container
              }
            }));
          }, 100);
          _this.attachEvents();
        } else {
          _this.$content.html('<p class="text-danger">Invalid response format.</p>');
        }
      },
      error: function error(xhr, status, _error) {
        _this.currentRequest = null;
        if (status === 'abort') {
          return;
        }
        if (typeof Botble !== 'undefined') {
          Botble.hideLoading(_this.$content);
        }
        if (!_this.$content || _this.$content.length === 0) {
          _this.$content = $('#vb-panel-content');
        }
        var errorMessage = 'Failed to load shortcode form.';
        if (xhr.responseJSON && xhr.responseJSON.message) {
          errorMessage = xhr.responseJSON.message;
        } else if (xhr.responseText) {
          errorMessage += ' ' + xhr.status + ': ' + _error;
        } else if (status === 'timeout') {
          errorMessage = 'Request timeout. Please try again.';
        }
        _this.$content.html('<p class="text-danger">' + errorMessage + '</p>');
      }
    });
  },
  attachEvents: function attachEvents() {
    var self = this;
    this.$content.off('input change').on('input change', 'input, textarea, select', function () {
      clearTimeout(self.updateTimeout);
      self.updateTimeout = setTimeout(function () {
        self.handleFieldChange();
      }, 300);
    });
  },
  handleFieldChange: function handleFieldChange() {
    if (!this.currentShortcode) return;
    var formData = this.getFormData();
    VisualBuilderState.updateShortcode(this.currentShortcode.id, {
      attributes: formData.attributes,
      content: formData.content
    });
    if (typeof PreviewIframe !== 'undefined') {
      PreviewIframe.updateShortcode(this.currentShortcode.id, formData);
    }
  },
  getFormData: function getFormData() {
    var $form = $('#vb-edit-form');
    var attributes = {};
    var content = '';
    var multiCheckboxValues = {};
    $form.find('input[type="checkbox"]').each(function () {
      var $field = $(this);
      var name = $field.attr('name');
      if (!name) return;
      var cleanName = name.replace('[]', '');
      var sameNameCheckboxes = $form.find("input[type=\"checkbox\"][name=\"".concat(name, "\"]"));
      if (sameNameCheckboxes.length > 1) {
        if (!multiCheckboxValues[cleanName]) {
          multiCheckboxValues[cleanName] = [];
        }
        if ($field.is(':checked')) {
          multiCheckboxValues[cleanName].push($field.val());
        }
      }
    });
    for (var _i = 0, _Object$entries = Object.entries(multiCheckboxValues); _i < _Object$entries.length; _i++) {
      var _Object$entries$_i = _slicedToArray(_Object$entries[_i], 2),
        key = _Object$entries$_i[0],
        values = _Object$entries$_i[1];
      attributes[key] = values.join(',');
    }
    var processedRadioNames = {};
    $form.find('input, textarea, select').each(function () {
      var $field = $(this);
      var name = $field.attr('name');
      var shortcodeAttribute = $field.data('shortcode-attribute');
      if (shortcodeAttribute === 'content') {
        content = $field.val();
      } else if (name) {
        var cleanName = name.replace('[]', '');
        if (multiCheckboxValues.hasOwnProperty(cleanName)) {
          return;
        }
        var value;
        if ($field.attr('type') === 'checkbox') {
          value = $field.is(':checked') ? 'yes' : 'no';
        } else if ($field.attr('type') === 'radio') {
          if (processedRadioNames[cleanName]) {
            return;
          }
          processedRadioNames[cleanName] = true;
          var $checkedRadio = $form.find("input[type=\"radio\"][name=\"".concat(name, "\"]:checked"));
          value = $checkedRadio.length ? $checkedRadio.val() : null;
        } else {
          value = $field.val();
        }
        if (Array.isArray(value)) {
          value = value.join(',');
        }
        if (value !== undefined && value !== null) {
          attributes[cleanName] = value;
        }
      }
    });
    return {
      attributes: attributes,
      content: content
    };
  }
};
window.ShortcodeEditPanel = ShortcodeEditPanel;

/***/ },

/***/ "./platform/packages/page/resources/js/visual-builder/history-manager.js"
/*!*******************************************************************************!*\
  !*** ./platform/packages/page/resources/js/visual-builder/history-manager.js ***!
  \*******************************************************************************/
() {

function _typeof(o) { "@babel/helpers - typeof"; return _typeof = "function" == typeof Symbol && "symbol" == typeof Symbol.iterator ? function (o) { return typeof o; } : function (o) { return o && "function" == typeof Symbol && o.constructor === Symbol && o !== Symbol.prototype ? "symbol" : typeof o; }, _typeof(o); }
function _classCallCheck(a, n) { if (!(a instanceof n)) throw new TypeError("Cannot call a class as a function"); }
function _defineProperties(e, r) { for (var t = 0; t < r.length; t++) { var o = r[t]; o.enumerable = o.enumerable || !1, o.configurable = !0, "value" in o && (o.writable = !0), Object.defineProperty(e, _toPropertyKey(o.key), o); } }
function _createClass(e, r, t) { return r && _defineProperties(e.prototype, r), t && _defineProperties(e, t), Object.defineProperty(e, "prototype", { writable: !1 }), e; }
function _toPropertyKey(t) { var i = _toPrimitive(t, "string"); return "symbol" == _typeof(i) ? i : i + ""; }
function _toPrimitive(t, r) { if ("object" != _typeof(t) || !t) return t; var e = t[Symbol.toPrimitive]; if (void 0 !== e) { var i = e.call(t, r || "default"); if ("object" != _typeof(i)) return i; throw new TypeError("@@toPrimitive must return a primitive value."); } return ("string" === r ? String : Number)(t); }
var HistoryManager = /*#__PURE__*/function () {
  function HistoryManager(state) {
    var maxLength = arguments.length > 1 && arguments[1] !== undefined ? arguments[1] : 20;
    _classCallCheck(this, HistoryManager);
    this.state = state;
    this.stack = [];
    this.pointer = -1;
    this.maxLength = maxLength;
    this.isLocked = false;
  }
  return _createClass(HistoryManager, [{
    key: "init",
    value: function init(initialData) {
      this.stack = [JSON.parse(JSON.stringify(initialData))];
      this.pointer = 0;
    }
  }, {
    key: "push",
    value: function push(data) {
      if (this.isLocked) return;
      if (this.pointer < this.stack.length - 1) {
        this.stack = this.stack.slice(0, this.pointer + 1);
      }
      this.stack.push(JSON.parse(JSON.stringify(data)));
      if (this.stack.length > this.maxLength) {
        this.stack.shift();
      } else {
        this.pointer++;
      }
      this.state.emit('history-changed', {
        canUndo: this.canUndo(),
        canRedo: this.canRedo()
      });
    }
  }, {
    key: "undo",
    value: function undo() {
      if (!this.canUndo()) return null;
      this.isLocked = true;
      this.pointer--;
      var data = JSON.parse(JSON.stringify(this.stack[this.pointer]));
      this.isLocked = false;
      this.state.emit('history-changed', {
        canUndo: this.canUndo(),
        canRedo: this.canRedo()
      });
      return data;
    }
  }, {
    key: "redo",
    value: function redo() {
      if (!this.canRedo()) return null;
      this.isLocked = true;
      this.pointer++;
      var data = JSON.parse(JSON.stringify(this.stack[this.pointer]));
      this.isLocked = false;
      this.state.emit('history-changed', {
        canUndo: this.canUndo(),
        canRedo: this.canRedo()
      });
      return data;
    }
  }, {
    key: "canUndo",
    value: function canUndo() {
      return this.pointer > 0;
    }
  }, {
    key: "canRedo",
    value: function canRedo() {
      return this.pointer < this.stack.length - 1;
    }
  }]);
}();
window.HistoryManager = HistoryManager;

/***/ },

/***/ "./platform/packages/page/resources/js/visual-builder/preview-iframe.js"
/*!******************************************************************************!*\
  !*** ./platform/packages/page/resources/js/visual-builder/preview-iframe.js ***!
  \******************************************************************************/
() {

function _createForOfIteratorHelper(r, e) { var t = "undefined" != typeof Symbol && r[Symbol.iterator] || r["@@iterator"]; if (!t) { if (Array.isArray(r) || (t = _unsupportedIterableToArray(r)) || e && r && "number" == typeof r.length) { t && (r = t); var _n = 0, F = function F() {}; return { s: F, n: function n() { return _n >= r.length ? { done: !0 } : { done: !1, value: r[_n++] }; }, e: function e(r) { throw r; }, f: F }; } throw new TypeError("Invalid attempt to iterate non-iterable instance.\nIn order to be iterable, non-array objects must have a [Symbol.iterator]() method."); } var o, a = !0, u = !1; return { s: function s() { t = t.call(r); }, n: function n() { var r = t.next(); return a = r.done, r; }, e: function e(r) { u = !0, o = r; }, f: function f() { try { a || null == t["return"] || t["return"](); } finally { if (u) throw o; } } }; }
function _unsupportedIterableToArray(r, a) { if (r) { if ("string" == typeof r) return _arrayLikeToArray(r, a); var t = {}.toString.call(r).slice(8, -1); return "Object" === t && r.constructor && (t = r.constructor.name), "Map" === t || "Set" === t ? Array.from(r) : "Arguments" === t || /^(?:Ui|I)nt(?:8|16|32)(?:Clamped)?Array$/.test(t) ? _arrayLikeToArray(r, a) : void 0; } }
function _arrayLikeToArray(r, a) { (null == a || a > r.length) && (a = r.length); for (var e = 0, n = Array(a); e < a; e++) n[e] = r[e]; return n; }
var PreviewIframe = {
  $iframe: null,
  $container: null,
  $loading: null,
  $error: null,
  $preview: null,
  iframe: null,
  isReady: false,
  deviceMode: 'desktop',
  init: function init() {
    var _this = this;
    this.$iframe = $('#vb-preview-iframe');
    this.$container = $('#vb-preview-frame-container');
    this.$loading = $('#vb-preview-loading');
    this.$error = $('#vb-preview-error');
    this.$preview = $('#vb-preview');
    this.iframe = this.$iframe[0];
    this.$iframe.on('load', function () {
      _this.handleLoad();
    });
    this.$iframe.on('error', function () {
      _this.showError('Failed to load preview');
    });
    if (typeof PostMessageUtil !== 'undefined') {
      PostMessageUtil.listenToIframe(function (type, payload) {
        _this.handleMessage(type, payload);
      });
    }
    this.setDeviceMode('desktop');
  },
  handleLoad: function handleLoad() {
    var _this2 = this;
    this.isReady = true;
    this.hideLoading();
    this.$preview.addClass('loaded');
    setTimeout(function () {
      _this2.syncShortcodeIds();
      _this2.injectEditIcons();
      _this2.enableInlineEditing();
      _this2.enableSorting();
      _this2.attachLazyLoadListener();
    }, 1000);
  },
  syncShortcodeIds: function syncShortcodeIds() {
    if (!this.iframe || !this.iframe.contentDocument) return;
    var iframeDoc = this.iframe.contentDocument;
    var stateShortcodes = VisualBuilderState.getAllShortcodes();
    if (!stateShortcodes.length) return;
    var allElements = iframeDoc.querySelectorAll('[data-shortcode-id]:not(.vb-shortcode-toolbar)');
    if (!allElements.length) return;
    var uniqueElements = [];
    var seenIds = new Set();
    allElements.forEach(function (el) {
      var id = el.getAttribute('data-shortcode-id');
      if (!seenIds.has(id)) {
        seenIds.add(id);
        uniqueElements.push(el);
      }
    });
    var count = Math.min(uniqueElements.length, stateShortcodes.length);
    for (var i = 0; i < count; i++) {
      var stateId = stateShortcodes[i].id;
      var currentId = uniqueElements[i].getAttribute('data-shortcode-id');
      if (stateId !== currentId) {
        uniqueElements[i].setAttribute('data-shortcode-id', stateId);
      }
    }
  },
  attachLazyLoadListener: function attachLazyLoadListener() {
    if (!this.iframe || !this.iframe.contentDocument) return;
    var iframeDoc = this.iframe.contentDocument;
    iframeDoc.addEventListener('shortcode.loaded', function (e) {
      setTimeout(function () {
        if (typeof EditIconInjector !== 'undefined') {
          EditIconInjector.inject(iframeDoc);
        }
      }, 100);
    });
  },
  enableInlineEditing: function enableInlineEditing() {
    if (!this.iframe || !this.iframe.contentDocument) return;
    var doc = this.iframe.contentDocument;
    if (this._inlineCtx) {
      doc.body.removeEventListener('click', this._inlineCtx);
      doc.body.removeEventListener('input', this._inlineInputCtx);
    }
    this._inlineCtx = function (e) {
      var $editForm = $('#vb-edit-form');
      if (!$editForm.length) return;
      var target = e.target;
      var normalize = function normalize(str) {
        return str ? str.replace(/[\s\u00A0]+/g, ' ').trim().replace(/['""]/g, "'").replace(/[""]/g, '"') : '';
      };
      if (target.tagName === 'IMG') {
        var src = target.getAttribute('src');
        if (!src) return;
        var relativeSrc = src.replace(window.location.origin, '');
        var checkMatch = function checkMatch(val) {
          if (!val) return false;
          var decodedVal = decodeURIComponent(val);
          var decodedSrc = decodeURIComponent(src);
          var decodedRel = decodeURIComponent(relativeSrc);
          return val.includes(relativeSrc) || src.includes(val) || decodedVal === decodedRel || decodedSrc.endsWith(decodedVal);
        };
        var $match = $editForm.find("input[type=\"hidden\"], input[type=\"text\"]").filter(function (i, el) {
          return checkMatch($(el).val());
        }).first();
        if ($match.length) {
          e.preventDefault();
          e.stopPropagation();
          var $trigger = $match.closest('.image-box').find('.btn_gallery');
          if ($trigger.length) {
            $trigger.trigger('click');
          }
          return;
        }
      }
      var isTextNode = function isTextNode(node) {
        return node.nodeType === 3;
      };
      var isSimpleElement = function isSimpleElement(el) {
        if (el.children.length === 0) return true;
        var _iterator = _createForOfIteratorHelper(el.childNodes),
          _step;
        try {
          for (_iterator.s(); !(_step = _iterator.n()).done;) {
            var child = _step.value;
            if (child.nodeType !== 3 && child.tagName !== 'BR') {
              return false;
            }
          }
        } catch (err) {
          _iterator.e(err);
        } finally {
          _iterator.f();
        }
        return true;
      };
      if (isSimpleElement(target) && target.textContent.trim().length > 0) {
        var text = normalize(target.innerText || target.textContent);
        var _$match = $editForm.find('input[type="text"], input[type="number"], textarea').filter(function (i, el) {
          var val = $(el).val();
          if (val && val.includes('<')) {
            val = val.replace(/<[^>]+>/g, ' ');
          }
          return normalize(val) === text;
        }).first();
        if (_$match.length) {
          e.preventDefault();
          e.stopPropagation();
          target.contentEditable = true;
          target.focus();
          _$match.addClass('vb-bound-input');
          _$match.css({
            'border-color': '#206bc4',
            'box-shadow': '0 0 0 2px rgba(32, 107, 196, 0.25)',
            'transition': 'all 0.2s ease'
          });
          if (typeof _$match[0].scrollIntoView === 'function') {
            _$match[0].scrollIntoView({
              behavior: 'smooth',
              block: 'center'
            });
          }
          var handleInput = function handleInput() {
            _$match.val(target.innerText);
          };
          var _handleBlur = function handleBlur() {
            target.contentEditable = false;
            _$match.removeClass('vb-bound-input');
            _$match.css({
              'border-color': '',
              'box-shadow': '',
              'transition': ''
            });
            target.removeEventListener('input', handleInput);
            target.removeEventListener('blur', _handleBlur);
            target.removeEventListener('keydown', handleKeydown);
            _$match.trigger('change');
          };
          var handleKeydown = function handleKeydown(k) {
            if (k.key === 'Enter') {
              k.preventDefault();
              target.blur();
            }
          };
          target.addEventListener('input', handleInput);
          target.addEventListener('blur', _handleBlur);
          target.addEventListener('keydown', handleKeydown);
        }
      }
    };
    doc.body.addEventListener('click', this._inlineCtx);
  },
  enableSorting: function enableSorting() {
    var _this3 = this;
    if (!this.iframe || !this.iframe.contentDocument) return;
    var doc = this.iframe.contentDocument;
    if (!doc.getElementById('vb-sortable-script')) {
      var script = doc.createElement('script');
      script.id = 'vb-sortable-script';
      script.src = '/vendor/core/core/base/libraries/sortable/sortable.min.js';
      script.onload = function () {
        return _this3.initSortable();
      };
      doc.head.appendChild(script);
    } else {
      this.initSortable();
    }
  },
  initSortable: function initSortable() {
    var _this4 = this;
    var doc = this.iframe.contentDocument;
    if (!doc || !doc.defaultView.Sortable) return;
    var containers = new Set();
    doc.querySelectorAll('[data-shortcode-id]').forEach(function (el) {
      if (el.parentElement) containers.add(el.parentElement);
    });
    containers.forEach(function (container) {
      if (container._sortable) return;
      container._sortable = new doc.defaultView.Sortable(container, {
        animation: 150,
        handle: '[data-shortcode-id]',
        filter: '[contenteditable]',
        preventOnFilter: false,
        onEnd: function onEnd(evt) {
          _this4.handleSort(evt);
        }
      });
    });
  },
  handleSort: function handleSort(evt) {
    var item = evt.item;
    var newIndex = evt.newIndex;
    var oldIndex = evt.oldIndex;
    if (newIndex === oldIndex) return;
    var doc = this.iframe.contentDocument;
    var newOrderIds = [];
    doc.querySelectorAll('[data-shortcode-id]').forEach(function (el) {
      newOrderIds.push(el.getAttribute('data-shortcode-id'));
    });
    VisualBuilderState.reorderShortcodesByIds(newOrderIds);
  },
  handleMessage: function handleMessage(type, payload) {
    switch (type) {
      case 'ready':
        this.handleLoad();
        break;
      case 'edit-shortcode':
        if (payload && payload.id) {
          this.handleEditRequest(payload.id);
        }
        break;
      case 'delete-shortcode':
        if (payload && payload.id) {
          this.handleDeleteRequest(payload.id);
        }
        break;
    }
  },
  handleEditRequest: function handleEditRequest(shortcodeId) {
    if (typeof ShortcodeList !== 'undefined') {
      ShortcodeList.openEditPanel(shortcodeId);
    }
  },
  handleDeleteRequest: function handleDeleteRequest(shortcodeId) {
    if (typeof ShortcodeList !== 'undefined') {
      ShortcodeList.deleteShortcode(shortcodeId);
    }
  },
  injectEditIcons: function injectEditIcons() {
    if (!this.iframe || !this.iframe.contentDocument) {
      return;
    }
    try {
      var iframeDoc = this.iframe.contentDocument || this.iframe.contentWindow.document;
      if (typeof EditIconInjector !== 'undefined') {
        EditIconInjector.inject(iframeDoc);
      }
      this.injectEditIconStyles(iframeDoc);
    } catch (e) {}
  },
  injectEditIconStyles: function injectEditIconStyles(iframeDoc) {
    if (iframeDoc.getElementById('vb-edit-icon-styles')) {
      return;
    }
    var style = iframeDoc.createElement('style');
    style.id = 'vb-edit-icon-styles';
    style.textContent = "\n            .vb-shortcode-block {\n                position: relative !important;\n                min-height: 20px;\n                transition: all 0.2s ease;\n            }\n\n            .vb-shortcode-toolbar {\n                position: absolute;\n                top: 10px;\n                right: 10px;\n                z-index: 9999;\n                display: flex;\n                gap: 4px;\n                opacity: 0;\n                transition: all 0.2s ease;\n                pointer-events: none;\n            }\n\n            .vb-shortcode-block:hover .vb-shortcode-toolbar,\n            .vb-shortcode-block.vb-active .vb-shortcode-toolbar {\n                opacity: 1;\n                pointer-events: all;\n            }\n\n            .vb-toolbar-btn {\n                width: 32px;\n                height: 32px;\n                border: none;\n                border-radius: 6px;\n                display: flex;\n                align-items: center;\n                justify-content: center;\n                cursor: pointer;\n                transition: all 0.2s ease;\n                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);\n                font-size: 16px;\n            }\n\n            .vb-toolbar-btn i,\n            .vb-toolbar-btn svg {\n                color: #fff;\n                stroke: #fff;\n                font-size: 16px;\n                line-height: 1;\n            }\n\n            .vb-toolbar-btn.vb-edit-btn {\n                background: #206bc4;\n            }\n\n            .vb-toolbar-btn.vb-edit-btn:hover {\n                background: #1a5ba7;\n                transform: scale(1.05);\n                box-shadow: 0 4px 12px rgba(32, 107, 196, 0.3);\n            }\n\n            .vb-toolbar-btn.vb-delete-btn {\n                background: #d63939;\n            }\n\n            .vb-toolbar-btn.vb-delete-btn:hover {\n                background: #c72e2e;\n                transform: scale(1.05);\n                box-shadow: 0 4px 12px rgba(214, 57, 57, 0.3);\n            }\n\n            .vb-shortcode-block:hover {\n                outline: 2px dashed #206bc4;\n                outline-offset: 2px;\n            }\n\n            .vb-shortcode-block.vb-active {\n                outline: 2px solid #206bc4 !important;\n                outline-offset: 2px;\n                background: rgba(32, 107, 196, 0.05);\n            }\n\n            .vb-shortcode-toolbar * {\n                box-sizing: border-box;\n            }\n        ";
    iframeDoc.head.appendChild(style);
  },
  reload: function reload() {
    this.isReady = false;
    this.showLoading();
    this.$preview.removeClass('loaded error');
    var shortcodes = VisualBuilderState.getAllShortcodes();
    var config = window.visualBuilderData || {};
    var previewUrl = config.previewUrl + (config.previewUrl.includes('?') ? '&' : '?') + 'visual_builder=1';
    var $form = $('<form>', {
      method: 'POST',
      action: previewUrl,
      target: 'vb-preview-iframe',
      style: 'display: none;'
    });
    $form.append($('<input>', {
      type: 'hidden',
      name: '_token',
      value: config.csrfToken
    }));
    $form.append($('<input>', {
      type: 'hidden',
      name: 'shortcodes',
      value: JSON.stringify(shortcodes)
    }));
    $form.appendTo('body').submit().remove();
  },
  setDeviceMode: function setDeviceMode(mode) {
    this.deviceMode = mode;
    this.$container.removeClass('device-desktop device-tablet device-mobile');
    this.$container.addClass('device-' + mode);
  },
  highlightShortcode: function highlightShortcode(shortcodeId) {
    if (!this.iframe || !this.iframe.contentDocument) {
      return;
    }
    try {
      var iframeDoc = this.iframe.contentDocument || this.iframe.contentWindow.document;
      if (typeof EditIconInjector !== 'undefined') {
        EditIconInjector.highlight(iframeDoc, shortcodeId);
      }
    } catch (e) {}
  },
  unhighlightShortcode: function unhighlightShortcode() {
    if (!this.iframe || !this.iframe.contentDocument) {
      return;
    }
    try {
      var iframeDoc = this.iframe.contentDocument || this.iframe.contentWindow.document;
      if (typeof EditIconInjector !== 'undefined') {
        EditIconInjector.unhighlight(iframeDoc);
      }
    } catch (e) {}
  },
  updateShortcode: function updateShortcode(shortcodeId, data) {
    var _this5 = this;
    var shortcode = VisualBuilderState.getShortcode(shortcodeId);
    if (!shortcode) {
      console.warn('[VB] Shortcode not found for update:', shortcodeId);
      return;
    }
    var config = window.visualBuilderData || {};
    var attributes = data && data.attributes ? data.attributes : shortcode.attributes;
    var refinedAttributes = {};
    if (attributes) {
      Object.keys(attributes).forEach(function (key) {
        var val = attributes[key];
        if (Array.isArray(val)) {
          val = val.join(',');
        }
        refinedAttributes[key] = val;
      });
    }

    // Use ref_lang for translated content preview
    var refLang = config.refLang || null;
    if (!refLang) {
      var urlParams = new URLSearchParams(window.location.search);
      refLang = urlParams.get('ref_lang');
    }
    var requestData = {
      _token: config.csrfToken,
      name: shortcode.name,
      attributes: refinedAttributes
    };
    if (refLang) {
      requestData.ref_lang = refLang;
    }
    $.ajax({
      url: '/ajax/render-ui-blocks',
      method: 'POST',
      data: requestData,
      success: function success(response) {
        if (response && response.data) {
          _this5.replaceShortcodeContent(shortcodeId, response.data);
        }
      },
      error: function error(xhr, status, _error) {
        console.error('[VB] Failed to render shortcode:', _error, xhr.responseText);
        _this5.reload();
      }
    });
  },
  replaceShortcodeContent: function replaceShortcodeContent(shortcodeId, newHtml) {
    if (!this.iframe || !this.iframe.contentDocument) {
      return;
    }
    try {
      var iframeDoc = this.iframe.contentDocument || this.iframe.contentWindow.document;
      var element = iframeDoc.querySelector("[data-shortcode-id=\"".concat(shortcodeId, "\"]"));
      if (element) {
        var tempDiv = iframeDoc.createElement('div');
        tempDiv.innerHTML = newHtml;
        var newElement = tempDiv.firstElementChild;
        if (newElement) {
          newElement.setAttribute('data-shortcode-id', shortcodeId);
          newElement.setAttribute('data-shortcode-name', element.getAttribute('data-shortcode-name') || '');
          try {
            element.parentNode.replaceChild(newElement, element);
          } catch (e) {
            console.error('[VB] Error replacing child:', e);
          }
          if (typeof EditIconInjector !== 'undefined') {
            EditIconInjector.injectIcon(newElement, iframeDoc);
          }
          if (VisualBuilderState.activeShortcode === shortcodeId) {
            newElement.classList.add('vb-active');
          }
          if (iframeDoc.defaultView && typeof iframeDoc.defaultView.reloadInfiniaTheme === 'function') {
            setTimeout(function () {
              try {
                iframeDoc.defaultView.reloadInfiniaTheme();
              } catch (err) {
                console.error('[VB] Error executing reloadInfiniaTheme:', err);
              }
            }, 100);
          }
        } else {
          element.innerHTML = newHtml;
        }
      } else {
        console.warn('[VB] Shortcode element not found in iframe, reloading');
        this.reload();
      }
    } catch (e) {
      console.error('[VB] Error replacing shortcode content:', e);
      this.reload();
    }
  },
  showLoading: function showLoading() {
    this.$loading.show();
    this.$error.hide();
    this.$container.hide();
  },
  hideLoading: function hideLoading() {
    this.$loading.hide();
    this.$container.show();
  },
  showError: function showError(message) {
    this.isReady = false;
    this.$loading.hide();
    this.$container.hide();
    this.$error.show();
    this.$preview.addClass('error');
    if (message) {
      $('#vb-error-message').text(message);
    }
  }
};
window.PreviewIframe = PreviewIframe;

/***/ },

/***/ "./platform/packages/page/resources/js/visual-builder/shortcode-list.js"
/*!******************************************************************************!*\
  !*** ./platform/packages/page/resources/js/visual-builder/shortcode-list.js ***!
  \******************************************************************************/
() {

function _toConsumableArray(r) { return _arrayWithoutHoles(r) || _iterableToArray(r) || _unsupportedIterableToArray(r) || _nonIterableSpread(); }
function _nonIterableSpread() { throw new TypeError("Invalid attempt to spread non-iterable instance.\nIn order to be iterable, non-array objects must have a [Symbol.iterator]() method."); }
function _iterableToArray(r) { if ("undefined" != typeof Symbol && null != r[Symbol.iterator] || null != r["@@iterator"]) return Array.from(r); }
function _arrayWithoutHoles(r) { if (Array.isArray(r)) return _arrayLikeToArray(r); }
function _slicedToArray(r, e) { return _arrayWithHoles(r) || _iterableToArrayLimit(r, e) || _unsupportedIterableToArray(r, e) || _nonIterableRest(); }
function _nonIterableRest() { throw new TypeError("Invalid attempt to destructure non-iterable instance.\nIn order to be iterable, non-array objects must have a [Symbol.iterator]() method."); }
function _unsupportedIterableToArray(r, a) { if (r) { if ("string" == typeof r) return _arrayLikeToArray(r, a); var t = {}.toString.call(r).slice(8, -1); return "Object" === t && r.constructor && (t = r.constructor.name), "Map" === t || "Set" === t ? Array.from(r) : "Arguments" === t || /^(?:Ui|I)nt(?:8|16|32)(?:Clamped)?Array$/.test(t) ? _arrayLikeToArray(r, a) : void 0; } }
function _arrayLikeToArray(r, a) { (null == a || a > r.length) && (a = r.length); for (var e = 0, n = Array(a); e < a; e++) n[e] = r[e]; return n; }
function _iterableToArrayLimit(r, l) { var t = null == r ? null : "undefined" != typeof Symbol && r[Symbol.iterator] || r["@@iterator"]; if (null != t) { var e, n, i, u, a = [], f = !0, o = !1; try { if (i = (t = t.call(r)).next, 0 === l) { if (Object(t) !== t) return; f = !1; } else for (; !(f = (e = i.call(t)).done) && (a.push(e.value), a.length !== l); f = !0); } catch (r) { o = !0, n = r; } finally { try { if (!f && null != t["return"] && (u = t["return"](), Object(u) !== u)) return; } finally { if (o) throw n; } } return a; } }
function _arrayWithHoles(r) { if (Array.isArray(r)) return r; }
var ShortcodeList = {
  $container: null,
  sortableInstance: null,
  init: function init() {
    var _this = this;
    this.$container = $('#vb-shortcode-list');
    this.render();
    this.attachEvents();
    this.initDragDrop();
    VisualBuilderState.on('shortcode-added', function () {
      return _this.render();
    });
    VisualBuilderState.on('shortcode-deleted', function () {
      return _this.render();
    });
    VisualBuilderState.on('shortcode-updated', function () {
      return _this.render();
    });
    VisualBuilderState.on('shortcodes-reordered', function () {
      return _this.render();
    });
    VisualBuilderState.on('active-changed', function (id) {
      return _this.updateActiveState(id);
    });
  },
  render: function render() {
    var _this2 = this;
    var shortcodes = VisualBuilderState.getAllShortcodes();
    var activeShortcode = VisualBuilderState.getActiveShortcode();
    var activeId = activeShortcode ? activeShortcode.id : null;
    if (shortcodes.length === 0) {
      this.$container.html("\n                <div class=\"text-center text-muted py-4\">\n                    <svg xmlns=\"http://www.w3.org/2000/svg\" class=\"icon icon-lg\" width=\"48\" height=\"48\" viewBox=\"0 0 24 24\" stroke-width=\"2\" stroke=\"currentColor\" fill=\"none\" stroke-linecap=\"round\" stroke-linejoin=\"round\" style=\"opacity: 0.3;\">\n                        <path stroke=\"none\" d=\"M0 0h24v24H0z\" fill=\"none\"></path>\n                        <path d=\"M3 4m0 3a3 3 0 0 1 3 -3h12a3 3 0 0 1 3 3v10a3 3 0 0 1 -3 3h-12a3 3 0 0 1 -3 -3z\"></path>\n                        <path d=\"M10 16h-3a2 2 0 0 1 -2 -2v-10a2 2 0 0 1 2 -2h9a2 2 0 0 1 2 2v2\"></path>\n                    </svg>\n                    <p>No shortcodes yet. Click \"Add Shortcode\" to get started.</p>\n                </div>\n            ");
      return;
    }
    var config = window.visualBuilderData || {};
    $.ajax({
      url: config.renderItemsUrl,
      method: 'POST',
      data: {
        _token: config.csrfToken,
        shortcodes: shortcodes,
        activeId: activeId
      },
      success: function success(response) {
        if (response.data && response.data.html) {
          _this2.$container.html(response.data.html);
          _this2.initDragDrop();
        }
      }
    });
  },
  renderItem: function renderItem(shortcode, index) {
    var isActive = VisualBuilderState.activeShortcode === shortcode.id;
    var activeClass = isActive ? 'active' : '';
    var previewText = '';
    if (shortcode.attributes) {
      var attrs = Object.entries(shortcode.attributes).slice(0, 2).map(function (_ref) {
        var _ref2 = _slicedToArray(_ref, 2),
          key = _ref2[0],
          val = _ref2[1];
        return "".concat(key, ": ").concat(val);
      }).join(', ');
      previewText = attrs || shortcode.name;
    } else {
      previewText = shortcode.name;
    }
    return "\n            <div class=\"vb-shortcode-item ".concat(activeClass, "\" data-id=\"").concat(shortcode.id, "\">\n                <div class=\"vb-item-drag-handle\">\n                    <svg xmlns=\"http://www.w3.org/2000/svg\" class=\"icon\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" stroke-width=\"2\" stroke=\"currentColor\" fill=\"none\" stroke-linecap=\"round\" stroke-linejoin=\"round\">\n                        <path stroke=\"none\" d=\"M0 0h24v24H0z\" fill=\"none\"></path>\n                        <path d=\"M9 5m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0\"></path>\n                        <path d=\"M9 12m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0\"></path>\n                        <path d=\"M9 19m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0\"></path>\n                        <path d=\"M15 5m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0\"></path>\n                        <path d=\"M15 12m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0\"></path>\n                        <path d=\"M15 19m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0\"></path>\n                    </svg>\n                </div>\n                <div class=\"vb-item-icon\">\n                    <svg xmlns=\"http://www.w3.org/2000/svg\" class=\"icon\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" stroke-width=\"2\" stroke=\"currentColor\" fill=\"none\" stroke-linecap=\"round\" stroke-linejoin=\"round\">\n                        <path stroke=\"none\" d=\"M0 0h24v24H0z\" fill=\"none\"></path>\n                        <path d=\"M7 8l-4 4l4 4\"></path>\n                        <path d=\"M17 8l4 4l-4 4\"></path>\n                        <path d=\"M14 4l-4 16\"></path>\n                    </svg>\n                </div>\n                <div class=\"vb-item-content\">\n                    <h4 class=\"vb-item-name\">").concat(this.escapeHtml(shortcode.name), "</h4>\n                    <div class=\"vb-item-preview\">").concat(this.escapeHtml(previewText), "</div>\n                </div>\n                <div class=\"vb-item-actions\">\n                    <button type=\"button\" class=\"btn btn-sm btn-ghost vb-delete-btn\" data-id=\"").concat(shortcode.id, "\" title=\"Delete\">\n                        <svg xmlns=\"http://www.w3.org/2000/svg\" class=\"icon\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" stroke-width=\"2\" stroke=\"currentColor\" fill=\"none\" stroke-linecap=\"round\" stroke-linejoin=\"round\">\n                            <path stroke=\"none\" d=\"M0 0h24v24H0z\" fill=\"none\"></path>\n                            <path d=\"M4 7l16 0\"></path>\n                            <path d=\"M10 11l0 6\"></path>\n                            <path d=\"M14 11l0 6\"></path>\n                            <path d=\"M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12\"></path>\n                            <path d=\"M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3\"></path>\n                        </svg>\n                    </button>\n                </div>\n            </div>\n        ");
  },
  attachEvents: function attachEvents() {
    var self = this;
    this.$container.on('click', '.vb-delete-btn', function (e) {
      e.preventDefault();
      e.stopPropagation();
      var $btn = $(this);
      var id = $btn.data('id');
      self.deleteShortcode(id);
    });
    this.$container.on('click', '.vb-shortcode-item', function (e) {
      if ($(e.target).hasClass('vb-delete-btn') || $(e.target).closest('.vb-delete-btn').length) {
        return;
      }
      if ($(e.target).closest('.vb-item-drag-handle').length) {
        return;
      }
      var id = $(this).data('id');
      self.openEditPanel(id);
    });
    this.$container.on('mouseenter', '.vb-shortcode-item', function (e) {
      var id = $(this).data('id');
      if (typeof PreviewIframe !== 'undefined' && PreviewIframe.isReady) {
        PreviewIframe.highlightShortcode(id);
      }
    });
    this.$container.on('mouseleave', '.vb-shortcode-item', function (e) {
      if (typeof PreviewIframe !== 'undefined' && PreviewIframe.isReady) {
        PreviewIframe.unhighlightShortcode();
      }
    });
  },
  initDragDrop: function initDragDrop() {
    var _this3 = this;
    if (this.sortableInstance) {
      this.sortableInstance.destroy();
    }
    if (typeof Sortable !== 'undefined' && this.$container[0]) {
      this.sortableInstance = new Sortable(this.$container[0], {
        animation: 150,
        handle: '.vb-item-drag-handle',
        ghostClass: 'sortable-ghost',
        dragClass: 'sortable-drag',
        onEnd: function onEnd(evt) {
          _this3.handleReorder(evt);
        }
      });
    }
  },
  handleReorder: function handleReorder(evt) {
    var shortcodes = VisualBuilderState.getAllShortcodes();
    var movedItem = shortcodes[evt.oldIndex];
    var newOrder = _toConsumableArray(shortcodes);
    newOrder.splice(evt.oldIndex, 1);
    newOrder.splice(evt.newIndex, 0, movedItem);
    VisualBuilderState.reorderShortcodes(newOrder);
    if (typeof PreviewIframe !== 'undefined') {
      PreviewIframe.reload();
    }
  },
  openEditPanel: function openEditPanel(id) {
    VisualBuilderState.setActive(id);
    $('#vb-edit-panel').removeClass('d-none').show();
    if (typeof ShortcodeEditPanel !== 'undefined') {
      ShortcodeEditPanel.render(id);
    }
    if (typeof PreviewIframe !== 'undefined') {
      PreviewIframe.highlightShortcode(id);
    }
  },
  deleteShortcode: function deleteShortcode(id) {
    var _config$translations;
    if (!id) {
      return;
    }
    var config = window.visualBuilderData || {};
    var confirmMsg = ((_config$translations = config.translations) === null || _config$translations === void 0 ? void 0 : _config$translations.confirmDelete) || 'Are you sure you want to delete this shortcode?';
    if (confirm(confirmMsg)) {
      VisualBuilderState.deleteShortcode(id);
      if (typeof PreviewIframe !== 'undefined') {
        PreviewIframe.reload();
      }
    }
  },
  updateActiveState: function updateActiveState(activeId) {
    this.$container.find('.vb-shortcode-item').removeClass('active');
    if (activeId) {
      this.$container.find(".vb-shortcode-item[data-id=\"".concat(activeId, "\"]")).addClass('active');
    }
  },
  escapeHtml: function escapeHtml(text) {
    var div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
  }
};
window.ShortcodeList = ShortcodeList;

/***/ },

/***/ "./platform/packages/page/resources/js/visual-builder/state.js"
/*!*********************************************************************!*\
  !*** ./platform/packages/page/resources/js/visual-builder/state.js ***!
  \*********************************************************************/
() {

function _typeof(o) { "@babel/helpers - typeof"; return _typeof = "function" == typeof Symbol && "symbol" == typeof Symbol.iterator ? function (o) { return typeof o; } : function (o) { return o && "function" == typeof Symbol && o.constructor === Symbol && o !== Symbol.prototype ? "symbol" : typeof o; }, _typeof(o); }
function ownKeys(e, r) { var t = Object.keys(e); if (Object.getOwnPropertySymbols) { var o = Object.getOwnPropertySymbols(e); r && (o = o.filter(function (r) { return Object.getOwnPropertyDescriptor(e, r).enumerable; })), t.push.apply(t, o); } return t; }
function _objectSpread(e) { for (var r = 1; r < arguments.length; r++) { var t = null != arguments[r] ? arguments[r] : {}; r % 2 ? ownKeys(Object(t), !0).forEach(function (r) { _defineProperty(e, r, t[r]); }) : Object.getOwnPropertyDescriptors ? Object.defineProperties(e, Object.getOwnPropertyDescriptors(t)) : ownKeys(Object(t)).forEach(function (r) { Object.defineProperty(e, r, Object.getOwnPropertyDescriptor(t, r)); }); } return e; }
function _defineProperty(e, r, t) { return (r = _toPropertyKey(r)) in e ? Object.defineProperty(e, r, { value: t, enumerable: !0, configurable: !0, writable: !0 }) : e[r] = t, e; }
function _toPropertyKey(t) { var i = _toPrimitive(t, "string"); return "symbol" == _typeof(i) ? i : i + ""; }
function _toPrimitive(t, r) { if ("object" != _typeof(t) || !t) return t; var e = t[Symbol.toPrimitive]; if (void 0 !== e) { var i = e.call(t, r || "default"); if ("object" != _typeof(i)) return i; throw new TypeError("@@toPrimitive must return a primitive value."); } return ("string" === r ? String : Number)(t); }
var VisualBuilderState = {
  shortcodes: [],
  activeShortcode: null,
  hasChanges: false,
  isSaving: false,
  deviceMode: 'desktop',
  listeners: {},
  init: function init(shortcodes) {
    this.shortcodes = shortcodes || [];
    this.activeShortcode = null;
    this.hasChanges = false;
    this.isSaving = false;
    this.deviceMode = 'desktop';
    if (typeof HistoryManager !== 'undefined') {
      this.history = new HistoryManager(this);
      this.history.init(this.shortcodes);
    }
  },
  getShortcode: function getShortcode(id) {
    return this.shortcodes.find(function (sc) {
      return sc.id === id;
    });
  },
  getAllShortcodes: function getAllShortcodes() {
    return this.shortcodes;
  },
  getActiveShortcode: function getActiveShortcode() {
    if (!this.activeShortcode) {
      return null;
    }
    return this.getShortcode(this.activeShortcode);
  },
  updateShortcode: function updateShortcode(id, updates) {
    var index = this.shortcodes.findIndex(function (sc) {
      return sc.id === id;
    });
    if (index !== -1) {
      this.shortcodes[index] = _objectSpread(_objectSpread({}, this.shortcodes[index]), updates);
      this.markChanged();
      this.emit('shortcode-updated', this.shortcodes[index]);
      if (this.history) this.history.push(this.shortcodes);
    }
  },
  addShortcode: function addShortcode(shortcode, position) {
    var newShortcode = _objectSpread({
      id: this.generateId()
    }, shortcode);
    if (typeof position === 'number' && position >= 0 && position <= this.shortcodes.length) {
      this.shortcodes.splice(position, 0, newShortcode);
    } else {
      this.shortcodes.push(newShortcode);
    }
    this.markChanged();
    this.emit('shortcode-added', newShortcode);
    if (this.history) this.history.push(this.shortcodes);
    return newShortcode;
  },
  deleteShortcode: function deleteShortcode(id) {
    var index = this.shortcodes.findIndex(function (sc) {
      return sc.id === id;
    });
    if (index !== -1) {
      var deleted = this.shortcodes.splice(index, 1)[0];
      this.markChanged();
      this.emit('shortcode-deleted', deleted);
      if (this.history) this.history.push(this.shortcodes);
      return true;
    }
    return false;
  },
  reorderShortcodes: function reorderShortcodes(newOrder) {
    this.shortcodes = newOrder;
    this.markChanged();
    this.emit('shortcodes-reordered', newOrder);
    if (this.history) this.history.push(this.shortcodes);
  },
  reorderShortcodesByIds: function reorderShortcodesByIds(ids) {
    var currentMap = new Map(this.shortcodes.map(function (s) {
      return [s.id, s];
    }));
    var newOrder = [];
    ids.forEach(function (id) {
      if (currentMap.has(id)) {
        newOrder.push(currentMap.get(id));
        currentMap["delete"](id);
      }
    });
    currentMap.forEach(function (s) {
      return newOrder.push(s);
    });
    this.reorderShortcodes(newOrder);
  },
  setActive: function setActive(id) {
    this.activeShortcode = id;
    this.emit('active-changed', id);
  },
  clearActive: function clearActive() {
    this.activeShortcode = null;
    this.emit('active-changed', null);
  },
  markChanged: function markChanged() {
    if (!this.hasChanges) {
      this.hasChanges = true;
      this.emit('has-changes', true);
    }
  },
  clearChanges: function clearChanges() {
    this.hasChanges = false;
    this.emit('has-changes', false);
  },
  setDeviceMode: function setDeviceMode(mode) {
    this.deviceMode = mode;
    this.emit('device-mode-changed', mode);
  },
  setSaving: function setSaving(isSaving) {
    this.isSaving = isSaving;
    this.emit('saving-changed', isSaving);
  },
  generateId: function generateId() {
    return 'sc_' + Date.now() + '_' + Math.random().toString(36).substr(2, 9);
  },
  on: function on(event, callback) {
    if (!this.listeners[event]) {
      this.listeners[event] = [];
    }
    this.listeners[event].push(callback);
  },
  off: function off(event, callback) {
    if (this.listeners[event]) {
      this.listeners[event] = this.listeners[event].filter(function (cb) {
        return cb !== callback;
      });
    }
  },
  emit: function emit(event, data) {
    if (this.listeners[event]) {
      this.listeners[event].forEach(function (callback) {
        return callback(data);
      });
    }
  },
  undo: function undo() {
    if (this.history && this.history.canUndo()) {
      var previousState = this.history.undo();
      if (previousState) {
        this.shortcodes = previousState;
        this.emit('state-restored', this.shortcodes);
      }
    }
  },
  redo: function redo() {
    if (this.history && this.history.canRedo()) {
      var nextState = this.history.redo();
      if (nextState) {
        this.shortcodes = nextState;
        this.emit('state-restored', this.shortcodes);
      }
    }
  }
};
window.VisualBuilderState = VisualBuilderState;

/***/ },

/***/ "./platform/packages/page/resources/js/visual-builder/utils/inject-edit-icons.js"
/*!***************************************************************************************!*\
  !*** ./platform/packages/page/resources/js/visual-builder/utils/inject-edit-icons.js ***!
  \***************************************************************************************/
() {

var EditIconInjector = {
  inject: function inject(iframeDocument) {
    var _this = this;
    if (!iframeDocument) {
      return;
    }
    this.blockLinks(iframeDocument);
    var shortcodeElements = iframeDocument.querySelectorAll('[data-shortcode-id]');
    if (shortcodeElements.length === 0) {
      return;
    }
    shortcodeElements.forEach(function (element) {
      _this.injectIcon(element, iframeDocument);
    });
  },
  injectIcon: function injectIcon(element, iframeDocument) {
    var _this2 = this;
    var shortcodeId = element.getAttribute('data-shortcode-id');
    var shortcodeName = element.getAttribute('data-shortcode-name') || 'shortcode';
    if (element.querySelector(':scope > .vb-shortcode-toolbar')) {
      return;
    }
    if (element.classList.contains('vb-shortcode-toolbar')) {
      return;
    }
    var position = window.getComputedStyle(element).position;
    if (position === 'static') {
      element.style.position = 'relative';
    }
    element.classList.add('vb-shortcode-block');
    var toolbar = iframeDocument.createElement('div');
    toolbar.className = 'vb-shortcode-toolbar';
    toolbar.setAttribute('data-shortcode-id', shortcodeId);
    var editBtn = iframeDocument.createElement('button');
    editBtn.className = 'vb-toolbar-btn vb-edit-btn';
    editBtn.setAttribute('title', "Edit ".concat(shortcodeName));
    editBtn.innerHTML = "<svg xmlns=\"http://www.w3.org/2000/svg\" width=\"16\" height=\"16\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"M4 20h4l10.5 -10.5a2.828 2.828 0 1 0 -4 -4l-10.5 10.5v4\" /><path d=\"M13.5 6.5l4 4\" /></svg>";
    editBtn.addEventListener('click', function (e) {
      e.preventDefault();
      e.stopPropagation();
      _this2.handleEditClick(shortcodeId);
    });
    var deleteBtn = iframeDocument.createElement('button');
    deleteBtn.className = 'vb-toolbar-btn vb-delete-btn';
    deleteBtn.setAttribute('title', "Delete ".concat(shortcodeName));
    deleteBtn.innerHTML = "<svg xmlns=\"http://www.w3.org/2000/svg\" width=\"16\" height=\"16\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"M4 7l16 0\" /><path d=\"M10 11l0 6\" /><path d=\"M14 11l0 6\" /><path d=\"M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12\" /><path d=\"M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3\" /></svg>";
    deleteBtn.addEventListener('click', function (e) {
      e.preventDefault();
      e.stopPropagation();
      _this2.handleDeleteClick(shortcodeId);
    });
    toolbar.appendChild(editBtn);
    toolbar.appendChild(deleteBtn);
    element.insertBefore(toolbar, element.firstChild);
  },
  handleEditClick: function handleEditClick(shortcodeId) {
    if (typeof ShortcodeList !== 'undefined') {
      ShortcodeList.openEditPanel(shortcodeId);
    }
  },
  handleDeleteClick: function handleDeleteClick(shortcodeId) {
    if (typeof ShortcodeList !== 'undefined') {
      ShortcodeList.deleteShortcode(shortcodeId);
    }
  },
  blockLinks: function blockLinks(iframeDocument) {
    if (iframeDocument._linksBlocked) {
      return;
    }
    iframeDocument.addEventListener('click', function (e) {
      var link = e.target.closest('a');
      if (link) {
        e.preventDefault();
        e.stopPropagation();
      }
    }, true);
    iframeDocument._linksBlocked = true;
  },
  removeAll: function removeAll(iframeDocument) {
    if (!iframeDocument) return;
    var toolbars = iframeDocument.querySelectorAll('.vb-shortcode-toolbar');
    toolbars.forEach(function (toolbar) {
      return toolbar.remove();
    });
  },
  highlight: function highlight(iframeDocument, shortcodeId) {
    if (!iframeDocument) return;
    var previousActive = iframeDocument.querySelectorAll('.vb-active');
    previousActive.forEach(function (el) {
      return el.classList.remove('vb-active');
    });
    if (shortcodeId) {
      var element = iframeDocument.querySelector("[data-shortcode-id=\"".concat(shortcodeId, "\"]"));
      if (element) {
        element.classList.add('vb-active');
        element.scrollIntoView({
          behavior: 'smooth',
          block: 'center'
        });
      }
    }
  },
  unhighlight: function unhighlight(iframeDocument) {
    if (!iframeDocument) return;
    var activeElements = iframeDocument.querySelectorAll('.vb-active');
    activeElements.forEach(function (el) {
      return el.classList.remove('vb-active');
    });
  }
};
window.EditIconInjector = EditIconInjector;

/***/ },

/***/ "./platform/packages/page/resources/js/visual-builder/utils/postmessage.js"
/*!*********************************************************************************!*\
  !*** ./platform/packages/page/resources/js/visual-builder/utils/postmessage.js ***!
  \*********************************************************************************/
() {

var PostMessageUtil = {
  allowedOrigin: window.location.origin,
  sendToIframe: function sendToIframe(iframe, type, payload) {
    if (!iframe || !iframe.contentWindow) {
      return;
    }
    var message = {
      source: 'visual-builder',
      type: type,
      payload: payload || {}
    };
    try {
      iframe.contentWindow.postMessage(message, this.allowedOrigin);
    } catch (e) {}
  },
  listenToIframe: function listenToIframe(callback) {
    var _this = this;
    window.addEventListener('message', function (event) {
      if (event.origin !== _this.allowedOrigin) {
        return;
      }
      if (!event.data || event.data.source !== 'visual-builder-preview') {
        return;
      }
      if (typeof callback === 'function') {
        callback(event.data.type, event.data.payload);
      }
    });
  },
  sendToParent: function sendToParent(type, payload) {
    if (window.parent === window) {
      return;
    }
    var message = {
      source: 'visual-builder-preview',
      type: type,
      payload: payload || {}
    };
    try {
      window.parent.postMessage(message, this.allowedOrigin);
    } catch (e) {}
  }
};
window.PostMessageUtil = PostMessageUtil;

/***/ },

/***/ "./platform/packages/page/resources/js/visual-builder/utils/shortcode-serializer.js"
/*!******************************************************************************************!*\
  !*** ./platform/packages/page/resources/js/visual-builder/utils/shortcode-serializer.js ***!
  \******************************************************************************************/
() {

function _toConsumableArray(r) { return _arrayWithoutHoles(r) || _iterableToArray(r) || _unsupportedIterableToArray(r) || _nonIterableSpread(); }
function _nonIterableSpread() { throw new TypeError("Invalid attempt to spread non-iterable instance.\nIn order to be iterable, non-array objects must have a [Symbol.iterator]() method."); }
function _iterableToArray(r) { if ("undefined" != typeof Symbol && null != r[Symbol.iterator] || null != r["@@iterator"]) return Array.from(r); }
function _arrayWithoutHoles(r) { if (Array.isArray(r)) return _arrayLikeToArray(r); }
function _slicedToArray(r, e) { return _arrayWithHoles(r) || _iterableToArrayLimit(r, e) || _unsupportedIterableToArray(r, e) || _nonIterableRest(); }
function _nonIterableRest() { throw new TypeError("Invalid attempt to destructure non-iterable instance.\nIn order to be iterable, non-array objects must have a [Symbol.iterator]() method."); }
function _unsupportedIterableToArray(r, a) { if (r) { if ("string" == typeof r) return _arrayLikeToArray(r, a); var t = {}.toString.call(r).slice(8, -1); return "Object" === t && r.constructor && (t = r.constructor.name), "Map" === t || "Set" === t ? Array.from(r) : "Arguments" === t || /^(?:Ui|I)nt(?:8|16|32)(?:Clamped)?Array$/.test(t) ? _arrayLikeToArray(r, a) : void 0; } }
function _arrayLikeToArray(r, a) { (null == a || a > r.length) && (a = r.length); for (var e = 0, n = Array(a); e < a; e++) n[e] = r[e]; return n; }
function _iterableToArrayLimit(r, l) { var t = null == r ? null : "undefined" != typeof Symbol && r[Symbol.iterator] || r["@@iterator"]; if (null != t) { var e, n, i, u, a = [], f = !0, o = !1; try { if (i = (t = t.call(r)).next, 0 === l) { if (Object(t) !== t) return; f = !1; } else for (; !(f = (e = i.call(t)).done) && (a.push(e.value), a.length !== l); f = !0); } catch (r) { o = !0, n = r; } finally { try { if (!f && null != t["return"] && (u = t["return"](), Object(u) !== u)) return; } finally { if (o) throw n; } } return a; } }
function _arrayWithHoles(r) { if (Array.isArray(r)) return r; }
function _typeof(o) { "@babel/helpers - typeof"; return _typeof = "function" == typeof Symbol && "symbol" == typeof Symbol.iterator ? function (o) { return typeof o; } : function (o) { return o && "function" == typeof Symbol && o.constructor === Symbol && o !== Symbol.prototype ? "symbol" : typeof o; }, _typeof(o); }
var ShortcodeSerializer = {
  serialize: function serialize(shortcodes) {
    var _this = this;
    if (!Array.isArray(shortcodes)) {
      return '';
    }
    return shortcodes.map(function (sc) {
      return _this.serializeOne(sc);
    }).join('\n\n');
  },
  serializeOne: function serializeOne(shortcode) {
    if (!shortcode || !shortcode.name) {
      return '';
    }
    var output = '[' + shortcode.name;
    if (shortcode.attributes && _typeof(shortcode.attributes) === 'object') {
      for (var _i = 0, _Object$entries = Object.entries(shortcode.attributes); _i < _Object$entries.length; _i++) {
        var _Object$entries$_i = _slicedToArray(_Object$entries[_i], 2),
          key = _Object$entries$_i[0],
          value = _Object$entries$_i[1];
        if (value !== null && value !== undefined && value !== '') {
          var escapedValue = this.escapeAttribute(value);
          output += " ".concat(key, "=\"").concat(escapedValue, "\"");
        }
      }
    }
    output += ']';
    if (shortcode.content) {
      output += shortcode.content;
    }
    output += '[/' + shortcode.name + ']';
    return output;
  },
  escapeAttribute: function escapeAttribute(value) {
    if (typeof value !== 'string') {
      value = String(value);
    }
    return value.replace(/\\/g, '\\\\').replace(/"/g, '\\"');
  },
  parse: function parse(shortcodeString) {
    var _this2 = this;
    var pattern = /\[(\w+)([^\]]*?)(?:\s*\/\]|\]([^]*?)\[\/\1\])/g;
    var matches = _toConsumableArray(shortcodeString.matchAll(pattern));
    return matches.map(function (match, index) {
      var name = match[1];
      var attributesString = match[2] || '';
      var content = match[3] || '';
      var isSelfClosing = match[0].endsWith('/]');
      return {
        id: 'sc_parsed_' + Date.now() + '_' + index,
        name: name,
        attributes: _this2.parseAttributes(attributesString),
        content: content,
        isSelfClosing: isSelfClosing,
        position: index,
        raw: match[0]
      };
    });
  },
  parseAttributes: function parseAttributes(attributesString) {
    var attributes = {};
    if (!attributesString || !attributesString.trim()) {
      return attributes;
    }

    // Pattern that handles escaped quotes within attribute values
    // (?:[^\\"]|\\.)* matches: any char except \ or ", OR backslash followed by any char (escaped sequence)
    var pattern = /(\w+)\s*=\s*(?:"((?:[^\\"]|\\.)*)"|'((?:[^\\']|\\.)*)')/g;
    var match;
    while ((match = pattern.exec(attributesString)) !== null) {
      var key = match[1];
      var value = match[2] || match[3] || '';
      // Unescape the value after extraction
      attributes[key] = this.unescapeAttribute(value);
    }
    return attributes;
  },
  unescapeAttribute: function unescapeAttribute(value) {
    if (typeof value !== 'string') {
      return value;
    }

    // Unescape in reverse order: quotes first, then backslashes
    return value.replace(/\\"/g, '"').replace(/\\\\/g, '\\');
  },
  validate: function validate(shortcodeString) {
    var errors = [];
    var openBrackets = (shortcodeString.match(/\[/g) || []).length;
    var closeBrackets = (shortcodeString.match(/\]/g) || []).length;
    if (openBrackets !== closeBrackets) {
      errors.push('Mismatched brackets');
    }
    var pattern = /\[(\w+)(?:[^\]]*?)(?:\s*\/\]|\]([^]*?)\[\/\1\])/g;
    var matches = _toConsumableArray(shortcodeString.matchAll(pattern));
    var allShortcodes = shortcodeString.match(/\[\w+/g) || [];
    if (matches.length * 2 < allShortcodes.length) {
      errors.push('Possible unclosed shortcodes');
    }
    return {
      valid: errors.length === 0,
      errors: errors
    };
  }
};
window.ShortcodeSerializer = ShortcodeSerializer;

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
/************************************************************************/
/******/ 	/* webpack/runtime/compat get default export */
/******/ 	(() => {
/******/ 		// getDefaultExport function for compatibility with non-harmony modules
/******/ 		__webpack_require__.n = (module) => {
/******/ 			var getter = module && module.__esModule ?
/******/ 				() => (module['default']) :
/******/ 				() => (module);
/******/ 			__webpack_require__.d(getter, { a: getter });
/******/ 			return getter;
/******/ 		};
/******/ 	})();
/******/ 	
/******/ 	/* webpack/runtime/define property getters */
/******/ 	(() => {
/******/ 		// define getter functions for harmony exports
/******/ 		__webpack_require__.d = (exports, definition) => {
/******/ 			for(var key in definition) {
/******/ 				if(__webpack_require__.o(definition, key) && !__webpack_require__.o(exports, key)) {
/******/ 					Object.defineProperty(exports, key, { enumerable: true, get: definition[key] });
/******/ 				}
/******/ 			}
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
/************************************************************************/
var __webpack_exports__ = {};
// This entry needs to be wrapped in an IIFE because it needs to be in strict mode.
(() => {
"use strict";
/*!***************************************************************!*\
  !*** ./platform/packages/page/resources/js/visual-builder.js ***!
  \***************************************************************/
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _visual_builder_utils_postmessage_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./visual-builder/utils/postmessage.js */ "./platform/packages/page/resources/js/visual-builder/utils/postmessage.js");
/* harmony import */ var _visual_builder_utils_postmessage_js__WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(_visual_builder_utils_postmessage_js__WEBPACK_IMPORTED_MODULE_0__);
/* harmony import */ var _visual_builder_utils_inject_edit_icons_js__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./visual-builder/utils/inject-edit-icons.js */ "./platform/packages/page/resources/js/visual-builder/utils/inject-edit-icons.js");
/* harmony import */ var _visual_builder_utils_inject_edit_icons_js__WEBPACK_IMPORTED_MODULE_1___default = /*#__PURE__*/__webpack_require__.n(_visual_builder_utils_inject_edit_icons_js__WEBPACK_IMPORTED_MODULE_1__);
/* harmony import */ var _visual_builder_utils_shortcode_serializer_js__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ./visual-builder/utils/shortcode-serializer.js */ "./platform/packages/page/resources/js/visual-builder/utils/shortcode-serializer.js");
/* harmony import */ var _visual_builder_utils_shortcode_serializer_js__WEBPACK_IMPORTED_MODULE_2___default = /*#__PURE__*/__webpack_require__.n(_visual_builder_utils_shortcode_serializer_js__WEBPACK_IMPORTED_MODULE_2__);
/* harmony import */ var _visual_builder_history_manager_js__WEBPACK_IMPORTED_MODULE_3__ = __webpack_require__(/*! ./visual-builder/history-manager.js */ "./platform/packages/page/resources/js/visual-builder/history-manager.js");
/* harmony import */ var _visual_builder_history_manager_js__WEBPACK_IMPORTED_MODULE_3___default = /*#__PURE__*/__webpack_require__.n(_visual_builder_history_manager_js__WEBPACK_IMPORTED_MODULE_3__);
/* harmony import */ var _visual_builder_state_js__WEBPACK_IMPORTED_MODULE_4__ = __webpack_require__(/*! ./visual-builder/state.js */ "./platform/packages/page/resources/js/visual-builder/state.js");
/* harmony import */ var _visual_builder_state_js__WEBPACK_IMPORTED_MODULE_4___default = /*#__PURE__*/__webpack_require__.n(_visual_builder_state_js__WEBPACK_IMPORTED_MODULE_4__);
/* harmony import */ var _visual_builder_context_menu_js__WEBPACK_IMPORTED_MODULE_5__ = __webpack_require__(/*! ./visual-builder/context-menu.js */ "./platform/packages/page/resources/js/visual-builder/context-menu.js");
/* harmony import */ var _visual_builder_context_menu_js__WEBPACK_IMPORTED_MODULE_5___default = /*#__PURE__*/__webpack_require__.n(_visual_builder_context_menu_js__WEBPACK_IMPORTED_MODULE_5__);
/* harmony import */ var _visual_builder_shortcode_list_js__WEBPACK_IMPORTED_MODULE_6__ = __webpack_require__(/*! ./visual-builder/shortcode-list.js */ "./platform/packages/page/resources/js/visual-builder/shortcode-list.js");
/* harmony import */ var _visual_builder_shortcode_list_js__WEBPACK_IMPORTED_MODULE_6___default = /*#__PURE__*/__webpack_require__.n(_visual_builder_shortcode_list_js__WEBPACK_IMPORTED_MODULE_6__);
/* harmony import */ var _visual_builder_edit_panel_js__WEBPACK_IMPORTED_MODULE_7__ = __webpack_require__(/*! ./visual-builder/edit-panel.js */ "./platform/packages/page/resources/js/visual-builder/edit-panel.js");
/* harmony import */ var _visual_builder_edit_panel_js__WEBPACK_IMPORTED_MODULE_7___default = /*#__PURE__*/__webpack_require__.n(_visual_builder_edit_panel_js__WEBPACK_IMPORTED_MODULE_7__);
/* harmony import */ var _visual_builder_add_modal_js__WEBPACK_IMPORTED_MODULE_8__ = __webpack_require__(/*! ./visual-builder/add-modal.js */ "./platform/packages/page/resources/js/visual-builder/add-modal.js");
/* harmony import */ var _visual_builder_add_modal_js__WEBPACK_IMPORTED_MODULE_8___default = /*#__PURE__*/__webpack_require__.n(_visual_builder_add_modal_js__WEBPACK_IMPORTED_MODULE_8__);
/* harmony import */ var _visual_builder_preview_iframe_js__WEBPACK_IMPORTED_MODULE_9__ = __webpack_require__(/*! ./visual-builder/preview-iframe.js */ "./platform/packages/page/resources/js/visual-builder/preview-iframe.js");
/* harmony import */ var _visual_builder_preview_iframe_js__WEBPACK_IMPORTED_MODULE_9___default = /*#__PURE__*/__webpack_require__.n(_visual_builder_preview_iframe_js__WEBPACK_IMPORTED_MODULE_9__);
/* harmony import */ var _visual_builder_app_js__WEBPACK_IMPORTED_MODULE_10__ = __webpack_require__(/*! ./visual-builder/app.js */ "./platform/packages/page/resources/js/visual-builder/app.js");
/* harmony import */ var _visual_builder_app_js__WEBPACK_IMPORTED_MODULE_10___default = /*#__PURE__*/__webpack_require__.n(_visual_builder_app_js__WEBPACK_IMPORTED_MODULE_10__);











$(document).ready(function () {
  if (window.visualBuilderData) {
    VisualBuilderApp.init();
  }
});
})();

/******/ })()
;