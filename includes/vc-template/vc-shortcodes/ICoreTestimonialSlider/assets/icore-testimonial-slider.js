(function(){function r(e,n,t){function o(i,f){if(!n[i]){if(!e[i]){var c="function"==typeof require&&require;if(!f&&c)return c(i,!0);if(u)return u(i,!0);var a=new Error("Cannot find module '"+i+"'");throw a.code="MODULE_NOT_FOUND",a}var p=n[i]={exports:{}};e[i][0].call(p.exports,function(r){var n=e[i][1][r];return o(n||r)},p,p.exports,r,e,n,t)}return n[i].exports}for(var u="function"==typeof require&&require,i=0;i<t.length;i++)o(t[i]);return o}return r})()({1:[function(require,module,exports){
"use strict";

function _typeof(o) { "@babel/helpers - typeof"; return _typeof = "function" == typeof Symbol && "symbol" == typeof Symbol.iterator ? function (o) { return typeof o; } : function (o) { return o && "function" == typeof Symbol && o.constructor === Symbol && o !== Symbol.prototype ? "symbol" : typeof o; }, _typeof(o); }
function _classCallCheck(a, n) { if (!(a instanceof n)) throw new TypeError("Cannot call a class as a function"); }
function _defineProperties(e, r) { for (var t = 0; t < r.length; t++) { var o = r[t]; o.enumerable = o.enumerable || !1, o.configurable = !0, "value" in o && (o.writable = !0), Object.defineProperty(e, _toPropertyKey(o.key), o); } }
function _createClass(e, r, t) { return r && _defineProperties(e.prototype, r), t && _defineProperties(e, t), Object.defineProperty(e, "prototype", { writable: !1 }), e; }
function ownKeys(e, r) { var t = Object.keys(e); if (Object.getOwnPropertySymbols) { var o = Object.getOwnPropertySymbols(e); r && (o = o.filter(function (r) { return Object.getOwnPropertyDescriptor(e, r).enumerable; })), t.push.apply(t, o); } return t; }
function _objectSpread(e) { for (var r = 1; r < arguments.length; r++) { var t = null != arguments[r] ? arguments[r] : {}; r % 2 ? ownKeys(Object(t), !0).forEach(function (r) { _defineProperty(e, r, t[r]); }) : Object.getOwnPropertyDescriptors ? Object.defineProperties(e, Object.getOwnPropertyDescriptors(t)) : ownKeys(Object(t)).forEach(function (r) { Object.defineProperty(e, r, Object.getOwnPropertyDescriptor(t, r)); }); } return e; }
function _defineProperty(e, r, t) { return (r = _toPropertyKey(r)) in e ? Object.defineProperty(e, r, { value: t, enumerable: !0, configurable: !0, writable: !0 }) : e[r] = t, e; }
function _toPropertyKey(t) { var i = _toPrimitive(t, "string"); return "symbol" == _typeof(i) ? i : i + ""; }
function _toPrimitive(t, r) { if ("object" != _typeof(t) || !t) return t; var e = t[Symbol.toPrimitive]; if (void 0 !== e) { var i = e.call(t, r || "default"); if ("object" != _typeof(i)) return i; throw new TypeError("@@toPrimitive must return a primitive value."); } return ("string" === r ? String : Number)(t); }
var PLAY_ICON = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>';
var PAUSE_ICON = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M6 5h4v14H6zm8 0h4v14h-4z"/></svg>';
function isPhoneViewport() {
  return window.matchMedia('(max-width: 767px)').matches;
}
function resolveSlide(slide, root) {
  if (!slide || !root || !slide.classList.contains('slick-cloned')) {
    return slide;
  }
  var index = slide.getAttribute('data-slide-index');
  if (index == null) {
    return slide;
  }
  return root.querySelector(".icore-testimonial-slider__slide[data-slide-index=\"".concat(index, "\"]:not(.slick-cloned)")) || slide;
}
var footerTranscripts = null;
function readFooterTranscripts() {
  if (footerTranscripts) {
    return footerTranscripts;
  }
  var el = document.getElementById('icore-ts-transcripts');
  if (!el || !el.textContent) {
    footerTranscripts = {};
    return footerTranscripts;
  }
  try {
    footerTranscripts = JSON.parse(el.textContent) || {};
  } catch (error) {
    footerTranscripts = {};
  }
  return footerTranscripts;
}
function parsePayload(slide, root) {
  var source = resolveSlide(slide, root);
  var raw = source === null || source === void 0 ? void 0 : source.getAttribute('data-testimonial-payload');
  if (!raw) {
    return null;
  }
  try {
    var payload = JSON.parse(raw);
    payload.transcript = payload.transcript || '';
    if (!payload.transcript) {
      var id = source.getAttribute('data-testimonial-id');
      var map = readFooterTranscripts();
      payload.transcript = id && (map[id] || map[Number(id)]) || '';
    }
    return payload;
  } catch (error) {
    return null;
  }
}
function parseSlickSettings(root) {
  var defaults = {
    fade: true,
    speed: 500,
    autoplay: false,
    autoplaySpeed: 5000,
    pauseOnHover: true,
    infinite: false
  };
  try {
    return _objectSpread(_objectSpread({}, defaults), JSON.parse(root.getAttribute('data-slick-settings') || '{}'));
  } catch (error) {
    return defaults;
  }
}
function formatTime(seconds) {
  var safe = Number.isFinite(seconds) ? Math.max(0, seconds) : 0;
  var mins = Math.floor(safe / 60);
  var secs = Math.floor(safe % 60);
  return "".concat(mins, ":").concat(String(secs).padStart(2, '0'));
}
function initialFromName(name) {
  var cleaned = (name || '').trim();
  return cleaned ? cleaned.charAt(0).toUpperCase() : 'C';
}
function vttToSeconds(stamp) {
  var parts = String(stamp).trim().split(':');
  if (parts.length === 3) {
    return Number(parts[0]) * 3600 + Number(parts[1]) * 60 + Number(parts[2]);
  }
  if (parts.length === 2) {
    return Number(parts[0]) * 60 + Number(parts[1]);
  }
  return Number(stamp) || 0;
}
function parseTranscriptCues(raw) {
  var text = String(raw || '').replace(/^\uFEFF/, '').trim();
  if (!text) {
    return [];
  }
  if (!/^WEBVTT/i.test(text)) {
    return [{
      start: 0,
      end: Number.POSITIVE_INFINITY,
      text: text
    }];
  }
  var body = text.replace(/^WEBVTT[^\n]*\n?/i, '').trim();
  var blocks = body.split(/\n\s*\n/);
  var timeRe = /(\d{2}:\d{2}:\d{2}\.\d{3})\s+-->\s+(\d{2}:\d{2}:\d{2}\.\d{3})/;
  var cues = [];
  blocks.forEach(function (block) {
    var lines = block.split('\n').map(function (line) {
      return line.trim();
    }).filter(Boolean);
    var timeLine = lines.find(function (line) {
      return timeRe.test(line);
    });
    if (!timeLine) {
      return;
    }
    var match = timeLine.match(timeRe);
    var cueText = lines.filter(function (line) {
      return line !== timeLine && !/^\d+$/.test(line);
    }).join(' ').trim();
    if (!cueText) {
      return;
    }
    cues.push({
      start: vttToSeconds(match[1]),
      end: vttToSeconds(match[2]),
      text: cueText
    });
  });
  return cues;
}
function renderTranscriptCues(container, cues, onSeek, emptyEl) {
  if (!container) {
    return;
  }
  container.innerHTML = '';
  if (!cues.length) {
    container.hidden = true;
    if (emptyEl) {
      emptyEl.hidden = false;
    }
    return;
  }
  container.hidden = false;
  if (emptyEl) {
    emptyEl.hidden = true;
  }
  cues.forEach(function (cue) {
    var line = document.createElement('span');
    line.className = 'icore-ts-cue';
    line.dataset.start = String(cue.start);
    line.dataset.end = String(cue.end);
    line.textContent = cue.text;
    line.addEventListener('click', function () {
      return onSeek(cue.start);
    });
    container.appendChild(line);
  });
}
function highlightTranscriptCues(container, currentTime) {
  if (!container) {
    return;
  }
  var newlyActive = null;
  container.querySelectorAll('.icore-ts-cue').forEach(function (el) {
    var start = Number(el.dataset.start);
    var end = Number(el.dataset.end);
    var active = currentTime >= start && currentTime < end;
    var wasActive = el.classList.contains('is-active');
    el.classList.toggle('is-active', active);
    if (active && !wasActive) {
      newlyActive = el;
    }
  });
  if (newlyActive) {
    newlyActive.scrollIntoView({
      block: 'nearest',
      inline: 'nearest',
      behavior: 'smooth'
    });
  }
}
function pauseLenis() {
  var _window$$iCore;
  if ((_window$$iCore = window.$iCore) !== null && _window$$iCore !== void 0 && _window$$iCore.lenis) {
    window.$iCore.actions.destroyLenis();
  }
}
function resumeLenis() {
  var _window$$iCore2;
  if (!((_window$$iCore2 = window.$iCore) !== null && _window$$iCore2 !== void 0 && _window$$iCore2.lenis)) {
    var _window$$iCore3;
    (_window$$iCore3 = window.$iCore) === null || _window$$iCore3 === void 0 || (_window$$iCore3 = _window$$iCore3.actions) === null || _window$$iCore3 === void 0 || _window$$iCore3.initializeLenis();
  }
}
var ICoreTestimonialSlider = /*#__PURE__*/function () {
  function ICoreTestimonialSlider(root) {
    var _this$overlayHost, _this$overlayHost2, _this$overlayHost3, _this$overlayHost4;
    _classCallCheck(this, ICoreTestimonialSlider);
    this.root = root;
    this.track = root.querySelector('.icore-testimonial-slider__track');
    this.slides = Array.from(root.querySelectorAll('.icore-testimonial-slider__slide'));
    this.index = Math.max(0, this.slides.findIndex(function (slide) {
      return slide.classList.contains('is-active');
    }));
    this.plyr = null;
    this.wavesurfer = null;
    this.fallbackAudio = null;
    this.activeOverlay = null;
    this.$track = null;
    this.slickReady = false;
    this.overlayHost = document.querySelector('[data-icore-ts-overlays]');
    this.videoOverlay = ((_this$overlayHost = this.overlayHost) === null || _this$overlayHost === void 0 ? void 0 : _this$overlayHost.querySelector('[data-ts-overlay="video"]')) || null;
    this.imageOverlay = ((_this$overlayHost2 = this.overlayHost) === null || _this$overlayHost2 === void 0 ? void 0 : _this$overlayHost2.querySelector('[data-ts-overlay="image"]')) || null;
    this.whatsappOverlay = ((_this$overlayHost3 = this.overlayHost) === null || _this$overlayHost3 === void 0 ? void 0 : _this$overlayHost3.querySelector('[data-ts-overlay="whatsapp"]')) || null;
    this.audioSheet = ((_this$overlayHost4 = this.overlayHost) === null || _this$overlayHost4 === void 0 ? void 0 : _this$overlayHost4.querySelector('[data-ts-overlay="audio"]')) || null;
    this.initCarousel();
    this.bindSlider();
    this.bindOverlays();
  }
  return _createClass(ICoreTestimonialSlider, [{
    key: "initCarousel",
    value: function initCarousel() {
      var _$$fn;
      var $ = window.jQuery;
      if (this.slides.length < 2 || !this.track || !($ !== null && $ !== void 0 && (_$$fn = $.fn) !== null && _$$fn !== void 0 && _$$fn.slick)) {
        return;
      }
      var settings = parseSlickSettings(this.root);
      var prev = this.root.querySelector('.icore-testimonial-slider__arrow--prev');
      var next = this.root.querySelector('.icore-testimonial-slider__arrow--next');
      this.$track = $(this.track);
      this.$track.slick({
        slidesToShow: 1,
        slidesToScroll: 1,
        fade: !!settings.fade,
        speed: Number(settings.speed) || 500,
        cssEase: settings.fade ? 'linear' : 'ease',
        autoplay: !!settings.autoplay,
        autoplaySpeed: Number(settings.autoplaySpeed) || 5000,
        pauseOnHover: settings.pauseOnHover !== false,
        infinite: !!settings.infinite,
        adaptiveHeight: true,
        arrows: !!(prev && next),
        prevArrow: prev || false,
        nextArrow: next || false,
        dots: false
      });
      this.slickReady = true;
    }
  }, {
    key: "bindSlider",
    value: function bindSlider() {
      var _this = this;
      this.root.addEventListener('click', function (event) {
        var button = event.target.closest('[data-testimonial-open]');
        if (!button || !_this.root.contains(button)) {
          return;
        }
        event.preventDefault();
        var slide = button.closest('.icore-testimonial-slider__slide');
        var payload = slide ? parsePayload(slide, _this.root) : null;
        var type = button.getAttribute('data-testimonial-open');
        if (!payload || !type) {
          return;
        }
        _this.openOverlay(type, payload);
      });
      if (this.slickReady) {
        return;
      }
      var prev = this.root.querySelector('.icore-testimonial-slider__arrow--prev');
      var next = this.root.querySelector('.icore-testimonial-slider__arrow--next');
      prev === null || prev === void 0 || prev.addEventListener('click', function () {
        return _this.go(-1);
      });
      next === null || next === void 0 || next.addEventListener('click', function () {
        return _this.go(1);
      });
    }
  }, {
    key: "go",
    value: function go(step) {
      if (this.slickReady) {
        if (step > 0) {
          this.$track.slick('slickNext');
        } else {
          this.$track.slick('slickPrev');
        }
        return;
      }
      if (this.slides.length < 2) {
        return;
      }
      this.slides[this.index].classList.remove('is-active');
      this.index = (this.index + step + this.slides.length) % this.slides.length;
      this.slides[this.index].classList.add('is-active');
    }
  }, {
    key: "pauseCarousel",
    value: function pauseCarousel() {
      if (this.slickReady) {
        this.$track.slick('slickPause');
      }
    }
  }, {
    key: "resumeCarousel",
    value: function resumeCarousel() {
      var settings = parseSlickSettings(this.root);
      if (this.slickReady && settings.autoplay) {
        this.$track.slick('slickPlay');
      }
    }
  }, {
    key: "bindOverlays",
    value: function bindOverlays() {
      var _host$querySelector;
      var host = this.overlayHost;
      if (!host || ICoreTestimonialSlider.overlaysBound) {
        return;
      }
      ICoreTestimonialSlider.overlaysBound = true;
      host.querySelectorAll('[data-ts-close]').forEach(function (el) {
        el.addEventListener('click', function () {
          var _ICoreTestimonialSlid;
          return (_ICoreTestimonialSlid = ICoreTestimonialSlider.active) === null || _ICoreTestimonialSlid === void 0 ? void 0 : _ICoreTestimonialSlid.closeOverlays();
        });
      });
      document.addEventListener('keydown', function (event) {
        var _ICoreTestimonialSlid2;
        if (event.key === 'Escape' && (_ICoreTestimonialSlid2 = ICoreTestimonialSlider.active) !== null && _ICoreTestimonialSlid2 !== void 0 && _ICoreTestimonialSlid2.activeOverlay) {
          ICoreTestimonialSlider.active.closeOverlays();
        }
      });
      (_host$querySelector = host.querySelector('[data-ts-audio-toggle]')) === null || _host$querySelector === void 0 || _host$querySelector.addEventListener('click', function () {
        var _ICoreTestimonialSlid3;
        (_ICoreTestimonialSlid3 = ICoreTestimonialSlider.active) === null || _ICoreTestimonialSlid3 === void 0 || _ICoreTestimonialSlid3.toggleAudio();
      });
      this.bindSheetDrag();
      this.bindVideoSheet();
    }
  }, {
    key: "bindSheetDrag",
    value: function bindSheetDrag() {
      var sheet = this.audioSheet;
      var handle = sheet === null || sheet === void 0 ? void 0 : sheet.querySelector('.icore-ts-sheet__handle');
      var panel = sheet === null || sheet === void 0 ? void 0 : sheet.querySelector('.icore-ts-sheet__panel');
      if (!handle || !panel) {
        return;
      }
      var startY = 0;
      var offsetY = 0;
      var dragging = false;
      var onMove = function onMove(event) {
        if (!dragging) {
          return;
        }
        offsetY = Math.max(0, event.clientY - startY);
        panel.style.transform = "translateY(".concat(offsetY, "px)");
      };
      var _onUp = function onUp() {
        if (!dragging) {
          return;
        }
        dragging = false;
        panel.classList.remove('is-dragging');
        window.removeEventListener('pointermove', onMove);
        window.removeEventListener('pointerup', _onUp);
        window.removeEventListener('pointercancel', _onUp);
        if (offsetY > 80) {
          var _ICoreTestimonialSlid4;
          (_ICoreTestimonialSlid4 = ICoreTestimonialSlider.active) === null || _ICoreTestimonialSlid4 === void 0 || _ICoreTestimonialSlid4.closeOverlays();
          return;
        }
        panel.style.transform = '';
        panel.classList.add('is-open');
      };
      handle.addEventListener('pointerdown', function (event) {
        if (!panel.classList.contains('is-open') || event.button !== 0) {
          return;
        }
        dragging = true;
        startY = event.clientY;
        offsetY = 0;
        panel.classList.add('is-dragging');
        window.addEventListener('pointermove', onMove);
        window.addEventListener('pointerup', _onUp);
        window.addEventListener('pointercancel', _onUp);
      });
    }
  }, {
    key: "bindVideoSheet",
    value: function bindVideoSheet() {
      var overlay = this.videoOverlay;
      var aside = overlay === null || overlay === void 0 ? void 0 : overlay.querySelector('[data-ts-video-sheet]');
      var peek = overlay === null || overlay === void 0 ? void 0 : overlay.querySelector('[data-ts-video-peek]');
      var handle = overlay === null || overlay === void 0 ? void 0 : overlay.querySelector('[data-ts-video-handle]');
      var player = overlay === null || overlay === void 0 ? void 0 : overlay.querySelector('.icore-ts-video__player');
      if (!overlay || !aside || !peek) {
        return;
      }
      var startY = 0;
      var offsetY = 0;
      var dragging = false;
      var didDrag = false;
      peek.addEventListener('click', function (event) {
        var _ICoreTestimonialSlid6;
        if (!isPhoneViewport() || aside.hidden) {
          return;
        }
        if (didDrag) {
          didDrag = false;
          event.preventDefault();
          return;
        }
        if (aside.classList.contains('is-expanded')) {
          var _ICoreTestimonialSlid5;
          (_ICoreTestimonialSlid5 = ICoreTestimonialSlider.active) === null || _ICoreTestimonialSlid5 === void 0 || _ICoreTestimonialSlid5.collapseVideoSheet();
          return;
        }
        (_ICoreTestimonialSlid6 = ICoreTestimonialSlider.active) === null || _ICoreTestimonialSlid6 === void 0 || _ICoreTestimonialSlid6.expandVideoSheet();
      });
      peek.addEventListener('keydown', function (event) {
        var _ICoreTestimonialSlid8;
        if (!isPhoneViewport() || aside.hidden) {
          return;
        }
        if (event.key !== 'Enter' && event.key !== ' ') {
          return;
        }
        event.preventDefault();
        if (aside.classList.contains('is-expanded')) {
          var _ICoreTestimonialSlid7;
          (_ICoreTestimonialSlid7 = ICoreTestimonialSlider.active) === null || _ICoreTestimonialSlid7 === void 0 || _ICoreTestimonialSlid7.collapseVideoSheet();
          return;
        }
        (_ICoreTestimonialSlid8 = ICoreTestimonialSlider.active) === null || _ICoreTestimonialSlid8 === void 0 || _ICoreTestimonialSlid8.expandVideoSheet();
      });
      player === null || player === void 0 || player.addEventListener('pointerdown', function (event) {
        var _ICoreTestimonialSlid9;
        if (!isPhoneViewport() || aside.hidden || !aside.classList.contains('is-expanded')) {
          return;
        }
        if (event.target.closest('.plyr__controls, .plyr__control')) {
          return;
        }
        (_ICoreTestimonialSlid9 = ICoreTestimonialSlider.active) === null || _ICoreTestimonialSlid9 === void 0 || _ICoreTestimonialSlid9.collapseVideoSheet();
      });
      if (!handle) {
        return;
      }
      var onMove = function onMove(event) {
        if (!dragging) {
          return;
        }
        offsetY = Math.max(0, event.clientY - startY);
        aside.style.transform = "translateY(".concat(offsetY, "px)");
      };
      var _onUp2 = function onUp() {
        if (!dragging) {
          return;
        }
        dragging = false;
        aside.classList.remove('is-dragging');
        window.removeEventListener('pointermove', onMove);
        window.removeEventListener('pointerup', _onUp2);
        window.removeEventListener('pointercancel', _onUp2);
        if (offsetY > 10) {
          didDrag = true;
        }
        if (offsetY > 80) {
          var _ICoreTestimonialSlid10;
          (_ICoreTestimonialSlid10 = ICoreTestimonialSlider.active) === null || _ICoreTestimonialSlid10 === void 0 || _ICoreTestimonialSlid10.collapseVideoSheet();
          return;
        }
        aside.style.transform = '';
      };
      handle.addEventListener('pointerdown', function (event) {
        if (!isPhoneViewport() || aside.hidden || !aside.classList.contains('is-expanded') || event.button !== 0) {
          return;
        }
        dragging = true;
        startY = event.clientY;
        offsetY = 0;
        aside.classList.add('is-dragging');
        window.addEventListener('pointermove', onMove);
        window.addEventListener('pointerup', _onUp2);
        window.addEventListener('pointercancel', _onUp2);
      });
    }
  }, {
    key: "expandVideoSheet",
    value: function expandVideoSheet() {
      var _this$videoOverlay, _this$videoOverlay2;
      var aside = (_this$videoOverlay = this.videoOverlay) === null || _this$videoOverlay === void 0 ? void 0 : _this$videoOverlay.querySelector('[data-ts-video-sheet]');
      var peek = (_this$videoOverlay2 = this.videoOverlay) === null || _this$videoOverlay2 === void 0 ? void 0 : _this$videoOverlay2.querySelector('[data-ts-video-peek]');
      if (!aside || aside.hidden) {
        return;
      }
      aside.classList.add('is-expanded');
      aside.style.transform = '';
      peek === null || peek === void 0 || peek.setAttribute('aria-expanded', 'true');
    }
  }, {
    key: "collapseVideoSheet",
    value: function collapseVideoSheet() {
      var _this$videoOverlay3, _this$videoOverlay4;
      var aside = (_this$videoOverlay3 = this.videoOverlay) === null || _this$videoOverlay3 === void 0 ? void 0 : _this$videoOverlay3.querySelector('[data-ts-video-sheet]');
      var peek = (_this$videoOverlay4 = this.videoOverlay) === null || _this$videoOverlay4 === void 0 ? void 0 : _this$videoOverlay4.querySelector('[data-ts-video-peek]');
      if (!aside) {
        return;
      }
      aside.classList.remove('is-expanded', 'is-dragging');
      aside.style.transform = '';
      peek === null || peek === void 0 || peek.setAttribute('aria-expanded', 'false');
    }
  }, {
    key: "resetVideoSheet",
    value: function resetVideoSheet() {
      var overlay = this.videoOverlay;
      var aside = overlay === null || overlay === void 0 ? void 0 : overlay.querySelector('[data-ts-video-sheet]');
      this.collapseVideoSheet();
      overlay === null || overlay === void 0 || overlay.classList.remove('has-video-sheet');
      if (aside) {
        aside.hidden = false;
      }
    }
  }, {
    key: "openOverlay",
    value: function openOverlay(type, payload) {
      var _ICoreTestimonialSlid11;
      (_ICoreTestimonialSlid11 = ICoreTestimonialSlider.active) === null || _ICoreTestimonialSlid11 === void 0 || _ICoreTestimonialSlid11.closeOverlays(true);
      ICoreTestimonialSlider.active = this;
      if (type === 'video') {
        this.openVideo(payload);
      } else if (type === 'image') {
        this.openImage(payload);
      } else if (type === 'whatsapp') {
        this.openWhatsApp(payload);
      } else if (type === 'audio') {
        this.openAudio(payload);
      }
    }
  }, {
    key: "openVideo",
    value: function openVideo(payload) {
      var _this2 = this;
      var overlay = this.videoOverlay;
      var video = overlay === null || overlay === void 0 ? void 0 : overlay.querySelector('.icore-ts-video__el');
      if (!overlay || !video || !payload.mediaUrl) {
        return;
      }
      overlay.querySelector('[data-ts-video-author]').textContent = payload.author || '';
      var cues = parseTranscriptCues(payload.transcript);
      var aside = overlay.querySelector('[data-ts-video-sheet]');
      var peek = overlay.querySelector('[data-ts-video-peek]');
      var phone = isPhoneViewport();
      this.collapseVideoSheet();
      if (aside) {
        aside.hidden = phone && !cues.length;
        overlay.classList.toggle('has-video-sheet', phone && cues.length > 0);
      }
      if (peek) {
        peek.setAttribute('aria-expanded', 'false');
        if (phone && cues.length) {
          peek.setAttribute('role', 'button');
          peek.tabIndex = 0;
        } else {
          peek.removeAttribute('role');
          peek.removeAttribute('tabindex');
        }
      }
      renderTranscriptCues(overlay.querySelector('[data-ts-video-transcript]'), cues, function (time) {
        return _this2.seekTo(time);
      }, overlay.querySelector('[data-ts-video-empty]'));
      this.syncVideoLayout({
        width: Number(payload.mediaWidth) || 0,
        height: Number(payload.mediaHeight) || 0
      });
      overlay.hidden = false;
      this.activeOverlay = overlay;
      this.lockPage();
      if (window.Plyr && !this.plyr) {
        var _window$iCoreTestimon;
        video.src = payload.mediaUrl;
        this.plyr = new window.Plyr(video, {
          iconUrl: ((_window$iCoreTestimon = window.iCoreTestimonialSlider) === null || _window$iCoreTestimon === void 0 ? void 0 : _window$iCoreTestimon.plyrIconUrl) || '',
          hideControls: false,
          controls: ['play-large', 'play', 'progress', 'current-time', 'mute', 'volume', 'settings', 'fullscreen']
        });
        this.plyr.on('loadedmetadata', function () {
          return _this2.syncVideoLayout();
        });
        this.plyr.on('timeupdate', function () {
          highlightTranscriptCues(_this2.videoOverlay.querySelector('[data-ts-video-transcript]'), _this2.plyr.currentTime);
        });
      } else if (this.plyr) {
        this.plyr.source = {
          type: 'video',
          sources: [{
            src: payload.mediaUrl
          }]
        };
      } else {
        video.src = payload.mediaUrl;
        video.onloadedmetadata = function () {
          return _this2.syncVideoLayout();
        };
        video.ontimeupdate = function () {
          highlightTranscriptCues(overlay.querySelector('[data-ts-video-transcript]'), video.currentTime);
        };
      }
      this.syncVideoLayout({
        width: Number(payload.mediaWidth) || 0,
        height: Number(payload.mediaHeight) || 0
      });
      var playPromise = this.plyr ? this.plyr.play() : video.play();
      if (playPromise && typeof playPromise.catch === 'function') {
        playPromise.catch(function () {});
      }
    }
  }, {
    key: "syncVideoLayout",
    value: function syncVideoLayout(fallback) {
      var _this$videoOverlay5, _this$plyr, _this$videoOverlay6;
      var dialog = (_this$videoOverlay5 = this.videoOverlay) === null || _this$videoOverlay5 === void 0 ? void 0 : _this$videoOverlay5.querySelector('.icore-ts-video');
      var media = ((_this$plyr = this.plyr) === null || _this$plyr === void 0 ? void 0 : _this$plyr.media) || ((_this$videoOverlay6 = this.videoOverlay) === null || _this$videoOverlay6 === void 0 ? void 0 : _this$videoOverlay6.querySelector('.icore-ts-video__el'));
      if (!dialog) {
        return;
      }
      var width = media && media.videoWidth || (fallback === null || fallback === void 0 ? void 0 : fallback.width) || 0;
      var height = media && media.videoHeight || (fallback === null || fallback === void 0 ? void 0 : fallback.height) || 0;
      if (!width || !height) {
        return;
      }
      var portrait = width < height;
      dialog.classList.toggle('is-portrait', portrait);
      dialog.classList.toggle('is-landscape', !portrait);
    }
  }, {
    key: "openImage",
    value: function openImage(payload) {
      var overlay = this.imageOverlay;
      var img = overlay === null || overlay === void 0 ? void 0 : overlay.querySelector('[data-ts-image]');
      if (!overlay || !img || !payload.mediaUrl) {
        return;
      }
      img.src = payload.mediaUrl;
      img.alt = payload.mediaAlt || payload.author || '';
      overlay.hidden = false;
      this.activeOverlay = overlay;
      this.lockPage();
    }
  }, {
    key: "resetImageOverlay",
    value: function resetImageOverlay() {
      var _this$imageOverlay;
      var img = (_this$imageOverlay = this.imageOverlay) === null || _this$imageOverlay === void 0 ? void 0 : _this$imageOverlay.querySelector('[data-ts-image]');
      if (img) {
        img.removeAttribute('src');
        img.alt = '';
      }
    }
  }, {
    key: "openWhatsApp",
    value: function openWhatsApp(payload) {
      var overlay = this.whatsappOverlay;
      if (!overlay) {
        return;
      }
      var name = payload.waName || payload.author || '';
      overlay.querySelector('[data-ts-wa-name]').textContent = name;
      overlay.querySelector('[data-ts-wa-initial]').textContent = initialFromName(name);
      overlay.querySelector('[data-ts-wa-message]').textContent = payload.waMessage || '';
      var clock = overlay.querySelector('[data-ts-wa-clock]');
      if (clock) {
        var now = new Date();
        clock.textContent = "".concat(now.getHours(), ":").concat(String(now.getMinutes()).padStart(2, '0'));
      }
      var reply = overlay.querySelector('[data-ts-wa-reply]');
      if (payload.waReply) {
        reply.hidden = false;
        reply.textContent = payload.waReply;
      } else {
        reply.hidden = true;
        reply.textContent = '';
      }
      overlay.hidden = false;
      this.activeOverlay = overlay;
      this.lockPage();
    }
  }, {
    key: "openAudio",
    value: function openAudio(payload) {
      var _this3 = this;
      var sheet = this.audioSheet;
      var wave = sheet === null || sheet === void 0 ? void 0 : sheet.querySelector('[data-ts-audio-wave]');
      var missing = sheet === null || sheet === void 0 ? void 0 : sheet.querySelector('[data-ts-audio-missing]');
      var playBtn = sheet === null || sheet === void 0 ? void 0 : sheet.querySelector('[data-ts-audio-toggle]');
      var player = sheet === null || sheet === void 0 ? void 0 : sheet.querySelector('.icore-ts-sheet__player');
      var timeEl = sheet === null || sheet === void 0 ? void 0 : sheet.querySelector('[data-ts-audio-time]');
      if (!sheet) {
        return;
      }
      var name = payload.author || '';
      sheet.querySelector('[data-ts-audio-author]').textContent = name;
      sheet.querySelector('[data-ts-audio-initial]').textContent = initialFromName(name);
      var cues = parseTranscriptCues(payload.transcript);
      var panel = sheet.querySelector('.icore-ts-sheet__panel');
      panel === null || panel === void 0 || panel.classList.toggle('has-transcript', cues.length > 0);
      renderTranscriptCues(sheet.querySelector('[data-ts-audio-transcript]'), cues, function (time) {
        return _this3.seekTo(time);
      });
      sheet.hidden = false;
      this.activeOverlay = sheet;
      this.lockPage();
      requestAnimationFrame(function () {
        var _sheet$querySelector, _sheet$querySelector2;
        (_sheet$querySelector = sheet.querySelector('.icore-ts-sheet__backdrop')) === null || _sheet$querySelector === void 0 || _sheet$querySelector.classList.add('is-visible');
        (_sheet$querySelector2 = sheet.querySelector('.icore-ts-sheet__panel')) === null || _sheet$querySelector2 === void 0 || _sheet$querySelector2.classList.add('is-open');
      });
      var hasUrl = !!payload.mediaUrl;
      if (missing) {
        missing.hidden = hasUrl;
      }
      if (playBtn) {
        playBtn.disabled = !hasUrl;
      }
      if (player) {
        player.hidden = !hasUrl;
      }
      if (timeEl) {
        timeEl.hidden = !hasUrl;
      }
      if (!hasUrl) {
        return;
      }
      this.destroyAudio();
      if (window.WaveSurfer && wave) {
        wave.hidden = false;
        this.wavesurfer = window.WaveSurfer.create({
          container: wave,
          url: payload.mediaUrl,
          height: 64,
          barWidth: 2,
          barGap: 2,
          barRadius: 2,
          waveColor: '#1a1a1a',
          progressColor: '#CBA318',
          cursorColor: '#CBA318',
          cursorWidth: 1
        });
        this.wavesurfer.on('ready', function () {
          _this3.updateAudioTime();
          _this3.wavesurfer.play().catch(function () {
            _this3.syncAudioButton();
          });
          _this3.syncAudioButton();
        });
        this.wavesurfer.on('timeupdate', function () {
          _this3.updateAudioTime();
          highlightTranscriptCues(_this3.audioSheet.querySelector('[data-ts-audio-transcript]'), _this3.wavesurfer.getCurrentTime());
        });
        this.wavesurfer.on('play', function () {
          return _this3.syncAudioButton();
        });
        this.wavesurfer.on('pause', function () {
          return _this3.syncAudioButton();
        });
        this.wavesurfer.on('finish', function () {
          return _this3.syncAudioButton();
        });
        return;
      }
      if (wave) {
        wave.hidden = true;
      }
      this.fallbackAudio = new Audio(payload.mediaUrl);
      this.fallbackAudio.addEventListener('timeupdate', function () {
        _this3.updateAudioTime();
        highlightTranscriptCues(_this3.audioSheet.querySelector('[data-ts-audio-transcript]'), _this3.fallbackAudio.currentTime);
      });
      this.fallbackAudio.addEventListener('play', function () {
        return _this3.syncAudioButton();
      });
      this.fallbackAudio.addEventListener('pause', function () {
        return _this3.syncAudioButton();
      });
      this.fallbackAudio.addEventListener('ended', function () {
        return _this3.syncAudioButton();
      });
      this.fallbackAudio.addEventListener('loadedmetadata', function () {
        return _this3.updateAudioTime();
      });
      this.fallbackAudio.play().catch(function () {
        _this3.syncAudioButton();
      });
      this.syncAudioButton();
    }
  }, {
    key: "toggleAudio",
    value: function toggleAudio() {
      if (this.wavesurfer) {
        this.wavesurfer.playPause();
        this.syncAudioButton();
        return;
      }
      if (this.fallbackAudio) {
        if (this.fallbackAudio.paused) {
          this.fallbackAudio.play();
        } else {
          this.fallbackAudio.pause();
        }
        this.syncAudioButton();
      }
    }
  }, {
    key: "isAudioPlaying",
    value: function isAudioPlaying() {
      if (this.wavesurfer) {
        return this.wavesurfer.isPlaying();
      }
      if (this.fallbackAudio) {
        return !this.fallbackAudio.paused;
      }
      return false;
    }
  }, {
    key: "updateAudioTime",
    value: function updateAudioTime() {
      var _this$audioSheet;
      var timeEl = (_this$audioSheet = this.audioSheet) === null || _this$audioSheet === void 0 ? void 0 : _this$audioSheet.querySelector('[data-ts-audio-time]');
      if (!timeEl) {
        return;
      }
      if (this.wavesurfer) {
        timeEl.textContent = "".concat(formatTime(this.wavesurfer.getCurrentTime()), " / ").concat(formatTime(this.wavesurfer.getDuration()));
        return;
      }
      if (this.fallbackAudio) {
        timeEl.textContent = "".concat(formatTime(this.fallbackAudio.currentTime), " / ").concat(formatTime(this.fallbackAudio.duration));
      }
    }
  }, {
    key: "seekTo",
    value: function seekTo(seconds) {
      if (this.activeOverlay === this.audioSheet) {
        if (this.wavesurfer) {
          this.wavesurfer.setTime(seconds);
          this.wavesurfer.play();
          this.syncAudioButton();
          return;
        }
        if (this.fallbackAudio) {
          this.fallbackAudio.currentTime = seconds;
          this.fallbackAudio.play();
          this.syncAudioButton();
          return;
        }
      }
      if (this.activeOverlay === this.videoOverlay) {
        var _this$videoOverlay7;
        if (this.plyr) {
          this.plyr.currentTime = seconds;
          this.plyr.play();
          return;
        }
        var video = (_this$videoOverlay7 = this.videoOverlay) === null || _this$videoOverlay7 === void 0 ? void 0 : _this$videoOverlay7.querySelector('.icore-ts-video__el');
        if (video) {
          video.currentTime = seconds;
          video.play();
        }
      }
    }
  }, {
    key: "syncAudioButton",
    value: function syncAudioButton() {
      var _this$audioSheet2;
      var icon = (_this$audioSheet2 = this.audioSheet) === null || _this$audioSheet2 === void 0 ? void 0 : _this$audioSheet2.querySelector('[data-ts-audio-play-icon]');
      if (!icon) {
        return;
      }
      icon.innerHTML = this.isAudioPlaying() ? PAUSE_ICON : PLAY_ICON;
    }
  }, {
    key: "closeOverlays",
    value: function closeOverlays() {
      var _this$videoOverlay8,
        _this4 = this;
      var keepLock = arguments.length > 0 && arguments[0] !== undefined ? arguments[0] : false;
      if (this.plyr) {
        this.plyr.pause();
      }
      var video = (_this$videoOverlay8 = this.videoOverlay) === null || _this$videoOverlay8 === void 0 ? void 0 : _this$videoOverlay8.querySelector('.icore-ts-video__el');
      if (video && !this.plyr) {
        video.pause();
      }
      this.destroyAudio();
      this.resetVideoSheet();
      this.resetImageOverlay();
      this.videoOverlay && (this.videoOverlay.hidden = true);
      this.imageOverlay && (this.imageOverlay.hidden = true);
      this.whatsappOverlay && (this.whatsappOverlay.hidden = true);
      var finish = function finish() {
        _this4.activeOverlay = null;
        if (ICoreTestimonialSlider.active === _this4) {
          ICoreTestimonialSlider.active = keepLock ? _this4 : null;
        }
        if (!keepLock) {
          _this4.unlockPage();
        }
      };
      if (this.audioSheet && this.activeOverlay === this.audioSheet) {
        this.dismissAudioSheet(keepLock, finish);
        return;
      }
      if (this.audioSheet) {
        this.audioSheet.hidden = true;
      }
      finish();
    }
  }, {
    key: "dismissAudioSheet",
    value: function dismissAudioSheet(instant, onDone) {
      var sheet = this.audioSheet;
      var panel = sheet === null || sheet === void 0 ? void 0 : sheet.querySelector('.icore-ts-sheet__panel');
      var backdrop = sheet === null || sheet === void 0 ? void 0 : sheet.querySelector('.icore-ts-sheet__backdrop');
      if (!sheet || !panel) {
        onDone();
        return;
      }
      var hide = function hide() {
        panel.style.transform = '';
        panel.classList.remove('is-open', 'is-dragging', 'has-transcript');
        backdrop === null || backdrop === void 0 || backdrop.classList.remove('is-visible');
        sheet.hidden = true;
        onDone();
      };
      if (instant) {
        hide();
        return;
      }
      panel.classList.remove('is-open', 'is-dragging');
      panel.style.transform = '';
      backdrop === null || backdrop === void 0 || backdrop.classList.remove('is-visible');
      var settled = false;
      var startedAt = Date.now();
      var settle = function settle() {
        if (settled) {
          return;
        }
        settled = true;
        panel.removeEventListener('transitionend', onEnd);
        hide();
      };
      var onEnd = function onEnd(event) {
        if (event.target !== panel || event.propertyName !== 'transform') {
          return;
        }
        if (Date.now() - startedAt < 50) {
          return;
        }
        settle();
      };
      panel.addEventListener('transitionend', onEnd);
      window.setTimeout(settle, 400);
    }
  }, {
    key: "destroyAudio",
    value: function destroyAudio() {
      if (this.wavesurfer) {
        this.wavesurfer.destroy();
        this.wavesurfer = null;
      }
      if (this.fallbackAudio) {
        this.fallbackAudio.pause();
        this.fallbackAudio.src = '';
        this.fallbackAudio = null;
      }
    }
  }, {
    key: "lockPage",
    value: function lockPage() {
      document.body.classList.add('icore-testimonial-overlay-open');
      this.pauseCarousel();
      pauseLenis();
    }
  }, {
    key: "unlockPage",
    value: function unlockPage() {
      document.body.classList.remove('icore-testimonial-overlay-open');
      this.resumeCarousel();
      resumeLenis();
    }
  }]);
}();
_defineProperty(ICoreTestimonialSlider, "active", null);
_defineProperty(ICoreTestimonialSlider, "overlaysBound", false);
document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('[data-icore-testimonial-slider]').forEach(function (root) {
    root._icoreTestimonialSlider = new ICoreTestimonialSlider(root);
  });
});

},{}]},{},[1])

