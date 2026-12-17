/* Same result as Laravel's Str::slug($label, '_') for Turkish labels, so field keys match the server. */
export default function slug(text) {
    const map = {ç: 'c', ğ: 'g', ı: 'i', İ: 'i', ö: 'o', ş: 's', ü: 'u', Ç: 'c', Ğ: 'g', Ö: 'o', Ş: 's', Ü: 'u'}
    return String(text ?? '')
        .replace(/[çğıİöşüÇĞÖŞÜ]/g, (c) => map[c])
        .normalize('NFKD').replace(/[̀-ͯ]/g, '')
        .toLowerCase()
        .replace(/[^a-z0-9]+/g, '_')
        .replace(/^_+|_+$/g, '')
}
