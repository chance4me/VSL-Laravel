/******/ (() => { // webpackBootstrap
/*!************************************!*\
  !*** ./resources/js/vsl-player.js ***!
  \************************************/
function ownKeys(e, r) { var t = Object.keys(e); if (Object.getOwnPropertySymbols) { var o = Object.getOwnPropertySymbols(e); r && (o = o.filter(function (r) { return Object.getOwnPropertyDescriptor(e, r).enumerable; })), t.push.apply(t, o); } return t; }
function _objectSpread(e) { for (var r = 1; r < arguments.length; r++) { var t = null != arguments[r] ? arguments[r] : {}; r % 2 ? ownKeys(Object(t), !0).forEach(function (r) { _defineProperty(e, r, t[r]); }) : Object.getOwnPropertyDescriptors ? Object.defineProperties(e, Object.getOwnPropertyDescriptors(t)) : ownKeys(Object(t)).forEach(function (r) { Object.defineProperty(e, r, Object.getOwnPropertyDescriptor(t, r)); }); } return e; }
function _defineProperty(e, r, t) { return (r = _toPropertyKey(r)) in e ? Object.defineProperty(e, r, { value: t, enumerable: !0, configurable: !0, writable: !0 }) : e[r] = t, e; }
function _regeneratorValues(e) { if (null != e) { var t = e["function" == typeof Symbol && Symbol.iterator || "@@iterator"], r = 0; if (t) return t.call(e); if ("function" == typeof e.next) return e; if (!isNaN(e.length)) return { next: function next() { return e && r >= e.length && (e = void 0), { value: e && e[r++], done: !e }; } }; } throw new TypeError(_typeof(e) + " is not iterable"); }
function _createForOfIteratorHelper(r, e) { var t = "undefined" != typeof Symbol && r[Symbol.iterator] || r["@@iterator"]; if (!t) { if (Array.isArray(r) || (t = _unsupportedIterableToArray(r)) || e && r && "number" == typeof r.length) { t && (r = t); var _n = 0, F = function F() {}; return { s: F, n: function n() { return _n >= r.length ? { done: !0 } : { done: !1, value: r[_n++] }; }, e: function e(r) { throw r; }, f: F }; } throw new TypeError("Invalid attempt to iterate non-iterable instance.\nIn order to be iterable, non-array objects must have a [Symbol.iterator]() method."); } var o, a = !0, u = !1; return { s: function s() { t = t.call(r); }, n: function n() { var r = t.next(); return a = r.done, r; }, e: function e(r) { u = !0, o = r; }, f: function f() { try { a || null == t["return"] || t["return"](); } finally { if (u) throw o; } } }; }
function _slicedToArray(r, e) { return _arrayWithHoles(r) || _iterableToArrayLimit(r, e) || _unsupportedIterableToArray(r, e) || _nonIterableRest(); }
function _nonIterableRest() { throw new TypeError("Invalid attempt to destructure non-iterable instance.\nIn order to be iterable, non-array objects must have a [Symbol.iterator]() method."); }
function _iterableToArrayLimit(r, l) { var t = null == r ? null : "undefined" != typeof Symbol && r[Symbol.iterator] || r["@@iterator"]; if (null != t) { var e, n, i, u, a = [], f = !0, o = !1; try { if (i = (t = t.call(r)).next, 0 === l) { if (Object(t) !== t) return; f = !1; } else for (; !(f = (e = i.call(t)).done) && (a.push(e.value), a.length !== l); f = !0); } catch (r) { o = !0, n = r; } finally { try { if (!f && null != t["return"] && (u = t["return"](), Object(u) !== u)) return; } finally { if (o) throw n; } } return a; } }
function _arrayWithHoles(r) { if (Array.isArray(r)) return r; }
function _toConsumableArray(r) { return _arrayWithoutHoles(r) || _iterableToArray(r) || _unsupportedIterableToArray(r) || _nonIterableSpread(); }
function _nonIterableSpread() { throw new TypeError("Invalid attempt to spread non-iterable instance.\nIn order to be iterable, non-array objects must have a [Symbol.iterator]() method."); }
function _unsupportedIterableToArray(r, a) { if (r) { if ("string" == typeof r) return _arrayLikeToArray(r, a); var t = {}.toString.call(r).slice(8, -1); return "Object" === t && r.constructor && (t = r.constructor.name), "Map" === t || "Set" === t ? Array.from(r) : "Arguments" === t || /^(?:Ui|I)nt(?:8|16|32)(?:Clamped)?Array$/.test(t) ? _arrayLikeToArray(r, a) : void 0; } }
function _iterableToArray(r) { if ("undefined" != typeof Symbol && null != r[Symbol.iterator] || null != r["@@iterator"]) return Array.from(r); }
function _arrayWithoutHoles(r) { if (Array.isArray(r)) return _arrayLikeToArray(r); }
function _arrayLikeToArray(r, a) { (null == a || a > r.length) && (a = r.length); for (var e = 0, n = Array(a); e < a; e++) n[e] = r[e]; return n; }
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
// VSL Player - Main Class
// Note: Session processing removed - will be implemented later
// Currently accepts userData directly or from localStorage
var VSLPlayer = /*#__PURE__*/function () {
  function VSLPlayer() {
    var userData = arguments.length > 0 && arguments[0] !== undefined ? arguments[0] : null;
    _classCallCheck(this, VSLPlayer);
    this.userData = userData;
    this.scenes = [];
    this.currentScene = 0;
    this.currentScreen = 0;
    this.isPlaying = false;
    this.currentTime = 0;
    this.astrologyData = null;
    this.subtitleContent = null;
    this.audioController = null;
    this.subtitleRenderer = null;
    this.sceneManager = null;
    this.screenPreloader = null;
    this.backgroundMusic = null;
    this.chartImageRotator = null;
    this.timeIntervalRef = null;
    this.sceneStartTimeRef = 0;
    this.sceneStartTotalTimeRef = 0;
    this.lastSceneRef = -1;
    this.hasLoadedInitialDataRef = false;
    this.init();
  }
  return _createClass(VSLPlayer, [{
    key: "init",
    value: function () {
      var _init = _asyncToGenerator(/*#__PURE__*/_regenerator().m(function _callee() {
        var container, storedUserData;
        return _regenerator().w(function (_context) {
          while (1) switch (_context.n) {
            case 0:
              container = document.querySelector('.vsl-player-container');
              if (container) {
                _context.n = 1;
                break;
              }
              console.error('[VSLPlayer] Container not found');
              return _context.a(2);
            case 1:
              // Get userData from localStorage if not provided
              if (!this.userData) {
                storedUserData = localStorage.getItem('vsl_userData');
                if (storedUserData) {
                  try {
                    this.userData = JSON.parse(storedUserData);
                  } catch (e) {
                    console.error('[VSLPlayer] Failed to parse stored userData:', e);
                  }
                }
              }
              this.audioController = new AudioController(this);
              this.subtitleRenderer = new SubtitleRenderer(this);
              this.sceneManager = new SceneManager(this);
              this.screenPreloader = new ScreenPreloader(this);
              this.backgroundMusic = new BackgroundMusic(this);
              this.chartImageRotator = new ChartImageRotator(this);
              this.chartImageRotator.init();
              _context.n = 2;
              return this.loadInitialData();
            case 2:
              return _context.a(2);
          }
        }, _callee, this);
      }));
      function init() {
        return _init.apply(this, arguments);
      }
      return init;
    }()
  }, {
    key: "ensureCurrentScreenAudio",
    value: function () {
      var _ensureCurrentScreenAudio = _asyncToGenerator(/*#__PURE__*/_regenerator().m(function _callee2() {
        var _scene$screens, _screen$subtitle, _screen$subtitle2, _screen$subtitle3, _this$subtitleContent;
        var scene, screen, subtitleText;
        return _regenerator().w(function (_context2) {
          while (1) switch (_context2.n) {
            case 0:
              scene = this.scenes[this.currentScene];
              screen = scene === null || scene === void 0 || (_scene$screens = scene.screens) === null || _scene$screens === void 0 ? void 0 : _scene$screens[this.currentScreen];
              if (!(!scene || !screen)) {
                _context2.n = 1;
                break;
              }
              return _context2.a(2);
            case 1:
              if (!((_screen$subtitle = screen.subtitle) !== null && _screen$subtitle !== void 0 && _screen$subtitle.noAudio)) {
                _context2.n = 2;
                break;
              }
              console.log('[VSLPlayer] Screen has noAudio flag, skipping audio fetch:', screen.screenId);
              return _context2.a(2);
            case 2:
              if (!(screen.audioUrl && ((_screen$subtitle2 = screen.subtitle) === null || _screen$subtitle2 === void 0 ? void 0 : _screen$subtitle2.startTime) !== undefined)) {
                _context2.n = 3;
                break;
              }
              console.log('[VSLPlayer] Current screen audio already loaded:', {
                sceneId: scene.id,
                screenId: screen.screenId,
                audioUrl: screen.audioUrl
              });
              return _context2.a(2);
            case 3:
              // Get subtitle text (same strategy as ScreenPreloader)
              subtitleText = ((_screen$subtitle3 = screen.subtitle) === null || _screen$subtitle3 === void 0 ? void 0 : _screen$subtitle3.text) || ((_this$subtitleContent = this.subtitleContent) === null || _this$subtitleContent === void 0 || (_this$subtitleContent = _this$subtitleContent[scene.id]) === null || _this$subtitleContent === void 0 || (_this$subtitleContent = _this$subtitleContent.screens) === null || _this$subtitleContent === void 0 || (_this$subtitleContent = _this$subtitleContent.find(function (s) {
                return s.screenId === screen.screenId;
              })) === null || _this$subtitleContent === void 0 || (_this$subtitleContent = _this$subtitleContent.subtitle) === null || _this$subtitleContent === void 0 ? void 0 : _this$subtitleContent.text);
              if (subtitleText) {
                _context2.n = 4;
                break;
              }
              console.warn('[VSLPlayer] No subtitleText found for current screen. Cannot fetch audio.', {
                sceneId: scene.id,
                screenId: screen.screenId
              });
              return _context2.a(2);
            case 4:
              console.log('[VSLPlayer] Loading audio for current screen:', {
                sceneId: scene.id,
                screenId: screen.screenId,
                subtitleTextLength: subtitleText.length
              });

              // Fetch audio+timings for THIS screen (on-demand)
              _context2.n = 5;
              return this.screenPreloader.preloadScreen(scene.id, screen.screenId, subtitleText);
            case 5:
              return _context2.a(2);
          }
        }, _callee2, this);
      }));
      function ensureCurrentScreenAudio() {
        return _ensureCurrentScreenAudio.apply(this, arguments);
      }
      return ensureCurrentScreenAudio;
    }()
  }, {
    key: "loadInitialData",
    value: function () {
      var _loadInitialData = _asyncToGenerator(/*#__PURE__*/_regenerator().m(function _callee3() {
        var _document$querySelect, requestBody, response, errorText, result, _result$data, name, dateOfBirth, sunSign, moonSign, risingSign, moonPhase, chartImageUrl, subtitleContent, generatedScenes, _t;
        return _regenerator().w(function (_context3) {
          while (1) switch (_context3.p = _context3.n) {
            case 0:
              if (!(this.hasLoadedInitialDataRef || !this.userData)) {
                _context3.n = 1;
                break;
              }
              return _context3.a(2);
            case 1:
              _context3.p = 1;
              requestBody = {
                userData: this.userData
              };
              console.log('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
              console.log('📤 [VSL Player] REQUEST: /api/vsl/initial-data');
              console.log('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
              console.log('Request Body:', JSON.stringify(requestBody, null, 2));
              console.log('User Data:', this.userData);
              console.log('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
              _context3.n = 2;
              return fetch('/api/vsl/initial-data', {
                method: 'POST',
                headers: {
                  'Content-Type': 'application/json',
                  'X-CSRF-TOKEN': ((_document$querySelect = document.querySelector('meta[name="csrf-token"]')) === null || _document$querySelect === void 0 ? void 0 : _document$querySelect.content) || ''
                },
                body: JSON.stringify(requestBody)
              });
            case 2:
              response = _context3.v;
              console.log('📥 [VSL Player] RESPONSE: /api/vsl/initial-data');
              console.log('Status:', response.status, response.statusText);
              console.log('Headers:', Object.fromEntries(response.headers.entries()));
              if (response.ok) {
                _context3.n = 4;
                break;
              }
              _context3.n = 3;
              return response.text();
            case 3:
              errorText = _context3.v;
              console.error('❌ [VSL Player] Error Response:', errorText);
              throw new Error('Failed to load initial data');
            case 4:
              _context3.n = 5;
              return response.json();
            case 5:
              result = _context3.v;
              console.log('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
              console.log('📥 [VSL Player] RESPONSE DATA: /api/vsl/initial-data');
              console.log('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
              //console.log('Full Response123:', JSON.stringify(result, null, 2));
              if (result.data) {
                console.log('Data Summary:');
                console.log('  - Name:', result.data.name);
                console.log('  - Date of Birth:', result.data.dateOfBirth);
                console.log('  - Sun Sign:', result.data.sunSign);
                console.log('  - Moon Sign:', result.data.moonSign);
                console.log('  - Rising Sign:', result.data.risingSign);
                console.log('  - Moon Phase:', result.data.moonPhase);
                console.log('  - Chart Image URL:', result.data.chartImageUrl);
                console.log('  - Subtitle Content Keys:', result.data.subtitleContent ? Object.keys(result.data.subtitleContent) : 'null');
              }
              console.log('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
              if (result.success && result.data) {
                _result$data = result.data, name = _result$data.name, dateOfBirth = _result$data.dateOfBirth, sunSign = _result$data.sunSign, moonSign = _result$data.moonSign, risingSign = _result$data.risingSign, moonPhase = _result$data.moonPhase, chartImageUrl = _result$data.chartImageUrl, subtitleContent = _result$data.subtitleContent;
                this.userData = {
                  name: name,
                  dateOfBirth: dateOfBirth,
                  timeOfBirth: '12:00',
                  birthLocation: {
                    name: '',
                    lat: 0,
                    lng: 0
                  },
                  gender: 'male',
                  concern: 'general'
                };
                this.astrologyData = {
                  sun: {
                    sign: sunSign,
                    degree: 0
                  },
                  moon: {
                    sign: moonSign,
                    degree: 0
                  },
                  rising: {
                    sign: risingSign,
                    degree: 0
                  },
                  moonPhase: moonPhase || null,
                  chartImageUrl: chartImageUrl
                };

                // Preload chart image immediately
                if (chartImageUrl) {
                  this.screenPreloader.preloadImage(chartImageUrl)["catch"](function (err) {
                    console.warn('[VSLPlayer] Failed to preload chart image:', err);
                  });
                }
                this.subtitleContent = subtitleContent;
                generatedScenes = this.generateSceneSequence(subtitleContent);
                this.scenes = generatedScenes;
                this.hasLoadedInitialDataRef = true;

                // Initialize components after data is loaded
                this.sceneManager.updateScenes();

                // Start preloading and auto-play first screen when ready
                this.autoPlayFirstScreen();
              }
              _context3.n = 7;
              break;
            case 6:
              _context3.p = 6;
              _t = _context3.v;
              console.error('[VSLPlayer] Error loading initial data:', _t);
            case 7:
              return _context3.a(2);
          }
        }, _callee3, this, [[1, 6]]);
      }));
      function loadInitialData() {
        return _loadInitialData.apply(this, arguments);
      }
      return loadInitialData;
    }()
  }, {
    key: "autoPlayFirstScreen",
    value: function () {
      var _autoPlayFirstScreen = _asyncToGenerator(/*#__PURE__*/_regenerator().m(function _callee5() {
        var _this = this;
        var _t3;
        return _regenerator().w(function (_context5) {
          while (1) switch (_context5.p = _context5.n) {
            case 0:
              _context5.p = 0;
              console.log('[VSLPlayer] Starting auto-play setup for scene1 screen 1');

              // Start preloading and auto-play first screen when ready
              _context5.n = 1;
              return this.screenPreloader.startPreloading();
            case 1:
              _context5.n = 2;
              return new Promise(function (resolve) {
                return setTimeout(resolve, 100);
              });
            case 2:
              // Auto-play scene1 screen 1 after preloading is complete
              console.log('[VSLPlayer] First screen preloaded, starting auto-play');
              _context5.n = 3;
              return this.play();
            case 3:
              console.log('[VSLPlayer] Auto-play started successfully');
              _context5.n = 5;
              break;
            case 4:
              _context5.p = 4;
              _t3 = _context5.v;
              console.error('[VSLPlayer] Auto-play setup failed:', _t3);
              // Try to play anyway after a delay (screen might already be loaded)
              setTimeout(/*#__PURE__*/_asyncToGenerator(/*#__PURE__*/_regenerator().m(function _callee4() {
                var _t2;
                return _regenerator().w(function (_context4) {
                  while (1) switch (_context4.p = _context4.n) {
                    case 0:
                      _context4.p = 0;
                      console.log('[VSLPlayer] Retrying auto-play after delay');
                      _context4.n = 1;
                      return _this.play();
                    case 1:
                      console.log('[VSLPlayer] Auto-play retry successful');
                      _context4.n = 3;
                      break;
                    case 2:
                      _context4.p = 2;
                      _t2 = _context4.v;
                      console.error('[VSLPlayer] Auto-play retry failed:', _t2);
                    case 3:
                      return _context4.a(2);
                  }
                }, _callee4, null, [[0, 2]]);
              })), 500);
            case 5:
              return _context5.a(2);
          }
        }, _callee5, this, [[0, 4]]);
      }));
      function autoPlayFirstScreen() {
        return _autoPlayFirstScreen.apply(this, arguments);
      }
      return autoPlayFirstScreen;
    }()
  }, {
    key: "generateSceneSequence",
    value: function generateSceneSequence(subtitleContent) {
      if (!subtitleContent) {
        return [];
      }
      var sceneIds = ['scene1-opening', 'scene2-sun-sign', 'scene3-rising-sign', 'scene4-moon-sign', 'scene5-concern', 'scene6-closing'];
      return sceneIds.map(function (sceneId) {
        var _sceneData$screens;
        var sceneData = subtitleContent[sceneId];
        var screens = (sceneData === null || sceneData === void 0 || (_sceneData$screens = sceneData.screens) === null || _sceneData$screens === void 0 ? void 0 : _sceneData$screens.map(function (screen) {
          return {
            screenId: screen.screenId,
            subtitle: screen.subtitle,
            mediaInfo: screen.mediaInfo // Preserve mediaInfo for preloading
          };
        })) || [];
        return {
          id: sceneId,
          transitions: {
            enter: 'fade',
            exit: 'fade'
          },
          screens: screens
        };
      });
    }
  }, {
    key: "play",
    value: function () {
      var _play = _asyncToGenerator(/*#__PURE__*/_regenerator().m(function _callee6() {
        var _scene$screens2;
        var scene, screen;
        return _regenerator().w(function (_context6) {
          while (1) switch (_context6.n) {
            case 0:
              _context6.n = 1;
              return this.ensureCurrentScreenAudio();
            case 1:
              scene = this.scenes[this.currentScene];
              screen = scene === null || scene === void 0 || (_scene$screens2 = scene.screens) === null || _scene$screens2 === void 0 ? void 0 : _scene$screens2[this.currentScreen];
              if (!(screen !== null && screen !== void 0 && screen.audioUrl)) {
                _context6.n = 2;
                break;
              }
              this.audioController.loadAudio(screen.audioUrl);
              _context6.n = 3;
              break;
            case 2:
              console.warn('[VSLPlayer] No audioUrl for current screen. Cannot start audio.', {
                sceneId: scene === null || scene === void 0 ? void 0 : scene.id,
                screenId: screen === null || screen === void 0 ? void 0 : screen.screenId,
                screen: screen
              });
              return _context6.a(2);
            case 3:
              this.isPlaying = true;
              this.audioController.play();
              this.startTimeUpdate();

              // Update subtitle renderer immediately to show subtitle when play starts
              if (this.subtitleRenderer) {
                this.subtitleRenderer.update();
              }

              // Start background music if not already started (user interaction required for autoplay)
              if (this.backgroundMusic && !this.backgroundMusic.hasStarted) {
                this.backgroundMusic.start();
              }

              // Preload next screen images/videos while current screen plays
              this.preloadNextScreenImages()["catch"](function (err) {
                console.warn('[VSLPlayer] Failed to preload next screen images:', err);
              });
            case 4:
              return _context6.a(2);
          }
        }, _callee6, this);
      }));
      function play() {
        return _play.apply(this, arguments);
      }
      return play;
    }()
  }, {
    key: "preloadNextScreenImages",
    value: function () {
      var _preloadNextScreenImages = _asyncToGenerator(/*#__PURE__*/_regenerator().m(function _callee7() {
        var _currentScene$screens, _nextScene$screens;
        var currentScene, nextScene, nextScreenIndex, nextScreen;
        return _regenerator().w(function (_context7) {
          while (1) switch (_context7.n) {
            case 0:
              currentScene = this.scenes[this.currentScene];
              if (currentScene) {
                _context7.n = 1;
                break;
              }
              return _context7.a(2);
            case 1:
              nextScene = currentScene;
              nextScreenIndex = this.currentScreen + 1; // Check if there's a next screen in current scene
              if (!(nextScreenIndex >= (((_currentScene$screens = currentScene.screens) === null || _currentScene$screens === void 0 ? void 0 : _currentScene$screens.length) || 0))) {
                _context7.n = 3;
                break;
              }
              if (!(this.currentScene + 1 >= this.scenes.length)) {
                _context7.n = 2;
                break;
              }
              return _context7.a(2);
            case 2:
              nextScene = this.scenes[this.currentScene + 1];
              nextScreenIndex = 0;
            case 3:
              nextScreen = (_nextScene$screens = nextScene.screens) === null || _nextScene$screens === void 0 ? void 0 : _nextScene$screens[nextScreenIndex];
              if (nextScreen) {
                _context7.n = 4;
                break;
              }
              return _context7.a(2);
            case 4:
              _context7.n = 5;
              return this.screenPreloader.preloadScreenImages(nextScene.id, nextScreen.screenId);
            case 5:
              return _context7.a(2);
          }
        }, _callee7, this);
      }));
      function preloadNextScreenImages() {
        return _preloadNextScreenImages.apply(this, arguments);
      }
      return preloadNextScreenImages;
    }()
  }, {
    key: "pause",
    value: function pause() {
      this.isPlaying = false;
      this.audioController.pause();
      this.stopTimeUpdate();
    }
  }, {
    key: "seek",
    value: function seek(time) {
      this.currentTime = time;
      this.audioController.seek(time);
    }
  }, {
    key: "startTimeUpdate",
    value: function startTimeUpdate() {
      var _this2 = this;
      if (this.timeIntervalRef) return;
      this.sceneStartTotalTimeRef = this.scenes.slice(0, this.currentScene).reduce(function (acc, s) {
        return acc + (s.duration || 0);
      }, 0);
      var elapsedInCurrentScene = this.currentTime - this.sceneStartTotalTimeRef;
      this.sceneStartTimeRef = Date.now() - elapsedInCurrentScene * 1000;
      this.timeIntervalRef = setInterval(function () {
        var elapsed = (Date.now() - _this2.sceneStartTimeRef) / 1000;
        var totalTime = _this2.sceneStartTotalTimeRef + elapsed;
        _this2.currentTime = totalTime;
        _this2.subtitleRenderer.update();
      }, 100);
    }
  }, {
    key: "stopTimeUpdate",
    value: function stopTimeUpdate() {
      if (this.timeIntervalRef) {
        clearInterval(this.timeIntervalRef);
        this.timeIntervalRef = null;
      }
    }
  }, {
    key: "handleSceneChange",
    value: function handleSceneChange() {
      if (this.currentScene !== this.lastSceneRef) {
        this.lastSceneRef = this.currentScene;
        this.sceneStartTotalTimeRef = this.scenes.slice(0, this.currentScene).reduce(function (acc, s) {
          return acc + (s.duration || 0);
        }, 0);
        var elapsedInCurrentScene = this.currentTime - this.sceneStartTotalTimeRef;
        this.sceneStartTimeRef = Date.now() - elapsedInCurrentScene * 1000;
      }
    }
  }, {
    key: "handleScreenChange",
    value: function handleScreenChange() {
      // Handle screen transitions
      this.subtitleRenderer.update();
      // Update scene manager to reflect new screen
      if (this.sceneManager) {
        this.sceneManager.updateScenes();
      }

      // Manage chart image rotator for Scene 1
      if (this.chartImageRotator) {
        var currentScene = this.scenes[this.currentScene];
        var isScene1 = this.currentScene === 0 || (currentScene === null || currentScene === void 0 ? void 0 : currentScene.id) === 'scene1-opening';
        var isScreen2 = this.currentScreen === 1; // screen-2 is index 1
        var isScreen3 = this.currentScreen === 2; // screen-3 is index 2
        var isScreen4 = this.currentScreen === 3; // screen-4 is index 3
        var isScreen5 = this.currentScreen === 4; // screen-5 is index 4
        var isScreen6 = this.currentScreen === 5; // screen-6 is index 5
        var isAfterScreen6 = this.currentScreen > 5;
        var isScene2 = this.currentScene === 1 || (currentScene === null || currentScene === void 0 ? void 0 : currentScene.id) === 'scene2-sun-sign';

        // Start rotator on Scene 1 screen 2, keep it running through screens 2-5
        if (isScene1 && (isScreen2 || isScreen3 || isScreen4 || isScreen5)) {
          if (!this.chartImageRotator.isActive) {
            this.chartImageRotator.start();
          }
        }
        // Stop rotator when moving to screen 6 or Scene 2
        else if (isScene1 && (isScreen6 || isAfterScreen6) || isScene2) {
          this.chartImageRotator.stop();
        }
      }

      // Preload next screen images/videos when screen changes
      this.preloadNextScreenImages()["catch"](function (err) {
        console.warn('[VSLPlayer] Failed to preload next screen images:', err);
      });
    }
  }]);
}(); // Audio Controller
var AudioController = /*#__PURE__*/function () {
  function AudioController(player) {
    _classCallCheck(this, AudioController);
    this.player = player;
    this.audioElement = null;
    this.currentAudioUrl = null;
    this.isPlaying = false;
    this.init();
  }
  return _createClass(AudioController, [{
    key: "init",
    value: function init() {
      var _this3 = this;
      this.audioElement = document.createElement('audio');
      this.audioElement.preload = 'auto';
      this.audioElement.crossOrigin = 'anonymous';
      this.audioElement.className = 'hidden';
      document.body.appendChild(this.audioElement);
      this.audioElement.addEventListener('timeupdate', function () {
        return _this3.onTimeUpdate();
      });
      this.audioElement.addEventListener('ended', function () {
        return _this3.onEnded();
      });
      this.audioElement.addEventListener('error', function (e) {
        return _this3.onError(e);
      });
      window.__vslAudioRef = {
        current: this.audioElement
      };
    }
  }, {
    key: "loadAudio",
    value: function loadAudio(url) {
      if (this.currentAudioUrl === url) return;
      this.currentAudioUrl = url;
      this.audioElement.src = url;
      this.audioElement.load();
    }
  }, {
    key: "play",
    value: function play() {
      var _this4 = this;
      if (this.audioElement && this.audioElement.src) {
        var playPromise = this.audioElement.play();
        if (playPromise !== undefined) {
          playPromise.then(function () {
            _this4.isPlaying = true;
          })["catch"](function (error) {
            console.warn('[AudioController] Play failed:', error);
          });
        }
      }
    }
  }, {
    key: "pause",
    value: function pause() {
      if (this.audioElement) {
        this.audioElement.pause();
        this.isPlaying = false;
      }
    }
  }, {
    key: "seek",
    value: function seek(time) {
      if (this.audioElement) {
        this.audioElement.currentTime = time;
      }
    }
  }, {
    key: "getCurrentTime",
    value: function getCurrentTime() {
      return this.audioElement ? this.audioElement.currentTime : 0;
    }
  }, {
    key: "getDuration",
    value: function getDuration() {
      return this.audioElement ? this.audioElement.duration : 0;
    }
  }, {
    key: "onTimeUpdate",
    value: function onTimeUpdate() {
      // Handled by player's time update
    }
  }, {
    key: "onEnded",
    value: function onEnded() {
      var _currentScene$screens2,
        _currentScene$screens3,
        _this5 = this;
      this.isPlaying = false;

      // Handle next screen/scene transition
      var player = this.player;
      var currentScene = player.scenes[player.currentScene];
      if (!currentScene) return;

      // Stop at Scene1 screen 6 (scene index 0 or sceneId 'scene1-opening', screen index 5 or screenId 'screen-6')
      var currentScreen = (_currentScene$screens2 = currentScene.screens) === null || _currentScene$screens2 === void 0 ? void 0 : _currentScene$screens2[player.currentScreen];
      var isScene1 = player.currentScene === 0 || currentScene.id === 'scene1-opening';
      var isScreen6 = player.currentScreen === 5 || (currentScreen === null || currentScreen === void 0 ? void 0 : currentScreen.screenId) === 'screen-6';
      if (isScene1 && isScreen6) {
        console.log('[AudioController] Scene1 screen 6 finished - stopping playback', {
          sceneIndex: player.currentScene,
          sceneId: currentScene.id,
          screenIndex: player.currentScreen,
          screenId: currentScreen === null || currentScreen === void 0 ? void 0 : currentScreen.screenId
        });
        player.pause();
        // Ensure screen doesn't change by explicitly preventing any further transitions
        return;
      }

      // Check if there are more screens in the current scene
      if (player.currentScreen < (((_currentScene$screens3 = currentScene.screens) === null || _currentScene$screens3 === void 0 ? void 0 : _currentScene$screens3.length) || 0) - 1) {
        var _currentScene$screens4, _currentScene$screens5, _nextScreenCheck$subt;
        // Move to next screen in current scene
        console.log('[AudioController] Moving to next screen:', {
          sceneId: currentScene.id,
          currentScreen: player.currentScreen,
          nextScreen: player.currentScreen + 1,
          totalScreens: ((_currentScene$screens4 = currentScene.screens) === null || _currentScene$screens4 === void 0 ? void 0 : _currentScene$screens4.length) || 0
        });
        player.currentScreen++;
        player.handleScreenChange();

        // Check if next screen is noAudio (e.g., sales page)
        var nextScreenCheck = (_currentScene$screens5 = currentScene.screens) === null || _currentScene$screens5 === void 0 ? void 0 : _currentScene$screens5[player.currentScreen];
        if (nextScreenCheck !== null && nextScreenCheck !== void 0 && (_nextScreenCheck$subt = nextScreenCheck.subtitle) !== null && _nextScreenCheck$subt !== void 0 && _nextScreenCheck$subt.noAudio) {
          console.log('[AudioController] Next screen is noAudio, stopping playback and displaying screen');
          player.isPlaying = false;
          // Force render the subtitle
          if (player.subtitleRenderer) {
            player.subtitleRenderer.displayedSubtitle = nextScreenCheck.subtitle;
            player.subtitleRenderer.render();
          }
          return;
        }

        // Load and play next screen audio
        setTimeout(/*#__PURE__*/_asyncToGenerator(/*#__PURE__*/_regenerator().m(function _callee8() {
          var _currentScene$screens6;
          var nextScreen;
          return _regenerator().w(function (_context8) {
            while (1) switch (_context8.n) {
              case 0:
                _context8.n = 1;
                return player.ensureCurrentScreenAudio();
              case 1:
                nextScreen = (_currentScene$screens6 = currentScene.screens) === null || _currentScene$screens6 === void 0 ? void 0 : _currentScene$screens6[player.currentScreen];
                if (nextScreen !== null && nextScreen !== void 0 && nextScreen.audioUrl) {
                  _this5.loadAudio(nextScreen.audioUrl);
                  if (player.isPlaying) {
                    _this5.play();
                  }
                }
              case 2:
                return _context8.a(2);
            }
          }, _callee8);
        })), 100);
      } else {
        // Move to next scene
        if (player.currentScene < player.scenes.length - 1) {
          console.log('[AudioController] Moving to next scene:', {
            currentScene: player.currentScene,
            nextScene: player.currentScene + 1,
            totalScenes: player.scenes.length
          });
          player.currentScene++;
          player.currentScreen = 0;
          player.handleSceneChange();
          player.handleScreenChange();

          // Load and play first screen of next scene
          setTimeout(/*#__PURE__*/_asyncToGenerator(/*#__PURE__*/_regenerator().m(function _callee9() {
            var _nextScene$screens2;
            var nextScene, nextScreen;
            return _regenerator().w(function (_context9) {
              while (1) switch (_context9.n) {
                case 0:
                  _context9.n = 1;
                  return player.ensureCurrentScreenAudio();
                case 1:
                  nextScene = player.scenes[player.currentScene];
                  nextScreen = nextScene === null || nextScene === void 0 || (_nextScene$screens2 = nextScene.screens) === null || _nextScene$screens2 === void 0 ? void 0 : _nextScene$screens2[0];
                  if (nextScreen !== null && nextScreen !== void 0 && nextScreen.audioUrl) {
                    _this5.loadAudio(nextScreen.audioUrl);
                    if (player.isPlaying) {
                      _this5.play();
                    }
                  }
                case 2:
                  return _context9.a(2);
              }
            }, _callee9);
          })), 100);
        } else {
          // All scenes finished
          console.log('[AudioController] All scenes finished');
          player.pause();
        }
      }
    }
  }, {
    key: "onError",
    value: function onError(e) {
      console.error('[AudioController] Audio error:', e);
      this.isPlaying = false;
    }
  }]);
}(); // Subtitle Renderer
var SubtitleRenderer = /*#__PURE__*/function () {
  function SubtitleRenderer(player) {
    _classCallCheck(this, SubtitleRenderer);
    this.player = player;
    this.container = null;
    this.displayedSubtitle = null;
    this.lastSubtitleIdRef = null;
    this.audioTimeRef = 0;
    this.isTransitioning = false;
    this.fadeTimeout = null;
    this.init();
  }
  return _createClass(SubtitleRenderer, [{
    key: "init",
    value: function init() {
      var _this6 = this;
      var root = document.getElementById('vsl-player-root');
      if (!root) {
        console.error('[SubtitleRenderer] Root element not found');
        return;
      }
      this.container = document.createElement('div');
      this.container.className = 'subtitle-container';
      this.container.style.cssText = 'position: absolute; inset: 0; width: 100%; height: 100%; z-index: 30; pointer-events: none; opacity: 1;';
      root.appendChild(this.container);

      // Event delegation for button clicks (e.g. "LET'S GET STARTED" on Scene1 screen 6)
      // Using delegation so it works regardless of re-renders
      this.container.addEventListener('click', function (e) {
        var _currentScene$screens7;
        var btn = e.target.closest('.vsl-button-twinkle');
        if (!btn) return;
        console.log('[SubtitleRenderer] Button clicked - continuing to next screen');
        var player = _this6.player;
        var currentScene = player.scenes[player.currentScene];
        if (!currentScene) return;
        if (player.currentScreen < (((_currentScene$screens7 = currentScene.screens) === null || _currentScene$screens7 === void 0 ? void 0 : _currentScene$screens7.length) || 0) - 1) {
          player.currentScreen++;
          player.handleScreenChange();
          setTimeout(/*#__PURE__*/_asyncToGenerator(/*#__PURE__*/_regenerator().m(function _callee0() {
            var _currentScene$screens8;
            var nextScreen;
            return _regenerator().w(function (_context0) {
              while (1) switch (_context0.n) {
                case 0:
                  _context0.n = 1;
                  return player.ensureCurrentScreenAudio();
                case 1:
                  nextScreen = (_currentScene$screens8 = currentScene.screens) === null || _currentScene$screens8 === void 0 ? void 0 : _currentScene$screens8[player.currentScreen];
                  if (nextScreen !== null && nextScreen !== void 0 && nextScreen.audioUrl) {
                    player.audioController.loadAudio(nextScreen.audioUrl);
                    player.isPlaying = true;
                    player.audioController.play();
                    player.startTimeUpdate();
                  }
                case 2:
                  return _context0.a(2);
              }
            }, _callee0);
          })), 100);
        } else {
          if (player.currentScene < player.scenes.length - 1) {
            player.currentScene++;
            player.currentScreen = 0;
            player.handleSceneChange();
            player.handleScreenChange();
            setTimeout(/*#__PURE__*/_asyncToGenerator(/*#__PURE__*/_regenerator().m(function _callee1() {
              var _nextScene$screens3;
              var nextScene, nextScreen;
              return _regenerator().w(function (_context1) {
                while (1) switch (_context1.n) {
                  case 0:
                    _context1.n = 1;
                    return player.ensureCurrentScreenAudio();
                  case 1:
                    nextScene = player.scenes[player.currentScene];
                    nextScreen = nextScene === null || nextScene === void 0 || (_nextScene$screens3 = nextScene.screens) === null || _nextScene$screens3 === void 0 ? void 0 : _nextScene$screens3[0];
                    if (nextScreen !== null && nextScreen !== void 0 && nextScreen.audioUrl) {
                      player.audioController.loadAudio(nextScreen.audioUrl);
                      player.isPlaying = true;
                      player.audioController.play();
                      player.startTimeUpdate();
                    }
                  case 2:
                    return _context1.a(2);
                }
              }, _callee1);
            })), 100);
          }
        }
      });
      this.update();
    }
  }, {
    key: "update",
    value: function update() {
      var _currentSceneData$scr, _this$player$audioCon, _this$displayedSubtit3;
      if (!this.player.scenes.length || this.player.currentScene >= this.player.scenes.length) {
        this.clear();
        return;
      }
      var currentSceneData = this.player.scenes[this.player.currentScene];
      var currentScreenData = currentSceneData === null || currentSceneData === void 0 || (_currentSceneData$scr = currentSceneData.screens) === null || _currentSceneData$scr === void 0 ? void 0 : _currentSceneData$scr[this.player.currentScreen];
      if (!currentScreenData || !currentScreenData.subtitle) {
        this.clear();
        return;
      }
      var subtitle = currentScreenData.subtitle;
      var audioElement = (_this$player$audioCon = this.player.audioController) === null || _this$player$audioCon === void 0 ? void 0 : _this$player$audioCon.audioElement;

      // Check if we're at Scene1 screen 6 - if so, keep it displayed even after audio ends
      var isScene1 = this.player.currentScene === 0 || (currentSceneData === null || currentSceneData === void 0 ? void 0 : currentSceneData.id) === 'scene1-opening';
      var isScreen5 = this.player.currentScreen === 4 || (currentScreenData === null || currentScreenData === void 0 ? void 0 : currentScreenData.screenId) === 'screen-5';
      var isScreen6 = this.player.currentScreen === 5 || (currentScreenData === null || currentScreenData === void 0 ? void 0 : currentScreenData.screenId) === 'screen-6';
      var isScene1Screen5 = isScene1 && isScreen5;
      var isScene1Screen6 = isScene1 && isScreen6;

      // Check if this is a noAudio screen (e.g., sales page) - render once, then preserve DOM for scrolling
      var isNoAudio = (subtitle === null || subtitle === void 0 ? void 0 : subtitle.noAudio) === true;
      if (isNoAudio) {
        var _this$displayedSubtit;
        if (((_this$displayedSubtit = this.displayedSubtitle) === null || _this$displayedSubtit === void 0 ? void 0 : _this$displayedSubtit.id) !== subtitle.id) {
          this.displayedSubtitle = subtitle;
          this.render();
        }
        // Already rendered — skip re-render to preserve scroll position
        return;
      }
      if (this.player.isPlaying && audioElement && !audioElement.paused) {
        var currentAudioTime = audioElement.currentTime;
        this.audioTimeRef = currentAudioTime;

        // Check if we should fade out chart image 2 seconds before Scene 1 screen 5 ends
        if (isScene1Screen5 && this.player.chartImageRotator) {
          var timeRemaining = subtitle.endTime - currentAudioTime;
          if (timeRemaining <= 2 && timeRemaining > 0) {
            // Start fade out 2 seconds before end
            this.player.chartImageRotator.startFadeOut();
          }
        }
        if (currentAudioTime >= subtitle.startTime && currentAudioTime <= subtitle.endTime) {
          var _this$displayedSubtit2;
          if (((_this$displayedSubtit2 = this.displayedSubtitle) === null || _this$displayedSubtit2 === void 0 ? void 0 : _this$displayedSubtit2.id) !== subtitle.id) {
            this.displayedSubtitle = subtitle;
            this.render();
          }
        } else if (currentAudioTime > subtitle.endTime) {
          // Don't clear if we're at Scene1 screen 6 - keep it displayed
          if (!isScene1Screen6) {
            this.clear();
          } else {
            // Keep Scene1 screen 6 displayed even after audio ends
            this.render();
          }
        }
      } else if (((_this$displayedSubtit3 = this.displayedSubtitle) === null || _this$displayedSubtit3 === void 0 ? void 0 : _this$displayedSubtit3.id) === subtitle.id) {
        // Keep displaying if already shown (especially for Scene1 screen 6)
        // On Scene1 screen 6, don't re-render if already displayed to avoid fade transition
        if (!isScene1Screen6) {
          this.render();
        }
        // Otherwise, just keep it displayed without re-rendering
      } else if (isScene1Screen6) {
        // If we're at Scene1 screen 6, render it even if not playing
        this.displayedSubtitle = subtitle;
        this.render();
      } else {
        this.clear();
      }
    }
  }, {
    key: "render",
    value: function render() {
      var _this7 = this;
      if (!this.displayedSubtitle || !this.container) return;

      // Check if there's existing content to fade out
      var hasExistingContent = this.container.children.length > 0;

      // Cancel any pending transition
      if (this.fadeTimeout) {
        clearTimeout(this.fadeTimeout);
        this.fadeTimeout = null;
      }
      if (hasExistingContent) {
        // Fade out existing content first
        this.isTransitioning = true;
        this.container.style.opacity = '0';

        // After fade out completes, render new content and fade in
        this.fadeTimeout = setTimeout(function () {
          _this7.renderContent();
          // Force reflow to ensure new content is rendered before fade in
          _this7.container.offsetHeight;
          _this7.container.style.opacity = '1';

          // Reset transition flag after fade in completes
          _this7.fadeTimeout = setTimeout(function () {
            _this7.isTransitioning = false;
            _this7.fadeTimeout = null;
          }, 500);
        }, 500); // Wait for fade out to complete (0.5s)
      } else {
        // No existing content - render and fade in immediately
        this.renderContent();
        this.container.style.opacity = '0';
        // Force reflow
        this.container.offsetHeight;
        this.container.style.opacity = '1';
      }
    }
  }, {
    key: "renderContent",
    value: function renderContent() {
      var _this$displayedSubtit4,
        _this8 = this;
      if (!this.displayedSubtitle || !this.container) return;
      this.container.innerHTML = '';

      // Sales page layout - scrollable full-page CTA
      if (((_this$displayedSubtit4 = this.displayedSubtitle.layout) === null || _this$displayedSubtit4 === void 0 ? void 0 : _this$displayedSubtit4.type) === 'salesPage') {
        this.renderSalesPageLayout(this.displayedSubtitle.layout);
        this.container.style.pointerEvents = 'auto';
        return;
      }

      // Rich layout rendering
      if (this.displayedSubtitle.layout && this.displayedSubtitle.layout.sections) {
        // Sort sections by z-index: media (images/videos) first (lower z-index), then text sections (higher z-index)
        // This ensures proper stacking order in DOM - media renders first (behind), text renders on top
        var sortedSections = _toConsumableArray(this.displayedSubtitle.layout.sections).sort(function (a, b) {
          var aIsMedia = a.sectionType === 'image' || a.sectionType === 'video';
          var bIsMedia = b.sectionType === 'image' || b.sectionType === 'video';
          // Media (images/videos) come first (rendered first = lower in stack)
          if (aIsMedia && !bIsMedia) return -1;
          if (!aIsMedia && bIsMedia) return 1;
          return 0;
        });
        sortedSections.forEach(function (section) {
          var sectionEl = _this8.renderSection(section);
          if (sectionEl) {
            _this8.container.appendChild(sectionEl);
          }
        });

        // Enable pointer-events on the container when buttons are present
        var hasButtons = this.container.querySelectorAll('.vsl-button-twinkle').length > 0;
        if (hasButtons) {
          this.container.style.pointerEvents = 'auto';
        }
      } else {
        // Plain text fallback
        var position = this.displayedSubtitle.position || 'bottom';
        var positionStyle = this.getSectionPositionStyle(position);

        // Get text style from subtitle if available, otherwise use defaults
        var textStyle = this.displayedSubtitle.style ? this.getSegmentStyle(this.displayedSubtitle.style) : {
          'color': '#FFFFFF',
          'font-size': '1.125rem',
          'font-weight': 'normal',
          'text-shadow': '0 0 6px rgba(255, 255, 255, 0.25), 0 0 3px rgba(255, 255, 255, 0.15)'
        };
        var textStyleStr = Object.entries(textStyle).map(function (_ref6) {
          var _ref7 = _slicedToArray(_ref6, 2),
            k = _ref7[0],
            v = _ref7[1];
          return "".concat(k, ": ").concat(v);
        }).join('; ');
        var subtitleEl = document.createElement('div');
        subtitleEl.style.cssText = Object.entries(positionStyle).map(function (_ref8) {
          var _ref9 = _slicedToArray(_ref8, 2),
            k = _ref9[0],
            v = _ref9[1];
          return "".concat(k, ": ").concat(v);
        }).join('; ') + ';';
        subtitleEl.className = 'subtitle-text';
        subtitleEl.innerHTML = "\n                <div class=\"subtitle-bg-container\">\n                    <p style=\"".concat(textStyleStr, "\">").concat(this.displayedSubtitle.text, "</p>\n                </div>\n            ");
        this.container.appendChild(subtitleEl);
      }
    }
  }, {
    key: "renderSection",
    value: function renderSection(section) {
      var posStyle = this.getSectionPositionStyle(section.position, section.margin);
      var sectionEl = document.createElement('div');

      // Set z-index based on section type and position
      // Text sections (top/bottom) should be above images/videos (center)
      if (section.sectionType === 'image' || section.sectionType === 'video') {
        // Image/Video sections (middle) get lower z-index
        posStyle['z-index'] = '10';
      } else {
        // Text sections (top/bottom) get higher z-index to appear above media
        posStyle['z-index'] = '20';
      }
      if (section.sectionType === 'birth-info-card') {
        // Use flexbox for perfect centering of birth-info-card
        posStyle.display = 'flex';
        posStyle['justify-content'] = 'center';
        posStyle['align-items'] = 'center';
        sectionEl.style.cssText = Object.entries(posStyle).map(function (_ref0) {
          var _ref1 = _slicedToArray(_ref0, 2),
            k = _ref1[0],
            v = _ref1[1];
          return "".concat(k, ": ").concat(v);
        }).join('; ') + ';';
        sectionEl.innerHTML = this.renderBirthInfoCard(section);
      } else if (section.sectionType === 'image') {
        // Add flex centering for image sections
        posStyle.display = 'flex';
        posStyle['justify-content'] = 'center';
        posStyle['align-items'] = 'center';
        sectionEl.style.cssText = Object.entries(posStyle).map(function (_ref10) {
          var _ref11 = _slicedToArray(_ref10, 2),
            k = _ref11[0],
            v = _ref11[1];
          return "".concat(k, ": ").concat(v);
        }).join('; ') + ';';
        sectionEl.innerHTML = this.renderImageSection(section);
      } else if (section.sectionType === 'video') {
        // Add flex centering for video sections
        posStyle.display = 'flex';
        posStyle['justify-content'] = 'center';
        posStyle['align-items'] = 'center';
        sectionEl.style.cssText = Object.entries(posStyle).map(function (_ref12) {
          var _ref13 = _slicedToArray(_ref12, 2),
            k = _ref13[0],
            v = _ref13[1];
          return "".concat(k, ": ").concat(v);
        }).join('; ') + ';';
        var videoElement = this.renderVideoSection(section);
        if (videoElement) {
          sectionEl.appendChild(videoElement);
        }
      } else {
        sectionEl.style.cssText = Object.entries(posStyle).map(function (_ref14) {
          var _ref15 = _slicedToArray(_ref14, 2),
            k = _ref15[0],
            v = _ref15[1];
          return "".concat(k, ": ").concat(v);
        }).join('; ') + ';';
        sectionEl.innerHTML = this.renderTextSection(section);
      }
      return sectionEl;
    }
  }, {
    key: "renderTextSection",
    value: function renderTextSection(section) {
      var _this9 = this;
      var hasBackground = section.background !== false;
      var alignment = section.alignment || 'center';
      var html = '<div style="line-height: 1.4; text-align: ' + alignment + ';">';
      (section.segments || []).forEach(function (segment) {
        var style = _this9.getSegmentStyle(segment.style, segment.elementType);
        var styleStr = Object.entries(style).map(function (_ref16) {
          var _ref17 = _slicedToArray(_ref16, 2),
            k = _ref17[0],
            v = _ref17[1];
          return "".concat(k, ": ").concat(v);
        }).join('; ');
        var text = segment.text.replace(/\n/g, '<br>');

        // Render as button if elementType is 'button', otherwise as span
        if (segment.elementType === 'button') {
          html += "<button style=\"".concat(styleStr, "; pointer-events: auto;\" class=\"vsl-button-twinkle\">").concat(text, "</button>");
        } else {
          var _segment$style;
          var isItalic = ((_segment$style = segment.style) === null || _segment$style === void 0 ? void 0 : _segment$style.fontStyle) === 'italic';
          var inner = isItalic ? "<em>".concat(text, "</em>") : text;
          html += "<span style=\"".concat(styleStr, "\">").concat(inner, "</span>");
        }
      });
      html += '</div>';
      if (hasBackground) {
        html = "<div class=\"subtitle-bg-container-light\">".concat(html, "</div>");
      }
      return html;
    }
  }, {
    key: "renderBirthInfoCard",
    value: function renderBirthInfoCard(section) {
      var columns = section.columns || [];
      var html = '<div style="display: inline-flex; border-radius: 0.75rem; border: 1px solid rgba(180, 180, 200, 0.2); margin-bottom: 1rem; background-color: rgba(15, 20, 40, 0.55); padding: 1rem 2.5rem; gap: 3rem;">';
      columns.forEach(function (col) {
        html += "\n                <div style=\"text-align: center;\">\n                    <p style=\"color: #FAED7D; font-size: 1rem; font-weight: 600; letter-spacing: 0.12em; text-transform: uppercase; margin-bottom: 0.35rem; text-shadow: 0 1px 2px rgba(0,0,0,0.5), 0 0 6px rgba(255, 255, 255, 0.25), 0 0 3px rgba(255, 255, 255, 0.15);\">".concat(col.label, "</p>\n                    <p style=\"color: #FFFFFF; font-size: 1.25rem; font-weight: 400; text-shadow: 0 1px 2px rgba(0,0,0,0.5), 0 0 6px rgba(255, 255, 255, 0.25), 0 0 3px rgba(255, 255, 255, 0.15);\">").concat(col.value, "</p>\n                </div>\n            ");
      });
      html += '</div>';
      return html;
    }
  }, {
    key: "renderImageSection",
    value: function renderImageSection(section) {
      var _this$player$astrolog;
      var imageUrl = section.imageUrl || ((_this$player$astrolog = this.player.astrologyData) === null || _this$player$astrolog === void 0 ? void 0 : _this$player$astrolog.chartImageUrl);
      if (!imageUrl) return '';
      var imageStyle = section.imageStyle || {};
      var styleStr = Object.entries({
        width: imageStyle.width || '462px',
        height: imageStyle.height || '462px',
        maxWidth: imageStyle.maxWidth || '90vw',
        borderRadius: imageStyle.borderRadius || '0.5rem',
        objectFit: 'contain',
        boxShadow: '0 20px 60px rgba(0,0,0,0.5)'
      }).map(function (_ref18) {
        var _ref19 = _slicedToArray(_ref18, 2),
          k = _ref19[0],
          v = _ref19[1];
        return "".concat(k, ": ").concat(v);
      }).join('; ');
      return "<img src=\"".concat(imageUrl, "\" alt=\"Natal Chart\" style=\"").concat(styleStr, "\" class=\"transition-opacity\" loading=\"eager\" />");
    }
  }, {
    key: "renderVideoSection",
    value: function renderVideoSection(section) {
      var _this$player$screenPr;
      var videoUrl = section.videoUrl;
      if (!videoUrl) return null;
      var videoStyle = section.videoStyle || {};
      var styleStr = Object.entries({
        width: videoStyle.width || '600px',
        height: videoStyle.height || '600px',
        maxWidth: videoStyle.maxWidth || '90vw',
        maxHeight: videoStyle.maxHeight || 'none',
        minWidth: videoStyle.minWidth || 'none',
        minHeight: videoStyle.minHeight || 'none',
        borderRadius: videoStyle.borderRadius || '0.5rem',
        objectFit: 'contain',
        boxShadow: '0 20px 60px rgba(0,0,0,0.5)',
        opacity: section.fadeIn ? '0' : '1',
        transition: section.fadeIn ? 'opacity 0.5s ease-in-out' : 'none'
      }).map(function (_ref20) {
        var _ref21 = _slicedToArray(_ref20, 2),
          k = _ref21[0],
          v = _ref21[1];
        return "".concat(k, ": ").concat(v);
      }).join('; ');

      // Check if video is preloaded
      var isPreloaded = (_this$player$screenPr = this.player.screenPreloader) === null || _this$player$screenPr === void 0 || (_this$player$screenPr = _this$player$screenPr.preloadedVideos) === null || _this$player$screenPr === void 0 ? void 0 : _this$player$screenPr.has(videoUrl);
      var preloadedVideo = isPreloaded ? this.player.screenPreloader.preloadedVideos.get(videoUrl) : null;
      var video = preloadedVideo ? preloadedVideo.cloneNode(true) : document.createElement('video');
      if (!preloadedVideo) {
        video.src = videoUrl;
        video.preload = 'auto';
      }
      video.style.cssText = styleStr;
      video.className = 'transition-opacity';
      video.muted = section.muted !== false; // Default to muted unless specified
      video.loop = section.loop || false;
      video.autoplay = section.autoplay !== false; // Default to autoplay
      video.playsInline = true;
      video.controls = section.controls || false;

      // Handle fade-in with delay
      if (section.fadeIn && section.fadeInDelay) {
        setTimeout(function () {
          if (video && video.parentNode) {
            video.style.opacity = '1';
          }
        }, section.fadeInDelay);
      } else if (section.fadeIn) {
        // Fade in immediately if no delay specified
        setTimeout(function () {
          if (video && video.parentNode) {
            video.style.opacity = '1';
          }
        }, 100);
      }

      // Keep video visible after it ends (don't hide it)
      video.addEventListener('ended', function () {
        // Video stays visible - do nothing
      }, {
        once: true
      });
      return video;
    }

    // ─── Sales Page Rendering ───────────────────────────────────────────
  }, {
    key: "renderSalesPageLayout",
    value: function renderSalesPageLayout(layout) {
      var _this0 = this;
      var scrollContainer = document.createElement('div');
      scrollContainer.className = 'sales-page-scroll';
      var inner = document.createElement('div');
      inner.className = 'sales-page-inner';
      (layout.sections || []).forEach(function (section) {
        var el = _this0.renderSalesPageSection(section);
        if (el) inner.appendChild(el);
      });
      scrollContainer.appendChild(inner);
      this.container.appendChild(scrollContainer);
    }
  }, {
    key: "renderSalesPageSection",
    value: function renderSalesPageSection(section) {
      var type = section.sectionType;
      if (type === 'testimonials') return this.renderTestimonialsSection(section);
      if (type === 'ctaCard') return this.renderCtaCardSection(section);
      if (type === 'guaranteeCard') return this.renderGuaranteeCardSection(section);
      if (type === 'finalCta') return this.renderFinalCtaSection(section);
      return null;
    }
  }, {
    key: "renderTestimonialsSection",
    value: function renderTestimonialsSection(section) {
      var wrap = document.createElement('div');
      wrap.className = 'sp-testimonials';

      // Heading
      var h = document.createElement('h2');
      h.className = 'sp-testimonials-heading';
      h.textContent = section.heading || '';
      wrap.appendChild(h);
      if (section.headingHighlight) {
        var hh = document.createElement('h2');
        hh.className = 'sp-testimonials-heading-highlight';
        hh.textContent = section.headingHighlight;
        wrap.appendChild(hh);
      }

      // Cards grid
      var grid = document.createElement('div');
      grid.className = 'sp-testimonials-grid';
      (section.items || []).forEach(function (item) {
        var card = document.createElement('div');
        card.className = 'sp-testimonial-card';
        var avatarHtml = item.avatar ? "<img class=\"sp-testimonial-avatar\" src=\"".concat(item.avatar, "\" alt=\"").concat(item.name || '', "\">") : "<div class=\"sp-testimonial-avatar\">".concat(item.initials || '', "</div>");
        card.innerHTML = "\n                <div class=\"sp-testimonial-header\">\n                    ".concat(avatarHtml, "\n                    <div>\n                        <div class=\"sp-testimonial-name\">").concat(item.name || '', "</div>\n                        <div class=\"sp-testimonial-stars\">").concat('★'.repeat(item.stars || 5), "</div>\n                    </div>\n                </div>\n                <p class=\"sp-testimonial-text\">").concat(item.text || '', "</p>\n            ");
        grid.appendChild(card);
      });
      wrap.appendChild(grid);

      // Dots
      var dots = document.createElement('div');
      dots.className = 'sp-dots';
      dots.innerHTML = '<span class="sp-dot"></span><span class="sp-dot active"></span><span class="sp-dot"></span>';
      wrap.appendChild(dots);
      return wrap;
    }
  }, {
    key: "renderCtaCardSection",
    value: function renderCtaCardSection(section) {
      var _this1 = this;
      var card = document.createElement('div');
      card.className = 'sp-cta-card';

      // Heading
      var heading = document.createElement('h2');
      heading.className = 'sp-cta-heading';
      if (section.heading) {
        var strong = document.createElement('strong');
        strong.textContent = section.heading;
        heading.appendChild(strong);
      }
      if (section.headingSuffix) {
        heading.appendChild(document.createTextNode(section.headingSuffix));
      }
      card.appendChild(heading);

      // Segments as paragraphs
      (section.segments || []).forEach(function (seg) {
        var _seg$style, _seg$style2, _seg$style3;
        if (!seg.text) return;
        var style = _this1.getSegmentStyle(seg.style);
        var styleStr = Object.entries(style).map(function (_ref22) {
          var _ref23 = _slicedToArray(_ref22, 2),
            k = _ref23[0],
            v = _ref23[1];
          return "".concat(k, ": ").concat(v);
        }).join('; ');
        var text = seg.text.replace(/\n/g, '<br>');

        // Yellow bold segments → highlight style
        var isHighlight = ((_seg$style = seg.style) === null || _seg$style === void 0 ? void 0 : _seg$style.color) === '#FAED7D' && (((_seg$style2 = seg.style) === null || _seg$style2 === void 0 ? void 0 : _seg$style2.fontWeight) === 'bold' || ((_seg$style3 = seg.style) === null || _seg$style3 === void 0 ? void 0 : _seg$style3.fontWeight) === '700');
        var p = document.createElement('p');
        p.className = isHighlight ? 'sp-cta-highlight' : 'sp-cta-paragraph';
        p.style.cssText = styleStr;
        p.innerHTML = text;
        card.appendChild(p);
      });
      return card;
    }
  }, {
    key: "renderGuaranteeCardSection",
    value: function renderGuaranteeCardSection(section) {
      var _this10 = this;
      var card = document.createElement('div');
      card.className = 'sp-guarantee-card';
      (section.segments || []).forEach(function (seg) {
        if (!seg.text) return;
        var style = _this10.getSegmentStyle(seg.style);
        var styleStr = Object.entries(style).map(function (_ref24) {
          var _ref25 = _slicedToArray(_ref24, 2),
            k = _ref25[0],
            v = _ref25[1];
          return "".concat(k, ": ").concat(v);
        }).join('; ');
        var text = seg.text.replace(/\n/g, '<br>');
        if (seg.highlightBox) {
          // Render inside highlight box
          var box = document.createElement('div');
          box.className = 'sp-guarantee-highlight-box';
          var p = document.createElement('p');
          p.style.cssText = styleStr;
          p.innerHTML = text;
          box.appendChild(p);
          card.appendChild(box);
        } else {
          var _p = document.createElement('p');
          _p.className = 'sp-guarantee-paragraph';
          _p.style.cssText = styleStr;
          _p.innerHTML = text;
          card.appendChild(_p);
        }
      });
      return card;
    }
  }, {
    key: "renderFinalCtaSection",
    value: function renderFinalCtaSection(section) {
      var _this11 = this;
      var wrap = document.createElement('div');
      wrap.className = 'sp-final-cta';
      (section.segments || []).forEach(function (seg) {
        if (!seg.text) return;
        if (seg.elementType === 'button') {
          var btn = document.createElement('a');
          btn.className = 'sp-cta-button vsl-button-twinkle';
          btn.href = seg.buttonUrl || '/checkout';
          btn.textContent = seg.text;
          btn.style.pointerEvents = 'auto';
          wrap.appendChild(btn);
        } else {
          var style = _this11.getSegmentStyle(seg.style);
          var styleStr = Object.entries(style).map(function (_ref26) {
            var _ref27 = _slicedToArray(_ref26, 2),
              k = _ref27[0],
              v = _ref27[1];
            return "".concat(k, ": ").concat(v);
          }).join('; ');
          var text = seg.text.replace(/\n/g, '<br>');
          var p = document.createElement('p');
          p.className = 'sp-final-cta-paragraph';
          p.style.cssText = styleStr;
          p.innerHTML = text;
          wrap.appendChild(p);
        }
      });
      return wrap;
    }

    // ─── End Sales Page Rendering ────────────────────────────────────────
  }, {
    key: "getSegmentStyle",
    value: function getSegmentStyle(style) {
      var elementType = arguments.length > 1 && arguments[1] !== undefined ? arguments[1] : null;
      if (!style) return {};

      // Convert camelCase to kebab-case for CSS properties
      var toKebabCase = function toKebabCase(str) {
        return str.replace(/([A-Z])/g, '-$1').toLowerCase();
      };
      var css = {};

      // Button-specific styles
      if (elementType === 'button') {
        if (style.backgroundColor) css['background-color'] = style.backgroundColor;
        if (style.padding) css.padding = style.padding;
        if (style.borderRadius) css['border-radius'] = style.borderRadius;
        if (style.border) css.border = style.border;
        if (style.cursor) css.cursor = style.cursor;
        if (style.boxShadow) css['box-shadow'] = style.boxShadow;
        if (style.textTransform) css['text-transform'] = style.textTransform;
        if (style.transition) css.transition = style.transition;
        if (style.animation) css.animation = style.animation;
        // Don't add text shadow glow for buttons (they have box-shadow instead)
        if (style.textShadow) css['text-shadow'] = style.textShadow;
      } else {
        // Text-specific styles (original behavior)
        // Add very faint glow to all text (combine with existing textShadow if present)
        var faintGlow = '0 0 6px rgba(255, 255, 255, 0.25), 0 0 3px rgba(255, 255, 255, 0.15)';
        if (style.textShadow) {
          // Combine existing textShadow with faint glow
          css['text-shadow'] = "".concat(style.textShadow, ", ").concat(faintGlow);
        } else {
          // Add faint glow if no textShadow specified
          css['text-shadow'] = faintGlow;
        }
      }

      // Common styles for both text and buttons
      if (style.color) css.color = style.color;
      if (style.letterSpacing) css['letter-spacing'] = style.letterSpacing;
      if (style.fontSize) css['font-size'] = style.fontSize;
      if (style.fontFamily) css['font-family'] = style.fontFamily;
      if (style.fontWeight === 'bold') css['font-weight'] = '700';else if (style.fontWeight === 'semibold') css['font-weight'] = '600';else if (style.fontWeight === 'medium') css['font-weight'] = '500';else if (style.fontWeight) css['font-weight'] = style.fontWeight;

      // Add text-stroke for thicker appearance (for big and yellowBig fonts)
      if (style.textStroke && style.textStrokeColor) {
        css['-webkit-text-stroke'] = "".concat(style.textStroke, " ").concat(style.textStrokeColor);
        css['text-stroke'] = "".concat(style.textStroke, " ").concat(style.textStrokeColor);
      }
      if (style.fontStyle === 'italic') css['font-style'] = 'italic';
      return css;
    }
  }, {
    key: "getSectionPositionStyle",
    value: function getSectionPositionStyle(position, margin) {
      var css = {
        position: 'absolute',
        left: '50%',
        transform: 'translateX(-50%)',
        width: '100%',
        'max-width': '64rem',
        padding: '0 1rem'
      };
      if (position === 'top') {
        css.top = '0';
        if (margin !== null && margin !== void 0 && margin.top) css['margin-top'] = margin.top;
      } else if (position === 'bottom') {
        css.bottom = '0';
        if (margin !== null && margin !== void 0 && margin.bottom) css['margin-bottom'] = margin.bottom;
        if (margin !== null && margin !== void 0 && margin.top) css['margin-top'] = margin.top; // Allow top margin to move bottom-positioned elements up
      } else if (position === 'center') {
        css.top = '50%';
        css.transform = 'translate(-50%, -50%)';
        if (margin !== null && margin !== void 0 && margin.top) css['margin-top'] = margin.top;
      }
      return css;
    }
  }, {
    key: "clear",
    value: function clear() {
      var _this12 = this;
      if (this.container) {
        // Cancel any pending render transitions
        if (this.fadeTimeout) {
          clearTimeout(this.fadeTimeout);
          this.fadeTimeout = null;
        }

        // Check if there's content to fade out
        var hasContent = this.container.children.length > 0;
        if (hasContent) {
          // Fade out before clearing
          this.isTransitioning = true;
          this.container.style.opacity = '0';

          // Clear after fade out completes
          this.fadeTimeout = setTimeout(function () {
            _this12.container.innerHTML = '';
            _this12.container.style.pointerEvents = 'none';
            _this12.container.style.opacity = '1'; // Reset for next render
            _this12.isTransitioning = false;
            _this12.fadeTimeout = null;
          }, 500); // Wait for fade out to complete (0.5s)
        } else {
          // No content - clear immediately
          this.container.innerHTML = '';
          this.container.style.pointerEvents = 'none';
          this.container.style.opacity = '1'; // Reset for next render
        }
      }
      this.displayedSubtitle = null;
    }
  }]);
}(); // Chart Image Rotator - Persistent rotating chart image for Scene 1
var ChartImageRotator = /*#__PURE__*/function () {
  function ChartImageRotator(player) {
    _classCallCheck(this, ChartImageRotator);
    this.player = player;
    this.container = null;
    this.imageEl = null;
    this.isActive = false;
    this.isFadingOut = false;
  }
  return _createClass(ChartImageRotator, [{
    key: "init",
    value: function init() {
      var root = document.getElementById('vsl-player-root');
      if (!root) {
        console.error('[ChartImageRotator] Root element not found');
        return;
      }
      this.container = document.createElement('div');
      this.container.className = 'chart-image-rotator';
      this.container.style.cssText = "\n            position: absolute;\n            inset: 0;\n            width: 100%;\n            height: 100%;\n            z-index: 15;\n            pointer-events: none;\n            display: flex;\n            align-items: center;\n            justify-content: center;\n        ";
      root.appendChild(this.container);
    }
  }, {
    key: "start",
    value: function start() {
      var _this$player$astrolog2,
        _this13 = this;
      if (this.isActive) return;
      var imageUrl = (_this$player$astrolog2 = this.player.astrologyData) === null || _this$player$astrolog2 === void 0 ? void 0 : _this$player$astrolog2.chartImageUrl;
      if (!imageUrl) {
        console.warn('[ChartImageRotator] No chart image URL available');
        return;
      }
      this.isActive = true;

      // Create image element if it doesn't exist
      if (!this.imageEl) {
        this.imageEl = document.createElement('img');
        this.imageEl.src = imageUrl;
        this.imageEl.alt = 'Natal Chart';
        this.imageEl.style.cssText = "\n                width: min(40vw, 462px);\n                height: auto;\n                max-width: 90vw;\n                max-height: 50vh;\n                min-width: 200px;\n                min-height: 200px;\n                border-radius: 0.5rem;\n                object-fit: contain;\n                margin-top: 3rem;\n                animation: chart-rotate 20s linear infinite;\n                opacity: 0;\n                transition: opacity 0.5s ease-in-out;\n            ";
        this.container.appendChild(this.imageEl);
      } else {
        // Show existing image and ensure animation continues
        this.container.style.display = 'flex';
        this.imageEl.style.animation = 'chart-rotate 20s linear infinite';
        this.imageEl.style.opacity = '0';
        this.imageEl.style.transition = 'opacity 0.5s ease-in-out';
      }

      // Fade in after 2 seconds
      setTimeout(function () {
        if (_this13.isActive && _this13.imageEl) {
          _this13.imageEl.style.opacity = '1';
        }
      }, 2000);
    }
  }, {
    key: "startFadeOut",
    value: function startFadeOut() {
      if (this.isFadingOut || !this.isActive) return;
      this.isFadingOut = true;

      // Fade out the image
      if (this.imageEl) {
        this.imageEl.style.transition = 'opacity 0.5s ease-in-out';
        this.imageEl.style.opacity = '0';
      }
    }
  }, {
    key: "stop",
    value: function stop() {
      var _this14 = this;
      if (!this.isActive) return;
      this.isActive = false;

      // If already fading out, just mark as inactive and let fade complete
      if (this.isFadingOut) {
        // The fade out is already in progress, just wait for it to complete
        setTimeout(function () {
          if (_this14.imageEl) {
            _this14.imageEl.style.animation = 'none';
          }
          if (_this14.container) {
            _this14.container.style.display = 'none';
          }
          _this14.isFadingOut = false;
        }, 500);
        return;
      }

      // Fade out the image if not already fading
      if (this.imageEl) {
        this.imageEl.style.transition = 'opacity 0.5s ease-in-out';
        this.imageEl.style.opacity = '0';
      }

      // Hide container after fade out completes
      setTimeout(function () {
        if (_this14.imageEl) {
          _this14.imageEl.style.animation = 'none';
        }
        if (_this14.container) {
          _this14.container.style.display = 'none';
        }
        _this14.isFadingOut = false;
      }, 500); // Wait for fade out to complete
    }
  }, {
    key: "destroy",
    value: function destroy() {
      this.stop();
      if (this.container && this.container.parentNode) {
        this.container.parentNode.removeChild(this.container);
      }
      this.container = null;
      this.imageEl = null;
    }
  }]);
}(); // Scene Manager
var SceneManager = /*#__PURE__*/function () {
  function SceneManager(player) {
    _classCallCheck(this, SceneManager);
    this.player = player;
    this.container = null;
    this.isTransitioning = false;
    this.videoEl = null; // Store video element to reuse

    this.init();
  }
  return _createClass(SceneManager, [{
    key: "init",
    value: function init() {
      var root = document.getElementById('vsl-player-root');
      if (!root) {
        console.error('[SceneManager] Root element not found');
        return;
      }
      this.container = document.createElement('div');
      this.container.className = 'scene-manager';
      this.container.style.cssText = 'position: relative; width: 100%; height: 100vh; overflow: hidden;';
      root.appendChild(this.container);

      // Create video element once - it will persist across screen changes
      this.videoEl = document.createElement('video');
      this.videoEl.src = '/images/backgrounds/main-background.webm';
      this.videoEl.loop = true;
      this.videoEl.autoplay = true;
      this.videoEl.muted = true;
      this.videoEl.playsInline = true;
      this.videoEl.style.cssText = "\n            position: absolute;\n            inset: 0;\n            width: 100%;\n            height: 100%;\n            object-fit: cover;\n            object-position: center;\n            z-index: 0;\n        ";
      this.container.appendChild(this.videoEl);
      this.updateScenes();
    }
  }, {
    key: "updateScenes",
    value: function updateScenes() {
      if (!this.container) return;
      var currentScene = this.player.scenes[this.player.currentScene];
      if (!currentScene) return;

      // Remove only the scene container, not the video element
      var existingSceneEl = this.container.querySelector('.scene-container');
      if (existingSceneEl) {
        existingSceneEl.remove();
      }
      var sceneEl = document.createElement('div');
      sceneEl.className = 'scene-container';
      sceneEl.style.cssText = "\n            position: absolute;\n            inset: 0;\n            width: 100%;\n            height: 100%;\n        ";
      var overlay = document.createElement('div');
      overlay.style.cssText = 'position: absolute; inset: 0; background-color: rgba(0, 0, 0, 0.4); z-index: 1;';
      sceneEl.appendChild(overlay);

      // Play/Pause button - HIDDEN
      // const controls = document.createElement('div');
      // controls.style.cssText = 'position: absolute; top: 1rem; left: 1rem; z-index: 20;';
      // const playPauseBtn = document.createElement('button');
      // playPauseBtn.id = 'play-pause-btn';
      // playPauseBtn.className = 'vsl-play-pause-btn';
      // playPauseBtn.textContent = this.player.isPlaying ? 'Pause' : 'Play';
      // controls.appendChild(playPauseBtn);
      // sceneEl.appendChild(controls);

      // Bind click handler to the button element directly
      // playPauseBtn.addEventListener('click', async () => {
      //     if (this.player.isPlaying) {
      //         this.player.pause();
      //         playPauseBtn.textContent = 'Play';
      //     } else {
      //         try {
      //             await this.player.play();
      //             playPauseBtn.textContent = 'Pause';
      //         } catch (error) {
      //             console.error('[SceneManager] Play failed:', error);
      //             playPauseBtn.textContent = 'Play';
      //         }
      //     }
      // });

      this.container.appendChild(sceneEl);
    }
  }, {
    key: "getCurrentScreen",
    value: function getCurrentScreen() {
      var _currentScene$screens9;
      var currentScene = this.player.scenes[this.player.currentScene];
      return (currentScene === null || currentScene === void 0 || (_currentScene$screens9 = currentScene.screens) === null || _currentScene$screens9 === void 0 ? void 0 : _currentScene$screens9[this.player.currentScreen]) || null;
    }
  }, {
    key: "preloadNextScreen",
    value: function preloadNextScreen() {
      // Preload logic handled by ScreenPreloader
    }
  }]);
}(); // Screen Preloader
var ScreenPreloader = /*#__PURE__*/function () {
  function ScreenPreloader(player) {
    _classCallCheck(this, ScreenPreloader);
    this.player = player;
    this.preloadQueue = [];
    this.isPreloading = false;
    this.loadedScreens = new Set();
    this.preloadedImages = new Set();
    this.preloadedVideos = new Map(); // Track video elements and their state

    this.init();
  }
  return _createClass(ScreenPreloader, [{
    key: "init",
    value: function init() {
      // Start preloading after scenes are loaded
    }
  }, {
    key: "startPreloading",
    value: function () {
      var _startPreloading = _asyncToGenerator(/*#__PURE__*/_regenerator().m(function _callee10() {
        var firstScreen, screenKey, _t4;
        return _regenerator().w(function (_context10) {
          while (1) switch (_context10.p = _context10.n) {
            case 0:
              if (!this.isPreloading) {
                _context10.n = 1;
                break;
              }
              console.warn('[ScreenPreloader] Already preloading, skipping');
              // Return a resolved promise so auto-play can still proceed
              return _context10.a(2, Promise.resolve());
            case 1:
              if (this.player.subtitleContent) {
                _context10.n = 2;
                break;
              }
              console.warn('[ScreenPreloader] No subtitle content available');
              // Return a resolved promise so auto-play can still proceed (might already be loaded)
              return _context10.a(2, Promise.resolve());
            case 2:
              this.isPreloading = true;
              this.buildPreloadQueue();
              _context10.p = 3;
              // Preload first screen immediately and wait for it to complete
              firstScreen = this.getFirstScreen();
              if (!firstScreen) {
                _context10.n = 6;
                break;
              }
              screenKey = "".concat(firstScreen.sceneId, "-").concat(firstScreen.screenId); // Check if already loaded
              if (!this.loadedScreens.has(screenKey)) {
                _context10.n = 4;
                break;
              }
              console.log('[ScreenPreloader] First screen already loaded:', screenKey);
              this.isPreloading = false;
              return _context10.a(2, Promise.resolve());
            case 4:
              _context10.n = 5;
              return this.preloadScreen(firstScreen.sceneId, firstScreen.screenId, firstScreen.subtitleText);
            case 5:
              console.log('[ScreenPreloader] First screen preloaded, ready for auto-play');
              _context10.n = 7;
              break;
            case 6:
              console.warn('[ScreenPreloader] No first screen found to preload');
            case 7:
              // Preload remaining screens in background (don't wait)
              this.preloadRemainingScreens();
              _context10.n = 9;
              break;
            case 8:
              _context10.p = 8;
              _t4 = _context10.v;
              console.error('[ScreenPreloader] Error during preloading:', _t4);
              // Don't throw - let auto-play try anyway
            case 9:
              _context10.p = 9;
              this.isPreloading = false;
              return _context10.f(9);
            case 10:
              return _context10.a(2);
          }
        }, _callee10, this, [[3, 8, 9, 10]]);
      }));
      function startPreloading() {
        return _startPreloading.apply(this, arguments);
      }
      return startPreloading;
    }()
  }, {
    key: "preloadRemainingScreens",
    value: function () {
      var _preloadRemainingScreens = _asyncToGenerator(/*#__PURE__*/_regenerator().m(function _callee11() {
        var _this15 = this;
        var _iterator, _step, _loop, _t5;
        return _regenerator().w(function (_context12) {
          while (1) switch (_context12.p = _context12.n) {
            case 0:
              // Preload remaining screens in background
              _iterator = _createForOfIteratorHelper(this.preloadQueue);
              _context12.p = 1;
              _loop = /*#__PURE__*/_regenerator().m(function _loop() {
                var item;
                return _regenerator().w(function (_context11) {
                  while (1) switch (_context11.n) {
                    case 0:
                      item = _step.value;
                      if (!_this15.loadedScreens.has("".concat(item.sceneId, "-").concat(item.screenId))) {
                        // Don't await - let it preload in background
                        _this15.preloadScreen(item.sceneId, item.screenId, item.subtitleText)["catch"](function (err) {
                          console.warn("[ScreenPreloader] Failed to preload ".concat(item.sceneId, "-").concat(item.screenId, ":"), err);
                        });
                      }
                    case 1:
                      return _context11.a(2);
                  }
                }, _loop);
              });
              _iterator.s();
            case 2:
              if ((_step = _iterator.n()).done) {
                _context12.n = 4;
                break;
              }
              return _context12.d(_regeneratorValues(_loop()), 3);
            case 3:
              _context12.n = 2;
              break;
            case 4:
              _context12.n = 6;
              break;
            case 5:
              _context12.p = 5;
              _t5 = _context12.v;
              _iterator.e(_t5);
            case 6:
              _context12.p = 6;
              _iterator.f();
              return _context12.f(6);
            case 7:
              return _context12.a(2);
          }
        }, _callee11, this, [[1, 5, 6, 7]]);
      }));
      function preloadRemainingScreens() {
        return _preloadRemainingScreens.apply(this, arguments);
      }
      return preloadRemainingScreens;
    }()
  }, {
    key: "buildPreloadQueue",
    value: function buildPreloadQueue() {
      var _this16 = this;
      this.preloadQueue = [];
      this.player.scenes.forEach(function (scene) {
        if (scene.screens) {
          scene.screens.forEach(function (screen) {
            var _screen$subtitle4, _this16$player$subtit;
            var screenKey = "".concat(scene.id, "-").concat(screen.screenId);
            if (_this16.loadedScreens.has(screenKey)) return;
            var subtitleText = ((_screen$subtitle4 = screen.subtitle) === null || _screen$subtitle4 === void 0 ? void 0 : _screen$subtitle4.text) || ((_this16$player$subtit = _this16.player.subtitleContent) === null || _this16$player$subtit === void 0 || (_this16$player$subtit = _this16$player$subtit[scene.id]) === null || _this16$player$subtit === void 0 || (_this16$player$subtit = _this16$player$subtit.screens) === null || _this16$player$subtit === void 0 || (_this16$player$subtit = _this16$player$subtit.find(function (s) {
              return s.screenId === screen.screenId;
            })) === null || _this16$player$subtit === void 0 || (_this16$player$subtit = _this16$player$subtit.subtitle) === null || _this16$player$subtit === void 0 ? void 0 : _this16$player$subtit.text);
            if (subtitleText && subtitleText.length <= 2000) {
              _this16.preloadQueue.push({
                sceneId: scene.id,
                screenId: screen.screenId,
                subtitleText: subtitleText
              });
            }
          });
        }
      });
    }
  }, {
    key: "getFirstScreen",
    value: function getFirstScreen() {
      var _firstScene$screens, _firstScreen$subtitle, _this$player$subtitle;
      if (this.player.scenes.length === 0) return null;
      var firstScene = this.player.scenes[0];
      var firstScreen = firstScene === null || firstScene === void 0 || (_firstScene$screens = firstScene.screens) === null || _firstScene$screens === void 0 ? void 0 : _firstScene$screens[0];
      if (!firstScreen) return null;
      var subtitleText = ((_firstScreen$subtitle = firstScreen.subtitle) === null || _firstScreen$subtitle === void 0 ? void 0 : _firstScreen$subtitle.text) || ((_this$player$subtitle = this.player.subtitleContent) === null || _this$player$subtitle === void 0 || (_this$player$subtitle = _this$player$subtitle[firstScene.id]) === null || _this$player$subtitle === void 0 || (_this$player$subtitle = _this$player$subtitle.screens) === null || _this$player$subtitle === void 0 || (_this$player$subtitle = _this$player$subtitle.find(function (s) {
        return s.screenId === firstScreen.screenId;
      })) === null || _this$player$subtitle === void 0 || (_this$player$subtitle = _this$player$subtitle.subtitle) === null || _this$player$subtitle === void 0 ? void 0 : _this$player$subtitle.text);
      if (subtitleText && subtitleText.length <= 2000) {
        return {
          sceneId: firstScene.id,
          screenId: firstScreen.screenId,
          subtitleText: subtitleText
        };
      }
      return null;
    }
  }, {
    key: "preloadScreen",
    value: function () {
      var _preloadScreen = _asyncToGenerator(/*#__PURE__*/_regenerator().m(function _callee12(sceneId, screenId, subtitleText) {
        var retries,
          screenKey,
          _document$querySelect2,
          requestBody,
          response,
          errorText,
          result,
          _result$data$subtitle,
          _result$data2,
          audioUrl,
          subtitle,
          duration,
          scene,
          screen,
          existingSubtitle,
          _result$error,
          _args13 = arguments,
          _t6;
        return _regenerator().w(function (_context13) {
          while (1) switch (_context13.p = _context13.n) {
            case 0:
              retries = _args13.length > 3 && _args13[3] !== undefined ? _args13[3] : 3;
              screenKey = "".concat(sceneId, "-").concat(screenId);
              _context13.p = 1;
              requestBody = {
                sceneId: sceneId,
                screenId: screenId,
                subtitleText: subtitleText,
                voiceId: 'Hades'
              };
              console.log('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
              console.log("\uD83D\uDCE4 [VSL Player] REQUEST: /api/vsl/screen-audio (".concat(screenKey, ")"));
              console.log('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
              console.log('Request Body:', JSON.stringify(requestBody, null, 2));
              console.log('Subtitle Text Length:', (subtitleText === null || subtitleText === void 0 ? void 0 : subtitleText.length) || 0);
              console.log('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
              _context13.n = 2;
              return fetch('/api/vsl/screen-audio', {
                method: 'POST',
                headers: {
                  'Content-Type': 'application/json',
                  'X-CSRF-TOKEN': ((_document$querySelect2 = document.querySelector('meta[name="csrf-token"]')) === null || _document$querySelect2 === void 0 ? void 0 : _document$querySelect2.content) || ''
                },
                body: JSON.stringify(requestBody)
              });
            case 2:
              response = _context13.v;
              console.log("\uD83D\uDCE5 [VSL Player] RESPONSE: /api/vsl/screen-audio (".concat(screenKey, ")"));
              console.log('Status:', response.status, response.statusText);
              if (response.ok) {
                _context13.n = 4;
                break;
              }
              _context13.n = 3;
              return response.text();
            case 3:
              errorText = _context13.v;
              console.error("\u274C [VSL Player] Error Response (".concat(screenKey, "):"), errorText);
              throw new Error("HTTP ".concat(response.status, ": ").concat(response.statusText));
            case 4:
              _context13.n = 5;
              return response.json();
            case 5:
              result = _context13.v;
              console.log('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
              console.log("\uD83D\uDCE5 [VSL Player] RESPONSE DATA: /api/vsl/screen-audio (".concat(screenKey, ")"));
              console.log('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
              //console.log('Full Response:', JSON.stringify(result, null, 2));
              if (result.data) {
                console.log('Data Summary:');
                console.log('  - Scene ID:', result.data.sceneId);
                console.log('  - Screen ID:', result.data.screenId);
                console.log('  - Duration:', result.data.duration, 'seconds');
                console.log('  - Subtitle:', ((_result$data$subtitle = result.data.subtitle) === null || _result$data$subtitle === void 0 || (_result$data$subtitle = _result$data$subtitle.text) === null || _result$data$subtitle === void 0 ? void 0 : _result$data$subtitle.substring(0, 100)) + '...');
              }
              console.log('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
              if (!(result.success && result.data)) {
                _context13.n = 7;
                break;
              }
              _result$data2 = result.data, audioUrl = _result$data2.audioUrl, subtitle = _result$data2.subtitle, duration = _result$data2.duration; // Update screen data in scenes
              scene = this.player.scenes.find(function (s) {
                return s.id === sceneId;
              });
              if (!scene) {
                _context13.n = 6;
                break;
              }
              screen = scene.screens.find(function (sc) {
                return sc.screenId === screenId;
              });
              if (!screen) {
                _context13.n = 6;
                break;
              }
              existingSubtitle = screen.subtitle || {};
              screen.audioUrl = audioUrl;
              screen.subtitle = _objectSpread(_objectSpread({}, existingSubtitle), {}, {
                id: existingSubtitle.id || subtitle.id || "subtitle-".concat(screenId),
                text: existingSubtitle.text || subtitle.text,
                startTime: subtitle.startTime || 0,
                endTime: subtitle.endTime || duration,
                position: existingSubtitle.position || subtitle.position || 'bottom',
                words: subtitle.words || [],
                layout: existingSubtitle.layout,
                // Preserve layout
                style: existingSubtitle.style // Preserve style
              });
              screen.duration = duration;
              screen.isLoaded = true;

              // Preload images/videos for this screen
              _context13.n = 6;
              return this.preloadScreenImages(sceneId, screenId);
            case 6:
              this.loadedScreens.add(screenKey);
              return _context13.a(2, true);
            case 7:
              throw new Error(((_result$error = result.error) === null || _result$error === void 0 ? void 0 : _result$error.message) || 'Unknown error');
            case 8:
              _context13.n = 12;
              break;
            case 9:
              _context13.p = 9;
              _t6 = _context13.v;
              console.error("[ScreenPreloader] Error loading screen ".concat(screenKey, " (").concat(retries, " retries left):"), _t6);
              if (!(retries > 0)) {
                _context13.n = 11;
                break;
              }
              _context13.n = 10;
              return new Promise(function (resolve) {
                return setTimeout(resolve, 1000);
              });
            case 10:
              return _context13.a(2, this.preloadScreen(sceneId, screenId, subtitleText, retries - 1));
            case 11:
              return _context13.a(2, false);
            case 12:
              return _context13.a(2);
          }
        }, _callee12, this, [[1, 9]]);
      }));
      function preloadScreen(_x, _x2, _x3) {
        return _preloadScreen.apply(this, arguments);
      }
      return preloadScreen;
    }()
  }, {
    key: "updateScreenData",
    value: function updateScreenData(sceneId, screenId, data) {
      var scene = this.player.scenes.find(function (s) {
        return s.id === sceneId;
      });
      if (scene) {
        var screen = scene.screens.find(function (sc) {
          return sc.screenId === screenId;
        });
        if (screen) {
          Object.assign(screen, data);
        }
      }
    }

    // Preload a single image
  }, {
    key: "preloadImage",
    value: function preloadImage(url) {
      var _this17 = this;
      if (!url || this.preloadedImages.has(url)) {
        return Promise.resolve();
      }
      return new Promise(function (resolve) {
        var img = new Image();
        img.onload = function () {
          _this17.preloadedImages.add(url);
          console.log('[ScreenPreloader] Image preloaded:', url);
          resolve();
        };
        img.onerror = function (error) {
          console.warn('[ScreenPreloader] Image preload failed:', url, error);
          _this17.preloadedImages.add(url); // Mark as attempted
          resolve(); // Resolve anyway to not block
        };
        img.src = url;
      });
    }

    // Preload a single video
  }, {
    key: "preloadVideo",
    value: function preloadVideo(url) {
      var _this18 = this;
      if (!url) {
        return Promise.resolve();
      }

      // Check if already preloaded
      if (this.preloadedVideos.has(url)) {
        var video = this.preloadedVideos.get(url);
        if (video.readyState >= 3) {
          // HAVE_FUTURE_DATA or HAVE_ENOUGH_DATA
          return Promise.resolve();
        }
      }
      return new Promise(function (resolve) {
        var video = document.createElement('video');
        video.preload = 'auto';
        video.muted = true; // Muted for preloading (autoplay restrictions)
        video.playsInline = true;
        video.style.display = 'none';
        video.style.position = 'absolute';
        video.style.width = '1px';
        video.style.height = '1px';
        video.style.opacity = '0';
        video.style.pointerEvents = 'none';
        document.body.appendChild(video);

        // Track loading progress
        var hasResolved = false;
        var onCanPlay = function onCanPlay() {
          if (!hasResolved) {
            hasResolved = true;
            _this18.preloadedVideos.set(url, video);
            console.log('[ScreenPreloader] Video preloaded (canplay):', url);
            cleanup();
            resolve();
          }
        };
        var onLoadedData = function onLoadedData() {
          // Video metadata and first frame loaded
          if (!hasResolved) {
            hasResolved = true;
            _this18.preloadedVideos.set(url, video);
            console.log('[ScreenPreloader] Video preloaded (loadeddata):', url);
            cleanup();
            resolve();
          }
        };
        var onError = function onError(error) {
          console.warn('[ScreenPreloader] Video preload failed:', url, error);
          cleanup();
          resolve(); // Resolve anyway to not block
        };
        var cleanup = function cleanup() {
          video.removeEventListener('canplay', onCanPlay);
          video.removeEventListener('loadeddata', onLoadedData);
          video.removeEventListener('error', onError);
        };
        video.addEventListener('canplay', onCanPlay);
        video.addEventListener('loadeddata', onLoadedData);
        video.addEventListener('error', onError);

        // Start loading
        video.src = url;
        video.load(); // Force load

        // Timeout fallback (resolve after 5 seconds even if not fully loaded)
        setTimeout(function () {
          if (!hasResolved) {
            hasResolved = true;
            _this18.preloadedVideos.set(url, video);
            console.log('[ScreenPreloader] Video preload timeout (partial):', url);
            cleanup();
            resolve();
          }
        }, 5000);
      });
    }

    // Preload all media (images/videos) from a screen's layout
  }, {
    key: "preloadScreenImages",
    value: function () {
      var _preloadScreenImages = _asyncToGenerator(/*#__PURE__*/_regenerator().m(function _callee13(sceneId, screenId) {
        var _scene$screens3,
          _this19 = this,
          _this$player$astrolog3;
        var scene, screen, preloadPromises, _screen$mediaInfo, format, url, _screen$subtitle5;
        return _regenerator().w(function (_context14) {
          while (1) switch (_context14.n) {
            case 0:
              scene = this.player.scenes.find(function (s) {
                return s.id === sceneId;
              });
              if (scene) {
                _context14.n = 1;
                break;
              }
              return _context14.a(2);
            case 1:
              screen = (_scene$screens3 = scene.screens) === null || _scene$screens3 === void 0 ? void 0 : _scene$screens3.find(function (sc) {
                return sc.screenId === screenId;
              });
              if (screen) {
                _context14.n = 2;
                break;
              }
              return _context14.a(2);
            case 2:
              preloadPromises = []; // Use mediaInfo if available (from server)
              if (screen.mediaInfo) {
                _screen$mediaInfo = screen.mediaInfo, format = _screen$mediaInfo.format, url = _screen$mediaInfo.url;
                if (format === 'image' && url) {
                  preloadPromises.push(this.preloadImage(url));
                } else if (format === 'video' && url) {
                  preloadPromises.push(this.preloadVideo(url));
                } else if (format === 'subtitle') {
                  // No preloading needed for text subtitles
                }
              } else {
                // Fallback: parse layout sections (backward compatibility)
                if ((_screen$subtitle5 = screen.subtitle) !== null && _screen$subtitle5 !== void 0 && (_screen$subtitle5 = _screen$subtitle5.layout) !== null && _screen$subtitle5 !== void 0 && _screen$subtitle5.sections) {
                  screen.subtitle.layout.sections.forEach(function (section) {
                    if (section.sectionType === 'image' && section.imageUrl) {
                      preloadPromises.push(_this19.preloadImage(section.imageUrl));
                    } else if (section.sectionType === 'video' && section.videoUrl) {
                      preloadPromises.push(_this19.preloadVideo(section.videoUrl));
                    }
                  });
                }
              }

              // Also preload chart image if used
              if ((_this$player$astrolog3 = this.player.astrologyData) !== null && _this$player$astrolog3 !== void 0 && _this$player$astrolog3.chartImageUrl) {
                preloadPromises.push(this.preloadImage(this.player.astrologyData.chartImageUrl));
              }
              _context14.n = 3;
              return Promise.all(preloadPromises);
            case 3:
              return _context14.a(2);
          }
        }, _callee13, this);
      }));
      function preloadScreenImages(_x4, _x5) {
        return _preloadScreenImages.apply(this, arguments);
      }
      return preloadScreenImages;
    }()
  }]);
}(); // Background Music
var BackgroundMusic = /*#__PURE__*/function () {
  function BackgroundMusic(player) {
    _classCallCheck(this, BackgroundMusic);
    this.player = player;
    this.audioElement = null;
    this.volume = 0.3;
    this.loop = true;
    this.hasStarted = false;
    this.isReady = false;
    this.autoplayBlocked = false;
    this.init();
  }
  return _createClass(BackgroundMusic, [{
    key: "init",
    value: function init() {
      var _this20 = this;
      this.audioElement = document.createElement('audio');
      this.audioElement.src = '/audio/background-music.mp3';
      this.audioElement.preload = 'auto';
      this.audioElement.loop = this.loop;
      this.audioElement.volume = this.volume;
      this.audioElement.className = 'hidden';
      document.body.appendChild(this.audioElement);

      // Add error event listener
      this.audioElement.addEventListener('error', function (e) {
        var _this20$audioElement$, _this20$audioElement$2;
        console.error('[BackgroundMusic] Audio error:', {
          error: e,
          errorCode: (_this20$audioElement$ = _this20.audioElement.error) === null || _this20$audioElement$ === void 0 ? void 0 : _this20$audioElement$.code,
          errorMessage: (_this20$audioElement$2 = _this20.audioElement.error) === null || _this20$audioElement$2 === void 0 ? void 0 : _this20$audioElement$2.message,
          networkState: _this20.audioElement.networkState,
          readyState: _this20.audioElement.readyState,
          src: _this20.audioElement.src
        });

        // Check for common error codes
        if (_this20.audioElement.error) {
          switch (_this20.audioElement.error.code) {
            case 1:
              // MEDIA_ERR_ABORTED
              console.error('[BackgroundMusic] Media loading aborted');
              break;
            case 2:
              // MEDIA_ERR_NETWORK
              console.error('[BackgroundMusic] Network error loading audio');
              break;
            case 3:
              // MEDIA_ERR_DECODE
              console.error('[BackgroundMusic] Audio decode error - file may be corrupted');
              break;
            case 4:
              // MEDIA_ERR_SRC_NOT_SUPPORTED
              console.error('[BackgroundMusic] Audio format not supported');
              break;
          }
        }
      });

      // Add load event listeners
      this.audioElement.addEventListener('loadstart', function () {
        console.log('[BackgroundMusic] Loading started');
      });
      this.audioElement.addEventListener('loadeddata', function () {
        console.log('[BackgroundMusic] Audio data loaded');
      });
      this.audioElement.addEventListener('canplay', function () {
        console.log('[BackgroundMusic] Audio can play');
        _this20.isReady = true;
        // Try to play automatically when ready
        if (!_this20.hasStarted) {
          _this20.play();
        }
      });
      this.audioElement.addEventListener('canplaythrough', function () {
        console.log('[BackgroundMusic] Audio can play through');
      });

      // Try to play if already ready (audio loaded before canplay event)
      if (this.audioElement.readyState >= 2 && !this.hasStarted) {
        this.play();
      }

      // Listen for user interaction to unblock autoplay if blocked
      var startOnInteraction = function startOnInteraction() {
        if (!_this20.hasStarted && _this20.isReady && _this20.autoplayBlocked) {
          console.log('[BackgroundMusic] User interaction detected, attempting to play');
          _this20.play();
        }
      };

      // Add multiple interaction listeners to catch any user interaction
      document.addEventListener('click', startOnInteraction, {
        once: true,
        passive: true
      });
      document.addEventListener('touchstart', startOnInteraction, {
        once: true,
        passive: true
      });
      document.addEventListener('keydown', startOnInteraction, {
        once: true
      });
      document.addEventListener('mousedown', startOnInteraction, {
        once: true,
        passive: true
      });
    }
  }, {
    key: "play",
    value: function play() {
      var _this21 = this;
      if (!this.audioElement) {
        console.error('[BackgroundMusic] Audio element not initialized');
        return;
      }
      if (this.hasStarted) {
        console.log('[BackgroundMusic] Already playing');
        return;
      }
      console.log('[BackgroundMusic] Attempting to play...', {
        readyState: this.audioElement.readyState,
        networkState: this.audioElement.networkState,
        paused: this.audioElement.paused,
        src: this.audioElement.src
      });
      var playPromise = this.audioElement.play();
      if (playPromise !== undefined) {
        playPromise.then(function () {
          console.log('[BackgroundMusic] ✅ Playing successfully');
          _this21.hasStarted = true;
          _this21.autoplayBlocked = false;
        })["catch"](function (error) {
          console.warn('[BackgroundMusic] ❌ Play failed:', error);

          // Try muted playback as fallback (many browsers allow muted autoplay)
          if (error.name === 'NotAllowedError') {
            console.log('[BackgroundMusic] Trying muted playback as fallback...');
            var originalVolume = _this21.audioElement.volume;
            _this21.audioElement.muted = true;
            _this21.audioElement.volume = 0;
            var mutedPlayPromise = _this21.audioElement.play();
            if (mutedPlayPromise !== undefined) {
              mutedPlayPromise.then(function () {
                console.log('[BackgroundMusic] ✅ Playing muted (will unmute after user interaction)');
                _this21.hasStarted = true;
                _this21.autoplayBlocked = true; // Still marked as blocked so we can unmute later

                // Unmute on user interaction
                var unmuteOnInteraction = function unmuteOnInteraction() {
                  _this21.audioElement.muted = false;
                  _this21.audioElement.volume = originalVolume;
                  console.log('[BackgroundMusic] Unmuted after user interaction');
                };
                document.addEventListener('click', unmuteOnInteraction, {
                  once: true,
                  passive: true
                });
                document.addEventListener('touchstart', unmuteOnInteraction, {
                  once: true,
                  passive: true
                });
              })["catch"](function (mutedError) {
                console.warn('[BackgroundMusic] Even muted playback failed:', mutedError);
                _this21.autoplayBlocked = true;
                _this21.audioElement.muted = false;
                _this21.audioElement.volume = originalVolume;
                console.warn('[BackgroundMusic] Music will start after user interaction.');
              });
            }
          } else if (error.name === 'NotSupportedError') {
            console.error('[BackgroundMusic] Audio format not supported by browser');
          } else {
            console.error('[BackgroundMusic] Unknown play error:', error);
            _this21.autoplayBlocked = true;
          }
        });
      } else {
        // Fallback for older browsers
        console.log('[BackgroundMusic] Play promise not supported, using direct play');
        try {
          this.audioElement.play();
          this.hasStarted = true;
        } catch (e) {
          console.error('[BackgroundMusic] Direct play failed:', e);
          this.autoplayBlocked = true;
        }
      }
    }
  }, {
    key: "pause",
    value: function pause() {
      if (this.audioElement) {
        this.audioElement.pause();
        console.log('[BackgroundMusic] Paused');
      }
    }
  }, {
    key: "setVolume",
    value: function setVolume(volume) {
      this.volume = volume;
      if (this.audioElement) {
        this.audioElement.volume = volume;
        console.log('[BackgroundMusic] Volume set to:', volume);
      }
    }

    // Manual start method (call after user interaction)
  }, {
    key: "start",
    value: function start() {
      var _this22 = this;
      if (this.hasStarted) {
        console.log('[BackgroundMusic] Already started');
        return;
      }
      if (this.isReady) {
        // Audio is ready, play immediately
        this.play();
      } else {
        // Audio still loading, wait for it to be ready
        console.log('[BackgroundMusic] Audio not ready yet, waiting...');
        var _onReady = function onReady() {
          if (!_this22.hasStarted) {
            _this22.play();
          }
          _this22.audioElement.removeEventListener('canplay', _onReady);
        };
        this.audioElement.addEventListener('canplay', _onReady);
      }
    }
  }]);
}(); // Initialize VSL Player when DOM is ready
// Note: Session processing removed - userData should be in localStorage from quiz form
document.addEventListener('DOMContentLoaded', function () {
  var container = document.querySelector('.vsl-player-container');
  if (container) {
    // Get userData from localStorage (set by quiz form)
    var storedUserData = localStorage.getItem('vsl_userData');
    var userData = null;
    if (storedUserData) {
      try {
        userData = JSON.parse(storedUserData);
      } catch (e) {
        console.error('[VSLPlayer] Failed to parse stored userData:', e);
      }
    }
    if (userData) {
      window.vslPlayer = new VSLPlayer(userData);
    } else {
      console.error('[VSLPlayer] No userData found. Please submit the quiz form first.');
    }
  }
});
/******/ })()
;