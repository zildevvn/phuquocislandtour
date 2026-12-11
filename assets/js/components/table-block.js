/**
 * Fallback for raw HTML .wp-block-table elements not processed by PHP render_block:
 * populates data-label from <thead> <th> for mobile stacked cards.
 */
function initTableBlockLabels() {
    const tables = document.querySelectorAll('.wp-block-table table');
    if (!tables.length) return;

    tables.forEach((table) => {
        const headerCells = table.querySelectorAll('thead th');
        if (!headerCells.length) return;

        const headers = Array.from(headerCells).map((th) => th.textContent.trim());
        const rows = table.querySelectorAll('tbody tr');

        rows.forEach((row) => {
            const cells = row.querySelectorAll('td, th');
            cells.forEach((cell, index) => {
                if (!cell.hasAttribute('data-label') && headers[index]) {
                    cell.setAttribute('data-label', headers[index]);
                }
            });
        });
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initTableBlockLabels);
} else {
    initTableBlockLabels();
}
