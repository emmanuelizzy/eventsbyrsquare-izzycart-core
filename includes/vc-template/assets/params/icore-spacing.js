(function(){function r(e,n,t){function o(i,f){if(!n[i]){if(!e[i]){var c="function"==typeof require&&require;if(!f&&c)return c(i,!0);if(u)return u(i,!0);var a=new Error("Cannot find module '"+i+"'");throw a.code="MODULE_NOT_FOUND",a}var p=n[i]={exports:{}};e[i][0].call(p.exports,function(r){var n=e[i][1][r];return o(n||r)},p,p.exports,r,e,n,t)}return n[i].exports}for(var u="function"==typeof require&&require,i=0;i<t.length;i++)o(t[i]);return o}return r})()({1:[function(require,module,exports){
"use strict";

(function ($) {
  "use strict";

  $(document).on("input", ".icore-spacing-field-wrapper .icore-spacing-input", function () {
    var $wrapper = $(this).closest(".icore-spacing-field-wrapper");
    var paramName = $wrapper.data("param-name");

    // Collect values from each input field
    var top = $wrapper.find("[data-spacing-key='top']").val() || "";
    var right = $wrapper.find("[data-spacing-key='right']").val() || "";
    var bottom = $wrapper.find("[data-spacing-key='bottom']").val() || "";
    var left = $wrapper.find("[data-spacing-key='left']").val() || "";

    // Concatenate values into the `top|right|bottom|left` format
    var concatenatedValue = [top, right, bottom, left].join("|");

    // Update the hidden input field
    $wrapper.find("input.wpb_vc_param_value").val(concatenatedValue).trigger("change");
  });
})(jQuery);

},{}]},{},[1])

