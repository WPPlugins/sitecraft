(function ($) {
	"use strict";

	const contact_form_7 = $scope => {
		const submit_btn = $(".wpcf7-submit", $scope);

		let classes = submit_btn.attr("class");
		classes += " sc-btn-default ";

		submit_btn.replaceWith(function () {
			return $("<button/>", {
				html: $(".btn-icon").html() + submit_btn.attr("value"),
				class: classes,
				type: "submit",
			});
		});
	};

	// Elementor Frontend Hook
	$(window).on("elementor/frontend/init", function () {
		elementorFrontend.hooks.addAction("frontend/element_ready/sc-contact-form-7.default", function () {
			contact_form_7();
		});
	});
})(jQuery);
