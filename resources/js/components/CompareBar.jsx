import { Link, useLocation } from 'react-router-dom';
import { useCompare } from '../context/CompareContext';

/**
 * Bara plutitoare jos pe ecran care arata produsele in comparator.
 * Apare cand ai >= 1 produs selectat. Ascunsa pe pagina /compare.
 */
export default function CompareBar() {
    const { items, count, maxItems, remove, clear } = useCompare();
    const location = useLocation();

    // Ascundem bara pe pagina de comparare (e redundant)
    if (location.pathname === '/compare' || count === 0) {
        return null;
    }

    return (
        <div
            className="fixed bottom-4 left-1/2 -translate-x-1/2 z-40 w-[calc(100%-2rem)] max-w-3xl"
            style={{ animation: 'slide-up 0.3s ease-out' }}
        >
            <div className="bg-[#1a2332] text-white rounded-2xl shadow-2xl shadow-black/40 border border-white/10 backdrop-blur-md overflow-hidden">
                <div className="flex items-center gap-3 p-3 sm:p-4">
                    {/* Icon */}
                    <div className="hidden sm:flex w-10 h-10 rounded-xl bg-gradient-to-br from-blue-500 to-indigo-600 items-center justify-center flex-shrink-0">
                        <svg className="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>

                    {/* Items */}
                    <div className="flex items-center gap-2 flex-1 min-w-0 overflow-x-auto">
                        {items.map((item) => (
                            <div
                                key={item.id}
                                className="relative flex-shrink-0 group"
                            >
                                <div className="w-12 h-12 rounded-lg bg-white/5 border border-white/10 overflow-hidden flex items-center justify-center">
                                    {item.image_url ? (
                                        <img src={item.image_url} alt={item.name} className="w-full h-full object-cover" />
                                    ) : (
                                        <span className="text-xl opacity-40">🏸</span>
                                    )}
                                </div>
                                <button
                                    onClick={() => remove(item.id)}
                                    className="absolute -top-1.5 -right-1.5 w-5 h-5 rounded-full bg-red-500 hover:bg-red-600 text-white flex items-center justify-center shadow-lg transition"
                                    title={`Elimina ${item.name}`}
                                >
                                    <svg className="w-3 h-3" fill="none" stroke="currentColor" strokeWidth={3} viewBox="0 0 24 24">
                                        <path strokeLinecap="round" strokeLinejoin="round" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>
                        ))}

                        {/* Slot-uri goale */}
                        {Array.from({ length: maxItems - count }).map((_, i) => (
                            <div
                                key={`empty-${i}`}
                                className="hidden sm:flex w-12 h-12 rounded-lg border-2 border-dashed border-white/10 items-center justify-center text-white/20 flex-shrink-0"
                            >
                                <svg className="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={1.5} d="M12 4v16m8-8H4" />
                                </svg>
                            </div>
                        ))}
                    </div>

                    {/* Status text */}
                    <div className="hidden md:block text-xs text-gray-400 flex-shrink-0">
                        <p className="font-semibold text-white">{count} / {maxItems} produse</p>
                        <button
                            onClick={clear}
                            className="text-[11px] text-gray-500 hover:text-red-400 transition"
                        >
                            Goleste
                        </button>
                    </div>

                    {/* CTA */}
                    <Link
                        to="/compare"
                        className={`flex-shrink-0 px-4 sm:px-5 py-2.5 rounded-xl font-semibold text-xs uppercase tracking-wider transition-all flex items-center gap-1.5 ${
                            count >= 2
                                ? 'bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 text-white shadow-lg shadow-blue-500/30'
                                : 'bg-white/10 text-gray-400 cursor-not-allowed pointer-events-none'
                        }`}
                    >
                        Compara
                        <svg className="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M9 5l7 7-7 7" />
                        </svg>
                    </Link>
                </div>

                {/* Hint cand ai doar 1 produs */}
                {count === 1 && (
                    <div className="px-4 pb-2.5 text-[11px] text-gray-400 text-center">
                        Adauga cel putin inca un produs pentru a-l compara
                    </div>
                )}
            </div>
        </div>
    );
}
