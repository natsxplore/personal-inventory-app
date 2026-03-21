export function formatCurrency2026(value) {
    return `₱${Number(value || 0).toFixed(2)}`;
}

export function escapeHtml2026(value) {
    return String(value ?? '').replace(/[&<>"']/g, function (char) {
        return {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        }[char];
    });
}

export function showAlert2026(type, message) {
    if (window.Swal) {
        return window.Swal.fire({
            icon: type,
            title: type === 'error' ? 'Error' : 'Success',
            text: message,
        });
    }

    window.alert(message);
    return Promise.resolve();
}

export function computeSaleTotals2026(selectedItems, discountValue = 0) {
    const rows = selectedItems instanceof Map
        ? Array.from(selectedItems.values())
        : (Array.isArray(selectedItems) ? selectedItems : []);

    const subtotal = rows.reduce(function (sum, row) {
        const price = Number(
            row?.item?.price
            ?? row?.price
            ?? row?.unit_price
            ?? 0
        );
        const quantity = Number(row?.quantity || 0);
        return sum + (price * quantity);
    }, 0);

    const discount = Math.max(0, Number(discountValue || 0));
    const total = Math.max(0, subtotal - discount);

    return {
        subtotal: subtotal,
        discount: discount,
        total: total,
    };
}

window.formatCurrency2026 = formatCurrency2026;
window.escapeHtml2026 = escapeHtml2026;
window.showAlert2026 = showAlert2026;
window.computeSaleTotals2026 = computeSaleTotals2026;