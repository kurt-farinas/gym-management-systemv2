import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head } from '@inertiajs/react';
import axios from 'axios';
import { useEffect, useState } from 'react';

export default function QrCode({ user }) {
    const [scanResult, setScanResult] = useState(null);
    const [isScanning, setIsScanning] = useState(false);
    const [passData, setPassData] = useState({
        name: user.name,
        token: user.qr_code_token,
        status: user.membership_status,
        type: user.membership_type,
        expires: user.membership_expires_at,
    });

    useEffect(() => {
        if (user.qr_code_token) {
            const dataToCache = {
                name: user.name,
                token: user.qr_code_token,
                status: user.membership_status,
                type: user.membership_type,
                expires: user.membership_expires_at,
            };
            localStorage.setItem('boiyets_qr_pass', JSON.stringify(dataToCache));
            setPassData(dataToCache);
        } else {
            const cached = localStorage.getItem('boiyets_qr_pass');
            if (cached) {
                try {
                    setPassData(JSON.parse(cached));
                } catch (e) {}
            }
        }
    }, [user]);

    const simulateScan = async () => {
        if (!passData.token) return;
        setIsScanning(true);
        setScanResult(null);

        try {
            const res = await axios.post('/api/attendance/scan', {
                qr_token: passData.token,
            });
            setScanResult({
                status: 'success',
                message: res.data.message || 'Scanned successfully!',
                data: res.data,
            });
        } catch (err) {
            setScanResult({
                status: 'error',
                message: err.response?.data?.message || 'Access Denied / Verification Failed',
            });
        } finally {
            setIsScanning(false);
        }
    };

    const isActive = passData.status === 'active';

    return (
        <AuthenticatedLayout
            header={
                <div className="flex items-center justify-between">
                    <div>
                        <h1 className="text-2xl font-black text-white tracking-tight font-display uppercase">
                            Digital Member QR Pass
                        </h1>
                        <p className="text-xs text-zinc-400 mt-1">
                            Contactless turnstile access pass with offline PWA caching & anti-cooldown validation
                        </p>
                    </div>
                </div>
            }
        >
            <Head title="Digital QR Pass" />

            <div className="py-6 animate-fade-in-up">
                <div className="mx-auto max-w-sm px-4">
                    {/* Digital Membership Pass Card */}
                    <article className={`p-6 sm:p-8 rounded-3xl bg-zinc-900 border shadow-2xl relative overflow-hidden text-center space-y-6 transition-all duration-300 ${
                        scanResult?.status === 'success'
                            ? 'border-emerald-500 ring-4 ring-emerald-500/30 animate-pulse-success'
                            : scanResult?.status === 'error'
                            ? 'border-red-500 ring-4 ring-red-500/20'
                            : 'border-zinc-800'
                    }`}>
                        {/* Top Header & Role Badge */}
                        <header>
                            <div className="flex items-center justify-center space-x-2">
                                <span className={`inline-flex items-center rounded-full px-3 py-1 text-[10px] font-bold uppercase tracking-wider border ${
                                    isActive
                                        ? 'bg-emerald-950 text-emerald-300 border-emerald-800'
                                        : 'bg-red-950 text-red-300 border-red-800'
                                }`}>
                                    <span className={`h-1.5 w-1.5 rounded-full mr-1.5 ${isActive ? 'bg-emerald-400 animate-pulse' : 'bg-red-400'}`}></span>
                                    {passData.status?.toUpperCase()} PASS
                                </span>
                            </div>

                            <h2 className="text-2xl font-black text-white mt-3 font-display uppercase">{passData.name}</h2>
                            <p className="text-xs text-yellow-400 font-bold uppercase tracking-wider mt-0.5">
                                {passData.type || 'STANDARD'} MEMBER PASS
                            </p>
                            {passData.expires && (
                                <p className="text-[11px] text-zinc-500 font-mono mt-1">
                                    Expires: {passData.expires}
                                </p>
                            )}
                        </header>

                        {/* QR Code Container */}
                        <section className="bg-zinc-950 p-5 rounded-2xl border border-zinc-800 flex flex-col items-center justify-center space-y-3 relative overflow-hidden group">
                            {isScanning && (
                                <div className="absolute inset-0 bg-yellow-400/10 pointer-events-none flex items-center justify-center">
                                    <div className="w-full h-1 bg-yellow-400 shadow-[0_0_12px_#facc15] animate-pulse"></div>
                                </div>
                            )}

                            <div className="w-48 h-48 bg-white p-3 rounded-2xl shadow-xl flex items-center justify-center border-2 border-yellow-400/30 transition-transform duration-200 group-hover:scale-105">
                                <svg className="w-full h-full text-black" viewBox="0 0 100 100" fill="currentColor">
                                    <rect width="100" height="100" fill="white" />
                                    <rect x="10" y="10" width="25" height="25" />
                                    <rect x="15" y="15" width="15" height="15" fill="white" />
                                    <rect x="65" y="10" width="25" height="25" />
                                    <rect x="70" y="15" width="15" height="15" fill="white" />
                                    <rect x="10" y="65" width="25" height="25" />
                                    <rect x="15" y="70" width="15" height="15" fill="white" />
                                    <rect x="42" y="42" width="16" height="16" />
                                    <rect x="45" y="15" width="10" height="10" />
                                    <rect x="15" y="45" width="10" height="10" />
                                    <rect x="75" y="45" width="10" height="10" />
                                    <rect x="45" y="75" width="10" height="10" />
                                    <rect x="65" y="65" width="20" height="20" />
                                </svg>
                            </div>

                            <span className="text-[10px] text-zinc-500 font-mono break-all px-2">
                                Token: {passData.token ? `${passData.token.slice(0, 16)}...` : 'Offline / Cached'}
                            </span>
                        </section>

                        {/* Scan Simulator Button */}
                        <div>
                            <button
                                onClick={simulateScan}
                                disabled={isScanning}
                                className="w-full py-3 px-4 rounded-xl bg-yellow-400 hover:bg-yellow-300 active:scale-[0.98] text-black font-bold text-xs uppercase tracking-wider transition-all duration-150 shadow-lg shadow-yellow-400/20 disabled:opacity-50 flex items-center justify-center gap-2"
                            >
                                <svg className="w-4 h-4 text-black" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2.5}>
                                    <path strokeLinecap="round" strokeLinejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 013.75 9.375v-4.5zM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 01-1.125-1.125v-4.5zM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0113.5 9.375v-4.5z" />
                                </svg>
                                {isScanning ? 'Simulating Scanner...' : 'Test Turnstile Scanner'}
                            </button>
                        </div>

                        {/* Scan Feedback Alert */}
                        {scanResult && (
                            <div className={`p-4 rounded-xl text-xs font-semibold text-left border transition-all animate-fade-in-up ${
                                scanResult.status === 'success'
                                    ? 'bg-emerald-950 text-emerald-300 border-emerald-800'
                                    : 'bg-red-950 text-red-300 border-red-800'
                            }`}>
                                <div className="font-bold mb-0.5 flex items-center gap-1.5">
                                    {scanResult.status === 'success' ? (
                                        <>
                                            <svg className="w-4 h-4 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2.5}><path strokeLinecap="round" strokeLinejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                                            <span>Turnstile Verified:</span>
                                        </>
                                    ) : (
                                        <>
                                            <svg className="w-4 h-4 text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2.5}><path strokeLinecap="round" strokeLinejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                                            <span>Access Denied:</span>
                                        </>
                                    )}
                                </div>
                                <p className="mt-1">{scanResult.message}</p>
                                {scanResult.data?.duration_minutes !== undefined && (
                                    <p className="mt-1 text-[11px] text-zinc-400">
                                        Session Duration: {scanResult.data.duration_minutes} minutes
                                    </p>
                                )}
                            </div>
                        )}

                        <footer className="text-[11px] text-zinc-500">
                            Hold this pass under the scanner at the gym entrance turnstile to check in or out. Works offline via PWA cache.
                        </footer>
                    </article>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
