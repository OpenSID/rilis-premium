/**
 * Community directory page of the Lestari theme.
 *
 * The page only holds the frame: the entries come from the internal API given in
 * data-lv-direktori-api, in JSON:API form, one tab (kelompok or lembaga) per request. Searching
 * asks the API again for both tabs, so the tab counts and the "see results in the other tab"
 * hint always match the server, and "show more" loads the next page of the active tab. The
 * batch size and the list size that shows the search box come from data attributes, so they
 * are defined once in the view.
 */
(function () {
    "use strict";

    var root = document.querySelector("[data-lv-direktori]");
    if (!root || !window.fetch) return;

    var api = root.getAttribute("data-lv-direktori-api");
    var step = Number(root.getAttribute("data-lv-direktori-langkah")) || 12;
    var searchFrom =
        Number(root.getAttribute("data-lv-direktori-cari-min")) || 7;
    var loading = root.querySelector("[data-lv-direktori-memuat]");
    var failure = root.querySelector("[data-lv-direktori-galat]");
    var empty = root.querySelector("[data-lv-direktori-hampa]");
    var content = root.querySelector("[data-lv-direktori-isi]");
    var box = root.querySelector("[data-lv-direktori-cari]");
    var input = box.querySelector("input");
    var status = root.querySelector("[data-lv-direktori-status]");
    var template = root.querySelector("[data-lv-direktori-kartu]");
    var tabs = Array.prototype.slice.call(
        root.querySelectorAll('[role="tab"]'),
    );
    var panels = tabs.map(function (tab) {
        return document.getElementById(tab.getAttribute("aria-controls"));
    });
    var lists = tabs.map(function (tab) {
        return {
            type: tab.getAttribute("data-lv-direktori-tipe"),
            page: 0,
            total: 0,
        };
    });
    var query = "";
    // Every request round gets a number, so a slow answer to an older search never overwrites a newer one.
    var round = 0;
    var timer = null;

    function label(i) {
        return tabs[i].firstChild.textContent.trim();
    }

    function request(i, page) {
        var params = new URLSearchParams();
        params.set("filter[tipe]", lists[i].type);
        if (query) params.set("filter[search]", query);
        params.set("page[size]", String(step));
        params.set("page[number]", String(page));

        return fetch(
            api + (api.indexOf("?") === -1 ? "?" : "&") + params.toString(),
            {
                headers: {
                    Accept: "application/vnd.api+json, application/json",
                },
            },
        ).then(function (response) {
            if (!response.ok) throw new Error("HTTP " + response.status);
            return response.json();
        });
    }

    // Text from the API is only ever set as textContent or an attribute, never as HTML.
    function card(entry) {
        var item = template.content.firstElementChild.cloneNode(true);
        var data = entry.attributes || {};
        var logo = item.querySelector("img");
        var name = item.querySelector(".lv-direktori__nama");
        var leader = item.querySelector(".lv-direktori__ketua");

        if (data.logo) logo.src = data.logo;
        else logo.remove();

        if (data.url) {
            var link = document.createElement("a");
            link.href = data.url;
            link.textContent = data.nama || "";
            name.appendChild(link);
        } else {
            name.textContent = data.nama || "";
        }

        item.querySelector(".lv-direktori__kategori").textContent =
            data.kategori || "-";
        if (data.ketua) {
            leader.textContent = "Ketua: " + data.ketua;
            leader.hidden = false;
        }

        return item;
    }

    function shownText(i, shown) {
        return (
            "Menampilkan " +
            shown +
            " dari " +
            lists[i].total +
            " " +
            label(i).toLowerCase() +
            "."
        );
    }

    // Puts one API answer in its tab and returns the first new card.
    function fill(i, body, append) {
        var panel = panels[i];
        var list = panel.querySelector("[data-lv-direktori-daftar]");
        var meta = body.meta || {};
        var first = null;

        lists[i].total = Number(meta.total) || 0;
        lists[i].page = Number(meta.current_page) || 1;
        if (!append) list.textContent = "";

        (body.data || []).forEach(function (entry) {
            var item = card(entry);
            if (!first) first = item;
            list.appendChild(item);
        });

        var shown = list.children.length;
        var more = panel.querySelector("[data-lv-direktori-lagi]");
        more.hidden = shown >= lists[i].total;
        more.querySelector("[data-lv-direktori-info]").textContent = shownText(
            i,
            shown,
        );
        more.querySelector("button").textContent =
            "Tampilkan " + Math.min(step, lists[i].total - shown) + " lagi";

        tabs[i].querySelector(".lv-direktori__jumlah").textContent =
            lists[i].total;
        panel.querySelector("[data-lv-direktori-kosong]").hidden =
            lists[i].total > 0 || query !== "";

        return first;
    }

    // While searching, an empty tab points to the other tab when the match is there, because the visitor cannot see its cards.
    function hints() {
        panels.forEach(function (panel, i) {
            var none = panel.querySelector("[data-lv-direktori-nihil]");
            var hint = none.querySelector("[data-lv-direktori-saran]");
            none.hidden = !query || lists[i].total > 0;
            hint.textContent = "";

            var other = lists.findIndex(function (list, j) {
                return j !== i && list.total > 0;
            });
            hint.hidden = other === -1;
            if (other === -1) return;

            var button = document.createElement("button");
            button.type = "button";
            button.className = "lv-direktori__pindah";
            button.textContent =
                "Lihat " + lists[other].total + " hasil di " + label(other);
            button.addEventListener("click", function () {
                select(other);
                tabs[other].focus();
            });
            hint.appendChild(button);
        });
    }

    // Same behavior as the theme's shared tab script, which only reacts to clicks and arrow keys.
    function select(index) {
        tabs.forEach(function (tab, i) {
            tab.setAttribute("aria-selected", String(i === index));
            tab.tabIndex = i === index ? 0 : -1;
            panels[i].hidden = i !== index;
        });
    }

    // Loads the first page of both tabs. Resolves with false when a newer round has started.
    function loadAll() {
        var current = ++round;
        root.setAttribute("aria-busy", "true");

        return Promise.all(
            lists.map(function (list, i) {
                return request(i, 1);
            }),
        ).then(
            function (bodies) {
                if (current !== round) return false;
                root.removeAttribute("aria-busy");
                bodies.forEach(function (body, i) {
                    fill(i, body, false);
                });
                hints();
                return true;
            },
            function (error) {
                if (current === round) root.removeAttribute("aria-busy");
                throw error;
            },
        );
    }

    function start() {
        loading.hidden = false;
        failure.hidden = true;

        loadAll()
            .then(function (fresh) {
                if (!fresh) return;
                loading.hidden = true;
                var total = lists[0].total + lists[1].total;
                if (total === 0) {
                    empty.hidden = false;
                    return;
                }
                content.hidden = false;
                box.hidden = total < searchFrom;
                // Open the first tab that has entries, so a village with institutions only does not land on an empty tab.
                select(lists[0].total === 0 ? 1 : 0);
            })
            .catch(function () {
                loading.hidden = true;
                failure.hidden = false;
            });
    }

    failure.querySelector("button").addEventListener("click", start);

    input.addEventListener("input", function () {
        clearTimeout(timer);
        // Waiting for a short pause in typing keeps the server from getting one request per key press.
        timer = setTimeout(function () {
            query = input.value.trim();
            loadAll()
                .then(function (fresh) {
                    if (!fresh) return;
                    var total = lists[0].total + lists[1].total;
                    status.textContent = !query
                        ? ""
                        : total
                          ? total + " hasil ditemukan."
                          : "Tidak ada hasil.";
                })
                .catch(function () {
                    status.textContent = "Pencarian gagal. Silakan coba lagi.";
                });
        }, 300);
    });

    panels.forEach(function (panel, i) {
        var button = panel.querySelector("[data-lv-direktori-lagi] button");
        button.addEventListener("click", function () {
            var current = round;
            button.disabled = true;

            request(i, lists[i].page + 1)
                .then(function (body) {
                    if (current !== round) return;
                    var first = fill(i, body, true);
                    // Move focus to the first new card so keyboard and screen reader users continue from there
                    // instead of tabbing back through the whole list.
                    if (first) {
                        var target = first.querySelector("a");
                        if (!target) {
                            first.tabIndex = -1;
                            target = first;
                        }
                        target.focus();
                    }
                    status.textContent = shownText(
                        i,
                        panel.querySelector("[data-lv-direktori-daftar]")
                            .children.length,
                    );
                })
                .catch(function () {
                    status.textContent =
                        "Gagal memuat daftar berikutnya. Silakan coba lagi.";
                })
                .then(function () {
                    button.disabled = false;
                });
        });
    });

    start();
})();
