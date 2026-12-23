/**
 * Accessibility panel for the Lestari theme.
 *
 * Loaded without defer in the head, so the visitor's saved settings are applied to html before
 * the first paint and the page never flashes in its default look. The panel itself is wired up
 * once the document is parsed. The list of features is read from the panel buttons
 * (data-feature), so a feature is added by adding a button and its CSS, nothing here.
 *
 * Storage: features and the chosen side live in localStorage and survive visits. Hiding the
 * button lives in sessionStorage and ends with the tab, because phones have no CTRL+U to bring
 * it back.
 */
(function () {
    "use strict";

    var root = document.documentElement;
    var FEATURES_KEY = "lestari_a11y";
    var SIDE_KEY = "lestari_a11y_pos";
    var HIDE_KEY = "lestari_a11y_hide";
    // The reading mask band is about three lines tall and centred on the pointer.
    var MASK_BAND = 120;

    function featureClass(feature) {
        return "a11y-" + feature;
    }

    // Storage can throw (private mode, blocked cookies); the panel then simply does not remember.
    function read(storage, key) {
        try {
            return window[storage].getItem(key);
        } catch (e) {
            return null;
        }
    }

    function write(storage, key, value) {
        try {
            if (value === null) {
                window[storage].removeItem(key);
            } else {
                window[storage].setItem(key, value);
            }
        } catch (e) {}
    }

    function readSavedFeatures() {
        try {
            return JSON.parse(read("localStorage", FEATURES_KEY) || "{}") || {};
        } catch (e) {
            return {};
        }
    }

    var saved = readSavedFeatures();

    // Feature names come from storage, so only plain names become classes.
    Object.keys(saved).forEach(function (feature) {
        if (saved[feature] === true && /^[a-z-]+$/.test(feature)) {
            root.classList.add(featureClass(feature));
        }
    });

    function initPanel() {
        var trigger = document.getElementById("a11yTrigger");
        var panel = document.getElementById("a11yPanel");
        if (!trigger || !panel) return;

        var closeBtn = document.getElementById("a11yClose");
        var resetBtn = document.getElementById("a11yReset");
        var badge = document.getElementById("a11yBadge");
        var moveToggle = document.getElementById("a11yMoveToggle");
        var moveOptions = document.getElementById("a11yMoveOptions");
        var featureButtons = Array.prototype.slice.call(
            panel.querySelectorAll(".a11y-btn[data-feature]"),
        );

        function isOn(feature) {
            return root.classList.contains(featureClass(feature));
        }

        function syncButtons() {
            featureButtons.forEach(function (btn) {
                btn.setAttribute(
                    "aria-pressed",
                    isOn(btn.dataset.feature) ? "true" : "false",
                );
            });
        }

        function syncBadge() {
            if (!badge) return;
            badge.hidden = !featureButtons.some(function (btn) {
                return isOn(btn.dataset.feature);
            });
        }

        // Where the visitor was before the panel opened, see closePanel.
        var opener = null;

        function openPanel() {
            opener = document.activeElement;
            panel.hidden = false;
            requestAnimationFrame(function () {
                panel.classList.add("is-open");
            });
            trigger.setAttribute("aria-expanded", "true");
            if (closeBtn) closeBtn.focus();
        }

        function closePanel(keepFocus) {
            panel.classList.remove("is-open");
            panel.hidden = true;
            trigger.setAttribute("aria-expanded", "false");
            if (!keepFocus) restoreFocus();
        }

        // A hidden button cannot take focus. Keyboard visitors then return to where they were
        // before opening the panel, or to the main content when that was the button itself.
        function restoreFocus() {
            if (trigger.style.display !== "none") {
                trigger.focus();
                return;
            }
            var usable =
                opener &&
                opener !== trigger &&
                opener !== document.body &&
                opener.isConnected;
            var target = usable
                ? opener
                : document.getElementById("konten-utama");
            if (target) target.focus({ preventScroll: true });
        }

        function togglePanel() {
            if (panel.hidden) {
                openPanel();
            } else {
                closePanel();
            }
        }

        // The panel is announced as a modal dialog, so Tab and Shift+Tab wrap around its controls
        // instead of reaching the page behind it. Escape and the close button still leave it.
        function keepFocusInPanel(e) {
            var focusable = Array.prototype.filter.call(
                panel.querySelectorAll('button, input[type="radio"]:checked'),
                function (el) {
                    return el.offsetParent !== null;
                },
            );
            if (!focusable.length) return;
            var first = focusable[0];
            var last = focusable[focusable.length - 1];
            var inside = panel.contains(document.activeElement);
            if (e.shiftKey && (document.activeElement === first || !inside)) {
                e.preventDefault();
                last.focus();
            } else if (
                !e.shiftKey &&
                (document.activeElement === last || !inside)
            ) {
                e.preventDefault();
                first.focus();
            }
        }

        function moveMask(y) {
            if (!isOn("reading-mask")) return;
            var top = Math.max(0, y - MASK_BAND / 2);
            root.style.setProperty("--a11y-mask-top", top + "px");
            root.style.setProperty(
                "--a11y-mask-bottom",
                Math.max(0, window.innerHeight - top - MASK_BAND) + "px",
            );
        }

        function applyPosition(side, hide) {
            var right = side === "right";
            trigger.classList.toggle("is-right", right);
            panel.classList.toggle("is-right", right);
            trigger.style.display = hide ? "none" : "";
            if (hide && !panel.hidden) closePanel();
        }

        trigger.addEventListener("click", togglePanel);
        if (closeBtn) {
            closeBtn.addEventListener("click", function () {
                closePanel();
            });
        }

        // The open panel covers part of the header, so a click elsewhere (search, menu) closes it
        // without pulling focus away from what the visitor clicked.
        document.addEventListener("click", function (e) {
            if (
                !panel.hidden &&
                !panel.contains(e.target) &&
                !trigger.contains(e.target)
            ) {
                closePanel(true);
            }
        });

        document.addEventListener("keydown", function (e) {
            if (e.ctrlKey && (e.key === "u" || e.key === "U")) {
                e.preventDefault();
                togglePanel();
            }
            if (e.key === "Escape" && !panel.hidden) closePanel();
            if (e.key === "Tab" && !panel.hidden) keepFocusInPanel(e);
        });

        featureButtons.forEach(function (btn) {
            btn.addEventListener("click", function () {
                var feature = btn.dataset.feature;
                var on = root.classList.toggle(featureClass(feature));
                btn.setAttribute("aria-pressed", on ? "true" : "false");
                saved[feature] = on;
                write("localStorage", FEATURES_KEY, JSON.stringify(saved));
                syncBadge();
            });
        });

        if (resetBtn) {
            resetBtn.addEventListener("click", function () {
                featureButtons.forEach(function (btn) {
                    root.classList.remove(featureClass(btn.dataset.feature));
                });
                saved = {};
                write("localStorage", FEATURES_KEY, null);
                syncButtons();
                syncBadge();
            });
        }

        document.addEventListener(
            "pointermove",
            function (e) {
                moveMask(e.clientY);
            },
            { passive: true },
        );
        document.addEventListener(
            "touchmove",
            function (e) {
                if (e.touches.length) moveMask(e.touches[0].clientY);
            },
            { passive: true },
        );

        var side =
            read("localStorage", SIDE_KEY) === "right" ? "right" : "left";
        var hidden = read("sessionStorage", HIDE_KEY) === "1";

        if (moveToggle && moveOptions) {
            moveToggle.addEventListener("click", function () {
                var expanded =
                    moveToggle.getAttribute("aria-expanded") === "true";
                moveToggle.setAttribute(
                    "aria-expanded",
                    expanded ? "false" : "true",
                );
                moveOptions.hidden = expanded;
            });

            moveOptions
                .querySelectorAll('input[name="a11yPosition"]')
                .forEach(function (radio) {
                    radio.checked = radio.value === (hidden ? "hide" : side);
                });

            moveOptions.addEventListener("change", function (e) {
                var choice = e.target.value;
                if (choice === "hide") {
                    applyPosition(side, true);
                    write("sessionStorage", HIDE_KEY, "1");
                    return;
                }
                side = choice;
                applyPosition(side, false);
                write("localStorage", SIDE_KEY, side);
                write("sessionStorage", HIDE_KEY, null);
            });
        }

        syncButtons();
        syncBadge();
        applyPosition(side, hidden);
        moveMask(window.innerHeight / 2);
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initPanel);
    } else {
        initPanel();
    }
})();
