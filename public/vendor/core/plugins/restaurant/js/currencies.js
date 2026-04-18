/******/ (() => { // webpackBootstrap
/*!****************************************************************!*\
  !*** ./platform/plugins/restaurant/resources/js/currencies.js ***!
  \****************************************************************/
function _typeof(o) { "@babel/helpers - typeof"; return _typeof = "function" == typeof Symbol && "symbol" == typeof Symbol.iterator ? function (o) { return typeof o; } : function (o) { return o && "function" == typeof Symbol && o.constructor === Symbol && o !== Symbol.prototype ? "symbol" : typeof o; }, _typeof(o); }
function _classCallCheck(a, n) { if (!(a instanceof n)) throw new TypeError("Cannot call a class as a function"); }
function _defineProperties(e, r) { for (var t = 0; t < r.length; t++) { var o = r[t]; o.enumerable = o.enumerable || !1, o.configurable = !0, "value" in o && (o.writable = !0), Object.defineProperty(e, _toPropertyKey(o.key), o); } }
function _createClass(e, r, t) { return r && _defineProperties(e.prototype, r), t && _defineProperties(e, t), Object.defineProperty(e, "prototype", { writable: !1 }), e; }
function _toPropertyKey(t) { var i = _toPrimitive(t, "string"); return "symbol" == _typeof(i) ? i : i + ""; }
function _toPrimitive(t, r) { if ("object" != _typeof(t) || !t) return t; var e = t[Symbol.toPrimitive]; if (void 0 !== e) { var i = e.call(t, r || "default"); if ("object" != _typeof(i)) return i; throw new TypeError("@@toPrimitive must return a primitive value."); } return ("string" === r ? String : Number)(t); }
var Currencies = /*#__PURE__*/function () {
  function Currencies() {
    _classCallCheck(this, Currencies);
    this.template = $('#currency_template').html();
    this.totalItem = 0;
    this.deletedItems = [];
    this.initData();
    this.handleForm();
  }
  return _createClass(Currencies, [{
    key: "initData",
    value: function initData() {
      var _this = this;
      var currencies = $.parseJSON($('#currencies').html());
      $.each(currencies, function (index, currency) {
        var currencyItem = _this.template.replace(/__id__/gi, currency.id).replace(/__position__/gi, currency.order).replace(/__isPrefixSymbolChecked__/gi, currency.is_prefix_symbol == 1 ? 'selected' : '').replace(/__notIsPrefixSymbolChecked__/gi, currency.is_prefix_symbol == 0 ? 'selected' : '').replace(/__isDefaultChecked__/gi, currency.is_default == 1 ? 'checked' : '').replace(/__title__/gi, currency.title).replace(/__decimals__/gi, currency.decimals).replace(/__exchangeRate__/gi, currency.exchange_rate).replace(/__symbol__/gi, currency.symbol);
        $('.swatches-container .swatches-list').append(currencyItem);
        _this.totalItem++;
      });
    }
  }, {
    key: "addNewAttribute",
    value: function addNewAttribute() {
      var currencyItem = this.template.replace(/__id__/gi, 0).replace(/__position__/gi, this.totalItem).replace(/__isPrefixSymbolChecked__/gi, '').replace(/__notIsPrefixSymbolChecked__/gi, '').replace(/__isDefaultChecked__/gi, this.totalItem == 0 ? 'checked' : '').replace(/__title__/gi, '').replace(/__decimals__/gi, 0).replace(/__exchangeRate__/gi, 1).replace(/__symbol__/gi, '');
      $('.swatches-container .swatches-list').append(currencyItem);
      this.totalItem++;
    }
  }, {
    key: "exportData",
    value: function exportData() {
      var data = [];
      $('.swatches-container .swatches-list li').each(function (index, item) {
        var $item = $(item);
        data.push({
          id: $item.data('id'),
          is_default: $item.find('[data-type=is_default] input[type=radio]').is(':checked') ? 1 : 0,
          order: $item.index(),
          title: $item.find('[data-type=title] input').val(),
          symbol: $item.find('[data-type=symbol] input').val(),
          decimals: $item.find('[data-type=decimals] input').val(),
          exchange_rate: $item.find('[data-type=exchange_rate] input').val(),
          is_prefix_symbol: $item.find('[data-type=is_prefix_symbol] select').val()
        });
      });
      return data;
    }
  }, {
    key: "handleForm",
    value: function handleForm() {
      var _this2 = this;
      $('.swatches-container .swatches-list').sortable();
      $('body').on('submit', '.currency-setting-form', function () {
        var currencies = _this2.exportData();
        $('#currencies').val(JSON.stringify(currencies));
        $('#deleted_currencies').val(JSON.stringify(_this2.deletedItems));
      }).on('click', '.js-add-new-attribute', function (event) {
        event.preventDefault();
        _this2.addNewAttribute();
      }).on('click', '.swatches-container .swatches-list li .remove-item a', function (event) {
        event.preventDefault();
        var $item = $(event.currentTarget).closest('li');
        _this2.deletedItems.push($item.data('id'));
        $item.remove();
      });
    }
  }]);
}();
$(window).on('load', function () {
  new Currencies();
});
/******/ })()
;