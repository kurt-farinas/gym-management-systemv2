import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head } from '@inertiajs/react';

export default function Index({ bookings }) {
    return (
        <AuthenticatedLayout
            header={
                <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h1 className="text-xl font-bold text-white tracking-tight font-display">
                            Trainer Schedule & Bookings
                        </h1>
                        <p className="text-xs text-zinc-400 mt-0.5">Session timetable with two-sided conflict protection</p>
                    </div>
                </div>
            }
        >
            <Head title="My Bookings" />

            <div className="space-y-6">
                <div className="bg-zinc-900 border border-zinc-800 rounded-xl overflow-hidden shadow-xl">
                    <table className="min-w-full divide-y divide-zinc-800 text-xs">
                        <thead className="bg-zinc-950/80">
                            <tr>
                                <th className="px-6 py-3 text-left font-bold text-zinc-400 uppercase tracking-wider">Client</th>
                                <th className="px-6 py-3 text-left font-bold text-zinc-400 uppercase tracking-wider">Time Slot</th>
                                <th className="px-6 py-3 text-left font-bold text-zinc-400 uppercase tracking-wider">Session Type</th>
                                <th className="px-6 py-3 text-left font-bold text-zinc-400 uppercase tracking-wider">Status</th>
                            </tr>
                        </thead>
                        <tbody className="divide-y divide-zinc-800/80">
                            {bookings.data.length === 0 ? (
                                <tr>
                                    <td colSpan="4" className="px-6 py-8 text-center text-zinc-500 font-sans">No session bookings found.</td>
                                </tr>
                            ) : (
                                bookings.data.map((booking) => (
                                    <tr key={booking.id} className="hover:bg-zinc-800/40 transition">
                                        <td className="px-6 py-4">
                                            <div className="font-bold text-white text-sm">{booking.client?.name}</div>
                                            <div className="text-xs text-zinc-400">{booking.client?.email}</div>
                                        </td>
                                        <td className="px-6 py-4 text-zinc-300 font-mono text-xs">
                                            <div className="font-semibold text-white">{booking.starts_at}</div>
                                            <div className="text-zinc-500 text-[11px]">to {booking.ends_at}</div>
                                        </td>
                                        <td className="px-6 py-4 capitalize text-zinc-300">
                                            {booking.session_type.replace('_', ' ')}
                                        </td>
                                        <td className="px-6 py-4">
                                            <span className={`px-2.5 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider border ${
                                                booking.status === 'confirmed' ? 'bg-emerald-950 text-emerald-300 border-emerald-800' :
                                                booking.status === 'pending' ? 'bg-yellow-950 text-yellow-300 border-yellow-800' :
                                                'bg-red-950 text-red-300 border-red-800'
                                            }`}>
                                                {booking.status}
                                            </span>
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
