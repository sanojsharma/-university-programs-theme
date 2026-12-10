/******/ (() => { // webpackBootstrap
/******/ 	var __webpack_modules__ = ({

/***/ "./src/frontend/home-slider.js"
/*!*************************************!*\
  !*** ./src/frontend/home-slider.js ***!
  \*************************************/
() {

/**
 * Home hero slider: plain JS on top of a CSS scroll-snap track.
 *
 * Without JS the slides still swipe/scroll. With JS we show labelled
 * prev/next buttons and dots, keep the active dot in sync with the scroll
 * position and disable the arrows at either end. No autoplay.
 */

const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
function initSlider(slider) {
  const track = slider.querySelector('[data-slider-track]');
  const slides = [...slider.querySelectorAll('[data-slide]')];
  const prev = slider.querySelector('[data-slider-prev]');
  const next = slider.querySelector('[data-slider-next]');
  const dotsWrap = slider.querySelector('[data-slider-dots]');
  const dots = dotsWrap ? [...dotsWrap.querySelectorAll('[data-slider-dot]')] : [];
  if (!track || slides.length < 2 || !prev || !next) {
    return;
  }
  let current = 0;
  const goTo = index => {
    const target = Math.max(0, Math.min(index, slides.length - 1));
    track.scrollTo({
      left: slides[target].offsetLeft,
      behavior: reduceMotion.matches ? 'auto' : 'smooth'
    });
  };
  const update = () => {
    current = Math.round(track.scrollLeft / track.clientWidth);
    prev.disabled = current === 0;
    next.disabled = current === slides.length - 1;
    slides.forEach((slide, i) => {
      // Off-screen slides are hidden from screen readers and tab order.
      slide.inert = i !== current;
    });
    dots.forEach((dot, i) => {
      if (i === current) {
        dot.setAttribute('aria-current', 'true');
      } else {
        dot.removeAttribute('aria-current');
      }
    });
  };
  prev.addEventListener('click', () => goTo(current - 1));
  next.addEventListener('click', () => goTo(current + 1));
  dots.forEach((dot, i) => dot.addEventListener('click', () => goTo(i)));
  let frame = 0;
  track.addEventListener('scroll', () => {
    window.cancelAnimationFrame(frame);
    frame = window.requestAnimationFrame(update);
  }, {
    passive: true
  });

  // Keep the same slide in view after a resize.
  window.addEventListener('resize', () => {
    track.scrollLeft = slides[current].offsetLeft;
  });
  prev.hidden = false;
  next.hidden = false;
  if (dotsWrap) {
    dotsWrap.hidden = false;
  }
  slider.classList.add('is-enhanced');
  update();
}
document.querySelectorAll('[data-hero-slider]').forEach(initSlider);

/***/ },

/***/ "./src/frontend/index.js"
/*!*******************************!*\
  !*** ./src/frontend/index.js ***!
  \*******************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _style_scss__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./style.scss */ "./src/frontend/style.scss");
/* harmony import */ var _lead_form__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./lead-form */ "./src/frontend/lead-form.js");
/* harmony import */ var _home_slider__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ./home-slider */ "./src/frontend/home-slider.js");
/* harmony import */ var _tracking__WEBPACK_IMPORTED_MODULE_3__ = __webpack_require__(/*! ./tracking */ "./src/frontend/tracking.js");
/**
 * Frontend entry: plain JavaScript, no jQuery.
 */





/***/ },

/***/ "./src/frontend/lead-form.js"
/*!***********************************!*\
  !*** ./src/frontend/lead-form.js ***!
  \***********************************/
