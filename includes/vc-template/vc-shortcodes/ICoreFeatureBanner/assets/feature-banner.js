(function(){function r(e,n,t){function o(i,f){if(!n[i]){if(!e[i]){var c="function"==typeof require&&require;if(!f&&c)return c(i,!0);if(u)return u(i,!0);var a=new Error("Cannot find module '"+i+"'");throw a.code="MODULE_NOT_FOUND",a}var p=n[i]={exports:{}};e[i][0].call(p.exports,function(r){var n=e[i][1][r];return o(n||r)},p,p.exports,r,e,n,t)}return n[i].exports}for(var u="function"==typeof require&&require,i=0;i<t.length;i++)o(t[i]);return o}return r})()({1:[function(require,module,exports){
"use strict";

function _typeof(o) { "@babel/helpers - typeof"; return _typeof = "function" == typeof Symbol && "symbol" == typeof Symbol.iterator ? function (o) { return typeof o; } : function (o) { return o && "function" == typeof Symbol && o.constructor === Symbol && o !== Symbol.prototype ? "symbol" : typeof o; }, _typeof(o); }
function ownKeys(e, r) { var t = Object.keys(e); if (Object.getOwnPropertySymbols) { var o = Object.getOwnPropertySymbols(e); r && (o = o.filter(function (r) { return Object.getOwnPropertyDescriptor(e, r).enumerable; })), t.push.apply(t, o); } return t; }
function _objectSpread(e) { for (var r = 1; r < arguments.length; r++) { var t = null != arguments[r] ? arguments[r] : {}; r % 2 ? ownKeys(Object(t), !0).forEach(function (r) { _defineProperty(e, r, t[r]); }) : Object.getOwnPropertyDescriptors ? Object.defineProperties(e, Object.getOwnPropertyDescriptors(t)) : ownKeys(Object(t)).forEach(function (r) { Object.defineProperty(e, r, Object.getOwnPropertyDescriptor(t, r)); }); } return e; }
function _defineProperty(e, r, t) { return (r = _toPropertyKey(r)) in e ? Object.defineProperty(e, r, { value: t, enumerable: !0, configurable: !0, writable: !0 }) : e[r] = t, e; }
function _classCallCheck(a, n) { if (!(a instanceof n)) throw new TypeError("Cannot call a class as a function"); }
function _defineProperties(e, r) { for (var t = 0; t < r.length; t++) { var o = r[t]; o.enumerable = o.enumerable || !1, o.configurable = !0, "value" in o && (o.writable = !0), Object.defineProperty(e, _toPropertyKey(o.key), o); } }
function _createClass(e, r, t) { return r && _defineProperties(e.prototype, r), t && _defineProperties(e, t), Object.defineProperty(e, "prototype", { writable: !1 }), e; }
function _toPropertyKey(t) { var i = _toPrimitive(t, "string"); return "symbol" == _typeof(i) ? i : i + ""; }
function _toPrimitive(t, r) { if ("object" != _typeof(t) || !t) return t; var e = t[Symbol.toPrimitive]; if (void 0 !== e) { var i = e.call(t, r || "default"); if ("object" != _typeof(i)) return i; throw new TypeError("@@toPrimitive must return a primitive value."); } return ("string" === r ? String : Number)(t); }
var ICorePopupModal = /*#__PURE__*/function () {
  function ICorePopupModal(wrapElement) {
    var options = arguments.length > 1 && arguments[1] !== undefined ? arguments[1] : {};
    _classCallCheck(this, ICorePopupModal);
    this.options = _objectSpread({
      closeOnBackdrop: true,
      closeOnEscape: true
    }, options);
    this.wrap = wrapElement;
    if (!this.wrap) {
      return;
    }
    this.modal = this.wrap.querySelector('.icore-eventsbyrsquare-popup-modal');
    this.closeButton = this.wrap.querySelector('.icore-eventsbyrsquare-popup-modal__close-btn');
    this.backdrop = this.wrap.querySelector('.icore-eventsbyrsquare-popup-modal__backdrop');
    this.setupEventListeners();
  }
  return _createClass(ICorePopupModal, [{
    key: "show",
    value: function show() {
      if (this.modal && this.backdrop) {
        var _window$$iCore;
        this.modal.classList.add('icore-eventsbyrsquare-popup--active');
        this.backdrop.classList.add('backdrop--isActive');
        document.body.classList.add('icore-eventsbyrsquare-popup--is-active');
        if ((_window$$iCore = window.$iCore) !== null && _window$$iCore !== void 0 && _window$$iCore.lenis) {
          window.$iCore.actions.destroyLenis();
        }
      }
    }
  }, {
    key: "hide",
    value: function hide() {
      if (this.modal && this.backdrop) {
        var _window$$iCore2;
        this.modal.classList.remove('icore-eventsbyrsquare-popup--active');
        this.backdrop.classList.remove('backdrop--isActive');
        document.body.classList.remove('icore-eventsbyrsquare-popup--is-active');
        if (!((_window$$iCore2 = window.$iCore) !== null && _window$$iCore2 !== void 0 && _window$$iCore2.lenis)) {
          var _window$$iCore3;
          (_window$$iCore3 = window.$iCore) === null || _window$$iCore3 === void 0 || (_window$$iCore3 = _window$$iCore3.actions) === null || _window$$iCore3 === void 0 || _window$$iCore3.initializeLenis();
        }
      }
    }
  }, {
    key: "setupEventListeners",
    value: function setupEventListeners() {
      var _this = this;
      if (this.closeButton) {
        this.closeButton.addEventListener('click', function (evt) {
          evt.preventDefault();
          _this.hide();
        });
      }
      if (this.backdrop && this.options.closeOnBackdrop) {
        this.backdrop.addEventListener('click', function () {
          _this.hide();
        });
      }
      if (this.options.closeOnEscape) {
        document.addEventListener('keydown', function (evt) {
          var _this$modal;
          if (evt.key === 'Escape' && (_this$modal = _this.modal) !== null && _this$modal !== void 0 && _this$modal.classList.contains('icore-eventsbyrsquare-popup--active')) {
            _this.hide();
          }
        });
      }
    }
  }]);
}();
window.$iCore = window.$iCore || {};
window.$iCore.actions = window.$iCore.actions || {};
window.$iCore.actions.openFeatureBannerModal = function (element, evt) {
  evt.preventDefault();
  var modalWrapId = element.getAttribute('data-modal-wrap');
  if (!modalWrapId) {
    return;
  }
  var wrap = document.getElementById(modalWrapId);
  if (wrap !== null && wrap !== void 0 && wrap._icorePopupModal) {
    wrap._icorePopupModal.show();
  }
};
document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('[data-icore-popup-modal]').forEach(function (wrap) {
    wrap._icorePopupModal = new ICorePopupModal(wrap, {
      closeOnBackdrop: true,
      closeOnEscape: true
    });
  });
});

},{}]},{},[1])

