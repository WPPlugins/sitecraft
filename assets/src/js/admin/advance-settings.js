/**
 * SiteCraft - Advanced Settings Manager
 * Works with your existing config pattern
 *
 * @package SiteCraft
 */

($ => {
	"use strict";

	const AdvancedSettings = {
		selectors: {
			settingsPage: ".sc-settings-page",
			settingCard: ".sc-setting-card",
			settingToggle: ".sitecraft-advanced-toggle",
			saveButton: ".sc-save-settings-btn",

			// New selectors for Import/Export
			exportSelectAll: "#export-select-all",
			exportCheckbox: ".export-checkbox",
			exportCount: ".sc-export-count",
			exportBtn: "#sc-export-btn",
			exportWidgets: "#export-widgets",
			exportExtensions: "#export-extensions",
			exportIntegrations: "#export-integrations",
			exportAdvanced: "#export-advanced",

			// Import selectors
			dropArea: "#sc-drop-area",
			fileInput: "#sc-import-file",
			browseFile: "#sc-browse-file",
			importCheckbox: ".import-checkbox",
			importBtn: "#sc-import-btn",
			cancelImport: "#sc-cancel-import",
			importOptions: "#sc-import-options",
			importActions: "#sc-import-actions",
			fileArea: "#sc-file-area",
			fileName: "#sc-file-name",
			fileSize: "#sc-file-size",

			// Reset selectors
			resetBtn: "#sc-reset-btn",
			confirmReset: "#confirm-reset",

			// Nonce
			nonceField: "#sitecraft_advanced_nonce",
		},

		state: {
			original: {},
			current: {},
			hasChanges: false,
			saving: false,
			importFile: null,
		},

		init() {
			this.cacheElements();
			this.captureOriginalState();
			this.bindEvents();
			this.updateSubmenuVisibility();
			this.initDragDrop();
			this.initExportSection();
		},

		cacheElements() {
			this.$container = $(this.selectors.settingsPage);
			this.$saveBtn = $(this.selectors.saveButton);
			this.$toggles = $(this.selectors.settingToggle);

			// Import/Export
			this.$exportBtn = $(this.selectors.exportBtn);
			this.$exportWidgets = $(this.selectors.exportWidgets);
			this.$exportExtensions = $(this.selectors.exportExtensions);
			this.$exportIntegrations = $(this.selectors.exportIntegrations);
			this.$exportAdvanced = $(this.selectors.exportAdvanced);

			this.$exportSelectAll = $(this.selectors.exportSelectAll);
			this.$exportCheckboxes = $(this.selectors.exportCheckbox);
			this.$exportCount = $(this.selectors.exportCount);

			// Import
			this.$dropArea = $(this.selectors.dropArea);
			this.$fileInput = $(this.selectors.fileInput);
			this.$browseFile = $(this.selectors.browseFile);
			this.$importBtn = $(this.selectors.importBtn);
			this.$cancelImport = $(this.selectors.cancelImport);
			this.$importOptions = $(this.selectors.importOptions);
			this.$importActions = $(this.selectors.importActions);
			this.$fileArea = $(this.selectors.fileArea);
			this.$fileName = $(this.selectors.fileName);
			this.$fileSize = $(this.selectors.fileSize);

			// Reset
			this.$resetBtn = $(this.selectors.resetBtn);
			this.$confirmReset = $(this.selectors.confirmReset);

			// Nonce
			this.$nonceField = $(this.selectors.nonceField);
		},

		captureOriginalState() {
			this.state.original = {};
			this.$toggles.each((i, el) => {
				const $el = $(el);
				const key = $el.data("setting");
				this.state.original[key] = $el.is(":checked");
				this.state.current[key] = $el.is(":checked");
			});
		},

		bindEvents() {
			// Toggle changes
			$(document).on("change", this.selectors.settingToggle, this.handleToggle.bind(this));

			// Save button
			$(document).on("click", this.selectors.saveButton, this.handleSave.bind(this));

			// Export
			$(this.selectors.exportSelectAll).on("change", this.handleSelectAll.bind(this));
			$(this.selectors.exportCheckbox).on("change", this.handleExportCheckboxChange.bind(this));

			this.$exportBtn.on("click", this.handleExport.bind(this));

			// Import
			this.$browseFile.on("click", e => {
				e.preventDefault();
				this.$fileInput.click();
			});

			$(this.selectors.importCheckbox).on("change", this.handleImportCheckboxChange.bind(this));
			this.$fileInput.on("change", this.handleFileSelect.bind(this));
			this.$importBtn.on("click", this.handleImport.bind(this));
			this.$cancelImport.on("click", this.cancelImport.bind(this));

			// Reset
			this.$confirmReset.on("change", this.toggleResetButton.bind(this));
			this.$resetBtn.on("click", this.handleReset.bind(this));

			// Ctrl+S save
			$(document).on("keydown", e => {
				if ((e.ctrlKey || e.metaKey) && e.key === "s" && this.$container.is(":visible")) {
					e.preventDefault();
					if (this.hasChanges()) {
						this.handleSave(e);
					}
				}
			});
		},

		handleToggle(e) {
			const $el = $(e.target);
			const key = $el.data("setting");
			const isEnabled = $el.is(":checked");

			// Update state
			this.state.current[key] = isEnabled;

			// Update card class
			$el.closest(this.selectors.settingCard).toggleClass("is-active", isEnabled);
			this.updateDependents(key, isEnabled);

			// Track changes
			this.trackChanges();
		},

		hasChanges() {
			let changed = false;

			this.$toggles.each((i, el) => {
				const $el = $(el);
				if ($el.prop("disabled")) return;

				const key = $el.data("setting");
				if (this.state.original[key] !== $el.is(":checked")) {
					changed = true;
				}
			});

			this.state.hasChanges = changed;
			this.$saveBtn.prop("disabled", !changed);

			return changed;
		},

		trackChanges() {
			this.hasChanges();
		},

		handleSave(e) {
			e.preventDefault();

			if (!this.hasChanges()) {
				this.showNotification("No changes to save", "info", 2000);
				return;
			}

			if (this.state.saving) return;
			this.state.saving = true;

			// Collect settings
			const settings = {};
			this.$toggles.each((i, el) => {
				const $el = $(el);
				if ($el.prop("disabled")) return;

				const key = $el.data("setting");
				settings[key] = $el.is(":checked");
			});

			// Update button state
			this.$saveBtn
				.prop("disabled", true)
				.addClass("is-saving")
				.html(`<i class="sc-icon sci-save"></i> Saving... <span class="spinner is-active"></span>`);

			// Send AJAX
			$.ajax({
				url: sitecraftAdmin.ajax_url || sitecraftAdmin.ajaxUrl,
				type: "POST",
				data: {
					action: "sitecraft_save_advanced_settings",
					settings: settings,
					nonce: sitecraftAdmin.nonce,
				},
				success: response => {
					if (response.success) {
						// Update original state
						this.state.original = { ...this.state.current };

						// Update submenus
						if (response.data.submenus) {
							this.updateSubmenuVisibility(response.data.submenus);
						}

						this.showNotification(response.data.message || "Settings saved!", "success");

						this.trackChanges();
					} else {
						this.showNotification(response.data.message || "Failed to save settings", "error");
						this.revertToOriginal();
					}
				},
				error: () => {
					this.showNotification("Network error. Please try again.", "error");
				},
				complete: () => {
					this.state.saving = false;
					this.$saveBtn
						.prop("disabled", !this.hasChanges())
						.removeClass("is-saving")
						.html('<i class="sc-icon sci-save"></i> Save Changes');
				},
			});
		},

		/**
		 * Show the settings that require this one only while it is on
		 */
		updateDependents(key, isEnabled) {
			$(`${this.selectors.settingCard}[data-requires="${key}"]`).toggle(isEnabled);
		},

		revertToOriginal() {
			this.$toggles.each((i, el) => {
				const $el = $(el);
				const key = $el.data("setting");
				const original = this.state.original[key];

				$el.prop("checked", original);
				$el.closest(this.selectors.settingCard).toggleClass("is-active", original);
				this.state.current[key] = original;
				this.updateDependents(key, original);
			});
		},

		updateSubmenuVisibility(submenus = null) {
			if (!submenus) {
				// Get from DOM
				submenus = {};
				$(`${this.selectors.settingCard}[data-has-submenu="true"]`).each((i, card) => {
					const $card = $(card);
					const $toggle = $card.find(this.selectors.settingToggle);
					const key = $card.data("setting");
					const slug = $card.data("submenu-slug");

					if (slug) {
						submenus[key] = {
							slug: slug,
							enabled: $toggle.is(":checked"),
						};
					}
				});
			}

			// Update submenu visibility
			Object.values(submenus).forEach(submenu => {
				const $menuItem = $(`#toplevel_page_sitecraft li a[href="admin.php?page=${submenu.slug}"]`).parent();

				if ($menuItem.length) {
					if (submenu.enabled) {
						$menuItem.show();
					} else {
						$menuItem.hide();
					}
				}
			});
		},

		/**
		 * Initialize drag & drop
		 */
		initDragDrop() {
			["dragenter", "dragover", "dragleave", "drop"].forEach(eventName => {
				this.$dropArea.on(eventName, e => {
					e.preventDefault();
					e.stopPropagation();
				});
			});

			this.$dropArea.on("dragover", () => {
				this.$dropArea.addClass("dragover");
			});

			this.$dropArea.on("dragleave", () => {
				this.$dropArea.removeClass("dragover");
			});

			this.$dropArea.on("drop", e => {
				this.$dropArea.removeClass("dragover");

				const files = e.originalEvent.dataTransfer.files;
				if (files.length > 0) {
					this.handleFiles(files[0]);
				}
			});
		},

		/**
		 * Handle file selection
		 */
		handleFileSelect(e) {
			const files = e.target.files;
			if (files.length > 0) {
				this.handleFiles(files[0]);

				// Update import button state
				this.updateImportButton();
			}
		},

		/**
		 * Handle files (drop or select)
		 */
		handleFiles(file) {
			if (file.type !== "application/json" && !file.name.endsWith(".json")) {
				this.showNotification("Please select a valid JSON file.", "error");
				return;
			}

			this.state.importFile = file;
			this.$fileName.text(file.name);
			this.$fileSize.text(this.formatFileSize(file.size));

			// Show import options
			this.$dropArea.hide();
			this.$fileArea.show();
			this.$importOptions.slideDown(200);
			this.$importActions.slideDown(200);

			// Read file
			const reader = new FileReader();
			reader.onload = e => {
				try {
					const data = JSON.parse(e.target.result);
					this.state.importData = data;
				} catch (error) {
					this.showNotification("Invalid JSON file.", "error");
					this.cancelImport();
				}
			};
			reader.readAsText(file);
		},

		/**
		 * Cancel import
		 */
		cancelImport() {
			this.state.importFile = null;
			this.state.importData = null;
			this.$fileInput.val("");
			this.$fileArea.hide();
			this.$fileName.text("");
			this.$fileSize.text("");
			this.$importOptions.slideUp(200);
			this.$importActions.slideUp(200);
			this.$dropArea.show();

			// Reset import button state
			this.$importBtn.prop("disabled", true);
		},

		/**
		 * Handle export
		 */
		handleExport() {
			// Check if at least one checkbox is checked
			if (!this.hasExportSelection()) {
				this.showNotification("Please select at least one option to export.", "warning");
				return;
			}

			const exportData = {
				export_widgets: this.$exportWidgets.is(":checked"),
				export_extensions: this.$exportExtensions.is(":checked"),
				export_integrations: this.$exportIntegrations.is(":checked"),
				export_advanced: this.$exportAdvanced.is(":checked"),
				nonce: sitecraftAdmin.nonce,
			};

			this.$exportBtn.prop("disabled", true).addClass("is-saving");
			this.$exportBtn.find(".sc-export-text").text("Exporting...");
			this.$exportBtn.find(".spinner").remove();
			this.$exportBtn.prepend('<span class="spinner is-active"></span>');
			this.$exportBtn.find(".sci-export").hide();

			$.ajax({
				url: sitecraftAdmin.ajax_url || sitecraftAdmin.ajaxUrl,
				type: "POST",
				data: {
					action: "sitecraft_export_settings",
					...exportData,
				},
				success: response => {
					if (response.success) {
						// Create download
						const dataStr = JSON.stringify(response.data.data, null, 2);
						const dataUri = "data:application/json;charset=utf-8," + encodeURIComponent(dataStr);

						const link = document.createElement("a");
						link.setAttribute("href", dataUri);
						link.setAttribute("download", response.data.filename);
						document.body.appendChild(link);
						link.click();
						document.body.removeChild(link);

						this.showNotification(response.data.message, "success");
					} else {
						this.showNotification(response.data.message, "error");
					}
				},
				error: () => {
					this.showNotification("Export failed. Please try again.", "error");
				},
				complete: () => {
					this.$exportBtn.prop("disabled", false);
					this.$exportBtn.removeClass("is-saving");
					this.$exportBtn.find(".sc-export-text").text("Export Settings");
					this.$exportBtn.find(".spinner").remove();
					this.$exportBtn.find(".sci-export").show();

					// Re-check button state
					this.toggleExportButton();
				},
			});
		},

		/**
		 * Check if any export option is selected
		 */
		hasExportSelection() {
			return (
				this.$exportWidgets.is(":checked") ||
				this.$exportExtensions.is(":checked") ||
				this.$exportIntegrations.is(":checked") ||
				this.$exportAdvanced.is(":checked")
			);
		},

		/**
		 * Update export button state and count
		 */
		updateExportButton() {
			const selectedCount = this.getSelectedCount();
			const hasSelection = selectedCount > 0;

			// Enable/disable button
			this.$exportBtn.prop("disabled", !hasSelection);

			// Update count badge
			let countText = "";
			if (hasSelection) {
				countText = `(${selectedCount} ${selectedCount === 1 ? "item" : "items"})`;
			}
			this.$exportBtn.find(".sc-export-count").text(countText);

			// Update button appearance
			if (hasSelection) {
				this.$exportBtn.removeClass("disabled");
			} else {
				this.$exportBtn.addClass("disabled");
			}
		},

		/**
		 * Get count of selected export options
		 */
		getSelectedCount() {
			let count = 0;
			if (this.$exportWidgets.is(":checked")) count++;
			if (this.$exportExtensions.is(":checked")) count++;
			if (this.$exportIntegrations.is(":checked")) count++;
			if (this.$exportAdvanced.is(":checked")) count++;
			return count;
		},

		/**
		 * Toggle export button based on selections
		 */
		toggleExportButton() {
			this.updateExportButton();
		},

		/**
		 * Initialize export section with default states
		 */
		initExportSection() {
			// Ensure all export checkboxes are checked by default
			$(this.selectors.exportCheckbox).prop("checked", false);
			$(this.selectors.exportSelectAll).prop("checked", false).prop("indeterminate", false);

			// Update button state
			this.toggleExportButton();
		},

		/**
		 * Handle Select All checkbox
		 */
		handleSelectAll(e) {
			const isChecked = $(e.target).is(":checked");

			// Check/uncheck all export checkboxes
			$(this.selectors.exportCheckbox).prop("checked", isChecked);

			// Update button state
			this.toggleExportButton();
		},

		/**
		 * Handle individual checkbox change
		 */
		handleExportCheckboxChange() {
			const allChecked = $(".export-checkbox:checked").length === $(this.selectors.exportCheckbox).length;
			const noneChecked = $(".export-checkbox:checked").length === 0;

			// Update Select All checkbox state
			if (allChecked) {
				$(this.selectors.exportSelectAll).prop("checked", true).prop("indeterminate", false);
			} else if (noneChecked) {
				$(this.selectors.exportSelectAll).prop("checked", false).prop("indeterminate", false);
			} else {
				$(this.selectors.exportSelectAll).prop("checked", false).prop("indeterminate", true);
			}

			// Update button state
			this.toggleExportButton();
		},

		/**
		 * Check if any import option is selected
		 */
		hasImportSelection() {
			return $(".import-checkbox:checked").length > 0;
		},

		/**
		 * Get count of selected import options
		 */
		getImportSelectedCount() {
			return $(".import-checkbox:checked").length;
		},

		/**
		 * Update import button state and count
		 */
		updateImportButton() {
			const selectedCount = this.getImportSelectedCount();
			const hasSelection = selectedCount > 0;

			// Enable/disable button
			this.$importBtn.prop("disabled", !hasSelection);

			// Update button appearance
			if (hasSelection) {
				this.$importBtn.removeClass("disabled");
			} else {
				this.$importBtn.addClass("disabled");
			}
		},

		/**
		 * Handle import checkbox change
		 */
		handleImportCheckboxChange() {
			this.updateImportButton();
		},

		/**
		 * Handle import
		 */
		handleImport() {
			if (!this.state.importData) {
				this.showNotification("No file selected.", "error");
				return;
			}

			const importData = {
				import_data: JSON.stringify(this.state.importData),
				import_widgets: $("#import-widgets").is(":checked"),
				import_extensions: $("#import-extensions").is(":checked"),
				import_integrations: $("#import-integrations").is(":checked"),
				import_advanced: $("#import-advanced").is(":checked"),
				nonce: sitecraftAdmin.nonce,
			};

			// Check if at least one option is selected
			if (
				!importData.import_widgets &&
				!importData.import_extensions &&
				!importData.import_integrations &&
				!importData.import_advanced
			) {
				this.showNotification("Please select at least one option to import.", "warning");
				return;
			}

			this.$importBtn.prop("disabled", true).addClass("is-saving");
			this.$importBtn.html('<span class="spinner is-active"></span> Importing...');

			$.ajax({
				url: sitecraftAdmin.ajax_url || sitecraftAdmin.ajaxUrl,
				type: "POST",
				data: {
					action: "sitecraft_import_settings",
					...importData,
				},
				success: response => {
					if (response.success) {
						this.showNotification(response.data.message, "success");

						// Reload page to show new settings
						setTimeout(() => {
							window.location.reload();
						}, 1500);
					} else {
						this.showNotification(response.data.message, "error");
					}
				},
				error: () => {
					this.showNotification("Import failed. Please try again.", "error");
				},
				complete: () => {
					this.$importBtn.prop("disabled", false).removeClass("is-saving");
					this.$importBtn.html('<i class="sc-icon sci-import"></i> Import Settings');
				},
			});
		},

		/**
		 *  Format file size in human-readable form
		 */
		formatFileSize(bytes) {
			const sizes = ["Bytes", "KB", "MB", "GB", "TB"];
			if (bytes === 0) return "0 Byte";
			const i = parseInt(Math.floor(Math.log(bytes) / Math.log(1024)), 10);
			return Math.round(bytes / Math.pow(1024, i), 2) + " " + sizes[i] + " ";
		},

		/**
		 * Toggle reset button based on checkbox
		 */
		toggleResetButton() {
			if (this.$confirmReset.is(":checked")) {
				this.$resetBtn.prop("disabled", false);
			} else {
				this.$resetBtn.prop("disabled", true);
			}
		},

		/**
		 * Handle reset
		 */
		handleReset() {
			if (!this.$confirmReset.is(":checked")) {
				this.showNotification("Please confirm the reset action.", "warning");
				return;
			}

			if (!confirm("Are you absolutely sure? This will reset ALL settings and cannot be undone.")) {
				return;
			}

			this.$resetBtn.prop("disabled", true).addClass("is-saving");
			this.$resetBtn.html('<span class="spinner is-active"></span> Resetting...');

			$.ajax({
				url: sitecraftAdmin.ajax_url || sitecraftAdmin.ajaxUrl,
				type: "POST",
				data: {
					action: "sitecraft_reset_settings",
					confirmed: true,
					nonce: sitecraftAdmin.nonce,
				},
				success: response => {
					if (response.success) {
						this.showNotification(response.data.message, "success");

						// Reload page to show default settings
						setTimeout(() => {
							window.location.reload();
						}, 1500);
					} else {
						this.showNotification(response.data.message, "error");
						this.$resetBtn.prop("disabled", false);
					}
				},
				error: () => {
					this.showNotification("Reset failed. Please try again.", "error");
				},
				complete: () => {
					this.$resetBtn.removeClass("is-saving");
					this.$resetBtn.html('<i class="sc-icon sci-rotate"></i> Reset All Settings');
				},
			});
		},

		showNotification(message, type = "info", duration = 3000) {
			// Remove existing
			$(".sitecraft-advanced-notification").remove();

			const $notification = $(`
                <div class="sitecraft-floating-notification sitecraft-advanced-notification sitecraft-notification-${type}">
                    <div class="sitecraft-notification-content">
                        <span class="sitecraft-notification-icon dashicons 
                            ${
															type === "success"
																? "dashicons-yes-alt"
																: type === "error"
																	? "dashicons-warning"
																	: "dashicons-info"
														}"></span>
                        <span class="sitecraft-notification-message">${message}</span>
                    </div>
                    <button class="sitecraft-notification-close">&times;</button>
                </div>
            `);

			$("body").append($notification);

			// Animate in
			$notification
				.css({ opacity: 0, transform: "translateX(30px)" })
				.animate({ opacity: 1, transform: "translateX(0)" }, 300);

			// Auto dismiss
			if (duration > 0) {
				setTimeout(() => {
					$notification.animate({ opacity: 0, transform: "translateX(30px)" }, 300, function () {
						$(this).remove();
					});
				}, duration);
			}

			// Close button
			$notification.find(".sitecraft-notification-close").on("click", function () {
				$notification.animate({ opacity: 0, transform: "translateX(30px)" }, 200, function () {
					$(this).remove();
				});
			});
		},
	};

	// Initialize
	$(document).ready(() => {
		if ($(".sc-settings-page").length) {
			AdvancedSettings.init();
			window.SiteCraftAdvancedSettings = AdvancedSettings;
		}
	});
})(jQuery);
