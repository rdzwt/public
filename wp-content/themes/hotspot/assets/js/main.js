/******/ (() => { // webpackBootstrap
/******/ 	"use strict";
/******/ 	var __webpack_modules__ = ({

/***/ "./sources/js/common/deviceMenu.js"
/*!*****************************************!*\
  !*** ./sources/js/common/deviceMenu.js ***!
  \*****************************************/
(__unused_webpack___webpack_module__, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": () => (__WEBPACK_DEFAULT_EXPORT__)
/* harmony export */ });
const DeviceMenu = () => {
  /* Responsive Navigation */
  const hamBurger = document.querySelector('.hamburger');
  const mbnav = document.querySelector('.mbnav');
  const overlay = document.querySelector('.mbnav__backdrop');
  const menuWrap = document.querySelector('.mbnav .menu-wrap');
  if (mbnav) {
    var _document$querySelect;
    const menuClose = () => {
      hamBurger.classList.remove('is-clicked');
      document.body.classList.remove('scroll-fixed');
      mbnav.classList.remove('is-open');
      if (menuWrap) {
        const menuItems = menuWrap.querySelectorAll('li');
        menuItems.forEach(item => item.classList.remove('is-open'));
        document.querySelector('.mbnav__inner > .menu-wrap').style.setProperty('--leftSlide', '0');
      }
    };

    /* Mobile overlay click */
    overlay.addEventListener('click', () => {
      menuClose();
    });
    hamBurger.addEventListener('click', function () {
      if (hamBurger.classList.contains('is-clicked')) {
        menuClose();
      } else {
        hamBurger.classList.add('is-clicked');
        mbnav.classList.add('is-open');
        document.body.classList.add('scroll-fixed');
      }
    });
    const clickable = (_document$querySelect = document.querySelector('.mbnav__state')) === null || _document$querySelect === void 0 ? void 0 : _document$querySelect.getAttribute('data-clickable');
    const listItemsWithSubMenu = document.querySelectorAll('.mbnav li:has(ul)');
    listItemsWithSubMenu.forEach(item => item.classList.add('has-sub'));
    const subMenus = document.querySelectorAll('.mbnav li > ul');
    subMenus.forEach(subMenu => subMenu.classList.add('sub-menu'));
    const hasSubLinks = document.querySelectorAll('.mbnav .has-sub > a');
    hasSubLinks.forEach(link => {
      const caret = document.createElement('em');
      caret.classList.add('mbnav__caret');
      link.after(caret);
    });
    const subMenuItems = document.querySelectorAll('.mbnav ul > li:has(ul.sub-menu)');
    subMenuItems.forEach(item => {
      const subMenu = item.querySelector(':scope > ul');
      const parentLink = item.querySelector(':scope > a');
      if (subMenu && parentLink) {
        const backClick = document.createElement('li');
        backClick.classList.add('back-click');
        backClick.textContent = parentLink.textContent.trim();
        subMenu.prepend(backClick);
      }
    });
    if (clickable === 'true') {
      const caretElements = document.querySelectorAll('.mbnav .has-sub > .mbnav__caret');
      caretElements.forEach(caret => caret.classList.add('mbnav__caret'));
    } else {
      const nonClickableLinks = document.querySelectorAll('.mbnav .has-sub > a');
      nonClickableLinks.forEach(link => {
        link.classList.add('mbnav__caret');
        link.setAttribute('href', 'javascript:;');
      });
    }

    // === First part: wrapAll ===
    const menuInner = document.querySelector('.mbnav__inner');
    const children = Array.from(menuInner.children);
    const outerWrap = document.createElement('div');
    outerWrap.classList.add('menu-wrap');
    const innerWrap = document.createElement('div');
    innerWrap.classList.add('menu-inner');
    children.forEach(child => innerWrap.appendChild(child));
    outerWrap.appendChild(innerWrap);
    menuInner.appendChild(outerWrap);
    const submenuElements = document.querySelectorAll('.mbnav__inner ul li.has-sub ul');
    submenuElements.forEach(subMenu => {
      const menuWrap = document.createElement('div');
      menuWrap.classList.add('menu-wrap');
      const innerWrap = document.createElement('div');
      innerWrap.classList.add('menu-inner');
      subMenu.parentNode.replaceChild(menuWrap, subMenu);
      innerWrap.appendChild(subMenu);
      menuWrap.appendChild(innerWrap);
    });

    // Open menu on caret click
    const caretTriggers = document.querySelectorAll('.mbnav .has-sub > .mbnav__caret');
    caretTriggers.forEach(trigger => {
      trigger.addEventListener('click', function () {
        const element = this.parentElement;
        element.classList.add('is-open');
        document.body.classList.add('scroll-fixed');
        const menuLeftMove = document.querySelector('.mbnav__inner > .menu-wrap');
        const backMove = parseInt(window.getComputedStyle(menuLeftMove).getPropertyValue('--leftSlide'), 10) || 0;
        menuLeftMove.style.setProperty('--leftSlide', `${backMove + 100}%`);
      });
    });

    // Handle back click
    const backClicks = document.querySelectorAll('.mbnav__inner .back-click');
    backClicks.forEach(backClick => {
      backClick.addEventListener('click', function () {
        const menuItem = this.closest('.menu-item');
        if (menuItem) {
          menuItem.classList.remove('is-open');
        }
        const menuLeftMove = document.querySelector('.mbnav__inner > .menu-wrap');
        const backMove = parseInt(window.getComputedStyle(menuLeftMove).getPropertyValue('--leftSlide'), 10) || 0;
        menuLeftMove.style.setProperty('--leftSlide', `${backMove - 100}%`);
      });
    });

    // Set padding from header height
    const header = document.querySelector('header.main-header');
    if (header) {
      const headerHeight = header.offsetHeight;
      const menuInners = document.querySelectorAll('.mbnav .menu-wrap .menu-inner');
      menuInners.forEach(inner => {
        inner.style.paddingTop = `${headerHeight}px`;
      });
      window.addEventListener('resize', () => {
        menuInners.forEach(inner => {
          inner.style.paddingTop = `${headerHeight}px`;
        });
      });
    }
  }
};
/* harmony default export */ const __WEBPACK_DEFAULT_EXPORT__ = (DeviceMenu);

/***/ }

/******/ 	});
/************************************************************************/
/******/ 	// The module cache
/******/ 	var __webpack_module_cache__ = {};
/******/ 	
/******/ 	// The require function
/******/ 	function __webpack_require__(moduleId) {
/******/ 		// Check if module is in cache
/******/ 		var cachedModule = __webpack_module_cache__[moduleId];
/******/ 		if (cachedModule !== undefined) {
/******/ 			return cachedModule.exports;
/******/ 		}
/******/ 		// Create a new module (and put it into the cache)
/******/ 		var module = __webpack_module_cache__[moduleId] = {
/******/ 			// no module.id needed
/******/ 			// no module.loaded needed
/******/ 			exports: {}
/******/ 		};
/******/ 	
/******/ 		// Execute the module function
/******/ 		if (!(moduleId in __webpack_modules__)) {
/******/ 			delete __webpack_module_cache__[moduleId];
/******/ 			var e = new Error("Cannot find module '" + moduleId + "'");
/******/ 			e.code = 'MODULE_NOT_FOUND';
/******/ 			throw e;
/******/ 		}
/******/ 		__webpack_modules__[moduleId](module, module.exports, __webpack_require__);
/******/ 	
/******/ 		// Return the exports of the module
/******/ 		return module.exports;
/******/ 	}
/******/ 	
/************************************************************************/
/******/ 	/* webpack/runtime/define property getters */
/******/ 	(() => {
/******/ 		// define getter functions for harmony exports
/******/ 		__webpack_require__.d = (exports, definition) => {
/******/ 			for(var key in definition) {
/******/ 				if(__webpack_require__.o(definition, key) && !__webpack_require__.o(exports, key)) {
/******/ 					Object.defineProperty(exports, key, { enumerable: true, get: definition[key] });
/******/ 				}
/******/ 			}
/******/ 		};
/******/ 	})();
/******/ 	
/******/ 	/* webpack/runtime/hasOwnProperty shorthand */
/******/ 	(() => {
/******/ 		__webpack_require__.o = (obj, prop) => (Object.prototype.hasOwnProperty.call(obj, prop))
/******/ 	})();
/******/ 	
/******/ 	/* webpack/runtime/make namespace object */
/******/ 	(() => {
/******/ 		// define __esModule on exports
/******/ 		__webpack_require__.r = (exports) => {
/******/ 			if(typeof Symbol !== 'undefined' && Symbol.toStringTag) {
/******/ 				Object.defineProperty(exports, Symbol.toStringTag, { value: 'Module' });
/******/ 			}
/******/ 			Object.defineProperty(exports, '__esModule', { value: true });
/******/ 		};
/******/ 	})();
/******/ 	
/************************************************************************/
var __webpack_exports__ = {};
// This entry needs to be wrapped in an IIFE because it needs to be isolated against other entry modules.
(() => {
var __webpack_exports__ = {};
/*!******************************!*\
  !*** ./sources/js/script.js ***!
  \******************************/
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _js_common_deviceMenu_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! @js/common/deviceMenu.js */ "./sources/js/common/deviceMenu.js");

// import { appendSVGBtn } from '@js/common/customFunctions.js';
(0,_js_common_deviceMenu_js__WEBPACK_IMPORTED_MODULE_0__["default"])();
/* Script on ready
------------------------------------------------------------------------------*/
document.addEventListener('DOMContentLoaded', () => {
  /* Process buttons */
  // document.querySelectorAll('.btn-link, .btn-play').forEach(function (element) {
  //     if (element.classList.contains('btn-link')) {
  //         appendSVGBtn(element, '#icon-btn-arrow', '24', '15');
  //     } else if (element.classList.contains('btn-play')) {
  //         appendSVGBtn(element, '#icon-play-btn', '10', '13');
  //     }
  // });
  /* Process buttons End */
});

/* Use jQuery code Start
------------------------------------------------------------------------------*/

(function ($) {
  // Write code here
})(jQuery);

/* ------------------------------------------------------------------------------
Use jQuery code End */
})();

// This entry needs to be wrapped in an IIFE because it needs to be isolated against other entry modules.
(() => {
/*!*********************************!*\
  !*** ./sources/scss/style.scss ***!
  \*********************************/
__webpack_require__.r(__webpack_exports__);
// extracted by mini-css-extract-plugin

})();

/******/ })()
;
//# sourceMappingURL=main.js.map