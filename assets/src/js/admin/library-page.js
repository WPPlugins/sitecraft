/**
 * SiteCraft - Custom Fonts and Custom Icons screens.
 */
($ => {
	"use strict";

	let previewCount = 0;

	// Ask before deleting.
	$(document).on("submit", "form[data-sc-confirm]", function (event) {
		if (!window.confirm(this.getAttribute("data-sc-confirm"))) {
			event.preventDefault();
		}
	});

	$(document).on("input", "[data-sc-preview-input]", function () {
		$("[data-sc-preview]").text(this.value);
	});

	$(document).on("input", "[data-sc-preview-size]", function () {
		$(".sc-library__variant [data-sc-preview]").css("font-size", `${this.value}px`);
	});

	// New variation card, starting at a weight that is not used yet.
	$(document).on("click", "[data-sc-add-variant]", () => {
		const used = $("[data-sc-variants] [data-sc-weight]").map((i, el) => el.value).get();
		const free = ["400", "700", "500", "600", "300", "800", "200", "900", "100"].find(w => !used.includes(w));

		addCard().find("[data-sc-weight]").val(free || "400");
	});

	$(document).on("click", "[data-sc-remove-variant]", function () {
		const $card = $(this).closest("[data-sc-variant]");
		const key = $card.attr("data-key");

		// A stored variation is deleted when the font is saved.
		if (key) {
			$("<input>", { type: "hidden", name: "deleted[]", value: key }).appendTo("[data-sc-font-form]");
		}
		$card.remove();
	});

	const FORMATS = ["woff2", "woff", "ttf", "otf"];
	const WEIGHTS = {
		thin: 100, hairline: 100, extralight: 200, ultralight: 200, light: 300, regular: 400, normal: 400,
		book: 400, roman: 400, medium: 500, semibold: 600, demibold: 600, extrabold: 800, ultrabold: 800,
		bold: 700, black: 900, heavy: 900,
	};
	// Weight and style words at the end of a file name, e.g. "Brand-SemiBoldItalic".
	const SUFFIX = /[-_ ]*(thin|hairline|extra[-_ ]?light|ultra[-_ ]?light|light|regular|normal|book|roman|medium|semi[-_ ]?bold|demi[-_ ]?bold|extra[-_ ]?bold|ultra[-_ ]?bold|bold|black|heavy|[1-9]00)?[-_ ]*(italic|oblique)?$/i;

	const readName = filename => {
		const base = filename.replace(/\.[^.]+$/, "").replace(/[-_ ]*(variable(font)?([-_ ]?wght)?|webfont)$/i, "");
		// The names this plugin gives its own uploads: "family-700-italic".
		const own = base.match(/^(.+?)-([1-9]00)-(normal|italic)(-\d+)?$/);

		if (own) {
			return { family: own[1].replace(/[-_]+/g, " "), weight: own[2], style: own[3] };
		}
		const match = base.match(SUFFIX);
		let [suffix, word = "", italic = ""] = match;

		// "Highlight" is a name, not a light weight: a word glued to the name must be capitalised.
		if (word && /^[a-z]/.test(suffix)) {
			[suffix, word] = [italic, ""];
		}

		const key = word.toLowerCase().replace(/[-_ ]/g, "");

		return {
			family: base.slice(0, base.length - suffix.length).replace(/[-_]+/g, " ").trim(),
			weight: String(WEIGHTS[key] || Number(key) || 400),
			style: italic ? "italic" : "normal",
		};
	};

	// Render a card's sample with a font that is not saved yet.
	const preview = ($card, source) => {
		if (!window.FontFace) {
			return;
		}

		const family = `sc-upload-${++previewCount}`;

		new FontFace(family, source).load()
			.then(face => {
				document.fonts.add(face);
				$card.find("[data-sc-preview]").css({ fontFamily: `"${family}"`, fontWeight: "normal", fontStyle: "normal" });
			})
			.catch(() => message(["That file does not look like a working font."]));
	};

	const extensionOf = file => file.name.split(".").pop().toLowerCase();

	const message = (lines) => {
		$("[data-sc-message]").empty().append(lines.map(line => $("<p>").text(line)));
	};

	const chosenFiles = () => $("[data-sc-input]").toArray().filter(input => input.files.length);

	const setFile = ($card, format, file) => {
		const input = $card.find(`[data-sc-slot="${format}"] [data-sc-input]`)[0];
		const transfer = new DataTransfer();

		transfer.items.add(file);
		input.files = transfer.files;
		$(input).trigger("change");
	};

	const addCard = () => {
		const $list = $("[data-sc-variants]");
		const index = Number($list.attr("data-next"));
		const html = $("[data-sc-variant-template]").html().replace(/__i__/g, index);
		const $card = $($.parseHTML(html.trim()));

		$list.attr("data-next", index + 1).append($card);
		$card.find("[data-sc-preview]").text($("[data-sc-preview-input]").val()).css("font-size", `${$("[data-sc-preview-size]").val()}px`);

		return $card;
	};

	// The card for a weight and style: an existing one, an untouched one, or a new one.
	const cardFor = (weight, style) => {
		const $cards = $("[data-sc-variants] [data-sc-variant]");
		let $card = $cards.filter((i, el) => $(el).find("[data-sc-weight]").val() === weight && $(el).find("[data-sc-style]").val() === style).first();

		if (!$card.length) {
			$card = $cards.filter((i, el) => !$(el).attr("data-key") && !$(el).find(".is-filled").length).first();
		}
		if (!$card.length) {
			$card = addCard();
		}

		$card.find("[data-sc-weight]").val(weight);
		$card.find("[data-sc-style]").val(style);

		return $card;
	};

	// Sort dropped files into variations. With a target card, they all go into that one.
	const addFiles = (fileList, $target) => {
		const $form = $("[data-sc-font-form]");
		const maxSize = Number($form.attr("data-max-size"));
		const skipped = [];
		let files = Array.from(fileList).filter(file => {
			const ok = FORMATS.includes(extensionOf(file)) && file.size <= maxSize;

			if (!ok) {
				skipped.push(file.name);
			}
			return ok;
		});
		const notes = skipped.length ? [`Skipped (wrong type or too large): ${skipped.join(", ")}`] : [];
		const $family = $("#sc-font-family");

		if (files.length && !$family.prop("readonly") && !$family.val()) {
			$family.val(readName(files[0].name).family);
		}

		// Over the server's file limit, keep only WOFF2 wherever a variation has it.
		if (files.length + chosenFiles().length > Number($form.attr("data-max-files"))) {
			const variationOf = file => {
				const { weight, style } = readName(file.name);
				return `${weight}-${style}`;
			};
			const withWoff2 = new Set(files.filter(file => extensionOf(file) === "woff2").map(variationOf));
			const before = files.length;

			files = files.filter(file => extensionOf(file) === "woff2" || !withWoff2.has(variationOf(file)));
			if (files.length < before) {
				notes.push("Too many files for one save, so only the WOFF2 versions were added. WOFF2 is enough for current browsers.");
			}
		}

		files.forEach(file => {
			const { weight, style } = readName(file.name);
			setFile($target || cardFor(weight, style), extensionOf(file), file);
		});
		message(notes);
	};

	// Show a file that is already in the Media Library in its slot.
	const setLibraryFile = ($card, format, attachment) => {
		const $slot = $card.find(`[data-sc-slot="${format}"]`);

		$slot.find("[data-sc-input]").val("");
		$slot.find("[data-sc-picked]").val(attachment.id).prop("disabled", false);
		$slot.find("[data-sc-removed]").prop("disabled", true);
		$slot.addClass("is-filled").find("[data-sc-file]").text(attachment.filename).attr("title", attachment.filename);

		preview($card, `url("${encodeURI(attachment.url)}")`);
	};

	$(document).on("click", "[data-sc-library]", function () {
		if (!window.wp || !wp.media) {
			return;
		}

		const format = this.getAttribute("data-format");
		const $card = $(this).closest("[data-sc-variant]");
		const frame = wp.media({
			title: this.getAttribute("data-title"),
			button: { text: this.getAttribute("data-button") },
			multiple: !format,
			library: {
				type: [
					"font/woff2", "font/woff", "font/ttf", "font/otf", "font/sfnt",
					"application/font-woff", "application/font-woff2", "application/x-font-woff",
					"application/x-font-ttf", "application/x-font-otf", "application/font-sfnt", "application/vnd.ms-opentype",
				],
			},
		});

		// WordPress refuses font uploads in this window, so only offer the library.
		frame.on("router:render:browse", router => router.unset("upload"));
		frame.on("open", () => frame.content.mode("browse"));

		frame.on("select", () => {
			const picked = frame.state().get("selection").toJSON();
			const $family = $("#sc-font-family");
			const wrong = [];

			picked.forEach(attachment => {
				const extension = extensionOf({ name: attachment.filename });
				const name = readName(attachment.filename);

				if (!FORMATS.includes(extension) || (format && extension !== format)) {
					wrong.push(attachment.filename);
					return;
				}
				if (!$family.prop("readonly") && !$family.val()) {
					$family.val(name.family);
				}
				setLibraryFile(format ? $card : cardFor(name.weight, name.style), extension, attachment);
			});

			message(wrong.length ? [`Not the right type of file: ${wrong.join(", ")}`] : []);
		});

		frame.open();
	});

	$(document).on("change", "[data-sc-bulk]", function () {
		addFiles(this.files);
		this.value = "";
	});

	$(document).on("dragover dragenter", "[data-sc-font-form]", event => {
		event.preventDefault();
		$(event.target).closest("[data-sc-dropzone], [data-sc-variant]").addClass("is-over");
	});

	$(document).on("dragleave drop", "[data-sc-dropzone], [data-sc-variant]", function (event) {
		if (event.type === "drop" || !this.contains(event.originalEvent.relatedTarget)) {
			$(this).removeClass("is-over");
		}
	});

	$(document).on("drop", "[data-sc-font-form]", event => {
		event.preventDefault();

		const $card = $(event.target).closest("[data-sc-variant]");
		addFiles(event.originalEvent.dataTransfer.files, $card.length ? $card : null);
	});

	// Show the chosen file, and preview it before it is uploaded.
	$(document).on("change", "[data-sc-input]", function () {
		const file = this.files[0];
		const $slot = $(this).closest("[data-sc-slot]");
		const $name = $slot.find("[data-sc-file]");

		if (!file) {
			return;
		}

		$name.text(file.name).attr("title", file.name);
		$slot.addClass("is-filled").find("[data-sc-removed], [data-sc-picked]").prop("disabled", true);

		file.arrayBuffer()
			.then(buffer => preview($(this).closest("[data-sc-variant]"), buffer))
			.catch(() => message([`${file.name} could not be read.`]));
	});

	// Undo a newly chosen file, or mark a stored one for removal on save.
	$(document).on("click", "[data-sc-clear]", function () {
		const $slot = $(this).closest("[data-sc-slot]");
		const $name = $slot.find("[data-sc-file]");
		const input = $slot.find("[data-sc-input]")[0];
		const stored = $slot.attr("data-stored");
		const $picked = $slot.find("[data-sc-picked]");
		const chosen = input.files.length > 0 || !$picked.prop("disabled");

		input.value = "";
		$picked.prop("disabled", true);

		const keep = chosen && stored;

		$name.text(keep ? stored : $name.attr("data-empty")).attr("title", keep ? stored : "");
		$slot.toggleClass("is-filled", Boolean(keep));
		$slot.find("[data-sc-removed]").prop("disabled", keep || !stored);
	});

	// Icon packs upload as soon as a zip is chosen or dropped.
	$(document).on("change", "[data-sc-zip]", function () {
		if (this.files.length) {
			this.form.requestSubmit();
		}
	});

	$(document).on("dragover dragenter", "[data-sc-zipzone]", function (event) {
		event.preventDefault();
		$(this).addClass("is-over");
	});

	$(document).on("dragleave", "[data-sc-zipzone]", function (event) {
		if (!this.contains(event.originalEvent.relatedTarget)) {
			$(this).removeClass("is-over");
		}
	});

	$(document).on("drop", "[data-sc-zipzone]", function (event) {
		event.preventDefault();

		const files = event.originalEvent.dataTransfer.files;
		const input = $(this).find("[data-sc-zip]")[0];

		$(this).removeClass("is-over");
		if (files.length) {
			input.files = files;
			$(input).trigger("change");
		}
	});

	$(document).on("input", "[data-sc-icon-search]", function () {
		const term = this.value.trim().toLowerCase();

		$(this).closest(".sc-library__pack").find(".sc-library__icons li").each((i, li) => {
			li.hidden = !li.getAttribute("data-name").includes(term);
		});
	});

	// Click an icon to copy its classes.
	$(document).on("click", "[data-sc-copy]", function () {
		const $label = $(this).find("span");
		const name = $(this).closest("li").attr("data-name");
		const field = $("<textarea>").val(this.getAttribute("data-sc-copy")).appendTo("body");

		// The clipboard API needs HTTPS, which local and some live sites lack.
		field[0].select();
		const copied = document.execCommand("copy");
		field.remove();

		if (copied) {
			$label.text($label.attr("data-copied"));
			setTimeout(() => $label.text(name), 1200);
		}
	});

	$(document).on("submit", "[data-sc-font-form]", function (event) {
		const files = chosenFiles();
		const total = files.reduce((sum, input) => sum + input.files[0].size, 0);
		const maxTotal = Number(this.getAttribute("data-max-total"));

		if (files.length > Number(this.getAttribute("data-max-files")) || (maxTotal && total > maxTotal)) {
			event.preventDefault();
			message(["That is more than the server accepts in one save. Remove some files, save, then add the rest."]);
			return;
		}

		// Empty file fields would count towards the server's file limit.
		$(this).find("input[type=file]").filter((i, el) => !el.files.length).prop("disabled", true);
	});
})(jQuery);
