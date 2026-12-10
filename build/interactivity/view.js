import * as __WEBPACK_EXTERNAL_MODULE__wordpress_interactivity_8e89b257__ from "@wordpress/interactivity";
/******/ var __webpack_modules__ = ({

/***/ "@wordpress/interactivity"
/*!*******************************************!*\
  !*** external "@wordpress/interactivity" ***!
  \*******************************************/
(module) {

module.exports = __WEBPACK_EXTERNAL_MODULE__wordpress_interactivity_8e89b257__;

/***/ }

/******/ });
/************************************************************************/
/******/ // The module cache
/******/ const __webpack_module_cache__ = {};
/******/ 
/******/ // The require function
/******/ function __webpack_require__(moduleId) {
/******/ 	// Check if module is in cache
/******/ 	const cachedModule = __webpack_module_cache__[moduleId];
/******/ 	if (cachedModule !== undefined) {
/******/ 		return cachedModule.exports;
/******/ 	}
/******/ 	// Create a new module (and put it into the cache)
/******/ 	const module = __webpack_module_cache__[moduleId] = {
/******/ 		// no module.id needed
/******/ 		// no module.loaded needed
/******/ 		exports: {}
/******/ 	};
/******/ 
/******/ 	// Execute the module function
/******/ 	if (!(moduleId in __webpack_modules__)) {
/******/ 		delete __webpack_module_cache__[moduleId];
/******/ 		const e = new Error("Cannot find module '" + moduleId + "'");
/******/ 		e.code = 'MODULE_NOT_FOUND';
/******/ 		throw e;
/******/ 	}
/******/ 	__webpack_modules__[moduleId](module, module.exports, __webpack_require__);
/******/ 
/******/ 	// Return the exports of the module
/******/ 	return module.exports;
/******/ }
/******/ 
/************************************************************************/
/******/ /* webpack/runtime/make namespace object */
/******/ // define __esModule on exports
/******/ __webpack_require__.r = (exports) => {
/******/ 	Object.defineProperties(exports, { [Symbol.toStringTag]: { value: 'Module' }, __esModule: { value: true } });
/******/ };
/******/ 
/************************************************************************/
let __webpack_exports__ = {};
// This entry needs to be wrapped in an IIFE because it needs to be isolated against other modules in the chunk.
(() => {
/*!***********************************!*\
  !*** ./src/interactivity/view.js ***!
  \***********************************/
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _wordpress_interactivity__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! @wordpress/interactivity */ "@wordpress/interactivity");
/**
 * Programmes filter (Interactivity API).
 *
 * Clicking All / Undergraduate / Postgraduate loads the matching cards from
 * the REST API without a page reload, updates the URL with pushState and
 * keeps browser back/forward working. Without JavaScript the links still work.
 */

const {
  state,
  actions
} = (0,_wordpress_interactivity__WEBPACK_IMPORTED_MODULE_0__.store)('university/programs', {
  state: {
    // Is the filter link this directive sits on the current one?
    get isActive() {
      return (0,_wordpress_interactivity__WEBPACK_IMPORTED_MODULE_0__.getContext)().type === state.currentType;
    },
    get ariaCurrent() {
      return state.isActive ? 'page' : null;
    }
  },
  actions: {
    // withSyncEvent: needed to call preventDefault() in an async action.
    filter: (0,_wordpress_interactivity__WEBPACK_IMPORTED_MODULE_0__.withSyncEvent)(function* (event) {
      // Let Cmd/Ctrl/Shift/middle clicks open a new tab as normal.
      if (event.metaKey || event.ctrlKey || event.shiftKey || event.button !== 0) {
        return;
      }
      event.preventDefault();
      const {
        type,
        url
      } = (0,_wordpress_interactivity__WEBPACK_IMPORTED_MODULE_0__.getContext)();
      if (type === state.currentType || state.isLoading) {
        return;
      }
      window.history.pushState({
        programmesType: type
      }, '', url);
      yield actions.load(type, url);
    }),
    *load(type, url) {
      state.isLoading = true;
      try {
        // URL() keeps this working with any permalink setting.
        const endpoint = new URL(state.restUrl);
        endpoint.searchParams.set('type', type);
        const response = yield fetch(endpoint);
        if (!response.ok) {
          throw new Error(`HTTP ${response.status}`);
        }
        const data = yield response.json();
        document.getElementById('programme-results').innerHTML = data.html;
        state.currentType = type;
        state.heading = data.heading;
        state.isEmpty = data.count === 0;
        document.title = data.documentTitle;
      } catch {
        // Network or server problem: fall back to a normal page load.
        window.location.assign(url);
      } finally {
        state.isLoading = false;
      }
    }
  },
  callbacks: {
    // Runs once when the filter mounts: remember the first view and handle back/forward.
    init() {
      window.history.replaceState({
        programmesType: state.currentType
      }, '', window.location.href);
      window.addEventListener('popstate', event => {
        const type = event.state?.programmesType;
        if (type && type !== state.currentType) {
          actions.load(type, window.location.href);
        }
      });
    }
  }
});
})();


//# sourceMappingURL=view.js.map