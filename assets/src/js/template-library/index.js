/**
 * SiteCraft template library (Elementor editor).
 *
 * Phase 1: Sections tab wired to the library REST routes; Pages and Templates tabs are
 * placeholders. Nothing is requested from the server until the modal is opened.
 */
(function ($, window) {
	"use strict";

	const cfg = window.sitecraftLibrary;

	if (!cfg) {
		return;
	}

	const i18n = cfg.i18n || {};
	// "Templates" = kits (bundles of pages). Click a kit to see its pages.
	const TABS = [
		{ id: "templates", label: i18n.templates, enabled: true, type: "kit", masonry: false },
		{ id: "pages", label: i18n.pages, enabled: true, type: "page", masonry: false },
		{ id: "sections", label: i18n.sections, enabled: true, type: "section", masonry: true },
	];

	const MIN_COLUMN = 240;
	const GAP = 24;
	const IMAGE_WAIT = 6000;

	const state = {
		tab: "sections",
		category: "",
		tier: "all",
		search: "",
		page: 1,
		totalPages: 1,
		loading: false,
		moreFailed: false,
		// Number of the latest load: a slower, older one must not touch the screen.
		request: 0,
		items: [],
		categoriesLoaded: false,
		kit: null,
		preview: null,
		favoritesOnly: false,
		favorites: (cfg.favorites || []).map(Number),
		insertAt: null,
		controller: null,
		columns: 0,
	};

	let modal = null;
	let lastFocus = null;
	let searchTimer = null;

	/** Escape text for HTML. */
	function esc(value) {
		return String(value === null || value === undefined ? "" : value).replace(/[&<>"']/g, function (c) {
			return { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c];
		});
	}

	/** Allow only http(s) URLs. */
	function safeUrl(url) {
		return /^https?:\/\//i.test(url || "") ? url : "";
	}

	/** REST request to the site (never to the template server directly). */
	function request(path, options) {
		options = options || {};
		const headers = { "X-WP-Nonce": cfg.nonce };

		if (options.body) {
			headers["Content-Type"] = "application/json";
		}

		return fetch(cfg.restUrl + path, {
			method: options.method || "GET",
			headers: headers,
			credentials: "same-origin",
			body: options.body ? JSON.stringify(options.body) : undefined,
			signal: options.signal,
		}).then(function (response) {
			return response.json().then(
				function (data) {
					if (!response.ok) {
						const error = new Error((data && data.message) || i18n.error);
						error.code = data && data.code;
						throw error;
					}
					return data;
				},
				function () {
					throw new Error(i18n.error);
				}
			);
		});
	}

	function currentTab() {
		return TABS.filter(function (tab) {
			return tab.id === state.tab;
		})[0];
	}

	function tabsHtml() {
		return TABS.map(function (tab) {
			return (
				'<div role="tab" aria-selected="' +
				(tab.id === state.tab ? "true" : "false") +
				'" tabindex="' +
				(tab.id === state.tab ? "0" : "-1") +
				'" class="elementor-component-tab elementor-template-library-menu-item sc-tl-tab' +
				(tab.id === state.tab ? " elementor-active" : "") +
				'" data-tab="' +
				esc(tab.id) +
				'">' +
				'<span class="sc-tl-tab__icon">' +
				ICONS[tab.id] +
				"</span>" +
				esc(tab.label) +
				"</div>"
			);
		}).join("");
	}

	/** Mirror the tab / kit view on the root element (CSS shows the right controls). */
	function syncView() {
		$el(".sc-tl")
			.attr("data-sc-tab", state.tab)
			.toggleClass("is-kit-view", !!state.kit)
			.toggleClass("is-preview", !!state.preview);
	}

	/** Switch tab: filters belong to a tab, so they start over. */
	function selectTab(id) {
		state.tab = id;
		state.category = "";
		state.categoriesLoaded = false;
		state.search = "";
		state.kit = null;
		state.preview = null;
		stopLivePreview();

		if (modal) {
			$el(".sc-tl__preview").empty();
			syncView();
			$el(".sc-tl__kitbar").empty();
			const $widget = modal.getElements("widget");
			$widget
				.find(".sc-tl-tab")
				.removeClass("elementor-active")
				.attr({ "aria-selected": "false", tabindex: "-1" })
				.filter('[data-tab="' + id + '"]')
				.addClass("elementor-active")
				.attr({ "aria-selected": "true", tabindex: "0" });
			$widget.find(".sc-tl__category").val("");
			$widget.find(".sc-tl__search input").val("");
		}
	}

	/** Modal markup. */
	function getModal() {
		if (modal) {
			return modal;
		}

		const content =
			'<div class="sc-tl">' +
			'<div class="sc-tl__toolbar">' +
			'<select class="sc-tl__category" aria-label="' +
			esc(i18n.allCategories) +
			'"><option value="">' +
			esc(i18n.allCategories) +
			"</option></select>" +
			'<select class="sc-tl__tier" aria-label="' +
			esc(i18n.allTiers) +
			'"' +
			(cfg.showPro ? "" : " hidden") +
			">" +
			'<option value="all">' +
			esc(i18n.allTiers) +
			"</option>" +
			'<option value="free">' +
			esc(i18n.free) +
			"</option>" +
			'<option value="pro">' +
			esc(i18n.pro) +
			"</option></select>" +
			'<button type="button" class="sc-tl__fav-filter" aria-pressed="false" title="' +
			esc(i18n.favoritesOnly) +
			'"><i class="eicon-heart-o" aria-hidden="true"></i><span>' +
			esc(i18n.favoritesOnly) +
			"</span></button>" +
			'<button type="button" class="sc-tl__sync" title="' +
			esc(i18n.sync) +
			'" aria-label="' +
			esc(i18n.sync) +
			'"><i class="eicon-sync" aria-hidden="true"></i></button>' +
			'<div class="sc-tl__search"><input type="search" placeholder="' +
			esc(i18n.search) +
			'" aria-label="' +
			esc(i18n.search) +
			'"><i class="eicon-search" aria-hidden="true"></i></div>' +
			"</div>" +
			'<div class="sc-tl__live screen-reader-text elementor-screen-only" aria-live="polite" aria-atomic="true"></div>' +
			'<div class="sc-tl__kitbar"></div>' +
			'<div class="sc-tl__main">' +
			'<div class="sc-tl__body"><div class="sc-tl__grid"></div><div class="sc-tl__status" role="status"></div></div>' +
			'<div class="sc-tl__more" aria-hidden="true">' +
			esc(i18n.loading) +
			"</div>" +
			'<div class="sc-tl__preview"></div>' +
			'<div class="sc-tl__loader" aria-hidden="true"><img src="' +
			esc(safeUrl(cfg.logoUrl)) +
			'" alt=""></div>' +
			"</div>" +
			"</div>";

		modal = elementor.dialogsManager.createWidget("lightbox", {
			id: "sitecraft-template-library",
			message: content,
			headerMessage: "",
			closeButton: false,
			hide: { onBackgroundClick: true, onEscKeyPress: true },
			onShow: function () {
				modal.getElements("widget").addClass("elementor-templates-modal sc-tl-modal");
				modal
					.getElements("header")
					.html(
						'<div class="elementor-templates-modal__header">' +
							'<div class="elementor-templates-modal__header__logo-area"><div class="elementor-templates-modal__header__logo"><span class="elementor-templates-modal__header__logo__icon-wrapper sc-tl-logo"><img src="' +
							esc(safeUrl(cfg.logoUrl)) +
							'" alt=""></span><span class="elementor-templates-modal__header__logo__title">' +
							esc(i18n.title) +
							"</span></div></div>" +
							'<div class="elementor-templates-modal__header__menu-area"><div id="elementor-template-library-header-menu" role="tablist" aria-label="' +
							esc(i18n.title) +
							'">' +
							tabsHtml() +
							"</div></div>" +
							'<div class="elementor-templates-modal__header__items-area"><div class="elementor-templates-modal__header__close elementor-templates-modal__header__close--normal elementor-templates-modal__header__item" role="button" tabindex="0"><i class="eicon-close" aria-hidden="true"></i><span class="elementor-screen-only">' +
							esc(i18n.close) +
							"</span></div></div>" +
							"</div>"
					)
					.show();
				modal
					.getElements("widget")
					.find(".dialog-widget-content")
					.attr({ role: "dialog", "aria-modal": "true", "aria-label": i18n.title });
				bindModal();
				syncView();
				load(true);

				// Move focus into the window (the active tab).
				setTimeout(function () {
					$el(".sc-tl-tab.elementor-active").trigger("focus");
				}, 50);
			},
			onHide: function () {
				stopLivePreview();

				// Give focus back to the button that opened the library.
				if (lastFocus && typeof lastFocus.focus === "function") {
					try {
						lastFocus.focus();
					} catch (e) {
						// The element may be gone.
					}
				}

				if (state.controller) {
					state.controller.abort();
				}
			},
		});

		return modal;
	}

	function bindModal() {
		const $widget = modal.getElements("widget");
		const ns = ".sitecraftLibrary";

		$widget.off(ns);
		$widget
			.on("keydown" + ns, function (event) {
				// Keep Tab inside the window while it is open.
				if (event.key !== "Tab") {
					return;
				}

				const $focusable = $widget
					.find('a[href], button:not([disabled]), input, select, iframe, [tabindex]:not([tabindex="-1"])')
					.filter(":visible");

				if (!$focusable.length) {
					return;
				}

				const first = $focusable[0];
				const last = $focusable[$focusable.length - 1];
				const active = document.activeElement;

				if (event.shiftKey && (active === first || !$widget[0].contains(active))) {
					event.preventDefault();
					last.focus();
				} else if (!event.shiftKey && (active === last || !$widget[0].contains(active))) {
					event.preventDefault();
					first.focus();
				}
			})
			.on("keydown" + ns, ".sc-tl-tab", function (event) {
				const $tabs = $widget.find(".sc-tl-tab");
				const index = $tabs.index(this);
				let target = null;

				if (event.key === "ArrowRight") {
					target = $tabs.eq((index + 1) % $tabs.length);
				} else if (event.key === "ArrowLeft") {
					target = $tabs.eq((index - 1 + $tabs.length) % $tabs.length);
				} else if (event.key === "Enter" || event.key === " ") {
					target = $(this);
				}

				if (target) {
					event.preventDefault();
					target.trigger("click").trigger("focus");
				}
			})
			.on("keydown" + ns, ".sc-tl-card__thumb", function (event) {
				if (event.key === "Enter" || event.key === " ") {
					event.preventDefault();
					$(this).trigger("click");
				}
			})
			.on("click" + ns, ".sc-tl-tab", function () {
				selectTab($(this).data("tab"));
				load(true);
			})
			.on("click" + ns + " keydown" + ns, ".elementor-templates-modal__header__close", function (event) {
				if (event.type === "keydown" && event.key !== "Enter" && event.key !== " ") {
					return;
				}
				modal.hide();
			})
			.on("change" + ns, ".sc-tl__category", function () {
				state.category = this.value;
				load(true);
			})
			.on("change" + ns, ".sc-tl__tier", function () {
				state.tier = this.value;
				load(true);
			})
			.on("input" + ns, ".sc-tl__search input", function () {
				const value = this.value;
				clearTimeout(searchTimer);
				searchTimer = setTimeout(function () {
					state.search = value.trim();
					load(true);
				}, 300);
			})
			.on("click" + ns, ".sc-tl__fav-filter", function () {
				state.favoritesOnly = !state.favoritesOnly;
				$(this)
					.toggleClass("is-active", state.favoritesOnly)
					.attr("aria-pressed", state.favoritesOnly ? "true" : "false");
				load(true);
			})
			.on("click" + ns, ".sc-tl-fav", function (event) {
				event.preventDefault();
				event.stopPropagation();
				toggleFavorite($(this));
			})
			.on("click" + ns + " keydown" + ns, ".sc-tl-card--kit", function (event) {
				if (event.type === "keydown" && event.key !== "Enter") {
					return;
				}
				openKit($(this).data("id"));
			})
			.on("click" + ns, ".sc-tl__back", function () {
				closeKit();
			})
			.on("click" + ns, ".sc-tl__device", function () {
				$widget.find(".sc-tl__device").removeClass("is-active");
				$(this).addClass("is-active");
				$widget.find(".sc-tl__preview").attr("data-device", $(this).data("device"));
			})
			.on("click" + ns, ".sc-tl__preview-back", function () {
				closePreview();
			})
			.on("click" + ns, ".sc-tl-card:not(.sc-tl-card--kit) .sc-tl-card__thumb", function () {
				openPreview($(this).closest(".sc-tl-card").data("id"));
			})
			.on("click" + ns, ".sc-tl__sync", function () {
				const $button = $(this).addClass("is-spinning");

				request("refresh", { method: "POST" })
					.catch(function () {})
					.then(function () {
						$button.removeClass("is-spinning");
						state.categoriesLoaded = false;
						load(true);
					});
			})
			.on("click" + ns, ".sc-tl-insert-all", function (event) {
				event.preventDefault();
				insertAll($(this));
			})
			.on("click" + ns, ".sc-tl__retry", function () {
				// A later page failed: ask for that page again and keep what is shown.
				if (state.moreFailed) {
					state.moreFailed = false;
					state.page++;
					load(false);
					return;
				}
				load(true);
			})
			.on("click" + ns, ".sc-tl-insert", function (event) {
				event.preventDefault();
				insert($(this));
			});

		// "scroll" does not bubble, so it cannot be delegated: listen on the list itself.
		$widget
			.find(".sc-tl__body")
			.off(ns)
			.on("scroll" + ns, loadMore);
	}

	/** Load the next page when the end of the list is near (or the list does not fill the window). */
	function loadMore() {
		const el = modal && $el(".sc-tl__body")[0];

		// clientHeight is 0 while the window or the list is hidden.
		if (
			!el ||
			!el.clientHeight ||
			state.loading ||
			state.moreFailed ||
			state.kit ||
			state.preview ||
			state.page >= state.totalPages
		) {
			return;
		}

		if (el.scrollTop + el.clientHeight >= el.scrollHeight - 300) {
			state.page++;
			load(false);
		}
	}

	function $el(selector) {
		return modal.getElements("widget").find(selector);
	}

	/** Say something to screen readers (polite live region). */
	function announce(text) {
		const $live = $el(".sc-tl__live");

		// Clear first so repeating the same message is announced again.
		$live.text("");
		setTimeout(function () {
			$live.text(text);
		}, 50);
	}

	/** Announce how many templates are showing. */
	function announceResults() {
		const count = i18n.resultsCount.replace("%d", state.items.length);
		announce(state.items.length ? (state.kit && state.kit.title ? state.kit.title + ": " : "") + count : i18n.empty);
	}

	function setStatus(html) {
		$el(".sc-tl__status").html(html || "");
	}

	/** "Loading…" bar under the list while the next page is on its way. */
	function setMore(visible) {
		$el(".sc-tl__main").toggleClass("is-loading-more", visible);
	}

	function setLoader(visible) {
		$el(".sc-tl__loader").toggleClass("is-visible", visible);
	}

	/** Resolve when images are loaded (or failed), or after a timeout. */
	function waitForImages($scope) {
		const waits = $scope
			.find("img")
			.map(function () {
				const img = this;

				return new Promise(function (resolve) {
					if (img.complete) {
						resolve();
						return;
					}
					img.addEventListener("load", resolve, { once: true });
					img.addEventListener("error", resolve, { once: true });
				});
			})
			.get();

		return Promise.race([
			Promise.all(waits),
			new Promise(function (resolve) {
				setTimeout(resolve, IMAGE_WAIT);
			}),
		]);
	}

	/** Load a page of templates (reset = start over). */
	function load(reset) {
		const tab = currentTab();

		if (!tab || !tab.enabled) {
			return;
		}

		if (state.controller) {
			state.controller.abort();
		}

		const current = ++state.request;
		setMore(false);

		if (tab.type === "kit" && state.kit) {
			loadKit(state.kit.id);
			return;
		}

		if (reset) {
			state.page = 1;
			state.totalPages = 1;
			state.moreFailed = false;
			state.items = [];
			state.columns = 0;
			$el(".sc-tl__grid").empty().toggleClass("is-masonry", tab.masonry);
			$el(".sc-tl__body").scrollTop(0);
		}

		if (!state.categoriesLoaded && tab.type !== "kit") {
			loadCategories(tab.type);
		}

		const params = {
			type: tab.type,
			category: state.category,
			tier: state.tier,
			search: state.search,
			page: state.page,
			per_page: 24,
		};

		if (state.favoritesOnly) {
			if (!state.favorites.length) {
				state.loading = false;
				setLoader(false);
				setStatus(emptyHtml());
				return;
			}
			params.include = state.favorites.join(",");
		}

		state.controller = window.AbortController ? new AbortController() : null;
		state.loading = true;

		if (reset) {
			setStatus("");
			setLoader(true);
			announce(i18n.loading);
		} else {
			setStatus("");
			setMore(true);
			announce(i18n.loading);
		}

		if (tab.type === "kit") {
			delete params.type;
			delete params.category;
		}

		request((tab.type === "kit" ? "kits?" : "templates?") + new URLSearchParams(params).toString(), {
			signal: state.controller ? state.controller.signal : undefined,
		})
			.then(function (data) {
				const items = data.items || [];
				state.totalPages = data.total_pages || 1;
				state.items = state.items.concat(items);

				if (current !== state.request) {
					return;
				}

				const $added = render(items, reset).addClass("is-entering");

				// Cards stay invisible (their space reserved) until the images are in, then fade in.
				return waitForImages($added).then(function () {
					if (current !== state.request) {
						return;
					}

					reveal($added);
					state.loading = false;
					setLoader(false);
					setMore(false);
					setStatus(state.items.length ? "" : emptyHtml());
					announceResults();
					// A tall window may show the whole page without a scrollbar.
					loadMore();
				});
			})
			.catch(function (error) {
				if (current !== state.request || (error && error.name === "AbortError")) {
					return;
				}
				state.loading = false;
				setMore(false);
				if (!reset) {
					state.moreFailed = true;
					state.page--;
				}
				setLoader(false);
				announce(error.message || i18n.error);
				setStatus(
					'<div class="sc-tl__message sc-tl__message--error">' +
						esc(error.message || i18n.error) +
						' <button type="button" class="sc-tl__retry elementor-button">' +
						esc(i18n.retry) +
						"</button></div>"
				);
			});
	}

	/** Fade new cards in, one shortly after the other. */
	function reveal($cards) {
		$cards.each(function (index) {
			this.style.transitionDelay = Math.min(index * 40, 320) + "ms";
		});

		// Next frame, so the browser has painted the hidden state first.
		setTimeout(function () {
			$cards.removeClass("is-entering");
		}, 30);

		setTimeout(function () {
			$cards.css("transition-delay", "");
		}, 800);
	}

	/** Icon, title and hint for an empty list. */
	function emptyHtml() {
		const type = currentTab().type;
		let icon = type === "page" ? ICONS.pages : type === "section" ? ICONS.sections : ICONS.templates;
		let title = type === "page" ? i18n.noPagesTitle : type === "section" ? i18n.noSectionsTitle : i18n.noTemplatesTitle;
		let text = i18n.emptyText;

		if (state.kit) {
			icon = ICONS.pages;
			title = i18n.noPagesTitle;
		} else if (state.favoritesOnly && !state.favorites.length) {
			icon = '<i class="eicon-heart-o" aria-hidden="true"></i>';
			title = i18n.noFavoritesTitle;
			text = i18n.noFavorites;
		} else if (state.favoritesOnly || state.search || state.category || state.tier !== "all") {
			icon = '<i class="eicon-search" aria-hidden="true"></i>';
			title = i18n.noMatchTitle;
			text = i18n.noMatchText;
		}

		return (
			'<div class="sc-tl__empty"><span class="sc-tl__empty-icon">' +
			icon +
			'</span><h3 class="sc-tl__empty-title">' +
			esc(title) +
			'</h3><p class="sc-tl__empty-text">' +
			esc(text) +
			"</p></div>"
		);
	}

	/** Add cards: masonry columns for sections, a plain grid otherwise. Returns the new cards. */
	function render(items, reset) {
		const $grid = $el(".sc-tl__grid");

		if (!currentTab().masonry) {
			const $cards = $(items.map(currentTab().type === "kit" && !state.kit ? kitCard : card).join(""));
			$grid.append($cards);
			return $cards;
		}

		if (reset || !$grid.children(".sc-tl__col").length) {
			buildColumns($grid);
		}

		return placeInColumns($grid, items);
	}

	/** Column count for a grid width: one column on phones, otherwise as many as fit. */
	function columnsFor(width) {
		const gap = width < 560 ? 12 : GAP;
		return Math.max(1, Math.floor((width + gap) / (MIN_COLUMN + gap)));
	}

	/** Create empty masonry columns for the current width. */
	function buildColumns($grid) {
		const width = $grid.width() || 900;
		const count = columnsFor(width);

		state.columns = count;
		$grid.empty();

		for (let i = 0; i < count; i++) {
			$grid.append('<div class="sc-tl__col" data-height="0"></div>');
		}
	}

	/** Put each card in the currently shortest column (thumbnail ratio known from the server). */
	function placeInColumns($grid, items) {
		const $cols = $grid.children(".sc-tl__col");
		let $added = $();

		items.forEach(function (item) {
			let $target = $cols.first();

			$cols.each(function () {
				if (parseFloat($(this).attr("data-height")) < parseFloat($target.attr("data-height"))) {
					$target = $(this);
				}
			});

			const $card = $(card(item));
			$target.append($card).attr("data-height", parseFloat($target.attr("data-height")) + ratio(item) + 0.2);
			$added = $added.add($card);
		});

		return $added;
	}

	/** Thumbnail height / width. */
	function ratio(item) {
		const size = item.thumbnail_size;
		return size && size[0] > 0 && size[1] > 0 ? size[1] / size[0] : 0.75;
	}

	/** Rebuild masonry columns when the window gets a different column count. */
	function relayout() {
		if (!modal || !currentTab().masonry || !state.items.length) {
			return;
		}

		const $grid = $el(".sc-tl__grid");
		const width = $grid.width();

		if (!width || columnsFor(width) === state.columns) {
			return;
		}

		buildColumns($grid);
		placeInColumns($grid, state.items);
	}

	function loadCategories(type) {
		state.categoriesLoaded = true;
		$el(".sc-tl__category").find("option:not(:first)").remove();

		request("categories?type=" + encodeURIComponent(type))
			.then(function (data) {
				const options = (data.items || []).map(function (cat) {
					return '<option value="' + esc(cat.slug) + '">' + esc(cat.title) + "</option>";
				});
				$el(".sc-tl__category").append(options.join(""));
			})
			.catch(function () {
				state.categoriesLoaded = false;
			});
	}

	/** One template card: title normally, Insert + favorite on hover. */
	function card(item) {
		const isPro = item.tier === "pro";
		const locked = isPro && !cfg.canInsertPro;
		const thumb = safeUrl(item.thumbnail);
		const faved = state.favorites.indexOf(Number(item.id)) !== -1;
		const size =
			currentTab().masonry && item.thumbnail_size
				? ' style="aspect-ratio:' + Number(item.thumbnail_size[0]) + " / " + Number(item.thumbnail_size[1]) + '"'
				: "";
		const action = locked
			? '<a class="sc-tl-cta elementor-button" href="' +
				esc(safeUrl(cfg.proCta.url)) +
				'" target="_blank" rel="noopener" title="' +
				esc(i18n.proTemplate) +
				'">' +
				esc(cfg.proCta.text) +
				"</a>"
			: '<button type="button" class="sc-tl-insert elementor-button e-primary" data-id="' +
				esc(item.id) +
				'" aria-label="' +
				esc(i18n.insert + ": " + item.title) +
				'">' +
				esc(i18n.insert) +
				"</button>";

		return (
			'<div class="sc-tl-card' +
			(isPro ? " is-pro" : "") +
			'" data-id="' +
			esc(item.id) +
			'">' +
			'<div class="sc-tl-card__thumb" role="button" tabindex="0" aria-label="' +
			esc(i18n.preview + ": " + item.title + (isPro ? " (" + i18n.pro + ")" : "")) +
			'"' +
			size +
			">" +
			(thumb ? '<img src="' + esc(thumb) + '" alt="" referrerpolicy="no-referrer">' : "") +
			'<span class="sc-tl-card__zoom" aria-hidden="true"><i class="eicon-zoom-in-bold"></i></span>' +
			(isPro ? '<span class="sc-tl-badge">' + esc(i18n.pro) + "</span>" : "") +
			"</div>" +
			'<div class="sc-tl-card__footer">' +
			'<span class="sc-tl-card__title" title="' +
			esc(item.title) +
			'">' +
			esc(item.title) +
			"</span>" +
			'<div class="sc-tl-card__actions">' +
			action +
			'<button type="button" class="sc-tl-fav' +
			(faved ? " is-active" : "") +
			'" data-id="' +
			esc(item.id) +
			'" data-title="' +
			esc(item.title) +
			'" aria-pressed="' +
			(faved ? "true" : "false") +
			'" aria-label="' +
			esc((faved ? i18n.unfavorite : i18n.favorite) + ": " + item.title) +
			'" title="' +
			esc(faved ? i18n.unfavorite : i18n.favorite) +
			'"><i class="' +
			(faved ? "eicon-heart" : "eicon-heart-o") +
			'" aria-hidden="true"></i></button>' +
			"</div></div></div>"
		);
	}

	/** Heart click: update at once, save on the site (favorites stay on this site). */
	function toggleFavorite($button) {
		const id = Number($button.data("id"));
		const on = state.favorites.indexOf(id) === -1;

		state.favorites = on
			? state.favorites.concat(id)
			: state.favorites.filter(function (value) {
					return value !== id;
				});
		paintFavorite($button, on);
		announce((on ? i18n.favoriteAdded : i18n.favoriteRemoved) + ": " + ($button.data("title") || ""));

		request("favorites/" + id, { method: "POST", body: { favorite: on } }).catch(function () {
			state.favorites = on
				? state.favorites.filter(function (value) {
						return value !== id;
					})
				: state.favorites.concat(id);
			paintFavorite($button, !on);
		});
	}

	function paintFavorite($button, on) {
		$button
			.toggleClass("is-active", on)
			.attr({
				"aria-pressed": on ? "true" : "false",
				title: on ? i18n.unfavorite : i18n.favorite,
				"aria-label": (on ? i18n.unfavorite : i18n.favorite) + ": " + ($button.data("title") || ""),
			})
			.find("i")
			.attr("class", on ? "eicon-heart" : "eicon-heart-o");
	}

	/** One kit card (bundle of pages): click to open. */
	function kitCard(item) {
		const isPro = item.tier === "pro";
		const thumb = safeUrl(item.thumbnail);
		const count = Number(item.pages_count) || 0;

		return (
			'<div class="sc-tl-card sc-tl-card--kit' +
			(isPro ? " is-pro" : "") +
			'" data-id="' +
			esc(item.id) +
			'" role="button" tabindex="0" aria-label="' +
			esc(i18n.viewKit + ": " + item.title + ", " + count + " " + i18n.pagesCount) +
			'">' +
			'<div class="sc-tl-card__thumb sc-tl-card__thumb--kit">' +
			(thumb ? '<img src="' + esc(thumb) + '" alt="" referrerpolicy="no-referrer">' : "") +
			(isPro ? '<span class="sc-tl-badge">' + esc(i18n.pro) + "</span>" : "") +
			"</div>" +
			'<div class="sc-tl-card__footer">' +
			'<span class="sc-tl-card__title" title="' +
			esc(item.title) +
			'">' +
			esc(item.title) +
			"</span>" +
			'<div class="sc-tl-card__actions"><span class="sc-tl-kit-count">' +
			esc(count + " " + i18n.pagesCount) +
			'</span><span class="elementor-button e-primary">' +
			esc(i18n.viewKit) +
			"</span></div>" +
			"</div></div>"
		);
	}

	function openKit(id) {
		state.kit = { id: Number(id), title: "", tier: "free", pages: [] };
		syncView();
		$el(".sc-tl__grid").empty().removeClass("is-masonry");
		$el(".sc-tl__body").scrollTop(0);
		renderKitBar();
		load(true);
	}

	function closeKit() {
		if (state.controller) {
			state.controller.abort();
		}
		state.kit = null;
		syncView();
		$el(".sc-tl__kitbar").empty();
		load(true);
	}

	/** Back button, kit title and "Insert all". */
	function renderKitBar() {
		const kit = state.kit;
		const locked = kit.tier === "pro" && !cfg.canInsertPro;
		const all = locked
			? '<a class="sc-tl-cta elementor-button" href="' +
				esc(safeUrl(cfg.proCta.url)) +
				'" target="_blank" rel="noopener">' +
				esc(cfg.proCta.text) +
				"</a>"
			: kit.pages.length
				? '<button type="button" class="sc-tl-insert-all elementor-button e-primary">' +
					esc(i18n.insertAll) +
					"</button>"
				: "";

		$el(".sc-tl__kitbar").html(
			'<button type="button" class="sc-tl__back"><i class="eicon-chevron-left" aria-hidden="true"></i><span>' +
				esc(i18n.back) +
				"</span></button>" +
				'<span class="sc-tl__kit-title">' +
				esc(kit.title) +
				"</span>" +
				all
		);
	}

	/** Load a kit and show its pages. */
	function loadKit(id) {
		state.controller = window.AbortController ? new AbortController() : null;
		state.loading = true;
		setStatus("");
		setLoader(true);

		request("kits/" + encodeURIComponent(id), { signal: state.controller ? state.controller.signal : undefined })
			.then(function (kit) {
				state.kit = { id: Number(kit.id), title: kit.title, tier: kit.tier, pages: kit.pages || [] };
				state.items = state.kit.pages;
				renderKitBar();

				const $added = render(state.items, true);

				return waitForImages($added).then(function () {
					state.loading = false;
					setLoader(false);
					setStatus(state.items.length ? "" : emptyHtml());
					announceResults();
				});
			})
			.catch(function (error) {
				if (error && error.name === "AbortError") {
					return;
				}
				state.loading = false;
				setLoader(false);
				announce(error.message || i18n.error);
				setStatus(
					'<div class="sc-tl__message sc-tl__message--error">' +
						esc(error.message || i18n.error) +
						' <button type="button" class="sc-tl__retry elementor-button">' +
						esc(i18n.retry) +
						"</button></div>"
				);
			});
	}

	/** Sandbox for the live preview: scripts run (animations); same-origin only for our own cross-origin server. */
	function previewSandbox(url) {
		let sandbox = "allow-scripts";

		try {
			if (new URL(url, window.location.href).origin !== window.location.origin || cfg.previewTrusted) {
				sandbox += " allow-same-origin";
			}
		} catch (e) {
			// Keep the strict default.
		}

		return sandbox;
	}

	// The live preview currently open: its frame, timer and message listener (cleaned up on close).
	let livePreview = null;

	function stopLivePreview() {
		if (livePreview) {
			clearTimeout(livePreview.timer);
			window.removeEventListener("message", livePreview.onMessage);
			livePreview = null;
		}
	}

	/**
	 * Large preview of a template: the real page from our server in a sandboxed iframe (animations
	 * run), with a device switch. The page must say it is ready (postMessage from the preview
	 * origin); the iframe "load" event alone is not enough, because it also fires for error pages.
	 * No preview URL, an error, or no "ready" within 15 s: the large thumbnail is shown instead.
	 * Nothing is loaded until the user opens a preview.
	 */
	function openPreview(id) {
		const item = state.items.filter(function (entry) {
			return Number(entry.id) === Number(id);
		})[0];

		if (!item) {
			return;
		}

		stopLivePreview();
		state.preview = item;
		syncView();
		announce(i18n.preview + ": " + item.title);

		const locked = item.tier === "pro" && !cfg.canInsertPro;
		const action = locked
			? '<a class="sc-tl-cta elementor-button" href="' +
				esc(safeUrl(cfg.proCta.url)) +
				'" target="_blank" rel="noopener">' +
				esc(cfg.proCta.text) +
				"</a>"
			: '<button type="button" class="sc-tl-insert elementor-button e-primary" data-id="' +
				esc(item.id) +
				'">' +
				esc(i18n.insert) +
				"</button>";
		const demo = safeUrl(item.preview_url);
		const thumb = safeUrl(item.thumbnail);
		const devices = demo
			? '<div class="sc-tl__devices" role="group">' +
				[
					["desktop", "eicon-device-desktop", i18n.desktop],
					["tablet", "eicon-device-tablet", i18n.tablet],
					["mobile", "eicon-device-mobile", i18n.mobile],
				]
					.map(function (d, i) {
						return (
							'<button type="button" class="sc-tl__device' +
							(i === 0 ? " is-active" : "") +
							'" data-device="' +
							d[0] +
							'" title="' +
							esc(d[2]) +
							'" aria-label="' +
							esc(d[2]) +
							'"><i class="' +
							d[1] +
							'" aria-hidden="true"></i></button>'
						);
					})
					.join("") +
				"</div>"
			: "";

		$el(".sc-tl__kitbar").html(
			'<button type="button" class="sc-tl__preview-back"><i class="eicon-chevron-left" aria-hidden="true"></i><span>' +
				esc(i18n.backToList) +
				"</span></button>" +
				'<span class="sc-tl__kit-title">' +
				esc(item.title) +
				"</span>" +
				devices +
				action
		);

		const $preview = $el(".sc-tl__preview").attr("data-device", "desktop").removeClass("is-live");
		const image = thumb
			? '<img class="sc-tl__preview-image" src="' + esc(thumb) + '" alt="" referrerpolicy="no-referrer">'
			: "";

		if (!demo) {
			$preview.html(image);
			return;
		}

		setLoader(true);
		$preview.html(
			'<iframe class="sc-tl__preview-frame" title="' + esc(i18n.preview) + '" referrerpolicy="no-referrer"></iframe>'
		);

		const frame = $preview.find("iframe")[0];
		let origin = "";

		try {
			origin = new URL(demo, window.location.href).origin;
		} catch (e) {
			origin = "";
		}

		const current = { item: item };
		livePreview = current;

		function showImage() {
			if (livePreview !== current) {
				return;
			}
			stopLivePreview();
			setLoader(false);
			$preview.removeClass("is-live").html(image);
			$el(".sc-tl__devices").remove();
			toast(i18n.previewFailed);
		}

		current.onMessage = function (event) {
			const data = event.data;

			if (
				livePreview !== current ||
				event.source !== frame.contentWindow ||
				event.origin !== origin ||
				!data ||
				data.sitecraftPreview === undefined
			) {
				return;
			}

			if (data.sitecraftPreview === "ready") {
				stopLivePreview();
				setLoader(false);
				$preview.addClass("is-live");
			} else {
				showImage();
			}
		};

		window.addEventListener("message", current.onMessage);
		current.timer = setTimeout(showImage, 15000);

		frame.setAttribute("sandbox", previewSandbox(demo));
		frame.src = demo;
	}

	function closePreview() {
		stopLivePreview();
		state.preview = null;
		setLoader(false);
		$el(".sc-tl__preview").empty();
		syncView();

		if (state.kit) {
			renderKitBar();
		} else {
			$el(".sc-tl__kitbar").empty();
		}
	}

	function toast(message) {
		if (window.elementor && elementor.notifications && typeof elementor.notifications.showToast === "function") {
			elementor.notifications.showToast({ message: message });
		}
	}

	/** Fetch a prepared template and add it to the page at `at` (null = end). Resolves with warnings. */
	function importTemplate(id, at) {
		return request("import/" + encodeURIComponent(id), {
			method: "POST",
			body: { post_id: elementor.config.document ? elementor.config.document.id : 0 },
		}).then(function (data) {
			const options = {};

			if (at !== null) {
				options.at = at;
			}

			$e.run("document/elements/import", {
				model: elementor.elementsModel,
				data: { content: data.content, page_settings: data.page_settings },
				options: options,
			});

			return data.warnings || [];
		});
	}

	function showError(error) {
		toast(error.message || i18n.insertFailed);
		setStatus(
			'<div class="sc-tl__message sc-tl__message--error">' + esc(error.message || i18n.insertFailed) + "</div>"
		);
	}

	/** Insert one template. */
	function insert($button) {
		if ($button.prop("disabled")) {
			return;
		}

		const label = $button.html();
		$button.prop("disabled", true).text(i18n.inserting);

		importTemplate($button.data("id"), state.insertAt)
			.then(function (warnings) {
				// The library keeps its state when hidden: do not reopen on a stuck "Inserting…".
				$button.prop("disabled", false).html(label);
				closePreview();
				modal.hide();
				toast(i18n.inserted);
				warnings.forEach(toast);
			})
			.catch(function (error) {
				$button.prop("disabled", false).html(label);
				showError(error);
			});
	}

	/** Insert every page of the open kit, in order, one after another. */
	function insertAll($button) {
		if ($button.prop("disabled") || !state.kit) {
			return;
		}

		const label = $button.html();
		const ids = state.kit.pages.map(function (page) {
			return page.id;
		});
		const warnings = [];

		$button.prop("disabled", true);

		// Pages go in one after the other; a failure stops the rest and keeps what was added.
		ids
			.reduce(function (chain, id, index) {
				return chain.then(function () {
					$button.text(i18n.inserting + " " + (index + 1) + "/" + ids.length);

					return importTemplate(id, state.insertAt === null ? null : state.insertAt + index).then(function (list) {
						list.forEach(function (warning) {
							if (warnings.indexOf(warning) === -1) {
								warnings.push(warning);
							}
						});
					});
				});
			}, Promise.resolve())
			.then(function () {
				$button.prop("disabled", false).html(label);
				modal.hide();
				toast(i18n.inserted);
				warnings.forEach(toast);
			})
			.catch(function (error) {
				$button.prop("disabled", false).html(label);
				showError(error);
			});
	}

	/** Open the modal; `at` is the position to insert at (null = end of page). */
	function open(at, tab, trigger) {
		lastFocus = trigger || null;
		state.insertAt = typeof at === "number" ? at : null;

		if (
			tab &&
			tab !== state.tab &&
			TABS.some(function (item) {
				return item.id === tab;
			})
		) {
			selectTab(tab);
		}

		getModal().show();
		$(window).trigger("resize");
	}

	/** Position of an add-section area among the page's top level elements. */
	function positionOf($area) {
		const $siblings = $area.parent().children(".elementor-element");
		const index = $area.prevAll(".elementor-element").length;

		// The area after the last element means "append".
		return index >= $siblings.length ? null : index;
	}

	const ICONS = {
		templates:
			'<svg viewBox="0 0 24 24" width="14" height="14" aria-hidden="true"><path fill="currentColor" d="M3 3h8v8H3V3zm10 0h8v8h-8V3zM3 13h8v8H3v-8zm10 0h8v8h-8v-8z"/></svg>',
		pages:
			'<svg viewBox="0 0 24 24" width="14" height="14" aria-hidden="true"><path fill="currentColor" d="M7 3h7l5 5v13H7V3zm7 1.5V9h4.5L14 4.5zM9 12h8v1.5H9V12zm0 3.5h8V17H9v-1.5z"/></svg>',
		sections:
			'<svg viewBox="0 0 24 24" width="14" height="14" aria-hidden="true"><path fill="currentColor" d="M4 4h16v5H4V4zm0 7h16v2H4v-2zm0 4h16v5H4v-5z"/></svg>',
	};

	function tabButton(tab) {
		const label = TABS.filter(function (item) {
			return item.id === tab;
		})[0].label;

		return $(
			'<div class="elementor-add-section-area-button sc-tl-add-button sc-tl-add-button--small" role="button" tabindex="0"></div>'
		)
			.attr({ "data-sc-tab": tab, title: label, "aria-label": label })
			.html(ICONS[tab]);
	}

	/** Add our buttons after Elementor's "Add Template" button: [Pages] [logo] [Sections]. */
	function addButtons($doc) {
		$doc.find(".elementor-add-template-button").each(function () {
			const $native = $(this);

			if ($native.parent().find(".sc-tl-add-button").length) {
				return;
			}

			const $logo = $(
				'<div class="elementor-add-section-area-button sc-tl-add-button" role="button" tabindex="0"></div>'
			)
				.attr({ title: i18n.buttonTitle, "aria-label": i18n.buttonTitle })
				.html('<img src="' + esc(safeUrl(cfg.logoUrl)) + '" alt="" width="40" height="40">');

			// Default: the single round logo button. cfg.showTabButtons adds small Pages / Sections buttons on its left and right.
			const buttons = [];

			if (cfg.showTabButtons) {
				buttons.push(tabButton("pages"));
			}

			if (cfg.showLogoButton !== false) {
				buttons.push($logo);
			}

			if (cfg.showTabButtons) {
				buttons.push(tabButton("sections"));
			}

			$native.after(buttons);
		});
	}

	function onPreviewLoaded() {
		const $doc = elementor.$previewContents;

		if (!$doc || !$doc.length || $doc.data("scTlBound")) {
			return;
		}

		$doc.data("scTlBound", true);

		$doc
			.find("head")
			.append(
				"<style>.elementor-editor-active .elementor-add-section-area-button.sc-tl-add-button{display:flex;align-items:center;justify-content:center;width:40px;height:40px;padding:0;border:0;border-radius:0;background:transparent;overflow:hidden;cursor:pointer;box-sizing:border-box}.elementor-editor-active .elementor-add-section-area-button.sc-tl-add-button img{display:block;width:100%;height:100%;border-radius:0}.elementor-editor-active .elementor-add-section-area-button.sc-tl-add-button:hover{opacity:.85}.elementor-editor-active .elementor-add-section-area-button.sc-tl-add-button.sc-tl-add-button--small{width:24px;height:24px;padding:0;border-radius:6px;background:#5b1fe0;color:#fff}.elementor-editor-active .elementor-add-section-area-button.sc-tl-add-button--small svg{display:block;width:14px;height:14px;fill:currentColor}</style>"
			);

		$doc.on("click.sitecraftLibrary keydown.sitecraftLibrary", ".sc-tl-add-button", function (event) {
			if (event.type === "keydown" && event.key !== "Enter" && event.key !== " ") {
				return;
			}
			event.preventDefault();
			open(positionOf($(this).closest(".elementor-add-section")), $(this).attr("data-sc-tab") || "", this);
		});

		addButtons($doc);

		// Add-section areas are created and removed as the page changes.
		const body = $doc.find("body")[0];

		if (body && window.MutationObserver) {
			new MutationObserver(function () {
				addButtons($doc);
			}).observe(body, { childList: true, subtree: true });
		}
	}

	$(window).on("resize.sitecraftLibrary", function () {
		clearTimeout(relayout.timer);
		relayout.timer = setTimeout(relayout, 150);
	});

	$(window).on("elementor:init", function () {
		elementor.on("preview:loaded", onPreviewLoaded);
	});
})(jQuery, window);
