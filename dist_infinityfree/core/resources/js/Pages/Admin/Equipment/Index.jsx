import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, router } from '@inertiajs/react';
import axios from 'axios';
import { useState } from 'react';

export default function Index({ equipment }) {
    const [isCreateOpen, setIsCreateOpen] = useState(false);
    const [name, setName] = useState('');
    const [category, setCategory] = useState('');
    const [serialNumber, setSerialNumber] = useState('');
    const [status, setStatus] = useState('operational');
    const [purchaseCost, setPurchaseCost] = useState('');

    const handleCreate = async (e) => {
        e.preventDefault();
        try {
            await axios.post('/api/equipment', {
                name,
                category,
                serial_number: serialNumber || null,
                status,
                purchase_cost: purchaseCost ? parseFloat(purchaseCost) : null,
            });
            setIsCreateOpen(false);
            setName('');
            setCategory('');
            setSerialNumber('');
            setPurchaseCost('');
            router.reload({ preserveScroll: true });
        } catch (err) {
            alert(err.response?.data?.message || 'Failed to add equipment.');
        }
    };

    const handleStatusChange = async (item, newStatus) => {
        try {
            await axios.put(`/api/equipment/${item.id}`, {
                name: item.name,
                category: item.category,
                status: newStatus,
            });
            router.reload({ preserveScroll: true });
        } catch (err) {
            alert('Failed to update status.');
        }
    };

    return (
        <AuthenticatedLayout
            header={
                <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h1 className="text-xl font-bold text-white tracking-tight font-display">
                            Equipment & Facility Assets
                        </h1>
                        <p className="text-xs text-zinc-400 mt-0.5">Asset lifecycle tracking, status management, and maintenance logs</p>
                    </div>
                    <button
                        onClick={() => setIsCreateOpen(!isCreateOpen)}
                        className="px-4 py-2 bg-yellow-400 hover:bg-yellow-300 text-black rounded-lg text-xs font-bold uppercase tracking-wider transition shadow-lg shadow-yellow-400/20"
                    >
                        {isCreateOpen ? 'Cancel' : '+ Add Equipment'}
                    </button>
                </div>
            }
        >
            <Head title="Equipment Management" />

            <div className="space-y-6">
                {/* Add Equipment Drawer/Form */}
                {isCreateOpen && (
                    <form onSubmit={handleCreate} className="bg-zinc-900 p-6 rounded-2xl border border-zinc-800 shadow-xl space-y-4">
                        <h3 className="text-sm font-bold text-white uppercase tracking-wider">Add Gym Equipment</h3>
                        <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label htmlFor="equip_name" className="block text-xs font-semibold text-zinc-300">Equipment Name *</label>
                                <input
                                    id="equip_name"
                                    type="text"
                                    required
                                    value={name}
                                    onChange={(e) => setName(e.target.value)}
                                    className="mt-1 block w-full bg-zinc-950 border border-zinc-700 text-white rounded-lg px-3 py-2 text-xs focus:ring-yellow-400 focus:border-yellow-400"
                                />
                            </div>
                            <div>
                                <label htmlFor="equip_category" className="block text-xs font-semibold text-zinc-300">Category</label>
                                <input
                                    id="equip_category"
                                    type="text"
                                    placeholder="e.g. Free Weights, Cardio, Machines"
                                    value={category}
                                    onChange={(e) => setCategory(e.target.value)}
                                    className="mt-1 block w-full bg-zinc-950 border border-zinc-700 text-white rounded-lg px-3 py-2 text-xs focus:ring-yellow-400 focus:border-yellow-400"
                                />
                            </div>
                            <div>
                                <label htmlFor="equip_serial" className="block text-xs font-semibold text-zinc-300">Serial / Asset Tag</label>
                                <input
                                    id="equip_serial"
                                    type="text"
                                    value={serialNumber}
                                    onChange={(e) => setSerialNumber(e.target.value)}
                                    className="mt-1 block w-full bg-zinc-950 border border-zinc-700 text-white rounded-lg px-3 py-2 text-xs focus:ring-yellow-400 focus:border-yellow-400"
                                />
                            </div>
                            <div>
                                <label htmlFor="equip_status" className="block text-xs font-semibold text-zinc-300">Initial Status</label>
                                <select
                                    id="equip_status"
                                    value={status}
                                    onChange={(e) => setStatus(e.target.value)}
                                    className="mt-1 block w-full bg-zinc-950 border border-zinc-700 text-white rounded-lg px-3 py-2 text-xs focus:ring-yellow-400 focus:border-yellow-400"
                                >
                                    <option value="operational">Operational</option>
                                    <option value="under_maintenance">Under Maintenance</option>
                                    <option value="out_of_order">Out of Order</option>
                                </select>
                            </div>
                            <div>
                                <label htmlFor="equip_cost" className="block text-xs font-semibold text-zinc-300">Purchase Cost ($)</label>
                                <input
                                    id="equip_cost"
                                    type="number"
                                    step="0.01"
                                    value={purchaseCost}
                                    onChange={(e) => setPurchaseCost(e.target.value)}
                                    className="mt-1 block w-full bg-zinc-950 border border-zinc-700 text-white rounded-lg px-3 py-2 text-xs focus:ring-yellow-400 focus:border-yellow-400"
                                />
                            </div>
                        </div>
                        <div className="flex justify-end pt-2">
                            <button
                                type="submit"
                                className="px-6 py-2 bg-yellow-400 hover:bg-yellow-300 text-black font-bold text-xs uppercase tracking-wider rounded-lg transition shadow-md shadow-yellow-400/20"
                            >
                                Save Equipment
                            </button>
                        </div>
                    </form>
                )}

                {/* Equipment Table */}
                <div className="bg-zinc-900 border border-zinc-800 rounded-xl overflow-hidden shadow-xl">
                    <table className="min-w-full divide-y divide-zinc-800 text-xs">
                        <thead className="bg-zinc-950/80">
                            <tr>
                                <th className="px-6 py-3 text-left font-bold text-zinc-400 uppercase tracking-wider">Equipment</th>
                                <th className="px-6 py-3 text-left font-bold text-zinc-400 uppercase tracking-wider">Category / Serial</th>
                                <th className="px-6 py-3 text-left font-bold text-zinc-400 uppercase tracking-wider">Status</th>
                                <th className="px-6 py-3 text-left font-bold text-zinc-400 uppercase tracking-wider">Recent Service</th>
                                <th className="px-6 py-3 text-right font-bold text-zinc-400 uppercase tracking-wider">Change Status</th>
                            </tr>
                        </thead>
                        <tbody className="divide-y divide-zinc-800/80">
                            {equipment.data.length === 0 ? (
                                <tr>
                                    <td colSpan="5" className="px-6 py-8 text-center text-zinc-500">No equipment recorded.</td>
                                </tr>
                            ) : (
                                equipment.data.map((item) => (
                                    <tr key={item.id} className="hover:bg-zinc-800/40 transition">
                                        <td className="px-6 py-4 font-bold text-white">{item.name}</td>
                                        <td className="px-6 py-4 text-zinc-400">
                                            {item.category || 'General'} {item.serial_number && `• ${item.serial_number}`}
                                        </td>
                                        <td className="px-6 py-4">
                                            <span className={`px-2.5 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider border ${
                                                item.status === 'operational' ? 'bg-emerald-950 text-emerald-300 border-emerald-800/80' :
                                                item.status === 'under_maintenance' ? 'bg-yellow-950 text-yellow-300 border-yellow-800/80' :
                                                'bg-red-950 text-red-300 border-red-800/80'
                                            }`}>
                                                {item.status.replace('_', ' ')}
                                            </span>
                                        </td>
                                        <td className="px-6 py-4 text-zinc-400">
                                            {item.maintenance_logs?.length > 0 ? (
                                                <div>
                                                    <div className="font-semibold text-zinc-200">{item.maintenance_logs[0].maintenance_type} (${parseFloat(item.maintenance_logs[0].cost).toFixed(2)})</div>
                                                    <div className="text-[11px] text-zinc-500 font-mono">{item.maintenance_logs[0].performed_at}</div>
                                                </div>
                                            ) : (
                                                <span className="text-zinc-600">None</span>
                                            )}
                                        </td>
                                        <td className="px-6 py-4 text-right">
                                            <select
                                                value={item.status}
                                                onChange={(e) => handleStatusChange(item, e.target.value)}
                                                className="bg-zinc-950 border border-zinc-700 text-zinc-200 text-xs rounded-lg px-2.5 py-1 focus:ring-yellow-400 focus:border-yellow-400"
                                            >
                                                <option value="operational">Operational</option>
                                                <option value="under_maintenance">Under Maintenance</option>
                                                <option value="out_of_order">Out of Order</option>
                                            </select>
                                        </td>
                                    </tr>
                                ))
                            )}
                        </tbody>
                    </table>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
