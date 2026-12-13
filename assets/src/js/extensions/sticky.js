/**
 * SiteCraft Sticky
 *
 * Two ways of sticking:
 *  - "Stay In Column" uses CSS position: sticky, so the element stops where its parent ends.
 *  - Everything else is fixed to the screen, with a placeholder holding its space. CSS sticky
 *    cannot do this for headers, which would stick only inside their own wrapper.
 *
 * Runs as an Elementor element handler, so it works on the site and in the editor preview.
 */
(function ($) {
	"use strict";

	const active = new Set();

	function adminBarHeight() {
		const bar = document.getElementById("wpadminbar");
		return bar && getComputedStyle(bar).position === "fixed" ? bar.offsetHeight : 0;
	}

	class Sticky {
		constructor(el, options) {
			this.el = el;
			this.options = options;
			this.fixed = false;
			this.lastY = window.scrollY;
			this.queued = false;
			this.width = window.innerWidth;

			this.placeholder = document.createElement("div");
			this.placeholder.className = "sc-sticky-placeholder";
			el.parentNode.insertBefore(this.placeholder, el);

			el.classList.add("sc-sticky");

			if (options.column) {
				el.classList.add("sc-sticky-column", "sc-sticky-column-" + options.edge);
				el.style.setProperty(options.edge, this.gap() + "px", "important");
			} else if (options.transparent) {
				el.classList.add("sc-sticky-transparent");
			}

			this.onScroll = () => {
				if (!this.queued) {
					this.queued = true;
					window.requestAnimationFrame(() => this.update());
				}
			};
			window.addEventListener("scroll", this.onScroll, { passive: true });

			this.setAnchors(options.anchor);
			this.update();
		}

		// Distance from the screen edge the element sticks to.
		gap() {
			return this.options.offset + (this.options.edge === "top" ? adminBarHeight() : 0);
		}

		// Keep anchored content below the element when the page jumps to it.
		setAnchors(offset) {
			if (offset) {
				this.anchors = Array.from(document.querySelectorAll(".elementor-element[id], .elementor-menu-anchor")).filter(
					anchor => this.el.compareDocumentPosition(anchor) & Node.DOCUMENT_POSITION_FOLLOWING
				);
				this.anchors.forEach(anchor => (anchor.style.scrollMarginTop = offset + "px"));
			} else if (this.anchors) {
				this.anchors.forEach(anchor => (anchor.style.scrollMarginTop = ""));
				this.anchors = null;
			}
		}

		update() {
			this.queued = false;

			const y = window.scrollY;
			const goingDown = y > this.lastY;
			const goingUp = y < this.lastY;
			this.lastY = y;

			if (this.options.column) {
				this.updateColumn();
			} else {
				this.updateFixed(goingDown, goingUp);
			}
		}

		updateColumn() {
			const { el, options } = this;
			const rect = el.getBoundingClientRect();
			const parent = el.parentElement.getBoundingClientRect();
			const gap = this.gap();
			// How far past the sticking point the parent has scrolled.
			const past = options.edge === "top" ? gap - parent.top : parent.bottom - (window.innerHeight - gap);
			const stuck =
				past > 0 && (options.edge === "top" ? rect.top <= gap + 1 : rect.bottom >= window.innerHeight - gap - 1);

			el.classList.toggle("sc-sticky-active", stuck);
			el.classList.toggle("sc-sticky-effects", stuck && past >= options.effects);
		}

		updateFixed(goingDown, goingUp) {
			const { el, placeholder, options } = this;
			const rect = (this.fixed ? placeholder : el).getBoundingClientRect();
			const gap = this.gap();
			// How far the page has scrolled past the point where the element sticks.
			let past;
			let shouldStick;

			if (options.type === "scroll") {
				past = window.scrollY - options.scrollHeight;
				shouldStick = past > 0;
			} else if (options.edge === "bottom") {
				// The placeholder keeps the original height, which a fixed element may lose.
				past = rect.bottom - (window.innerHeight - gap);
				shouldStick = past >= 0;
			} else {
				past = gap - rect.top;

				if (options.type === "scroll_up") {
					// Takes over once the element has scrolled out of view, and lets go back at its own place.
					shouldStick = this.fixed ? past > 0 : rect.top + el.offsetHeight < 0;
				} else {
					shouldStick = window.scrollY > 0 && past >= 0;
				}
			}

			if (shouldStick && !this.fixed) {
				this.stick();

				if (options.type === "scroll_up") {
					// Start out of view; the next upward scroll brings it in.
					el.classList.toggle("sc-sticky-hidden", !goingUp);
					el.offsetHeight; // Apply the hidden position before animating.
					el.classList.add("sc-sticky-smooth");
				}
			} else if (!shouldStick && this.fixed) {
				this.unstick();
			} else if (this.fixed && options.type === "scroll_up") {
				if (goingDown) el.classList.add("sc-sticky-hidden");
				if (goingUp) el.classList.remove("sc-sticky-hidden");
			}

			el.classList.toggle("sc-sticky-effects", this.fixed && past >= options.effects);
		}

		stick() {
			const { el, placeholder, options } = this;
			const height = el.getBoundingClientRect().height;
			// Read the margins before changing anything, so no in-between layout moves the page.
			const { marginTop, marginBottom } = getComputedStyle(el);

			placeholder.style.display = "block";
			placeholder.style.height = options.transparent ? "0px" : height + "px";
			placeholder.style.marginTop = options.transparent ? "0px" : marginTop;
			placeholder.style.marginBottom = options.transparent ? "0px" : marginBottom;

			el.classList.add("sc-sticky-fixed", "sc-sticky-active");
			this.fixed = true;
			this.place();

			// Slide in when it appears after the page has already moved past it.
			if (options.type === "scroll") el.classList.add("sc-sticky-enter");
		}

		// Pin a fixed element, keeping the horizontal position its placeholder holds.
		place() {
			const rect = this.placeholder.getBoundingClientRect();

			this.el.style.setProperty(this.options.edge, this.gap() + "px", "important");

			if (!this.options.transparent) {
				this.el.style.setProperty("left", rect.left + "px", "important");
				this.el.style.setProperty("width", rect.width + "px", "important");
			}
		}

		unstick() {
			const { el, placeholder } = this;

			el.classList.remove("sc-sticky-fixed", "sc-sticky-active", "sc-sticky-effects", "sc-sticky-hidden", "sc-sticky-enter", "sc-sticky-smooth");
			["top", "bottom", "left", "width"].forEach(property => el.style.removeProperty(property));
			placeholder.style.display = "none";
			this.fixed = false;
		}

		destroy() {
			window.removeEventListener("scroll", this.onScroll);
			this.setAnchors(0);
			this.unstick();
			this.el.classList.remove("sc-sticky", "sc-sticky-column", "sc-sticky-column-top", "sc-sticky-column-bottom", "sc-sticky-transparent");
			this.placeholder.remove();
		}
	}

	function register() {
		const Handler = window.elementorModules.frontend.handlers.Base.extend({
			bindEvents() {
				this.width = window.innerWidth;
				this.onResize = () => {
					// Mobile browsers resize while scrolling as their toolbars hide; only width changes matter.
					if (window.innerWidth !== this.width) {
						this.width = window.innerWidth;
						this.run();
					}
				};
				window.addEventListener("resize", this.onResize);
			},

			unbindEvents() {
				window.removeEventListener("resize", this.onResize);
			},

			value(key) {
				return parseInt(window.elementorFrontend.getCurrentDeviceSetting(this.getElementSettings(), key), 10) || 0;
			},

			stop() {
				if (this.sticky) {
					active.delete(this.sticky);
					this.sticky.destroy();
					this.sticky = null;
				}
			},

			run() {
				this.stop();

				const settings = this.getElementSettings();
				const type = settings.sc_sticky;
				const devices = settings.sc_sticky_devices || [];

				// Elementor Pro's sticky wins when both are set on one element.
				if (!type || settings.sticky || devices.indexOf(window.elementorFrontend.getCurrentDeviceMode()) === -1) return;

				const column = (type === "top" || type === "bottom") && settings.sc_sticky_stay_in_column === "yes";

				this.sticky = new Sticky(this.$element[0], {
					type,
					edge: type === "bottom" ? "bottom" : "top",
					column,
					transparent: !column && type !== "bottom" && settings.sc_sticky_transparent === "yes",
					offset: this.value("sc_sticky_offset"),
					effects: this.value("sc_sticky_effects_offset"),
					anchor: this.value("sc_sticky_anchor_offset"),
					scrollHeight: parseInt(settings.sc_sticky_scroll_height, 10) || 0,
				});
				active.add(this.sticky);
			},

			onElementChange(key) {
				if (key.indexOf("sc_sticky") === 0) this.run();
			},

			onInit() {
				window.elementorModules.frontend.handlers.Base.prototype.onInit.apply(this, arguments);
				this.run();
			},

			onDestroy() {
				window.elementorModules.frontend.handlers.Base.prototype.onDestroy.apply(this, arguments);
				this.stop();
			},
		});

		// The null skin matters: without it Elementor waits for "container.default", which never fires.
		["container", "section"].forEach(type => window.elementorFrontend.elementsHandler.attachHandler(type, Handler, null));

		// Elementor's own anchor scrolling ignores scroll margins, so subtract the offset there too.
		window.elementorFrontend.hooks.addFilter("frontend/handlers/menu_anchor/scroll_top_distance", distance => {
			active.forEach(sticky => (distance -= sticky.options.anchor));
			return distance;
		});
	}

	$(window).on("elementor/frontend/init", register);
})(jQuery);
