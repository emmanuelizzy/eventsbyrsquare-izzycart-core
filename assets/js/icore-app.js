(function(){function r(e,n,t){function o(i,f){if(!n[i]){if(!e[i]){var c="function"==typeof require&&require;if(!f&&c)return c(i,!0);if(u)return u(i,!0);var a=new Error("Cannot find module '"+i+"'");throw a.code="MODULE_NOT_FOUND",a}var p=n[i]={exports:{}};e[i][0].call(p.exports,function(r){var n=e[i][1][r];return o(n||r)},p,p.exports,r,e,n,t)}return n[i].exports}for(var u="function"==typeof require&&require,i=0;i<t.length;i++)o(t[i]);return o}return r})()({1:[function(require,module,exports){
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

},{}],2:[function(require,module,exports){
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

},{"./DOMManipulator":1,"./helpers":4}],3:[function(require,module,exports){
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

},{"./helpers":4}],4:[function(require,module,exports){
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

},{}],5:[function(require,module,exports){
"use strict";

var _helpers = require("./Utils/helpers");
var _ICoreAPI = _interopRequireDefault(require("./Utils/ICoreAPI"));
var _LreSideDrawer = require("./Utils/LreSideDrawer");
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
function AboutCompanyDrawer(element, overlayElement) {
  var _this = this;
  var self = this;
  this.modal = element;
  this.backdrop = overlayElement;
  this.body = null;
  this.initControl = function () {
    _this.body = document.body;
  };
  this.show = function () {
    _this.backdrop.classList.add('ishow');
    _this.modal.classList.add('ishow');
    _this.body.classList.add('about-company-drawer--is-active');
    $iCore.actions.destroyLenis();
  };
  this.hide = function () {
    _this.backdrop.classList.remove('ishow');
    _this.modal.classList.remove('ishow');
    _this.body.classList.remove('about-company-drawer--is-active');
    $iCore.actions.initializeLenis();
  };
  function __constructor() {
    self.initControl();
  }
  __constructor();
}
window.$iCore = window.$iCore || {};
window.$iCore.helper = _ICoreAPI.default;
window.$iCore.plugins = {};
window.$iCore.animatedSection = {};
window.$iCore.actions = {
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
    window.$iCore.lenis.destroy();
    window.$iCore.lenis = null;
  },
  closeAboutCompanyDrawer: function closeAboutCompanyDrawer(element, evt) {
    evt.preventDefault();
    $iCore.plugins.aboutCompanyDrawer.hide();
  },
  onTeamcardClicked: function onTeamcardClicked(element, evt) {
    var _fullNameExp$;
    evt.preventDefault();
    var templateFragment = element.querySelector('template[id^="icore-team-card-el-"]');
    if (!templateFragment) {
      return;
    }
    var templateContent = templateFragment.content.cloneNode(true);
    var teamDesc = (0, _helpers.fragmentToString)(templateContent);
    var teamDescToHtml = (0, _helpers.strToHtml)(teamDesc);
    teamDescToHtml.removeAttribute('xmlns');
    var teamFullname = element.querySelector('.icore-team-card__info-header > .icore-team-card__name');
    if (!teamFullname) {
      return;
    }
    teamFullname = teamFullname.textContent;
    var fullNameExp = teamFullname.split(' ');
    var teamPosition = element.querySelector('.icore-team-card__info-header > .icore-team-card__position');
    if (!teamPosition) {
      return;
    }
    teamPosition = teamPosition.textContent;
    var teamName = "".concat(fullNameExp[0], " <strong>").concat((_fullNameExp$ = fullNameExp[1]) !== null && _fullNameExp$ !== void 0 ? _fullNameExp$ : '', "</strong><br/><span class=\"hoh-team-details__position\">").concat(teamPosition, "</span>");
    var featuredImage = element.querySelector('.icore-team-card__image-inner img');
    var featuredImageUrl = '';
    if (featuredImage) {
      featuredImageUrl = featuredImage.getAttribute('src');
    }
    $iCore.plugins.teamSideDrawer.findAndReplace("{%TEAM_TITLE%}", teamName).findAndReplace("{%TEAM_CONTENT%}", teamDescToHtml.outerHTML).findAndReplace("{%TEAM_FEATURED_IMAGE%}", featuredImageUrl).show();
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
  }, false);
  document.addEventListener('wpcf7mailfailed', function (event) {
    event.preventDefault();
    _ICoreAPI.default.toast.show(event.detail.apiResponse.message, "error", "Error");
  }, false);
}
function headerOffset() {
  var additionalOffset = arguments.length > 0 && arguments[0] !== undefined ? arguments[0] : 0;
  var unit = arguments.length > 1 && arguments[1] !== undefined ? arguments[1] : 'px';
  var header = document.querySelector('.masthead.inline-header');
  if (header) {
    var offserHeight = header.offsetHeight;
    return "".concat(offserHeight + additionalOffset).concat(unit);
  }
  return "".concat(additionalOffset).concat(unit);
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
    var _this2;
    _classCallCheck(this, ServicesXScrollAnimator);
    _this2 = _callSuper(this, ServicesXScrollAnimator);
    _defineProperty(_this2, "container", null);
    _defineProperty(_this2, "elementContainer", null);
    _this2.container = container;
    if (!_this2.container) {
      throw new Error("[ServicesXScrollAnimator]: Container element not found");
    }
    _this2.elementContainer = _this2.container.querySelector('.flex-box-wrapper');
    if (!_this2.elementContainer) {
      throw new Error("[ServicesXScrollAnimator]: Element container element not found");
    }
    _this2.beginSequence();
    return _this2;
  }
  _inherits(ServicesXScrollAnimator, _BaseAnimator2);
  return _createClass(ServicesXScrollAnimator, [{
    key: "initialize",
    value: function initialize() {
      var _this3 = this;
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
          return -(_this3.elementContainer.scrollWidth - _this3.container.offsetWidth);
        },
        ease: 'none',
        scrollTrigger: {
          trigger: this.container,
          start: "top ".concat(this.startOffset + additionalOffset),
          end: function end() {
            return "+=".concat(_this3.elementContainer.scrollWidth - _this3.container.offsetWidth);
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
function processAllTeamMemberCardClickAction() {
  var teamMemberCards = document.querySelectorAll('.icore-team-card-container.has-anchorable-action');
  var _loop = function _loop() {
    var teamMemberCard = teamMemberCards[i];
    teamMemberCard.addEventListener('click', function (evt) {
      evt.preventDefault();
      window.$iCore.actions.onTeamcardClicked(teamMemberCard, evt);
    });
  };
  for (var i = 0; i < teamMemberCards.length; i++) {
    _loop();
  }
}
document.addEventListener('DOMContentLoaded', function () {
  initICOREWPCF7Events();
  initLenis();
  initGSAP();
  removeTitleFromImage();

  // TEAM SETUP
  _ICoreAPI.default.getTemplateAndRemove('template#x-hoh-team-details-template', 'teamDetailsTemplate');
  $iCore.plugins.teamSideDrawer = new _LreSideDrawer.LreSideDrawer(_ICoreAPI.default.getTemplateFromHandle('teamDetailsTemplate').content);
  $iCore.plugins.teamSideDrawer.closeOnClick(true);
  processAllTeamMemberCardClickAction();

  // ABOUT COMPANY SETUP
  $iCore.plugins.aboutCompanyDrawer = new AboutCompanyDrawer(document.getElementById('icore-about-company-drawer'), document.getElementById('icore-about-company-drawer-overlay'));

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
});
window.onload = function () {
  var aboutCompanyDrawerTrigger = document.querySelectorAll('a.microwidget-btn[href="#sidebar-about"]');
  if (aboutCompanyDrawerTrigger.length > 0) {
    _toConsumableArray(aboutCompanyDrawerTrigger).forEach(function (trigger) {
      trigger.addEventListener('click', function (evt) {
        evt.preventDefault();
        $iCore.plugins.aboutCompanyDrawer.show();
      });
    });
  }
};

},{"./Utils/ICoreAPI":2,"./Utils/LreSideDrawer":3,"./Utils/helpers":4}]},{},[5])

