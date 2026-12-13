(function ($) {
	"use strict";

	$(".notice, .updated, .error").each(function () {
		$(".sc-admin-notices").append($(this));
	});
})(jQuery);
