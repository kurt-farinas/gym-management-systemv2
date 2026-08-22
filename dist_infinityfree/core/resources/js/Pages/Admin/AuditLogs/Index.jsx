import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, router } from '@inertiajs/react';
import { useState } from 'react';

export default function Index({ logs, filters }) {
    const [action, setAction] = useState(filters.action || '');

    const handleFilter = (e) => {
        e.preventDefault();
        router.get(route('admin.audit-logs.index'), { action }, { preserveState: true });
    };

    return (
        <AuthenticatedLayout
            header={
                <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h1 className="text-xl font-bold text-white tracking-tight font-display">
                            System Audit Logs (Immutable)
                        </h1>
                        <p className="text-xs text-zinc-400 mt-0.5">Append-only security and operational event trail</p>
                    </div>
                </div>
            }
        >
            <Head title="Audit Logs" />

            <div className="space-y-6">
                {/* Filters */}
                <div className="bg-zinc-900 p-4 rounded-xl border border-zinc-800">
                    <form onSubmit={handleFilter} className="flex flex-wrap gap-4 items-end">
                        <div className="flex-1 max-w-xs">
                            <label htmlFor="action" className="block text-xs font-semibold text-zinc-400">Filter by Event Action</label>
                            <select
                                id="action"
                                value={action}
                                onChange={(e) => setAction(e.target.value)}
                                className="mt-1 block w-full bg-zinc-950 border border-zinc-700 text-white rounded-lg px-3 py-2 text-xs focus:ring-yellow-400 focus:border-yellow-400"
                            >
                                <option value="">All Actions</option>
                                <option value="login">login</option>
                                <option value="logout">logout</option>
                                <option value="user.created">user.created</option>
                                <option value="user.deleted">user.deleted</option>
                                <option value="role.changed">role.changed</option>
                                <option value="sale.created">sale.created</option>
                                <option value="sale.voided">sale.voided</option>
                            </select>
                        </div>
                        <button
                            type="submit"
                            className="py-2 px-4 rounded-lg bg-zinc-800 hover:bg-zinc-700 text-zinc-200 border border-zinc-700 text-xs font-bold transition"
                        >
                            Filter Logs
                        </button>
                    </form>
                </div>

                {/* Table */}
                <div className="overflow-hidden bg-zinc-900 border border-zinc-800 rounded-xl shadow-xl">
                    <table className="min-w-full divide-y divide-zinc-800 text-xs">
                        <thead className="bg-zinc-950/80">
                            <tr>
                                <th scope="col" className="px-6 py-3 text-left font-bold text-zinc-400 uppercase tracking-wider">Timestamp</th>
                                <th scope="col" className="px-6 py-3 text-left font-bold text-zinc-400 uppercase tracking-wider">Action</th>
                                <th scope="col" className="px-6 py-3 text-left font-bold text-zinc-400 uppercase tracking-wider">User</th>
                                <th scope="col" className="px-6 py-3 text-left font-bold text-zinc-400 uppercase tracking-wider">Event Details</th>
                                <th scope="col" className="px-6 py-3 text-left font-bold text-zinc-400 uppercase tracking-wider">IP Address</th>
                            </tr>
                        </thead>
                        <tbody className="divide-y divide-zinc-800/80 font-mono">
                            {logs.data.length === 0 ? (
                                <tr>
                                    <td colSpan="5" className="px-6 py-8 text-center text-zinc-500 font-sans">
                                        No audit log records found.
                                    </td>
                                </tr>
                            ) : (
                                logs.data.map((log) => (
                                    <tr key={log.id} className="hover:bg-zinc-800/40 transition">
                                        <td className="px-6 py-4 whitespace-nowrap text-zinc-400">{log.created_at}</td>
                                        <td className="px-6 py-4 whitespace-nowrap">
                                            <span className="inline-flex items-center rounded bg-zinc-800 border border-zinc-700 px-2 py-0.5 text-[10px] font-bold text-yellow-400">
                                                {log.action}
                                            </span>
                                        </td>
                                        <td className="px-6 py-4 whitespace-nowrap font-sans text-xs">
                                            {log.user ? (
                                                <div>
                                                    <span className="font-bold text-white">{log.user.name}</span>
                                                    <span className="text-zinc-500 text-[11px] block uppercase">({log.user.role})</span>
                                                </div>
                                            ) : (
                                                <span className="text-zinc-500">System</span>
                                            )}
                                        </td>
                                        <td className="px-6 py-4 max-w-md truncate text-zinc-400 font-mono text-[11px]">
                                            {log.new_values && <div className="text-zinc-300">New: {JSON.stringify(log.new_values)}</div>}
                                            {log.old_values && <div className="text-zinc-500">Old: {JSON.stringify(log.old_values)}</div>}
                                        </td>
                                        <td className="px-6 py-4 whitespace-nowrap text-zinc-500 font-mono">{log.ip_address || '—'}</td>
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
