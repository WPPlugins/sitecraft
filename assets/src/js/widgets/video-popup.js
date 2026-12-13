(function ($) {
	"use strict";

	const initVideoPopup = () => {
		document.querySelectorAll(".sc-popup-link").forEach(link => {
			// Avoid double init
			if (link.classList.contains("sc-popup-initialized")) return;
			link.classList.add("sc-popup-initialized");

			const autoplay = link.dataset.autoplay === "yes";
			const width = parseInt(link.dataset.width) || 960;

			GLightbox({
				selector: `.sc-popup-link[data-glightbox="${link.dataset.glightbox}"]`,
				autoplayVideos: autoplay,
				videosWidth: width,
				touchNavigation: false,
				slideEffect: "fade",
				zoomable: false,
				draggable: false,
				touchNavigation: false,
			});
		});
	};

	// Elementor Frontend Hook
	$(window).on("elementor/frontend/init", function () {
		elementorFrontend.hooks.addAction("frontend/element_ready/sc-video-popup.default", function () {
			initVideoPopup();
		});
	});
})(jQuery);
