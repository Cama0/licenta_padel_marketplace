import { useEffect, useState } from 'react';
import api from '../../api';

export default function AdminPadelRackets() {
    const [rackets, setRackets] = useState([]);
    const [brands, setBrands] = useState([]);
    const [editing, setEditing] = useState(null);
    const [form, setForm] = useState({ brand_id: '', model: '', base_buyback_price: '', image_url: '' });
    const [showForm, setShowForm] = useState(false);

    const load = () => api.get('/admin/padel-rackets').then((res) => setRackets(res.data));

    useEffect(() => {
        load();
        api.get('/brands').then((res) => setBrands(res.data));
    }, []);

    const resetForm = () => { setForm({ brand_id: '', model: '', base_buyback_price: '', image_url: '' }); setEditing(null); setShowForm(false); };

    const handleEdit = (r) => {
        setForm({ brand_id: String(r.brand_id), model: r.model, base_buyback_price: r.base_buyback_price, image_url: r.image_url || '' });
        setEditing(r.id);
        setShowForm(true);
    };

    const handleSubmit = async (e) => {
        e.preventDefault();
        const data = { ...form, brand_id: Number(form.brand_id), base_buyback_price: Number(form.base_buyback_price) };
        if (!data.image_url) delete data.image_url;

        if (editing) {
            await api.put(`/admin/padel-rackets/${editing}`, data);
        } else {
            await api.post('/admin/padel-rackets', data);
        }
        resetForm();
        load();
    };

    const handleDelete = async (id) => {
        if (!confirm('Sigur vrei să ștergi această rachetă?')) return;
        await api.delete(`/admin/padel-rackets/${id}`);
        load();
    };

    return (
        <div>
            <div className="flex justify-between items-center mb-4">
                <h1 className="text-2xl font-bold">Rachete Buyback</h1>
                <button onClick={() => { resetForm(); setShowForm(true); }} className="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-700">+ Rachetă nouă</button>
            </div>

            {showForm && (
                <form onSubmit={handleSubmit} className="bg-white rounded-xl shadow-sm p-6 mb-6 space-y-4">
                    <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <select value={form.brand_id} onChange={(e) => setForm({ ...form, brand_id: e.target.value })} className="border rounded-lg px-3 py-2" required>
                            <option value="">Brand</option>
                            {brands.map((b) => <option key={b.id} value={b.id}>{b.name}</option>)}
                        </select>
                        <input type="text" placeholder="Model (ex: AT10 Genius)" value={form.model} onChange={(e) => setForm({ ...form, model: e.target.value })} className="border rounded-lg px-3 py-2" required />
                        <input type="number" step="0.01" placeholder="Preț bază buyback (RON)" value={form.base_buyback_price} onChange={(e) => setForm({ ...form, base_buyback_price: e.target.value })} className="border rounded-lg px-3 py-2" required />
                        <input type="text" placeholder="URL imagine (opțional)" value={form.image_url} onChange={(e) => setForm({ ...form, image_url: e.target.value })} className="border rounded-lg px-3 py-2" />
                    </div>
                    <div className="flex gap-2">
                        <button type="submit" className="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm">{editing ? 'Salvează' : 'Creează'}</button>
                        <button type="button" onClick={resetForm} className="border px-4 py-2 rounded-lg text-sm">Anulează</button>
                    </div>
                </form>
            )}

            <div className="bg-white rounded-xl shadow-sm overflow-hidden">
                <table className="w-full text-sm">
                    <thead className="bg-gray-50">
                        <tr>
                            <th className="text-left px-4 py-3">Brand</th>
                            <th className="text-left px-4 py-3">Model</th>
                            <th className="text-left px-4 py-3">Preț Buyback</th>
                            <th className="text-right px-4 py-3">Acțiuni</th>
                        </tr>
                    </thead>
                    <tbody>
                        {rackets.map((r) => (
                            <tr key={r.id} className="border-t">
                                <td className="px-4 py-3">{r.brand?.name}</td>
                                <td className="px-4 py-3 font-medium">{r.model}</td>
                                <td className="px-4 py-3 text-blue-600 font-medium">{r.base_buyback_price} RON</td>
                                <td className="px-4 py-3 text-right space-x-2">
                                    <button onClick={() => handleEdit(r)} className="text-blue-600 hover:underline text-xs">Editează</button>
                                    <button onClick={() => handleDelete(r.id)} className="text-red-500 hover:underline text-xs">Șterge</button>
                                </td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>
        </div>
    );
}
