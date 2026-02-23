/******/ (() => { // webpackBootstrap
/*!******************************************!*\
  !*** ./resources/js/vsl-landing-form.js ***!
  \******************************************/
function _typeof(o) { "@babel/helpers - typeof"; return _typeof = "function" == typeof Symbol && "symbol" == typeof Symbol.iterator ? function (o) { return typeof o; } : function (o) { return o && "function" == typeof Symbol && o.constructor === Symbol && o !== Symbol.prototype ? "symbol" : typeof o; }, _typeof(o); }
function _slicedToArray(r, e) { return _arrayWithHoles(r) || _iterableToArrayLimit(r, e) || _unsupportedIterableToArray(r, e) || _nonIterableRest(); }
function _nonIterableRest() { throw new TypeError("Invalid attempt to destructure non-iterable instance.\nIn order to be iterable, non-array objects must have a [Symbol.iterator]() method."); }
function _unsupportedIterableToArray(r, a) { if (r) { if ("string" == typeof r) return _arrayLikeToArray(r, a); var t = {}.toString.call(r).slice(8, -1); return "Object" === t && r.constructor && (t = r.constructor.name), "Map" === t || "Set" === t ? Array.from(r) : "Arguments" === t || /^(?:Ui|I)nt(?:8|16|32)(?:Clamped)?Array$/.test(t) ? _arrayLikeToArray(r, a) : void 0; } }
function _arrayLikeToArray(r, a) { (null == a || a > r.length) && (a = r.length); for (var e = 0, n = Array(a); e < a; e++) n[e] = r[e]; return n; }
function _iterableToArrayLimit(r, l) { var t = null == r ? null : "undefined" != typeof Symbol && r[Symbol.iterator] || r["@@iterator"]; if (null != t) { var e, n, i, u, a = [], f = !0, o = !1; try { if (i = (t = t.call(r)).next, 0 === l) { if (Object(t) !== t) return; f = !1; } else for (; !(f = (e = i.call(t)).done) && (a.push(e.value), a.length !== l); f = !0); } catch (r) { o = !0, n = r; } finally { try { if (!f && null != t["return"] && (u = t["return"](), Object(u) !== u)) return; } finally { if (o) throw n; } } return a; } }
function _arrayWithHoles(r) { if (Array.isArray(r)) return r; }
function _regenerator() { /*! regenerator-runtime -- Copyright (c) 2014-present, Facebook, Inc. -- license (MIT): https://github.com/babel/babel/blob/main/packages/babel-helpers/LICENSE */ var e, t, r = "function" == typeof Symbol ? Symbol : {}, n = r.iterator || "@@iterator", o = r.toStringTag || "@@toStringTag"; function i(r, n, o, i) { var c = n && n.prototype instanceof Generator ? n : Generator, u = Object.create(c.prototype); return _regeneratorDefine2(u, "_invoke", function (r, n, o) { var i, c, u, f = 0, p = o || [], y = !1, G = { p: 0, n: 0, v: e, a: d, f: d.bind(e, 4), d: function d(t, r) { return i = t, c = 0, u = e, G.n = r, a; } }; function d(r, n) { for (c = r, u = n, t = 0; !y && f && !o && t < p.length; t++) { var o, i = p[t], d = G.p, l = i[2]; r > 3 ? (o = l === n) && (u = i[(c = i[4]) ? 5 : (c = 3, 3)], i[4] = i[5] = e) : i[0] <= d && ((o = r < 2 && d < i[1]) ? (c = 0, G.v = n, G.n = i[1]) : d < l && (o = r < 3 || i[0] > n || n > l) && (i[4] = r, i[5] = n, G.n = l, c = 0)); } if (o || r > 1) return a; throw y = !0, n; } return function (o, p, l) { if (f > 1) throw TypeError("Generator is already running"); for (y && 1 === p && d(p, l), c = p, u = l; (t = c < 2 ? e : u) || !y;) { i || (c ? c < 3 ? (c > 1 && (G.n = -1), d(c, u)) : G.n = u : G.v = u); try { if (f = 2, i) { if (c || (o = "next"), t = i[o]) { if (!(t = t.call(i, u))) throw TypeError("iterator result is not an object"); if (!t.done) return t; u = t.value, c < 2 && (c = 0); } else 1 === c && (t = i["return"]) && t.call(i), c < 2 && (u = TypeError("The iterator does not provide a '" + o + "' method"), c = 1); i = e; } else if ((t = (y = G.n < 0) ? u : r.call(n, G)) !== a) break; } catch (t) { i = e, c = 1, u = t; } finally { f = 1; } } return { value: t, done: y }; }; }(r, o, i), !0), u; } var a = {}; function Generator() {} function GeneratorFunction() {} function GeneratorFunctionPrototype() {} t = Object.getPrototypeOf; var c = [][n] ? t(t([][n]())) : (_regeneratorDefine2(t = {}, n, function () { return this; }), t), u = GeneratorFunctionPrototype.prototype = Generator.prototype = Object.create(c); function f(e) { return Object.setPrototypeOf ? Object.setPrototypeOf(e, GeneratorFunctionPrototype) : (e.__proto__ = GeneratorFunctionPrototype, _regeneratorDefine2(e, o, "GeneratorFunction")), e.prototype = Object.create(u), e; } return GeneratorFunction.prototype = GeneratorFunctionPrototype, _regeneratorDefine2(u, "constructor", GeneratorFunctionPrototype), _regeneratorDefine2(GeneratorFunctionPrototype, "constructor", GeneratorFunction), GeneratorFunction.displayName = "GeneratorFunction", _regeneratorDefine2(GeneratorFunctionPrototype, o, "GeneratorFunction"), _regeneratorDefine2(u), _regeneratorDefine2(u, o, "Generator"), _regeneratorDefine2(u, n, function () { return this; }), _regeneratorDefine2(u, "toString", function () { return "[object Generator]"; }), (_regenerator = function _regenerator() { return { w: i, m: f }; })(); }
function _regeneratorDefine2(e, r, n, t) { var i = Object.defineProperty; try { i({}, "", {}); } catch (e) { i = 0; } _regeneratorDefine2 = function _regeneratorDefine(e, r, n, t) { function o(r, n) { _regeneratorDefine2(e, r, function (e) { return this._invoke(r, n, e); }); } r ? i ? i(e, r, { value: n, enumerable: !t, configurable: !t, writable: !t }) : e[r] = n : (o("next", 0), o("throw", 1), o("return", 2)); }, _regeneratorDefine2(e, r, n, t); }
function asyncGeneratorStep(n, t, e, r, o, a, c) { try { var i = n[a](c), u = i.value; } catch (n) { return void e(n); } i.done ? t(u) : Promise.resolve(u).then(r, o); }
function _asyncToGenerator(n) { return function () { var t = this, e = arguments; return new Promise(function (r, o) { var a = n.apply(t, e); function _next(n) { asyncGeneratorStep(a, r, o, _next, _throw, "next", n); } function _throw(n) { asyncGeneratorStep(a, r, o, _next, _throw, "throw", n); } _next(void 0); }); }; }
function _classCallCheck(a, n) { if (!(a instanceof n)) throw new TypeError("Cannot call a class as a function"); }
function _defineProperties(e, r) { for (var t = 0; t < r.length; t++) { var o = r[t]; o.enumerable = o.enumerable || !1, o.configurable = !0, "value" in o && (o.writable = !0), Object.defineProperty(e, _toPropertyKey(o.key), o); } }
function _createClass(e, r, t) { return r && _defineProperties(e.prototype, r), t && _defineProperties(e, t), Object.defineProperty(e, "prototype", { writable: !1 }), e; }
function _toPropertyKey(t) { var i = _toPrimitive(t, "string"); return "symbol" == _typeof(i) ? i : i + ""; }
function _toPrimitive(t, r) { if ("object" != _typeof(t) || !t) return t; var e = t[Symbol.toPrimitive]; if (void 0 !== e) { var i = e.call(t, r || "default"); if ("object" != _typeof(i)) return i; throw new TypeError("@@toPrimitive must return a primitive value."); } return ("string" === r ? String : Number)(t); }
/**
 * VSL Landing Form Handler
 * Intercepts "GET MY READING" button click and submits to VSL API
 * 
 * This script handles the form submission from the Laravel landing page (231922)
 * and redirects to the VSL player after successful submission.
 */
var VSLLandingFormHandler = /*#__PURE__*/function () {
  function VSLLandingFormHandler() {
    _classCallCheck(this, VSLLandingFormHandler);
    this.init();
  }
  return _createClass(VSLLandingFormHandler, [{
    key: "init",
    value: function init() {
      var _this = this;
      // Wait for DOM to be ready
      if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function () {
          return _this.setupHandler();
        });
      } else {
        this.setupHandler();
      }
    }
  }, {
    key: "setupHandler",
    value: function setupHandler() {
      var _this2 = this;
      // Find the "GET MY READING" button - it has classes: step_9_next emailButtonClick
      var getReadingBtn = document.querySelector('.step_9_next.emailButtonClick, .step_9_next, .emailButtonClick');
      if (!getReadingBtn) {
        console.warn('[VSL Landing Form] GET MY READING button not found');
        return;
      }

      // Intercept button click
      getReadingBtn.addEventListener('click', function (e) {
        e.preventDefault();
        e.stopPropagation();

        // Prevent default form submission
        var form = document.getElementById('nameForm');
        if (form) {
          var originalSubmit = form.onsubmit;
          form.onsubmit = function (e) {
            e.preventDefault();
            return false;
          };
        }
        _this2.handleGetReadingClick();
      });
    }
  }, {
    key: "handleGetReadingClick",
    value: function () {
      var _handleGetReadingClick = _asyncToGenerator(/*#__PURE__*/_regenerator().m(function _callee() {
        var _document$querySelect, _result$data, formData, response, result, _result$error, _t;
        return _regenerator().w(function (_context) {
          while (1) switch (_context.p = _context.n) {
            case 0:
              _context.p = 0;
              // Collect form data
              formData = this.collectFormData();
              if (this.validateFormData(formData)) {
                _context.n = 1;
                break;
              }
              console.error('[VSL Landing Form] Form validation failed');
              return _context.a(2);
            case 1:
              // Show loading state
              this.setLoadingState(true);

              // Submit to API
              _context.n = 2;
              return fetch('/api/quiz/submit', {
                method: 'POST',
                headers: {
                  'Content-Type': 'application/json',
                  'X-CSRF-TOKEN': ((_document$querySelect = document.querySelector('meta[name="csrf-token"]')) === null || _document$querySelect === void 0 ? void 0 : _document$querySelect.content) || ''
                },
                body: JSON.stringify(formData)
              });
            case 2:
              response = _context.v;
              _context.n = 3;
              return response.json();
            case 3:
              result = _context.v;
              if (!(result.success && (_result$data = result.data) !== null && _result$data !== void 0 && _result$data.userData)) {
                _context.n = 4;
                break;
              }
              // Store userData in localStorage (temporary until sessions are implemented)
              localStorage.setItem('vsl_userData', JSON.stringify(result.data.userData));

              // Redirect to VSL player
              window.location.href = '/vsl/player';
              _context.n = 5;
              break;
            case 4:
              throw new Error(((_result$error = result.error) === null || _result$error === void 0 ? void 0 : _result$error.message) || 'Failed to submit quiz');
            case 5:
              _context.n = 7;
              break;
            case 6:
              _context.p = 6;
              _t = _context.v;
              console.error('[VSL Landing Form] Error:', _t);
              this.setLoadingState(false);
              alert('Failed to submit. Please try again.');
            case 7:
              return _context.a(2);
          }
        }, _callee, this, [[0, 6]]);
      }));
      function handleGetReadingClick() {
        return _handleGetReadingClick.apply(this, arguments);
      }
      return handleGetReadingClick;
    }()
  }, {
    key: "collectFormData",
    value: function collectFormData() {
      var _form$querySelector, _form$querySelector2;
      var form = document.getElementById('nameForm');
      if (!form) {
        throw new Error('Form not found');
      }

      // Get name - combine first_name and last_name
      var firstName = ((_form$querySelector = form.querySelector('input[name="first_name"]')) === null || _form$querySelector === void 0 || (_form$querySelector = _form$querySelector.value) === null || _form$querySelector === void 0 ? void 0 : _form$querySelector.trim()) || '';
      var lastName = ((_form$querySelector2 = form.querySelector('input[name="last_name"]')) === null || _form$querySelector2 === void 0 || (_form$querySelector2 = _form$querySelector2.value) === null || _form$querySelector2 === void 0 ? void 0 : _form$querySelector2.trim()) || '';
      var name = "".concat(firstName, " ").concat(lastName).trim() || firstName || lastName || 'User';

      // Get date of birth - day, month, year
      var dateOfBirth = this.getDateOfBirth(form);

      // Get time of birth - tobhr (hour) and tobmin (minute)
      var timeOfBirth = this.getTimeOfBirth(form);

      // Get birth location - city, latitude, longitude
      var birthLocation = this.getBirthLocation(form);

      // Get gender - male, female, or non-binary
      var gender = this.getGender(form);

      // Get concern - work, finance, love, or general
      var concern = this.getConcern(form);
      return {
        name: name,
        dateOfBirth: dateOfBirth,
        timeOfBirth: timeOfBirth,
        birthLocation: birthLocation,
        gender: gender,
        concern: concern
      };
    }
  }, {
    key: "getDateOfBirth",
    value: function getDateOfBirth(form) {
      var _form$querySelector3, _form$querySelector4, _form$querySelector5;
      // Try to get from hidden inputs first (mobile date picker)
      var day = ((_form$querySelector3 = form.querySelector('input[name="day"]')) === null || _form$querySelector3 === void 0 ? void 0 : _form$querySelector3.value) || '';
      var month = ((_form$querySelector4 = form.querySelector('input[name="month"]')) === null || _form$querySelector4 === void 0 ? void 0 : _form$querySelector4.value) || '';
      var year = ((_form$querySelector5 = form.querySelector('input[name="year"]')) === null || _form$querySelector5 === void 0 ? void 0 : _form$querySelector5.value) || '';

      // If not found, try select elements (desktop)
      if (!day || !month || !year) {
        var _form$querySelector6, _form$querySelector7, _form$querySelector8;
        day = ((_form$querySelector6 = form.querySelector('select[name="day"]')) === null || _form$querySelector6 === void 0 ? void 0 : _form$querySelector6.value) || '';
        month = ((_form$querySelector7 = form.querySelector('select[name="month"]')) === null || _form$querySelector7 === void 0 ? void 0 : _form$querySelector7.value) || '';
        year = ((_form$querySelector8 = form.querySelector('select[name="year"]')) === null || _form$querySelector8 === void 0 ? void 0 : _form$querySelector8.value) || '';
      }

      // Validate and format
      if (!day || !month || !year) {
        throw new Error('Date of birth is incomplete');
      }

      // Format as YYYY-MM-DD
      var dayPadded = String(day).padStart(2, '0');
      var monthPadded = String(month).padStart(2, '0');
      var yearPadded = String(year);
      return "".concat(yearPadded, "-").concat(monthPadded, "-").concat(dayPadded);
    }
  }, {
    key: "getTimeOfBirth",
    value: function getTimeOfBirth(form) {
      var _form$querySelector9, _form$querySelector0, _form$querySelector1, _form$querySelector10;
      // Get hour and minute from hidden inputs (mobile) or select elements (desktop)
      var hour = ((_form$querySelector9 = form.querySelector('input[name="tobhr"]')) === null || _form$querySelector9 === void 0 ? void 0 : _form$querySelector9.value) || ((_form$querySelector0 = form.querySelector('select[name="tobhr"]')) === null || _form$querySelector0 === void 0 ? void 0 : _form$querySelector0.value) || '';
      var minute = ((_form$querySelector1 = form.querySelector('input[name="tobmin"]')) === null || _form$querySelector1 === void 0 ? void 0 : _form$querySelector1.value) || ((_form$querySelector10 = form.querySelector('select[name="tobmin"]')) === null || _form$querySelector10 === void 0 ? void 0 : _form$querySelector10.value) || '';

      // Check if user knows birth time
      var knowBirthTime = form.querySelector('input[name="know_birth_time"]:checked');
      if (knowBirthTime && knowBirthTime.value === 'no') {
        // Default to 12:00 if user doesn't know
        hour = '12';
        minute = '00';
      }

      // If still empty, default to 12:00
      if (!hour || !minute) {
        hour = '12';
        minute = '00';
      }

      // Format as HH:MM
      var hourPadded = String(hour).padStart(2, '0');
      var minutePadded = String(minute).padStart(2, '0');
      return "".concat(hourPadded, ":").concat(minutePadded);
    }
  }, {
    key: "getBirthLocation",
    value: function getBirthLocation(form) {
      var _cityInput$value;
      var cityInput = form.querySelector('input[name="city"]');
      var cityName = (cityInput === null || cityInput === void 0 || (_cityInput$value = cityInput.value) === null || _cityInput$value === void 0 ? void 0 : _cityInput$value.trim()) || '';

      // Get latitude and longitude from hidden fields
      var latField = form.querySelector('input[name="latitude"]');
      var lngField = form.querySelector('input[name="longitude"]');
      var lat = parseFloat((latField === null || latField === void 0 ? void 0 : latField.value) || '0');
      var lng = parseFloat((lngField === null || lngField === void 0 ? void 0 : lngField.value) || '0');

      // If coordinates are not set, use default for common cities
      if (lat === 0 || lng === 0) {
        var defaultCoords = this.getDefaultCoordinates(cityName);
        lat = defaultCoords.lat;
        lng = defaultCoords.lng;
      }

      // Get timezone - try to get from form or default to -5.0 (US Eastern)
      var timezoneField = form.querySelector('input[name="timezone"], input[name="tzone"]');
      var timezone = parseFloat((timezoneField === null || timezoneField === void 0 ? void 0 : timezoneField.value) || '-5.0');
      return {
        name: cityName || 'Unknown',
        lat: lat,
        lng: lng,
        timezone: timezone
      };
    }
  }, {
    key: "getDefaultCoordinates",
    value: function getDefaultCoordinates(cityName) {
      var cityLower = cityName.toLowerCase();
      var defaultCoords = {
        'new york': {
          lat: 40.7128,
          lng: -74.0060
        },
        'los angeles': {
          lat: 34.0522,
          lng: -118.2437
        },
        'chicago': {
          lat: 41.8781,
          lng: -87.6298
        },
        'houston': {
          lat: 29.7604,
          lng: -95.3698
        },
        'phoenix': {
          lat: 33.4484,
          lng: -112.0740
        },
        'philadelphia': {
          lat: 39.9526,
          lng: -75.1652
        },
        'san antonio': {
          lat: 29.4241,
          lng: -98.4936
        },
        'san diego': {
          lat: 32.7157,
          lng: -117.1611
        },
        'dallas': {
          lat: 32.7767,
          lng: -96.7970
        },
        'san jose': {
          lat: 37.3382,
          lng: -121.8863
        },
        'london': {
          lat: 51.5074,
          lng: -0.1278
        },
        'paris': {
          lat: 48.8566,
          lng: 2.3522
        },
        'tokyo': {
          lat: 35.6762,
          lng: 139.6503
        },
        'toronto': {
          lat: 43.6532,
          lng: -79.3832
        },
        'sydney': {
          lat: -33.8688,
          lng: 151.2093
        },
        'melbourne': {
          lat: -37.8136,
          lng: 144.9631
        }
      };

      // Try to find matching city
      for (var _i = 0, _Object$entries = Object.entries(defaultCoords); _i < _Object$entries.length; _i++) {
        var _Object$entries$_i = _slicedToArray(_Object$entries[_i], 2),
          key = _Object$entries$_i[0],
          coords = _Object$entries$_i[1];
        if (cityLower.includes(key)) {
          return coords;
        }
      }

      // Default to New York if not found
      return {
        lat: 40.7128,
        lng: -74.0060
      };
    }
  }, {
    key: "getGender",
    value: function getGender(form) {
      var genderField = form.querySelector('input[name="gender"]:checked');
      var genderValue = (genderField === null || genderField === void 0 ? void 0 : genderField.value) || 'male';

      // Map non-binary to other
      if (genderValue === 'non-binary') {
        return 'other';
      }
      return genderValue;
    }
  }, {
    key: "getConcern",
    value: function getConcern(form) {
      var concernField = form.querySelector('input[name="concerns"]:checked');
      var concernValue = (concernField === null || concernField === void 0 ? void 0 : concernField.value) || 'general';

      // Map concern values to API format
      var concernMap = {
        'work': 'career',
        'finance': 'finance',
        'love': 'love',
        'general': 'general',
        'health': 'health',
        'spirituality': 'spirituality'
      };
      return concernMap[concernValue.toLowerCase()] || 'general';
    }
  }, {
    key: "validateFormData",
    value: function validateFormData(data) {
      if (!data.name || data.name.trim().length < 2) {
        alert('Please enter your name');
        return false;
      }
      if (!data.dateOfBirth) {
        alert('Please enter your date of birth');
        return false;
      }

      // Validate date format
      var dateRegex = /^\d{4}-\d{2}-\d{2}$/;
      if (!dateRegex.test(data.dateOfBirth)) {
        alert('Please enter a valid date of birth');
        return false;
      }
      if (!data.birthLocation || !data.birthLocation.name || data.birthLocation.name.trim().length < 2) {
        alert('Please enter your birth location');
        return false;
      }
      return true;
    }
  }, {
    key: "setLoadingState",
    value: function setLoadingState(loading) {
      var button = document.querySelector('.step_9_next.emailButtonClick, .step_9_next, .emailButtonClick');
      if (button) {
        if (loading) {
          button.disabled = true;
          var originalText = button.innerHTML;
          button.setAttribute('data-original-text', originalText);
          button.innerHTML = '<i class="fa fa-spinner fa-spin px-2"></i>Loading...';
        } else {
          button.disabled = false;
          var _originalText = button.getAttribute('data-original-text');
          if (_originalText) {
            button.innerHTML = _originalText;
          }
        }
      }
    }
  }]);
}(); // Initialize when DOM is ready
if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', function () {
    new VSLLandingFormHandler();
  });
} else {
  new VSLLandingFormHandler();
}
/******/ })()
;