import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, router } from '@inertiajs/react';
import { useState } from 'react';

export default function Index({ revenue, attendance, maintenance, filters }) {
    const [startDate, setStartDate] = useState(filters.start_date);
    const [endDate, setEndDate] = useState(filters.end_date);

    const handleFilter = (e) => {
        e.preventDefault();
        router.get(route('admin.analytics.index'), { start_date: startDate, end_date: endDate }, { preserveState: true });
    };

    const netOperational = revenue.total_revenue - maintenance.total_cost;

    return (
        <AuthenticatedLayout
            header={
                <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h2 className="text-2xl font-extrabold tracking-tight text-white font-display">
                            Financial & Operational Analytics
                        </h2>
                        <p className="text-xs text-zinc-400 mt-1">Single-source revenue verification & gym intelligence</p>
                    </div>

                    {/* Filter form */}
                    <form onSubmit={handleFilter} className="flex flex-wrap items-center gap-2">
                        <input
                            id="start_date"
                            type="date"
                            value={startDate}
                            onChange={(e) => setStartDate(e.target.value)}
                            className="bg-zinc-950 border border-zinc-700 text-zinc-200 text-xs rounded-xl px-3 py-2 focus:ring-2 focus:ring-yellow-500"
                        />
                        <span className="text-zinc-500 text-xs">to</span>
                        <input
                            id="end_date"
                            type="date"
                            value={endDate}
                            onChange={(e) => setEndDate(e.target.value)}
                            className="bg-zinc-950 border border-zinc-700 text-zinc-200 text-xs rounded-xl px-3 py-2 focus:ring-2 focus:ring-yellow-500"
                        />
                        <button
                            type="submit"
                            className="px-4 py-2 rounded-xl bg-yellow-400 hover:bg-yellow-300 text-black font-bold text-xs transition shadow-md shadow-yellow-400/20"
                        >
                            Filter
                        </button>
                        <a
                            href={route('admin.analytics.export')}
                            className="inline-flex items-center gap-1.5 px-3.5 py-2 bg-zinc-800 hover:bg-zinc-700 text-zinc-200 border border-zinc-700 rounded-xl text-xs font-bold transition"
                        >
                            <svg className="w-3.5 h-3.5 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            Export Revenue CSV
                        </a>
                    </form>
                </div>
            }
        >
            <Head title="Analytics & Reports" />

            <div className="py-8">
                <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-6">

                    {/* Single-Source Revenue Overview */}
                    <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div className="p-6 rounded-2xl bg-gradient-to-br from-yellow-950/60 via-zinc-900 to-zinc-900 border border-yellow-400/30 relative overflow-hidden group">
                            <div className="absolute top-0 right-0 w-24 h-24 bg-yellow-400/10 blur-2xl group-hover:bg-yellow-400/20 transition"></div>
                            <span className="text-xs font-bold text-yellow-400 uppercase tracking-widest">Total Gross Revenue</span>
                            <div className="text-4xl font-black text-white mt-2 font-display">
                                ${revenue.total_revenue.toFixed(2)}
                            </div>
                            <p className="text-xs text-zinc-400 mt-2 flex items-center space-x-1.5">
                                <svg className="w-3.5 h-3.5 text-yellow-400/70" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}><path strokeLinecap="round" strokeLinejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" /></svg>
                                <span>Single-Source (Memberships + POS)</span>
                            </p>
                        </div>

                        <div className="p-6 rounded-2xl bg-zinc-900/90 border border-emerald-500/30 relative overflow-hidden group">
                            <div className="absolute top-0 right-0 w-24 h-24 bg-emerald-500/10 blur-2xl group-hover:bg-emerald-500/20 transition"></div>
                            <span className="text-xs font-bold text-emerald-400 uppercase tracking-widest">Membership Dues</span>
                            <div className="text-4xl font-black text-emerald-400 mt-2 font-display">
                                ${revenue.membership_revenue.toFixed(2)}
                            </div>
                            <p className="text-xs text-zinc-400 mt-2">
                                {revenue.total_revenue > 0 ? `${((revenue.membership_revenue / revenue.total_revenue) * 100).toFixed(1)}% of total revenue` : '0% of total revenue'}
                            </p>
                        </div>

                        <div className="p-6 rounded-2xl bg-zinc-900/90 border border-amber-500/30 relative overflow-hidden group">
                            <div className="absolute top-0 right-0 w-24 h-24 bg-amber-500/10 blur-2xl group-hover:bg-amber-500/20 transition"></div>
                            <span className="text-xs font-bold text-amber-400 uppercase tracking-widest">POS Sales (Completed)</span>
                            <div className="text-4xl font-black text-amber-400 mt-2 font-display">
                                ${revenue.pos_revenue.toFixed(2)}
                            </div>
                            <p className="text-xs text-zinc-400 mt-2">
                                {revenue.total_revenue > 0 ? `${((revenue.pos_revenue / revenue.total_revenue) * 100).toFixed(1)}% of total revenue (voids excluded)` : '0% of total revenue'}
                            </p>
                        </div>
                    </div>

                    {/* Attendance & Operations Metrics */}
                    <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div className="p-6 rounded-2xl bg-zinc-900/80 border border-zinc-800">
                            <div className="flex items-center justify-between">
                                <span className="text-xs font-bold text-zinc-400 uppercase tracking-wider">Member Visits</span>
                                <svg className="w-5 h-5 text-zinc-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={1.5}><path strokeLinecap="round" strokeLinejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" /></svg>
                            </div>
                            <div className="text-3xl font-extrabold text-white mt-2 font-display">{attendance.total_visits}</div>
                            <p className="text-xs text-zinc-500 mt-1">Total QR check-ins recorded</p>
                        </div>

                        <div className="p-6 rounded-2xl bg-zinc-900/80 border border-zinc-800">
                            <div className="flex items-center justify-between">
                                <span className="text-xs font-bold text-zinc-400 uppercase tracking-wider">Avg Workout Duration</span>
                                <svg className="w-5 h-5 text-zinc-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={1.5}><path strokeLinecap="round" strokeLinejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            </div>
                            <div className="text-3xl font-extrabold text-yellow-400 mt-2 font-display">
                                {attendance.average_duration_minutes} <span className="text-lg font-normal text-zinc-400">mins</span>
                            </div>
                            <p className="text-xs text-zinc-500 mt-1">Calculated from completed sessions</p>
                        </div>

                        <div className="p-6 rounded-2xl bg-zinc-900/80 border border-zinc-800">
                            <div className="flex items-center justify-between">
                                <span className="text-xs font-bold text-zinc-400 uppercase tracking-wider">Peak Traffic Hour</span>
                                <svg className="w-5 h-5 text-zinc-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={1.5}><path strokeLinecap="round" strokeLinejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" /></svg>
                            </div>
                            <div className="text-3xl font-extrabold text-amber-400 mt-2 font-display">
                                {attendance.peak_hour}:00 - {attendance.peak_hour + 1}:00
                            </div>
                            <p className="text-xs text-zinc-500 mt-1">Busiest operational window</p>
                        </div>
                    </div>

                    {/* Equipment Maintenance & Operational Balance */}
                    <div className="p-6 rounded-2xl bg-zinc-900/90 border border-zinc-800 flex flex-col sm:flex-row items-center justify-between gap-6">
                        <div className="flex items-center space-x-4">
                            <div className="w-12 h-12 rounded-xl bg-rose-500/20 border border-rose-500/30 flex items-center justify-center text-rose-400">
                                <svg className="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={1.5}><path strokeLinecap="round" strokeLinejoin="round" d="M11.42 15.17l-5.834-3.368a.75.75 0 01-.186-1.177L8.4 7.375a.75.75 0 011.177.186l3.368 5.834a.75.75 0 01-.186 1.177l-3.154 1.823a.75.75 0 01-1.177-.186z" /><path strokeLinecap="round" strokeLinejoin="round" d="M19.5 12c0 .82-.122 1.612-.348 2.357M12 19.5c.82 0 1.612-.122 2.357-.348" /></svg>
                            </div>
                            <div>
                                <span className="text-xs font-bold text-rose-400 uppercase tracking-wider">Maintenance Expenditure</span>
                                <div className="text-2xl font-black text-rose-400 font-display">${maintenance.total_cost.toFixed(2)}</div>
                                <p className="text-xs text-zinc-400 mt-0.5">{maintenance.total_logs} service records logged in period</p>
                            </div>
                        </div>

                        <div className="text-left sm:text-right border-t sm:border-t-0 sm:border-l border-zinc-800 pt-4 sm:pt-0 sm:pl-6 w-full sm:w-auto">
                            <span className="text-xs font-bold text-zinc-400 uppercase tracking-wider">Net Operational Margin</span>
                            <div className={`text-2xl font-black font-display mt-0.5 ${netOperational >= 0 ? 'text-emerald-400' : 'text-rose-400'}`}>
                                ${netOperational.toFixed(2)}
                            </div>
                            <p className="text-xs text-zinc-500 mt-0.5">Gross Revenue minus Maintenance Costs</p>
                        </div>
                    </div>

                </div>
            </div>
        </AuthenticatedLayout>
    );
}
