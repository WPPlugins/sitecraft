/**
 * SiteCraft - Post Type Builder screen.
 */
($ => {
	"use strict";

	const config = window.sitecraftPostTypes || { home: "/", icons: [], example: "sample" };

	// Switch a post type or taxonomy on or off.
	$(document).on("change", "[data-sc-pt-toggle]", function () {
		this.form.submit();
	});

	// Copy the exported PHP.
	$(document).on("click", "[data-sc-pt-copy]", function () {
		const field = document.querySelector("[data-sc-pt-code]");

		if (!field) {
			return;
		}

		field.select();

		if (navigator.clipboard && navigator.clipboard.writeText) {
			navigator.clipboard.writeText(field.value);
		} else {
			document.execCommand("copy");
		}

		const button = $(this);
		const label = button.text();

		button.text("✓");
		setTimeout(() => button.text(label), 1500);
	});

	const slugify = text =>
		String(text)
			.toLowerCase()
			.trim()
			.replace(/[^a-z0-9]+/g, "-")
			.replace(/^-+|-+$/g, "");

	// The same for a URL base, which may be nested, such as "shop/items".
	const slugPath = text =>
		String(text)
			.normalize("NFD")
			.replace(/[\u0300-\u036f]/g, "")
			.toLowerCase()
			.split("/")
			.map(part => part.replace(/[^\p{L}\p{N}_]+/gu, "-").replace(/^-+|-+$/g, ""))
			.filter(Boolean)
			.join("/");

	$(() => {
		const $form = $("[data-sc-pt-form]");

		if (!$form.length) {
			return;
		}

		const kind = $form.attr("data-sc-pt-form");
		const $tabs = $form.find("[data-sc-pt-tabs] button");
		const $panels = $form.find("[data-sc-panel]");

		$form.addClass("has-js");

		// ---- Tabs ----
		const show = name => {
			if (!$panels.filter(`[data-sc-panel="${name}"]`).length) {
				name = "general";
			}

			$tabs.removeClass("is-current").filter(`[data-tab="${name}"]`).addClass("is-current");
			$panels.removeClass("is-current").filter(`[data-sc-panel="${name}"]`).addClass("is-current");
		};

		$tabs.on("click", function () {
			const name = this.getAttribute("data-tab");

			show(name);
			window.history.replaceState(null, "", `#${name}`);
		});

		show(window.location.hash.replace("#", "") || "general");

		// A required field in a hidden tab would block the save without a word.
		$form[0].addEventListener(
			"invalid",
			event => {
				const panel = $(event.target).closest("[data-sc-panel]").attr("data-sc-panel");

				if (panel) {
					show(panel);
				}
			},
			true
		);

		// ---- Key from the names (new items only) ----
		const $key = $form.find("[data-sc-key]");
		const $singular = $form.find("[data-sc-singular]");
		const $plural = $form.find("[data-sc-plural]");
		const keyMax = kind === "taxonomy" ? 32 : 20;
		let keyTouched = !!$key.val();

		$key.on("input", () => {
			keyTouched = true;
		});

		$singular.on("input", function () {
			if (!keyTouched && !$key.prop("readonly")) {
				$key.val(slugify(this.value).replace(/-/g, "_").slice(0, keyMax)).trigger("input.preview");
				keyTouched = false;
			}
		});

		// ---- Menu icon picker ----
		const $icon = $form.find("[data-sc-icon]");
		const $grid = $form.find("[data-sc-icon-grid]");

		if ($icon.length) {
			config.icons.forEach(name => {
				$grid.append(
					$("<button>", { type: "button", class: "sc-pt__icon-option", "data-icon": `dashicons-${name}`, title: name }).append(
						$("<span>", { class: `dashicons dashicons-${name}` })
					)
				);
			});

			$form.find("[data-sc-icon-toggle]").on("click", () => {
				$grid.prop("hidden", !$grid.prop("hidden"));
			});

			$grid.on("click", "[data-icon]", function () {
				$icon.val(this.getAttribute("data-icon")).trigger("input");
				$grid.prop("hidden", true);
			});
		}

		// ---- Live preview ----
		const archiveBox = $form.find("[data-sc-archive]");

		// Placeholders of the Labels tab follow the names.
		const fillLabels = () => {
			const singular = String($singular.val() || "") || config.items[0];
			const plural = String($plural.val() || "") || config.items[1];

			$form.find("[data-sc-label]").each(function () {
				const template = (config.labels[kind] || {})[this.getAttribute("data-sc-label")];

				if (template) {
					this.placeholder = template.replace(/%([SPp])/g, (match, token) =>
						token === "S" ? singular : token === "P" ? plural : plural.toLowerCase()
					);
				}
			});
		};

		const update = () => {
			const key = String($key.val() || "");
			const chosen = $form.find("[data-sc-rewrite]:checked").val() || "key";
			const mode = config.pretty ? chosen : "none";
			const custom = slugPath($form.find("[data-sc-slug]").val() || "");
			const base = chosen === "custom" && custom ? custom : key.replace(/_/g, "-") || "slug";
			const front = $form.find('[name="pt[with_front]"]').prop("checked") ? config.front : "";
			const home = config.home;
			const example = config.example;
			const hasSingle = kind === "taxonomy" || $form.find('[name="pt[publicly_queryable]"]').prop("checked");

			$form.find("[data-sc-slug]").closest(".sc-pt__row").toggle(chosen === "custom");

			let single = mode === "none" ? `${home}?${key || "key"}=${example}` : `${home}${front}${base}/${example}/`;
			$form.find("[data-sc-preview-single]").text(hasSingle ? single : "—");

			fillLabels();

			if (kind === "post_type") {
				const hasArchive = archiveBox.prop("checked");
				const archiveSlug = slugPath($form.find("[data-sc-archive-slug]").val() || "");
				const archive = mode === "none" ? `${home}?post_type=${key || "key"}` : `${home}${front}${archiveSlug || base}/`;

				$form.find("[data-sc-archive-slug]").closest(".sc-pt__row").toggle(hasArchive);
				$form.find("[data-sc-preview-archive]").text(hasArchive ? archive : "—");
				$form.find("[data-sc-preview-menu]").text($plural.val() || "");
				$form.find("[data-sc-preview-icon]").attr("class", `dashicons ${$icon.val()}`);
				$form.find("[data-sc-icon-preview] .dashicons").attr("class", `dashicons ${$icon.val()}`);
			}
		};

		$form.on("input change input.preview", "input, select", update);
		update();
	});
})(jQuery);
