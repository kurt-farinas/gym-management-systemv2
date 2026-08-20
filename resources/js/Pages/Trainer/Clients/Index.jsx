import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, Link } from '@inertiajs/react';

export default function Index({ clients }) {
    return (
        <AuthenticatedLayout
            header={
                <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h1 className="text-2xl font-black text-white tracking-tight font-display uppercase">
                            My Assigned Clients
                        </h1>
                        <p className="text-xs text-zinc-400 mt-1">Manage your assigned coaching roster, health conditions, and client progression</p>
                    </div>
                </div>
            }
        >
            <Head title="Assigned Clients" />

            <div className="space-y-6 animate-fade-in-up">
                <section className="overflow-hidden bg-zinc-900 border border-zinc-800 rounded-2xl shadow-xl">
                    <div className="overflow-x-auto">
                        <table className="min-w-full divide-y divide-zinc-800 text-xs">
                            <thead className="bg-zinc-950/80">
                                <tr>
                                    <th scope="col" className="px-6 py-3.5 text-left font-bold text-zinc-400 uppercase tracking-wider">Client</th>
                                    <th scope="col" className="px-6 py-3.5 text-left font-bold text-zinc-400 uppercase tracking-wider">Membership Status</th>
                                    <th scope="col" className="px-6 py-3.5 text-left font-bold text-zinc-400 uppercase tracking-wider">Health Notes</th>
                                    <th scope="col" className="px-6 py-3.5 text-right font-bold text-zinc-400 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-zinc-800/80">
                                {clients.data.length === 0 ? (
                                    <tr>
                                        <td colSpan="4" className="px-6 py-8 text-center text-zinc-500 font-sans">
                                            No clients currently assigned to you.
                                        </td>
                                    </tr>
                                ) : (
                                    clients.data.map((client) => (
                                        <tr key={client.id} className="hover:bg-zinc-800/40 transition">
                                            <td className="px-6 py-4 whitespace-nowrap">
                                                <div className="font-bold text-white text-sm">{client.name}</div>
                                                <div className="text-zinc-400 text-xs font-mono">{client.email} {client.phone && `• ${client.phone}`}</div>
                                            </td>
                                            <td className="px-6 py-4 whitespace-nowrap">
                                                <span className={`inline-flex items-center rounded-lg px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider border ${
                                                    client.membership_status === 'active'
                                                        ? 'bg-emerald-950 text-emerald-300 border-emerald-800/80'
                                                        : 'bg-red-950 text-red-300 border-red-800/80'
                                                }`}>
                                                    {client.membership_status}
                                                </span>
                                            </td>
                                            <td className="px-6 py-4 text-zinc-400 max-w-xs truncate">
                                                {client.health_conditions || 'None reported'}
                                            </td>
                                            <td className="px-6 py-4 whitespace-nowrap text-right font-semibold">
                                                <Link
                                                    href={route('trainer.clients.show', client.id)}
                                                    className="inline-flex items-center gap-1 text-yellow-400 hover:text-yellow-300 font-bold transition"
                                                >
                                                    <span>View Client Hub</span>
                                                    <svg className="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}><path strokeLinecap="round" strokeLinejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" /></svg>
                                                </Link>
                                            </td>
                                        </tr>
                                    ))
                                )}
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>
        </AuthenticatedLayout>
    );
}
