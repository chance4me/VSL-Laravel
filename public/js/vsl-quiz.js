/******/ (() => { // webpackBootstrap
/*!**********************************!*\
  !*** ./resources/js/vsl-quiz.js ***!
  \**********************************/
function _typeof(o) { "@babel/helpers - typeof"; return _typeof = "function" == typeof Symbol && "symbol" == typeof Symbol.iterator ? function (o) { return typeof o; } : function (o) { return o && "function" == typeof Symbol && o.constructor === Symbol && o !== Symbol.prototype ? "symbol" : typeof o; }, _typeof(o); }
function _regenerator() { /*! regenerator-runtime -- Copyright (c) 2014-present, Facebook, Inc. -- license (MIT): https://github.com/babel/babel/blob/main/packages/babel-helpers/LICENSE */ var e, t, r = "function" == typeof Symbol ? Symbol : {}, n = r.iterator || "@@iterator", o = r.toStringTag || "@@toStringTag"; function i(r, n, o, i) { var c = n && n.prototype instanceof Generator ? n : Generator, u = Object.create(c.prototype); return _regeneratorDefine2(u, "_invoke", function (r, n, o) { var i, c, u, f = 0, p = o || [], y = !1, G = { p: 0, n: 0, v: e, a: d, f: d.bind(e, 4), d: function d(t, r) { return i = t, c = 0, u = e, G.n = r, a; } }; function d(r, n) { for (c = r, u = n, t = 0; !y && f && !o && t < p.length; t++) { var o, i = p[t], d = G.p, l = i[2]; r > 3 ? (o = l === n) && (u = i[(c = i[4]) ? 5 : (c = 3, 3)], i[4] = i[5] = e) : i[0] <= d && ((o = r < 2 && d < i[1]) ? (c = 0, G.v = n, G.n = i[1]) : d < l && (o = r < 3 || i[0] > n || n > l) && (i[4] = r, i[5] = n, G.n = l, c = 0)); } if (o || r > 1) return a; throw y = !0, n; } return function (o, p, l) { if (f > 1) throw TypeError("Generator is already running"); for (y && 1 === p && d(p, l), c = p, u = l; (t = c < 2 ? e : u) || !y;) { i || (c ? c < 3 ? (c > 1 && (G.n = -1), d(c, u)) : G.n = u : G.v = u); try { if (f = 2, i) { if (c || (o = "next"), t = i[o]) { if (!(t = t.call(i, u))) throw TypeError("iterator result is not an object"); if (!t.done) return t; u = t.value, c < 2 && (c = 0); } else 1 === c && (t = i["return"]) && t.call(i), c < 2 && (u = TypeError("The iterator does not provide a '" + o + "' method"), c = 1); i = e; } else if ((t = (y = G.n < 0) ? u : r.call(n, G)) !== a) break; } catch (t) { i = e, c = 1, u = t; } finally { f = 1; } } return { value: t, done: y }; }; }(r, o, i), !0), u; } var a = {}; function Generator() {} function GeneratorFunction() {} function GeneratorFunctionPrototype() {} t = Object.getPrototypeOf; var c = [][n] ? t(t([][n]())) : (_regeneratorDefine2(t = {}, n, function () { return this; }), t), u = GeneratorFunctionPrototype.prototype = Generator.prototype = Object.create(c); function f(e) { return Object.setPrototypeOf ? Object.setPrototypeOf(e, GeneratorFunctionPrototype) : (e.__proto__ = GeneratorFunctionPrototype, _regeneratorDefine2(e, o, "GeneratorFunction")), e.prototype = Object.create(u), e; } return GeneratorFunction.prototype = GeneratorFunctionPrototype, _regeneratorDefine2(u, "constructor", GeneratorFunctionPrototype), _regeneratorDefine2(GeneratorFunctionPrototype, "constructor", GeneratorFunction), GeneratorFunction.displayName = "GeneratorFunction", _regeneratorDefine2(GeneratorFunctionPrototype, o, "GeneratorFunction"), _regeneratorDefine2(u), _regeneratorDefine2(u, o, "Generator"), _regeneratorDefine2(u, n, function () { return this; }), _regeneratorDefine2(u, "toString", function () { return "[object Generator]"; }), (_regenerator = function _regenerator() { return { w: i, m: f }; })(); }
function _regeneratorDefine2(e, r, n, t) { var i = Object.defineProperty; try { i({}, "", {}); } catch (e) { i = 0; } _regeneratorDefine2 = function _regeneratorDefine(e, r, n, t) { function o(r, n) { _regeneratorDefine2(e, r, function (e) { return this._invoke(r, n, e); }); } r ? i ? i(e, r, { value: n, enumerable: !t, configurable: !t, writable: !t }) : e[r] = n : (o("next", 0), o("throw", 1), o("return", 2)); }, _regeneratorDefine2(e, r, n, t); }
function asyncGeneratorStep(n, t, e, r, o, a, c) { try { var i = n[a](c), u = i.value; } catch (n) { return void e(n); } i.done ? t(u) : Promise.resolve(u).then(r, o); }
function _asyncToGenerator(n) { return function () { var t = this, e = arguments; return new Promise(function (r, o) { var a = n.apply(t, e); function _next(n) { asyncGeneratorStep(a, r, o, _next, _throw, "next", n); } function _throw(n) { asyncGeneratorStep(a, r, o, _next, _throw, "throw", n); } _next(void 0); }); }; }
function _classCallCheck(a, n) { if (!(a instanceof n)) throw new TypeError("Cannot call a class as a function"); }
function _defineProperties(e, r) { for (var t = 0; t < r.length; t++) { var o = r[t]; o.enumerable = o.enumerable || !1, o.configurable = !0, "value" in o && (o.writable = !0), Object.defineProperty(e, _toPropertyKey(o.key), o); } }
function _createClass(e, r, t) { return r && _defineProperties(e.prototype, r), t && _defineProperties(e, t), Object.defineProperty(e, "prototype", { writable: !1 }), e; }
function _toPropertyKey(t) { var i = _toPrimitive(t, "string"); return "symbol" == _typeof(i) ? i : i + ""; }
function _toPrimitive(t, r) { if ("object" != _typeof(t) || !t) return t; var e = t[Symbol.toPrimitive]; if (void 0 !== e) { var i = e.call(t, r || "default"); if ("object" != _typeof(i)) return i; throw new TypeError("@@toPrimitive must return a primitive value."); } return ("string" === r ? String : Number)(t); }
var VSLQuiz = /*#__PURE__*/function () {
  function VSLQuiz() {
    _classCallCheck(this, VSLQuiz);
    this.currentStep = 1;
    this.totalSteps = 3;
    this.formData = {};
    this.errors = {};
    this.init();
  }
  return _createClass(VSLQuiz, [{
    key: "init",
    value: function init() {
      var _this = this;
      var form = document.getElementById('vsl-quiz-form');
      var nextBtn = document.getElementById('next-btn');
      var prevBtn = document.getElementById('prev-btn');
      var submitBtn = document.getElementById('submit-btn');
      nextBtn.addEventListener('click', function () {
        return _this.nextStep();
      });
      prevBtn.addEventListener('click', function () {
        return _this.prevStep();
      });
      form.addEventListener('submit', function (e) {
        return _this.handleSubmit(e);
      });

      // Location autocomplete
      this.initLocationAutocomplete();
    }
  }, {
    key: "initLocationAutocomplete",
    value: function initLocationAutocomplete() {
      var locationInput = document.getElementById('birthLocation');
      if (!locationInput || !window.google) return;
      var autocomplete = new google.maps.places.Autocomplete(locationInput);
      autocomplete.addListener('place_changed', function () {
        var place = autocomplete.getPlace();
        if (place.geometry) {
          document.getElementById('birthLocationLat').value = place.geometry.location.lat();
          document.getElementById('birthLocationLng').value = place.geometry.location.lng();
        }
      });
    }
  }, {
    key: "nextStep",
    value: function nextStep() {
      if (this.validateStep(this.currentStep)) {
        if (this.currentStep < this.totalSteps) {
          this.currentStep++;
          this.updateStepDisplay();
        }
      }
    }
  }, {
    key: "prevStep",
    value: function prevStep() {
      if (this.currentStep > 1) {
        this.currentStep--;
        this.updateStepDisplay();
      }
    }
  }, {
    key: "validateStep",
    value: function validateStep(stepNumber) {
      this.clearErrors();
      if (stepNumber === 1) {
        return this.validateStep1();
      } else if (stepNumber === 2) {
        return this.validateStep2();
      } else if (stepNumber === 3) {
        return this.validateStep3();
      }
      return false;
    }
  }, {
    key: "validateStep1",
    value: function validateStep1() {
      var isValid = true;
      var name = document.getElementById('name').value.trim();
      var dateOfBirth = document.getElementById('dateOfBirth').value;
      if (!name || name.length < 2) {
        this.showError('name', 'Name must be at least 2 characters');
        isValid = false;
      }
      if (!dateOfBirth) {
        this.showError('dateOfBirth', 'Date of birth is required');
        isValid = false;
      } else {
        var date = new Date(dateOfBirth);
        var today = new Date();
        if (date > today) {
          this.showError('dateOfBirth', 'Date of birth cannot be in the future');
          isValid = false;
        }
        if (date.getFullYear() < 1900) {
          this.showError('dateOfBirth', 'Please enter a valid date');
          isValid = false;
        }
      }
      return isValid;
    }
  }, {
    key: "validateStep2",
    value: function validateStep2() {
      var isValid = true;
      var timeOfBirth = document.getElementById('timeOfBirth').value;
      var birthLocation = document.getElementById('birthLocation').value.trim();
      if (!timeOfBirth) {
        this.showError('timeOfBirth', 'Time of birth is required');
        isValid = false;
      }
      if (!birthLocation || birthLocation.length < 3) {
        this.showError('birthLocation', 'Please enter a valid location');
        isValid = false;
      } else {
        // Set default coordinates if not set
        var lat = parseFloat(document.getElementById('birthLocationLat').value);
        var lng = parseFloat(document.getElementById('birthLocationLng').value);
        if (lat === 0 || lng === 0) {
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
            }
          };
          var locationLower = birthLocation.toLowerCase();
          var found = Object.keys(defaultCoords).find(function (key) {
            return locationLower.includes(key);
          });
          if (found) {
            document.getElementById('birthLocationLat').value = defaultCoords[found].lat;
            document.getElementById('birthLocationLng').value = defaultCoords[found].lng;
          } else {
            document.getElementById('birthLocationLat').value = 40.7128;
            document.getElementById('birthLocationLng').value = -74.0060;
          }
        }
      }
      return isValid;
    }
  }, {
    key: "validateStep3",
    value: function validateStep3() {
      var isValid = true;
      var gender = document.querySelector('input[name="gender"]:checked');
      var concern = document.getElementById('concern').value;
      if (!gender) {
        this.showError('gender', 'Gender is required');
        isValid = false;
      }
      if (!concern) {
        this.showError('concern', 'Concern is required');
        isValid = false;
      }
      return isValid;
    }
  }, {
    key: "showError",
    value: function showError(field, message) {
      var errorElement = document.getElementById("".concat(field, "-error"));
      var inputElement = document.getElementById(field);
      if (errorElement) {
        errorElement.textContent = message;
        errorElement.style.display = 'block';
      }
      if (inputElement) {
        inputElement.classList.add('is-invalid');
      }
    }
  }, {
    key: "clearErrors",
    value: function clearErrors() {
      document.querySelectorAll('.invalid-feedback').forEach(function (el) {
        el.textContent = '';
        el.style.display = 'none';
      });
      document.querySelectorAll('.is-invalid').forEach(function (el) {
        el.classList.remove('is-invalid');
      });
      document.getElementById('form-error').classList.add('d-none');
    }
  }, {
    key: "updateStepDisplay",
    value: function updateStepDisplay() {
      var _this2 = this;
      // Update step number
      document.getElementById('current-step').textContent = this.currentStep;

      // Update progress bar
      var progress = this.currentStep / this.totalSteps * 100;
      document.getElementById('progress-bar').style.width = "".concat(progress, "%");

      // Show/hide steps
      document.querySelectorAll('.quiz-step').forEach(function (step, index) {
        if (index + 1 === _this2.currentStep) {
          step.classList.remove('d-none');
        } else {
          step.classList.add('d-none');
        }
      });

      // Show/hide navigation buttons
      var prevBtn = document.getElementById('prev-btn');
      var nextBtn = document.getElementById('next-btn');
      var submitBtn = document.getElementById('submit-btn');
      if (this.currentStep === 1) {
        prevBtn.style.display = 'none';
        nextBtn.classList.remove('d-none');
        submitBtn.classList.add('d-none');
      } else if (this.currentStep === this.totalSteps) {
        prevBtn.style.display = 'block';
        nextBtn.classList.add('d-none');
        submitBtn.classList.remove('d-none');
      } else {
        prevBtn.style.display = 'block';
        nextBtn.classList.remove('d-none');
        submitBtn.classList.add('d-none');
      }
    }
  }, {
    key: "handleSubmit",
    value: function () {
      var _handleSubmit = _asyncToGenerator(/*#__PURE__*/_regenerator().m(function _callee(e) {
        var form, formData, data, submitBtn, errorAlert, _document$querySelect, _result$data, response, result, _result$error, _t;
        return _regenerator().w(function (_context) {
          while (1) switch (_context.p = _context.n) {
            case 0:
              e.preventDefault();
              if (this.validateStep(this.currentStep)) {
                _context.n = 1;
                break;
              }
              return _context.a(2);
            case 1:
              form = document.getElementById('vsl-quiz-form');
              formData = new FormData(form); // Convert FormData to JSON
              data = {
                name: formData.get('name'),
                dateOfBirth: formData.get('dateOfBirth'),
                timeOfBirth: formData.get('timeOfBirth'),
                birthLocation: {
                  name: formData.get('birthLocation'),
                  lat: parseFloat(formData.get('birthLocation[lat]') || '0'),
                  lng: parseFloat(formData.get('birthLocation[lng]') || '0')
                },
                gender: formData.get('gender'),
                concern: formData.get('concern')
              };
              submitBtn = document.getElementById('submit-btn');
              errorAlert = document.getElementById('form-error');
              submitBtn.disabled = true;
              submitBtn.textContent = 'Submitting...';
              errorAlert.classList.add('d-none');
              _context.p = 2;
              _context.n = 3;
              return fetch('/api/quiz/submit', {
                method: 'POST',
                headers: {
                  'Content-Type': 'application/json',
                  'X-CSRF-TOKEN': ((_document$querySelect = document.querySelector('meta[name="csrf-token"]')) === null || _document$querySelect === void 0 ? void 0 : _document$querySelect.content) || formData.get('_token')
                },
                body: JSON.stringify(data)
              });
            case 3:
              response = _context.v;
              _context.n = 4;
              return response.json();
            case 4:
              result = _context.v;
              if (!(result.success && (_result$data = result.data) !== null && _result$data !== void 0 && _result$data.userData)) {
                _context.n = 5;
                break;
              }
              // Store userData in localStorage (temporary until sessions are implemented)
              localStorage.setItem('vsl_userData', JSON.stringify(result.data.userData));
              // Redirect to player
              window.location.href = '/vsl/player';
              _context.n = 6;
              break;
            case 5:
              throw new Error(((_result$error = result.error) === null || _result$error === void 0 ? void 0 : _result$error.message) || 'Failed to submit quiz');
            case 6:
              _context.n = 8;
              break;
            case 7:
              _context.p = 7;
              _t = _context.v;
              errorAlert.textContent = _t.message || 'Failed to submit. Please try again.';
              errorAlert.classList.remove('d-none');
              submitBtn.disabled = false;
              submitBtn.textContent = 'Submit';
            case 8:
              return _context.a(2);
          }
        }, _callee, this, [[2, 7]]);
      }));
      function handleSubmit(_x) {
        return _handleSubmit.apply(this, arguments);
      }
      return handleSubmit;
    }()
  }]);
}(); // Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', function () {
  new VSLQuiz();
});
/******/ })()
;