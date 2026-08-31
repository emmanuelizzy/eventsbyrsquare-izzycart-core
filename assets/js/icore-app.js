(function(){function r(e,n,t){function o(i,f){if(!n[i]){if(!e[i]){var c="function"==typeof require&&require;if(!f&&c)return c(i,!0);if(u)return u(i,!0);var a=new Error("Cannot find module '"+i+"'");throw a.code="MODULE_NOT_FOUND",a}var p=n[i]={exports:{}};e[i][0].call(p.exports,function(r){var n=e[i][1][r];return o(n||r)},p,p.exports,r,e,n,t)}return n[i].exports}for(var u="function"==typeof require&&require,i=0;i<t.length;i++)o(t[i]);return o}return r})()({1:[function(require,module,exports){
"use strict";

Object.defineProperty(exports, "__esModule", {
  value: true
});
exports.default = void 0;
function _typeof(o) { "@babel/helpers - typeof"; return _typeof = "function" == typeof Symbol && "symbol" == typeof Symbol.iterator ? function (o) { return typeof o; } : function (o) { return o && "function" == typeof Symbol && o.constructor === Symbol && o !== Symbol.prototype ? "symbol" : typeof o; }, _typeof(o); }
function _classCallCheck(a, n) { if (!(a instanceof n)) throw new TypeError("Cannot call a class as a function"); }
function _defineProperties(e, r) { for (var t = 0; t < r.length; t++) { var o = r[t]; o.enumerable = o.enumerable || !1, o.configurable = !0, "value" in o && (o.writable = !0), Object.defineProperty(e, _toPropertyKey(o.key), o); } }
function _createClass(e, r, t) { return r && _defineProperties(e.prototype, r), t && _defineProperties(e, t), Object.defineProperty(e, "prototype", { writable: !1 }), e; }
function _defineProperty(e, r, t) { return (r = _toPropertyKey(r)) in e ? Object.defineProperty(e, r, { value: t, enumerable: !0, configurable: !0, writable: !0 }) : e[r] = t, e; }
function _toPropertyKey(t) { var i = _toPrimitive(t, "string"); return "symbol" == _typeof(i) ? i : i + ""; }
function _toPrimitive(t, r) { if ("object" != _typeof(t) || !t) return t; var e = t[Symbol.toPrimitive]; if (void 0 !== e) { var i = e.call(t, r || "default"); if ("object" != _typeof(i)) return i; throw new TypeError("@@toPrimitive must return a primitive value."); } return ("string" === r ? String : Number)(t); }
var ICoreMarqueeScroller = /*#__PURE__*/function () {
  function ICoreMarqueeScroller(elementId) {
    var _this = this;
    _classCallCheck(this, ICoreMarqueeScroller);
    _defineProperty(this, "elementId", null);
    _defineProperty(this, "marqueeContainer", null);
    _defineProperty(this, "addAnimation", function () {
      _this.marqueeContainer.setAttribute('data-animated', true);
      var scrollerInner = _this.marqueeContainer.querySelector('.izzycart-marquee-scroller__inner');
      var scrollerInnerChildren = Array.from(scrollerInner.children);
      scrollerInnerChildren.forEach(function (item) {
        var dupItem = item.cloneNode(true);
        dupItem.setAttribute('aria-hidden', true);
        scrollerInner.appendChild(dupItem);
      });
    });
    // Not used currently but can be useful for future features
    _defineProperty(this, "addHoverEvents", function () {
      _this.marqueeContainer.addEventListener('mouseenter', _this.pauseAnimation);
      _this.marqueeContainer.addEventListener('mouseleave', _this.resumeAnimation);
    });
    this.elementId = elementId;
    this.marqueeInstance = null;
    this.init();
  }
  return _createClass(ICoreMarqueeScroller, [{
    key: "init",
    value: function init() {
      this.marqueeContainer = document.getElementById(this.elementId);
      if (!this.marqueeContainer) {
        return new Error('No marquee container element found');
      }
      if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
        if (this.marqueeContainer.classList.contains('izzycart-marquee-scroller--fadeEdges')) {
          this.marqueeContainer.classList.remove('izzycart-marquee-scroller--fadeEdges');
        }
        return;
      }
      this.addAnimation();
    }
  }]);
}();
var _default = exports.default = ICoreMarqueeScroller;

},{}],2:[function(require,module,exports){
"use strict";

function _typeof(o) { "@babel/helpers - typeof"; return _typeof = "function" == typeof Symbol && "symbol" == typeof Symbol.iterator ? function (o) { return typeof o; } : function (o) { return o && "function" == typeof Symbol && o.constructor === Symbol && o !== Symbol.prototype ? "symbol" : typeof o; }, _typeof(o); }
Object.defineProperty(exports, "__esModule", {
  value: true
});
exports.default = void 0;
function _classCallCheck(a, n) { if (!(a instanceof n)) throw new TypeError("Cannot call a class as a function"); }
function _defineProperties(e, r) { for (var t = 0; t < r.length; t++) { var o = r[t]; o.enumerable = o.enumerable || !1, o.configurable = !0, "value" in o && (o.writable = !0), Object.defineProperty(e, _toPropertyKey(o.key), o); } }
function _createClass(e, r, t) { return r && _defineProperties(e.prototype, r), t && _defineProperties(e, t), Object.defineProperty(e, "prototype", { writable: !1 }), e; }
function _classPrivateMethodInitSpec(e, a) { _checkPrivateRedeclaration(e, a), a.add(e); }
function _checkPrivateRedeclaration(e, t) { if (t.has(e)) throw new TypeError("Cannot initialize the same private elements twice on an object"); }
function _defineProperty(e, r, t) { return (r = _toPropertyKey(r)) in e ? Object.defineProperty(e, r, { value: t, enumerable: !0, configurable: !0, writable: !0 }) : e[r] = t, e; }
function _toPropertyKey(t) { var i = _toPrimitive(t, "string"); return "symbol" == _typeof(i) ? i : i + ""; }
function _toPrimitive(t, r) { if ("object" != _typeof(t) || !t) return t; var e = t[Symbol.toPrimitive]; if (void 0 !== e) { var i = e.call(t, r || "default"); if ("object" != _typeof(i)) return i; throw new TypeError("@@toPrimitive must return a primitive value."); } return ("string" === r ? String : Number)(t); }
function _assertClassBrand(e, t, n) { if ("function" == typeof e ? e === t : e.has(t)) return arguments.length < 3 ? t : n; throw new TypeError("Private element is not present on this object"); }
var _ICoreMiniSearchWidget_brand = /*#__PURE__*/new WeakSet();
var ICoreMiniSearchWidget = /*#__PURE__*/function () {
  function ICoreMiniSearchWidget(element) {
    var options = arguments.length > 1 && arguments[1] !== undefined ? arguments[1] : {};
    _classCallCheck(this, ICoreMiniSearchWidget);
    _classPrivateMethodInitSpec(this, _ICoreMiniSearchWidget_brand);
    _defineProperty(this, "options", {});
    _defineProperty(this, "triggerButton", null);
    _defineProperty(this, "templateElement", null);
    _defineProperty(this, "eventHandler", {});
    _defineProperty(this, "closeButton", null);
    this.triggerButton = element;
    this.options = options;
    this.templateElement = document.getElementById(this.triggerButton.dataset.temp);
    this.closeButton = this.templateElement.querySelector('.icore-mini-widget-search-close');
    this.eventHandler = {
      escapeKey: this.onEscapeKey.bind(this),
      closeButtonClick: this.onCloseButtonClick.bind(this)
    };
    _assertClassBrand(_ICoreMiniSearchWidget_brand, this, _initEvents).call(this);
  }
  return _createClass(ICoreMiniSearchWidget, [{
    key: "onCloseButtonClick",
    value: function onCloseButtonClick(evt) {
      evt.preventDefault();
      this.close();
    }
  }, {
    key: "onEscapeKey",
    value: function onEscapeKey(evt) {
      if (evt.key === 'Escape') {
        this.close();
      }
    }
  }, {
    key: "open",
    value: function open() {
      window.$iCore.actions.destroyLenis();
      this.templateElement.classList.add('is--active');
      document.body.classList.add('icore-mini-search-opened');
    }
  }, {
    key: "close",
    value: function close() {
      this.templateElement.classList.remove('is--active');
      document.body.classList.remove('icore-mini-search-opened');
      window.$iCore.actions.initializeLenis();
    }
  }, {
    key: "destroy",
    value: function destroy() {
      document.removeEventListener('keydown', this.eventHandler.escapeKey);
      this.closeButton.removeEventListener('click', this.eventHandler.closeButtonClick);
    }
  }]);
}();
function _initEvents() {
  this.closeButton.addEventListener('click', this.eventHandler.closeButtonClick);
  document.addEventListener('keydown', this.eventHandler.escapeKey);
}
var _default = exports.default = ICoreMiniSearchWidget;

},{}],3:[function(require,module,exports){
"use strict";

function _typeof(o) { "@babel/helpers - typeof"; return _typeof = "function" == typeof Symbol && "symbol" == typeof Symbol.iterator ? function (o) { return typeof o; } : function (o) { return o && "function" == typeof Symbol && o.constructor === Symbol && o !== Symbol.prototype ? "symbol" : typeof o; }, _typeof(o); }
Object.defineProperty(exports, "__esModule", {
  value: true
});
exports.default = void 0;
function ownKeys(e, r) { var t = Object.keys(e); if (Object.getOwnPropertySymbols) { var o = Object.getOwnPropertySymbols(e); r && (o = o.filter(function (r) { return Object.getOwnPropertyDescriptor(e, r).enumerable; })), t.push.apply(t, o); } return t; }
function _objectSpread(e) { for (var r = 1; r < arguments.length; r++) { var t = null != arguments[r] ? arguments[r] : {}; r % 2 ? ownKeys(Object(t), !0).forEach(function (r) { _defineProperty(e, r, t[r]); }) : Object.getOwnPropertyDescriptors ? Object.defineProperties(e, Object.getOwnPropertyDescriptors(t)) : ownKeys(Object(t)).forEach(function (r) { Object.defineProperty(e, r, Object.getOwnPropertyDescriptor(t, r)); }); } return e; }
function _classCallCheck(a, n) { if (!(a instanceof n)) throw new TypeError("Cannot call a class as a function"); }
function _defineProperties(e, r) { for (var t = 0; t < r.length; t++) { var o = r[t]; o.enumerable = o.enumerable || !1, o.configurable = !0, "value" in o && (o.writable = !0), Object.defineProperty(e, _toPropertyKey(o.key), o); } }
function _createClass(e, r, t) { return r && _defineProperties(e.prototype, r), t && _defineProperties(e, t), Object.defineProperty(e, "prototype", { writable: !1 }), e; }
function _classPrivateMethodInitSpec(e, a) { _checkPrivateRedeclaration(e, a), a.add(e); }
function _checkPrivateRedeclaration(e, t) { if (t.has(e)) throw new TypeError("Cannot initialize the same private elements twice on an object"); }
function _defineProperty(e, r, t) { return (r = _toPropertyKey(r)) in e ? Object.defineProperty(e, r, { value: t, enumerable: !0, configurable: !0, writable: !0 }) : e[r] = t, e; }
function _toPropertyKey(t) { var i = _toPrimitive(t, "string"); return "symbol" == _typeof(i) ? i : i + ""; }
function _toPrimitive(t, r) { if ("object" != _typeof(t) || !t) return t; var e = t[Symbol.toPrimitive]; if (void 0 !== e) { var i = e.call(t, r || "default"); if ("object" != _typeof(i)) return i; throw new TypeError("@@toPrimitive must return a primitive value."); } return ("string" === r ? String : Number)(t); }
function _assertClassBrand(e, t, n) { if ("function" == typeof e ? e === t : e.has(t)) return arguments.length < 3 ? t : n; throw new TypeError("Private element is not present on this object"); }
var _ThankYouModal_brand = /*#__PURE__*/new WeakSet();
var ThankYouModal = exports.default = /*#__PURE__*/function () {
  function ThankYouModal(element) {
    var options = arguments.length > 1 && arguments[1] !== undefined ? arguments[1] : {};
    _classCallCheck(this, ThankYouModal);
    _classPrivateMethodInitSpec(this, _ThankYouModal_brand);
    _defineProperty(this, "options", {
      closeOnBackdrop: false,
      closeOnEscape: false
    });
    this.element = element;
    this.options = _objectSpread(_objectSpread({}, this.options), options);
    this.closeButton = this.element.querySelector('.icore-eventsbyrsquare-thankyou-popup-modal__close-btn');
    this.backdrop = this.element.querySelector('.icore-eventsbyrsquare-thankyou-popup-modal__backdrop');
    this.modal = this.element.querySelector('.icore-eventsbyrsquare-thankyou-popup-modal');
    _assertClassBrand(_ThankYouModal_brand, this, _setupEventListeners).call(this);
  }
  return _createClass(ThankYouModal, [{
    key: "show",
    value: function show() {
      if (this.modal && this.backdrop) {
        this.modal.classList.add('icore-eventsbyrsquare-thankyou-popup--active');
        this.backdrop.classList.add('backdrop--isActive');
        document.body.classList.add('icore-eventsbyrsquare-thankyou-popup--is-active');
        if (window.$iCore.lenis) {
          window.$iCore.actions.destroyLenis();
        }
      }
    }
  }, {
    key: "hide",
    value: function hide() {
      if (this.modal && this.backdrop) {
        this.modal.classList.remove('icore-eventsbyrsquare-thankyou-popup--active');
        this.backdrop.classList.remove('backdrop--isActive');
        document.body.classList.remove('icore-eventsbyrsquare-thankyou-popup--is-active');
        if (!window.$iCore.lenis) {
          window.$iCore.actions.initializeLenis();
        }
      }
    }
  }]);
}();
function _setupEventListeners() {
  var _this = this;
  if (this.closeButton) {
    this.closeButton.addEventListener('click', this.hide.bind(this));
  }
  if (this.backdrop && this.options.closeOnBackdrop) {
    this.backdrop.addEventListener('click', this.hide.bind(this));
  }
  if (this.options.closeOnEscape) {
    document.addEventListener('keydown', function (evt) {
      if (evt.key === 'Escape') {
        _this.hide();
      }
    });
  }
  var triggers = document.querySelectorAll('.icore-eventsbyrsquare-thankyou-modal-trigger');
  if (triggers.length) {
    triggers.forEach(function (trigger) {
      trigger.addEventListener('click', function (evt) {
        evt.preventDefault();
        _this.show();
      });
    });
  }
}

},{}],4:[function(require,module,exports){
"use strict";

function _typeof(o) { "@babel/helpers - typeof"; return _typeof = "function" == typeof Symbol && "symbol" == typeof Symbol.iterator ? function (o) { return typeof o; } : function (o) { return o && "function" == typeof Symbol && o.constructor === Symbol && o !== Symbol.prototype ? "symbol" : typeof o; }, _typeof(o); }
Object.defineProperty(exports, "__esModule", {
  value: true
});
exports.default = void 0;
var _ThankYouModal = _interopRequireDefault(require("./ThankYouModal"));
function _interopRequireDefault(e) { return e && e.__esModule ? e : { default: e }; }
function _classCallCheck(a, n) { if (!(a instanceof n)) throw new TypeError("Cannot call a class as a function"); }
function _defineProperties(e, r) { for (var t = 0; t < r.length; t++) { var o = r[t]; o.enumerable = o.enumerable || !1, o.configurable = !0, "value" in o && (o.writable = !0), Object.defineProperty(e, _toPropertyKey(o.key), o); } }
function _createClass(e, r, t) { return r && _defineProperties(e.prototype, r), t && _defineProperties(e, t), Object.defineProperty(e, "prototype", { writable: !1 }), e; }
function _classPrivateMethodInitSpec(e, a) { _checkPrivateRedeclaration(e, a), a.add(e); }
function _checkPrivateRedeclaration(e, t) { if (t.has(e)) throw new TypeError("Cannot initialize the same private elements twice on an object"); }
function _defineProperty(e, r, t) { return (r = _toPropertyKey(r)) in e ? Object.defineProperty(e, r, { value: t, enumerable: !0, configurable: !0, writable: !0 }) : e[r] = t, e; }
function _toPropertyKey(t) { var i = _toPrimitive(t, "string"); return "symbol" == _typeof(i) ? i : i + ""; }
function _toPrimitive(t, r) { if ("object" != _typeof(t) || !t) return t; var e = t[Symbol.toPrimitive]; if (void 0 !== e) { var i = e.call(t, r || "default"); if ("object" != _typeof(i)) return i; throw new TypeError("@@toPrimitive must return a primitive value."); } return ("string" === r ? String : Number)(t); }
function _assertClassBrand(e, t, n) { if ("function" == typeof e ? e === t : e.has(t)) return arguments.length < 3 ? t : n; throw new TypeError("Private element is not present on this object"); }
var _VendorPartnershipModal_brand = /*#__PURE__*/new WeakSet();
var VendorPartnershipModal = /*#__PURE__*/function () {
  function VendorPartnershipModal() {
    _classCallCheck(this, VendorPartnershipModal);
    _classPrivateMethodInitSpec(this, _VendorPartnershipModal_brand);
    _defineProperty(this, "wrap", null);
    _defineProperty(this, "modal", null);
    _defineProperty(this, "closeButton", null);
    _defineProperty(this, "backdrop", null);
    _defineProperty(this, "contactFormId", null);
    _defineProperty(this, "thankYouModal", null);
    this.init();
  }
  return _createClass(VendorPartnershipModal, [{
    key: "init",
    value: function init() {
      _assertClassBrand(_VendorPartnershipModal_brand, this, _fetchElements).call(this);
    }
  }, {
    key: "show",
    value: function show() {
      if (this.modal && this.backdrop) {
        this.modal.classList.add('icore-eventsbyrsquare-popup--active');
        this.backdrop.classList.add('backdrop--isActive');
        document.body.classList.add('icore-eventsbyrsquare-popup--is-active');
        if (window.$iCore.lenis) {
          window.$iCore.actions.destroyLenis();
        }
      }
    }
  }, {
    key: "hide",
    value: function hide() {
      if (this.modal && this.backdrop) {
        this.modal.classList.remove('icore-eventsbyrsquare-popup--active');
        this.backdrop.classList.remove('backdrop--isActive');
        document.body.classList.remove('icore-eventsbyrsquare-popup--is-active');
        if (!window.$iCore.lenis) {
          window.$iCore.actions.initializeLenis();
        }
      }
    }
  }]);
}();
function _fetchElements() {
  this.wrap = document.getElementById('icore-eventsbyrsquare-modal-wrap');
  if (this.wrap) {
    this.modal = this.wrap.querySelector('.icore-eventsbyrsquare-popup-modal');
    this.closeButton = this.wrap.querySelector('.icore-eventsbyrsquare-popup-modal__close-btn');
    this.backdrop = this.wrap.querySelector('.icore-eventsbyrsquare-popup-modal__backdrop');
    if (this.modal) {
      var wpcf7FormEl = this.modal.querySelector('.wpcf7');
      if (wpcf7FormEl) {
        this.contactFormId = parseInt(wpcf7FormEl.getAttribute('data-wpcf7-id'), 10);
      }
    }
    this.thankYouModal = new _ThankYouModal.default(document.getElementById('icore-eventsbyrsquare-vendor-ty-modal-wrap'));
    _assertClassBrand(_VendorPartnershipModal_brand, this, _setupEventListeners).call(this);
  }
}
function _setupEventListeners() {
  var _this = this;
  if (this.closeButton) {
    this.closeButton.addEventListener('click', this.hide.bind(this));
  }
  var triggers = document.querySelectorAll('.icore-eventsbyrsquare-vendor-partnership-form-trigger');
  if (triggers.length) {
    triggers.forEach(function (trigger) {
      trigger.addEventListener('click', function (evt) {
        evt.preventDefault();
        _this.show();
      });
    });
  }
  document.addEventListener('wpcf7mailsent', function (event) {
    if (event.detail.contactFormId == _this.contactFormId) {
      _this.hide();
      if (_this.thankYouModal) {
        _this.thankYouModal.show();
      }
    }
  }, false);
}
var _default = exports.default = VendorPartnershipModal;

},{"./ThankYouModal":3}],5:[function(require,module,exports){
"use strict";

Object.defineProperty(exports, "__esModule", {
  value: true
});
exports.default = void 0;
var DOMManipulator = function () {
  function DOMManipulator() {
    /**
    * Create a DOM element with various attributes
    *
    * @param {String} tagname
    * @param {Object} attrs
    * @return {Element}
    */
    this.createElement = function (tagname, attrs) {
      var element = document.createElement(tagname);
      attrs = attrs || {};
      var setAttRegex = /^(?:role|data-|aria-)/;
      for (var k in attrs) {
        var v = attrs[k];
        if (k === "style") {
          this.setStyle(element, v);
        } else if (k.match(setAttRegex)) {
          element.setAttribute(k, v);
        } else {
          element[k] = v;
        }
      }
      return element;
    };

    /**
    * Removes `element` from `parentElement`
    *
    * @param {Element} element
    * @param Boolean [animate=false]
    */
    this.removeElement = function (element, animate) {
      if (!element || !element.parentElement) return;
      var parentElement = element.parentElement;
      if (animate) {
        this.setStyle(element, {
          opacity: "0"
        });
        window.setTimeout(function () {
          try {
            parentElement.removeChild(element);
          } catch (e) {}
        }, 500);
      } else {
        parentElement.removeChild(element);
      }
    };

    /**
    * Sets the style of an DOM element
    *
    * @param {Element} element
    * @param {Object|string} style
    * @return void
    */
    this.setStyle = function (element, style) {
      var cssText = "";
      if (element.style.cssText) {
        cssText += element.style.cssText;
      }
      if (typeof style === "string") {
        cssText += style;
      } else {
        for (var rule in style) {
          cssText += "".concat(rule, ":").concat(style[rule], ";");
        }
      }
      element.style.cssText = cssText;
    };

    /**
    * Append a class to an element
    *
    * @param {Element} element
    * @param {String} className
    * @returns {void}
    */
    this.addClass = function (element, className) {
      if (!element) {
        return;
      }
      if (element instanceof SVGElement) {
        var svgClass = element.getAttribute("class") || "";
        if (!svgClass.match(className)) {
          element.setAttribute("class", "".concat(svgClass, " ").concat(className));
        }
      } else {
        if (element.classList !== undefined) {
          var classes = className.split(" ");
          lreForEach(classes, function (classname) {
            element.classList.add(classname);
          });
        } else if (!element.className.match(className)) {
          element.className += " ".concat(className);
        }
      }
    };

    /**
    * Remove a class from an element
    *
    * @param {Element} element
    * @param {RegExp|String} classNameRegex can be regex or string
    * @returns {void}
    */
    this.removeClass = function (element, classNameRegex) {
      if (!element) {
        return;
      }
      if (element instanceof SVGElement) {
        var svgClass = element.getAttribute("class") || "";
        element.setAttribute("class", svgClass.replace(classNameRegex, "").replace(/^\s+|\s+$/g, ""));
      } else {
        element.className = element.className.replace(classNameRegex, "").replace(/^\s+|\s+$/g, "");
      }
    };

    /**
    * Appends `element` to `parentElement`
    *
    * @param {Element} parentElement
    * @param {Element} element
    * @param {Boolean} [animate=false]
    */
    this.appendChild = function (parentElement, element, animate) {
      var _this = this;
      if (animate) {
        var elementCurrentOpacity = element.style.opacity || "1";
        this.setStyle(element, {
          opacity: "0"
        });
        window.setTimeout(function () {
          _this.setStyle(element, {
            opacity: elementCurrentOpacity
          });
        }, 10);
      }
      parentElement.appendChild(element);
    };

    /**
    * Appends multiple `elements` to `parentElement`
    *
    * @param {Element} parentElement
    * @param {HTMLCollection|Array} elements
    * @param {Boolean} [animate=false]
    */
    this.append = function (parentElement, elements, animate) {
      var _this2 = this;
      izzyForEach(elements, function (element) {
        _this2.appendChild(parentElement, element, animate);
      });
    };

    /**
    * Prepend `element` to `parentElement`
    *
    * @param {Element} parentElement
    * @param {Element} element
    * @param {Boolean} [animate=false]
    */
    this.prepend = function (parentElement, element, animate) {
      var _this3 = this;
      if (animate) {
        var elementCurrentOpacity = element.style.opacity || "1";
        this.setStyle(element, {
          opacity: "0"
        });
        window.setTimeout(function () {
          _this3.setStyle(element, {
            opacity: elementCurrentOpacity
          });
        }, 10);
      }
      parentElement.prepend(element);
    };

    /**
    * Appends multiple `elements` to `parentElement`
    *
    * @param {Element} parentElement
    * @param {HTMLCollection|Array} elements
    * @param {Boolean} [animate=false]
    */
    this.appendChildren = function (parentElement, elements, animate) {
      this.append(parentElement, elements, animate);
    };

    /**
    * Check if parentELement has children
    *
    * @param {Element} parentElement
    * @returns {Boolean}
    */
    this.hasChildren = function (parentElement) {
      return parentElement.hasChildNodes();
    };

    /**
    * Check if and element `parentElement` contains a specific child node
    *
    * @param {Element} parentELement
    * @param {Element} childNode
    * @returns {Boolean}
    */
    this.containsChildNode = function (parentELement, childNode) {
      return parentELement.contains(childNode);
    };

    /**
    * Check if an element `parentElement` has a child with a particular class name
    *
    * @param {String} className
    * @param {Element} parentElement
    * @returns {Boolean}
    */
    this.hasChildWithClassName = function (className, parentElement) {
      return parentElement.querySelector(".".concat(className)) != null ? true : false;
    };

    /**
    * Check if an element `parentElement` has a child with a particular id
    *
    * @param {String} id
    * @param {Element} parentElement
    * @returns {Boolean}
    */
    this.hasChildWithId = function (id, parentElement) {
      return parentElement.querySelector("#".concat(id)) != null ? true : false;
    },
    /**
    * Clear all children of an element `parentElement`
    *
    * @param {Element} parentElement
    * @returns {void}
    */
    this.clearChildren = function (parentElement) {
      while (parentElement.firstChild) {
        parentElement.firstChild.remove();
      }
    };

    /**
    * Set CSS Property for/on an element
    *
    * @param {Element} element
    * @param {Object} cssProps
    */
    this.setCssProperties = function (element) {
      var cssProps = arguments.length > 1 && arguments[1] !== undefined ? arguments[1] : {};
      for (var prop in cssProps) {
        if (Object.hasOwnProperty.call(cssProps, prop)) {
          var propVal = cssProps[prop];
          element.style.setProperty(prop, propVal);
        }
      }
    };

    /**
    * Set CSS Property for/on an element
    *
    * @param {Element} element
    * @param {Object} cssProps
    */
    this.removeCssProperties = function (element) {
      var cssProps = arguments.length > 1 && arguments[1] !== undefined ? arguments[1] : [];
      cssProps.forEach(function (prop) {
        element.style.removeProperty(prop);
      });
    };

    /**
    * Insert a DOM element before another element
    *
    * @param {Element} element
    * @param {Element} beforeElement
    */
    this.insertBefore = function (element, beforeElement) {
      beforeElement.parentNode.insertBefore(element, beforeElement);
    };

    /**
    * Insert a DOM element after another element
    *
    * @param {Element} element
    * @param {Element} afterElement
    */
    this.insertAfter = function (element, afterElement) {
      afterElement.parentNode.insertBefore(element, afterElement.nextSibling);
    };
    this.getChildrenByClassName = function (parent, className) {
      return parent.querySelectorAll(".".concat(className));
    };
  }
  return new DOMManipulator();
}();
var _default = exports.default = DOMManipulator;

},{}],6:[function(require,module,exports){
"use strict";

Object.defineProperty(exports, "__esModule", {
  value: true
});
exports.default = void 0;
var _DOMManipulator = _interopRequireDefault(require("./DOMManipulator"));
var _helpers = require("./helpers");
function _interopRequireDefault(e) { return e && e.__esModule ? e : { default: e }; }
var ICoreAPI = {
  lenis: null,
  animator: null,
  copy: function copy(str, element) {
    var _temp = jQuery("<input>");
    jQuery("body").append(_temp);
    _temp.val(str).select();
    document.execCommand("copy");
    _temp.remove();
    var texthtml = element.innerHTML;
    element.innerHTML = "<span class=\"copy-post-button--icon\">\n        <svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 24 24\" width=\"24\" height=\"24\"><path fill=\"none\" d=\"M0 0h24v24H0z\"/><path d=\"M12 22C6.477 22 2 17.523 2 12S6.477 2 12 2s10 4.477 10 10-4.477 10-10 10zm-.997-6l7.07-7.071-1.414-1.414-5.656 5.657-2.829-2.829-1.414 1.414L11.003 16z\"/></svg>\n        </span>\n        <span class=\"copy-post-button--text\">Copied!</span>";
    setTimeout(function () {
      element.innerHTML = texthtml;
    }, 3000);
  },
  dom: _DOMManipulator.default,
  toast: {
    /**
    *
    * @param {String} message The message to display on the toast
    * @param {String} status Status. e.g. `success`, `error`, `info`, `warning`
    * @param {String} title Enter the title for the toast. Empty by default
    * @param {String} display `topRight`, `bottomCenter` etc
    * @param {Integer} timeout timeout. default is 3000
    * @param {Object} callbacks  object of callbacks
    */
    show: function show(message) {
      var status = arguments.length > 1 && arguments[1] !== undefined ? arguments[1] : 'success';
      var title = arguments.length > 2 && arguments[2] !== undefined ? arguments[2] : '';
      var display = arguments.length > 3 && arguments[3] !== undefined ? arguments[3] : 'topCenter';
      var timeout = arguments.length > 4 && arguments[4] !== undefined ? arguments[4] : 3000;
      var callbacks = arguments.length > 5 && arguments[5] !== undefined ? arguments[5] : {};
      var options = {
        title: title,
        message: message,
        timeout: timeout,
        position: display,
        progressBarColor: 'rgb(50,110,207,1)',
        zindex: 999999,
        layout: 2,
        drag: false,
        transitionIn: "fadeIn",
        transitionOut: "fadeOut",
        ransitionInMobile: 'fadeIn',
        transitionOutMobile: 'fadeOut'
      };
      if (Object.keys(callbacks).length > 0) {
        if (callbacks.onOpening && typeof callbacks.onOpening === 'function') {
          options.onOpening = callbacks.onOpening;
        }
        if (callbacks.onOpened && typeof callbacks.onOpened === 'function') {
          options.onOpened = callbacks.onOpened;
        }
        if (callbacks.onClosing && typeof callbacks.onClosing === 'function') {
          options.onClosing = callbacks.onClosing;
        }
        if (callbacks.onClosed && typeof callbacks.onClosed === 'function') {
          options.onClosed = callbacks.onClosed;
        }
      }
      switch (status) {
        case 'error':
          iziToast.error((0, _helpers.mergeObjects)(options, {
            iconUrl: iCoreAppJs.toast_baseUrl + '/error.svg'
          }));
          break;
        case 'info':
          iziToast.info((0, _helpers.mergeObjects)(options, {
            iconUrl: iCoreAppJs.toast_baseUrl + '/info.svg'
          }));
          break;
        case 'warning':
          iziToast.warning((0, _helpers.mergeObjects)(options, {
            iconUrl: iCoreAppJs.toast_baseUrl + '/warning.svg'
          }));
          break;
        default:
          iziToast.success((0, _helpers.mergeObjects)(options, {
            iconUrl: iCoreAppJs.toast_baseUrl + '/success.svg'
          }));
          break;
      }
    }
  },
  once: function once(el, event, fn, opts) {
    var _onceFn = function onceFn(e) {
      el.removeEventListener(event, _onceFn);
      fn.apply(this, arguments);
    };
    el.addEventListener(event, _onceFn, opts);
    return _onceFn;
  },
  getTemplateAndRemove: function getTemplateAndRemove(elementSelector, key) {
    var element = document.querySelector(elementSelector);
    if (!element) {
      return null;
    }
    this.elements.handle[key] = document.importNode(element, true);
    element.remove();
    return this.elements.handle[key];
  },
  getTemplateFromHandle: function getTemplateFromHandle(key) {
    return this.elements.handle[key];
  },
  elements: {
    handle: {}
  }
};
var _default = exports.default = ICoreAPI;

},{"./DOMManipulator":5,"./helpers":8}],7:[function(require,module,exports){
"use strict";

Object.defineProperty(exports, "__esModule", {
  value: true
});
exports.LreSideDrawer = LreSideDrawer;
var _helpers = require("./helpers");
function LreSideDrawer(elementTemplate) {
  var _this = this;
  var elementOfBody = arguments.length > 1 && arguments[1] !== undefined ? arguments[1] : false;
  var self = this;
  this.drawerTemplate = elementTemplate;
  this.drawer = null;
  this.instanceId = null;
  this.templStr = null;
  this._findAndReplace = {};
  this.isReady = false;
  this.options = {
    removeOnClose: true,
    hasReplacementStrings: false,
    closeOnClick: false
  };
  this.initControl = function () {
    if (elementOfBody) {
      _this.processLoadElement();
    }
    // On window resize, call the resize drawer method
    window.addEventListener('resize', _this.helpers.resizeDrawer);
  };
  this.destroyControl = function () {
    window.removeEventListener('resize', _this.helpers.resizeDrawer);
  };
  this.processLoadElement = function () {
    if (!elementOfBody) {
      if (!_this.templStr) {
        _this.templStr = (0, _helpers.fragmentToString)(_this.drawerTemplate);
      }
      var replacedTemplStr = _this.helpers.runReplacementOnStr(_this.templStr);
      _this.drawer = _this.helpers.strToHtml(replacedTemplStr);
      document.body.appendChild(_this.drawer);
    } else {
      _this.drawer = _this.drawerTemplate;
    }
    _this.drawer.removeAttribute('xmlns');
    _this.helpers.resizeDrawer();
    if (_this.options.closeOnClick) {
      _this.drawer.classList.add('hoh-team-details-sidedrawer--close-on-click');
    }
  };
  this.loadElement = function (callback) {
    if (!_this.isReady) {
      _this.processLoadElement();
      _this.isReady = true;
    } else {
      if (_this.options.removeOnClose) {
        _this.processLoadElement();
      }
    }
    if (callback && typeof callback === 'function') {
      callback();
    }
  };
  this.helpers = {
    convertFragmentToDOM: function convertFragmentToDOM(fragment) {
      var divElement = document.createElement('div');
      LREAPI.dom.setStyle(divElement, {
        display: 'none'
      });
      divElement.appendChild(fragment);
      document.body.appendChild(divElement);
      var elElement = divElement.firstElementChild;
      // divElement.remove();
      return elElement;
    },
    strToHtml: function strToHtml(str) {
      var parsed = new DOMParser().parseFromString(str, 'text/html');
      if (parsed.body.firstChild) {
        return parsed.body.firstChild;
      }
      return parsed.head.firstChild;
    },
    runReplacementOnStr: function runReplacementOnStr(str) {
      if (!self.options.hasReplacementStrings) {
        return str;
      }
      for (var key in self._findAndReplace) {
        str = str.replace(new RegExp(key, 'g'), self._findAndReplace[key]);
      }
      return str;
    },
    resizeDrawer: function resizeDrawer() {
      if (!self.drawer) {
        return;
      }
      var browserFullWidth = window.innerWidth || document.documentElement.clientWidth || document.body.clientWidth;
      $iCore.helper.dom.setStyle(self.drawer, {
        width: "".concat(browserFullWidth, "px"),
        left: 0
      });
    }
  };
  this.show = function () {
    _this.loadElement(function () {
      $iCore.actions.destroyLenis();
      setTimeout(function () {
        _this.drawer.classList.add('is-opened');
        document.body.classList.add('hoh-sidedrawer--is-opened');
      }, 100);
      if (_this.options.closeOnClick) {
        _this.drawer.addEventListener('click', _this.hide.bind(_this));
      }
    });
  };
  this.generateInstanceId = function () {
    _this.instanceId = "sd-".concat(Math.floor(Math.random() * 100000000));
  };
  this.hide = function () {
    _this.drawer.classList.remove('is-opened');
    document.body.classList.remove('hoh-sidedrawer--is-opened');
    var _destroyDrawer = function destroyDrawer(drawer, evt) {
      drawer.removeEventListener('transitionend', _destroyDrawer.bind(this, drawer));
      if (self.options.removeOnClose) {
        drawer.remove();
      }
    };
    _this.drawer.addEventListener('transitionend', _destroyDrawer.bind(_this, _this.drawer));
    $iCore.actions.initializeLenis();
  };
  this.findAndReplace = function (search, replacement) {
    _this._findAndReplace[search] = replacement;
    _this.options.hasReplacementStrings = true;
    return _this;
  };
  this.removeOnClose = function () {
    var removeElement = arguments.length > 0 && arguments[0] !== undefined ? arguments[0] : true;
    _this.options.removeOnClose = removeElement;
    return _this;
  };
  this.closeOnClick = function () {
    var closeOnClick = arguments.length > 0 && arguments[0] !== undefined ? arguments[0] : false;
    _this.options.closeOnClick = closeOnClick;
    return _this;
  };
  function __constructor() {
    self.generateInstanceId();
    self.initControl();
  }
  __constructor();
}

},{"./helpers":8}],8:[function(require,module,exports){
"use strict";

Object.defineProperty(exports, "__esModule", {
  value: true
});
exports.fragmentToString = fragmentToString;
exports.iCoreForEach = iCoreForEach;
exports.isMobile = isMobile;
exports.isTablet = isTablet;
exports.mergeObjects = mergeObjects;
exports.strToHtml = strToHtml;
function mergeObjects(obj1, obj2) {
  var obj3 = {};
  var attrname;
  for (attrname in obj1) {
    obj3[attrname] = obj1[attrname];
  }
  for (attrname in obj2) {
    obj3[attrname] = obj2[attrname];
  }
  return obj3;
}
function iCoreForEach(arr, callback, onDoneCallback) {
  // in case arr is an empty query selector node list
  if (arr) {
    for (var i = 0, len = arr.length; i < len; i++) {
      callback(arr[i], i);
    }
  }
  if (typeof onDoneCallback === "function") {
    onDoneCallback();
  }
}
function fragmentToString(fragment) {
  var serializer = new XMLSerializer();
  return Array.from(fragment.childNodes).map(function (node) {
    return serializer.serializeToString(node);
  }).join('');
}
function strToHtml(str) {
  var parsed = new DOMParser().parseFromString(str, 'text/html');
  if (parsed.body.firstChild) {
    return parsed.body.firstChild;
  }
  return parsed.head.firstChild;
}
function isMobile() {
  var mode = arguments.length > 0 && arguments[0] !== undefined ? arguments[0] : 'smartphone';
  switch (mode.toLowerCase()) {
    case 'blackberry':
      return window.matchMedia('(min-width: 600px) and (max-width: 767px)').matches;
    default:
      return window.matchMedia('(max-width: 599px)').matches;
  }
}
function isTablet() {
  var mode = arguments.length > 0 && arguments[0] !== undefined ? arguments[0] : 'ipadpro';
  switch (mode.toLowerCase()) {
    case 'ipadmini':
      return window.matchMedia('(min-width: 768px) and (max-width: 899px)').matches;
    default:
      return window.matchMedia('(min-width: 900px) and (max-width: 1024px)').matches;
  }
}

},{}],9:[function(require,module,exports){
"use strict";

function _typeof(o) { "@babel/helpers - typeof"; return _typeof = "function" == typeof Symbol && "symbol" == typeof Symbol.iterator ? function (o) { return typeof o; } : function (o) { return o && "function" == typeof Symbol && o.constructor === Symbol && o !== Symbol.prototype ? "symbol" : typeof o; }, _typeof(o); }
Object.defineProperty(exports, "__esModule", {
  value: true
});
exports.default = void 0;
function _classCallCheck(a, n) { if (!(a instanceof n)) throw new TypeError("Cannot call a class as a function"); }
function _defineProperties(e, r) { for (var t = 0; t < r.length; t++) { var o = r[t]; o.enumerable = o.enumerable || !1, o.configurable = !0, "value" in o && (o.writable = !0), Object.defineProperty(e, _toPropertyKey(o.key), o); } }
function _createClass(e, r, t) { return r && _defineProperties(e.prototype, r), t && _defineProperties(e, t), Object.defineProperty(e, "prototype", { writable: !1 }), e; }
function _callSuper(t, o, e) { return o = _getPrototypeOf(o), _possibleConstructorReturn(t, _isNativeReflectConstruct() ? Reflect.construct(o, e || [], _getPrototypeOf(t).constructor) : o.apply(t, e)); }
function _possibleConstructorReturn(t, e) { if (e && ("object" == _typeof(e) || "function" == typeof e)) return e; if (void 0 !== e) throw new TypeError("Derived constructors may only return object or undefined"); return _assertThisInitialized(t); }
function _assertThisInitialized(e) { if (void 0 === e) throw new ReferenceError("this hasn't been initialised - super() hasn't been called"); return e; }
function _inherits(t, e) { if ("function" != typeof e && null !== e) throw new TypeError("Super expression must either be null or a function"); t.prototype = Object.create(e && e.prototype, { constructor: { value: t, writable: !0, configurable: !0 } }), Object.defineProperty(t, "prototype", { writable: !1 }), e && _setPrototypeOf(t, e); }
function _wrapNativeSuper(t) { var r = "function" == typeof Map ? new Map() : void 0; return _wrapNativeSuper = function _wrapNativeSuper(t) { if (null === t || !_isNativeFunction(t)) return t; if ("function" != typeof t) throw new TypeError("Super expression must either be null or a function"); if (void 0 !== r) { if (r.has(t)) return r.get(t); r.set(t, Wrapper); } function Wrapper() { return _construct(t, arguments, _getPrototypeOf(this).constructor); } return Wrapper.prototype = Object.create(t.prototype, { constructor: { value: Wrapper, enumerable: !1, writable: !0, configurable: !0 } }), _setPrototypeOf(Wrapper, t); }, _wrapNativeSuper(t); }
function _construct(t, e, r) { if (_isNativeReflectConstruct()) return Reflect.construct.apply(null, arguments); var o = [null]; o.push.apply(o, e); var p = new (t.bind.apply(t, o))(); return r && _setPrototypeOf(p, r.prototype), p; }
function _isNativeReflectConstruct() { try { var t = !Boolean.prototype.valueOf.call(Reflect.construct(Boolean, [], function () {})); } catch (t) {} return (_isNativeReflectConstruct = function _isNativeReflectConstruct() { return !!t; })(); }
function _isNativeFunction(t) { try { return -1 !== Function.toString.call(t).indexOf("[native code]"); } catch (n) { return "function" == typeof t; } }
function _setPrototypeOf(t, e) { return _setPrototypeOf = Object.setPrototypeOf ? Object.setPrototypeOf.bind() : function (t, e) { return t.__proto__ = e, t; }, _setPrototypeOf(t, e); }
function _getPrototypeOf(t) { return _getPrototypeOf = Object.setPrototypeOf ? Object.getPrototypeOf.bind() : function (t) { return t.__proto__ || Object.getPrototypeOf(t); }, _getPrototypeOf(t); }
function _classPrivateMethodInitSpec(e, a) { _checkPrivateRedeclaration(e, a), a.add(e); }
function _checkPrivateRedeclaration(e, t) { if (t.has(e)) throw new TypeError("Cannot initialize the same private elements twice on an object"); }
function _defineProperty(e, r, t) { return (r = _toPropertyKey(r)) in e ? Object.defineProperty(e, r, { value: t, enumerable: !0, configurable: !0, writable: !0 }) : e[r] = t, e; }
function _toPropertyKey(t) { var i = _toPrimitive(t, "string"); return "symbol" == _typeof(i) ? i : i + ""; }
function _toPrimitive(t, r) { if ("object" != _typeof(t) || !t) return t; var e = t[Symbol.toPrimitive]; if (void 0 !== e) { var i = e.call(t, r || "default"); if ("object" != _typeof(i)) return i; throw new TypeError("@@toPrimitive must return a primitive value."); } return ("string" === r ? String : Number)(t); }
function _assertClassBrand(e, t, n) { if ("function" == typeof e ? e === t : e.has(t)) return arguments.length < 3 ? t : n; throw new TypeError("Private element is not present on this object"); }
var _IcoreCF7ConditionalLogic_brand = /*#__PURE__*/new WeakSet();
var IcoreCF7ConditionalLogic = exports.default = /*#__PURE__*/function (_HTMLElement) {
  function IcoreCF7ConditionalLogic() {
    var _this;
    _classCallCheck(this, IcoreCF7ConditionalLogic);
    _this = _callSuper(this, IcoreCF7ConditionalLogic);
    _classPrivateMethodInitSpec(_this, _IcoreCF7ConditionalLogic_brand);
    _defineProperty(_this, "conditions", {
      showInput: null,
      inputName: null,
      inputValue: null
    });
    _defineProperty(_this, "form", null);
    _defineProperty(_this, "inputElements", []);
    _this.conditions.showInput = _this.getAttribute('show');
    var conditions = _this.conditions.showInput.split(':');
    if (conditions.length !== 2) {
      console.info('The "show" attribute on <icore-cf7-conditional-logic> must be in the format "inputName:inputValue".');
      return _possibleConstructorReturn(_this);
    }
    _this.conditions.inputName = conditions[0];
    _this.conditions.inputValue = conditions[1];
    _this.form = _this.closest('form.wpcf7-form');
    _this.inputElements = _this.form.querySelectorAll("[name=\"".concat(_this.conditions.inputName, "\"]"));
    _this.removeAttribute('show');
    _this.classList.add('icore-conditional-logic-init', 'icore-cl-rdy');
    return _this;
  }
  _inherits(IcoreCF7ConditionalLogic, _HTMLElement);
  return _createClass(IcoreCF7ConditionalLogic, [{
    key: "connectedCallback",
    value: function connectedCallback() {
      var _this2 = this;
      if (!this.inputElements.length) {
        console.info("Input element with name \"".concat(this.conditions.inputName, "\" not found for <icore-cf7-conditional-logic>."));
        return;
      }
      this.inputElements.forEach(function (inputEl) {
        // Initial check
        _assertClassBrand(_IcoreCF7ConditionalLogic_brand, _this2, _evaluateCondition).call(_this2, inputEl);

        // Listen for changes
        inputEl.addEventListener('change', _assertClassBrand(_IcoreCF7ConditionalLogic_brand, _this2, _evaluateCondition).bind(_this2, inputEl));
      });
    }
  }, {
    key: "disconnectedCallback",
    value: function disconnectedCallback() {
      var _this3 = this;
      if (this.inputElements.length) {
        this.inputElements.forEach(function (inputEl) {
          inputEl.removeEventListener('change', _assertClassBrand(_IcoreCF7ConditionalLogic_brand, _this3, _evaluateCondition).bind(_this3, inputEl));
        });
      }
    }
  }]);
}(/*#__PURE__*/_wrapNativeSuper(HTMLElement));
function _evaluateCondition(inputEl, evt) {
  var inputValue = inputEl.value;
  if (inputEl.type.toLowerCase() === 'checkbox' || inputEl.type.toLowerCase() === 'radio') {
    inputValue = inputEl.checked ? inputEl.value : '';
  }
  if (inputValue === this.conditions.inputValue) {
    this.classList.add('icore-conditional-logic-show');
    this.style.display = '';
  } else {
    this.classList.remove('icore-conditional-logic-show');
    this.style.display = 'none';
  }
}

},{}],10:[function(require,module,exports){
"use strict";

var _ICoreMarquee = _interopRequireDefault(require("./Classes/ICoreMarquee"));
var _ICoreMiniSearchWidget = _interopRequireDefault(require("./Classes/ICoreMiniSearchWidget"));
var _ThankYouModal = _interopRequireDefault(require("./Classes/ThankYouModal"));
var _VendorPartnershipModal = _interopRequireDefault(require("./Classes/VendorPartnershipModal"));
var _helpers = require("./Utils/helpers");
var _ICoreAPI = _interopRequireDefault(require("./Utils/ICoreAPI"));
var _LreSideDrawer = require("./Utils/LreSideDrawer");
var _IcoreCF7ConditionalLogic = _interopRequireDefault(require("./WebComponents/IcoreCF7ConditionalLogic"));
function _interopRequireDefault(e) { return e && e.__esModule ? e : { default: e }; }
function _toConsumableArray(r) { return _arrayWithoutHoles(r) || _iterableToArray(r) || _unsupportedIterableToArray(r) || _nonIterableSpread(); }
function _nonIterableSpread() { throw new TypeError("Invalid attempt to spread non-iterable instance.\nIn order to be iterable, non-array objects must have a [Symbol.iterator]() method."); }
function _iterableToArray(r) { if ("undefined" != typeof Symbol && null != r[Symbol.iterator] || null != r["@@iterator"]) return Array.from(r); }
function _arrayWithoutHoles(r) { if (Array.isArray(r)) return _arrayLikeToArray(r); }
function _callSuper(t, o, e) { return o = _getPrototypeOf(o), _possibleConstructorReturn(t, _isNativeReflectConstruct() ? Reflect.construct(o, e || [], _getPrototypeOf(t).constructor) : o.apply(t, e)); }
function _possibleConstructorReturn(t, e) { if (e && ("object" == _typeof(e) || "function" == typeof e)) return e; if (void 0 !== e) throw new TypeError("Derived constructors may only return object or undefined"); return _assertThisInitialized(t); }
function _assertThisInitialized(e) { if (void 0 === e) throw new ReferenceError("this hasn't been initialised - super() hasn't been called"); return e; }
function _isNativeReflectConstruct() { try { var t = !Boolean.prototype.valueOf.call(Reflect.construct(Boolean, [], function () {})); } catch (t) {} return (_isNativeReflectConstruct = function _isNativeReflectConstruct() { return !!t; })(); }
function _getPrototypeOf(t) { return _getPrototypeOf = Object.setPrototypeOf ? Object.getPrototypeOf.bind() : function (t) { return t.__proto__ || Object.getPrototypeOf(t); }, _getPrototypeOf(t); }
function _inherits(t, e) { if ("function" != typeof e && null !== e) throw new TypeError("Super expression must either be null or a function"); t.prototype = Object.create(e && e.prototype, { constructor: { value: t, writable: !0, configurable: !0 } }), Object.defineProperty(t, "prototype", { writable: !1 }), e && _setPrototypeOf(t, e); }
function _setPrototypeOf(t, e) { return _setPrototypeOf = Object.setPrototypeOf ? Object.setPrototypeOf.bind() : function (t, e) { return t.__proto__ = e, t; }, _setPrototypeOf(t, e); }
function _classCallCheck(a, n) { if (!(a instanceof n)) throw new TypeError("Cannot call a class as a function"); }
function _defineProperties(e, r) { for (var t = 0; t < r.length; t++) { var o = r[t]; o.enumerable = o.enumerable || !1, o.configurable = !0, "value" in o && (o.writable = !0), Object.defineProperty(e, _toPropertyKey(o.key), o); } }
function _createClass(e, r, t) { return r && _defineProperties(e.prototype, r), t && _defineProperties(e, t), Object.defineProperty(e, "prototype", { writable: !1 }), e; }
function _typeof(o) { "@babel/helpers - typeof"; return _typeof = "function" == typeof Symbol && "symbol" == typeof Symbol.iterator ? function (o) { return typeof o; } : function (o) { return o && "function" == typeof Symbol && o.constructor === Symbol && o !== Symbol.prototype ? "symbol" : typeof o; }, _typeof(o); }
function _defineProperty(e, r, t) { return (r = _toPropertyKey(r)) in e ? Object.defineProperty(e, r, { value: t, enumerable: !0, configurable: !0, writable: !0 }) : e[r] = t, e; }
function _toPropertyKey(t) { var i = _toPrimitive(t, "string"); return "symbol" == _typeof(i) ? i : i + ""; }
function _toPrimitive(t, r) { if ("object" != _typeof(t) || !t) return t; var e = t[Symbol.toPrimitive]; if (void 0 !== e) { var i = e.call(t, r || "default"); if ("object" != _typeof(i)) return i; throw new TypeError("@@toPrimitive must return a primitive value."); } return ("string" === r ? String : Number)(t); }
function _createForOfIteratorHelper(r, e) { var t = "undefined" != typeof Symbol && r[Symbol.iterator] || r["@@iterator"]; if (!t) { if (Array.isArray(r) || (t = _unsupportedIterableToArray(r)) || e && r && "number" == typeof r.length) { t && (r = t); var _n2 = 0, F = function F() {}; return { s: F, n: function n() { return _n2 >= r.length ? { done: !0 } : { done: !1, value: r[_n2++] }; }, e: function e(r) { throw r; }, f: F }; } throw new TypeError("Invalid attempt to iterate non-iterable instance.\nIn order to be iterable, non-array objects must have a [Symbol.iterator]() method."); } var o, a = !0, u = !1; return { s: function s() { t = t.call(r); }, n: function n() { var r = t.next(); return a = r.done, r; }, e: function e(r) { u = !0, o = r; }, f: function f() { try { a || null == t.return || t.return(); } finally { if (u) throw o; } } }; }
function _unsupportedIterableToArray(r, a) { if (r) { if ("string" == typeof r) return _arrayLikeToArray(r, a); var t = {}.toString.call(r).slice(8, -1); return "Object" === t && r.constructor && (t = r.constructor.name), "Map" === t || "Set" === t ? Array.from(r) : "Arguments" === t || /^(?:Ui|I)nt(?:8|16|32)(?:Clamped)?Array$/.test(t) ? _arrayLikeToArray(r, a) : void 0; } }
function _arrayLikeToArray(r, a) { (null == a || a > r.length) && (a = r.length); for (var e = 0, n = Array(a); e < a; e++) n[e] = r[e]; return n; }
/**
 * clickout-event v1.1.2
 * (c) 2020-2023 Mu-Tsun Tsai
 * Released under the MIT License.
 */
!function () {
  "use strict";

  var t = "on",
    e = "out",
    n = "body",
    o = "stop",
    s = "click",
    i = "apply",
    r = "target",
    u = "prototype",
    c = "Propagation",
    d = "setAttribute",
    a = "relatedTarget",
    h = "addEventListener",
    p = Symbol(e),
    l = Object,
    f = document,
    m = "undefined" != typeof TouchEvent ? TouchEvent : void 0,
    v = HTMLElement,
    y = v[u],
    b = Event[u],
    E = [s, "dbl" + s, "mousedown", "mouseup", "touchstart", "touchend", "pointerdown", "pointerup"],
    w = new Set(E),
    g = new Set(E.map(function (n) {
      return t + n + e;
    })),
    T = function T(t, e) {
      return !!e && t instanceof e;
    },
    L = function L(t, e) {
      return t.contains(e);
    },
    N = function N(t, e) {
      var _iterator = _createForOfIteratorHelper(t),
        _step;
      try {
        for (_iterator.s(); !(_step = _iterator.n()).done;) {
          var _n = _step.value;
          e(_n);
        }
      } catch (err) {
        _iterator.e(err);
      } finally {
        _iterator.f();
      }
    },
    _S = function S(n) {
      T(n, v) && (n[p] ? A(n) : N(w, function (o) {
        var s = t + o + e,
          i = n.getAttribute(s);
        i && !j(n)[s] && n[d](s, i);
      }), N(n.childNodes, _S));
    },
    j = function j(t) {
      return t[p] = t[p] || {};
    },
    A = function A(t) {
      j(t), I.includes(t) || (I.push(t), q = !0);
    },
    M = function M(t, e) {
      return L(e, t) ? 1 : L(t, e) ? -1 : 0;
    },
    O = function O(t) {
      q && (I.sort(M), q = !1);
      var n = t[r];
      T(t, m) ? (t = new m(t.type + e, t))[a] = n : t = new t.constructor(t.type + e, l.assign({}, t, _defineProperty({}, a, n))), t[o] = [], N(I, function (e) {
        L(e, n) || t[o].some(function (t) {
          return L(t, e);
        }) || e.dispatchEvent(t);
      });
    },
    P = function P(e) {
      return function () {
        var n = this,
          s = n.type;
        e[i](n), g.has(t + s) && n[o].push(n[r]);
      };
    },
    k = function k(t, e, n) {
      return t[e] = n(t[e]);
    };
  function H(e) {
    var n = this[p][t + e.type];
    n && n[i](this, [e]);
  }
  var I = [],
    q = !1,
    x = f.createElement(n);
  N(w, function (n) {
    f[h](n, O, {
      passive: !0,
      capture: !0
    });
    var o = t + n + e;
    l.defineProperty(y, o, {
      get: function get() {
        return this[p][o];
      },
      set: function set(t) {
        this[h](n + e, H), this[p][o] = "object" == _typeof(t) ? t.handleEvent : t;
      }
    });
  }), k(y, h, function (e) {
    return function () {
      for (var _len = arguments.length, n = new Array(_len), _key = 0; _key < _len; _key++) {
        n[_key] = arguments[_key];
      }
      g.has(t + n[0]) && A(this), e[i](this, n);
    };
  }), k(y, d, function (e) {
    return function (n, o) {
      g.has(n) ? (e[i](x, [t + s, o]), this[n] = x[t + s]) : e[i](this, [n, o]);
    };
  }), k(b, o + c, P), k(b, o + "Immediate" + c, P), new MutationObserver(function (t) {
    N(t, function (t) {
      N(t.addedNodes, _S), N(t.removedNodes, function (t) {
        T(t, v) && (I = I.filter(function (e) {
          return !L(t, e);
        }));
      });
    });
  }).observe(f.documentElement, {
    childList: !0,
    subtree: !0
  }), _S(f[n]);
}();
function removeTitleFromImage() {
  if (document.querySelectorAll('img').length > 0) {
    document.querySelectorAll('img').forEach(function (image) {
      image.removeAttribute('title');
    });
  }
  if (document.querySelectorAll('a.dt-pswp-item').length > 0) {
    document.querySelectorAll('a.dt-pswp-item').forEach(function (link) {
      link.removeAttribute('title');
    });
  }
}
window.$iCore = window.$iCore || {};
window.$iCore.helper = _ICoreAPI.default;
window.$iCore.plugins = {};
window.$iCore.animatedSection = {};
window.$iCore.actions = {
  initMarquee: function initMarquee(scrollerId) {
    var marquee = new _ICoreMarquee.default(scrollerId);
  },
  initializeLenis: function initializeLenis() {
    window.$iCore.lenis = new Lenis();
    window.$iCore.lenis.on('scroll', function (evt) {
      ScrollTrigger.update();
    });
    function raf(time) {
      window.$iCore.lenis.raf(time);
      requestAnimationFrame(raf);
    }
    requestAnimationFrame(raf);
  },
  destroyLenis: function destroyLenis() {
    if (window.$iCore.lenis) {
      window.$iCore.lenis.destroy();
    }
    window.$iCore.lenis = null;
  },
  openSearchWidget: function openSearchWidget(element, evt) {
    if (window.$iCore.plugins.hasOwnProperty('icore_search_mini_widget')) {
      window.$iCore.plugins.icore_search_mini_widget.open();
      return;
    }
    window.$iCore.plugins.icore_search_mini_widget = new _ICoreMiniSearchWidget.default(element, {});
    window.$iCore.plugins.icore_search_mini_widget.open();
  },
  onAddCalendlyPopupElement: function onAddCalendlyPopupElement(element) {
    window.$iCore.actions.destroyLenis();
    document.body.classList.add('calendly-popup--isActive');
  },
  onRemoveCalendlyPopupElement: function onRemoveCalendlyPopupElement(element) {
    initLenis();
    document.body.classList.remove('calendly-popup--isActive');
  },
  vendorApply: function vendorApply(element, evt) {
    evt.preventDefault();
    if (window.$iCore.plugins.hasOwnProperty('vendorApplyModel') && window.$iCore.plugins.vendorApplyModel) {
      window.$iCore.plugins.vendorApplyModel.show();
      return;
    }
  }
};
function initLenis() {
  window.$iCore.actions.initializeLenis();
}
function initGSAP() {
  gsap.registerPlugin(ScrollTrigger);
  gsap.registerPlugin(TextPlugin);
  window.$iCore.helper.animator = gsap;
  gsap.ticker.add(function (time) {
    // window.$iCore.lenis.raf(time * 1000);
  });
  gsap.ticker.lagSmoothing(0);
}
function initICOREWPCF7Events() {
  document.addEventListener('wpcf7invalid', function (event) {
    event.preventDefault();
    _ICoreAPI.default.toast.show(event.detail.apiResponse.message, "error", "Error");
  }, false);
  document.addEventListener('wpcf7spam', function (event) {
    event.preventDefault();
    _ICoreAPI.default.toast.show(event.detail.apiResponse.message, "warning", "Spam detected");
  }, false);
  document.addEventListener('wpcf7mailsent', function (event) {
    event.preventDefault();
    _ICoreAPI.default.toast.show(event.detail.apiResponse.message, "success", "Success", "topCenter", 3000, {
      onClosed: function onClosed() {}
    });
    var formType = event.target.querySelector('.izzycart-lw-form');
    if (formType && formType.classList.contains('icore-eventsbyrsquare-contact-form')) {
      if ($iCore.plugins.hasOwnProperty('clientThankYouModal')) {
        $iCore.plugins.clientThankYouModal.show();
      }
    }
  }, false);
  document.addEventListener('wpcf7mailfailed', function (event) {
    event.preventDefault();
    _ICoreAPI.default.toast.show(event.detail.apiResponse.message, "error", "Error");
  }, false);
}
var BaseAnimator = /*#__PURE__*/function () {
  function BaseAnimator() {
    _classCallCheck(this, BaseAnimator);
    _defineProperty(this, "startOffset", null);
    _defineProperty(this, "animator", null);
    _defineProperty(this, "animatedSections", {});
    this.startOffset = 10;
    this.animator = window.$iCore.helper.animator;
    this.animatedSections = window.$iCore.animatedSection;
  }
  return _createClass(BaseAnimator, [{
    key: "beginSequence",
    value: function beginSequence() {
      this.initialize();
    }
  }, {
    key: "initialize",
    value: function initialize() {
      throw new Error('[BaseAnimator] you must declare an initialize function in your subclass.');
    }
  }]);
}();
var ServicesXScrollAnimator = /*#__PURE__*/function (_BaseAnimator2) {
  function ServicesXScrollAnimator(container) {
    var _this;
    _classCallCheck(this, ServicesXScrollAnimator);
    _this = _callSuper(this, ServicesXScrollAnimator);
    _defineProperty(_this, "container", null);
    _defineProperty(_this, "elementContainer", null);
    _this.container = container;
    if (!_this.container) {
      throw new Error("[ServicesXScrollAnimator]: Container element not found");
    }
    _this.elementContainer = _this.container.querySelector('.flex-box-wrapper');
    if (!_this.elementContainer) {
      throw new Error("[ServicesXScrollAnimator]: Element container element not found");
    }
    _this.beginSequence();
    return _this;
  }
  _inherits(ServicesXScrollAnimator, _BaseAnimator2);
  return _createClass(ServicesXScrollAnimator, [{
    key: "initialize",
    value: function initialize() {
      var _this2 = this;
      var additionalOffset = 0;
      if (iCoreAppJs.is_mobile) {
        if ((0, _helpers.isMobile)()) {
          additionalOffset = -350;
        } else if ((0, _helpers.isMobile)('blackberry')) {
          additionalOffset = -200;
        }
      }
      this.animator.to(this.elementContainer, {
        x: function x() {
          return -(_this2.elementContainer.scrollWidth - _this2.container.offsetWidth);
        },
        ease: 'none',
        scrollTrigger: {
          trigger: this.container,
          start: "top ".concat(this.startOffset + additionalOffset),
          end: function end() {
            return "+=".concat(_this2.elementContainer.scrollWidth - _this2.container.offsetWidth);
          },
          scrub: true,
          pin: true
          // anticipatePin: 1
        }
      });
    }
  }]);
}(BaseAnimator);
var animatorClasses = {
  'ServicesXScrollAnimator': ServicesXScrollAnimator
};
document.addEventListener('DOMContentLoaded', function () {
  initICOREWPCF7Events();
  initLenis();
  initGSAP();
  removeTitleFromImage();
  window.$iCore.plugins.vendorApplyModel = new _VendorPartnershipModal.default();
  window.$iCore.plugins.clientThankYouModal = new _ThankYouModal.default(document.getElementById('icore-eventsbyrsquare-client-ty-modal-wrap'));

  // ANIMATIONS
  var iCoreGSAPContainers = document.querySelectorAll(".icore_gsap_container");
  if (iCoreGSAPContainers.length > 0) {
    _toConsumableArray(iCoreGSAPContainers).forEach(function (container) {
      var animatorClassName = container.getAttribute('data-animator');
      var animatorUniqueId = container.getAttribute('data-animator-uid');
      var AnimatorClass = animatorClasses[animatorClassName];
      if (AnimatorClass) {
        window.$iCore.animatedSection["sec_".concat(animatorUniqueId)] = new AnimatorClass(container);
      } else {
        console.error("Animator class \"".concat(animatorClassName, "\" not found for section with ID \"").concat(animatorUniqueId));
      }
    });
  }
  var calendlyElementObserver = new MutationObserver(function (mutationsList) {
    mutationsList.forEach(function (mutation) {
      // Check if nodes are added
      mutation.addedNodes.forEach(function (node) {
        if (node.nodeType === 1 && node.classList.contains('calendly-overlay')) {
          window.$iCore.actions.onAddCalendlyPopupElement(node);
        }
      });

      // Check if nodes are removed
      mutation.removedNodes.forEach(function (node) {
        if (node.nodeType === 1 && node.classList.contains('calendly-overlay')) {
          window.$iCore.actions.onRemoveCalendlyPopupElement(node);
        }
      });
    });
  });
  calendlyElementObserver.observe(document.body, {
    childList: true,
    subtree: true
  });
  if (!customElements.get('icore-cf7-conditional-logic')) {
    customElements.define('icore-cf7-conditional-logic', _IcoreCF7ConditionalLogic.default);
  }
});

},{"./Classes/ICoreMarquee":1,"./Classes/ICoreMiniSearchWidget":2,"./Classes/ThankYouModal":3,"./Classes/VendorPartnershipModal":4,"./Utils/ICoreAPI":6,"./Utils/LreSideDrawer":7,"./Utils/helpers":8,"./WebComponents/IcoreCF7ConditionalLogic":9}]},{},[10])