() {

/**
 * Lead form popup: open/close, frontend validation and thank-you message.
 *
 * No data is sent anywhere: after a valid submit the form is replaced by the
 * thank-you message. Vanilla JS, no jQuery.
 */

// Indian mobile: optional +91 / 91 / 0, then 10 digits starting 6-9.
const PHONE_PATTERN = /^(?:\+?91|0)?[6-9]\d{9}$/;
const EMAIL_PATTERN = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
const NAME_PATTERN = /^[\p{L}][\p{L}\s'.-]{1,49}$/u;
const MESSAGES = {
  enquiring_as: 'Please tell us who you are enquiring as.',
  level: 'Please choose a level of interest.',
  programme: 'Please choose a programme.',
  first_name: 'Please enter your first name (letters only).',
  last_name: 'Please enter your last name (letters only).',
  country: 'Please choose your country.',
  city: 'Please choose your city.',
  phone: 'Please enter a valid 10-digit Indian mobile number, e.g. 98765 43210.',
  email: 'Please enter a valid email address, e.g. name@example.com.'
};

/**
 * Is this field's value valid?
 *
 * @param {HTMLInputElement|HTMLSelectElement} field Form field.
 * @return {boolean} Valid or not.
 */
function isValid(field) {
  const value = field.value.trim();
  if (value === '') {
    return false;
  }
  switch (field.name) {
    case 'first_name':
    case 'last_name':
      return NAME_PATTERN.test(value);
    case 'phone':
      return PHONE_PATTERN.test(value.replace(/[\s-]/g, ''));
    case 'email':
      return EMAIL_PATTERN.test(value);
    default:
      return true;
  }
}

/**
 * Show or clear the error message under a field.
 *
 * @param {HTMLElement} field Form field.
 * @param {boolean}     valid Whether it is valid.
 */
function showFieldState(field, valid) {
  const error = document.getElementById(field.getAttribute('aria-describedby'));
  field.setAttribute('aria-invalid', valid ? 'false' : 'true');
  field.closest('.lead-form__field')?.classList.toggle('has-error', !valid);
  if (error) {
    error.textContent = valid ? '' : MESSAGES[field.name] || '';
    error.hidden = valid;
  }
}

/**
 * Validate one field and show the result.
 *
 * @param {HTMLElement} field Form field.
 * @return {boolean} Valid or not.
 */
function validateField(field) {
  const valid = isValid(field);
  showFieldState(field, valid);
  return valid;
}

/**
 * Only show programmes that match the chosen level.
 *
 * @param {HTMLSelectElement} levelSelect     Level dropdown.
 * @param {HTMLSelectElement} programmeSelect Programme dropdown.
 */
function filterProgrammes(levelSelect, programmeSelect) {
  const level = levelSelect.value;
  Array.from(programmeSelect.options).forEach(option => {
    if (!option.value) {
      return;
    }
    const matches = !level || option.dataset.level === level;
    option.hidden = !matches;
    option.disabled = !matches;
  });
  const selected = programmeSelect.selectedOptions[0];
  if (selected && selected.disabled) {
    programmeSelect.value = '';
  }
}
function init() {
  const dialog = document.getElementById('lead-form-modal');
  if (!dialog || typeof dialog.showModal !== 'function') {
    return;
  }
  const form = dialog.querySelector('[data-lead-form]');
  const formView = dialog.querySelector('[data-lead-form-view]');
  const thanks = dialog.querySelector('[data-lead-thanks]');
  const thanksTitle = dialog.querySelector('[data-lead-thanks-title]');
  const levelSelect = form.querySelector('[data-lead-level]');
  const programmeSelect = form.querySelector('[data-lead-programme]');
  const fields = Array.from(form.querySelectorAll('[required]'));
  let lastTrigger = null;
  const resetForm = () => {
    form.reset();
    fields.forEach(field => {
      field.removeAttribute('aria-invalid');
      field.closest('.lead-form__field')?.classList.remove('has-error');
      const error = document.getElementById(field.getAttribute('aria-describedby'));
      if (error) {
        error.hidden = true;
        error.textContent = '';
      }
    });
    filterProgrammes(levelSelect, programmeSelect);
    formView.hidden = false;
    thanks.hidden = true;
  };
  const openModal = trigger => {
    lastTrigger = trigger;
    resetForm();

    // Coming from a program page: preselect that programme and its level.
    const programId = trigger.dataset.programId;
    const option = programId ? programmeSelect.querySelector(`option[value="${programId}"]`) : null;
    if (option) {
      levelSelect.value = option.dataset.level || '';
      filterProgrammes(levelSelect, programmeSelect);
      programmeSelect.value = programId;
    }
    dialog.showModal();
  };

  // Any button with aria-controls="lead-form-modal" opens the popup.
  document.addEventListener('click', event => {
    const trigger = event.target.closest('[aria-controls="lead-form-modal"]');
    if (trigger) {
      event.preventDefault();
      openModal(trigger);
    }
  });

  // Close buttons, and clicks on the dark backdrop.
  dialog.addEventListener('click', event => {
    if (event.target.closest('[data-lead-close]') || event.target === dialog) {
      dialog.close();
    }
  });

  // Return focus to the button that opened the popup.
  dialog.addEventListener('close', () => {
    lastTrigger?.focus();
  });
  levelSelect.addEventListener('change', () => filterProgrammes(levelSelect, programmeSelect));

  // Validate a field when the user leaves it, and re-check while fixing an error.
  fields.forEach(field => {
    field.addEventListener('blur', () => validateField(field));
    field.addEventListener('input', () => {
      if (field.getAttribute('aria-invalid') === 'true') {
        validateField(field);
      }
    });
  });
  form.addEventListener('submit', event => {
    event.preventDefault();
    const invalid = fields.filter(field => !validateField(field));
    if (invalid.length) {
      invalid[0].focus();
      return;
    }

    // Valid: no backend, just show the thank-you message.
    formView.hidden = true;
    thanks.hidden = false;
    thanksTitle.focus();
  });
}
if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', init);
} else {
  init();
}

/***/ },

