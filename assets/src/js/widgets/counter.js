(function ($) {
	const SCCounter = function ($scope, $) {
		const $counter = $(".sc_counter-number", $scope);
		this.intersectionObserver = elementorModules.utils.Scroll.scrollObserver({
			callback: event => {
				if (event.isInViewport) {
					this.intersectionObserver.unobserve($counter[0]);

					const data = $counter.data(),
						decimalDigits = data.toValue.toString().match(/\.(.*)/);

					if (decimalDigits) {
						data.rounding = decimalDigits[1].length;
					}

					$counter.numerator(data);
				}
			},
		});
		this.intersectionObserver.observe($counter[0]);
	};

	// Make sure you run this code under Elementor.
	$(window).on("elementor/frontend/init", function () {
		elementorFrontend.hooks.addAction("frontend/element_ready/sc-counter.default", SCCounter);
	});
})(jQuery);
