/**
 * DataTable Sidebar Toggle Fix
 * -----------------------------
 * Centralized solution that recalculates ALL DataTable column widths
 * whenever the sidebar toggles, the window resizes, or AJAX reloads finish.
 *
 * Supports: jQuery DataTables (with or without Responsive extension),
 *           simple-datatables.
 *
 * Load order: after jQuery + DataTables JS, before page-level scripts.
 */
(function () {
    'use strict';

    /* ── Throttle utility ─────────────────────────────────────────── */
    const THROTTLE_MS = 150;
    let _lastCall = 0;
    function throttledAdjust() {
        const now = Date.now();
        if (now - _lastCall < THROTTLE_MS) return;
        _lastCall = now;
        adjustAllDataTables();
    }

    /* ── Core: adjust every DataTable on the page ─────────────────── */
    function adjustAllDataTables() {
        // ── jQuery DataTables ────────────────────────────────────────
        if (typeof jQuery !== 'undefined' && jQuery.fn && jQuery.fn.dataTable) {
            try {
                // Get ALL DataTable instances (visible or not)
                const tables = jQuery.fn.dataTable.tables({ api: true });

                // columns.adjust() — safe on every DataTable
                tables.columns.adjust();

                // responsive.recalc() — ONLY if Responsive extension is loaded
                if (typeof tables.responsive === 'function') {
                    tables.responsive.recalc();
                }

                // Redraw without resetting pagination
                tables.draw(false);
            } catch (e) {
                // Silent — table may not be fully initialized yet
            }

            // Also handle individual tables that may have been missed
            jQuery('table.dataTable').each(function () {
                try {
                    const dt = jQuery(this).DataTable();
                    if (dt && typeof dt.columns === 'function') {
                        dt.columns.adjust();
                        if (dt.responsive && typeof dt.responsive.recalc === 'function') {
                            dt.responsive.recalc();
                        }
                    }
                } catch (e) { /* ignore */ }
            });
        }

        // ── simple-datatables ────────────────────────────────────────
        if (typeof simpleDatatables !== 'undefined' || typeof SimpleDataTable !== 'undefined') {
            // simple-datatables handles resize internally, no action needed
        }
    }

    /* ── Expose globally so other scripts can call it ──────────────── */
    window.adjustAllDataTables = adjustAllDataTables;

    /* ── Sidebar toggle hook ───────────────────────────────────────── */
    // Intercept Alpine store's toggleSidebar to fire adjustment
    // AFTER the CSS transition completes (300ms duration + 50ms buffer).
    const SIDEBAR_TRANSITION_MS = 350;

    function hookSidebarToggle() {
        if (typeof Alpine === 'undefined' || !Alpine.store || !Alpine.store('app')) {
            // Alpine not ready yet — retry
            setTimeout(hookSidebarToggle, 100);
            return;
        }

        const store = Alpine.store('app');
        const originalToggle = store.toggleSidebar.bind(store);

        store.toggleSidebar = function () {
            originalToggle();
            // Wait for CSS transition to finish before recalculating
            setTimeout(throttledAdjust, SIDEBAR_TRANSITION_MS);
        };
    }

    // Start hooking when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', hookSidebarToggle);
    } else {
        hookSidebarToggle();
    }

    // Also try on Alpine init (backup)
    document.addEventListener('alpine:init', function () {
        setTimeout(hookSidebarToggle, 50);
    });

    /* ── Window resize listener ─────────────────────────────────────── */
    let resizeTimer;
    window.addEventListener('resize', function () {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(throttledAdjust, 200);
    });

    /* ── AJAX reload listener ───────────────────────────────────────── */
    // After any jQuery AJAX call completes, give DataTables a moment
    // to process the new data, then adjust.
    if (typeof jQuery !== 'undefined') {
        jQuery(document).ajaxComplete(function () {
            setTimeout(throttledAdjust, 100);
        });
    }

    /* ── MutationObserver: catch dynamically created DataTables ─────── */
    if (typeof MutationObserver !== 'undefined') {
        const observer = new MutationObserver(function (mutations) {
            let shouldAdjust = false;
            for (const m of mutations) {
                for (const node of m.addedNodes) {
                    if (node.nodeType === 1 && node.tagName === 'TABLE') {
                        shouldAdjust = true;
                        break;
                    }
                }
                if (shouldAdjust) break;
            }
            if (shouldAdjust) {
                setTimeout(adjustAllDataTables, 250);
            }
        });

        observer.observe(document.body, { childList: true, subtree: true });
    }

    /* ── Fallback: window.load for edge cases ───────────────────────── */
    window.addEventListener('load', function () {
        setTimeout(adjustAllDataTables, 500);
    });

})();
