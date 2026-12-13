(function ($, window, document) {
	// Run only inside Elementor Editor
	$(window).on("elementor:init", function () {
		// Custom Css hook
		elementor.hooks.addFilter("editor/style/styleText", function (css, context) {
			if (!context) {
				return css;
			}

			const model = context.model;
			const settings = model.get("settings");
			const customCSS = settings.get("sc_custom_css");

			if (!customCSS) {
				return css;
			}

			let selector = ".elementor-element.elementor-element-" + model.get("id");

			// Document-level CSS
			if (model.get("elType") === "document" && elementor.config.document.settings) {
				selector = elementor.config.document.settings.cssWrapperSelector;
			}

			css += customCSS.replace(/selector/g, selector);

			return css;
		});
	});
})(jQuery, window, document);