(function(){function r(e,n,t){function o(i,f){if(!n[i]){if(!e[i]){var c="function"==typeof require&&require;if(!f&&c)return c(i,!0);if(u)return u(i,!0);var a=new Error("Cannot find module '"+i+"'");throw a.code="MODULE_NOT_FOUND",a}var p=n[i]={exports:{}};e[i][0].call(p.exports,function(r){var n=e[i][1][r];return o(n||r)},p,p.exports,r,e,n,t)}return n[i].exports}for(var u="function"==typeof require&&require,i=0;i<t.length;i++)o(t[i]);return o}return r})()({1:[function(require,module,exports){
"use strict";

(function ($) {
  "use strict";

  $(document).on("input change", ".icore-font-field-wrapper .icore-font-input", function () {
    var $wrapper = $(this).closest(".icore-font-field-wrapper");
    var paramName = $wrapper.data("param-name");

    // Collect values from all font fields
    var fontSize = $wrapper.find("[data-font-key='fontSize']").val() || "";
    var lineHeight = $wrapper.find("[data-font-key='lineHeight']").val() || "";
    var fontWeight = $wrapper.find("[data-font-key='fontWeight']").val() || "";

    // Concatenate values into the `fontSize|lineHeight|fontWeight` format
    var concatenatedValue = [fontSize, lineHeight, fontWeight].join("|");

    // Update the hidden input field
    var $hiddenInput = $wrapper.find("input.wpb_vc_param_value");
    if ($hiddenInput.length) {
      $hiddenInput.val(concatenatedValue).trigger("change");
    }
  });
})(jQuery);

},{}]},{},[1])

