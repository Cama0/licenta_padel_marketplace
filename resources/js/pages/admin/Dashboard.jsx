import { useEffect, useState } from 'react';
import api from '../../api';

export default function Dashboard() {
    const [stats, setStats] = useState({ products: 0, brands: 0, rackets: 0, requests: 0 });

    useEffect(() => {
        Promise.all([
            api.get('/admin/products?per_page=1'),
            api.get('/brands'),
            api.get('/admin/padel-rackets'),
            api.get('/admin/buyback-requests?per_page=1'),
        ]).then(([products, brands, rackets, requests]) => {
            setStats({
                products: products.data.total,
                brands: brands.data.length,
                rackets: rackets.data.length,
                requests: requests.data.total,
            });
        });
    }, []);

    const cards = [
        { label: 'Produse', value: stats.products, color: 'bg-blue-500' },
        { label: 'Branduri', value: stats.brands, color: 'bg-green-500' },
        { label: 'Rachete Buyback', value: stats.rackets, color: 'bg-purple-500' },
        { label: 'Cereri Buyback', value: stats.requests, color: 'bg-orange-500' },
    ];

    return (
        <div>
            <h1 className="text-2xl font-bold mb-6">Dashboard Admin</h1>
            <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                {cards.map((card) => (
                    <div key={card.label} className="bg-white rounded-xl shadow-sm p-6">
                        <div className={`w-10 h-10 ${card.color} rounded-lg mb-3`} />
                        <p className="text-3xl font-bold">{card.value}</p>
                        <p className="text-gray-500 text-sm">{card.label}</p>
                    </div>
                ))}
            </div>
        </div>
    );
}
