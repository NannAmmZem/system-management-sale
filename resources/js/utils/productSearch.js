const normalize = (value) => String(value ?? '')
    .toLowerCase()
    .replace(/[^\p{L}\p{N}\p{M}]+/gu, ' ')
    .trim();

export const matchesProductSearch = (product, query) => {
    const terms = normalize(query).split(/\s+/).filter(Boolean);

    if (terms.length === 0) {
        return true;
    }

    const searchableText = [
        product.category?.name,
        product.category?.name_en,
        product.category?.name_kh,
        product.name,
        product.name_en,
        product.name_kh,
        product.barcode,
        product.description,
        product.search_keywords,
    ]
        .map(normalize)
        .filter(Boolean)
        .join(' ');

    return terms.every((term) => searchableText.includes(term));
};
