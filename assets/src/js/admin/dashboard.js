/**
 * SiteCraft - Universal Toggle Manager
 * Handles widgets, extensions, integrations with advanced UX
 *
 * @package SiteCraft
 * @version 1.0.0
 */

($ => {
	"use strict";

	if (!$ || typeof sitecraftAdmin === "undefined") {
		console.error("SiteCraft: jQuery or sitecraftAdmin not loaded");
		return;
	}

	/**
	 * Core Toggle Manager
	 * Manages all toggle interactions, save states, and UI feedback
	 */
	const ToggleManager = {
		// Cache jQuery objects for performance
		$doc: $(document),
		$body: $("body"),
		$window: $(window),

		// State management
		state: {
			currentTab: null,
			originalState: new Map(), // Store per-tab original states
			hasChanges: new Map(), // Track changes per tab
			autoSaveTimer: null,
			isLoading: false,
			initialized: false,
		},

		// DOM selectors
		selectors: {
			tab: ".sitecraft-tab-content",
			tabContainer: ".sitecraft-tabs",
			itemCard: ".sitecraft-toggle-card",
			itemToggle: ".sitecraft-toggle-input",
			groupToggle: ".sitecraft-category-toggle-input",
			enableAllToggle: ".sitecraft-toggle-all-input",
			saveButton: ".sitecraft-save-btn",
			filterTabs: ".sitecraft-filter-tab",
			itemsGroup: ".sitecraft-category-group",
			toggleLabel: ".sitecraft-toggle-label",
		},

		/**
		 * Initialize Toggle Manager
		 */
		init() {
			if (this.state.initialized) {
				this.destroy();
			}

			this.cacheElements();
			this.setCurrentTab();
			this.captureOriginalState();
			this.bindEvents();
			this.updateAllSwitchers();
			this.initTooltips();
			this.showWhatsNew();

			this.state.initialized = true;

			// Trigger ready event
			this.$doc.trigger("sitecraft:toggleManager:ready");
		},

		/**
		 * Cache jQuery elements for performance
		 */
		cacheElements() {
			this.$tab = $(this.selectors.tab);
			this.$saveBtn = this.$tab.find(this.selectors.saveButton);
			this.$enableAll = this.$tab.find(this.selectors.enableAllToggle);
			this.$filterTabs = this.$tab.find(this.selectors.filterTabs);
		},

		/**
		 * Set current tab from data attribute
		 */
		setCurrentTab() {
			this.state.currentTab = this.$tab.data("tab") || "widgets";
		},

		/**
		 * Bind all events
		 */
		bindEvents() {
			// Individual item toggle
			this.$doc
				.off("change", this.selectors.itemToggle)
				.on("change", this.selectors.itemToggle, this.handleItemToggle.bind(this));

			// Group toggle
			this.$doc
				.off("change", this.selectors.groupToggle)
				.on("change", this.selectors.groupToggle, this.handleGroupToggle.bind(this));

			// Enable All toggle
			this.$doc
				.off("change", this.selectors.enableAllToggle)
				.on("change", this.selectors.enableAllToggle, this.handleEnableAllToggle.bind(this));

			// Save button
			this.$doc
				.off("click", this.selectors.saveButton)
				.on("click", this.selectors.saveButton, this.saveItems.bind(this));

			// Keyboard shortcuts
			this.$doc.on("keydown", e => {
				// Ctrl/Cmd + S to save
				if ((e.ctrlKey || e.metaKey) && e.key === "s") {
					e.preventDefault();
					if (this.hasChanges()) {
						this.saveItems();
					}
				}
				// Escape to clear notifications
				if (e.key === "Escape") {
					this.clearNotifications();
				}
			});

			// Before unload warning
			this.$window.on("beforeunload", e => {
				if (this.hasChanges()) {
					e.preventDefault();
					e.returnValue = sitecraftAdmin.i18n.unsavedChanges || "You have unsaved changes.";
					return e.returnValue;
				}
			});
		},

		/**
		 * Handle individual item toggle
		 */
		handleItemToggle(e) {
			const $checkbox = $(e.target);
			const $item = $checkbox.closest(this.selectors.itemCard);

			if (!$item.length) return;

			const itemKey = $checkbox.data("key");
			const isPro = $item.hasClass("is-pro");
			const isUpcoming = $item.hasClass("is-upcoming");
			const isActive = $checkbox.is(":checked");

			// Prevent enabling Pro items without Pro plugin
			if (isPro && !sitecraftAdmin.isPro) {
				$checkbox.prop("checked", false);
				this.showNotification(sitecraftAdmin.i18n.proFeature, "warning", 3000);
				return;
			}

			// Prevent enabling upcoming items
			if (isUpcoming) {
				$checkbox.prop("checked", false);
				return;
			}

			this.updateItemStatus(itemKey, isActive);
			this.updateCategorySwitcher($item.data("group"));
			this.updateAllSwitchers();
			this.trackChanges();

			// Trigger item toggle event
			this.$doc.trigger("sitecraft:itemToggled", [itemKey, isActive]);

			// Schedule auto-save
			this.scheduleAutoSave();
		},

		/**
		 * Handle group toggle
		 */
		handleGroupToggle(e) {
			const $checkbox = $(e.target);
			const groupKey = $checkbox.data("group");
			const isActive = $checkbox.is(":checked");

			this.toggleGroup(groupKey, isActive);
			this.updateAllSwitchers();
			this.trackChanges();

			// Show bulk action feedback
			const $group = this.$tab.find(`${this.selectors.itemsGroup}[data-group="${groupKey}"]`);
			const enabledCount = $group.find(`${this.selectors.itemCard}.is-active`).length;

			// Schedule auto-save
			this.scheduleAutoSave();
		},

		/**
		 * Toggle all items in a group
		 */
		toggleGroup(groupKey, isActive) {
			const $group = this.$tab.find(`${this.selectors.itemsGroup}[data-group="${groupKey}"]`);

			if (!$group.length) {
				console.warn(`SiteCraft: Group ${groupKey} not found`);
				return;
			}

			$group.find(this.selectors.itemCard).each((index, item) => {
				const $item = $(item);
				const $checkbox = $item.find(this.selectors.itemToggle);

				if (!$checkbox.length) return;

				const isPro = $item.hasClass("is-pro");
				const isUpcoming = $item.hasClass("is-upcoming");

				// Skip Pro items if Pro plugin not active
				if (isPro && !sitecraftAdmin.isPro) return;
				if (isUpcoming) return;
				if ($checkbox.prop("disabled")) return;

				const currentState = $checkbox.is(":checked");
				if (currentState !== isActive) {
					$checkbox.prop("checked", isActive).trigger("change");
				}
			});

			this.updateCategorySwitcherText(groupKey);
		},

		/**
		 * Handle Enable All toggle
		 */
		handleEnableAllToggle(e) {
			const $checkbox = $(e.target);
			const isActive = $checkbox.is(":checked");

			// Update the main toggle immediately
			$checkbox.prop("checked", isActive).prop("indeterminate", false);

			this.toggleAllItems(isActive);
			this.updateAllSwitchers();
			this.trackChanges();

			// Show bulk action feedback
			const totalToggleable =
				this.$tab.find(`${this.selectors.itemCard}:not(.is-upcoming):not(.is-pro)`).length +
				(sitecraftAdmin.isPro ? this.$tab.find(`${this.selectors.itemCard}.is-pro`).length : 0);

			// Schedule auto-save
			this.scheduleAutoSave();
		},

		/**
		 * Toggle all items in current tab
		 */
		toggleAllItems(isActive) {
			this.$tab.find(this.selectors.itemCard).each((index, item) => {
				const $item = $(item);
				const $checkbox = $item.find(this.selectors.itemToggle);

				if (!$checkbox.length) return;

				const isPro = $item.hasClass("is-pro");
				const isUpcoming = $item.hasClass("is-upcoming");

				if (isPro && !sitecraftAdmin.isPro) return;
				if (isUpcoming) return;
				if ($checkbox.prop("disabled")) return;

				const currentState = $checkbox.is(":checked");
				if (currentState !== isActive) {
					$checkbox.prop("checked", isActive).trigger("change");
				}
			});

			// Update all group switchers
			this.$tab.find(this.selectors.groupToggle).each((index, checkbox) => {
				const $checkbox = $(checkbox);
				const groupKey = $checkbox.data("group");
				this.updateCategorySwitcherText(groupKey);
				this.updateCategorySwitcher(groupKey);
			});

			this.updateToggleAllText();
		},

		/**
		 * Update individual item status
		 */
		updateItemStatus(itemKey, isActive) {
			const $item = this.$tab.find(`${this.selectors.itemCard}[data-name="${itemKey}"]`);

			if ($item.length) {
				$item.toggleClass("is-active", isActive).attr("data-status", isActive ? "active" : "inactive");

				// Update ARIA attributes
				const $checkbox = $item.find(this.selectors.itemToggle);
				$checkbox.attr("aria-checked", isActive);
			}
		},

		/**
		 * Update category toggle state
		 */
		updateCategorySwitcher(groupKey) {
			const $group = this.$tab.find(`${this.selectors.itemsGroup}[data-group="${groupKey}"]`);

			if (!$group.length) return;

			const $groupCheckbox = $group.find(this.selectors.groupToggle);
			const $items = $group.find(`${this.selectors.itemCard}:not(.is-upcoming)`);

			let totalToggleable = 0;
			let activeToggleable = 0;

			$items.each((index, item) => {
				const $item = $(item);
				const isPro = $item.hasClass("is-pro");

				if (isPro && !sitecraftAdmin.isPro) return;

				totalToggleable++;
				if ($item.hasClass("is-active")) {
					activeToggleable++;
				}
			});

			if (totalToggleable === 0) {
				$groupCheckbox.prop("disabled", true);
				return;
			}

			$groupCheckbox.prop("disabled", false);

			// Set checked/indeterminate state
			if (activeToggleable === totalToggleable) {
				$groupCheckbox.prop("checked", true).prop("indeterminate", false).attr("aria-checked", "true");
			} else if (activeToggleable === 0) {
				$groupCheckbox.prop("checked", false).prop("indeterminate", false).attr("aria-checked", "false");
			} else {
				$groupCheckbox.prop("checked", false).prop("indeterminate", true).attr("aria-checked", "mixed");
			}

			this.updateCategorySwitcherText(groupKey);
		},

		/**
		 * Update all category switchers
		 */
		updateAllSwitchers() {
			const $allItems = this.$tab.find(`${this.selectors.itemCard}:not(.is-upcoming)`);
			const $enableAll = this.$tab.find(this.selectors.enableAllToggle);

			let totalToggleable = 0;
			let activeToggleable = 0;

			$allItems.each((index, item) => {
				const $item = $(item);
				const isPro = $item.hasClass("is-pro");

				if (isPro && !sitecraftAdmin.isPro) return;

				totalToggleable++;
				if ($item.hasClass("is-active")) {
					activeToggleable++;
				}
			});

			if (totalToggleable === 0) {
				$enableAll.prop("disabled", true);
				return;
			}

			$enableAll.prop("disabled", false);

			// Set enable all toggle state
			if (activeToggleable === totalToggleable) {
				$enableAll.prop("checked", true).prop("indeterminate", false).attr("aria-checked", "true");
			} else if (activeToggleable === 0) {
				$enableAll.prop("checked", false).prop("indeterminate", false).attr("aria-checked", "false");
			} else {
				$enableAll.prop("checked", false).prop("indeterminate", true).attr("aria-checked", "mixed");
			}

			this.updateToggleAllText();

			// Update all group switchers
			this.$tab.find(this.selectors.groupToggle).each((index, checkbox) => {
				const $checkbox = $(checkbox);
				const groupKey = $checkbox.data("group");
				this.updateCategorySwitcher(groupKey);
			});
		},

		/**
		 * Update category toggle label text
		 */
		updateCategorySwitcherText(groupKey) {
			const $group = this.$tab.find(`${this.selectors.itemsGroup}[data-group="${groupKey}"]`);
			const $checkbox = $group.find(this.selectors.groupToggle);
			const $label = $group.find(this.selectors.toggleLabel);

			if ($checkbox.is(":checked")) {
				$label.text($checkbox.data("label-disable") || sitecraftAdmin.i18n.disableAll || "Disable All");
			} else {
				$label.text($checkbox.data("label-enable") || sitecraftAdmin.i18n.enableAll || "Enable All");
			}
		},

		/**
		 * Update Enable All toggle label text
		 */
		updateToggleAllText() {
			const $enableAll = this.$tab.find(this.selectors.enableAllToggle);
			const $label = this.$tab.find(".sitecraft-toggle-all .sitecraft-toggle-label");

			if ($enableAll.is(":checked")) {
				$label.text($enableAll.data("label-disable") || sitecraftAdmin.i18n.disableAllItems || "Disable All Items");
			} else {
				$label.text($enableAll.data("label-enable") || sitecraftAdmin.i18n.enableAllItems || "Enable All Items");
			}
		},

		/**
		 * Track changes for unsaved warning
		 */
		captureOriginalState() {
			const activeItems = new Set();

			this.$tab.find(`${this.selectors.itemToggle}:checked`).each(function () {
				const key = $(this).data("key");
				if (key) activeItems.add(key);
			});

			this.state.originalState.set(this.state.currentTab, activeItems);
			this.state.hasChanges.set(this.state.currentTab, false);
		},

		/**
		 * Check if current tab has unsaved changes
		 */
		hasChanges() {
			const current = new Set();

			this.$tab.find(`${this.selectors.itemToggle}:checked`).each(function () {
				const key = $(this).data("key");
				if (key) current.add(key);
			});

			const original = this.state.originalState.get(this.state.currentTab) || new Set();

			// Compare sets
			if (original.size !== current.size) {
				this.state.hasChanges.set(this.state.currentTab, true);
				return true;
			}

			for (let item of original) {
				if (!current.has(item)) {
					this.state.hasChanges.set(this.state.currentTab, true);
					return true;
				}
			}

			this.state.hasChanges.set(this.state.currentTab, false);
			return false;
		},

		/**
		 * Track changes and update UI
		 */
		trackChanges() {
			const hasChanges = this.hasChanges();

			// Toggle save button state
			this.$saveBtn.prop("disabled", !hasChanges).toggleClass("has-changes", hasChanges);

			// Dispatch change event
			if (hasChanges) {
				this.$doc.trigger("sitecraft:changesDetected");
			}
		},

		/**
		 * Schedule auto-save
		 */
		scheduleAutoSave() {
			if (this.state.autoSaveTimer) {
				clearTimeout(this.state.autoSaveTimer);
			}

			this.state.autoSaveTimer = setTimeout(() => {
				if (this.hasChanges()) {
					this.showNotification(sitecraftAdmin.i18n.autoSavePrompt || "Unsaved changes. Save now?", "info", 8000, true);
				}
			}, 30000); // 30 seconds
		},

		/**
		 * Save items via AJAX
		 */
		saveItems() {
			if (!this.hasChanges()) {
				this.showNotification(sitecraftAdmin.i18n.noChanges || "No changes to save", "info", 2000);
				return;
			}

			this.showLoading();

			// Collect active items
			const activeItems = [];
			this.$tab.find(`${this.selectors.itemToggle}:checked`).each(function () {
				const key = $(this).data("key");
				if (key) activeItems.push(key);
			});

			this.$saveBtn
				.prop("disabled", true)
				.addClass("is-saving")
				.html(
					`<i class="sc-icon sci-save"></i> ${sitecraftAdmin.i18n.saving || "Saving..."} <span class="spinner is-active"></span>`
				);

			$.ajax({
				url: sitecraftAdmin.ajax_url,
				type: "POST",
				data: {
					action: "sitecraft_save_items",
					item_type: this.state.currentTab,
					items: activeItems,
					nonce: sitecraftAdmin.nonce,
				},
				success: response => {
					if (response.success) {
						this.captureOriginalState();
						this.trackChanges();
						this.showNotification(sitecraftAdmin.i18n.saved || "Settings saved successfully!", "success");

						// Refresh Elementor widgets if needed
						if (this.state.currentTab === "widgets") {
							this.refreshElementorWidgets();
						}

						this.$doc.trigger("sitecraft:itemsSaved", [activeItems]);
					} else {
						this.showNotification(response.data || sitecraftAdmin.i18n.error, "error");
					}
				},
				error: (xhr, status, error) => {
					console.error("SiteCraft: Save error", error);
					this.showNotification(sitecraftAdmin.i18n.networkError || "Network error. Please try again.", "error");
				},
				complete: () => {
					this.hideLoading();
					this.$saveBtn
						.prop("disabled", !this.hasChanges())
						.removeClass("is-saving")
						.html('<i class="sc-icon sci-save"></i> ' + (sitecraftAdmin.i18n.saveChanges || "Save Changes"));
				},
			});
		},

		/**
		 * Refresh Elementor widgets after saving
		 */
		refreshElementorWidgets() {
			// Check if Elementor is active
			if (typeof elementor === "undefined" && typeof elementorPro === "undefined") {
				return;
			}

			// Trigger Elementor refresh
			if (elementor && elementor.reloadPage) {
				elementor.reloadPage();
			} else {
				// Alternative: Clear cache and reload preview
				this.$doc.trigger("elementor:init");
			}
		},

		/**
		 * Show loading state
		 */
		showLoading() {
			this.state.isLoading = true;
			this.$tab.addClass("is-loading");

			if (!$(".sc-loading-overlay").length) {
				const $overlay = $('<div class="sc-loading-overlay"><span class="spinner is-active"></span></div>');
				this.$tab.append($overlay);
				$overlay.fadeIn(200);
			}

			this.$doc.trigger("sitecraft:loadingStart");
		},

		/**
		 * Hide loading state
		 */
		hideLoading() {
			this.state.isLoading = false;
			this.$tab.removeClass("is-loading");

			const $overlay = this.$tab.find(".sc-loading-overlay");
			$overlay.fadeOut(200, function () {
				$(this).remove();
			});

			this.$doc.trigger("sitecraft:loadingEnd");
		},

		/**
		 * Show floating notification
		 */
		showNotification(message, type = "info", duration = 3000) {
			// Remove existing notification if any
			$(".sitecraft-floating-notification").remove();

			// Create floating notification
			const $notification = $(`
        <div class="sitecraft-floating-notification sitecraft-notification-${type}" role="alert">
            <div class="sitecraft-notification-content">
                <span class="sitecraft-notification-icon dashicons 
                    ${
											type === "success"
												? "dashicons-yes-alt"
												: type === "error"
													? "dashicons-warning"
													: type === "warning"
														? "dashicons-flag"
														: "dashicons-info"
										}"></span>
                <span class="sitecraft-notification-message">${message}</span>
            </div>
            <button class="sitecraft-notification-close" aria-label="Close">&times;</button>
        </div>
    `);

			// Add to body for global positioning
			$("body").append($notification);

			// Auto dismiss
			if (duration > 0) {
				setTimeout(() => {
					$notification.remove();
				}, duration);
			}

			// Close button
			$notification.find(".sitecraft-notification-close").on("click", function () {
				$notification.remove();
			});

			return $notification;
		},

		/**
		 * Clear all notifications
		 */
		clearNotifications() {
			this.$tab.find(".sitecraft-notification").fadeOut(200, function () {
				$(this).remove();
			});
		},

		/**
		 * Initialize tooltips
		 */
		initTooltips() {
			this.$tab.find("[data-tooltip]").each(function () {
				const $this = $(this);
				const tooltip = $this.data("tooltip");

				$this.attr({
					"aria-label": tooltip,
					role: "tooltip",
				});
			});
		},

		/**
		 * Show "What's New" banner
		 */
		showWhatsNew() {
			const $newItems = this.$tab.find(`${this.selectors.itemCard}.is-new`);

			if ($newItems.length > 0 && !localStorage.getItem("sitecraft_whats_new_dismissed")) {
				const $banner = $(`
                    <div class="sitecraft-whats-new" role="complementary">
                        <div class="sitecraft-whats-new-content">
                            <span class="dashicons dashicons-megaphone"></span>
                            <strong>${$newItems.length} new ${$newItems.length === 1 ? "item" : "items"} available!</strong>
                            <span>Check out the latest additions to SiteCraft.</span>
                        </div>
                        <div class="sitecraft-whats-new-actions">
                            <button class="button button-primary" data-action="view-new">View New</button>
                            <button class="button-link" data-action="dismiss">Dismiss</button>
                        </div>
                    </div>
                `);

				this.$tab.prepend($banner);

				// View new items
				$banner.find('[data-action="view-new"]').on("click", () => {
					if (window.SiteCraftFilterManager) {
						window.SiteCraftFilterManager.filterNew();
					}
					$banner.fadeOut(200);
				});

				// Dismiss banner
				$banner.find('[data-action="dismiss"]').on("click", () => {
					localStorage.setItem("sitecraft_whats_new_dismissed", "true");
					$banner.fadeOut(200);
				});
			}
		},

		/**
		 * Destroy and clean up
		 */
		destroy() {
			// Clear timers
			if (this.state.autoSaveTimer) {
				clearTimeout(this.state.autoSaveTimer);
			}

			// Remove event listeners
			this.$doc.off("change", this.selectors.itemToggle);
			this.$doc.off("change", this.selectors.groupToggle);
			this.$doc.off("change", this.selectors.enableAllToggle);
			this.$doc.off("click", this.selectors.saveButton);
			this.$window.off("beforeunload");

			// Clear state
			this.state.originalState.clear();
			this.state.hasChanges.clear();
			this.state.initialized = false;

			// Remove loading overlay if exists
			this.$tab.find(".sc-loading-overlay").remove();

			this.$doc.trigger("sitecraft:toggleManager:destroyed");
		},
	};

	/**
	 * Filter Manager
	 * Handles search, category filtering, and type filtering
	 */
	const FilterManager = {
		selectors: {
			items: ".sitecraft-toggle-card",
			groupsWrap: ".sitecraft-category-groups",
			groups: ".sitecraft-category-group",
			tabs: ".sitecraft-filter-tab",
			search: ".sitecraft-search-input",
			type: ".sitecraft-filter-type",
			noResults: ".sc-no-results",
			searchWrap: ".sc_search_box",
		},

		state: {
			category: "all",
			type: "all",
			search: "",
			initComplete: false,
		},

		debounceTimer: null,

		/**
		 * Initialize Filter Manager
		 */
		init() {
			this.cacheElements();
			this.injectClearButton();
			this.loadFromUrl();
			this.bindEvents();
			this.applyFilters(true);

			this.state.initComplete = true;

			// Expose globally
			window.SiteCraftFilterManager = this;
		},

		/**
		 * Cache jQuery elements
		 */
		cacheElements() {
			this.$tab = $(".sitecraft-tab-content");
			this.$search = $(this.selectors.search);
			this.$type = $(this.selectors.type);
			this.$groups = $(this.selectors.groups);
		},

		/**
		 * Bind filter events
		 */
		bindEvents() {
			// Tab click
			$(document).off("click", this.selectors.tabs).on("click", this.selectors.tabs, this.handleTabClick.bind(this));

			// Type dropdown
			$(document)
				.off("change", this.selectors.type)
				.on("change", this.selectors.type, this.handleTypeChange.bind(this));

			// Debounced search
			$(document).off("input", this.selectors.search).on("input", this.selectors.search, this.handleSearch.bind(this));

			// Clear search
			$(document).off("click", ".sc-clear-search").on("click", ".sc-clear-search", this.resetFilters.bind(this));

			// Listen for tab changes
			$(document).on("sitecraft:tabChanged", (e, tabId) => {
				this.state.category = "all";
				this.state.type = "all";
				this.state.search = "";
				this.$search.val("");
				this.$type.val("all");
				this.updateActiveTab();
				this.updateUrl();
				this.applyFilters(true);
			});
		},

		/**
		 * Handle tab click
		 */
		handleTabClick(e) {
			e.preventDefault();

			this.state.category = $(e.currentTarget).data("filter");

			this.updateActiveTab();
			this.updateUrl();
			this.applyFilters();
		},

		/**
		 * Handle type filter change
		 */
		handleTypeChange(e) {
			this.state.type = e.currentTarget.value;

			this.updateUrl();
			this.applyFilters();
		},

		/**
		 * Handle search input with debounce
		 */
		handleSearch(e) {
			clearTimeout(this.debounceTimer);

			this.debounceTimer = setTimeout(() => {
				this.state.search = e.currentTarget.value.trim().toLowerCase();

				this.updateUrl();
				this.toggleClearButton();
				this.applyFilters();
			}, 300);
		},

		/**
		 * Apply all filters
		 */
		applyFilters(initial = false) {
			const { category, type, search } = this.state;

			requestAnimationFrame(() => {
				let hasResults = false;
				let visibleCount = 0;

				this.$groups.each((i, group) => {
					const $group = $(group);
					let groupVisible = false;

					$group.find(this.selectors.items).each((j, item) => {
						const $item = $(item);
						const itemCategory = $item.data("group");
						const itemType = $item.data("type");

						// ENHANCED SEARCH: Specifically using data-name, data-desc, data-keywords
						const searchableText = [
							$item.data("name") || "", // widget key
							$item.data("desc") || "", // description
							$item.data("keywords") || "", // keywords array as string
						]
							.join(" ")
							.toLowerCase();

						const matchCategory = category === "all" || itemCategory === category;
						const matchType = type === "all" || itemType === type;
						const matchSearch = !search || searchableText.includes(search);

						if (matchCategory && matchType && matchSearch) {
							$item.show();
							groupVisible = true;
							hasResults = true;
							visibleCount++;

							// Highlight search term if not initial load
							if (search && initial === false) {
								this.highlightSearchTerm($item, search);
							}
						} else {
							$item.hide();
							// Remove highlights when hidden
							// $item.find("mark").contents().unwrap();
						}
					});

					$group.toggle(groupVisible);
				});

				this.updateVisibleCounts(visibleCount);
				this.handleNoResults(hasResults);

				$(document).trigger("sitecraft:filtersApplied", [this.state, visibleCount]);
			});
		},

		/**
		 * Highlight search terms in item
		 */
		highlightSearchTerm($item, term) {
			if (!term || term.length < 2) return;

			$item.addClass("search-highlight");

			// const $title = $item.find(".sc_toggle_title .title");
			// const $desc = $item.find(".sc_toggle_desc");

			// Remove existing highlights
			// $title.html($title.html().replace(/<mark>|<\/mark>/g, ""));
			// $desc.html($desc.html().replace(/<mark>|<\/mark>/g, ""));

			// Escape regex special characters
			// const escapedTerm = term.replace(/[.*+?^${}()|[\]\\]/g, "\\$&");
			// const regex = new RegExp(`(${escapedTerm})`, "gi");

			// Add new highlights to title
			// if ($title.text().toLowerCase().includes(term)) {
			// 	$title.html($title.text().replace(regex, "<mark>$1</mark>"));
			// }

			// Add new highlights to description
			// if ($desc.text().toLowerCase().includes(term)) {
			// 	$desc.html($desc.text().replace(regex, "<mark>$1</mark>"));
			// }
		},

		/**
		 * Filter only new items
		 */
		filterNew() {
			this.state = {
				category: "all",
				type: "new",
				search: "",
			};

			this.$search.val("");
			this.$type.val("new");
			this.updateActiveTab();
			this.updateUrl();
			this.toggleClearButton();
			this.applyFilters();
		},

		/**
		 * Update visible counts in category headers
		 */
		updateVisibleCounts(visibleCount) {
			// Update total count in tab header
			const $totalStat = $(".ds-stat-total");
			if ($totalStat.length) {
				const total = $(this.selectors.items).length;
				const label = $totalStat.closest(".sitecraft-tab-content").data("tab") === "extensions" ? "Extensions" : "Widgets";
				$totalStat.html(`${visibleCount}/${total} ${label}`);
			}
		},

		/**
		 * Update URL with filter state
		 */
		updateUrl() {
			const currentParams = new URLSearchParams(window.location.search);
			const params = new URLSearchParams();

			// Preserve existing admin params
			const page = currentParams.get("page");
			const tab = currentParams.get("tab");

			if (page) params.set("page", page);
			if (tab) params.set("tab", tab);

			if (this.state.category !== "all") params.set("category", this.state.category);
			if (this.state.type !== "all") params.set("type", this.state.type);
			if (this.state.search) params.set("search", this.state.search);

			const newUrl = window.location.pathname + "?" + params.toString();
			window.history.replaceState({}, "", newUrl);
		},

		/**
		 * Load filter state from URL
		 */
		loadFromUrl() {
			const params = new URLSearchParams(window.location.search);

			this.state.category = params.get("category") || "all";
			this.state.type = params.get("type") || "all";
			this.state.search = params.get("search") || "";

			this.$search.val(this.state.search);
			this.$type.val(this.state.type);

			this.updateActiveTab();
			this.toggleClearButton();
		},

		/**
		 * Update active tab state
		 */
		updateActiveTab() {
			$(this.selectors.tabs).removeClass("active");
			$(`${this.selectors.tabs}[data-filter="${this.state.category}"]`).addClass("active");
		},

		/**
		 * Inject clear search button
		 */
		injectClearButton() {
			if ($(".sc-clear-search").length) return;

			const $clearBtn = $('<span class="sc-clear-search dashicons dashicons-no-alt" title="Clear search"></span>');
			$(this.selectors.searchWrap).append($clearBtn);
		},

		/**
		 * Toggle clear button visibility
		 */
		toggleClearButton() {
			const $clearBtn = $(".sc-clear-search");

			if (this.state.search) {
				$clearBtn.fadeIn(200);
			} else {
				$clearBtn.fadeOut(200);
			}
		},

		/**
		 * Reset all filters
		 */
		resetFilters() {
			this.state = {
				category: "all",
				type: "all",
				search: "",
			};

			this.$search.val("");
			this.$type.val("all");

			this.updateActiveTab();
			this.updateUrl();
			this.toggleClearButton();
			this.applyFilters();

			// Remove all highlights
			// $(this.selectors.items).find("mark").contents().unwrap();
		},

		/**
		 * Handle no results state
		 */
		handleNoResults(hasResults) {
			const $existingNoResults = $(this.selectors.noResults);

			if (!hasResults) {
				if (!$existingNoResults.length) {
					const $noResults = $(`
                        <div class="sc-no-results">
														<span class="sc_no_results_icon"><i class="sc-icon sci-search"></i></span>
                            <h4>${sitecraftAdmin.i18n.noResults || "No items found"}</h4>
                            <p>${sitecraftAdmin.i18n.tryDifferent || "Try different keywords or clear filters"}</p>
                            <button class="button sc-clear-search">
                                ${sitecraftAdmin.i18n.clearSearch || "Clear Filters"}
                            </button>
                        </div>
                    `);

					$(this.selectors.groupsWrap).after($noResults);
					$noResults.hide().fadeIn(200);
				}
			} else {
				$existingNoResults.fadeOut(200, function () {
					$(this).remove();
				});
			}
		},

		/**
		 * Destroy filter manager
		 */
		destroy() {
			clearTimeout(this.debounceTimer);
			$(document).off("click", this.selectors.tabs);
			$(document).off("change", this.selectors.type);
			$(document).off("input", this.selectors.search);
			$(document).off("click", ".sc-clear-search");

			this.state.initComplete = false;
		},
	};
	/**
	 * Initialize everything when DOM is ready
	 */
	$(document).ready(() => {
		// Check if we're on the SiteCraft admin page
		if ($(".sitecraft-tab-content").length) {
			// Initialize managers
			ToggleManager.init();
			FilterManager.init();

			// Log initialization
			if (window.console && sitecraftAdmin.debug) {
				console.log("SiteCraft: Admin initialized successfully");
			}
		}

		// nice select
		$("select").niceSelect();
	});

	/**
	 * Handle tab switching
	 */
	$(document).on("click", ".sitecraft-tab", function (e) {
		e.preventDefault();

		const tabId = $(this).data("tab");

		// Deactivate all tabs
		$(".sitecraft-tab").removeClass("active");
		$(".sitecraft-tab-content").removeClass("active");

		// Activate current tab
		$(this).addClass("active");
		$(`.sitecraft-tab-content[data-tab="${tabId}"]`).addClass("active");

		// Reinitialize managers for new tab
		if (ToggleManager.state.initialized) {
			ToggleManager.destroy();
			ToggleManager.init();
		}

		if (FilterManager.state.initComplete) {
			FilterManager.destroy();
			FilterManager.init();
		}

		// Trigger tab change event
		$(document).trigger("sitecraft:tabChanged", [tabId]);
	});

	// Expose managers globally
	window.SiteCraft = window.SiteCraft || {};
	window.SiteCraft.ToggleManager = ToggleManager;
	window.SiteCraft.FilterManager = FilterManager;
})(jQuery);
