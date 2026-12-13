(function ($) {
	"use strict";

	var SiteCraftBuilder = {
		conditionIndex: 0,
		currentTemplateId: 0,
		needsReload: false,

		init: function init() {
			this.renderPopup();

			$("body.post-type-sc_theme_builder #wpcontent").on(
				"click",
				".sc-builder-action, .page-title-action, .row-title, .row-actions .edit > a",
				this.openPopup
			);

			$(document)
				.on("click", ".sc-builder-popup-overlay, .sc-builder-popup-close", this.closePopup)
				.on("click", ".sc-save-template", this.savePost)
				.on("click", ".sc-edit-elementor", this.redirectEditPage)
				.on("click", ".sc-add-condition", this.addCondition)
				.on("click", ".sc-remove-condition", this.removeCondition)
				.on("change", ".sc-condition-location", this.handleLocationChange)
				.on("change", "#sc-template-type", this.handleTypeChange);
		},

		getCurrentTabType: function getCurrentTabType() {
			var urlParams = new URLSearchParams(window.location.search);
			var templateType = urlParams.get("template_type");
			var typeMap = {
				header: "header",
				footer: "footer",
				archive: "archive",
				single: "single",
				block: "block",
			};
			return typeMap[templateType] || "";
		},

		renderPopup: function renderPopup() {
			var popupTmp = wp.template("sc-builder-popup");
			$("body").append(
				popupTmp({
					template_types: SiteCraftBuilderData.template_types,
					locations_hf: SiteCraftBuilderData.locations_hf,
					locations_archive: SiteCraftBuilderData.locations_archive,
					locations_single: SiteCraftBuilderData.locations_single,
					labels: SiteCraftBuilderData.labels,
				})
			);
		},

		openPopup: function openPopup(event) {
			event.preventDefault();
			var rowId = $(this).closest("tr").attr("id");
			var tmpId = rowId ? rowId.replace("post-", "") : null;
			var elementorEditlink = tmpId ? "post.php?post=" + tmpId + "&action=elementor" : null;
			var currentTabType = SiteCraftBuilder.getCurrentTabType();

			$(".sc-save-template").attr("data-tmpid", tmpId);
			$(".sc-edit-elementor").attr({
				"data-link": elementorEditlink,
				"data-tmpid": tmpId,
			});

			$("#sc-include-conditions, #sc-exclude-conditions").empty();
			SiteCraftBuilder.conditionIndex = 0;
			$(".sc-add-condition").prop("disabled", true).addClass("disabled");
			$(".sc-block-shortcode-field").addClass("hidden");
			$(".sc-conditions-wrapper").addClass("hidden");

			if (tmpId) {
				$.ajax({
					url: SiteCraftBuilderData.ajaxurl,
					data: {
						action: "sc_get_template",
						nonce: SiteCraftBuilderData.nonce,
						template_id: tmpId,
					},
					type: "POST",
					success: function success(response) {
						if (response.success) {
							$("#sc-template-title").val(response.data.title);
							$("#sc-template-type").val(response.data.type).trigger("change");

							var templateType = response.data.type;

							if (templateType === "block") {
								$(".sc-block-shortcode-field").removeClass("hidden");
								$(".sc-conditions-wrapper").addClass("hidden");
								$(".sc-add-condition").prop("disabled", true).addClass("disabled");
								SiteCraftBuilder.updateShortcode(tmpId);
							} else if (templateType) {
								$(".sc-block-shortcode-field").addClass("hidden");
								$(".sc-conditions-wrapper").removeClass("hidden");
								$(".sc-add-condition").prop("disabled", false).removeClass("disabled");
							}

							$(".sc-edit-elementor").removeClass("disabled").removeAttr("disabled");

							if (templateType !== "block" && response.data.conditions && response.data.conditions.length > 0) {
								$.each(response.data.conditions, function (i, condition) {
									var type = condition.type || "include";
									var $button = $('.sc-add-condition[data-type="' + type + '"]');
									if ($button.length) {
										SiteCraftBuilder.addCondition.call($button[0], null, condition);
									}
								});
							}
						}
					},
					complete: function complete() {
						$(".sc-builder-popup-area").addClass("open");
						setTimeout(function () {
							$("#sc-template-title").focus();
						}, 100);
					},
				});
			} else {
				$(".sc-edit-elementor").addClass("button disabled").attr("disabled", "disabled");

				if (currentTabType) {
					$("#sc-template-type").val(currentTabType).trigger("change");

					if (currentTabType === "block") {
						$(".sc-block-shortcode-field").removeClass("hidden");
						$("#sc-block-shortcode").val('[sitecraft_block id="SAVE_FIRST"]');
						$(".sc-conditions-wrapper").addClass("hidden");
					} else {
						$(".sc-block-shortcode-field").addClass("hidden");
						$(".sc-conditions-wrapper").removeClass("hidden");
						$(".sc-add-condition").prop("disabled", false).removeClass("disabled");
					}
				}

				$(".sc-builder-popup-area").addClass("open");
				setTimeout(function () {
					$("#sc-template-title").focus();
				}, 100);
			}
		},

		closePopup: function closePopup() {
			// Show saved changes in the template list.
			if (SiteCraftBuilder.needsReload) {
				SiteCraftBuilder.needsReload = false;
				window.location.reload();
			}

			$(".sc-builder-popup-area").removeClass("open");

			$(".sc-specific-select").each(function () {
				if ($(this).hasClass("select2-hidden-accessible")) {
					$(this).select2("destroy");
				}
			});

			$("#sc-template-title, #sc-template-type").val("");
			$(".sc-block-shortcode-field").addClass("hidden");
			$("#sc-block-shortcode").val("");
			$(".sc-conditions-wrapper").removeClass("hidden");
			$("#sc-include-conditions, #sc-exclude-conditions").empty();
			SiteCraftBuilder.conditionIndex = 0;
			$(".sc-add-condition").prop("disabled", true).addClass("disabled");
			$(".sc-save-template").removeAttr("data-tmpid");
			$(".sc-edit-elementor").addClass("button disabled").attr("disabled", "disabled").removeAttr("data-link");
		},

		addCondition: function addCondition(event, existingCondition) {
			if (event) event.preventDefault();

			var $button = $(this),
				conditionType = $button.data("type") || "include",
				index = SiteCraftBuilder.conditionIndex++,
				templateType = $("#sc-template-type").val(),
				locations = SiteCraftBuilder.getLocationsByType(templateType);

			var conditionTmp = wp.template("sc-condition-row");
			var conditionHtml = conditionTmp({
				index: index,
				type: conditionType,
				locations: locations,
			});

			var $targetList = conditionType === "include" ? $("#sc-include-conditions") : $("#sc-exclude-conditions");
			$targetList.append(conditionHtml);

			var $newRow = $targetList.find('[data-index="' + index + '"]');
			var $locationSelect = $newRow.find(".sc-condition-location");
			var $specificSelect = $newRow.find(".sc-specific-select");
			var $specificsContainer = $newRow.find(".sc-condition-specifics");

			if (existingCondition && existingCondition.location) {
				$locationSelect.val(existingCondition.location);

				if (existingCondition.specific_ids && existingCondition.specific_ids.length > 0) {
					$specificsContainer.removeClass("hidden");
					$specificSelect.empty();

					if (existingCondition.specific_ids_data) {
						$.each(existingCondition.specific_ids_data, function (id, label) {
							$specificSelect.append(new Option(label, id, true, true));
						});
					}

					if (existingCondition.location === "specific_terms") {
						SiteCraftBuilder.initTaxonomySelect($specificSelect);
					} else {
						SiteCraftBuilder.initSpecificSelect($specificSelect);
					}
				} else {
					$locationSelect.trigger("change");
					SiteCraftBuilder.initSpecificSelect($specificSelect);
				}
			} else {
				SiteCraftBuilder.initSpecificSelect($specificSelect);
			}
		},

		removeCondition: function removeCondition(event) {
			event.preventDefault();
			var $row = $(this).closest(".sc-condition-row");
			var $select = $row.find(".sc-specific-select");

			if ($select.hasClass("select2-hidden-accessible")) {
				$select.select2("destroy");
			}
			$row.remove();
		},

		handleLocationChange: function handleLocationChange(event) {
			var $select = $(this),
				$row = $select.closest(".sc-condition-row"),
				$specifics = $row.find(".sc-condition-specifics"),
				$specificSelect = $row.find(".sc-specific-select"),
				location = $select.val();

			if (location === "specific_posts") {
				$specifics.removeClass("hidden");
				if ($specificSelect.hasClass("select2-hidden-accessible")) {
					$specificSelect.select2("destroy");
				}
				SiteCraftBuilder.initSpecificSelect($specificSelect);
			} else if (location === "specific_terms") {
				$specifics.removeClass("hidden");
				if ($specificSelect.hasClass("select2-hidden-accessible")) {
					$specificSelect.select2("destroy");
				}
				SiteCraftBuilder.initTaxonomySelect($specificSelect);
			} else {
				$specifics.addClass("hidden");
				if ($specificSelect.hasClass("select2-hidden-accessible")) {
					$specificSelect.val(null).trigger("change");
				}
			}
		},

		handleTypeChange: function handleTypeChange(event) {
			var selectedType = $(this).val();

			$("#sc-include-conditions, #sc-exclude-conditions").empty();
			SiteCraftBuilder.conditionIndex = 0;

			if (selectedType === "block") {
				$(".sc-block-shortcode-field").removeClass("hidden");
				$(".sc-conditions-wrapper").addClass("hidden");
				$(".sc-add-condition").prop("disabled", true).addClass("disabled");

				var tmpId = $(".sc-save-template").attr("data-tmpid");
				SiteCraftBuilder.updateShortcode(tmpId);
			} else if (selectedType && selectedType !== "") {
				$(".sc-block-shortcode-field").addClass("hidden");
				$(".sc-conditions-wrapper").removeClass("hidden");
				$(".sc-add-condition").prop("disabled", false).removeClass("disabled");
			} else {
				$(".sc-block-shortcode-field").addClass("hidden");
				$(".sc-conditions-wrapper").removeClass("hidden");
				$(".sc-add-condition").prop("disabled", true).addClass("disabled");
			}
		},

		updateShortcode: function updateShortcode(templateId) {
			var shortcode = templateId ? '[sitecraft_block id="' + templateId + '"]' : '[sitecraft_block id="SAVE_FIRST"]';
			$("#sc-block-shortcode").val(shortcode);
		},

		getLocationsByType: function getLocationsByType(templateType) {
			switch (templateType) {
				case "archive":
					return SiteCraftBuilderData.locations_archive;
				case "single":
					return SiteCraftBuilderData.locations_single;
				default:
					return SiteCraftBuilderData.locations_hf;
			}
		},

		initSpecificSelect: function initSpecificSelect($element) {
			var currentValues = $element.val();

			if ($element.hasClass("select2-hidden-accessible")) {
				$element.select2("destroy");
			}

			$element.select2({
				ajax: {
					url: SiteCraftBuilderData.ajaxurl,
					dataType: "json",
					method: "post",
					delay: 250,
					data: function (params) {
						return {
							q: params.term,
							action: "sc_search_posts",
							nonce: SiteCraftBuilderData.nonce,
						};
					},
					processResults: function (data) {
						return { results: data };
					},
					cache: true,
				},
				minimumInputLength: 2,
				placeholder: "Type to search pages/posts...",
				allowClear: true,
				width: "100%",
				dropdownParent: $(".sc-builder-popup"),
			});

			if (currentValues && currentValues.length) {
				setTimeout(function () {
					$element.val(currentValues).trigger("change");
				}, 100);
			}
		},

		initTaxonomySelect: function initTaxonomySelect($element) {
			var currentValues = $element.val();

			if ($element.hasClass("select2-hidden-accessible")) {
				$element.select2("destroy");
			}

			$element.select2({
				ajax: {
					url: SiteCraftBuilderData.ajaxurl,
					dataType: "json",
					method: "post",
					delay: 250,
					data: function (params) {
						return {
							q: params.term,
							action: "sc_search_taxonomies",
							nonce: SiteCraftBuilderData.nonce,
						};
					},
					processResults: function (data) {
						return { results: data };
					},
					cache: true,
				},
				minimumInputLength: 2,
				placeholder: "Type to search categories, tags...",
				allowClear: true,
				width: "100%",
				dropdownParent: $(".sc-builder-popup"),
			});

			if (currentValues && currentValues.length) {
				setTimeout(function () {
					$element.val(currentValues).trigger("change");
				}, 100);
			}
		},

		loadSpecificOptionsFromData: function loadSpecificOptionsFromData($select, postData) {
			$select.empty();
			$.each(postData, function (id, title) {
				$select.append(new Option(title, id, true, true));
			});
			$select.trigger("change");
		},

		loadTaxonomyOptionsFromData: function loadTaxonomyOptionsFromData($select, taxonomyData) {
			$select.empty();
			$.each(taxonomyData, function (key, label) {
				$select.append(new Option(label, key, true, true));
			});
			$select.trigger("change");
		},

		savePost: function savePost(event) {
			var $this = $(this),
				tmpId = $this.attr("data-tmpid") || "",
				title = $("#sc-template-title").val(),
				tmpType = $("#sc-template-type").val();

			var conditions = [];

			if (tmpType !== "block") {
				$(".sc-condition-row").each(function () {
					var $row = $(this),
						conditionType = $row.data("type"),
						location = $row.find(".sc-condition-location").val(),
						$specificSelect = $row.find(".sc-specific-select"),
						specificIds = $specificSelect.val() || [];

					if (location) {
						var condition = { type: conditionType, location: location };
						if ((location === "specific_posts" || location === "specific_terms") && specificIds.length > 0) {
							condition.specific_ids =
								location === "specific_terms"
									? specificIds
									: specificIds.map(function (id) {
											return parseInt(id);
										});
						}
						conditions.push(condition);
					}
				});
			}

			if (!title) {
				alert("Please enter a template name");
				return;
			}

			if (!tmpType || tmpType === "") {
				alert("Please select a template type");
				return;
			}

			if (tmpType !== "block" && conditions.length === 0) {
				alert("Please add at least one display rule");
				return;
			}

			$.ajax({
				url: SiteCraftBuilderData.ajaxurl,
				data: {
					action: "sc_save_template",
					nonce: SiteCraftBuilderData.nonce,
					template_id: tmpId,
					title: title,
					template_type: tmpType,
					conditions: JSON.stringify(conditions),
				},
				type: "POST",
				beforeSend: function () {
					$this.text(SiteCraftBuilderData.labels.saving).addClass("updating-message");
				},
				success: function (data) {
					if (data.success) {
						SiteCraftBuilder.needsReload = true;
						if (!tmpId && data.data.id) {
							var elementorEditlink = "post.php?post=" + data.data.id + "&action=elementor";
							if (tmpType === "block") {
								SiteCraftBuilder.updateShortcode(data.data.id);
							}
							$(".sc-save-template").attr("data-tmpid", data.data.id);
							$(".sc-edit-elementor")
								.attr({
									"data-link": elementorEditlink,
									"data-tmpid": data.data.id,
								})
								.removeClass("disabled")
								.removeAttr("disabled");
						}
					} else {
						alert(data.data.message || "Error saving template");
					}
				},
				complete: function (xhr) {
					var labels = SiteCraftBuilderData.labels;
					var saved = xhr.responseJSON && xhr.responseJSON.success;

					$this.removeClass("updating-message").text(saved ? labels.saved : labels.save);
					if (saved) {
						setTimeout(function () {
							$this.text(labels.save);
						}, 1500);
					}
				},
				error: function () {
					alert("Error saving template. Please try again.");
					$this.removeClass("updating-message").text(SiteCraftBuilderData.labels.save);
				},
			});
		},

		redirectEditPage: function redirectEditPage(event) {
			event.preventDefault();
			var link = $(this).attr("data-link");
			if (link) {
				window.location.replace(SiteCraftBuilderData.adminURL + link);
			}
		},
	};

	SiteCraftBuilder.init();

	// Shortcode copy functionality
	$(document).on("click", ".sc-shortcode-copy", function (e) {
		e.preventDefault();
		var $this = $(this);
		var shortcode = $this.data("shortcode");

		// Create temporary textarea
		var $temp = $("<textarea>");
		$("body").append($temp);
		$temp.val(shortcode).select();

		try {
			// Copy to clipboard
			var success = document.execCommand("copy");

			if (success) {
				// Remove any existing feedback
				$this.siblings(".sc-copy-feedback").remove();

				// Create feedback element
				var $feedback = $(
					'<span class="sc-copy-feedback sc-copy-success">' +
						'<svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">' +
						'<path d="M20 6L9 17L4 12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>' +
						"</svg>" +
						" Copied!" +
						"</span>"
				);

				$this.after($feedback);

				// Add success class to button
				$this.addClass("sc-copied");

				// Animate
				$feedback
					.css({
						opacity: "0",
						transform: "translateY(-5px)",
					})
					.animate(
						{
							opacity: "1",
							transform: "translateY(0)",
						},
						200
					);

				// Remove feedback after 2 seconds
				setTimeout(function () {
					$feedback.fadeOut(300, function () {
						$(this).remove();
					});
					$this.removeClass("sc-copied");
				}, 2000);
			} else {
				throw new Error("Copy failed");
			}
		} catch (err) {
			console.error("Copy failed:", err);

			// Show error feedback
			var $errorFeedback = $(
				'<span class="sc-copy-feedback sc-copy-error">' +
					'<svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">' +
					'<path d="M18 6L6 18M6 6L18 18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>' +
					"</svg>" +
					" Press Ctrl+C to copy" +
					"</span>"
			);

			$this.after($errorFeedback);

			setTimeout(function () {
				$errorFeedback.fadeOut(300, function () {
					$(this).remove();
				});
			}, 3000);
		}

		$temp.remove();
	});
})(jQuery);
