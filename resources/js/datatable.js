import { DataTable } from 'simple-datatables';

/**
 * Default options — Bahasa Indonesia labels.
 */
const defaultOptions = {
    searchable:    true,
    sortable:      true,
    paging:        true,
    perPage:       1,
    perPageSelect: [1, 15, 25, 50, 100],
    firstLast:     true,
    nextPrev:      true,
    firstText:     '«',
    lastText:      '»',
    prevText:      '‹',
    nextText:      '›',
    labels: {
        placeholder:  'Cari...',
        searchTitle:  'Cari di tabel',
        perPage:      'baris per halaman',
        noRows:       'Tidak ada data',
        info:         'Menampilkan {start}–{end} dari {rows} baris',
        noResults:    'Tidak ada hasil yang cocok',
    },
};

/** @type {Map<string, DataTable>} */
const instances = new Map();

/**
 * Auto-initialise every <table data-datatable> on the page.
 *
 * FIX: simple-datatables v9 does NOT add "dataTable-table" class to the
 * original <table> element — it wraps it in a <div class="datatable-wrapper">.
 * The old guard `table.classList.contains('dataTable-table')` therefore never
 * fired, allowing double-initialisation.
 *
 * We use a custom data attribute "data-dt-init" as our guard instead.
 *
 * Per-table overrides via data-* attributes:
 *   data-per-page="20"        rows per page (default 15)
 *   data-searchable="false"   hide search box
 *   data-sortable="false"     disable all column sorting
 *   data-paging="false"       show all rows, no pagination
 */
export function initDataTables() {
    document.querySelectorAll('table[data-datatable]').forEach(table => {
        // Guard: skip already-initialised tables
        if (table.dataset.dtInit === '1') return;

        const raw  = k => table.dataset[k];
        const bool = (k, def) => (raw(k) !== undefined ? raw(k) : String(def)) !== 'false';
        const int  = (k, def) => { const v = parseInt(raw(k), 10); return isNaN(v) ? def : v; };

        const options = {
            ...defaultOptions,
            searchable: bool('searchable', true),
            sortable:   bool('sortable',   true),
            paging:     bool('paging',     true),
            perPage:    int('perPage',     defaultOptions.perPage),
        };

        try {
            const dt = new DataTable(table, options);

            // Mark AFTER successful init so a retry is possible on error
            table.dataset.dtInit = '1';

            if (table.id) instances.set(table.id, dt);
        } catch (err) {
            console.warn('[ParkSys] DataTable init failed on #' + (table.id || '(no id)'), err);
        }
    });
}

/** Get a previously created instance by table ID. */
export function getInstance(tableId) {
    return instances.get(tableId);
}

/** Manually create a DataTable with custom options. */
export function createDataTable(selector, customOptions = {}) {
    const opts = { ...defaultOptions, ...customOptions };
    const dt   = new DataTable(selector, opts);

    const el = typeof selector === 'string'
        ? document.querySelector(selector)
        : selector;

    if (el) {
        el.dataset.dtInit = '1';
        if (el.id) instances.set(el.id, dt);
    }
    return dt;
}
