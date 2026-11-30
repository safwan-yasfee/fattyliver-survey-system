(() => {
    "use strict";

    const $ = (selector, root = document) =>
        root.querySelector(selector);

    const $$ = (selector, root = document) =>
        [...root.querySelectorAll(selector)];

    // Language switch.
    const language = $("#suLanguage");

    function setLanguage(lang) {
        document.documentElement.lang = lang;

        $$("[data-en][data-bn]").forEach(element => {
            element.textContent = element.dataset[lang];
        });

        $$("[data-consent-language]").forEach(element => {
            element.hidden =
                element.dataset.consentLanguage !== lang;
        });

        if (language) {
            language.value = lang;
        }

        try {
            localStorage.setItem("study-ui-language", lang);
        } catch (_) {
            // Storage may be disabled.
        }
    }

    let savedLanguage = "en";

    try {
        savedLanguage =
            localStorage.getItem("study-ui-language") || "en";
    } catch (_) {}

    setLanguage(savedLanguage === "bn" ? "bn" : "en");

    language?.addEventListener("change", () => {
        setLanguage(language.value);
    });

    // Confirmation modal.
    let pendingForm = null;

    const modalNode = $("#suConfirm");

    const confirmModal = modalNode && window.bootstrap
        ? bootstrap.Modal.getOrCreateInstance(modalNode)
        : null;

    $$("form[data-confirm]").forEach(form => {
        form.addEventListener("submit", event => {
            if (form.dataset.confirmed === "yes") {
                delete form.dataset.confirmed;
                return;
            }

            event.preventDefault();

            if (confirmModal) {
                pendingForm = form;
                $("#suConfirmText").textContent =
                    form.dataset.confirm;

                confirmModal.show();
            } else if (window.confirm(form.dataset.confirm)) {
                form.dataset.confirmed = "yes";
                form.requestSubmit();
            }
        });
    });

    $("#suConfirmYes")?.addEventListener("click", () => {
        const form = pendingForm;
        pendingForm = null;

        confirmModal?.hide();

        if (form) {
            form.dataset.confirmed = "yes";
            form.requestSubmit();
        }
    });

    // Keep account switches at their saved state until submission succeeds.
    $$("[data-submit-switch]").forEach(input => {
        input.addEventListener("change", () => {
            input.checked = !input.checked;
            input.form.requestSubmit();
        });
    });

    // Submit spinner.
    $$("form").forEach(form => {
        form.addEventListener("submit", event => {
            if (event.defaultPrevented || !form.checkValidity()) {
                return;
            }

            const button = event.submitter;

            if (button && button.type === "submit") {
                button.dataset.originalHtml = button.innerHTML;
                button.disabled = true;

                button.innerHTML =
                    '<span class="spinner-border spinner-border-sm" ' +
                    'aria-hidden="true"></span> Saving…';
            }
        });
    });

    window.addEventListener("pageshow", () => {
        $$("[data-original-html]").forEach(button => {
            button.innerHTML = button.dataset.originalHtml;
            button.disabled = false;
            delete button.dataset.originalHtml;
        });
    });

    // Templates append rather than overwrite advice.
    $$("[data-template]").forEach(button => {
        button.addEventListener("click", () => {
            const input = document.getElementById(
                button.dataset.target
            );

            if (!input) {
                return;
            }

            input.value +=
                (input.value.trim() ? "\n\n" : "") +
                button.dataset.template;

            input.dispatchEvent(
                new Event("input", { bubbles: true })
            );

            input.focus();
        });
    });

    // Score visit selection.
    $$("[data-score-tab]").forEach(button => {
        button.addEventListener("click", () => {
            $$("[data-score-tab]").forEach(other => {
                const active = other === button;

                other.classList.toggle("active", active);
                other.setAttribute(
                    "aria-pressed",
                    String(active)
                );
            });

            $$("[data-score-panel]").forEach(panel => {
                panel.hidden =
                    panel.dataset.scorePanel !==
                    button.dataset.scoreTab;
            });
        });
    });

    // Approved consent version selection.
    const version = $("#consentVersion");

    function updateConsentVersion(resetAgreement = false) {
        $$("[data-consent-version]").forEach(element => {
            element.hidden =
                element.dataset.consentVersion !== version?.value;
        });

        const placeholder = $("#consentPlaceholder");

        if (placeholder) {
            placeholder.hidden = !!version?.value;
        }

        const agreement = $("#consentAgree");

        if (agreement) {
            agreement.disabled = !version?.value;

            if (resetAgreement) {
                agreement.checked = false;
            }
        }
    }

    version?.addEventListener("change", () => {
        updateConsentVersion(true);
    });

    updateConsentVersion();

    // Print after fonts are ready.
    $$("[data-print]").forEach(button => {
        button.addEventListener("click", async () => {
            if (document.fonts) {
                await document.fonts.ready;
            }

            window.print();
        });
    });

    if (window.bootstrap) {
        $$('[data-bs-toggle="tooltip"]').forEach(element => {
            new bootstrap.Tooltip(element);
        });
    }

    // Shared Chart.js renderer.
    const json = $("#suSeries");

    if (!json) {
        return;
    }

    const series = JSON.parse(json.textContent);

    const colors = {
        alt: "#267aab",
        ast: "#218b85",
        fib4: "#267aab",
        apri: "#218b85",
        nfs: "#7c76a3"
    };

    $$("[data-su-chart]").forEach(canvas => {
        if (!window.Chart) {
            const message = document.createElement("p");

            message.textContent =
                "Chart unavailable. Recorded values are shown in the table.";

            canvas.replaceWith(message);
            return;
        }

        const key = canvas.dataset.suChart;
        const keys = key === "labs" ? ["alt", "ast"] : [key];

        const hasData = keys.some(name =>
            series[name]?.some(value => value !== null)
        );

        if (!hasData) {
            const message = document.createElement("p");

            message.className = "su-chart-empty";
            message.textContent =
                "No compatible results recorded yet.";

            canvas.replaceWith(message);
            return;
        }

        new Chart(canvas, {
            type: "line",

            data: {
                labels: series.labels,

                datasets: keys.map(name => ({
                    label: name.toUpperCase(),
                    data: series[name],
                    borderColor: colors[name],
                    backgroundColor: colors[name],
                    tension: 0,
                    spanGaps: false,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    borderWidth: 2
                }))
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: false,

                plugins: {
                    legend: {
                        display: key === "labs",
                        position: "bottom",

                        labels: {
                            usePointStyle: true,
                            padding: 22
                        }
                    }
                },

                scales: {
                    y: {
                        beginAtZero: key === "labs",

                        title: {
                            display: key === "labs",
                            text: "U/L"
                        },

                        grid: {
                            color: "#edf1f5"
                        }
                    },

                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    });
})();