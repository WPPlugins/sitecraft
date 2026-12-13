(function ($) {
	"use strict";

	const AdvanceAccordion = function ($scope, $) {
		let item = $(".tab_title", $scope);

		if ($scope.hasClass("accordion-first-item-yes")) {
			item.first().parent().toggleClass("element-active");
			item.first().parent().find(".tab_content").show();
		}

		item.on("click", function () {
			$(this).parent().toggleClass("element-active");
			$(this).parent().find(".tab_content").slideToggle("medium");

			item.not($(this)).parent().removeClass("element-active").find(".tab_content").slideUp("medium");
		});
	};

	// Make sure you run this code under Elementor.
	$(window).on("elementor/frontend/init", function () {
		elementorFrontend.hooks.addAction("frontend/element_ready/sc-advanced-accordion.default", AdvanceAccordion);
	});
})(jQuery);
