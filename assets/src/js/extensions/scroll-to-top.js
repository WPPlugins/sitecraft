(function ($) {
	const ScrollToTop = {
		btn: null,
		path: null,
		length: 0,
		offset: 300,
		isCircle: false,
		isEditor: false,
		scrollHandler: null,

		init() {
			this.btn = $(".sc-scroll-to-top");
			if (!this.btn.length) return;

			this.offset = parseInt(this.btn.data("offset"), 10) || 300;
			this.isCircle = this.btn.hasClass("layout-circle");
			this.isEditor = this.btn.hasClass("is-editor");

			// Setup circle progress if needed
			if (this.isCircle) this.setupProgressCircle();

			// Remove previous scroll listener if exists
			if (this.scrollHandler) $(window).off("scroll", this.scrollHandler);

			// Bind scroll handler
			this.scrollHandler = this.handleScroll.bind(this);
			$(window).on("scroll", this.scrollHandler);

			// Bind click event
			this.btn.off("click").on("click", () => this.scrollUp());

			// Run once to update initial visibility
			this.handleScroll();
		},

		setupProgressCircle() {
			const pathEl = this.btn.find(".progress-circle path")[0];
			if (!pathEl) return;

			this.path = pathEl;
			this.length = pathEl.getTotalLength();

			pathEl.style.strokeDasharray = this.length;
			pathEl.style.strokeDashoffset = this.length;
		},

		handleScroll() {
			const scroll = $(window).scrollTop();

			// Show/hide button (ignore in editor mode)
			if (!this.isEditor) {
				this.btn.toggleClass("is-visible", scroll > this.offset);
			}

			// Update circle progress
			if (this.path) {
				const docHeight = $(document).height() - $(window).height();
				this.path.style.strokeDashoffset = this.length - (scroll * this.length) / docHeight;
			}
		},

		scrollUp() {
			window.scrollTo({ top: 0, behavior: "smooth" });
		},

		destroy() {
			// Cleanup events to prevent duplicates
			if (this.scrollHandler) $(window).off("scroll", this.scrollHandler);
			if (this.btn) this.btn.off("click");
			this.btn = null;
			this.path = null;
			this.scrollHandler = null;
		},
	};

	// Initialize once DOM is ready
	$(document).ready(() => ScrollToTop.init());

	// Elementor frontend re-initialize
	$(window).on("elementor/frontend/init", () => {
		elementorFrontend.hooks.addAction("frontend/element_ready/global", () => {
			ScrollToTop.destroy();
			setTimeout(() => ScrollToTop.init(), 50);
		});
	});
})(jQuery);