/***/ "./src/frontend/tracking.js"
/*!**********************************!*\
  !*** ./src/frontend/tracking.js ***!
  \**********************************/
() {

/**
 * Click tracking.
 *
 * One delegated listener on the document catches clicks on any element with
 * a data-track attribute (including cards added later by the filter), and
 * sends its JSON payload to the REST endpoint without delaying navigation.
 */

const endpoint = window.universityThemeTracking?.endpoint;

/**
 * Send a payload. sendBeacon survives page navigation; fetch with keepalive
 * is the fallback. Errors are swallowed so tracking can never break the page.
 *
 * @param {Object} payload Click event payload.
 */
function send(payload) {
  const body = JSON.stringify(payload);
  try {
    const blob = new window.Blob([body], {
      type: 'application/json'
    });
    if (navigator.sendBeacon && navigator.sendBeacon(endpoint, blob)) {
      return;
    }
    window.fetch(endpoint, {
      method: 'POST',
      body,
      headers: {
        'Content-Type': 'application/json'
      },
      keepalive: true,
      credentials: 'same-origin'
    }).catch(() => {});
  } catch {
    // Never let tracking throw.
  }
}

/**
 * Read and parse the closest data-track attribute.
 *
 * @param {MouseEvent} event Click event.
 */
function handleClick(event) {
  const element = event.target.closest?.('[data-track]');
  if (!element) {
    return;
  }
  let payload;
  try {
    payload = JSON.parse(element.dataset.track);
  } catch {
    return; // Invalid JSON: ignore silently.
  }
  if (payload && typeof payload === 'object') {
    send(payload);
  }
}
if (endpoint) {
  // Capture phase: runs before other handlers, never calls preventDefault().
  document.addEventListener('click', handleClick, {
    capture: true
  });
}

/***/ },

/***/ "./src/frontend/style.scss"
/*!*********************************!*\
  !*** ./src/frontend/style.scss ***!
  \*********************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
// extracted by mini-css-extract-plugin


/***/ }

