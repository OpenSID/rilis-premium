/**
 * Letter request status page of the Lestari theme (Lacak Layanan).
 *
 * Sends the form to the status endpoint, which answers with a JSON:API document, and shows either the
 * result or the list of errors. Focus moves to whichever appears, so screen readers announce it at once.
 * The captcha can be used only once, so a new image is loaded after every attempt.
 */
(function () {
    "use strict";

    var root = document.querySelector("[data-lv-lacak]");
    if (!root || !window.fetch || !window.FormData) return;

    var formArea = root.querySelector("[data-lv-lacak-formulir]");
    var form = root.querySelector("[data-lv-lacak-form]");
    var submit = root.querySelector("[data-lv-lacak-kirim]");
    var errorBox = root.querySelector("[data-lv-lacak-galat]");
    var errorTitle = root.querySelector("[data-lv-lacak-galat-judul]");
    var errorList = root.querySelector("[data-lv-lacak-galat-daftar]");
    var result = root.querySelector("[data-lv-lacak-hasil]");
    var image = root.querySelector("[data-lv-lacak-captcha]");
    var captchaInput = form.querySelector("#lacak-captcha");
    var notes = root.querySelector("[data-lv-lacak-keterangan]");
    var captchaBase = image.getAttribute("src").split("?")[0];
    var submitLabel = submit.textContent;
    var fields = {
        kode: "lacak-kode",
        hp: "lacak-hp",
        captcha_code: "lacak-captcha",
    };

    var dateFormat = (function () {
        var options = {
            day: "numeric",
            month: "long",
            year: "numeric",
            hour: "2-digit",
            minute: "2-digit",
        };
        // Dates are shown in the village time zone, not the visitor's.
        try {
            return new Intl.DateTimeFormat(
                "id-ID",
                Object.assign({ timeZone: root.dataset.zonaWaktu }, options),
            );
        } catch (e) {
            return new Intl.DateTimeFormat("id-ID", options);
        }
    })();

    function formatDate(value) {
        if (!value) return "-";
        var date = new Date(value);
        return isNaN(date.getTime()) ? "-" : dateFormat.format(date);
    }

    function newCaptcha() {
        image.src = captchaBase + "?" + Date.now();
        captchaInput.value = "";
    }

    function clearErrors() {
        errorBox.hidden = true;
        errorTitle.textContent = "";
        errorList.textContent = "";
        Object.keys(fields).forEach(function (name) {
            var input = form.querySelector("#" + fields[name]);
            input.removeAttribute("aria-invalid");
            input.setAttribute("aria-describedby", fields[name] + "-bantuan");
            form.querySelector("#" + fields[name] + "-bantuan").hidden = false;
            var inline = form.querySelector(
                '[data-lv-lacak-galat-isian="' + name + '"]',
            );
            inline.hidden = true;
            inline.querySelector("[data-lv-lacak-galat-teks]").textContent = "";
        });
    }

    function addItem(message, input) {
        var item = document.createElement("li");
        if (input) {
            var link = document.createElement("a");
            link.href = "#" + input.id;
            link.textContent = message;
            link.addEventListener("click", function (event) {
                event.preventDefault();
                input.focus();
            });
            item.appendChild(link);
        } else {
            item.textContent = message;
        }
        errorList.appendChild(item);
    }

    // A field error is shown under its label and listed in the box above the form, and focus goes to the first wrong
    // field. An error that belongs to no field (request not found, too many attempts, connection) is shown in the box
    // only, and the box takes focus. Messages are only ever set as textContent, never as HTML.
    function showErrors(errors) {
        clearErrors();
        var firstInput = null;
        var general = [];

        Object.keys(errors).forEach(function (name) {
            var messages = [].concat(errors[name]);
            var input = fields[name] && form.querySelector("#" + fields[name]);
            if (!input) {
                general = general.concat(messages);
                return;
            }
            // The error takes the place of the field's hint, so the field is described by the error alone. A field may
            // carry a shorter wording for under the input, while the box above keeps the full sentence.
            var inline = form.querySelector(
                '[data-lv-lacak-galat-isian="' + name + '"]',
            );
            inline.querySelector("[data-lv-lacak-galat-teks]").textContent =
                inline.dataset.lvLacakGalatPendek || messages[0];
            inline.hidden = false;
            form.querySelector("#" + fields[name] + "-bantuan").hidden = true;
            input.setAttribute("aria-invalid", "true");
            input.setAttribute("aria-describedby", inline.id);
            messages.forEach(function (message) {
                addItem(message, input);
            });
            firstInput = firstInput || input;
        });

        if (!firstInput && !general.length) {
            general = ["Terjadi gangguan. Silakan coba lagi."];
        }

        if (firstInput) {
            errorBox.dataset.nada = "galat";
            errorTitle.textContent = "Periksa lagi isian berikut:";
            general.forEach(function (message) {
                addItem(message);
            });
        } else {
            errorBox.dataset.nada = "perhatian";
            general.forEach(function (message) {
                addItem(message);
            });
        }

        errorTitle.hidden = !errorTitle.textContent;
        errorBox.hidden = false;
        if (firstInput) firstInput.focus();
        else focusFromTop(errorBox);
    }

    // Browsers do not scroll to a focused element that is already partly visible, so on short screens its first lines
    // would stay above the screen. `scroll-margin-top` in the stylesheet leaves room for the sticky header.
    function focusFromTop(element) {
        element.focus({ preventScroll: true });
        element.scrollIntoView({ block: "start" });
    }

    // Marks each step as done, current or still to come. A cancelled request (step -1) has no position.
    function showSteps(current, tone) {
        var track = result.querySelector("[data-lv-lacak-tahap]");
        var items = track.querySelectorAll("li");
        track.hidden = current < 0;

        [].forEach.call(items, function (item, i) {
            var state =
                tone === "selesai" || i < current
                    ? "selesai"
                    : i === current
                      ? tone === "warn"
                          ? "perhatian"
                          : "sekarang"
                      : "nanti";
            item.dataset.keadaan = state;
            if (state === "sekarang" || state === "perhatian") {
                item.setAttribute("aria-current", "step");
            } else {
                item.removeAttribute("aria-current");
            }
            item.querySelector("[data-lv-lacak-tahap-status]").textContent = {
                selesai: " (selesai)",
                sekarang: " (tahap sekarang)",
                perhatian: " (perlu dilengkapi)",
                nanti: "",
            }[state];
        });
    }

    function showResult(entry) {
        var data = entry.attributes || {};
        var note = notes.content.querySelector(
            '[data-status="' + data.status + '"]',
        );
        var info = note
            ? note.dataset
            : { tahap: "0", nada: "proses", aksi: "" };
        var values = {
            status_label: data.status_label || "-",
            kode: entry.id,
            jenis_surat: data.jenis_surat || "-",
            tanggal_diajukan: formatDate(data.tanggal_diajukan),
            tanggal_diperbarui: formatDate(data.tanggal_diperbarui),
        };

        Object.keys(values).forEach(function (key) {
            result.querySelector(
                '[data-lv-lacak-isi="' + key + '"]',
            ).textContent = values[key];
        });
        result.dataset.nada = info.nada;
        showSteps(Number(info.tahap), info.nada);
        result.querySelector("[data-lv-lacak-catatan]").textContent = note
            ? note.textContent.trim()
            : "";
        [].forEach.call(
            result.querySelectorAll("[data-lv-lacak-aksi]"),
            function (block) {
                // The office block stays hidden when the village has no address or phone to show.
                block.hidden =
                    block.dataset.lvLacakAksi !== info.aksi ||
                    !block.textContent.trim();
            },
        );

        clearErrors();
        form.reset();
        formArea.hidden = true;
        result.hidden = false;
        focusFromTop(result);
    }

    // Statuses without field errors still get a message the visitor can act on.
    function errorsFor(status, body) {
        if (status === 422 && body && body.errors) return body.errors;
        if (status === 429)
            return {
                umum: [
                    "Terlalu banyak percobaan. Silakan tunggu 1 menit, lalu coba lagi.",
                ],
            };
        if (status === 419)
            return {
                umum: [
                    "Halaman sudah terlalu lama dibuka. Muat ulang halaman, lalu coba lagi.",
                ],
            };
        if (status === 404)
            return { umum: ["Layanan ini sedang tidak tersedia."] };
        return { umum: ["Terjadi gangguan. Silakan coba lagi."] };
    }

    function setBusy(busy) {
        submit.disabled = busy;
        submit.textContent = busy ? "Sedang mengecek…" : submitLabel;
        form.setAttribute("aria-busy", busy ? "true" : "false");
    }

    form.addEventListener("submit", function (event) {
        event.preventDefault();
        if (submit.disabled) return;
        setBusy(true);

        fetch(form.action, {
            method: "POST",
            body: new FormData(form),
            credentials: "same-origin",
            headers: {
                Accept: "application/vnd.api+json, application/json",
                "X-Requested-With": "XMLHttpRequest",
            },
        })
            .then(function (response) {
                return response
                    .json()
                    .catch(function () {
                        return null;
                    })
                    .then(function (body) {
                        if (response.ok && body && body.data)
                            showResult(body.data);
                        else showErrors(errorsFor(response.status, body));
                    });
            })
            .catch(function () {
                showErrors({
                    umum: [
                        "Tidak dapat terhubung. Periksa koneksi internet, lalu coba lagi.",
                    ],
                });
            })
            .then(function () {
                setBusy(false);
                newCaptcha();
            });
    });

    root.querySelector("[data-lv-lacak-captcha-ulang]").addEventListener(
        "click",
        function () {
            newCaptcha();
            captchaInput.focus();
        },
    );

    root.querySelector("[data-lv-lacak-ulang]").addEventListener(
        "click",
        function () {
            result.hidden = true;
            formArea.hidden = false;
            form.querySelector("#lacak-kode").focus();
        },
    );

    form.hidden = false;
})();
