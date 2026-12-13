(function () {
	"use strict";

	class ScrollToTopEditorHook extends $e.modules.hookUI.After {
		getCommand() {
			return "document/elements/settings";
		}

		getId() {
			return "sc-scroll-to-top-editor-controls-handler";
		}

		getScrollControls() {
			return {
				sc_enable_scroll_to_top: {
					selector: ".sc-scroll-to-top",
					callback: (el, args) => {
						el.toggleClass("is-enabled", !!args.settings.sc_enable_scroll_to_top);
						el.toggleClass("is-disabled", !args.settings.sc_enable_scroll_to_top);
					},
				},

				sc_scroll_to_top_layout: {
					selector: ".sc-scroll-to-top",
					callback: (el, args) => {
						const opts = args.container.controls.sc_scroll_to_top_layout.options;
						this.toggleLayoutClass(el, "layout-", opts, args.settings.sc_scroll_to_top_layout);

						if (args.settings.sc_scroll_to_top_layout === "circle") {
							this.reinitProgressCircle();
						}
					},
				},

				sc_scroll_to_top_position: {
					selector: ".sc-scroll-to-top",
					callback: (el, args) => {
						const opts = args.container.controls.sc_scroll_to_top_position.options;
						this.toggleLayoutClass(el, "position-", opts, args.settings.sc_scroll_to_top_position);
					},
				},

				sc_scroll_to_top_offset: {
					selector: ".sc-scroll-to-top",
					callback: (el, args) => {
						el.attr("data-offset", args.settings.sc_scroll_to_top_offset.size || 300);
					},
				},
			};
		}

		toggleLayoutClass(element, prefix, options, value) {
			Object.entries(options).forEach(([key]) => element.removeClass(prefix + key));
			if (value !== "") element.addClass(prefix + value);
		}

		reinitProgressCircle() {
			if (window.ScrollToTop && typeof window.ScrollToTop.setupProgressCircle === "function") {
				setTimeout(() => window.ScrollToTop.setupProgressCircle(), 50);
			}
		}

		getConditions(args) {
			const isKit = elementor.documents.getCurrent().config.type === "kit";
			const keys = Object.keys(args.settings);
			return isKit && keys.length === 1 && this.getScrollControls()[keys[0]];
		}

		apply(args) {
			const key = Object.keys(args.settings)[0];
			const control = this.getScrollControls()[key];
			const el = elementor.$previewContents.find(control.selector);

			if (el.length) control.callback(el, args);
		}
	}

	class SCScrollToTopComponent extends $e.modules.ComponentBase {
		getNamespace() {
			return "sc-scroll-to-top";
		}

		defaultHooks() {
			return this.importHooks({
				ScrollToTopEditorHook: ScrollToTopEditorHook,
			});
		}
	}

	$e.components.register(new SCScrollToTopComponent());
})();