/******/ 	});
/************************************************************************/
/******/ 	// The module cache
/******/ 	const __webpack_module_cache__ = {};
/******/ 	
/******/ 	// The require function
/******/ 	function __webpack_require__(moduleId) {
/******/ 		// Check if module is in cache
/******/ 		const cachedModule = __webpack_module_cache__[moduleId];
/******/ 		if (cachedModule !== undefined) {
/******/ 			return cachedModule.exports;
/******/ 		}
/******/ 		// Create a new module (and put it into the cache)
/******/ 		const module = __webpack_module_cache__[moduleId] = {
/******/ 			// no module.id needed
/******/ 			// no module.loaded needed
/******/ 			exports: {}
/******/ 		};
/******/ 	
/******/ 		// Execute the module function
/******/ 		if (!(moduleId in __webpack_modules__)) {
/******/ 			delete __webpack_module_cache__[moduleId];
/******/ 			const e = new Error("Cannot find module '" + moduleId + "'");
/******/ 			e.code = 'MODULE_NOT_FOUND';
/******/ 			throw e;
/******/ 		}
/******/ 		__webpack_modules__[moduleId](module, module.exports, __webpack_require__);
/******/ 	
/******/ 		// Return the exports of the module
/******/ 		return module.exports;
/******/ 	}
/******/ 	
/******/ 	// expose the modules object (__webpack_modules__)
/******/ 	__webpack_require__.m = __webpack_modules__;
/******/ 	
/************************************************************************/
/******/ 	/* webpack/runtime/chunk loaded */
/******/ 	(() => {
/******/ 		const deferred = [];
/******/ 		__webpack_require__.O = (result, chunkIds, fn) => {
/******/ 			if(chunkIds) {
/******/ 				deferred.push([chunkIds, fn]);
/******/ 				return;
/******/ 			}
/******/ 			for (var i = 0; i < deferred.length; i++) {
/******/ 				let [chunkIds, fn] = deferred[i];
/******/ 				let fulfilled = true;
/******/ 				for (var j = 0; j < chunkIds.length; j++) {
/******/ 					if (__webpack_require__.O.j(chunkIds[j])) {
/******/ 						chunkIds.splice(j--, 1);
/******/ 					} else {
/******/ 						fulfilled = false;
/******/ 					}
/******/ 				}
/******/ 				if(fulfilled) {
/******/ 					deferred.splice(i--, 1)
/******/ 					const r = fn();
/******/ 					if (r !== undefined) result = r;
/******/ 				}
/******/ 			}
/******/ 			return result;
/******/ 		};
/******/ 	})();
/******/ 	
/******/ 	/* webpack/runtime/hasOwnProperty shorthand */
/******/ 	__webpack_require__.o = (obj, prop) => (Object.hasOwn(obj, prop));
/******/ 	
/******/ 	/* webpack/runtime/make namespace object */
/******/ 	// define __esModule on exports
/******/ 	__webpack_require__.r = (exports) => {
/******/ 		Object.defineProperties(exports, { [Symbol.toStringTag]: { value: 'Module' }, __esModule: { value: true } });
/******/ 	};
/******/ 	
/******/ 	/* webpack/runtime/jsonp chunk loading */
/******/ 	(() => {
/******/ 		// no baseURI
/******/ 		
/******/ 		// object to store loaded and loading chunks
/******/ 		// undefined = chunk not loaded, null = chunk preloaded/prefetched
/******/ 		// [resolve, reject, Promise] = chunk loading, 0 = chunk loaded
/******/ 		const installedChunks = {
/******/ 			"frontend/index": 0,
/******/ 			"frontend/style-index": 0
/******/ 		};
/******/ 		
/******/ 		// no chunk on demand loading
/******/ 		
/******/ 		// no prefetching
/******/ 		
/******/ 		// no preloaded
/******/ 		
/******/ 		// no HMR
/******/ 		
/******/ 		// no HMR manifest
/******/ 		
/******/ 		__webpack_require__.O.j = (chunkId) => (installedChunks[chunkId] === 0);
/******/ 		
/******/ 		// install a JSONP callback for chunk loading
/******/ 		const webpackJsonpCallback = (parentChunkLoadingFunction, data) => {
/******/ 			let [chunkIds, moreModules, runtime] = data;
/******/ 			// add "moreModules" to the modules object,
/******/ 			// then flag all "chunkIds" as loaded and fire callback
/******/ 			var moduleId, chunkId, i = 0;
/******/ 			if(chunkIds.some((id) => (installedChunks[id] !== 0))) {
/******/ 				for(moduleId in moreModules) {
/******/ 					if(__webpack_require__.o(moreModules, moduleId)) {
/******/ 						__webpack_require__.m[moduleId] = moreModules[moduleId];
/******/ 					}
/******/ 				}
/******/ 				if(runtime) var result = runtime(__webpack_require__);
/******/ 			}
/******/ 			if(parentChunkLoadingFunction) parentChunkLoadingFunction(data);
/******/ 			for(;i < chunkIds.length; i++) {
/******/ 				chunkId = chunkIds[i];
/******/ 				if(__webpack_require__.o(installedChunks, chunkId) && installedChunks[chunkId]) {
/******/ 					installedChunks[chunkId][0]();
/******/ 				}
/******/ 				installedChunks[chunkId] = 0;
/******/ 			}
/******/ 			return __webpack_require__.O(result);
/******/ 		}
/******/ 		
/******/ 		const chunkLoadingGlobal = Array.isArray(globalThis["webpackChunkuniversity_theme"]) ? globalThis["webpackChunkuniversity_theme"] : (globalThis["webpackChunkuniversity_theme"] = []);
/******/ 		chunkLoadingGlobal.forEach(webpackJsonpCallback.bind(null, 0));
/******/ 		chunkLoadingGlobal.push = webpackJsonpCallback.bind(null, chunkLoadingGlobal.push.bind(chunkLoadingGlobal));
/******/ 	})();
/******/ 	
/************************************************************************/
/******/ 	
/******/ 	// startup
/******/ 	// Load entry module and return exports
/******/ 	// This entry module depends on other loaded chunks and execution need to be delayed
/******/ 	let __webpack_exports__ = __webpack_require__.O(undefined, ["frontend/style-index"], () => (__webpack_require__("./src/frontend/index.js")))
/******/ 	__webpack_exports__ = __webpack_require__.O(__webpack_exports__);
/******/ 	
/******/ })()
;
//# sourceMappingURL=index.js.map