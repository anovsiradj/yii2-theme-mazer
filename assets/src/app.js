// entry bundle: bootstrap + perfect-scrollbar + mazer internals (theme, sidebar, dark mode)
import "mazer/src/assets/static/js/initTheme.js";
import "mazer/src/assets/static/js/components/dark.js";
import "mazer/src/assets/static/js/components/sidebar.js";

import bootstrap from "bootstrap/dist/js/bootstrap.bundle.js";
globalThis.bootstrap = bootstrap;

import PerfectScrollbar from "perfect-scrollbar/dist/perfect-scrollbar.js";
globalThis.PerfectScrollbar = PerfectScrollbar;

// mazer's setTheme() adds a body class without removing the previous one, keep it in sync
if (typeof MutationObserver === "function") {
	new MutationObserver(() => {
		const theme = document.documentElement.getAttribute("data-bs-theme")
		document.body.classList.toggle("dark", theme === "dark")
		document.body.classList.toggle("light", theme === "light")
	}).observe(document.body, { attributeFilter: ["class"] })
}