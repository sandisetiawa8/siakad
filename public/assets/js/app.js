/* =============================================================================
   SIAKAD — Interaksi UI
   ============================================================================= */
(function () {
    "use strict";

    document.addEventListener("DOMContentLoaded", function () {
        initSidebar();
        initAutoDismissAlerts();
        initDeleteConfirmation();
        initPasswordToggle();
        initReportFilters();
    });

    function initSidebar() {
        var sidebar = document.getElementById("sidebar");
        var backdrop = document.getElementById("sidebarBackdrop");
        var toggle = document.getElementById("sidebarToggle");
        var close = document.getElementById("sidebarClose");

        if (!sidebar) {
            return;
        }

        function openSidebar() {
            sidebar.classList.add("show");
            if (backdrop) {
                backdrop.classList.add("show");
            }
            if (toggle) {
                toggle.setAttribute("aria-expanded", "true");
            }
            document.body.classList.add("sidebar-open");
        }

        function closeSidebar() {
            sidebar.classList.remove("show");
            if (backdrop) {
                backdrop.classList.remove("show");
            }
            if (toggle) {
                toggle.setAttribute("aria-expanded", "false");
            }
            document.body.classList.remove("sidebar-open");
        }

        if (toggle) {
            toggle.addEventListener("click", openSidebar);
        }
        if (close) {
            close.addEventListener("click", closeSidebar);
        }
        if (backdrop) {
            backdrop.addEventListener("click", closeSidebar);
        }

        document.addEventListener("keydown", function (event) {
            if (event.key === "Escape") {
                closeSidebar();
            }
        });
    }

    function initAutoDismissAlerts() {
        if (typeof bootstrap === "undefined") {
            return;
        }
        var alerts = document.querySelectorAll(".alert-auto-dismiss");
        Array.prototype.forEach.call(alerts, function (alertEl) {
            window.setTimeout(function () {
                if (!document.body.contains(alertEl)) {
                    return;
                }
                var instance = bootstrap.Alert.getOrCreateInstance(alertEl);
                instance.close();
            }, 7000);
        });
    }

    function initDeleteConfirmation() {
        var modalEl = document.getElementById("confirmDeleteModal");
        if (!modalEl || typeof bootstrap === "undefined") {
            return;
        }

        var modal = new bootstrap.Modal(modalEl);
        var pendingForm = null;
        var nameEl = document.getElementById("confirmDeleteName");
        var confirmBtn = document.getElementById("confirmDeleteBtn");

        var forms = document.querySelectorAll("form.form-delete");
        Array.prototype.forEach.call(forms, function (form) {
            form.addEventListener("submit", function (event) {
                if (form.dataset.confirmed === "1") {
                    return;
                }
                event.preventDefault();
                pendingForm = form;
                if (nameEl) {
                    nameEl.textContent = form.dataset.name || "data ini";
                }
                modal.show();
            });
        });

        if (confirmBtn) {
            confirmBtn.addEventListener("click", function () {
                if (!pendingForm) {
                    return;
                }
                pendingForm.dataset.confirmed = "1";
                modal.hide();
                if (typeof pendingForm.requestSubmit === "function") {
                    pendingForm.requestSubmit();
                } else {
                    pendingForm.submit();
                }
            });
        }

        modalEl.addEventListener("hidden.bs.modal", function () {
            pendingForm = null;
        });
    }

    function initPasswordToggle() {
        var buttons = document.querySelectorAll("[data-toggle-password]");
        Array.prototype.forEach.call(buttons, function (button) {
            button.addEventListener("click", function () {
                var selector = button.getAttribute("data-toggle-password");
                var input = document.querySelector(selector);
                if (!input) {
                    return;
                }
                var show = input.type === "password";
                input.type = show ? "text" : "password";
                var icon = button.querySelector("i");
                if (icon) {
                    icon.className = show ? "bi bi-eye-slash" : "bi bi-eye";
                }
                button.setAttribute("aria-label", show ? "Sembunyikan password" : "Tampilkan password");
            });
        });
    }

    function initReportFilters() {
        var select = document.getElementById("jenisLaporan");
        if (!select) {
            return;
        }

        var groups = document.querySelectorAll("[data-report-filter]");

        function sync() {
            var type = select.value;
            Array.prototype.forEach.call(groups, function (group) {
                var types = (group.getAttribute("data-report-filter") || "").split(",");
                var visible = types.indexOf(type) !== -1;
                group.classList.toggle("d-none", !visible);
            });
        }

        select.addEventListener("change", sync);
        sync();
    }
})();
