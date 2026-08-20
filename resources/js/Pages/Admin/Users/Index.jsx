import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, Link, router } from '@inertiajs/react';
import { useState } from 'react';

export default function Index({ users, filters }) {
    const [search, setSearch] = useState(filters.search || '');
    const [role, setRole] = useState(filters.role || '');
    const [status, setStatus] = useState(filters.status || '');

    const handleFilter = (e) => {
        e.preventDefault();
        router.get(route('admin.users.index'), { search, role, status }, { preserveState: true });
    };

    const handleDelete = (userId, userName) => {
        if (confirm(`Are you sure you want to delete user ${userName}?`)) {
            router.delete(route('admin.users.destroy', userId));
        }
    };

    return (
        <AuthenticatedLayout
            header={
                <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h1 className="text-2xl font-black text-white tracking-tight font-display uppercase">
                            User & Member Management
                        </h1>
                        <p className="text-xs text-zinc-400 mt-1">
                            Manage staff role permissions, member profiles, and trainer coaching assignments
                        </p>
                    </div>
                    <Link
                        href={route('admin.users.create')}
                        className="inline-flex items-center gap-1.5 px-4 py-2.5 bg-yellow-400 hover:bg-yellow-300 active:scale-[0.98] text-black rounded-xl text-xs font-bold uppercase tracking-wider transition shadow-lg shadow-yellow-400/20"
                    >
                        <svg className="w-4 h-4 text-black" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2.5}><path strokeLinecap="round" strokeLinejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                        <span>Create New User</span>
                    </Link>
                </div>
            }
        >
            <Head title="User Management" />

            <div className="space-y-6 animate-fade-in-up">
                {/* Search & Filters */}
                <section className="bg-zinc-900 p-5 rounded-2xl border border-zinc-800 shadow-lg">
                    <form onSubmit={handleFilter} className="grid grid-cols-1 gap-4 sm:grid-cols-4">
                        <div>
                            <label htmlFor="search" className="block text-xs font-semibold text-zinc-300 mb-1">Search Directory</label>
                            <input
                                id="search"
                                type="text"
                                placeholder="Name, email, phone..."
                                value={search}
                                onChange={(e) => setSearch(e.target.value)}
                                className="w-full bg-zinc-950 border border-zinc-700 text-white rounded-xl px-3.5 py-2 text-xs focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 placeholder-zinc-500"
                            />
                        </div>
                        <div>
                            <label htmlFor="role" className="block text-xs font-semibold text-zinc-300 mb-1">Filter Role</label>
                            <select
                                id="role"
                                value={role}
                                onChange={(e) => setRole(e.target.value)}
                                className="w-full bg-zinc-950 border border-zinc-700 text-white rounded-xl px-3.5 py-2 text-xs focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500"
                            >
                                <option value="">All Roles</option>
                                <option value="admin">Admin</option>
                                <option value="trainer">Trainer</option>
                                <option value="client">Client</option>
                            </select>
                        </div>
                        <div>
                            <label htmlFor="status" className="block text-xs font-semibold text-zinc-300 mb-1">Account Status</label>
                            <select
                                id="status"
                                value={status}
                                onChange={(e) => setStatus(e.target.value)}
                                className="w-full bg-zinc-950 border border-zinc-700 text-white rounded-xl px-3.5 py-2 text-xs focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500"
                            >
                                <option value="">All Statuses</option>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                                <option value="suspended">Suspended</option>
                            </select>
                        </div>
                        <div className="flex items-end">
                            <button
                                type="submit"
                                className="w-full py-2.5 px-4 rounded-xl bg-zinc-800 hover:bg-zinc-700 active:scale-[0.98] text-zinc-200 border border-zinc-700 text-xs font-bold transition"
                            >
                                Apply Filters
                            </button>
                        </div>
                    </form>
                </section>

                {/* Data Table */}
                <section className="overflow-hidden bg-zinc-900 border border-zinc-800 rounded-2xl shadow-xl">
                    <div className="overflow-x-auto">
                        <table className="min-w-full divide-y divide-zinc-800">
                            <thead className="bg-zinc-950/80">
                                <tr>
                                    <th scope="col" className="px-6 py-3.5 text-left text-[11px] font-bold text-zinc-400 uppercase tracking-wider">User Profile</th>
                                    <th scope="col" className="px-6 py-3.5 text-left text-[11px] font-bold text-zinc-400 uppercase tracking-wider">Role</th>
                                    <th scope="col" className="px-6 py-3.5 text-left text-[11px] font-bold text-zinc-400 uppercase tracking-wider">Status</th>
                                    <th scope="col" className="px-6 py-3.5 text-left text-[11px] font-bold text-zinc-400 uppercase tracking-wider">Membership / Specialization</th>
                                    <th scope="col" className="px-6 py-3.5 text-right text-[11px] font-bold text-zinc-400 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody className="bg-zinc-900 divide-y divide-zinc-800/80 text-xs">
                                {users.data.length === 0 ? (
                                    <tr>
                                        <td colSpan="5" className="px-6 py-8 text-center text-zinc-500">
                                            No users matching the selected filters.
                                        </td>
                                    </tr>
                                ) : (
                                    users.data.map((user) => (
                                        <tr key={user.id} className="hover:bg-zinc-800/40 transition">
                                            <td className="px-6 py-4 whitespace-nowrap">
                                                <div className="font-bold text-white text-sm">{user.name}</div>
                                                <div className="text-zinc-400 text-xs font-mono">{user.email} {user.phone && `• ${user.phone}`}</div>
                                            </td>
                                            <td className="px-6 py-4 whitespace-nowrap">
                                                <span className={`inline-flex items-center rounded-lg px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider border ${
                                                    user.role === 'admin' ? 'bg-zinc-800 text-zinc-300 border-zinc-700' :
                                                    user.role === 'trainer' ? 'bg-yellow-950 text-yellow-300 border-yellow-800/80' :
                                                    'bg-emerald-950 text-emerald-300 border-emerald-800/80'
                                                }`}>
                                                    {user.role}
                                                </span>
                                            </td>
                                            <td className="px-6 py-4 whitespace-nowrap">
                                                <span className={`inline-flex items-center rounded-lg px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider border ${
                                                    user.status === 'active' ? 'bg-emerald-950 text-emerald-300 border-emerald-800/80' :
                                                    user.status === 'inactive' ? 'bg-zinc-800 text-zinc-400 border-zinc-700' :
                                                    'bg-red-950 text-red-300 border-red-800/80'
                                                }`}>
                                                    {user.status}
                                                </span>
                                            </td>
                                            <td className="px-6 py-4 whitespace-nowrap text-zinc-400">
                                                {user.role === 'client' ? (
                                                    <div>
                                                        <div>Plan: <span className="font-semibold text-zinc-200 capitalize">{user.membership_type || 'Standard'}</span> ({user.membership_status?.toUpperCase()})</div>
                                                        {user.assigned_trainer && (
                                                            <div className="text-[11px] text-zinc-500 font-medium">Trainer: {user.assigned_trainer.name}</div>
                                                        )}
                                                    </div>
                                                ) : user.role === 'trainer' ? (
                                                    <span className="text-zinc-300 font-medium">{user.specialization || 'General Trainer'}</span>
                                                ) : (
                                                    <span className="text-zinc-600">—</span>
                                                )}
                                            </td>
                                            <td className="px-6 py-4 whitespace-nowrap text-right font-medium space-x-3">
                                                <Link
                                                    href={route('admin.users.edit', user.id)}
                                                    className="text-yellow-400 hover:text-yellow-300 font-bold transition"
                                                >
                                                    Edit
                                                </Link>
                                                <button
                                                    onClick={() => handleDelete(user.id, user.name)}
                                                    className="text-red-400 hover:text-red-300 font-semibold transition"
                                                >
                                                    Delete
                                                </button>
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
