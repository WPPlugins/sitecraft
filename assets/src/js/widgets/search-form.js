(function ($) {
	var Search = function Search($scope) {
		var searchWrapper = $(".search--wrapper", $scope);
		var toggle_open = $(".toggle--open", $scope);
		var toggle_close = $(".toggle--close", $scope);
		toggle_open.on("click", function (e) {
			searchWrapper.addClass("search-visible");
		});
		toggle_close.on("click", function (e) {
			searchWrapper.removeClass("search-visible");
		});
		$("input", $scope).focus(function () {
			$(".sc-search-form", $scope).addClass("sc-search-form--focus");
		});
		$("input", $scope).focusout(function () {
			$(".sc-search-form", $scope).removeClass("sc-search-form--focus");
		});
	};

	// Elementor Frontend Hook
	$(window).on("elementor/frontend/init", function () {
		elementorFrontend.hooks.addAction("frontend/element_ready/sc-search-form.default", Search);
	});
})(jQuery);
