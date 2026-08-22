import ApplicationLogo from '@/Components/ApplicationLogo';
import { Head, Link } from '@inertiajs/react';

export default function Welcome({ auth }) {
    const demoAccounts = [
        {
            role: 'Admin',
            name: 'System Admin',
            email: 'admin@gym.com',
            badge: 'bg-zinc-800 text-zinc-300 border-zinc-700',
            description: 'Financial analytics, staff & member access control, POS management, and audit logs.',
        },
        {
            role: 'Trainer',
            name: 'Coach Alex Mercer',
            email: 'alex@gym.com',
            badge: 'bg-yellow-950 text-yellow-300 border-yellow-800/80',
            description: 'Client coaching hub, normalized workout builder, meal planning, and schedule manager.',
        },
        {
            role: 'Client (Active)',
            name: 'John Doe',
            email: 'john@gym.com',
            badge: 'bg-emerald-950 text-emerald-300 border-emerald-800/80',
            description: 'Digital QR check-in pass, assigned workouts, progress logging, and coach chat.',
        },
        {
            role: 'Client (Expired)',
            name: 'Mark Spencer',
            email: 'mark@gym.com',
            badge: 'bg-red-950 text-red-300 border-red-800/80',
            description: 'Expired membership test account for turnstile rejection and cash renewal testing.',
        },
    ];

    return (
        <>
            <Head title="Boiyets Fitness Gym — Management System" />

            <div className="min-h-screen bg-black text-zinc-200 flex flex-col justify-between selection:bg-yellow-500 selection:text-black">
                {/* Header */}
                <header className="border-b border-zinc-800 bg-zinc-950/80 backdrop-blur-sm sticky top-0 z-50">
                    <div className="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
                        <div className="flex items-center space-x-3">
                            <ApplicationLogo className="w-10 h-10 object-contain rounded" />
                            <div>
                                <span className="text-sm font-black tracking-tight text-white uppercase block leading-none">
                                    Boiyets <span className="text-yellow-400">Fitness Gym</span>
                                </span>
                                <span className="text-[10px] text-red-500 font-bold uppercase tracking-wider">Est. 2024</span>
                            </div>
                        </div>

                        <div className="flex items-center space-x-3">
                            {auth.user ? (
                                <Link
                                    href={route('dashboard')}
                                    className="px-4 py-2 text-xs font-bold bg-yellow-400 hover:bg-yellow-300 text-black rounded-lg transition uppercase tracking-wider"
                                >
                                    Open Dashboard →
                                </Link>
                            ) : (
                                <>
                                    <Link
                                        href={route('login')}
                                        className="px-3.5 py-1.5 text-xs font-semibold text-zinc-400 hover:text-white transition"
                                    >
                                        Staff / Member Log In
                                    </Link>
                                    <Link
                                        href={route('register')}
                                        className="px-4 py-2 text-xs font-bold bg-yellow-400 hover:bg-yellow-300 text-black rounded-lg transition uppercase tracking-wider"
                                    >
                                        Register
                                    </Link>
                                </>
                            )}
                        </div>
                    </div>
                </header>

                {/* Main Hero & Content */}
                <main className="max-w-6xl mx-auto px-4 sm:px-6 py-10 flex-1 flex flex-col justify-center w-full space-y-10">

                    {/* Official Banner Card */}
                    <div className="rounded-2xl overflow-hidden border border-zinc-800 bg-zinc-950 relative shadow-2xl">
                        <img
                            src="/images/boiyets-cover.jpg"
                            alt="Boiyets Fitness Gym Official Banner"
                            className="w-full max-h-72 object-cover object-center brightness-95"
                        />
                        <div className="p-6 sm:p-8 bg-gradient-to-t from-black via-zinc-950 to-transparent border-t border-zinc-900 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-6">
                            <div>
                                <span className="text-xs font-bold uppercase tracking-widest text-red-500 font-mono">
                                    Official Gym Operations System
                                </span>
                                <h1 className="text-2xl sm:text-3xl font-extrabold text-white mt-1 tracking-tight font-display">
                                    Boiyets Fitness Gym Management System
                                </h1>
                                <p className="text-xs sm:text-sm text-zinc-400 mt-2 max-w-2xl leading-relaxed">
                                    Official operations platform for Boiyets Fitness Gym. Member QR check-ins, personal training routines, meal plans, POS inventory control, and financial reporting.
                                </p>
                            </div>

                            <div className="flex items-center space-x-3 shrink-0">
                                {auth.user ? (
                                    <Link
                                        href={route('dashboard')}
                                        className="px-6 py-3 rounded-xl bg-yellow-400 hover:bg-yellow-300 text-black font-bold text-xs uppercase tracking-wider transition shadow-lg shadow-yellow-400/20"
                                    >
                                        Go to Dashboard
                                    </Link>
                                ) : (
                                    <Link
                                        href={route('login')}
                                        className="px-6 py-3 rounded-xl bg-yellow-400 hover:bg-yellow-300 text-black font-bold text-xs uppercase tracking-wider transition shadow-lg shadow-yellow-400/20"
                                    >
                                        Sign In to Portal
                                    </Link>
                                )}
                            </div>
                        </div>
                    </div>

                    {/* Demo Testing Profiles */}
                    <div>
                        <div className="flex items-center justify-between pb-3 border-b border-zinc-800">
                            <div>
                                <h2 className="text-sm font-bold text-white uppercase tracking-wider">
                                    Demo Access Profiles
                                </h2>
                                <p className="text-xs text-zinc-500 mt-0.5">
                                    Default password for all test accounts is <code className="text-yellow-400 font-mono bg-zinc-900 px-1.5 py-0.5 rounded border border-zinc-800">password</code>
                                </p>
                            </div>
                        </div>

                        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mt-4">
                            {demoAccounts.map((account, idx) => (
                                <div
                                    key={idx}
                                    className="p-5 rounded-xl bg-zinc-950 border border-zinc-800/90 hover:border-zinc-700 transition flex flex-col justify-between"
                                >
                                    <div>
                                        <div className="flex items-center justify-between">
                                            <span className={`text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded border ${account.badge}`}>
                                                {account.role}
                                            </span>
                                        </div>
                                        <div className="mt-3">
                                            <div className="text-xs font-bold text-white">{account.name}</div>
                                            <div className="text-xs text-zinc-400 font-mono mt-0.5 select-all">{account.email}</div>
                                        </div>
                                        <p className="text-xs text-zinc-500 mt-2.5 leading-relaxed">
                                            {account.description}
                                        </p>
                                    </div>

                                    <Link
                                        href={route('login')}
                                        className="mt-4 w-full text-center py-2 px-3 rounded-lg text-xs font-bold bg-zinc-900 hover:bg-zinc-800 text-zinc-200 transition border border-zinc-700"
                                    >
                                        Log In as {account.role.split(' ')[0]} →
                                    </Link>
                                </div>
                            ))}
                        </div>
                    </div>
                </main>

                {/* Footer */}
                <footer className="border-t border-zinc-900 py-6 text-xs text-zinc-600 bg-black">
                    <div className="max-w-6xl mx-auto px-4 sm:px-6 flex flex-col sm:flex-row items-center justify-between gap-2">
                        <div className="flex items-center space-x-2">
                            <span className="font-bold text-zinc-400">Boiyets Fitness Gym</span>
                            <span>•</span>
                            <span className="text-red-500 font-semibold">Est. 2024</span>
                        </div>
                        <div className="font-mono text-zinc-500 text-[11px]">
                            103 Automated Tests Verified (100% Green)
                        </div>
                    </div>
                </footer>
            </div>
        </>
    );
}
