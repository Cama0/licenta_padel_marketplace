import { useEffect, useState } from 'react';
import { Link, useSearchParams } from 'react-router-dom';
import api from '../api';

export default function Products() {
    const [searchParams, setSearchParams] = useSearchParams();
    const [products, setProducts] = useState([]);
    const [brands, setBrands] = useState([]);
    const [categories, setCategories] = useState([]);
    const [pagination, setPagination] = useState({});
    const [loading, setLoading] = useState(true);

    const type = searchParams.get('type') || '';
    const brandId = searchParams.get('brand_id') || '';
    const categoryId = searchParams.get('category_id') || '';
    const search = searchParams.get('search') || '';
    const page = searchParams.get('page') || 1;

    useEffect(() => {
        api.get('/brands').then((res) => setBrands(res.data));
        api.get('/categories').then((res) => setCategories(res.data));
    }, []);

    useEffect(() => {
        setLoading(true);
        const params = new URLSearchParams();
        if (type) params.set('type', type);
        if (brandId) params.set('brand_id', brandId);
        if (categoryId) params.set('category_id', categoryId);
        if (search) params.set('search', search);
        params.set('page', page);
        params.set('per_page', 12);

        api.get(`/products?${params.toString()}`)
            .then((res) => {
                setProducts(res.data.data);
                setPagination({
                    currentPage: res.data.current_page,
                    lastPage: res.data.last_page,
                    total: res.data.total,
                });
            })
            .finally(() => setLoading(false));
    }, [type, brandId, categoryId, search, page]);

    const updateFilter = (key, value) => {
        const params = new URLSearchParams(searchParams);
        if (value) params.set(key, value);
        else params.delete(key);
        params.delete('page');
        setSearchParams(params);
    };

    const pageTitle = type === 'refurbished' ? 'Produse Refurbished' : type === 'new' ? 'Produse Noi' : 'Toate Produsele';

    const activeFilterCount = [type, brandId, categoryId, search].filter(Boolean).length;

    return (
        <div className="bg-gray-50 min-h-screen">
            {/* Page header */}
            <div className="bg-gradient-to-r from-[#0f1720] to-[#1a2332]">
                <div className="max-w-7xl mx-auto px-4 py-10">
                    <h1 className="font-['Oswald'] text-3xl font-bold uppercase tracking-wide text-white">{pageTitle}</h1>
                    <p className="text-gray-500 text-sm mt-1.5">
                        {pagination.total > 0 ? `${pagination.total} produse gasite` : 'Se incarca...'}
                    </p>
                </div>
            </div>

            <div className="max-w-7xl mx-auto px-4 py-8">
                <div className="flex flex-col lg:flex-row gap-8">
                    {/* Sidebar Filters */}
                    <aside className="lg:w-64 flex-shrink-0">
                        <div className="bg-white rounded-2xl border border-gray-100 p-6 sticky top-28 shadow-sm">
                            <div className="flex items-center justify-between mb-5">
                                <h3 className="font-['Oswald'] font-semibold uppercase tracking-wider text-sm text-gray-800">
                                    Filtreaza
                                </h3>
                                {activeFilterCount > 0 && (
                                    <span className="text-[10px] bg-green-500 text-white w-5 h-5 rounded-full flex items-center justify-center font-bold">
                                        {activeFilterCount}
                                    </span>
                                )}
                            </div>

                            {/* Search */}
                            <div className="mb-5">
                                <label className="block text-[11px] font-medium text-gray-400 uppercase tracking-wider mb-2">Cauta</label>
                                <div className="relative">
                                    <input
                                        type="text"
                                        placeholder="Nume produs..."
                                        value={search}
                                        onChange={(e) => updateFilter('search', e.target.value)}
                                        className="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-green-500 focus:ring-1 focus:ring-green-500/20 transition pl-9"
                                    />
                                    <svg className="w-4 h-4 text-gray-300 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                </div>
                            </div>

                            {/* Type */}
                            <div className="mb-5">
                                <label className="block text-[11px] font-medium text-gray-400 uppercase tracking-wider mb-2">Tip</label>
                                <div className="space-y-1">
                                    {[
                                        { value: '', label: 'Toate' },
                                        { value: 'new', label: 'Noi' },
                                        { value: 'refurbished', label: 'Refurbished' },
                                    ].map((opt) => (
                                        <label key={opt.value} className={`flex items-center gap-2.5 cursor-pointer text-sm px-3 py-2 rounded-lg transition ${type === opt.value ? 'bg-green-50 text-green-700 font-medium' : 'text-gray-600 hover:bg-gray-50'}`}>
                                            <input
                                                type="radio"
                                                name="type"
                                                checked={type === opt.value}
                                                onChange={() => updateFilter('type', opt.value)}
                                                className="accent-green-500"
                                            />
                                            {opt.label}
                                        </label>
                                    ))}
                                </div>
                            </div>

                            {/* Brand */}
                            <div className="mb-5">
                                <label className="block text-[11px] font-medium text-gray-400 uppercase tracking-wider mb-2">Brand</label>
                                <select
                                    value={brandId}
                                    onChange={(e) => updateFilter('brand_id', e.target.value)}
                                    className="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-green-500 focus:ring-1 focus:ring-green-500/20 transition"
                                >
                                    <option value="">Toate brandurile</option>
                                    {brands.map((b) => (
                                        <option key={b.id} value={b.id}>{b.name}</option>
                                    ))}
                                </select>
                            </div>

                            {/* Category */}
                            <div className="mb-6">
                                <label className="block text-[11px] font-medium text-gray-400 uppercase tracking-wider mb-2">Categorie</label>
                                <select
                                    value={categoryId}
                                    onChange={(e) => updateFilter('category_id', e.target.value)}
                                    className="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-green-500 focus:ring-1 focus:ring-green-500/20 transition"
                                >
                                    <option value="">Toate categoriile</option>
                                    {categories.map((c) => (
                                        <option key={c.id} value={c.id}>{c.name}</option>
                                    ))}
                                </select>
                            </div>

                            {/* Reset */}
                            <button
                                onClick={() => setSearchParams({})}
                                className="w-full text-sm text-gray-400 hover:text-red-500 py-2.5 border border-gray-200 rounded-xl hover:border-red-200 hover:bg-red-50 transition"
                            >
                                Reseteaza filtrele
                            </button>
                        </div>
                    </aside>

                    {/* Product Grid */}
                    <div className="flex-grow">
                        {loading ? (
                            <div className="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
                                {[...Array(6)].map((_, i) => (
                                    <div key={i} className="bg-white rounded-2xl border border-gray-100 overflow-hidden">
                                        <div className="h-52 shimmer" />
                                        <div className="p-5 space-y-3">
                                            <div className="h-3 shimmer rounded w-1/3" />
                                            <div className="h-4 shimmer rounded w-2/3" />
                                            <div className="h-5 shimmer rounded w-1/4" />
                                        </div>
                                    </div>
                                ))}
                            </div>
                        ) : products.length === 0 ? (
                            <div className="bg-white rounded-2xl border border-gray-100 p-16 text-center">
                                <div className="w-16 h-16 bg-gray-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                                    <svg className="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={1.5} d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                </div>
                                <p className="text-gray-500 font-medium">Niciun produs gasit cu filtrele selectate.</p>
                                <button onClick={() => setSearchParams({})} className="mt-3 text-green-500 hover:text-green-600 font-medium text-sm transition">
                                    Reseteaza filtrele
                                </button>
                            </div>
                        ) : (
                            <>
                                <div className="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
                                    {products.map((product) => (
                                        <Link
                                            key={product.id}
                                            to={`/products/${product.slug}`}
                                            className="group bg-white rounded-2xl border border-gray-100 overflow-hidden card-hover"
                                        >
                                            <div className="relative h-52 bg-gray-50 overflow-hidden">
                                                {product.image_url ? (
                                                    <img src={product.image_url} alt={product.name} className="h-full w-full object-cover group-hover:scale-105 transition-transform duration-500" />
                                                ) : (
                                                    <div className="h-full w-full flex items-center justify-center bg-gradient-to-br from-gray-50 to-gray-100">
                                                        <span className="text-5xl opacity-30 group-hover:opacity-50 group-hover:scale-110 transition-all duration-500">🏸</span>
                                                    </div>
                                                )}
                                                <div className="absolute top-3 left-3 flex flex-col gap-1.5">
                                                    {product.type === 'refurbished' && (
                                                        <span className="bg-green-500 text-white text-[10px] font-bold px-2.5 py-1 rounded-lg uppercase tracking-wider shadow-sm">
                                                            Refurbished {product.condition_grade}
                                                        </span>
                                                    )}
                                                    {product.type === 'new' && (
                                                        <span className="bg-blue-500 text-white text-[10px] font-bold px-2.5 py-1 rounded-lg uppercase tracking-wider shadow-sm">Nou</span>
                                                    )}
                                                </div>
                                                {product.stock <= 3 && product.stock > 0 && (
                                                    <div className="absolute bottom-3 right-3">
                                                        <span className="bg-red-500/90 backdrop-blur-sm text-white text-[10px] font-bold px-2 py-1 rounded-lg shadow-sm">
                                                            Ultimele {product.stock} buc!
                                                        </span>
                                                    </div>
                                                )}
                                            </div>
                                            <div className="p-5">
                                                <p className="text-[11px] text-gray-400 font-medium uppercase tracking-wider mb-1.5">
                                                    {product.brand?.name} {product.category && `· ${product.category.name}`}
                                                </p>
                                                <h3 className="font-medium text-gray-800 group-hover:text-green-600 transition line-clamp-2 text-sm leading-snug">
                                                    {product.name}
                                                </h3>
                                                <div className="flex justify-between items-center mt-4 pt-3 border-t border-gray-100">
                                                    <span className="font-['Oswald'] text-xl font-bold text-[#1a2332]">
                                                        {product.price} <span className="text-xs font-medium text-gray-400">RON</span>
                                                    </span>
                                                    {product.stock > 0 ? (
                                                        <span className="flex items-center gap-1.5 text-[10px] text-green-600 font-medium">
                                                            <span className="w-1.5 h-1.5 bg-green-400 rounded-full" />
                                                            In stoc
                                                        </span>
                                                    ) : (
                                                        <span className="text-[10px] text-red-500 font-medium">Indisponibil</span>
                                                    )}
                                                </div>
                                            </div>
                                        </Link>
                                    ))}
                                </div>

                                {/* Pagination */}
                                {pagination.lastPage > 1 && (
                                    <div className="flex justify-center gap-2 mt-10">
                                        {Array.from({ length: pagination.lastPage }, (_, i) => i + 1).map((p) => (
                                            <button
                                                key={p}
                                                onClick={() => {
                                                    const params = new URLSearchParams(searchParams);
                                                    params.set('page', p);
                                                    setSearchParams(params);
                                                }}
                                                className={`w-10 h-10 rounded-xl text-sm font-medium transition-all ${
                                                    p === pagination.currentPage
                                                        ? 'bg-green-500 text-white shadow-lg shadow-green-500/25'
                                                        : 'bg-white text-gray-500 border border-gray-200 hover:border-green-300 hover:text-green-600'
                                                }`}
                                            >
                                                {p}
                                            </button>
                                        ))}
                                    </div>
                                )}
                            </>
                        )}
                    </div>
                </div>
            </div>
        </div>
    );
}
