(function(){function r(e,n,t){function o(i,f){if(!n[i]){if(!e[i]){var c="function"==typeof require&&require;if(!f&&c)return c(i,!0);if(u)return u(i,!0);var a=new Error("Cannot find module '"+i+"'");throw a.code="MODULE_NOT_FOUND",a}var p=n[i]={exports:{}};e[i][0].call(p.exports,function(r){var n=e[i][1][r];return o(n||r)},p,p.exports,r,e,n,t)}return n[i].exports}for(var u="function"==typeof require&&require,i=0;i<t.length;i++)o(t[i]);return o}return r})()({1:[function(require,module,exports){
"use strict";

function canInitPhotoswipe() {
  return typeof window.jQuery !== 'undefined' && typeof window.jQuery.fn.initPhotoswipe === 'function';
}
function initPhotoGrids(root) {
  if (!canInitPhotoswipe()) {
    return;
  }
  var $ = window.jQuery;
  var $root = root ? $(root) : $(document);
  $root.find('.icore-photo-grid.dt-gallery-container').addBack('.icore-photo-grid.dt-gallery-container').each(function () {
    var $el = $(this);
    if ($el.data('icore-pswp-ready')) {
      return;
    }
    $el.data('icore-pswp-ready', true);
    $el.initPhotoswipe();
  });
}
function scheduleInit() {
  initPhotoGrids(document);
}
if (document.readyState === 'complete') {
  scheduleInit();
} else {
  window.addEventListener('load', scheduleInit);
}
if (typeof window.jQuery !== 'undefined') {
  window.jQuery(window).on('vc_reload', function () {
    scheduleInit();
  });
}

},{}]},{},[1])

