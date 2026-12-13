(function ($) {
	"use strict";

	/**
	 * Wrapper Link Handler
	 */
	function initWrapperLink($scope) {
		$scope.find("[data-sc-wrapper-link]").each(function () {
			const $wrapper = $(this);

			// Get link data
			let linkData = $wrapper.data("sc-wrapper-link");

			if (!linkData || !linkData.url) {
				return;
			}

			// Click event
			$wrapper.on("click", function (e) {
				// Ignore clicks on inner clickable elements
				if ($(e.target).closest("a, button, input, textarea, select").length) {
					return;
				}

				// Open link
				if (linkData.is_external) {
					window.open(linkData.url, "_blank");
				} else {
					window.location.href = linkData.url;
				}
			});
		});
	}

	// Make sure you run this code under Elementor.
	$(window).on("elementor/frontend/init", function () {
		// wrapper link
		elementorFrontend.hooks.addAction("frontend/element_ready/global", initWrapperLink);

		// data bg image
		elementorFrontend.hooks.addAction(
			"frontend/element_ready/widget",

			function ($scope, $) {
				// background image
				let bgImage = $scope.find("[data-bg-image]");
				if (bgImage.length > 0) {
					bgImage.each(function () {
						$(this).css("background-image", "url(" + $(this).attr("data-bg-image") + ")");
					});
				}
			}
		);
	});
})(jQuery);
