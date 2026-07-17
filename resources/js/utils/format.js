export function formatCurrency(number) {
    if (number === null || number === undefined) {
        return '0';
    }
    // Using 'de-DE' locale is a common trick to get dot separators without a currency symbol.
    // 'id-ID' sometimes adds the 'Rp' symbol depending on the environment.
    return new Intl.NumberFormat('de-DE').format(number);
}