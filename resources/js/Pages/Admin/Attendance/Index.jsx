import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, router } from '@inertiajs/react';
import axios from 'axios';
import { useState } from 'react';

export default function Index({ attendances, filters, stats }) {
    const [scanToken, setScanToken] = useState('');
    const [scanResult, setScanResult] = useState(null);
    const [scanError, setScanError] = useState(null);
    const [scanning, setScanning] = useState(false);

    const handleManualScan = async (e) => {
        e.preventDefault();
        if (!scanToken.trim()) return;

        setScanning(true);
        setScanResult(null);
        setScanError(null);

        try {
            const res = await axios.post('/api/attendance/scan', {
                qr_token: scanToken.trim(),
            });
            setScanResult(res.data);
            setScanToken('');
            router.reload({ preserveScroll: true });
        } catch (err) {
            setScanError(err.response?.data?.message || 'Invalid or unrecognised QR token.');
        } finally {
            setScanning(false);
        }
    };

    return (
        <AuthenticatedLayout
            header={
                <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h1 className="text-2xl font-black text-white tracking-tight font-display uppercase">
                            QR Attendance & Turnstile Hub
                        </h1>
                        <p className="text-xs text-zinc-400 mt-1">Live check-in verification, turnover throughput, and duration tracking</p>
                    </div>
                    <a
                        href={route('admin.attendance.export')}
                        className="inline-flex items-center gap-1.5 px-3.5 py-2 bg-zinc-800 hover:bg-zinc-700 text-zinc-200 border border-zinc-700 rounded-xl text-xs font-bold transition"
                    >
                        <svg className="w-3.5 h-3.5 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        Export Attendance CSV
                    </a>
                </div>
            }
        >
            <Head title="Attendance Management" />

            <div className="space-y-6 animate-fade-in-up">
                {/* Stats Section */}
                <section className="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <article className="bg-zinc-900 p-6 rounded-2xl border border-zinc-800 shadow-lg flex items-center justify-between">
                        <div>
                            <span className="text-xs font-bold text-zinc-400 uppercase tracking-wider">Currently In Gym</span>
                            <div className="text-3xl font-black text-yellow-400 mt-1 font-display">{stats.active_in_gym}</div>
                            <p className="text-xs text-zinc-500 mt-1">Active gym floor sessions</p>
                        </div>
                        <div className="w-12 h-12 rounded-xl bg-yellow-400/10 border border-yellow-400/20 flex items-center justify-center text-yellow-400">
                            <svg className="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={1.5}><path strokeLinecap="round" strokeLinejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" /></svg>
                        </div>
                    </article>
                    <article className="bg-zinc-900 p-6 rounded-2xl border border-zinc-800 shadow-lg flex items-center justify-between">
                        <div>
                            <span className="text-xs font-bold text-zinc-400 uppercase tracking-wider">Total Check-Ins Today</span>
                            <div className="text-3xl font-black text-white mt-1 font-display">{stats.today_total}</div>
                            <p className="text-xs text-zinc-500 mt-1">Daily turnstile throughput</p>
                        </div>
                        <div className="w-12 h-12 rounded-xl bg-zinc-800 border border-zinc-700 flex items-center justify-center text-zinc-300">
                            <svg className="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={1.5}><path strokeLinecap="round" strokeLinejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        </div>
                    </article>
                </section>

                {/* QR Scanner Station Section */}
                <section className="bg-zinc-900 p-6 rounded-2xl border border-zinc-800 space-y-4 shadow-xl">
                    <header className="border-b border-zinc-800 pb-3">
                        <h2 className="text-sm font-bold text-white uppercase tracking-wider font-display">Front Desk Turnstile Scanner Station</h2>
                        <p className="text-xs text-zinc-400 mt-0.5">Enter or scan member 64-character QR token to verify membership and log entry or exit.</p>
                    </header>

                    <form onSubmit={handleManualScan} className="flex gap-3">
                        <input
                            type="text"
                            value={scanToken}
                            onChange={(e) => setScanToken(e.target.value)}
                            placeholder="Paste 64-character member QR token..."
                            className="flex-1 bg-zinc-950 border border-zinc-700 text-white rounded-xl px-3.5 py-2.5 text-xs font-mono focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 placeholder-zinc-500"
                        />
                        <button
                            type="submit"
                            disabled={scanning || !scanToken}
                            className="px-6 py-2.5 bg-yellow-400 hover:bg-yellow-300 active:scale-[0.98] disabled:opacity-40 text-black font-bold text-xs uppercase tracking-wider rounded-xl transition shadow-md shadow-yellow-400/20 flex items-center gap-2"
                        >
                            {scanning ? 'Scanning...' : 'Process Scan'}
                        </button>
                    </form>

                    {scanResult && (
                        <div className={`p-4 rounded-xl text-xs font-semibold border animate-fade-in-up ${
                            scanResult.status === 'checked_in'
                                ? 'bg-emerald-950 text-emerald-300 border-emerald-800'
                                : 'bg-yellow-950 text-yellow-300 border-yellow-800'
                        }`}>
                            <div className="font-bold uppercase tracking-wider flex items-center gap-1.5">
                                <svg className="w-4 h-4 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2.5}><path strokeLinecap="round" strokeLinejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                                <span>Status: {scanResult.status.replace('_', ' ')}</span>
                            </div>
                            {scanResult.duration_minutes && <div className="mt-1 text-zinc-300 font-mono">Session Duration: {scanResult.duration_minutes} minutes</div>}
                            {scanResult.message && <div className="mt-0.5 opacity-90">{scanResult.message}</div>}
                        </div>
                    )}

                    {scanError && (
                        <div className="p-4 rounded-xl bg-red-950 text-red-300 border border-red-800 text-xs font-semibold flex items-center gap-2 animate-fade-in-up">
                            <svg className="w-4 h-4 text-red-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2.5}><path strokeLinecap="round" strokeLinejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                            <span>{scanError}</span>
                        </div>
                    )}
                </section>

                {/* Attendance Logs Table */}
                <section className="bg-zinc-900 border border-zinc-800 rounded-2xl overflow-hidden shadow-xl">
                    <header className="p-6 border-b border-zinc-800">
                        <h2 className="text-sm font-bold text-white uppercase tracking-wider font-display">Recent Attendance Logs</h2>
                    </header>
                    <div className="overflow-x-auto">
                        <table className="min-w-full divide-y divide-zinc-800 text-xs">
                            <thead className="bg-zinc-950/80">
                                <tr>
                                    <th className="px-6 py-3 text-left font-bold text-zinc-400 uppercase tracking-wider">Client</th>
                                    <th className="px-6 py-3 text-left font-bold text-zinc-400 uppercase tracking-wider">Check-In</th>
                                    <th className="px-6 py-3 text-left font-bold text-zinc-400 uppercase tracking-wider">Check-Out</th>
                                    <th className="px-6 py-3 text-left font-bold text-zinc-400 uppercase tracking-wider">Duration</th>
                                    <th className="px-6 py-3 text-left font-bold text-zinc-400 uppercase tracking-wider">Method</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-zinc-800/80">
                                {attendances.data.length === 0 ? (
                                    <tr>
                                        <td colSpan="5" className="px-6 py-8 text-center text-zinc-500 font-sans">No attendance records found.</td>
                                    </tr>
                                ) : (
                                    attendances.data.map((att) => (
                                        <tr key={att.id} className="hover:bg-zinc-800/40 font-mono transition">
                                            <td className="px-6 py-4 font-sans font-bold text-white">{att.user?.name || 'Unknown'}</td>
                                            <td className="px-6 py-4 text-zinc-400">{att.checked_in_at}</td>
                                            <td className="px-6 py-4 text-zinc-400">
                                                {att.checked_out_at ? (
                                                    att.checked_out_at
                                                ) : (
                                                    <span className="px-2.5 py-0.5 bg-emerald-950 text-emerald-300 border border-emerald-800 rounded-lg text-[10px] font-bold uppercase font-sans">
                                                        In Gym
                                                    </span>
                                                )}
                                            </td>
                                            <td className="px-6 py-4 text-zinc-400 font-sans">
                                                {att.duration_minutes ? `${att.duration_minutes} mins` : '—'}
                                            </td>
                                            <td className="px-6 py-4 uppercase text-[10px] text-zinc-500 font-bold font-sans">{att.check_in_method}</td>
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
